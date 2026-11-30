<?php
require_once __DIR__ . '/config.php';
tambola_start_session();
if (empty($_SESSION['tambola_admin'])) {
    tambola_redirect('login');
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tambola Admin Board</title>
<style>
:root{--ink:#172033;--muted:#64748b;--line:#e2e8f0;--bg:#f4f7fb;--blue:#3659d9;--purple:#7954d8;--green:#15865b;--amber:#d97706}
*{box-sizing:border-box}html,body{max-width:100%;height:100%;overflow-x:hidden}html{height:100dvh}body{margin:0;padding:14px;background:var(--bg);color:var(--ink);font:14px/1.45 system-ui,Segoe UI,Arial}
body.playing{height:100dvh;max-height:100dvh;overflow:hidden;padding:8px;display:flex;flex-direction:column}
body.playing>.wrap{flex:1;min-height:0;display:flex;flex-direction:column;width:100%}
body.playing header{flex:0 0 auto;margin-bottom:8px}
body.playing #startScreen{display:none!important}
body.playing #game{flex:1;min-height:0;display:flex!important;flex-direction:column;width:100%;max-width:100%}
button,input,select{font:inherit}button{cursor:pointer;border:0;border-radius:9px;padding:9px 12px;font-weight:650;background:#edf1ff;color:#3147a3}button.primary{background:linear-gradient(120deg,var(--blue),var(--purple));color:white}button.danger{background:#fee2e2;color:#991b1b}button.light{background:white;border:1px solid var(--line);color:var(--ink)}button:disabled{opacity:.45;cursor:not-allowed}
input[type=text]{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:9px}
header{width:100%;margin:0 0 12px;padding:12px 16px;background:linear-gradient(120deg,#242d70,#5265d9);color:white;border-radius:14px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;position:relative;z-index:12}
h1{font-size:clamp(18px,4vw,22px);margin:0}
.menu-toggle{display:none;width:40px;height:40px;padding:0;border-radius:10px;background:#ffffff22;color:#fff;border:1px solid #ffffff40;font-size:22px;line-height:1;align-items:center;justify-content:center;flex:0 0 auto}
.menu-toggle[aria-expanded="true"]{background:#ffffff33}
.head-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end;margin-left:auto;align-items:center}
.game-actions{display:contents}
.game-actions[hidden]{display:none!important}
.head-actions button{
  display:inline-flex;align-items:center;gap:6px;font-size:12px;padding:8px 12px;border-radius:8px;color:#fff;
  background:#1f7ab5;border:1px solid rgba(255,255,255,.18);box-shadow:0 1px 2px rgba(8,47,73,.25);
  transition:background .12s ease,filter .12s ease
}
.head-actions button .ico{font-size:13px;line-height:1;opacity:.9}
.head-actions button:hover{background:#18689c}
.head-actions button:active{background:#145a88}
.wrap{width:100%;max-width:100%;margin:auto}.start,.panel{background:white;border:1px solid var(--line);border-radius:13px;box-shadow:0 5px 20px #17203308}.start{padding:18px;margin-bottom:14px}.startrow{display:flex;gap:8px;max-width:650px}.startrow input{flex:1}.games{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,220px),1fr));gap:8px;margin-top:12px}
.gamecard{border:1px solid var(--line);border-radius:10px;padding:10px}.gamecard small{display:block;color:var(--muted);margin:4px 0}.gamecard-actions{display:flex;gap:6px;margin-top:8px}.gamecard-actions button{flex:1}
#game{display:none}.muted{color:var(--muted);font-size:12px}
.arena{display:grid;grid-template-columns:minmax(200px,26vw) minmax(0,1fr);gap:10px;align-items:stretch;width:100%;flex:1;min-height:0;height:100%}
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
.ctrl-stack{display:grid;gap:6px}
.ctrl-stack button{width:100%;border-radius:999px;padding:clamp(8px,1.2vh,11px) 12px;font-weight:750;font-size:clamp(12px,1.2vw,14px)}
.btn-call{background:linear-gradient(120deg,#16a34a,#15865b);color:#fff}
.btn-auto{background:linear-gradient(120deg,#f59e0b,#d97706);color:#fff}
.btn-pause{background:linear-gradient(120deg,#3659d9,#7954d8);color:#fff}
.btn-voice{background:#fff;border:1px solid var(--line);color:var(--ink)}
.btn-voice.on{background:#ecfdf5;border-color:#86d8ad;color:#065f46}
.auto-box{display:none;gap:6px;padding:8px;border:1px dashed #cbd5e1;border-radius:10px;background:#f8fafc}
.auto-box.open{display:grid}
.auto-box .label{margin-bottom:2px}
.auto-opts{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:5px}
.auto-opts button{padding:7px 2px;border-radius:8px;background:#fff;border:1px solid var(--line);color:var(--ink);font-size:12px}
.auto-opts button.active{background:linear-gradient(120deg,var(--blue),var(--purple));color:#fff;border-color:transparent}
.board-panel{background:white;border:1px solid var(--line);border-radius:12px;padding:10px;box-shadow:0 5px 20px #17203308;min-width:0;min-height:0;display:flex;flex-direction:column;height:100%;overflow:hidden}
.board-panel h2{font-size:clamp(13px,1.4vw,15px);margin:0 0 8px;flex:0 0 auto}
.board{display:grid;grid-template-columns:repeat(10,minmax(0,1fr));grid-template-rows:repeat(9,minmax(0,1fr));gap:clamp(3px,.6vw,6px);width:100%;flex:1;min-height:0}
.num{width:100%;height:100%;aspect-ratio:auto;max-width:none;margin:0;border:1px solid var(--line);border-radius:clamp(4px,.5vw,8px);background:#f8fafc;color:#253047;font-weight:800;font-size:clamp(12px,2.4vmin,20px);padding:0;min-width:0;min-height:0;line-height:1}
.num.called{background:#3859d8;color:white;border-color:#2948bd}
.num.latest{background:linear-gradient(120deg,#4f7cff,#7b5cff);color:#fff;border-color:transparent;box-shadow:0 0 0 2px #c7d2fe}
.player-tools{display:flex;gap:7px;margin-bottom:8px}.player-tools button{flex:1}.players{display:grid;gap:6px}.player{border:1px solid var(--line);border-radius:9px;padding:8px;display:flex;justify-content:space-between;align-items:center;gap:7px}.player.active{border-color:#788cf0;background:#f5f7ff}.player strong{font-size:13px}.player small{display:block;color:var(--muted);font-size:11px}.player button{padding:5px 7px;font-size:11px}
.ticket-grid{display:grid;grid-template-columns:repeat(9,minmax(0,1fr));gap:3px}.ticket-cell{aspect-ratio:1.2;display:grid;place-items:center;border:1px solid #dce3ed;border-radius:4px;background:#f8fafc;font-size:12px;font-weight:750;min-width:0}.ticket-cell.blank{background:#f1f4f8;border-style:dashed}.ticket-cell.hit{background:#34c78a;border-color:#22a06b;color:#fff}.ticket-cell.missed{background:#2563eb;border-color:#1d4ed8;color:#fff}.ticket-cell.wrong{background:#f87171;border-color:#ef4444;color:#fff}
.mark-legend{display:grid;gap:6px;margin:0 0 12px;padding:10px 12px;background:#fff;border:1px solid var(--line);border-radius:10px}
.mark-legend-title{font-size:12px;font-weight:700;color:var(--ink)}
.mark-legend-row{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted)}
.mark-swatch{width:14px;height:14px;border-radius:4px;flex:0 0 auto;border:1px solid transparent}
.mark-swatch.green{background:#34c78a;border-color:#22a06b}
.mark-swatch.blue{background:#2563eb;border-color:#1d4ed8}
.mark-swatch.red{background:#f87171;border-color:#ef4444}
.tickets{display:grid;gap:8px}.ticket{border:1px solid var(--line);border-radius:10px;padding:8px;background:#fff;min-width:0}.ticket-head{display:flex;justify-content:space-between;gap:5px;align-items:center;cursor:pointer}.ticket-head strong{font-size:12px}.ticket-head small{font-size:10px;color:var(--muted)}.ticket .ticket-grid{pointer-events:none;margin-top:8px}.ticket-foot{font-size:10px;color:var(--muted);margin-top:5px;display:flex;justify-content:space-between;gap:6px;flex-wrap:wrap}.ticket-body{display:none}.ticket.open .ticket-body{display:block}.ticket-chevron{font-size:11px;color:var(--muted)}
.categories{display:grid;gap:7px}.category{border:1px solid var(--line);border-radius:9px;padding:9px}.category-top{display:flex;justify-content:space-between;align-items:center;gap:5px}.category strong{font-size:12px}.category small{display:block;color:var(--muted);font-size:11px;margin-top:3px}.category.done{background:#f0fdf4;border-color:#86d8ad}.category button{padding:5px 8px;font-size:11px}
.toggle{display:flex;align-items:center;gap:5px;font-size:11px;color:var(--muted)}.toggle input{accent-color:var(--green)}
.modalback{display:none;position:fixed;inset:0;background:#0f172a99;z-index:20;align-items:center;justify-content:center;padding:16px}.modal{width:min(620px,100%);max-height:90vh;overflow:auto;background:white;border-radius:15px;box-shadow:0 20px 70px #0004}.modalhead,.modalfoot{padding:12px 15px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--line)}.modalfoot{border:0;border-top:1px solid var(--line);justify-content:flex-end;gap:8px}.modalbody{padding:15px;display:grid;gap:12px}.field label{display:block;font-size:12px;color:var(--muted);margin-bottom:4px}.selectplayers{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:7px}.pick{border:1px solid var(--line);border-radius:8px;padding:8px;display:flex;gap:7px;align-items:center;font-size:12px}.pick input{accent-color:var(--green)}.toast{position:fixed;bottom:18px;left:50%;transform:translateX(-50%);background:#172033;color:white;padding:10px 15px;border-radius:9px;display:none;z-index:40}
/* ==================================================================
   MOBILE / TABLET (<=980px) — self-contained, page scrolls vertically
   ================================================================== */
@media(max-width:980px){
 html,body{height:auto;min-height:100dvh;overflow-x:hidden}
 body.playing{
  height:auto;max-height:none;overflow-y:auto;overflow-x:hidden;
  -webkit-overflow-scrolling:touch;padding:6px
 }
 body.playing>.wrap,body.playing #game{flex:none;height:auto;min-height:0}
 body.playing header{margin-bottom:6px;padding:8px 10px}
 .arena{display:flex;flex-direction:column;gap:8px;height:auto;min-height:0}
 .side-panel{flex:none;overflow:visible}
 .play-card{padding:12px;gap:0;border-radius:14px}
 .ball-wrap{width:120px}
 .ball-wrap .big{font-size:46px}
 .trail-row{--chip:40px}
 .ctrl-stack{grid-template-columns:1fr 1fr;gap:6px}
 .ctrl-stack .auto-box,.ctrl-stack #autoPauseBtn,.ctrl-stack #voiceBtn{grid-column:1/-1}
 .board-panel{height:auto;min-height:0;overflow:visible;padding:8px}
 .board-panel h2{font-size:12px;margin:0 0 6px}
 .board{grid-template-rows:repeat(9,minmax(34px,1fr));height:auto;gap:4px}
 .num{aspect-ratio:1;height:auto;min-height:34px;font-size:15px}
}
@media(max-width:900px){
 header{flex-wrap:nowrap;gap:8px}
 .menu-toggle{display:inline-flex}
 .head-actions{
  display:none;position:absolute;top:calc(100% + 6px);right:8px;left:auto;margin:0;
  width:min(260px,calc(100vw - 24px));flex-direction:column;flex-wrap:nowrap;align-items:stretch;
  background:#1e2a6b;border:1px solid #ffffff30;border-radius:12px;padding:8px;gap:6px;
  box-shadow:0 12px 30px #0f172a55;z-index:30
 }
 .head-actions.open{display:flex}
 .head-actions button{width:100%;flex:none;justify-content:flex-start}
 .game-actions{display:contents}
}
/* --- Small phones (<=560px): tighter game visuals + stacked forms --- */
@media(max-width:560px){
 body{padding:6px}
 body.playing{padding:4px}
 header{padding:8px 10px;border-radius:12px;margin-bottom:8px}
 body.playing header{margin-bottom:4px}
 .play-card{padding:10px;gap:0}
 .ball-wrap{width:104px}
 .ball-wrap .big{font-size:40px}
 .trail-row{--chip:34px}
 .ctrl-stack{grid-template-columns:1fr 1fr;gap:5px}
 .ctrl-stack .auto-box,.ctrl-stack #autoPauseBtn,.ctrl-stack #voiceBtn{grid-column:1/-1}
 .ctrl-stack button{padding:7px 8px;font-size:11px}
 .board-panel{padding:6px}
 .board{grid-template-rows:repeat(9,minmax(30px,1fr));gap:3px}
 .num{font-size:14px;border-radius:5px;min-height:30px}
 .ticket-cell{font-size:10px}
 .startrow{flex-direction:column}
 .selectplayers{grid-template-columns:1fr}
 .mode-tabs button{min-width:0;flex:1 1 100%}
 .ticket-editor input{font-size:11px}
 .col-heads span{font-size:8px}
 .modalback{padding:8px}
 #playerModal .modal{width:100%;border-radius:12px}
 .toast{left:12px;right:12px;transform:none;width:auto}
}
@media(max-height:720px) and (min-width:981px){
 .side-quote{font-size:10px}
 .ball-wrap{width:min(100%,110px)}
 .ball-wrap .big{font-size:clamp(28px,4vh,44px)}
 .ctrl-stack button{padding:6px 8px}
 .board-panel h2{margin-bottom:4px}
}

.drawer-backdrop{position:fixed;inset:0;background:#0f172a80;z-index:14;opacity:0;visibility:hidden;transition:opacity .25s,visibility .25s}
.category-drawer,.players-drawer{position:fixed;z-index:15;top:0;right:0;height:100dvh;width:min(460px,94vw);background:#f8fafc;box-shadow:-14px 0 40px #0f172a30;transform:translateX(105%);transition:transform .28s ease;display:flex;flex-direction:column}
.category-drawer.open,.players-drawer.open{transform:translateX(0)}.drawer-backdrop.open{opacity:1;visibility:visible}
.scan-status{font-size:12px;color:var(--muted);min-height:18px}
.drawer-head{padding:16px 18px;background:linear-gradient(120deg,#242d70,#5265d9);color:white;display:flex;justify-content:space-between;align-items:center;gap:10px}
.drawer-head h2{font-size:17px;margin:0}.drawer-head p{font-size:11px;color:#dbe4ff;margin:3px 0 0}.drawer-head button{background:#ffffff20;color:white;border:1px solid #ffffff55;padding:6px 10px}
.drawer-content{padding:14px;overflow:auto}.drawer-content .categories{grid-template-columns:1fr}.drawer-content .category{background:white}.drawer-content h3{font-size:14px;margin:18px 0 8px}

.category-controls{display:flex;gap:7px;align-items:center;flex-wrap:wrap;margin-top:8px}
.category-controls input{width:58px;padding:4px 6px;border:1px solid var(--line);border-radius:6px}
.category-slots{display:flex;gap:10px;flex-wrap:wrap;margin:9px 0}
.category-slot{display:inline-flex;align-items:center;gap:4px;font-size:11px;color:var(--muted)}
.category-slot input{width:16px;height:16px;accent-color:var(--green)}
.category-status{font-size:11px;color:var(--muted);margin-top:5px}
.category .category-top button{font-size:11px;padding:5px 8px}
.num{cursor:default;pointer-events:none}.num:disabled{opacity:1;cursor:default}
.prize-field{display:flex;align-items:center;gap:6px;margin-top:8px;flex-wrap:wrap}
.prize-field input{width:110px;padding:5px 8px;border:1px solid var(--line);border-radius:6px}
.prize-field .err{color:#991b1b;font-size:11px}
.award-actions{display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end}
.mode-tabs{display:flex;gap:6px;flex-wrap:wrap}
.mode-tabs button{flex:1;min-width:110px;background:white;border:1px solid var(--line);color:var(--ink)}
.mode-tabs button.active{background:linear-gradient(120deg,var(--blue),var(--purple));color:white;border-color:transparent}
.ticket-editor{display:grid;grid-template-columns:repeat(9,minmax(0,1fr));gap:4px}
.ticket-editor input{width:100%;aspect-ratio:1.15;text-align:center;border:1px solid #cbd5e1;border-radius:6px;font-weight:750;padding:0;font-size:13px}
.ticket-editor input:focus{outline:2px solid #3659d933;border-color:#3659d9}
.col-heads{display:grid;grid-template-columns:repeat(9,minmax(0,1fr));gap:4px;margin-bottom:4px}
.col-heads span{text-align:center;font-size:10px;color:var(--muted)}
.scan-box{display:grid;gap:8px}
.scan-preview{width:100%;max-height:220px;object-fit:contain;border:1px dashed var(--line);border-radius:10px;background:#f8fafc}
.scan-actions{display:flex;gap:7px;flex-wrap:wrap}
.scan-actions button,.scan-actions label{flex:1}
.scan-actions label{display:grid;place-items:center;background:#edf1ff;color:#3147a3;border-radius:9px;padding:9px 12px;font-weight:650;cursor:pointer}
.hidden-file{display:none}
#playerModal .modal{width:min(720px,100%)}

</style>
</head>
<body>
<div class="wrap">
<header>
  <div><h1>🎟️ Tambola Admin Board</h1></div>
  <button type="button" class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false" aria-controls="headMenu">☰</button>
  <div class="head-actions" id="headMenu">
    <button type="button" id="homeBtn"><span class="ico" aria-hidden="true">🎲</span>Games</button>
    <span id="gameActions" class="game-actions" hidden>
      <button type="button" id="playersBtn"><span class="ico" aria-hidden="true">🎫</span>Players & Tickets</button>
      <button type="button" id="categoriesBtn"><span class="ico" aria-hidden="true">🏆</span>Winning Categories</button>
      <button type="button" id="boardToggleBtn"><span class="ico" aria-hidden="true">📺</span>Show board to players</button>
      <button type="button" id="copyBoardLinkBtn"><span class="ico" aria-hidden="true">🔗</span>Copy game link</button>
      <button type="button" id="resetBtn"><span class="ico" aria-hidden="true">🔄</span>Reset called numbers</button>
    </span>
    <button type="button" id="logoutBtn"><span class="ico" aria-hidden="true">🚪</span>Logout</button>
  </div>
</header>

<section class="start" id="startScreen">
  <h2>Start or resume a game</h2>
  <div class="startrow"><input id="gameId" type="text" placeholder="Enter Game ID (e.g. family-night)" maxlength="60"><button class="primary" id="startBtn">Start Game</button></div>
  <h3>Saved games</h3><div class="games" id="savedGames"></div>
</section>

<section id="game" class="wrap">
  <div class="arena" id="arena">
    <aside class="side-panel">
      <div class="play-card">
        <div class="main-call">
          <div class="label">Last number</div>
          <div class="ball-wrap"><div class="big" id="currentBall">—</div></div>
          <div class="side-quote" id="phrase">Ready to play</div>
          <div class="side-meta"><span id="calledCount">0 / 90 called</span> · Game <b id="gameLabel">—</b> · <b id="boardPassLabel">—————</b></div>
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
        <div class="side-meta" id="playerMeta">0 players · 0 tickets</div>
        <div class="ctrl-stack">
          <button type="button" class="btn-call" id="drawBtn">▶ Call Next</button>
          <button type="button" class="btn-auto" id="autoCallBtn">⟳ Auto Call</button>
          <button type="button" class="btn-pause" id="autoPauseBtn" style="display:none">⏸ Pause Auto</button>
          <div class="auto-box" id="autoBox">
            <div class="label">Interval between numbers</div>
            <div class="auto-opts" id="autoOpts">
              <button type="button" data-sec="5">5s</button>
              <button type="button" data-sec="7">7s</button>
              <button type="button" data-sec="8">8s</button>
              <button type="button" data-sec="10">10s</button>
            </div>
          </div>
          <button type="button" class="btn-voice" id="voiceBtn">🔊 Voice: Off</button>
        </div>
      </div>
    </aside>
    <section class="board-panel">
      <h2>Number Board</h2>
      <div class="board" id="board"></div>
    </section>
  </div>
</section>
</div>

<div class="modalback" id="playerModal"><div class="modal"><div class="modalhead"><strong>Add player</strong><button class="light" data-close="playerModal">✕</button></div><div class="modalbody">
  <div class="field"><label>Player name</label><input id="playerName" type="text" placeholder="Enter player name"></div>
  <div class="muted" id="nextTicket"></div>
  <div class="field"><label>Ticket source</label>
    <div class="mode-tabs" id="ticketModes">
      <button type="button" class="active" data-mode="auto">Auto generate</button>
      <button type="button" data-mode="manual">Manual entry</button>
      <button type="button" data-mode="scan">Scan ticket</button>
    </div>
  </div>
  <div id="autoModeHelp" class="muted">A valid Tambola ticket will be generated automatically.</div>
  <div id="manualModeBox" style="display:none">
    <p class="muted">Enter 15 numbers (5 per row). Columns: 1–9, 10–19, 20–29 … 80–90. Leave blanks empty.</p>
    <div class="col-heads"><span>1-9</span><span>10-19</span><span>20-29</span><span>30-39</span><span>40-49</span><span>50-59</span><span>60-69</span><span>70-79</span><span>80-90</span></div>
    <div class="ticket-editor" id="manualGrid"></div>
  </div>
  <div id="scanModeBox" style="display:none" class="scan-box">
    <p class="muted">Upload a clear ticket photo. Numbers will auto-fill into the grid — check and correct if needed.</p>
    <div class="scan-actions">
      <button type="button" class="light" id="scanCameraBtn">Open camera</button>
      <label for="scanFile">Upload photo<input class="hidden-file" id="scanFile" type="file" accept="image/*" capture="environment"></label>
      <button type="button" class="light" id="scanSnapBtn" style="display:none">Capture & read</button>
      <button type="button" class="danger" id="scanStopBtn" style="display:none">Close camera</button>
      <button type="button" class="primary" id="scanRereadBtn" style="display:none">Read again</button>
    </div>
    <div class="scan-status" id="scanStatus"></div>
    <video id="scanVideo" playsinline style="display:none;width:100%;border-radius:10px;background:#000"></video>
    <img id="scanPreview" class="scan-preview" alt="Ticket preview" style="display:none">
    <canvas id="scanCanvas" style="display:none"></canvas>
    <div class="col-heads"><span>1-9</span><span>10-19</span><span>20-29</span><span>30-39</span><span>40-49</span><span>50-59</span><span>60-69</span><span>70-79</span><span>80-90</span></div>
    <div class="ticket-editor" id="scanGrid"></div>
  </div>
</div><div class="modalfoot"><button class="light" data-close="playerModal">Cancel</button><button class="primary" id="savePlayer">Add player</button></div></div></div>

<div class="modalback" id="ticketModal"><div class="modal"><div class="modalhead"><strong id="largeTicketTitle">Ticket</strong><button class="light" data-close="ticketModal">✕</button></div><div class="modalbody"><div id="largeTicket"></div><p class="muted">Verify the ticket for a claim. Reject if the claim is wrong.</p><div class="field" style="margin-top:10px"><label>Reject wrong claim for category</label><select id="rejectCategory" style="width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:9px"></select></div></div><div class="modalfoot award-actions"><button class="light" data-close="ticketModal">Close</button><button class="danger" id="rejectTicketBtn">Reject / Dismiss claim</button></div></div></div>

<div class="modalback" id="awardModal"><div class="modal"><div class="modalhead"><strong id="awardTitle">Assign award</strong><button class="light" data-close="awardModal">✕</button></div><div class="modalbody"><p class="muted" id="awardHint">Select the player or players who won this category.</p><div class="selectplayers" id="awardPlayers"></div><p class="muted" id="awardPrizeHint"></p></div><div class="modalfoot award-actions"><button class="light" data-close="awardModal">Cancel</button><button class="danger" id="rejectAward">Reject claim</button><button class="primary" id="confirmAward">Assign award</button></div></div></div>
<div class="drawer-backdrop" id="drawerBackdrop"></div>
<aside class="players-drawer" id="playersDrawer" aria-label="Players and tickets">
  <div class="drawer-head"><div><h2>👥 Players & Tickets</h2><p>Tickets stay collapsed — tap a player to expand</p></div><button id="closePlayers" aria-label="Close">✕</button></div>
  <div class="drawer-content">
    <button class="primary" id="addPlayer" style="width:100%;margin-bottom:12px">+ Add Player</button>
    <div class="mark-legend" aria-label="Ticket color meaning">
      <div class="mark-legend-title">Ticket colors</div>
      <div class="mark-legend-row"><span class="mark-swatch green" aria-hidden="true"></span>Green — called &amp; player marked correctly</div>
      <div class="mark-legend-row"><span class="mark-swatch blue" aria-hidden="true"></span>Blue — called, but player missed / not marked</div>
      <div class="mark-legend-row"><span class="mark-swatch red" aria-hidden="true"></span>Red — player marked, but number not called yet</div>
    </div>
    <div class="tickets" id="tickets"></div>
    <div class="players" id="players" style="display:none"></div>
  </div>
</aside>
<aside class="category-drawer" id="categoryDrawer" aria-label="Winning categories">
  <div class="drawer-head"><div><h2>🏆 Winning Categories</h2><p>Track completed categories and assign winners</p></div><button id="closeCategories" aria-label="Close">✕</button></div>
  <div class="drawer-content"><p class="muted">When a category is completed, select one or multiple eligible players and assign the award.</p><div class="categories" id="categories"></div><h3>Award winners</h3><div id="winnerLog" class="muted">No awards assigned yet.</div></div>
</aside>
<div class="toast" id="toast"></div>
<script>
(()=>{
const $=id=>document.getElementById(id);
const APP=<?= json_encode(tambola_js_config(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
let state=null,activeAward=null,saveTimer=null,saveBusy=false,saveAgain=false,voiceOn=localStorage.getItem('tambola-voice')==='1',indianVoice=null;
let autoTimer=null,autoPaused=false,autoSec=Number(localStorage.getItem('tambola-auto-sec')||7);
const API=APP.api;
async function api(action,payload=null,query=''){
 const opts=payload===null?{credentials:'same-origin'}:{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({action,...payload}),credentials:'same-origin'};
 const r=await fetch(API+'?action='+encodeURIComponent(action)+query,opts);
 if(r.status===401 && action!=='login'){location.href=APP.login;throw new Error('Admin login required')}
 const data=await r.json().catch(()=>({ok:false,error:'Invalid server response'}));
 if(!r.ok||data.ok===false)throw new Error(data.error||('Server error '+r.status));
 return data;
}
function sanitizeGameId(id){return String(id||'').trim().toLowerCase().replace(/[^a-z0-9_-]+/g,'-').replace(/^-+|-+$/g,'').slice(0,60)}
function getGameFromUrl(){return sanitizeGameId(new URLSearchParams(location.search).get('game')||'')}
function setGameUrl(id){
 const url=new URL(location.href);
 if(id)url.searchParams.set('game',id);
 else url.searchParams.delete('game');
 history.replaceState({},'',url.pathname+url.search+url.hash);
}
const categories=[
 {id:'first5',name:'First 5',desc:'Any 5 numbers on one ticket',icon:'⭐',check:p=>numbers(p).filter(called).length>=5},
 {id:'row1',name:'Row 1',desc:'All 5 numbers in the first row',icon:'1️⃣',check:p=>p.grid[0].filter(n=>n!==null).length===5&&p.grid[0].filter(n=>n!==null).every(called)},
 {id:'row2',name:'Row 2',desc:'All 5 numbers in the second row',icon:'2️⃣',check:p=>p.grid[1].filter(n=>n!==null).length===5&&p.grid[1].filter(n=>n!==null).every(called)},
 {id:'row3',name:'Row 3',desc:'All 5 numbers in the third row',icon:'3️⃣',check:p=>p.grid[2].filter(n=>n!==null).length===5&&p.grid[2].filter(n=>n!==null).every(called)},
 {id:'corners',name:'Four Corners',desc:'All four corner numbers on one ticket',icon:'🔲',check:p=>{const top=p.grid[0].filter(Boolean),bottom=p.grid[2].filter(Boolean);return top.length>=2&&bottom.length>=2&&[top[0],top[top.length-1],bottom[0],bottom[bottom.length-1]].every(called)}},
 {id:'full',name:'Full House',desc:'All 15 numbers on one ticket',icon:'🏆',check:p=>numbers(p).length===15&&numbers(p).every(called)}
];
const phrases={
1:'Kelly’s eye',2:'One little duck',3:'Cup of tea',4:'Knock at the door',5:'Man alive',6:'Tom Mix / Half a dozen',7:'Lucky seven',8:'Garden gate',9:'Doctor’s orders',10:'Boris’s den',
11:'Legs eleven',12:'One dozen',13:'Unlucky for some',14:'Valentine’s Day',15:'Young and keen',16:'Sweet sixteen',17:'Dancing queen',18:'Coming of age',19:'Goodbye teens',20:'One score',
21:'Key of the door',22:'Two little ducks',23:'Thee and me',24:'Two dozen',25:'Duck and dive',26:'Pick and mix',27:'Gateway to heaven',28:'Overweight',29:'Rise and shine',30:'Dirty Gertie',
31:'Get up and run',32:'Buckle my shoe',33:'All the threes / Fish, chips and peas',34:'Ask for more',35:'Jump and jive',36:'Three dozen',37:'More than eleven',38:'Christmas cake',39:'Steps',40:'Life begins',
41:'Time for fun',42:'Winnie the Pooh',43:'Down on your knees',44:'Droopy drawers',45:'Halfway there',46:'Up to tricks',47:'Four and seven',48:'Four dozen',49:'PC',50:'Half a century',
51:'Tweak of the thumb',52:'Danny La Rue',53:'Stuck in the tree',54:'Clean the floor',55:'Snakes alive',56:'Was she worth it?',57:'Heinz varieties',58:'Make them wait',59:'Brighton line',60:'Five dozen',
61:'Baker’s bun',62:'Turn the screw',63:'Tickle me',64:'Red raw',65:'Old age pension',66:'Clickety click',67:'Stairway to heaven',68:'Saving grace',69:'Anyway up',70:'Three score and ten',
71:'Bang on the drum',72:'Six dozen',73:'Queen bee',74:'Candy store',75:'Strive and strive',76:'Trombones',77:'Sunset strip',78:'Heaven’s gate',79:'One more time',80:'Eight and blank',
81:'Stop and run',82:'Straight on through',83:'Time for tea',84:'Seven dozen',85:'Staying alive',86:'Between the sticks',87:'Torquay in Devon',88:'Two fat ladies',89:'Nearly there',90:'Top of the shop'
};
function syncVoiceBtn(){const b=$('voiceBtn');if(!b)return;b.classList.toggle('on',voiceOn);b.textContent=voiceOn?'🔊 Voice: On':'🔊 Voice: Off'}
function stopAutoCall(){
 clearInterval(autoTimer);autoTimer=null;autoPaused=false;
 if($('autoPauseBtn'))$('autoPauseBtn').style.display='none';
 if($('autoCallBtn'))$('autoCallBtn').textContent='⟳ Auto Call';
 if($('autoBox'))$('autoBox').classList.remove('open');
}
function syncAutoOpts(){
 document.querySelectorAll('#autoOpts button').forEach(b=>{
  b.classList.toggle('active',Number(b.dataset.sec)===autoSec);
 });
}
function startAutoCall(sec){
 autoSec=sec;localStorage.setItem('tambola-auto-sec',String(sec));
 syncAutoOpts();
 $('autoBox').classList.remove('open');
 $('autoCallBtn').textContent='⏹ Stop Auto';
 $('autoPauseBtn').style.display='';
 $('autoPauseBtn').textContent='⏸ Pause Auto';
 autoPaused=false;
 clearInterval(autoTimer);
 if(!callNext(true)){stopAutoCall();return}
 autoTimer=setInterval(()=>{
  if(autoPaused||!state)return;
  if(!callNext(true))stopAutoCall();
 },autoSec*1000);
 toast('Auto call every '+autoSec+'s');
}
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
function pickIndianVoice(){
 if(!window.speechSynthesis)return null;
 const voices=(speechSynthesis.getVoices()||[]).filter(isEnglishVoice);
 // Prefer clear English — avoid bare en-IN first (Android often maps it to Hindi TTS)
 return voices.find(v=>/Google UK English|Google US English|Microsoft (Aria|Jenny|Guy|Ryan|Sonia)|Samantha|Daniel|Ravi|Neerja/i.test(v.name||''))
  ||voices.find(v=>/^en-GB$/i.test(voiceLang(v)))
  ||voices.find(v=>/^en-US$/i.test(voiceLang(v)))
  ||voices.find(v=>/^en-IN$/i.test(voiceLang(v))&&/English|Ravi|Neerja/i.test(v.name||''))
  ||voices.find(v=>/^en-AU|^en-IE|^en-ZA/i.test(voiceLang(v)))
  ||voices.find(v=>/^en-/i.test(voiceLang(v)))
  ||voices[0]
  ||null;
}
if(window.speechSynthesis){speechSynthesis.onvoiceschanged=()=>{indianVoice=pickIndianVoice()};indianVoice=pickIndianVoice()}
function speakNumber(n){
 if(!voiceOn||!window.speechSynthesis)return;
 const quote=phrases[n]||('Number '+n);
 const utter=new SpeechSynthesisUtterance(quote+', number '+n);
 indianVoice=pickIndianVoice();
 if(!indianVoice||isHindiVoice(indianVoice)){
  // No safe English voice — do not let the OS fall back to Hindi
  toast('No English voice found on this phone');
  return;
 }
 utter.voice=indianVoice;
 // Match the chosen voice lang exactly (en-IN alone triggers Hindi on many Android phones)
 utter.lang=voiceLang(indianVoice)||'en-GB';
 utter.rate=1;
 utter.pitch=1;
 utter.volume=1;
 speechSynthesis.cancel();
 setTimeout(()=>{try{speechSynthesis.speak(utter)}catch(e){}},40);
}
$('voiceBtn').onclick=()=>{voiceOn=!voiceOn;localStorage.setItem('tambola-voice',voiceOn?'1':'0');syncVoiceBtn();if(voiceOn)toast('Voice call-out enabled');else{if(window.speechSynthesis)speechSynthesis.cancel();toast('Voice call-out off')}};
syncVoiceBtn();
function prizeAmount(id){const v=Number(state.prizeMoney?.[id]);return Number.isFinite(v)&&v>0?v:0}
function formatMoney(v){return '₹'+Number(v).toLocaleString('en-IN',{maximumFractionDigits:2})}
function stopSaving(){clearTimeout(saveTimer);saveTimer=null;saveBusy=false;saveAgain=false}
function save(){
 if(!state)return;
 clearTimeout(saveTimer);
 saveTimer=setTimeout(async()=>{
  if(!state)return;
  if(saveBusy){saveAgain=true;return;}
  saveBusy=true;
  const snapshot=state;
  try{await api('save',{state:snapshot});if(state&&$('gameLabel'))$('gameLabel').textContent=state.gameId;}
  catch(e){if(state)toast('Server save failed: '+e.message);}
  finally{saveBusy=false;if(saveAgain&&state){saveAgain=false;save();}}
 },220);
}
async function load(id){const result=await api('get',null,'&game='+encodeURIComponent(id));return result.state||null;}
function toast(s){$('toast').textContent=s;$('toast').style.display='block';clearTimeout(toast.t);toast.t=setTimeout(()=>$('toast').style.display='none',2500)}
function open(id){$(id).style.display='flex'}
function close(id){$(id).style.display='none';if(id==='ticketModal')viewingTicketId=null}
function openCategories(){closePlayers(false);$('categoryDrawer').classList.add('open');$('drawerBackdrop').classList.add('open')}
function closeCategories(){$('categoryDrawer').classList.remove('open');if(!$('playersDrawer').classList.contains('open'))$('drawerBackdrop').classList.remove('open')}
function openPlayers(){closeCategories();$('playersDrawer').classList.add('open');$('drawerBackdrop').classList.add('open')}
function closePlayers(clearBackdrop=true){$('playersDrawer').classList.remove('open');if(clearBackdrop&&!$('categoryDrawer').classList.contains('open'))$('drawerBackdrop').classList.remove('open')}
function closeHeadMenu(){
 const menu=$('headMenu'),btn=$('menuToggle');
 if(!menu||!btn)return;
 menu.classList.remove('open');
 btn.setAttribute('aria-expanded','false');
 btn.setAttribute('aria-label','Open menu');
}
function toggleHeadMenu(){
 const menu=$('headMenu'),btn=$('menuToggle');
 if(!menu||!btn)return;
 const open=!menu.classList.contains('open');
 menu.classList.toggle('open',open);
 btn.setAttribute('aria-expanded',open?'true':'false');
 btn.setAttribute('aria-label',open?'Close menu':'Open menu');
}
$('menuToggle').onclick=e=>{e.stopPropagation();toggleHeadMenu()};
$('categoriesBtn').onclick=()=>{closeHeadMenu();openCategories()};
$('closeCategories').onclick=closeCategories;
$('playersBtn').onclick=()=>{closeHeadMenu();openPlayers()};
$('closePlayers').onclick=()=>closePlayers();
$('drawerBackdrop').onclick=()=>{closeCategories();closePlayers()};
document.addEventListener('click',e=>{
 const menu=$('headMenu'),btn=$('menuToggle');
 if(!menu||!btn||!menu.classList.contains('open'))return;
 if(menu.contains(e.target)||btn.contains(e.target))return;
 closeHeadMenu();
});
document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeCategories();closePlayers()}});
document.querySelectorAll('[data-close]').forEach(b=>b.onclick=()=>close(b.dataset.close));
document.querySelectorAll('.modalback').forEach(m=>m.addEventListener('click',e=>{if(e.target===m){if(m.id==='playerModal')closePlayerModal();else m.style.display='none'}}));
async function renderSaved(){
 let root=$('savedGames');root.innerHTML='Loading games…';
 try{const data=await api('list');root.innerHTML='';if(!data.games.length){root.textContent='No saved games yet. Create your first game above.';return;}
 data.games.forEach(g=>{let d=document.createElement('div');d.className='gamecard';d.innerHTML='<strong></strong><small></small><div class="gamecard-actions"><button type="button" class="light">Resume</button><button type="button" class="danger">Delete</button></div>';d.querySelector('strong').textContent=g.gameId;d.querySelector('small').textContent=`${g.players} players · ${g.called}/90 called`;d.querySelector('.light').onclick=()=>start(g.gameId);d.querySelector('.danger').onclick=async ev=>{ev.preventDefault();ev.stopPropagation();if(!confirm('Delete game '+g.gameId+'? This cannot be undone.'))return;try{if(state&&state.gameId===g.gameId)leaveGame();else stopSaving();await api('delete',{gameId:g.gameId,fileId:g.fileId||g.gameId});toast('Game deleted');renderSaved()}catch(err){toast(err.message)}};root.append(d)});
 }catch(e){root.textContent='Could not load games: '+e.message;}
}
async function start(id){
 id=sanitizeGameId(id);
 if(!id){toast('Invalid Game ID');return}
 try{state=await load(id)||{gameId:id,called:[],players:[],nextTicket:1,winners:[],boardVisible:true,boardPasscode:'',categoryCounts:{first5:1,row1:1,row2:1,row3:1,corners:1,full:1},categoriesEnabled:{first5:true,row1:true,row2:true,row3:true,corners:true,full:true},prizeMoney:{first5:'',row1:'',row2:'',row3:'',corners:'',full:''},prizeSlots:{},rejectedClaims:[],alertedWins:[],prompted:[]};}
 catch(e){setGameUrl('');toast('Could not load game: '+e.message);renderSaved();return;}
 state.players||=[];state.called||=[];state.winners||=[];state.winners=state.winners.map(w=>({...w,categoryId:w.categoryId||({ 'First 5':'first5','Top Row':'row1','Middle Row':'row2','Bottom Row':'row3','Four Corners':'corners','Full House':'full'}[w.category]||w.categoryId)}));state.prompted||=[];state.alertedWins||=[];state.rejectedClaims||=[];
 if(typeof state.boardVisible!=='boolean')state.boardVisible=true;
 ensureBoardSecrets();
 state.categoryCounts={first5:1,row1:1,row2:1,row3:1,corners:1,full:1,...(state.categoryCounts||{})};
 state.categoriesEnabled={first5:true,row1:true,row2:true,row3:true,corners:true,full:true,...(state.categoriesEnabled||{})};state.prizeSlots=state.prizeSlots||{};
 state.prizeMoney={first5:'',row1:'',row2:'',row3:'',corners:'',full:'',...(state.prizeMoney||{})};
 state.called=(state.called||[]).map(toNum).filter(n=>n!==null&&n>=1&&n<=90).filter((n,i,a)=>a.indexOf(n)===i);
 state.players=state.players.map((p,i)=>{
  const raw=p.grid||generateTicket();
  const grid=Array.from({length:3},(_,r)=>Array.from({length:9},(_,c)=>cellVal(raw?.[r]?.[c])));
  return {...p,id:p.id||('legacy-'+i+'-'+Date.now()),shareToken:p.shareToken||randomToken(),ticketNo:padTicketNo(p.ticketNo||p.ticketId||(i+1)),grid,marked:Array.isArray(p.marked)?p.marked.map(toNum).filter(n=>n!==null):[]};
 });
 state.nextTicket=Math.max(state.nextTicket||1,...state.players.map(p=>(parseInt(p.ticketNo,10)||0)+1));
 state.gameId=id;
 $('gameId').value=id;
 setGameUrl(id);
 $('startScreen').style.display='none';$('game').style.display='flex';
 $('gameActions').hidden=false;
 document.body.classList.add('playing');
 syncBoardToggleBtn();
 render();save();
}
function leaveGame(){
 stopAutoCall();
 stopSaving();
 closePlayers();
 closeCategories();
 state=null;
 setGameUrl('');
 $('game').style.display='none';
 $('startScreen').style.display='block';
 $('gameActions').hidden=true;
 document.body.classList.remove('playing');
 renderSaved();
}
function randomToken(){const a=new Uint8Array(24);crypto.getRandomValues(a);return [...a].map(x=>x.toString(16).padStart(2,'0')).join('')}
$('startBtn').onclick=()=>{let id=sanitizeGameId($('gameId').value);$('gameId').value=id;if(!id)return alert('Enter a Game ID using letters, numbers, hyphen or underscore');start(id)};
$('gameId').addEventListener('keydown',e=>{if(e.key==='Enter')$('startBtn').click()});
function makeBoardPasscode(){
 const chars='ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
 let s='';
 for(let i=0;i<5;i++)s+=chars[Math.floor(Math.random()*chars.length)];
 return s;
}
function ensureBoardSecrets(){
 if(!state)return;
 const pass=String(state.boardPasscode||'').toUpperCase().replace(/[^A-Z0-9]/g,'');
 if(!/^[A-Z0-9]{5}$/.test(pass))state.boardPasscode=makeBoardPasscode();
 else state.boardPasscode=pass;
}
function syncBoardToggleBtn(){
 const b=$('boardToggleBtn');if(!b||!state)return;
 const on=state.boardVisible!==false;
 b.innerHTML=on
  ?'<span class="ico" aria-hidden="true">🙈</span>Hide board for players'
  :'<span class="ico" aria-hidden="true">📺</span>Show board to players';
 if($('boardPassLabel'))$('boardPassLabel').textContent=state.boardPasscode||'—';
}
function boardLink(){
 if(!state?.gameId)return '';
 return APP.board+(APP.board.includes('?')?'&':'?')+'game='+encodeURIComponent(state.gameId);
}
$('homeBtn').onclick=()=>{closeHeadMenu();leaveGame()};
$('logoutBtn').onclick=async()=>{closeHeadMenu();stopSaving();try{await api('logout',{})}catch(e){}location.href=APP.login};
$('boardToggleBtn').onclick=()=>{
 closeHeadMenu();
 if(!state)return;
 state.boardVisible=state.boardVisible===false;
 syncBoardToggleBtn();
 save();
 toast(state.boardVisible?'Board is visible on player board page':'Board hidden on player board page');
};
$('copyBoardLinkBtn').onclick=async()=>{
 closeHeadMenu();
 if(!state)return toast('Open a game first');
 ensureBoardSecrets();save();
 const url=boardLink();
 const msg='Link copied. Passcode: '+state.boardPasscode;
 try{await navigator.clipboard.writeText(url);toast(msg)}
 catch{prompt('Board link (passcode '+state.boardPasscode+'):',url)}
};
$('resetBtn').onclick=()=>{
 closeHeadMenu();
 if(!state)return;
 if(confirm('Clear called numbers, player marks and category awards? Tickets will remain.')){
  state.called=[];state.winners=[];state.prompted=[];state.alertedWins=[];state.rejectedClaims=[];state.prizeSlots={};state.marksResetAt=Date.now();
  state.players=(state.players||[]).map(p=>({...p,marked:[]}));
  stopAutoCall();save();render();toast('Called numbers and player marks reset');
 }
};
function generateTicket(){
 // Build a valid 3x9 pattern: 5 numbers per row, 1-3 numbers per column.
 let matrix=null;
 for(let attempt=0;attempt<500&&!matrix;attempt++){
  let m=Array.from({length:3},()=>Array(9).fill(false)),rows=[5,5,5],cols=Array(9).fill(0);
  let order=Array.from({length:9},(_,i)=>i).sort(()=>Math.random()-.5);
  for(let c of order){let count=1+Math.floor(Math.random()*3);let possible=[0,1,2].filter(r=>rows[r]>0).sort(()=>Math.random()-.5);for(let j=0;j<count;j++){let r=possible.find(x=>!m[x][c]&&rows[x]>0);if(r===undefined)break;m[r][c]=true;rows[r]--;cols[c]++}}
  if(rows.every(x=>x===0)&&cols.every(x=>x>=1&&x<=3))matrix=m;
 }
 if(!matrix){ // deterministic safe fallback
  matrix=[[1,1,0,1,0,1,0,0,1],[0,0,1,0,1,0,1,1,1],[1,1,0,1,1,0,1,0,0]];
 }
 let grid=Array.from({length:3},()=>Array(9).fill(null));
 for(let c=0;c<9;c++){let min=c===0?1:c*10,max=c===8?90:c*10+9,count=matrix.filter(r=>r[c]).length,nums=[];while(nums.length<count){let n=min+Math.floor(Math.random()*(max-min+1));if(!nums.includes(n))nums.push(n)}nums.sort((a,b)=>a-b);let k=0;for(let r=0;r<3;r++)if(matrix[r][c])grid[r][c]=nums[k++]}
 return grid;
}
let ticketMode='auto',scanStream=null;
function emptyGrid(){return Array.from({length:3},()=>Array(9).fill(null))}
function buildEditor(rootId){
 const root=$(rootId);root.innerHTML='';
 for(let r=0;r<3;r++)for(let c=0;c<9;c++){
  const inp=document.createElement('input');
  inp.type='text';inp.inputMode='numeric';inp.maxLength=2;inp.dataset.r=r;inp.dataset.c=c;inp.placeholder='';
  inp.addEventListener('input',()=>{inp.value=inp.value.replace(/[^0-9]/g,'').slice(0,2)});
  root.append(inp);
 }
}
function readEditor(rootId){
 const grid=emptyGrid();
 $(rootId).querySelectorAll('input').forEach(inp=>{
  const r=+inp.dataset.r,c=+inp.dataset.c,v=inp.value.trim();
  grid[r][c]=v===''?null:Number(v);
 });
 return grid;
}
function fillEditor(rootId,grid){
 $(rootId).querySelectorAll('input').forEach(inp=>{
  const r=+inp.dataset.r,c=+inp.dataset.c,v=grid?.[r]?.[c];
  inp.value=(v===null||v===undefined||v==='')?'':String(v);
 });
}
function colRange(c){return c===0?[1,9]:c===8?[80,90]:[c*10,c*10+9]}
function validateTicket(grid){
 if(!Array.isArray(grid)||grid.length!==3)return 'Ticket must have 3 rows';
 const nums=[];
 for(let r=0;r<3;r++){
  if(!Array.isArray(grid[r])||grid[r].length!==9)return 'Each row must have 9 cells';
  const filled=grid[r].filter(n=>n!==null&&n!=='');
  if(filled.length!==5)return 'Each row must have exactly 5 numbers (row '+(r+1)+' has '+filled.length+')';
  for(let c=0;c<9;c++){
   const n=grid[r][c];
   if(n===null||n==='')continue;
   if(!Number.isInteger(n)||n<1||n>90)return 'Invalid number '+n;
   const [min,max]=colRange(c);
   if(n<min||n>max)return n+' must be in column range '+min+'-'+max;
   if(nums.includes(n))return 'Duplicate number '+n;
   nums.push(n);
  }
 }
 if(nums.length!==15)return 'Ticket must contain exactly 15 numbers';
 for(let c=0;c<9;c++){
  const col=grid.map(row=>row[c]).filter(n=>n!==null);
  if(!col.length)return 'Each column needs at least 1 number';
  if(col.length>3)return 'A column cannot have more than 3 numbers';
  const sorted=[...col].sort((a,b)=>a-b);
  if(col.some((n,i)=>n!==sorted[i]))return 'Numbers in a column must be top-to-bottom ascending';
 }
 return null;
}
function setTicketMode(mode){
 ticketMode=mode;
 document.querySelectorAll('#ticketModes button').forEach(b=>b.classList.toggle('active',b.dataset.mode===mode));
 $('autoModeHelp').style.display=mode==='auto'?'block':'none';
 $('manualModeBox').style.display=mode==='manual'?'block':'none';
 $('scanModeBox').style.display=mode==='scan'?'block':'none';
 $('savePlayer').textContent=mode==='auto'?'Generate player & ticket':mode==='manual'?'Save manual ticket':'Save scanned ticket';
 if(mode!=='scan')stopScanCamera();
}
async function stopScanCamera(){
 if(scanStream){scanStream.getTracks().forEach(t=>t.stop());scanStream=null}
 const v=$('scanVideo');v.srcObject=null;v.style.display='none';
 $('scanSnapBtn').style.display='none';$('scanStopBtn').style.display='none';
}
async function startScanCamera(){
 try{
  stopScanCamera();
  scanStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'}},audio:false});
  const v=$('scanVideo');v.srcObject=scanStream;v.style.display='block';await v.play();
  $('scanSnapBtn').style.display='inline-flex';$('scanStopBtn').style.display='inline-flex';
  $('scanPreview').style.display='none';
 }catch(e){toast('Camera not available. Upload a photo instead.');}
}
let lastScanBlob=null;
function setScanStatus(msg){if($('scanStatus'))$('scanStatus').textContent=msg||''}
function blobToDataUrl(blob){
 return new Promise((resolve,reject)=>{
  const reader=new FileReader();
  reader.onload=()=>resolve(String(reader.result||''));
  reader.onerror=()=>reject(new Error('Could not read image'));
  reader.readAsDataURL(blob);
 });
}
function compressImageForScan(fileOrBlob,maxSide=960,quality=0.7){
 return new Promise((resolve,reject)=>{
  try{
   const url=URL.createObjectURL(fileOrBlob);
   const img=new Image();
   img.onload=()=>{
    URL.revokeObjectURL(url);
    let w=img.naturalWidth||img.width,h=img.naturalHeight||img.height;
    const long=Math.max(w,h)||1;
    if(long>maxSide){const s=maxSide/long;w=Math.round(w*s);h=Math.round(h*s)}
    const canvas=document.createElement('canvas');
    canvas.width=Math.max(1,w);canvas.height=Math.max(1,h);
    const ctx=canvas.getContext('2d');
    ctx.imageSmoothingEnabled=true;
    ctx.imageSmoothingQuality='high';
    ctx.drawImage(img,0,0,canvas.width,canvas.height);
    canvas.toBlob(blob=>{
     if(!blob)return reject(new Error('Could not compress image'));
     resolve(blob);
    },'image/jpeg',quality);
   };
   img.onerror=()=>{URL.revokeObjectURL(url);reject(new Error('Could not load image'))};
   img.src=url;
  }catch(e){reject(e)}
 });
}
async function applyScanResult(grid){
 fillEditor('scanGrid',grid);
 const filled=grid.flat().filter(Number.isInteger).length;
 const err=validateTicket(grid);
 if(!err){
  setScanStatus('Ticket filled · '+filled+'/15 numbers');
  toast('Ticket numbers filled');
 }else if(filled>0){
  setScanStatus('Filled '+filled+'/15. Please correct: '+err);
  toast('Numbers filled — please verify/correct');
 }else{
  setScanStatus('Could not read a valid ticket. Try a clearer photo.');
  toast('An error has occurred');
 }
}
async function useScanImage(fileOrBlob){
 if(!fileOrBlob)return;
 lastScanBlob=fileOrBlob;
 $('scanRereadBtn').style.display='inline-flex';
 setScanStatus('Reading ticket…');
 const url=URL.createObjectURL(fileOrBlob);
 const previewReady=new Promise((resolve,reject)=>{
  const img=$('scanPreview');
  img.onload=()=>resolve();
  img.onerror=()=>reject(new Error('preview_failed'));
  img.src=url;img.style.display='block';
 });
 // Compress while preview loads so upload starts sooner
 const compressReady=compressImageForScan(fileOrBlob);
 try{
  fillEditor('scanGrid',emptyGrid());
  await previewReady;
  const compressed=await compressReady;
  const dataUrl=await blobToDataUrl(compressed);
  const mime=(dataUrl.match(/^data:([^;]+);/)||[])[1]||'image/jpeg';
  const image=dataUrl.includes(',')?dataUrl.split(',')[1]:dataUrl;
  const result=await api('scan_ticket',{image,mime});
  if(!result.grid)throw new Error('scan_failed');
  await applyScanResult(result.grid);
 }catch(e){
  console.error(e);
  setScanStatus('An error has occurred. Please try again.');
  toast('An error has occurred');
 }finally{
  URL.revokeObjectURL(url);
 }
}
document.querySelectorAll('#ticketModes button').forEach(b=>b.onclick=()=>setTicketMode(b.dataset.mode));
buildEditor('manualGrid');buildEditor('scanGrid');
$('scanCameraBtn').onclick=()=>startScanCamera();
$('scanStopBtn').onclick=()=>stopScanCamera();
$('scanRereadBtn').onclick=async()=>{if(!lastScanBlob)return toast('Upload/capture a ticket first');await useScanImage(lastScanBlob)};
$('scanSnapBtn').onclick=()=>{
 const v=$('scanVideo');if(!v.srcObject)return;
 const c=$('scanCanvas');c.width=v.videoWidth||1280;c.height=v.videoHeight||720;
 c.getContext('2d').drawImage(v,0,0,c.width,c.height);
 c.toBlob(async blob=>{if(!blob)return;stopScanCamera();await useScanImage(blob)},'image/jpeg',0.95);
};
$('scanFile').onchange=async()=>{
 const f=$('scanFile').files?.[0];
 if(!f)return;
 stopScanCamera();
 const copy=f;
 $('scanFile').value='';
 $('scanFile').disabled=true;
 setScanStatus('Uploading…');
 try{await useScanImage(copy)}
 finally{$('scanFile').disabled=false}
};
function closePlayerModal(){stopScanCamera();close('playerModal')}
document.querySelectorAll('[data-close="playerModal"]').forEach(b=>b.onclick=()=>closePlayerModal());
$('addPlayer').onclick=()=>{
 $('playerName').value='';
 $('nextTicket').textContent='Next ticket number: '+String(state.nextTicket).padStart(4,'0');
 fillEditor('manualGrid',emptyGrid());fillEditor('scanGrid',emptyGrid());
 $('scanPreview').style.display='none';$('scanPreview').removeAttribute('src');
 setScanStatus('');
 setTicketMode('auto');
 open('playerModal');$('playerName').focus();
};
$('savePlayer').onclick=()=>{
 let name=$('playerName').value.trim();if(!name)return toast('Enter player name');
 let grid=null,source='auto';
 if(ticketMode==='auto'){grid=generateTicket();source='auto'}
 else{
  grid=readEditor(ticketMode==='manual'?'manualGrid':'scanGrid');
  const err=validateTicket(grid);if(err)return toast(err);
  source=ticketMode;
 }
 let no=String(state.nextTicket++).padStart(4,'0');
 state.players.push({id:crypto.randomUUID?crypto.randomUUID():String(Date.now()),shareToken:randomToken(),name,ticketNo:no,grid,marked:[],ticketSource:source});
 save();render();closePlayerModal();openPlayers();
 toast(name+' added · Ticket '+no+(source==='auto'?' generated':source==='manual'?' entered manually':' from scan'));
};
function toNum(n){const x=Number(n);return Number.isInteger(x)?x:null}
function padTicketNo(n){const s=String(n??'').replace(/\D/g,'');return s?s.padStart(4,'0'):'----'}
function called(n){const x=toNum(n);return x!==null&&state.called.some(c=>toNum(c)===x)}
function numbers(p){return (p.grid||[]).flat().map(toNum).filter(n=>n!==null&&n>=1&&n<=90)}
function hits(p){return numbers(p).filter(called).length}
function cellVal(n){return (n===null||n===undefined||n===''||n===0||n==='0')?null:toNum(n)}
function markedSet(p){return new Set((p.marked||[]).map(toNum).filter(n=>n!==null))}
function wrongMarks(p){return [...markedSet(p)].filter(n=>!called(n)&&numbers(p).includes(n))}
function missedMarks(p){const m=markedSet(p);return numbers(p).filter(n=>called(n)&&!m.has(n))}
function ticketCellClass(p,n){
 const num=cellVal(n);
 if(num===null)return 'ticket-cell blank';
 const marked=markedSet(p).has(num);
 if(called(num)&&marked)return 'ticket-cell hit';
 if(called(num)&&!marked)return 'ticket-cell missed';
 if(marked)return 'ticket-cell wrong';
 return 'ticket-cell';
}

function isWinner(p,id){
 const calledOnTicket=state.called.filter(n=>numbers(p).includes(n));
 if(id==='first5')return numbers(p).filter(called).length>=5;
 if(id==='row1')return p.grid[0].filter(n=>n!==null).length===5&&p.grid[0].filter(n=>n!==null).every(called);
 if(id==='row2')return p.grid[1].filter(n=>n!==null).length===5&&p.grid[1].filter(n=>n!==null).every(called);
 if(id==='row3')return p.grid[2].filter(n=>n!==null).length===5&&p.grid[2].filter(n=>n!==null).every(called);
 if(id==='corners'){const top=p.grid[0].filter(Boolean),bottom=p.grid[2].filter(Boolean);return top.length>=2&&bottom.length>=2&&[top[0],top[top.length-1],bottom[0],bottom[bottom.length-1]].every(called)}
 if(id==='full')return numbers(p).length===15&&numbers(p).every(called);
 return false;
}
function categoryState(c){
 const total=Math.max(1,Math.min(99,Number(state.categoryCounts?.[c.id])||1));
 if(!Array.isArray(state.prizeSlots[c.id]))state.prizeSlots[c.id]=Array(total).fill(null);
 const slots=state.prizeSlots[c.id].slice(0,total);
 while(slots.length<total)slots.push(null);
 state.prizeSlots[c.id]=slots;
 const enabled=state.categoriesEnabled?.[c.id]!==false;
 const qualified=enabled?state.players.filter(p=>c.check(p)):[];
 const assigned=state.winners.filter(w=>w.categoryId===c.id);
 const claimedOthers=slots.filter(v=>v==='other').length;
 const filled=slots.filter(v=>v!==null).length;
 return {...c,total,slots,enabled,qualified,assigned,claimedOthers,remaining:total-filled};
}
function getEligibleUnassigned(c){
 const already=new Set(state.winners.filter(w=>w.categoryId===c.id).map(w=>w.playerId));
 const rejected=new Set((state.rejectedClaims||[]).filter(r=>r.categoryId===c.id).map(r=>r.playerId));
 return state.players.filter(p=>c.check(p)&&!already.has(p.id)&&!rejected.has(p.id));
}
function renderBoard(){
 const last=state.called.at(-1);
 $('board').innerHTML='';
 for(let n=1;n<=90;n++){
  let b=document.createElement('button');
  b.type='button';
  b.className='num'+(called(n)?' called':'')+(n===last?' latest':'');
  b.textContent=String(n).padStart(2,'0');
  b.title=called(n)?((phrases[n]||'')+' · Already called'):(phrases[n]||('Number '+n));
  b.disabled=true;
  $('board').append(b);
 }
 $('calledCount').textContent=state.called.length+' / 90 called';
 $('remainCount').textContent=String(90-state.called.length);
 $('currentBall').textContent=last||'—';
 $('phrase').textContent=last?(phrases[last]||('Number '+last)):'Ready to play — Call Next to begin';
 $('last5').innerHTML='';
 const recent=state.called.slice(-5).reverse();
 for(let i=0;i<5;i++){
  const x=document.createElement('span');
  if(i<recent.length){
   if(i===0)x.className='latest';
   x.textContent=String(recent[i]);
  }else{
   x.className='muted';
   x.textContent='—';
  }
  $('last5').append(x);
 }
}
function promptCompletedAwards(){
 for(const c of categories){
  const cs=categoryState(c);
  if(!cs.enabled||cs.remaining<=0)continue;
  if(!prizeAmount(c.id))continue;
  const eligible=getEligibleUnassigned(c);
  const key=c.id+':'+state.called.length;
  if(eligible.length&&!(state.prompted||[]).includes(key)){
   state.prompted=state.prompted||[];state.prompted.push(key);save();
   const names=eligible.slice(0,3).map(p=>p.name).join(', ')+(eligible.length>3?' +'+(eligible.length-3):'');
   toast(c.icon+' '+c.name+' ready · '+names+' · open Winning Categories to assign');
   return;
  }
 }
}
function callNext(fromAuto=false){
 if(!state)return false;
 let a=Array.from({length:90},(_,i)=>i+1).filter(n=>!called(n));
 if(!a.length){toast('All 90 numbers called');return false}
 let n=a[Math.floor(Math.random()*a.length)];
 state.called.push(n);save();render();
 speakNumber(n);
 if(!fromAuto)toast((phrases[n]||'Number')+' · '+n);
 promptCompletedAwards();
 return true;
}
$('drawBtn').onclick=()=>callNext(false);
$('autoCallBtn').onclick=()=>{
 if(!state)return;
 if(autoTimer){stopAutoCall();toast('Auto call stopped');return}
 $('autoBox').classList.toggle('open');
 syncAutoOpts();
};
$('autoPauseBtn').onclick=()=>{
 if(!autoTimer)return;
 autoPaused=!autoPaused;
 $('autoPauseBtn').textContent=autoPaused?'▶ Resume Auto':'⏸ Pause Auto';
 toast(autoPaused?'Auto call paused':'Auto call resumed');
};
document.querySelectorAll('#autoOpts button').forEach(b=>{
 b.onclick=()=>startAutoCall(Number(b.dataset.sec)||7);
});
syncAutoOpts();
function renderTickets(){
 let root=$('tickets');
 const openIds=new Set([...root.querySelectorAll('.ticket.open')].map(el=>el.dataset.id));
 root.innerHTML='';
 if(!state.players.length){root.innerHTML='<div class="muted">No players yet. Add your first player.</div>';return}
 state.players.forEach(p=>{
  let card=document.createElement('div');card.className='ticket';card.dataset.id=p.id;
  const wasOpen=openIds.has(p.id);
  if(wasOpen)card.classList.add('open');
  let head=document.createElement('div');head.className='ticket-head';
  let left=document.createElement('div');
  let title=document.createElement('strong');title.textContent=p.name;
  const wrong=wrongMarks(p).length;
  const missed=missedMarks(p).length;
  const bits=['#'+padTicketNo(p.ticketNo),hits(p)+'/15 called'];
  if(missed)bits.push(missed+' missed');
  if(wrong)bits.push(wrong+' wrong');
  let sub=document.createElement('small');sub.textContent=bits.join(' · ');
  if(wrong)sub.style.color='#b91c1c';
  else if(missed)sub.style.color='#2563eb';
  left.append(title,sub);
  let chev=document.createElement('span');chev.className='ticket-chevron';chev.textContent=wasOpen?'▾ Collapse':'▸ Expand';
  head.append(left,chev);
  head.onclick=()=>{
   const open=card.classList.toggle('open');
   chev.textContent=open?'▾ Collapse':'▸ Expand';
  };
  let body=document.createElement('div');body.className='ticket-body';
  let grid=document.createElement('div');grid.className='ticket-grid';
  (p.grid||[]).flat().forEach(n=>{const num=cellVal(n);let c=document.createElement('div');c.className=ticketCellClass(p,n);c.textContent=num??'';grid.append(c)});
  let foot=document.createElement('div');foot.className='ticket-foot';
  let actions=document.createElement('div');actions.style.display='flex';actions.style.gap='6px';actions.style.flexWrap='wrap';
  let view=document.createElement('button');view.type='button';view.textContent='View';view.onclick=e=>{e.stopPropagation();showTicket(p.id)};
  let share=document.createElement('button');share.type='button';share.className='light';share.textContent='Share link';share.onclick=async e=>{e.stopPropagation();const url=APP.play+'?token='+encodeURIComponent(p.shareToken);try{await navigator.clipboard.writeText(url);toast('Player link copied')}catch{prompt('Copy this player link:',url)}};
  let del=document.createElement('button');del.type='button';del.className='danger';del.textContent='Remove';del.onclick=e=>{e.stopPropagation();if(confirm('Remove '+p.name+' and their ticket?')){state.players=state.players.filter(x=>x.id!==p.id);save();render()}};
  actions.append(view,share,del);foot.append(actions);
  body.append(grid,foot);card.append(head,body);root.append(card);
 });
 if(viewingTicketId&&$('ticketModal').style.display==='flex')paintLargeTicket(viewingTicketId);
}
let viewingTicketId=null;
function paintLargeTicket(id){
 let p=state.players.find(x=>x.id===id);if(!p)return false;
 $('largeTicketTitle').textContent=p.name+' · Ticket #'+padTicketNo(p.ticketNo);
 $('largeTicket').innerHTML='';
 let g=document.createElement('div');g.className='ticket-grid';
 (p.grid||[]).flat().forEach(n=>{const num=cellVal(n);let c=document.createElement('div');c.className=ticketCellClass(p,n);c.style.aspectRatio='1.4';c.style.fontSize='18px';c.textContent=num??'';g.append(c)});
 $('largeTicket').append(g);
 return true;
}
function showTicket(id){
 if(!paintLargeTicket(id))return;
 viewingTicketId=id;
 const sel=$('rejectCategory');sel.innerHTML='';
 categories.filter(c=>state.categoriesEnabled?.[c.id]!==false).forEach(c=>{const o=document.createElement('option');o.value=c.id;o.textContent=c.name+(prizeAmount(c.id)?' · '+formatMoney(prizeAmount(c.id)):'');sel.append(o)});
 open('ticketModal');
}
$('rejectTicketBtn').onclick=()=>{
 const p=state.players.find(x=>x.id===viewingTicketId);if(!p)return;
 const catId=$('rejectCategory').value;const cat=categories.find(c=>c.id===catId);if(!cat)return toast('Select a category');
 if(!confirm('Reject '+p.name+' claim for '+cat.name+'?'))return;
 state.rejectedClaims=state.rejectedClaims||[];
 if(!state.rejectedClaims.some(r=>r.categoryId===cat.id&&r.playerId===p.id)){
  state.rejectedClaims.push({categoryId:cat.id,category:cat.name,playerId:p.id,playerName:p.name,ticketNo:p.ticketNo,at:Date.now(),calledAt:state.called.length});
 }
 save();renderCategories();close('ticketModal');toast('Rejected '+p.name+' for '+cat.name);
};
function renderPlayers(){/* player cards live in collapsed tickets list */}

function openAward(id){
 const cat=categories.find(c=>c.id===id);if(!cat)return;
 const cs=categoryState(cat);
 const eligible=getEligibleUnassigned(cat);
 activeAward=id;
 if(!eligible.length){toast('No eligible unassigned player for '+cat.name);return}
 if(cs.remaining<=0){toast('All prize slots for '+cat.name+' have been assigned');return}
 const money=prizeAmount(cat.id);
 if(!money){toast('Set prize money for '+cat.name+' before assigning');openCategories();return}
 $('awardTitle').textContent='Assign '+cat.name;
 $('awardHint').textContent=eligible.length+' eligible player(s). Select winners to share the prize, or select wrong claimers and Reject claim.';
 $('awardPrizeHint').textContent='Prize pool '+formatMoney(money)+' will be split equally among selected winners.';
 $('awardPlayers').innerHTML='';
 eligible.forEach(p=>{
  let label=document.createElement('label');label.className='pick';
  let cb=document.createElement('input');cb.type='checkbox';cb.value=p.id;
  let span=document.createElement('span');span.textContent=p.name+' · #'+p.ticketNo+' · '+hits(p)+'/15';
  label.append(cb,span);$('awardPlayers').append(label);
 });
 open('awardModal');
}
function selectedAwardPlayers(){
 const ids=[...$('awardPlayers').querySelectorAll('input:checked')].map(x=>x.value);
 return ids.map(id=>state.players.find(p=>p.id===id)).filter(Boolean);
}
$('confirmAward').onclick=()=>{
 const picked=selectedAwardPlayers();
 if(!picked.length)return toast('Select at least one player');
 const cat=categories.find(c=>c.id===activeAward),cs=categoryState(cat);
 if(cs.remaining<=0)return toast('No prize slots remaining');
 const money=prizeAmount(cat.id);
 if(!money)return toast('Prize money is mandatory for '+cat.name);
 const slotIndex=cs.slots.findIndex(v=>v===null);
 if(slotIndex<0)return toast('No prize slots remaining');
 const share=Math.round((money/picked.length)*100)/100;
 state.prizeSlots[cat.id][slotIndex]={type:'players',playerIds:picked.map(p=>p.id),prizeTotal:money,prizeEach:share};
 picked.forEach(p=>state.winners.push({category:cat.name,categoryId:cat.id,playerId:p.id,playerName:p.name,ticketNo:p.ticketNo,slot:slotIndex+1,prize:share,prizeTotal:money,at:Date.now()}));
 save();renderCategories();close('awardModal');
 toast(cat.name+' · '+picked.length+' winner(s) · '+formatMoney(share)+' each');
};
$('rejectAward').onclick=()=>{
 const picked=selectedAwardPlayers();
 if(!picked.length)return toast('Select the wrong claimer(s) to reject');
 const cat=categories.find(c=>c.id===activeAward);if(!cat)return;
 state.rejectedClaims=state.rejectedClaims||[];
 picked.forEach(p=>{
  if(!state.rejectedClaims.some(r=>r.categoryId===cat.id&&r.playerId===p.id)){
   state.rejectedClaims.push({categoryId:cat.id,category:cat.name,playerId:p.id,playerName:p.name,ticketNo:p.ticketNo,at:Date.now(),calledAt:state.called.length});
  }
 });
 save();renderCategories();close('awardModal');
 toast('Rejected claim for '+picked.map(p=>p.name).join(', '));
};
function renderCategories(){
 $('categories').innerHTML='';
 categories.forEach(c=>{
  const cs=categoryState(c);
  const box=document.createElement('div');box.className='category'+(cs.assigned.length?' done':'')+(cs.enabled?'':' inactive');
  const top=document.createElement('div');top.className='category-top';
  const name=document.createElement('strong');name.textContent=c.icon+' '+c.name;
  const assign=document.createElement('button');assign.textContent=cs.assigned.length?'Assign more':'Assign winner';assign.disabled=!cs.enabled||!prizeAmount(c.id)||!getEligibleUnassigned(c).length||cs.remaining<=0;assign.onclick=()=>openAward(c.id);
  top.append(name,assign);
  const desc=document.createElement('small');desc.textContent=c.desc+' · '+cs.qualified.length+' eligible';
  const controls=document.createElement('div');controls.className='category-controls';
  const toggle=document.createElement('button');toggle.className='light';toggle.textContent=cs.enabled?'Active':'Inactive';toggle.onclick=()=>{state.categoriesEnabled[c.id]=!cs.enabled;save();renderCategories()};
  const qtyLabel=document.createElement('label');qtyLabel.className='muted';qtyLabel.textContent='Prize slots: ';
  const qty=document.createElement('input');qty.type='text';qty.inputMode='numeric';qty.maxLength=2;qty.value=cs.total;
  qty.addEventListener('input',()=>qty.value=qty.value.replace(/[^0-9]/g,'').slice(0,2));
  qty.onchange=()=>{const v=Math.max(1,Math.min(99,Number(qty.value)||1));const filled=cs.slots.filter(x=>x!==null).length;if(v<filled){toast('Cannot reduce slots below the number already claimed');qty.value=cs.total;return}state.categoryCounts[c.id]=v;state.prizeSlots[c.id]=cs.slots.slice(0,v);while(state.prizeSlots[c.id].length<v)state.prizeSlots[c.id].push(null);save();renderCategories()};
  qtyLabel.append(qty);controls.append(toggle,qtyLabel);
  const prizeRow=document.createElement('div');prizeRow.className='prize-field';
  const prizeLabel=document.createElement('label');prizeLabel.className='muted';prizeLabel.textContent='Prize ₹ (mandatory if Active): ';
  const prizeInput=document.createElement('input');prizeInput.type='text';prizeInput.inputMode='decimal';prizeInput.placeholder='e.g. 500';prizeInput.value=state.prizeMoney?.[c.id]??'';prizeInput.disabled=!cs.enabled;
  prizeInput.addEventListener('input',()=>{prizeInput.value=prizeInput.value.replace(/[^0-9.]/g,'').replace(/(\..*)\./g,'$1')});
  prizeInput.onchange=()=>{
   const raw=prizeInput.value.trim();
   if(cs.enabled&&(!raw||Number(raw)<=0)){toast('Prize money is mandatory for active category '+c.name);prizeInput.value=state.prizeMoney[c.id]||'';return}
   state.prizeMoney[c.id]=raw===''?'':String(Number(raw));
   save();renderCategories();
  };
  prizeLabel.append(prizeInput);prizeRow.append(prizeLabel);
  if(cs.enabled&&!prizeAmount(c.id)){const err=document.createElement('span');err.className='err';err.textContent='Required';prizeRow.append(err)}
  else if(prizeAmount(c.id)){const ok=document.createElement('span');ok.className='muted';ok.textContent=formatMoney(prizeAmount(c.id))+' pool';prizeRow.append(ok)}
  const slots=document.createElement('div');slots.className='category-slots';
  cs.slots.forEach((slot,i)=>{
   const label=document.createElement('label');label.className='category-slot';
   const cb=document.createElement('input');cb.type='checkbox';cb.checked=slot!==null;cb.disabled=!cs.enabled||(slot!==null&&slot!=='other')||(slot===null&&cs.slots.slice(0,i).some(v=>v===null));
   cb.title=slot===null?'Mark claimed by someone else':slot==='other'?'Unclaim this slot':'Assigned to selected player(s)';
   cb.onchange=()=>{
    const arr=state.prizeSlots[c.id].slice();
    if(slot===null){const first=arr.findIndex(v=>v===null);if(first!==i)return toast('Claim slots in sequence');arr[i]='other'}
    else if(slot==='other')arr[i]=null;
    state.prizeSlots[c.id]=arr;save();renderCategories();
   };
   const text=document.createElement('span');text.textContent=String(i+1);label.append(cb,text);slots.append(label);
  });
  const assignedInCat=cs.assigned;
  const rejectedInCat=(state.rejectedClaims||[]).filter(r=>r.categoryId===c.id);
  const status=document.createElement('div');status.className='category-status';
  const winnerNames=assignedInCat.map(w=>w.playerName+(w.prize?' ('+formatMoney(w.prize)+')':'')).join(', ');
  status.textContent=(winnerNames?'Winners: '+winnerNames+' · ':'')+assignedInCat.length+' player(s) assigned · '+rejectedInCat.length+' rejected · '+cs.remaining+' slots left';
  const actions=document.createElement('div');actions.className='category-controls';
  const undo=document.createElement('button');undo.className='light';undo.textContent='Undo last winner';undo.disabled=!assignedInCat.length;undo.onclick=()=>{
   const last=assignedInCat[assignedInCat.length-1];state.winners=state.winners.filter(w=>w!==last);
   const slot=state.prizeSlots[c.id][(last.slot||1)-1];
   if(slot&&slot.type==='players'){slot.playerIds=slot.playerIds.filter(id=>id!==last.playerId);if(!slot.playerIds.length)state.prizeSlots[c.id][(last.slot||1)-1]=null}
   state.alertedWins=(state.alertedWins||[]).filter(k=>!k.startsWith(c.id+':'));save();renderCategories();toast('Winner assignment undone');
  };
  const clearReject=document.createElement('button');clearReject.className='light';clearReject.textContent='Clear rejected';clearReject.disabled=!rejectedInCat.length;clearReject.onclick=()=>{state.rejectedClaims=(state.rejectedClaims||[]).filter(r=>r.categoryId!==c.id);save();renderCategories();toast('Rejected claims cleared for '+c.name)};
  actions.append(undo,clearReject);
  box.append(top,desc,controls,prizeRow,slots,status,actions);$('categories').append(box);
 });
 $('winnerLog').innerHTML='';
 if(!state.winners.length&&!(state.rejectedClaims||[]).length){$('winnerLog').textContent='No awards assigned yet.';return}
 state.winners.forEach(w=>{let line=document.createElement('div');line.className='muted';line.textContent=w.category+' → '+w.playerName+' (#'+w.ticketNo+') · Slot '+(w.slot||1)+(w.prize?' · '+formatMoney(w.prize):'');$('winnerLog').append(line)});
 (state.rejectedClaims||[]).forEach(r=>{let line=document.createElement('div');line.className='muted';line.style.color='#991b1b';line.textContent='Rejected: '+r.category+' → '+r.playerName+' (#'+r.ticketNo+')';$('winnerLog').append(line)});
}
function render(){
 renderBoard();renderTickets();renderPlayers();renderCategories();save();
 if($('gameLabel'))$('gameLabel').textContent=state.gameId;
 if($('playerMeta'))$('playerMeta').textContent=state.players.length+' players · '+state.players.length+' tickets';
 syncBoardToggleBtn();
}
function normalizeCalled(list){
 const out=[],seen=new Set();
 (list||[]).forEach(n=>{n=toNum(n);if(n===null||n<1||n>90||seen.has(n))return;seen.add(n);out.push(n)});
 return out;
}
async function syncFromServer(){
 if(!state?.gameId||saveBusy)return;
 try{
  const fresh=await load(state.gameId);
  if(!fresh||!state||fresh.gameId!==state.gameId)return;
  let marksChanged=false,calledChanged=false;
  const byId=new Map((fresh.players||[]).map(p=>[p.id,p]));
  state.players.forEach(p=>{
   const fp=byId.get(p.id);if(!fp)return;
   const next=(Array.isArray(fp.marked)?fp.marked:[]).map(toNum).filter(n=>n!==null);
   const prev=(p.marked||[]).map(toNum).filter(n=>n!==null);
   if(next.length!==prev.length||next.some((n,i)=>n!==prev[i])){p.marked=next;marksChanged=true}
  });
  const freshCalled=normalizeCalled(fresh.called);
  const localCalled=normalizeCalled(state.called);
  // Take server called when it is ahead (board page drew). Keep local if we are ahead (just drew, save pending).
  if(freshCalled.length>localCalled.length){
   let prefix=true;
   for(let i=0;i<localCalled.length;i++){if(freshCalled[i]!==localCalled[i]){prefix=false;break}}
   if(prefix){
    const added=freshCalled.slice(localCalled.length);
    state.called=freshCalled;
    calledChanged=true;
    if(voiceOn&&added.length)speakNumber(added[added.length-1]);
   }
  }else if(freshCalled.length===localCalled.length&&freshCalled.some((n,i)=>n!==localCalled[i])&&!saveTimer){
   state.called=freshCalled;
   calledChanged=true;
  }
  if(typeof fresh.boardVisible==='boolean'&&fresh.boardVisible!==state.boardVisible){
   state.boardVisible=fresh.boardVisible;
   syncBoardToggleBtn();
  }
  if(calledChanged){
   renderBoard();
   renderTickets();
   renderPlayers();
   promptCompletedAwards();
  }else if(marksChanged)renderTickets();
 }catch(e){}
}
setInterval(syncFromServer,1500);
(async()=>{
 const id=getGameFromUrl();
 if(id){
  try{await start(id)}
  catch(e){setGameUrl('');renderSaved();toast('Could not resume game: '+(e.message||e))}
 }else{
  renderSaved();
 }
})();
})();
</script>
</body>
</html>