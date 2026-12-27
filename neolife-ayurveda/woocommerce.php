<?php
/**
 * Generic WooCommerce Wrapper Template (woocommerce.php)
 *
 * Ensures WooCommerce pages work cleanly even if a custom template is bypassed.
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="nl-main nl-section">
	<div class="nl-container">
		<?php
		if ( function_exists( 'neolife_render_breadcrumbs' ) ) {
			neolife_render_breadcrumbs();
		}

		if ( function_exists( 'woocommerce_content' ) ) {
			woocommerce_content();
		} else {
			?>
			<div class="nl-notice">
				<p><?php esc_html_e( 'WooCommerce is required to display this store page.', 'neolife-ayurveda' ); ?></p>
			</div>
			<?php
		}
		?>
	</div>
</main>

<?php
get_footer();
