/* College listing with filters, sort and URL-synced state */
EP.onReady(() => {
  const { $, $$, esc, fee, stream, logo, stars, lpa, reviewsTxt, partnerTag, param } = EP.ui;
  const FEES = [{ id: 'lt1', name: 'Below ₹1 Lakh', test: f => f < 100000 }, { id: '1to3', name: '₹1 – 3 Lakh', test: f => f >= 100000 && f < 300000 },
    { id: '3to5', name: '₹3 – 5 Lakh', test: f => f >= 300000 && f < 500000 }, { id: 'gt5', name: 'Above ₹5 Lakh', test: f => f >= 500000 }];
  const multi = (k) => (param(k) || '').split(',').filter(Boolean);
  const S = { q: param('q') || '', stream: multi('stream'), course: multi('course'), city: multi('city'), type: multi('type'), fees: multi('fees'), exam: multi('exam'), rating: param('rating') || '', sort: param('sort') || 'rank' };

  const count = (fn) => EP.colleges.filter(fn).length;
  const uniq = (arr) => [...new Set(arr)];
  const GROUPS = [
    { key: 'stream', title: 'Stream', opts: EP.streams.map(s => ({ v: s.id, l: s.name, n: count(c => c.streams.includes(s.id)) })).filter(o => o.n) },
    { key: 'course', title: 'Course', search: true, opts: EP.courses.map(c => ({ v: c.name, l: c.name, n: count(col => col.courses.some(x => x.course === c.name)) })).filter(o => o.n) },
    { key: 'city', title: 'City', search: true, opts: uniq(EP.colleges.map(c => c.cityGroup)).sort().map(v => ({ v, l: v, n: count(c => c.cityGroup === v) })) },
    { key: 'type', title: 'Ownership', opts: ['Government', 'Private', 'Deemed'].map(v => ({ v, l: v, n: count(c => c.type === v) })).filter(o => o.n) },
    { key: 'fees', title: 'Total Fees (1st year)', opts: FEES.map(f => ({ v: f.id, l: f.name, n: count(c => c.courses.some(x => f.test(x.fee))) })) },
    { key: 'exam', title: 'Exam Accepted', search: true, opts: EP.exams.map(e => ({ v: e.name, l: e.name, n: count(c => c.exams.includes(e.name)) })).filter(o => o.n) },
    // Rating filter hidden: partner universities have no verified ratings yet
  ];

  $('#filterGroups').innerHTML = GROUPS.map(g => `<div class="fgroup" data-group="${g.key}"><h5>${g.title}</h5>
    ${g.search ? `<input class="fsearch" type="search" placeholder="Search ${g.title.toLowerCase()}" data-fsearch>` : ''}
    <div class="flist">${g.opts.map(o => `<label data-label="${esc(o.l.toLowerCase())}"><input type="${g.radio ? 'radio' : 'checkbox'}" name="${g.key}" value="${esc(o.v)}"> ${esc(o.l)}${o.n != null ? `<small>${o.n}</small>` : ''}</label>`).join('')}</div></div>`).join('');

  const syncInputs = () => GROUPS.forEach(g => $$(`[name="${g.key}"]`).forEach(i => (i.checked = g.radio ? S[g.key] === i.value : S[g.key].includes(i.value))));

  function matches(c){
    const q = S.q.toLowerCase();
    if (q && ![c.name, c.city, c.state, ...c.courses.map(x => x.course), ...c.exams].some(s => s.toLowerCase().includes(q))) return false;
    if (S.stream.length && !S.stream.some(s => c.streams.includes(s))) return false;
    if (S.course.length && !c.courses.some(x => S.course.includes(x.course))) return false;
    if (S.city.length && !S.city.includes(c.cityGroup)) return false;
    if (S.type.length && !S.type.includes(c.type)) return false;
    if (S.fees.length && !c.courses.some(x => S.fees.some(id => FEES.find(f => f.id === id).test(x.fee)))) return false;
    if (S.exam.length && !S.exam.some(e => c.exams.includes(e))) return false;
    if (S.rating && (c.rating ?? 0) < Number(S.rating)) return false;
    if (param('partner') && !c.partner) return false;
    return true;
  }
  // The fee shown on the card follows the selected course/stream when there is one
  const focusCourse = (c) => c.courses.find(x => S.course.includes(x.course)) || c.courses.find(x => S.stream.includes(x.stream)) || c.courses.reduce((a, b) => a.fee <= b.fee ? a : b);
  const SORTS = { rank: (a, b) => a.rank - b.rank, rating: (a, b) => (b.rating ?? -1) - (a.rating ?? -1), placement: (a, b) => (b.placement.avg ?? -1) - (a.placement.avg ?? -1),
    feeLow: (a, b) => focusCourse(a).fee - focusCourse(b).fee, feeHigh: (a, b) => focusCourse(b).fee - focusCourse(a).fee };

  function card(c){
    const fc = focusCourse(c);
    return `<article class="card college-card">
      <a class="cc-img" href="college.html?id=${c.id}" style="background-image:url('${c.img}'),linear-gradient(135deg,#c7d7f5,#1f4fa3)" aria-label="${esc(c.name)}"><span class="rank-tag">${c.partner ? `Admission partner · ${esc(c.session)}` : `#${c.rank} Uni Edutech Rank`}</span></a>
      <div class="cc-body">
        <div class="cc-title">${logo(c)}<div><h3><a href="college.html?id=${c.id}">${esc(c.name)}</a></h3>
          <div class="meta"><span>📍 ${esc(c.city)}${c.city !== 'Online' ? ', ' + esc(c.state) : ''}</span><span>${esc(c.type)}</span><span>Estd. ${c.estd}</span>${stars(c.rating)}${c.rating == null ? '' : `<span>(${reviewsTxt(c)})</span>`}</div>${partnerTag(c)}</div></div>
        <div class="cc-stats"><div><span>${esc(fc.course)} fees (1st yr)</span><b>${fee(fc.fee)}</b></div><div><span>${esc(c.placement.avgShort || 'Avg. package')}</span><b>${lpa(c.placement.avg)}</b></div><div><span>Highest package</span><b>${lpa(c.placement.high)}</b></div><div><span>Approvals</span><b>${esc(c.approvals.slice(0, 2).join(', '))}</b></div></div>
        <div class="cc-courses">${c.courses.slice(0, 6).map(x => `<span class="badge${S.course.includes(x.course) ? ' blue' : ''}">${esc(x.course)}</span>`).join('')}${c.exams.length ? `<span class="badge orange">Exams: ${esc(c.exams.slice(0, 3).join(', '))}</span>` : ''}</div>
        <div class="cc-foot"><button class="btn btn-ghost btn-sm" data-compare="${c.id}">+ Add to Compare</button>
          <div class="btns"><button class="btn btn-outline btn-sm" data-enquire="brochure" data-college="${c.id}">↓ Brochure</button><button class="btn btn-accent btn-sm" data-enquire="apply" data-college="${c.id}" data-course="${esc(fc.course)}">Apply Now</button></div></div>
      </div></article>`;
  }

  function render(){
    const list = EP.colleges.filter(matches).sort(SORTS[S.sort] || SORTS.rank);
    $('#count').textContent = `${list.length} college${list.length === 1 ? '' : 's'} found`;
    $('#results').innerHTML = list.map(card).join('') || `<div class="card empty"><div class="ico">🔎</div><h3>No colleges match these filters</h3><p class="muted">Try removing a filter, or ask a counsellor to find options for you.</p><button class="btn btn-accent" data-enquire="counselling">Get Free Counselling</button></div>`;
    // Title reflects the main filter, e.g. "MBA Colleges in Delhi NCR"
    const what = S.course.length === 1 ? S.course[0] : S.stream.length === 1 ? stream(S.stream[0]).name : S.exam.length === 1 ? `${S.exam[0]} Accepting` : 'Top';
    const where = S.city.length === 1 ? (S.city[0] === 'Online' ? ' — Online' : ` in ${S.city[0]}`) : ' in India';
    $('#listTitle').textContent = S.q ? `Results for “${S.q}”` : `${what} Colleges${where}`;
    document.title = `${$('#listTitle').textContent} | ${EP.brand.name}`;
    const chips = [];
    if (S.q) chips.push(['q', S.q, `“${S.q}”`]);
    ['stream', 'course', 'city', 'type', 'exam'].forEach(k => S[k].forEach(v => chips.push([k, v, k === 'stream' ? stream(v).name : v])));
    S.fees.forEach(v => chips.push(['fees', v, FEES.find(f => f.id === v).name]));
    if (S.rating) chips.push(['rating', S.rating, `${S.rating}★ & above`]);
    $('#activeFilters').innerHTML = chips.map(([k, v, l]) => `<span class="chip">${esc(l)}<button data-rm="${k}" data-v="${esc(v)}" aria-label="Remove ${esc(l)}">×</button></span>`).join('');
    const p = new URLSearchParams();
    Object.entries(S).forEach(([k, v]) => { const s = Array.isArray(v) ? v.join(',') : v; if (s && !(k === 'sort' && s === 'rank')) p.set(k, s); });
    history.replaceState(null, '', 'colleges.html' + (p.toString() ? '?' + p : ''));
    EP.ui.syncCompareButtons();
  }

  $('#filterGroups').addEventListener('change', (e) => {
    const i = e.target; if (!i.name) return;
    const g = GROUPS.find(x => x.key === i.name);
    if (g.radio) S[i.name] = i.value;
    else S[i.name] = $$(`[name="${i.name}"]:checked`).map(x => x.value);
    render();
  });
  $('#filterGroups').addEventListener('input', (e) => {
    if (!e.target.matches('[data-fsearch]')) return;
    const q = e.target.value.toLowerCase();
    $$('label', e.target.closest('.fgroup')).forEach(l => (l.hidden = !l.dataset.label.includes(q)));
  });
  $('#activeFilters').addEventListener('click', (e) => {
    const b = e.target.closest('[data-rm]'); if (!b) return;
    const k = b.dataset.rm; if (Array.isArray(S[k])) S[k] = S[k].filter(v => v !== b.dataset.v); else S[k] = '';
    if (k === 'q') $$('.search-box input').forEach(i => (i.value = ''));
    syncInputs(); render();
  });
  $('#clearAll').addEventListener('click', () => { ['stream', 'course', 'city', 'type', 'fees', 'exam'].forEach(k => (S[k] = [])); S.rating = ''; S.q = ''; syncInputs(); render(); });
  $('#sort').value = S.sort; $('#sort').addEventListener('change', (e) => { S.sort = e.target.value; render(); });
  const fp = $('#filters');
  $('#openFilters').addEventListener('click', () => fp.classList.add('open'));
  $('#closeFilters').addEventListener('click', () => fp.classList.remove('open'));

  const hs = $('.hdr-search input'); if (hs) hs.value = S.q;
  syncInputs(); render();
});
