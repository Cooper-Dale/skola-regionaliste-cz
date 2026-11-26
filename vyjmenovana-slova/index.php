<!doctype html>
<html lang="cs"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Vyber písmeno a zopakuj si jeho řadu. Slova můžeš skrýt a postupně odkrývat.">
<title>Vyjmenovaná slova</title>
<style>
*{box-sizing:border-box}
:root{--ink:#203b32;--muted:#607164;--green:#214b3c;--paper:#fffefa;--line:#c4cdb9;--gold:#ffcf63}
body{margin:0;min-height:100vh;color:var(--ink);background:#f7f4e9;background-image:linear-gradient(#41563809 1px,transparent 1px),linear-gradient(90deg,#41563809 1px,transparent 1px);background-size:24px 24px;font:17px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif}
main{width:min(920px,calc(100% - 36px));margin:26px auto 36px}
.top{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:34px;font-size:14px}
.back{color:#41634e;text-underline-offset:4px}
.tag{font-size:12px;letter-spacing:.04em;padding:4px 11px;background:#e7eddb;border:1px solid #bdc7af;border-radius:30px;white-space:nowrap}
h1{font:700 clamp(40px,7vw,62px)/1.08 Georgia,serif;letter-spacing:-.045em;margin:0 0 12px}
.intro{max-width:680px;color:var(--muted);margin:0 0 22px}
.examples{display:flex;flex-wrap:wrap;align-items:center;gap:7px;margin-bottom:21px}
.examples>span{font-size:13px;color:var(--muted);margin-right:3px}
button,input,select{font:inherit;color:inherit}button{cursor:pointer}
.example{font-size:14px;border:1px solid var(--line);border-radius:30px;background:var(--paper);padding:5px 12px}
.panel{background:var(--paper);border:1px solid #b8c1ac;border-radius:18px;overflow:hidden;box-shadow:0 6px 0 #213e300c}
.fields{display:flex;gap:14px;align-items:end;padding:clamp(18px,4vw,29px)}
label{font-size:15px;font-weight:650;display:block}
.fields label:first-child{flex:1;min-width:0}
.fields input,.fields select{width:100%;display:block;font-size:24px;margin-top:6px;padding:10px 12px;border:1px solid #a5afa1;border-radius:9px;background:#fff}
:focus-visible{outline:3px solid #2c7aac;outline-offset:3px}
.board{background:var(--green);padding:25px clamp(18px,4vw,29px);color:#fff9e5}
.eyebrow{font-size:11px;text-transform:uppercase;letter-spacing:.14em;font-weight:700;margin:0 0 9px;color:#bfd4bc}
.equation{font:700 clamp(29px,6vw,45px)/1.25 Georgia,serif;letter-spacing:-.025em;overflow-wrap:anywhere;margin:0}
.hint{font-size:15px;color:#f8dda0;margin:11px 0 0;min-height:1.5em}
.controls,.explanation{padding:22px clamp(18px,4vw,29px) 25px}
.section-label{font-size:12px;letter-spacing:.09em;text-transform:uppercase;color:var(--muted);font-weight:700;margin:0 0 14px}
input[type=range]{width:100%;accent-color:#2a654d;cursor:pointer;min-height:32px}
.error{margin:0;padding:0 25px 22px;font-size:15px;color:#932e24}
.remember{display:flex;gap:13px;align-items:start;padding:18px 21px;margin:23px 0 0;background:#f5edcc;border:1px solid #dfd19d;border-radius:12px;font-size:15px}
.remember strong{color:#57451e}.remember p{margin:0}.remember .symbol{font:700 25px Georgia,serif;color:#8a6929}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
[hidden]{display:none!important}
@media(max-width:500px){.top{margin-bottom:25px;font-size:13px}.tag{font-size:11px;padding:4px 8px}.fields{gap:10px}.remember{padding:16px}}
@media(max-width:370px){main{width:calc(100% - 24px)}.tag{font-size:10px}.top{gap:7px;font-size:12px}.fields input,.fields select{font-size:20px;padding:9px}}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important;scroll-behavior:auto!important}}

.letters{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:8px;margin:0 0 22px}
.letter{min-height:54px;border:1px solid #b8c1ac;border-radius:10px;background:var(--paper);font:700 28px Georgia,serif;transition:transform .12s,background .12s}
.letter:hover{background:#eaf0de;transform:translateY(-2px)}
.letter[aria-pressed=true]{background:var(--green);border-color:var(--green);color:#fff9e5}
.board{display:flex;gap:22px;align-items:center}
.big-letter{font:700 86px/.9 Georgia,serif;color:var(--gold);min-width:66px;text-align:center}
.board h2{font:700 clamp(25px,4vw,34px)/1.15 Georgia,serif;letter-spacing:-.025em;margin:0}
.board .hint{font-size:14px;margin:9px 0 0}
.words{display:flex;flex-wrap:wrap;align-items:stretch;gap:10px;list-style:none;padding:25px clamp(18px,4vw,29px);margin:0}
.word{position:relative;display:flex;align-items:baseline;gap:9px;width:100%;min-height:57px;border:1px solid #c9d2be;border-radius:10px;background:#f6f8ee;padding:9px 14px;text-align:left;transition:background .12s,border-color .12s}
.word:hover{background:#e9f0dd;border-color:#8da17e}
.word-number{font-size:11px;color:#7f8d78;min-width:14px;align-self:center}
.word-text{font:600 clamp(21px,3.3vw,29px)/1.35 Georgia,serif;white-space:nowrap}
.word mark{background:#f5e5a6;color:inherit;border-radius:3px;padding:0 1px}
.word.is-hidden{background:#eef1e6;border-style:dashed}
.word.is-hidden .word-text{visibility:hidden}
.word.is-hidden::after{content:'•••';position:absolute;left:39px;right:14px;top:50%;transform:translateY(-50%);color:#8d9c7c;font-size:27px;letter-spacing:.2em;text-align:center}
.prefix-note{padding:0 clamp(18px,4vw,29px) 22px;margin:0;font-size:16px;color:var(--muted)}
.prefix-note strong{color:var(--ink)}
.memory{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;padding:17px clamp(18px,4vw,29px);border-top:1px solid var(--line)}
.actions{display:flex;flex-wrap:wrap;gap:7px}
.action{border:1px solid #b6c3a8;border-radius:8px;background:var(--paper);padding:8px 12px;font-size:14px}
.action:hover{background:#edf2e4}.action:disabled{cursor:default;opacity:.45}
.progress{font-size:13px;color:var(--muted);margin:0}
.paging{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:20px}
.paging button{border:1px solid #b8c1ac;background:var(--paper);border-radius:9px;padding:10px 14px;min-width:130px;font-size:15px}
.paging button:disabled{opacity:.4;cursor:default}
.position{font-size:13px;white-space:nowrap;color:var(--muted)}
.page-note{font-size:12px;color:var(--muted);margin:12px 0 0;text-align:center}
.more{margin-top:23px;border-top:1px solid var(--line);padding-top:17px;color:var(--muted);font-size:14px}
.more summary{cursor:pointer;color:#41634e;font-weight:600}.more p{margin:10px 0 0}
.source-note{font-size:12px;color:var(--muted);margin:22px 0 0}.source-note a{color:#41634e;text-underline-offset:3px}
@media(max-width:500px){.letters{gap:5px}.letter{min-height:47px;font-size:25px}.board{gap:14px}.big-letter{font-size:67px;min-width:48px}.word{padding:8px 10px;gap:7px;min-height:51px}.word-text{font-size:23px}.words{gap:8px}.word.is-hidden::after{left:31px}.paging button{font-size:13px;min-width:0;padding:9px 11px}.position{font-size:12px}}

</style></head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Čeština</span></nav>
<header><h1>Vyjmenovaná slova</h1><p class="intro">Vyber písmeno a zopakuj si jeho řadu. Slova můžeš skrýt a postupně odkrývat.</p></header>
<div class="letters" role="group" aria-label="Vyber písmeno">
<button type="button" class="letter" data-letter="B" aria-pressed="true" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po B">B</button>
<button type="button" class="letter" data-letter="L" aria-pressed="false" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po L">L</button>
<button type="button" class="letter" data-letter="M" aria-pressed="false" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po M">M</button>
<button type="button" class="letter" data-letter="P" aria-pressed="false" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po P">P</button>
<button type="button" class="letter" data-letter="S" aria-pressed="false" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po S">S</button>
<button type="button" class="letter" data-letter="V" aria-pressed="false" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po V">V</button>
<button type="button" class="letter" data-letter="Z" aria-pressed="false" aria-controls="letter-panel" aria-label="Vyjmenovaná slova po Z">Z</button>
</div>
<section class="panel" id="letter-panel" aria-labelledby="row-title">
<div class="board"><span class="big-letter" id="big-letter" aria-hidden="true">B</span><div><p class="eyebrow">Jedno písmeno, jedna řada</p><h2 id="row-title">Vyjmenovaná slova po B</h2><p class="hint" id="row-hint">Přečti si řadu nahlas a pak ji zkus zpaměti.</p></div></div>
<ol class="words" id="words" aria-label="Řada vyjmenovaných slov"></ol>
<p class="prefix-note" id="prefix-note" hidden>Po V píšeme y/ý také ve slovech s předponou <strong>vy-, vý-</strong>: například <strong>vyběhnout, výlet</strong>.</p>
<div class="memory"><div class="actions"><button type="button" class="action" id="hide-all">Skrýt všechna</button><button type="button" class="action" id="show-next">Odkrýt další</button><button type="button" class="action" id="show-all">Ukázat všechna</button></div><p class="progress" id="progress"></p></div>
</section>
<p class="sr-only" id="announcement" role="status" aria-live="polite" aria-atomic="true"></p>
<div class="paging" aria-label="Přepínání řad"><button type="button" id="previous">← Předchozí</button><span class="position" id="position">1 / 7</span><button type="button" id="next">Další →</button></div>
<p class="page-note">Kliknutím na slovo ho skryješ nebo odkryješ. Mezi písmeny přejdeš i šipkami ← →.</p>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><strong>Nejen vyjmenovaná, ale i příbuzná.</strong><br>Y/ý píšeme také ve slovech příbuzných, třeba <strong>bylina → bylinka</strong> nebo <strong>mlýn → mlynář</strong>.</p></aside>
<details class="more"><summary>Proč tu není F a proč může být řada v učebnici jiná?</summary><p>Po F nemáme domácí vyjmenovaná slova. Například <strong>fyzika</strong> je přejaté slovo.</p><p>Učebnice se mohou lišit výběrem i pořadím slov. Tady najdeš běžný školní výběr včetně jmen Přibyslav, Litomyšl a Ruzyně. Když se učíš řadu zpaměti do školy, řiď se i svou učebnicí.</p></details>
<noscript><p>Pro zobrazení řad a přepínání písmen zapni JavaScript.</p></noscript>
<p class="source-note">Pravopis ověřen podle <a href="https://prirucka.ujc.cas.cz/?id=100" target="_blank" rel="noopener noreferrer">Internetové jazykové příručky ÚJČ AV ČR</a>. Zvýrazněné y/ý patří k vybranému písmenu.</p>
</main>
<script>
'use strict';
(() => {
    // Školní výběr. Řady lze přizpůsobit konkrétní učebnici přímo zde.
    const rows = [
        {letter: 'B', words: ['být', 'bydlit', 'obyvatel', 'byt', 'příbytek', 'nábytek', 'dobytek', 'obyčej', 'bystrý', 'bylina', 'kobyla', 'býk', 'babyka', 'Přibyslav']},
        {letter: 'L', words: ['slyšet', 'mlýn', 'blýskat se', 'polykat', 'vzlykat', 'plynout', 'plýtvat', 'lysý', 'lýtko', 'lýko', 'lyže', 'pelyněk', 'plyš']},
        {letter: 'M', words: ['my', 'mýt', 'myslit (myslet)', 'mýlit se', 'hmyz', 'myš', 'hlemýžď', 'mýtit', 'zamykat', 'smýkat', 'dmýchat', 'chmýří', 'nachomýtnout se', 'mýto', 'mys', 'Litomyšl']},
        {letter: 'P', words: ['pýcha', 'pytel', 'pysk', 'netopýr', 'slepýš', 'pyl', 'kopyto', 'klopýtat', 'třpytit se', 'zpytovat', 'pykat', 'pýr', 'pýří', 'pýřit se']},
        {letter: 'S', words: ['syn', 'sytý', 'sýr', 'syrový', 'sychravý', 'usychat', 'sýkora', 'sýček', 'sysel', 'syčet', 'sypat']},
        {letter: 'V', words: ['vy', 'vykat', 'vysoký', 'výt', 'výskat', 'zvykat', 'žvýkat', 'vydra', 'výr', 'vyžle', 'povyk', 'výheň']},
        {letter: 'Z', words: ['brzy', 'jazyk', 'nazývat (se)', 'Ruzyně']}
    ];
    const byId = id => document.getElementById(id);
    const list = byId('words');
    const letterButtons = Array.from(document.querySelectorAll('[data-letter]'));
    let current = 0, shown = [], wordButtons = [];
    const announce = text => { byId('announcement').textContent = text; };
    function updateProgress() {
        const visible = shown.filter(Boolean).length;
        byId('progress').textContent = 'Zobrazeno ' + visible + ' z ' + shown.length;
        byId('hide-all').disabled = visible === 0;
        byId('show-all').disabled = visible === shown.length;
        byId('show-next').disabled = visible === shown.length;
    }
    function updateWord(index) {
        const button = wordButtons[index], visible = shown[index];
        button.classList.toggle('is-hidden', !visible);
        button.setAttribute('aria-pressed', String(visible));
        button.setAttribute('aria-label', visible ? 'Skrýt slovo ' + rows[current].words[index] : 'Odkrýt slovo číslo ' + (index + 1));
        button.querySelector('.word-text').setAttribute('aria-hidden', String(!visible));
    }
    function highlight(text, letter) {
        const span = document.createElement('span');
        span.className = 'word-text';
        let last = 0;
        for (const match of text.matchAll(new RegExp(letter + '([yý])', 'gi'))) {
            const position = match.index + 1;
            span.append(document.createTextNode(text.slice(last, position)));
            const mark = document.createElement('mark');
            mark.textContent = match[1];
            span.append(mark);
            last = position + 1;
        }
        span.append(document.createTextNode(text.slice(last)));
        return span;
    }
    function setLetter(index, {notify = true} = {}) {
        current = Math.max(0, Math.min(rows.length - 1, index));
        const row = rows[current];
        shown = row.words.map(() => true);
        wordButtons = [];
        list.replaceChildren();
        row.words.forEach((word, i) => {
            const item = document.createElement('li'), button = document.createElement('button');
            button.type = 'button'; button.className = 'word';
            const number = document.createElement('span');
            number.className = 'word-number';
            number.textContent = String(i + 1).padStart(2, '0');
            number.setAttribute('aria-hidden', 'true');
            button.append(number, highlight(word, row.letter));
            button.addEventListener('click', () => {
                shown[i] = !shown[i]; updateWord(i); updateProgress();
                announce(shown[i] ? 'Slovo ' + (i + 1) + ': ' + word : 'Slovo ' + (i + 1) + ' je skryté.');
            });
            item.append(button); list.append(item); wordButtons.push(button); updateWord(i);
        });
        byId('big-letter').textContent = row.letter;
        byId('row-title').textContent = 'Vyjmenovaná slova po ' + row.letter;
        byId('row-hint').textContent = row.letter === 'V' ? 'Nezapomeň ani na slova s předponou vy-, vý-.' : 'Přečti si řadu nahlas a pak ji zkus zpaměti.';
        byId('prefix-note').hidden = row.letter !== 'V';
        byId('position').textContent = (current + 1) + ' / ' + rows.length;
        byId('previous').disabled = current === 0;
        byId('next').disabled = current === rows.length - 1;
        letterButtons.forEach((button, i) => button.setAttribute('aria-pressed', String(i === current)));
        updateProgress();
        if (notify) announce('Vyjmenovaná slova po ' + row.letter + '. Počet slov: ' + row.words.length + '.');
    }
    letterButtons.forEach((button, i) => button.addEventListener('click', () => setLetter(i)));
    byId('previous').addEventListener('click', () => setLetter(current - 1));
    byId('next').addEventListener('click', () => setLetter(current + 1));
    byId('hide-all').addEventListener('click', () => {
        shown.fill(false); shown.forEach((_, i) => updateWord(i)); updateProgress();
        announce('Všechna slova jsou skrytá. Zkus je vyjmenovat a odkrývej postupně.');
    });
    byId('show-all').addEventListener('click', () => {
        shown.fill(true); shown.forEach((_, i) => updateWord(i)); updateProgress();
        announce('Všechna slova jsou zobrazená.');
    });
    byId('show-next').addEventListener('click', () => {
        const next = shown.indexOf(false);
        if (next === -1) return;
        shown[next] = true; updateWord(next); updateProgress();
        announce('Slovo ' + (next + 1) + ': ' + rows[current].words[next]);
    });
    document.addEventListener('keydown', event => {
        if (event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
        const node = event.target;
        if (node && (node.isContentEditable || /^(INPUT|TEXTAREA|SELECT)$/.test(node.tagName))) return;
        const direction = event.key === 'ArrowLeft' ? -1 : event.key === 'ArrowRight' ? 1 : 0;
        if (!direction) return;
        event.preventDefault();
        const destination = Math.max(0, Math.min(rows.length - 1, current + direction));
        if (destination !== current) setLetter(destination);
        letterButtons[current].focus();
    });
    setLetter(0, {notify: false});
})();
</script></body></html>
