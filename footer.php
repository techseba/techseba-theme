<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<h3><?php esc_html_e( 'About', 'techseba' ); ?></h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Our Services', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Digital Products', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#plugin' ) ); ?>"><?php esc_html_e( 'COD Guard Plugin', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'techseba' ); ?></a></li>
				</ul>
			</div>
			<div>
				<h3><?php esc_html_e( 'Quick Links', 'techseba' ); ?></h3>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-links',
						'depth'          => 1,
					) );
				} else {
					?>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'techseba' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'techseba' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop', 'techseba' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'techseba' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'techseba' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>
			<div>
				<h3><?php esc_html_e( 'Help', 'techseba' ); ?></h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/#faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/refund-policy/' ) ); ?>"><?php esc_html_e( 'Refund Policy', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' ) ); ?>"><?php esc_html_e( 'My Account', 'techseba' ); ?></a></li>
					<li><a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ) ); ?>"><?php esc_html_e( 'Cart', 'techseba' ); ?></a></li>
					<li><a href="mailto:thetechseba@gmail.com">thetechseba@gmail.com</a></li>
					<li><a href="tel:+8801742381047">+880 1742-381047</a></li>
				</ul>
			</div>
			<div>
				<h3><?php esc_html_e( 'Follow Us', 'techseba' ); ?></h3>
				<div class="footer-social">
					<a href="https://www.facebook.com/thetechseba" target="_blank" rel="noopener" aria-label="Facebook">
						<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
					</a>
					<a href="https://www.instagram.com/thetechseba/" target="_blank" rel="noopener" aria-label="Instagram">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="0.5" fill="currentColor"/></svg>
					</a>
					<a href="https://www.threads.com/@thetechseba" target="_blank" rel="noopener" aria-label="Threads">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-4 8"/></svg>
					</a>
					<a href="mailto:thetechseba@gmail.com" aria-label="Email">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
					</a>
				</div>
				<p class="footer-newsletter-text"><?php esc_html_e( 'Subscribe to our newsletter and get 10% off your first order.', 'techseba' ); ?></p>
				<form class="newsletter-form footer-newsletter-form" id="newsletter-form">
					<label class="screen-reader-text" for="newsletter-email"><?php esc_html_e( 'Email address', 'techseba' ); ?></label>
					<input type="email" id="newsletter-email" placeholder="<?php esc_attr_e( 'Your email address', 'techseba' ); ?>" required>
					<button type="submit"><?php esc_html_e( 'Subscribe', 'techseba' ); ?></button>
				</form>
			</div>
		</div>
	</div>
	<div class="footer-bottom-bar">
		<div class="container footer-bottom">
			<span>
				<?php
				/* translators: 1: year, 2: site name. */
				printf( esc_html__( '© %1$s %2$s. All rights reserved.', 'techseba' ), esc_html( wp_date( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) );
				?>
			</span>
			<nav class="footer-bottom-nav" aria-label="<?php esc_attr_e( 'Footer', 'techseba' ); ?>">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'techseba' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop', 'techseba' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'techseba' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'techseba' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'techseba' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'techseba' ); ?></a>
				<a href="<?php echo esc_url( home_url( '/refund-policy/' ) ); ?>"><?php esc_html_e( 'Refund', 'techseba' ); ?></a>
			</nav>
		</div>
	</div>
</footer>

<a class="whatsapp-float" href="https://wa.me/8801742381047?text=<?php echo esc_attr( rawurlencode( 'Hello Techseba, I have a question.' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat with Techseba on WhatsApp', 'techseba' ); ?>">
	<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.39-1.47-.88-.79-1.47-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.14-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.5 0 1.47 1.07 2.9 1.22 3.1.15.2 2.11 3.22 5.1 4.51.71.31 1.27.49 1.7.63.72.23 1.37.2 1.89.12.57-.09 1.76-.72 2.01-1.42.25-.7.25-1.29.17-1.42-.07-.13-.27-.2-.57-.35ZM12.05 21.79h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.82 9.82 0 0 1-1.5-5.26C2.16 6.47 6.6 2.03 12.05 2.03a9.8 9.8 0 0 1 9.83 9.83c0 5.45-4.44 9.93-9.83 9.93Zm8.37-18.2A11.8 11.8 0 0 0 12.04 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.9 11.9 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.9 0-3.18-1.24-6.16-3.52-8.31Z"/></svg>
	<span><?php esc_html_e( 'WhatsApp', 'techseba' ); ?></span>
</a>

<button class="back-to-top" id="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'techseba' ); ?>">
	<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
</button>

<?php
$ts_shop_url    = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
$ts_cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$ts_account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$ts_cart_count  = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
?>
<nav class="mobile-bottom-nav" aria-label="<?php esc_attr_e( 'Mobile', 'techseba' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
		<span><?php esc_html_e( 'Home', 'techseba' ); ?></span>
	</a>
	<a href="<?php echo esc_url( $ts_shop_url ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
		<span><?php esc_html_e( 'Shop', 'techseba' ); ?></span>
	</a>
	<a href="<?php echo esc_url( $ts_cart_url ); ?>" class="mbn-cart">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
		<span><?php esc_html_e( 'Cart', 'techseba' ); ?></span>
		<span class="ts-cart-count"><?php echo esc_html( $ts_cart_count ); ?></span>
	</a>
	<a href="<?php echo esc_url( $ts_account_url ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
		<span><?php esc_html_e( 'Account', 'techseba' ); ?></span>
	</a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
