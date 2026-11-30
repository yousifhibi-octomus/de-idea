// Load startUrl in headless Chrome, real-click a visible link matching a selector,
// then watch all local requests + URL for N seconds to detect a loop.
// Usage: node loopnav3.mjs <startUrl> <selector> <seconds>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const START = process.argv[2] || 'http://127.0.0.1:8000/';
const SEL = process.argv[3] || 'a[href^="/media-hub/news"]';
const WAIT = Number(process.argv[4]) || 30;
import { spawn } from 'node:child_process';

const chrome = spawn(CHROME, ['--headless=new','--no-first-run','--no-default-browser-check',
  '--remote-debugging-port=9336','--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\lwn3',
  'about:blank'], { stdio: 'ignore' });

let wsUrl;
for (let i=0;i<60;i++){ try{ const l=(await (await fetch('http://127.0.0.1:9336/json/list')).json()); const p=l.find(x=>x.type==='page'); if(p){wsUrl=p.webSocketDebuggerUrl;break;} }catch{} await new Promise(r=>setTimeout(r,300)); }
if(!wsUrl){console.error('no chrome');chrome.kill();process.exit(1);}

const sock=new WebSocket(wsUrl); let seq=0;
const send=(m,p={})=>{ seq++; sock.send(JSON.stringify({id:seq,method:m,params:p})); };
const evaluate=(expr)=>new Promise((res,rej)=>{
  const myid=++seq; const h=(ev)=>{ const m=JSON.parse(ev.data);
    if(m.id===myid){ sock.removeEventListener('message',h);
      if(m.error) rej(new Error(JSON.stringify(m.error))); else res(m.result?.result?.value); } };
  sock.addEventListener('message',h);
  sock.send(JSON.stringify({id:myid,method:'Runtime.evaluate',params:{expression:expr,returnByValue:true}}));
  setTimeout(()=>rej(new Error('eval timeout')),10000);
});
const reqs=[]; const docs=[]; const t0=Date.now();
let onMsg=null;
sock.addEventListener('message',(ev)=>{ if(onMsg) onMsg(ev);
  const m=JSON.parse(ev.data);
  if(m.method==='Network.requestWillBeSent'){ const u=m.params.request.url; if(u.includes('127.0.0.1:8000')) reqs.push({at:Date.now()-t0,url:u,type:m.params.type}); }
  if(m.method==='Page.frameNavigated') docs.push({at:Date.now()-t0,url:m.params.frame.url});
  if(m.method==='Page.navigatedWithinDocument') docs.push({at:Date.now()-t0,url:m.params.url,wd:1});
  if(m.method==='Runtime.exceptionThrown') console.log('EXC:', JSON.stringify(m.params.exceptionDetails.exception?.description??m.params.exceptionDetails.text).slice(0,180));
});
sock.onopen=async()=>{
  send('Network.enable'); send('Runtime.enable'); send('Page.enable');
  console.log('START:',START);
  send('Page.navigate',{url:START});
  await new Promise(r=>setTimeout(r,7000));
  const info = await evaluate(`(function(){
    var as=Array.prototype.slice.call(document.querySelectorAll(${JSON.stringify(SEL)}));
    for(var i=0;i<as.length;i++){var a=as[i];var r=a.getBoundingClientRect();
      if(r.width>5&&r.height>5){a.scrollIntoView();return {i:i,total:as.length,href:a.getAttribute('href')};}
    }
    return {total:as.length,note:'none visible'}; })()`);
  console.log('LINK INFO:', JSON.stringify(info));
  if(info && info.href){
    await evaluate(`(function(){var a=Array.prototype.slice.call(document.querySelectorAll(${JSON.stringify(SEL)})).find(function(x){return x.getBoundingClientRect().width>5});var r=a.getBoundingClientRect();window.__cx=r.left+r.width/2;window.__cy=r.top+r.height/2;return true;})()`);
    const c = await evaluate(`({x:window.__cx,y:window.__cy})`);
    send('Input.dispatchMouseEvent',{type:'mousePressed',x:c.x,y:c.y,button:'left',clickCount:1});
    send('Input.dispatchMouseEvent',{type:'mouseReleased',x:c.x,y:c.y,button:'left',clickCount:1});
    console.log('TRUSTED CLICK at', Math.round(c.x), Math.round(c.y), '->', info.href);
  }
  const snap=[];
  const iv=setInterval(async()=>{ try{ snap.push(await evaluate(`location.href`)); }catch{} },5000);
  setTimeout(()=>{ clearInterval(iv);
    const counts={}; reqs.forEach(r=>counts[r.url]=(counts[r.url]||0)+1);
    const top=Object.entries(counts).filter(([u,c])=>c>1||String(u).includes('_rsc')).sort((a,b)=>b[1]-a[1]).slice(0,30);
    console.log('\nTOTAL local reqs:',reqs.length,' doc-events:',docs.length);
    console.log('--- repeating or _rsc URLs ---');
    top.forEach(([u,c])=>console.log(c,u.slice(0,170)));
    console.log('--- navigations ---'); docs.forEach(d=>console.log((d.at/1000).toFixed(1)+'s', d.wd?'(url-change)':'(reload)', d.url));
    console.log('--- url every 5s ---'); snap.forEach((s,i)=>console.log((i*5)+'s', s));
    sock.close(); chrome.kill(); process.exit(0);
  }, WAIT*1000);
};
sock.onclose=()=>{chrome.kill();process.exit(0);};
