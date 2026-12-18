<?php
/**
 * zGruzie – Neúspěšná objednávka (pro obchod). Přepis WooCommerce emails/admin-failed-order.php.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead">
	<?php
	/* translators: %s: jméno zákazníka */
	printf( esc_html__( 'Platba za objednávku zákazníka %s neprošla. Objednávka čeká na novou platbu.', 'bombora-email-bg-style' ), esc_html( $order->get_formatted_billing_full_name() ) );
	?>
</p>

<?php
echo zg_email_button( $order->get_edit_order_url(), __( 'Otevřít v administraci', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
