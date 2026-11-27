# Převzaté podklady a jejich licence

Ověřeno 27. 11. 2026. Tento přehled vymezuje výjimky z kořenové licence MIT. MIT se vztahuje na původní programový kód, vlastní české výukové texty a vlastní grafické prvky projektu; nepřelicencovává materiály jiných autorů. Není-li níže doložena licence, tento repozitář žádné oprávnění k použití takového podkladu neuděluje.

## Mapové podklady

### Natural Earth — obrys Česka

- Soubor: `assets/mapa-ceska.json`, geometrie `outline`.
- Zdroj: [Natural Earth — Admin 0 Countries 1:50m](https://github.com/nvkelso/natural-earth-vector/blob/master/geojson/ne_50m_admin_0_countries.geojson).
- Tvůrci projektu: Tom Patterson, Nathaniel Vaughn Kelso a další přispěvatelé Natural Earth.
- Stav: **public domain**, dle [oficiálních podmínek Natural Earth](https://www.naturalearthdata.com/about/terms-of-use/). Není to MIT ani Creative Commons licence tohoto projektu.
- Úpravy: výběr Česka, změna zobrazení do souřadnic školního SVG a zjednodušení obrysu.

### ČÚZK / Zeměměřický úřad — Geonames

- Soubor: `mapa-mesta/mapa.json`, převzatá geografická jména a souřadnice značek `anchor`.
- Atribuce: **© ČÚZK — Geonames**; poskytovatel Zeměměřický úřad.
- Zdroj: [Geonames, Města a obce — vrstva 0](https://ags.cuzk.gov.cz/arcgis/rest/services/GEONAMES/Geonames/MapServer/0).
- Licence: **CC BY 4.0**, [licenční podmínky](https://creativecommons.org/licenses/by/4.0/), [úplné znění](LICENSES/CC-BY-4.0.txt).
- Potvrzení poskytovatele: [Geonames — úvod a podmínky distribuce](https://geoportal.cuzk.gov.cz/Default.aspx?mode=TextMeta&side=Geonames&text=Geonames_uvod).
- Úpravy: výběr 35 měst, převod souřadnic do školního zobrazení, zaokrouhlení. Odsunutí číselných značek při zobrazení nemění uloženou zeměpisnou polohu.

### ČÚZK — hranice krajů, služba AOPK ČR

- Soubor: `mapa-kraje/mapa.json`, geometrie `path` a odvozené orientační značky `anchor`.
- Atribuce: **© ČÚZK**; zveřejněno prostřednictvím AOPK ČR, služba [Správní členění — Kraj, vrstva 0](https://gis.nature.cz/arcgis/rest/services/Aplikace/SpravCleneni/MapServer/0). Metadata vrstvy výslovně uvádějí původ ČÚZK.
- Podmínky otevřených správních jednotek: **CC BY 4.0**, [metadata ČÚZK — Územní správní jednotky](https://geoportal.cuzk.gov.cz/Default.aspx?mode=TextMeta&side=dSady_RUIAN&metadataID=CZ-00025712-CUZK_SERIES-MD_AU), [úplné znění licence](LICENSES/CC-BY-4.0.txt).
- Úpravy: výběr 14 krajů, převod do zeměpisných souřadnic EPSG:4326 a školního SVG, zjednodušení hranic s tolerancí 0,55 obrazové jednotky a volba orientačních značek. Zachován otvor Středočeského kraje pro samostatnou Prahu. Ověřeno 27. 11. 2026.

### AOPK ČR — národní parky a geomorfologie

- Soubory: `mapa-narodni-parky/mapa.json` a `mapa-pohori/mapa.json`, odvozené geometrie `path` a značky `anchor`.
- Atribuce: **© AOPK ČR** — Agentura ochrany přírody a krajiny České republiky.
- Zdroje: [Velkoplošná zvláště chráněná území, vrstva 3](https://gis.nature.cz/arcgis/rest/services/UzemniOchrana/ChranUzemi/MapServer/3) a [Geomorfologické členění, vrstva Celek](https://gis.nature.cz/arcgis/rest/services/PrirodniPomery/Geomorfologie/MapServer/2).
- Licence otevřených podkladů: **CC BY 4.0**, [podmínky](https://creativecommons.org/licenses/by/4.0/), [úplné znění](LICENSES/CC-BY-4.0.txt).
- Podklady k ověření: [datový portál AOPK](https://data.nature.cz/), [publikace AOPK o poskytování dat včetně JSON přes REST API a CC BY 4.0](https://nerp.cenia.cz/wp-content/uploads/2022/01/Informacni-system-ochrany-prirody-a-jeho-datove-sluzby.pdf), [metadata otevřené služby AOPK](https://geoportal.gov.cz/php/micka/record/basic/600e7eaf-2264-43c6-9a24-514b0a02080d?dlang=eng).
- Úpravy: výběr čtyř národních parků a deseti geomorfologických celků; sloučení částí, změna zobrazení, zjednodušení geometrií a výběr bodu pro orientační značku.

### VÚV TGM — DIBAVOD A02: licence nedoložena

**Stav ověření: nebylo nalezeno jednoznačné oprávnění k dalšímu šíření nebo přelicencování. Tento materiál není licencován pod MIT, CC BY ani prohlášen za public domain tímto projektem. Původní práva zůstávají nedotčena.**

- Dotčený soubor: `mapa-reky/mapa.json`, geometrie říčních linií `path` a z nich odvozené značky `anchor`. Vlastní české texty a programový kód jsou od těchto geometrií odlišné části projektu.
- Původce/poskytovatel: **Výzkumný ústav vodohospodářský T. G. Masaryka, v. v. i.**, DIBAVOD — Digitální báze vodohospodářských dat.
- Zdroj: [Struktura DIBAVOD](https://www.dibavod.cz/27/struktura-dibavod.html), objekt **A02 — vodní tok (jemné úseky)**, zveřejněný 6. 4. 2006; archiv [dib_A02_Vodni_tok_JU.zip](https://www.dibavod.cz/data/download/dib_A02_Vodni_tok_JU.zip).
- Úpravy: výběr deseti řek podle `NAZ_TOK`, spojení úseků, transformace S-JTSK do geografických souřadnic, převod do SVG, zjednodušení a volba značek. Původní shapefile ani rastrové charakteristiky toků nejsou součástí repozitáře.
- Kontrola: stránky [O projektu](https://www.dibavod.cz/17/geodatabaze-dibavod.html), [Využití dat](https://www.dibavod.cz/20/vyuziti-dat-dibavod.html), stránka stažení a soubor `A02_Vodni_tok_JU.shp.xml` uvnitř uvedeného archivu.
- Kontrolovaný archiv má SHA-256 `9d192b2d756e91e9dd569a953f84f3fb23f7fab07fee97fad40160a2c4eb5185`.
- Výsledek: možnost veřejného stažení je doložena, konkrétní veřejná licence nikoli. Pole omezení přístupu a užití v metadatech obsahují nevyplněné výchozí texty šablony ESRI/FGDC; nejsou licenčním povolením. Stránka „Využití dat“ popisuje účely a projekty, nikoli jasné podmínky dalšího šíření tohoto souboru.
- Z tohoto ověření nelze vyvodit, že je redistribuce dovolena, ani že je zakázána. Předpoklad „zdarma ke stažení = otevřená licence“ není použit. Pro vyřešení je nutné získat konkrétní podmínky či souhlas poskytovatele nebo podklad nahradit daty s doloženou licencí. Poskytovatel v rámci této kontroly nebyl kontaktován.
- [Kontakty poskytovatele](https://www.dibavod.cz/1/o-nas.html). Odkazy na charakteristiky řek v pomůcce jsou citace externích zdrojů, nikoli udělení licence k jejich mapám nebo skenům.

## Zvukové nahrávky

Všech 28 místních souborů má jednotlivou atribuci níže. Údaje byly porovnány s metadaty 21 původních souborů Wikimedia Commons dne 27. 11. 2026; původní záznamy zachovávají také `anglictina-vyslovnost/zvuky.json` a `anglicke-r/nahravky.json`. Atribuce jsou dostupné i v příslušných pomůckách.

- **CC BY 3.0 US:** Association Shtooka, Judith Franck; [Shtooka Project](http://shtooka.net/), původní kolekce eng-balm-judith. Zachovat uvedení autora, zdroje a licence. [Podmínky](https://creativecommons.org/licenses/by/3.0/us/), [úplné znění](LICENSES/CC-BY-3.0-US.txt).
- **CC BY-SA 3.0 Unported:** dvě samostatné fonetické ukázky autorů Erutuon a Peter Isotalo. Pro užití v tomto projektu je zvolena tato licence z dostupných alternativ; případné úpravy těchto nahrávek zůstávají pod CC BY-SA 3.0. Nespadá pod ni automaticky ostatní samostatný kód projektu. [Podmínky](https://creativecommons.org/licenses/by-sa/3.0/), [úplné znění](LICENSES/CC-BY-SA-3.0.txt).
- **Public domain:** nahrávka brother, na Commons připisovaná uživateli Baryonic Being. Zachováno původní prohlášení; [Public Domain Mark](https://creativecommons.org/publicdomain/mark/1.0/) je označení stavu, nikoli licence MIT.
- Změny: místní názvy souborů; u MP3 je použit formát MP3 namísto zdrojového Ogg. Obsahové úpravy nahrávek nejsou v projektu deklarovány. Pomalé přehrávání je funkcí přehrávače, nemění uložené soubory.

| Místní soubor | Autor / atribuce | Licence | Původní soubor |
| --- | --- | --- | --- |
| `anglictina-vyslovnost/audio/ae.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-a_cat.ogg](https://commons.wikimedia.org/wiki/File:En-uk-a_cat.ogg) |
| `anglictina-vyslovnost/audio/o.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-hot.ogg](https://commons.wikimedia.org/wiki/File:En-uk-hot.ogg) |
| `anglictina-vyslovnost/audio/i.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-big.ogg](https://commons.wikimedia.org/wiki/File:En-uk-big.ogg) |
| `anglictina-vyslovnost/audio/ii.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-green.ogg](https://commons.wikimedia.org/wiki/File:En-uk-green.ogg) |
| `anglictina-vyslovnost/audio/e.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-bed.ogg](https://commons.wikimedia.org/wiki/File:En-uk-bed.ogg) |
| `anglictina-vyslovnost/audio/aa.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-a_car.ogg](https://commons.wikimedia.org/wiki/File:En-uk-a_car.ogg) |
| `anglictina-vyslovnost/audio/oo.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-door.ogg](https://commons.wikimedia.org/wiki/File:En-uk-door.ogg) |
| `anglictina-vyslovnost/audio/u.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-book.ogg](https://commons.wikimedia.org/wiki/File:En-uk-book.ogg) |
| `anglictina-vyslovnost/audio/uu.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-food.ogg](https://commons.wikimedia.org/wiki/File:En-uk-food.ogg) |
| `anglictina-vyslovnost/audio/uh.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-sun.ogg](https://commons.wikimedia.org/wiki/File:En-uk-sun.ogg) |
| `anglictina-vyslovnost/audio/er.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-work.ogg](https://commons.wikimedia.org/wiki/File:En-uk-work.ogg) |
| `anglictina-vyslovnost/audio/schwa.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-sister.ogg](https://commons.wikimedia.org/wiki/File:En-uk-sister.ogg) |
| `anglictina-vyslovnost/audio/th.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-thank_you.ogg](https://commons.wikimedia.org/wiki/File:En-uk-thank_you.ogg) |
| `anglictina-vyslovnost/audio/dh.mp3` | Baryonic Being (Wikimedia Commons) | [Public domain](https://creativecommons.org/publicdomain/mark/1.0/) | [File:En-uk-brother.ogg](https://commons.wikimedia.org/wiki/File:En-uk-brother.ogg) |
| `anglictina-vyslovnost/audio/sh.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-fish.ogg](https://commons.wikimedia.org/wiki/File:En-uk-fish.ogg) |
| `anglictina-vyslovnost/audio/zh.mp3` | Peter Isotalo | [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) | [File:Voiced_palato-alveolar_sibilant.ogg](https://commons.wikimedia.org/wiki/File:Voiced_palato-alveolar_sibilant.ogg) |
| `anglictina-vyslovnost/audio/ng.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-long.ogg](https://commons.wikimedia.org/wiki/File:En-uk-long.ogg) |
| `anglictina-vyslovnost/audio/ch.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-chicken.ogg](https://commons.wikimedia.org/wiki/File:En-uk-chicken.ogg) |
| `anglictina-vyslovnost/audio/j.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-orange.ogg](https://commons.wikimedia.org/wiki/File:En-uk-orange.ogg) |
| `anglicke-r/audio/car.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-a_car.ogg](https://commons.wikimedia.org/wiki/File:En-uk-a_car.ogg) |
| `anglicke-r/audio/door.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-door.ogg](https://commons.wikimedia.org/wiki/File:En-uk-door.ogg) |
| `anglicke-r/audio/work.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-work.ogg](https://commons.wikimedia.org/wiki/File:En-uk-work.ogg) |
| `anglicke-r/audio/sister.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-sister.ogg](https://commons.wikimedia.org/wiki/File:En-uk-sister.ogg) |
| `anglicke-r/audio/brother.mp3` | Baryonic Being (Wikimedia Commons) | [Public domain](https://creativecommons.org/publicdomain/mark/1.0/) | [File:En-uk-brother.ogg](https://commons.wikimedia.org/wiki/File:En-uk-brother.ogg) |
| `anglicke-r/audio/green.ogg` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-green.ogg](https://commons.wikimedia.org/wiki/File:En-uk-green.ogg) |
| `anglicke-r/audio/orange.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-orange.ogg](https://commons.wikimedia.org/wiki/File:En-uk-orange.ogg) |
| `anglicke-r/audio/r-sound.mp3` | Erutuon | [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) | [File:Alveolar_approximant.ogg](https://commons.wikimedia.org/wiki/File:Alveolar_approximant.ogg) |
| `anglicke-r/audio/red.mp3` | Association Shtooka, Judith Franck | [CC BY 3.0 us](https://creativecommons.org/licenses/by/3.0/us/deed.en) | [File:En-uk-red.ogg](https://commons.wikimedia.org/wiki/File:En-uk-red.ogg) |

## Další zdroje a vlastní obsah

Odkazy na jazykové příručky ÚJČ, BBC, British Council, odborné texty, NIST a zeměpisné zdroje slouží jako citace faktů a pravidel. Odkazované dokumenty, jejich ilustrace, mapy ani jejich celé texty nejsou tímto licencovány pod MIT ani přibaleny do repozitáře. Vlastní česká vysvětlení, příklady a ovládání mají licenci MIT v rozsahu vlastních příspěvků autora projektu.

Zachování atribuce neznamená, že původní autoři nebo poskytovatelé tento projekt schvalují. Licence a stav zdrojových podkladů mají přednost před obecným označením licence celého repozitáře na GitHubu. Nové převzaté soubory musí mít doplněný původ a podmínky samostatně.
