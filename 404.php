<?php
/**
 * 404 template.
 *
 * @package Techseba
 */

get_header();
?>
<div class="error-404">
	<div class="container">
		<div class="code">404</div>
		<h1><?php esc_html_e( 'Page not found', 'techseba' ); ?></h1>
		<p><?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'techseba' ); ?></p>
		<p style="margin-top:28px"><a class="btn btn-gradient" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'techseba' ); ?></a></p>
	</div>
</div>
<?php
get_footer();
