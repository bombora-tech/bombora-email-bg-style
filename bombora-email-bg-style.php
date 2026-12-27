<?php
/**
 * Plugin Name:       Email BG Style
 * Plugin URI:        https://github.com/bombora-tech/bombora-email-bg-style
 * Description:       Jednotný design e-mailů WooCommerce a WPLoyalty (kroužek stavu, časová osa, orientační doručení, sledovací čísla z Flash Services, QR platba, doporučené produkty). Nahrazuje Email Template Customizer. Texty CS/EN/RU/SK/DE/NL/FR/IT/PL. Modul Bombora Manageru.
 * Version:           1.8.0
 * Author:            Bombora group s.r.o.
 * Text Domain:       bombora-email-bg-style
 * Domain Path:       /languages
 * Requires Plugins:  woocommerce
 * WC requires at least: 9.0
 *
 * @package Bombora\EmailBGStyle
 */

defined( 'ABSPATH' ) || exit;

define( 'ZG_EMAILS_VERSION', '1.8.0' );
define( 'ZG_EMAILS_DIR', plugin_dir_path( __FILE__ ) );
define( 'ZG_EMAILS_URL', plugin_dir_url( __FILE__ ) );

require_once ZG_EMAILS_DIR . 'inc/functions.php';
require_once ZG_EMAILS_DIR . 'inc/terms-pdf.php';

if ( is_admin() ) {
	require_once ZG_EMAILS_DIR . 'inc/admin-preview.php';
}

/**
 * Překlady (CS je výchozí text v kódu; EN/RU v languages/).
 *
 * E-maily se často posílají z administrace (změna stavu), kde je čeština, a WPML pro e-mail
 * přepíná jazyk zákazníka. Proto se překlad načítá podle aktuálního get_locale() znovu
 * při každé změně jazyka a před vykreslením e-mailu.
 */
function zg_emails_load_textdomain(): void {
	// Během skládání e-mailu platí jazyk objednávky (WPML) – nezávisle na tom, co mezitím přepne WPML/WooCommerce.
	$locale = (string) ( $GLOBALS['zg_email_force_locale'] ?? '' );
	if ( '' === $locale ) {
		$locale = (string) get_locale();
	}

	// switch_to_locale() / restore_current_locale() smaže všechny načtené překlady → kontrolujeme i skutečný stav.
	// WP 6.5+ ukládá překlady podle aktuálního locale → nahráváme do „kbelíku“ právě aktivního locale
	// (WPML/WCML může mezitím přepnout na jazyk objednávky nebo administrátora).
	$bucket = class_exists( 'WP_Translation_Controller' )
		? (string) WP_Translation_Controller::get_instance()->get_locale()
		: (string) get_locale();
	if ( '' === $bucket ) {
		$bucket = (string) get_locale();
	}
	$key    = $locale . '|' . $bucket;

	if ( ( $GLOBALS['zg_emails_locale'] ?? '' ) === $key && ( 0 === strpos( $locale, 'cs' ) || is_textdomain_loaded( 'bombora-email-bg-style' ) ) ) {
		return;
	}

	unload_textdomain( 'bombora-email-bg-style', true );

	$file = ZG_EMAILS_DIR . 'languages/bombora-email-bg-style-' . $locale . '.mo';
	if ( ! file_exists( $file ) ) {
		// Varianta jazyka (de_DE_formal, de_AT, nl_BE, en_AU…) → první soubor se stejným jazykem.
		$same = glob( ZG_EMAILS_DIR . 'languages/bombora-email-bg-style-' . substr( $locale, 0, 2 ) . '_*.mo' );
		$file = $same ? $same[0] : $file;
	}
	if ( file_exists( $file ) ) {
		if ( class_exists( 'WP_Translation_Controller' ) && class_exists( 'WP_Translations' ) ) {
			// Přímo do controlleru: load_textdomain() prochází filtry (WPML String Translation umí cestu k .mo
			// přesměrovat podle aktuálního locale), takže by se místo vynuceného jazyka načetl jazyk webu.
			global $l10n;
			$controller = WP_Translation_Controller::get_instance();
			if ( $controller->load_file( $file, 'bombora-email-bg-style', $bucket ) ) {
				$l10n['bombora-email-bg-style'] = new WP_Translations( $controller, 'bombora-email-bg-style' );
			}
		} else {
			load_textdomain( 'bombora-email-bg-style', $file, $bucket );
		}
	}

	$GLOBALS['zg_emails_locale'] = $key;
}

/**
 * Kód jazyka (WPML: cs, en, sk, de, nl, ru…) → locale. Bere locale z WPML, jinak výchozí mapa.
 */
function zg_emails_lang_locale( string $lang ): string {
	if ( '' === $lang ) {
		return '';
	}
	$active = apply_filters( 'wpml_active_languages', null, array( 'skip_missing' => 0 ) );
	if ( is_array( $active ) && ! empty( $active[ $lang ]['default_locale'] ) ) {
		return (string) $active[ $lang ]['default_locale'];
	}
	$map = array( 'cs' => 'cs_CZ', 'en' => 'en_US', 'ru' => 'ru_RU', 'sk' => 'sk_SK', 'de' => 'de_DE', 'nl' => 'nl_NL', 'pl' => 'pl_PL', 'fr' => 'fr_FR', 'it' => 'it_IT' );
	return $map[ $lang ] ?? '';
}

/**
 * Locale podle jazyka objednávky (WPML meta wpml_language): cs → cs_CZ, en → en_US, ru → ru_RU.
 */
function zg_emails_order_locale( $order ): string {
	if ( ! ( $order instanceof WC_Order ) ) {
		return '';
	}
	// Náhled / test: jazyk zvolený v administraci má přednost před jazykem objednávky.
	if ( ! empty( $GLOBALS['zg_email_preview_locale'] ) ) {
		return (string) $GLOBALS['zg_email_preview_locale'];
	}
	$lang = (string) $order->get_meta( 'wpml_language' );

	return zg_emails_lang_locale( $lang );
}

/**
 * Jazyk e-mailu: objednávka ($object / $email->order u WPLoyalty), jinak $email->lang (WPLoyalty u e-mailů bez objednávky).
 */
function zg_emails_use_email_locale( $email, $object = null ): void {
	$order = $object instanceof WC_Order ? $object : ( ( is_object( $email ) && ( $email->object ?? null ) instanceof WC_Order ) ? $email->object : ( ( is_object( $email ) && ( $email->order ?? null ) instanceof WC_Order ) ? $email->order : null ) );
	if ( $order ) {
		zg_emails_use_order_locale( $order );
		return;
	}
	$lang   = is_object( $email ) && ! empty( $email->lang ) ? substr( (string) $email->lang, 0, 2 ) : '';
	$locale = zg_emails_lang_locale( $lang );
	if ( '' !== $locale ) {
		$GLOBALS['zg_email_force_locale'] = $locale;
	}
	zg_emails_load_textdomain();
}

/**
 * Zapne jazyk objednávky pro skládaný e-mail.
 */
function zg_emails_use_order_locale( $order ): void {
	$locale = zg_emails_order_locale( $order );
	if ( '' !== $locale ) {
		$GLOBALS['zg_email_force_locale'] = $locale;
	}
	zg_emails_load_textdomain();
}

/**
 * Naše .mo má poslední slovo: WPML String Translation umí texty domény překládat přes filtr gettext
 * podle svého aktuálního jazyka (a svých uložených, případně starších překladů). Během skládání e-mailu
 * proto vracíme překlad přímo z načteného .mo vynuceného jazyka.
 */
function zg_emails_own_translation( $translation, $text, $context = null, $plural = null, $number = null ) {
	$locale = (string) ( $GLOBALS['zg_email_force_locale'] ?? '' );
	if ( '' === $locale ) {
		return $translation;
	}
	$mo = zg_emails_private_mo( $locale );
	if ( ! $mo ) {
		return 0 === strpos( $locale, 'cs' ) ? ( null !== $plural && 1 !== (int) $number ? $plural : $text ) : $translation;
	}
	return null !== $plural
		? $mo->translate_plural( $text, $plural, (int) $number, $context )
		: $mo->translate( $text, $context );
}

/**
 * Vlastní kopie .mo pro daný locale (mimo WordPress/WPML – nikdo ji nepřepíše ani nesloučí s jiným jazykem).
 */
function zg_emails_private_mo( string $locale ) {
	static $cache = array();
	if ( array_key_exists( $locale, $cache ) ) {
		return $cache[ $locale ];
	}
	$file = ZG_EMAILS_DIR . 'languages/bombora-email-bg-style-' . $locale . '.mo';
	if ( ! file_exists( $file ) ) {
		$same = glob( ZG_EMAILS_DIR . 'languages/bombora-email-bg-style-' . substr( $locale, 0, 2 ) . '_*.mo' );
		$file = $same ? $same[0] : $file;
	}
	$cache[ $locale ] = null;
	if ( file_exists( $file ) ) {
		if ( ! class_exists( 'MO' ) ) {
			require_once ABSPATH . WPINC . '/pomo/mo.php';
		}
		$mo = new MO();
		if ( $mo->import_from_file( $file ) ) {
			$cache[ $locale ] = $mo;
		}
	}
	return $cache[ $locale ];
}
add_filter( 'gettext_bombora-email-bg-style', static fn( $tr, $text ) => zg_emails_own_translation( $tr, $text ), 999, 2 );
add_filter( 'gettext_with_context_bombora-email-bg-style', static fn( $tr, $text, $ctx ) => zg_emails_own_translation( $tr, $text, $ctx ), 999, 3 );
add_filter( 'ngettext_bombora-email-bg-style', static fn( $tr, $single, $plural, $n ) => zg_emails_own_translation( $tr, $single, null, $plural, $n ), 999, 4 );

add_action( 'init', 'zg_emails_load_textdomain', 1 );
add_action( 'change_locale', 'zg_emails_load_textdomain' );
add_action( 'wpml_language_has_switched', 'zg_emails_load_textdomain' );
add_action( 'woocommerce_email_setup_locale', 'zg_emails_load_textdomain', 99 );
add_action( 'woocommerce_email_restore_locale', 'zg_emails_load_textdomain', 99 );
add_action( 'woocommerce_email_header', 'zg_emails_load_textdomain', 0 );
add_action( 'woocommerce_email_footer', 'zg_emails_load_textdomain', 0 );
// Vynucený jazyk platí, dokud se e-mail neodešle (WooCommerce obsah e-mailu někdy skládá víckrát).
// Po odeslání ho zrušíme, aby se nepřenesl do dalšího e-mailu v tomtéž požadavku.
add_action(
	'woocommerce_email_sent',
	static function () {
		unset( $GLOBALS['zg_email_force_locale'] );
	},
	999
);
add_filter(
	'woocommerce_mail_callback_params',
	static function ( $params ) {
		zg_emails_load_textdomain();
		return $params;
	},
	1
);

/**
 * Šablony e-mailů z pluginu mají přednost před šablonou WooCommerce, child šablonou i pluginy (Bombora Order Statuses, WPLoyalty).
 * Jen HTML e-maily (emails/…), ne textové (emails/plain/…).
 */
add_filter(
	'wc_get_template',
	static function ( $template, $template_name ) {
		// Vlastní stavy ze starších e-shopů (třídy e-mailů v child šabloně) volají šablonu bez „emails/“ – např. on_the_road.php.
		$zg_bare = array( 'packed_order.php', 'on_the_road.php', 'ready_to_pick.php', 'returned_order.php' );
		if ( in_array( (string) $template_name, $zg_bare, true ) ) {
			$template_name = 'emails/' . $template_name;
		}
		if ( 0 !== strpos( (string) $template_name, 'emails/' ) || false !== strpos( (string) $template_name, 'emails/plain/' ) ) {
			return $template;
		}

		$file = ZG_EMAILS_DIR . 'templates/emails/' . basename( (string) $template_name );
		zg_emails_load_textdomain(); // každá část e-mailu (hlavička, položky, patička) znovu ověří překlady

		return ( '_' !== basename( $file )[0] && file_exists( $file ) ) ? $file : $template;
	},
	50,
	2
);

/**
 * Předměty a nadpisy e-mailů jsou v kódu (překládají se s pluginem do EN/RU).
 * Pole ve WooCommerce → Nastavení → E-maily se pro tyto e-maily nepoužijí.
 */
function zg_emails_texts(): array {
	return array(
		'customer_processing_order' => array(
			'subject' => __( 'Potvrzení objednávky č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Děkujeme za objednávku', 'bombora-email-bg-style' ),
		),
		'packed_order'              => array(
			'subject' => __( 'Objednávka č. {order_number} je zabalená', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka je zabalená', 'bombora-email-bg-style' ),
		),
		'packed_order_pickup'       => array(
			'subject' => __( 'Objednávka č. {order_number} je připravená k vyzvednutí', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka je připravená k vyzvednutí', 'bombora-email-bg-style' ),
		),
		'on_the_road'               => array(
			'subject' => __( 'Objednávka č. {order_number} je na cestě', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka je na cestě', 'bombora-email-bg-style' ),
		),
		'ready_to_pick'             => array(
			'subject' => __( 'Objednávka č. {order_number} čeká na vyzvednutí', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka čeká na vyzvednutí', 'bombora-email-bg-style' ),
		),
		'customer_completed_order'  => array(
			'subject' => __( 'Objednávka č. {order_number} je doručená', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka je doručená', 'bombora-email-bg-style' ),
		),
		'customer_on_hold_order'    => array(
			'subject' => __( 'Objednávka č. {order_number} čeká na platbu', 'bombora-email-bg-style' ),
			'heading' => __( 'Čekáme na vaši platbu', 'bombora-email-bg-style' ),
		),
		'customer_cancelled_order'  => array(
			'subject' => __( 'Objednávka č. {order_number} byla zrušena', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka byla zrušena', 'bombora-email-bg-style' ),
		),
		'customer_refunded_order'   => array(
			'subject' => __( 'Vracíme vám peníze za objednávku č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Vracíme vám peníze', 'bombora-email-bg-style' ),
		),
		'customer_failed_order'     => array(
			'subject' => __( 'Platba za objednávku č. {order_number} neprošla', 'bombora-email-bg-style' ),
			'heading' => __( 'Platba neprošla', 'bombora-email-bg-style' ),
		),
		'customer_invoice'          => array(
			'subject' => __( 'Podrobnosti objednávky č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Podrobnosti objednávky', 'bombora-email-bg-style' ),
		),
		'wlr_earn_point_email'      => array(
			'subject' => __( 'Získali jste věrnostní body za svou objednávku!', 'bombora-email-bg-style' ),
			'heading' => __( 'Sleva při dalším nákupu', 'bombora-email-bg-style' ),
		),
		'wlr_expire_email'          => array(
			'subject' => __( 'Vaše odměna brzy vyprší!', 'bombora-email-bg-style' ),
			'heading' => __( 'Nepromeškejte svou odměnu! Platnost brzy skončí ⏳', 'bombora-email-bg-style' ),
		),
		'wlr_point_expire_email'    => array(
			'subject' => __( 'Vaše body brzy expirují ⏳', 'bombora-email-bg-style' ),
			'heading' => __( 'Nezmeškejte svou odměnu!', 'bombora-email-bg-style' ),
		),
		'customer_new_account'      => array(
			'subject' => sprintf( __( 'Vítejte na %s', 'bombora-email-bg-style' ), zg_email_config()['shop_name'] ),
			'heading' => __( 'Váš účet je připravený', 'bombora-email-bg-style' ),
		),
		'customer_reset_password'   => array(
			'subject' => sprintf( __( 'Obnovení hesla na %s', 'bombora-email-bg-style' ), zg_email_config()['shop_name'] ),
			'heading' => __( 'Nastavte si nové heslo', 'bombora-email-bg-style' ),
		),
		'wlr_earn_reward_email'     => array(
			'subject' => __( 'Získali jste odměnu ve věrnostním programu', 'bombora-email-bg-style' ),
			'heading' => __( 'Máte novou odměnu', 'bombora-email-bg-style' ),
		),
		'wlr_birthday_email'        => array(
			'subject' => __( 'Všechno nejlepší k narozeninám 🎂', 'bombora-email-bg-style' ),
			'heading' => __( 'Všechno nejlepší!', 'bombora-email-bg-style' ),
		),
		'wlr_new_level_email'       => array(
			'subject' => __( 'Postoupili jste na vyšší úroveň věrnostního programu', 'bombora-email-bg-style' ),
			'heading' => __( 'Gratulujeme k nové úrovni', 'bombora-email-bg-style' ),
		),
		'new_order'                 => array(
			'subject' => __( 'Nová objednávka č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Nová objednávka', 'bombora-email-bg-style' ),
		),
		'cancelled_order'           => array(
			'subject' => __( 'Zrušená objednávka č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka byla zrušena', 'bombora-email-bg-style' ),
		),
		'failed_order'              => array(
			'subject' => __( 'Neúspěšná platba – objednávka č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Platba neprošla', 'bombora-email-bg-style' ),
		),
		'returned_order'            => array(
			'subject' => __( 'Objednávka {order_number} se vrátila zpět k nám', 'bombora-email-bg-style' ),
			'heading' => __( 'Objednávka se vrátila zpět k nám', 'bombora-email-bg-style' ),
		),
		'customer_note'             => array(
			'subject' => __( 'Poznámka k objednávce č. {order_number}', 'bombora-email-bg-style' ),
			'heading' => __( 'Máme pro vás zprávu k objednávce', 'bombora-email-bg-style' ),
		),
	);
}

/**
 * Doplní {order_number} a {order_date} přímo z objednávky. Třídy e-mailů ze starších snippetů / child šablony
 * (packed_order, on_the_road, ready_to_pick…) tyto zástupné texty nemají, takže by zůstaly v předmětu nevyplněné.
 */
function zg_emails_fill_order_placeholders( $text, $order ) {
	if ( ! is_string( $text ) || ! ( $order instanceof WC_Order ) || false === strpos( $text, '{order_' ) ) {
		return $text;
	}
	return str_replace(
		array( '{order_number}', '{order_date}' ),
		array( (string) $order->get_order_number(), (string) wc_format_datetime( $order->get_date_created() ) ),
		$text
	);
}

// Totéž pro ostatní texty e-mailu (doplňkový obsah, předměty mimo náš seznam), které jdou přes WC_Email::format_string().
add_filter(
	'woocommerce_email_format_string',
	static function ( $text, $email = null ) {
		return zg_emails_fill_order_placeholders( $text, is_object( $email ) ? ( $email->object ?? null ) : null );
	},
	20,
	2
);

foreach ( array( 'subject', 'heading' ) as $zg_field ) {
	// Faktura má pro zaplacenou objednávku vlastní filtr (…_customer_invoice_paid) – použijeme stejné texty.
	foreach ( array_merge( array_keys( zg_emails_texts_ids() ), array( 'customer_invoice_paid' ) ) as $zg_hook_id ) {
		$zg_id = 'customer_invoice_paid' === $zg_hook_id ? 'customer_invoice' : $zg_hook_id;
		add_filter(
			'woocommerce_email_' . $zg_field . '_' . $zg_hook_id,
			static function ( $value, $object = null, $email = null ) use ( $zg_field, $zg_id ) {
				zg_emails_use_email_locale( $email, $object );
				$texts = zg_emails_texts();
				$key   = $zg_id;
				$order = ( $object instanceof WC_Order ) ? $object : ( ( is_object( $email ) && ( $email->object ?? null ) instanceof WC_Order ) ? $email->object : null );
				if ( 'packed_order' === $zg_id && zg_email_is_pickup( $order ) ) {
					$key = 'packed_order_pickup';
				}
				$text  = $texts[ $key ][ $zg_field ] ?? '';

				if ( '' === $text ) {
					return $value;
				}

				$text = zg_emails_fill_order_placeholders( $text, $order );

				return ( is_object( $email ) && method_exists( $email, 'format_string' ) ) ? $email->format_string( $text ) : $text;
			},
			20,
			3
		);
	}
}

/**
 * ID e-mailů s vlastními texty (bez volání __() při načtení pluginu – překlady se načítají až na init).
 */
function zg_emails_texts_ids(): array {
	return array_flip( array( 'customer_processing_order', 'customer_on_hold_order', 'customer_cancelled_order', 'customer_refunded_order', 'customer_failed_order', 'customer_invoice', 'packed_order', 'on_the_road', 'ready_to_pick', 'customer_completed_order', 'returned_order', 'customer_note', 'wlr_earn_point_email', 'wlr_expire_email', 'wlr_point_expire_email', 'customer_new_account', 'customer_reset_password', 'wlr_earn_reward_email', 'wlr_birthday_email', 'wlr_new_level_email', 'new_order', 'cancelled_order', 'failed_order' ) );
}

/**
 * Bombora Order Statuses a WPLoyalty registrují vlastní e-maily; bez Email Template Customizeru musí mít
 * zapnutý HTML formát – kontrola v administraci (jen upozornění).
 */
add_action(
	'admin_notices',
	static function () {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! function_exists( 'get_current_screen' ) ) {
			return;
		}
		$screen = get_current_screen();
		if ( ! $screen || 'woocommerce_page_wc-settings' !== $screen->id || empty( $_GET['tab'] ) || 'email' !== $_GET['tab'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		if ( is_plugin_active( 'woocommerce-email-template-customizer/woocommerce-email-template-customizer.php' ) || defined( 'VIWEC_VERSION' ) ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Email BG Style: dokud je aktivní Email Template Customizer, používají se jeho šablony u e-mailů, pro které má šablonu.', 'bombora-email-bg-style' ) . '</p></div>';
		}
	}
);
