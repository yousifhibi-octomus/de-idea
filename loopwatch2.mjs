// Load URL, wait for hydration, click a link if present, then count ALL local requests
// grouped by URL to detect a repeating fetch loop. Usage: node loopwatch2.mjs <url> <clickHref> <seconds>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const TARGET = process.argv[2] || 'http://127.0.0.1:8000/research';
const CLICK = process.argv[3] || '';
const SECONDS = Number(process.argv[4] || 30);
import { spawn } from 'node:child_process';

const chrome = spawn(CHROME, ['--headless=new','--no-first-run','--no-default-browser-check',
  '--remote-debugging-port=9334','--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\lw2',
  'about:blank'], { stdio: 'ignore' });

let wsUrl;
for (let i=0;i<60;i++){ try{ const l=(await (await fetch('http://127.0.0.1:9334/json/list')).json()); const p=l.find(x=>x.type==='page'); if(p){wsUrl=p.webSocketDebuggerUrl;break;} }catch{} await new Promise(r=>setTimeout(r,300)); }
if(!wsUrl){console.error('chrome no start');chrome.kill();process.exit(1);}

const sock=new WebSocket(wsUrl); let id=0; const send=(m,p={})=>sock.send(JSON.stringify({id:++id,method:m,params:p}));
const reqs=[]; const docs=[]; const t0=Date.now();
sock.onmessage=(ev)=>{ const m=JSON.parse(ev.data);
  if(m.method==='Network.requestWillBeSent'){ const u=m.params.request.url; if(u.includes('127.0.0.1:8000')||u.includes('127.0.0.1:8080')) reqs.push({at:Date.now()-t0,url:u,type:m.params.type}); }
  if(m.method==='Page.frameNavigated') docs.push({at:Date.now()-t0,url:m.params.frame.url,rel:m.params.frame.id});
  if(m.method==='Runtime.exceptionThrown') console.log('EXC:', JSON.stringify(m.params.exceptionDetails.exception?.description??m.params.exceptionDetails.text).slice(0,200));
};
sock.onopen=()=>{
  send('Network.enable'); send('Runtime.enable'); send('Page.enable');
  console.log('LOAD:',TARGET);
  send('Page.navigate',{url:TARGET});
  setTimeout(()=>{ if(CLICK){ send('Runtime.evaluate',{expression:`(function(){var a=document.querySelector('a[href="${CLICK}"]');if(a){a.click();return 'clicked '+CLICK;}return 'no link';})()`,returnByValue:true}).then?.(()=>{}); send('Runtime.evaluate',{expression:`(function(){var a=document.querySelector('a[href="${CLICK}"]');if(a){a.click();return 'clicked '+CLICK;}return 'no link'})(`}); } }, 6000);
  setTimeout(async()=>{
    const counts={}; reqs.forEach(r=>{const k=r.url.split('?').length?r.url:r.url; counts[r.url]=(counts[r.url]||0)+1;});
    const top=Object.entries(counts).sort((a,b)=>b[1]-a[1]).slice(0,25);
    console.log('\n=== TOTAL local reqs:',reqs.length,'===');
    console.log('=== by URL (top) ===');
    top.forEach(([u,c])=>console.log(c,String(u).slice(0,150)));
    console.log('=== doc navigations:',docs.length,'===');
    docs.forEach(d=>console.log(d.at,d.url));
    // rsc-specific
    const rsc=Object.keys(counts).filter(u=>u.includes('_rsc'));
    console.log('=== _rsc fetches: ',rsc.map(u=>u+' x'+counts[u]).join(' | '));
    sock.close(); chrome.kill(); process.exit(0);
  },SECONDS*1000);
};
sock.onclose=()=>{chrome.kill();process.exit(0);};
