# Rozcestník školních pomůcek

## Nahrání na WEDOS

1. Nahraj složku `assets/` se společným souborem `common.css` a složku `_includes/` se společnou patičkou `footer.php`. Při přechodu na společný vzhled a patičku nahraj také aktualizované indexy všech pomůcek.
2. Nahraj `index.php` z tohoto balíčku přímo do kořene FTP účtu (`/`), který odpovídá kořeni webu **skola.regionaliste.cz**. Nevkládej jej do další složky `www/`. Pokud tam máš starý index, nejdřív si ho zazálohuj. Nenechávej vedle něj jiný výchozí `index.html`, který by server mohl načíst přednostně.
3. Každou pomůcku dej do vlastní podsložky, například `delky/index.php`. Pokud máš převody délek nyní v kořeni, přesuň jejich soubor nejdřív do složky `delky` a teprve potom nahraj nový kořenový index.
4. Otevři web. Rozcestník při každém načtení najde přímé podsložky s `index.php`, `index.html` nebo `index.htm`. Název získá z `<title>` stránky; pokud titulek nenajde nebo obsahuje dynamické PHP, použije název složky.

Příklad umístění:

| Soubor na webu | Účel |
| --- | --- |
| `/index.php` | Tento rozcestník |
| `/assets/common.css` | Společný vzhled rozcestníku a všech pomůcek |
| `/_includes/footer.php` | Společný text patičky včetně věnování |
| `/delky/index.php` | Dříve vytvořené převody délek |
| `/zlomky/index.html` | Budoucí pomůcka pro zlomky |
| `/zlomky/pomucka.json` | Volitelné pojmenování, popis a předmět |

**Přidání další pomůcky = nahrání další složky.** Pomůcka načítá `../assets/common.css`; sdílené složky `assets/` a `_includes/` musí zůstat na webu. Patička se načítá z `_includes/footer.php`; její text se upravuje pouze tam. Společný vzhled se mění pouze v tomto CSS, jeho verzi pro mezipaměť určuje automaticky čas poslední změny souboru. Menu se upravovat nemusí. Není potřeba databáze, Composer ani připojení k externím službám. Karty fungují i bez JavaScriptu; JavaScript přidává hledání a filtrování předmětů. Hledání funguje také bez diakritiky.

## Volitelné podrobnosti pomůcky

Do složky konkrétní pomůcky přidej soubor `pomucka.json` v UTF-8:

```json
{
  "nazev": "Převody délek",
  "popis": "Posouvej desetinnou čárku a převáděj od milimetrů po kilometry.",
  "predmet": "Matematika",
  "poradi": 10,
  "skryt": false
}
```

Všechny položky jsou volitelné. `nazev` má přednost před titulkem stránky. Menší `poradi` znamená dřívější zobrazení (výchozí je 100). Při stejném pořadí rozhoduje název; řazení je přirozené a nerozlišuje velikost písmen, není však podle české abecedy. `skryt: true` pomůcku odstraní z nabídky, její přímý odkaz dál funguje. Chybný JSON se ignoruje a použijí se výchozí údaje.

Předměty s vlastní barvou a symbolem: **Matematika, Čeština, Angličtina, Přírodověda, Vlastivěda, Informatika, Ostatní**. Můžeš napsat i jiný předmět, získá obecný symbol. Bez metadat patří pomůcka do Ostatních; rozpoznané převody jednotek se automaticky zařadí do Matematiky.

Složky začínající tečkou nebo podtržítkem a symbolické odkazy se nezobrazují. Pro dočasné vyřazení rozpracované pomůcky tedy stačí například `_rozpracovano/`. Skenuje se jen jedna úroveň; samostatné PHP/HTML soubory přímo v kořeni ani hlubší podsložky se do nabídky nepřidávají. Kořen vyhraď školním pomůckám; ostatní podsložky s indexem se také zařadí automaticky.

## Za rok

Na začátku `index.php` změň `$rocnik = 5;` na `$rocnik = 6;`. Ročník je pouze popisek stránky, ne filtr pomůcek. Nadpis lze změnit proměnnou `$nadpis`.

## Provoz

Licence původního kódu a vlastního obsahu je v `LICENSE` (MIT); převzaté podklady jsou vymezené v `THIRD_PARTY_NOTICES.md` a plná znění použitých CC licencí v `LICENSES/`. Nasazení přidává obsah tohoto přehledu do kořene webu také jako `THIRD_PARTY_NOTICES.txt`, přestože ostatní Markdown dokumentaci vynechává. DIBAVOD A02 má výslovně evidovanou nedoloženou licenci, nikoli MIT nebo domnělé CC oprávnění.

Určeno pro PHP 7.4 a novější (včetně PHP 8.x). Pomůcky se pouze čtou jako text, jejich PHP se při sestavování nabídky nespouští. Rozcestník neobsahuje přihlašování ani nahrávání souborů; pomůcky přidáváš jako dosud přes správu hostingu nebo FTP.

V `.gitea/workflows/deploy.yml` je nastavené automatické nasazení na WEDOS po pushi do větve `main`, přímo do kořene FTP účtu (`/`), včetně složky `assets/`. Nejprve se pomocí `git archive` připraví čistý balíček z aktuálního commitu, bez `.git*`, `.gitea*`, Markdown dokumentace a `config.local.php`. Kontrola před přenosem ověří, že balíček obsahuje `index.php` a neobsahuje `.git` ani `.gitea`. FTP se potom přesně zrcadlí z tohoto balíčku: `--delete` odstraní vše, co na serveru zbývá navíc, včetně starých kopií `.git` a `.gitea`. Kořen FTP účtu je vyhrazený tomuto webu. Lokální úprava sama nasazení nespouští.
