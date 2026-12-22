<?php
/**
 * zGruzie – jednotný design e-mailů (nativní šablony WooCommerce).
 *
 * Součást pluginu Email BG Style (bombora-email-bg-style.php).
 *
 * Šablony:
 *   bricks-child/woocommerce/emails/email-header.php   – logo, kroužek stavu, nadpis, předpokládané doručení
 *   bricks-child/woocommerce/emails/email-footer.php   – kontakt, odkazy, sítě
 *   bricks-child/woocommerce/emails/email-styles.php   – CSS (WooCommerce ho vloží inline)
 *   bricks-child/woocommerce/emails/*.php              – obsah jednotlivých e-mailů
 *   bricks-child/wployalty/emails/*.php                – e-maily věrnostního programu
 *   bricks-child/assets/emails/zg-ring-*.png           – kroužky stavu (PNG – SVG Gmail/Outlook nezobrazí)
 *
 * Texty jsou v doméně „bombora-email-bg-style“ → překlad EN/RU (a jazyky dalších e-shopů)
 * přes WPML → Překlad řetězců.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Nastavení
 * ---------------------------------------------------------------------- */

/**
 * URL stránky v jazyce e-mailu (WPML): podle českého slugu najde stránku a vrátí odkaz na její překlad.
 */
function zg_email_page_url( string $path ): string {
	$page = get_page_by_path( $path );

	if ( $page ) {
		$id = (int) apply_filters( 'wpml_object_id', $page->ID, 'page', true );
		$url = get_permalink( $id );

		if ( $url ) {
			return $url;
		}
	}

	return home_url( '/' . trim( $path, '/' ) . '/' );
}

/**
 * Uložené nastavení e-shopu (WooCommerce → Náhled e-mailů → Nastavení e-shopu) s výchozími hodnotami.
 * Výchozí hodnoty pro zGruzie.cz odpovídají dřívějšímu pevnému nastavení.
 */
function zg_email_settings(): array {
	$host   = (string) preg_replace( '/^www\./', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	$is_zg  = false !== stripos( $host, 'zgruzie.cz' );
	$saved  = get_option( 'zg_emails_settings', array() );
	$saved  = is_array( $saved ) ? array_filter( $saved, static fn( $v ) => '' !== $v && null !== $v ) : array();
	$defaults = array(
		'logo'       => $is_zg ? ZG_EMAILS_URL . 'assets/zg-logo.png' : '',
		'logo_width' => 96,
		'shop_name'  => $is_zg ? 'zGruzie.cz' : $host,
		'company'    => 'Bombora group s.r.o.',
		'email'      => (string) get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) ),
		'facebook'   => 'https://facebook.com/zGruzie.cz/',
		'instagram'  => 'https://www.instagram.com/zGruzie.cz/',
		'review'     => $is_zg ? 'https://www.facebook.com/zGruzie.cz/reviews' : '',
		'loyalty'    => '',
		// Doručení od zabalení podle země doručení (pracovní dny), „*“ = ostatní země.
		'eta_countries' => 'CZ:2-3, SK:2-3, DE:2-4, NL:3-5, *:5-7',
		// Osobní vyzvednutí (doprava local_pickup) – jen e-shopy, které ho mají.
		'pickup_address' => $is_zg ? 'Sklad VonTom – zGruzie, Jiřice 3, 289 22 Jiřice' : '',
		'pickup_map'     => $is_zg ? 'https://maps.app.goo.gl/1jUx6ZnV7X4fjPpz8' : '',
	);
	$set = array_merge( $defaults, $saved );
	// „-“ = záměrně prázdné (např. bez Facebooku).
	return array_map( static fn( $v ) => '-' === $v ? '' : $v, $set );
}

/**
 * „2-4“ → [2, 4]; neplatné → null.
 */
function zg_email_parse_range( string $v ): ?array {
	if ( ! preg_match( '/^\s*(\d{1,2})\s*(?:[-–]\s*(\d{1,2}))?\s*$/u', $v, $m ) ) {
		return null;
	}
	$a = (int) $m[1];
	$b = isset( $m[2] ) && '' !== $m[2] ? (int) $m[2] : $a;
	return array( min( $a, $b ), max( $a, $b ) );
}

/**
 * Země doručení objednávky (ISO kód, velká písmena), jinak fakturační, jinak výchozí země obchodu.
 */
function zg_email_order_country( $order ): string {
	$c = '';
	if ( $order instanceof WC_Order ) {
		$c = $order->get_shipping_country() ?: $order->get_billing_country();
	}
	if ( ! $c && function_exists( 'wc_get_base_location' ) ) {
		$c = (string) ( wc_get_base_location()['country'] ?? '' );
	}
	return strtoupper( (string) $c );
}

/**
 * „CZ:2-3, SK:2-3, *:5-7“ → [ 'CZ' => [2,3], …, '*' => [5,7] ].
 */
function zg_email_parse_countries( string $v ): array {
	$out = array();
	foreach ( preg_split( '/[,;\n]+/', $v ) as $part ) {
		if ( preg_match( '/^\s*([A-Za-z]{2}|\*)\s*[:=]\s*(.+)$/', $part, $m ) ) {
			$r = zg_email_parse_range( $m[2] );
			if ( $r ) {
				$out[ strtoupper( $m[1] ) ] = $r;
			}
		}
	}
	return $out;
}

/**
 * Osobní vyzvednutí (WooCommerce local_pickup / pickup_location)?
 */
function zg_email_is_pickup( $order ): bool {
	if ( ! ( $order instanceof WC_Order ) ) {
		return false;
	}
	foreach ( $order->get_shipping_methods() as $item ) {
		if ( in_array( $item->get_method_id(), array( 'local_pickup', 'pickup_location' ), true ) ) {
			return (bool) apply_filters( 'zg_email_is_pickup', true, $order );
		}
	}
	return (bool) apply_filters( 'zg_email_is_pickup', false, $order );
}

/**
 * Je na webu věrnostní program WPLoyalty? (jinak se tipy na body v e-mailech nezobrazují)
 */
function zg_email_has_loyalty(): bool {
	return defined( 'WLR_PLUGIN_PATH' ) || defined( 'WLR_PLUGIN_VERSION' ) || class_exists( '\\Wlr\\App\\Router' );
}

/**
 * Nastavení e-shopu. Na SK/DE/NL… stačí upravit filtrem `zg_email_config`
 * (nebo hodnotami ve WooCommerce → Nastavení → E-maily: logo).
 */
function zg_email_config(): array {
	static $cache = array();
	$lang = (string) apply_filters( 'wpml_current_language', determine_locale() ) . '|' . ( $GLOBALS['zg_emails_locale'] ?? '' );

	if ( isset( $cache[ $lang ] ) ) {
		return $cache[ $lang ];
	}

	$set      = zg_email_settings();
	$terms_id = function_exists( 'wc_terms_and_conditions_page_id' ) ? (int) wc_terms_and_conditions_page_id() : 0;
	$terms_id = $terms_id ? (int) apply_filters( 'wpml_object_id', $terms_id, 'page', true ) : 0;
	$links    = array();
	if ( $terms_id ) {
		$links[ __( 'Obchodní podmínky', 'bombora-email-bg-style' ) ] = (string) get_permalink( $terms_id );
	}
	$social = array_filter(
		array(
			'Facebook'  => $set['facebook'],
			'Instagram' => $set['instagram'],
		)
	);

	$config = apply_filters(
		'zg_email_config',
		array(
			// Tmavé logo na bílé liště (PNG/JPG – SVG Gmail a Outlook nezobrazí). Prázdné = název obchodu textem.
			'logo'       => $set['logo'],
			'logo_width' => (int) $set['logo_width'],
			'assets'     => ZG_EMAILS_URL . 'assets/',
			'shop_name'  => $set['shop_name'],
			'company'    => $set['company'],
			'email'      => $set['email'],
			'colors'     => array(
				'brand'   => '#D31014', // rezerva (v designu A se nepoužívá)
				'button'  => '#4F7A3E', // šalvějová zelená, bílý text 5:1
				'link'    => '#3F6630',
				'soft'    => '#EEF3E8',
				'track'   => '#E4E9DE',
				'text'    => '#33352F',
				'muted'   => '#6E6A63',
				'bg'      => '#F4F1EC',
				'amber'   => '#B86E1F',
			),
			// Patička: obchodní podmínky (stránka z WooCommerce → Pokročilé) + sociální sítě.
			'links'      => $links,
			'social'     => $social,
			'loyalty'    => $set['loyalty'],
			'review'     => $set['review'], // tlačítko „Ohodnotit nákup“ v e-mailu Doručeno (prázdné = bez tlačítka)
			'blog'       => zg_email_blog_url(), // prázdné = web nemá blog → tip v e-mailu Na cestě se nezobrazí
		)
	);

	$cache[ $lang ] = $config;

	return $config;
}

/* -------------------------------------------------------------------------
 * Fáze objednávky, časy změn stavu
 * ---------------------------------------------------------------------- */

/**
 * Fáze podle e-mailu: received | packed | shipped | delivered | returned | ''.
 */
function zg_email_stage( $email ): string {
	if ( ! is_object( $email ) || empty( $email->id ) || ! ( ( $email->object ?? null ) instanceof WC_Order ) ) {
		return '';
	}

	$map = apply_filters(
		'zg_email_stage_map',
		array(
			'customer_processing_order' => 'received',
			'customer_on_hold_order'    => 'received',
			'packed_order'              => 'packed',
			'on_the_road'               => 'shipped',
			'ready_to_pick'             => 'pickup',
			'customer_completed_order'  => 'delivered',
			'returned_order'            => 'returned',
			'customer_failed_order'     => 'failed',
		)
	);

	$stage = (string) ( $map[ $email->id ] ?? '' );

	// Osobní vyzvednutí: „Zabaleno“ je konečný stav → připraveno k vyzvednutí na skladu.
	if ( 'packed' === $stage && zg_email_is_pickup( $email->object ) ) {
		$stage = 'pickup_ready';
	}

	return $stage;
}

/**
 * Ukládá čas první změny do každého stavu (meta `_zg_status_log`) – pro časovou osu v e-mailech.
 * Funguje pro objednávky od nasazení; u starších se doplní datum vytvoření a dokončení z WooCommerce.
 */
add_action(
	'woocommerce_order_status_changed',
	static function ( $order_id, $from, $to, $order ) {
		if ( ! $order instanceof WC_Order ) {
			return;
		}

		$log = (array) $order->get_meta( '_zg_status_log', true );

		if ( empty( $log[ $to ] ) ) {
			$log[ $to ] = time();
			$order->update_meta_data( '_zg_status_log', $log );
			$order->save_meta_data();
		}
	},
	5,
	4
);

/**
 * Časy fází: [ 'received' => ts, 'packed' => ts, 'shipped' => ts, 'delivered' => ts ].
 */
function zg_email_stage_times( WC_Order $order ): array {
	$log   = (array) $order->get_meta( '_zg_status_log', true );
	$times = array(
		'received'  => $log['processing'] ?? ( $order->get_date_paid() ? $order->get_date_paid()->getTimestamp() : ( $order->get_date_created() ? $order->get_date_created()->getTimestamp() : 0 ) ),
		'packed'    => $log['zabaleno'] ?? 0,
		'shipped'   => $log['arrival-shipment'] ?? ( $log['to_pick'] ?? 0 ),
		'delivered' => $log['completed'] ?? ( $order->get_date_completed() ? $order->get_date_completed()->getTimestamp() : 0 ),
	);

	return apply_filters( 'zg_email_stage_times', $times, $order );
}

/**
 * Svátky (Y-m-d), které se nepočítají jako pracovní dny. Výchozí: Česko (sklad je v ČR).
 * K českým (sklad je v ČR) se přidají svátky země doručení (SK, DE, NL, FR, IT, PL). Filtr `zg_email_holidays`.
 */
function zg_email_holidays( int $year, string $country = 'cz' ): array {
	static $cache = array();
	$country = strtolower( $country );
	if ( isset( $cache[ $country . $year ] ) ) {
		return $cache[ $country . $year ];
	}

	// Velikonoční neděle (Gaussův algoritmus).
	$a = $year % 19; $b = intdiv( $year, 100 ); $c = $year % 100; $d = intdiv( $b, 4 ); $e = $b % 4;
	$f = intdiv( $b + 8, 25 ); $g = intdiv( $b - $f + 1, 3 ); $h = ( 19 * $a + $b - $d - $g + 15 ) % 30;
	$i = intdiv( $c, 4 ); $k = $c % 4; $l = ( 32 + 2 * $e + 2 * $i - $h - $k ) % 7; $m = intdiv( $a + 11 * $h + 22 * $l, 451 );
	$month  = intdiv( $h + $l - 7 * $m + 114, 31 );
	$day    = ( ( $h + $l - 7 * $m + 114 ) % 31 ) + 1;
	$easter = gmmktime( 12, 0, 0, $month, $day, $year );
	$e_off  = static fn( int $n ) => gmdate( 'm-d', $easter + $n * DAY_IN_SECONDS );

	// Sklad je v ČR → české svátky platí vždy, k nim svátky země doručení.
	$sets = array(
		'cz' => array( '01-01', '05-01', '05-08', '07-05', '07-06', '09-28', '10-28', '11-17', '12-24', '12-25', '12-26', $e_off( -2 ), $e_off( 1 ) ),
		// SK: 1. 9. a 17. 11. už nejsou dny pracovního klidu; 8. 5. a 15. 9. v roce 2026 také ne.
		'sk' => array_merge(
			array( '01-01', '01-06', '05-01', '07-05', '08-29', '11-01', '12-24', '12-25', '12-26', $e_off( -2 ), $e_off( 1 ) ),
			2026 === $year ? array() : array( '05-08', '09-15' )
		),
		// DE: celostátní svátky (zemské se neberou).
		'de' => array( '01-01', '05-01', '10-03', '12-25', '12-26', $e_off( -2 ), $e_off( 1 ), $e_off( 39 ), $e_off( 50 ) ),
		// NL: Koningsdag 27. 4. (v neděli 26. 4.), Bevrijdingsdag 5. 5. jen každých 5 let.
		'nl' => array_merge(
			array( '01-01', '12-25', '12-26', $e_off( 1 ), $e_off( 39 ), $e_off( 50 ) ),
			array( 7 === (int) gmdate( 'N', gmmktime( 12, 0, 0, 4, 27, $year ) ) ? '04-26' : '04-27' ),
			0 === $year % 5 ? array( '05-05' ) : array()
		),
		'fr' => array( '01-01', '05-01', '05-08', '07-14', '08-15', '11-01', '11-11', '12-25', $e_off( 1 ), $e_off( 39 ), $e_off( 50 ) ),
		'it' => array( '01-01', '01-06', '04-25', '05-01', '06-02', '08-15', '11-01', '12-08', '12-25', '12-26', $e_off( 1 ) ),
		// PL: od roku 2025 je dnem volna i Štědrý den.
		'pl' => array_merge(
			array( '01-01', '01-06', '05-01', '05-03', '08-15', '11-01', '11-11', '12-25', '12-26', $e_off( 1 ), $e_off( 60 ) ),
			$year >= 2025 ? array( '12-24' ) : array()
		),
	);

	$md   = array_unique( array_merge( $sets['cz'], $sets[ $country ] ?? array() ) );
	$days = array_map( static fn( $x ) => $year . '-' . $x, $md );

	return $cache[ $country . $year ] = (array) apply_filters( 'zg_email_holidays', $days, $year, $country );
}

/**
 * Přičte N pracovních dní (bez víkendů a svátků) k datu (timestamp, časová zóna webu).
 */
function zg_email_add_working_days( int $timestamp, int $days, string $country = 'cz' ): int {
	$date = ( new DateTimeImmutable( '@' . $timestamp ) )->setTimezone( wp_timezone() )->setTime( 12, 0 );

	while ( $days > 0 ) {
		$date = $date->modify( '+1 day' );

		if ( (int) $date->format( 'N' ) >= 6 || in_array( $date->format( 'Y-m-d' ), zg_email_holidays( (int) $date->format( 'Y' ), $country ), true ) ) {
			continue;
		}

		$days--;
	}

	return $date->getTimestamp();
}

/**
 * Orientační doručení jako text, např. „čt 18. 12. – po 21. 12.“, nebo ''.
 *
 * Pravidlo: od zabalení podle země doručení (CZ/SK 2–3, DE 2–4, NL 3–5, ostatní 5–7 pracovních dní),
 * od předání dopravci o den méně. Víkendy a svátky (ČR + země doručení) se nepočítají.
 * Potvrzení objednávky, doručeno a vrácení datum nemají.
 * Počty dní: filtr `zg_email_eta_days` (např. delší pro zahraniční e-shopy),
 * celý text: filtr `zg_email_eta`.
 */
function zg_email_eta_rules( $order = null ): array {
	$map     = zg_email_parse_countries( (string) zg_email_settings()['eta_countries'] );
	$country = zg_email_order_country( $order );
	$packed  = $map[ $country ] ?? ( $map['*'] ?? array( 5, 7 ) );

	return array(
		'packed'  => $packed,
		'shipped' => array( max( 1, $packed[0] - 1 ), max( 1, $packed[1] - 1 ) ), // dopravce má zásilku zhruba den po zabalení
	);
}

function zg_email_eta( WC_Order $order, string $stage ): string {
	$rules = (array) apply_filters(
		'zg_email_eta_days',
		zg_email_eta_rules( $order ),
		$order
	);

	$eta = '';

	if ( isset( $rules[ $stage ] ) ) {
		$times = zg_email_stage_times( $order );
		$base  = ! empty( $times[ $stage ] ) ? (int) $times[ $stage ] : time();
		$cc    = strtolower( zg_email_order_country( $order ) ?: 'cz' );
		$from  = zg_email_add_working_days( $base, (int) $rules[ $stage ][0], $cc );
		$to    = zg_email_add_working_days( $base, (int) $rules[ $stage ][1], $cc );

		$eta = $from === $to
			? zg_email_format_day( $from )
			: zg_email_format_day( $from ) . ' – ' . zg_email_format_day( $to );
	}

	return (string) apply_filters( 'zg_email_eta', $eta, $order, $stage );
}

/**
 * Den pro e-mail: „čt 18. 12.“ (zkratka dne podle jazyka e-mailu).
 */
function zg_email_format_day( int $timestamp ): string {
	// Vlastní zkratky: wp_date( 'D' ) bere názvy dnů podle jazyka webu, ne podle jazyka e-mailu (EN objednávka na NL/FR webu).
	static $days = array(
		'cs' => array( 'ne', 'po', 'út', 'st', 'čt', 'pá', 'so' ),
		'sk' => array( 'ne', 'po', 'ut', 'st', 'št', 'pi', 'so' ),
		'de' => array( 'So.', 'Mo.', 'Di.', 'Mi.', 'Do.', 'Fr.', 'Sa.' ),
		'nl' => array( 'zo', 'ma', 'di', 'wo', 'do', 'vr', 'za' ),
		'fr' => array( 'dim.', 'lun.', 'mar.', 'mer.', 'jeu.', 'ven.', 'sam.' ),
		'it' => array( 'dom', 'lun', 'mar', 'mer', 'gio', 'ven', 'sab' ),
		'pl' => array( 'niedz.', 'pon.', 'wt.', 'śr.', 'czw.', 'pt.', 'sob.' ),
		'ru' => array( 'вс', 'пн', 'вт', 'ср', 'чт', 'пт', 'сб' ),
		'en' => array( 'Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat' ),
	);
	$locale = (string) ( $GLOBALS['zg_email_force_locale'] ?? '' );
	$lang   = substr( '' !== $locale ? $locale : (string) get_locale(), 0, 2 );
	if ( ! isset( $days[ $lang ] ) ) {
		return mb_strtolower( wp_date( 'D', $timestamp ) ) . ' ' . wp_date( 'j. n.', $timestamp );
	}
	$day = $days[ $lang ][ (int) wp_date( 'w', $timestamp ) ];
	if ( 'en' === $lang ) {
		$months = array( 1 => 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' );
		return $day . ' ' . wp_date( 'j', $timestamp ) . ' ' . $months[ (int) wp_date( 'n', $timestamp ) ];
	}
	return $day . ' ' . wp_date( 'j. n.', $timestamp );
}

/* -------------------------------------------------------------------------
 * Stavební bloky
 * ---------------------------------------------------------------------- */

/**
 * Kroužek stavu – obrázek PNG (zaplnění 25 / 50 / 75 / 100 %, oranžový u vrácení).
 */
function zg_email_ring_html( string $stage ): string {
	$files = array(
		'received'  => 'zg-ring-1.png',
		'packed'    => 'zg-ring-2.png',
		'shipped'   => 'zg-ring-3.png',
		'delivered' => 'zg-ring-4.png',
		'returned'  => 'zg-ring-returned.png',
		'failed'    => 'zg-ring-failed.png',
		'pickup'    => 'zg-ring-3.png',
		'pickup_ready' => 'zg-ring-pickup.png',
	);

	if ( empty( $files[ $stage ] ) ) {
		return '';
	}

	$alt = array(
		'received'  => __( 'Objednávka přijata', 'bombora-email-bg-style' ),
		'packed'    => __( 'Objednávka zabalena', 'bombora-email-bg-style' ),
		'shipped'   => __( 'Objednávka na cestě', 'bombora-email-bg-style' ),
		'delivered' => __( 'Objednávka doručena', 'bombora-email-bg-style' ),
		'returned'  => __( 'Zásilka se vrátila', 'bombora-email-bg-style' ),
		'failed'    => __( 'Platba neprošla', 'bombora-email-bg-style' ),
		'pickup'    => __( 'Objednávka čeká na vyzvednutí', 'bombora-email-bg-style' ),
		'pickup_ready' => __( 'Objednávka je připravená k vyzvednutí', 'bombora-email-bg-style' ),
	);

	return '<img src="' . esc_url( zg_email_config()['assets'] . $files[ $stage ] ) . '" width="120" height="120" alt="' . esc_attr( $alt[ $stage ] ) . '" class="zg-ring" />';
}

/**
 * Časová osa (nejnovější nahoře, jako sledovací stránky dopravců).
 */
function zg_email_timeline_html( WC_Order $order, string $stage, string $eta = '' ): string {
	$cfg    = zg_email_config();
	$times  = zg_email_stage_times( $order );
	$labels = array(
		'received'  => __( 'Objednávku jsme přijali', 'bombora-email-bg-style' ),
		'packed'    => __( 'Objednávka je zabalená', 'bombora-email-bg-style' ),
		'shipped'   => __( 'Předáno dopravci', 'bombora-email-bg-style' ),
		'delivered' => __( 'Doručeno', 'bombora-email-bg-style' ),
	);

	// Osobní vyzvednutí: jen „přijato → připraveno k vyzvednutí“ (konečný stav, bez dalšího kroku).
	if ( 'pickup_ready' === $stage ) {
		$labels = array(
			'received' => $labels['received'],
			'packed'   => __( 'Připraveno k vyzvednutí', 'bombora-email-bg-style' ),
		);
		$stage  = 'packed';
	}

	$order_keys = array_keys( $labels );
	$current    = array_search( $stage, $order_keys, true );

	if ( false === $current ) {
		return '';
	}

	$rows = array();

	// Další krok (šedě), u „na cestě“ s předpokládaným doručením.
	if ( isset( $order_keys[ $current + 1 ] ) ) {
		$next   = $order_keys[ $current + 1 ];
		$rows[] = array(
			'label' => $labels[ $next ],
			'date'  => 'delivered' === $next
				? ( $eta ? sprintf( /* translators: %s: datum */ __( 'očekáváme %s', 'bombora-email-bg-style' ), $eta ) : __( 'v nejbližších dnech', 'bombora-email-bg-style' ) )
				: '',
			'done'  => false,
		);
	}

	for ( $i = $current; $i >= 0; $i-- ) {
		$key    = $order_keys[ $i ];
		$rows[] = array(
			'label' => $labels[ $key ],
			'date'  => ! empty( $times[ $key ] ) ? date_i18n( 'j. n. Y, G:i', (int) $times[ $key ] ) : '',
			'done'  => true,
		);
	}

	$html = '<table role="presentation" class="zg-timeline" width="100%" cellpadding="0" cellspacing="0">';

	foreach ( $rows as $n => $row ) {
		$dot   = $row['done'] ? $cfg['colors']['button'] : '#FFFFFF';
		$ring  = $row['done'] ? $cfg['colors']['button'] : '#B9B4AB';
		$color = $row['done'] ? $cfg['colors']['text'] : '#757069';
		$line  = $n < count( $rows ) - 1 ? '<div style="width:2px;height:26px;margin:4px auto 0;background:' . $cfg['colors']['track'] . ';"></div>' : '';

		$html .= '<tr>'
			. '<td width="28" valign="top" style="padding-top:5px;"><div style="width:10px;height:10px;margin:0 auto;border-radius:50%;background:' . $dot . ';border:2px solid ' . $ring . ';"></div>' . $line . '</td>'
			. '<td valign="top" style="padding:0 0 12px 8px;">'
			. '<div class="zg-tl-label" style="font-size:15px;font-weight:' . ( 0 === $n || ( 1 === $n && ! $rows[0]['done'] ) ? '700' : '500' ) . ';color:' . $color . ';">' . esc_html( $row['label'] ) . '</div>'
			. ( $row['date'] ? '<div class="zg-tl-date" style="font-size:13px;color:#757069;">' . esc_html( $row['date'] ) . '</div>' : '' )
			. '</td></tr>';
	}

	return $html . '</table>';
}

/**
 * URL pro odkaz: placeholdery WPLoyalty ({wlr_…}) se nahrazují až po vykreslení, esc_url by je rozbilo.
 */
function zg_email_url( string $url ): string {
	return preg_match( '/^\{wlr_[a-z_]+\}$/', $url ) ? $url : esc_url( $url );
}

/**
 * Tlačítko (bulletproof – plná plocha klikatelná i v Outlooku přes padding na <a>).
 */
function zg_email_button( string $url, string $label, string $variant = 'primary' ): string {
	$variant = 'secondary' === $variant ? 'secondary' : 'primary';
	$c       = zg_email_config()['colors'];
	$bg = 'primary' === $variant ? $c['button'] : '#FFFFFF';
	$fg = 'primary' === $variant ? '#FFFFFF' : $c['text'];
	$bd = 'primary' === $variant ? $c['button'] : '#D8D3CA';

	return '<table role="presentation" cellpadding="0" cellspacing="0" align="center" class="zg-btn-wrap"><tr><td align="center" class="zg-btn-cell-' . $variant . '" style="border-radius:999px;background:' . $bg . ';">'
		. '<a href="' . zg_email_url( $url ) . '" target="_blank" class="zg-btn zg-btn-' . $variant . '" style="display:inline-block;padding:14px 32px;border:1px solid ' . $bd . ';border-radius:999px;background:' . $bg . ';color:' . $fg . ';font-weight:700;font-size:15px;text-decoration:none;">'
		. esc_html( $label ) . '</a></td></tr></table>';
}

/**
 * Jemný informační box (klíčová data e-mailu: sledovací číslo, doprava, body …).
 *
 * @param array $rows [ 'Popisek' => 'hodnota (HTML povoleno)' ] – vedle sebe ve sloupcích.
 */
function zg_email_infobox( array $rows ): string {
	$count  = max( 1, count( $rows ) );
	// Dva sloupce (doprava + platba): první širší, aby se název dopravy nezalamoval.
	$widths = 2 === $count ? array( 60, 40 ) : array_fill( 0, $count, (int) floor( 100 / $count ) );
	$html   = '<table role="presentation" class="zg-box" width="100%" cellpadding="0" cellspacing="0"><tr>';
	$i      = 0;

	foreach ( $rows as $label => $value ) {
		$html .= '<td class="zg-box-cell" width="' . $widths[ $i++ ] . '%" valign="top">'
			. '<p class="zg-box-label">' . esc_html( $label ) . '</p>'
			. '<p class="zg-box-value">' . wp_kses_post( $value ) . '</p></td>';
	}

	return $html . '</tr></table>';
}

/**
 * Krátká textová nabídka / tip (jedna, k věci).
 */
function zg_email_tip_html( string $title, string $text, string $link_label, string $url ): string {
	return '<table role="presentation" class="zg-tip" width="100%" cellpadding="0" cellspacing="0"><tr><td class="zg-tip-inner">'
		. '<p class="zg-tip-title">' . esc_html( $title ) . '</p>'
		. '<p class="zg-tip-text">' . esc_html( $text ) . '</p>'
		. '<p class="zg-tip-link"><a href="' . zg_email_url( $url ) . '" target="_blank">' . esc_html( $link_label ) . ' &rarr;</a></p>'
		. '</td></tr></table>';
}

/* -------------------------------------------------------------------------
 * Cross-sell po doručení
 * ---------------------------------------------------------------------- */

/**
 * Doporučené produkty k objednávce: Cross-sells zakoupených produktů (WooCommerce → Produkt → Propojené produkty),
 * doplněné o upselly a pak o související produkty ze stejné kategorie.
 * Bez toho, co si zákazník už koupil, jen skladem a viditelné.
 *
 * @return array [ [ 'name', 'price_html', 'url', 'image' ], … ]
 */
function zg_email_recommended_products( WC_Order $order, int $limit = 3 ): array {
	$pre = apply_filters( 'zg_email_recommended_products', null, $order, $limit );

	if ( is_array( $pre ) ) {
		return $pre;
	}

	$bought = array();
	$pool   = array( 'cross' => array(), 'up' => array(), 'related' => array() );
	$lang   = (string) $order->get_meta( 'wpml_language' );
	$lang   = '' !== $lang ? $lang : (string) apply_filters( 'wpml_default_language', 'cs' );

	foreach ( $order->get_items() as $item ) {
		$product = $item->get_product();

		if ( ! $product ) {
			continue;
		}

		$parent   = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
		$bought[] = $parent->get_id();

		$pool['cross']   = array_merge( $pool['cross'], $parent->get_cross_sell_ids() );
		$pool['up']      = array_merge( $pool['up'], $parent->get_upsell_ids() );
		$pool['related'] = array_merge( $pool['related'], wc_get_related_products( $parent->get_id(), 6, $bought ) );
	}

	// Křížové a doplňkové produkty můžou ukazovat na jinou jazykovou verzi → převedeme na jazyk objednávky.
	$to_lang = static function ( $id ) use ( $lang ) {
		return (int) apply_filters( 'wpml_object_id', (int) $id, 'product', false, $lang );
	};
	$bought  = array_filter( array_map( $to_lang, $bought ) );
	$ids     = array_filter( array_map( $to_lang, array_merge( $pool['cross'], $pool['up'], $pool['related'] ) ) );
	$ids     = array_diff( array_unique( $ids ), $bought );
	$list    = array();

	foreach ( $ids as $id ) {
		$p = wc_get_product( $id );

		if ( ! $p || '' === trim( wp_strip_all_tags( $p->get_name() ) ) || ! $p->is_visible() || ! $p->is_in_stock() || ! $p->is_purchasable() ) {
			continue;
		}

		$list[] = array(
			'name'       => $p->get_name(),
			'price_html' => $p->get_price_html(),
			'url'        => $p->get_permalink(),
			'image'      => zg_email_image_url( (int) $p->get_image_id() ),
		);

		if ( count( $list ) >= $limit ) {
			break;
		}
	}

	return $list;
}

/**
 * Mřížka 3 produktů (na mobilu se zúží, zůstává ve 3 sloupcích – v e-mailu spolehlivější než zalomení).
 */
function zg_email_products_html( array $products, string $title, string $subtitle = '' ): string {
	if ( empty( $products ) ) {
		return '';
	}

	$html = '<div class="zg-section"><p class="zg-section-title">' . esc_html( $title ) . '</p>'
		. ( $subtitle ? '<p class="zg-section-sub">' . esc_html( $subtitle ) . '</p>' : '' )
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="zg-products"><tr>';

	foreach ( $products as $i => $p ) {
		$price = (string) $p['price_html'];
		// Outlook ignoruje CSS ze <style> → přeškrtnutí / podtržení nastavíme přímo na prvcích.
		$price = str_replace( '<ins', '<ins style="text-decoration:none;"', $price );
		$price = str_replace( '<del', '<del style="color:#8A857D;font-weight:400;"', $price );
		$price = preg_replace( '#<span class="screen-reader-text">.*?</span>#s', '', $price );

		// Dlaždice jako vnořená tabulka (obrázek / název / cena = 3 řádky) – drží i v Outlooku pro Windows.
		$html .= '<td width="33%" valign="top" class="zg-product" style="padding:' . ( 0 === $i ? '0 8px 0 0' : ( count( $products ) - 1 === $i ? '0 0 0 8px' : '0 4px' ) ) . ';">'
			. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
			. '<tr><td align="center"><a href="' . esc_url( $p['url'] ) . '" target="_blank" style="text-decoration:none;">'
			. '<img src="' . esc_url( $p['image'] ) . '" width="160" alt="' . esc_attr( $p['name'] ) . '" class="zg-product-img" style="display:block;width:100%;max-width:160px;height:auto;border:0;" />'
			. '</a></td></tr>'
			. '<tr><td align="center" class="zg-product-name" style="padding-top:10px;"><a href="' . esc_url( $p['url'] ) . '" target="_blank" style="text-decoration:none;color:#33352F;">' . esc_html( zg_email_short_name( $p['name'] ) ) . '</a></td></tr>'
			. '<tr><td align="center" class="zg-product-price" style="padding-top:4px;">' . wp_kses_post( $price ) . '</td></tr>'
			. '</table></td>';
	}

	return $html . '</tr></table></div>';
}

/* -------------------------------------------------------------------------
 * Napojení na WooCommerce a pluginy
 * ---------------------------------------------------------------------- */

/**
 * Miniatury produktů v rekapitulaci (jen e-maily zákazníkovi).
 */
add_filter(
	'woocommerce_email_order_items_args',
	static function ( $args ) {
		if ( empty( $args['sent_to_admin'] ) ) {
			$args['show_image'] = false; // bez miniatur – název produktu se nezalamuje pod obrázek
		}
		return $args;
	}
);

/**
 * Box se sledováním: dopravce + jedno nebo více sledovacích čísel (každé s vlastním odkazem).
 * Jedno číslo → velké tlačítko „Sledovat zásilku“; více čísel → u každého odkaz „Sledovat“.
 */
function zg_email_tracking_html( array $links, string $carrier = '' ): string {
	if ( empty( $links ) ) {
		return '';
	}

	$c     = zg_email_config()['colors'];
	$count = count( $links );
	$html  = '<table role="presentation" class="zg-box" width="100%" cellpadding="0" cellspacing="0"><tr><td class="zg-box-cell">';

	if ( $carrier ) {
		$html .= '<p class="zg-box-label">' . esc_html__( 'Dopravce', 'bombora-email-bg-style' ) . '</p>'
			. '<p class="zg-box-value">' . esc_html( $carrier ) . '</p>';
	}

	/* translators: %d: počet sledovacích čísel */
	$label = 1 === $count ? __( 'Sledovací číslo', 'bombora-email-bg-style' ) : sprintf( __( 'Sledovací čísla (%d)', 'bombora-email-bg-style' ), $count );
	$html .= '<p class="zg-box-label">' . esc_html( $label ) . '</p>'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:2px 0 12px;">';

	foreach ( $links as $n => $link ) {
		$html .= '<tr>'
			. '<td class="zg-track-no" style="padding:6px 0;font-size:16px;font-weight:700;color:' . $c['text'] . ';' . ( $n ? 'border-top:1px solid #DFE6D8;' : '' ) . '">' . esc_html( $link['number'] ) . '</td>'
			. '<td align="right" style="padding:6px 0;font-size:14px;font-weight:700;' . ( $n ? 'border-top:1px solid #DFE6D8;' : '' ) . '">'
			. ( ( $count > 1 && ! empty( $link['url'] ) ) ? '<a href="' . esc_url( $link['url'] ) . '" target="_blank" style="color:' . $c['link'] . ';text-decoration:none;">' . esc_html__( 'Sledovat', 'bombora-email-bg-style' ) . ' &rarr;</a>' : '' )
			. '</td></tr>';
	}

	$html .= '</table></td></tr></table>';

	if ( 1 === $count && ! empty( $links[0]['url'] ) ) {
		$html .= zg_email_button( $links[0]['url'], __( 'Sledovat zásilku', 'bombora-email-bg-style' ) );
	}

	return $html;
}

/**
 * Sledovací čísla z Flash Services (Stockisimo WMS): [ [ 'number' => …, 'url' => … ], … ].
 */
function zg_email_tracking_links( WC_Order $order ): array {
	if ( ! class_exists( 'Flash_Services_Order_Tracking' ) ) {
		return array();
	}

	$tracking = new Flash_Services_Order_Tracking();

	return method_exists( $tracking, 'get_tracking_links_for_order' ) ? (array) $tracking->get_tracking_links_for_order( $order ) : array();
}

/**
 * E-maily „Na cestě“ a „K vyzvednutí“ vypisují sledování ve vlastním boxu → vypnout výchozí výpis
 * z Flash Services, aby nebylo v e-mailu dvakrát.
 */
add_filter(
	'flash_services_should_render_tracking_in_email',
	static function ( $should_render, $order, $email_id ) {
		return in_array( $email_id, array( 'on_the_road', 'ready_to_pick' ), true ) ? false : $should_render;
	},
	10,
	3
);

/**
 * Odpovědi zákazníků na e-maily (patička říká „stačí odpovědět“) → Reply-To na zákaznickou adresu.
 * Jen e-maily zákazníkovi; existující Reply-To (např. od jiného pluginu) se nepřepisuje.
 */
add_filter(
	'woocommerce_email_headers',
	static function ( $headers, $email_id, $object, $email = null ) {
		if ( ! is_object( $email ) || ! method_exists( $email, 'is_customer_email' ) || ! $email->is_customer_email() ) {
			return $headers;
		}

		if ( false !== stripos( (string) $headers, 'Reply-To:' ) ) {
			return $headers;
		}

		$cfg = zg_email_config();

		return $headers . 'Reply-To: ' . $cfg['shop_name'] . ' <' . $cfg['email'] . ">\r\n";
	},
	10,
	4
);

/**
 * WooCommerce 11 nepředává do šablony hlavičky objekt e-mailu – zachytíme ho z háku
 * woocommerce_email_header (všechny šablony ho volají s $email jako 2. parametrem).
 */
add_action(
	'woocommerce_email_header',
	static function ( $email_heading = '', $email = null ) {
		$GLOBALS['zg_current_email'] = is_object( $email ) ? $email : null;
		if ( is_object( $email ) && function_exists( 'zg_emails_use_email_locale' ) ) {
			zg_emails_use_email_locale( $email );
		}
	},
	1,
	2
);

/**
 * Text náhledu v seznamu e-mailů (preheader). Šablona ho nastaví před do_action( 'woocommerce_email_header' ).
 */
function zg_email_set_preheader( string $text ): void {
	$GLOBALS['zg_email_preheader'] = $text;
}


/**
 * Zkrácený název produktu pro dlaždice „Mohlo by vám chutnat“ – max. ~2 řádky (28 znaků), ořez na celé slovo.
 */
function zg_email_short_name( string $name, int $max = 28 ): string {
	$name = trim( $name );
	if ( mb_strlen( $name ) <= $max ) {
		return $name;
	}
	$cut = mb_substr( $name, 0, $max );
	$sp  = mb_strrpos( $cut, ' ' );
	if ( false !== $sp && $sp > 15 ) {
		$cut = mb_substr( $cut, 0, $sp );
	}
	return preg_replace( '/[\s\x{2013}\-,:]+$/u', '', $cut ) . '…'; // bezpečné pro UTF-8 (azbuka)
}


/**
 * URL obrázku produktu pro e-mail. Outlook pro Windows neumí WebP → z WebP vyrobíme JPG kopii
 * (uploads/zg-email/{id}-{čas}.jpg, 320 × 320 px), vytvoří se jen jednou a pak se používá z mezipaměti.
 */
function zg_email_image_url( int $attachment_id ): string {
	if ( ! $attachment_id ) {
		return (string) wc_placeholder_img_src( 'woocommerce_thumbnail' );
	}

	$url = (string) wp_get_attachment_image_url( $attachment_id, 'woocommerce_thumbnail' );
	if ( '' === $url || ! preg_match( '/\.webp($|\?)/i', $url ) ) {
		return '' !== $url ? $url : (string) wc_placeholder_img_src( 'woocommerce_thumbnail' );
	}

	$src = get_attached_file( $attachment_id );
	if ( ! $src || ! file_exists( $src ) ) {
		return $url;
	}

	$up   = wp_get_upload_dir();
	$dir  = trailingslashit( $up['basedir'] ) . 'zg-email';
	$name = $attachment_id . '-' . filemtime( $src ) . '.jpg';
	$file = $dir . '/' . $name;

	if ( ! file_exists( $file ) ) {
		wp_mkdir_p( $dir );
		$editor = wp_get_image_editor( $src );
		if ( is_wp_error( $editor ) ) {
			return $url;
		}
		$editor->resize( 320, 320, false );
		$editor->set_quality( 82 );
		$saved = $editor->save( $file, 'image/jpeg' );
		if ( is_wp_error( $saved ) ) {
			return $url;
		}
	}

	return trailingslashit( $up['baseurl'] ) . 'zg-email/' . $name;
}


/**
 * Stránka „Body & Odměny“ v Mém účtu (WPLoyalty, endpoint loyalty_reward) v jazyce e-mailu –
 * tam zákazník vymění body za slevový kód. Nepřihlášený zákazník se nejdřív přihlásí a pak se na ni vrátí.
 */
function zg_email_loyalty_url(): string {
	$locale = (string) ( $GLOBALS['zg_email_force_locale'] ?? get_locale() );
	$lang   = substr( $locale, 0, 2 );
	$page   = (int) get_option( 'woocommerce_myaccount_page_id' );
	$page   = (int) apply_filters( 'wpml_object_id', $page, 'page', true, $lang );
	$url    = $page ? (string) get_permalink( $page ) : home_url( '/' );
	$url    = (string) apply_filters( 'wpml_permalink', $url, $lang );

	return (string) apply_filters( 'zg_email_loyalty_url', trailingslashit( $url ) . 'loyalty_reward/', $lang );
}


/**
 * Oblíbené produkty (podle prodejů) v jazyce e-mailu – pro e-maily bez objednávky (např. vypršení bodů).
 * Bere 12 nejprodávanějších skladem a náhodně vybere $limit, ať se tipy střídají.
 */
function zg_email_popular_products( int $limit = 3, string $lang = '' ): array {
	$lang = '' !== $lang ? $lang : substr( (string) ( $GLOBALS['zg_email_force_locale'] ?? get_locale() ), 0, 2 );
	$ids  = wc_get_products(
		array(
			'status'       => 'publish',
			'stock_status' => 'instock',
			'visibility'   => 'catalog',
			'orderby'      => 'popularity',
			'order'        => 'DESC',
			'limit'        => 12,
			'return'       => 'ids',
		)
	);
	shuffle( $ids );

	$list = array();
	foreach ( $ids as $id ) {
		$id = (int) apply_filters( 'wpml_object_id', (int) $id, 'product', false, $lang );
		$p  = $id ? wc_get_product( $id ) : null;
		if ( ! $p || '' === trim( wp_strip_all_tags( $p->get_name() ) ) || ! $p->is_visible() || ! $p->is_in_stock() || ! $p->is_purchasable() ) {
			continue;
		}
		$list[] = array(
			'name'       => $p->get_name(),
			'price_html' => $p->get_price_html(),
			'url'        => $p->get_permalink(),
			'image'      => zg_email_image_url( (int) $p->get_image_id() ),
		);
		if ( count( $list ) >= $limit ) {
			break;
		}
	}

	return $list;
}

/**
 * Blok „Tipy na nákup“ pro e-maily o bodech a odměnách (WPLoyalty).
 */
function zg_email_loyalty_products_html( $order = null ): string {
	$products = ( $order instanceof WC_Order ) ? zg_email_recommended_products( $order, 3 ) : array();
	if ( count( $products ) < 3 ) {
		$products = zg_email_popular_products( 3 );
	}

	return zg_email_products_html(
		$products,
		__( 'Tipy na nákup', 'bombora-email-bg-style' ),
		__( 'Body uplatníte jako slevu na cokoli z e-shopu.', 'bombora-email-bg-style' )
	);
}


/**
 * Blog e-shopu: stránka příspěvků (Nastavení → Čtení), jinak stránka se slugem blog. Prázdné, pokud blog není.
 */
function zg_email_blog_url(): string {
	$id = (int) get_option( 'page_for_posts' );
	if ( ! $id ) {
		$page = get_page_by_path( 'blog' );
		$id   = $page ? (int) $page->ID : 0;
	}
	if ( ! $id ) {
		return '';
	}
	$id = (int) apply_filters( 'wpml_object_id', $id, 'page', true );
	return (string) get_permalink( $id );
}

/**
 * Název dopravy v e-mailu v jazyce e-mailu: objednávka má uložený název v jazyce nákupu,
 * WPML ho přeloží podle řetězce admin_texts_woocommerce_shipping / {method}{instance}_shipping_method_title.
 */
function zg_email_translate_shipping_name( string $name, $item ): string {
	$locale = (string) ( $GLOBALS['zg_email_force_locale'] ?? '' );
	if ( '' === $locale || ! ( $item instanceof WC_Order_Item_Shipping ) || ! has_filter( 'wpml_translate_single_string' ) ) {
		return $name;
	}
	$key = $item->get_method_id() . $item->get_instance_id() . '_shipping_method_title';
	$tr  = apply_filters( 'wpml_translate_single_string', $name, 'admin_texts_woocommerce_shipping', $key, substr( $locale, 0, 2 ) );

	return ( is_string( $tr ) && '' !== $tr ) ? $tr : $name;
}

add_filter(
	'woocommerce_order_shipping_method',
	static function ( $names, $order ) {
		if ( empty( $GLOBALS['zg_email_force_locale'] ) || ! ( $order instanceof WC_Order ) ) {
			return $names;
		}
		$out = array();
		foreach ( $order->get_shipping_methods() as $item ) {
			$out[] = zg_email_translate_shipping_name( (string) $item->get_name( 'edit' ), $item );
		}
		return $out ? implode( ', ', $out ) : $names;
	},
	20,
	2
);

/**
 * Sledování zásilky vypisují naše šablony samy (Na cestě / K vyzvednutí, v jazyce e-mailu) →
 * blok „Sledování zásilky“ z pluginu Flash Services v e-mailech nevypisujeme (byl jen česky a duplicitně).
 */
add_action(
	'woocommerce_email_order_meta',
	static function () {
		global $wp_filter;
		if ( empty( $wp_filter['woocommerce_email_order_meta'] ) ) {
			return;
		}
		foreach ( $wp_filter['woocommerce_email_order_meta']->callbacks as $prio => $cbs ) {
			foreach ( $cbs as $cb ) {
				$f = $cb['function'];
				if ( is_array( $f ) && is_object( $f[0] ) && 'Flash_Services_Order_Tracking' === get_class( $f[0] ) ) {
					remove_action( 'woocommerce_email_order_meta', $f, $prio );
				}
			}
		}
	},
	1
);
