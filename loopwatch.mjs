// Minimal CDP client: load a URL in headless Chrome, count document navigations for N seconds,
// log console errors and network requests that look like loops.
// Usage: node loopwatch.mjs <url> <seconds>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const TARGET = process.argv[2] || 'http://127.0.0.1:8000/research';
const SECONDS = Number(process.argv[3] || 20);

import { spawn } from 'node:child_process';

const chrome = spawn(CHROME, [
  '--headless=new',
  '--no-first-run',
  '--no-default-browser-check',
  '--remote-debugging-port=9333',
  '--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\loopwatch-profile',
  'about:blank',
], { stdio: 'ignore' });

let wsUrl;
for (let i = 0; i < 50; i++) {
  try {
    const r = await fetch('http://127.0.0.1:9333/json/list');
    const list = await r.json();
    const page = list.find(p => p.type === 'page');
    if (page) { wsUrl = page.webSocketDebuggerUrl; break; }
  } catch {}
  await new Promise(res => setTimeout(res, 300));
}
if (!wsUrl) { console.error('chrome did not start'); chrome.kill(); process.exit(1); }

const sock = new WebSocket(wsUrl);
let id = 0;
const send = (method, params = {}) => sock.send(JSON.stringify({ id: ++id, method, params }));
const docs = [];
const reqs = [];
sock.onmessage = (ev) => {
  const msg = JSON.parse(ev.data);
  if (msg.method === 'Page.frameNavigated') {
    docs.push({ at: Date.now(), url: msg.params.frame.url });
  }
  if (msg.method === 'Page.navigatedWithinDocument') {
    docs.push({ at: Date.now(), url: msg.params.url, withinDocument: true });
  }
  if (msg.method === 'Network.responseReceived') {
    const p = msg.params;
    if (p.response.url.includes('_rsc') || p.type === 'Document') {
      reqs.push({ at: Date.now(), url: p.response.url, status: p.response.status, type: p.type });
    }
  }
  if (msg.method === 'Runtime.consoleAPICalled' && (msg.params.type === 'error' || msg.params.type === 'warning')) {
    const text = msg.params.args.map(a => a.value ?? a.description ?? a.type).join(' ');
    console.log('CONSOLE:', text.slice(0, 200));
  }
  if (msg.method === 'Runtime.exceptionThrown') {
    console.log('EXCEPTION:', JSON.stringify(msg.params.exceptionDetails.exception?.description ?? msg.params.exceptionDetails.text).slice(0, 300));
  }
};
sock.onopen = () => {
  console.log('TARGET:', TARGET, 'watching', SECONDS + 's');
  send('Network.enable');
  send('Runtime.enable');
  send('Page.enable');
  send('Page.navigate', { url: TARGET });
  setTimeout(async () => {
    console.log('\n=== DOCUMENT NAVIGATIONS (' + docs.length + ') ===');
    docs.forEach((d, i) => console.log(i, d.withinDocument ? '(url-change)' : '(reload)', d.url));
    console.log('\n=== RSC / Document REQUESTS (' + reqs.length + ') ===');
    reqs.slice(0, 60).forEach(q => console.log(new Date(q.at).toLocaleTimeString(), q.status, q.url.slice(0, 160)));
    sock.close();
    chrome.kill();
    process.exit(0);
  }, SECONDS * 1000);
};
sock.onclose = () => { chrome.kill(); process.exit(0); };
