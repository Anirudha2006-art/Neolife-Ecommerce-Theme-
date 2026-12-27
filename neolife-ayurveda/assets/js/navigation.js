/**
 * NeoLives Mart Enterprise — Navigation, Mega Menu, Predictive Search,
 * Slide-Out Mini-Cart Drawer, Mobile Accordion & EN/Kannada Language Switch
 * Pure vanilla JavaScript. Zero external libraries. Zero global conflicts.
 */
(function () {
	'use strict';

	var STORAGE_LANG = 'nl_store_lang';
	var STORAGE_ANNOUNCE = 'nl_announcement_dismissed';
	var storeConfig = window.neolifeStore || {};

	function applyLanguage(lang) {
		var target = lang === 'kn' ? 'kn' : 'en';
		document.documentElement.setAttribute('data-nl-lang', target);

		document.querySelectorAll('[data-nl-set-lang]').forEach(function (btn) {
			var active = btn.getAttribute('data-nl-set-lang') === target;
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-pressed', String(active));
		});

		document.querySelectorAll('[data-nl-en][data-nl-kn]').forEach(function (el) {
			el.textContent = el.getAttribute(target === 'kn' ? 'data-nl-kn' : 'data-nl-en') || '';
		});

		if (window.NeoLifeKn && typeof window.NeoLifeKn.apply === 'function') {
			window.NeoLifeKn.apply(target);
		}

		try {
			window.localStorage.setItem(STORAGE_LANG, target);
		} catch (e) {
			// Ignore storage restrictions.
		}
	}

	function escapeHtml(str) {
		var div = document.createElement('div');
		div.textContent = str == null ? '' : String(str);
		return div.innerHTML;
	}

	document.addEventListener('DOMContentLoaded', function () {
		var backdrop = document.querySelector('[data-nl-backdrop]');
		var mobileNav = document.getElementById('nl-mobile-nav');
		var menuBtn = document.querySelector('[data-nl-menu-toggle]');
		var searchBtn = document.querySelector('[data-nl-search-toggle]');
		var searchBar = document.getElementById('nl-search-bar');
		var megaBtn = document.querySelector('[data-nl-mega-toggle]');
		var megaMenu = document.getElementById('nl-mega-menu');
		var cartDrawer = document.getElementById('nl-drawer-cart');
		var cartToggles = document.querySelectorAll('[data-nl-cart-toggle]');
		var cartCloseBtn = document.querySelector('[data-nl-cart-close]');
		var qvModal = document.getElementById('nl-quickview-modal');
		var qvCloseBtn = document.querySelector('[data-nl-qv-close]');

		function syncBackdrop() {
			var open = (cartDrawer && cartDrawer.classList.contains('is-open')) ||
				(qvModal && qvModal.classList.contains('is-open'));
			if (backdrop) {
				backdrop.classList.toggle('is-open', open);
				backdrop.setAttribute('aria-hidden', String(!open));
			}
			document.body.classList.toggle('nl-overlay-locked', open || (mobileNav && mobileNav.classList.contains('is-open')));
		}

		function closeMegaMenu() {
			if (megaMenu && !megaMenu.hidden) {
				megaMenu.hidden = true;
			}
			if (megaBtn) {
				megaBtn.setAttribute('aria-expanded', 'false');
			}
		}

		function closeCartDrawer() {
			if (cartDrawer) {
				cartDrawer.classList.remove('is-open');
				cartDrawer.setAttribute('aria-hidden', 'true');
			}
			cartToggles.forEach(function (t) {
				t.setAttribute('aria-expanded', 'false');
			});
			syncBackdrop();
		}

		function openCartDrawer() {
			if (!cartDrawer) {
				return;
			}
			closeMegaMenu();
			if (qvModal && qvModal.classList.contains('is-open')) {
				qvModal.classList.remove('is-open');
				qvModal.setAttribute('aria-hidden', 'true');
			}
			cartDrawer.classList.add('is-open');
			cartDrawer.setAttribute('aria-hidden', 'false');
			cartToggles.forEach(function (t) {
				t.setAttribute('aria-expanded', 'true');
			});
			syncBackdrop();
		}

		function closeQuickView() {
			if (qvModal) {
				qvModal.classList.remove('is-open');
				qvModal.setAttribute('aria-hidden', 'true');
			}
			syncBackdrop();
		}

		function closeAllSearchDropdowns() {
			document.querySelectorAll('[data-nl-search-results]').forEach(function (box) {
				box.hidden = true;
			});
		}

		// 1. Dismissible announcement bar.
		var announcement = document.getElementById('nl-announcement');
		var dismissBtn = document.querySelector('[data-nl-dismiss-announcement]');
		if (announcement) {
			try {
				if (window.sessionStorage.getItem(STORAGE_ANNOUNCE) === '1') {
					announcement.classList.add('is-dismissed');
				}
			} catch (e) {
				// Ignore storage restrictions.
			}
			if (dismissBtn) {
				dismissBtn.addEventListener('click', function () {
					announcement.classList.add('is-dismissed');
					try {
						window.sessionStorage.setItem(STORAGE_ANNOUNCE, '1');
					} catch (e) {
						// Ignore storage restrictions.
					}
				});
			}
		}

		// 2. Dynamic Mega Menu (hover + click + outside click).
		if (megaBtn && megaMenu) {
			megaBtn.addEventListener('click', function (e) {
				e.stopPropagation();
				var isOpen = !megaMenu.hidden;
				megaMenu.hidden = isOpen;
				megaBtn.setAttribute('aria-expanded', String(!isOpen));
			});
			megaBtn.addEventListener('mouseenter', function () {
				if (window.innerWidth > 1024) {
					megaMenu.hidden = false;
					megaBtn.setAttribute('aria-expanded', 'true');
				}
			});
			var headerEl = document.getElementById('masthead');
			if (headerEl) {
				headerEl.addEventListener('mouseleave', function () {
					if (window.innerWidth > 1024) {
						closeMegaMenu();
					}
				});
			}
		}

		// 3. Mobile navigation drawer.
		if (menuBtn && mobileNav) {
			menuBtn.addEventListener('click', function () {
				var expanded = menuBtn.getAttribute('aria-expanded') === 'true';
				menuBtn.setAttribute('aria-expanded', String(!expanded));
				mobileNav.classList.toggle('is-open');
				syncBackdrop();
			});
		}

		// 4. Mobile category accordions.
		document.querySelectorAll('[data-nl-acc-toggle]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var li = btn.closest('li');
				var sub = li ? li.querySelector('.nl-mobile-subcats') : null;
				if (!sub) {
					return;
				}
				var expanded = btn.getAttribute('aria-expanded') === 'true';
				btn.setAttribute('aria-expanded', String(!expanded));
				sub.hidden = expanded;
			});
		});

		// 5. Desktop expandable search bar.
		if (searchBtn && searchBar) {
			searchBtn.addEventListener('click', function () {
				closeMegaMenu();
				var expanded = searchBtn.getAttribute('aria-expanded') === 'true';
				searchBtn.setAttribute('aria-expanded', String(!expanded));
				searchBar.classList.toggle('is-open');
				if (!expanded) {
					var input = searchBar.querySelector('input[type="search"]');
					if (input) {
						input.focus();
					}
				}
			});
		}

		// 6. Predictive AJAX Live Search.
		if (storeConfig.ajaxUrl && storeConfig.nonce && storeConfig.isWcActive) {
			document.querySelectorAll('[data-nl-live-search]').forEach(function (wrap) {
				var input = wrap.querySelector('input[type="search"]');
				var resultsBox = wrap.querySelector('[data-nl-search-results]');
				if (!input || !resultsBox) {
					return;
				}
				var debounceTimer = null;
				var lastQuery = '';

				input.addEventListener('input', function () {
					var q = input.value.trim();
					window.clearTimeout(debounceTimer);

					if (q.length < 2) {
						resultsBox.hidden = true;
						resultsBox.innerHTML = '';
						lastQuery = '';
						return;
					}

					if (q === lastQuery) {
						resultsBox.hidden = false;
						return;
					}

					debounceTimer = window.setTimeout(function () {
						lastQuery = q;
						resultsBox.hidden = false;
						resultsBox.innerHTML = '<div class="nl-search-state">' + escapeHtml((storeConfig.i18n && storeConfig.i18n.searching) || 'Searching…') + '</div>';

						var url = storeConfig.ajaxUrl + '?action=neolife_live_search&nonce=' + encodeURIComponent(storeConfig.nonce) + '&q=' + encodeURIComponent(q);

						window.fetch(url, { credentials: 'same-origin' })
							.then(function (res) {
								return res.json();
							})
							.then(function (payload) {
								if (!payload || !payload.success || !payload.data || !Array.isArray(payload.data.items)) {
									resultsBox.innerHTML = '<div class="nl-search-state">' + escapeHtml((storeConfig.i18n && storeConfig.i18n.noResults) || 'No matching products found.') + '</div>';
									return;
								}
								var items = payload.data.items;
								if (!items.length) {
									resultsBox.innerHTML = '<div class="nl-search-state">' + escapeHtml((storeConfig.i18n && storeConfig.i18n.noResults) || 'No matching products found.') + '</div>';
									return;
								}

								var html = items.map(function (item) {
									return '<a class="nl-search-item" href="' + escapeHtml(item.url) + '">' +
										'<img src="' + escapeHtml(item.image) + '" alt="' + escapeHtml(item.title) + '" loading="lazy">' +
										'<span class="nl-search-item__info">' +
										(item.category ? '<span class="nl-search-item__cat">' + escapeHtml(item.category) + '</span>' : '') +
										'<span class="nl-search-item__title">' + escapeHtml(item.title) + '</span>' +
										'</span>' +
										'<span class="nl-search-item__price">' + (item.price_html || '') + '</span>' +
										'</a>';
								}).join('');

								html += '<a class="nl-search-view-all" href="' + escapeHtml(payload.data.view_all) + '">' +
									escapeHtml((storeConfig.i18n && storeConfig.i18n.viewAll) || 'View all matching results') + ' →</a>';

								resultsBox.innerHTML = html;
							})
							.catch(function () {
								resultsBox.hidden = true;
							});
					}, 260);
				});
			});
		}

		// 7. Slide-out Mini-Cart Drawer triggers.
		cartToggles.forEach(function (toggle) {
			toggle.addEventListener('click', function (e) {
				if (cartDrawer && !document.body.classList.contains('woocommerce-cart') && !document.body.classList.contains('woocommerce-checkout')) {
					e.preventDefault();
					openCartDrawer();
				}
			});
		});

		if (cartCloseBtn) {
			cartCloseBtn.addEventListener('click', closeCartDrawer);
		}
		if (qvCloseBtn) {
			qvCloseBtn.addEventListener('click', closeQuickView);
		}
		if (backdrop) {
			backdrop.addEventListener('click', function () {
				closeCartDrawer();
				closeQuickView();
			});
		}

		// Open drawer automatically when WooCommerce triggers AJAX add to cart (jQuery event safe check).
		if (window.jQuery && cartDrawer) {
			window.jQuery(document.body).on('added_to_cart', function () {
				openCartDrawer();
			});
		}

		// 8. Global outside click & Escape key handling.
		document.addEventListener('click', function (e) {
			if (megaMenu && !megaMenu.hidden && !megaMenu.contains(e.target) && (!megaBtn || !megaBtn.contains(e.target))) {
				closeMegaMenu();
			}
			if (!e.target.closest || !e.target.closest('[data-nl-live-search]')) {
				closeAllSearchDropdowns();
			}
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape') {
				closeMegaMenu();
				closeCartDrawer();
				closeQuickView();
				closeAllSearchDropdowns();
				if (searchBar && searchBar.classList.contains('is-open')) {
					searchBar.classList.remove('is-open');
					if (searchBtn) {
						searchBtn.setAttribute('aria-expanded', 'false');
					}
				}
				if (mobileNav && mobileNav.classList.contains('is-open')) {
					mobileNav.classList.remove('is-open');
					if (menuBtn) {
						menuBtn.setAttribute('aria-expanded', 'false');
					}
					syncBackdrop();
				}
			}
		});

		// 9. Lightweight EN / Kannada toggle (used when WPML/Polylang are not active).
		var langButtons = document.querySelectorAll('[data-nl-set-lang]');
		if (langButtons.length) {
			var initialLang = document.documentElement.getAttribute('data-nl-lang') || 'en';
			try {
				var saved = window.localStorage.getItem(STORAGE_LANG);
				if (saved === 'en' || saved === 'kn') {
					initialLang = saved;
				}
			} catch (e) {
				// Ignore storage errors.
			}
			applyLanguage(initialLang);

			langButtons.forEach(function (btn) {
				btn.addEventListener('click', function () {
					applyLanguage(btn.getAttribute('data-nl-set-lang') || 'en');
				});
			});
		}
	});
})();
