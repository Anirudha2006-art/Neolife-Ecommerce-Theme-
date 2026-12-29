<?php
/**
 * Template Name: NeoLife — About & Heritage
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_img_uri          = trailingslashit( get_template_directory_uri() ) . 'assets/images/';
$nl_custom_story_img = (string) get_theme_mod( 'nl_story_image', '' );
$nl_story_img_src    = '' !== $nl_custom_story_img ? $nl_custom_story_img : $nl_img_uri . 'brand-story.jpg';
?>

<main id="primary" class="nl-main">
	<?php
	get_template_part(
		'template-parts/page-header',
		null,
		[
			'eyebrow'  => __( 'Neolives Wellness Center Private Limited', 'neolife-ayurveda' ),
			'title'    => get_the_title(),
			'subtitle' => __( 'Traditional Healing. Modern Wellness — authentic Ayurvedic formulations delivered across India.', 'neolife-ayurveda' ),
		]
	);
	?>

	<section class="nl-section">
		<div class="nl-container nl-hp-story" data-nl-reveal>
			<div class="nl-hp-story__media">
				<img src="<?php echo esc_url( $nl_story_img_src ); ?>" alt="<?php esc_attr_e( 'NeoLife Wellness Center', 'neolife-ayurveda' ); ?>">
			</div>
			<div class="nl-hp-story__content">
				<span class="nl-eyebrow"><?php esc_html_e( 'Our Heritage', 'neolife-ayurveda' ); ?></span>
				<h2 class="nl-section-title"><?php esc_html_e( 'Extending Trusted Coastal Karnataka Wellness Online', 'neolife-ayurveda' ); ?></h2>
				<div class="entry-content">
					<?php
					while ( have_posts() ) :
						the_post();
						if ( trim( get_the_content() ) !== '' ) {
							the_content();
						} else {
							echo '<p>' . esc_html__( 'NeoLives Mart is the dedicated online store of Neolives Wellness Center Private Limited. Built to bring authentic Ayurvedic formulations, herbal infusions, and botanical oils directly to homes nationwide with careful packaging and secure checkout.', 'neolife-ayurveda' ) . '</p>';
						}
					endwhile;
					?>
				</div>
				<div class="nl-hp-pillars">
					<div class="nl-hp-pillar">
						<strong><?php esc_html_e( 'Careful Packaging', 'neolife-ayurveda' ); ?></strong>
						<span><?php esc_html_e( 'Amber & matte glass protection', 'neolife-ayurveda' ); ?></span>
					</div>
					<div class="nl-hp-pillar">
						<strong><?php esc_html_e( 'Secure Checkout', 'neolife-ayurveda' ); ?></strong>
						<span><?php esc_html_e( 'UPI, Cards, Net Banking & COD', 'neolife-ayurveda' ); ?></span>
					</div>
					<div class="nl-hp-pillar">
						<strong><?php esc_html_e( 'Pan-India Delivery', 'neolife-ayurveda' ); ?></strong>
						<span><?php esc_html_e( 'Reliable tracked doorstep shipping', 'neolife-ayurveda' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="nl-section nl-section--white">
		<div class="nl-container">
			<div class="nl-grid nl-grid--2" data-nl-reveal>
				<div class="nl-info-card">
					<span class="nl-eyebrow"><?php esc_html_e( 'Flagship Location', 'neolife-ayurveda' ); ?></span>
					<h3 class="nl-info-card__title"><?php esc_html_e( 'Udupi Center', 'neolife-ayurveda' ); ?></h3>
					<p><?php esc_html_e( '4-1-38, Nairkere 1st Cross, Brahmagiri, Ambalpadi, Udupi, Karnataka – 576101', 'neolife-ayurveda' ); ?></p>
					<p><a href="tel:+919036444282" style="color:var(--nl-forest);font-weight:600;">+91 90364 44282</a></p>
				</div>
				<div class="nl-info-card">
					<span class="nl-eyebrow"><?php esc_html_e( 'Branch Location', 'neolife-ayurveda' ); ?></span>
					<h3 class="nl-info-card__title"><?php esc_html_e( 'Brahmavara Center', 'neolife-ayurveda' ); ?></h3>
					<p><?php esc_html_e( '1st Floor, Vinyas Cloth Store Building, Varambally, Chanthar, Brahmavara, Udupi, Karnataka', 'neolife-ayurveda' ); ?></p>
					<p><a href="tel:+918722969969" style="color:var(--nl-forest);font-weight:600;">+91 87229 69969</a></p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
