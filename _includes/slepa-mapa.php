<?php
$baseMap = json_decode(file_get_contents(__DIR__ . '/../assets/mapa-ceska.json'), true);
$mapTitle = htmlspecialchars($map['title'], ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="cs"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="<?= htmlspecialchars($map['intro'], ENT_QUOTES, 'UTF-8') ?>">
<title><?= $mapTitle ?></title>
<?php require __DIR__ . '/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<style>
.map-modes{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.map-button{border:1px solid var(--line);border-radius:9px;background:var(--paper);padding:10px 14px;min-height:44px;font-size:15px}
.map-button[aria-pressed=true],.map-button.primary{background:var(--green);border-color:var(--green);color:var(--paper)}
.map-button:disabled{opacity:.5;cursor:default}
.map-board h2{font:700 clamp(25px,5vw,36px)/1.2 var(--font-heading);margin:0;overflow-wrap:anywhere}
.map-board .eyebrow{margin-bottom:8px}
.map-board .hint{margin-top:10px}
.map-topline{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.map-topline p{margin:0}
.map-tools{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;padding:12px 18px;border-bottom:1px solid var(--line)}
.map-tools label{display:flex;align-items:center;gap:8px;font-size:14px}
.map-tools input{width:18px;height:18px;accent-color:var(--green)}
.zoom-tools{display:flex;align-items:center;gap:6px}
.zoom-tools button{min-width:44px;padding:6px 10px}
.zoom-tools span{min-width:40px;text-align:center;font-size:13px}
.map-window{overflow:auto;background:#eef2e8;max-height:650px;overscroll-behavior:contain}
.school-map{display:block;width:100%;height:auto;max-width:none;touch-action:pan-x pan-y}
.country{fill:var(--paper);stroke:#70876c;stroke-width:2;stroke-linejoin:round}
.map-neighbour{font-size:19px;fill:var(--muted);letter-spacing:1px}
.compass{fill:var(--ink);font-size:18px;font-weight:700}
.map-feature{cursor:pointer;outline:none}
.feature-shape{stroke-linejoin:round;stroke-linecap:round;transition:fill .15s,stroke .15s}
.map-feature[data-kind=river] .feature-shape{fill:none;stroke:#448ca4;stroke-width:3.5}
.map-feature[data-kind=mountain] .feature-shape{fill:#d9dfc2;stroke:#7c8b60;stroke-width:1.5}
.map-feature[data-kind=park] .feature-shape{fill:#aacda0;stroke:#487c49;stroke-width:2}
.map-feature[data-kind=region] .feature-shape{fill:#e2e9d7;fill-rule:evenodd;stroke:#71816b;stroke-width:1.8}
.map-feature.is-selected[data-kind=region] .feature-shape,.map-feature.is-correct[data-kind=region] .feature-shape{fill:#9cbb7d}
.feature-hit{fill:none;stroke:transparent;stroke-width:20;pointer-events:stroke}
.feature-marker{fill:var(--paper);stroke:var(--green);stroke-width:2}
.city-marker-leader{fill:none;stroke:var(--green);stroke-width:1.3}
.city-location-dot{fill:var(--green)}
.feature-number{fill:var(--ink);font:700 21px var(--font-body);text-anchor:middle;dominant-baseline:central;pointer-events:none}
.map-feature.is-selected .feature-shape,.map-feature.is-correct .feature-shape{stroke:var(--green);stroke-width:5}
.map-feature.is-selected[data-kind=mountain] .feature-shape,.map-feature.is-selected[data-kind=park] .feature-shape,
.map-feature.is-correct[data-kind=mountain] .feature-shape,.map-feature.is-correct[data-kind=park] .feature-shape{fill:#9cbb7d}
.map-feature.is-selected .feature-marker,.map-feature.is-correct .feature-marker{fill:var(--gold);stroke-width:3}
.map-feature.is-wrong .feature-marker{fill:#f4c9b9;stroke:#883b28;stroke-width:3;stroke-dasharray:5 3}
.map-feature.is-wrong .feature-shape{stroke:#883b28;stroke-dasharray:7 4}
.map-feature:focus-visible .feature-marker{stroke:#2c7aac;stroke-width:6}
.map-feature:focus-visible .feature-shape{stroke:#2c7aac;stroke-width:6}
.map-label{font:650 19px var(--font-body);fill:var(--ink);paint-order:stroke;stroke:var(--paper);stroke-width:6;stroke-linejoin:round;pointer-events:none;text-anchor:middle}
.map-label-layer{pointer-events:none}
.map-window.naming .map-feature:not(.is-selected):not(.is-wrong):not(.is-correct){opacity:.35}
.map-caption{font-size:13px;color:var(--muted);margin:0;padding:12px 18px;border-top:1px solid var(--line)}
.map-study,.map-answer{padding:20px clamp(18px,4vw,29px);border-top:1px solid var(--line)}
.map-study h3{font:700 25px var(--font-heading);margin:0 0 7px}
.map-study p{margin:0}
.map-study-list{display:flex;flex-wrap:wrap;gap:7px;margin-top:16px}
.map-study-list button{font-size:14px;min-height:44px;text-align:left}
.map-study-list button[aria-pressed=true]{border:2px solid var(--green);background:#e8efdc;color:var(--ink)}
.map-answers{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
.map-answers .map-button{text-align:left;overflow-wrap:anywhere}
.map-answers .chosen-wrong{border:2px dashed #883b28}
.map-answers .chosen-correct{border:2px solid var(--green);background:#e3eed7}
.map-answers.number-answers{grid-template-columns:repeat(auto-fit,minmax(44px,1fr))}
.map-answers.number-answers .map-button{text-align:center;padding:10px 5px}
.map-label-leader{stroke:#7c8b60;stroke-width:1.2;fill:none}
.map-actions{display:flex;flex-wrap:wrap;gap:8px;margin-top:15px}
.map-feedback{font-size:16px;margin:0;white-space:pre-line}
.map-feedback:not(:empty){margin-top:16px;padding:12px 14px;border-left:4px solid var(--green);background:#eef3e5}
.map-result{margin-top:20px;padding:24px}
.map-result h2{font:700 31px var(--font-heading);margin:0 0 10px}
.map-result p{margin:10px 0}
.map-result ul{padding-left:22px}
.map-sources{font-size:13px;color:var(--muted);margin-top:24px}
.map-sources summary{cursor:pointer;font-weight:650}
.map-sources a{color:inherit;text-underline-offset:3px}
.map-sources p{margin:9px 0}
.place-details{margin:14px 0 0;display:grid;grid-template-columns:minmax(100px,180px) minmax(0,1fr);gap:8px 14px;font-size:15px}
.place-details dt{font-weight:700}.place-details dd{margin:0;overflow-wrap:anywhere}
.detail-note,.detail-sources{font-size:13px;color:var(--muted);margin:12px 0 0!important}
.detail-sources a{color:inherit;text-underline-offset:3px}
.city-selection{padding:16px 20px;margin:0 0 18px}
.city-selection summary{cursor:pointer;font-weight:700}
.city-selection .map-actions{margin:12px 0}
.city-search{display:block;width:100%;margin:12px 0;padding:10px 12px;border:1px solid var(--line);border-radius:9px;background:var(--paper);font-size:16px}
.city-checks{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:4px 12px;max-height:300px;overflow:auto;padding:5px}
.city-checks label{display:flex;align-items:center;gap:9px;min-height:44px;font-size:14px;font-weight:500}
.city-checks input{width:18px;height:18px;accent-color:var(--green);flex-shrink:0}
.city-selection p{font-size:14px;color:var(--muted);margin:10px 0}
@media(max-width:600px){.city-checks{grid-template-columns:repeat(2,minmax(0,1fr))}.place-details{grid-template-columns:1fr;gap:3px}.place-details dd{margin-bottom:8px}}
@media(max-width:500px){.map-modes{gap:6px}.map-modes button{flex:1 1 130px}.map-answers{grid-template-columns:1fr}.map-label{font-size:22px}.map-tools{padding:10px 12px}.map-study-list{max-height:230px;overflow:auto}.map-neighbour{font-size:21px}}
</style></head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">5. třída · Vlastivěda</span></nav>
<header><h1><?= $mapTitle ?></h1><p class="intro"><?= htmlspecialchars($map['intro'], ENT_QUOTES, 'UTF-8') ?></p></header>
<?php if (!empty($map['selectable'])): ?>
<details class="panel city-selection" id="city-selection"><summary id="city-selection-summary">Vyber města k učení a procvičování</summary>
<p>Zaškrtni města podle své učebnice. Použití výběru začne nové učení. Výběr si tento prohlížeč zapamatuje.</p>
<div class="map-actions"><button type="button" class="map-button" id="select-regional">Krajská města</button><button type="button" class="map-button" id="select-all">Všechna</button><button type="button" class="map-button" id="select-none">Žádná</button></div>
<label for="city-search">Najdi město ve výběru</label><input type="search" class="city-search" id="city-search" placeholder="Název města…" autocomplete="off">
<div class="city-checks" id="city-checks" role="group" aria-label="Města zařazená do procvičování"></div>
<p id="selection-count" role="status" aria-live="polite"></p><p id="selection-empty" hidden>Vyber alespoň jedno město.</p>
<button type="button" class="map-button primary" id="apply-selection">Použít výběr</button>
</details>
<?php endif; ?>
<div class="map-modes" role="group" aria-label="Jak chceš pracovat?">
<button type="button" class="map-button" data-mode="study" aria-pressed="true">Učím se</button>
<button type="button" class="map-button" data-mode="find" aria-pressed="false">Najdi na mapě</button>
<button type="button" class="map-button" data-mode="name" aria-pressed="false">Poznej název</button>
</div>
<section class="panel" aria-labelledby="map-question">
<div class="board map-board"><div class="map-topline"><p class="eyebrow" id="map-phase">Prozkoumej mapu</p><p class="eyebrow" id="map-progress"></p></div><h2 id="map-question" tabindex="-1">Vyber místo na mapě</h2><p class="hint" id="map-instruction">Klikni na značku nebo název pod mapou a přečti si, co ti pomůže si místo zapamatovat.</p></div>
<div class="map-tools"><label id="map-label-control"><input type="checkbox" id="map-labels">Ukázat všechny názvy</label><div class="zoom-tools" aria-label="Zvětšení mapy"><button type="button" class="map-button" id="zoom-out" aria-label="Oddálit mapu">−</button><span id="zoom-level">100 %</span><button type="button" class="map-button" id="zoom-in" aria-label="Přiblížit mapu">+</button><button type="button" class="map-button" id="zoom-reset">Celá mapa</button></div></div>
<div class="map-window" id="map-window" tabindex="0" role="region" aria-label="Mapa Česka; po přiblížení ji můžeš posouvat">
<svg class="school-map" id="school-map" viewBox="<?= $baseMap['viewBox'] ?>" role="group" aria-label="Slepá mapa Česka" xmlns="http://www.w3.org/2000/svg">
<defs><clipPath id="country-clip"><path d="<?= $baseMap['outline'] ?>"/></clipPath></defs>
<path class="country" d="<?= $baseMap['outline'] ?>"/>
<g aria-hidden="true"><text class="map-neighbour" x="85" y="105">Německo</text><text class="map-neighbour" x="655" y="95">Polsko</text><text class="map-neighbour" x="410" y="550">Rakousko</text><text class="map-neighbour" x="765" y="485">Slovensko</text><g class="compass" transform="translate(865 40)"><text x="0" y="0" text-anchor="middle">S</text><path d="M0 10L-7 32L0 27L7 32Z"/></g></g>
<g id="map-features"></g><g class="map-label-layer" id="map-label-layer" aria-hidden="true"></g>
</svg></div>
<p class="map-caption">Čísla označují místa pro výběr. Mapu si můžeš přiblížit a posouvat. Značky lze vybrat i klávesami Tab a Enter.</p>
<section class="map-study" id="map-study" aria-label="Učení"><h3 id="place-name">Kde začít?</h3><p id="place-fact" role="status" aria-live="polite">Vyber si jedno místo. Pak si zkus vybavit, kde leží, a přejdi na zkoušení.</p><div id="place-details"></div><div class="map-study-list" id="map-study-list" aria-label="Místa k prozkoumání"></div></section>
<section class="map-answer" id="map-answer" aria-label="Tvoje odpověď" hidden>
<div class="map-answers" id="map-answers"></div>
<p id="map-hint" role="status" aria-live="polite" hidden></p>
<p class="map-feedback" id="map-feedback" role="status" aria-live="polite" aria-atomic="true"></p>
<div id="answer-details"></div>
<div class="map-actions"><button type="button" class="map-button" id="give-hint">Nápověda</button><button type="button" class="map-button" id="show-answer">Nevím, ukázat</button><button type="button" class="map-button primary" id="next-question" hidden>Další otázka</button></div>
</section>
</section>
<section class="panel map-result" id="map-result" aria-labelledby="result-heading" hidden><h2 id="result-heading" tabindex="-1">Hotovo!</h2><p id="result-score"></p><p id="result-message"></p><ul id="result-mistakes"></ul><div class="map-actions"><button type="button" class="map-button primary" id="retry-mistakes">Zopakovat, co nevyšlo</button><button type="button" class="map-button" id="restart-quiz">Nové celé kolo</button><button type="button" class="map-button" id="back-study">Zpátky k učení</button></div></section>
<aside class="remember"><span class="symbol" aria-hidden="true">!</span><p><?= htmlspecialchars($map['rule'], ENT_QUOTES, 'UTF-8') ?><br>Za správnou odpověď bez pomoci počítáme jen první pokus. Nápověda ani „Nevím“ nevadí — tato místa si pak můžeš zopakovat.</p></aside>
<details class="map-sources"><summary>O mapě a zdrojích</summary>
<p>Výběr učiva odpovídá základní orientaci v Česku. Mapa zobrazuje vybrané objekty a zjednodušené obrysy. Číslo je orientační značka; u řek a oblastí můžeš vybrat i samotný průběh nebo plochu. Nejde o přesnou turistickou mapu.</p>
<p>Obrys státu: <a href="https://www.naturalearthdata.com/about/terms-of-use/">Natural Earth, public domain</a>. Města: © <a href="https://ags.cuzk.gov.cz/arcgis/rest/services/GEONAMES/Geonames/MapServer">ČÚZK – Geonames</a>. Řeky: © <a href="https://www.dibavod.cz/27/struktura-dibavod.html">VÚV TGM – DIBAVOD, A02</a>. Kraje: © <a href="https://gis.nature.cz/arcgis/rest/services/Aplikace/SpravCleneni/MapServer/0">ČÚZK, prostřednictvím AOPK ČR</a>. Pohoří a národní parky: © <a href="https://data.nature.cz/">AOPK ČR</a>. Data ČÚZK a AOPK: <a href="https://creativecommons.org/licenses/by/4.0/deed.cs">CC BY 4.0</a>; upraveno pro školní zobrazení (výběr, sloučení a zjednodušení geometrií). Podklady ověřeny 27. 11. 2026.</p>
<p><a href="https://www.dibavod.cz/24/charakteristiky-toku-a-povodi-cr.html">Charakteristiky řek</a> · <a href="https://aopk.gov.cz/cs/velkoplosna-zvlaste-chranena-uzemi">Přehled národních parků</a> · <a href="https://gis.nature.cz/arcgis/rest/services/PrirodniPomery/Geomorfologie/MapServer">Geomorfologické členění</a></p>
</details>
<noscript><p>Pro učení a zkoušení na mapě zapni JavaScript.</p></noscript>
<?php require __DIR__ . '/footer.php'; ?>
</main>
<script id="map-config" type="application/json"><?= json_encode($map, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="../assets/slepa-mapa.js?v=<?= filemtime(__DIR__ . '/../assets/slepa-mapa.js') ?>"></script>
</body></html>
