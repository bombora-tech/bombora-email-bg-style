<?php
/**
 * zGruzie – rekapitulace objednávky (přepis WooCommerce emails/email-order-details.php).
 *
 * Zákazník: nadpis „Vaše objednávka“, položky s miniaturou, součty vlevo/vpravo.
 * Admin: „Objednávka č. X“ s odkazem do administrace a SKU.
 *
 * @package zGruzie
 * @var WC_Order $order
 * @var bool     $sent_to_admin
 * @var bool     $plain_text
 * @var WC_Email $email
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_email_before_order_table', $order, $sent_to_admin, $plain_text, $email );
?>

<h2>
	<?php
	if ( $sent_to_admin ) {
		/* translators: %s: číslo objednávky */
		echo '<a class="link" href="' . esc_url( $order->get_edit_order_url() ) . '">' . esc_html( sprintf( __( 'Objednávka č. %s', 'bombora-email-bg-style' ), $order->get_order_number() ) ) . '</a>';
	} else {
		esc_html_e( 'Vaše objednávka', 'bombora-email-bg-style' );
	}
	?>
</h2>

<table class="td" cellspacing="0" cellpadding="6" width="100%" style="width:100%;">
	<tbody>
		<?php
		echo wc_get_email_order_items( // phpcs:ignore WordPress.Security.EscapeOutput
			$order,
			array(
				'show_sku'      => $sent_to_admin,
				'show_image'    => false,
				'image_size'    => array( 56, 56 ),
				'plain_text'    => $plain_text,
				'sent_to_admin' => $sent_to_admin,
			)
		);
		?>
	</tbody>
</table>

<?php /* Součty v samostatné tabulce – jinak by šířka sloupce součtů zužovala sloupec s názvy produktů. */ ?>
<table class="td zg-totals" cellspacing="0" cellpadding="6" width="100%" style="width:100%;">
	<tfoot>
		<?php
		$zg_totals = $order->get_order_item_totals();
		foreach ( (array) $zg_totals as $zg_total ) :
			?>
			<tr>
				<th class="td" scope="row" width="38%" style="width:38%; text-align:left; padding-right:16px;"><?php echo wp_kses_post( rtrim( (string) $zg_total['label'], ': ' ) ); ?></th>
				<td class="td" style="text-align:right;"><?php echo wp_kses_post( $zg_total['value'] ); ?></td>
			</tr>
		<?php endforeach; ?>
		<?php if ( $order->get_customer_note() ) : ?>
			<tr>
				<th class="td" scope="row" style="text-align:left;"><?php esc_html_e( 'Poznámka zákazníka', 'bombora-email-bg-style' ); ?></th>
				<td class="td" style="text-align:right;"><?php echo wp_kses( nl2br( wptexturize( $order->get_customer_note() ) ), array( 'br' => array() ) ); ?></td>
			</tr>
		<?php endif; ?>
	</tfoot>
</table>

<?php
do_action( 'woocommerce_email_after_order_table', $order, $sent_to_admin, $plain_text, $email );
