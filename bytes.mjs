// Total bytes a page downloads (local + external), top heaviest resources, and wall-clock.
// Usage: node bytes.mjs <url> <seconds>
const CHROME = 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe';
const URL1 = process.argv[2] || 'http://127.0.0.1:8000/';
const WAIT = Number(process.argv[3]) || 20;
import { spawn } from 'node:child_process';
const chrome = spawn(CHROME, ['--headless=new','--no-first-run','--no-default-browser-check',
  '--remote-debugging-port=9339','--user-data-dir=C:\\Users\\OCTOMUS II\\AppData\\Local\\Temp\\lwbytes','about:blank'], { stdio: 'ignore' });
let wsUrl;
for (let i=0;i<60;i++){ try{ const l=(await (await fetch('http://127.0.0.1:9339/json/list')).json()); const p=l.find(x=>x.type==='page'); if(p){wsUrl=p.webSocketDebuggerUrl;break;} }catch{} await new Promise(r=>setTimeout(r,300)); }
if(!wsUrl){console.error('no chrome');chrome.kill();process.exit(1);}
const sock=new WebSocket(wsUrl); let seq=0;
const send=(m,p={})=>{ seq++; sock.send(JSON.stringify({id:seq,method:m,params:p})); };
const res=[];
sock.addEventListener('message',(ev)=>{ const m=JSON.parse(ev.data);
  if(m.method==='Network.loadingFinished') {
    const r=reqById[m.params.requestId];
    if(r) res.push({...r, bytes:m.params.encodedDataLength});
  }
  if(m.method==='Network.responseReceived') {
    reqById[m.params.requestId]={url:m.params.response.url,type:m.params.type,status:m.params.status,started:m.params.timestamp};
  }
});
const reqById={};
sock.onopen=()=>{
  send('Network.enable'); send('Page.enable');
  console.log('PAGE:',URL1);
  send('Page.navigate',{url:URL1});
  setTimeout(()=>{
    let total=0; const byHost={};
    for(const r of res){ total+=r.bytes||0; const h=new URL(r.url).host; byHost[h]=(byHost[h]||0)+(r.bytes||0); }
    const MB=n=>(n/1048576).toFixed(2)+' MB';
    console.log('requests:',res.length,' total downloaded:',MB(total));
    console.log('--- by host ---');
    Object.entries(byHost).sort((a,b)=>b[1]-a[1]).forEach(([h,b])=>console.log(MB(b),h));
    console.log('--- top 15 resources ---');
    res.slice().sort((a,b)=>(b.bytes||0)-(a.bytes||0)).slice(0,15).forEach(r=>console.log(MB(r.bytes||0),r.type,String(r.url).slice(0,110)));
    // how many media-prod images are full-size
    const imgs=res.filter(r=>/\/media-prod\/.*\.(jpg|png|webp)/.test(r.url) && !r.url.includes('deidea'));
    const imgMB=imgs.reduce((s,r)=>s+(r.bytes||0),0);
    console.log('\nmedia-prod image requests:',imgs.length,'=',MB(imgMB));
    sock.close(); chrome.kill(); process.exit(0);
  }, WAIT*1000);
};
sock.onclose=()=>{chrome.kill();process.exit(0);};
