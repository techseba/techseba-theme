<?php
/**
 * Comments template.
 *
 * @package Techseba
 */

if ( post_password_required() ) {
	return;
}
?>
<div class="comments-area" style="margin-top:48px">
	<?php if ( have_comments() ) : ?>
		<h2><?php esc_html_e( 'Comments', 'techseba' ); ?></h2>
		<ol class="comment-list" style="list-style:none;padding:0">
			<?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true ) ); ?>
		</ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</div>
