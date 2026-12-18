<?php
/**
 * zGruzie – společná rekapitulace objednávky (položky, adresy, doplňující text).
 * Vkládá se ze šablon e-mailů: include __DIR__ . '/_order-summary.php';
 * Před vložením lze nastavit $zg_compact = true (bez adres).
 *
 * @package zGruzie
 */

defined( 'ABSPATH' ) || exit;

/*
 * Standardní háky WooCommerce – zachovávají výstup ostatních pluginů
 * (platební instrukce, QR kód, Flash Services sledování, Zásilkovna…).
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );
// Adresy jen v potvrzení objednávky; stavové e-maily zůstávají krátké ($zg_compact = true).
if ( empty( $zg_compact ) ) {
	do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );
}

// „Doplňující obsah“ z nastavení WooCommerce záměrně nevypisujeme (texty jsou v šabloně, přeložené).
if ( false && ! empty( $additional_content ) ) {
	echo '<div class="zg-muted">' . wp_kses_post( wpautop( wptexturize( $additional_content ) ) ) . '</div>';
}
