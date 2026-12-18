<?php
/**
 * zGruzie – WPLoyalty: Narozeniny (ID wlr_birthday_email). Zatím vypnuto, připraveno do budoucna.
 * Přepis wployalty/templates/emails/wlr-birthday-email.php. Proměnné {wlr_…} doplní WPLoyalty.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'K narozeninám pro vás máme dárek.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Všechno nejlepší k narozeninám! Jako poděkování za vaši přízeň jsme vám ve věrnostním programu připravili dárek.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Dárek', 'bombora-email-bg-style' ) => '{wlr_earn_point_or_reward}',
	)
);

echo zg_email_button( zg_email_loyalty_url(), __( 'Uplatnit dárek', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

echo zg_email_loyalty_products_html( isset( $order ) ? $order : null ); // phpcs:ignore WordPress.Security.EscapeOutput

do_action( 'woocommerce_email_footer', $email );
