# Anglická výslovnost

Pomůcka pro fonetické znaky, zejména široké e /æ/, krátké britské o /ɒ/, schwa /ə/ a další hlásky. Obsahuje 12 britských samohlásek a 7 dalších znaků: /θ ð ʃ ʒ ŋ tʃ dʒ/. Nejde o úplnou fonetickou tabulku; dvojhlásky jsou zatím pouze součástí příkladových slov.

## Ovládání

- **Prozkoumat zvuky:** vyber znak, přečti český návod k nastavení úst a přehraj skutečnou britskou nahrávku slova. Zvýrazněná písmena odpovídají vybranému zvuku.
- **Porovnání:** přehraj dva zvuky v příkladových slovech a otevři podrobnosti druhého znaku.
- **Procvičit znaky:** poslechni si slovo, zopakuj ho nahlas a přiřaď správný znak ke zvýrazněné části. Samohlásky mají 8 otázek, další znaky 7. Každý znak se v jednom kole objeví nejvýše jednou. Po odpovědi se ukáže správný znak a návod, na konci výsledek a znaky k zopakování.
- Volba **Pomaleji** zpomalí nahrávku při zachování výšky hlasu.

Pomůcka hodnotí rozpoznání fonetických znaků. Vlastní výslovnost dítěte automaticky nehodnotí a nevyžaduje mikrofon. Poslech a opakování může doprovázet rodič nebo učitel.

## Obsah a soubory

- `anglictina-vyslovnost/index.php`: stránka, vlastní styly a ovládání.
- `anglictina-vyslovnost/zvuky.json`: znaky, příkladová slova, britský přepis, české návody, odkazy na zvukové soubory a jejich licenční údaje. Pole `parts` obsahuje text před zvýrazněním, zvýrazněná písmena a text za nimi. `contrast` odkazuje na ID druhého zvuku.
- `anglictina-vyslovnost/audio/`: místní nahrávky. Nejsou potřeba externí služby, syntetický hlas ani databáze.
- `anglictina-vyslovnost/pomucka.json`: Angličtina, pořadí 40.
- `assets/common.css`: společný vzhled, načítaný přes `../assets/common.css` s automatickou verzí.

Základ fonetických znaků odpovídá [tabulce British Council](https://www.teachingenglish.org.uk/sites/teacheng/files/PhonemicCharts.pdf). České návody jsou vlastní stručné orientační popisy. Přepis odpovídá běžnému školnímu britskému modelu; skutečné britské přízvuky se liší. Například krátké e může slovník zapisovat /e/ nebo /ɛ/. Nahrávky někdy obsahují i člen `a`, který je uvedený také v textu příkladu.

Původní zdroje zvukových souborů, autoři a licence jsou uvedené v `zvuky.json` a viditelně v rozbalovacím přehledu dole na stránce. Nahrávky je nutné předávat i s těmito údaji. Zvukové soubory nejsou obsahově upravené. U /ʒ/ je místo celého slova samostatná fonetická ukázka od Petera Isotala (CC BY-SA 3.0); na stránce je tento rozdíl výslovně označený. Ostatních 18 ukázek tvoří britská slova nebo krátká spojení.

## Nahrání

Nahraj celou složku **anglictina-vyslovnost/** do kořene webu včetně JSON souborů a složky **audio/**. Na webu musí být také společný soubor **assets/common.css**. Rozcestník se nemění; pomůcku přidá automaticky. Adresa: **/anglictina-vyslovnost/**.

Při automatickém nasazení stačí commit a push do `main`. Nové soubory musejí být součástí commitu, protože nasazování připravuje čistý balíček pomocí `git archive`.

Společná patička se načítá z `../_includes/footer.php`. Složka **_includes/** musí být také v kořeni webu. Text věnování měň pouze v tomto společném souboru; vzhled patičky v `assets/common.css`.
