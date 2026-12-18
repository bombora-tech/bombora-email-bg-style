<?php
/**
 * zGruzie – Vrácení peněz (úplné i částečné).
 * Přepis WooCommerce emails/customer-refunded-order.php.
 *
 * @package zGruzie
 * @var WC_Order $order
 * @var bool     $partial_refund
 */

defined( 'ABSPATH' ) || exit;

$zg_compact = true;
$zg_refunds = $order->get_refunds();
$zg_amount  = ! empty( $partial_refund ) && $zg_refunds ? abs( (float) $zg_refunds[0]->get_amount() ) : (float) $order->get_total_refunded();
$zg_amount  = wc_price( $zg_amount, array( 'currency' => $order->get_currency() ) );

/* translators: %s: číslo objednávky */
zg_email_set_preheader( sprintf( __( 'K objednávce č. %s vám vracíme peníze.', 'bombora-email-bg-style' ), $order->get_order_number() ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Peníze jsme odeslali zpět stejnou cestou, jakou jste platili. Na účtu je obvykle uvidíte do několika pracovních dnů – záleží na bance.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Vracíme', 'bombora-email-bg-style' )    => wp_kses_post( $zg_amount ),
		__( 'Objednávka', 'bombora-email-bg-style' ) => esc_html( $order->get_order_number() ),
	)
);

include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
