<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Převody délek pro 5. třídu. Posouvej desetinnou čárku a převáděj od milimetrů po kilometry.">
<title>Převody délek</title>
<style>
*{box-sizing:border-box}
body{margin:0;min-height:100vh;background:#f7f4e9;background-image:linear-gradient(#41563809 1px,transparent 1px),linear-gradient(90deg,#41563809 1px,transparent 1px);background-size:24px 24px;color:#203b32;font:17px/1.5 "Atkinson Hyperlegible Next",system-ui,sans-serif}
main{width:min(920px,calc(100% - 36px));margin:26px auto 36px}
.top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:34px;font-size:14px}
.back{color:#41634e;text-underline-offset:4px}
.tag{font-size:12px;letter-spacing:.04em;padding:4px 11px;background:#e7eddb;border:1px solid #bdc7af;border-radius:30px;white-space:nowrap}
.examples{display:flex;flex-wrap:wrap;align-items:center;gap:7px;margin-bottom:21px}
.examples span{font-size:13px;color:#607164;margin-right:3px}
button.example{font-size:14px;border:1px solid #c4cdb9;border-radius:30px;background:#fffefa;padding:5px 12px}
.remember{display:flex;gap:13px;align-items:start;padding:18px 21px;margin:23px 0 0;background:#f5edcc;border:1px solid #dfd19d;border-radius:12px;font-size:15px}
.remember strong{color:#57451e}.remember p{margin:0}.remember .symbol{font:700 25px Georgia,serif;color:#8a6929}
@media(max-width:500px){.top{margin-bottom:25px}.tag{font-size:11px;padding:4px 8px}.top{font-size:13px}.remember{padding:16px}}
@media(max-width:370px){.tag{font-size:10px}.top{gap:7px;font-size:12px}main{width:calc(100% - 24px)}}
h1{margin:0;font:700 clamp(40px,7vw,62px)/1.08 Georgia,serif;letter-spacing:-.045em}
header p{margin:12px 0 22px;color:#607164;max-width:680px}
article{border:1px solid #b8c1ac;border-radius:18px;background:#fffefa;overflow:hidden;box-shadow:0 6px 0 #213e3010}
.fields,footer{padding:clamp(16px,4vw,32px)}
.fields{display:flex;align-items:end;gap:12px}
label{display:block;font-weight:650}
.fields label:first-child{flex:1;min-width:0}
input,select{font:inherit;color:inherit}
.fields input,select{display:block;margin-top:5px;border:1px solid #a5afa1;border-radius:8px;background:white;padding:9px 12px;font-size:22px;width:100%}
:focus-visible{outline:3px solid #2c7aac;outline-offset:3px}
.board{background:#214b3c;color:#fff9e5;padding:24px clamp(16px,4vw,32px)}
.board p{margin:0}
#equation{font:700 clamp(28px,6vw,44px)/1.3 Georgia,serif;overflow-wrap:anywhere}
.scroll{overflow-x:auto;margin:16px 0}
#tape{display:flex;position:relative;width:max-content;margin:auto;padding:0 .14em .28em;font:650 clamp(22px,5vw,42px)/1.6 monospace}
.digit{width:.97em;text-align:center;border-bottom:2px solid #96b4a3}
.pad{color:#adc4b7}
#comma{position:absolute;bottom:.08em;left:0;color:#ffcf63;line-height:1;font-size:1em;transition:transform .22s ease;font-weight:bold}
@media(prefers-reduced-motion:reduce){#comma{transition:none}}
#hint{color:#f7df9e;min-height:1.5em}
footer label{margin-bottom:8px}
.scale{padding:0 1em}
#target{display:block;width:100%;margin:0;height:32px;accent-color:#25654b;cursor:pointer}
.ticks{display:flex;justify-content:space-between;margin:0 9px}
.tick{position:relative;width:0;display:flex;justify-content:center}
button{border:0;border-radius:6px;background:transparent;font-family:inherit;font-weight:600;font-size:15px;line-height:1.5;color:#385748;padding:4px;cursor:pointer}
button[aria-pressed=true]{background:#d9ebd9;color:#173b2d;font-weight:bold}
[hidden]{display:none!important}
#error{margin:0;padding:0 20px 15px;color:#8c281e}
</style>
</head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Matematika</span></nav>
<header><h1>Převody délek</h1><p>Zadej délku a posuň čárku na pravítku. Kolik vyjde v jiné jednotce?</p></header>
<div class="examples" aria-label="Příklady na vyzkoušení"><span>Vyzkoušej:</span>
<button type="button" class="example" data-value="324" data-unit="5">324 cm</button>
<button type="button" class="example" data-value="1,5" data-unit="3">1,5 m</button>
<button type="button" class="example" data-value="2,75" data-unit="0">2,75 km</button>
<button type="button" class="example" data-value="5000" data-unit="6">5 000 mm</button>
</div>
<article>
<div class="fields"><label>Délka<input id="length" inputmode="decimal" value="324" maxlength="16" autocomplete="off" aria-describedby="error" aria-invalid="false"></label>
<label>Jednotka<select id="source"></select></label></div>
<p id="error" role="status" hidden>Zadej nezáporné číslo, třeba 324 nebo 3,24.</p>
<section class="board" aria-label="Výsledek převodu">
<p id="equation" aria-live="polite"></p>
<div class="scroll" aria-hidden="true"><div id="tape"></div></div>
<p id="hint"></p></section>
<footer><label for="target">Převeď na</label><div class="scale">
<input type="range" id="target" min="0" max="6" step="1" value="5">
<div class="ticks" id="ticks"></div></div></footer>
</article>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><strong>Každý krok znamená desetkrát.</strong><br>Na menší jednotku násobíme 10 a čárku posouváme doprava. Na větší jednotku dělíme 10 a čárku posouváme doleva.<br>Například <strong>1,5 m = 150 cm</strong>: z metrů na centimetry jsou to dva kroky, tedy × 100.</p></aside>
<noscript>Pro ovládání posuvníku zapni JavaScript.</noscript></main>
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
