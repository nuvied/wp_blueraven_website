(function () {
	'use strict';

	const toggle = document.querySelector('.menu-toggle');
	const nav = document.getElementById('site-navigation');

	if (!toggle || !nav) {
		return;
	}

	const setExpanded = (expanded) => {
		toggle.setAttribute('aria-expanded', String(expanded));
		nav.classList.toggle('is-open', expanded);
	};

	toggle.addEventListener('click', () => {
		const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
		setExpanded(!isExpanded);
	});

	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
			setExpanded(false);
			toggle.focus();
		}
	});
})();
