# Grafika a soubory projektu

Projekt [Skolní pomůcky](https://chatgpt.com/g/g-p-6b080927c0288191a774b0978b040258/project) · standard 3 · 26. 11. 2026.

## Dosavadní zdroje

| Součást | Soubor | Umístění na webu |
| --- | --- | --- |
| Automatický rozcestník | [skola-rozcestnik.zip](https://chatgpt.com/library?file_id=libfile_0308f54fd6a88191bcec602e1624e07f&account_id=285bae26-003f-4a9b-8f9a-530b451b8dd3) | `/index.php` |
| Aktualizované délky | [prevody-delek.zip](https://chatgpt.com/library?file_id=libfile_8c76fb97b5c08191aa4a89025b5cfdeb&account_id=285bae26-003f-4a9b-8f9a-530b451b8dd3) | zamýšlené `/delky/` |
| Čas | [prevody-casu.zip](https://chatgpt.com/library?file_id=libfile_eb537889e2c881918d1692159a366fc8&account_id=285bae26-003f-4a9b-8f9a-530b451b8dd3) | zamýšlené `/cas/` |
| Vyjmenovaná slova | `vyjmenovana-slova.zip` – aktuální soubor vyhledat podle názvu | `/vyjmenovana-slova/` |
| Anglická výslovnost | aktuální složka `anglictina-vyslovnost/` v repozitáři, včetně `audio/` a `zvuky.json` | `/anglictina-vyslovnost/` |
| Anglické R | aktuální složka `anglicke-r/` v repozitáři, včetně `audio/`, `cviceni.json` a `nahravky.json` | `/anglicke-r/` |

Odkazy vedou na uložené soubory, nikoli na důkaz jejich nahrání do projektu nebo na hosting. Pro samostatnou práci v novém projektu přidej tyto soubory i mezi jeho soubory. Před úpravou vždy otevři aktuální verzi. Skutečný název složky s délkami ověř, pokud jej uživatel mezitím změnil.

Délky i čas mají návrat na rozcestník a štítek „5. třída · Matematika“. Všechny aktuální stránky načítají společný styl `assets/common.css`. Odkazy na starší balíčky výše jsou archivní; aktuální zdrojové soubory jsou v tomto repozitáři.

Vyjmenovaná slova mají předmět Čeština a pořadí 30. Zobrazují vždy jednu řadu B/L/M/P/S/V/Z a umožňují skrýt všechna slova, odkrývat po jednom i přepínat šipkami. Školní výběr je ověřen podle [Internetové jazykové příručky ÚJČ](https://prirucka.ujc.cas.cz/?id=100); řady mohou být v konkrétní učebnici uspořádané jinak.

## Volitelný kostičkový vzhled

Na všech stránkách je nad navigací společný přepínač **Vzhled: Papír / Kostičky · Minecraft**. Papír je výchozí. Volbu si pamatuje místní úložiště `skola-theme`; při zakázaném úložišti funguje přepnutí po dobu návštěvy stránky. Bez JavaScriptu zůstává původní vzhled a ovládání je skryté.

Vlastní alternativní styl je v `assets/minecraft.css`, omezený atributem `html[data-theme="minecraft"]`. Používá hranaté panely, travnatě zelené hrany, jemné blokové pozadí, plastická tlačítka a místní neproporcionální písmo nadpisů. Běžný text zůstává dobře čitelný. Nemění geometrii SVG ani barevné rozlišení správných odpovědí a nápovědy. Neobsahuje převzaté herní textury, loga ani fonty.

Načtení zajišťuje `_includes/theme.php` přes existující společný head include `_includes/favicon.php`. `assets/theme.js` nastaví uloženou volbu ještě v hlavičce, po načtení přesune ovládání ze společné patičky nad navigaci a synchronizuje otevřené panely prohlížeče. Odkazy na oba soubory mají `filemtime`. Základní vzhled přepínače patří do `assets/common.css`; jeho obsah do `_includes/footer.php`. Při nasazování přenes všechny uvedené soubory společně.

# Společný vzhled

Verze 3 · 26. 11. 2026. Navazovat na převody délek a času. Jediný aktuální zdroj společných stylů je **assets/common.css**. Rozcestník i všechny pomůcky jej načítají odkazem; společné CSS nekopíruj do stránek. Vlastní styly rozcestníku a specifické nákresy nebo ovládání pomůcek zůstávají v jejich `<style>`. Výchozí kostra je níže v tomto dokumentu.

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

## Načtení společného CSS

Pomůcka v přímé podsložce načítá společný soubor takto:

```php
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
```

Rozcestník v kořeni používá `assets/common.css` a `__DIR__ . '/assets/common.css'`. PHP připojí čas poslední změny jako verzi, aby prohlížeč po aktualizaci načetl nové CSS. Stránky proto musí obsluhovat PHP server.

Barvy a hlavní rozměry jsou proměnné v `:root` v `assets/common.css`: například `--green`, `--paper`, `--background`, `--content-width`, `--page-gutter`, `--panel-radius`, `--font-body` a `--font-heading`. Změna společného vzhledu patří sem. Rozcestník má vlastní šířku obsahu a rozložení, ostatní prvky sdílí s pomůckami.

Používej společné třídy `.panel`, `.fields`, `.board`, `.equation`, `.hint`, `.controls`, `.error`, `.remember`, `.examples` a `.example`. ID mohou zůstat kvůli ovládání JavaScriptem. Do lokálního `<style>` přidej pouze konkrétní nákresy a prvky dané pomůcky.

Při prvním přechodu nahraj `assets/common.css` i všechny čtyři upravené indexy současně. Při dalších změnách společného stylu stačí nahrát CSS; při přidání pomůcky její složku, pokud už je společné CSS na webu. Automatické nasazení z Gitea zahrne také složku `assets/`.

## Společná patička

Text patičky je pouze v **_includes/footer.php**; vzhled tříd `.site-footer`, `.site-footer-row` a `.site-footer-dedication` je v **assets/common.css**. Všechny stránky sdílí motto „Vlastním tempem. S chutí přijít věcem na kloub.“ a věnování „pro Radku s láskou Cooper 2026“. Rozcestník navíc předává počet pomůcek přes `$footerSummary`; ostatní stránky mají místo něj „Školní pomůcky“.

Ve druhém řádku je vlevo podtržený odkaz „Zrcadlo zdrojového kódu na GitHubu“ na https://github.com/Cooper-Dale/skola-regionaliste-cz a vpravo věnování. Odkaz přebírá barvu patičky. Na úzkých displejích se řádek přirozeně zalomí a věnování se zarovná vlevo.

Patičku načti na konci obsahu, těsně před `</main>`:

```php
<?php require __DIR__ . '/../_includes/footer.php'; ?>
```

V kořenovém indexu použij `__DIR__ . '/_includes/footer.php'`. Složku `_includes/` musíš nahrát společně s upravenými stránkami. Automatický rozcestník složky začínající podtržítkem ignoruje a nasazovací balíček ji zahrnuje. Poznámky nebo zdroje ke konkrétní pomůcce patří před společnou patičku.

## Favicon

Společná ikona je světlé stylizované š na zeleném zaobleném čtverci. Zdroj je **favicon.svg** v kořeni webu. **favicon.ico** je odvozená verze pro starší prohlížeče (16, 32, 48 a 64 px); při změně SVG obnov také ICO. Obě varianty načítá společný soubor **_includes/favicon.php**, včetně verze podle času změny.

Do `<head>` nové pomůcky přidej `<?php require __DIR__ . '/../_includes/favicon.php'; ?>`. V kořenovém indexu použij `__DIR__ . '/_includes/favicon.php'`. Všechny stránky tak sdílí jednu ikonu i definici jejích odkazů.

## Výchozí kostra stránky

Zástupné tokeny nahraď podle zadání. Před předáním je nutné nahradit stav přípravy skutečnou funkční pomůckou.

```html
<!doctype html>
<html lang="cs"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<meta name="description" content="@@DESCRIPTION@@">
<title>@@TITLE@@</title>
<?php require __DIR__ . '/../_includes/favicon.php'; ?>
<link rel="stylesheet" href="../assets/common.css?v=<?= filemtime(__DIR__ . '/../assets/common.css') ?>">
<!-- Volitelný <style> pouze pro prvky této pomůcky. -->
</head>
<body><main>
<nav class="top" aria-label="Navigace"><a class="back" href="../">← Všechny pomůcky</a><span class="tag">@@GRADE@@. třída · @@SUBJECT@@</span></nav>
<header><h1>@@TITLE@@</h1><p class="intro">@@DESCRIPTION@@</p></header>
<!-- Nahraď pracovní stav skutečným zadáním, interakcí a vysvětlením. -->
<section class="panel"><div class="explanation"><h2>Pomůcka se připravuje</h2><p>Brzy si tady vyzkoušíš něco nového.</p></div></section>
<?php require __DIR__ . '/../_includes/footer.php'; ?>
</main></body></html>
```
