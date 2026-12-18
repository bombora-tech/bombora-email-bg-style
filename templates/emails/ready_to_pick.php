<?php
/**
 * zGruzie – Připraveno k vyzvednutí (modul Bombora Order Statuses, ID ready_to_pick).
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_tracking = zg_email_tracking_links( $order );

zg_email_set_preheader( __( 'Zásilka čeká na výdejním místě.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Zásilka je připravená na výdejním místě. Vyzvedněte si ji prosím co nejdříve – po uplynutí úložní doby se vrací zpět k nám.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_tracking_html( $zg_tracking ); // phpcs:ignore WordPress.Security.EscapeOutput

$zg_compact = true;
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
