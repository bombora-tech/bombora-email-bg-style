<?php
/**
 * zGruzie – Nový účet. Přepis WooCommerce emails/customer-new-account.php.
 *
 * @package zGruzie
 * @var string $user_login
 * @var bool   $password_generated
 * @var string $set_password_url
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Váš účet na zGruzie.cz je připravený.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );
?>

<p class="zg-lead"><?php esc_html_e( 'Děkujeme za registraci. V účtu najdete své objednávky, adresy a věrnostní body.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Uživatelské jméno', 'bombora-email-bg-style' ) => esc_html( $user_login ),
	)
);

if ( ! empty( $password_generated ) && ! empty( $set_password_url ) ) {
	echo zg_email_button( $set_password_url, __( 'Nastavit heslo', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
} else {
	echo zg_email_button( wc_get_page_permalink( 'myaccount' ), __( 'Přejít do účtu', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
}

echo zg_email_tip_html( // phpcs:ignore WordPress.Security.EscapeOutput
	__( 'Sbíráte body', 'bombora-email-bg-style' ),
	__( 'Za nákupy na zGruzie.cz dostáváte body do věrnostního programu a při další objednávce je můžete uplatnit.', 'bombora-email-bg-style' ),
	__( 'Jak věrnostní program funguje', 'bombora-email-bg-style' ),
	zg_email_config()['loyalty']
);

do_action( 'woocommerce_email_footer', $email );
