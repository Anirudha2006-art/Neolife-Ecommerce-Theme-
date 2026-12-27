<?php
/**
 * Slide-Out AJAX Mini-Cart Drawer Template Part
 *
 * Uses native WooCommerce `woocommerce_mini_cart()` so coupons, subscriptions,
 * tax settings, shipping notices, and cart fragments remain 100% compatible.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$nl_cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>

<aside
	id="nl-drawer-cart"
	class="nl-drawer-cart"
	role="dialog"
	aria-modal="true"
	aria-labelledby="nl-drawer-cart-title"
	aria-hidden="true"
>
	<div class="nl-drawer-cart__header">
		<div class="nl-drawer-cart__title-wrap">
			<h2 id="nl-drawer-cart-title" class="nl-drawer-cart__title"><?php esc_html_e( 'Shopping Bag', 'neolife-ayurveda' ); ?></h2>
			<span class="nl-drawer-cart__count"><?php echo esc_html( (string) $nl_cart_count ); ?></span>
		</div>
		<button type="button" class="nl-drawer-close" data-nl-cart-close aria-label="<?php esc_attr_e( 'Close shopping bag', 'neolife-ayurveda' ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>
	</div>

	<div class="nl-drawer-cart__body" data-nl-mini-cart-body>
		<?php woocommerce_mini_cart(); ?>
	</div>

	<div class="nl-drawer-cart__trust">
		<span><?php esc_html_e( 'Secure UPI, Cards & COD · Pan-India Dispatch', 'neolife-ayurveda' ); ?></span>
	</div>
</aside>
