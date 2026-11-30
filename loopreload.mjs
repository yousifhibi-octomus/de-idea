// Load URL, then issue `reloads` full page reloads with gaps, counting document loads
// and any repeating requests across the whole session. Usage: node loopreload.mjs <url> <reloads> <gapSec>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const START = process.argv[2] || 'http://127.0.0.1:8000/research';
const RELOADS = Number(process.argv[3]) || 3;
const GAP = Number(process.argv[4]) || 8;
import { spawn } from 'node:child_process';

const chrome = spawn(CHROME, ['--headless=new','--no-first-run','--no-default-browser-check',
  '--remote-debugging-port=9337','--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\lwr',
  'about:blank'], { stdio: 'ignore' });
let wsUrl;
for (let i=0;i<60;i++){ try{ const l=(await (await fetch('http://127.0.0.1:9337/json/list')).json()); const p=l.find(x=>x.type==='page'); if(p){wsUrl=p.webSocketDebuggerUrl;break;} }catch{} await new Promise(r=>setTimeout(r,300)); }
if(!wsUrl){console.error('no chrome');chrome.kill();process.exit(1);}
const sock=new WebSocket(wsUrl); let seq=0;
const send=(m,p={})=>{ seq++; sock.send(JSON.stringify({id:seq,method:m,params:p})); };
const reqs=[]; const docs=[]; const t0=Date.now();
sock.addEventListener('message',(ev)=>{ const m=JSON.parse(ev.data);
  if(m.method==='Network.requestWillBeSent'){ const u=m.params.request.url; if(u.includes('127.0.0.1:8000')) reqs.push({at:Date.now()-t0,url:u,type:m.params.type}); }
  if(m.method==='Page.frameNavigated') docs.push({at:Date.now()-t0,url:m.params.frame.url});
  if(m.method==='Page.navigatedWithinDocument') docs.push({at:Date.now()-t0,url:m.params.url,wd:1});
  if(m.method==='Runtime.exceptionThrown') console.log('EXC:', JSON.stringify(m.params.exceptionDetails.exception?.description??m.params.exceptionDetails.text).slice(0,150));
});
sock.onopen=()=>{
  send('Network.enable'); send('Runtime.enable'); send('Page.enable');
  console.log('START:',START,'with',RELOADS,'reloads, gap',GAP+'s');
  send('Page.navigate',{url:START});
  let i=0;
  const doReload=()=>{ i++; if(i>RELOADS){ finish(); return; } send('Page.reload',{ignoreCache:true}); console.log('  reload #'+i+' @'+((Date.now()-t0)/1000).toFixed(1)+'s'); setTimeout(doReload, GAP*1000); };
  setTimeout(doReload, 6000);
  function finish(){
    const counts={}; reqs.forEach(r=>counts[r.url]=(counts[r.url]||0)+1);
    console.log('\nTOTAL local reqs:',reqs.length);
    console.log('--- repeating (x>1) URLs ---');
    Object.entries(counts).filter(([u,c])=>c>1).sort((a,b)=>b[1]-a[1]).slice(0,20).forEach(([u,c])=>console.log(c,u.slice(0,150)));
    console.log('--- navigations ('+docs.length+') ---'); docs.forEach(d=>console.log((d.at/1000).toFixed(1)+'s', d.wd?'(url-change)':'(reload)', d.url));
    sock.close(); chrome.kill(); process.exit(0);
  }
  setTimeout(finish, (6 + (RELOADS+1)*GAP)*1000);
};
sock.onclose=()=>{chrome.kill();process.exit(0);};
