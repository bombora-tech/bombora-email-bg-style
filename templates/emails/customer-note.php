<?php
/**
 * zGruzie – Poznámka k objednávce (zákazníkovi).
 * Přepis WooCommerce emails/customer-note.php.
 *
 * Odchází, když v objednávce přidáte poznámku typu „Poznámka pro zákazníka“.
 * Nadpis (WooCommerce → E-maily → Poznámka zákazníka): „Máme pro vás zprávu k objednávce“.
 *
 * @package zGruzie
 * @var WC_Order $order
 * @var string   $customer_note
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( wp_trim_words( wp_strip_all_tags( (string) $customer_note ), 18, '…' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'K vaší objednávce jsme připsali poznámku:', 'bombora-email-bg-style' ); ?></p>

<table role="presentation" class="zg-note" width="100%" cellpadding="0" cellspacing="0"><tr><td class="zg-note-inner">
	<p class="zg-box-label"><?php echo esc_html( sprintf( __( 'Zpráva od %s', 'bombora-email-bg-style' ), zg_email_config()['shop_name'] ) ); ?></p>
	<div class="zg-note-text"><?php echo wp_kses_post( wpautop( wptexturize( make_clickable( $customer_note ) ) ) ); ?></div>
</td></tr></table>

<?php
if ( $order->get_customer_id() ) {
	echo zg_email_button( $order->get_view_order_url(), __( 'Zobrazit objednávku', 'bombora-email-bg-style' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput
}

$zg_compact = true;
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
