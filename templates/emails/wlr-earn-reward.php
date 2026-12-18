<?php
/**
 * zGruzie – WPLoyalty: Získaná odměna (ID wlr_earn_reward_email). Zatím vypnuto, připraveno do budoucna.
 * Přepis wployalty/templates/emails/wlr-earn-reward.php. Proměnné {wlr_…} doplní WPLoyalty.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Ve věrnostním programu na vás čeká nová odměna.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Získali jste odměnu ve věrnostním programu. Uplatníte ji při příští objednávce.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Odměna', 'bombora-email-bg-style' ) => '{wlr_reward_display_name}',
	)
);

echo zg_email_button( zg_email_loyalty_url(), __( 'Uplatnit odměnu', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

echo zg_email_loyalty_products_html( isset( $order ) ? $order : null ); // phpcs:ignore WordPress.Security.EscapeOutput

do_action( 'woocommerce_email_footer', $email );
