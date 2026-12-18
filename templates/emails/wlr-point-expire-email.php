<?php
/**
 * zGruzie – WPLoyalty: Body brzy vyprší (ID wlr_point_expire_email).
 * Přepis wployalty/templates/emails/wlr-point-expire-email.php. Proměnné {wlr_…} doplní WPLoyalty.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Vaše věrnostní body brzy vyprší – uplatněte je při nákupu.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Část vašich věrnostních bodů brzy vyprší. Uplatněte je při příštím nákupu, dokud platí.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Body, které vyprší', 'bombora-email-bg-style' ) => '{wlr_expiry_points}',
		__( 'Platnost do', 'bombora-email-bg-style' ) => '{wlr_expiry_date}',
	)
);

echo zg_email_button( zg_email_loyalty_url(), __( 'Uplatnit body', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

// Odkaz pro přátele (kampaň „Doporučte nás přátelům“) je ve WPLoyalty vypnutý → v e-mailu ho nezobrazujeme.

echo zg_email_loyalty_products_html( isset( $order ) ? $order : null ); // phpcs:ignore WordPress.Security.EscapeOutput

do_action( 'woocommerce_email_footer', $email );
