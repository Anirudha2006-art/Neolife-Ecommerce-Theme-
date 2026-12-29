<?php
/**
 * Template Name: NeoLife — Legal Policy Page
 *
 * Common editorial layout for all individual NeoLives Mart legal, shopping,
 * Ayurvedic product, company information, and customer support policy pages.
 * Includes breadcrumbs, last updated date, optional legal-review banner,
 * auto-generated sticky Table of Contents, contact support box, and related
 * policy links.
 *
 * @package NeoLife_Ayurveda
 * @version 1.2.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_registry     = function_exists( 'neolife_get_legal_pages_registry' ) ? neolife_get_legal_pages_registry() : [];
$nl_groups       = function_exists( 'neolife_get_legal_groups' ) ? neolife_get_legal_groups() : [];
$nl_settings     = function_exists( 'neolife_get_legal_settings' ) ? neolife_get_legal_settings() : [];
$nl_current_slug = function_exists( 'neolife_get_current_legal_slug' ) ? neolife_get_current_legal_slug() : '';
$nl_entry        = $nl_registry[ $nl_current_slug ] ?? null;
$nl_group_key    = is_array( $nl_entry ) ? (string) $nl_entry['group'] : 'legal';
$nl_group_title  = $nl_groups[ $nl_group_key ]['title'] ?? __( 'Legal & Policies', 'neolife-ayurveda' );
$nl_needs_review = is_array( $nl_entry ) && ! empty( $nl_entry['review_flag'] );
$nl_is_draft     = 'draft' === ( $nl_settings['review_status'] ?? 'draft' );
$nl_hub_url      = function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( 'legal-and-policies' ) : home_url( '/legal-and-policies/' );
$nl_contact_url  = function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( 'contact-us' ) : home_url( '/contact-us/' );
$nl_grievance_url = function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( 'grievance-redressal-policy' ) : home_url( '/grievance-redressal-policy/' );
$nl_updated_label = '' !== trim( (string) ( $nl_settings['last_updated_override'] ?? '' ) )
	? (string) $nl_settings['last_updated_override']
	: get_the_modified_date();
?>

<main id="primary" class="nl-main nl-legal-main">
	<?php
	while ( have_posts() ) :
		the_post();
		$nl_intro = has_excerpt() ? get_the_excerpt() : ( is_array( $nl_entry ) ? $nl_entry['excerpt'] : '' );
		?>
		<section class="nl-page-hero nl-legal-hero">
			<div class="nl-container">
				<nav class="nl-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'neolife-ayurveda' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'neolife-ayurveda' ); ?></a>
					<span aria-hidden="true"> / </span>
					<a href="<?php echo esc_url( $nl_hub_url ); ?>"><?php esc_html_e( 'Legal & Policies', 'neolife-ayurveda' ); ?></a>
					<span aria-hidden="true"> / </span>
					<span aria-current="page"><?php the_title(); ?></span>
				</nav>

				<span class="nl-eyebrow nl-eyebrow--gold"><?php echo esc_html( $nl_group_title ); ?></span>
				<h1 class="nl-page-hero__title"><?php the_title(); ?></h1>

				<?php if ( '' !== trim( (string) $nl_intro ) ) : ?>
					<p class="nl-page-hero__subtitle"><?php echo esc_html( (string) $nl_intro ); ?></p>
				<?php endif; ?>

				<div class="nl-legal-meta">
					<span>
						<?php
						printf(
							/* translators: %s: last updated date */
							esc_html__( 'Last updated: %s', 'neolife-ayurveda' ),
							esc_html( (string) $nl_updated_label )
						);
						?>
					</span>
					<span aria-hidden="true">·</span>
					<span><?php echo esc_html( $nl_settings['legal_business_name'] ?? 'NEOLIVES WELLNESS CENTER PRIVATE LIMITED' ); ?></span>
				</div>
			</div>
		</section>

		<section class="nl-section">
			<div class="nl-container">
				<?php if ( $nl_is_draft ) : ?>
					<div class="nl-legal-notice<?php echo $nl_needs_review ? ' nl-legal-notice--review' : ''; ?>" role="note">
						<strong>
							<?php
							echo $nl_needs_review
								? esc_html__( 'Draft Document — Professional Legal Review Required:', 'neolife-ayurveda' )
								: esc_html__( 'Draft Document — Verification Required:', 'neolife-ayurveda' );
							?>
						</strong>
						<?php esc_html_e( 'Replace all highlighted [PLACEHOLDER] fields with verified business details under Appearance → Legal & Policies and have qualified Indian legal counsel review this policy before publishing.', 'neolife-ayurveda' ); ?>
					</div>
				<?php endif; ?>

				<!-- Mobile Collapsible Table of Contents -->
				<details class="nl-legal-toc-mobile" data-nl-toc-mobile>
					<summary><?php esc_html_e( 'On this page (Table of Contents)', 'neolife-ayurveda' ); ?></summary>
					<nav aria-label="<?php esc_attr_e( 'Table of contents', 'neolife-ayurveda' ); ?>" data-nl-toc-list></nav>
				</details>

				<div class="nl-legal-layout">
					<!-- Desktop Sticky Sidebar -->
					<aside class="nl-legal-sidebar" aria-label="<?php esc_attr_e( 'Policy navigation', 'neolife-ayurveda' ); ?>">
						<div class="nl-legal-toc-card" data-nl-toc-desktop>
							<div class="nl-legal-toc-card__title"><?php esc_html_e( 'Contents', 'neolife-ayurveda' ); ?></div>
							<nav aria-label="<?php esc_attr_e( 'Table of contents', 'neolife-ayurveda' ); ?>" data-nl-toc-list></nav>
						</div>

						<div class="nl-legal-help-card">
							<h2 class="nl-legal-help-card__title"><?php esc_html_e( 'Need Assistance?', 'neolife-ayurveda' ); ?></h2>
							<p><?php esc_html_e( 'Questions about this policy or an active order? Our support team is here to help.', 'neolife-ayurveda' ); ?></p>
							<div class="nl-legal-help-card__actions">
								<a href="<?php echo esc_url( $nl_contact_url ); ?>" class="nl-btn nl-btn--primary"><?php esc_html_e( 'Contact Support', 'neolife-ayurveda' ); ?></a>
								<a href="<?php echo esc_url( $nl_grievance_url ); ?>" class="nl-btn nl-btn--outline"><?php esc_html_e( 'Grievance Redressal', 'neolife-ayurveda' ); ?></a>
							</div>
						</div>
					</aside>

					<!-- Policy Article Body -->
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'nl-surface-card nl-legal-article' ); ?>>
						<div class="entry-content nl-legal-content" data-nl-legal-content>
							<?php
							the_content();
							wp_link_pages(
								[
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'neolife-ayurveda' ),
									'after'  => '</div>',
								]
							);
							?>
						</div>

						<footer class="nl-legal-article__footer">
							<a href="<?php echo esc_url( $nl_hub_url ); ?>" class="nl-btn nl-btn--outline">
								← <?php esc_html_e( 'All Legal & Policies', 'neolife-ayurveda' ); ?>
							</a>
							<a href="<?php echo esc_url( $nl_contact_url ); ?>" class="nl-btn nl-btn--primary">
								<?php esc_html_e( 'Contact Support', 'neolife-ayurveda' ); ?>
							</a>
						</footer>
					</article>
				</div>

				<!-- Related Policies in Same Group -->
				<?php
				$nl_related = [];
				foreach ( $nl_registry as $r_slug => $r_entry ) {
					if ( $r_entry['group'] === $nl_group_key && $r_slug !== $nl_current_slug ) {
						$nl_related[ $r_slug ] = $r_entry;
					}
				}
				?>
				<?php if ( ! empty( $nl_related ) ) : ?>
					<section class="nl-legal-related" aria-labelledby="nl-related-heading">
						<h2 id="nl-related-heading" class="nl-section-title" style="font-size:1.5rem;margin-bottom:1.25rem;">
							<?php
							printf(
								/* translators: %s: policy group title */
								esc_html__( 'More in %s', 'neolife-ayurveda' ),
								esc_html( $nl_group_title )
							);
							?>
						</h2>
						<div class="nl-legal-related__grid">
							<?php foreach ( array_slice( $nl_related, 0, 4, true ) as $r_slug => $r_entry ) : ?>
								<a href="<?php echo esc_url( function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( $r_slug ) : home_url( '/' . $r_slug . '/' ) ); ?>" class="nl-policy-card">
									<span class="nl-policy-card__title"><?php echo esc_html( $r_entry['title'] ); ?></span>
									<span class="nl-policy-card__desc"><?php echo esc_html( $r_entry['excerpt'] ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
