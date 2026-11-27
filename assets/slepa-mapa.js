'use strict';
(() => {
function shuffled(values, random = Math.random) {
  const copy = [...values];
  for (let i = copy.length - 1; i > 0; i--) {
    const j = Math.floor(random() * (i + 1));
    [copy[i], copy[j]] = [copy[j], copy[i]];
  }
  return copy;
}
class MapQuiz {
  constructor(items, random = Math.random) {
    this.items = items; this.random = random; this.mode = 'study'; this.selected = null;
    this.queue = []; this.answers = []; this.position = 0; this.answered = false; this.assisted = false;
  }
  get current() { return this.items.find(item => item.id === this.queue[this.position]); }
  get finished() { return this.mode !== 'study' && this.position >= this.queue.length; }
  get mistakes() { return this.answers.filter(answer => !answer.correct || answer.assisted).map(answer => answer.id); }
  get score() { return this.answers.filter(answer => answer.correct && !answer.assisted).length; }
  start(mode, ids = this.items.map(item => item.id), availableIds = ids) {
    const selected = new Set(ids), available = new Set(availableIds);
    this.pool = this.items.filter(item => available.has(item.id));
    const questions = this.pool.filter(item => selected.has(item.id));
    if (!questions.length) throw new RangeError('Vyber alespoň jedno místo.');
    this.mode = mode; this.queue = shuffled(questions.map(item => item.id), this.random);
    this.position = 0; this.answers = []; this.selected = null;
    this.prepare();
  }
  prepare() {
    this.answered = false; this.assisted = false; this.chosen = null;
    if (!this.current) { this.choices = []; return; }
    this.choices = shuffled([this.current.id, ...shuffled(this.pool.filter(item => item.id !== this.current.id).map(item => item.id), this.random).slice(0, 3)], this.random);
  }
  hint() {
    if (this.mode === 'study' || this.answered || this.finished) return false;
    this.assisted = true; return true;
  }
  answer(id) {
    if (this.mode === 'study' || this.answered || this.finished) return false;
    if (id !== null && !this.pool.some(item => item.id === id)) return false;
    this.answered = true; this.chosen = id;
    this.answers.push({id:this.current.id, selected:id, correct:id === this.current.id, assisted:this.assisted});
    return true;
  }
  next() {
    if (!this.answered || this.finished) return false;
    this.position++; this.prepare(); return true;
  }
}
if (typeof module !== 'undefined' && module.exports) { module.exports = {MapQuiz, shuffled}; return; }
const byId = id => document.getElementById(id);
const config = JSON.parse(byId('map-config').textContent);
const quiz = new MapQuiz(config.items);
const itemById = new Map(config.items.map(item => [item.id, item]));
const svgNS = 'http://www.w3.org/2000/svg';
const features = new Map(), studyButtons = new Map();
const markerPositions = new Map();
const selectionKey = 'skola:mapa-mesta:vyber:v1';
let activeItems = config.items;
if (config.selectable) {
  let ids = config.items.filter(item => item.regional).map(item => item.id);
  try {
    const stored = JSON.parse(localStorage.getItem(selectionKey));
    if (Array.isArray(stored) && config.items.some(item => stored.includes(item.id))) ids = stored;
  } catch { /* A blocked browser store must not prevent practice. */ }
  activeItems = config.items.filter(item => ids.includes(item.id));
}
let numbers = new Map(config.items.map((item,index) => [item.id,index + 1]));
let showLabels = false, zoom = 1;
function resetNumbers() {
  const values = activeItems.map((_,index) => index + 1);
  const order = quiz.mode === 'study' ? values : shuffled(values);
  numbers = new Map(activeItems.map((item,index) => [item.id,order[index]]));
  layoutMarkers();
}
function layoutMarkers() {
  markerPositions.clear();
  const occupied = [];
  activeItems.forEach(item => {
    let point = item.anchor;
    if (item.kind === 'city') {
      const candidates = [item.anchor];
      for (const radius of [16,28,40,54,70]) for (let step=0;step<12;step++) {
        const angle = step*Math.PI/6;
        candidates.push([item.anchor[0]+Math.cos(angle)*radius,item.anchor[1]+Math.sin(angle)*radius]);
      }
      point = candidates.find(([x,y]) => x>20 && x<900 && y>25 && y<550 && occupied.every(p => Math.hypot(p[0]-x,p[1]-y)>=39)) || item.anchor;
    }
    markerPositions.set(item.id,point); occupied.push(point);
  });
}
function labelPositions(items) {
  const placed = [[85,85,185,114],[655,75,740,103],[410,530,515,560],[765,465,865,495],[850,15,885,77]], positions = new Map();
  items.forEach(item => {
    const anchor = markerPositions.get(item.id), width = Math.min(320,item.name.length*10.5);
    const candidates = [item.labelAnchor || [anchor[0],anchor[1]-30]];
    for (const dy of [-40,42,-70,74,-100,106,-135,140]) for (const dx of [0,-70,70,-140,140]) candidates.push([anchor[0]+dx,anchor[1]+dy]);
    const fits = ([x,y]) => {
      if (x-width/2<8 || x+width/2>912 || y<25 || y>563) return false;
      const box = [x-width/2,y-20,x+width/2,y+6];
      if (placed.some(p => box[0]<p[2]+8 && box[2]>p[0]-8 && box[1]<p[3]+5 && box[3]>p[1]-5)) return false;
      return [...markerPositions.values()].every(([mx,my]) => mx<box[0]-18 || mx>box[2]+18 || my<box[1]-18 || my>box[3]+18);
    };
    candidates.sort((a,b) => Math.hypot(a[0]-anchor[0],a[1]-anchor[1])-Math.hypot(b[0]-anchor[0],b[1]-anchor[1]));
    let point = candidates.find(fits);
    if (!point) {
      const fallback = [];
      for (let y=27;y<564;y+=28) for (let x=width/2+10;x<910-width/2;x+=30) fallback.push([x,y]);
      fallback.sort((a,b) => Math.hypot(a[0]-anchor[0],a[1]-anchor[1])-Math.hypot(b[0]-anchor[0],b[1]-anchor[1]));
      point = fallback.find(fits) || candidates[0];
    }
    placed.push([point[0]-width/2,point[1]-20,point[0]+width/2,point[1]+6]); positions.set(item.id,point);
  });
  return positions;
}
function svg(tag, attributes = {}) {
  const element = document.createElementNS(svgNS, tag);
  Object.entries(attributes).forEach(([key,value]) => element.setAttribute(key, String(value)));
  return element;
}
function renderDetails(container,item) {
  container.replaceChildren();
  if (!item.details?.length) return;
  const list = document.createElement('dl'); list.className = 'place-details';
  item.details.forEach(([label,value]) => {
    const term = document.createElement('dt'), description = document.createElement('dd');
    term.textContent = label; description.textContent = value; list.append(term,description);
  });
  container.append(list);
  if (item.detailNote) {
    const note = document.createElement('p'); note.className = 'detail-note'; note.textContent = item.detailNote; container.append(note);
  }
  if (item.sources?.length) {
    const sources = document.createElement('p'); sources.className = 'detail-sources'; sources.append('Údaje: ');
    item.sources.forEach((source,index) => {
      if (index) sources.append(' · ');
      const link = document.createElement('a'); link.href = source.url; link.textContent = source.title; sources.append(link);
    });
    container.append(sources);
  }
}
function selectItem(id) {
  if (!numbers.has(id)) return;
  if (quiz.mode === 'study') {
    quiz.selected = id;
    byId('place-name').textContent = itemById.get(id).name;
    byId('place-fact').textContent = itemById.get(id).fact;
    renderDetails(byId('place-details'),itemById.get(id));
    updateMap();
  } else if (quiz.mode === 'find') submitAnswer(id);
}
config.items.forEach((item,index) => {
  const group = svg('g', {class:'map-feature', 'data-id':item.id, 'data-kind':item.kind, role:'button', tabindex:'0'});
  if (item.path) {
    group.append(svg('path', {d:item.path, class:'feature-shape', 'clip-path':'url(#country-clip)'}));
    // Adjacent regions already have clickable interiors; a wide hit stroke would cover their neighbours.
    if (item.kind !== 'region') group.append(svg('path', {d:item.path, class:'feature-hit', 'clip-path':'url(#country-clip)', 'aria-hidden':'true'}));
  }
  const [x,y] = item.anchor;
  if (item.kind === 'city') {
    group.append(svg('path',{class:'city-marker-leader','aria-hidden':'true'}));
    group.append(svg('circle',{cx:x,cy:y,r:3,class:'city-location-dot','aria-hidden':'true'}));
  }
  group.append(svg('circle', {cx:x, cy:y, r:17, class:'feature-marker'}));
  const number = svg('text', {x,y,class:'feature-number','aria-hidden':'true'});
  number.textContent = index + 1; group.append(number);
  group.addEventListener('click', () => selectItem(item.id));
  group.addEventListener('keydown', event => {
    if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); selectItem(item.id); }
  });
  byId('map-features').append(group); features.set(item.id, group);
  const button = document.createElement('button'); button.type = 'button'; button.className = 'map-button';
  button.textContent = (index + 1) + '. ' + item.name;
  button.addEventListener('click', () => selectItem(item.id));
  studyButtons.set(item.id,button); byId('map-study-list').append(button);
});
function updateMap() {
  byId('map-label-layer').replaceChildren();
  byId('map-window').classList.toggle('naming', quiz.mode === 'name');
  const visibleLabels = activeItems.filter(item => quiz.mode === 'study' ? showLabels || quiz.selected === item.id : quiz.answered && (quiz.current?.id === item.id || quiz.chosen === item.id));
  const labels = labelPositions(visibleLabels);
  config.items.forEach((item,index) => {
    const group = features.get(item.id);
    const active = numbers.has(item.id);
    group.style.display = active ? '' : 'none';
    studyButtons.get(item.id).hidden = !active;
    if (!active) { group.setAttribute('tabindex','-1'); return; }
    const number = numbers.get(item.id);
    const [mx,my] = markerPositions.get(item.id);
    const marker = group.querySelector('.feature-marker'), numberLabel = group.querySelector('.feature-number');
    marker.setAttribute('cx',mx); marker.setAttribute('cy',my); numberLabel.setAttribute('x',mx); numberLabel.setAttribute('y',my);
    if (item.kind === 'city') group.querySelector('.city-marker-leader').setAttribute('d','M'+item.anchor.join(',')+'L'+mx+','+my);
    group.querySelector('.feature-number').textContent = number;
    const selected = quiz.mode === 'study' ? quiz.selected === item.id : quiz.mode === 'name' && quiz.current?.id === item.id;
    const correct = quiz.answered && quiz.current?.id === item.id;
    const wrong = quiz.answered && quiz.chosen === item.id && !correct;
    group.classList.toggle('is-selected', selected);
    group.classList.toggle('is-correct', correct);
    group.classList.toggle('is-wrong', wrong);
    const interactive = quiz.mode === 'study' || (quiz.mode === 'find' && !quiz.answered && !quiz.finished);
    group.setAttribute('tabindex', interactive ? '0' : '-1');
    group.setAttribute('role', interactive ? 'button' : 'img');
    // Keep names out of accessible labels while a question is unanswered.
    const nameVisible = quiz.mode === 'study' || quiz.answered;
    group.setAttribute('aria-label', nameVisible ? number + '. ' + item.name + (correct ? ', správná odpověď' : '') : 'Místo číslo ' + number + (selected ? ', zvýrazněné' : ''));
    if (interactive) group.setAttribute('aria-pressed', String(selected)); else group.removeAttribute('aria-pressed');
    studyButtons.get(item.id).setAttribute('aria-pressed', String(quiz.selected === item.id));
    studyButtons.get(item.id).textContent = number + '. ' + item.name;
    const labelVisible = quiz.mode === 'study' ? showLabels || selected : correct || wrong;
    if (labelVisible) {
      const [x,y] = labels.get(item.id);
      if (Math.abs(x-mx)>2 || Math.abs(y-my)>35) byId('map-label-layer').append(svg('path', {d:'M' + mx + ',' + my + 'L' + x + ',' + (y+5),class:'map-label-leader'}));
      const label = svg('text', {x,y,class:'map-label'});
      label.textContent = item.name;
      byId('map-label-layer').append(label);
    }
  });
}
function setMode(mode) {
  quiz.mode = mode;
  resetNumbers();
  byId('map-study').hidden = mode !== 'study';
  byId('map-answer').hidden = mode === 'study';
  byId('map-label-control').hidden = mode !== 'study';
  byId('map-result').hidden = true;
  byId('map-feedback').textContent = '';
  byId('map-hint').hidden = true;
  byId('answer-details').replaceChildren();
  document.querySelectorAll('[data-mode]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.mode === mode)));
  if (mode === 'study') {
    quiz.selected = null; quiz.answered = false; quiz.chosen = null;
    byId('map-phase').textContent = 'Prozkoumej mapu';
    byId('map-progress').textContent = activeItems.length + ' míst';
    byId('map-question').textContent = 'Vyber místo na mapě';
    byId('map-instruction').textContent = 'Klikni na značku nebo název pod mapou. Názvy můžeš také všechny odkrýt.';
    byId('place-name').textContent = 'Kde začít?';
    byId('place-fact').textContent = 'Vyber si jedno místo a přečti si nápovědu. Pak si zkus vybavit, kde leží.';
    byId('place-details').replaceChildren();
    updateMap();
  } else {
    quiz.start(mode,activeItems.map(item => item.id)); renderQuestion();
  }
}
function renderQuestion() {
  if (quiz.finished) { showResult(); return; }
  byId('map-phase').textContent = quiz.mode === 'find' ? 'Najdi na mapě' : 'Poznej zvýrazněné místo';
  byId('map-progress').textContent = (quiz.position + 1) + ' / ' + quiz.queue.length;
  byId('map-question').textContent = quiz.mode === 'find' ? 'Najdi: ' + quiz.current.name : 'Jak se jmenuje zvýrazněné místo?';
  byId('map-instruction').textContent = quiz.mode === 'find' ? 'Vyber značku, samotný objekt nebo jeho číslo pod mapou. Čísla se v každém kole promíchají.' : 'Prohlédni si žlutou značku a zvýrazněný objekt. Vyber název pod mapou.';
  byId('map-feedback').textContent = ''; byId('map-hint').textContent = ''; byId('map-hint').hidden = true;
  byId('answer-details').replaceChildren();
  byId('give-hint').disabled = false; byId('show-answer').disabled = false;
  byId('next-question').hidden = true; byId('map-answers').replaceChildren();
  byId('map-answers').classList.toggle('number-answers',quiz.mode === 'find');
  const answerIds = quiz.mode === 'name' ? quiz.choices : [...numbers.keys()].sort((a,b) => numbers.get(a)-numbers.get(b));
  answerIds.forEach(id => {
    const button = document.createElement('button'); button.type = 'button'; button.className = 'map-button';
    button.textContent = quiz.mode === 'name' ? itemById.get(id).name : numbers.get(id); button.dataset.answer = id;
    if (quiz.mode === 'find') button.setAttribute('aria-label','Vybrat místo číslo ' + numbers.get(id));
    button.addEventListener('click', () => submitAnswer(id)); byId('map-answers').append(button);
  });
  updateMap();
}
function submitAnswer(id) {
  if (!quiz.answer(id)) return;
  const current = quiz.current, answer = quiz.answers[quiz.answers.length-1];
  let text;
  if (id === null) text = 'Podívej se: správně je ' + current.name + '.';
  else if (answer.correct) text = answer.assisted ? 'Správně s nápovědou: ' + current.name + '.' : 'Správně! ' + current.name + '.';
  else text = 'Tvoje odpověď: ' + itemById.get(id).name + '. Správně je ' + current.name + '.';
  byId('map-feedback').textContent = text + '\n' + current.fact;
  renderDetails(byId('answer-details'),current);
  byId('give-hint').disabled = true; byId('show-answer').disabled = true;
  byId('next-question').hidden = false;
  byId('next-question').textContent = quiz.position + 1 === quiz.queue.length ? 'Ukázat výsledek' : 'Další otázka';
  byId('map-answers').querySelectorAll('button').forEach(button => {
    button.disabled = true;
    const correct = button.dataset.answer === current.id;
    button.classList.toggle('chosen-correct', correct);
    button.classList.toggle('chosen-wrong', button.dataset.answer === id && !correct);
    if (correct) button.textContent += ' ✓';
    else if (button.dataset.answer === id) button.textContent += ' ✗';
  });
  updateMap();
  byId('next-question').focus({preventScroll:true});
}
function showResult() {
  byId('map-result').hidden = false;
  byId('map-answer').hidden = true;
  byId('map-phase').textContent = 'Kolo dokončeno'; byId('map-progress').textContent = quiz.queue.length + ' / ' + quiz.queue.length;
  byId('map-question').textContent = 'Teď už mapu znáš o trochu lépe';
  byId('map-instruction').textContent = 'Pod mapou najdeš výsledek a místa, která stojí za další pokus.';
  byId('result-score').textContent = 'Bez pomoci a na první pokus: ' + quiz.score + ' z ' + quiz.queue.length + '.';
  const helped = quiz.answers.filter(answer => answer.correct && answer.assisted).length;
  byId('result-message').textContent = quiz.mistakes.length ? 'K zopakování: ' + quiz.mistakes.length + '.' + (helped ? ' Z toho správně s nápovědou: ' + helped + '.' : '') + ' Každé místo v tomto kole bylo jen jednou.' : 'Všechno správně bez pomoci. Zkus i druhý způsob zkoušení.';
  byId('result-mistakes').replaceChildren();
  quiz.mistakes.forEach(id => {
    const li = document.createElement('li'); li.textContent = itemById.get(id).name; byId('result-mistakes').append(li);
  });
  byId('retry-mistakes').hidden = quiz.mistakes.length === 0;
  // Leave the last correction visible on the map without an active question.
  features.forEach(group => { group.setAttribute('tabindex','-1'); group.setAttribute('role','img'); group.removeAttribute('aria-pressed'); });
  byId('result-heading').focus({preventScroll:true});
  byId('map-result').scrollIntoView({block:'nearest'});
}
function restart(ids) {
  const mode = quiz.mode === 'study' ? 'find' : quiz.mode;
  byId('map-result').hidden = true; byId('map-answer').hidden = false;
  quiz.start(mode,ids || activeItems.map(item => item.id),activeItems.map(item => item.id)); resetNumbers(); renderQuestion(); byId('map-question').focus({preventScroll:true});
}
document.querySelectorAll('[data-mode]').forEach(button => button.addEventListener('click', () => {
  if (quiz.mode === button.dataset.mode && !quiz.finished) return;
  setMode(button.dataset.mode);
}));
byId('map-labels').addEventListener('change', event => { showLabels = event.target.checked; updateMap(); });
byId('give-hint').addEventListener('click', () => {
  if (!quiz.hint()) return;
  byId('map-hint').textContent = quiz.current.hint + ' Tento pokus se započítá jako s pomocí.';
  byId('map-hint').hidden = false; byId('give-hint').disabled = true;
});
byId('show-answer').addEventListener('click', () => submitAnswer(null));
byId('next-question').addEventListener('click', () => {
  if (!quiz.next()) return;
  renderQuestion(); if (!quiz.finished) byId('map-question').focus({preventScroll:true});
});
byId('retry-mistakes').addEventListener('click', () => restart(quiz.mistakes));
byId('restart-quiz').addEventListener('click', () => restart());
byId('back-study').addEventListener('click', () => setMode('study'));
function setZoom(value) {
  const window = byId('map-window'), oldZoom = zoom;
  zoom = Math.min(3,Math.max(1,value));
  const centerX = (window.scrollLeft + window.clientWidth/2)/oldZoom;
  const centerY = (window.scrollTop + window.clientHeight/2)/oldZoom;
  byId('school-map').style.width = (zoom*100) + '%';
  byId('zoom-level').textContent = Math.round(zoom*100) + ' %';
  byId('zoom-out').disabled = zoom === 1; byId('zoom-in').disabled = zoom === 3;
  window.scrollLeft = zoom === 1 ? 0 : centerX*zoom - window.clientWidth/2;
  window.scrollTop = zoom === 1 ? 0 : centerY*zoom - window.clientHeight/2;
}
byId('zoom-in').addEventListener('click', () => setZoom(zoom + .5));
byId('zoom-out').addEventListener('click', () => setZoom(zoom - .5));
byId('zoom-reset').addEventListener('click', () => setZoom(1));
if (config.selectable) {
  const checks = new Map();
  const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLocaleLowerCase('cs');
  const selectedIds = () => [...checks].filter(([,input]) => input.checked).map(([id]) => id);
  function updateSelectionCount() {
    const count = selectedIds().length;
    byId('selection-count').textContent = 'Zaškrtnuto ' + count + ' z ' + config.items.length + ' měst.';
    byId('selection-empty').hidden = count > 0; byId('apply-selection').disabled = count === 0;
  }
  function updateSelectionSummary() {
    byId('city-selection-summary').textContent = 'Vybraná města: ' + activeItems.length + ' z ' + config.items.length + ' · změnit výběr';
  }
  [...config.items].sort((a,b) => a.name.localeCompare(b.name,'cs')).forEach(item => {
    const label = document.createElement('label'), input = document.createElement('input');
    input.type = 'checkbox'; input.value = item.id; input.checked = activeItems.some(active => active.id === item.id);
    input.addEventListener('change',updateSelectionCount); label.append(input,item.name);
    byId('city-checks').append(label); checks.set(item.id,input);
  });
  function preset(predicate) {
    byId('city-search').value = '';
    checks.forEach((input,id) => { input.checked = predicate(itemById.get(id)); input.parentElement.hidden = false; });
    updateSelectionCount();
  }
  byId('select-regional').addEventListener('click', () => preset(item => Boolean(item.regional)));
  byId('select-all').addEventListener('click', () => preset(() => true));
  byId('select-none').addEventListener('click', () => preset(() => false));
  byId('city-search').addEventListener('input', event => {
    const term = normalize(event.target.value.trim());
    checks.forEach((input,id) => { input.parentElement.hidden = !normalize(itemById.get(id).name).includes(term); });
  });
  byId('apply-selection').addEventListener('click', () => {
    const ids = selectedIds(); if (!ids.length) return;
    activeItems = config.items.filter(item => ids.includes(item.id));
    try { localStorage.setItem(selectionKey,JSON.stringify(ids)); } catch { /* Selection still works for this visit. */ }
    setMode('study'); setZoom(1); updateSelectionSummary(); byId('city-selection').open = false;
    byId('map-question').focus({preventScroll:true});
  });
  updateSelectionCount(); updateSelectionSummary();
}
setMode('study'); setZoom(1);
})();
