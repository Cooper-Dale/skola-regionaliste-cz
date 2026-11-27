# Délky, hmotnost a objem

Výchozí režim je vždy metrický, s přesným posouváním desetinné čárky. Menší tlačítko **Další jednotky** zapne výběr metrických i dalších jednotek na vstupu a výstupu. Návrat umožňuje **Zpět na metrické jednotky**. Neplatný nebo prázdný vstup skryje výsledek.

- `delky/`: km až mm, dále palce, stopy, yardy a míle.
- `vahy/`: t, q, kg, hg, dag, g, dg, cg, mg; dále běžné libry, unce a stone.
- `objemy/`: hl až ml, dále americké kapalné a britské galony, jednoznačně rozlišené.

Hmotnost vysvětluje i mezery v řadě: q → kg znamená × 100. Není to vždy × 10 za jednu polohu posuvníku.

Data a příklady jsou v `jednotky.json` vedle indexu každé pomůcky. Stránky sdílejí `_includes/converter.php` a `assets/converter.js`. Převody dalších jednotek počítají pomocí celočíselných zlomků. Výsledek vyžadující více než 12 desetinných míst má značku ≈ a informaci o zaokrouhlení. Definované poměry vycházejí z [NIST](https://www.nist.gov/pml/special-publication-811/nist-guide-si-appendix-b-conversion-factors/nist-guide-si-appendix-b8).

## Nahrání na WEDOS

Nahraj do kořene webu celé složky `delky/`, `vahy/`, `objemy/`, dále `_includes/converter.php` a `assets/converter.js`. Stávající `delky/index.php` přepiš. Zachovej existující `assets/common.css`, společnou patičku a favicon. Všechny nové soubory nahraj současně; rozcestník nové pomůcky najde automaticky a jeho index se nemění.

Lokální změny ani vytvoření balíčku neznamenají nasazení. Automatické nasazení se spouští až po pushi do `main`.

## Ověření

Ověřeno 850 kombinací převodů: všechny dvojice metrických jednotek s nulou, desetinnými i velkými hodnotami; příklady dalších jednotek včetně definovaných poměrů a zaokrouhlení. Dále prázdné a neplatné vstupy a návrat mezi režimy. Rozložení a ovládání ověřeno v prohlížeči při šířce 360 px; stránka nepřetéká. Náhled používá stejnou HTML šablonu a JavaScript s dosazenými daty; PHP není v místním prostředí dostupné, jeho běh zde nebyl ověřen.
