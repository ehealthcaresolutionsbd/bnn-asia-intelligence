/**
 * BNN Control Center — admin skin behaviour.
 *
 * Places the brand block inside the menu column, adds the sign-out control
 * and a mobile menu toggle, and scrubs remaining "WordPress" mentions.
 * Purely cosmetic: no admin behaviour is altered.
 */
(function ($) {
	'use strict';

	$(function () {
		var brand = document.getElementById('bnncc-brand');
		var wrap = document.getElementById('adminmenuwrap');
		var wpwrap = document.getElementById('wpwrap');
		var mobile = window.matchMedia('(max-width: 782px)');

		if (brand && window.BNN_CC && BNN_CC.logoutUrl && !document.getElementById('bnncc-signout')) {
			var a = document.createElement('a');
			a.id = 'bnncc-signout';
			a.href = BNN_CC.logoutUrl;
			a.textContent = BNN_CC.signOut;
			brand.appendChild(a);
		}

		// Mobile toggle: WordPress keeps its own toggle in the hidden toolbar.
		if (brand && wpwrap && !document.getElementById('bnncc-menu-toggle')) {
			var t = document.createElement('button');
			t.type = 'button';
			t.id = 'bnncc-menu-toggle';
			t.setAttribute('aria-label', 'Menu');
			t.setAttribute('aria-expanded', 'false');
			t.innerHTML = '<span></span>';
			t.addEventListener('click', function (e) {
				e.stopPropagation();
				document.documentElement.style.setProperty('--bnncc-bar', brand.offsetHeight + 'px');
				var open = wpwrap.classList.toggle('wp-responsive-open');
				t.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
			// Tap outside the menu closes it.
			document.addEventListener('click', function (e) {
				if (wpwrap.classList.contains('wp-responsive-open') && !e.target.closest('#adminmenuwrap') && !e.target.closest('#bnncc-brand')) {
					wpwrap.classList.remove('wp-responsive-open');
					t.setAttribute('aria-expanded', 'false');
				}
			});
			brand.insertBefore(t, brand.firstChild);
		}

		// Desktop: the brand block is the head of the menu column.
		// Mobile: it is a sticky top bar above the page.
		function place() {
			if (!brand || !wrap) {
				return;
			}
			if (mobile.matches) {
				var body = document.getElementById('wpcontent');
				if (body && brand.parentNode !== body) {
					body.insertBefore(brand, body.firstChild);
				}
			} else if (brand.parentNode !== wrap) {
				wrap.insertBefore(brand, wrap.firstChild);
			}
			document.body.classList.add('bnncc-ready');
			$(document).trigger('wp-window-resized');
		}
		place();
		if (mobile.addEventListener) {
			mobile.addEventListener('change', place);
		}

		$('#wp-admin-bar-my-account .ab-item').each(function () {
			this.textContent = this.textContent.replace(/^Howdy,\s*/, '');
		});

		var footer = document.getElementById('wpfooter');
		if (footer && /WordPress/i.test(footer.textContent)) {
			$('#wpfooter #footer-thankyou').remove();
		}

		$('.wrap h1').each(function () {
			if (/WordPress/i.test(this.textContent)) {
				this.textContent = this.textContent.replace(/WordPress/gi, BNN_CC.panelName);
			}
		});
	});
})(jQuery);
