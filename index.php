<?php
/**
 * Main template file.
 *
 * @package Techseba
 */

get_header();
?>
<div class="page-hero">
	<div class="container">
		<h1><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
	</div>
</div>
<div class="content-area">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid-3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class( 'post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
						<?php endif; ?>
						<div class="body">
							<div class="post-meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<?php the_excerpt(); ?>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="pagination"><?php the_posts_pagination(); ?></div>
		<?php else : ?>
			<p><?php esc_html_e( 'Nothing found yet.', 'techseba' ); ?></p>
		<?php endif; ?>
	</div>
</div>
<?php
get_footer();
