# Changelog

## [1.8.0] - 2026-12-27

### Přidáno
- Obchodní podmínky v PDF jako příloha potvrzení objednávky („Zpracovává se“) podle jazyka objednávky. PDF pro každý jazyk se vybírá ve *WooCommerce → Náhled e-mailů → Nastavení e-shopu*; bez výběru se nic nemění. Podmínky přiložené odjinud se nahradí, aby neodešly dvě verze.
- Testovací e-mail potvrzení obsahuje i přílohu.

## [1.7.11] - 2026-12-22

### Opraveno
- Náhled e-mailů v administraci: jako poslední objednávku už nevybere záznam o vrácení peněz (náhled zůstal prázdný).

## [1.7.10] - 2026-12-22

### Opraveno
- Předpokládané doručení: zkratka dne je v jazyce e-mailu (anglický e-mail na NL/FR webu měl den nizozemsky/francouzsky), v němčině s velkým písmenem, v angličtině „Tue 29 Dec“.

## [1.7.9] - 2026-12-22

### Opraveno
- Číslo objednávky v předmětu e-mailu: `{order_number}` (a `{order_date}`) se doplňuje přímo z objednávky. Dřív zůstal nevyplněný u e-mailů, jejichž třída pochází ze staršího snippetu nebo child šablony (zabaleno, na cestě, k vyzvednutí).
- DE, NL, SK: doplněno 9 chybějících textů e-mailu „připraveno k osobnímu vyzvednutí“ (odcházely česky).

## [1.7.8] - 2026-12-18

### Zabezpečení
- Náhled e-mailu (admin-post) posílá Content-Security-Policy bez skriptů a formulářů, nosniff, no-referrer a no-cache.
- Odstraněn ladicí výpis (háky, locale, doprava) z náhledu.
- Tlačítka: varianta jen z povolených hodnot.

## [1.7.7] - 2026-12-18

### Odebráno
- Ukázková objednávka z 1.7.6: při vykreslení ji jiné pluginy uložily jako skutečnou objednávku. Náhled vyžaduje existující objednávku.

## [1.7.6] - 2026-12-18

### Přidáno
- Náhled na e-shopu bez objednávek: ukázková neuložená objednávka (č. „TEST“) z posledních produktů.

## [1.7.5] - 2026-12-18

### Opraveno
- Texty e-mailu se během skládání berou z vlastní kopie .mo vynuceného jazyka (WPML String Translation k doméně přimíchával překlady jazyka webu).

## [1.7.4] - 2026-12-18

### Opraveno
- Během skládání e-mailu mají přednost překlady z .mo pluginu před překlady WPML String Translation (ty se řídí jazykem WPML a mohou být zastaralé).

## [1.7.3] - 2026-12-18

### Opraveno
- Jazyk e-mailu na webech s WPML, kde výchozí jazyk webu má vlastní překlad (FR): .mo se nahrává přímo do WP_Translation_Controller, bez filtrů, které ho přesměrovaly na jazyk webu.

## [1.7.2] - 2026-12-18

### Přidáno
- Náhled (debug): stav jazyka během vykreslení.

## [1.7.1] - 2026-12-18

### Opraveno
- Překlady se nahrávají do locale, které skutečně používá WordPress pro vyhledání překladů (WP_Translation_Controller), i když filtr „locale“ vrací jiný jazyk.

## [1.7.0] - 2026-12-18

### Přidáno
- Překlady FR (vous), IT (tu), PL (Ty) – fr_FR, it_IT, pl_PL.
- Svátky Francie, Itálie a Polska pro odhad doručení (doručení do FR/IT/PL 5–7 pracovních dní).

## [1.6.7] - 2026-12-18

### Opraveno
- Blok „Sledování zásilky“ z Flash Services se v e-mailech nevypisuje (sledování zobrazují šablony v jazyce e-mailu).

## [1.6.6] - 2026-12-18

### Opraveno
- Překlad názvu dopravy přes filtr woocommerce_order_shipping_method (řádek Doprava v souhrnu).

## [1.6.5] - 2026-12-18

### Přidáno
- Náhled (debug): přehled háků pod objednávkou a překladu dopravy.

## [1.6.4] - 2026-12-18

### Opraveno
- Název dopravy v e-mailu se překládá do jazyka e-mailu (WPML řetězce dopravy).

## [1.6.3] - 2026-12-18

### Přidáno
- Náhled: volba „Jako osobní vyzvednutí“ – vzhled e-mailu pro vyzvednutí na libovolné objednávce (např. EN/RU).

## [1.6.2] - 2026-12-18

### Opraveno
- Překlady se nahrávají do aktuálně aktivního locale (WP 6.5+), takže jazyk e-mailu platí i po přepnutí jazyka WPML/WCML.

## [1.6.1] - 2026-12-18

### Přidáno
- Osobní vyzvednutí: popis cesty ke skladu (konec areálu, velká modrá vrata).
- Náhled a testovací e-mail se vykreslí ve zvoleném jazyce i u objednávky v jiném jazyce.

## [1.6.0] - 2026-12-18

### Změněno
- Předpokládané doručení podle země doručení objednávky: CZ/SK 2–3, DE 2–4, NL 3–5, ostatní 5–7 pracovních dní od zabalení (od předání dopravci o den méně). Svátky ČR + země doručení. Nastavení „CZ:2-3, …, *:5-7“.

### Přidáno
- „Zabaleno“ u osobního vyzvednutí (local_pickup): předmět/nadpis „připravená k vyzvednutí“, adresa skladu, otevírací doba, tlačítko na mapu, kroužek s fajfkou, časová osa bez dalšího kroku (CZ/EN/RU).

## [1.5.0] - 2026-12-18

### Přidáno
- Předpokládané doručení podle e-shopu: od zabalení CZ/SK 2–3, DE 2–4, NL 3–5 pracovních dní (od předání dopravci o den méně); lze změnit v Nastavení e-shopu.
- Svátky země doručení (SK, DE, NL) se k českým svátkům a víkendům nepočítají jako pracovní dny.

## [1.4.2] - 2026-12-18

### Opraveno
- Šablony Zabaleno / Na cestě / K vyzvednutí / Vráceno na sklad se použijí i u starších tříd e-mailů v child šabloně (SK, DE, NL), které šablonu volají bez cesty „emails/“.

## [1.4.1] - 2026-12-18

### Opraveno
- Náhled e-mailů ukazuje nový design i na webech, kde je ještě zapnutý Email Template Customizer (jeho háky se v náhledu odpojí).

## [1.4.0] - 2026-12-18

### Přidáno
- **Více e-shopů:** *WooCommerce → Náhled e-mailů → Nastavení e-shopu* – logo (PNG/JPG), šířka loga, název obchodu, provozovatel, e-mail pro odpovědi, Facebook, Instagram, odkaz „Ohodnotit nákup“, stránka věrnostního programu. Prázdné pole = výchozí hodnota; bez loga se v hlavičce zobrazí název obchodu.
- Překlady **SK (sk_SK), DE (de_DE), NL (nl_NL)**; varianty jazyka (de_DE_formal, nl_BE…) použijí stejný překlad.
- Náhled e-mailů nabízí jazyky podle WPML (jinak jazyk webu).

### Změněno
- Obchodní podmínky v patičce = stránka nastavená ve WooCommerce (Pokročilé → Obchodní podmínky), v jazyce e-mailu.
- Texty s názvem obchodu (předměty Nový účet / Obnovení hesla, poznámka, věrnostní program) používají název z nastavení místo pevného „zGruzie.cz“.
- Tipy na věrnostní program jen na webech s WPLoyalty; tip na blog jen na webech s blogem.

## [1.3.0] - 2026-12-18

### Změněno
- Plugin přejmenován ze **zGruzie e-maily** (`zgruzie-emails`) na **Email BG Style** (`bombora-email-bg-style`) a převeden na modul Bombora Manageru (instalace a aktualizace z GitHub releasů, ověření SHA-256).
- Textová doména `bombora-email-bg-style` (překlady EN/RU v `languages/`).

### Obsah (z verzí 1.0–1.2 pod původním názvem)
- Šablony e-mailů WooCommerce: přijatá, čeká na vyřízení (bankovní spojení + QR platba WPify), zpracovává se, zrušená, vrácení peněz, neúspěšná platba, podrobnosti objednávky, poznámka, nový účet, obnovení hesla, e-maily pro obchod (nová / zrušená / neúspěšná objednávka).
- Šablony stavů Bombora Order Statuses: Zabaleno, Na cestě, K vyzvednutí, Vráceno na sklad (kroužek stavu, časová osa, orientační doručení v pracovních dnech, sledovací čísla z Flash Services).
- Šablony WPLoyalty: získané body, body brzy vyprší, odměna brzy vyprší, získaná odměna, narozeniny, nová úroveň – tlačítka na stránku Body & Odměny, tipy na nákup.
- Doporučené produkty (cross-sell / upsell / související, v jazyce objednávky), JPG kopie obrázků pro Outlook (WebP), tmavý režim, jazyk e-mailu podle objednávky (WPML), předměty a nadpisy CS/EN/RU.
- *WooCommerce → Náhled e-mailů*: náhled a testovací odeslání všech e-mailů v CS/EN/RU.
