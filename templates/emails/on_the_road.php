<?php
/**
 * zGruzie – Na cestě (modul Bombora Order Statuses, ID on_the_road).
 * Sledovací čísla bere z Flash Services (Stockisimo WMS).
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_tracking = zg_email_tracking_links( $order );
$zg_cfg      = zg_email_config();

zg_email_set_preheader( __( 'Zásilku převzal dopravce. Sledujte ji online.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Objednávku převzal dopravce a je na cestě k vám.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_tracking_html( $zg_tracking ); // phpcs:ignore WordPress.Security.EscapeOutput

echo zg_email_timeline_html( $order, 'shipped', $GLOBALS['zg_email_eta_text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput

$zg_compact = true;
include __DIR__ . '/_order-summary.php';

if ( ! empty( $zg_cfg['blog'] ) ) {
	echo zg_email_tip_html( // phpcs:ignore WordPress.Security.EscapeOutput
		__( 'Než balík dorazí', 'bombora-email-bg-style' ),
		__( 'Na blogu najdete recepty z gruzínské kuchyně a tipy, k čemu podávat gruzínské víno.', 'bombora-email-bg-style' ),
		__( 'Přečíst na blogu', 'bombora-email-bg-style' ),
		$zg_cfg['blog']
	);
}

do_action( 'woocommerce_email_footer', $email );
