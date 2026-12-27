<?php
/**
 * Comments Template (comments.php)
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="comments-area" style="margin-top:3rem;padding-top:2rem;border-top:1px solid var(--nl-border);">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title" style="font-size:1.25rem;margin-bottom:1.25rem;">
			<?php
			$nl_comment_count = get_comments_number();
			printf(
				/* translators: 1: comment count number */
				esc_html( _nx( '%1$s Comment', '%1$s Comments', $nl_comment_count, 'comments title', 'neolife-ayurveda' ) ),
				esc_html( number_format_i18n( $nl_comment_count ) )
			);
			?>
		</h2>

		<ol class="comment-list" style="list-style:none;padding:0;margin:0 0 2rem;">
			<?php
			wp_list_comments(
				[
					'style'      => 'ol',
					'short_ping' => true,
				]
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'neolife-ayurveda' ); ?></p>
	<?php endif; ?>

	<?php comment_form(); ?>
</div>
