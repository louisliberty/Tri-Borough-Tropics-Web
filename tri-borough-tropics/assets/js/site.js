(function () {
	'use strict';
	var root = document.documentElement;
	var gate = document.getElementById('tbt-gate');

	// 21+ age gate
	if (gate) {
		var ask = gate.querySelector('[data-gate="ask"]');
		var no = gate.querySelector('[data-gate="no"]');
		var yesButton = gate.querySelector('[data-gate-yes]');
		var flip = function (showNo) {
			ask.hidden = showNo;
			no.hidden = !showNo;
			gate.querySelector('[role="dialog"]').setAttribute('aria-label', showNo ? 'Adults 21 and over only' : 'Are you 21 or older?');
			(showNo ? no : yesButton).focus();
		};
		if (!root.classList.contains('tbt-21')) yesButton.focus({ preventScroll: true });
		yesButton.addEventListener('click', function () {
			var remember = gate.querySelector('[data-gate-remember]').checked;
			// Without "Remember me" the answer lasts until the browser closes.
			try {
				document.cookie = 'tbt_21=1; path=/; SameSite=Lax' + (remember ? '; max-age=2592000' : '') + (location.protocol === 'https:' ? '; Secure' : '');
			} catch (e) { /* Cookies blocked: ask again on the next page. */ }
			root.classList.add('tbt-21');
			var target = location.hash.length > 1 && document.getElementById(location.hash.slice(1));
			if (target) target.scrollIntoView();
			else document.getElementById('main').focus({ preventScroll: true });
		});
		gate.querySelector('[data-gate-no]').addEventListener('click', function () { flip(true); });
		gate.querySelector('[data-gate-back]').addEventListener('click', function () { flip(false); });
	}

	// Phone menu
	var toggle = document.querySelector('.menu-toggle');
	var nav = document.getElementById('site-nav');
	if (toggle && nav) {
		var setMenu = function (open) {
			toggle.setAttribute('aria-expanded', String(open));
			nav.classList.toggle('open', open);
		};
		toggle.addEventListener('click', function () { setMenu(toggle.getAttribute('aria-expanded') !== 'true'); });
		nav.addEventListener('click', function (e) { if (e.target.closest('a')) setMenu(false); });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && nav.classList.contains('open')) { setMenu(false); toggle.focus(); }
		});
	}

	// Copy the discount code
	var live = document.createElement('div');
	live.className = 'toast';
	live.setAttribute('role', 'status');
	document.body.appendChild(live);
	var timer;
	var say = function (text) {
		live.textContent = text;
		live.classList.add('show');
		clearTimeout(timer);
		timer = setTimeout(function () { live.classList.remove('show'); }, 2200);
	};
	document.querySelectorAll('[data-copy]').forEach(function (button) {
		button.addEventListener('click', function () {
			var code = button.getAttribute('data-copy');
			var failed = function () { say('Your code is ' + code); };
			if (!navigator.clipboard) return failed();
			navigator.clipboard.writeText(code).then(function () { say('Code ' + code + ' copied'); }, failed);
		});
	});

	document.querySelectorAll('form[data-off]').forEach(function (form) {
		form.addEventListener('submit', function (e) { e.preventDefault(); });
	});
})();
