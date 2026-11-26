# Převody času

## Nahrání

Nahraj celou složku **cas** do kořene webu `skola.regionaliste.cz`, vedle ostatních pomůcek. Kořenový rozcestník nepřepisuj.

| Cesta na webu | Obsah |
| --- | --- |
| `/cas/index.php` | Pomůcka pro převody času |
| `/cas/pomucka.json` | Název, předmět, popis a pořadí pro rozcestník |

Pak otevři **http://skola.regionaliste.cz/cas/**. Dříve připravený rozcestník pomůcku automaticky přidá do Matematiky. Odkaz „Všechny pomůcky“ vrací do kořene.

## Co umí

- Převádí mezi dny, hodinami, minutami a sekundami. Den znamená dobu trvání 24 hodin.
- Přijímá celá i desetinná čísla s čárkou nebo tečkou, nejvýše 9 číslic před čárkou a 6 za ní. Lze zadat i mezery pro oddělení tisíců.
- Jednotku výsledku mění posuvníkem i tlačítky. Postup vysvětlí pomocí násobení nebo dělení 24 a 60.
- Stejný čas rozloží na celé dny, hodiny, minuty a sekundy. Barevné dílky ukazují zbývající hodiny z 24, minuty z 60 a sekundy z 60; neukazují celkový počet jednotek za celou dobu.
- Při neukončeném nebo delším desetinném výsledku zobrazí znak **≈** a zaokrouhlí na nejvýše 6 desetinných míst. Například 1 sekunda je přibližně 0,016667 minuty. Rozklad na dny/hodiny/minuty/sekundy zůstává přesný.
- Obsahuje hotové příklady: 90 minut, 1,5 hodiny, 3 665 sekund a 2 dny.

Soubor `index.php` obsahuje běžné HTML, JavaScript a specifické styly; společné CSS je v `assets/common.css`; není potřeba databáze ani balíčky nebo externí služby. Pomůcka potřebuje zapnutý JavaScript a moderní prohlížeč s podporou BigInt (běžné současné Chrome, Edge, Firefox a Safari). Výpočty probíhají přímo v prohlížeči.

## Společný vzhled

Pomůcka načítá `../assets/common.css`. Při prvním nahrání nebo přechodu ze starší verze nahraj také složku **assets/** do kořene webu. Společný vzhled upravuj v tomto CSS; vlastní nákresy a ovládací prvky mají styly v indexu pomůcky. Verze CSS pro mezipaměť se doplňuje automaticky podle času změny souboru.

Společná patička se načítá z `../_includes/footer.php`. Složka **_includes/** musí být také v kořeni webu. Text věnování měň pouze v tomto společném souboru; vzhled patičky v `assets/common.css`.
