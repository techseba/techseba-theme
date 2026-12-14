<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$ts_header_cart_url    = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
$ts_header_account_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
$ts_header_cart_count  = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$ts_wishlist_url       = home_url( '/wishlist/' );
?>

<!-- 1) Announcement bar: rotating messages + close -->
<div class="announcement-bar" id="announcement-bar">
	<div class="announcement-messages" aria-live="polite">
		<p class="announcement-message is-active"><?php esc_html_e( 'Welcome to Techseba — Your trusted tech partner', 'techseba' ); ?></p>
		<p class="announcement-message">
			<?php esc_html_e( 'COD Guard is free — stop fake cash-on-delivery orders', 'techseba' ); ?>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop Now', 'techseba' ); ?></a>
		</p>
	</div>
	<button type="button" class="announcement-close" id="announcement-close" aria-label="<?php esc_attr_e( 'Close announcement', 'techseba' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
	</button>
</div>

<!-- 2) Utility top bar -->
<div class="utility-bar">
	<div class="container utility-inner">
		<div class="utility-left">
			<a href="tel:+8801742381047">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.35 1.85.59 2.81.72A2 2 0 0 1 22 16.92z"/></svg>
				<span>01742381047</span>
			</a>
			<a class="utility-email" href="mailto:thetechseba@gmail.com">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
				<span>thetechseba@gmail.com</span>
			</a>
		</div>
		<p class="utility-offer">
			<?php esc_html_e( 'Free setup on every website package', 'techseba' ); ?>
			<a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Shop Now', 'techseba' ); ?></a>
		</p>
		<p class="utility-location">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
			<span><?php esc_html_e( 'Kushtia, Bangladesh', 'techseba' ); ?></span>
		</p>
	</div>
</div>

<!-- 3) Main header: logo left, menu center, icons right -->
<header class="site-header" id="site-header">
	<div class="container header-inner">
		<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'techseba' ); ?>">
			<span></span><span></span><span></span>
		</button>
		<div class="site-branding">
			<?php
			if ( has_custom_logo() ) {
				the_custom_logo();
			} else {
				?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			}
			?>
		</div>
		<nav class="main-navigation" aria-label="<?php esc_attr_e( 'Primary', 'techseba' ); ?>">
			<?php
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'menu_id'        => 'primary-menu',
				'container'      => false,
				'fallback_cb'    => false,
			) );
			?>
		</nav>
		<div class="header-icons">
			<button type="button" class="header-icon header-search-toggle" aria-controls="header-search" aria-expanded="false" aria-label="<?php esc_attr_e( 'Search', 'techseba' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
			</button>
			<a class="header-icon header-account" href="<?php echo esc_url( $ts_header_account_url ); ?>" aria-label="<?php esc_attr_e( 'My account', 'techseba' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
			</a>
			<a class="header-icon header-wishlist" href="<?php echo esc_url( $ts_wishlist_url ); ?>" aria-label="<?php esc_attr_e( 'Wishlist', 'techseba' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
				<span class="ts-count-badge ts-wishlist-count">0</span>
			</a>
			<a class="header-icon header-cart" href="<?php echo esc_url( $ts_header_cart_url ); ?>" aria-label="<?php esc_attr_e( 'Cart', 'techseba' ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="21" r="1"/><circle cx="19" cy="21" r="1"/><path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/></svg>
				<span class="ts-count-badge ts-cart-count"><?php echo esc_html( $ts_header_cart_count ); ?></span>
			</a>
		</div>
	</div>
	<div class="header-search" id="header-search">
		<form class="container header-search-form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Search products', 'techseba' ); ?></label>
			<input type="search" id="header-search-input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search products…', 'techseba' ); ?>">
			<?php if ( class_exists( 'WooCommerce' ) ) : ?>
				<input type="hidden" name="post_type" value="product">
			<?php endif; ?>
			<button type="submit" class="btn btn-gradient btn-sm"><?php esc_html_e( 'Search', 'techseba' ); ?></button>
		</form>
	</div>
</header>
