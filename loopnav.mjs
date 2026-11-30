// Load URL, then click a sequence of nav links, counting every local request
// grouped by URL. A repeating URL (esp. ?_rsc or a document) signals a loop.
// Usage: node loopnav.mjs <startUrl> <click1> <click2> ... <waitSeconds>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const argv = process.argv.slice(2);
const WAIT = Number(argv[argv.length - 1]) || 8;
const CLICKS = argv.slice(1, argv.length - 1);
const START = argv[0];
import { spawn } from 'node:child_process';

const chrome = spawn(CHROME, ['--headless=new','--no-first-run','--no-default-browser-check',
  '--remote-debugging-port=9335','--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\lwn',
  'about:blank'], { stdio: 'ignore' });

let wsUrl;
for (let i=0;i<60;i++){ try{ const l=(await (await fetch('http://127.0.0.1:9335/json/list')).json()); const p=l.find(x=>x.type==='page'); if(p){wsUrl=p.webSocketDebuggerUrl;break;} }catch{} await new Promise(r=>setTimeout(r,300)); }
if(!wsUrl){console.error('no chrome');chrome.kill();process.exit(1);}

const sock=new WebSocket(wsUrl); let id=0; const send=(m,p={})=>sock.send(JSON.stringify({id:++id,method:m,params:p}));
const reqs=[]; const docs=[]; const t0=Date.now();
const log=(...x)=>console.log(...x);
sock.onmessage=(ev)=>{ const m=JSON.parse(ev.data);
  if(m.method==='Network.requestWillBeSent'){ const u=m.params.request.url; if(u.includes('127.0.0.1:8000')) reqs.push({at:Date.now()-t0,url:u,type:m.params.type}); }
  if(m.method==='Page.frameNavigated') docs.push({at:Date.now()-t0,url:m.params.frame.url});
};
sock.onopen=()=>{
  send('Network.enable'); send('Runtime.enable'); send('Page.enable');
  log('START:',START);
  send('Page.navigate',{url:START});
  setTimeout(()=>{
    CLICKS.forEach((c,i)=>{
      setTimeout(()=>{
        log('click',i,c);
        send('Runtime.evaluate',{expression:`(function(){var a=document.querySelector('a[href="'+c+'"]');if(a){a.click();return 'ok';}return 'no link '+c;})()`});
      }, i*4000);
    });
  }, 5000);
  setTimeout(async()=>{
    const counts={}; reqs.forEach(r=>counts[r.url]=(counts[r.url]||0)+1);
    const top=Object.entries(counts).sort((a,b)=>b[1]-a[1]).slice(0,30);
    log('\nTOTAL local reqs:',reqs.length,'  doc navigations:',docs.length);
    log('--- top URLs ---');
    top.forEach(([u,c])=>{ if(c>1 || u.includes('_rsc')) log(c,String(u).slice(0,150)); });
    log('--- doc navigations ---'); docs.forEach(d=>log(d.at,d.url));
    sock.close(); chrome.kill(); process.exit(0);
  }, (5 + CLICKS.length*4 + WAIT)*1000);
};
sock.onclose=()=>{chrome.kill();process.exit(0);};
