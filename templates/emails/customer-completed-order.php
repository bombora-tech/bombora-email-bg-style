<?php
/**
 * zGruzie – Vyřízená objednávka (doručeno).
 * Přepis WooCommerce emails/customer-completed-order.php.
 *
 * Tady je místo pro cross-sell: zákazník má zboží v ruce a ví, jestli mu chutná.
 * Produkty = Cross-sells zakoupených produktů (WooCommerce → Produkt → Propojené produkty),
 * pak upselly a související. Jen skladem, bez toho, co už koupil.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Objednávka je doručená. Dobrou chuť!', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Děkujeme, že nakupujete gruzínské speciality u nás. Ať vám chutnají!', 'bombora-email-bg-style' ); ?></p>

<?php
$zg_review = zg_email_config()['review'] ?? '';
if ( $zg_review ) {
	echo zg_email_button( $zg_review, __( 'Ohodnotit nákup', 'bombora-email-bg-style' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput
}

echo zg_email_products_html( // phpcs:ignore WordPress.Security.EscapeOutput
	zg_email_recommended_products( $order, 3 ),
	__( 'Mohlo by vám chutnat', 'bombora-email-bg-style' ),
	__( 'Vybrali jsme k tomu, co jste si objednali.', 'bombora-email-bg-style' )
);

$zg_compact = true;
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
