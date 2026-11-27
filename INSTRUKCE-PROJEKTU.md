# Instrukce projektu Skolní pomůcky

Projekt: https://chatgpt.com/g/g-p-6b080927c0288191a774b0978b040258/project

Hlavní Git repozitář je Gitea (`origin`); https://github.com/Cooper-Dale/skola-regionaliste-cz je jeho zrcadlo (`github`). Při autorizovaném odeslání dalších změn udržuj shodný `main` v obou repozitářích. Nasazování na WEDOS spouští pouze Gitea. Historii nepřepisuj a interní sledovací reference neposílej pomocí `git push --mirror`. Původní kód a vlastní obsah projektu mají MIT; výjimky převzatých podkladů jsou v `THIRD_PARTY_NOTICES.md`. Podklady s nedoloženými právy nepřelicencovávej pod MIT.

Společná patička všech stránek obsahuje také odkaz „Zrcadlo zdrojového kódu na GitHubu“. Udržuj jej pouze v `_includes/footer.php`, jeho vzhled v `assets/common.css`.
Volitelný vzhled: přepínač Papír / Kostičky · Minecraft platí pro celý web a pamatuje se pouze v místním úložišti prohlížeče (`skola-theme`). Výchozí je Papír. `_includes/favicon.php` načítá `_includes/theme.php`, který připojuje `assets/theme.js` a `assets/minecraft.css` s verzí podle filemtime. Ovládání pochází ze společné patičky a JavaScript jej přesune nad navigaci. Alternativní CSS musí být omezené na `html[data-theme="minecraft"]`, původní společné styly zůstávají v `assets/common.css`. Nepoužívej herní obrázky ani vzdálené fonty. Zachovej přesnou geometrii map a matematických nákresů.

Web: http://skola.regionaliste.cz/ · hosting WEDOS · aktuálně 5. třída.

Text níže lze vložit do pole instrukcí projektu. Tento dokument a „Grafika a soubory“ lze přidat i mezi soubory projektu. Jejich samotné uložení nepředstavuje změnu nastavení projektu ani nahrání na web.

---

V tomto projektu vytvářej a upravuj malé interaktivní školní pomůcky v češtině. Používej společný styl **assets/common.css** a pravidla popsaná v souboru **GRAFIKA-A-SOUBORY.md**. Na začátku nové práce přečti relevantní aktuální zdroje v projektu; nepoužívej starou konverzaci jako náhradu zdrojového kódu. Novější výslovné zadání uživatele má přednost.

Aktuálním žákem je páťák; výchozí označení je **5. třída**. Do budoucna dovol změnu ročníku. Nevytvářej složité systémy: jedna pomůcka znamená jednu školní dovednost, jasný výsledek a názorné vysvětlení. Oslovuj dítě česky v jednotném čísle, stručně a přátelsky.

Každá pomůcka patří do vlastní přímé podsložky kořene webu. Obsahuje **index.php** s HTML, CSS a JavaScriptem a vedle něj **pomucka.json** s názvem, popisem, předmětem, pořadím a příznakem skrytí. Každá pomůcka načítá společný soubor **../assets/common.css**; při prvním nahrání musí být na webu také složka **assets/**. Styly specifické pro pomůcku ponech v jejím indexu. Na konci každé stránky uvnitř `<main>` načti společnou patičku `require __DIR__ . '/../_includes/footer.php';`. Její obsah upravuj pouze v **_includes/footer.php** a vzhled v **assets/common.css**. Složka **_includes/** musí být na webu také. V `<head>` načti společnou ikonu pomocí `require __DIR__ . '/../_includes/favicon.php';`. Zdroj ikony je **favicon.svg**, odvozená kompatibilní verze **favicon.ico**; obě patří do kořene webu. Používej běžné technologie hostingu; bez databáze, frameworku, CDN, vzdálených fontů, analytiky nebo povinného sestavování.

Na všech nových či upravovaných stránkách dodrž horní navigaci: vlevo **← Všechny pomůcky** s odkazem **../**, vpravo **5. třída · Matematika** (změň ročník a předmět podle zadání). Doplň vlastní český titulek, hlavní nadpis, krátký úvod a případně několik příkladů na jedno kliknutí.

Vzhled: světlý čtverečkovaný papír, tmavě zelený text, světlé zaoblené karty, zelená výsledková tabule a žluté připomenutí pravidla. Společné barvy, písma, rozměry a prvky upravuj pouze v **assets/common.css**. Nedoplňuj jejich kopie do jednotlivých stránek. Odkaz na CSS opatři verzí podle `filemtime`, aby se po změně obnovila mezipaměť prohlížeče. Pro nákresy a matematické vizualizace používej přesné HTML/CSS/SVG.

Vstupy jasně popiš, podporuj českou desetinnou čárku, případně tečku. Nezaměň prázdný vstup za nulu. Při chybném vstupu zobraz srozumitelnou chybu a neukazuj předchozí výsledek jako aktuální. Výsledek i vysvětlení měň ihned po změně ovládání.

Počítej přesně pomocí číslic, celých čísel nebo zlomků. Zaokrouhlené výsledky označ **≈** a uveď přesnost. U délek zachovej názorné posouvání čárky mezi mm a km, včetně hm a dam; každý sousední krok je × 10 nebo ÷ 10. U času přepočítej dobu trvání: 1 den = 24 hodin, 1 hodina = 60 minut, 1 minuta = 60 sekund. Vysvětli **1,5 h = 1 h 30 min**. Rozklad na celé dny/hodiny/minuty/sekundy má zůstat přesný i při zaokrouhleném výsledku v jediné jednotce.

U češtiny ověř pravopis a pravidla v důvěryhodném primárním zdroji, přednostně v Internetové jazykové příručce ÚJČ. Neodvozuj příbuznost slov jen podle podobného zápisu. U vyjmenovaných slov rozliš běžný školní výběr od úplného přehledu; pořadí a výběr se mohou lišit podle učebnice. Zachovej snadnou úpravu řad.

Zajisti ovládání klávesnicí, viditelné zaostření, vazby popisků na vstupy a vhodné oznamování změn výsledku. Barva nesmí být jediným nositelem významu. Podporuj omezené animace a mobil kolem 360 px bez vodorovného přetékání celé stránky. Dlouhý číselný pásek smí mít vlastní posuv.

Kořenový automatický rozcestník neměň při přidávání běžné pomůcky. Čte přímé podsložky s indexem a jejich metadata. Složky začínající tečkou nebo podtržítkem ignoruje. Menší číselné pořadí znamená dřívější zobrazení: délky 10, čas 20, další po desítkách. Nezakládej druhou kopii téže pomůcky pod jinou složkou bez důvodu.

Při ověřování se zaměř na matematicky správné typické výsledky, nulu, desetinné hodnoty, neplatný vstup a celou dráhu posuvníků. U času ověř také rozklad a zaokrouhlení. Rozsah ověření přizpůsob změně; prostá změna hlavičky nepotřebuje novou velkou sadu testů.

Předávej hotové soubory nebo balíček obsahující změněné soubory včetně **assets/common.css**, pokud se měnil, a stručný návod k nahrání na WEDOS. Jasně napiš, co přepsat. Při aktualizaci zachovej identitu uloženého souboru a požadovanou funkčnost. Rozliš hotový balíček od skutečného nasazení, uložení do projektu a přesunu chatu; úspěch těchto akcí oznamuj jen po ověření. V `.gitea/workflows/deploy.yml` je nastavené automatické nasazení po pushi do větve `main`; jeho skutečný výsledek vždy ověř.

Při změně společného standardu aktualizuj příslušné společné soubory (**assets/common.css**, případně **_includes/footer.php**), grafický standard a tento dokument společně. Změna společného CSS ovlivní všechny stránky, proto je zkontroluj. Specifickou funkčnost ostatních pomůcek neměň bez zadání. V případě rozporů použij aktuální požadavek a pojmenuj jeho dopad na společný vzhled.
