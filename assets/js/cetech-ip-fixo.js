/**
 * CE Tech IP Fixo - FAQ accordion
 */
(function () {
	'use strict';

	function initFaq(root) {
		var buttons = root.querySelectorAll('.cetech-ip-fixo__faq-button');
		if (!buttons.length) {
			return;
		}

		function closeItem(button) {
			var panelId = button.getAttribute('aria-controls');
			var panel = panelId ? document.getElementById(panelId) : null;
			button.setAttribute('aria-expanded', 'false');
			button.parentElement.parentElement.classList.remove('is-open');
			if (panel) {
				panel.hidden = true;
			}
		}

		function openItem(button) {
			var panelId = button.getAttribute('aria-controls');
			var panel = panelId ? document.getElementById(panelId) : null;
			button.setAttribute('aria-expanded', 'true');
			button.parentElement.parentElement.classList.add('is-open');
			if (panel) {
				panel.hidden = false;
			}
		}

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var isExpanded = button.getAttribute('aria-expanded') === 'true';

				// Fecha os outros para manter leitura limpa.
				buttons.forEach(function (other) {
					if (other !== button) {
						closeItem(other);
					}
				});

				if (isExpanded) {
					closeItem(button);
				} else {
					openItem(button);
				}
			});

			button.addEventListener('keydown', function (event) {
				if (event.key === 'Escape') {
					closeItem(button);
					button.focus();
				}
			});
		});
	}

	function init() {
		var roots = document.querySelectorAll('[data-cetech-ip-fixo-faq]');
		roots.forEach(initFaq);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
