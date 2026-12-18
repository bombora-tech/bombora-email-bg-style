<?php
/**
 * zGruzie – Zpracovávání objednávky (potvrzení nové objednávky zákazníkovi).
 * Přepis WooCommerce emails/customer-processing-order.php.
 *
 * Nadpis (WooCommerce → E-maily): „Děkujeme za objednávku“.
 * Bez nabídky produktů – zákazník právě nakoupil, e-mail má hlavně potvrdit a uklidnit.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

/* translators: %s: číslo objednávky */
zg_email_set_preheader( sprintf( __( 'Objednávku č. %s jsme přijali a připravujeme ji k odeslání.', 'bombora-email-bg-style' ), $order->get_order_number() ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Objednávku jsme přijali a sklad ji teď připravuje. O každém dalším kroku vám dáme vědět e-mailem.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Doprava', 'bombora-email-bg-style' ) => esc_html( $order->get_shipping_method() ?: '—' ),
		__( 'Platba', 'bombora-email-bg-style' )  => esc_html( $order->get_payment_method_title() ?: '—' ),
	)
);

if ( $order->get_customer_id() ) {
	echo zg_email_button( $order->get_view_order_url(), __( 'Zobrazit objednávku', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

include __DIR__ . '/_order-summary.php';

$zg_cfg = zg_email_config();
if ( zg_email_has_loyalty() ) {
	echo zg_email_tip_html( // phpcs:ignore WordPress.Security.EscapeOutput
		__( 'Sbíráte body', 'bombora-email-bg-style' ),
		sprintf( __( 'Za nákupy na %s dostáváte body do věrnostního programu a při další objednávce je můžete uplatnit.', 'bombora-email-bg-style' ), $zg_cfg['shop_name'] ),
		__( 'Jak věrnostní program funguje', 'bombora-email-bg-style' ),
		( $zg_cfg['loyalty'] ?: zg_email_loyalty_url() )
	);
}

do_action( 'woocommerce_email_footer', $email );
