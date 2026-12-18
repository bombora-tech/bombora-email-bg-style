<?php
/**
 * Email BG Style – náhled a testovací odeslání (WooCommerce → Náhled e-mailů).
 *
 * Vykreslí e-mail novými šablonami pro vybranou objednávku a jazyk a buď ho zobrazí,
 * nebo pošle na zadanou adresu. Jde mimo Email Template Customizer, takže ukazuje nový design
 * i když je ten plugin ještě aktivní. Zákazníkovi se nic neposílá.
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

/**
 * E-maily, které jde v náhledu vybrat (ID WooCommerce / modulu Bombora Order Statuses).
 */
function zg_emails_preview_types(): array {
	return array(
		'customer_processing_order' => 'Zpracovávání objednávky (potvrzení)',
		'packed_order'              => 'Zabaleno',
		'on_the_road'               => 'Na cestě',
		'ready_to_pick'             => 'K vyzvednutí',
		'customer_completed_order'  => 'Vyřízená objednávka (doručeno)',
		'returned_order'            => 'Vráceno na sklad',
		'customer_note'             => 'Poznámka k objednávce',
		'customer_on_hold_order'    => 'Čeká na vyřízení',
		'customer_cancelled_order'  => 'Stornovaná objednávka',
		'customer_refunded_order'   => 'Vrácení peněz',
		'customer_failed_order'     => 'Neúspěšná objednávka',
		'customer_invoice'          => 'Podrobnosti objednávky (faktura)',
		'new_order'                 => 'Nová objednávka (pro admina)',
		'wlr_earn_point_email'      => 'WPLoyalty – získané body',
		'wlr_point_expire_email'    => 'WPLoyalty – body brzy vyprší',
		'wlr_expire_email'          => 'WPLoyalty – odměna brzy vyprší',
		'wlr_earn_reward_email'     => 'WPLoyalty – získaná odměna (vypnuto)',
		'wlr_birthday_email'        => 'WPLoyalty – narozeniny (vypnuto)',
		'wlr_new_level_email'       => 'WPLoyalty – nová úroveň (vypnuto)',
		'customer_new_account'      => 'Nový účet',
		'customer_reset_password'   => 'Obnovení hesla',
		'cancelled_order'           => 'Stornovaná objednávka (pro admina, vypnuto)',
		'failed_order'              => 'Neúspěšná objednávka (pro admina, vypnuto)',
	);
}

/**
 * Vykreslí e-mail: [ 'subject' => …, 'html' => … ] nebo WP_Error.
 */
function zg_emails_render_preview( string $email_id, int $order_id, string $lang ) {
	$order = wc_get_order( $order_id );

	if ( ! $order ) {
		return new WP_Error( 'zg_no_order', 'Objednávka nenalezena.' );
	}

	$email = null;
	foreach ( WC()->mailer()->get_emails() as $candidate ) {
		if ( isset( $candidate->id ) && $candidate->id === $email_id ) {
			$email = $candidate;
			break;
		}
	}

	if ( ! $email ) {
		return new WP_Error( 'zg_no_email', 'E-mail „' . $email_id . '“ na webu není zaregistrovaný.' );
	}

	$locales = array( 'cs' => 'cs_CZ', 'en' => 'en_US', 'ru' => 'ru_RU' );
	if ( $lang && isset( $locales[ $lang ] ) ) {
		do_action( 'wpml_switch_language', $lang );
		switch_to_locale( $locales[ $lang ] );
		add_filter( 'locale', $zg_force = static fn() => $locales[ $lang ], 999 );
		zg_emails_load_textdomain();
	}

	$email->object = $order;
	if ( 0 === strpos( $email_id, 'wlr_' ) ) {
		// WPLoyalty: objekt = kampaň, objednávka v $email->order; {wlr_…} doplníme ukázkovými hodnotami.
		$email->object = null;
		$email->order  = $order;
		$email->lang   = $lang ?: 'cs';
		$labels        = array( 'cs' => 'bodů', 'en' => 'points', 'ru' => 'баллов' );
		$email->placeholders = array_merge(
			(array) $email->placeholders,
			array(
				'{wlr_earn_point}'                => '50',
				'{wlr_user_point}'                => '230',
				'{wlr_points_label}'              => $labels[ $email->lang ] ?? 'bodů',
				'{wlr_expiry_points}'             => '120',
				'{wlr_expiry_date}'               => wp_date( 'j. n. Y', strtotime( '+14 days' ) ),
				'{wlr_reward_name}'               => 'Sleva 100 Kč',
				'{wlr_shop_url}'                  => home_url( '/' ),
				'{wlr_expiry_redeem_url}'         => home_url( '/' ),
				'{wlr_referral_url}'              => home_url( '/?wlr_ref=UKAZKA' ),
				'{wlr_customer_reward_page_link}' => home_url( '/' ),
				'{wlr_reward_display_name}'       => 'Sleva 100 Kč',
				'{wlr_earn_point_or_reward}'      => '100 ' . ( $labels[ $email->lang ] ?? 'bodů' ),
				'{wlr_level_name}'                => 'Gold',
			)
		);
	}
	if ( property_exists( $email, 'placeholders' ) ) {
		$email->placeholders['{order_date}']   = wc_format_datetime( $order->get_date_created() );
		$email->placeholders['{order_number}'] = $order->get_order_number();
	}
	if ( in_array( $email_id, array( 'customer_new_account', 'customer_reset_password' ), true ) ) {
		// Účtové e-maily: objektem je uživatel – ukázka s přihlášeným adminem.
		$zg_user                   = wp_get_current_user();
		$email->object             = $zg_user;
		$email->user_login         = $zg_user->user_login;
		$email->user_email         = $zg_user->user_email;
		$email->user_id            = $zg_user->ID;
		$email->reset_key          = 'UKAZKA';
		$email->password_generated = false;
		$email->set_password_url   = '';
		$email->lang               = $lang ?: 'cs'; // v ostrém provozu jazyk určí stránka, na které se zákazník registruje / žádá o heslo
	}
	if ( 'customer_note' === $email_id ) {
		$email->customer_note = __( 'Ukázka poznámky k objednávce – takto se zobrazí text, který napíšete do poznámky pro zákazníka.', 'bombora-email-bg-style' );
	}
	if ( 'customer_refunded_order' === $email_id ) {
		$email->partial_refund = false;
	}

	$debug   = array(
		'locale'  => get_locale(),
		'loaded'  => is_textdomain_loaded( 'bombora-email-bg-style' ),
		'test'    => __( 'Děkujeme za objednávku', 'bombora-email-bg-style' ),
		'mo'      => file_exists( ZG_EMAILS_DIR . 'languages/bombora-email-bg-style-' . get_locale() . '.mo' ),
		'wpml'    => apply_filters( 'wpml_current_language', null ),
	);
	// Náhled = stav po vypnutí Email Template Customizeru: jeho filtry předmětu/nadpisu dočasně odpojíme.
	foreach ( array( 'woocommerce_email_subject_' . $email_id, 'woocommerce_email_heading_' . $email_id ) as $zg_hook ) {
		if ( empty( $GLOBALS['wp_filter'][ $zg_hook ] ) ) {
			continue;
		}
		foreach ( $GLOBALS['wp_filter'][ $zg_hook ]->callbacks as $zg_prio => $zg_cbs ) {
			foreach ( $zg_cbs as $zg_cb ) {
				$zg_fn  = $zg_cb['function'];
				$zg_cls = is_array( $zg_fn ) && is_object( $zg_fn[0] ) ? get_class( $zg_fn[0] ) : ( is_array( $zg_fn ) ? (string) $zg_fn[0] : ( is_string( $zg_fn ) ? $zg_fn : '' ) );
				if ( false !== stripos( $zg_cls, 'viwec' ) || false !== stripos( $zg_cls, 'VIWEC' ) ) {
					remove_filter( $zg_hook, $zg_fn, $zg_prio );
				}
			}
		}
	}
	$subject = $email->get_subject();
	$html    = $email->style_inline( $email->get_content_html() );

	unset( $GLOBALS['zg_email_force_locale'] );
	if ( $lang && isset( $locales[ $lang ] ) ) {
		remove_filter( 'locale', $zg_force, 999 );
		restore_previous_locale();
		do_action( 'wpml_switch_language', null );
		zg_emails_load_textdomain();
	}

	$debug['force_after'] = $GLOBALS['zg_email_force_locale'] ?? '-';
	$debug['lang_prop']   = $email->lang ?? '-';
	return array( 'subject' => $subject, 'html' => $html, 'debug' => $debug );
}

add_action(
	'admin_menu',
	static function () {
		add_submenu_page( 'woocommerce', 'Náhled e-mailů (Email BG Style)', 'Náhled e-mailů', 'manage_woocommerce', 'zg-emails-preview', 'zg_emails_preview_page' );
	},
	99
);

/**
 * Surové HTML e-mailu pro iframe v náhledu.
 */
add_action(
	'admin_post_zg_emails_preview_raw',
	static function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( 'Forbidden', 403 );
		}
		check_admin_referer( 'zg_emails_preview' );

		$result = zg_emails_render_preview(
			sanitize_key( wp_unslash( $_GET['email'] ?? '' ) ),
			absint( $_GET['order'] ?? 0 ),
			sanitize_key( wp_unslash( $_GET['lang'] ?? '' ) )
		);

		header( 'Content-Type: text/html; charset=utf-8' );
		if ( ! is_wp_error( $result ) ) {
			echo '<meta name="zg-subject" content="' . esc_attr( $result['subject'] ) . '">';
		}
		if ( ! is_wp_error( $result ) && ! empty( $_GET['debug'] ) ) {
			echo '<!-- zg-debug ' . esc_html( wp_json_encode( $result['debug'] ) ) . ' -->';
		}
		echo is_wp_error( $result ) ? esc_html( $result->get_error_message() ) : $result['html']; // phpcs:ignore WordPress.Security.EscapeOutput
		exit;
	}
);

/**
 * Stránka náhledu + testovací odeslání.
 */
function zg_emails_preview_page(): void {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}

	$types   = zg_emails_preview_types();
	$email   = isset( $_REQUEST['email'] ) ? sanitize_key( wp_unslash( $_REQUEST['email'] ) ) : 'on_the_road'; // phpcs:ignore WordPress.Security.NonceVerification
	$lang    = isset( $_REQUEST['lang'] ) ? sanitize_key( wp_unslash( $_REQUEST['lang'] ) ) : 'cs'; // phpcs:ignore WordPress.Security.NonceVerification
	$order   = isset( $_REQUEST['order'] ) ? absint( $_REQUEST['order'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$to      = isset( $_REQUEST['to'] ) ? sanitize_email( wp_unslash( $_REQUEST['to'] ) ) : wp_get_current_user()->user_email; // phpcs:ignore WordPress.Security.NonceVerification
	$message = '';

	// E-mail se vykreslí v jazyce objednávky (WPML) → bez zadaného ID vezmeme poslední objednávku ve zvoleném jazyce.
	if ( ! $order || ! empty( $_REQUEST['auto'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$query = array( 'limit' => 1, 'orderby' => 'date', 'order' => 'DESC', 'return' => 'ids', 'status' => array( 'wc-completed', 'wc-processing', 'wc-arrival-shipment', 'wc-zabaleno' ) );
		if ( 'cs' !== $lang ) {
			$query['meta_key']   = 'wpml_language'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$query['meta_value'] = $lang; // phpcs:ignore WordPress.DB.SlowDBQuery
		}
		$latest = wc_get_orders( $query );
		$order  = $latest ? (int) $latest[0] : 0;
	}
	$order_lang = $order ? (string) ( wc_get_order( $order ) ? wc_get_order( $order )->get_meta( 'wpml_language' ) : '' ) : '';

	if ( isset( $_POST['zg_send'] ) && check_admin_referer( 'zg_emails_preview' ) ) {
		$result = zg_emails_render_preview( $email, $order, $lang );
		if ( is_wp_error( $result ) ) {
			$message = $result->get_error_message();
		} else {
			$sent    = wp_mail( $to, '[TEST] ' . $result['subject'], $result['html'], array( 'Content-Type: text/html; charset=UTF-8' ) );
			$message = $sent ? 'Testovací e-mail odeslán na ' . $to . '.' : 'Odeslání se nezdařilo (wp_mail vrátil false).';
		}
	}

	$raw = wp_nonce_url(
		add_query_arg(
			array( 'action' => 'zg_emails_preview_raw', 'email' => $email, 'order' => $order, 'lang' => $lang ),
			admin_url( 'admin-post.php' )
		),
		'zg_emails_preview'
	);
	?>
	<div class="wrap">
		<h1>Náhled e-mailů (Email BG Style)</h1>
		<p>Nový design pro skutečnou objednávku. Zákazníkovi se nic neposílá; test jde jen na zadanou adresu (předmět začíná „[TEST]“).</p>
		<?php if ( $message ) : ?>
			<div class="notice notice-info"><p><?php echo esc_html( $message ); ?></p></div>
		<?php endif; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=zg-emails-preview' ) ); ?>" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;margin:16px 0;">
			<?php wp_nonce_field( 'zg_emails_preview' ); ?>
			<label>E-mail<br />
				<select name="email" id="zg-email">
					<?php foreach ( $types as $id => $label ) : ?>
						<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $email, $id ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>Jazyk<br />
				<select name="lang" id="zg-lang">
					<?php foreach ( array( 'cs' => 'Čeština', 'en' => 'English', 'ru' => 'Русский' ) as $code => $label ) : ?>
						<option value="<?php echo esc_attr( $code ); ?>" <?php selected( $lang, $code ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>Objednávka (ID)<br /><input type="number" name="order" id="zg-order" value="<?php echo esc_attr( $order ); ?>" style="width:110px" /></label>
			<label><input type="checkbox" name="auto" value="1" /> Najít objednávku v jazyce</label>
			<button type="submit" name="zg_preview" value="1" class="button">Zobrazit náhled</button>
			<label>Poslat na<br /><input type="email" name="to" id="zg-to" value="<?php echo esc_attr( $to ); ?>" style="width:260px" /></label>
			<button type="submit" name="zg_send" value="1" class="button button-primary">Poslat testovací e-mail</button>
		</form>
		<p>Objednávka <strong>#<?php echo esc_html( $order ); ?></strong>, jazyk objednávky: <strong><?php echo esc_html( $order_lang ?: '?' ); ?></strong>. E-mail se vždy vykreslí v jazyce objednávky (WPML) – pro test RU/EN zaškrtněte „Najít objednávku v jazyce“.</p>
		<iframe id="zg-preview-frame" src="<?php echo esc_url( $raw ); ?>" style="width:720px;max-width:100%;height:1400px;border:1px solid #ddd;background:#fff;"></iframe>
	</div>
	<?php
}
