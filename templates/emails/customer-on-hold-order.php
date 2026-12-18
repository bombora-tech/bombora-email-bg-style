<?php
/**
 * zGruzie – Čeká na vyřízení (objednávka čeká na platbu, typicky bankovní převod).
 * Přepis WooCommerce emails/customer-on-hold-order.php.
 *
 * Platební údaje a QR kód (WPify QR platba, BACS) vkládají platební pluginy přes háky
 * woocommerce_email_before_order_table – zobrazí se nad rekapitulací objednávky.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_is_transfer = in_array( $order->get_payment_method(), array( 'bacs', 'wpify_woo_qr_payment', 'wpify-woo-qr-payment' ), true )
	|| false !== stripos( (string) $order->get_payment_method(), 'bacs' )
	|| false !== stripos( (string) $order->get_payment_method(), 'qr' );

/* translators: %s: číslo objednávky */
zg_email_set_preheader( sprintf( __( 'Objednávka č. %s čeká na platbu. Platební údaje a QR kód najdete v e-mailu.', 'bombora-email-bg-style' ), $order->get_order_number() ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead">
	<?php
	if ( $zg_is_transfer ) {
		esc_html_e( 'Děkujeme za objednávku. Zbývá ji zaplatit bankovním převodem – platební údaje a QR kód najdete níže. Jakmile se platba připíše na náš účet, pošleme vám e-mail s potvrzením a začneme objednávku připravovat.', 'bombora-email-bg-style' );
	} else {
		esc_html_e( 'Děkujeme za objednávku. Čekáme na potvrzení platby – jakmile ji dostaneme, začneme objednávku připravovat.', 'bombora-email-bg-style' );
	}
	?>
</p>

<?php
// Částka a variabilní symbol pod sebou (label: hodnota).
echo '<table role="presentation" class="zg-box" width="100%" cellpadding="0" cellspacing="0"><tr><td class="zg-box-cell" align="center" style="padding:14px 18px;text-align:center;">'
	. '<p class="zg-box-value" style="margin:0 !important;font-size:15px;font-weight:400;line-height:1.7;">'
	. '<span style="white-space:nowrap;">' . esc_html__( 'K úhradě', 'bombora-email-bg-style' ) . ': <strong>' . wp_kses_post( $order->get_formatted_order_total() ) . '</strong></span>'
	. '<br />'
	. '<span style="white-space:nowrap;">' . esc_html__( 'Variabilní symbol', 'bombora-email-bg-style' ) . ': <strong>' . esc_html( $order->get_order_number() ) . '</strong></span>'
	. '</p></td></tr></table>'; // phpcs:ignore WordPress.Security.EscapeOutput

include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
