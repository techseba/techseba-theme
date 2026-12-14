<?php
/**
 * Single post template.
 *
 * @package Techseba
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div class="page-hero">
		<div class="container">
			<div class="post-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></div>
			<h1><?php the_title(); ?></h1>
		</div>
	</div>
	<div class="content-area">
		<div class="container" style="max-width:820px">
			<article <?php post_class(); ?>>
				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin-bottom:32px"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>
				<div class="entry-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
			the_post_navigation();
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
