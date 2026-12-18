<?php
/**
 * zGruzie – WPLoyalty: Získané body (ID wlr_earn_point_email).
 * Přepis wployalty/templates/emails/wlr-earn-point.php.
 *
 * Proměnné {wlr_…} nahrazuje WPLoyalty až po vykreslení šablony.
 * Nadpis (WooCommerce → E-maily → Points earned): „Připsali jsme vám {wlr_earn_point} bodů“.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( sprintf( __( 'Nové body ve věrnostním programu %s', 'bombora-email-bg-style' ), zg_email_config()['shop_name'] ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Děkujeme za nákup. Body máte na účtu ve věrnostním programu a uplatnit je můžete při další objednávce.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Připsané body', 'bombora-email-bg-style' )  => '+{wlr_earn_point}',
		__( 'Body na účtu', 'bombora-email-bg-style' )   => '{wlr_user_point}',
	)
);

echo zg_email_button( zg_email_loyalty_url(), __( 'Uplatnit body', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

// Odkaz pro přátele (kampaň „Doporučte nás přátelům“) je ve WPLoyalty vypnutý → v e-mailu ho nezobrazujeme.

// „Doplňující obsah“ z nastavení WooCommerce záměrně nevypisujeme (texty jsou v šabloně, přeložené).
if ( false && ! empty( $additional_content ) ) {
	echo '<div class="zg-muted">' . wp_kses_post( wpautop( wptexturize( $additional_content ) ) ) . '</div>';
}

echo zg_email_loyalty_products_html( isset( $order ) ? $order : null ); // phpcs:ignore WordPress.Security.EscapeOutput

do_action( 'woocommerce_email_footer', $email );
