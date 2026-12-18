<?php
/**
 * zGruzie – Zabaleno (modul Bombora Order Statuses, ID packed_order).
 * U osobního vyzvednutí (local_pickup) je to konečný stav → „připraveno k vyzvednutí“ s adresou skladu.
 *
 * @package zGruzie
 * @var WC_Order $order
 */

defined( 'ABSPATH' ) || exit;

$zg_pickup = zg_email_is_pickup( $order );
$zg_set    = zg_email_settings();

zg_email_set_preheader(
	$zg_pickup
		? __( 'Objednávka je zabalená a připravená k vyzvednutí na našem skladu.', 'bombora-email-bg-style' )
		: __( 'Objednávka je zabalená a čeká na předání dopravci.', 'bombora-email-bg-style' )
);

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<?php if ( $zg_pickup ) : ?>

<p class="zg-lead"><?php esc_html_e( 'Vaši objednávku jsme zabalili a můžete si ji vyzvednout na našem skladu.', 'bombora-email-bg-style' ); ?></p>

<?php
$zg_lines = array_filter(
	array(
		'📍' => (string) $zg_set['pickup_address'],
		'🚚' => __( 'Zajeďte až na konec areálu – sklad najdete u velkých modrých vrat.', 'bombora-email-bg-style' ),
		'🕒' => __( 'Po–Pá 7:00–15:00, mimo státní svátky', 'bombora-email-bg-style' ),
		/* translators: %s: číslo objednávky */
		'📦' => sprintf( __( 'Při vyzvednutí stačí nahlásit číslo objednávky %s.', 'bombora-email-bg-style' ), $order->get_order_number() ),
	)
);

if ( '' !== (string) $zg_set['pickup_address'] ) {
	echo '<table role="presentation" class="zg-box" width="100%" cellpadding="0" cellspacing="0"><tr><td class="zg-box-cell" style="padding:16px 18px 6px;">';
	foreach ( $zg_lines as $zg_icon => $zg_text ) {
		echo '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 10px;"><tr>'
			. '<td width="28" valign="top" style="font-size:16px;line-height:1.5;">' . $zg_icon . '</td>' // phpcs:ignore WordPress.Security.EscapeOutput
			. '<td valign="top" class="zg-box-value" style="font-size:15px;font-weight:500;line-height:1.5;">' . esc_html( $zg_text ) . '</td>'
			. '</tr></table>';
	}
	echo '</td></tr></table>';

	if ( '' !== (string) $zg_set['pickup_map'] ) {
		echo zg_email_button( (string) $zg_set['pickup_map'], __( 'Navigovat na sklad', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
		echo '<div style="height:24px;line-height:24px;">&nbsp;</div>';
	}
}

echo zg_email_timeline_html( $order, 'pickup_ready' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>

<?php else : ?>

<p class="zg-lead"><?php esc_html_e( 'Vaše objednávka je zabalená a připravená k předání dopravci. Jakmile ji převezme, pošleme vám odkaz na sledování zásilky.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_timeline_html( $order, 'packed', $GLOBALS['zg_email_eta_text'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput
?>

<?php endif; ?>

<?php
$zg_compact = true;
include __DIR__ . '/_order-summary.php';

do_action( 'woocommerce_email_footer', $email );
