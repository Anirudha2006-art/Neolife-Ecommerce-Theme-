/**
 * NeoLives Mart Enterprise — Shop Interactions, Quick View Modal,
 * Grid/List View Toggle, Mobile Filter Drawer & Sticky Mobile PDP Bar
 * Pure vanilla JavaScript. Zero global pollution.
 */
(function () {
	'use strict';

	var VIEW_KEY = 'nl_shop_view_mode';
	var cfg = window.neolifeShop || window.neolifeStore || {};

	document.addEventListener('DOMContentLoaded', function () {
		// 1. Quick View Modal AJAX fetch.
		var qvModal = document.getElementById('nl-quickview-modal');
		var qvBody = qvModal ? qvModal.querySelector('[data-nl-qv-body]') : null;
		var backdrop = document.querySelector('[data-nl-backdrop]');

		function setQvState(message) {
			if (!qvBody) {
				return;
			}
			while (qvBody.firstChild) {
				qvBody.removeChild(qvBody.firstChild);
			}
			var div = document.createElement('div');
			div.className = 'nl-search-state';
			div.textContent = message;
			qvBody.appendChild(div);
		}

		function openQuickView(productId) {
			if (!qvModal || !qvBody || !cfg.ajaxUrl || !cfg.nonce) {
				return;
			}
			setQvState((cfg.i18n && cfg.i18n.loading) || 'Loading product details…');
			qvModal.classList.add('is-open');
			qvModal.setAttribute('aria-hidden', 'false');
			if (backdrop) {
				backdrop.classList.add('is-open');
				backdrop.setAttribute('aria-hidden', 'false');
			}
			document.body.classList.add('nl-overlay-locked');

			var url = cfg.ajaxUrl + '?action=neolife_quick_view&nonce=' + encodeURIComponent(cfg.nonce) + '&product_id=' + encodeURIComponent(productId);
			window.fetch(url, { credentials: 'same-origin' })
				.then(function (res) {
					return res.json();
				})
				.then(function (payload) {
					if (payload && payload.success && payload.data && payload.data.html) {
						qvBody.innerHTML = payload.data.html;
					} else {
						setQvState((cfg.i18n && cfg.i18n.errorLoad) || 'Unable to load product preview.');
					}
				})
				.catch(function () {
					setQvState((cfg.i18n && cfg.i18n.errorLoad) || 'Unable to load product preview.');
				});
		}

		document.addEventListener('click', function (event) {
			var trigger = event.target.closest ? event.target.closest('[data-nl-quick-view]') : null;
			if (!trigger) {
				return;
			}
			event.preventDefault();
			event.stopPropagation();
			var pid = trigger.getAttribute('data-nl-quick-view');
			if (pid) {
				openQuickView(pid);
			}
		});

		// 2. Grid / List View Switcher (persisted in localStorage).
		var shopRoot = document.querySelector('[data-nl-shop-root]');
		var viewBtns = document.querySelectorAll('[data-nl-shop-view]');
		if (shopRoot && viewBtns.length) {
			function setViewMode(mode) {
				var target = mode === 'list' ? 'list' : 'grid';
				shopRoot.classList.toggle('is-list-view', target === 'list');
				viewBtns.forEach(function (b) {
					var active = b.getAttribute('data-nl-shop-view') === target;
					b.classList.toggle('is-active', active);
					b.setAttribute('aria-pressed', String(active));
				});
				try {
					window.localStorage.setItem(VIEW_KEY, target);
				} catch (e) {
					// Ignore storage restrictions.
				}
			}

			var initialView = 'grid';
			try {
				var stored = window.localStorage.getItem(VIEW_KEY);
				if (stored === 'list' || stored === 'grid') {
					initialView = stored;
				}
			} catch (e) {
				// Ignore storage restrictions.
			}
			setViewMode(initialView);

			viewBtns.forEach(function (btn) {
				btn.addEventListener('click', function () {
					setViewMode(btn.getAttribute('data-nl-shop-view') || 'grid');
				});
			});
		}

		// 3. Mobile Shop Filter Drawer.
		var sidebar = document.getElementById('nl-shop-sidebar');
		var openFilterBtn = document.querySelector('[data-nl-filter-open]');
		var closeFilterBtn = document.querySelector('[data-nl-filter-close]');

		function closeFilters() {
			if (sidebar) {
				sidebar.classList.remove('is-open');
			}
			if (openFilterBtn) {
				openFilterBtn.setAttribute('aria-expanded', 'false');
			}
			document.body.classList.remove('nl-overlay-locked');
		}

		if (openFilterBtn && sidebar) {
			openFilterBtn.addEventListener('click', function () {
				sidebar.classList.add('is-open');
				openFilterBtn.setAttribute('aria-expanded', 'true');
				document.body.classList.add('nl-overlay-locked');
			});
		}
		if (closeFilterBtn) {
			closeFilterBtn.addEventListener('click', closeFilters);
		}
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && sidebar && sidebar.classList.contains('is-open')) {
				closeFilters();
			}
		});

		// 4. Sticky Mobile Single Product Add to Cart button scrolls/clicks native form.
		var stickyPdpBtns = document.querySelectorAll('[data-nl-scroll-cart]');
		stickyPdpBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				var cartForm = document.querySelector('form.cart');
				if (cartForm) {
					cartForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
				}
			});
		});

		// 4b. Single Product Page "Buy Now" flag & variable-product state sync.
		var cartForm = document.querySelector('form.cart');
		if (cartForm) {
			var addBtn = cartForm.querySelector('.single_add_to_cart_button');
			var buyNowBtn = cartForm.querySelector('[data-nl-buy-now]');
			var buyNowFlag = cartForm.querySelector('[data-nl-buy-now-flag]');

			function syncBuyNowState() {
				if (!addBtn || !buyNowBtn) {
					return;
				}
				var isDisabled = addBtn.disabled || addBtn.classList.contains('disabled') || addBtn.classList.contains('wc-variation-selection-needed');
				buyNowBtn.classList.toggle('disabled', isDisabled);
				buyNowBtn.classList.toggle('wc-variation-selection-needed', addBtn.classList.contains('wc-variation-selection-needed'));
				buyNowBtn.setAttribute('aria-disabled', isDisabled ? 'true' : 'false');
			}

			if (addBtn) {
				addBtn.addEventListener('click', function () {
					if (buyNowFlag) {
						buyNowFlag.value = '0';
					}
				});
			}

			if (buyNowBtn) {
				buyNowBtn.addEventListener('click', function (event) {
					if (addBtn && (addBtn.disabled || addBtn.classList.contains('disabled') || addBtn.classList.contains('wc-variation-selection-needed'))) {
						event.preventDefault();
						addBtn.click();
						return;
					}
					if (buyNowFlag) {
						buyNowFlag.value = '1';
					}
				});

				syncBuyNowState();
				if (addBtn && typeof window.MutationObserver === 'function') {
					var observer = new window.MutationObserver(syncBuyNowState);
					observer.observe(addBtn, { attributes: true, attributeFilter: ['class', 'disabled'] });
				}
				if (window.jQuery) {
					window.jQuery(cartForm).on('found_variation show_variation hide_variation reset_data woocommerce_variation_has_changed', function () {
						window.setTimeout(syncBuyNowState, 0);
					});
				}
			}

			// 4c. Tactile +/- Quantity Stepper wrapping native WooCommerce qty input.
			var qtyWraps = cartForm.querySelectorAll('.quantity');
			qtyWraps.forEach(function (qtyWrap) {
				if (qtyWrap.classList.contains('nl-qty-stepper')) {
					return;
				}
				var input = qtyWrap.querySelector('input.qty');
				if (!input || input.type === 'hidden') {
					return;
				}
				qtyWrap.classList.add('nl-qty-stepper');

				var minusBtn = document.createElement('button');
				minusBtn.type = 'button';
				minusBtn.className = 'nl-qty-btn nl-qty-btn--minus';
				minusBtn.setAttribute('aria-label', 'Decrease quantity');
				minusBtn.textContent = '−';

				var plusBtn = document.createElement('button');
				plusBtn.type = 'button';
				plusBtn.className = 'nl-qty-btn nl-qty-btn--plus';
				plusBtn.setAttribute('aria-label', 'Increase quantity');
				plusBtn.textContent = '+';

				qtyWrap.insertBefore(minusBtn, input);
				qtyWrap.appendChild(plusBtn);

				function stepQty(dir) {
					var step = parseFloat(input.getAttribute('step') || '1') || 1;
					var min = parseFloat(input.getAttribute('min') || '1');
					var maxAttr = input.getAttribute('max');
					var max = maxAttr && maxAttr !== '' ? parseFloat(maxAttr) : Infinity;
					var curr = parseFloat(input.value || '1');
					if (isNaN(curr)) {
						curr = isNaN(min) ? 1 : min;
					}
					var next = curr + dir * step;
					if (!isNaN(min)) {
						next = Math.max(min, next);
					}
					if (next > max) {
						next = max;
					}
					input.value = String(next);
					input.dispatchEvent(new Event('input', { bubbles: true }));
					input.dispatchEvent(new Event('change', { bubbles: true }));
				}

				minusBtn.addEventListener('click', function () {
					stepQty(-1);
				});
				plusBtn.addEventListener('click', function () {
					stepQty(1);
				});
			});
		}

		// 4d. Share Product button (Web Share API with clipboard fallback + toast).
		document.querySelectorAll('[data-nl-share-url]').forEach(function (shareBtn) {
			shareBtn.addEventListener('click', function () {
				var shareUrl = shareBtn.getAttribute('data-nl-share-url') || window.location.href;
				var shareTitle = shareBtn.getAttribute('data-nl-share-title') || document.title;

				function emitToast(msg) {
					document.dispatchEvent(new CustomEvent('neolife:toast', { detail: { message: msg } }));
				}

				if (navigator.share) {
					navigator.share({ title: shareTitle, url: shareUrl }).catch(function () {
						// User canceled share sheet.
					});
					return;
				}
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(shareUrl).then(function () {
						emitToast('Product link copied to clipboard');
					}).catch(function () {
						emitToast('Share link: ' + shareUrl);
					});
				} else {
					emitToast('Share link: ' + shareUrl);
				}
			});
		});

		// 5. Moving Auto-Slide Single Product Gallery (works natively with WooCommerce FlexSlider thumbnails).
		var galleryWrap = document.querySelector('.woocommerce div.product div.images');
		if (galleryWrap) {
			var thumbs = galleryWrap.querySelectorAll('ol.flex-control-thumbs li img');
			var total = thumbs.length;
			var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			if (total > 1) {
				var current = 0;
				var playing = !prefersReduced;
				var hovered = false;
				var intervalMs = 4000;
				var timerId = null;

				var toolbar = document.createElement('div');
				toolbar.className = 'nl-gallery-toolbar';
				var counter = document.createElement('span');
				counter.className = 'nl-gallery-counter';
				counter.textContent = '1 / ' + total;
				var playBtn = document.createElement('button');
				playBtn.type = 'button';
				playBtn.className = 'nl-gallery-play';
				playBtn.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
				playBtn.textContent = playing ? '❚❚' : '▶';
				toolbar.appendChild(counter);
				toolbar.appendChild(playBtn);
				galleryWrap.appendChild(toolbar);

				var navWrap = document.createElement('div');
				navWrap.className = 'nl-gallery-nav-wrap';
				var prevBtn = document.createElement('button');
				prevBtn.type = 'button';
				prevBtn.className = 'nl-gallery-arrow';
				prevBtn.setAttribute('aria-label', 'Previous product image');
				prevBtn.textContent = '\u2039';
				var nextBtn = document.createElement('button');
				nextBtn.type = 'button';
				nextBtn.className = 'nl-gallery-arrow';
				nextBtn.setAttribute('aria-label', 'Next product image');
				nextBtn.textContent = '\u203A';
				navWrap.appendChild(prevBtn);
				navWrap.appendChild(nextBtn);
				galleryWrap.appendChild(navWrap);

				var progress = document.createElement('div');
				progress.className = 'nl-gallery-progress';
				var progressFill = document.createElement('div');
				progressFill.className = 'nl-gallery-progress__fill';
				progress.appendChild(progressFill);
				galleryWrap.appendChild(progress);

				function resetBar() {
					progressFill.style.animation = 'none';
					void progressFill.offsetWidth;
					progressFill.style.animation = playing && !hovered ? 'nlPdpBarFill ' + intervalMs + 'ms linear forwards' : 'none';
				}

				function showSlide(index) {
					current = (index + total) % total;
					var targetThumb = thumbs[current];
					if (targetThumb) {
						targetThumb.click();
					}
					counter.textContent = (current + 1) + ' / ' + total;
					resetBar();
				}

				function startTimer() {
					if (timerId) {
						window.clearInterval(timerId);
						timerId = null;
					}
					if (playing && !hovered) {
						timerId = window.setInterval(function () {
							showSlide(current + 1);
						}, intervalMs);
					}
					resetBar();
				}

				prevBtn.addEventListener('click', function (e) {
					e.preventDefault();
					showSlide(current - 1);
					startTimer();
				});
				nextBtn.addEventListener('click', function (e) {
					e.preventDefault();
					showSlide(current + 1);
					startTimer();
				});
				playBtn.addEventListener('click', function (e) {
					e.preventDefault();
					playing = !playing;
					playBtn.textContent = playing ? '❚❚' : '▶';
					playBtn.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
					startTimer();
				});

				thumbs.forEach(function (thumb, idx) {
					thumb.addEventListener('click', function () {
						current = idx;
						counter.textContent = (current + 1) + ' / ' + total;
						resetBar();
					});
				});

				galleryWrap.addEventListener('mouseenter', function () {
					hovered = true;
					startTimer();
				});
				galleryWrap.addEventListener('mouseleave', function () {
					hovered = false;
					startTimer();
				});

				startTimer();
			}
		}
	});
})();
