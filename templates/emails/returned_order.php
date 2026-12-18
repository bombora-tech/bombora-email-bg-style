<?php
/**
 * zGruzie – Vráceno na sklad (modul Bombora Order Statuses, ID returned_order).
 * Bez nabídky – zákazník má problém, e-mail ho má jen informovat a nabídnout řešení.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_cfg = zg_email_config();

zg_email_set_preheader( __( 'Zásilku se nepodařilo doručit. Domluvme se, co dál.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Zásilku se bohužel nepodařilo doručit a vrátila se zpět k nám na sklad.', 'bombora-email-bg-style' ); ?></p>

<p><?php esc_html_e( 'Nejčastěji se tak stane, když se obsah během přepravy poškodil, zásilka nebyla včas vyzvednuta na výdejním místě, nebo jste nebyli v době doručení zastiženi.', 'bombora-email-bg-style' ); ?></p>

<p><strong><?php esc_html_e( 'Máte o objednávku stále zájem?', 'bombora-email-bg-style' ); ?></strong>
<?php esc_html_e( 'Odpovězte na tento e-mail a domluvíme se na opětovném odeslání nebo jiném řešení.', 'bombora-email-bg-style' ); ?></p>

<?php
/* translators: %s: číslo objednávky */
$zg_subject = sprintf( __( 'Vrácená objednávka %s', 'bombora-email-bg-style' ), $order->get_order_number() );
echo zg_email_button( 'mailto:' . $zg_cfg['email'] . '?subject=' . rawurlencode( $zg_subject ), __( 'Napsat nám', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

$zg_compact = true;
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
