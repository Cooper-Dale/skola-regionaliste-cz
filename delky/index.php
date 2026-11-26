<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Převody délek pro 5. třídu. Posouvej desetinnou čárku a převáděj od milimetrů po kilometry.">
<title>Převody délek</title>
<?php require __DIR__ . '/../_includes/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<style>
.scroll{overflow-x:auto;margin:16px 0}
#tape{display:flex;position:relative;width:max-content;margin:auto;padding:0 .14em .28em;font:650 clamp(22px,5vw,42px)/1.6 monospace}
.digit{width:.97em;text-align:center;border-bottom:2px solid #96b4a3}
.pad{color:#adc4b7}
#comma{position:absolute;bottom:.08em;left:0;color:var(--gold);line-height:1;font-size:1em;transition:transform .22s ease;font-weight:bold}
.scale{padding:0 1em}
.controls label{margin-bottom:8px}
</style>
</head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Matematika</span></nav>
<header><h1>Převody délek</h1><p class="intro">Zadej délku a posuň čárku na pravítku. Kolik vyjde v jiné jednotce?</p></header>
<div class="examples" aria-label="Příklady na vyzkoušení"><span>Vyzkoušej:</span>
<button type="button" class="example" data-value="324" data-unit="5">324 cm</button>
<button type="button" class="example" data-value="1,5" data-unit="3">1,5 m</button>
<button type="button" class="example" data-value="2,75" data-unit="0">2,75 km</button>
<button type="button" class="example" data-value="5000" data-unit="6">5 000 mm</button>
</div>
<article class="panel">
<div class="fields"><label>Délka<input id="length" inputmode="decimal" value="324" maxlength="16" autocomplete="off" aria-describedby="error" aria-invalid="false"></label>
<label>Jednotka<select id="source"></select></label></div>
<p class="error" id="error" role="status" hidden>Zadej nezáporné číslo, třeba 324 nebo 3,24.</p>
<section class="board" aria-label="Výsledek převodu">
<p id="equation" class="equation" aria-live="polite"></p>
<div class="scroll" aria-hidden="true"><div id="tape"></div></div>
<p id="hint" class="hint"></p></section>
<footer class="controls"><label for="target">Převeď na</label><div class="scale">
<input type="range" id="target" min="0" max="6" step="1" value="5">
<div class="ticks" id="ticks"></div></div></footer>
</article>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><strong>Každý krok znamená desetkrát.</strong><br>Na menší jednotku násobíme 10 a čárku posouváme doprava. Na větší jednotku dělíme 10 a čárku posouváme doleva.<br>Například <strong>1,5 m = 150 cm</strong>: z metrů na centimetry jsou to dva kroky, tedy × 100.</p></aside>
<noscript>Pro ovládání posuvníku zapni JavaScript.</noscript>
<?php require __DIR__ . '/../_includes/footer.php'; ?>
</main>
<script>
'use strict';
const units = ['km','hm','dam','m','dm','cm','mm'];
const names = ['kilometry','hektometry','dekametry','metry','decimetry','centimetry','milimetry'];
const byId = id => document.getElementById(id);
const amount = byId('length'), source = byId('source'), target = byId('target');
const tape = byId('tape');
units.forEach((unit, i) => {
  source.add(new Option(unit, i));
  const slot = document.createElement('span');
  slot.className = 'tick';
  const button = document.createElement('button');
  button.textContent = unit;
  button.title = names[i];
  button.onclick = () => { target.value = i; render(); };
  slot.append(button);
  byId('ticks').append(slot);
});
source.value = 5;

function format(digits, point) {
  const whole = digits.slice(0, point).replace(/^0+(?=\d)/, '');
  const fraction = digits.slice(point).replace(/0+$/, '');
  return whole + (fraction ? ',' + fraction : '');
}

let previousTape = '';
function render() {
  const from = Number(source.value), to = Number(target.value);
  target.setAttribute('aria-valuetext', names[to]);
  document.querySelectorAll('.tick button').forEach((b,i) => b.setAttribute('aria-pressed', i === to));
  const raw = amount.value.trim().replace('.', ',');
  const valid = /^(?:\d+(?:,\d*)?|,\d+)$/.test(raw);
  amount.setAttribute('aria-invalid', !valid);
  byId('error').hidden = valid;
  document.querySelector('.board').hidden = !valid;
  if (!valid) return;

  const [whole, fraction = ''] = raw.split(',');
  const integer = (whole || '0').replace(/^0+(?=\d)/, '');
  // Reserve enough positions on both ends for the entire slider travel.
  const left = Math.max(0, from + 1 - integer.length);
  const right = Math.max(0, 6 - from - fraction.length);
  const digits = '0'.repeat(left) + integer + fraction + '0'.repeat(right);
  const start = left + integer.length;
  const shift = to - from;
  const point = start + shift;
  const key = [digits,left,right].join('/');
  if (key !== previousTape) {
    tape.replaceChildren();
    Array.from(digits).forEach((n,i) => {
      const cell = document.createElement('span');
      cell.className = i < left || i >= digits.length - right ? 'digit pad' : 'digit';
      cell.textContent = n;
      tape.append(cell);
    });
    const mark = document.createElement('span');
    mark.id = 'comma';
    mark.textContent = ',';
    tape.append(mark);
    previousTape = key;
  }
  byId('comma').style.transform = 'translateX(calc(' + (.14 + .97 * point) + 'em - 50%))';
  byId('equation').textContent = format(digits,start) + ' ' + units[from] + ' = ' + format(digits,point) + ' ' + units[to];
  const count = Math.abs(shift);
  const places = count === 1 ? 'místo' : count < 5 ? 'místa' : 'míst';
  byId('hint').textContent = shift === 0 ? 'Čárka je na začátku převodu. Zkus posuvník.' :
    'Od výchozí polohy o ' + count + ' ' + places + (shift > 0 ? ' doprava' : ' doleva') +
    ' (' + (shift > 0 ? '× ' : '÷ ') + (10 ** count).toLocaleString('cs-CZ') + ').';
}
amount.oninput = render;
source.onchange = () => { target.value = source.value; render(); };
target.oninput = render;
document.querySelectorAll('.example').forEach(button => button.addEventListener('click', () => {
  amount.value = button.dataset.value;
  source.value = button.dataset.unit;
  target.value = source.value === '0' ? '3' : source.value === '3' ? '5' : '3';
  render();
}));
render();
</script></body></html>
