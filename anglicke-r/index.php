<?php
declare(strict_types=1);
$examples = json_decode(file_get_contents(__DIR__ . '/cviceni.json'), true, 512, JSON_THROW_ON_ERROR);
$recordings = json_decode(file_get_contents(__DIR__ . '/nahravky.json'), true, 512, JSON_THROW_ON_ERROR);
function h(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>
<!doctype html>
<html lang="cs"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Samostatné cvičení na anglické R: kdy ho v běžné britské výslovnosti vyslovit, kdy vynechat a jak ho říct bez českého drnčení.">
<title>Anglické R: vyslovit, nebo vynechat?</title>
<?php require __DIR__ . '/../_includes/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<style>
.toolbar,.modes,.audio-buttons{display:flex;flex-wrap:wrap;align-items:center;gap:9px}
.toolbar{justify-content:space-between;margin-bottom:21px}
.mode,.play,.answer,.next,.restart{min-height:44px;padding:10px 14px;border:1px solid var(--line);border-radius:9px;background:var(--paper)}
.mode[aria-pressed=true],.play.primary,.next,.restart{background:var(--green);border-color:var(--green);color:#fff9e5}
.speed{display:flex;align-items:center;gap:8px;font-size:13px;font-weight:400}
.speed select{padding:7px;border:1px solid var(--line);border-radius:9px;background:var(--paper)}
.scope{font-size:14px;color:var(--muted);margin:0 0 22px;max-width:740px}
.rules{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;margin:0 0 22px}
.rule{padding:17px;border:1px solid var(--panel-border);border-radius:12px;background:var(--paper)}
.rule h2{font-size:17px;margin:0 0 9px}.rule p{font-size:14px;color:var(--muted);margin:0}.rule .sample{display:block;color:var(--ink);font-weight:650;margin:9px 0}
.examples .example[aria-pressed=true]{background:#e7eddb;border-color:var(--green);font-weight:700}
.example-list{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 19px}
.word-button{min-height:44px;padding:7px 12px;border:1px solid var(--line);border-radius:9px;background:var(--paper)}
.word-button[aria-pressed=true]{border:2px solid var(--green);padding:6px 11px;background:#e7eddb}
.word-button small{display:block;font-size:11px;color:var(--muted)}
.word{font-size:clamp(34px,7vw,51px);line-height:1.25;font-weight:650;margin:0;overflow-wrap:anywhere}
mark{background:var(--gold);color:var(--ink);border-radius:3px;padding:0 3px}
.ipa{font-family:"Segoe UI","DejaVu Sans",system-ui,sans-serif;letter-spacing:.01em}
.transcription{font-size:23px;margin:12px 0 0;color:#d9e5d5}
.verdict{display:inline-block;font-size:15px;font-weight:650;margin:15px 0 0;padding:5px 11px;border:1px solid #bfd4bc;border-radius:30px}
.detail{padding:22px clamp(18px,4vw,29px)}
.detail h3{font-size:17px;margin:0 0 10px}.detail p{margin:0 0 15px;color:var(--muted)}
.audio-buttons{margin:17px 0}.play{font-size:15px;font-weight:650}
.reading{font-size:15px;padding:13px 15px;background:#f5f7ec;border-left:3px solid var(--gold)}
.r-mouth{margin:23px 0 0}.r-mouth h2{font:700 27px/1.2 var(--font-heading);margin:0 0 12px}
.mouth-steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:13px;list-style:none;padding:0;margin:0 0 18px;counter-reset:step}
.mouth-steps li{font-size:15px;color:var(--muted);counter-increment:step}.mouth-steps li::before{content:counter(step) ". ";font-weight:700;color:var(--ink)}
.practice-option{display:flex;align-items:start;gap:9px;margin:0 0 17px;font-size:14px;font-weight:400}.practice-option input{margin-top:4px;accent-color:var(--green);width:18px;height:18px;flex-shrink:0}
.quiz-head{display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;margin-bottom:14px;font-size:14px;color:var(--muted)}
.question{padding:clamp(18px,4vw,29px)}
.question h2{font:700 clamp(27px,5vw,36px)/1.2 var(--font-heading);margin:0 0 15px}
.question .word{margin-top:15px}.target-label{font-size:13px;margin:0;color:var(--muted)}
.meaning{font-size:15px;color:var(--muted);margin:8px 0 0}
.answers{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:21px}
.answer{font-size:18px;font-weight:650;padding:16px 10px}.answer:disabled{cursor:default}
.answer.correct{border:2px solid var(--green);background:#e7eddb}.answer.incorrect{border:2px dashed #932e24;background:#fbefea}
.answer small{display:block;font-size:12px;font-weight:400;margin-top:6px}
.feedback{margin-top:20px;overflow-wrap:anywhere}.feedback strong{display:block;margin-bottom:8px}.feedback p{font-size:15px;color:var(--muted);margin:0 0 10px}.feedback .ipa{font-size:23px;color:var(--ink)}
.next{margin-top:15px;min-width:150px}
.summary{text-align:center;padding:30px 20px}.summary h2{font:700 35px/1.2 var(--font-heading);margin:0 0 12px}.summary .score{font:700 53px/1.2 var(--font-heading);color:var(--green);margin:16px 0}.summary p{color:var(--muted)}
.status{min-height:1.5em;font-size:14px;color:var(--muted);margin:14px 0 0}
.sources{margin-top:22px;border-top:1px solid var(--line);padding-top:16px;font-size:13px;color:var(--muted)}
.sources summary{cursor:pointer;color:var(--ink)}.sources a{color:#41634e;text-underline-offset:3px}.sources li{margin-bottom:8px;overflow-wrap:anywhere}
@media(max-width:600px){.rules,.mouth-steps{grid-template-columns:1fr}.rule{padding:14px}.rule .sample{margin:0 0 6px}.mouth-steps{gap:11px}}
@media(max-width:370px){.mode{font-size:15px;padding:9px 11px}.answer{font-size:16px}.word{font-size:33px}}
</style></head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Angličtina</span></nav>
<header><h1>R vyslovit, nebo vynechat?</h1><p class="intro">V <span lang="en-GB">red</span> se R ozve. V <span lang="en-GB">car</span> před pauzou ne. Poslechni si rozdíl a nauč se anglické R bez českého drnčení.</p></header>
<p class="scope">Trénujeme běžnou školní britskou výslovnost. V americké angličtině i některých britských přízvucích se R vyslovuje také tam, kde ho tady vynecháme.</p>
<div id="app" hidden>
<div class="toolbar"><div class="modes" role="group" aria-label="Co chceš dělat"><button class="mode" id="learn-mode" type="button" aria-pressed="true">Poslech a pravidla</button><button class="mode" id="quiz-mode" type="button" aria-pressed="false">Procvičit R</button></div><label class="speed" for="speed">Poslech<select id="speed"><option value="1">Běžně</option><option value="0.8">Pomaleji</option></select></label></div>
<section id="learn" aria-label="Pravidla a poslech">
<div class="rules">
 <section class="rule"><h2>1. Před samohláskou zní</h2><span class="sample" lang="en-GB">red · green</span><p>R vyslovíš hladce. Jazyk nekmitá jako u českého R.</p></section>
 <section class="rule"><h2>2. Před pauzou či souhláskou mlčí</h2><span class="sample" lang="en-GB">car · work</span><p>Po samohlásce R vynecháš, pokud dál není samohláskový zvuk.</p></section>
 <section class="rule"><h2>3. Mezi slovy se může vrátit</h2><span class="sample" lang="en-GB">car‿engine</span><p>Bez pauzy může R spojit konec slova s další samohláskou.</p></section>
</div>
<div class="examples" role="group" aria-label="Vyber pravidlo"><button class="example" data-group="silent" type="button" aria-pressed="true">R se neozve · 5</button><button class="example" data-group="spoken" type="button" aria-pressed="false">R vyslovíš · 4</button><button class="example" data-group="linking" type="button" aria-pressed="false">Spojování slov · 4</button></div>
<div class="example-list" id="example-list" role="group" aria-label="Vyber příklad"></div>
<article class="panel" id="example-panel" aria-labelledby="example-word"><div class="board"><p class="eyebrow" id="example-target"></p><h2 class="word" id="example-word" lang="en-GB"></h2><p class="transcription ipa" id="example-ipa"></p><p class="verdict" id="example-verdict"></p></div><div class="detail"><h3>Proč právě tak?</h3><p id="example-tip"></p><p class="meaning" id="example-meaning"></p><div class="audio-buttons" id="example-audio"><button class="play primary" id="play-example" type="button">▶ Poslechnout slovo</button></div><p class="reading" id="example-reading" hidden>Tohle je cvičení čtení nahlas. Spoj slova bez pauzy a sleduj, zda po zvýrazněném R přichází samohláskový zvuk. Nahrávka celé fráze tu není.</p></div></article>
<section class="panel r-mouth"><div class="detail"><h2>Jak říct anglické R</h2><ol class="mouth-steps"><li>Jazyk mírně stáhni dozadu a jeho špičku zvedni. Nedotýkej se patra.</li><li>Přidej hlas a nech zvuk plynout. Špička jazyka nedrnká jako v českém „ruka“.</li><li>Poslechni si vzor a zkus <span lang="en-GB">red</span>, <span lang="en-GB">green</span> a <span lang="en-GB">orange</span>. Pak si poslechni vzor znovu.</li></ol><div class="audio-buttons"><button class="play primary" id="play-r" type="button">▶ Samotné anglické R</button><button class="play" id="play-red" type="button">▶ red</button></div><p>V běžném přepisu uvidíš <span class="ipa">/r/</span>. Přesnější značka hladkého anglického zvuku je <span class="ipa">[ɹ]</span>.</p></div></section>
</section>
<section id="quiz" aria-label="Cvičení na anglické R" hidden>
<label class="practice-option"><input id="include-linking" type="checkbox"><span>Přidat i spojování slov bez pauzy (12 otázek místo 8).</span></label>
<div class="quiz-head"><span id="round"></span><span id="score"></span></div>
<article class="panel question" id="question-panel"><h2>Vyslovíš zvýrazněné R?</h2><p class="target-label" id="question-target"></p><p class="word" id="question-word" lang="en-GB"></p><p class="meaning" id="question-meaning"></p><div class="audio-buttons" id="question-audio"><button class="play primary" id="play-question" type="button">▶ Poslechnout slovo</button></div><p class="reading" id="question-reading" hidden>Čti nahlas a spoj slova bez pauzy. Odpověz podle výslovnosti zvýrazněného R. Tato fráze nemá nahrávku.</p><div class="answers" role="group" aria-label="Vyber, co uděláš s R"><button class="answer" data-answer="yes" type="button">R vyslovím</button><button class="answer" data-answer="no" type="button">R vynechám</button></div><div class="feedback" id="feedback" role="status" aria-live="polite" aria-atomic="true"></div><button class="next" id="next-question" type="button" hidden>Další otázka →</button></article>
<article class="panel summary" id="summary" hidden><h2>Hotovo!</h2><p>Správná rozhodnutí o R</p><p class="score" id="final-score"></p><p id="summary-note"></p><button class="restart" id="restart" type="button">Zkusit znovu</button></article>
</section>
<p class="status" id="audio-status" role="status" aria-live="polite"></p><p class="sr-only" id="selection-status" role="status" aria-live="polite"></p>
</div>
<noscript><p>Pro poslech a procvičování zapni JavaScript.</p></noscript>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><strong>Rozhoduje další zvuk.</strong><br>Sleduj zvýrazněné R a to, co po něm opravdu slyšíš. Na konci samostatného slova počítej s pauzou. Spojovací R trénujeme ve slovech spojených bez pauzy.</p></aside>
<details class="sources"><summary>O britském R a zdroje nahrávek</summary><p>Tato pomůcka používá nerotický britský model: R po samohlásce se před pauzou nebo souhláskou nevyslovuje. Není to pravidlo pro všechny anglické přízvuky. Spojovací R je běžné při plynulém spojování slov; pokud uděláš pauzu, situace se mění. U frází používáme názorný přepis bez označování větného přízvuku.</p><p>Pravidla: <a href="https://downloads.bbc.co.uk/learningenglish/features/the_pronunciation_lounge/pron_lounge_episode_2_transcript_.pdf" target="_blank" rel="noopener noreferrer">BBC Learning English – British and American /r/</a>; <a href="https://www.cambridge.org/core/journals/journal-of-the-international-phonetic-association/article/abs/linking-r-in-the-general-british-pronunciation-of-english/BE6CA9E3077B91CDC52C549BDDAB488E" target="_blank" rel="noopener noreferrer">J. C. Wells – Linking /r/</a>. České návody jsou vlastní orientační popisy. Cvičení hodnotí rozhodnutí o R, nikoli výslovnost nahranou mikrofonem.</p><p>Všechny nahrávky jsou uložené u této pomůcky a nejsou obsahově upravené. Ukázky celých slov jsou britské; samostatné [ɹ] je obecná fonetická ukázka. Původní soubory a licence:</p><ul>
<?php foreach ($recordings as $recording): ?>
<li><a href="<?= h($recording['source']) ?>" target="_blank" rel="noopener noreferrer"><?= h($recording['label']) ?></a> — <?= h($recording['author']) ?>; <a href="<?= h($recording['licenseUrl']) ?>" target="_blank" rel="noopener noreferrer"><?= h($recording['license']) ?></a>.</li>
<?php endforeach; ?>
</ul></details>
<?php require __DIR__ . '/../_includes/footer.php'; ?>
</main>
<script>
'use strict';
(() => {
  const examples = <?= json_encode($examples, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  const recordings = <?= json_encode($recordings, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  const byId = id => document.getElementById(id);
  const recording = id => recordings.find(item => item.id === id);
  const word = item => item.parts.join('');
  const audio = new Audio(); audio.preload = 'none';
  const answerButtons = [...document.querySelectorAll('[data-answer]')];
  let selected = examples[0], mode = 'learn', group = 'silent', playback = 0;
  let queue = [], current = null, done = 0, score = 0, answered = false, missed = [];
  function shuffle(items) {
    const result = [...items];
    for (let i = result.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      [result[i], result[j]] = [result[j], result[i]];
    }
    return result;
  }
  function stopAudio() {
    playback++; audio.pause(); audio.onended = null;
    byId('audio-status').textContent = '';
  }
  async function play(id) {
    const item = recording(id); if (!item) return;
    stopAudio(); const token = playback;
    audio.src = item.audio; audio.playbackRate = Number(byId('speed').value); audio.preservesPitch = true;
    byId('audio-status').textContent = 'Přehrávám: ' + item.label + '.';
    audio.onended = () => { if (token === playback) byId('audio-status').textContent = 'Teď ukázku zopakuj nahlas.'; };
    try { await audio.play(); }
    catch (error) { if (token === playback) byId('audio-status').textContent = 'Nahrávku se nepodařilo přehrát. Zkus tlačítko znovu nebo jiný prohlížeč.'; }
  }
  function highlight(element, item) {
    const mark = document.createElement('mark'); mark.textContent = item.parts[1];
    element.replaceChildren(document.createTextNode(item.parts[0]), mark, document.createTextNode(item.parts[2]));
  }
  function select(item, announce = true) {
    stopAudio(); selected = item;
    highlight(byId('example-word'), item);
    byId('example-target').textContent = item.target;
    byId('example-ipa').textContent = '/' + item.ipa + '/';
    byId('example-verdict').textContent = item.spoken ? '✓ R se vysloví' : '— R se neozve';
    byId('example-tip').textContent = item.tip;
    byId('example-meaning').textContent = item.meaning;
    byId('example-audio').hidden = !item.recording;
    byId('example-reading').hidden = Boolean(item.recording);
    document.querySelectorAll('[data-example]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.example === item.id)));
    if (announce) byId('selection-status').textContent = word(item) + ', ' + item.target + ': ' + (item.spoken ? 'R se vysloví.' : 'R se neozve.');
  }
  function renderExamples() {
    const items = examples.filter(item => item.group === group);
    byId('example-list').replaceChildren(...items.map(item => {
      const button = document.createElement('button'), label = document.createElement('span'), target = document.createElement('small');
      button.type = 'button'; button.className = 'word-button'; button.dataset.example = item.id;
      button.setAttribute('aria-controls', 'example-panel');
      label.textContent = word(item); label.lang = 'en-GB'; target.textContent = item.target;
      button.append(label, target); button.addEventListener('click', () => select(item)); return button;
    }));
    select(items[0], false);
  }
  function startQuiz() {
    stopAudio();
    const base = examples.filter(item => item.group !== 'linking');
    queue = [...shuffle(base.filter(item => item.spoken)).slice(0, 4), ...shuffle(base.filter(item => !item.spoken)).slice(0, 4)];
    if (byId('include-linking').checked) queue.push(...examples.filter(item => item.group === 'linking'));
    queue = shuffle(queue); done = 0; score = 0; missed = [];
    byId('summary').hidden = true; byId('question-panel').hidden = false;
    nextQuestion(false);
  }
  function setMode(next) {
    stopAudio(); mode = next;
    byId('learn').hidden = mode !== 'learn'; byId('quiz').hidden = mode !== 'quiz';
    byId('learn-mode').setAttribute('aria-pressed', String(mode === 'learn'));
    byId('quiz-mode').setAttribute('aria-pressed', String(mode === 'quiz'));
    if (mode === 'quiz') startQuiz();
  }
  function nextQuestion(focus = true) {
    stopAudio();
    if (done === queue.length) {
      byId('question-panel').hidden = true; byId('summary').hidden = false;
      byId('round').textContent = 'Dokončeno';
      byId('final-score').textContent = score + ' / ' + queue.length;
      byId('summary-note').textContent = missed.length ? 'Zopakuj si: ' + missed.map(item => word(item) + ' (' + item.target.toLowerCase() + ')').join(', ') + '.' : 'Všechna rozhodnutí jsou správná. Teď si slova zkus říct nahlas bez českého drnčení.';
      byId('restart').focus(); return;
    }
    current = queue[done]; answered = false;
    byId('round').textContent = 'Otázka ' + (done + 1) + ' z ' + queue.length;
    byId('score').textContent = 'Správně ' + score + ' z ' + done;
    byId('question-target').textContent = 'Rozhoduješ o zvýrazněném R · ' + current.target;
    highlight(byId('question-word'), current);
    byId('question-meaning').textContent = current.meaning;
    byId('question-audio').hidden = !current.recording;
    byId('question-reading').hidden = Boolean(current.recording);
    byId('feedback').replaceChildren(); byId('next-question').hidden = true;
    answerButtons.forEach(button => {
      button.disabled = false; button.classList.remove('correct', 'incorrect');
      button.textContent = button.dataset.answer === 'yes' ? 'R vyslovím' : 'R vynechám';
    });
    if (focus) (current.recording ? byId('play-question') : answerButtons[0]).focus();
  }
  function answer(value) {
    if (answered) return;
    answered = true; done++;
    const right = value === current.spoken;
    if (right) score++; else missed.push(current);
    answerButtons.forEach(button => {
      button.disabled = true;
      const choice = button.dataset.answer === 'yes', good = choice === current.spoken;
      if (good || choice === value) {
        button.classList.add(good ? 'correct' : 'incorrect');
        const label = document.createElement('small'); label.textContent = good ? '✓ Správná odpověď' : '× Tvoje volba'; button.append(label);
      }
    });
    const title = document.createElement('strong'), transcription = document.createElement('p'), tip = document.createElement('p');
    title.textContent = (right ? 'Správně! ' : 'Tentokrát ') + (current.spoken ? 'R vyslovíš.' : 'R vynecháš.');
    transcription.className = 'ipa'; transcription.textContent = '/' + current.ipa + '/'; tip.textContent = current.tip;
    byId('feedback').replaceChildren(title, transcription, tip);
    byId('score').textContent = 'Správně ' + score + ' z ' + done;
    byId('next-question').textContent = done === queue.length ? 'Zobrazit výsledek →' : 'Další otázka →';
    byId('next-question').hidden = false; byId('next-question').focus();
  }
  document.querySelectorAll('[data-group]').forEach(button => button.addEventListener('click', () => {
    group = button.dataset.group;
    document.querySelectorAll('[data-group]').forEach(item => item.setAttribute('aria-pressed', String(item === button)));
    renderExamples();
  }));
  answerButtons.forEach(button => button.addEventListener('click', () => answer(button.dataset.answer === 'yes')));
  byId('learn-mode').onclick = () => setMode('learn'); byId('quiz-mode').onclick = () => setMode('quiz');
  byId('include-linking').onchange = startQuiz;
  byId('play-example').onclick = () => play(selected.recording);
  byId('play-question').onclick = () => play(current.recording);
  byId('play-r').onclick = () => play('r-sound'); byId('play-red').onclick = () => play('red');
  byId('speed').onchange = () => { audio.playbackRate = Number(byId('speed').value); };
  byId('next-question').onclick = () => nextQuestion();
  byId('restart').onclick = () => { startQuiz(); (current.recording ? byId('play-question') : answerButtons[0]).focus(); };
  window.addEventListener('pagehide', stopAudio);
  renderExamples(); byId('app').hidden = false;
})();
</script></body></html>
