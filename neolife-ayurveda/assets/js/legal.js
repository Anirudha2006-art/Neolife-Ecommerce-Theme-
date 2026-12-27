/**
 * NeoLife Ayurveda — Legal Centre TOC Builder & Instant Policy Search
 * Pure vanilla JavaScript. Zero external dependencies or plugin conflicts.
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		// 1. Auto-generate Table of Contents from h2 headings on legal policy pages.
		var content = document.querySelector('[data-nl-legal-content]');
		var tocContainers = document.querySelectorAll('[data-nl-toc-list]');

		if (content && tocContainers.length) {
			var headings = content.querySelectorAll('h2');
			if (!headings.length) {
				var mobileDetails = document.querySelector('[data-nl-toc-mobile]');
				var desktopCard = document.querySelector('[data-nl-toc-desktop]');
				if (mobileDetails) mobileDetails.style.display = 'none';
				if (desktopCard) desktopCard.style.display = 'none';
			} else {
				var items = [];
				headings.forEach(function (heading, index) {
					if (!heading.id) {
						var slug = heading.textContent
							.toLowerCase()
							.trim()
							.replace(/[^a-z0-9\s-]/g, '')
							.replace(/\s+/g, '-')
							.slice(0, 60);
						heading.id = slug ? 'sec-' + slug : 'section-' + (index + 1);
					}
					items.push({ id: heading.id, label: heading.textContent.trim() });
				});

				tocContainers.forEach(function (container) {
					var ul = document.createElement('ul');
					ul.className = 'nl-toc-list';
					items.forEach(function (item) {
						var li = document.createElement('li');
						var a = document.createElement('a');
						a.href = '#' + item.id;
						a.textContent = item.label;
						a.addEventListener('click', function (event) {
							var target = document.getElementById(item.id);
							if (target) {
								event.preventDefault();
								target.scrollIntoView({ behavior: 'smooth', block: 'start' });
								if (history.replaceState) {
									history.replaceState(null, '', '#' + item.id);
								}
							}
						});
						li.appendChild(a);
						ul.appendChild(li);
					});
					container.appendChild(ul);
				});

				// Highlight active section while scrolling (desktop TOC).
				if ('IntersectionObserver' in window) {
					var observer = new IntersectionObserver(
						function (entries) {
							entries.forEach(function (entry) {
								if (entry.isIntersecting) {
									var id = entry.target.id;
									document.querySelectorAll('.nl-toc-list a').forEach(function (link) {
										link.classList.toggle('is-active', link.getAttribute('href') === '#' + id);
									});
								}
							});
						},
						{ rootMargin: '-18% 0px -70% 0px', threshold: 0 }
					);
					headings.forEach(function (h) {
						observer.observe(h);
					});
				}
			}
		}

		// 2. Instant search filter on the Legal & Policies landing page.
		var searchInput = document.querySelector('[data-nl-policy-search]');
		if (searchInput) {
			var groups = document.querySelectorAll('[data-nl-policy-group]');
			var emptyState = document.querySelector('[data-nl-policy-empty]');

			searchInput.addEventListener('input', function () {
				var query = searchInput.value.toLowerCase().trim();
				var totalVisible = 0;

				groups.forEach(function (group) {
					var cards = group.querySelectorAll('[data-nl-policy-item]');
					var groupVisible = 0;

					cards.forEach(function (card) {
						var hay = card.getAttribute('data-nl-search') || '';
						var match = !query || hay.indexOf(query) !== -1;
						card.hidden = !match;
						if (match) {
							groupVisible++;
							totalVisible++;
						}
					});

					group.hidden = groupVisible === 0;
				});

				if (emptyState) {
					emptyState.hidden = totalVisible > 0;
				}
			});
		}
	});
})();
