<?php
/**
 * Template Name: Wishlist
 *
 * Renders the visitor's wishlist (stored in their browser by the
 * theme's heart buttons). Also auto-applied to a page slugged
 * "wishlist" — see techseba_wishlist_template() in functions.php.
 *
 * @package Techseba
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'Saved items', 'techseba' ); ?></span>
		<h1><?php esc_html_e( 'My Wishlist', 'techseba' ); ?></h1>
		<p class="archive-description"><?php esc_html_e( 'Products you saved with the heart button, kept in this browser.', 'techseba' ); ?></p>
	</div>
</section>

<div class="content-area">
	<div class="container">
		<?php echo do_shortcode( '[techseba_wishlist]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- theme shortcode, escaped inside. ?>
	</div>
</div>

<?php
get_footer();
