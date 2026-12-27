<?php
/**
 * Template Name: NeoLife — Contact & Centers
 *
 * Place a Contact Form 7, Fluent Forms, or WPForms shortcode inside the
 * page editor to render your live inquiry form automatically.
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

<main id="primary" class="nl-main">
	<?php
	get_template_part(
		'template-parts/page-header',
		null,
		[
			'eyebrow'  => __( 'Customer Support', 'neolife-ayurveda' ),
			'title'    => get_the_title(),
			'subtitle' => __( 'Reach NeoLives Mart for order inquiries, shipping updates, bulk requests, and store support.', 'neolife-ayurveda' ),
		]
	);
	?>

	<section class="nl-section">
		<div class="nl-container nl-grid nl-grid--2" style="align-items:start;">
			<div style="display:flex;flex-direction:column;gap:1.25rem;" data-nl-reveal>
				<div class="nl-info-card">
					<span class="nl-eyebrow"><?php esc_html_e( 'Udupi Center', 'neolife-ayurveda' ); ?></span>
					<h2 class="nl-info-card__title"><?php esc_html_e( 'Brahmagiri / Ambalpadi', 'neolife-ayurveda' ); ?></h2>
					<p><?php esc_html_e( '4-1-38, Nairkere 1st Cross, Brahmagiri, Ambalpadi, Udupi, Karnataka – 576101', 'neolife-ayurveda' ); ?></p>
					<p><a href="tel:+919036444282" style="color:var(--nl-forest);font-weight:600;">+91 90364 44282</a></p>
				</div>
				<div class="nl-info-card">
					<span class="nl-eyebrow"><?php esc_html_e( 'Brahmavara Center', 'neolife-ayurveda' ); ?></span>
					<h2 class="nl-info-card__title"><?php esc_html_e( 'Varambally, Chanthar', 'neolife-ayurveda' ); ?></h2>
					<p><?php esc_html_e( '1st Floor, Vinyas Cloth Store Building, Varambally, Chanthar, Brahmavara, Udupi, Karnataka', 'neolife-ayurveda' ); ?></p>
					<p><a href="tel:+918722969969" style="color:var(--nl-forest);font-weight:600;">+91 87229 69969</a></p>
				</div>
			</div>

			<div class="nl-surface-card" data-nl-reveal="delay-1">
				<span class="nl-eyebrow"><?php esc_html_e( 'Send a Message', 'neolife-ayurveda' ); ?></span>
				<h2 class="nl-info-card__title" style="margin-bottom:1.25rem;"><?php esc_html_e( 'Contact Form', 'neolife-ayurveda' ); ?></h2>
				<div class="entry-content">
					<?php
					while ( have_posts() ) :
						the_post();
						if ( trim( get_the_content() ) !== '' ) {
							the_content();
						} else {
							echo '<p>' . esc_html__( 'Paste your Contact Form 7, Fluent Forms, or WPForms shortcode into this page in WordPress Admin to display your live contact form.', 'neolife-ayurveda' ) . '</p>';
						}
					endwhile;
					?>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
