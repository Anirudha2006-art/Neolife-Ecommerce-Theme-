<?php
/**
 * Template Name: WooCommerce Account (Default Layout)
 * Description: Clean default WordPress & WooCommerce layout for [woocommerce_my_account] and shortcode pages without custom account design overrides.
 *
 * @package NeoLife_Ayurveda
 * @version 2.17.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_wc_active = class_exists( 'WooCommerce' );
?>

<main id="primary" class="nl-main nl-section--compact">
	<div class="nl-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header" style="margin-bottom:1.5rem;">
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>

				<div class="entry-content">
					<?php
					$nl_content = trim( (string) get_the_content() );
					if ( '' !== $nl_content ) {
						the_content();
					} elseif ( $nl_wc_active ) {
						echo do_shortcode( '[woocommerce_my_account]' );
					} else {
						echo '<p>' . esc_html__( 'Please activate WooCommerce to enable customer account features.', 'neolife-ayurveda' ) . '</p>';
					}
					?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</div>
</main>

<?php
get_footer();
