<?php require_once __DIR__ . '/config.php'; tambola_start_session(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambola Board</title>
<style>
:root{--ink:#172033;--muted:#64748b;--line:#e2e8f0;--bg:#f4f7fb;--blue:#3659d9;--purple:#7954d8;--green:#15865b}
*{box-sizing:border-box}
html,body{height:100%;margin:0;max-width:100%;overflow:hidden}
body{padding:8px;background:var(--bg);color:var(--ink);font:14px/1.45 system-ui,Segoe UI,Arial;display:flex;flex-direction:column;height:100dvh}
header{flex:0 0 auto;margin:0 0 8px;padding:12px 16px;background:linear-gradient(120deg,#242d70,#5265d9);color:#fff;border-radius:14px}
h1{font-size:clamp(18px,4vw,22px);margin:0}
.wrap{flex:1;min-height:0;display:flex;flex-direction:column}
.gate{flex:1;display:flex;align-items:center;justify-content:center;padding:16px}
.gate-card{width:min(420px,100%);background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px;box-shadow:0 5px 20px #17203308}
.gate-card h2{margin:0 0 6px;font-size:20px}
.gate-card p{margin:0 0 14px;color:var(--muted);font-size:13px}
.gate-card input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:10px;font-size:18px;letter-spacing:.18em;text-align:center;text-transform:uppercase;font-weight:800}
.gate-card button{width:100%;margin-top:10px;padding:12px;border:0;border-radius:10px;background:linear-gradient(120deg,var(--blue),var(--purple));color:#fff;font-weight:750;cursor:pointer}
.gate-card .err{color:#991b1b;font-size:13px;margin-top:10px;min-height:18px}
.arena{display:none;grid-template-columns:minmax(210px,26vw) minmax(0,1fr);gap:10px;flex:1;min-height:0}
.arena.show{display:grid}
.arena.compact{grid-template-columns:1fr;min-height:0;overflow:hidden}
.arena.compact .board-panel{display:none}
.arena.compact .side-panel{height:100%;min-height:0;overflow:hidden}
.arena.compact .play-card{
 height:100%;max-height:100%;overflow:hidden;gap:0;padding:12px 12px 14px;
 justify-content:flex-start
}
.arena.compact .main-call{
 flex:0 1 auto;min-height:0;justify-content:center;gap:4px;margin:0 auto
}
.arena.compact .play-card > .main-call{padding-bottom:10px}
.arena.compact .ball-wrap{width:min(50vw,28dvh,200px)}
.arena.compact .ball-wrap .big{font-size:clamp(50px,12.5vmin,84px)}
.arena.compact .side-quote{font-size:clamp(12px,3.2vw,14px)}
.arena.compact .side-meta{font-size:11px}
.arena.compact .trail-row{--chip:50px;flex:0 0 auto;gap:10px}
.arena.compact .play-card > .trail-row{padding:10px 0}
.arena.compact .ctrl-stack{
 flex:0 0 auto;grid-template-columns:1fr 1fr;gap:8px
}
.arena.compact .play-card > .ctrl-stack{margin-top:0;padding-top:10px;border-top:1px solid var(--line)}
.arena.compact .ctrl-stack button{padding:11px 10px;font-size:13px}
.arena.compact .ctrl-stack .auto-box{grid-column:1/-1}
.arena.compact .ctrl-stack #autoPauseBtn,
.arena.compact .ctrl-stack #voiceBtn{grid-column:auto}
.arena.compact #playerMeta{display:none}
.side-panel{display:flex;flex-direction:column;gap:0;min-width:0;min-height:0;overflow:auto}
.play-card{
 background:#fff;border:1px solid var(--line);border-radius:16px;padding:14px;
 box-shadow:0 5px 20px #17203308;display:flex;flex-direction:column;gap:0;min-width:0
}
.play-card .label{font-size:10px;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);font-weight:700}
.main-call{display:flex;flex-direction:column;align-items:center;text-align:center;gap:4px}
/* three stacked sections separated by dividers + vertical breathing room */
.play-card > .main-call{padding:0 0 14px}
.play-card > .trail-row{padding:14px 0;border-top:1px solid var(--line)}
.play-card > #playerMeta{padding:14px 0 0;margin:0;border-top:1px solid var(--line);text-align:center}
.play-card > .ctrl-stack{margin-top:12px}
.ball-wrap{
 width:min(72%,160px);aspect-ratio:1;max-width:100%;
 border-radius:50%;display:grid;place-items:center;margin:0 auto;
 background:linear-gradient(145deg,#4f7cff,#7b5cff);color:#fff;
 box-shadow:0 10px 26px #3659d933,inset 0 -5px 12px #00000020
}
.ball-wrap .big{
 margin:0;color:#fff;font-size:clamp(46px,11.5vw,74px);font-weight:900;line-height:1;letter-spacing:-.02em
}
.side-quote{
 margin:0;padding:0;border:0;max-height:none;font-size:clamp(11px,2.4vw,13px);font-weight:650;color:#3147a3;
 white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%
}
.side-meta{margin:0;font-size:10px;line-height:1.25;color:var(--muted)}
.trail-row{
 --chip:42px;display:flex;align-items:flex-start;justify-content:center;
 gap:10px;min-width:0;width:100%
}
.trail-last5,.trail-remain{
 display:flex;flex-direction:column;align-items:center;gap:4px;
 flex:0 0 auto;min-width:0
}
.trail-last5 .label,.trail-remain .label{
 margin:0;line-height:1.2;white-space:nowrap;font-weight:700;text-align:center
}
.trail-sep{
 width:1px;flex:0 0 auto;align-self:stretch;background:#dbe3f0;margin:0 2px
}
.remain-chip{
 width:var(--chip);height:var(--chip);flex:0 0 auto;border-radius:50%;display:grid;place-items:center;
 background:linear-gradient(145deg,#22c55e,#15865b);color:#fff;font-weight:900;
 font-size:calc(var(--chip) * .38);box-shadow:0 4px 12px #15865b33;line-height:1
}
.last5{display:flex;flex-wrap:nowrap;justify-content:center;align-items:center;gap:6px;margin:0;width:auto}
.last5 span{
 width:var(--chip);height:var(--chip);flex:0 0 auto;border-radius:50%;
 display:grid;place-items:center;background:#edf1ff;color:#3147a3;font-weight:800;
 border:1px solid #c9d4ff;font-size:calc(var(--chip) * .36);box-shadow:0 3px 10px #3659d914;line-height:1
}
.last5 span.latest{background:linear-gradient(120deg,var(--blue),var(--purple));color:#fff;border-color:transparent}
.last5 span.muted{opacity:.4;font-weight:650}
.ctrl-stack{display:grid;gap:8px}
.ctrl-stack button{width:100%;border:0;border-radius:999px;padding:12px 14px;font-weight:750;cursor:pointer;font-size:14px}
.btn-call{background:linear-gradient(120deg,#16a34a,#15865b);color:#fff}
.btn-auto{background:linear-gradient(120deg,#f59e0b,#d97706);color:#fff}
.btn-pause{background:linear-gradient(120deg,#3659d9,#7954d8);color:#fff}
.btn-voice{background:#ecfdf5;border:1px solid #86d8ad!important;color:#065f46}
.btn-voice.off{background:#fff;border:1px solid var(--line)!important;color:var(--ink)}
.auto-box{display:none;gap:6px;padding:8px;border:1px dashed #cbd5e1;border-radius:10px;background:#f8fafc}
.auto-box.open{display:grid}
.auto-box .label{font-size:10px;letter-spacing:.04em;text-transform:uppercase;color:var(--muted);font-weight:700}
.auto-opts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:5px}
.auto-opts button{padding:8px 2px;border-radius:8px;background:#fff;border:1px solid var(--line);color:var(--ink);font-weight:700}
.auto-opts button.active{background:linear-gradient(120deg,var(--blue),var(--purple));color:#fff;border-color:transparent}
.board-panel{background:#fff;border:1px solid var(--line);border-radius:12px;padding:10px;box-shadow:0 5px 20px #17203308;min-width:0;min-height:0;display:flex;flex-direction:column;overflow:hidden}
.board-panel h2{font-size:clamp(13px,1.4vw,15px);margin:0 0 8px}
.board{display:grid;grid-template-columns:repeat(10,minmax(0,1fr));grid-template-rows:repeat(9,minmax(0,1fr));gap:clamp(3px,.6vw,6px);flex:1;min-height:0}
.num{width:100%;height:100%;border:1px solid var(--line);border-radius:clamp(4px,.5vw,8px);background:#f8fafc;color:#253047;font-weight:800;font-size:clamp(12px,2.4vmin,20px);display:grid;place-items:center}
.num.called{background:#3859d8;color:#fff;border-color:#2948bd}
.num.latest{background:linear-gradient(120deg,#4f7cff,#7b5cff);color:#fff;border-color:transparent;box-shadow:0 0 0 2px #c7d2fe}
.err{color:#991b1b;font-size:13px;margin:0 0 6px;text-align:center;min-height:0}
.toast{position:fixed;bottom:18px;left:50%;transform:translateX(-50%);background:#172033;color:#fff;padding:10px 15px;border-radius:9px;display:none;z-index:40}
/* ==================================================================
   DESKTOP tweak only (short screens, >=981px) — never touches mobile
   ================================================================== */
@media(min-width:981px) and (max-height:720px){
 .arena.show:not(.compact) .ball-wrap{width:min(100%,110px)}
 .arena.show:not(.compact) .ball-wrap .big{font-size:clamp(28px,4vh,44px)}
 .arena.compact .ball-wrap{width:min(42vw,22dvh,150px)}
 .arena.compact .ball-wrap .big{font-size:clamp(40px,10vmin,64px)}
 .arena.compact .trail-row{--chip:42px}
}

/* ==================================================================
   MOBILE / TABLET (<=980px) — self-contained, page scrolls vertically
   ================================================================== */
@media(max-width:980px){
 html,body{height:auto;min-height:100dvh;overflow:visible}
 body{
  height:auto;min-height:100dvh;overflow-x:hidden;overflow-y:auto;
  -webkit-overflow-scrolling:touch;padding:6px
 }
 header{margin-bottom:6px}
 .wrap{flex:none;height:auto;min-height:0}

 /* --- Board VISIBLE: sidebar card stacked above the number grid --- */
 .arena.show:not(.compact){
  display:flex;flex-direction:column;gap:8px;height:auto;min-height:0
 }
 .arena.show:not(.compact) .side-panel{flex:none;overflow:visible}
 .arena.show:not(.compact) .play-card{padding:12px;gap:0;border-radius:14px}
 .arena.show:not(.compact) .ball-wrap{width:120px}
 .arena.show:not(.compact) .ball-wrap .big{font-size:46px}
 .arena.show:not(.compact) .trail-row{--chip:40px}
 .arena.show:not(.compact) .ctrl-stack{grid-template-columns:1fr 1fr;gap:6px}
 .arena.show:not(.compact) .ctrl-stack .auto-box,
 .arena.show:not(.compact) .ctrl-stack #autoPauseBtn,
 .arena.show:not(.compact) .ctrl-stack #voiceBtn{grid-column:1/-1}
 .arena.show:not(.compact) .board-panel{height:auto;min-height:0;overflow:visible;padding:8px}
 .arena.show:not(.compact) .board-panel h2{font-size:12px;margin:0 0 6px}
 .arena.show:not(.compact) .board{
  grid-template-rows:repeat(9,minmax(34px,1fr));height:auto;gap:4px
 }
 .arena.show:not(.compact) .num{aspect-ratio:1;height:auto;min-height:34px;font-size:15px}

 /* --- Board HIDDEN (compact): big ball, scrolls if needed --- */
 .arena.compact{overflow:visible}
 .arena.compact .side-panel{height:auto;overflow:visible}
 .arena.compact .play-card{height:auto;max-height:none;overflow:visible}
 .arena.compact .ball-wrap{width:min(60vw,240px)}
 .arena.compact .ball-wrap .big{font-size:clamp(56px,17vw,92px)}
 .arena.compact .trail-row{--chip:52px}
 .arena.compact .ctrl-stack{grid-template-columns:1fr 1fr;gap:8px}
}

/* --- Small phones (<=560px): slightly tighter --- */
@media(max-width:560px){
 header{padding:8px 10px;margin-bottom:4px;border-radius:12px}
 h1{font-size:16px}
 .arena.show:not(.compact) .play-card{padding:10px;gap:0}
 .arena.show:not(.compact) .ball-wrap{width:104px}
 .arena.show:not(.compact) .ball-wrap .big{font-size:40px}
 .arena.show:not(.compact) .trail-row{--chip:34px}
 .arena.show:not(.compact) .board{grid-template-rows:repeat(9,minmax(30px,1fr));gap:3px}
 .arena.show:not(.compact) .num{min-height:30px;font-size:14px}
 .arena.compact .ball-wrap{width:min(58vw,210px)}
 .arena.compact .trail-row{--chip:46px}
}
</style>
</head>
<body>
<header><h1>🎟️ Tambola Board</h1></header>
<main class="wrap">
  <div class="gate" id="gate">
    <div class="gate-card">
      <h2>Enter board passcode</h2>
      <p>Ask the host for this game’s passcode. The link alone is not enough.</p>
      <input id="passInput" type="text" maxlength="5" autocomplete="one-time-code" placeholder="XXXXX" autofocus>
      <button type="button" id="unlockBtn">Unlock board</button>
      <div class="err" id="gateError"></div>
    </div>
  </div>
  <p class="err" id="error"></p>
  <div class="arena" id="liveView">
    <aside class="side-panel">
      <div class="play-card">
        <div class="main-call">
          <div class="label">Last number</div>
          <div class="ball-wrap"><div class="big" id="currentBall">—</div></div>
          <div class="side-quote" id="phrase">Waiting for the first number…</div>
          <div class="side-meta"><span id="calledCount">0 / 90 called</span> · Game <b id="gameLabel">—</b></div>
        </div>
        <div class="trail-row">
          <div class="trail-last5">
            <div class="label">Last five numbers</div>
            <div class="last5" id="last5"></div>
          </div>
          <div class="trail-sep" aria-hidden="true"></div>
          <div class="trail-remain">
            <div class="label">Remaining numbers</div>
            <div class="remain-chip" id="remainCount">90</div>
          </div>
        </div>
        <div class="side-meta" id="playerMeta">0 players</div>
        <div class="ctrl-stack">
          <button type="button" class="btn-call" id="drawBtn">▶ Call Next</button>
          <button type="button" class="btn-auto" id="autoCallBtn">⟳ Auto Call</button>
          <button type="button" class="btn-pause" id="autoPauseBtn" style="display:none">⏸ Pause Auto</button>
          <div class="auto-box" id="autoBox">
            <div class="label">Interval between numbers</div>
            <div class="auto-opts" id="autoOpts">
              <button type="button" data-sec="5">5s</button>
              <button type="button" data-sec="7" class="active">7s</button>
              <button type="button" data-sec="8">8s</button>
              <button type="button" data-sec="10">10s</button>
            </div>
          </div>
          <button type="button" class="btn-voice off" id="voiceBtn">🔊 Voice: Off</button>
        </div>
      </div>
    </aside>
    <section class="board-panel">
      <h2>Number Board</h2>
      <div class="board" id="board"></div>
    </section>
  </div>
</main>
<div class="toast" id="toast"></div>
<script>
(()=>{
const APP=<?= json_encode(tambola_js_config(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
const gameId=(new URLSearchParams(location.search).get('game')||'').trim();
const $=id=>document.getElementById(id);
let unlocked=false,pollTimer=null,drawing=false;
let autoTimer=null,autoPaused=false,autoSec=Number(localStorage.getItem('tambola-board-auto-sec')||7);
let voiceOn=localStorage.getItem('tambola-board-voice')==='1',voice=null,calledCache=[];
const phrases={
1:"Kelly's eye",2:'One little duck',3:'Cup of tea',4:'Knock at the door',5:'Man alive',6:'Half a dozen',7:'Lucky seven',8:'Garden gate',9:"Doctor's orders",10:"Boris's den",
11:'Legs eleven',12:'One dozen',13:'Unlucky for some',14:"Valentine's Day",15:'Young and keen',16:'Sweet sixteen',17:'Dancing queen',18:'Coming of age',19:'Goodbye teens',20:'One score',
21:'Key of the door',22:'Two little ducks',23:'Thee and me',24:'Two dozen',25:'Duck and dive',26:'Pick and mix',27:'Gateway to heaven',28:'Overweight',29:'Rise and shine',30:'Dirty Gertie',
31:'Get up and run',32:'Buckle my shoe',33:'All the threes',34:'Ask for more',35:'Jump and jive',36:'Three dozen',37:'More than eleven',38:'Christmas cake',39:'Steps',40:'Life begins',
41:'Time for fun',42:'Winnie the Pooh',43:'Down on your knees',44:'Droopy drawers',45:'Halfway there',46:'Up to tricks',47:'Four and seven',48:'Four dozen',49:'PC',50:'Half a century',
51:'Tweak of the thumb',52:'Danny La Rue',53:'Stuck in the tree',54:'Clean the floor',55:'Snakes alive',56:'Was she worth it?',57:'Heinz varieties',58:'Make them wait',59:'Brighton line',60:'Five dozen',
61:"Baker's bun",62:'Turn the screw',63:'Tickle me',64:'Red raw',65:'Old age pension',66:'Clickety click',67:'Stairway to heaven',68:'Saving grace',69:'Anyway up',70:'Three score and ten',
71:'Bang on the drum',72:'Six dozen',73:'Queen bee',74:'Candy store',75:'Strive and strive',76:'Trombones',77:'Sunset strip',78:"Heaven's gate",79:'One more time',80:'Eight and blank',
81:'Stop and run',82:'Straight on through',83:'Time for tea',84:'Seven dozen',85:'Staying alive',86:'Between the sticks',87:'Torquay in Devon',88:'Two fat ladies',89:'Nearly there',90:'Top of the shop'
};
function toast(s){$('toast').textContent=s;$('toast').style.display='block';clearTimeout(toast.t);toast.t=setTimeout(()=>$('toast').style.display='none',2200)}
function voiceLang(v){return String(v?.lang||'').replace(/_/g,'-')}
function isHindiVoice(v){
 const lang=voiceLang(v).toLowerCase();
 const name=String(v?.name||'');
 if(/^hi([-_]|$)/i.test(lang))return true;
 if(/Hindi|हिन्दी|हिंदी|[\u0900-\u097F]/i.test(name))return true;
 return false;
}
function isEnglishVoice(v){
 if(!v||isHindiVoice(v))return false;
 return /^en([-_]|$)/i.test(voiceLang(v));
}
function pickVoice(){
 if(!window.speechSynthesis)return null;
 const voices=(speechSynthesis.getVoices()||[]).filter(isEnglishVoice);
 // Prefer clear English — avoid bare en-IN first (Android often maps it to Hindi TTS)
 return voices.find(v=>/Google UK English|Google US English|Microsoft (Aria|Jenny|Guy|Ryan|Sonia)|Samantha|Daniel|Ravi|Neerja/i.test(v.name||''))
  ||voices.find(v=>/^en-GB$/i.test(voiceLang(v)))
  ||voices.find(v=>/^en-US$/i.test(voiceLang(v)))
  ||voices.find(v=>/^en-IN$/i.test(voiceLang(v))&&/English|Ravi|Neerja/i.test(v.name||''))
  ||voices.find(v=>/^en-AU|^en-IE|^en-ZA/i.test(voiceLang(v)))
  ||voices.find(v=>/^en-/i.test(voiceLang(v)))
  ||voices[0]||null;
}
if(window.speechSynthesis){speechSynthesis.onvoiceschanged=()=>{voice=pickVoice()};voice=pickVoice()}
function syncVoiceBtn(){
 const b=$('voiceBtn');
 b.classList.toggle('off',!voiceOn);
 b.textContent=voiceOn?'🔊 Voice: On':'🔊 Voice: Off';
}
function speakNumber(n){
 if(!voiceOn||!window.speechSynthesis)return;
 const utter=new SpeechSynthesisUtterance((phrases[n]||('Number '+n))+', number '+n);
 voice=pickVoice();
 if(!voice||isHindiVoice(voice)){toast('No English voice found on this phone');return}
 utter.voice=voice;
 // Match the chosen voice lang exactly (en-IN alone triggers Hindi on many Android phones)
 utter.lang=voiceLang(voice)||'en-GB';
 utter.rate=1;utter.pitch=1;utter.volume=1;
 speechSynthesis.cancel();
 setTimeout(()=>{try{speechSynthesis.speak(utter)}catch(e){}},40);
}
function showGate(msg){
 unlocked=false;stopAutoCall();
 $('gate').style.display='flex';
 $('liveView').classList.remove('show');
 if(msg)$('gateError').textContent=msg;
}
function showLive(){
 unlocked=true;
 $('gate').style.display='none';
 $('liveView').classList.add('show');
 $('gateError').textContent='';
}
function render(called){
 calledCache=called.slice();
 const last=called.at(-1);
 const set=new Set(called);
 $('board').innerHTML='';
 for(let n=1;n<=90;n++){
  const d=document.createElement('div');
  d.className='num'+(set.has(n)?' called':'')+(n===last?' latest':'');
  d.textContent=String(n).padStart(2,'0');
  $('board').append(d);
 }
 $('currentBall').textContent=last||'—';
 $('phrase').textContent=last?(phrases[last]||('Number '+last)):'Waiting for the first number…';
 $('calledCount').textContent=called.length+' / 90 called';
 $('remainCount').textContent=String(90-called.length);
 $('last5').innerHTML='';
 const recent=called.slice(-5).reverse();
 for(let i=0;i<5;i++){
  const s=document.createElement('span');
  if(i<recent.length){
   if(i===0)s.className='latest';
   s.textContent=String(recent[i]);
  }else{
   s.className='muted';
   s.textContent='—';
  }
  $('last5').append(s);
 }
}
function setBoardVisible(on){
 $('liveView').classList.toggle('compact',!on);
}
function stopAutoCall(){
 clearInterval(autoTimer);autoTimer=null;autoPaused=false;
 $('autoPauseBtn').style.display='none';
 $('autoCallBtn').textContent='⟳ Auto Call';
 $('autoBox').classList.remove('open');
}
function syncAutoOpts(){
 document.querySelectorAll('#autoOpts button').forEach(b=>b.classList.toggle('active',Number(b.dataset.sec)===autoSec));
}
async function callNext(fromAuto=false){
 if(!gameId||!unlocked||drawing)return false;
 drawing=true;
 try{
  const r=await fetch(APP.api+'?action=board_draw',{
   method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},
   body:JSON.stringify({game:gameId})
  });
  const d=await r.json();
  if(r.status===401||d.needPasscode){showGate('Passcode required');return false}
  if(!r.ok||!d.ok)throw Error(d.error||'Could not call number');
  render(Array.isArray(d.called)?d.called:[]);
  setBoardVisible(d.boardVisible!==false);
  $('gameLabel').textContent=d.gameId||'—';
  $('playerMeta').textContent=(d.players||0)+' players';
  speakNumber(d.number);
  if(!fromAuto)toast((phrases[d.number]||'Number')+' · '+d.number);
  return true;
 }catch(e){toast(e.message||'Call failed');if(fromAuto)stopAutoCall();return false}
 finally{drawing=false}
}
function startAutoCall(sec){
 autoSec=sec;localStorage.setItem('tambola-board-auto-sec',String(sec));
 syncAutoOpts();
 $('autoBox').classList.remove('open');
 $('autoCallBtn').textContent='⏹ Stop Auto';
 $('autoPauseBtn').style.display='';
 $('autoPauseBtn').textContent='⏸ Pause Auto';
 autoPaused=false;
 clearInterval(autoTimer);
 callNext(true).then(ok=>{
  if(!ok){stopAutoCall();return}
  autoTimer=setInterval(()=>{
   if(autoPaused||!unlocked)return;
   callNext(true).then(ok2=>{if(!ok2)stopAutoCall()});
  },autoSec*1000);
  toast('Auto call every '+autoSec+'s');
 });
}
async function refresh(){
 if(!gameId||!unlocked||drawing)return;
 try{
  const r=await fetch(APP.api+'?action=board&game='+encodeURIComponent(gameId),{cache:'no-store',credentials:'same-origin'});
  const d=await r.json();
  if(r.status===401||d.needPasscode){showGate('Passcode required');return}
  if(!r.ok||!d.ok)throw Error(d.error||'Could not load board');
  $('gameLabel').textContent=d.gameId||'—';
  $('playerMeta').textContent=(d.players||0)+' players';
  document.title='Tambola · '+(d.gameId||'Board');
  render(Array.isArray(d.called)?d.called:[]);
  setBoardVisible(d.boardVisible!==false);
  $('error').textContent='';
 }catch(e){$('error').textContent=e.message||'Connection error'}
}
async function unlock(){
 const pass=($('passInput').value||'').trim();
 if(!pass){$('gateError').textContent='Enter the passcode';return}
 $('unlockBtn').disabled=true;
 try{
  const r=await fetch(APP.api+'?action=board_unlock',{
   method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},
   body:JSON.stringify({game:gameId,passcode:pass})
  });
  const d=await r.json();
  if(!r.ok||!d.ok)throw Error(d.error||'Could not unlock');
  showLive();
  await refresh();
  clearInterval(pollTimer);
  pollTimer=setInterval(refresh,2000);
 }catch(e){$('gateError').textContent=e.message||'Incorrect passcode'}
 finally{$('unlockBtn').disabled=false}
}
async function boot(){
 syncVoiceBtn();syncAutoOpts();
 if(!gameId){showGate('Missing game ID in the link.');$('passInput').disabled=true;$('unlockBtn').disabled=true;return}
 try{
  const r=await fetch(APP.api+'?action=board_meta&game='+encodeURIComponent(gameId),{cache:'no-store',credentials:'same-origin'});
  const d=await r.json();
  if(!r.ok||!d.ok)throw Error(d.error||'Game not found');
  if(d.unlocked){
   showLive();
   await refresh();
   pollTimer=setInterval(refresh,2000);
  }else showGate('');
 }catch(e){showGate(e.message||'Game not found');$('passInput').disabled=true;$('unlockBtn').disabled=true}
}
$('unlockBtn').onclick=unlock;
$('passInput').addEventListener('keydown',e=>{if(e.key==='Enter')unlock()});
$('drawBtn').onclick=()=>callNext(false);
$('autoCallBtn').onclick=()=>{
 if(autoTimer){stopAutoCall();toast('Auto call stopped');return}
 $('autoBox').classList.toggle('open');syncAutoOpts();
};
$('autoPauseBtn').onclick=()=>{
 if(!autoTimer)return;
 autoPaused=!autoPaused;
 $('autoPauseBtn').textContent=autoPaused?'▶ Resume Auto':'⏸ Pause Auto';
 toast(autoPaused?'Auto call paused':'Auto call resumed');
};
document.querySelectorAll('#autoOpts button').forEach(b=>b.onclick=()=>startAutoCall(Number(b.dataset.sec)||7));
$('voiceBtn').onclick=()=>{
 voiceOn=!voiceOn;localStorage.setItem('tambola-board-voice',voiceOn?'1':'0');syncVoiceBtn();
 if(!voiceOn&&window.speechSynthesis)speechSynthesis.cancel();
 toast(voiceOn?'Voice on':'Voice off');
};
boot();
})();
</script>
</body>
</html>
