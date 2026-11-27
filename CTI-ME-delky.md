# Převody délek – sjednocený vzhled

Aktualizace 27. 11. 2026: aktuální délky sdílejí šablonu a výpočet s novými převody hmotnosti a objemu. Pro úplný seznam potřebných souborů a nahrání použij **CTI-ME-prevody.md**; samotná výměna indexu již nestačí. Metrické převody zůstávají výchozí, další jednotky jsou pod menším tlačítkem.

Ve složce s dosavadní pomůckou nahraď **index.php** novým souborem z `delky/index.php`. Vedle něj přidej `pomucka.json`. Používáš-li složku `delky`, stačí obsah balíčku nahrát do kořene webu a přepsat soubory ve stávající složce. Kořenový rozcestník nepřepisuj.

Nová verze má stejný vzhled jako převody času, nahoře odkaz **← Všechny pomůcky** a označení **5. třída · Matematika**. Navíc obsahuje čtyři příklady na vyzkoušení a připomenutí násobení a dělení deseti. Posuvník a animované posouvání desetinné čárky zůstávají zachované, včetně přesných výpočtů bez zaokrouhlování.

Odkaz zpět vede do nadřazené složky (`../`), tedy z `/delky/` do kořene webu. Pomůcka proto patří do přímé podsložky rozcestníku. Máš-li ji pod jiným názvem, například `/prevody/`, ponech tento název a nahraj oba soubory tam; nevytvářej vedle ní druhou kopii.

Pro pozdější změnu ročníku uprav text `5. třída` v horní části HTML. Bez databáze a externích služeb; ovládání potřebuje zapnutý JavaScript.

## Společný vzhled

Pomůcka načítá `../assets/common.css`. Při prvním nahrání nebo přechodu ze starší verze nahraj také složku **assets/** do kořene webu. Společný vzhled upravuj v tomto CSS; vlastní nákresy a ovládací prvky mají styly v indexu pomůcky. Verze CSS pro mezipaměť se doplňuje automaticky podle času změny souboru.

Společná patička se načítá z `../_includes/footer.php`. Složka **_includes/** musí být také v kořeni webu. Text věnování měň pouze v tomto společném souboru; vzhled patičky v `assets/common.css`.
