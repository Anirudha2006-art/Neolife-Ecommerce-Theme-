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

		function openQuickView(productId) {
			if (!qvModal || !qvBody || !cfg.ajaxUrl || !cfg.nonce) {
				return;
			}
			qvBody.innerHTML = '<div class="nl-search-state">' + ((cfg.i18n && cfg.i18n.loading) || 'Loading product details…') + '</div>';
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
						qvBody.innerHTML = '<div class="nl-search-state">' + ((cfg.i18n && cfg.i18n.errorLoad) || 'Unable to load product preview.') + '</div>';
					}
				})
				.catch(function () {
					qvBody.innerHTML = '<div class="nl-search-state">' + ((cfg.i18n && cfg.i18n.errorLoad) || 'Unable to load product preview.') + '</div>';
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
		var stickyPdpBtn = document.querySelector('[data-nl-scroll-cart]');
		if (stickyPdpBtn) {
			stickyPdpBtn.addEventListener('click', function () {
				var cartForm = document.querySelector('form.cart');
				if (cartForm) {
					cartForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
				}
			});
		}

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
				prevBtn.innerHTML = '&#8249;';
				var nextBtn = document.createElement('button');
				nextBtn.type = 'button';
				nextBtn.className = 'nl-gallery-arrow';
				nextBtn.setAttribute('aria-label', 'Next product image');
				nextBtn.innerHTML = '&#8250;';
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
