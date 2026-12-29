/**
 * NeoLives Mart Enterprise — Storefront Animations, Smooth Scroll & Carousel
 * Pure vanilla JavaScript. Respects prefers-reduced-motion. Zero plugin conflicts.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		// 1. Smooth anchor scrolling strictly for storefront jump links.
		document.querySelectorAll('a[href="#bestsellers"], a[href="#featured-products"], a[href="#new-arrivals"], a[href="#special-offers"], a[href="#primary"]').forEach(function (link) {
			link.addEventListener('click', function (event) {
				var id = link.getAttribute('href');
				if (!id || id.length < 2) {
					return;
				}
				var target = document.querySelector(id);
				if (target) {
					event.preventDefault();
					target.scrollIntoView({ behavior: 'smooth', block: 'start' });
				}
			});
		});

		// 2. Horizontal scroll-snap carousels with prev/next buttons & keyboard navigation.
		document.querySelectorAll('[data-nl-carousel-controls]').forEach(function (controls) {
			var trackId = controls.getAttribute('data-nl-carousel-controls');
			var track = trackId ? document.getElementById(trackId) : null;
			if (!track) {
				return;
			}
			var prevBtn = controls.querySelector('[data-nl-dir="prev"]');
			var nextBtn = controls.querySelector('[data-nl-dir="next"]');

			function updateButtons() {
				var maxScroll = track.scrollWidth - track.clientWidth - 2;
				if (prevBtn) {
					prevBtn.disabled = track.scrollLeft <= 2;
				}
				if (nextBtn) {
					nextBtn.disabled = track.scrollLeft >= maxScroll;
				}
			}

			function scrollStep(direction) {
				var firstCard = track.querySelector('.nl-carousel-item');
				var step = firstCard ? firstCard.getBoundingClientRect().width + 24 : track.clientWidth * 0.8;
				track.scrollBy({
					left: direction === 'next' ? step : -step,
					behavior: 'smooth'
				});
			}

			if (prevBtn) {
				prevBtn.addEventListener('click', function () {
					scrollStep('prev');
				});
			}
			if (nextBtn) {
				nextBtn.addEventListener('click', function () {
					scrollStep('next');
				});
			}

			track.addEventListener('keydown', function (event) {
				if (event.key === 'ArrowRight') {
					scrollStep('next');
				} else if (event.key === 'ArrowLeft') {
					scrollStep('prev');
				}
			});

			track.addEventListener('scroll', updateButtons, { passive: true });
			window.addEventListener('resize', updateButtons);
			updateButtons();
		});

		// 3. Scroll-triggered staggered section reveals (progressive enhancement).
		var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		var revealNodes = document.querySelectorAll('[data-nl-reveal], [data-nl-stagger]');

		if (revealNodes.length) {
			function revealAll() {
				revealNodes.forEach(function (node) {
					node.classList.add('is-visible');
				});
			}

			if (prefersReduced || !('IntersectionObserver' in window)) {
				revealAll();
			} else {
				try {
					var revealArr = Array.prototype.slice.call(revealNodes);
					var observer = new IntersectionObserver(
						function (entries, obs) {
							entries.forEach(function (entry) {
								if (entry.isIntersecting) {
									entry.target.classList.add('is-visible');
									obs.unobserve(entry.target);
								}
							});
						},
						{ threshold: 0.06, rootMargin: '0px 0px -36px 0px' }
					);

					function revealInViewport() {
						var vh = window.innerHeight || document.documentElement.clientHeight;
						for (var idx = 0; idx < revealArr.length; idx++) {
							var node = revealArr[idx];
							if (node.classList.contains('is-visible')) {
								continue;
							}
							var rect = node.getBoundingClientRect();
							if (rect.top < vh * 0.94 && rect.bottom > -40) {
								node.classList.add('is-visible');
								observer.unobserve(node);
							}
						}
					}

					document.documentElement.classList.add('nl-anim-ready');

					revealArr.forEach(function (node) {
						observer.observe(node);
					});

					// Reveal elements currently in view on initial paint, leaving below-the-fold ready to animate on scroll.
					window.requestAnimationFrame(revealInViewport);
					window.setTimeout(revealInViewport, 800);

					// Scroll/resize fallback ensures smooth reveals even inside Customizer iframes or fast jumps.
					var revealTick = false;
					function onRevealScroll() {
						if (!revealTick) {
							revealTick = true;
							window.requestAnimationFrame(function () {
								revealTick = false;
								revealInViewport();
							});
						}
					}
					window.addEventListener('scroll', onRevealScroll, { passive: true });
					window.addEventListener('resize', onRevealScroll, { passive: true });
				} catch (err) {
					document.documentElement.classList.remove('nl-anim-ready');
					revealAll();
				}
			}
		}

		// 4. Unified rAF scroll handler: reading progress bar, header shadow, subtle parallax & Back to Top ring.
		var progressBar = document.querySelector('[data-nl-scroll-progress]');
		var headerEl = document.getElementById('masthead');
		var backToTop = document.querySelector('[data-nl-back-to-top]');
		var topRing = document.querySelector('[data-nl-top-ring]');
		var parallaxNodes = prefersReduced ? [] : Array.prototype.slice.call(document.querySelectorAll('[data-nl-parallax]'));
		var ringCircumference = 125.66;
		var ticking = false;

		function updateScrollUI() {
			ticking = false;
			var scrollY = window.scrollY || window.pageYOffset || 0;
			var docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
			var ratio = Math.min(1, Math.max(0, scrollY / docHeight));

			if (progressBar) {
				progressBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
			}
			if (headerEl) {
				headerEl.classList.toggle('is-scrolled', scrollY > 36);
			}
			if (backToTop) {
				backToTop.hidden = scrollY < 380;
			}
			if (topRing) {
				topRing.style.strokeDashoffset = (ringCircumference * (1 - ratio)).toFixed(2);
			}
			if (parallaxNodes.length) {
				for (var i = 0; i < parallaxNodes.length; i++) {
					var el = parallaxNodes[i];
					var speed = parseFloat(el.getAttribute('data-nl-parallax') || '0.05');
					var offset = Math.max(-28, Math.min(28, scrollY * speed));
					el.style.transform = 'translate3d(0, ' + offset.toFixed(2) + 'px, 0)';
				}
			}
		}

		window.addEventListener('scroll', function () {
			if (!ticking) {
				ticking = true;
				window.requestAnimationFrame(updateScrollUI);
			}
		}, { passive: true });
		window.addEventListener('resize', updateScrollUI, { passive: true });
		updateScrollUI();

		if (backToTop) {
			backToTop.addEventListener('click', function () {
				window.scrollTo({ top: 0, behavior: 'smooth' });
			});
		}

		// 5. Google & Store Reviews source filter tabs.
		var filterBar = document.querySelector('[data-nl-review-filters]');
		var reviewGrid = document.querySelector('[data-nl-review-grid]');
		if (filterBar && reviewGrid) {
			var filterBtns = filterBar.querySelectorAll('[data-nl-filter]');
			var reviewCards = reviewGrid.querySelectorAll('[data-nl-review-source]');
			filterBtns.forEach(function (btn) {
				btn.addEventListener('click', function () {
					var target = btn.getAttribute('data-nl-filter') || 'all';
					filterBtns.forEach(function (b) {
						var active = b === btn;
						b.classList.toggle('is-active', active);
						b.setAttribute('aria-selected', active ? 'true' : 'false');
					});
					reviewCards.forEach(function (card) {
						var src = card.getAttribute('data-nl-review-source');
						card.classList.toggle('is-hidden', target !== 'all' && src !== target);
					});
				});
			});
		}

		// 6. Interactive star rating picker & AJAX Write-a-Review form submission.
		document.querySelectorAll('[data-nl-review-form]').forEach(function (form) {
			var ratingInput = form.querySelector('input[name="rating"]');
			var starBtns = form.querySelectorAll('[data-nl-star]');
			var statusEl = form.querySelector('[data-nl-review-status]');
			var submitBtn = form.querySelector('button[type="submit"]');

			function paintStars(val) {
				starBtns.forEach(function (btn) {
					var starVal = parseInt(btn.getAttribute('data-nl-star') || '0', 10);
					btn.classList.toggle('is-filled', starVal <= val);
					btn.setAttribute('aria-checked', starVal === val ? 'true' : 'false');
				});
			}

			starBtns.forEach(function (btn) {
				btn.addEventListener('click', function () {
					var val = parseInt(btn.getAttribute('data-nl-star') || '5', 10);
					if (ratingInput) {
						ratingInput.value = String(val);
					}
					paintStars(val);
				});
			});
			paintStars(ratingInput ? parseInt(ratingInput.value || '5', 10) : 5);

			form.addEventListener('submit', function (event) {
				event.preventDefault();
				if (!statusEl) {
					return;
				}
				var storeCfg = window.neolifeStore || null;
				if (!storeCfg || !storeCfg.ajaxUrl || !storeCfg.nonce) {
					statusEl.textContent = 'Review submission endpoint is unavailable right now.';
					statusEl.className = 'nl-review-form__status is-error';
					return;
				}

				var formData = new FormData(form);
				formData.append('action', 'neolife_submit_review');
				formData.append('nonce', storeCfg.nonce);

				if (submitBtn) {
					submitBtn.disabled = true;
				}
				statusEl.textContent = (storeCfg.i18n && storeCfg.i18n.reviewSending) || 'Submitting your review…';
				statusEl.className = 'nl-review-form__status';

				fetch(storeCfg.ajaxUrl, {
					method: 'POST',
					credentials: 'same-origin',
					body: formData
				})
					.then(function (res) {
						return res.json();
					})
					.then(function (payload) {
						var msg = (payload && payload.data && payload.data.message) ? payload.data.message : '';
						if (payload && payload.success) {
							statusEl.textContent = msg || 'Thank you! Your review has been submitted for moderation.';
							statusEl.className = 'nl-review-form__status is-success';
							form.reset();
							if (ratingInput) {
								ratingInput.value = '5';
							}
							paintStars(5);
						} else {
							statusEl.textContent = msg || ((storeCfg.i18n && storeCfg.i18n.reviewError) || 'Please check all required fields.');
							statusEl.className = 'nl-review-form__status is-error';
						}
					})
					.catch(function () {
						statusEl.textContent = (storeCfg.i18n && storeCfg.i18n.reviewError) || 'Unable to submit review right now.';
						statusEl.className = 'nl-review-form__status is-error';
					})
					.finally(function () {
						if (submitBtn) {
							submitBtn.disabled = false;
						}
					});
			});
		});

		// 7. Emerald-and-Gold Toast Notifications (safe DOM construction, zero innerHTML).
		var toastStack = null;
		function ensureToastStack() {
			if (!toastStack) {
				toastStack = document.createElement('div');
				toastStack.className = 'nl-toast-stack';
				toastStack.setAttribute('aria-live', 'polite');
				toastStack.setAttribute('aria-atomic', 'false');
				document.body.appendChild(toastStack);
			}
			return toastStack;
		}

		function showToast(message) {
			if (!message) {
				return;
			}
			var stack = ensureToastStack();
			var toast = document.createElement('div');
			toast.className = 'nl-toast';
			toast.setAttribute('role', 'status');

			var dot = document.createElement('span');
			dot.className = 'nl-toast__dot';
			dot.setAttribute('aria-hidden', 'true');

			var text = document.createElement('span');
			text.className = 'nl-toast__text';
			text.textContent = String(message);

			toast.appendChild(dot);
			toast.appendChild(text);
			stack.appendChild(toast);

			window.requestAnimationFrame(function () {
				toast.classList.add('is-visible');
			});

			window.setTimeout(function () {
				toast.classList.remove('is-visible');
				window.setTimeout(function () {
					if (toast.parentNode) {
						toast.parentNode.removeChild(toast);
					}
				}, 280);
			}, 3800);
		}

		window.neolifeShowToast = showToast;
		document.addEventListener('neolife:toast', function (event) {
			if (event && event.detail && event.detail.message) {
				showToast(event.detail.message);
			}
		});

		if (window.jQuery) {
			window.jQuery(document.body).on('added_to_cart', function () {
				showToast('Added to your cart');
			});
		}

		// 8. Press "/" outside inputs to jump smoothly to product search.
		document.addEventListener('keydown', function (event) {
			if (event.key !== '/' || event.ctrlKey || event.metaKey || event.altKey) {
				return;
			}
			var tag = event.target && event.target.tagName ? event.target.tagName.toLowerCase() : '';
			if (tag === 'input' || tag === 'textarea' || tag === 'select' || (event.target && event.target.isContentEditable)) {
				return;
			}
			var searchInput = document.querySelector('input[type="search"], .nl-search-input');
			if (searchInput) {
				event.preventDefault();
				searchInput.focus();
				searchInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
			}
		});
	});
})();
