<?php
/**
 * zGruzie – Stornovaná objednávka (zákazníkovi).
 * Přepis WooCommerce emails/customer-cancelled-order.php.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_compact = true;

/* translators: %s: číslo objednávky */
zg_email_set_preheader( sprintf( __( 'Objednávku č. %s jsme zrušili.', 'bombora-email-bg-style' ), $order->get_order_number() ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Vaši objednávku jsme zrušili. Pokud jste ji už zaplatili, peníze vám vrátíme stejnou cestou, jakou jste platili.', 'bombora-email-bg-style' ); ?></p>
<p class="zg-lead"><?php esc_html_e( 'Jde o omyl, nebo chcete objednávku obnovit? Stačí odpovědět na tento e-mail.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_button( home_url( '/' ), __( 'Pokračovat v nákupu', 'bombora-email-bg-style' ), 'secondary' ); // phpcs:ignore WordPress.Security.EscapeOutput

include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
