<?php
declare(strict_types=1);
$sounds = json_decode(file_get_contents(__DIR__ . '/zvuky.json'), true, 512, JSON_THROW_ON_ERROR);
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Anglické fonetické znaky pro školáky. Britské nahrávky, návod k výslovnosti a krátké procvičování samohlásek i dalších zvuků.">
<title>Anglická výslovnost</title>
<?php require __DIR__ . '/../_includes/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<style>
.toolbar{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:14px;margin-bottom:20px}
.switches{display:flex;flex-wrap:wrap;gap:7px}
.choice,.listen,.next,.again{border:1px solid var(--line);border-radius:9px;background:var(--paper);padding:9px 13px;min-height:44px}
.choice[aria-pressed=true]{background:var(--green);border-color:var(--green);color:#fff9e5}
.speed{display:flex;align-items:center;gap:9px;font-size:13px;font-weight:400}
.speed select{padding:7px;border:1px solid var(--line);border-radius:9px;background:var(--paper);max-width:150px}
.sound-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:9px;margin:0 0 22px}
.examples .example[aria-pressed=true]{background:#e7eddb;border-color:var(--green);font-weight:700}
.sound{display:flex;flex-direction:column;align-items:center;gap:4px;padding:12px 4px;border:1px solid var(--panel-border);border-radius:12px;background:var(--paper);min-width:0}
.sound[aria-pressed=true]{border:2px solid var(--green);padding:11px 3px;background:#e7eddb}
.sound .ipa{font-size:32px;line-height:1.2}
.sound small{font-size:12px;color:var(--muted)}
.ipa{font-family:"Segoe UI","DejaVu Sans",system-ui,sans-serif;letter-spacing:.01em}
.sound-heading{display:flex;align-items:center;gap:27px}
.big-ipa{font-size:clamp(55px,10vw,78px);line-height:1.15;color:var(--gold);white-space:nowrap}
.sound-heading h2{font:700 clamp(25px,4vw,35px)/1.2 var(--font-heading);margin:0;overflow-wrap:anywhere}
.sound-heading .eyebrow{margin-bottom:7px}
.word-line{font-size:20px;margin:10px 0 0;overflow-wrap:anywhere}
mark{background:var(--gold);color:var(--ink);border-radius:3px;padding:0 2px;font-weight:700}
.word-line .ipa{display:inline-block;margin-left:10px;font-size:17px;color:#d9e5d5}
.pronounce{padding:23px clamp(18px,4vw,29px)}
.pronounce h3{font-size:17px;margin:0 0 9px}
.pronounce p{margin:0;color:var(--muted)}
.audio-actions{display:flex;flex-wrap:wrap;align-items:center;gap:9px;margin:19px 0 0}
.listen{font-size:15px;font-weight:650}
.listen.primary,.next,.again{background:var(--green);border-color:var(--green);color:#fff9e5}
.contrast{margin-top:22px;border-top:1px solid var(--line);padding-top:19px}
.contrast p{font-size:14px;margin-bottom:11px}
.repeat{margin-top:19px;padding:15px 17px;border-left:3px solid var(--gold);background:#f5f7ec;font-size:15px}
.repeat strong{display:block;margin-bottom:4px;color:var(--ink)}
.repeat p{margin:0}
.status{min-height:1.5em;font-size:14px;color:var(--muted);margin:13px 0 0}
.quiz-head{display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;margin-bottom:15px;font-size:14px;color:var(--muted)}
.quiz-panel{padding:clamp(18px,4vw,29px)}
.quiz-panel h2{font:700 clamp(27px,5vw,36px)/1.2 var(--font-heading);margin:0 0 11px}
.quiz-panel .question-note{font-size:15px;color:var(--muted);margin:0 0 19px}
.question-word{font-size:clamp(31px,6vw,43px);font-weight:650;margin:0 0 6px;overflow-wrap:anywhere}
.meaning{font-size:15px;color:var(--muted);margin:0 0 16px}
.answers{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin-top:23px}
.answer{border:1px solid var(--panel-border);border-radius:12px;background:var(--paper);padding:15px 5px;font-size:32px;min-height:76px}
.answer:disabled{cursor:default}
.answer.correct{border:2px solid var(--green);background:#e7eddb;color:var(--ink)}
.answer.incorrect{border:2px dashed #932e24;background:#fbefea}
.answer small{font:600 12px/1.3 var(--font-body);display:block;margin-top:5px}
.feedback{margin:19px 0 0;min-height:1.5em;font-size:16px;overflow-wrap:anywhere}
.feedback strong{display:block;margin-bottom:6px}
.feedback p{margin:0;color:var(--muted);font-size:15px}
.next{margin-top:20px;min-width:160px}
.summary{text-align:center;padding:35px 20px}
.summary h2{font:700 34px/1.2 var(--font-heading);margin:0 0 14px}
.summary p{color:var(--muted)}
.summary .score{font:700 55px/1.2 var(--font-heading);color:var(--green);margin:20px 0}
.again{margin-top:10px}
.sources{margin-top:22px;border-top:1px solid var(--line);padding-top:16px;font-size:13px;color:var(--muted)}
.sources summary{cursor:pointer;color:var(--ink)}
.sources a{color:#41634e;text-underline-offset:3px}
.sources li{margin-bottom:8px;overflow-wrap:anywhere}
@media(max-width:600px){.sound-grid{grid-template-columns:repeat(4,minmax(0,1fr))}.sound-heading{gap:16px}.sound-heading h2{font-size:26px}.sound small{font-size:11px}}
@media(max-width:370px){.sound-grid{gap:7px}.sound .ipa{font-size:28px}.sound-heading{align-items:start;gap:12px}.big-ipa{font-size:48px}.sound-heading h2{font-size:23px}.word-line{font-size:18px}.word-line .ipa{display:block;margin:5px 0 0}.answers{gap:7px}.answer{font-size:28px}}
</style>
</head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Angličtina</span></nav>
<header><h1>Jak ten znak zní?</h1><p class="intro">Široké e, krátké o a další anglické zvuky. Vyber znak, poslechni si slovo a zkus ho nahlas. Značky mezi lomítky ukazují výslovnost.</p></header>
<div id="app" hidden>
<div class="toolbar">
  <div class="switches" role="group" aria-label="Co chceš dělat"><button class="choice" id="learn-mode" type="button" aria-pressed="true">Prozkoumat zvuky</button><button class="choice" id="quiz-mode" type="button" aria-pressed="false">Procvičit znaky</button></div>
  <label class="speed" for="speed">Poslech<select id="speed"><option value="1">Běžně</option><option value="0.8">Pomaleji</option></select></label>
</div>
<div class="examples" role="group" aria-label="Skupina zvuků"><button class="example" type="button" data-group="vowels" aria-pressed="true">Samohlásky · 12</button><button class="example" type="button" data-group="consonants" aria-pressed="false">Další znaky · 7</button></div>
<section id="learn" aria-label="Prozkoumej výslovnost">
  <div class="sound-grid" id="sound-grid" role="group" aria-label="Vyber fonetický znak"></div>
  <article class="panel" id="sound-panel" aria-labelledby="sound-name">
    <div class="board sound-heading"><span class="big-ipa ipa" id="sound-symbol" aria-hidden="true"></span><div><p class="eyebrow">Britská výslovnost</p><h2 id="sound-name"></h2><p class="word-line"><span id="example-word" lang="en-GB"></span><span class="ipa" id="example-ipa" lang="en-GB"></span></p></div></div>
    <div class="pronounce"><h3>Jak nastavit ústa</h3><p id="mouth-tip"></p>
      <div class="audio-actions"><button class="listen primary" id="play-example" type="button">▶ Přehrát slovo</button><span class="meaning" id="example-meaning"></span></div><p class="status" id="isolated-note" hidden>Ukázka přehrává samotné /ʒ/. Zkus stejný zvuk ve zvýrazněné části slova.</p>
      <div class="repeat"><strong>Teď to zkus ty.</strong><p>Poslechni si slovo a třikrát ho zopakuj nahlas. Soustřeď se na zvýrazněnou část. Pak si pusť vzor znovu.</p></div>
      <div class="contrast"><h3 id="contrast-title"></h3><p>Poslechni si obě slova a porovnej zvýrazněné zvuky.</p><div class="audio-actions" id="contrast-buttons"></div><button class="example" id="open-contrast" type="button">Prohlédnout druhý zvuk →</button></div>
    </div>
  </article>
</section>
<section id="quiz" aria-label="Procvič fonetické znaky" hidden>
  <div class="quiz-head"><span id="round"></span><span id="score"></span></div>
  <article class="panel quiz-panel" id="question-panel"><h2>Jak čteš zvýrazněnou část?</h2><p class="question-note" id="question-note">Poslechni si slovo, vyslov ho nahlas a vyber správný znak.</p><p class="question-word" id="question-word" lang="en-GB"></p><p class="meaning" id="question-meaning"></p><button class="listen primary" id="play-question" type="button">▶ Poslechnout slovo</button><div class="answers" id="answers" role="group" aria-label="Vyber správný fonetický znak"></div><div class="feedback" id="feedback" role="status" aria-live="polite" aria-atomic="true"></div><button class="next" id="next-question" type="button" hidden>Další otázka →</button></article>
  <article class="panel summary" id="summary" hidden><h2>Hotovo!</h2><p>Správně rozpoznané znaky</p><p class="score" id="final-score"></p><p id="summary-note"></p><button class="again" id="restart" type="button">Zkusit znovu</button></article>
</section>
<p class="status" id="audio-status" role="status" aria-live="polite"></p>
<p class="sr-only" id="selection-status" role="status" aria-live="polite"></p>
</div>
<noscript><p>Pro přehrávání a procvičování zapni JavaScript.</p></noscript>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><strong>Znak je zvuk, ne písmeno.</strong><br>Ve slově <span lang="en-GB">book</span> jsou dvě o, ale čteme je jako jeden zvuk <span class="ipa">/ʊ/</span>. Značka <span class="ipa">ː</span> označuje délku. Dvojice jako <span class="ipa">/ɪ/ a /iː/</span> se liší i barvou zvuku.</p></aside>
<details class="sources"><summary>O výslovnosti a zdroje nahrávek</summary><p>Pomůcka používá běžný školní přepis britské výslovnosti. V jiných přízvucích mohou slova znít jinak. Krátké e se v některých slovnících zapisuje také /ɛ/. Nejde o úplný přehled anglických hlásek; dvojhlásky zatím samostatně neprocvičujeme.</p><p>Přehled znaků a příkladů: <a href="https://www.teachingenglish.org.uk/sites/teacheng/files/PhonemicCharts.pdf" target="_blank" rel="noopener noreferrer">British Council – English phonemic chart</a>. České návody jsou stručné orientační pomůcky. Procvičování hodnotí rozpoznání znaků; tvoji vlastní výslovnost automaticky nehodnotí.</p><p>Nahrávky jsou uložené přímo u pomůcky. Níže jsou původní zdroje, autoři a licence. Zvukové soubory používáme beze změn.</p><ul>
<?php foreach ($sounds as $sound): ?>
<li><a href="<?= h($sound['source']) ?>" target="_blank" rel="noopener noreferrer"><?= h(implode('', $sound['parts'])) ?></a> — <?= h($sound['author']) ?>; <a href="<?= h($sound['licenseUrl']) ?>" target="_blank" rel="noopener noreferrer"><?= h($sound['license']) ?></a>.</li>
<?php endforeach; ?>
</ul></details>
<?php require __DIR__ . '/../_includes/footer.php'; ?>
</main>
<script>
'use strict';
(() => {
  const sounds = <?= json_encode($sounds, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  const byId = id => document.getElementById(id);
  const bySound = id => sounds.find(sound => sound.id === id);
  const word = sound => sound.parts.join('');
  const groupButtons = [...document.querySelectorAll('[data-group]')];
  const audio = new Audio();
  audio.preload = 'none';
  let group = 'vowels', current = 'ae', mode = 'learn', playback = 0;
  let queue = [], question = null, answered = false, correct = 0, done = 0, total = 8, missed = [];
  const pool = () => sounds.filter(sound => sound.group === group);
  const shuffle = values => {
    const result = [...values];
    for (let i = result.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [result[i], result[j]] = [result[j], result[i]];
    }
    return result;
  };
  function stopAudio() {
    playback++;
    audio.pause();
    audio.onended = null;
    byId('audio-status').textContent = '';
  }
  async function play(sound) {
    stopAudio();
    const token = playback;
    audio.src = sound.audio;
    audio.playbackRate = Number(byId('speed').value);
    audio.preservesPitch = true;
    byId('audio-status').textContent = 'Přehrávám: ' + (sound.isolated ? '/' + sound.ipa + '/' : word(sound)) + '.';
    audio.onended = () => { if (token === playback) byId('audio-status').textContent = sound.isolated ? 'Teď zvuk zopakuj nahlas.' : 'Teď slovo zopakuj nahlas.'; };
    try { await audio.play(); }
    catch (error) {
      if (token !== playback) return;
      byId('audio-status').textContent = 'Nahrávku se nepodařilo přehrát. Zkus tlačítko znovu nebo jiný prohlížeč.';
    }
  }
  function highlighted(element, sound) {
    const mark = document.createElement('mark');
    mark.textContent = sound.parts[1];
    element.replaceChildren(document.createTextNode(sound.parts[0]), mark, document.createTextNode(sound.parts[2]));
  }
  function choose(id, notify = true) {
    stopAudio();
    current = id;
    const sound = bySound(id), contrast = bySound(sound.contrast);
    byId('sound-symbol').textContent = '/' + sound.ipa + '/';
    byId('sound-name').textContent = sound.name;
    highlighted(byId('example-word'), sound);
    byId('example-ipa').textContent = '/' + sound.transcription + '/';
    byId('example-meaning').textContent = sound.meaning;
    byId('mouth-tip').textContent = sound.tip;
    byId('play-example').textContent = sound.isolated ? '▶ Poslechnout samotný zvuk' : '▶ Přehrát slovo';
    byId('isolated-note').hidden = !sound.isolated;
    byId('contrast-title').textContent = 'Porovnej /' + sound.ipa + '/ a /' + contrast.ipa + '/';
    const buttons = [sound, contrast].map(item => {
      const button = document.createElement('button');
      button.type = 'button'; button.className = 'listen';
      button.textContent = '▶ /' + item.ipa + '/ · ' + (item.isolated ? 'samotný zvuk' : word(item));
      button.setAttribute('aria-label', 'Přehrát ' + (item.isolated ? 'samotný zvuk' : word(item)) + ', ' + item.name);
      button.addEventListener('click', () => play(item));
      return button;
    });
    byId('contrast-buttons').replaceChildren(...buttons);
    byId('open-contrast').onclick = () => choose(contrast.id);
    document.querySelectorAll('[data-sound]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.sound === id)));
    if (notify) byId('selection-status').textContent = 'Vybráno: /' + sound.ipa + '/, ' + sound.name + '.';
  }
  function grid() {
    byId('sound-grid').replaceChildren(...pool().map(sound => {
      const button = document.createElement('button');
      button.type = 'button'; button.className = 'sound'; button.dataset.sound = sound.id;
      button.setAttribute('aria-controls', 'sound-panel');
      button.setAttribute('aria-label', '/' + sound.ipa + '/, ' + sound.name + ', ' + word(sound));
      const symbol = document.createElement('span'), example = document.createElement('small');
      symbol.className = 'ipa'; symbol.textContent = '/' + sound.ipa + '/';
      example.textContent = word(sound); example.lang = 'en-GB';
      button.append(symbol, example); button.addEventListener('click', () => choose(sound.id));
      return button;
    }));
  }
  function showMode(nextMode) {
    stopAudio(); mode = nextMode;
    byId('learn').hidden = mode !== 'learn'; byId('quiz').hidden = mode !== 'quiz';
    byId('learn-mode').setAttribute('aria-pressed', String(mode === 'learn'));
    byId('quiz-mode').setAttribute('aria-pressed', String(mode === 'quiz'));
    if (mode === 'quiz') startQuiz();
  }
  function startQuiz() {
    queue = shuffle(pool()); total = Math.min(8, queue.length); queue = queue.slice(0, total);
    correct = 0; done = 0; missed = [];
    byId('question-panel').hidden = false; byId('summary').hidden = true;
    nextQuestion(false);
  }
  function nextQuestion(focus = true) {
    stopAudio();
    if (done === total) {
      byId('question-panel').hidden = true; byId('summary').hidden = false;
      byId('final-score').textContent = correct + ' / ' + total;
      byId('summary-note').textContent = missed.length ? 'Ještě si poslechni: ' + missed.map(sound => '/' + sound.ipa + '/').join(', ') + '. Najdeš je v přehledu zvuků.' : 'Všechny znaky jsi rozpoznal správně. Vrať se k přehledu a zkus slova vyslovit znovu.';
      byId('round').textContent = 'Dokončeno'; byId('restart').focus();
      return;
    }
    question = queue[done]; answered = false;
    byId('round').textContent = 'Otázka ' + (done + 1) + ' z ' + total;
    byId('score').textContent = 'Správně ' + correct + ' z ' + done;
    highlighted(byId('question-word'), question);
    byId('question-meaning').textContent = question.meaning;
    byId('question-note').textContent = question.isolated ? 'Poslechni si samotný zvuk, zkus ho ve zvýrazněné části slova a vyber správný znak.' : 'Poslechni si slovo, vyslov ho nahlas a vyber správný znak.';
    byId('play-question').textContent = question.isolated ? '▶ Poslechnout samotný zvuk' : '▶ Poslechnout slovo';
    byId('feedback').replaceChildren(); byId('next-question').hidden = true;
    // All answers belong to the same sound group; only the highlighted spelling is tested.
    const alternatives = shuffle(pool().filter(sound => sound.id !== question.id)).slice(0, 3);
    byId('answers').replaceChildren(...shuffle([question, ...alternatives]).map(sound => {
      const button = document.createElement('button');
      button.type = 'button'; button.className = 'answer ipa'; button.dataset.answer = sound.id;
      button.textContent = '/' + sound.ipa + '/';
      button.setAttribute('aria-label', 'Vybrat /' + sound.ipa + '/, ' + sound.name);
      button.addEventListener('click', () => answer(sound.id));
      return button;
    }));
    if (focus) byId('play-question').focus();
  }
  function answer(id) {
    if (answered) return;
    answered = true; done++;
    const right = id === question.id;
    if (right) correct++; else missed.push(question);
    document.querySelectorAll('[data-answer]').forEach(button => {
      button.disabled = true;
      if (button.dataset.answer === question.id || button.dataset.answer === id) {
        const good = button.dataset.answer === question.id;
        button.classList.add(good ? 'correct' : 'incorrect');
        const label = document.createElement('small'); label.textContent = good ? '✓ Správně' : '× Tvoje volba'; button.append(label);
      }
    });
    const title = document.createElement('strong'), tip = document.createElement('p');
    title.textContent = (right ? 'Správně! ' : 'Správný znak je ') + '/' + question.ipa + '/ — ' + question.name + '.';
    tip.textContent = question.tip;
    byId('feedback').replaceChildren(title, tip);
    byId('score').textContent = 'Správně ' + correct + ' z ' + done;
    byId('next-question').textContent = done === total ? 'Zobrazit výsledek →' : 'Další otázka →';
    byId('next-question').hidden = false;
    byId('next-question').focus();
  }
  groupButtons.forEach(button => button.addEventListener('click', () => {
    group = button.dataset.group;
    groupButtons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    grid(); choose(pool()[0].id);
    if (mode === 'quiz') startQuiz();
  }));
  byId('learn-mode').onclick = () => showMode('learn');
  byId('quiz-mode').onclick = () => showMode('quiz');
  byId('play-example').onclick = () => play(bySound(current));
  byId('play-question').onclick = () => play(question);
  byId('speed').onchange = () => { audio.playbackRate = Number(byId('speed').value); };
  byId('next-question').onclick = () => nextQuestion();
  byId('restart').onclick = () => { startQuiz(); byId('play-question').focus(); };
  window.addEventListener('pagehide', stopAudio);
  grid(); choose(current, false); byId('app').hidden = false;
})();
</script>
</body></html>
