<?php
/**
 * zGruzie – Neúspěšná platba (zákazníkovi).
 * Přepis WooCommerce emails/customer-failed-order.php.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_compact = true;

/* translators: %s: číslo objednávky */
zg_email_set_preheader( sprintf( __( 'Platba za objednávku č. %s neprošla. Můžete ji zkusit znovu.', 'bombora-email-bg-style' ), $order->get_order_number() ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Platba za objednávku neprošla, takže ji zatím nemůžeme odeslat. Zkuste prosím zaplatit znovu – zboží máte pořád v objednávce.', 'bombora-email-bg-style' ); ?></p>

<?php
if ( $order->needs_payment() ) {
	echo zg_email_button( $order->get_checkout_payment_url(), __( 'Zaplatit znovu', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}
?>
<p class="zg-muted" style="text-align:center;"><?php esc_html_e( 'Nedaří se to? Odpovězte na tento e-mail a pomůžeme vám.', 'bombora-email-bg-style' ); ?></p>

<?php
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
