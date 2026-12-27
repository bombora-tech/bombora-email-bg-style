# Email BG Style

Jednotný design e-mailů WooCommerce + WPLoyalty pro e-shopy Bombora group (zGruzie.cz a další). Modul **Bombora Manageru** – instaluje a aktualizuje se v *Bombora → Moduly*.

- Šablony: `templates/emails/` (přebíjí WooCommerce, Bombora Order Statuses i WPLoyalty – filtr `wc_get_template`).
- Funkce (kroužek stavu, časová osa, odhad doručení, doporučené produkty, jazyk e-mailu): `inc/functions.php`.
- Náhled a testovací odeslání: *WooCommerce → Náhled e-mailů* (`inc/admin-preview.php`).
- PDF obchodních podmínek k potvrzení objednávky, podle jazyka: `inc/terms-pdf.php`, výběr souborů v nastavení na stránce náhledu.
- Překlady: `languages/bombora-email-bg-style-{en_US,en_GB,ru_RU}.po/.mo` (čeština je výchozí text v kódu).
- Nastavení na e-shop (logo, barvy, odkazy): filtr `zg_email_config`.

Pozn.: e-maily stavů Zabaleno / Na cestě / K vyzvednutí / Vráceno na sklad odesílá modul **Bombora Order Statuses** – ten musí zůstat aktivní. Plugin Email Template Customizer (Mailonix) se po nasazení vypíná.

## Vydání
Push do `main` se zvýšenou verzí v hlavičce → GitHub Action sestaví `bombora-email-bg-style.zip` + `.sha256` a vytvoří release `vX.Y.Z`.
