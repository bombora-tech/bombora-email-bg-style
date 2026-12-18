<?php
/**
 * zGruzie – WPLoyalty: Nová úroveň (ID wlr_new_level_email). Zatím vypnuto, připraveno do budoucna.
 * Přepis wployalty/templates/emails/wlr-new-level-email.php. Proměnné {wlr_…} doplní WPLoyalty.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Ve věrnostním programu jste postoupili na vyšší úroveň.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Gratulujeme! Díky vašim nákupům jste ve věrnostním programu postoupili na vyšší úroveň.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Nová úroveň', 'bombora-email-bg-style' ) => '{wlr_level_name}',
		__( 'Body na účtu', 'bombora-email-bg-style' ) => '{wlr_user_point}',
	)
);

echo zg_email_button( zg_email_loyalty_url(), __( 'Zobrazit výhody', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput

echo zg_email_loyalty_products_html( isset( $order ) ? $order : null ); // phpcs:ignore WordPress.Security.EscapeOutput

do_action( 'woocommerce_email_footer', $email );
