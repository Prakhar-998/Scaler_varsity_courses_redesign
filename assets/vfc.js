/* Varsity Free Courses — front end. No dependencies. */
(function () {
	'use strict';
	var cfg = window.VFC || {};
	var root = document.documentElement;

	function track(event, extra) {
		window.dataLayer = window.dataLayer || [];
		var o = { event: 'vfc_' + event, vfc_course: cfg.courseName || '', vfc_lesson: cfg.lessonName || '' };
		for (var k in extra || {}) { o[k] = extra[k]; }
		window.dataLayer.push(o);
	}
	function store(key, val) { try { localStorage.setItem(key, val); } catch (e) {} }
	function read(key) { try { return localStorage.getItem(key); } catch (e) { return null; } }

	/* Keep first-touch UTMs for the session so they reach the lead row. */
	(function () {
		var p = new URLSearchParams(location.search), utm = {};
		['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'].forEach(function (k) { if (p.get(k)) utm[k] = p.get(k); });
		try {
			if (Object.keys(utm).length && !sessionStorage.getItem('vfc_utm')) sessionStorage.setItem('vfc_utm', JSON.stringify(utm));
			if (!sessionStorage.getItem('vfc_ref')) sessionStorage.setItem('vfc_ref', document.referrer || '');
		} catch (e) {}
	})();

	function visitorId() {
		var id = read('vfc_vid');
		if (!id) { id = Date.now().toString(36) + Math.random().toString(36).slice(2, 8); store('vfc_vid', id); }
		return id;
	}

	function unlock() {
		root.classList.add('vfc-unlocked');
		document.querySelectorAll('[data-vfc-src]').forEach(function (el) {
			el.setAttribute('src', el.getAttribute('data-vfc-src'));
			el.removeAttribute('data-vfc-src');
		});
	}
	if (root.classList.contains('vfc-unlocked')) { unlock(); }

	/* Lead gate */
	var gate = document.getElementById('vfc-gate');
	if (gate && !root.classList.contains('vfc-unlocked')) {
		if ('IntersectionObserver' in window) {
			var seen = false;
			new IntersectionObserver(function (es, ob) {
				if (!seen && es[0].isIntersecting) { seen = true; track('gate_view'); ob.disconnect(); }
			}).observe(gate);
		}
		var form = gate.querySelector('form');
		var err = gate.querySelector('.vfc-error');
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var f = form.elements, bad = [];
			function check(el, ok) { el.classList.toggle('is-invalid', !ok); if (!ok) bad.push(el); }
			check(f.first_name, f.first_name.value.trim().length > 1);
			check(f.email, /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(f.email.value.trim()));
			check(f.phone, /^[6-9]\d{9}$/.test(f.phone.value.replace(/\D/g, '')));
			check(f.role, !!f.role.value);
			check(f.consent, f.consent.checked);
			if (bad.length) {
				err.textContent = 'Please check the highlighted fields (10-digit mobile number, valid email).';
				err.hidden = false; bad[0].focus(); return;
			}
			if (f.website.value) { unlock(); return; } // bot honeypot: pretend success, send nothing

			var utm = {}; try { utm = JSON.parse(sessionStorage.getItem('vfc_utm') || '{}'); } catch (x) {}
			var lead = {
				first_name: f.first_name.value.trim(),
				last_name: f.last_name.value.trim(),
				email: f.email.value.trim().toLowerCase(),
				phone: '+91' + f.phone.value.replace(/\D/g, ''),
				role: f.role.value,
				consent: 'yes',
				course: cfg.courseName || '',
				page_url: location.origin + location.pathname,
				utm_source: utm.utm_source || '', utm_medium: utm.utm_medium || '',
				utm_campaign: utm.utm_campaign || '', utm_content: utm.utm_content || '',
				referrer: (function () { try { return sessionStorage.getItem('vfc_ref') || ''; } catch (x) { return ''; } })(),
				visitor_id: visitorId(),
				user_agent: navigator.userAgent.slice(0, 200)
			};
			var btn = form.querySelector('button[type=submit]');
			btn.disabled = true; btn.textContent = 'Unlocking…'; err.hidden = true;

			function done() {
				store('vfc_lead', JSON.stringify({ name: (lead.first_name + ' ' + lead.last_name).trim(), email: lead.email, t: Date.now() }));
				document.cookie = 'vfc_unlocked=1; path=/; max-age=31536000; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
				track('gate_submit', { vfc_role: lead.role });
				unlock();
			}
			if (!cfg.endpoint) { done(); return; }
			// text/plain avoids a CORS preflight; Apps Script reads e.postData.contents.
			fetch(cfg.endpoint, { method: 'POST', mode: 'no-cors', headers: { 'Content-Type': 'text/plain;charset=utf-8' }, body: JSON.stringify(lead) })
				.then(done)
				.catch(function () {
					btn.disabled = false; btn.textContent = 'Unlock all lessons →';
					err.textContent = 'Could not submit. Check your connection and try again.'; err.hidden = false;
				});
		});
	}

	/* Quick checks */
	document.querySelectorAll('.vfc-q').forEach(function (q) {
		q.addEventListener('click', function (e) {
			var b = e.target.closest('.vfc-opt');
			if (!b || q.dataset.answered) return;
			q.dataset.answered = '1';
			var ok = b.dataset.ok === '1';
			b.classList.add(ok ? 'is-right' : 'is-wrong');
			if (!ok) { var r = q.querySelector('.vfc-opt[data-ok="1"]'); if (r) r.classList.add('is-right'); }
			var why = q.querySelector('.vfc-why'); if (why) why.hidden = false;
			track('quick_check', { vfc_correct: ok ? 1 : 0 });
		});
	});

	/* Mobile contents toggle */
	var toc = document.querySelector('.vfc-toc');
	if (toc) {
		var t = toc.querySelector('.vfc-toc-toggle');
		t.addEventListener('click', function () {
			var open = toc.classList.toggle('is-open');
			t.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	}

	/* Progress: a lesson counts as done once the reader reaches the pager. */
	var lessonWrap = document.querySelector('.vfc-lesson');
	if (lessonWrap) {
		var key = 'vfc_done_' + lessonWrap.dataset.course;
		var doneIds = []; try { doneIds = JSON.parse(read(key) || '[]'); } catch (e) {}
		doneIds.forEach(function (id) {
			var li = document.querySelector('.vfc-toc li[data-lesson="' + id + '"]');
			if (li) li.classList.add('is-done');
		});
		var pager = document.querySelector('.vfc-pager');
		if (pager && 'IntersectionObserver' in window) {
			new IntersectionObserver(function (es, ob) {
				if (!es[0].isIntersecting || !root.classList.contains('vfc-unlocked')) return;
				var id = lessonWrap.dataset.lesson;
				if (doneIds.indexOf(id) === -1) { doneIds.push(id); store(key, JSON.stringify(doneIds)); track('lesson_complete'); }
				ob.disconnect();
			}).observe(pager);
		}
		track('lesson_view');
	}

	document.addEventListener('click', function (e) {
		var a = e.target.closest('[data-vfc-event]');
		if (a) track(a.getAttribute('data-vfc-event'), { vfc_link: a.href });
	});
})();
