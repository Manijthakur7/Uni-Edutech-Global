/* College detail: overview, courses & fees, admission, placements, reviews, similar colleges */
EP.onReady(() => {
  const { $, $$, esc, fee, stream, college, logo, stars, lpa, pctTxt, reviewsTxt, partnerTag, param } = EP.ui;
  const root = $('#college');
  const c = college(param('id'));
  if (!c){
    root.innerHTML = `<div class="container section"><div class="card empty"><div class="ico">🏫</div><h3>College not found</h3><p class="muted">The college you're looking for isn't listed.</p><a class="btn btn-primary" href="colleges.html">Browse all colleges</a></div></div>`;
    return;
  }
  document.title = `${c.name}, ${c.city} – Courses, Fees, Admission 2027, Placements | ${EP.brand.name}`;

  const reviews = EP.reviews.filter(r => r.college === c.id);
  const similar = EP.colleges.filter(x => x.id !== c.id && x.streams.some(s => c.streams.includes(s))).sort((a, b) => a.rank - b.rank).slice(0, 4);
  const byStream = c.streams.map(s => ({ s, rows: c.courses.filter(x => x.stream === s) }));

  root.innerHTML = `
  <section class="c-hero" style="background-image:url('${c.img}')">
    <div class="container">
      <div class="crumbs"><a href="index.html">Home</a> › <a href="colleges.html">Colleges</a> › <a href="colleges.html?city=${encodeURIComponent(c.cityGroup)}">${esc(c.cityGroup)}</a> › ${esc(c.name)}</div>
      <div class="c-head">${logo(c, 'lg')}<div><h1>${esc(c.name)}</h1>
        <div class="c-meta"><span>📍 ${esc(c.city)}${c.city !== 'Online' ? ', ' + esc(c.state) : ''}</span><span>🏛 ${esc(c.type)}</span><span>📅 Estd. ${c.estd}</span><span>✔ ${esc(c.approvals.join(', '))}</span>${stars(c.rating)}${c.rating == null ? '' : `<span>${reviewsTxt(c)}</span>`}</div></div></div>
      ${c.photoCredit ? `<a class="photo-credit" href="${esc(c.photoCredit[1])}" target="_blank" rel="noopener">📷 ${esc(c.photoCredit[0])}</a>` : ''}
      <div class="c-cta"><button class="btn btn-accent" data-enquire="apply" data-college="${c.id}">Apply Now</button><button class="btn btn-light" data-enquire="brochure" data-college="${c.id}">↓ Download Brochure</button><button class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.4)" data-compare="${c.id}">+ Add to Compare</button></div>
    </div>
  </section>
  <nav class="c-tabs" aria-label="College sections"><div class="container">
    ${[['info', 'Info'], ['courses', 'Courses & Fees'], ['admission', `Admission ${c.session || '2027'}`], ['placements', 'Placements'], ['reviews', 'Reviews'], ['similar', 'Similar Colleges']].map(([id, l], i) => `<a href="#${id}"${i ? '' : ' class="active"'}>${l}</a>`).join('')}
  </div></nav>
  <div class="container c-layout">
    <div>
      <section class="card c-sec" id="info"><h2>${esc(c.name)} — Highlights</h2>${c.partner ? `<div class="partner-banner"><b>Admission Session ${esc(c.session)}</b> · Apply through our counsellors · <a href="${esc(c.website)}" target="_blank" rel="noopener">Official website ↗</a></div>` : ''}<p>${esc(c.about)}</p>
        <div class="kv">
          <div><span>Established</span><b>${c.estd}</b></div><div><span>Institution type</span><b>${esc(c.type)}</b></div><div><span>Approvals</span><b>${esc(c.approvals.join(', '))}</b></div>
          <div><span>Programmes</span><b>${c.courses.length}</b></div><div><span>Fees start at</span><b>${fee(c.minFee)} / yr</b></div>${c.partner ? `<div><span>Rankings</span><b>${esc(c.ranking)}</b></div>` : `<div><span>Uni Edutech Rank</span><b>#${c.rank} of ${EP.colleges.length}</b></div>`}
          <div><span>${esc(c.placement.avgLabel || 'Average package')}</span><b>${lpa(c.placement.avg)}</b></div><div><span>${esc(c.placement.highLabel || 'Highest package')}</span><b>${lpa(c.placement.high)}</b></div><div><span>Exams accepted</span><b>${esc(c.exams.join(', ') || (c.partner ? 'As per the university admission process' : 'Direct / Merit'))}</b></div>
          ${(c.facts || []).map(([k, v]) => `<div><span>${esc(k)}</span><b>${esc(v)}</b></div>`).join('')}
        </div></section>

      <section class="card c-sec" id="courses"><h2>Courses &amp; Fees ${c.session || '2027'}</h2>
        ${byStream.map(g => `<h4 style="margin-top:14px">${stream(g.s).icon} ${esc(stream(g.s).name)}</h4>
        <div class="table-wrap"><table class="dtable"><thead><tr><th>Course</th><th>Duration</th><th>1st Year Fees</th><th>Seats</th><th>Eligibility / Exams</th><th></th></tr></thead><tbody>
        ${g.rows.map(x => `<tr><td><b>${esc(x.course)}</b><div class="muted small">${esc(x.level)}</div></td><td>${x.years} year${x.years === 1 ? '' : 's'}</td><td><b style="color:var(--green)">${fee(x.fee)}</b></td><td>${x.seats == null ? '<span class="muted">Ask counsellor</span>' : x.seats.toLocaleString('en-IN')}</td>
          <td>${esc(x.exams.join(', ') || (c.partner ? 'As per university norms' : 'Merit-based'))}</td><td><button class="btn btn-accent btn-sm" data-enquire="apply" data-college="${c.id}" data-course="${esc(x.course)}">Apply</button></td></tr>`).join('')}
        </tbody></table></div>`).join('')}
        <p class="muted small" style="margin-top:12px">${c.partner ? `${esc(c.feeNote)} Source: <a href="${esc(c.feeSource)}" target="_blank" rel="noopener">official fee structure ↗</a>. Always confirm the current fee with the university before paying.` : 'Fees are indicative first-year tuition fees and may change. Ask our counsellor for the current fee structure and scholarships.'}</p></section>

      <section class="card c-sec" id="admission"><h2>Admission Process ${c.session || '2027'}</h2>
        <ol class="steps">
          <li><b>Check eligibility</b><span class="muted">Minimum marks in the qualifying exam as per the programme (usually 50–60% in 10+2 for UG, graduation for PG).</span></li>
          <li><b>Appear for the entrance exam</b><span class="muted">${c.admissionNote ? esc(c.admissionNote) : c.partner ? `Follow ${esc(c.name)}'s own admission process${c.exams.length ? ` (${esc(c.exams.join(', '))})` : ''}. Our counsellor will confirm the entrance test, eligibility and deadlines for the ${esc(c.session)} session.` : c.exams.length ? `Accepted exams: ${esc(c.exams.join(', '))}. Some programmes also admit on merit.` : 'Admission is merit-based on qualifying exam marks.'}</span></li>
          <li><b>Apply online</b><span class="muted">Fill the application form and upload documents — our advisor can do this with you.</span></li>
          <li><b>Counselling &amp; seat allotment</b><span class="muted">Shortlisted candidates are called for counselling / interview.</span></li>
          <li><b>Pay fees &amp; confirm your seat</b><span class="muted">Submit the admission fee and original documents for verification.</span></li>
        </ol>
        <div style="margin-top:16px"><button class="btn btn-primary" data-enquire="apply" data-college="${c.id}">Start my application</button></div></section>

      <section class="card c-sec" id="placements"><h2>Placements</h2>
        <div class="kv"><div><span>${esc(c.placement.avgLabel || 'Average package')}</span><b>${lpa(c.placement.avg)}</b></div><div><span>${esc(c.placement.highLabel || 'Highest package')}</span><b>${lpa(c.placement.high)}</b></div><div><span>Students placed</span><b>${pctTxt(c.placement.pct)}</b>${c.placement.pct == null ? '' : `<div class="bar"><span style="width:${c.placement.pct}%"></span></div>`}</div></div>
        <p class="muted small" style="margin-top:12px">${c.placementNote ? `${esc(c.placementNote)} <a href="${esc(c.placementSource)}" target="_blank" rel="noopener">Source ↗</a>.` : c.partner ? `Verified placement statistics for ${esc(c.name)} have not been added yet. Check the university's official placement report on its <a href="${esc(c.website)}" target="_blank" rel="noopener">website ↗</a>.` : 'Placement figures are for the latest reported batch. Package details vary by programme.'}</p></section>

      <section class="card c-sec" id="reviews"><h2>Student Reviews</h2>
        <div style="display:flex;gap:14px;align-items:center;margin-bottom:14px">
          ${c.rating == null ? '<p class="muted">No ratings yet.</p>' : `<div style="font-size:2.4rem;font-weight:800;font-family:var(--head)">${c.rating.toFixed(1)}</div><div>${stars(c.rating)}<div class="muted small">Overall rating · ${reviewsTxt(c)}</div></div>`}
        </div>
        ${reviews.map(r => `<div class="card review" style="margin-bottom:10px">${stars(r.rating)}<p>“${esc(r.text)}”</p><div class="who"><span class="avatar">${esc(r.name[0])}</span><div><b>${esc(r.name)}</b><div class="muted small">${esc(r.course)}</div></div></div></div>`).join('')
          || '<p class="muted">No written reviews yet. Studied here?</p>'}
        <button class="btn btn-outline btn-sm" data-enquire="review" data-college="${c.id}">✍️ Write a review</button></section>

      <section class="c-sec" id="similar" style="padding-left:0;padding-right:0"><h2>Similar Colleges</h2>
        <div class="grid g-2">${similar.map(s => `<div class="card prog-card"><div class="cc-title">${logo(s)}<div><h3 style="font-size:1rem;margin:0"><a href="college.html?id=${s.id}">${esc(s.name)}</a></h3><div class="muted small">${esc(s.city)} · ${stars(s.rating)}</div></div></div>
          <div class="prog-stats"><div><b>${fee(s.minFee)}+</b>Fees / yr</div><div><b>${lpa(s.placement.avg)}</b>${esc(s.placement.avgShort || 'Avg. package')}</div><div><b>${s.partner ? 'Partner' : '#' + s.rank}</b>${s.partner ? esc(s.session) : 'Rank'}</div></div>
          <div class="prog-links"><a class="link" href="college.html?id=${s.id}">View details</a><a class="link" href="compare.html?ids=${c.id},${s.id}">Compare</a><a class="link" href="#" data-enquire="apply" data-college="${s.id}">Apply</a></div></div>`).join('')}</div></section>
    </div>

    <aside class="card side-card">
      <h4>Interested in ${esc(c.name)}?</h4>
      <p class="muted small">Get fee details, scholarships and a call from our admission advisor.</p>
      <form class="side-form" id="sideForm" novalidate>
        <label>Full Name<input name="name" required minlength="2" placeholder="Your name"></label>
        <label>Mobile<input name="mobile" type="tel" required pattern="[6-9][0-9]{9}" maxlength="10" inputmode="numeric" placeholder="10-digit mobile"></label>
        <label>Course<select name="course" required><option value="">Select course</option>${c.courses.map(x => `<option>${esc(x.course)}</option>`).join('')}</select></label>
        <button class="btn btn-accent btn-block" type="submit">Get Free Counselling</button>
        <p class="form-msg" id="sideMsg" role="status"></p>
      </form>
    </aside>
  </div>`;

  // The side form hands off to the shared enquiry modal, pre-filled
  $('#sideForm').addEventListener('submit', (e) => {
    e.preventDefault(); const f = e.target; let ok = true;
    $$('input, select', f).forEach(x => { const v = x.checkValidity(); x.classList.toggle('invalid', !v); ok = ok && v; });
    if (!ok){ $('#sideMsg').className = 'form-msg err'; $('#sideMsg').textContent = 'Enter your name, a valid 10-digit mobile and a course.'; return; }
    EP.ui.open('apply', c.id, f.course.value);
    const m = $('#mForm'); m.name.value = f.name.value; m.mobile.value = f.mobile.value; m.email.focus();
  });

  // Highlight the tab for the section in view
  const links = $$('.c-tabs a');
  const obs = new IntersectionObserver((entries) => entries.forEach(en => { if (en.isIntersecting) links.forEach(a => a.classList.toggle('active', a.getAttribute('href') === '#' + en.target.id)); }), { rootMargin: '-40% 0px -55% 0px' });
  links.forEach(a => { const s = $(a.getAttribute('href')); if (s) obs.observe(s); });
});
