<?php
/**
 * zGruzie – hlavička e-mailu (přepis WooCommerce emails/email-header.php).
 *
 * Lišta: logo vlevo, číslo objednávky vpravo → kroužek stavu → „Krok N ze 4“ → nadpis → předpokládané doručení.
 * Nadpis = „Hlavička e-mailu“ z WooCommerce → Nastavení → E-maily.
 *
 * @package zGruzie
 * @var string        $email_heading
 * @var WC_Email|null $email
 */

defined( 'ABSPATH' ) || exit;

$zg_cfg       = zg_email_config();
$zg_email     = ( isset( $email ) && is_object( $email ) ) ? $email : ( $GLOBALS['zg_current_email'] ?? null );
$zg_order     = ( is_object( $zg_email ) && ( $zg_email->object ?? null ) instanceof WC_Order ) ? $zg_email->object : null;
$zg_stage     = zg_email_stage( $zg_email );
$zg_eta       = $zg_order ? zg_email_eta( $zg_order, $zg_stage ) : '';
$zg_preheader = $GLOBALS['zg_email_preheader'] ?? '';

$GLOBALS['zg_email_eta_text'] = $zg_eta; // pro časovou osu v šabloně
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta name="x-apple-disable-message-reformatting" />
	<meta name="color-scheme" content="light dark" />
	<meta name="supported-color-schemes" content="light dark" />
	<title><?php echo esc_html( get_bloginfo( 'name', 'display' ) ); ?></title>
	<!--[if mso]><style>table, td, p, a, span, h1, h2, div { font-family: Arial, Helvetica, sans-serif !important; }</style><![endif]-->
	<link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
</head>
<body <?php echo is_rtl() ? 'rightmargin' : 'leftmargin'; ?>="0" marginwidth="0" topmargin="0" marginheight="0" offset="0" class="zg-body">
	<?php if ( $zg_preheader ) : ?>
		<div class="zg-preheader" style="display:none;max-height:0;overflow:hidden;mso-hide:all;"><?php echo esc_html( $zg_preheader ); ?>&#8199;&#65279;&#847;&#8199;&#65279;&#847;&#8199;&#65279;&#847;</div>
	<?php endif; ?>
	<table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="zg-outer">
		<tr>
			<td align="center" class="zg-outer-cell">
				<!--[if mso]><table role="presentation" width="600" align="center" cellpadding="0" cellspacing="0"><tr><td><![endif]-->
				<table role="presentation" width="100%" cellpadding="0" cellspacing="0" class="zg-card">
					<tr>
						<td class="zg-header">
							<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
								<tr>
									<td valign="middle" class="zg-header-logo">
										<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">
											<?php if ( ! empty( $zg_cfg['logo'] ) ) : ?>
												<img src="<?php echo esc_url( $zg_cfg['logo'] ); ?>" alt="<?php echo esc_attr( $zg_cfg['shop_name'] ); ?>" width="<?php echo (int) ( $zg_cfg['logo_width'] ?? 96 ); ?>" class="zg-logo" style="width:<?php echo (int) ( $zg_cfg['logo_width'] ?? 96 ); ?>px;max-width:<?php echo (int) ( $zg_cfg['logo_width'] ?? 96 ); ?>px;" />
											<?php else : ?>
												<span class="zg-logo-text" style="font-size:18px;font-weight:800;color:#33352F;text-decoration:none;"><?php echo esc_html( $zg_cfg['shop_name'] ); ?></span>
											<?php endif; ?>
										</a>
									</td>
									<td valign="middle" align="right" class="zg-header-order">
										<?php if ( $zg_order ) : ?>
											<?php esc_html_e( 'Objednávka', 'bombora-email-bg-style' ); ?>
											<strong>
												<?php
												/* translators: %s: číslo objednávky */
												printf( esc_html__( 'č. %s', 'bombora-email-bg-style' ), esc_html( $zg_order->get_order_number() ) );
												?>
											</strong>
										<?php endif; ?>
									</td>
								</tr>
							</table>
						</td>
					</tr>
					<tr>
						<td class="zg-hero" align="center">
							<?php if ( $zg_stage ) : ?>
								<div class="zg-ring-wrap"><?php echo zg_email_ring_html( $zg_stage ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
							<?php endif; ?>

							<?php
							$zg_steps = array( 'received' => 1, 'packed' => 2, 'shipped' => 3, 'pickup' => 3, 'delivered' => 4 );
							if ( isset( $zg_steps[ $zg_stage ] ) ) :
								?>
								<p class="zg-step">
									<?php
									/* translators: %d: číslo kroku */
									printf( esc_html__( 'Krok %d ze 4', 'bombora-email-bg-style' ), (int) $zg_steps[ $zg_stage ] );
									?>
								</p>
							<?php endif; ?>

							<?php if ( $email_heading ) : ?>
								<h1 class="zg-h1"><?php echo esc_html( $email_heading ); ?></h1>
							<?php endif; ?>

							<?php if ( $zg_eta ) : ?>
								<p class="zg-eta">
									<?php esc_html_e( 'Předpokládané doručení:', 'bombora-email-bg-style' ); ?><br />
									<strong><?php echo esc_html( $zg_eta ); ?></strong>
								</p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<td class="zg-content">
