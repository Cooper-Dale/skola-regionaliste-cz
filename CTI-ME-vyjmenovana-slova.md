# Vyjmenovaná slova

Nahraj celou složku **vyjmenovana-slova** do kořene webu, vedle `delky/` a `cas/`. Kořenový rozcestník nepřepisuj. Soubor `pomucka.json` pomůcku zařadí do **Češtiny**, s pořadím 30.

Adresa po nahrání: **http://skola.regionaliste.cz/vyjmenovana-slova/**.

## Ovládání

- Vždy je vidět jen jedna řada. Přepíná se písmeny **B, L, M, P, S, V, Z**, tlačítky **Předchozí / Další** nebo klávesami **← / →**. Na krajích se seznam nezacykluje.
- Y/ý po příslušném písmenu je barevně zvýrazněné.
- Kliknutím na konkrétní slovo ho skryješ nebo odkryješ.
- **Skrýt všechna → Odkrýt další** slouží k opakování zpaměti. **Ukázat všechna** vrátí celou řadu. Při změně písmene se nová řada vždy zobrazí celá.
- U V je samostatně připomenutá předpona **vy-, vý-**. Uzavřená nápověda vysvětluje F a rozdíly mezi učebnicemi.

## Obsah a úpravy

Školní výběr obsahuje i místní jména Přibyslav, Litomyšl a Ruzyně; některé učebnice řadí nebo vybírají slova jinak. Není to úplný akademický soupis. Řady můžeš přizpůsobit učebnici v poli **rows** uvnitř `index.php`; zachovej všech sedm položek a jejich písmena. Počty slov, zvýraznění a skrývání se přizpůsobí automaticky.

Pravopis byl ověřen 26. 11. 2026 podle [Internetové jazykové příručky ÚJČ AV ČR – Vyjmenovaná slova](https://prirucka.ujc.cas.cz/?id=100). Nápověda je vlastní stručné vysvětlení.

Nahoře je návrat do kořene a označení **5. třída · Čeština**. `index.php` obsahuje HTML, JavaScript a specifické styly; společné CSS je v `assets/common.css`; bez databáze a externích závislostí. Pro zobrazení a přepínání řad je nutný JavaScript.

## Společný vzhled

Pomůcka načítá `../assets/common.css`. Při prvním nahrání nebo přechodu ze starší verze nahraj také složku **assets/** do kořene webu. Společný vzhled upravuj v tomto CSS; vlastní nákresy a ovládací prvky mají styly v indexu pomůcky. Verze CSS pro mezipaměť se doplňuje automaticky podle času změny souboru.

Společná patička se načítá z `../_includes/footer.php`. Složka **_includes/** musí být také v kořeni webu. Text věnování měň pouze v tomto společném souboru; vzhled patičky v `assets/common.css`.
