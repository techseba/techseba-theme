(function () {
	'use strict';

	var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Announcement bar: rotating messages + close */
	var announcement = document.getElementById('announcement-bar');
	if (announcement) {
		var messages = announcement.querySelectorAll('.announcement-message');
		var current = 0;
		if (!reduced && messages.length > 1) {
			setInterval(function () {
				messages[current].classList.remove('is-active');
				current = (current + 1) % messages.length;
				messages[current].classList.add('is-active');
			}, 4000);
		}
		var closeBtn = document.getElementById('announcement-close');
		if (closeBtn) {
			closeBtn.addEventListener('click', function () {
				announcement.classList.add('is-closed');
			});
		}
	}

	/* Sticky main header: hide on scroll down, reveal on scroll up */
	var header = document.getElementById('site-header');
	if (header) {
		var lastY = window.scrollY;
		var onScroll = function () {
			var y = window.scrollY;
			header.classList.toggle('scrolled', y > 8);
			var menuOpen = header.querySelector('.main-navigation.toggled');
			if (!reduced && !menuOpen && !header.classList.contains('search-open')) {
				if (y > 180 && y > lastY + 4) {
					header.classList.add('header-hidden');
				} else if (y < lastY - 4 || y <= 180) {
					header.classList.remove('header-hidden');
				}
			} else {
				header.classList.remove('header-hidden');
			}
			lastY = y;
		};
		window.addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}

	/* Mobile menu */
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.querySelector('.main-navigation');
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			var open = nav.classList.toggle('toggled');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) {
				nav.classList.remove('toggled');
				toggle.setAttribute('aria-expanded', 'false');
			}
		});
	}

	/* Header search dropdown */
	var searchToggle = document.querySelector('.header-search-toggle');
	var searchInput = document.getElementById('header-search-input');
	if (header && searchToggle) {
		searchToggle.addEventListener('click', function () {
			var open = header.classList.toggle('search-open');
			searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			if (open && searchInput) { searchInput.focus(); }
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && header.classList.contains('search-open')) {
				header.classList.remove('search-open');
				searchToggle.setAttribute('aria-expanded', 'false');
				searchToggle.focus();
			}
		});
	}

	/* Scroll reveal */
	var revealEls = document.querySelectorAll('.reveal:not(.in)');
	if (reduced || !('IntersectionObserver' in window)) {
		revealEls.forEach(function (el) { el.classList.add('in'); });
	} else {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('in');
					io.unobserve(entry.target);
				}
			});
		}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
		revealEls.forEach(function (el) { io.observe(el); });
	}

	/* Counters */
	var counters = document.querySelectorAll('[data-count]');
	var animateCount = function (el) {
		var target = parseInt(el.getAttribute('data-count'), 10) || 0;
		if (reduced) { el.textContent = target; return; }
		var start = null;
		var step = function (ts) {
			if (!start) { start = ts; }
			var p = Math.min((ts - start) / 900, 1);
			el.textContent = Math.round(target * p);
			if (p < 1) { requestAnimationFrame(step); }
		};
		requestAnimationFrame(step);
	};
	if ('IntersectionObserver' in window) {
		var cio = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					animateCount(entry.target);
					cio.unobserve(entry.target);
				}
			});
		}, { threshold: 0.5 });
		counters.forEach(function (el) { cio.observe(el); });
	} else {
		counters.forEach(animateCount);
	}

	/* FAQ accordion */
	document.querySelectorAll('.faq-item').forEach(function (item) {
		var btn = item.querySelector('.faq-q');
		var panel = item.querySelector('.faq-a');
		if (!btn || !panel) { return; }
		btn.addEventListener('click', function () {
			var isOpen = item.classList.contains('open');
			document.querySelectorAll('.faq-item.open').forEach(function (other) {
				other.classList.remove('open');
				other.querySelector('.faq-a').style.maxHeight = '0px';
				other.querySelector('.faq-q').setAttribute('aria-expanded', 'false');
			});
			if (!isOpen) {
				item.classList.add('open');
				panel.style.maxHeight = panel.scrollHeight + 'px';
				btn.setAttribute('aria-expanded', 'true');
			}
		});
	});
	/* Back to top */
	var backTop = document.getElementById('back-to-top');
	if (backTop) {
		var toggleTop = function () {
			backTop.classList.toggle('show', window.scrollY > 600);
		};
		window.addEventListener('scroll', toggleTop, { passive: true });
		toggleTop();
		backTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: reduced ? 'auto' : 'smooth' });
		});
	}

	/* Wishlist — localStorage list, heart buttons, header badge, /wishlist/ render */
	var WISHLIST_KEY = 'techseba_wishlist';
	var readWishlist = function () {
		try {
			var list = JSON.parse(window.localStorage.getItem(WISHLIST_KEY) || '[]');
			return Array.isArray(list) ? list : [];
		} catch (e) { return []; }
	};
	var writeWishlist = function (list) {
		try { window.localStorage.setItem(WISHLIST_KEY, JSON.stringify(list)); } catch (e) {}
	};
	var wishlistButtons = document.querySelectorAll('.ts-wishlist-btn');
	var syncWishlistUI = function () {
		var list = readWishlist();
		var ids = list.map(function (item) { return String(item.id); });
		document.querySelectorAll('.ts-wishlist-count').forEach(function (badge) {
			badge.textContent = list.length;
		});
		wishlistButtons.forEach(function (btn) {
			var active = ids.indexOf(btn.getAttribute('data-wishlist-id')) !== -1;
			btn.classList.toggle('is-active', active);
			btn.setAttribute('aria-pressed', active ? 'true' : 'false');
			btn.setAttribute('aria-label', active ? 'Remove from wishlist' : 'Add to wishlist');
			var label = btn.querySelector('.ts-wishlist-btn-label');
			if (label) { label.textContent = active ? 'Saved to wishlist' : 'Add to wishlist'; }
		});
	};
	wishlistButtons.forEach(function (btn) {
		btn.addEventListener('click', function (e) {
			e.preventDefault();
			var id = btn.getAttribute('data-wishlist-id');
			var list = readWishlist();
			var exists = list.some(function (item) { return String(item.id) === id; });
			if (exists) {
				list = list.filter(function (item) { return String(item.id) !== id; });
			} else {
				list.push({
					id: id,
					title: btn.getAttribute('data-wishlist-title') || '',
					price: btn.getAttribute('data-wishlist-price') || '',
					url: btn.getAttribute('data-wishlist-url') || '',
					image: btn.getAttribute('data-wishlist-image') || ''
				});
			}
			writeWishlist(list);
			syncWishlistUI();
			renderWishlist();
		});
	});
	var renderWishlist = function () {
		var wrap = document.querySelector('[data-ts-wishlist]');
		if (!wrap) { return; }
		var list = readWishlist();
		var empty = wrap.querySelector('.ts-wishlist-empty');
		var box = wrap.querySelector('.ts-wishlist-items');
		box.textContent = '';
		if (empty) { empty.style.display = list.length ? 'none' : ''; }
		list.forEach(function (item) {
			var card = document.createElement('article');
			card.className = 'ts-wishlist-item';
			if (item.image) {
				var imgLink = document.createElement('a');
				imgLink.href = item.url;
				imgLink.className = 'ts-wishlist-thumb';
				var img = document.createElement('img');
				img.src = item.image;
				img.alt = item.title;
				img.loading = 'lazy';
				imgLink.appendChild(img);
				card.appendChild(imgLink);
			}
			var body = document.createElement('div');
			body.className = 'ts-wishlist-body';
			var title = document.createElement('h3');
			var titleLink = document.createElement('a');
			titleLink.href = item.url;
			titleLink.textContent = item.title;
			title.appendChild(titleLink);
			body.appendChild(title);
			if (item.price) {
				var price = document.createElement('p');
				price.className = 'ts-wishlist-price';
				price.textContent = item.price;
				body.appendChild(price);
			}
			var actions = document.createElement('div');
			actions.className = 'ts-wishlist-actions';
			var add = document.createElement('a');
			add.className = 'btn btn-gradient btn-sm';
			add.href = item.url + (item.url.indexOf('?') === -1 ? '?' : '&') + 'add-to-cart=' + encodeURIComponent(item.id);
			add.textContent = 'Add to cart';
			actions.appendChild(add);
			var remove = document.createElement('button');
			remove.type = 'button';
			remove.className = 'btn btn-outline btn-sm';
			remove.textContent = 'Remove';
			remove.addEventListener('click', function () {
				writeWishlist(readWishlist().filter(function (x) { return String(x.id) !== String(item.id); }));
				syncWishlistUI();
				renderWishlist();
			});
			actions.appendChild(remove);
			body.appendChild(actions);
			card.appendChild(body);
			box.appendChild(card);
		});
	};
	syncWishlistUI();
	renderWishlist();

	/* Newsletter: no mailing-list backend yet, so compose a subscribe email */
	var newsletter = document.getElementById('newsletter-form');
	if (newsletter) {
		newsletter.addEventListener('submit', function (e) {
			e.preventDefault();
			var email = document.getElementById('newsletter-email').value.trim();
			if (!email) { return; }
			window.location.href = 'mailto:thetechseba@gmail.com'
				+ '?subject=' + encodeURIComponent('Subscribe me to Techseba updates')
				+ '&body=' + encodeURIComponent('Please subscribe this email to Techseba updates: ' + email);
		});
	}

})();
