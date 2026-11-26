<?php
declare(strict_types=1);

// Nastavení rozcestníku. Později stačí změnit ročník na 6, 7…
$rocnik = 5;
$nadpis = 'Co dnes procvičíme?';

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function kratkyText($value, string $fallback): string
{
    return is_string($value) && trim($value) !== '' ? trim($value) : $fallback;
}

function zacatekSouboru(string $path, int $limit): string
{
    $content = @file_get_contents($path, false, null, 0, $limit);
    return is_string($content) ? $content : '';
}

$predmety = [
    'Matematika' => ['znak' => '×', 'barva' => 'zelena'],
    'Čeština' => ['znak' => 'Aa', 'barva' => 'zluta'],
    'Angličtina' => ['znak' => 'Hi', 'barva' => 'modra'],
    'Přírodověda' => ['znak' => '✿', 'barva' => 'zelena'],
    'Vlastivěda' => ['znak' => '⌖', 'barva' => 'zluta'],
    'Informatika' => ['znak' => '</>', 'barva' => 'modra'],
    'Ostatní' => ['znak' => '✦', 'barva' => 'fialova'],
];

$pomucky = [];
$slozky = @scandir(__DIR__);
if (is_array($slozky)) {
    foreach ($slozky as $slozka) {
        // Pomocné a skryté složky ani symbolické odkazy do nabídky nepatří.
        if ($slozka === '' || $slozka[0] === '.' || $slozka[0] === '_') {
            continue;
        }
        $adresar = __DIR__ . DIRECTORY_SEPARATOR . $slozka;
        if (!is_dir($adresar) || is_link($adresar)) {
            continue;
        }
        $vstup = null;
        foreach (['index.php', 'index.html', 'index.htm'] as $kandidat) {
            $cesta = $adresar . DIRECTORY_SEPARATOR . $kandidat;
            if (is_file($cesta) && is_readable($cesta) && !is_link($cesta)) {
                $vstup = $kandidat;
                break;
            }
        }
        if ($vstup === null) {
            continue;
        }

        $meta = [];
        $metaCesta = $adresar . DIRECTORY_SEPARATOR . 'pomucka.json';
        if (is_file($metaCesta) && !is_link($metaCesta)) {
            $data = json_decode(zacatekSouboru($metaCesta, 16384), true);
            if (is_array($data)) {
                $meta = $data;
            }
        }
        if (($meta['skryt'] ?? false) === true) {
            continue;
        }

        $nazev = str_replace(['-', '_'], ' ', $slozka);
        // Čteme pouze zdrojový text, PHP jednotlivých pomůcek se zde nespouští.
        $zdroj = zacatekSouboru($adresar . DIRECTORY_SEPARATOR . $vstup, 65536);
        if (preg_match('~<title\b[^>]*>(.*?)</title>~is', $zdroj, $shoda)) {
            $titulek = trim(html_entity_decode(strip_tags($shoda[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            // Dynamické PHP titulky nelze zjistit bezpečně ze zdroje.
            if ($titulek !== '' && strpos($shoda[1], '<?') === false) {
                $nazev = $titulek;
            }
        }
        $nazev = kratkyText($meta['nazev'] ?? null, $nazev);

        // Pro již hotové převody délek funguje předmět a popis i bez JSONu.
        $jePrevod = preg_match('~převod|prevod|délk|delk|jednot~iu', $nazev . ' ' . $slozka) === 1;
        $predmet = kratkyText($meta['predmet'] ?? null, $jePrevod ? 'Matematika' : 'Ostatní');
        $vzhled = $predmety[$predmet] ?? $predmety['Ostatní'];
        $poradi = $meta['poradi'] ?? 100;
        $pomucky[] = [
            'nazev' => $nazev,
            'popis' => kratkyText($meta['popis'] ?? null, $jePrevod
                ? 'Posuň desetinnou čárku a prozkoumej převody jednotek.'
                : 'Otevři pomůcku a vyzkoušej si to.'),
            'predmet' => $predmet,
            'znak' => $vzhled['znak'],
            'barva' => $vzhled['barva'],
            'poradi' => is_int($poradi) || is_float($poradi) ? $poradi : 100,
            'odkaz' => './' . rawurlencode($slozka) . '/' . $vstup,
        ];
    }
}
usort($pomucky, static function (array $a, array $b): int {
    $poradi = $a['poradi'] <=> $b['poradi'];
    return $poradi !== 0 ? $poradi : strnatcasecmp($a['nazev'], $b['nazev']);
});
$pouzitePredmety = array_values(array_unique(array_column($pomucky, 'predmet')));
sort($pouzitePredmety, SORT_STRING);
$pocet = count($pomucky);
$pocetText = $pocet === 1 ? 'pomůcka k objevování' : ($pocet >= 2 && $pocet <= 4 ? 'pomůcky k objevování' : 'pomůcek k objevování');
?>
<!doctype html>
<html lang="cs">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="Jednoduché školní pomůcky. Zkoušej, objevuj a procvičuj vlastním tempem.">
<title>Školní pomůcky · <?= h((string) $rocnik) ?>. třída</title>
<style>
*{box-sizing:border-box}
:root{--ink:#203b32;--muted:#5c7064;--line:#c9cfbc;--paper:#fffefa;--green:#214b3c}
body{margin:0;min-height:100vh;color:var(--ink);background:#f7f4e9;background-image:linear-gradient(#41563809 1px,transparent 1px),linear-gradient(90deg,#41563809 1px,transparent 1px);background-size:24px 24px;font:17px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}
main{width:min(1060px,calc(100% - 40px));margin:auto}
.top{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:28px 0;border-bottom:1px solid var(--line)}
.brand{display:flex;align-items:center;gap:11px;font-weight:750;letter-spacing:-.02em}
.brand-icon{display:grid;place-items:center;width:34px;height:34px;border-radius:9px;background:var(--green);color:#fff9e5;font:700 23px Georgia,serif}
.grade{border:1px solid #aeba9c;background:#edf0df;border-radius:100px;padding:5px 14px;font-size:14px;font-weight:650;white-space:nowrap}
.intro{position:relative;padding:clamp(38px,7vw,76px) 0 30px}
.eyebrow{text-transform:uppercase;font-size:12px;font-weight:750;letter-spacing:.15em;color:var(--muted);margin:0 0 13px}
h1{font:700 clamp(39px,6.5vw,68px)/1.08 Georgia,serif;letter-spacing:-.045em;max-width:800px;margin:0 0 20px}
.lead{color:var(--muted);max-width:580px;margin:0;font-size:18px}
.tools{display:flex;align-items:center;flex-wrap:wrap;justify-content:space-between;gap:16px;margin:8px 0 25px}
.filters{display:flex;flex-wrap:wrap;gap:7px}
button,input{font:inherit}
.filter{cursor:pointer;padding:7px 14px;border:1px solid var(--line);border-radius:100px;background:var(--paper);color:var(--ink);font-size:14px}
.filter[aria-pressed=true]{background:var(--green);border-color:var(--green);color:white}
.search{width:min(100%,260px);padding:9px 13px;border:1px solid #b3bfaa;border-radius:9px;background:var(--paper);color:var(--ink);font-size:15px}
:focus-visible{outline:3px solid #2c7aac;outline-offset:4px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,280px),1fr));gap:19px}
.card{display:flex;flex-direction:column;min-height:265px;padding:26px;text-decoration:none;color:inherit;border:1px solid #b8c1ac;border-radius:17px;background:var(--paper);box-shadow:0 5px 0 #213e300b;transition:transform .15s,box-shadow .15s}
.card:hover{transform:translateY(-3px);box-shadow:0 8px 0 #213e3010;border-color:#718b72}
.card-head{display:flex;align-items:center;gap:12px;margin-bottom:23px}
.icon{display:grid;place-items:center;width:46px;height:46px;border-radius:12px;font-weight:650;font-size:24px;flex-shrink:0}
.zelena{background:#e4eddb;color:#275735}.zluta{background:#f6edc8;color:#7d591c}.modra{background:#e2edf1;color:#28627c}.fialova{background:#ede5f1;color:#775287}
.subject{font-size:12px;text-transform:uppercase;letter-spacing:.08em;font-weight:700;color:var(--muted);overflow-wrap:anywhere}
.card h2{font:700 27px/1.16 Georgia,serif;letter-spacing:-.025em;margin:0 0 11px;overflow-wrap:anywhere}
.card p{font-size:15px;color:var(--muted);margin:0 0 24px;overflow-wrap:anywhere}
.open{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:auto;font-size:14px;font-weight:700}
.arrow{font-size:22px;line-height:1}
.empty{padding:35px;border:1px dashed #aeba9c;border-radius:17px;background:#fffefa99;color:var(--muted)}
.empty h2{color:var(--ink);font:700 27px Georgia,serif;margin:0 0 10px}
.empty p{margin:0}
.foot{display:flex;flex-wrap:wrap;justify-content:space-between;gap:8px;margin-top:44px;padding:23px 0 28px;border-top:1px solid var(--line);font-size:13px;color:var(--muted)}
.foot p{margin:0}
.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
[hidden]{display:none!important}
@media(max-width:500px){main{width:calc(100% - 30px)}.top{padding:20px 0}.brand{font-size:15px}.grade{font-size:12px;padding:4px 10px}.intro{padding-top:37px}.tools{align-items:stretch}.search{width:100%}.card{min-height:240px;padding:23px}.foot{margin-top:32px}}
@media(prefers-reduced-motion:reduce){.card{transition:none}.card:hover{transform:none}}
</style>
</head>
<body>
<main>
<header class="top">
    <div class="brand"><span class="brand-icon" aria-hidden="true">š</span> Školní pomůcky</div>
    <span class="grade"><?= h((string) $rocnik) ?>. třída</span>
</header>
<section class="intro" aria-labelledby="heading">
    <p class="eyebrow">Malá domácí učebna</p>
    <h1 id="heading"><?= h($nadpis) ?></h1>
    <p class="lead">Vyber si pomůcku a zkus to po svém.<br>Posouvej, zkoumej, objevuj. Tady se můžeš splést.</p>
</section>
<?php if ($pocet > 0): ?>
<div class="tools" id="tools" hidden>
    <div class="filters" role="group" aria-label="Předmět">
        <button type="button" class="filter" data-subject="" aria-pressed="true">Všechno</button>
        <?php if (count($pouzitePredmety) > 1): ?>
        <?php foreach ($pouzitePredmety as $predmet): ?>
        <button type="button" class="filter" data-subject="<?= h($predmet) ?>" aria-pressed="false"><?= h($predmet) ?></button>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
    <label class="sr-only" for="search">Najdi pomůcku</label>
    <input type="search" class="search" id="search" placeholder="Najdi pomůcku…" autocomplete="off">
</div>
<section class="grid" id="cards" aria-label="Dostupné pomůcky">
<?php foreach ($pomucky as $pomucka): ?>
    <a class="card" href="<?= h($pomucka['odkaz']) ?>" data-subject="<?= h($pomucka['predmet']) ?>">
        <div class="card-head"><span class="icon <?= h($pomucka['barva']) ?>" aria-hidden="true"><?= h($pomucka['znak']) ?></span><span class="subject"><?= h($pomucka['predmet']) ?></span></div>
        <h2><?= h($pomucka['nazev']) ?></h2>
        <p><?= h($pomucka['popis']) ?></p>
        <span class="open">Jdeme na to <span class="arrow" aria-hidden="true">↗</span></span>
    </a>
<?php endforeach; ?>
</section>
<div class="empty" id="no-results" hidden><h2>Tady zatím nic není.</h2><p>Zkus jiné slovo nebo vyber jiný předmět.</p></div>
<p class="sr-only" id="search-status" role="status" aria-live="polite"></p>
<?php else: ?>
<section class="empty"><h2>První pomůcka už je na cestě.</h2><p>Brzy tu najdeš něco nového k procvičování.</p></section>
<?php endif; ?>
<footer class="foot"><p><?= $pocet ?> <?= h($pocetText) ?></p><p>Vlastním tempem. S chutí přijít věcem na kloub.</p></footer>
</main>
<script>
'use strict';
(() => {
    const tools = document.getElementById('tools');
    if (!tools) return;
    const search = document.getElementById('search');
    const cards = Array.from(document.querySelectorAll('.card'));
    const buttons = Array.from(document.querySelectorAll('.filter'));
    const normalize = value => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLocaleLowerCase('cs');
    const texts = cards.map(card => normalize(card.querySelector('h2').textContent + ' ' + card.querySelector('p').textContent + ' ' + card.dataset.subject));
    let subject = '';
    function filter() {
        const words = normalize(search.value.trim()).split(/\s+/).filter(Boolean);
        let visible = 0;
        cards.forEach((card, index) => {
            card.hidden = (subject !== '' && card.dataset.subject !== subject) || !words.every(word => texts[index].includes(word));
            if (!card.hidden) visible++;
        });
        document.getElementById('no-results').hidden = visible > 0;
        document.getElementById('search-status').textContent = 'Počet nalezených pomůcek: ' + visible;
    }
    buttons.forEach(button => button.addEventListener('click', () => {
        subject = button.dataset.subject;
        buttons.forEach(item => item.setAttribute('aria-pressed', String(item === button)));
        filter();
    }));
    search.addEventListener('input', filter);
    tools.hidden = false;
})();
</script>
</body>
</html>
