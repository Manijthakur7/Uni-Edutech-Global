/* Home page sections */
EP.onReady(() => {
  const { $, esc, fee, stream, college, logo, stars, lpa, reviewsTxt, partnerTag } = EP.ui;
  const tabs = (el, list, active, onPick) => {
    el.innerHTML = list.map(t => `<button class="tab${t.id === active ? ' active' : ''}" data-id="${t.id}" role="tab" aria-selected="${t.id === active}">${esc(t.name)}</button>`).join('');
    el.onclick = (e) => { const b = e.target.closest('.tab'); if (!b) return; el.querySelectorAll('.tab').forEach(x => { x.classList.toggle('active', x === b); x.setAttribute('aria-selected', x === b); }); onPick(b.dataset.id); };
  };

  // Hero: popular chips + stats
  $('#heroChips').insertAdjacentHTML('beforeend', ['B.Tech', 'MBA', 'BBA', 'BCA', 'B.Com'].map(c => `<a href="colleges.html?course=${encodeURIComponent(c)}">${c}</a>`).join('')
    + EP.exams.slice(0, 3).map(e => `<a href="exams.html#${e.id}">${esc(e.name)}</a>`).join(''));
  const totalCourses = EP.colleges.reduce((n, c) => n + c.courses.length, 0);
  $('#heroStats').innerHTML = [[EP.colleges.length, 'Partner Universities'], [totalCourses + '+', 'Programmes'], [EP.exams.length, 'Entrance Exams'], ['24/7', 'Counselling Support']]
    .map(([b, s]) => `<div><b>${b}</b><span>${s}</span></div>`).join('');

  // Explore programs
  const progGrid = $('#progGrid');
  const drawPrograms = (sid) => {
    progGrid.innerHTML = EP.courses.filter(c => c.stream === sid && EP.colleges.some(col => col.courses.some(x => x.course === c.name))).map(c => {
      const offered = EP.colleges.filter(col => col.courses.some(x => x.course === c.name));
      const fees = offered.map(col => col.courses.find(x => x.course === c.name).fee);
      return `<div class="card prog-card"><div class="prog-top"><div><h3>${esc(c.name)}</h3><small>${esc(c.full)}</small></div><span class="lvl">${c.level}</span></div>
        <div class="prog-stats"><div><b>${c.years} Yrs</b>Duration</div><div><b>${offered.length}</b>Colleges</div><div><b>${fees.length ? fee(Math.min(...fees)) + '+' : '—'}</b>Fees / yr</div></div>
        <div class="prog-links"><a class="link" href="colleges.html?course=${encodeURIComponent(c.name)}">Top Colleges</a>${c.exams.length ? `<a class="link" href="exams.html#${EP.exams.find(e => e.name === c.exams[0]).id}">${esc(c.exams[0])}</a>` : '<span class="muted">Direct admission</span>'}<a class="link" href="#" data-enquire="counselling" data-course="${esc(c.name)}">Enquire</a></div></div>`;
    }).join('');
  };
  tabs($('#progTabs'), EP.streams.filter(s => EP.colleges.some(c => c.streams.includes(s.id))), 'engineering', drawPrograms); drawPrograms('engineering');

  // Top colleges table
  const rankBody = $('#rankBody');
  const drawRanks = (sid) => {
    const list = EP.colleges.filter(c => sid === 'all' || c.streams.includes(sid)).sort((a, b) => a.rank - b.rank).slice(0, 8);
    rankBody.innerHTML = list.map((c, i) => {
      const main = c.courses.find(x => sid === 'all' || x.stream === sid) || c.courses[0];
      return `<tr><td><span class="rk">#${i + 1}</span></td>
        <td><div class="ccell">${logo(c)}<div><a class="cname" href="college.html?id=${c.id}">${esc(c.name)}</a><div class="meta">${esc(c.city)}${c.city !== 'Online' ? ', ' + esc(c.state) : ''} · ${esc(c.approvals.join(', '))}</div>
          <div class="row-actions"><button data-enquire="apply" data-college="${c.id}">→ Apply Now</button><button data-enquire="brochure" data-college="${c.id}">↓ Download Brochure</button><button data-compare="${c.id}">+ Add to Compare</button></div></div></div></td>
        <td class="fee"><b>${fee(main.fee)}</b><small>${esc(main.course)} · 1st year fees</small></td>
        <td class="plc"><b>${lpa(c.placement.avg)}</b><small>${esc(c.placement.avgShort || 'Average package')}</small><b>${lpa(c.placement.high)}</b><small>Highest package</small></td>
        <td>${stars(c.rating)}<small class="muted" style="display:block;margin-top:4px">${reviewsTxt(c)}</small></td>
        <td>${c.partner ? `${partnerTag(c)}<small class="muted" style="display:block;margin-top:4px">${esc(c.ranking)}</small>` : `<b>#${c.rank}</b> <span class="muted small">of ${EP.colleges.length}</span><small class="muted" style="display:block">Uni Edutech Rank 2026</small>`}</td></tr>`;
    }).join('');
    EP.ui.syncCompareButtons();
  };
  tabs($('#rankTabs'), [{ id: 'all', name: 'All' }].concat(EP.streams.filter(s => EP.colleges.some(c => c.streams.includes(s.id)))), 'all', drawRanks); drawRanks('all');

  // Cities
  $('#cityGrid').innerHTML = EP.cities.map(ct => {
    const n = EP.colleges.filter(c => c.cityGroup === ct.name).length;
    return `<a class="city" href="colleges.html?city=${encodeURIComponent(ct.name)}" style="background-image:linear-gradient(135deg,rgba(31,79,163,.2),rgba(15,28,51,.3)),url('${ct.img}'),linear-gradient(135deg,#1f4fa3,#0f1c33)"><div><b>${esc(ct.name)}</b><span>${n} partner college${n === 1 ? '' : 's'}</span></div></a>`;
  }).join('');

  // Exams
  const examGrid = $('#examGrid');
  const drawExams = (sid) => {
    examGrid.innerHTML = EP.exams.filter(e => sid === 'all' || e.stream === sid).slice(0, 6).map(e => `<div class="card exam-card">
      <div class="exam-top"><div class="exam-ico">${stream(e.stream).icon}</div><div><h3>${esc(e.name)}</h3><small>${esc(e.full)}</small></div></div>
      <div><span class="badge blue">${esc(e.level)}</span> <span class="badge">${esc(e.mode)}</span></div>
      <div class="exam-dates"><div><span>Apply by*</span><b>${esc(e.applyBy)}</b></div><div><span>Exam date*</span><b>${esc(e.examDate)}</b></div></div>
      <div class="prog-links"><a class="link" href="exams.html#${e.id}">Exam details</a><a class="link" href="colleges.html?exam=${encodeURIComponent(e.name)}">Accepting colleges</a></div></div>`).join('')
      || '<p class="muted">No exams listed for this stream yet.</p>';
  };
  const examStreams = [{ id: 'all', name: 'All' }].concat(EP.streams.filter(s => EP.exams.some(e => e.stream === s.id)));
  tabs($('#examTabs'), examStreams, 'all', drawExams); drawExams('all');

  // Compare pairs: top colleges sharing a stream
  const pairs = [['lpu', 'shoolini'], ['lpu', 'bennett'], ['shoolini', 'bennett']];
  $('#vsGrid').innerHTML = pairs.map(([a, b]) => { const A = college(a), B = college(b);
    const side = (c) => `<div class="side">${logo(c)}<span>${esc(c.name)}</span>${stars(c.rating)}</div>`;
    return `<div class="card vs-card"><div class="vs-row">${side(A)}<span class="vs">VS</span>${side(B)}</div>
      <a class="btn btn-outline btn-block" href="compare.html?ids=${a},${b}">Compare Now</a></div>`; }).join('');

  // News
  $('#newsGrid').innerHTML = EP.news.map(n => { const c = college(n.college);
    return `<article class="card news-card"><div class="news-img" style="background-image:url('${c.img}'),linear-gradient(135deg,#c7d7f5,#eaf1fc)"></div>
      <div class="news-body"><span><span class="badge orange">${esc(n.tag)}</span></span><h3><a href="college.html?id=${c.id}">${esc(n.title)}</a></h3><small>${esc(n.date)}</small></div></article>`; }).join('');

  // Reviews (section hidden until genuine reviews are added)
  $('#reviews').hidden = !EP.reviews.length;
  $('#reviewGrid').innerHTML = EP.reviews.map(r => { const c = college(r.college);
    return `<div class="card review">${stars(r.rating)}<p>“${esc(r.text)}”</p><div class="who"><span class="avatar">${esc(r.name[0])}</span><div><b>${esc(r.name)}</b><div class="muted small">${esc(r.course)} · <a class="link" href="college.html?id=${c.id}">${esc(c.name)}</a></div></div></div></div>`; }).join('');
});
