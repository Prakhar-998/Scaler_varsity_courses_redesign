/* Varsity Free Courses: front end. No dependencies. */
(function () {
	'use strict';
	var cfg = window.VFC || {};
	var root = document.documentElement;
	var calm = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var $ = function (s, el) { return (el || document).querySelector(s); };
	var $$ = function (s, el) { return Array.prototype.slice.call((el || document).querySelectorAll(s)); };

	function track(event, extra) {
		window.dataLayer = window.dataLayer || [];
		var o = {
			event: 'vfc_' + event,
			vfc_page_type: cfg.pageType || '',
			vfc_course: cfg.courseName || '',
			vfc_course_id: cfg.courseId ? String(cfg.courseId) : '',
			vfc_lesson: cfg.lessonName || '',
			vfc_module: cfg.module || '',
			vfc_order: cfg.order || ''
		};
		for (var k in extra || {}) { o[k] = extra[k]; }
		window.dataLayer.push(o);
	}
	function store(key, val) { try { localStorage.setItem(key, val); } catch (e) {} }
	function read(key) { try { return localStorage.getItem(key); } catch (e) { return null; } }
	function readJSON(key, dflt) { try { return JSON.parse(read(key)) || dflt; } catch (e) { return dflt; } }
	function wait(ms) { return new Promise(function (r) { setTimeout(r, calm ? 0 : ms); }); }

	var toastEl = $('.vfc-toast'), toastT;
	function toast(msg) {
		if (!toastEl) return;
		toastEl.textContent = msg;
		toastEl.classList.add('is-shown');
		clearTimeout(toastT);
		toastT = setTimeout(function () { toastEl.classList.remove('is-shown'); }, 3200);
	}

	/* ---------- First-touch UTMs (kept for the lead row) ---------- */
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

	/* ---------- Certificate name (personal touch once known) ---------- */
	function setCertName(name, typing) {
		$$('[data-vfc-name]').forEach(function (el) {
			var v = (name || '').trim();
			el.textContent = v || el.getAttribute('data-placeholder');
			el.classList.toggle('is-placeholder', !v);
			if (typing && v) { el.classList.remove('is-typing'); void el.offsetWidth; el.classList.add('is-typing'); }
		});
	}
	var lead = readJSON('vfc_lead', null);
	setCertName(lead && lead.name);
	/* Pages are cached (NitroPack), so the server's date freezes: show today's date in the visitor's browser. */
	(function () {
		var d;
		try { d = new Date().toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' }); } catch (e) { return; }
		$$('.vfc-cert-date').forEach(function (el) { el.textContent = 'Issued on ' + d; });
	})();

	/* Share name + email with the server so the certificate can be issued without a login. */
	function certCookies(l) {
		if (!l || !l.email) return;
		var tail = '; path=/; max-age=2592000; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
		document.cookie = 'vfc_cert_name=' + encodeURIComponent(l.name || '') + tail;
		document.cookie = 'vfc_cert_email=' + encodeURIComponent(l.email) + tail;
	}
	certCookies(lead);

	/* Final assessment: prefill PressPrimer's guest email box with the email from our form. */
	function prefillQuizEmail() {
		var l = readJSON('vfc_lead', null);
		if (!l || !l.email) return;
		var tries = 0, t = setInterval(function () {
			var el = document.getElementById('ppq-guest-email');
			if (el && !el.value) {
				el.value = l.email;
				el.dispatchEvent(new Event('input', { bubbles: true }));
				el.dispatchEvent(new Event('change', { bubbles: true }));
			}
			if (el || ++tries > 40) clearInterval(t);
		}, 250);
	}


	/* Gentle tilt on the course-page certificate (pointer only). */
	$$('.vfc-cert-tilt').forEach(function (fig) {
		if (calm || !window.matchMedia('(pointer: fine)').matches) return;
		var paper = $('.vfc-cert-paper', fig);
		fig.addEventListener('pointermove', function (e) {
			var r = fig.getBoundingClientRect();
			var x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
			paper.style.transform = 'rotateY(' + (x * 8) + 'deg) rotateX(' + (-y * 8) + 'deg)';
		});
		fig.addEventListener('pointerleave', function () { paper.style.transform = ''; });
	});

	/* ---------- Progress (localStorage per course) ---------- */
	function doneFor(courseId) { return readJSON('vfc_done_' + courseId, []).map(String); }
	function paintDone(scope, done) {
		$$('li[data-lesson]', scope).forEach(function (li) { li.classList.toggle('is-done', done.indexOf(li.getAttribute('data-lesson')) > -1); });
	}
	function setMeter(el, pct) { var bar = el && $('span', el); if (bar) requestAnimationFrame(function () { bar.style.width = Math.max(0, Math.min(100, pct)) + '%'; }); }

	// Hub cards
	$$('.vfc-card[data-course]').forEach(function (card) {
		var total = +card.dataset.total, n = doneFor(card.dataset.course).length;
		if (!total || !n) return;
		var box = $('.vfc-card-progress', card);
		box.hidden = false;
		$('small', box).textContent = n >= total ? 'All lessons done. Take the final assessment.' : n + ' of ' + total + ' lessons done';
		var go = $('.vfc-card-go', card); if (go && go.firstChild) go.firstChild.nodeValue = n >= total ? 'Get your certificate' : 'Continue the course';
		setMeter($('.vfc-meter', box), n / total * 100);
	});

	// Course page: done ticks, "continue where you left off"
	var coursePage = $('.vfc-course');
	if (coursePage) {
		var cdone = doneFor(coursePage.dataset.course), ctotal = +coursePage.dataset.total;
		paintDone(coursePage, cdone);
		if (cdone.length) {
			var next = $$('.vfc-mod-lessons li[data-lesson]', coursePage).filter(function (li) { return !li.classList.contains('is-done'); })[0];
			var starts = $$('.vfc-start', coursePage), resume = $('.vfc-resume', coursePage);
			resume.hidden = false;
			$('p', resume).textContent = cdone.length + ' of ' + ctotal + ' lessons done';
			setMeter($('.vfc-meter', resume), cdone.length / ctotal * 100);
			var setStart = function (href, label) {
				starts.forEach(function (st) { st.href = href; var l = $('.vfc-btn-label', st) || st; l.textContent = label; });
			};
			if (next) { var a = $('a', next); setStart(a.href, 'Continue: ' + (($('strong', a) || a).textContent || '').trim()); }
			else { var fin = $('.vfc-module-final', coursePage); if (fin) setStart(fin.href, 'Take the final assessment'); }
			// Open the module the learner is in.
			if (next) { var mod = next.closest('details'); if (mod) mod.open = true; }
		}
		// The route: an ember line that fills to the learner's progress, drawn when it scrolls into view.
		var route = $('.vfc-route', coursePage);
		if (route) {
			$$('details.vfc-module', route).forEach(function (d) {
				var lis = $$('li[data-lesson]', d), n = lis.filter(function (li) { return li.classList.contains('is-done'); }).length;
				d.classList.toggle('is-complete', lis.length > 0 && n === lis.length);
				d.classList.toggle('is-started', n > 0 && n < lis.length);
			});
			var fin2 = $('.vfc-module-final', route);
			if (fin2 && ctotal && cdone.length >= ctotal) fin2.classList.add('is-earned');
			// Fill to the middle of the furthest module with progress.
			var mods2 = $$('.vfc-module', route), reach = 0;
			mods2.forEach(function (m, i) { if (m.classList.contains('is-complete') || m.classList.contains('is-started') || m.classList.contains('is-earned')) reach = i; });
			var pct = cdone.length ? Math.min(1, (reach + (mods2[reach].classList.contains('is-complete') ? 1 : .5)) / mods2.length) : 0;
			var draw = function () { route.style.setProperty('--vfc-route', pct.toFixed(3)); route.classList.add('is-drawn'); };
			if (calm || !('IntersectionObserver' in window)) draw();
			else new IntersectionObserver(function (es, ob) { if (es[0].isIntersecting) { ob.disconnect(); setTimeout(draw, 150); } }, { threshold: .25 }).observe(route);
		}
		var toggleAll = $('[data-vfc-toggle-all]', coursePage);
		if (toggleAll) toggleAll.addEventListener('click', function () {
			var mods = $$('details.vfc-module', coursePage), open = mods.some(function (d) { return !d.open; });
			mods.forEach(function (d) { d.open = open; });
			toggleAll.textContent = open ? 'Collapse all' : 'Expand all';
		});
	}

	/* ---------- Unlock ---------- */
	function loadMedia() {
		$$('[data-vfc-src]').forEach(function (el) { el.setAttribute('src', el.getAttribute('data-vfc-src')); el.removeAttribute('data-vfc-src'); });
	}
	function unlock(animate) {
		root.classList.add('vfc-unlocked');
		try { document.dispatchEvent(new Event('vfc:unlocked')); } catch (e) {}
		loadMedia();
		var body = $('.vfc-gated');
		if (animate && body && !calm) {
			body.classList.add('vfc-revealing');
			setTimeout(function () { body.classList.remove('vfc-revealing'); }, 1200);
		}
	}
	if (root.classList.contains('vfc-unlocked')) { loadMedia(); }

	/* ---------- Lead gate ---------- */
	var gate = document.getElementById('vfc-gate');
	if (gate && !root.classList.contains('vfc-unlocked')) {
		if ('IntersectionObserver' in window) {
			new IntersectionObserver(function (es, ob) { if (es[0].isIntersecting) { track('gate_view'); ob.disconnect(); } }, { threshold: .3 }).observe(gate);
		}
		var form = $('form', gate), err = $('.vfc-error', gate), f = form.elements;
		var cert = $('.vfc-cert-live', gate);

		// Live name on the certificate preview.
		function liveName() { setCertName((f.first_name.value + ' ' + f.last_name.value).replace(/\s+/g, ' '), true); }
		f.first_name.addEventListener('input', liveName);
		f.last_name.addEventListener('input', liveName);
		f.phone.addEventListener('input', function () { this.value = this.value.replace(/\D/g, '').replace(/^(91|0)(?=[6-9]\d{9}$)/, '').slice(0, 10); });
		var started = 0;
		form.addEventListener('focusin', function () { if (!started) started = Date.now(); });
		$$('input, select', form).forEach(function (el) {
			function clear() { el.classList.remove('is-invalid'); if (!$('.is-invalid', form)) err.hidden = true; }
			el.addEventListener('input', clear); el.addEventListener('change', clear);
		});

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var bad = [];
			function check(el, ok) { el.classList.remove('is-invalid'); if (!ok) { void el.offsetWidth; el.classList.add('is-invalid'); bad.push(el); } }
			check(f.first_name, f.first_name.value.trim().length > 1);
			check(f.email, /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(f.email.value.trim()));
			check(f.phone, /^[6-9]\d{9}$/.test(f.phone.value));
			check(f.role, !!f.role.value);
			check(f.consent, f.consent.checked);
			if (bad.length) {
				var msg = [];
				if (bad.indexOf(f.first_name) > -1) msg.push('your first name');
				if (bad.indexOf(f.email) > -1) msg.push('a valid email');
				if (bad.indexOf(f.phone) > -1) msg.push('a 10-digit mobile number');
				if (bad.indexOf(f.role) > -1) msg.push('who you are');
				if (bad.indexOf(f.consent) > -1) msg.push('your consent');
				err.textContent = 'Add ' + msg.join(', ').replace(/, ([^,]*)$/, ' and $1') + ' to continue.';
				err.hidden = false; bad[0].focus(); return;
			}
			if (f.website.value) { unlock(false); return; } // honeypot: pretend success, send nothing

			var utm = {}; try { utm = JSON.parse(sessionStorage.getItem('vfc_utm') || '{}'); } catch (x) {}
			var data = {
				first_name: f.first_name.value.trim(), last_name: f.last_name.value.trim(),
				email: f.email.value.trim().toLowerCase(), phone: '+91' + f.phone.value,
				role: f.role.value, consent: 'yes', course: cfg.courseName || '',
				page_url: location.origin + location.pathname,
				utm_source: utm.utm_source || '', utm_medium: utm.utm_medium || '',
				utm_campaign: utm.utm_campaign || '', utm_content: utm.utm_content || '',
				referrer: (function () { try { return sessionStorage.getItem('vfc_ref') || ''; } catch (x) { return ''; } })(),
				visitor_id: visitorId(), user_agent: navigator.userAgent.slice(0, 200),
				website: f.website.value, ms: started ? Date.now() - started : 0
			};
			var btn = $('button[type=submit]', form), label = $('.vfc-btn-label', btn);
			btn.disabled = true; btn.classList.add('is-loading'); label.textContent = 'Unlocking'; err.hidden = true;

			var cap = f['cf-turnstile-response'];
			if (cap && !cap.value) {
				err.textContent = 'Please complete the security check above the button.'; err.hidden = false;
				btn.disabled = false; btn.classList.remove('is-loading'); label.textContent = 'Unlock all lessons'; return;
			}
			var body = new URLSearchParams({ action: 'vfc_lead', lead: JSON.stringify(data), captcha: cap ? cap.value : '' });
			// The server checks every field and the captcha, then sends the lead to the Sheet.
			// A network failure doesn't lock the learner out; a rejected field does.
			var send = cfg.endpoint
				? fetch(cfg.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
					.then(function (r) { return r.json(); }, function () { return { ok: true }; })
					.then(function (res) {
						if (res && res.ok === false) {
							if (window.turnstile && cap) { try { window.turnstile.reset(); } catch (x) {} }
							var first = null;
							Object.keys(res.fields || {}).forEach(function (k) { if (f[k]) { f[k].classList.add('is-invalid'); first = first || f[k]; } });
							err.textContent = res.msg || 'Please check the form.'; err.hidden = false;
							btn.disabled = false; btn.classList.remove('is-loading'); label.textContent = 'Unlock all lessons';
							if (first) first.focus();
							track('gate_rejected', { vfc_target: Object.keys(res.fields || {}).join(',') || (res.captcha ? 'captcha' : 'other') });
							throw new Error('rejected');
						}
					}, function () {})
				: Promise.resolve();

			send.then(function () {
				var name = (data.first_name + ' ' + data.last_name).trim();
				store('vfc_lead', JSON.stringify({ name: name, email: data.email, t: Date.now() }));
				certCookies({ name: name, email: data.email });
				document.cookie = 'vfc_unlocked=1; path=/; max-age=31536000; SameSite=Lax' + (location.protocol === 'https:' ? '; Secure' : '');
				track('gate_submit', { vfc_role: data.role });
				setCertName(name);
				btn.classList.remove('is-loading'); label.textContent = 'Unlocked';
				if (cert) cert.classList.add('is-sealed');
				return wait(900);
			}).then(function () {
				// Collapse the form, then reveal the rest of the lesson where it stood.
				if (calm) { unlock(false); return; }
				gate.style.height = gate.offsetHeight + 'px';
				void gate.offsetHeight;
				gate.classList.add('is-collapsing');
				gate.style.height = '0px';
				return wait(480).then(function () { unlock(true); toast('Every lesson in this course is now unlocked'); });
			}).catch(function (e) {
				if (e && e.message === 'rejected') return; // the server's message is already shown
				btn.disabled = false; btn.classList.remove('is-loading'); label.textContent = 'Unlock all lessons';
				err.textContent = 'The form could not be sent. Check your connection and try again.'; err.hidden = false;
			});
		});
	}

	/* ---------- Quick checks ---------- */
	$$('.vfc-quiz').forEach(function (quiz) {
		var total = +quiz.dataset.total, counter = $('[data-vfc-answered]', quiz), score = $('.vfc-score', quiz);
		function answered() { return $$('.vfc-q[data-answered]', quiz); }
		$$('.vfc-q', quiz).forEach(function (q) {
			q.addEventListener('click', function (e) {
				var b = e.target.closest('.vfc-opt');
				if (!b || q.dataset.answered) return;
				var ok = b.dataset.ok === '1';
				q.dataset.answered = ok ? 'right' : 'wrong';
				$$('.vfc-opt', q).forEach(function (o) {
					o.disabled = true;
					if (o === b) o.classList.add(ok ? 'is-right' : 'is-wrong');
					else if (o.dataset.ok === '1') setTimeout(function () { o.classList.add('is-right'); }, calm ? 0 : 350);
					else o.classList.add('is-muted');
				});
				var why = $('.vfc-why', q); if (why && why.textContent.trim()) why.hidden = false;
				var a = answered();
				counter.textContent = a.length;
				track('quick_check', { vfc_correct: ok ? 1 : 0 });
				if (a.length === total) {
					var right = a.filter(function (x) { return x.dataset.answered === 'right'; }).length;
					$('p', score).textContent = right === total ? 'All ' + total + ' right. Nicely done.' : 'You got ' + right + ' of ' + total + ' right.';
					score.hidden = false;
					var nx = $('.vfc-next'); if (nx) nx.classList.add('is-ready');
				}
			});
		});
		var retry = $('[data-vfc-retry]', quiz);
		if (retry) retry.addEventListener('click', function () {
			$$('.vfc-q', quiz).forEach(function (q) {
				delete q.dataset.answered;
				$$('.vfc-opt', q).forEach(function (o) { o.disabled = false; o.classList.remove('is-right', 'is-wrong', 'is-muted'); });
				var why = $('.vfc-why', q); if (why) why.hidden = true;
			});
			counter.textContent = '0'; score.hidden = true;
			$('.vfc-opt', quiz).focus();
		});
	});

	/* ---------- Lesson page ---------- */
	var lesson = $('.vfc-lesson');
	if (lesson) {
		var cid = lesson.dataset.course, lid = String(lesson.dataset.lesson), total = +lesson.dataset.total;
		var done = doneFor(cid);
		paintDone(lesson, done);
		var meter = $('.vfc-course-meter', lesson);
		setMeter(meter, total ? done.length / total * 100 : 0);
		track('lesson_view');
		if (lesson.dataset.final) {
			// The assessment opens only after every lesson is marked done (progress lives in this browser).
			var items = [].slice.call(document.querySelectorAll('.vfc-toc li[data-lesson]'));
			var left = items.filter(function (li) { return done.indexOf(String(li.dataset.lesson)) === -1; });
			var editor = document.body.classList.contains('admin-bar');
			var lock = $('.vfc-final-lock', lesson);
			if (lock && left.length) {
				if (editor) {
					var note = document.createElement('p'); note.className = 'vfc-preview';
					note.textContent = 'Editor note: learners see a lock here until all ' + items.length + ' lessons are done (' + left.length + ' left in this browser). You see the quiz because you are logged in.';
					lock.parentNode.insertBefore(note, lock);
				} else {
					lesson.classList.add('vfc-final-locked');
					lock.hidden = false;
					$('.vfc-final-lock-count', lock).textContent = (items.length - left.length) + ' of ' + items.length + ' lessons done. Complete the ' + (left.length === 1 ? 'last one' : left.length + ' remaining lessons') + ' to take the assessment and earn your certificate.';
					var ul = $('.vfc-final-lock-list', lock);
					left.slice(0, 6).forEach(function (li) { var a = li.querySelector('a').cloneNode(true); var x = document.createElement('li'); x.appendChild(a); ul.appendChild(x); });
					if (left.length > 6) { var more = document.createElement('li'); more.textContent = 'and ' + (left.length - 6) + ' more'; ul.appendChild(more); }
					$('.vfc-final-lock-go', lock).href = left[0].querySelector('a').href;
					track('final_locked', { vfc_left: left.length });
				}
			}
			prefillQuizEmail(); document.addEventListener('vfc:unlocked', prefillQuizEmail);
			// Cached pages carry stale PressPrimer nonces; fetch fresh ones (admin-ajax is never cached).
			if (cfg.ajaxUrl && window.fetch) {
				fetch(cfg.ajaxUrl, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'action=vfc_fresh_nonces' })
					.then(function (r) { return r.json(); })
					.then(function (j) {
						if (!j || !j.success) return;
						var apply = function () {
							if (window.pressprimerQuiz) window.pressprimerQuiz.nonce = j.data.quiz;
							if (window.pressprimerQuizResults) window.pressprimerQuizResults.nonce = j.data.results;
						};
						apply(); setTimeout(apply, 1500); setTimeout(apply, 5000); // in case the quiz script loads late (deferred)
						document.addEventListener('click', apply, true);
					}).catch(function () {});
			}
		}

		// Mobile contents toggle
		var toc = $('.vfc-toc'), tbtn = toc && $('.vfc-toc-toggle', toc);
		if (tbtn) tbtn.addEventListener('click', function () {
			var open = toc.classList.toggle('is-open');
			tbtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		// Keep the current lesson in view inside a long sidebar.
		var cur = $('.vfc-toc li.is-current');
		if (cur && toc && toc.scrollHeight > toc.clientHeight) toc.scrollTop = cur.offsetTop - toc.clientHeight / 3;

		// Reading progress bar
		var bar = $('.vfc-readbar span'), main = $('.vfc-main'), ticking = false;
		function onScroll() {
			ticking = false;
			if (!bar || !main) return;
			var r = main.getBoundingClientRect(), h = r.height - window.innerHeight * .6;
			bar.style.transform = 'scaleX(' + Math.max(0, Math.min(1, -r.top / Math.max(1, h))) + ')';
		}
		window.addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
		onScroll();

		// Mark done once the learner reaches the end (only after unlock).
		var pager = $('.vfc-pager');
		if (pager && 'IntersectionObserver' in window && done.indexOf(lid) === -1) {
			new IntersectionObserver(function (es, ob) {
				if (!es[0].isIntersecting || !root.classList.contains('vfc-unlocked')) return;
				ob.disconnect();
				done.push(lid); store('vfc_done_' + cid, JSON.stringify(done));
				var li = $('.vfc-toc li[data-lesson="' + lid + '"]');
				if (li) { li.classList.add('is-done', 'is-just-done'); }
				setMeter(meter, total ? done.length / total * 100 : 0);
				toast(done.length >= total ? 'Course complete. You can take the final assessment.' : 'Lesson marked as done: ' + done.length + ' of ' + total);
				track('lesson_complete', { vfc_done: done.length, vfc_total: total });
			}, { threshold: .6 }).observe(pager);
		}

		// ← → between lessons (not while typing).
		document.addEventListener('keydown', function (e) {
			if (e.altKey || e.ctrlKey || e.metaKey || e.shiftKey) return;
			var t = e.target; if (t && (t.isContentEditable || /^(INPUT|TEXTAREA|SELECT|BUTTON)$/.test(t.tagName))) return;
			if (!root.classList.contains('vfc-unlocked') && $('.vfc-gated')) return;
			if (e.key === 'ArrowRight' && lesson.dataset.next) location.href = lesson.dataset.next;
			if (e.key === 'ArrowLeft' && lesson.dataset.prev) location.href = lesson.dataset.prev;
		});
	}

	/* ---------- Final page: email the certificate again ---------- */
	$$('.vfc-resend').forEach(function (box) {
		var form = $('form', box), input = $('input[type=email]', box), msg = $('.vfc-resend-msg', box), btn = $('button', box);
		var known = readJSON('vfc_lead', null);
		if (known && known.email && !input.value) input.value = known.email;
		function say(text, bad) { msg.textContent = text; msg.hidden = false; msg.classList.toggle('is-error', !!bad); }
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			var email = input.value.trim();
			if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { say('Enter the email you used for the course.', true); input.focus(); return; }
			btn.disabled = true;
			var body = new URLSearchParams({ action: 'vfc_resend_cert', course: box.dataset.course, email: email });
			fetch(cfg.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
				.then(function (r) { return r.json().catch(function () { return { success: false, data: {} }; }); })
				.then(function (res) {
					var ok = !!(res && res.success);
					say((res && res.data && res.data.message) || (ok ? 'Sent.' : 'Something went wrong. Please try again.'), !ok);
					track('cert_resend', { vfc_ok: ok ? 1 : 0 });
				})
				.catch(function () { say('Could not reach the server. Please try again.', true); })
				.then(function () { btn.disabled = false; });
		});
	});

	/* ---------- Analytics: page views, clicks, scroll, quiz (dataLayer vfc_*) ---------- */
	var ptype = cfg.pageType || '';
	if (ptype === 'hub') track('hub_view');
	if (ptype === 'course') track('course_view');
	if (ptype === 'final') track('final_view');

	function path(href) { try { var u = new URL(href, location.href); return u.host === location.host ? u.pathname : u.host + u.pathname; } catch (err) { return ''; } }
	document.addEventListener('click', function (e) {
		var el = e.target.closest ? e.target.closest('a, button, summary') : null;
		if (!el) return;
		var tagged = el.closest('[data-vfc-event]');
		if (tagged) { track(tagged.getAttribute('data-vfc-event'), { vfc_link: path(tagged.href), vfc_where: tagged.getAttribute('data-vfc-where') || ptype }); return; }
		var card = el.closest('.vfc-card');
		if (card) { track('course_card_click', { vfc_link: path(card.href), vfc_target: (($('.vfc-card-body h2, .vfc-card-body h3', card) || {}).textContent || '').trim() }); return; }
		if (el.matches('.vfc-start')) { track('start_click', { vfc_link: path(el.href), vfc_target: (el.textContent || '').trim(), vfc_where: el.closest('aside') ? 'course_aside' : 'course_hero' }); return; }
		if (el.closest('.vfc-pager')) { track('lesson_nav', { vfc_target: el.classList.contains('vfc-prev') ? 'previous' : 'next', vfc_link: path(el.href) }); return; }
		if (el.closest('.vfc-toc') && el.tagName === 'A') { track('toc_click', { vfc_link: path(el.href) }); return; }
		if (el.closest('.vfc-mod-lessons') && el.tagName === 'A') { track('outline_click', { vfc_link: path(el.href) }); return; }
		if (el.tagName === 'SUMMARY' && el.closest('.vfc-module')) { var d = el.closest('details'); track('module_toggle', { vfc_target: (($('strong', el) || el).textContent || '').trim(), vfc_open: d && !d.open ? 1 : 0 }); return; }
		if (el.matches('.ppq-start-quiz-button')) { track('quiz_start'); return; }
		if (el.matches('#ppq-submit-button, .ppq-submit-quiz-button')) { track('quiz_submit'); return; }
		if (el.tagName === 'A' && el.closest('.vfc') && el.host && el.host !== location.host) track('outbound_click', { vfc_link: path(el.href) });
	}, true);

	// Scroll depth on the course page and lessons: 25, 50, 75, 100 % of the main content.
	var depthEl = $('.vfc-lesson article, .vfc-course-main, .vfc-course');
	if (depthEl && (ptype === 'lesson' || ptype === 'course')) {
		var marks = [25, 50, 75, 100], hit = {}, ticking = false;
		var onScroll = function () {
			if (ticking) return; ticking = true;
			requestAnimationFrame(function () {
				ticking = false;
				var r = depthEl.getBoundingClientRect(), seen = (innerHeight - r.top) / Math.max(1, r.height) * 100;
				marks.forEach(function (m) { if (!hit[m] && seen >= m) { hit[m] = 1; track('scroll', { vfc_percent: m }); } });
				if (hit[100]) removeEventListener('scroll', onScroll);
			});
		};
		addEventListener('scroll', onScroll, { passive: true });
	}

	// PressPrimer results screen (after the quiz submits it reloads with ?attempt=…).
	var summary = $('.ppq-score-summary');
	if (summary && ptype === 'final') {
		var pct = parseFloat((($('.ppq-score-percentage', summary) || {}).textContent || '').replace(/[^0-9.]/g, ''));
		track('quiz_result', { vfc_passed: summary.classList.contains('ppq-passed') ? 1 : 0, vfc_score: isNaN(pct) ? '' : pct });
	}
	var issued = document.cookie.match(/(?:^|; )vfc_cert_issued=([^;]*)/);
	if (issued) {
		track('certificate_issued');
		document.cookie = 'vfc_cert_issued=; Max-Age=0; path=/';
	}

	// Sidebar taller than the window (it sits under the sticky site header): first drop the certificate
	// picture from it, and if it still doesn't fit, stick it by its bottom edge so nothing is cut off.
	var side = $('.vfc-side');
	if (side) {
		var fitSide = function () {
			side.style.top = '';
			side.classList.remove('is-compact');
			if (getComputedStyle(side).position !== 'sticky') return;
			var top = parseFloat(getComputedStyle(side).top) || 0;
			if (side.offsetHeight + top + 16 > window.innerHeight) side.classList.add('is-compact');
			if (side.offsetHeight + top + 16 > window.innerHeight) side.style.top = (window.innerHeight - side.offsetHeight - 16) + 'px';
		};
		fitSide();
		window.addEventListener('resize', fitSide);
		window.addEventListener('load', fitSide);
		if (window.ResizeObserver) new ResizeObserver(function () { window.requestAnimationFrame(fitSide); }).observe(document.querySelector('.vfc-main') || side);
	}

	/* ---------- Free courses page: search box and category chips ---------- */
	(function () {
		var grid = $('.vfc-xh-cards');
		if (!grid) return;
		var cards = $$('.vfc-xcard', grid), input = $('[data-vfc-search]'), chips = $$('[data-vfc-cat]'), none = $('.vfc-xh-none'), cat = '', timer;
		function apply() {
			var q = input ? input.value.trim().toLowerCase() : '', shown = 0;
			cards.forEach(function (c) {
				var ok = (!cat || c.dataset.cat === cat) && (!q || c.textContent.toLowerCase().indexOf(q) > -1);
				c.hidden = !ok; if (ok) shown++;
			});
			if (none) none.hidden = shown > 0;
		}
		chips.forEach(function (b) {
			b.addEventListener('click', function () {
				cat = b.dataset.vfcCat;
				chips.forEach(function (x) { var on = x === b; x.classList.toggle('is-on', on); x.setAttribute('aria-pressed', on ? 'true' : 'false'); });
				apply();
				track('hub_filter', { vfc_target: cat || 'All' });
			});
		});
		if (input) input.addEventListener('input', function () {
			apply();
			clearTimeout(timer);
			timer = setTimeout(function () { if (input.value.trim()) track('hub_search', { vfc_target: 'typed' }); }, 1200);
		});
	})();

	// Certificate page: "Copy verify link" copies instead of opening the page.
	document.addEventListener('click', function (e) {
		var a = e.target.closest && e.target.closest('a.vfc-copy-link');
		if (!a || !navigator.clipboard) return;
		e.preventDefault();
		navigator.clipboard.writeText(a.href).then(function () {
			var old = a.textContent;
			a.textContent = 'Link copied';
			setTimeout(function () { a.textContent = old; }, 2000);
		});
	});
})();
