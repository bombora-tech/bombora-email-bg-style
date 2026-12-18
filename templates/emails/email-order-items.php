<?php
/**
 * zGruzie – položky objednávky (přepis WooCommerce emails/email-order-items.php).
 *
 * Dva sloupce: vlevo název + pod ním počet kusů (a varianta), vpravo cena zarovnaná doprava.
 * Na mobilu tak název dostane většinu šířky a cena je vždy u pravého okraje.
 *
 * @package zGruzie
 * @var WC_Order $order
 * @var array    $items
 * @var bool     $show_sku
 * @var bool     $plain_text
 * @var bool     $sent_to_admin
 */

defined( 'ABSPATH' ) || exit;

foreach ( $items as $item_id => $item ) :
	$product       = $item->get_product();
	$sku           = '';
	$purchase_note = '';

	if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
		continue;
	}

	if ( is_object( $product ) ) {
		$sku           = $product->get_sku();
		$purchase_note = $product->get_purchase_note();
	}

	$qty          = $item->get_quantity();
	$refunded_qty = $order->get_qty_refunded_for_item( $item_id );
	$qty_display  = $refunded_qty ? '<del>' . esc_html( $qty ) . '</del> <ins>' . esc_html( $qty - ( $refunded_qty * -1 ) ) . '</ins>' : esc_html( $qty );
	?>
	<tr class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'order_item', $item, $order ) ); ?>">
		<td class="td zg-item-name" width="100%" valign="top" style="width:100%; text-align:left; vertical-align:top; padding-right:16px;">
			<div class="zg-item-title" style="font-size:13px; font-weight:400; line-height:1.4;">
				<?php echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $item->get_name(), $item, false ) ); ?>
			</div>
			<div class="zg-item-qty" style="margin-top:2px; font-size:12px; line-height:1.4;">
				<?php
				/* translators: %s: počet kusů */
				printf( esc_html__( '%s ks', 'bombora-email-bg-style' ), wp_kses_post( apply_filters( 'woocommerce_email_order_item_quantity', $qty_display, $item ) ) );
				if ( $show_sku && $sku ) {
					echo ' · ' . esc_html( $sku );
				}
				?>
			</div>
			<?php
			do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, $plain_text );
			wc_display_item_meta( $item, array( 'label_before' => '<span class="zg-muted">', 'label_after' => ':</span> ' ) );
			do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, $plain_text );
			?>
		</td>
		<td class="td zg-item-price" align="right" valign="top" width="1" nowrap="nowrap" style="text-align:right; vertical-align:top; white-space:nowrap; font-size:13px; line-height:1.4; font-weight:400;">
			<?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?>
		</td>
	</tr>
	<?php if ( $show_purchase_note && $purchase_note ) : ?>
		<tr>
			<td colspan="2" class="td" style="text-align:left;"><?php echo wp_kses_post( wpautop( do_shortcode( $purchase_note ) ) ); ?></td>
		</tr>
	<?php endif; ?>
<?php endforeach; ?>
