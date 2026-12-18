<?php
/**
 * zGruzie – styly e-mailů (přepis WooCommerce emails/email-styles.php).
 *
 * Klidná paleta: teplý krémový podklad, šalvějová zelená pro akce, červená jen v pruhu s logem.
 * WooCommerce tyto styly vloží inline do HTML (Emogrifier), takže fungují i v Gmailu a Outlooku.
 * Výstup je čisté CSS – bez <style>.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

$c    = zg_email_config()['colors'];
$font = "'Raleway', 'Helvetica Neue', Helvetica, Arial, sans-serif";
?>
body, .zg-body { margin: 0; padding: 0; background-color: <?php echo esc_attr( $c['bg'] ); ?>; -webkit-text-size-adjust: 100%; }
.zg-outer { background-color: <?php echo esc_attr( $c['bg'] ); ?>; }
.zg-outer-cell { padding: 24px 8px; }
.zg-card { width: 100%; max-width: 600px; background-color: #ffffff; border-radius: 20px; overflow: hidden; }

.zg-header { background-color: #ffffff; border-bottom: 1px solid #EEEAE3; padding: 0; border-radius: 20px 20px 0 0; }
.zg-header-logo { padding: 16px 24px; }
.zg-header-order { padding: 16px 24px; font-family: <?php echo $font; // phpcs:ignore ?>; font-size: 13px; color: <?php echo esc_attr( $c['muted'] ); ?>; }
.zg-header-order strong { color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-logo { display: block; width: 96px; max-width: 96px; height: auto; border: 0; }

.zg-hero { padding: 28px 24px 6px; text-align: center; font-family: <?php echo $font; // phpcs:ignore ?>; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-ring-wrap { padding: 0 0 18px; }
.zg-ring { display: block; margin: 0 auto; width: 120px; height: 120px; border: 0; }
.zg-step { display: inline-block; margin: 0 0 10px; padding: 4px 12px; border-radius: 999px; background-color: <?php echo esc_attr( $c['soft'] ); ?>; font-size: 12px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: <?php echo esc_attr( $c['link'] ); ?>; }
.zg-eyebrow { margin: 0 0 6px; font-size: 13px; font-weight: 600; letter-spacing: 0.04em; color: <?php echo esc_attr( $c['muted'] ); ?>; }
.zg-h1 { margin: 0 0 10px; font-family: <?php echo $font; // phpcs:ignore ?>; font-size: 28px; line-height: 1.2; font-weight: 800; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-eta { display: inline-block; margin: 6px 0 0; padding: 8px 16px; background-color: <?php echo esc_attr( $c['soft'] ); ?>; border-radius: 999px; font-size: 14px; color: <?php echo esc_attr( $c['link'] ); ?>; }
.zg-eta strong { color: <?php echo esc_attr( $c['link'] ); ?>; }

.zg-content { padding: 14px 24px 28px; font-family: <?php echo $font; // phpcs:ignore ?>; color: <?php echo esc_attr( $c['text'] ); ?>; font-size: 15px; line-height: 1.6; }
.zg-lead { margin: 0 auto 26px; max-width: 440px; text-align: center; font-size: 16px; line-height: 1.6; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-content p { margin: 0 0 14px; }
.zg-muted { color: <?php echo esc_attr( $c['muted'] ); ?>; font-size: 13px; }

.zg-btn-wrap { margin: 0 auto 30px; }
.zg-btn { font-family: <?php echo $font; // phpcs:ignore ?>; }

.zg-box { margin: 0 0 24px; background-color: <?php echo esc_attr( $c['soft'] ); ?>; border-radius: 16px; }
.zg-box-cell { padding: 16px 18px 2px; }
.zg-box-label { margin: 0 0 2px !important; font-size: 12px; font-weight: 600; letter-spacing: 0.04em; color: <?php echo esc_attr( $c['muted'] ); ?>; }
.zg-box-value { margin: 0 0 14px !important; font-size: 16px; font-weight: 700; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-box-value a { color: <?php echo esc_attr( $c['link'] ); ?>; }

.zg-note { margin: 0 0 18px; background-color: #FAF8F4; border: 1px solid #EEEAE3; border-radius: 16px; }
.zg-note-inner { padding: 18px 22px 8px; }
.zg-note-text p { margin: 0 0 12px; font-size: 16px; line-height: 1.6; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-timeline { margin: 0 0 18px; font-family: <?php echo $font; // phpcs:ignore ?>; }

.zg-section { margin: 30px 0 6px; padding-top: 26px; border-top: 1px solid #EEEAE3; }
.zg-section-title { margin: 0 0 4px !important; font-size: 18px; font-weight: 800; color: <?php echo esc_attr( $c['text'] ); ?>; text-align: center; }
.zg-section-sub { margin: 0 0 18px !important; font-size: 14px; color: <?php echo esc_attr( $c['muted'] ); ?>; text-align: center; }
.zg-product-img { display: block; width: 100%; max-width: 160px; height: auto; margin: 0 auto; border-radius: 14px; background-color: #F7F5F1; border: 0; }
.zg-product-name { display: block; font-size: 14px; font-weight: 600; line-height: 1.35; color: <?php echo esc_attr( $c['text'] ); ?>; text-align: center; }
.zg-product-price { display: block; margin-top: 4px; font-size: 14px; font-weight: 700; color: <?php echo esc_attr( $c['link'] ); ?>; text-align: center; }

.zg-tip { margin: 26px 0 0; background-color: #FAF8F4; border-radius: 16px; }
.zg-tip-inner { padding: 18px 22px; }
.zg-tip-title { margin: 0 0 4px !important; font-weight: 800; font-size: 15px; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-tip-text { margin: 0 0 8px !important; font-size: 14px; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-tip-link { margin: 0 !important; font-size: 14px; font-weight: 700; }
.zg-tip-link a { color: <?php echo esc_attr( $c['link'] ); ?>; text-decoration: none; }

/* Rekapitulace objednávky (výstup WooCommerce: email-order-details.php, email-addresses.php) */
.zg-content h2 { margin: 28px 0 8px; font-family: <?php echo $font; // phpcs:ignore ?>; font-size: 16px; font-weight: 800; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-content h2 a { color: <?php echo esc_attr( $c['text'] ); ?>; text-decoration: none; }
.zg-content h3 { margin: 18px 0 6px; font-size: 14px; font-weight: 700; }
.td { color: <?php echo esc_attr( $c['text'] ); ?>; border: 0; border-bottom: 1px solid #EEEAE3; padding: 10px 0; vertical-align: middle; font-family: <?php echo $font; // phpcs:ignore ?>; }
table.td { border: 0; width: 100%; border-collapse: collapse; }
th.td { font-size: 12px; font-weight: 600; color: <?php echo esc_attr( $c['muted'] ); ?>; }
.order_item td { font-size: 14px; }
.zg-item-qty { color: #6E6A63; }
.zg-item-price { text-align: right; white-space: nowrap; }
.order_item img { border-radius: 10px; margin-right: 12px; vertical-align: middle; background-color: #F7F5F1; }
tfoot th.td, tfoot td.td { font-size: 14px; font-weight: 500; color: <?php echo esc_attr( $c['text'] ); ?>; }
tfoot tr:last-child th.td, tfoot tr:last-child td.td { font-size: 17px; font-weight: 800; border-bottom: 0; }
.address { padding: 14px 16px; color: <?php echo esc_attr( $c['text'] ); ?>; background-color: #FAF8F4; border: 0; border-radius: 14px; font-style: normal; font-size: 14px; }
.text { color: <?php echo esc_attr( $c['text'] ); ?>; font-family: <?php echo $font; // phpcs:ignore ?>; }
.link, .zg-content a { color: <?php echo esc_attr( $c['link'] ); ?>; }

.zg-footer { padding: 24px 24px 28px; background-color: #FAF8F4; text-align: center; font-family: <?php echo $font; // phpcs:ignore ?>; font-size: 13px; line-height: 1.6; color: <?php echo esc_attr( $c['muted'] ); ?>; }
.zg-footer p { margin: 0 0 10px; }
.zg-footer a { color: <?php echo esc_attr( $c['text'] ); ?>; text-decoration: none; font-weight: 600; }
.zg-footer-help { font-size: 15px; color: <?php echo esc_attr( $c['text'] ); ?>; }
.zg-footer-legal { margin: 14px 0 0 !important; font-size: 12px; color: #757069; }
.zg-footer-legal p { margin: 0; }

@media screen and (max-width: 620px) {
	.zg-outer-cell { padding: 0 !important; }
	.zg-card, .zg-header { border-radius: 0 !important; }
	.zg-hero { padding: 26px 22px 4px !important; }
	.zg-header-logo, .zg-header-order { padding: 14px 20px !important; }
	.zg-logo { width: 80px !important; }
	.zg-ring { width: 112px !important; height: 112px !important; }
	.zg-content { padding: 14px 22px 26px !important; }
	.zg-footer { padding: 22px 22px 26px !important; }
	.zg-h1 { font-size: 24px !important; }
	.zg-product-name { font-size: 13px !important; }
	.zg-box-cell { padding: 14px 16px 2px !important; }
	.zg-box-value { font-size: 15px !important; }
}

/* Tmavý režim – Apple Mail (Mac/iPhone/iPad), Outlook pro Mac/iOS/Android, Thunderbird, Hey.
   Gmail a Outlook pro Windows / Outlook.com media query nepodporují a barvy si převádějí samy. */
@media (prefers-color-scheme: dark) {
	body, .zg-body, .zg-outer { background-color: #171815 !important; }
	.zg-card { background-color: #22241F !important; }
	.zg-header { background-color: #FFFFFF !important; }
	.zg-hero, .zg-content, .zg-h1, .zg-lead, .zg-box-value, .zg-note-text p, .zg-section-title,
	.zg-product-name, .zg-item-title, .zg-item-price, .zg-tip-title, .zg-tip-text, .td, tfoot th.td, tfoot td.td, .order_item td, .zg-content h2, .zg-content h2 a,
	.zg-footer-help, .zg-footer a, .zg-tl-label, .zg-track-no, .address, .text { color: #ECE9E3 !important; }
	.zg-muted, .zg-eyebrow, .zg-box-label, .zg-section-sub, th.td, .zg-footer, .zg-footer-legal, .zg-tl-date, .zg-item-qty { color: #A9A49B !important; }
	.zg-step, .zg-eta, .zg-box { background-color: #2C3827 !important; }
	.zg-step, .zg-eta, .zg-eta strong, .zg-product-price, .link, .zg-content a, .zg-box-value a, .zg-tip-link a { color: #A9D08F !important; }
	.zg-note, .zg-tip, .zg-footer, .address { background-color: #2A2C27 !important; border-color: #34362F !important; }
	.td, .zg-section { border-color: #34362F !important; }
	.zg-btn-cell-secondary, .zg-btn-secondary { background-color: #2A2C27 !important; color: #ECE9E3 !important; border-color: #4A4C45 !important; }
	.zg-product-img { background-color: #2A2C27 !important; }
	a.zg-btn-primary { color: #FFFFFF !important; }
	.zg-product-name a { color: #ECE9E3 !important; }
}

.zg-product-price ins { text-decoration: none; }
.zg-product-price del { opacity: .7; font-weight: 400; }
