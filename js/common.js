/* Shared site shell: header, mega menu, search suggestions, enquiry modal, compare tray, footer. */
(function(){
  const $ = (s, r) => (r || document).querySelector(s);
  const $$ = (s, r) => Array.from((r || document).querySelectorAll(s));
  const esc = (v) => String(v == null ? '' : v).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const store = {
    get(k, d){ try { const v = localStorage.getItem(k); return v ? JSON.parse(v) : d; } catch (e){ return d; } },
    set(k, v){ try { localStorage.setItem(k, JSON.stringify(v)); } catch (e){} }
  };
  const fee = (n) => n >= 100000 ? '₹' + (n / 100000).toFixed(n >= 1000000 ? 1 : 2).replace(/\.?0+$/, '') + ' L' : '₹' + n.toLocaleString('en-IN');
  const stream = (id) => EP.streams.find(s => s.id === id) || { name: id, icon: '🎓' };
  const college = (id) => EP.colleges.find(c => c.id === id);
  const initials = (name) => name.split(/\s+/).filter(w => /^[A-Z]/.test(w)).slice(0, 2).map(w => w[0]).join('');
  const hue = (s) => [...s].reduce((a, c) => a + c.charCodeAt(0), 0) % 360;
  const logo = (c, size) => `<span class="clogo${size ? ' ' + size : ''}" style="--h:${hue(c.id)}" aria-hidden="true">${esc(initials(c.name))}</span>`;
  const stars = (r) => r == null ? '<span class="muted small">Not yet rated</span>' : `<span class="rating"><b>${r.toFixed(1)}</b><span class="star">★</span></span>`;
  // Placement figures can be missing for partner universities: show that honestly instead of a number.
  const lpa = (v) => v == null ? '<span class="muted">Not published</span>' : v >= 100 ? `₹${+(v / 100).toFixed(2)} Crore` : `₹${v} LPA`;
  const pctTxt = (v) => v == null ? '<span class="muted">Not published</span>' : `${v}%`;
  const reviewsTxt = (c) => c.rating == null ? '' : `${c.reviews.toLocaleString('en-IN')} reviews`;
  const partnerTag = (c) => c.partner ? `<span class="badge partner">Admission Session ${esc(c.session)}</span>` : '';
  const param = (k) => new URLSearchParams(location.search).get(k);

  /* ---------- Header ---------- */
  function header(){
    const byStream = EP.streams.map(s => `<a href="colleges.html?stream=${s.id}">${s.icon} ${esc(s.name)} Colleges</a>`).join('');
    const byCity = EP.cities.map(c => `<a href="colleges.html?city=${encodeURIComponent(c.name)}">Colleges in ${esc(c.name)}</a>`).join('');
    const exams = EP.exams.map(e => `<a href="exams.html#${e.id}">${esc(e.name)}</a>`).join('');
    const courses = EP.streams.map(s => `<div><h5>${esc(s.name)}</h5>${EP.courses.filter(c => c.stream === s.id).map(c => `<a href="colleges.html?course=${encodeURIComponent(c.name)}">${esc(c.name)}</a>`).join('')}</div>`).join('');
    const page = location.pathname.split('/').pop() || 'index.html';
    const on = (p) => page === p ? ' class="active"' : '';
    $('#site-header').outerHTML = `
    <header class="site-header" id="siteHeader">
      <div class="container hdr-top">
        <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false"><span></span><span></span><span></span></button>
        <a href="index.html" class="brand" aria-label="${esc(EP.brand.name)} – home"><img class="brand-crest" src="images/logo-crest.png" alt="" width="54" height="48"><span class="brand-text"><b>UNI EDUTECH</b></span></a>
        <form class="hdr-search search-box" action="colleges.html" role="search">
          <span class="s-ico" aria-hidden="true">🔍</span>
          <input name="q" type="search" autocomplete="off" placeholder="Search colleges, courses, exams…" aria-label="Search">
          <div class="suggest" hidden></div>
        </form>
        <div class="hdr-actions">
          <button class="btn btn-accent btn-sm hdr-cta" data-enquire="counselling">Talk to an Expert</button>
          <a class="btn btn-light btn-sm hdr-cta hdr-call" href="tel:${EP.brand.phone.replace(/\s/g, '')}"><span aria-hidden="true">📞</span> ${esc(EP.brand.phone)}</a>
          <button class="btn btn-outline btn-sm" data-enquire="signup">Login / Sign Up</button>
        </div>
      </div>
      <nav class="mainnav" id="mainnav" aria-label="Main">
        <div class="container nav-inner">
          <div class="nav-item has-mega"><a href="colleges.html"${on('colleges.html')}>All Colleges <i>▾</i></a>
            <div class="mega"><div class="mega-col"><h5>By Stream</h5>${byStream}</div><div class="mega-col"><h5>By City</h5>${byCity}</div>
            <div class="mega-col mega-promo"><h5>Not sure where to apply?</h5><p>Talk to an expert counsellor — free, one-on-one guidance.</p><button class="btn btn-accent btn-sm" data-enquire="counselling">Get Free Counselling</button></div></div></div>
          <div class="nav-item has-mega"><a href="exams.html"${on('exams.html')}>Exams <i>▾</i></a><div class="mega mega-sm"><div class="mega-col cols-2">${exams}</div></div></div>
          <div class="nav-item has-mega"><a href="colleges.html">Courses <i>▾</i></a><div class="mega mega-courses">${courses}</div></div>
          <div class="nav-item"><a href="compare.html"${on('compare.html')}>Compare Colleges</a></div>
          <div class="nav-item"><a href="index.html#news">News</a></div>
          <div class="nav-item"><a href="colleges.html?sort=rank">Rankings</a></div>
          <div class="nav-item"><a href="colleges.html?partner=1" class="nav-hl">Admission 2026-27 <span class="pill-new">New</span></a></div>
        </div>
      </nav>
    </header>`;
    wireHeader();
  }

  function wireHeader(){
    const hb = $('#hamburger'), nav = $('#mainnav');
    hb.addEventListener('click', () => { const o = nav.classList.toggle('open'); hb.setAttribute('aria-expanded', o); document.body.classList.toggle('nav-open', o); });
    // On touch/mobile, first tap on a mega item expands it
    $$('.has-mega > a', nav).forEach(a => a.addEventListener('click', (e) => {
      if (window.matchMedia('(max-width: 900px)').matches){ e.preventDefault(); a.parentElement.classList.toggle('expanded'); }
    }));
    window.addEventListener('scroll', () => $('#siteHeader').classList.toggle('scrolled', scrollY > 10), { passive: true });
    $$('.search-box').forEach(wireSearch);
  }

  /* ---------- Search suggestions (colleges, courses, exams) ---------- */
  function suggestions(q){
    q = q.trim().toLowerCase(); if (!q) return [];
    const hit = (s) => s.toLowerCase().includes(q);
    return [
      ...EP.colleges.filter(c => hit(c.name) || hit(c.city)).slice(0, 5).map(c => ({ label: c.name, sub: c.city + ' · College', href: 'college.html?id=' + c.id })),
      ...EP.courses.filter(c => hit(c.name) || hit(c.full)).slice(0, 3).map(c => ({ label: c.name, sub: c.full + ' · Course', href: 'colleges.html?course=' + encodeURIComponent(c.name) })),
      ...EP.exams.filter(e => hit(e.name) || hit(e.full)).slice(0, 3).map(e => ({ label: e.name, sub: e.full + ' · Exam', href: 'exams.html#' + e.id }))
    ].slice(0, 8);
  }
  function wireSearch(form){
    const input = $('input', form), box = $('.suggest', form); let idx = -1;
    const draw = () => {
      const list = suggestions(input.value); idx = -1;
      box.hidden = !list.length;
      box.innerHTML = list.map((s, i) => `<a href="${s.href}" data-i="${i}"><b>${esc(s.label)}</b><small>${esc(s.sub)}</small></a>`).join('');
    };
    input.addEventListener('input', draw);
    input.addEventListener('focus', draw);
    input.addEventListener('keydown', (e) => {
      const items = $$('a', box); if (!items.length) return;
      if (e.key === 'ArrowDown' || e.key === 'ArrowUp'){ e.preventDefault(); idx = (idx + (e.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length; items.forEach((a, i) => a.classList.toggle('on', i === idx)); }
      if (e.key === 'Enter' && idx > -1){ e.preventDefault(); location.href = items[idx].href; }
      if (e.key === 'Escape') box.hidden = true;
    });
    document.addEventListener('click', (e) => { if (!form.contains(e.target)) box.hidden = true; });
  }

  /* ---------- Enquiry modal (Apply / Brochure / Counselling / Sign up) ---------- */
  const MODES = {
    apply: { title: 'Apply Now', btn: 'Submit Application', done: 'Application received! Our admission advisor will call you within 24 hours.' },
    brochure: { title: 'Download Brochure', btn: 'Get Brochure', done: 'Thanks! The brochure will be sent to your email and WhatsApp shortly.' },
    counselling: { title: 'Get Free Counselling', btn: 'Request a Call Back', done: 'Thanks! A counsellor will call you within 24 hours.' },
    signup: { title: 'Sign Up', btn: 'Create Account', done: 'Welcome aboard! We\'ll send personalised college updates to you.' },
    review: { title: 'Write a Review', btn: 'Continue', done: 'Thanks! We\'ll send you a link to write your verified review.' },
    compare: { title: 'Get Expert Comparison', btn: 'Request Comparison', done: 'Thanks! A counsellor will call you to walk through the comparison.' }
  };
  function modal(){
    const el = document.createElement('div');
    el.className = 'modal-backdrop'; el.id = 'enquiry'; el.hidden = true;
    el.innerHTML = `<div class="modal" role="dialog" aria-modal="true" aria-labelledby="mTitle">
      <button class="modal-x" data-close aria-label="Close">×</button>
      <div class="modal-side"><h4>Why register with ${esc(EP.brand.name)}?</h4><ul><li>✔ Free expert counselling</li><li>✔ Direct admission support</li><li>✔ Scholarship &amp; loan guidance</li><li>✔ Application deadline alerts</li></ul></div>
      <form class="modal-form" id="mForm" novalidate>
        <h3 id="mTitle"></h3><p class="muted" id="mSub"></p>
        <p class="modal-call">Prefer to talk now? Call our expert: <a href="tel:${EP.brand.phone.replace(/\s/g, '')}"><b>📞 ${esc(EP.brand.phone)}</b></a></p>
        <div class="f-row"><label>Full Name<input name="name" required minlength="2" placeholder="Enter your name"></label></div>
        <div class="f-row two"><label>Mobile<input name="mobile" type="tel" required pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" placeholder="10-digit mobile"></label>
          <label>Email<input name="email" type="email" placeholder="you@example.com"></label></div>
        <div class="f-row two"><label>City<input name="city" placeholder="Your city"></label>
          <label>Course Interested<select name="course" required><option value="">Select course</option>${EP.courses.map(c => `<option>${esc(c.name)}</option>`).join('')}</select></label></div>
        <input type="hidden" name="college"><input type="hidden" name="mode">
        <input class="hp-field" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <label class="consent"><input type="checkbox" name="consent" required checked> I agree to be contacted by ${esc(EP.brand.name)} via call, SMS, email and WhatsApp.</label>
        <button class="btn btn-accent btn-block" type="submit" id="mBtn"></button>
        <p class="form-msg" id="mMsg" role="status"></p>
      </form></div>`;
    document.body.appendChild(el);
    el.addEventListener('click', (e) => { if (e.target === el || e.target.closest('[data-close]')) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !el.hidden) close(); });
    $('#mForm').addEventListener('submit', submit);
  }
  function open(mode, collegeId, course){
    const m = MODES[mode] || MODES.counselling; const c = collegeId && college(collegeId);
    const f = $('#mForm'); f.reset(); f.hidden = false;
    $$('.invalid', f).forEach(x => x.classList.remove('invalid'));
    $('#mTitle').textContent = m.title + (c ? ' — ' + c.name : '');
    $('#mSub').textContent = c ? `${c.city} · ${c.approvals.join(', ')}` : 'Fill in your details and our expert will get in touch.';
    $('#mBtn').textContent = m.btn; $('#mMsg').textContent = ''; $('#mMsg').className = 'form-msg';
    f.college.value = c ? c.id : ''; f.mode.value = mode;
    if (course) f.course.value = course;
    else if (c && c.courses.length === 1) f.course.value = c.courses[0].course;
    $('#enquiry').hidden = false; document.body.classList.add('modal-open');
    setTimeout(() => f.name.focus(), 50);
  }
  function close(){ $('#enquiry').hidden = true; document.body.classList.remove('modal-open'); }
  async function submit(e){
    e.preventDefault(); const f = e.target; let ok = true;
    $$('input:not([type=hidden]):not(.hp-field), select', f).forEach(x => { const v = x.checkValidity(); x.classList.toggle('invalid', !v); ok = ok && v; });
    if (!ok){ $('#mMsg').className = 'form-msg err'; $('#mMsg').textContent = 'Please enter your name, a valid 10-digit mobile number and a course.'; return; }
    const c = college(f.college.value), mode = f.mode.value;
    const lead = { at: new Date().toISOString(), name: f.name.value.trim(), mobile: f.mobile.value.replace(/\D/g, '').slice(-10), email: f.email.value.trim(), city: f.city.value.trim(),
      course: f.course.value, college: c ? c.name : '', type: MODES[mode] ? MODES[mode].title : 'Enquiry', page: location.pathname.split('/').pop() || 'index.html' };
    $('#mBtn').disabled = true; $('#mMsg').className = 'form-msg'; $('#mMsg').textContent = 'Sending…';
    // Sent to the website API (saved on the server and passed to the CRM). Opened without the server, it is kept in this browser only.
    let sent = false;
    if (location.protocol.startsWith('http')){
      try {
        const r = await fetch('/api/enquiries', { method: 'POST', headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name: lead.name, mobile: lead.mobile, email: lead.email, city: lead.city, course: lead.course, college: c ? c.id : '', type: mode, website: f.website.value }) });
        if (r.status === 422){ const j = await r.json(); $('#mMsg').className = 'form-msg err'; $('#mMsg').textContent = Object.values((j.error && j.error.errors) || {})[0] || 'Please check your details.'; $('#mBtn').disabled = false; return; }
        if (r.status === 429){ $('#mMsg').className = 'form-msg err'; $('#mMsg').textContent = 'Too many requests. Please try again in a minute.'; $('#mBtn').disabled = false; return; }
        sent = r.ok;
      } catch (err){ sent = false; }
    }
    if (!sent) store.set('ep_leads', store.get('ep_leads', []).concat([lead]));
    $('#mMsg').className = 'form-msg ok'; $('#mMsg').textContent = (MODES[mode] || MODES.counselling).done;
    setTimeout(() => { $('#mBtn').disabled = false; close(); }, 2200);
  }
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-enquire]'); if (!t) return;
    e.preventDefault(); open(t.dataset.enquire, t.dataset.college, t.dataset.course);
  });

  /* ---------- Compare tray (up to 3 colleges) ---------- */
  const cmp = { get: () => store.get('ep_compare', []).filter(college), set: (v) => { store.set('ep_compare', v); drawTray(); syncCompareButtons(); } };
  function toggleCompare(id){
    const list = cmp.get();
    if (list.includes(id)) cmp.set(list.filter(x => x !== id));
    else if (list.length >= 3) toast('You can compare up to 3 colleges. Remove one first.');
    else cmp.set(list.concat(id));
  }
  function drawTray(){
    let t = $('#cmpTray'); const list = cmp.get();
    if (!t){ t = document.createElement('div'); t.id = 'cmpTray'; t.className = 'cmp-tray'; document.body.appendChild(t); }
    t.classList.toggle('show', list.length > 0);
    t.innerHTML = `<div class="container cmp-inner"><b>Compare (${list.length}/3)</b><div class="cmp-chips">${list.map(id => { const c = college(id); return `<span class="chip">${logo(c, 'xs')} ${esc(c.name)}<button data-cmp-remove="${id}" aria-label="Remove">×</button></span>`; }).join('')}</div>
      <div class="cmp-actions"><button class="btn btn-ghost btn-sm" data-cmp-clear>Clear</button><a class="btn btn-accent btn-sm ${list.length < 2 ? 'disabled' : ''}" href="compare.html?ids=${list.join(',')}">Compare Now</a></div></div>`;
  }
  function syncCompareButtons(){ const list = cmp.get(); $$('[data-compare]').forEach(b => { const on = list.includes(b.dataset.compare); b.classList.toggle('on', on); b.textContent = on ? '✓ Added to Compare' : '+ Add to Compare'; }); }
  document.addEventListener('click', (e) => {
    const a = e.target.closest('[data-compare]'); if (a){ e.preventDefault(); toggleCompare(a.dataset.compare); }
    const r = e.target.closest('[data-cmp-remove]'); if (r) cmp.set(cmp.get().filter(x => x !== r.dataset.cmpRemove));
    if (e.target.closest('[data-cmp-clear]')) cmp.set([]);
    const d = e.target.closest('.cmp-actions a.disabled'); if (d){ e.preventDefault(); toast('Add at least 2 colleges to compare.'); }
  });

  function toast(msg){
    let t = $('#toast'); if (!t){ t = document.createElement('div'); t.id = 'toast'; t.className = 'toast'; t.setAttribute('role', 'status'); document.body.appendChild(t); }
    t.textContent = msg; t.classList.add('show'); clearTimeout(t._h); t._h = setTimeout(() => t.classList.remove('show'), 2600);
  }

  /* ---------- Footer ---------- */
  function footer(){
    const top = [...EP.colleges].sort((a, b) => a.rank - b.rank).slice(0, 6);
    $('#site-footer').outerHTML = `
    <section class="cta-band"><div class="container cta-inner"><div><h3>Confused about which college to choose?</h3><p>Get personalised guidance from our admission experts — it's free.</p></div>
      <div class="cta-btns"><button class="btn btn-accent" data-enquire="counselling">Talk to an Expert</button><a class="btn btn-light" href="tel:${EP.brand.phone.replace(/\s/g, '')}">📞 ${esc(EP.brand.phone)}</a></div></div></section>
    <footer class="site-footer"><div class="container foot-grid">
      <div class="foot-brand"><a href="index.html" class="brand light" aria-label="${esc(EP.brand.name)} – home"><img class="brand-crest" src="images/logo-crest.png" alt="" width="54" height="48"><span class="brand-text"><b>UNI EDUTECH</b></span></a>
        <p>${esc(EP.brand.tagline)} Explore colleges, compare courses and fees, and get free admission counselling.</p>
        <p>📞 ${esc(EP.brand.phone)}<br>✉️ ${esc(EP.brand.email)}<br>📍 ${esc(EP.brand.address)}</p></div>
      <div><h5>Top Colleges</h5>${top.map(c => `<a href="college.html?id=${c.id}">${esc(c.name)}</a>`).join('')}</div>
      <div><h5>Top Exams</h5>${EP.exams.slice(0, 6).map(e => `<a href="exams.html#${e.id}">${esc(e.name)}</a>`).join('')}</div>
      <div><h5>Explore</h5>${EP.streams.slice(0, 6).map(s => `<a href="colleges.html?stream=${s.id}">${esc(s.name)} Colleges</a>`).join('')}</div>
      <div><h5>${esc(EP.brand.name)}</h5><a href="index.html#about">About Us</a><a href="#" data-enquire="counselling">Contact Us</a><a href="compare.html">Compare Colleges</a><a href="#" data-enquire="review">Write a Review</a><a href="leads.html">Enquiries (Admin)</a></div>
    </div><div class="container foot-bottom">© ${new Date().getFullYear()} ${esc(EP.brand.name)}. All rights reserved. · Partner university details (LPU, Shoolini, Bennett, Manipal University Jaipur and Sikkim Manipal University online) are from their official websites; fees can change, so confirm before applying.</div></footer>
    <button class="float-help" data-enquire="counselling" aria-label="Talk to an expert">💬 <span>Talk to an Expert</span></button>`;
  }

  EP.ui = { $, $$, esc, fee, stream, college, logo, stars, lpa, pctTxt, reviewsTxt, partnerTag, param, open, toast, syncCompareButtons, wireSearch };
  document.addEventListener('DOMContentLoaded', () => { header(); footer(); modal(); drawTray(); });
  // Page scripts render after the shell exists
  EP.onReady = (fn) => document.addEventListener('DOMContentLoaded', () => { fn(); syncCompareButtons(); });
})();
