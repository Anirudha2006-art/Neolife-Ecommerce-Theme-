/**
 * NeoLives Mart — Live Shiprocket PIN Code & "Check Location" Controller
 *
 * Pure vanilla JS using safe DOM builders (textContent only — zero unsafe HTML
 * injection). Communicates exclusively with WordPress admin-ajax.php using the
 * storefront nonce; Shiprocket credentials never reach the browser.
 */
(function () {
	'use strict';

	var STORAGE_KEY = 'nl_shiprocket_pin_state_v1';
	var cfg = window.neolifePinCfg || window.neolifeStore || {};

	function el(tag, className, text) {
		var node = document.createElement(tag);
		if (className) {
			node.className = className;
		}
		if (typeof text === 'string') {
			node.textContent = text;
		}
		return node;
	}

	function savePinState(state) {
		try {
			window.localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
		} catch (e) {
			// Ignore storage quota or private-mode restrictions.
		}
	}

	function loadPinState() {
		try {
			var raw = window.localStorage.getItem(STORAGE_KEY);
			if (!raw) return null;
			var parsed = JSON.parse(raw);
			if (!parsed || !/^[1-9][0-9]{5}$/.test(String(parsed.pincode || ''))) {
				return null;
			}
			return parsed;
		} catch (e) {
			return null;
		}
	}

	function formatINR(amount) {
		if (typeof amount !== 'number' || !isFinite(amount)) return '';
		try {
			return '₹' + Math.round(amount).toLocaleString('en-IN');
		} catch (e) {
			return '₹' + Math.round(amount);
		}
	}

	function updateHeaderPinLabels(state) {
		var targets = document.querySelectorAll('[data-nl-header-pin]');
		var btns = document.querySelectorAll('[data-nl-pin-open]');
		targets.forEach(function (node) {
			if (!state || !state.pincode) {
				node.textContent = (cfg.i18n && cfg.i18n.checkPin) || 'Check PIN';
				return;
			}
			node.textContent = state.city ? (state.city + ' ' + state.pincode) : state.pincode;
		});
		btns.forEach(function (btn) {
			btn.classList.toggle('has-pin', Boolean(state && state.pincode));
			btn.classList.toggle('is-serviceable', Boolean(state && state.serviceable === true));
		});
	}

	function autofillCheckoutPostcode(state) {
		if (!state || !state.pincode) return;
		['billing_postcode', 'shipping_postcode'].forEach(function (id) {
			var field = document.getElementById(id);
			if (field && !field.value.trim()) {
				field.value = state.pincode;
				field.dispatchEvent(new Event('change', { bubbles: true }));
			}
		});
	}

	function renderSkeleton(container) {
		container.hidden = false;
		container.className = 'nl-pin-result is-loading';
		container.textContent = '';
		var wrap = el('div', 'nl-pin-skeleton');
		wrap.appendChild(el('span', 'nl-pin-skeleton__bar is-lg'));
		var grid = el('div', 'nl-pin-skeleton__grid');
		grid.appendChild(el('span', 'nl-pin-skeleton__bar'));
		grid.appendChild(el('span', 'nl-pin-skeleton__bar'));
		wrap.appendChild(grid);
		wrap.appendChild(el('span', 'nl-pin-skeleton__bar is-sm'));
		container.appendChild(wrap);
	}

	function renderError(container, message) {
		container.hidden = false;
		container.className = 'nl-pin-result is-error';
		container.textContent = '';
		var row = el('div', 'nl-pin-status-row');
		row.appendChild(el('span', 'nl-pin-badge is-error', '!'));
		row.appendChild(el('p', 'nl-pin-msg', message || 'Could not verify this PIN code. Please try again.'));
		container.appendChild(row);
	}

	function renderMetric(label, value, accent) {
		var tile = el('div', 'nl-pin-metric' + (accent ? ' ' + accent : ''));
		tile.appendChild(el('span', 'nl-pin-metric__label', label));
		tile.appendChild(el('strong', 'nl-pin-metric__value', value));
		return tile;
	}

	function renderResult(container, data, onReset) {
		container.hidden = false;
		container.textContent = '';

		var locationText = '';
		if (data.city && data.state) {
			locationText = data.city + ', ' + data.state;
		} else if (data.city || data.state) {
			locationText = data.city || data.state;
		}

		// Case 1: Shiprocket credentials not yet connected by store admin.
		if (data.configured === false) {
			container.className = 'nl-pin-result is-pending';
			var pHead = el('div', 'nl-pin-result__head');
			var pInfo = el('div', 'nl-pin-result__loc');
			pInfo.appendChild(el('strong', 'nl-pin-result__pin', 'PIN ' + data.pincode + (locationText ? ' · ' + locationText : '')));
			pInfo.appendChild(el('span', 'nl-pin-result__note', data.message || 'Live Shiprocket check will activate once configured.'));
			pHead.appendChild(pInfo);
			pHead.appendChild(el('span', 'nl-pin-pill is-pending', 'Setup Pending'));
			container.appendChild(pHead);

			if (cfg.isAdmin && cfg.adminSetupUrl) {
				var adminLink = el('a', 'nl-pin-admin-link', 'Connect Shiprocket API →');
				adminLink.href = cfg.adminSetupUrl;
				container.appendChild(adminLink);
			}
			return;
		}

		// Case 2: Checked live via Shiprocket, PIN is NOT serviceable.
		if (!data.serviceable) {
			container.className = 'nl-pin-result is-unavailable';
			var uHead = el('div', 'nl-pin-result__head');
			var uInfo = el('div', 'nl-pin-result__loc');
			uInfo.appendChild(el('strong', 'nl-pin-result__pin', 'PIN ' + data.pincode + (locationText ? ' · ' + locationText : '')));
			uInfo.appendChild(el('span', 'nl-pin-result__note', data.message || 'Currently not serviceable via active courier partners.'));
			uHead.appendChild(uInfo);
			uHead.appendChild(el('span', 'nl-pin-pill is-unavailable', 'Not Serviceable'));
			container.appendChild(uHead);

			var uFoot = el('div', 'nl-pin-result__actions');
			var retryBtn = el('button', 'nl-pin-link-btn', 'Try another PIN');
			retryBtn.type = 'button';
			retryBtn.addEventListener('click', onReset);
			uFoot.appendChild(retryBtn);
			container.appendChild(uFoot);
			return;
		}

		// Case 3: Serviceable — full live Shiprocket response!
		var isCod = Boolean(data.cod_available);
		container.className = 'nl-pin-result ' + (isCod ? 'is-serviceable' : 'is-prepaid');

		var head = el('div', 'nl-pin-result__head');
		var locWrap = el('div', 'nl-pin-result__loc');
		locWrap.appendChild(el('strong', 'nl-pin-result__pin', 'PIN ' + data.pincode + (locationText ? ' · ' + locationText : '')));
		locWrap.appendChild(el('span', 'nl-pin-result__note', data.message || 'Delivery available to this location.'));
		head.appendChild(locWrap);
		head.appendChild(el('span', 'nl-pin-pill ' + (isCod ? 'is-ok' : 'is-prepaid'), isCod ? 'Serviceable' : 'Prepaid Only'));
		container.appendChild(head);

		// Key metric tiles strictly from Shiprocket response.
		var metrics = el('div', 'nl-pin-metrics');
		if (data.etd) {
			metrics.appendChild(renderMetric('Est. Delivery', data.etd, 'is-highlight'));
		}
		if (data.etd_days) {
			var daysStr = String(data.etd_days);
			metrics.appendChild(renderMetric('Transit Time', /day/i.test(daysStr) ? daysStr : daysStr + ' days'));
		}
		metrics.appendChild(renderMetric('Cash on Delivery', isCod ? 'Available' : 'Prepaid Only', isCod ? 'is-ok' : 'is-muted'));
		if (typeof data.lowest_rate === 'number' && isFinite(data.lowest_rate)) {
			metrics.appendChild(renderMetric('Courier Freight From', formatINR(data.lowest_rate)));
		}
		container.appendChild(metrics);

		// Expandable Top Shiprocket Couriers list.
		if (Array.isArray(data.couriers) && data.couriers.length > 0) {
			var details = el('details', 'nl-pin-couriers');
			var summaryText = 'View ' + data.couriers.length + ' of ' + (data.courier_count || data.couriers.length) + ' live Shiprocket courier options';
			details.appendChild(el('summary', 'nl-pin-couriers__summary', summaryText));

			var list = el('ul', 'nl-pin-couriers__list');
			data.couriers.forEach(function (c) {
				var item = el('li', 'nl-pin-courier');
				var left = el('div', 'nl-pin-courier__left');
				left.appendChild(el('strong', 'nl-pin-courier__name', c.name || 'Courier'));
				var tags = el('div', 'nl-pin-courier__tags');
				if (c.mode) tags.appendChild(el('span', 'nl-pin-tag', c.mode));
				if (c.cod) tags.appendChild(el('span', 'nl-pin-tag is-cod', 'COD'));
				if (typeof c.rating === 'number' && c.rating > 0) {
					tags.appendChild(el('span', 'nl-pin-tag is-rating', '★ ' + c.rating.toFixed(1)));
				}
				left.appendChild(tags);

				var right = el('div', 'nl-pin-courier__right');
				if (typeof c.rate === 'number' && isFinite(c.rate)) {
					right.appendChild(el('strong', 'nl-pin-courier__rate', formatINR(c.rate)));
				}
				if (c.etd_days) {
					var dStr = String(c.etd_days);
					right.appendChild(el('span', 'nl-pin-courier__eta', /day/i.test(dStr) ? dStr : dStr + ' days'));
				}
				item.appendChild(left);
				item.appendChild(right);
				list.appendChild(item);
			});
			details.appendChild(list);
			container.appendChild(details);
		}

		// Footer actions & live verification timestamp.
		var actions = el('div', 'nl-pin-result__actions');
		if (cfg.checkoutUrl) {
			var checkoutLink = el('a', 'nl-pin-checkout-btn', 'Proceed with this PIN →');
			checkoutLink.href = cfg.checkoutUrl;
			actions.appendChild(checkoutLink);
		}
		var changeBtn = el('button', 'nl-pin-link-btn', 'Change PIN');
		changeBtn.type = 'button';
		changeBtn.addEventListener('click', onReset);
		actions.appendChild(changeBtn);
		container.appendChild(actions);

		if (data.checked_at) {
			container.appendChild(el('p', 'nl-pin-timestamp', 'Verified via Shiprocket · ' + data.checked_at));
		}
	}

	function shakeForm(form) {
		form.classList.remove('is-shaking');
		void form.offsetWidth;
		form.classList.add('is-shaking');
		window.setTimeout(function () {
			form.classList.remove('is-shaking');
		}, 420);
	}

	function bindWidget(widget) {
		var form = widget.querySelector('[data-nl-pin-form]');
		var input = widget.querySelector('[data-nl-pin-input]');
		var clearBtn = widget.querySelector('[data-nl-pin-clear]');
		var submitBtn = widget.querySelector('[data-nl-pin-submit]');
		var resultBox = widget.querySelector('[data-nl-pin-result]');
		var productId = widget.getAttribute('data-product-id') || '0';

		if (!form || !input || !submitBtn || !resultBox) return;

		function syncClear() {
			if (clearBtn) {
				clearBtn.hidden = input.value.length === 0;
			}
		}

		function resetInput() {
			input.value = '';
			syncClear();
			resultBox.hidden = true;
			resultBox.textContent = '';
			input.focus();
		}

		input.addEventListener('input', function () {
			var digits = input.value.replace(/\D/g, '').slice(0, 6);
			if (input.value !== digits) {
				input.value = digits;
			}
			syncClear();
		});

		if (clearBtn) {
			clearBtn.addEventListener('click', resetInput);
		}

		// Hydrate from previously saved verified state on load.
		var saved = loadPinState();
		if (saved && saved.pincode) {
			input.value = saved.pincode;
			syncClear();
			renderResult(resultBox, saved, resetInput);
		}

		form.addEventListener('submit', function (event) {
			event.preventDefault();
			var pin = input.value.replace(/\D/g, '');
			if (!/^[1-9][0-9]{5}$/.test(pin)) {
				shakeForm(form);
				renderError(resultBox, (cfg.i18n && cfg.i18n.invalidPin) || 'Please enter a valid 6-digit Indian PIN code (e.g. 576101).');
				input.focus();
				return;
			}

			if (!cfg.ajaxUrl || !cfg.nonce) {
				renderError(resultBox, 'Verification service is temporarily unavailable.');
				return;
			}

			submitBtn.disabled = true;
			submitBtn.classList.add('is-loading');
			renderSkeleton(resultBox);

			var body = new window.URLSearchParams();
			body.set('action', 'neolife_check_pincode');
			body.set('nonce', cfg.nonce);
			body.set('pincode', pin);
			body.set('product_id', productId);

			window.fetch(cfg.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (payload) {
					if (!payload || !payload.success || !payload.data) {
						var errMsg = (payload && payload.data && payload.data.message)
							? payload.data.message
							: 'Could not verify this PIN code via Shiprocket right now.';
						renderError(resultBox, errMsg);
						return;
					}

					var data = payload.data;
					savePinState(data);
					updateHeaderPinLabels(data);
					autofillCheckoutPostcode(data);

					// Sync all other pincode widgets on the same page.
					document.querySelectorAll('[data-nl-pin-widget]').forEach(function (other) {
						var oInput = other.querySelector('[data-nl-pin-input]');
						var oClear = other.querySelector('[data-nl-pin-clear]');
						var oRes = other.querySelector('[data-nl-pin-result]');
						if (oInput) oInput.value = data.pincode;
						if (oClear) oClear.hidden = false;
						if (oRes) {
							renderResult(oRes, data, function () {
								if (oInput) {
									oInput.value = '';
									oInput.focus();
								}
								if (oClear) oClear.hidden = true;
								oRes.hidden = true;
							});
						}
					});
				})
				.catch(function () {
					renderError(resultBox, 'Network error while checking Shiprocket serviceability. Please try again.');
				})
				.finally(function () {
					submitBtn.disabled = false;
					submitBtn.classList.remove('is-loading');
				});
		});
	}

	function enhanceThirdPartyPincodeWidgets() {
		var summaries = document.querySelectorAll('.woocommerce div.product .summary, .product .summary, .entry-summary');
		if (!summaries.length) {
			return;
		}

		summaries.forEach(function (summary) {
			var inputs = summary.querySelectorAll('input[type="text"], input[type="tel"], input[type="number"], input:not([type])');
			inputs.forEach(function (input) {
				if (
					input.classList.contains('nl-pin-input') ||
					input.classList.contains('nl-sr-plugin-input') ||
					input.closest('.nl-pin-card') ||
					input.closest('[data-nl-pin-widget]') ||
					input.closest('.nl-sr-plugin-card') ||
					input.closest('form.cart')
				) {
					return;
				}

				var descriptor = [
					input.getAttribute('placeholder') || '',
					input.getAttribute('id') || '',
					input.getAttribute('name') || '',
					input.getAttribute('aria-label') || '',
					input.className || '',
				].join(' ');

				if (!/pin\s*code|postcode/i.test(descriptor)) {
					return;
				}

				// Locate the paired Check Pincode button without cloning or replacing it.
				var container = input.parentElement;
				var btn = null;
				var depth = 0;

				while (container && container !== summary && depth < 3) {
					var candidates = container.querySelectorAll('button, input[type="button"], input[type="submit"], a.button');
					for (var i = 0; i < candidates.length; i++) {
						var c = candidates[i];
						if (c === input || c.closest('.nl-pin-card')) {
							continue;
						}
						var label = (c.textContent || c.value || '').trim();
						if (/check|verify|submit|pincode/i.test(label) || candidates.length === 1) {
							btn = c;
							break;
						}
					}
					if (btn) {
						break;
					}
					container = container.parentElement;
					depth += 1;
				}

				if (!btn || !input.parentNode) {
					return;
				}

				// Determine insertion anchor safely inside summary.
				var anchorParent = container && container !== summary ? container : input.parentNode;
				var card = document.createElement('div');
				card.className = 'nl-sr-plugin-card';
				card.setAttribute('data-nl-sr-enhanced', '1');

				var head = document.createElement('div');
				head.className = 'nl-sr-plugin-head';
				head.innerHTML =
					'<span class="nl-sr-plugin-icon" aria-hidden="true">' +
					'<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' +
					'<path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"></path>' +
					'<circle cx="12" cy="10" r="3"></circle>' +
					'</svg></span>' +
					'<div class="nl-sr-plugin-titles">' +
					'<span class="nl-sr-plugin-title">Check Delivery Availability</span>' +
					'<span class="nl-sr-plugin-sub">Verify ETA &amp; COD for your PIN code</span>' +
					'</div>' +
					'<span class="nl-sr-plugin-badge" aria-hidden="true"><i></i>Live</span>';

				var row = document.createElement('div');
				row.className = 'nl-sr-plugin-row';

				var foot = document.createElement('div');
				foot.className = 'nl-sr-plugin-foot';
				foot.innerHTML =
					'<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' +
					'<rect x="1" y="3" width="15" height="13"></rect>' +
					'<polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>' +
					'<circle cx="5.5" cy="18.5" r="2.5"></circle>' +
					'<circle cx="18.5" cy="18.5" r="2.5"></circle>' +
					'</svg>' +
					'<span>Pan-India Shipping · Free delivery on orders above ₹999</span>';

				// Insert card right before the existing input, then move the exact DOM nodes inside.
				input.parentNode.insertBefore(card, input);
				card.appendChild(head);
				card.appendChild(row);

				input.classList.add('nl-sr-plugin-input');
				if (!input.getAttribute('maxlength')) {
					input.setAttribute('maxlength', '6');
				}
				if (!input.getAttribute('inputmode')) {
					input.setAttribute('inputmode', 'numeric');
				}
				if ((input.getAttribute('placeholder') || '').toLowerCase() === 'enter pincode') {
					input.setAttribute('placeholder', 'Enter 6-digit PIN');
				}
				btn.classList.add('nl-sr-plugin-btn');

				// Keep existing event listeners intact by moving original nodes directly.
				row.appendChild(input);
				row.appendChild(btn);
				card.appendChild(foot);

				// Check for a nearby plugin result element and tag it for clean styling.
				var sib = card.nextElementSibling;
				if (!sib && anchorParent && anchorParent !== summary) {
					sib = anchorParent.nextElementSibling;
				}
				if (sib && !sib.classList.contains('woocommerce-product-details__short-description') && !sib.matches('form.cart, .product_meta, p.price')) {
					var sTag = (sib.tagName || '').toLowerCase();
					if (sTag === 'div' || sTag === 'p' || sTag === 'span') {
						var sAttr = ((sib.id || '') + ' ' + (sib.className || '')).toLowerCase();
						if (/pin|ship|deliver|est|msg|result|response|status/.test(sAttr)) {
							sib.classList.add('nl-sr-plugin-result');
						}
					}
				}
				// Hide any duplicate 2nd theme PDP pincode card inside the same summary.
				summary.querySelectorAll('.nl-pin-card--pdp').forEach(function (dupCard) {
					dupCard.style.display = 'none';
				});
			});
		});
	}

	document.addEventListener('DOMContentLoaded', function () {
		var saved = loadPinState();
		updateHeaderPinLabels(saved);
		autofillCheckoutPostcode(saved);

		document.querySelectorAll('[data-nl-pin-widget]').forEach(bindWidget);
		enhanceThirdPartyPincodeWidgets();
		window.setTimeout(enhanceThirdPartyPincodeWidgets, 350);
		window.setTimeout(enhanceThirdPartyPincodeWidgets, 1200);

		// Modal Open / Close handling.
		var modal = document.getElementById('nl-pincode-modal');
		var closeBtn = modal ? modal.querySelector('[data-nl-pin-close]') : null;
		var backdrop = document.querySelector('[data-nl-backdrop]');

		function openModal() {
			if (!modal) return;
			modal.classList.add('is-open');
			modal.setAttribute('aria-hidden', 'false');
			if (backdrop) {
				backdrop.classList.add('is-open');
				backdrop.setAttribute('aria-hidden', 'false');
			}
			document.body.classList.add('nl-overlay-locked');
			var mInput = modal.querySelector('[data-nl-pin-input]');
			if (mInput) {
				window.setTimeout(function () {
					mInput.focus();
				}, 160);
			}
		}

		function closeModal() {
			if (!modal) return;
			modal.classList.remove('is-open');
			modal.setAttribute('aria-hidden', 'true');
			if (backdrop && !document.querySelector('.nl-quickview-modal.is-open, .nl-drawer-cart.is-open')) {
				backdrop.classList.remove('is-open');
				backdrop.setAttribute('aria-hidden', 'true');
			}
			document.body.classList.remove('nl-overlay-locked');
		}

		document.addEventListener('click', function (event) {
			var openTrigger = event.target.closest ? event.target.closest('[data-nl-pin-open]') : null;
			if (openTrigger) {
				event.preventDefault();
				openModal();
			}
		});

		if (closeBtn) {
			closeBtn.addEventListener('click', closeModal);
		}
		if (modal) {
			modal.addEventListener('click', function (event) {
				if (event.target === modal) {
					closeModal();
				}
			});
		}
		if (backdrop) {
			backdrop.addEventListener('click', closeModal);
		}
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && modal && modal.classList.contains('is-open')) {
				closeModal();
			}
		});
	});
})();
