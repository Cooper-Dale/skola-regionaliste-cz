'use strict';
(() => {
const config = JSON.parse(document.getElementById('converter-config').textContent);
const byId = id => document.getElementById(id);
const amount = byId('length'), source = byId('source'), target = byId('target');
const otherTo = byId('other-to'), tape = byId('tape');
const metric = config.units.map(([symbol, name, exponent]) => ({symbol, name, exponent,
  factor: exponent >= 0 ? '1' + '0'.repeat(exponent) : '0.' + '0'.repeat(-exponent - 1) + '1'}));
const all = [...metric, ...config.extra.map(([symbol, name, factor]) => ({symbol, name, factor}))];
let otherMode = false, previousTape = '';
function options(select, units, selected) {
  select.replaceChildren();
  units.forEach(unit => select.add(new Option(unit.symbol + (otherMode ? ' · ' + unit.name : ''), unit.symbol)));
  select.value = units.some(unit => unit.symbol === selected) ? selected : metric.find(unit => unit.exponent === 0).symbol;
}
function decimal(raw) {
  const [whole, fraction = ''] = raw.replace(',', '.').split('.');
  return [BigInt((whole || '0') + fraction), 10n ** BigInt(fraction.length)];
}
function display(digits, point) {
  const whole = digits.slice(0, point).replace(/^0+(?=\d)/, '') || '0';
  const fraction = digits.slice(point).replace(/0+$/, '');
  return whole + (fraction ? ',' + fraction : '');
}
// Integer fractions keep decimal inputs and defined unit factors exact.
function convert(raw, from, to) {
  const [a,b] = decimal(raw), [c,d] = decimal(from.factor), [e,f] = decimal(to.factor);
  const numerator = a*c*f, denominator = b*d*e;
  let whole = numerator / denominator, remainder = numerator % denominator, fraction = '';
  while (remainder && fraction.length < 12) {
    remainder *= 10n;
    fraction += String(remainder / denominator);
    remainder %= denominator;
  }
  const rounded = remainder !== 0n;
  if (rounded && remainder * 2n >= denominator) {
    const scaled = BigInt(String(whole) + fraction) + 1n;
    const digits = scaled.toString().padStart(fraction.length + 1, '0');
    whole = BigInt(digits.slice(0, -fraction.length));
    fraction = digits.slice(-fraction.length);
  }
  fraction = fraction.replace(/0+$/, '');
  return {text:String(whole) + (fraction ? ',' + fraction : ''), rounded};
}
function render() {
  const from = (otherMode ? all : metric).find(unit => unit.symbol === source.value);
  const to = otherMode ? all.find(unit => unit.symbol === otherTo.value) : metric[Number(target.value)];
  target.setAttribute('aria-valuetext', to.name);
  document.querySelectorAll('.tick button').forEach((button,i) => button.setAttribute('aria-pressed', String(i === Number(target.value))));
  const raw = amount.value.trim().replace('.', ',');
  const valid = /^(?:\d+(?:,\d*)?|,\d+)$/.test(raw);
  amount.setAttribute('aria-invalid', String(!valid));
  byId('error').hidden = valid;
  document.querySelector('.board').hidden = !valid;
  if (!valid) { byId('equation').textContent = ''; byId('hint').textContent = ''; return; }
  if (otherMode) {
    const result = convert(raw, from, to);
    const normalized = raw.replace(/^,/, '0,').replace(/,$/, '');
    byId('equation').textContent = normalized + ' ' + from.symbol + (result.rounded ? ' ≈ ' : ' = ') + result.text + ' ' + to.symbol;
    byId('hint').textContent = (result.rounded ? 'Zaokrouhleno na 12 desetinných míst. ' : '') +
      (from.symbol === to.symbol ? 'Stejná jednotka, stejná hodnota.' : '1 ' + from.symbol + ' = ' + from.factor.replace('.', ',') + ' ' + config.units.find(unit => unit[2] === 0)[0] +
      '; 1 ' + to.symbol + ' = ' + to.factor.replace('.', ',') + ' ' + config.units.find(unit => unit[2] === 0)[0] + '. Nejdřív násobíme prvním poměrem, pak dělíme druhým.');
    return;
  }
  const [whole, fraction = ''] = raw.split(',');
  const integer = (whole || '0').replace(/^0+(?=\d)/, '');
  const left = Math.max(0, metric[0].exponent - from.exponent + 1 - integer.length);
  const right = Math.max(0, from.exponent - metric[metric.length-1].exponent - fraction.length);
  const digits = '0'.repeat(left) + integer + fraction + '0'.repeat(right);
  const start = left + integer.length, shift = from.exponent - to.exponent, point = start + shift;
  const key = [digits,left,right].join('/');
  if (key !== previousTape) {
    tape.replaceChildren();
    Array.from(digits).forEach((n,i) => {
      const cell = document.createElement('span');
      cell.className = i < left || i >= digits.length-right ? 'digit pad' : 'digit';
      cell.textContent = n;
      tape.append(cell);
    });
    const mark = document.createElement('span');
    mark.id = 'comma'; mark.textContent = ','; tape.append(mark);
    previousTape = key;
  }
  // Light up the padding zeros used in the result, including the zero before
  // the comma for values below one. Keep unused positions dimmed.
  const firstNonzero = digits.search(/[1-9]/);
  const lastNonzero = digits.search(/[1-9]0*$/);
  const resultStart = firstNonzero < 0 ? point - 1 : Math.min(firstNonzero, point - 1);
  const resultEnd = Math.max(point, lastNonzero + 1);
  Array.from(tape.children).forEach((cell,i) => {
    if (cell.id === 'comma') return;
    const padding = i < left || i >= digits.length - right;
    cell.className = padding && (i < resultStart || i >= resultEnd) ? 'digit pad' : 'digit';
  });
  byId('comma').style.transform = 'translateX(calc(' + (.14 + .97 * point) + 'em - 50%))';
  byId('equation').textContent = display(digits,start) + ' ' + from.symbol + ' = ' + display(digits,point) + ' ' + to.symbol;
  const count = Math.abs(shift), places = count === 1 ? 'místo' : count < 5 ? 'místa' : 'míst';
  byId('hint').textContent = shift === 0 ? 'Čárka je na začátku převodu. Zkus posuvník.' :
    'Od výchozí polohy o ' + count + ' ' + places + (shift > 0 ? ' doprava' : ' doleva') +
    ' (' + (shift > 0 ? '× ' : '÷ ') + (10 ** count).toLocaleString('cs-CZ') + ').';
}
function examples() {
  byId('examples').replaceChildren();
  const label = document.createElement('span'); label.textContent = 'Vyzkoušej:'; byId('examples').append(label);
  (otherMode ? config.otherExamples : config.examples).forEach(([value,from,to]) => {
    const button = document.createElement('button'); button.type = 'button'; button.className = 'example';
    button.textContent = value + ' ' + from + (otherMode ? ' → ' + to : '');
    button.onclick = () => { amount.value = value; source.value = from; otherTo.value = to;
      target.value = metric.findIndex(unit => unit.symbol === to); render(); };
    byId('examples').append(button);
  });
}
metric.forEach((unit,i) => {
  const slot = document.createElement('span'); slot.className = 'tick';
  const button = document.createElement('button'); button.type = 'button'; button.textContent = unit.symbol; button.title = unit.name;
  button.onclick = () => { target.value = i; render(); }; slot.append(button); byId('ticks').append(slot);
});
target.max = metric.length - 1;
const initial = config.examples[0];
amount.value = initial[0]; options(source,metric,initial[1]);
options(otherTo,all,initial[2]); target.value = metric.findIndex(unit => unit.symbol === initial[2]);
byId('rule').textContent = config.rule;
byId('unit-mode').onclick = () => {
  const from = source.value, to = otherMode ? otherTo.value : metric[Number(target.value)].symbol;
  otherMode = !otherMode;
  options(source,otherMode ? all : metric,from);
  const safeTo = metric.some(unit => unit.symbol === to) ? to : metric.find(unit => unit.exponent === 0).symbol;
  options(otherTo,all,to);
  if (!otherMode) target.value = metric.findIndex(unit => unit.symbol === safeTo);
  byId('unit-mode').setAttribute('aria-pressed', String(otherMode));
  byId('unit-mode').textContent = otherMode ? 'Zpět na metrické jednotky' : 'Další jednotky';
  byId('mode-note').textContent = otherMode ? 'Porovnej metrické i další jednotky.' : 'Teď procvičuješ metrické jednotky.';
  byId('other-target').hidden = !otherMode;
  byId('metric-controls').hidden = otherMode;
  document.querySelector('.scroll').hidden = otherMode;
  byId('conversion-source').hidden = !otherMode;
  byId('rule').textContent = otherMode ? 'U těchto jednotek nestačí posouvat čárku. Použij převodní poměr.' +
    (config.label === 'Objem' ? ' Pozor: americký kapalný galon (gal US) má 3,785411784 l, britský galon (gal UK) má 4,54609 l.' :
     config.label === 'Hmotnost' ? ' 1 lb = 16 oz = 453,59237 g; 1 st = 14 lb. Jde o běžné unce a libry, nikoli trojské jednotky pro drahé kovy.' : ' 1 in = 2,54 cm; 1 ft = 12 in; 1 yd = 3 ft; 1 mi = 1 609,344 m.') : config.rule;
  examples(); render();
};
amount.oninput = render;
source.onchange = () => { if (!otherMode) target.value = metric.findIndex(unit => unit.symbol === source.value); render(); };
target.oninput = render; otherTo.onchange = render;
examples(); render();
})();
