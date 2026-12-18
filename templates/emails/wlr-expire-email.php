<?php
/**
 * zGruzie – WPLoyalty: Odměna brzy vyprší (ID wlr_expire_email).
 * Přepis wployalty/templates/emails/wlr-expire-email.php. Proměnné {wlr_…} doplní WPLoyalty.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Vaše odměna z věrnostního programu brzy vyprší.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Vaše odměna z věrnostního programu brzy vyprší. Využijte ji při příští objednávce, dokud platí.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Odměna', 'bombora-email-bg-style' )      => '{wlr_reward_name}',
		__( 'Platnost do', 'bombora-email-bg-style' ) => '{wlr_expiry_date}',
	)
);

echo zg_email_button( zg_email_loyalty_url(), __( 'Uplatnit odměnu', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

// Odkaz pro přátele (kampaň „Doporučte nás přátelům“) je ve WPLoyalty vypnutý → v e-mailu ho nezobrazujeme.

echo zg_email_loyalty_products_html( isset( $order ) ? $order : null ); // phpcs:ignore WordPress.Security.EscapeOutput

do_action( 'woocommerce_email_footer', $email );
