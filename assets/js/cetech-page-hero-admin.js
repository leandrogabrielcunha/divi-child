(function () {
	'use strict';

	function initImageField(field) {
		var input = field.querySelector('input[type="hidden"]');
		var preview = field.querySelector('.cetech-page-hero-image-field__preview');
		var addBtn = field.querySelector('.cetech-page-hero-image-field__add');
		var removeBtn = field.querySelector('.cetech-page-hero-image-field__remove');

		if (!input || !addBtn) {
			return;
		}

		var frame = null;
		var previewStyle = field.getAttribute('data-preview-style') || 'max-width:360px;height:auto;border-radius:8px;display:block;';

		addBtn.addEventListener('click', function (event) {
			event.preventDefault();

			if (frame) {
				frame.open();
				return;
			}

			frame = wp.media({
				title: addBtn.getAttribute('data-media-title') || 'Selecionar imagem',
				button: { text: 'Usar imagem' },
				multiple: false,
				library: { type: 'image' }
			});

			frame.on('select', function () {
				var attachment = frame.state().get('selection').first().toJSON();
				var imageUrl = attachment.url;

				if (attachment.sizes && attachment.sizes.large) {
					imageUrl = attachment.sizes.large.url;
				} else if (attachment.sizes && attachment.sizes.medium) {
					imageUrl = attachment.sizes.medium.url;
				}

				input.value = attachment.id;

				if (preview) {
					preview.innerHTML = '<img src="' + imageUrl + '" alt="" style="' + previewStyle + '">';
				}

				removeBtn.style.display = '';
			});

			frame.open();
		});

		if (removeBtn) {
			removeBtn.addEventListener('click', function (event) {
				event.preventDefault();
				input.value = '';
				if (preview) {
					preview.innerHTML = '';
				}
				removeBtn.style.display = 'none';
			});
		}
	}

	var fields = document.querySelectorAll('.cetech-page-hero-image-field');
	Array.prototype.forEach.call(fields, initImageField);
})();
