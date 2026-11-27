<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="<?= htmlspecialchars($converter['intro'], ENT_QUOTES, 'UTF-8') ?>">
<title><?= htmlspecialchars($converter['title'], ENT_QUOTES, 'UTF-8') ?></title>
<?php require __DIR__ . '/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<style>
.scroll{overflow-x:auto;margin:16px 0}
#tape{display:flex;position:relative;width:max-content;margin:auto;padding:0 .14em .28em;font:650 clamp(22px,5vw,42px)/1.6 monospace}
.digit{width:.97em;text-align:center;border-bottom:2px solid #96b4a3}
.pad{color:#adc4b7}
#comma{position:absolute;bottom:.08em;left:0;color:var(--gold);line-height:1;font-size:1em;transition:transform .22s ease;font-weight:bold}
.scale{padding:0 1em}
.controls label{margin-bottom:8px}
.unit-mode{font-size:13px;color:var(--muted);margin:0 0 20px;display:flex;flex-wrap:wrap;align-items:center;gap:8px}
.converter-fields{flex-wrap:wrap}
.converter-fields label{min-width:0;flex:1 1 140px}
.converter-fields label:first-child{flex:1 1 140px}
.converter-fields label:first-child{flex:1 1 140px}
.converter-fields select{font-size:20px;max-width:100%}
.conversion-source{font-size:13px;color:var(--muted)}
.conversion-source a{color:inherit}
.scale{overflow-x:auto;padding-bottom:5px}
.scale input,.scale .ticks{min-width:290px}
</style>
</head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Matematika</span></nav>
<header><h1><?= htmlspecialchars($converter['title'], ENT_QUOTES, 'UTF-8') ?></h1><p class="intro"><?= htmlspecialchars($converter['intro'], ENT_QUOTES, 'UTF-8') ?></p></header>
<div class="examples" id="examples" aria-label="Příklady na vyzkoušení"></div>
<p class="unit-mode"><button type="button" class="example" id="unit-mode" aria-pressed="false" aria-controls="source other-target metric-controls">Další jednotky</button> <span id="mode-note">Teď procvičuješ metrické jednotky.</span></p>
<article class="panel">
<div class="fields converter-fields"><label><?= $converter['label'] ?><input id="length" inputmode="decimal" value="324" maxlength="16" autocomplete="off" aria-describedby="error" aria-invalid="false"></label>
<label>Jednotka<select id="source"></select></label><label id="other-target" hidden>Převeď na<select id="other-to"></select></label></div>
<p class="error" id="error" role="status" hidden>Zadej nezáporné číslo, třeba 324 nebo 3,24.</p>
<section class="board" aria-label="Výsledek převodu">
<p id="equation" class="equation" aria-live="polite"></p>
<div class="scroll" aria-hidden="true"><div id="tape"></div></div>
<p id="hint" class="hint"></p></section>
<footer class="controls" id="metric-controls"><label for="target">Převeď na</label><div class="scale">
<input type="range" id="target" min="0" max="6" step="1" value="5">
<div class="ticks" id="ticks"></div></div></footer>
</article>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p id="rule"></p></aside>
<p class="conversion-source" id="conversion-source" hidden>Převodní poměry: <a href="https://www.nist.gov/pml/special-publication-811/nist-guide-si-appendix-b-conversion-factors/nist-guide-si-appendix-b8">NIST – tabulka jednotek</a>.</p>
<noscript>Pro ovládání posuvníku zapni JavaScript.</noscript>
<?php require __DIR__ . '/footer.php'; ?>
</main>
<script id="converter-config" type="application/json"><?= json_encode($converter, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="../assets/converter.js?v=<?= filemtime(__DIR__ . '/../assets/converter.js') ?>"></script>
</body></html>
