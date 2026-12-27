<?php
/**
 * Reusable Pro-Level Editorial Page Header Banner
 *
 * Includes accessible "Return to Home" action, optional "Browse Shop" link,
 * and Rank Math / Yoast / WooCommerce breadcrumbs without duplicating schema.
 *
 * @package NeoLife_Ayurveda
 * @version 2.1.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nl_title      = $args['title'] ?? get_the_title();
$nl_eyebrow    = $args['eyebrow'] ?? '';
$nl_subtitle   = $args['subtitle'] ?? '';
$nl_show_shop  = isset( $args['show_shop'] ) ? (bool) $args['show_shop'] : class_exists( 'WooCommerce' );
$nl_wc_active  = class_exists( 'WooCommerce' );
$nl_shop_url   = $nl_wc_active ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>
<section class="nl-page-hero">
	<div class="nl-container">
		<div class="nl-page-hero__top-nav">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-back-home-link">
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<line x1="19" y1="12" x2="5" y2="12"></line>
					<polyline points="12 19 5 12 12 5"></polyline>
				</svg>
				<span><?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?></span>
			</a>
			<?php if ( $nl_show_shop && $nl_wc_active ) : ?>
				<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-back-home-link nl-back-home-link--gold">
					<span><?php esc_html_e( 'Browse Shop', 'neolife-ayurveda' ); ?></span>
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<line x1="5" y1="12" x2="19" y2="12"></line>
						<polyline points="12 5 19 12 12 19"></polyline>
					</svg>
				</a>
			<?php endif; ?>
		</div>

		<?php
		if ( function_exists( 'neolife_render_breadcrumbs' ) ) {
			neolife_render_breadcrumbs();
		}
		?>
		<?php if ( '' !== $nl_eyebrow ) : ?>
			<span class="nl-eyebrow nl-eyebrow--gold"><?php echo esc_html( $nl_eyebrow ); ?></span>
		<?php endif; ?>
		<h1 class="nl-page-hero__title"><?php echo esc_html( (string) $nl_title ); ?></h1>
		<?php if ( '' !== $nl_subtitle ) : ?>
			<p class="nl-page-hero__subtitle"><?php echo esc_html( (string) $nl_subtitle ); ?></p>
		<?php endif; ?>
	</div>
</section>
