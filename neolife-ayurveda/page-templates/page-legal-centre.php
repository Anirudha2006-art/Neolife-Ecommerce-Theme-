<?php
/**
 * Template Name: NeoLife — Legal & Policies Centre
 *
 * Central landing page displaying grouped navigation across all 5 policy
 * sections with instant live search filtering.
 *
 * @package NeoLife_Ayurveda
 * @version 1.2.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_groups   = function_exists( 'neolife_get_legal_groups' ) ? neolife_get_legal_groups() : [];
$nl_registry = function_exists( 'neolife_get_legal_pages_registry' ) ? neolife_get_legal_pages_registry() : [];
$nl_settings = function_exists( 'neolife_get_legal_settings' ) ? neolife_get_legal_settings() : [];
$nl_is_draft = 'draft' === ( $nl_settings['review_status'] ?? 'draft' );
?>

<main id="primary" class="nl-main nl-legal-main">
	<section class="nl-page-hero nl-legal-hero">
		<div class="nl-container">
			<nav class="nl-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'neolife-ayurveda' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'neolife-ayurveda' ); ?></a>
				<span aria-hidden="true"> / </span>
				<span aria-current="page"><?php esc_html_e( 'Legal & Policies', 'neolife-ayurveda' ); ?></span>
			</nav>

			<span class="nl-eyebrow nl-eyebrow--gold"><?php echo esc_html( $nl_settings['legal_business_name'] ?? 'NEOLIVES WELLNESS CENTER PRIVATE LIMITED' ); ?></span>
			<h1 class="nl-page-hero__title"><?php the_title(); ?></h1>
			<p class="nl-page-hero__subtitle">
				<?php esc_html_e( 'Find company information, shopping terms, legal notices, Ayurvedic product guidance, and customer grievance procedures for NeoLives Mart.', 'neolife-ayurveda' ); ?>
			</p>

			<div class="nl-legal-search" role="search">
				<label for="nl-policy-search" class="screen-reader-text"><?php esc_html_e( 'Search policies', 'neolife-ayurveda' ); ?></label>
				<input
					id="nl-policy-search"
					type="search"
					data-nl-policy-search
					placeholder="<?php esc_attr_e( 'Search policies (e.g., refund, shipping, privacy, grievance, prescription)...', 'neolife-ayurveda' ); ?>"
				>
			</div>
		</div>
	</section>

	<section class="nl-section">
		<div class="nl-container">
			<?php if ( $nl_is_draft ) : ?>
				<div class="nl-legal-notice nl-legal-notice--review" role="note">
					<strong><?php esc_html_e( 'Draft Policy Centre:', 'neolife-ayurveda' ); ?></strong>
					<?php esc_html_e( 'Policies are provided as structured drafts requiring verification of company details and professional legal review under Indian law before publishing. Manage all pages and placeholders under Appearance → Legal & Policies.', 'neolife-ayurveda' ); ?>
				</div>
			<?php endif; ?>

			<?php
			while ( have_posts() ) :
				the_post();
				if ( '' !== trim( get_the_content() ) ) {
					echo '<div class="entry-content nl-legal-hub-intro">';
					the_content();
					echo '</div>';
				}
			endwhile;
			?>

			<div class="nl-legal-groups" data-nl-policy-groups>
				<?php foreach ( $nl_groups as $group_key => $group ) : ?>
					<?php
					$group_items = array_filter(
						$nl_registry,
						static fn ( array $entry ): bool => $entry['group'] === $group_key
					);
					if ( empty( $group_items ) ) {
						continue;
					}
					?>
					<section class="nl-legal-group" data-nl-policy-group>
						<header class="nl-legal-group__header">
							<h2 class="nl-section-title" style="font-size:1.55rem;"><?php echo esc_html( $group['title'] ); ?></h2>
							<p><?php echo esc_html( $group['description'] ); ?></p>
						</header>

						<div class="nl-legal-group__grid">
							<?php foreach ( $group_items as $slug => $entry ) : ?>
								<?php
								$url       = function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( $slug ) : home_url( '/' . $slug . '/' );
								$search_hay = strtolower( $entry['title'] . ' ' . $entry['excerpt'] . ' ' . $group['title'] );
								?>
								<a
									href="<?php echo esc_url( $url ); ?>"
									class="nl-policy-card"
									data-nl-policy-item
									data-nl-search="<?php echo esc_attr( $search_hay ); ?>"
								>
									<div class="nl-policy-card__top">
										<span class="nl-policy-card__title"><?php echo esc_html( $entry['title'] ); ?></span>
										<?php if ( ! empty( $entry['review_flag'] ) && $nl_is_draft ) : ?>
											<span class="nl-policy-card__flag"><?php esc_html_e( 'Legal Review', 'neolife-ayurveda' ); ?></span>
										<?php endif; ?>
									</div>
									<span class="nl-policy-card__desc"><?php echo esc_html( $entry['excerpt'] ); ?></span>
									<span class="nl-policy-card__cta"><?php esc_html_e( 'Read policy →', 'neolife-ayurveda' ); ?></span>
								</a>
							<?php endforeach; ?>
						</div>
					</section>
				<?php endforeach; ?>
			</div>

			<div class="nl-empty-state" data-nl-policy-empty hidden>
				<p><?php esc_html_e( 'No policies matched your search. Try keywords like “refund”, “shipping”, “privacy”, or “Ayurvedic”.', 'neolife-ayurveda' ); ?></p>
			</div>

			<!-- Quick Grievance & Support Summary -->
			<section class="nl-legal-contact-strip">
				<div>
					<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'Grievance & Support', 'neolife-ayurveda' ); ?></span>
					<h2 class="nl-section-title nl-section-title--light" style="font-size:1.45rem;margin-bottom:0.4rem;">
						<?php esc_html_e( 'Have a Question or Complaint?', 'neolife-ayurveda' ); ?>
					</h2>
					<p style="margin:0;color:#d2ddd3;font-size:0.9rem;">
						<?php
						$officer = trim( (string) ( $nl_settings['grievance_officer_name'] ?? '' ) );
						$email   = trim( (string) ( $nl_settings['support_email'] ?? '' ) );
						if ( '' !== $officer || '' !== $email ) {
							echo esc_html(
								trim(
									( '' !== $officer ? sprintf( __( 'Grievance Officer: %s', 'neolife-ayurveda' ), $officer ) . ' · ' : '' ) .
									( '' !== $email ? sprintf( __( 'Support: %s', 'neolife-ayurveda' ), $email ) : '' )
								)
							);
						} else {
							esc_html_e( 'Contact details and Grievance Officer particulars are configurable under Appearance → Legal & Policies.', 'neolife-ayurveda' );
						}
						?>
					</p>
				</div>
				<div style="display:flex;gap:0.75rem;flex-wrap:wrap;">
					<a href="<?php echo esc_url( function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( 'contact-us' ) : home_url( '/contact-us/' ) ); ?>" class="nl-btn nl-btn--gold">
						<?php esc_html_e( 'Contact Us', 'neolife-ayurveda' ); ?>
					</a>
					<a href="<?php echo esc_url( function_exists( 'neolife_get_legal_page_url' ) ? neolife_get_legal_page_url( 'grievance-redressal-policy' ) : home_url( '/grievance-redressal-policy/' ) ); ?>" class="nl-btn nl-btn--outline-light">
						<?php esc_html_e( 'Grievance Policy', 'neolife-ayurveda' ); ?>
					</a>
				</div>
			</section>
		</div>
	</section>
</main>

<?php
get_footer();
