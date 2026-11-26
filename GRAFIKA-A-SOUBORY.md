# Grafika a soubory projektu

Projekt [Skolní pomůcky](https://chatgpt.com/g/g-p-6b080927c0288191a774b0978b040258/project) · standard 1 · 26. 11. 2026.

## Dosavadní zdroje

| Součást | Soubor | Umístění na webu |
| --- | --- | --- |
| Automatický rozcestník | [skola-rozcestnik.zip](https://chatgpt.com/library?file_id=libfile_0308f54fd6a88191bcec602e1624e07f&account_id=285bae26-003f-4a9b-8f9a-530b451b8dd3) | `/index.php` |
| Aktualizované délky | [prevody-delek.zip](https://chatgpt.com/library?file_id=libfile_8c76fb97b5c08191aa4a89025b5cfdeb&account_id=285bae26-003f-4a9b-8f9a-530b451b8dd3) | zamýšlené `/delky/` |
| Čas | [prevody-casu.zip](https://chatgpt.com/library?file_id=libfile_eb537889e2c881918d1692159a366fc8&account_id=285bae26-003f-4a9b-8f9a-530b451b8dd3) | zamýšlené `/cas/` |
| Vyjmenovaná slova | `vyjmenovana-slova.zip` – aktuální soubor vyhledat podle názvu | `/vyjmenovana-slova/` |

Odkazy vedou na uložené soubory, nikoli na důkaz jejich nahrání do projektu nebo na hosting. Pro samostatnou práci v novém projektu přidej tyto soubory i mezi jeho soubory. Před úpravou vždy otevři aktuální verzi. Skutečný název složky s délkami ověř, pokud jej uživatel mezitím změnil.

Starší čas má návrat na rozcestník a štítek „Matematika · Čas“, zatím bez ročníku. Při příští úpravě času použij standardní ročníkovou hlavičku. Aktuální délky už mají „5. třída · Matematika“.

Vyjmenovaná slova mají předmět Čeština a pořadí 30. Zobrazují vždy jednu řadu B/L/M/P/S/V/Z a umožňují skrýt všechna slova, odkrývat po jednom i přepínat šipkami. Školní výběr je ověřen podle [Internetové jazykové příručky ÚJČ](https://prirucka.ujc.cas.cz/?id=100); řady mohou být v konkrétní učebnici uspořádané jinak.

# Společný vzhled

Verze 1 · 26. 11. 2026. Navazovat na převody délek a času. Přesné společné styly: `assets/base.css`; kostra: `assets/template.php`. CSS vkládat přímo do stránky pro samostatné nahrávání pomůcek.

| Prvek | Hodnota |
| --- | --- |
| Papír / mřížka | `#f7f4e9`; 24 × 24 px, linky `#41563809` |
| Karta / okraj | `#fffefa` / `#b8c1ac` |
| Hlavní / vedlejší text | `#203b32` / `#607164` |
| Výsledková tabule / text | `#214b3c` / `#fff9e5` |
| Čárka a zvýraznění | `#ffcf63` |
| Oddělovače | `#c4cdb9` |
| Připomenutí: pozadí / okraj / text | `#f5edcc` / `#dfd19d` / `#57451e` |
| Zaostření | 3 px `#2c7aac`, odsazení 3 px |
| Obsah | max. 920 px, mezera od kraje 18 px |
| Nadpis | Georgia, tučný, 40–62 px podle šířky |
| Běžný text | systémové bezpatkové písmo, 17 px, řádkování 1,5 |
| Zaoblení | karta 18 px, pole 9 px, štítky a příklady jako pilulky |

## Pořadí prvků

1. Navigace: vlevo `← Všechny pomůcky` (`../`), vpravo ročník a předmět.
2. Název a krátký popis činnosti pro dítě.
3. Volitelné příklady na jedno kliknutí.
4. Světlá karta s označenými vstupy a zelenou tabulí výsledku.
5. Postup, rozklad nebo nákres s textovou interpretací.
6. Žluté připomenutí pravidla či časté chyby.

Používat pole obvykle 22–24 px, viditelné popisky a okamžitou aktualizaci výsledku. Posuvníky doplnit popsanými polohami a `aria-valuetext`. Aktivní volby označit i významově, ne jen barvou. Při šířce 360 px části skládat pod sebe; lokální posuv číselného pásku je přípustný. Vypnout přechody při omezeném pohybu. Nepřidávat dekorace soutěžící s výpočtem, vzdálené fonty nebo fotografie na pozadí.

## Metadata každé nové pomůcky

```json
{
  "nazev": "Zlomky",
  "popis": "Porovnej části celku.",
  "predmet": "Matematika",
  "poradi": 30,
  "skryt": false
}
```

Ulož jako UTF-8 `pomucka.json` vedle indexu. `skryt: true` jen schová odkaz. Předměty s vlastním vzhledem: Matematika, Čeština, Angličtina, Přírodověda, Vlastivěda, Informatika, Ostatní.

## Společné CSS

Vlož přímo do `<style>` jednotlivé stránky. Styly pro konkrétní nákres nebo ovládání přidej za tento základ.

```css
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
```

## Výchozí kostra stránky

Zástupné tokeny doplní generátor ve skillu. Před předáním je nutné nahradit stav přípravy skutečnou funkční pomůckou.

```html
<!doctype html>
<html lang="cs"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="@@DESCRIPTION@@">
<title>@@TITLE@@</title>
<style>
@@CSS@@
</style></head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">@@GRADE@@. třída · @@SUBJECT@@</span></nav>
<header><h1>@@TITLE@@</h1><p class="intro">@@DESCRIPTION@@</p></header>
<!-- Nahraď pracovní stav skutečným zadáním, interakcí a vysvětlením. -->
<section class="panel"><div class="explanation"><h2>Pomůcka se připravuje</h2><p>Brzy si tady vyzkoušíš něco nového.</p></div></section>
</main></body></html>
```
