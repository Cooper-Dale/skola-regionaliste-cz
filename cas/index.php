<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Převody času pro školáky: dny, hodiny, minuty a sekundy s názorným rozkladem a postupem výpočtu.">
<title>Převody času</title>
<style>
*{box-sizing:border-box}
:root{--ink:#203b32;--muted:#607164;--green:#214b3c;--paper:#fffefa;--line:#c4cdb9;--gold:#ffcf63}
body{margin:0;min-height:100vh;color:var(--ink);background:#f7f4e9;background-image:linear-gradient(#41563809 1px,transparent 1px),linear-gradient(90deg,#41563809 1px,transparent 1px);background-size:24px 24px;font:17px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif}
main{width:min(920px,calc(100% - 36px));margin:26px auto 36px}
.top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:34px;font-size:14px}
.back{color:#41634e;text-underline-offset:4px}.tag{font-size:12px;letter-spacing:.04em;padding:4px 11px;background:#e7eddb;border:1px solid #bdc7af;border-radius:30px}
h1{font:700 clamp(40px,7vw,62px)/1.08 Georgia,serif;letter-spacing:-.045em;margin:0 0 12px}
.intro{max-width:680px;color:var(--muted);margin:0 0 22px}
.examples{display:flex;flex-wrap:wrap;align-items:center;gap:7px;margin-bottom:21px}
.examples span{font-size:13px;color:var(--muted);margin-right:3px}
button,input,select{font:inherit;color:inherit}
button{cursor:pointer}
.example{font-size:14px;border:1px solid var(--line);border-radius:30px;background:var(--paper);padding:5px 12px}
article{background:var(--paper);border:1px solid #b8c1ac;border-radius:18px;overflow:hidden;box-shadow:0 6px 0 #213e300c}
.fields{display:flex;gap:14px;align-items:end;padding:clamp(18px,4vw,29px)}
label{font-size:15px;font-weight:650;display:block}
.fields label:first-child{flex:1;min-width:0}
.fields input,.fields select{width:100%;display:block;font-size:24px;margin-top:6px;padding:10px 12px;border:1px solid #a5afa1;border-radius:9px;background:#fff}
.fields select{min-width:130px}
:focus-visible{outline:3px solid #2c7aac;outline-offset:3px}
#error{margin:-8px 25px 22px;font-size:15px;color:#932e24}
.board{background:var(--green);padding:25px clamp(18px,4vw,29px);color:#fff9e5}
.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:.14em;font-weight:700;margin:0 0 9px;color:#bfd4bc}
#equation{font:700 clamp(29px,6vw,45px)/1.25 Georgia,serif;letter-spacing:-.025em;overflow-wrap:anywhere;margin:0}
#conversion-hint{font-size:15px;color:#f8dda0;margin:11px 0 0;min-height:1.5em}
.slider{padding:22px clamp(18px,4vw,29px) 25px;border-bottom:1px solid var(--line)}
.slider label{margin-bottom:10px}
.range{padding:0 17px}
#target{width:100%;display:block;margin:0;accent-color:#2a654d;cursor:pointer;height:30px}
.ticks{display:flex;justify-content:space-between;margin:0 9px}
.tick{width:0;display:flex;justify-content:center}
.tick button{font-size:14px;white-space:nowrap;border:0;background:transparent;border-radius:6px;padding:5px 7px}
.tick button[aria-pressed=true]{background:#deebd5;font-weight:700}
.steps{padding:22px clamp(18px,4vw,29px) 24px}
.section-label{font-size:12px;letter-spacing:.09em;text-transform:uppercase;color:var(--muted);font-weight:700;margin:0 0 14px}
.path{display:flex;align-items:center;gap:7px}
.unit{flex:1;min-width:0;text-align:center;border:1px solid var(--line);border-radius:9px;padding:9px 3px;color:var(--muted);font-size:15px}
.unit strong{display:block;font-size:23px;color:var(--ink);font-weight:650}
.unit.from{border-color:#427259;background:#edf2e4}
.unit.to{border:2px solid #305c45;background:#e1ecd6;padding:8px 2px}
.operation{font-size:12px;text-align:center;color:#7f887a;white-space:nowrap;min-width:36px}
.operation.active{font-weight:800;color:#24573d}
#steps-detail{font-size:15px;margin:14px 0 0;color:var(--muted);overflow-wrap:anywhere}
.split{margin-top:24px;display:grid;grid-template-columns:1fr;gap:17px;padding:25px clamp(18px,4vw,29px);border:1px solid #b8c1ac;border-radius:18px;background:var(--paper)}
.split h2{font:700 29px/1.15 Georgia,serif;letter-spacing:-.025em;margin:0 0 12px}
#mixed{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.part{display:inline-flex;gap:7px;align-items:baseline;padding:8px 13px;border:1px solid #d2dac6;border-radius:9px;background:#f5f7ec;font-size:15px}
.part strong{font-size:26px;line-height:1.2;font-weight:650}
.part.zero{color:#7e8779;background:#fafbf6;border-color:#e4e7dc}
.split-note{font-size:13px;color:var(--muted);margin:12px 0 0}
.groups{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
.group h3{display:flex;justify-content:space-between;gap:7px;font-size:13px;margin:0 0 9px;font-weight:600}
.group h3 span{color:var(--muted);font-weight:400;white-space:nowrap}
.cells{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:3px}
.cells.minutes,.cells.seconds{grid-template-columns:repeat(10,minmax(0,1fr))}
.cell{height:12px;border:1px solid #d3dccb;border-radius:2px;background:linear-gradient(to right,var(--fill) var(--amount,0%),#f0f2e9 var(--amount,0%))}
.hours{--fill:#8fb476}.minutes{--fill:#8cb2c2}.seconds{--fill:#dab65d}
.remember{display:flex;gap:13px;align-items:start;padding:18px 21px;margin:21px 0 0;background:#f5edcc;border:1px solid #dfd19d;border-radius:12px;font-size:15px}
.remember strong{color:#57451e}.remember p{margin:0}.remember .symbol{font:700 25px Georgia,serif;color:#8a6929}
footer{font-size:12px;color:var(--muted);margin-top:20px}
[hidden]{display:none!important}
@media(max-width:620px){.top{margin-bottom:25px}.groups{grid-template-columns:1fr}.cells{gap:4px}.cell{height:13px}.group{display:grid;grid-template-columns:130px 1fr;gap:10px;align-items:start}.group h3{display:block;margin:0;line-height:1.5}.group h3 span{display:block;font-size:11px}.group .cells{margin-top:3px}.fields{gap:10px}.fields select{min-width:100px}.path{gap:3px}.operation{min-width:29px;font-size:11px}.unit{font-size:12px}.unit strong{font-size:20px}.remember{padding:16px}.tag{font-size:11px}}
@media(max-width:370px){main{width:calc(100% - 24px)}.fields{padding:16px}.fields input,.fields select{font-size:20px;padding:9px}.group{grid-template-columns:105px 1fr}.operation{min-width:24px}}
</style>
</head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">Matematika · Čas</span></nav>
<header><h1>Převody času</h1><p class="intro">Kolik minut má hodina a kolik hodin den? Zadej čas, posuň jezdec a podívej se, jak do sebe jednotky zapadají.</p></header>
<div class="examples" aria-label="Příklady na vyzkoušení"><span>Vyzkoušej:</span>
<button class="example" type="button" data-value="90" data-unit="2">90 min</button>
<button class="example" type="button" data-value="1,5" data-unit="1">1,5 h</button>
<button class="example" type="button" data-value="3665" data-unit="3">3 665 s</button>
<button class="example" type="button" data-value="2" data-unit="0">2 dny</button></div>
<article>
<div class="fields"><label>Doba trvání<input id="amount" inputmode="decimal" value="90" maxlength="20" autocomplete="off" aria-describedby="error" aria-invalid="false"></label>
<label>Jednotka<select id="source"><option value="0">dny (d)</option><option value="1">hodiny (h)</option><option value="2" selected>minuty (min)</option><option value="3">sekundy (s)</option></select></label></div>
<p id="error" role="status" hidden>Zadej nezáporné číslo, třeba 90 nebo 1,5. Nejvýše 9 číslic před čárkou a 6 za ní.</p>
<div id="result">
<section class="board" aria-label="Výsledek převodu"><p class="eyebrow">Stejný čas, jiná jednotka</p><p id="equation" aria-live="polite"></p><p id="conversion-hint"></p></section>
<div class="slider"><label for="target">Chci převést na</label><div class="range"><input type="range" id="target" min="0" max="3" step="1" value="1"><div class="ticks">
<span class="tick"><button type="button" data-target="0" aria-pressed="false">dny</button></span>
<span class="tick"><button type="button" data-target="1" aria-pressed="true">hodiny</button></span>
<span class="tick"><button type="button" data-target="2" aria-pressed="false">minuty</button></span>
<span class="tick"><button type="button" data-target="3" aria-pressed="false">sekundy</button></span>
</div></div></div>
<section class="steps" aria-label="Postup převodu"><p class="section-label">Cesta mezi jednotkami</p>
<div class="path"><div class="unit" id="unit-0"><strong>d</strong>den</div><span class="operation" id="op-0">× 24 →</span><div class="unit" id="unit-1"><strong>h</strong>hodina</div><span class="operation" id="op-1">× 60 →</span><div class="unit" id="unit-2"><strong>min</strong>minuta</div><span class="operation" id="op-2">× 60 →</span><div class="unit" id="unit-3"><strong>s</strong>sekunda</div></div>
<p id="steps-detail"></p></section>
</div></article>
<section class="split" id="split" aria-label="Rozklad času">
<div><h2>A kolik je to dohromady?</h2><div id="mixed" aria-live="polite" aria-atomic="true"></div><p class="split-note">Celé dny a zbytek v hodinách, minutách a sekundách. Každý dílek dole je jedna jednotka.</p></div>
<div class="groups" aria-hidden="true"><div class="group"><h3>Hodiny <span id="hours-count"></span></h3><div class="cells hours" id="hours-cells"></div></div><div class="group"><h3>Minuty <span id="minutes-count"></span></h3><div class="cells minutes" id="minutes-cells"></div></div><div class="group"><h3>Sekundy <span id="seconds-count"></span></h3><div class="cells seconds" id="seconds-cells"></div></div></div>
</section>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><strong>Tady se čárka jen tak neposouvá.</strong><br>1 den = 24 hodin. 1 hodina = 60 minut. 1 minuta = 60 sekund.<br>Proto <strong>1,5 h = 1 h 30 min</strong>, protože půl hodiny je 30 minut.</p></aside>
<noscript><p>Pro převádění času zapni JavaScript.</p></noscript>
<footer>Převádíme dobu trvání; den tu má vždy 24 hodin. Znak ≈ znamená výsledek zaokrouhlený na nejvýše 6 desetinných míst.</footer>
</main>
<script>
'use strict';
(() => {
    const units = [
        {symbol: 'd', name: 'dny', seconds: 86400n},
        {symbol: 'h', name: 'hodiny', seconds: 3600n},
        {symbol: 'min', name: 'minuty', seconds: 60n},
        {symbol: 's', name: 'sekundy', seconds: 1n}
    ];
    const factors = [24, 60, 60];
    const byId = id => document.getElementById(id);
    const amount = byId('amount'), source = byId('source'), target = byId('target');
    const groupDigits = digits => digits.replace(/\B(?=(\d{3})+(?!\d))/g, '\u00a0');

    // Desetinné číslo uchováváme jako zlomek, aby se nehromadily chyby zaokrouhlení.
    function parseAmount(value) {
        const clean = value.trim().replace(/\s/g, '').replace('.', ',');
        if (!/^(?:\d{1,9}(?:,\d{0,6})?|,\d{1,6})$/.test(clean)) return null;
        const [whole, fraction = ''] = clean.split(',');
        return {n: BigInt((whole || '0') + fraction), d: 10n ** BigInt(fraction.length)};
    }

    function decimal(n, d) {
        const scale = 1000000n;
        const exact = n * scale % d === 0n;
        const rounded = (n * scale + d / 2n) / d;
        const whole = (rounded / scale).toString();
        const fraction = (rounded % scale).toString().padStart(6, '0').replace(/0+$/, '');
        return {text: groupDigits(whole) + (fraction ? ',' + fraction : ''), exact};
    }

    const cellGroups = [
        {id: 'hours', total: 24}, {id: 'minutes', total: 60}, {id: 'seconds', total: 60}
    ];
    cellGroups.forEach(group => {
        const parent = byId(group.id + '-cells');
        for (let i = 0; i < group.total; i++) {
            const cell = document.createElement('span');
            cell.className = 'cell';
            parent.append(cell);
        }
    });

    function paint(id, n, d, total) {
        const count = decimal(n, d);
        byId(id + '-count').textContent = count.text + ' z ' + total;
        Array.from(byId(id + '-cells').children).forEach((cell, i) => {
            const left = n - BigInt(i) * d;
            const fill = left <= 0n ? 0 : left >= d ? 100 : Number(left * 10000n / d) / 100;
            cell.style.setProperty('--amount', fill + '%');
        });
    }

    function render() {
        const value = parseAmount(amount.value);
        const valid = value !== null;
        amount.setAttribute('aria-invalid', String(!valid));
        byId('error').hidden = valid;
        byId('result').hidden = !valid;
        byId('split').hidden = !valid;
        if (!valid) return;
        const from = Number(source.value), to = Number(target.value);
        const original = decimal(value.n, value.d).text;
        const result = decimal(value.n * units[from].seconds, value.d * units[to].seconds);
        const relation = result.exact ? ' = ' : ' ≈ ';
        byId('equation').textContent = original + ' ' + units[from].symbol + relation + result.text + ' ' + units[to].symbol;
        target.setAttribute('aria-valuetext', units[to].name);
        document.querySelectorAll('[data-target]').forEach(button => button.setAttribute('aria-pressed', String(Number(button.dataset.target) === to)));
        units.forEach((_, index) => {
            byId('unit-' + index).classList.toggle('from', index === from);
            byId('unit-' + index).classList.toggle('to', index === to);
        });
        factors.forEach((factor, i) => {
            const active = i >= Math.min(from, to) && i < Math.max(from, to);
            const operation = byId('op-' + i);
            operation.classList.toggle('active', active);
            operation.textContent = active && to < from ? '← ÷ ' + factor : '× ' + factor + ' →';
        });
        let explanation = original + ' ' + units[from].symbol;
        const steps = [];
        const direction = to > from ? 1 : -1;
        for (let i = from; i !== to; i += direction) {
            const factor = factors[direction === 1 ? i : i - 1];
            steps.push((direction === 1 ? ' × ' : ' ÷ ') + factor);
        }
        explanation += steps.join('') + relation + result.text + ' ' + units[to].symbol;
        byId('steps-detail').textContent = from === to ? 'Jednotka zůstává stejná, číslo se nemění.' : explanation;
        byId('conversion-hint').textContent = from === to
            ? 'Posuň jezdec a vyber jinou jednotku.'
            : (to > from ? 'Na menší jednotky násobíme.' : 'Na větší jednotky dělíme.') + (result.exact ? '' : ' Výsledek je zaokrouhlený.');

        let rest = value.n * units[from].seconds;
        const parts = [];
        for (let i = 0; i < 3; i++) {
            const size = value.d * units[i].seconds;
            parts.push(rest / size);
            rest %= size;
        }
        // Zadaných nejvýše 6 desetinných míst dává přesné zlomky sekundy.
        const sec = decimal(rest, value.d);
        const values = [groupDigits(parts[0].toString()), parts[1].toString(), parts[2].toString(), sec.text];
        const isZero = [parts[0] === 0n, parts[1] === 0n, parts[2] === 0n, rest === 0n];
        const mixed = byId('mixed');
        mixed.replaceChildren();
        values.forEach((text, i) => {
            const part = document.createElement('span');
            part.className = 'part' + (isZero[i] ? ' zero' : '');
            const number = document.createElement('strong');
            number.textContent = text;
            const unit = document.createElement('span');
            unit.textContent = units[i].symbol;
            part.append(number, unit);
            mixed.append(part);
        });
        paint('hours', parts[1], 1n, 24);
        paint('minutes', parts[2], 1n, 60);
        paint('seconds', rest, value.d, 60);
    }

    amount.addEventListener('input', render);
    source.addEventListener('change', render);
    target.addEventListener('input', render);
    document.querySelectorAll('[data-target]').forEach(button => button.addEventListener('click', () => {
        target.value = button.dataset.target;
        render();
    }));
    document.querySelectorAll('[data-value]').forEach(button => button.addEventListener('click', () => {
        amount.value = button.dataset.value;
        source.value = button.dataset.unit;
        // U hodin ukážeme minuty: 1,5 h = 90 min. U sekund jdeme opačným směrem.
        target.value = source.value === '3' ? '2' : source.value === '2' ? '1' : source.value === '1' ? '2' : '1';
        render();
    }));
    render();
})();
</script>
</body>
</html>
