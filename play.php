<?php require_once __DIR__ . '/config.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>My Tambola Ticket</title>
<style>
:root{--ink:#172033;--muted:#64748b;--line:#dfe6ef;--green:#15865b;--blue:#3659d9}
*{box-sizing:border-box}
html,body{max-width:100%;overflow-x:hidden}
body{margin:0;background:#f3f6fb;color:var(--ink);font:15px/1.45 system-ui,Segoe UI,Arial;padding:14px}
.wrap{width:100%;max-width:700px;margin:auto}
@media(max-width:480px){body{padding:8px}header{padding:12px;border-radius:12px}h1{font-size:18px}.card{padding:12px;border-radius:12px}.toast{left:12px;right:12px;transform:none}}
.card{background:white;border:1px solid var(--line);border-radius:15px;padding:16px;box-shadow:0 6px 24px #1720330a;margin-bottom:12px}
header{background:linear-gradient(120deg,#242d70,#5265d9);color:white;border-radius:14px;padding:16px;margin-bottom:12px}
h1{font-size:21px;margin:0}
header p{margin:4px 0 0;color:#dbe4ff}
.meta{display:flex;justify-content:space-between;gap:8px;flex-wrap:wrap}
.ticket-grid{display:grid;grid-template-columns:repeat(9,minmax(0,1fr));gap:4px;margin-top:12px}
.cell{aspect-ratio:1.2;display:grid;place-items:center;border:1px solid var(--line);border-radius:5px;background:#f8fafc;font:inherit;font-size:clamp(12px,3.2vw,19px);font-weight:800;user-select:none;padding:0;width:100%;color:inherit}
.cell:disabled{cursor:default;opacity:1}
.cell.blank{background:#f1f4f8;border-style:dashed}
.cell.number{cursor:pointer;transition:transform .12s,background .12s,border-color .12s,color .12s}
.cell.number:hover{border-color:#8798ef;transform:scale(1.04)}
.cell.hit{background:#0f5c38;border-color:#0a472b;color:#fff}
.cell.hit:hover{border-color:#084026;background:#0c4f30}
.hint{margin-top:10px;color:var(--muted);font-size:12px}
.stats{display:flex;gap:8px;flex-wrap:wrap}
.stat{background:#f8fafc;border:1px solid var(--line);padding:8px 10px;border-radius:9px}
.stat b{display:block;font-size:18px}
.last-calls{display:flex;gap:10px;flex-wrap:wrap;margin-top:4px}
.call-pill{min-width:72px;padding:12px 14px;border-radius:12px;background:#fff7ed;border:1px solid #fed7aa;text-align:center}
.call-pill b{display:block;font-size:28px;line-height:1.1;color:var(--ink)}
.call-pill span{font-size:11px;color:var(--muted)}
.call-pill.latest{background:#3659d9;border-color:#2948bd;color:#fff}
.call-pill.latest b,.call-pill.latest span{color:#fff}
.winner{background:#ecfdf5;border:1px solid #86d8ad;border-radius:9px;padding:9px;margin-top:7px}
.muted{color:var(--muted);font-size:12px}
#error{color:#991b1b}
.toast{position:fixed;bottom:18px;left:50%;transform:translateX(-50%);background:#172033;color:white;padding:10px 15px;border-radius:9px;display:none;z-index:40}
</style>
</head>
<body>
<main class="wrap">
  <header>
    <h1>🎟️ My Tambola Ticket</h1>
    <p id="gameName">Connecting to game…</p>
  </header>
  <section class="card">
    <div class="meta">
      <div>
        <strong id="playerName">Loading…</strong>
        <div class="muted" id="ticketNo"></div>
      </div>
      <div class="stats">
        <div class="stat"><b id="hitCount">0 / 15</b><span class="muted">Numbers marked</span></div>
      </div>
    </div>
    <div class="ticket-grid" id="ticket"></div>
    <p class="hint">Tap a number on your ticket to mark it. Tap again to unmark.</p>
    <div id="wins"></div>
  </section>
  <section class="card">
    <h2 style="font-size:16px;margin:0 0 8px">Latest calls</h2>
    <div class="stats">
      <div class="stat"><b id="calledCount">0 / 90</b><span class="muted">Numbers called</span></div>
    </div>
    <div class="last-calls" id="lastCalls"></div>
    <p class="muted" id="sync">Live updates enabled. This page refreshes automatically.</p>
  </section>
  <p class="muted" id="error"></p>
</main>
<div class="toast" id="toast"></div>
<script>
(()=>{
const APP=<?= json_encode(tambola_js_config(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
const token=new URLSearchParams(location.search).get('token');
const $=id=>document.getElementById(id);
const storeKey=token?('tambola-marks-'+token):'';
const resetKey=storeKey?storeKey+'-reset':'';
let grid=[], called=[], marked=new Set(), saveTimer=null, loaded=false, lastResetAt=0;

function showError(m){$('error').textContent=m}
function toast(s){$('toast').textContent=s;$('toast').style.display='block';clearTimeout(toast.t);toast.t=setTimeout(()=>$('toast').style.display='none',2200)}
function toInt(n){const x=Number(n);return Number.isInteger(x)?x:null}
function loadLocal(){
  if(!storeKey)return [];
  try{return JSON.parse(localStorage.getItem(storeKey)||'[]').map(toInt).filter(n=>n!==null)}catch(e){return []}
}
function saveLocal(){
  if(!storeKey)return;
  localStorage.setItem(storeKey,JSON.stringify([...marked]));
  if(resetKey)localStorage.setItem(resetKey,String(lastResetAt||0));
}
function normalizeGrid(raw){
  if(!Array.isArray(raw)||raw.length!==3)return [[null,null,null,null,null,null,null,null,null],[null,null,null,null,null,null,null,null,null],[null,null,null,null,null,null,null,null,null]];
  return raw.map(row=>{
    const r=Array.isArray(row)?row:[];
    return Array.from({length:9},(_,c)=>{
      const v=r[c];
      if(v===null||v===undefined||v===''||v===0||v==='0')return null;
      return toInt(v);
    });
  });
}
function ticketNumbers(){return grid.flat().filter(n=>n!==null)}
function padTicketNo(n){const s=String(n??'').replace(/\D/g,'');return s?s.padStart(4,'0'):'----'}
function renderTicket(){
  $('ticket').innerHTML='';
  grid.flat().forEach(n=>{
    const c=document.createElement('button');
    c.type='button';
    const isNum=n!==null;
    c.className='cell'+(isNum?' number':' blank')+(isNum&&marked.has(n)?' hit':'');
    c.textContent=isNum?String(n):'';
    c.disabled=!isNum;
    if(isNum)c.onclick=()=>toggleMark(n);
    $('ticket').append(c);
  });
  $('hitCount').textContent=marked.size+' / 15';
}
function renderLastCalls(){
  const box=$('lastCalls');
  box.innerHTML='';
  const last=called.slice(-2).reverse();
  if(!last.length){
    box.innerHTML='<div class="muted">Waiting for the first number…</div>';
    return;
  }
  last.forEach((n,i)=>{
    const pill=document.createElement('div');
    pill.className='call-pill'+(i===0?' latest':'');
    pill.innerHTML='<b></b><span></span>';
    pill.querySelector('b').textContent=String(n);
    pill.querySelector('span').textContent=i===0?'Latest':'Previous';
    box.append(pill);
  });
}
function toggleMark(n){
  if(marked.has(n))marked.delete(n);
  else marked.add(n);
  saveLocal();
  renderTicket();
  clearTimeout(saveTimer);
  saveTimer=setTimeout(saveMarked,180);
}
async function saveMarked(){
  try{
    const r=await fetch(APP.api+'?action=mark',{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify({token,marked:[...marked]})});
    const d=await r.json();
    if(!r.ok||d.ok===false)throw Error(d.error||'Could not save marks');
  }catch(e){toast(e.message)}
}
async function refresh(){
  if(!token){showError('Missing ticket token in URL. Ask the host to share your player link.');return}
  try{
    const r=await fetch(APP.api+'?action=player&token='+encodeURIComponent(token),{cache:'no-store',credentials:'same-origin'});
    const d=await r.json();
    if(!r.ok||!d.ok)throw Error(d.error||'Ticket unavailable');
    const p=d.player;
    grid=normalizeGrid(p.grid||[]);
    called=(Array.isArray(d.called)?d.called:[]).map(toInt).filter(n=>n!==null&&n>=1&&n<=90);
    const seenCall=new Set();
    called=called.filter(n=>{if(seenCall.has(n))return false;seenCall.add(n);return true});
    const nums=ticketNumbers();
    const serverMarks=(Array.isArray(d.marked)?d.marked:(p.marked||[])).map(toInt).filter(n=>n!==null&&nums.includes(n));
    const resetAt=Number(d.marksResetAt||0);
    if(!loaded){
      lastResetAt=Number(resetKey&&localStorage.getItem(resetKey)||0);
      const local=loadLocal().filter(n=>nums.includes(n));
      if(resetAt>lastResetAt){
        marked=new Set(serverMarks);
        lastResetAt=resetAt;
      }else{
        marked=new Set([...serverMarks,...local]);
      }
      saveLocal();
      loaded=true;
    }else if(resetAt>lastResetAt){
      marked=new Set(serverMarks);
      lastResetAt=resetAt;
      saveLocal();
    }
    const ticketLabel=padTicketNo(p.ticketNo||p.ticketId);
    document.title=(p.name||'Player')+' · Ticket #'+ticketLabel;
    $('gameName').textContent='Game: '+d.gameId;
    $('playerName').textContent=p.name||'Player';
    $('ticketNo').textContent='Ticket #'+ticketLabel;
    $('calledCount').textContent=called.length+' / 90';
    renderTicket();
    renderLastCalls();
    $('wins').innerHTML='';
    if(d.winners?.length){
      const h=document.createElement('h3');
      h.textContent='🏆 Your wins';
      h.style.fontSize='15px';
      $('wins').append(h);
      d.winners.forEach(w=>{
        const x=document.createElement('div');
        x.className='winner';
        x.textContent=w.category+' · Slot '+(w.slot||1)+(w.prize?' · ₹'+Number(w.prize).toLocaleString('en-IN'):'');
        $('wins').append(x);
      });
    }
    $('sync').textContent='Last synced: '+new Date().toLocaleTimeString()+' · Updates automatically';
    showError('');
  }catch(e){showError(e.message)}
}
refresh();
setInterval(refresh,3000);
})();
</script>
</body>
</html>
