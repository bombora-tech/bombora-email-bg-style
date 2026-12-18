<?php
/**
 * zGruzie – Zabaleno (modul Bombora Order Statuses, ID packed_order).
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Objednávka je zabalená a čeká na předání dopravci.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Vaše objednávka je zabalená a připravená k předání dopravci. Jakmile ji převezme, pošleme vám odkaz na sledování zásilky.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_timeline_html( $order, 'packed', $GLOBALS['zg_email_eta_text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput

$zg_compact = true;
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
