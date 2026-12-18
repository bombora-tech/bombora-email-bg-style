<?php
/**
 * zGruzie – patička e-mailu (přepis WooCommerce emails/email-footer.php).
 *
 * „Odpovězte na e-mail“ → obchodní podmínky + sítě (jeden řádek) → provozovatel.
 * Odpovědi chodí na adresu z Reply-To (zg_email_config → email), viz inc/zg-emails.php.
 * Text patičky z WooCommerce → Nastavení → E-maily se zobrazí pod provozovatelem.
 *
 * @package zGruzie
 * @var WC_Email|null $email
 */

defined( 'ABSPATH' ) || exit;

$zg_cfg = function_exists( 'zg_email_config' ) ? zg_email_config() : array();
?>
						</td>
					</tr>
					<tr>
						<td class="zg-footer">
							<p class="zg-footer-help">
								<strong><?php esc_html_e( 'Máte dotaz?', 'bombora-email-bg-style' ); ?></strong>
								<?php esc_html_e( 'Stačí odpovědět na tento e-mail.', 'bombora-email-bg-style' ); ?>
							</p>
							<p class="zg-footer-links">
								<?php
								$zg_links = array();
								foreach ( array_merge( (array) ( $zg_cfg['links'] ?? array() ), (array) ( $zg_cfg['social'] ?? array() ) ) as $zg_label => $zg_url ) {
									$zg_links[] = '<a href="' . esc_url( $zg_url ) . '" target="_blank">' . esc_html( $zg_label ) . '</a>';
								}
								echo implode( ' &nbsp;·&nbsp; ', $zg_links ); // phpcs:ignore WordPress.Security.EscapeOutput
								?>
							</p>

							<p class="zg-footer-legal">
								<?php echo esc_html( ( $zg_cfg['company'] ?? '' ) . ' · ' . ( $zg_cfg['shop_name'] ?? '' ) ); ?>
							</p>
						</td>
					</tr>
				</table>
				<!--[if mso]></td></tr></table><![endif]-->
			</td>
		</tr>
	</table>
</body>
</html>
