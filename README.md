# Školní pomůcky

Malé interaktivní školní pomůcky v češtině pro domácí učení a procvičování. Matematika, čeština, angličtina a vlastivěda; běžné PHP, HTML, CSS a JavaScript bez databáze a sestavování.

**Web:** [skola.regionaliste.cz](http://skola.regionaliste.cz/)

## Repozitáře

- Hlavní repozitář: [Gitea](https://git.cerveny.duckdns.org/Cooper/skola-regionaliste-cz), místní remote `origin`.
- Zrcadlo: [GitHub](https://github.com/Cooper-Dale/skola-regionaliste-cz), místní remote `github`.

GitHub obsahuje stejnou větev `main` a její historii. Vývoj a nasazování na WEDOS vycházejí z hlavního repozitáře; GitHub není druhé produkční nasazení. Po změnách odešli `main` do obou repozitářů. Samostatný trvalý synchronizační proces na serveru nastavený není.

```sh
git push origin main
git push github main
```

## Spuštění

Vyžaduje PHP 7.4 nebo novější a moderní prohlížeč se zapnutým JavaScriptem. Pro místní náhled spusť v kořeni například:

```sh
php -S 127.0.0.1:8080
```

Otevři `http://127.0.0.1:8080/`. Provoz nevyžaduje balíčkovací systém ani připojení k mapovým službám. Jednotlivé pomůcky mají vlastní podsložku a metadata `pomucka.json`; rozcestník je najde automaticky.

Pravidla úprav jsou v [INSTRUKCE-PROJEKTU.md](INSTRUKCE-PROJEKTU.md), vzhled v [GRAFIKA-A-SOUBORY.md](GRAFIKA-A-SOUBORY.md). Podrobnosti jednotlivých pomůcek popisují soubory `CTI-ME-*.md`.

## Licence

Původní programový kód, vlastní české výukové texty a vlastní grafické prvky projektu jsou pod [licencí MIT](LICENSE), Copyright (c) 2026 Cooper Dale.

**MIT se nevztahuje na převzaté nahrávky ani geodata.** Jejich autoři, přesné soubory, licence, zdroje a provedené úpravy jsou uvedené v [THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md). Úplná znění použitých licencí Creative Commons jsou ve složce [LICENSES/](LICENSES/).

**DIBAVOD A02:** u podkladu použitých říčních linií nebylo při kontrole 27. 11. 2026 nalezeno jednoznačné licenční oprávnění k dalšímu šíření. Není označen jako MIT, Creative Commons ani public domain. Tento nevyřešený stav a kontrolované zdroje jsou výslovně popsané v přehledu převzatých podkladů; zveřejnění repozitáře samo o sobě žádné další oprávnění k těmto datům neuděluje.
