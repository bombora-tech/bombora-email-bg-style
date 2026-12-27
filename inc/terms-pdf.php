<?php
/**
 * Obchodní podmínky v PDF jako příloha potvrzení objednávky (e-mail „Zpracovává se“), podle jazyka objednávky.
 *
 * PDF se vybírá ve WooCommerce → Náhled e-mailů → Nastavení e-shopu, zvlášť pro každý jazyk webu.
 * Dokud není nic vybráno, přílohy e-mailů se nemění.
 *
 * @package Bombora\EmailBGStyle
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hodnota z nastavení (ID média nebo URL PDF na tomto webu) → ID média, 0 = není to PDF v knihovně médií.
 */
function zg_email_terms_pdf_id( $value ): int {
	$value = trim( (string) $value );
	$id    = ctype_digit( $value ) ? (int) $value : ( '' !== $value ? (int) attachment_url_to_postid( $value ) : 0 );
	return $id && 'application/pdf' === get_post_mime_type( $id ) ? $id : 0;
}

/**
 * Cesta k PDF pro jazyk objednávky. Jazyk bez vlastního PDF dostane PDF výchozího jazyka webu.
 */
function zg_email_terms_pdf_path( string $lang ): string {
	$saved = get_option( 'zg_emails_settings', array() );
	$map   = is_array( $saved ) && is_array( $saved['terms_pdf'] ?? null ) ? $saved['terms_pdf'] : array();
	$def   = apply_filters( 'wpml_default_language', null );
	$def   = $def ? (string) $def : substr( (string) get_locale(), 0, 2 );
	foreach ( array_unique( array( $lang, $def ) ) as $code ) {
		$id   = zg_email_terms_pdf_id( $map[ $code ] ?? '' );
		$file = $id ? (string) get_attached_file( $id ) : '';
		if ( '' !== $file && is_readable( $file ) ) {
			return $file;
		}
	}
	return '';
}

/**
 * Přidá PDF podmínek k přílohám. Podmínky přiložené odjinud (child šablona, starší snippet) nahradí,
 * aby zákazník nedostal dvě různé verze. Ostatní přílohy zůstanou.
 */
function zg_email_add_terms_pdf( $attachments, string $lang ): array {
	$attachments = array_filter( (array) $attachments );
	$file        = zg_email_terms_pdf_path( $lang );
	if ( '' === $file ) {
		return $attachments;
	}
	$attachments   = array_filter(
		$attachments,
		static fn( $a ) => ! preg_match( '~(^|/)(obchodni-podminky|terms-and-conditions|polzovatelskoe-soglashenie)[^/]*\.pdf$~i', (string) $a )
	);
	$attachments[] = $file;
	return array_values( array_unique( $attachments ) );
}

/**
 * E-maily, ke kterým se podmínky přikládají.
 */
function zg_email_terms_pdf_emails(): array {
	return (array) apply_filters( 'zg_email_terms_pdf_emails', array( 'customer_processing_order' ) );
}

add_filter(
	'woocommerce_email_attachments',
	static function ( $attachments, $email_id = '', $order = null ) {
		if ( ! ( $order instanceof WC_Order ) || ! in_array( (string) $email_id, zg_email_terms_pdf_emails(), true ) ) {
			return $attachments;
		}
		return zg_email_add_terms_pdf( $attachments, (string) $order->get_meta( 'wpml_language' ) );
	},
	999,
	3
);
