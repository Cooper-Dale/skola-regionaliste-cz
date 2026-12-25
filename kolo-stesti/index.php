<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Roztoč kolo štěstí a losuj čísla od 1 do 6 bez opakování.">
<title>Kolo štěstí · Čísla od 1 do 6</title>
<?php require __DIR__ . '/../_includes/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<style>
.winter {
  position:relative;
  height:144px;
  overflow:hidden;
  background:linear-gradient(#c0e0e6,#f3fbfa 83%,var(--paper) 83%);
}
.forest {width:100%;height:100%;display:block}
.runner {
  position:absolute;
  bottom:8px;
  width:112px;
  height:128px;
  left:-112px;
  animation:run 8s linear infinite;
}
.santa {animation-delay:-3.2s}
.elf {animation-delay:-4.6s}
.jump {animation:jump .8s cubic-bezier(.36,0,.64,1) infinite;transform-origin:56px 112px}
.stride {animation:stride .4s ease-in-out infinite alternate;transform-origin:53px 99px}
.rear {animation-direction:alternate-reverse}
.santa .jump {animation:bob .4s ease-in-out infinite}
.santa .stride {animation-duration:.26s}
@keyframes run {to {left:100%}}
@keyframes jump {
  0%,100% {transform:translateY(0) scaleY(.95)}
  50% {transform:translateY(-28px) rotate(7deg)}
}
@keyframes bob {50% {transform:translateY(-6px) rotate(3deg)}}
@keyframes stride {from {transform:rotate(-48deg)} to {transform:rotate(48deg)}}
.winter.paused * {animation-play-state:paused}
#pause {
  position:absolute;
  top:10px;
  right:10px;
  width:38px;
  height:38px;
  border:1px solid #214b3c44;
  border-radius:50%;
  background:var(--paper);
  display:grid;
  place-items:center;
}
#pause::before {content:"";width:6px;height:14px;border-inline:4px solid}
.paused #pause::before {width:0;height:0;border:8px solid transparent;border-left:13px solid;margin-right:-11px}
@media(max-width:700px) {
  .winter {height:112px}
  .runner {width:88px;height:100px;bottom:6px;left:-88px;animation-duration:5.5s}
  .santa {animation-delay:-2.1s}
  .elf {animation-delay:-3.5s}
}
@media(prefers-reduced-motion:reduce) {
  .santa {left:calc(50% - 110px)}
  .elf {left:calc(50% + 6px)}
  .elf .jump {transform:translateY(-20px)}
  .stride {transform:rotate(35deg)}
  .rear {transform:rotate(-35deg)}
  #pause {display:none}
}
.game {
  display:grid;
  grid-template-columns:1.3fr 1fr;
  align-items:center;
  gap:clamp(20px,4vw,48px);
  padding:4px clamp(20px,5vw,52px) clamp(20px,3vw,34px);
}
.wheel {
  display:block;
  width:100%;
  max-width:440px;
  margin:auto;
  user-select:none;
}
#disc,.number {
  transform-origin:0 0;
  transition:transform 2.8s cubic-bezier(.15,.65,.14,1);
}
.sector {fill:var(--color)}
.number {fill:var(--ink);font:800 64px var(--font-body);text-anchor:middle}
.used .sector {fill:#e2e6df}
.used .number {fill:#657267}
.slice:not(.used) .check {display:none}
.board {
  border-radius:var(--panel-radius);
  text-align:center;
}
.draw {
  display:flex;
  align-items:center;
  justify-content:center;
  gap:20px;
  margin:8px 0 20px;
  color:var(--gold);
}
.draw svg {width:26px}
.draw svg:last-child {transform:scaleX(-1)}
#result {
  font:800 clamp(80px,10vw,106px)/1 var(--font-body);
  min-width:1ch;
}
#spin {
  display:flex;
  align-items:center;
  justify-content:center;
  gap:10px;
  width:100%;
  padding:13px 10px;
  border:0;
  border-radius:12px;
  background:var(--gold);
  box-shadow:0 4px 0 #c28b24;
  color:var(--ink);
  font-size:19px;
  font-weight:750;
}
#spin:hover {filter:brightness(1.06)}
#spin:active {transform:translateY(2px);box-shadow:0 2px 0 #c28b24}
#spin[aria-disabled=true] {cursor:wait;filter:saturate(.6)}
#spin:focus-visible {outline-color:var(--paper)}
.history {margin:26px 0 0}
.history h2 {display:flex;justify-content:space-between}
#order {
  display:grid;
  grid-template-columns:repeat(6,1fr);
  gap:8px;
  margin:0;
  padding:0;
  list-style:none;
}
#order li {
  display:grid;
  place-items:center;
  aspect-ratio:1;
  border-radius:50%;
  background:var(--color);
  font-size:20px;
  font-weight:750;
}
#order li:empty {border:2px dashed var(--line)}
@media(max-width:700px) {
  .game {grid-template-columns:1fr;padding:14px 18px 20px;gap:14px}
  .wheel {max-width:320px}
  .dashboard {width:min(100%,380px);margin:auto}
  .board {padding:14px 16px 19px}
  .draw {margin:0 0 12px}
  #result {font-size:60px}
  #spin {font-size:17px;padding:10px}
  .history {margin-top:18px}
  #order {gap:6px}
}
</style>
</head>
<body>
<main>
  <nav class="top" aria-label="Navigace">
    <a class="back" href="../">← Všechny pomůcky</a>
    <span class="tag">5. třída · Matematika</span>
  </nav>
  <header>
    <h1>Kolo štěstí</h1>
    <p class="intro">Roztoč kolo a losuj čísla od 1 do 6 bez opakování.</p>
  </header>
  <section class="panel" aria-label="Losování bez opakování">
    <div class="winter">
      <svg class="forest" aria-hidden="true" width="100%" height="144">
        <defs>
          <pattern id="snow" width="135" height="76" patternUnits="userSpaceOnUse" fill="white">
            <circle cx="18" cy="12" r="2"/><circle cx="51" cy="57" r="3"/>
            <circle cx="84" cy="28" r="1.7"/><circle cx="119" cy="48" r="2"/>
            <path d="M31 29v12m-6 -6h12m60 19v12m-6 -6h12" stroke="white" stroke-width="2" stroke-linecap="round"/>
          </pattern>
          <g id="fir">
            <path fill="currentColor" d="M0 -94 -21 -52 -12 -54 -29 -23 -18 -25 -36 2 Q0 12 36 2 L18 -25 29 -23 12 -54 21 -52Z"/>
            <path fill="#fffefa" d="M0 -94 -14 -66 -4 -70 2 -65 7 -70 14 -66Z M-12 -54 -22 -36 -11 -41 -4 -38 8 -43 21 -38 12 -54 0 -49Z"/>
          </g>
          <pattern id="woods" width="310" height="144" patternUnits="userSpaceOnUse" y="0">
            <use href="#fir" transform="translate(39 111) scale(.91)" color="#508d80"/>
            <use href="#fir" transform="translate(78 114) scale(.58)" color="#85b5a5"/>
            <use href="#fir" transform="translate(205 111) scale(.5)" color="#9dc5b9"/>
            <use href="#fir" transform="translate(241 115) scale(.77)" color="#74a89c"/>
            <use href="#fir" transform="translate(271 115) scale(.44)" color="#4e8e7c"/>
            <path d="M0 105 Q60 120 155 105 T310 105V144H0Z" fill="var(--paper)"/>
          </pattern>
        </defs>
        <svg width="100%" height="100%" viewBox="0 0 310 144" preserveAspectRatio="xMidYMid meet" overflow="visible">
          <rect x="-500" width="1310" height="144" fill="url(#woods)"/>
        </svg>
        <rect width="100%" height="78%" fill="url(#snow)"/>
      </svg>
      <svg class="runner santa" viewBox="0 0 112 128" aria-hidden="true">
        <ellipse cx="54" cy="122" rx="40" ry="4" fill="#36584b22"/>
        <defs>
          <g id="boot">
            <path d="M46 96h14v18H46Z" fill="#c63131"/>
            <path d="M45 109h16v6q12 -1 11 9H45Z" fill="#263d42"/>
          </g>
        </defs>
        <g class="jump">
          <use class="stride rear" href="#boot"/>
          <use class="stride" href="#boot"/>
          <path d="M57 77Q2 34 3 81Q1 105 40 95Z" fill="#ab3430"/>
          <path d="M67 83Q81 85 94 69" fill="none" stroke="#bf2e30" stroke-width="14" stroke-linecap="round"/>
          <circle cx="96" cy="67" r="9" fill="#255a52"/>
          <path d="M24 102Q22 59 58 61Q84 61 85 102Z" fill="#eb4440"/>
          <path d="M24 90H84" stroke="#263d42" stroke-width="9"/>
          <path d="M60 86H71V94H60Z" stroke="#ffcd53" stroke-width="3" fill="none"/>
          <path d="M25 102H84" stroke="white" stroke-width="8" stroke-linecap="round"/>
          <path d="M43 69Q30 84 17 81" fill="none" stroke="#dc3837" stroke-width="17" stroke-linecap="round"/>
          <circle cx="24" cy="81" r="9" fill="white"/><circle cx="14" cy="81" r="9" fill="#255a52"/>
          <path d="M34 38Q21 61 41 68Q44 83 63 81Q86 87 90 55Z" fill="white"/>
          <ellipse cx="63" cy="48" rx="25" ry="20" fill="#ffc093"/>
          <circle cx="54" cy="52" r="6" fill="#f58a74"/>
          <path d="M62 43v4m17 -4v4" stroke="#283837" stroke-width="4" stroke-linecap="round"/>
          <path d="M64 60Q73 75 81 60" fill="#762f33"/>
          <path d="M73 53Q59 51 51 62Q65 67 73 59Q82 68 94 61Q85 51 73 53" fill="white"/>
          <ellipse cx="73" cy="53" rx="7" ry="5" fill="#f27866"/>
          <path d="M31 37Q36 -7 8 34Q37 -22 84 30Z" fill="#e43939"/>
          <path d="M31 38Q59 29 85 34" stroke="white" stroke-width="12" fill="none" stroke-linecap="round"/>
          <circle cx="10" cy="36" r="9" fill="white"/>
        </g>
      </svg>
      <svg class="runner elf" viewBox="0 0 112 128" aria-hidden="true">
        <ellipse cx="54" cy="122" rx="32" ry="4" fill="#36584b22"/>
        <defs>
          <g id="sock">
            <path d="M53 94v23" stroke="white" stroke-width="10"/>
            <path d="M53 94v23" stroke="#e64342" stroke-width="10" stroke-dasharray="5 4"/>
            <path d="M46 114H59Q68 119 71 111Q74 125 46 123Z" fill="#175848"/>
          </g>
        </defs>
        <g class="jump">
          <use class="stride rear" href="#sock"/>
          <use class="stride" href="#sock"/>
          <path d="M50 79Q27 68 27 91L38 85 31 105H72L67 81Z" fill="#16865e"/>
          <path d="M51 74Q30 67 4 77L11 82 7 87Q23 77 51 82" fill="#e6453d"/>
          <path d="M40 77L64 80" stroke="#ea443e" stroke-width="9" stroke-linecap="round"/>
          <ellipse cx="55" cy="60" rx="24" ry="17" fill="#ffbf86"/>
          <path d="M37 59L20 50Q24 70 41 68" fill="#ffae79"/>
          <path d="M40 52Q43 65 51 52Q60 60 65 49" fill="#804329"/>
          <circle cx="51" cy="66" r="4" fill="#f48168"/>
          <path d="M58 59v2m13 -2v2M59 66q5 7 11 0" fill="none" stroke="#303e32" stroke-width="3" stroke-linecap="round"/>
          <path d="M31 55Q29 36 8 44Q46 10 76 48Z" fill="#149763"/>
          <circle cx="9" cy="44" r="6" fill="#ffbe30"/>
          <path d="M30 55Q53 46 77 50" fill="none" stroke="#ffcf52" stroke-width="8" stroke-linecap="round"/>
          <g transform="rotate(10 85 84)">
            <path d="M71 72H101V100H71Z" fill="#ed4942"/>
            <path d="M68 73H104M86 71V100M86 70Q67 54 74 68Q76 72 86 70Q100 54 98 67Q97 71 86 70" fill="none" stroke="#ffd053" stroke-width="5"/>
          </g>
          <path d="M48 85Q57 97 76 89" fill="none" stroke="#056848" stroke-linecap="round" stroke-width="11"/>
          <circle cx="76" cy="89" r="7" fill="#ffbf86"/>
        </g>
      </svg>
      <button type="button" id="pause" aria-label="Pozastavit vánoční animaci"></button>
    </div>
    <div class="game">
    <svg class="wheel" viewBox="-220 -230 440 460" aria-hidden="true">
      <defs>
        <path id="wedge" d="M0 0 L-92 -159.349 A184 184 0 0 1 92 -159.349 Z"
              stroke="var(--paper)" stroke-width="4" stroke-linejoin="round"/>
        <g id="spark">
          <path d="M0 -15 Q2 -2 12 0 Q2 2 0 15 Q-2 2 -12 0 Q-2 -2 0 -15Z"/>
        </g>
      </defs>
      <use href="#spark" x="-185" y="-141" fill="#f3b738"/>
      <use href="#spark" x="185" y="156" fill="#f3b738"/>
      <use href="#spark" transform="translate(181 -145) scale(.7)" fill="#55af98"/>
      <use href="#spark" transform="translate(-183 170) scale(.7)" fill="#55af98"/>
      <circle cy="17" r="205" fill="#203b3214"/>
      <circle cy="9" r="205" fill="#142f28"/>
      <g id="disc">
        <circle r="205" fill="var(--green)"/>
        <circle r="195" fill="none" stroke="#fff1ba" stroke-width="7" stroke-linecap="round"
                pathLength="24" stroke-dasharray="0 1"/>
        <g id="slices"></g>
      </g>
      <circle cy="4" r="39" fill="#203b3238"/>
      <circle r="37" fill="var(--paper)" stroke="var(--green)" stroke-width="6"/>
      <path d="M0 -23 L7 -8 23 -6 11 5 14 21 0 13 -14 21 -11 5 -23 -6 -7 -8Z"
            fill="var(--gold)" stroke="#d69022" stroke-width="2" stroke-linejoin="round"/>
      <path d="M-21 -205 A21 21 0 0 1 21 -205 Q21 -196 0 -161 Q-21 -196 -21 -205Z"
            fill="#f56648" stroke="var(--ink)" stroke-width="4" stroke-linejoin="round"/>
      <circle cy="-205" r="7" fill="var(--paper)"/>
    </svg>
    <div class="dashboard">
      <div class="board">
        <div role="status" aria-atomic="true">
          <p class="eyebrow" id="label">Vylosované číslo</p>
          <div class="draw">
            <svg viewBox="0 0 30 60" aria-hidden="true">
              <path id="rays" d="M7 30 H22 M12 9 L25 16 M12 51 L25 44" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/>
            </svg>
            <span id="result">?</span>
            <svg viewBox="0 0 30 60" aria-hidden="true"><use href="#rays"/></svg>
          </div>
        </div>
        <button type="button" id="spin" disabled>
          <svg width="23" height="23" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 11a9 9 0 1 0-2 7M21 4v7h-7"/>
          </svg>
          <span>Roztočit kolo</span>
        </button>
        <noscript>Pro losování zapni JavaScript.</noscript>
      </div>
      <div class="history">
        <h2 class="section-label" id="history-title">Pořadí losování <span id="count"></span></h2>
        <ol id="order" aria-labelledby="history-title"></ol>
      </div>
    </div>
    </div>
  </section>
  <?php require __DIR__ . '/../_includes/footer.php'; ?>
</main>
<script>
(() => {
  'use strict';
  const pause = document.getElementById('pause');
  pause.addEventListener('click', () => {
    const paused = document.querySelector('.winter').classList.toggle('paused');
    pause.setAttribute('aria-label', paused ? 'Spustit vánoční animaci' : 'Pozastavit vánoční animaci');
  });

  const colors = ['#ffcf63', '#86d7b6', '#8ccaf0', '#c4aff2', '#ff9f91', '#ffb36b'];
  const step = 360 / colors.length;
  const disc = document.getElementById('disc');
  const slices = document.getElementById('slices');
  const spin = document.getElementById('spin');
  const caption = spin.querySelector('span');
  const label = document.getElementById('label');
  const result = document.getElementById('result');
  const count = document.getElementById('count');
  const order = document.getElementById('order');

  const fields = colors.map((color, i) => {
    const field = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    field.classList.add('slice');
    field.style.setProperty('--color', color);
    field.setAttribute('transform', `rotate(${i * step})`);
    field.innerHTML = `
      <use class="sector" href="#wedge"/>
      <g transform="translate(0 -119) rotate(${-i * step})">
        <g class="number">
          <text y="22">${i + 1}</text>
          <path class="check" d="M-10 38 l7 7 14 -14" stroke="currentColor" stroke-width="5" stroke-linecap="round" fill="none"/>
        </g>
      </g>`;
    slices.append(field);
    return field;
  });

  let remaining;
  let angle = 0;
  function newRound() {
    remaining = fields.map((field, i) => i);
    fields.forEach(field => field.classList.remove('used'));
    order.replaceChildren(...fields.map(() => document.createElement('li')));
    count.textContent = `0 / ${fields.length}`;
    label.textContent = 'Vylosované číslo';
    result.textContent = '?';
    caption.textContent = 'Roztočit kolo';
  }

  spin.addEventListener('click', async () => {
    if (spin.getAttribute('aria-disabled') === 'true') return;
    if (!remaining.length) return newRound();

    spin.setAttribute('aria-disabled', 'true');
    caption.textContent = 'Losuji…';
    result.textContent = '…';
    const position = Math.floor(Math.random() * remaining.length);
    const [index] = remaining.splice(position, 1);

    // Po třech otáčkách dojeď středem vybraného pole pod horní šipku.
    const target = (360 - index * step) % 360;
    angle += 3 * 360 + (target - angle % 360 + 360) % 360;
    disc.style.transform = `rotate(${angle}deg)`;
    for (const number of disc.querySelectorAll('.number')) {
      number.style.transform = `rotate(${-angle}deg)`;
    }
    // Při omezeném pohybu nevznikne žádný přechod.
    await Promise.allSettled(disc.getAnimations().map(animation => animation.finished));

    fields[index].classList.add('used');
    const drawn = fields.length - remaining.length;
    const slot = order.children[drawn - 1];
    slot.textContent = index + 1;
    slot.style.setProperty('--color', colors[index]);
    result.textContent = index + 1;
    count.textContent = `${drawn} / ${fields.length}`;
    if (!remaining.length) label.textContent = 'Poslední číslo';
    caption.textContent = remaining.length ? 'Roztočit kolo' : 'Nové kolo';
    spin.removeAttribute('aria-disabled');
  });

  newRound();
  spin.disabled = false;
})();
</script>
</body>
</html>
