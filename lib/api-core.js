'use strict';
/* Uni Edutech website API: shared by the local server (server.js) and the
   Vercel function (api/index.js). Storage and rate limiting are injected:
     store.save(rec), store.list() → newest first, store.limit(key, max) → true when over the limit
   No dependencies (Node 18+).

   Public API
     GET  /api/health
     GET  /api/universities            ?stream=engineering&city=Online&course=MBA&q=lpu
     GET  /api/universities/:id
     GET  /api/courses                 courses with the universities that offer them
     GET  /api/exams | /api/news | /api/cities
     POST /api/enquiries               { name, mobile, email?, city?, course, college?, type? }
   Admin API (HTTP Basic auth, user "admin", password = ADMIN_PASSWORD)
     GET  /api/enquiries               all saved enquiries, newest first
     GET  /api/enquiries.csv           the same as a CSV download */
const fs = require('node:fs');
const path = require('node:path');
const vm = require('node:vm');
const crypto = require('node:crypto');

/* ---------- Site data: the same js/data.js the browser uses ---------- */
const DATA_CANDIDATES = [path.join(__dirname, '..', 'js', 'data.js'), path.join(process.cwd(), 'js', 'data.js')];
let EP, dataMtime = 0;
function data(){
  const file = DATA_CANDIDATES.find(f => fs.existsSync(f));
  if (!file) throw new Error('js/data.js not found');
  const m = fs.statSync(file).mtimeMs;
  if (!EP || m !== dataMtime){
    const sandbox = {}; sandbox.window = sandbox;
    vm.createContext(sandbox);
    vm.runInContext(fs.readFileSync(file, 'utf8'), sandbox, { filename: 'data.js', timeout: 1000 });
    EP = JSON.parse(JSON.stringify(sandbox.EP)); dataMtime = m;
  }
  return EP;
}
const publicUni = (c) => ({
  id: c.id, name: c.name, city: c.city, state: c.state, type: c.type, established: c.estd, approvals: c.approvals,
  ranking: c.ranking || null, website: c.website || null, image: c.img, photoCredit: c.photoCredit ? { text: c.photoCredit[0], url: c.photoCredit[1] } : null,
  session: c.session || null, online: c.city === 'Online', streams: c.streams, exams: c.exams,
  feesFrom: c.minFee, feeNote: c.feeNote || null, feeSource: c.feeSource || null,
  courses: c.courses.map(x => ({ course: x.course, level: x.level, stream: x.stream, years: x.years, firstYearFee: x.fee })),
  placement: { average: c.placement.avg, averageLabel: c.placement.avgLabel || 'Average package', highest: c.placement.high, highestLabel: c.placement.highLabel || 'Highest package',
    unit: 'LPA', percentPlaced: c.placement.pct, note: c.placementNote || null, source: c.placementSource || null },
  facts: Object.fromEntries((c.facts || []).map(([k, v]) => [k, v])), admission: c.admissionNote || null, about: c.about
});

/* ---------- Enquiries ---------- */
const MOBILE = /^[6-9]\d{9}$/;
const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const TYPES = new Set(['counselling', 'apply', 'brochure', 'signup', 'review', 'compare', 'callback']);
function validateEnquiry(b){
  const s = (v, n) => String(v == null ? '' : v).replace(/[\u0000-\u001f]/g, ' ').trim().slice(0, n);
  const e = { name: s(b.name, 100), mobile: s(b.mobile, 20).replace(/[\s-]/g, '').replace(/^(\+?91)(?=\d{10}$)/, ''), email: s(b.email, 160), city: s(b.city, 80),
    course: s(b.course, 120), college: s(b.college, 160), type: TYPES.has(b.type) ? b.type : 'counselling', message: s(b.message, 500) };
  const errors = {};
  if (e.name.length < 2) errors.name = 'Enter your full name.';
  if (!MOBILE.test(e.mobile)) errors.mobile = 'Enter a valid 10-digit mobile number.';
  if (e.email && !EMAIL.test(e.email)) errors.email = 'Enter a valid email address.';
  if (b.website) errors.website = 'Rejected.'; // honeypot field: real visitors never fill it
  return { e, errors };
}
async function forwardToCrm(e, env){
  if (!env.CRM_URL || !env.WEBSITE_API_KEY) return { status: 'not_configured' };
  try {
    const collegeName = e.college ? ((data().colleges.find(c => c.id === e.college) || {}).name || e.college) : '';
    const r = await fetch(env.CRM_URL.replace(/\/+$/, '') + '/api/integrations/website/leads', { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-API-Key': env.WEBSITE_API_KEY },
      body: JSON.stringify(Object.assign({}, e, { college: collegeName })), signal: AbortSignal.timeout(8000) });
    const j = await r.json().catch(() => ({}));
    if (r.ok) return { status: j.data && j.data.merged ? 'merged' : 'created', leadId: j.data && j.data.leadId };
    return { status: 'failed', code: r.status, error: (j.error && j.error.message) || '' };
  } catch (err){ return { status: 'failed', error: String(err.message || err).slice(0, 200) }; }
}

/* ---------- HTTP helpers ---------- */
function send(res, status, body, headers){
  res.writeHead(status, Object.assign({ 'Content-Type': 'application/json; charset=utf-8', 'Cache-Control': 'no-store', 'X-Content-Type-Options': 'nosniff' }, headers || {}));
  res.end(typeof body === 'string' ? body : JSON.stringify(body));
}
const ok = (res, d, status) => send(res, status || 200, { success: true, data: d });
const fail = (res, status, message, extra) => send(res, status, { success: false, error: Object.assign({ message }, extra || {}) });
function readBody(req, max){
  if (req.body !== undefined) return Promise.resolve(typeof req.body === 'string' ? JSON.parse(req.body || '{}') : (req.body || {})); // Vercel pre-parses JSON
  return new Promise((resolve, reject) => {
    let size = 0; const chunks = [];
    req.on('data', c => { size += c.length; if (size > max){ reject(Object.assign(new Error('Too large'), { status: 413 })); req.destroy(); } else chunks.push(c); });
    req.on('end', () => { try { resolve(chunks.length ? JSON.parse(Buffer.concat(chunks).toString('utf8')) : {}); } catch (e){ reject(Object.assign(new Error('Invalid JSON'), { status: 400 })); } });
    req.on('error', reject);
  });
}
function isAdmin(req, password){
  if (!password) return false;
  const m = /^Basic (.+)$/.exec(req.headers.authorization || '');
  if (!m) return false;
  const [user, ...rest] = Buffer.from(m[1], 'base64').toString('utf8').split(':');
  const a = Buffer.from(rest.join(':')), b = Buffer.from(password);
  return user === 'admin' && a.length === b.length && crypto.timingSafeEqual(a, b);
}
const csvCell = (v) => { const s = String(v == null ? '' : v); return /^[=+\-@\t\r]/.test(s) ? `"'${s.replace(/"/g, '""')}"` : /[",\n]/.test(s) ? `"${s.replace(/"/g, '""')}"` : s; };
const clientIp = (req, trustProxy) => (trustProxy && String(req.headers['x-forwarded-for'] || '').split(',')[0].trim()) || (req.socket && req.socket.remoteAddress) || 'unknown';

/* handle(req, res, url, { store, env, trustProxy }) — answers every /api/* request */
async function handle(req, res, url, ctx){
  const { store, env } = ctx;
  const ip = clientIp(req, ctx.trustProxy);
  const p = url.pathname;
  try {
    if (await store.limit('api:' + ip, 120)) return fail(res, 429, 'Too many requests.');
    if (req.method === 'GET' && p === '/api/health') return ok(res, { status: 'ok', storage: store.kind, crm: env.CRM_URL && env.WEBSITE_API_KEY ? 'connected' : 'not_configured' });

    if (req.method === 'GET' && p === '/api/universities'){
      const q = (url.searchParams.get('q') || '').toLowerCase(), stream = url.searchParams.get('stream'), city = url.searchParams.get('city'), course = url.searchParams.get('course');
      const list = data().colleges.filter(c => (!q || [c.name, c.city, c.state].some(s => s.toLowerCase().includes(q))) && (!stream || c.streams.includes(stream))
        && (!city || c.cityGroup === city || c.city === city) && (!course || c.courses.some(x => x.course.toLowerCase() === course.toLowerCase())));
      return ok(res, { session: data().admissionSession, count: list.length, items: list.map(publicUni) });
    }
    const m = /^\/api\/universities\/([a-z0-9-]+)$/.exec(p);
    if (req.method === 'GET' && m){ const c = data().colleges.find(x => x.id === m[1]); return c ? ok(res, publicUni(c)) : fail(res, 404, 'University not found.'); }
    if (req.method === 'GET' && p === '/api/courses'){
      const d = data();
      return ok(res, d.courses.map(c => { const offered = d.colleges.filter(u => u.courses.some(x => x.course === c.name));
        return { name: c.name, fullName: c.full, stream: c.stream, level: c.level, years: c.years, universities: offered.map(u => ({ id: u.id, name: u.name, firstYearFee: u.courses.find(x => x.course === c.name).fee })) }; })
        .filter(c => c.universities.length));
    }
    if (req.method === 'GET' && p === '/api/exams') return ok(res, data().exams);
    if (req.method === 'GET' && p === '/api/news') return ok(res, data().news);
    if (req.method === 'GET' && p === '/api/cities') return ok(res, data().cities.map(c => ({ name: c.name, universities: data().colleges.filter(u => u.cityGroup === c.name).map(u => u.id) })));

    if (req.method === 'POST' && p === '/api/enquiries'){
      const origin = req.headers.origin;
      if (origin && origin !== `http://${req.headers.host}` && origin !== `https://${req.headers.host}`) return fail(res, 403, 'Cross-site request blocked.');
      if (!store.ready) return fail(res, 503, 'Enquiry storage is not set up yet.', { code: 'STORAGE_NOT_CONFIGURED' });
      if (await store.limit('enq:' + ip, 10)) return fail(res, 429, 'Too many enquiries. Please try again in a minute.');
      const body = await readBody(req, 8 * 1024);
      const { e, errors } = validateEnquiry(body || {});
      if (Object.keys(errors).length) return fail(res, 422, 'Please correct the highlighted fields.', { errors });
      const rec = Object.assign({ id: crypto.randomUUID(), at: new Date().toISOString() }, e);
      rec.crm = await forwardToCrm(e, env);
      await store.save(rec);
      return ok(res, { id: rec.id, message: 'Thank you! Our counsellor will call you shortly.' }, 201);
    }

    if (req.method === 'GET' && (p === '/api/enquiries' || p === '/api/enquiries.csv')){
      if (!isAdmin(req, env.ADMIN_PASSWORD)){
        if (await store.limit('admin:' + ip, 20)) return fail(res, 429, 'Too many attempts. Please wait a minute.');
        return fail(res, 401, env.ADMIN_PASSWORD ? 'Admin password required.' : 'Set ADMIN_PASSWORD to use the admin API.', { code: 'AUTH_REQUIRED' });
      }
      if (!store.ready) return fail(res, 503, 'Enquiry storage is not set up yet.', { code: 'STORAGE_NOT_CONFIGURED' });
      const list = await store.list();
      if (p === '/api/enquiries') return ok(res, { count: list.length, storage: store.kind, items: list });
      const cols = ['at', 'name', 'mobile', 'email', 'city', 'course', 'college', 'type', 'crm'];
      const csv = [cols.join(',')].concat(list.map(r => cols.map(k => csvCell(k === 'crm' ? (r.crm && r.crm.status) : r[k])).join(','))).join('\r\n');
      res.writeHead(200, { 'Content-Type': 'text/csv; charset=utf-8', 'Content-Disposition': 'attachment; filename="enquiries.csv"', 'Cache-Control': 'no-store' });
      return res.end('﻿' + csv);
    }
    return fail(res, 404, 'Not found.');
  } catch (err){
    if (!err.status) console.error(err);
    if (!res.headersSent) fail(res, err.status || 500, err.status ? err.message : 'Something went wrong.');
  }
}

module.exports = { handle, data, validateEnquiry };
