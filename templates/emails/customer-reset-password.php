<?php
/**
 * zGruzie – Obnovení hesla. Přepis WooCommerce emails/customer-reset-password.php.
 *
 * @package zGruzie
 * @var string $user_login
 * @var string $reset_key
 * @var int    $user_id
 */

defined( 'ABSPATH' ) || exit;

zg_email_set_preheader( __( 'Odkaz pro nastavení nového hesla.', 'bombora-email-bg-style' ) );

do_action( 'woocommerce_email_header', $email_heading, $email );

$zg_reset_url = add_query_arg(
	array(
		'key'   => $reset_key,
		'id'    => $user_id,
		'login' => rawurlencode( $user_login ),
	),
	wc_get_endpoint_url( 'lost-password', '', wc_get_page_permalink( 'myaccount' ) )
);
?>

<p class="zg-lead"><?php esc_html_e( 'Někdo požádal o obnovení hesla k vašemu účtu. Nové heslo si nastavíte přes tlačítko níže.', 'bombora-email-bg-style' ); ?></p>

<?php
echo zg_email_infobox( // phpcs:ignore WordPress.Security.EscapeOutput
	array(
		__( 'Uživatelské jméno', 'bombora-email-bg-style' ) => esc_html( $user_login ),
	)
);

echo zg_email_button( $zg_reset_url, __( 'Nastavit nové heslo', 'bombora-email-bg-style' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
?>
<p class="zg-muted" style="text-align:center;"><?php esc_html_e( 'Pokud jste o změnu nežádali, e-mail ignorujte – heslo zůstane stejné.', 'bombora-email-bg-style' ); ?></p>
<?php
do_action( 'woocommerce_email_footer', $email );
