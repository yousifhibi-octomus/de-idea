// Repeatedly client-navigate between a 404-RSC route and home, counting document reloads
// and any repeating fetch. This is the "clicking around the site" scenario.
// Usage: node loopnav4.mjs <routeA> <routeB> <rounds>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const A = process.argv[2] || 'http://127.0.0.1:8000/';
const B = process.argv[3] || 'http://127.0.0.1:8000/projects';
const ROUNDS = Number(process.argv[4]) || 4;
import { spawn } from 'node:child_process';
const chrome = spawn(CHROME, ['--headless=new','--no-first-run','--no-default-browser-check',
  '--remote-debugging-port=9338','--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\lwn4','about:blank'], { stdio: 'ignore' });
let wsUrl;
for (let i=0;i<60;i++){ try{ const l=(await (await fetch('http://127.0.0.1:9338/json/list')).json()); const p=l.find(x=>x.type==='page'); if(p){wsUrl=p.webSocketDebuggerUrl;break;} }catch{} await new Promise(r=>setTimeout(r,300)); }
if(!wsUrl){console.error('no chrome');chrome.kill();process.exit(1);}
const sock=new WebSocket(wsUrl); let seq=0;
const send=(m,p={})=>{ seq++; sock.send(JSON.stringify({id:seq,method:m,params:p})); };
const reqs=[]; const docs=[]; const t0=Date.now();
sock.addEventListener('message',(ev)=>{ const m=JSON.parse(ev.data);
  if(m.method==='Network.requestWillBeSent'){ const u=m.params.request.url; if(u.includes('127.0.0.1:8000')) reqs.push({at:Date.now()-t0,url:u,type:m.params.type}); }
  if(m.method==='Page.frameNavigated') docs.push({at:Date.now()-t0,url:m.params.frame.url});
});
const navigate=async(url, label)=>{ console.log('NAV',label,'->',url); send('Page.navigate',{url}); await new Promise(r=>setTimeout(r,6000)); };
sock.onopen=()=>{
  send('Network.enable'); send('Runtime.enable'); send('Page.enable');
  (async()=>{
    for(let i=0;i<ROUNDS;i++){ await navigate(A,'home'); await navigate(B,'/projects'); }
    await navigate(A,'home');
    const counts={}; reqs.forEach(r=>counts[r.url]=(counts[r.url]||0)+1);
    console.log('\nTOTAL local reqs:',reqs.length,' doc-load events:',docs.length);
    console.log('--- repeating (x>1) ---');
    Object.entries(counts).filter(([u,c])=>c>1).sort((a,b)=>b[1]-a[1]).slice(0,25).forEach(([u,c])=>console.log(c,u.slice(0,150)));
    console.log('--- doc-load timeline ---'); docs.forEach(d=>console.log((d.at/1000).toFixed(1)+'s',d.url));
    sock.close(); chrome.kill(); process.exit(0);
  })();
};
sock.onclose=()=>{chrome.kill();process.exit(0);};
