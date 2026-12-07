(function () {
	// Header gölgesi
	var header = document.querySelector('[data-header]');
	var onScroll = function () {
		if (header) header.classList.toggle('is-scrolled', window.scrollY > 8);
	};
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	// Mobil menü
	var toggle = document.querySelector('[data-nav-toggle]');
	var nav = document.querySelector('[data-nav]');
	var setNav = function (open) {
		if (!toggle || !nav) return;
		toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		nav.classList.toggle('is-open', open);
	};
	if (toggle && nav) {
		toggle.addEventListener('click', function () {
			setNav(toggle.getAttribute('aria-expanded') !== 'true');
		});
		nav.addEventListener('click', function (e) {
			if (e.target.closest('a')) setNav(false);
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') setNav(false);
		});
	}

	// Gizlilik penceresi
	document.addEventListener('click', function (e) {
		var opener = e.target.closest('[data-open]');
		if (opener) {
			var dlg = document.getElementById(opener.getAttribute('data-open'));
			if (dlg && dlg.showModal) dlg.showModal();
			return;
		}
		if (e.target.closest('[data-close]') || e.target.tagName === 'DIALOG') {
			var open = e.target.closest('dialog');
			if (open) open.close();
		}
	});
})();
