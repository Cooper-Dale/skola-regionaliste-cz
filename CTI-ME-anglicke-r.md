# Anglické R: vyslovit, nebo vynechat?

Samostatná pomůcka v **anglicke-r/**, předmět **Angličtina**, pořadí **50**. Původní pomůcka s fonetickými znaky zůstává samostatná a beze změny.

## Obsah

- Rozlišuje vyslovené R před samohláskou a němé R po samohlásce před pauzou nebo souhláskou v běžném školním britském modelu. Vysvětluje, že jde o jeden výslovnostní model, nikoli pravidlo pro všechny britské a americké přízvuky.
- Nabízí 9 příkladů samostatných slov se skutečnými britskými nahrávkami. U `brother` samostatně ukazuje první a poslední R, aby dítě vědělo, o kterém rozhoduje.
- Přidává 4 příklady spojování: `car park`, `car engine`, `sister plays`, `sister is`. Tyto fráze jsou určené ke čtení nahlas, nemají nahrávku. U spojovacího R se předpokládá plynulé spojení bez pauzy. Přepis frází je názorný, bez vyznačení větného přízvuku.
- Vysvětluje hladké anglické R oproti českému kmitavému R a poskytuje samostatnou fonetickou nahrávku [ɹ].
- Základní cvičení má 8 otázek, vyváženě 4 vyslovená a 4 němá R. Volba spojování přidá 4 otázky, celkem 12. Po odpovědi se objeví správné řešení, přepis a zdůvodnění; na konci výsledek a seznam příkladů k zopakování.
- Podporuje pomalejší přehrávání při zachování výšky hlasu, klávesnici a mobilní rozložení. Nevyžaduje mikrofon a automaticky nehodnotí vlastní výslovnost dítěte.

## Zdroje a soubory

Pravidla jsou ověřená podle [BBC Learning English – British and American /r/](https://downloads.bbc.co.uk/learningenglish/features/the_pronunciation_lounge/pron_lounge_episode_2_transcript_.pdf) a práce [J. C. Wells – Linking /r/ in the General British pronunciation of English](https://www.cambridge.org/core/journals/journal-of-the-international-phonetic-association/article/abs/linking-r-in-the-general-british-pronunciation-of-english/BE6CA9E3077B91CDC52C549BDDAB488E). České návody jsou vlastní orientační popisy.

- `index.php`: stránka, ovládání a vlastní styly.
- `cviceni.json`: příklady, zvýraznění R, cílové R, přepis, správné odpovědi a vysvětlení.
- `nahravky.json`: místní zvukové soubory, původní zdroje, autoři a licence. Zdroje se zobrazují i dole na stránce.
- `audio/`: 9 místních nahrávek (jeden zvukový soubor může obsluhovat více příkladů). Soubory nejsou obsahově upravené. Licence a atribuce musí zůstat zachované.
- `pomucka.json`: údaje pro automatický rozcestník.

## Nasazení

Nahraj celou složku **anglicke-r/** včetně JSON souborů a nahrávek. Pomůcka načítá společné **assets/common.css** a **_includes/footer.php**, které musí být v kořeni webu. Kořenový index se nemění. Adresa je **/anglicke-r/**.

Při automatickém nasazení se do `main` musí commitnout také zvukové soubory; čistý balíček vzniká pomocí `git archive`.
