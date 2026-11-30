// Mine the HAR: find repeating document (page) loads, print their URL + timestamp + initiator,
// to confirm a reload loop and which URL it's stuck on.
import fs from 'node:fs';
const file = process.argv[2];
const data = JSON.parse(fs.readFileSync(file, 'utf8'));
const entries = data.log.entries || [];
console.log('total entries:', entries.length);

const docs = entries.filter(e => e._resourceType === 'document' || e.response.content?.mimeType?.startsWith('text/html'));
const byUrl = {};
for (const d of docs) {
  const u = new URL(d.request.url);
  const key = u.pathname;
  (byUrl[key] ||= []).push(d);
}
const rep = Object.entries(byUrl).filter(([u, arr]) => arr.length > 3).sort((a, b) => b[1].length - a[1].length).slice(0, 15);
console.log('\n=== document loads per URL (>3) ===');
for (const [u, arr] of rep) {
  const t0 = new Date(arr[0].startedDateTime).toISOString().slice(11, 23);
  const t1 = new Date(arr[arr.length - 1].startedDateTime).toISOString().slice(11, 23);
  console.log(arr.length, u, 'first:', t0, 'last:', t1);
}
// for the most repeated URL, show the reload cadence + initiator
if (rep.length) {
  const [topUrl, arr] = rep[0];
  console.log('\n=== cadence of ' + topUrl + ' (first 20 loads) ===');
  let prev = null;
  for (const d of arr.slice(0, 20)) {
    const t = new Date(d.startedDateTime).getTime();
    const gap = prev === null ? '-' : ((t - prev) / 1000).toFixed(1) + 's';
    const initiator = (d._transferSize !== undefined ? '' : '') + (d._initiator || {});
    const initType = d._initiator?.type || d.request.headers?.find(h => h.name.toLowerCase() === 'referer')?.value || '';
    console.log((t / 1000).toFixed(0), 'gap', gap, 'ref:', initType && String(initType).slice(0, 80), 'status', d.response.status);
    prev = t;
  }
}
// rsc fetches repeated?
const rsc = entries.filter(e => e.request.url.includes('_rsc'));
console.log('\n_rsc fetches:', rsc.length);
const rscBy = {};
for (const e of rsc) { rscBy[e.request.url.split('?')[0]] = (rscBy[e.request.url.split('?')[0]] || 0) + 1; }
Object.entries(rscBy).sort((a, b) => b[1] - a[1]).slice(0, 10).forEach(([u, c]) => console.log(c, u));
