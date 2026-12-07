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

// Telefon: ülke kodu seçici (bayrak + alan kodu, aramalı liste). Veri: functions.php > rxTel.
(function () {
	var box = document.querySelector('[data-tel]');
	if (!box || !window.rxTel) return;
	var cfg = window.rxTel;
	var btn = box.querySelector('[data-tel-btn]');
	var panel = box.querySelector('[data-tel-panel]');
	var search = box.querySelector('[data-tel-search]');
	var list = box.querySelector('[data-tel-list]');
	var flag = box.querySelector('[data-tel-flag]');
	var dial = box.querySelector('[data-tel-dial]');
	var hidden = box.querySelector('[data-tel-cc]');
	var phone = box.querySelector('input[type="tel"]');

	var names;
	try { names = new Intl.DisplayNames([cfg.lang === 'fr' ? 'fr-BE' : 'nl-BE'], { type: 'region' }); } catch (e) { names = null; }
	var nameOf = function (c) {
		var n = '';
		try { n = names ? names.of(c.toUpperCase()) : ''; } catch (e) { n = ''; }
		return n || c.toUpperCase();
	};
	var all = Object.keys(cfg.codes).map(function (c) { return { c: c, d: cfg.codes[c], n: nameOf(c) }; });
	var byCode = {};
	all.forEach(function (x) { byCode[x.c] = x; });
	var pref = cfg.preferred.filter(function (c) { return byCode[c]; }).map(function (c) { return byCode[c]; });
	var rest = all.filter(function (x) { return cfg.preferred.indexOf(x.c) < 0; })
		.sort(function (a, b) { return a.n.localeCompare(b.n, cfg.lang); });
	var norm = function (s) { return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, ''); };
	var active = -1;
	var opts = [];

	var setActive = function (i) {
		if (opts[active]) opts[active].classList.remove('is-active');
		active = i;
		if (opts[i]) {
			opts[i].classList.add('is-active');
			opts[i].scrollIntoView({ block: 'nearest' });
			search.setAttribute('aria-activedescendant', opts[i].id);
		} else {
			search.removeAttribute('aria-activedescendant');
		}
	};

	var render = function () {
		var q = norm(search.value.trim()).replace(/^\+/, '');
		var match = function (x) { return !q || norm(x.n).indexOf(q) > -1 || x.c === q || String(x.d).indexOf(q) === 0; };
		var a = pref.filter(match);
		var b = rest.filter(match);
		list.innerHTML = '';
		opts = [];
		var add = function (x) {
			var li = document.createElement('li');
			li.id = 'cc-' + x.c;
			li.setAttribute('role', 'option');
			li.setAttribute('aria-selected', x.c === hidden.value ? 'true' : 'false');
			li.dataset.code = x.c;
			li.innerHTML = '<span class="flag ' + x.c + '"></span><span></span><span class="tel-dial">+' + x.d + '</span>';
			li.children[1].textContent = x.n;
			list.appendChild(li);
			opts.push(li);
		};
		a.forEach(add);
		if (a.length && b.length) {
			var sep = document.createElement('li');
			sep.className = 'tel-sep';
			sep.setAttribute('role', 'presentation');
			list.appendChild(sep);
		}
		b.forEach(add);
		if (!opts.length) {
			var none = document.createElement('li');
			none.className = 'tel-empty';
			none.textContent = cfg.empty;
			list.appendChild(none);
		}
		active = -1;
		setActive(q ? 0 : Math.max(0, opts.findIndex(function (o) { return o.dataset.code === hidden.value; })));
	};

	var open = function () {
		panel.hidden = false;
		btn.setAttribute('aria-expanded', 'true');
		search.value = '';
		render();
		search.focus();
	};
	var close = function (focusBtn) {
		panel.hidden = true;
		btn.setAttribute('aria-expanded', 'false');
		if (focusBtn) btn.focus();
	};
	var choose = function (code) {
		var x = byCode[code];
		if (!x) return;
		hidden.value = x.c;
		flag.className = 'flag ' + x.c;
		dial.textContent = '+' + x.d;
		close(false);
		phone.focus();
	};

	btn.addEventListener('click', function () { panel.hidden ? open() : close(true); });
	search.addEventListener('input', render);
	search.addEventListener('keydown', function (e) {
		if (e.key === 'ArrowDown') { e.preventDefault(); setActive(Math.min(active + 1, opts.length - 1)); }
		else if (e.key === 'ArrowUp') { e.preventDefault(); setActive(Math.max(active - 1, 0)); }
		else if (e.key === 'Enter') { e.preventDefault(); if (opts[active]) choose(opts[active].dataset.code); }
		else if (e.key === 'Escape') { e.preventDefault(); close(true); }
		else if (e.key === 'Tab') { close(false); }
	});
	list.addEventListener('click', function (e) {
		var li = e.target.closest('li[data-code]');
		if (li) choose(li.dataset.code);
	});
	document.addEventListener('click', function (e) {
		if (!panel.hidden && !box.contains(e.target)) close(false);
	});
})();
