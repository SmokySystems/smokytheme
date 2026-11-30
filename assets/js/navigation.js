(function () {
	var button = document.getElementById('st-nav-toggle');
	var nav = document.getElementById('st-primary-nav');

	if (!button || !nav) {
		return;
	}

	function setOpen(open) {
		button.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	}

	button.addEventListener('click', function () {
		setOpen(button.getAttribute('aria-expanded') !== 'true');
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape' && button.getAttribute('aria-expanded') === 'true') {
			setOpen(false);
			button.focus();
		}
	});
})();
