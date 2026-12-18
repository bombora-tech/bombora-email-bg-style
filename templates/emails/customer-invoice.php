<?php
/**
 * zGruzie – Podrobnosti objednávky / výzva k platbě (odesílá se ručně z administrace).
 * Přepis WooCommerce emails/customer-invoice.php.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_pay = $order->needs_payment();

/* translators: %s: číslo objednávky */
zg_email_set_preheader( sprintf( __( 'Podrobnosti objednávky č. %s.', 'bombora-email-bg-style' ), $order->get_order_number() ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead">
	<?php
	if ( $zg_pay ) {
		esc_html_e( 'Posíláme podrobnosti vaší objednávky. Zaplatit ji můžete jedním kliknutím přes tlačítko níže.', 'bombora-email-bg-style' );
	} else {
		esc_html_e( 'Posíláme podrobnosti vaší objednávky.', 'bombora-email-bg-style' );
	}
	?>
</p>

<?php
if ( $zg_pay ) {
	echo zg_email_button( $order->get_checkout_payment_url(), __( 'Zaplatit objednávku', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
} elseif ( $order->get_customer_id() ) {
	echo zg_email_button( $order->get_view_order_url(), __( 'Zobrazit objednávku', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
