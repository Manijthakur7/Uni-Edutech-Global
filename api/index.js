'use strict';
/* Vercel serverless entry for every /api/* request (vercel.json rewrites
   /api/<path> → /api/index?__path=<path>). The API logic is shared with the
   local server in lib/api-core.js.

   Storage: Upstash Redis through its REST API, added to the Vercel project
   from Storage → Upstash for Redis (free). Vercel then provides
   KV_REST_API_URL + KV_REST_API_TOKEN (or UPSTASH_REDIS_REST_URL + _TOKEN).
   Without it the site still works, but enquiries cannot be saved online.
   Admin page password: the ADMIN_PASSWORD environment variable. */
const { handle } = require('../lib/api-core');

const REDIS_URL = (process.env.KV_REST_API_URL || process.env.UPSTASH_REDIS_REST_URL || '').replace(/\/+$/, '');
const REDIS_TOKEN = process.env.KV_REST_API_TOKEN || process.env.UPSTASH_REDIS_REST_TOKEN || '';
const KEY = 'ue:enquiries';
const MAX_KEPT = 20000;

async function redis(commands){
  const r = await fetch(REDIS_URL + '/pipeline', { method: 'POST', headers: { Authorization: 'Bearer ' + REDIS_TOKEN, 'Content-Type': 'application/json' },
    body: JSON.stringify(commands), signal: AbortSignal.timeout(5000) });
  if (!r.ok) throw Object.assign(new Error('Storage error'), { status: 503 });
  const out = await r.json();
  const bad = out.find(x => x.error); if (bad) throw Object.assign(new Error('Storage error'), { status: 503 });
  return out.map(x => x.result);
}

const memHits = new Map();
const store = {
  kind: REDIS_URL && REDIS_TOKEN ? 'upstash-redis' : 'none',
  ready: !!(REDIS_URL && REDIS_TOKEN),
  async save(rec){ await redis([['LPUSH', KEY, JSON.stringify(rec)], ['LTRIM', KEY, '0', String(MAX_KEPT - 1)]]); },
  async list(){ const [items] = await redis([['LRANGE', KEY, '0', String(MAX_KEPT - 1)]]); return (items || []).map(s => { try { return JSON.parse(s); } catch (e){ return null; } }).filter(Boolean); },
  async limit(key, max){
    if (!this.ready){ // no storage yet: best-effort per-instance limit
      const now = Date.now(), h = (memHits.get(key) || []).filter(t => now - t < 60e3); h.push(now); memHits.set(key, h);
      if (memHits.size > 5000) memHits.clear();
      return h.length > max;
    }
    const k = 'ue:rl:' + key + ':' + Math.floor(Date.now() / 60e3);
    const [count] = await redis([['INCR', k], ['EXPIRE', k, '120']]);
    return count > max;
  }
};

module.exports = async (req, res) => {
  const url = new URL(req.url, 'https://' + (req.headers.host || 'localhost'));
  const sub = url.searchParams.get('__path');
  if (sub !== null){ url.pathname = '/api/' + sub.replace(/^\/+/, ''); url.searchParams.delete('__path'); }
  await handle(req, res, url, { store, env: process.env, trustProxy: true });
};
