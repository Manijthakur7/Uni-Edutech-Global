/* Uni Edutech: small browser features on top of the PHP pages.
   Menus, search suggestions, the enquiry popup, the compare tray, tabs and filter auto-submit.
   Page content itself is built in PHP; window.UE (set in the footer) has the little data needed here. */
(function () {
  const UE = window.UE || { colleges: [], courses: [], exams: [], modes: {} };
  const $ = (s, r) => (r || document).querySelector(s);
  const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));
  const esc = (v) => String(v == null ? '' : v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const store = {
    get(k, d) { try { const v = localStorage.getItem(k); return v ? JSON.parse(v) : d; } catch (e) { return d; } },
    set(k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  };
  const college = (id) => UE.colleges.find(c => c.id === id);
  const initials = (n) => n.split(/\s+/).filter(w => /^[A-Z]/.test(w)).slice(0, 2).map(w => w[0]).join('');
  const hue = (s) => [...s].reduce((a, c) => a + c.charCodeAt(0), 0) % 360;
  const logo = (c) => `<span class="clogo xs" style="--h:${hue(c.id)}" aria-hidden="true">${esc(initials(c.name))}</span>`;

  function toast(msg) {
    let t = $('#toast'); if (!t) { t = document.createElement('div'); t.id = 'toast'; t.className = 'toast'; t.setAttribute('role', 'status'); document.body.appendChild(t); }
    t.textContent = msg; t.classList.add('show'); clearTimeout(t._h); t._h = setTimeout(() => t.classList.remove('show'), 2600);
  }

  /* ---------- Header: mobile menu, mega menus, shadow on scroll ---------- */
  const hb = $('#hamburger'), nav = $('#mainnav');
  if (hb && nav) {
    hb.addEventListener('click', () => { const o = nav.classList.toggle('open'); hb.setAttribute('aria-expanded', o); document.body.classList.toggle('nav-open', o); });
    $$('.has-mega > a', nav).forEach(a => a.addEventListener('click', (e) => {
      if (window.matchMedia('(max-width: 900px)').matches) { e.preventDefault(); a.parentElement.classList.toggle('expanded'); }
    }));
  }
  window.addEventListener('scroll', () => { const h = $('#siteHeader'); if (h) h.classList.toggle('scrolled', scrollY > 10); }, { passive: true });

  /* ---------- Exams menu: pointing at a category shows its exams ---------- */
  $$('.mega-exams').forEach(menu => {
    const show = (id) => {
      $$('[data-mx]', menu).forEach(a => a.classList.toggle('on', a.dataset.mx === id));
      $$('[data-mx-panel]', menu).forEach(p => { p.hidden = p.dataset.mxPanel !== id; });
    };
    $$('[data-mx]', menu).forEach(a => {
      a.addEventListener('mouseenter', () => show(a.dataset.mx));
      a.addEventListener('focus', () => show(a.dataset.mx));
    });
  });

  /* ---------- Search suggestions ---------- */
  function suggestions(q) {
    q = q.trim().toLowerCase(); if (!q) return [];
    const hit = (s) => String(s).toLowerCase().includes(q);
    return [
      ...UE.colleges.filter(c => hit(c.name) || hit(c.city)).slice(0, 5).map(c => ({ label: c.name, sub: c.city + ' · University', href: '/college.php?id=' + encodeURIComponent(c.id) })),
      ...UE.courses.filter(c => hit(c.name) || hit(c.full)).slice(0, 3).map(c => ({ label: c.name, sub: c.full + ' · Course', href: '/colleges.php?course=' + encodeURIComponent(c.name) })),
      ...UE.exams.filter(x => hit(x.name) || hit(x.full)).slice(0, 3).map(x => ({ label: x.name, sub: x.full + ' · Exam', href: '/exam.php?id=' + encodeURIComponent(x.id) }))
    ].slice(0, 8);
  }
  $$('.search-box').forEach(form => {
    const input = $('input', form), box = $('.suggest', form); let idx = -1;
    if (!input || !box) return;
    const draw = () => {
      const list = suggestions(input.value); idx = -1; box.hidden = !list.length;
      box.innerHTML = list.map(s => `<a href="${s.href}"><b>${esc(s.label)}</b><small>${esc(s.sub)}</small></a>`).join('');
    };
    input.addEventListener('input', draw);
    input.addEventListener('focus', draw);
    input.addEventListener('keydown', (e) => {
      const items = $$('a', box); if (!items.length) return;
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); idx = (idx + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length; items.forEach((a, i) => a.classList.toggle('on', i === idx)); }
      if (e.key === 'Enter' && idx > -1) { e.preventDefault(); location.href = items[idx].href; }
      if (e.key === 'Escape') box.hidden = true;
    });
    document.addEventListener('click', (e) => { if (!form.contains(e.target)) box.hidden = true; });
  });

  /* ---------- Enquiry popup (Apply / Brochure / Counselling / Sign up …) ---------- */
  const modal = $('#enquiry'), form = $('#mForm');
  function openModal(mode, collegeId, course) {
    if (!modal || !form) return;
    const m = UE.modes[mode] || UE.modes.counselling; const c = collegeId && college(collegeId);
    form.reset();
    $$('.invalid', form).forEach(x => x.classList.remove('invalid'));
    $('#mTitle').textContent = m.title + (c ? ' — ' + c.name : '');
    $('#mSub').textContent = c ? `${c.city} · ${c.approvals.join(', ')}` : 'Fill in your details and our expert will get in touch.';
    $('#mBtn').textContent = m.btn; $('#mBtn').disabled = false; $('#mMsg').textContent = ''; $('#mMsg').className = 'form-msg';
    form.college.value = c ? c.id : ''; form.mode.value = mode;
    if (course) form.course.value = course; else if (c && c.courses.length === 1) form.course.value = c.courses[0];
    const rvOn = mode === 'review'; $('.rv-only', form).hidden = !rvOn; $('#mStarHint').textContent = 'Tap a star';
    $('.modal-call', form).hidden = rvOn; form.rvcollege.value = c ? c.id : '';
    if (rvOn) $('#mSub').textContent = 'Fields marked * are required. Your mobile number is only used to verify the review and is never shown.';
    modal.hidden = false; document.body.classList.add('modal-open');
    setTimeout(() => form.name.focus(), 50);
  }
  function closeModal() { if (modal) { modal.hidden = true; document.body.classList.remove('modal-open'); scheduleAuto(); } }

  /* ---------- Free counselling popup: 30 s after the page opens and again 30 s after each close,
     until the visitor sends an enquiry (then not again in this browser for 7 days) ---------- */
  const AUTO_MS = 30000, SENT_KEY = 'ue_enquiry_sent', SENT_DAYS = 7;
  let autoTimer = null;
  const autoOff = () => /^\/leads\.php/.test(location.pathname) || Date.now() - (Number(store.get(SENT_KEY, 0)) || 0) < SENT_DAYS * 864e5;
  function scheduleAuto() {
    clearTimeout(autoTimer);
    if (!modal || !form || autoOff()) return;
    autoTimer = setTimeout(() => {
      const a = document.activeElement;
      const busy = !modal.hidden || document.hidden || (a && /^(INPUT|TEXTAREA|SELECT)$/.test(a.tagName));
      if (busy) { scheduleAuto(); return; }   // do not interrupt: try again in 30 s
      openModal('counselling');
    }, AUTO_MS);
  }
  scheduleAuto();
  if (modal) {
    modal.addEventListener('click', (e) => { if (e.target === modal || e.target.closest('[data-close]')) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.hidden) closeModal(); });
  }
  if (form) form.addEventListener('change', (e) => { if (e.target.name === 'rating') { $('#mStarHint').textContent = e.target.value + '/5 · ' + ['', 'Poor', 'Fair', 'Good', 'Very good', 'Excellent'][e.target.value]; $('.star-input', form).classList.remove('invalid'); } });
  if (form) form.addEventListener('submit', async (e) => {
    e.preventDefault(); let ok = true;
    $$('input:not([type=hidden]):not(.hp-field):not([type=radio]), select:not([name=rvcollege])', form).forEach(x => { const v = x.checkValidity(); x.classList.toggle('invalid', !v); ok = ok && v; });
    const msg = $('#mMsg'), btn = $('#mBtn'), mode = form.mode.value, isReview = mode === 'review';
    const stars = $('input[name=rating]:checked', form);
    if (isReview) {   // a review needs a university, a star rating and a real comment
      const checks = [[!form.rvcollege.value, form.rvcollege, 'Please choose the university.'], [!stars, $('.star-input', form), 'Please choose a star rating.'],
        [form.message.value.trim().length < 20, form.message, 'Please write your review (at least 20 characters).']];
      checks.forEach(([bad, el]) => el.classList.toggle('invalid', bad));
      const first = checks.find(x => x[0]);
      if (first && ok) { msg.className = 'form-msg err'; msg.textContent = first[2]; return; }
      ok = ok && !first;
    }
    if (!ok) { msg.className = 'form-msg err'; msg.textContent = isReview ? 'Please fill in all the fields marked *.' : 'Please enter your name, a valid 10-digit mobile number and a course.'; return; }
    btn.disabled = true; msg.className = 'form-msg'; msg.textContent = 'Sending…';
    const body = { name: form.name.value.trim(), mobile: form.mobile.value.replace(/\D/g, '').slice(-10), email: form.email.value.trim(), city: form.city.value.trim(),
      course: form.course.value, college: form.college.value, type: mode, website: form.website.value };
    if (isReview) Object.assign(body, { college: form.rvcollege.value, rating: Number(stars.value), message: form.message.value.trim() });
    try {
      const r = await fetch('/api/enquiries', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) });
      if (!r.ok) {
        const j = await r.json().catch(() => ({}));
        msg.className = 'form-msg err';
        msg.textContent = r.status === 422 ? (Object.values((j.error && j.error.errors) || {})[0] || 'Please check your details.')
          : r.status === 429 ? 'Too many requests. Please try again in a minute.'
          : 'Sorry, we could not send this right now. Please call us on the number above.';
        btn.disabled = false; return;
      }
    } catch (err) {
      msg.className = 'form-msg err'; msg.textContent = 'No connection. Please try again, or call us on the number above.'; btn.disabled = false; return;
    }
    msg.className = 'form-msg ok'; msg.textContent = (UE.modes[mode] || UE.modes.counselling).done;
    if (!isReview) { store.set(SENT_KEY, Date.now()); clearTimeout(autoTimer); }   // enquiry sent: stop the automatic popup
    setTimeout(closeModal, 2200);
  });
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-enquire]'); if (!t) return;
    e.preventDefault(); openModal(t.dataset.enquire, t.dataset.college, t.dataset.course);
  });
  // The side form on a university page opens the popup pre-filled
  const side = $('#sideForm');
  if (side) side.addEventListener('submit', (e) => {
    e.preventDefault(); let ok = true;
    $$('input, select', side).forEach(x => { const v = x.checkValidity(); x.classList.toggle('invalid', !v); ok = ok && v; });
    if (!ok) { $('#sideMsg').className = 'form-msg err'; $('#sideMsg').textContent = 'Enter your name, a valid 10-digit mobile and a course.'; return; }
    openModal('apply', side.dataset.college, side.course.value);
    form.name.value = side.name.value; form.mobile.value = side.mobile.value; form.email.focus();
  });

  /* ---------- Write a review (university page): star rating and comment are required ---------- */
  const rv = $('#reviewForm');
  if (rv) {
    const hint = $('#rvHint'), count = $('#rvCount'), msg = $('#rvMsg'), words = ['', 'Poor', 'Fair', 'Good', 'Very good', 'Excellent'];
    rv.addEventListener('change', (e) => { if (e.target.name === 'rating') { hint.textContent = e.target.value + '/5 · ' + words[e.target.value]; $('.star-input', rv).classList.remove('invalid'); } });
    rv.message.addEventListener('input', () => { count.textContent = rv.message.value.length + ' / 1000'; });
    rv.addEventListener('submit', async (e) => {
      e.preventDefault();
      const rating = $('input[name=rating]:checked', rv);
      const checks = [
        [!rating, $('.star-input', rv), 'Please choose a star rating.'],
        [rv.message.value.trim().length < 20, rv.message, 'Please write your review (at least 20 characters).'],
        [!rv.name.checkValidity(), rv.name, 'Please enter your full name.'],
        [!rv.mobile.checkValidity(), rv.mobile, 'Please enter a valid 10-digit mobile number.'],
        [!rv.course.value, rv.course, 'Please choose the course you studied.']
      ];
      checks.forEach(([bad, el]) => el.classList.toggle('invalid', bad));
      const first = checks.find(c => c[0]);
      if (first) { msg.className = 'form-msg err'; msg.textContent = first[2]; return; }
      const btn = $('button[type=submit]', rv); btn.disabled = true; msg.className = 'form-msg'; msg.textContent = 'Sending…';
      const body = { type: 'review', college: rv.dataset.college, rating: Number(rating.value), message: rv.message.value.trim(), name: rv.name.value.trim(),
        mobile: rv.mobile.value.replace(/\D/g, '').slice(-10), course: rv.course.value, website: rv.website.value };
      try {
        const r = await fetch('/api/enquiries', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(body) });
        if (!r.ok) {
          const j = await r.json().catch(() => ({}));
          msg.className = 'form-msg err';
          msg.textContent = r.status === 422 ? (Object.values((j.error && j.error.errors) || {})[0] || 'Please check your review.')
            : r.status === 429 ? 'Too many requests. Please try again in a minute.' : 'Sorry, we could not send your review right now. Please try again later.';
          btn.disabled = false; return;
        }
      } catch (err) { msg.className = 'form-msg err'; msg.textContent = 'No connection. Please try again.'; btn.disabled = false; return; }
      rv.reset(); hint.textContent = 'Tap a star'; count.textContent = '0 / 1000'; btn.disabled = false;
      msg.className = 'form-msg ok'; msg.textContent = 'Thank you! Your review has been received and will appear here after it is verified.';
    });
  }

  /* ---------- Compare tray (up to 3 universities, kept in this browser) ---------- */
  const cmp = { get: () => store.get('ep_compare', []).filter(college), set: (v) => { store.set('ep_compare', v); drawTray(); syncCompare(); } };
  function drawTray() {
    let t = $('#cmpTray'); const list = cmp.get();
    if (!t) { t = document.createElement('div'); t.id = 'cmpTray'; t.className = 'cmp-tray'; document.body.appendChild(t); }
    t.classList.toggle('show', list.length > 0);
    t.innerHTML = `<div class="container cmp-inner"><b>Compare (${list.length}/3)</b><div class="cmp-chips">${list.map(id => { const c = college(id); return `<span class="chip">${logo(c)} ${esc(c.name)}<button data-cmp-remove="${esc(id)}" aria-label="Remove">×</button></span>`; }).join('')}</div>
      <div class="cmp-actions"><button class="btn btn-ghost btn-sm" data-cmp-clear>Clear</button><a class="btn btn-accent btn-sm ${list.length < 2 ? 'disabled' : ''}" href="/compare.php?ids=${list.map(encodeURIComponent).join(',')}">Compare Now</a></div></div>`;
  }
  function syncCompare() { const list = cmp.get(); $$('[data-compare]').forEach(b => { const on = list.includes(b.dataset.compare); b.classList.toggle('on', on); b.textContent = on ? '✓ Added to Compare' : '+ Add to Compare'; }); }
  document.addEventListener('click', (e) => {
    const a = e.target.closest('[data-compare]');
    if (a) { e.preventDefault(); const id = a.dataset.compare, list = cmp.get();
      if (list.includes(id)) cmp.set(list.filter(x => x !== id)); else if (list.length >= 3) toast('You can compare up to 3 universities. Remove one first.'); else cmp.set(list.concat(id)); }
    const r = e.target.closest('[data-cmp-remove]'); if (r) cmp.set(cmp.get().filter(x => x !== r.dataset.cmpRemove));
    if (e.target.closest('[data-cmp-clear]')) cmp.set([]);
    const d = e.target.closest('.cmp-actions a.disabled'); if (d) { e.preventDefault(); toast('Add at least 2 universities to compare.'); }
  });
  // The compare bar only appears when a page has 'Add to Compare' buttons
  if ($('[data-compare]')) { drawTray(); syncCompare(); }
  // Compare page: picking a university reloads the page with it added
  $$('[data-compare-add]').forEach(s => s.addEventListener('change', () => {
    if (!s.value) return; const ids = (s.dataset.ids ? s.dataset.ids.split(',') : []).concat(s.value);
    location.href = '/compare.php?ids=' + ids.map(encodeURIComponent).join(',');
  }));

  /* ---------- Tabs: switch between panels that PHP already rendered ---------- */
  $$('[data-tabs]').forEach(tabs => {
    const group = tabs.dataset.tabs;
    tabs.addEventListener('click', (e) => {
      const b = e.target.closest('.tab'); if (!b) return;
      $$('.tab', tabs).forEach(x => { x.classList.toggle('active', x === b); x.setAttribute('aria-selected', x === b); });
      $$(`[data-panel="${group}"]`).forEach(p => (p.hidden = p.dataset.id !== b.dataset.id));
      if (tabs.hasAttribute('data-filter-cards')) $$('.exam-card[data-stream]').forEach(c => (c.hidden = b.dataset.id !== 'all' && c.dataset.stream !== b.dataset.id));
    });
  });

  /* ---------- University list: filters re-submit the form; quick search inside long filter lists ---------- */
  const ff = $('#filterForm');
  if (ff) {
    ff.addEventListener('change', (e) => { if (e.target.matches('input[type=checkbox]')) ff.submit(); });
    ff.addEventListener('input', (e) => {
      if (!e.target.matches('[data-fsearch]')) return;
      const q = e.target.value.toLowerCase();
      $$('label', e.target.closest('.fgroup')).forEach(l => (l.hidden = !l.dataset.label.includes(q)));
    });
  }
  $$('[data-autosubmit]').forEach(s => s.addEventListener('change', () => s.form && s.form.submit()));
  const fp = $('#filters');
  if (fp) { const o = $('#openFilters'), c = $('#closeFilters'); if (o) o.addEventListener('click', () => fp.classList.add('open')); if (c) c.addEventListener('click', () => fp.classList.remove('open')); }

  /* ---------- Exams page: highlight the exam in the address (#cat) ---------- */
  const target = location.hash && document.getElementById(decodeURIComponent(location.hash.slice(1)));
  if (target && target.classList.contains('exam-card')) { target.scrollIntoView({ block: 'center' }); target.style.boxShadow = '0 0 0 3px var(--accent)'; }

  /* ---------- University page: highlight the section tab in view ---------- */
  const links = $$('.c-tabs a');
  if (links.length && 'IntersectionObserver' in window) {
    const obs = new IntersectionObserver((entries) => entries.forEach(en => { if (en.isIntersecting) links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id)); }), { rootMargin: '-40% 0px -55% 0px' });
    links.forEach(a => { const s = $(a.getAttribute('href')); if (s) obs.observe(s); });
  }
})();
