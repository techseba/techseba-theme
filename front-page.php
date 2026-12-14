<?php
/**
 * Front page template — Techseba v3.
 *
 * Sections: hero → trust bar → categories → products → services bento
 * → featured plugin → process → pricing → FAQ → CTA.
 *
 * @package Techseba
 */

get_header();

$ts_check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>';
?>

<!-- ================= Hero ================= -->
<section class="hero">
	<div class="container hero-grid">
		<div class="reveal in">
			<span class="hero-badge"><span class="dot"><?php esc_html_e( 'New', 'techseba' ); ?></span> <?php esc_html_e( 'Techseba COD Guard for WooCommerce is here', 'techseba' ); ?></span>
			<h1>
				<?php
				printf(
					/* translators: %s: gradient-highlighted word. */
					esc_html__( 'Your trusted %s partner', 'techseba' ),
					'<span class="grad-text">' . esc_html__( 'tech', 'techseba' ) . '</span>'
				);
				?>
			</h1>
			<p class="hero-sub"><?php esc_html_e( 'We build websites, web apps, software and plugins that solve real business problems — practical tools, honest pricing, and support you can actually reach.', 'techseba' ); ?></p>
			<div class="hero-actions">
				<a class="btn btn-gradient" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Explore Services', 'techseba' ); ?></a>
				<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Visit Shop', 'techseba' ); ?></a>
			</div>
			<div class="hero-trust">
				<div class="checks">
					<span><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Free + paid tools', 'techseba' ); ?></span>
					<span><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Built for small businesses', 'techseba' ); ?></span>
					<span><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Worldwide delivery', 'techseba' ); ?></span>
				</div>
			</div>
		</div>

		<div class="hero-visual reveal in">
			<div class="float-card fc-1">
				<span class="fc-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
				</span>
				<span><strong><?php esc_html_e( 'Fake order blocked', 'techseba' ); ?></strong><span><?php esc_html_e( 'Invalid phone number', 'techseba' ); ?></span></span>
			</div>
			<div class="mockup" aria-hidden="true">
				<div class="mockup-bar"><i class="r"></i><i class="y"></i><i class="g"></i><span class="url">yourstore.com/wp-admin</span></div>
				<div class="mockup-body">
					<h3><?php esc_html_e( 'COD Guard — Order Risk', 'techseba' ); ?></h3>
					<p class="sub"><?php esc_html_e( 'Every cash-on-delivery order, checked before it ships.', 'techseba' ); ?></p>
					<div class="mock-stats">
						<div class="mock-stat"><div class="num"><span data-count="4">0</span></div><div class="lbl"><?php esc_html_e( 'Checks per order', 'techseba' ); ?></div></div>
						<div class="mock-stat"><div class="num">24<span style="font-size:15px">h</span></div><div class="lbl"><?php esc_html_e( 'Duplicate window', 'techseba' ); ?></div></div>
						<div class="mock-stat"><div class="num">0</div><div class="lbl"><?php esc_html_e( 'Data sent outside', 'techseba' ); ?></div></div>
					</div>
					<div class="mock-row"><span class="who">01712-345678<small><?php esc_html_e( 'First order · Dhaka', 'techseba' ); ?></small></span><span class="risk risk-low"><?php esc_html_e( 'Low risk', 'techseba' ); ?></span></div>
					<div class="mock-row"><span class="who">01812-345678<small><?php esc_html_e( 'Repeat order within 24 hours', 'techseba' ); ?></small></span><span class="risk risk-med"><?php esc_html_e( 'Duplicate?', 'techseba' ); ?></span></div>
					<div class="mock-row"><span class="who">01912-345678<small><?php esc_html_e( 'On your blocklist', 'techseba' ); ?></small></span><span class="risk risk-high"><?php esc_html_e( 'Blocked', 'techseba' ); ?></span></div>
				</div>
			</div>
			<div class="float-card fc-2">
				<span class="fc-icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
				</span>
				<span><strong><?php esc_html_e( 'Risk badge added', 'techseba' ); ?></strong><span><?php esc_html_e( 'See it in your order list', 'techseba' ); ?></span></span>
			</div>
		</div>
	</div>
</section>

<!-- ================= Trust bar ================= -->
<section class="trust-bar">
	<div class="container trust-bar-grid">
		<div class="trust-item reveal">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 18H3c-.6 0-1-.4-1-1V7c0-.6.4-1 1-1h10c.6 0 1 .4 1 1v11"/><path d="M14 9h4l4 4v4c0 .6-.4 1-1 1h-2"/><circle cx="7" cy="18" r="2"/><path d="M9 18h6"/><circle cx="17" cy="18" r="2"/></svg>
			<div><strong><?php esc_html_e( 'Cash on Delivery', 'techseba' ); ?></strong><span><?php esc_html_e( 'Available all over Bangladesh', 'techseba' ); ?></span></div>
		</div>
		<div class="trust-item reveal" data-delay="1">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
			<div><strong><?php esc_html_e( 'Easy Returns', 'techseba' ); ?></strong><span><?php esc_html_e( 'Simple, hassle-free process', 'techseba' ); ?></span></div>
		</div>
		<div class="trust-item reveal" data-delay="2">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
			<div><strong><?php esc_html_e( 'Secure Payment', 'techseba' ); ?></strong><span><?php esc_html_e( 'bKash, Nagad & bank transfer', 'techseba' ); ?></span></div>
		</div>
		<div class="trust-item reveal" data-delay="3">
			<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-5Zm0 0a9 9 0 0 1 18 0m0 0v5a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3Z"/><path d="M21 16v2a4 4 0 0 1-4 4h-5"/></svg>
			<div><strong><?php esc_html_e( 'Real Support', 'techseba' ); ?></strong><span><?php esc_html_e( 'Every day, 9am–9pm', 'techseba' ); ?></span></div>
		</div>
	</div>
</section>

<!-- ================= Trust strip ================= -->
<div class="trust-strip">
	<div class="container">
		<span class="ts-label"><?php esc_html_e( 'Built with', 'techseba' ); ?></span>
		<div class="trust-items">
			<span>WordPress</span>
			<span>WooCommerce</span>
			<span>Laravel</span>
			<span>Next.js</span>
			<span>PHP</span>
		</div>
	</div>
</div>

<?php
/* ================= Categories + Products (WooCommerce) ================= */
if ( class_exists( 'WooCommerce' ) ) :
	$ts_uncategorized = get_term_by( 'slug', 'uncategorized', 'product_cat' );
	$ts_cats          = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'orderby'    => 'count',
		'order'      => 'DESC',
		'number'     => 8,
		'exclude'    => $ts_uncategorized ? array( $ts_uncategorized->term_id ) : array(),
	) );
	if ( ! is_wp_error( $ts_cats ) && ! empty( $ts_cats ) ) :
		?>
		<section class="section section-tight" id="categories">
			<div class="container">
				<div class="section-head reveal">
					<span class="eyebrow"><?php esc_html_e( 'Shop by category', 'techseba' ); ?></span>
					<h2><?php esc_html_e( 'Browse our', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'categories', 'techseba' ); ?></span></h2>
					<p><?php esc_html_e( 'Websites, stores and plugins — pick where you want to start.', 'techseba' ); ?></p>
				</div>
				<div class="cat-grid">
					<?php foreach ( $ts_cats as $ts_cat ) : ?>
						<a class="cat-tile reveal" href="<?php echo esc_url( get_term_link( $ts_cat ) ); ?>">
							<span class="cat-thumb">
								<?php
								$ts_thumb_id = get_term_meta( $ts_cat->term_id, 'thumbnail_id', true );
								if ( $ts_thumb_id ) {
									echo wp_get_attachment_image( $ts_thumb_id, 'medium', false, array( 'alt' => esc_attr( $ts_cat->name ) ) );
								} else {
									echo '<span class="cat-initial" aria-hidden="true">' . esc_html( mb_substr( $ts_cat->name, 0, 1 ) ) . '</span>';
								}
								?>
							</span>
							<span class="cat-name"><?php echo esc_html( $ts_cat->name ); ?></span>
							<span class="cat-count">
								<?php
								/* translators: %d: number of products. */
								printf( esc_html( _n( '%d item', '%d items', $ts_cat->count, 'techseba' ) ), esc_html( $ts_cat->count ) );
								?>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	endif;

	$ts_products = new WP_Query( array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );
	if ( $ts_products->have_posts() ) :
		?>
		<section class="section section-tight" id="products">
			<div class="container">
				<div class="section-head reveal">
					<span class="eyebrow"><?php esc_html_e( 'From our shop', 'techseba' ); ?></span>
					<h2><?php esc_html_e( 'Our', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'Products', 'techseba' ); ?></span></h2>
					<p><?php esc_html_e( 'Ready-made packages and plugins, built by Techseba.', 'techseba' ); ?></p>
				</div>
				<ul class="products ts-products">
					<?php
					while ( $ts_products->have_posts() ) :
						$ts_products->the_post();
						$ts_product = wc_get_product( get_the_ID() );
						if ( ! $ts_product ) {
							continue;
						}
						?>
						<li class="product reveal">
							<?php techseba_wishlist_button( $ts_product ); ?>
							<a class="ts-product-link" href="<?php the_permalink(); ?>">
								<span class="ts-thumb">
									<?php
									if ( $ts_product->is_on_sale() ) {
										echo wp_kses_post( apply_filters( 'woocommerce_sale_flash', '', get_post(), $ts_product ) ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core filter.
									}
									echo $ts_product->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce image HTML.
									?>
								</span>
								<h3 class="woocommerce-loop-product__title"><?php the_title(); ?></h3>
								<span class="price"><?php echo $ts_product->get_price_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WooCommerce price HTML. ?></span>
							</a>
							<?php if ( $ts_product->is_purchasable() && $ts_product->is_in_stock() ) : ?>
								<a href="<?php echo esc_url( $ts_product->add_to_cart_url() ); ?>" data-quantity="1" class="button add_to_cart_button ajax_add_to_cart" data-product_id="<?php echo esc_attr( $ts_product->get_id() ); ?>" rel="nofollow"><?php echo esc_html( $ts_product->add_to_cart_text() ); ?></a>
							<?php endif; ?>
						</li>
						<?php
					endwhile;
					wp_reset_postdata();
					?>
				</ul>
				<div class="section-cta reveal">
					<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'View all products', 'techseba' ); ?></a>
				</div>
			</div>
		</section>
		<?php
	endif;
endif;
?>

<!-- ================= Services ================= -->
<section class="section" id="services">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow"><?php esc_html_e( 'What we do', 'techseba' ); ?></span>
			<h2><?php esc_html_e( 'Technology services that solve', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'real problems', 'techseba' ); ?></span></h2>
			<p><?php esc_html_e( 'From a simple business website to a custom plugin, everything we build starts with the problem — not the technology.', 'techseba' ); ?></p>
		</div>
		<div class="bento">
			<article class="card card-wide reveal">
				<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg></span>
				<h3><?php esc_html_e( 'Websites', 'techseba' ); ?></h3>
				<p><?php esc_html_e( 'Fast, mobile-friendly business websites and online stores that turn visitors into customers — designed around your brand, not a generic template.', 'techseba' ); ?></p>
				<ul class="mini-list">
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Business websites', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'WooCommerce stores', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Landing pages', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Redesign & speed-up', 'techseba' ); ?></li>
				</ul>
				<a class="card-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Learn more', 'techseba' ); ?> →</a>
			</article>
			<article class="card reveal" data-delay="1">
				<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg></span>
				<h3><?php esc_html_e( 'Web Apps', 'techseba' ); ?></h3>
				<p><?php esc_html_e( 'Dashboards, booking systems and custom tools built with Laravel and Next.js — exactly the workflow your business needs.', 'techseba' ); ?></p>
				<a class="card-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Learn more', 'techseba' ); ?> →</a>
			</article>
			<article class="card reveal" data-delay="2">
				<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m16 18 6-6-6-6"/><path d="m8 6-6 6 6 6"/></svg></span>
				<h3><?php esc_html_e( 'Software', 'techseba' ); ?></h3>
				<p><?php esc_html_e( 'Custom software and automation that removes repetitive manual work from your day-to-day operations.', 'techseba' ); ?></p>
				<a class="card-link" href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Learn more', 'techseba' ); ?> →</a>
			</article>
			<article class="card card-wide reveal">
				<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2v4"/><path d="M8 6h8v4a4 4 0 0 1-8 0V6z"/><path d="M12 14v8"/><path d="M8 22h8"/></svg></span>
				<h3><?php esc_html_e( 'WordPress Plugins', 'techseba' ); ?></h3>
				<p><?php esc_html_e( 'Free and premium plugins that add the one feature your store is missing — light, secure, and maintained. Our first plugin, COD Guard, stops fake cash-on-delivery orders before they cost you money.', 'techseba' ); ?></p>
				<a class="card-link" href="#plugin"><?php esc_html_e( 'See our plugin', 'techseba' ); ?> →</a>
			</article>
			<article class="card reveal" data-delay="1">
				<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg></span>
				<h3><?php esc_html_e( 'Care & Support', 'techseba' ); ?></h3>
				<p><?php esc_html_e( 'Updates, backups, security checks and small fixes — so your site keeps working while you run your business.', 'techseba' ); ?></p>
				<a class="card-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Talk to us', 'techseba' ); ?> →</a>
			</article>
			<article class="card reveal" data-delay="2">
				<span class="icon-tile"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 5-6"/></svg></span>
				<h3><?php esc_html_e( 'Growth Advice', 'techseba' ); ?></h3>
				<p><?php esc_html_e( 'Honest, practical guidance on what to build next — and what you can safely skip.', 'techseba' ); ?></p>
				<a class="card-link" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Ask a question', 'techseba' ); ?> →</a>
			</article>
		</div>
	</div>
</section>

<!-- ================= Featured plugin ================= -->
<section class="section section-dark" id="plugin">
	<div class="container plugin-grid">
		<div class="reveal">
			<span class="eyebrow"><?php esc_html_e( 'Featured plugin', 'techseba' ); ?></span>
			<h2><?php esc_html_e( 'Stop fake COD orders before they', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'cost you money', 'techseba' ); ?></span></h2>
			<p class="lead"><?php esc_html_e( 'Techseba COD Guard for WooCommerce checks every cash-on-delivery order at checkout — so you only ship parcels to real customers.', 'techseba' ); ?></p>
			<ul class="check-list">
				<li><span class="ck"><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span><span><strong><?php esc_html_e( 'Phone validation', 'techseba' ); ?></strong> — <?php esc_html_e( 'invalid Bangladeshi mobile numbers are stopped at checkout, Bengali digits included.', 'techseba' ); ?></span></li>
				<li><span class="ck"><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span><span><strong><?php esc_html_e( 'Duplicate detection', 'techseba' ); ?></strong> — <?php esc_html_e( 'repeat orders from the same number are flagged, or blocked if you prefer.', 'techseba' ); ?></span></li>
				<li><span class="ck"><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span><span><strong><?php esc_html_e( 'Phone blocklist', 'techseba' ); ?></strong> — <?php esc_html_e( 'numbers that wasted your delivery charge never order again.', 'techseba' ); ?></span></li>
				<li><span class="ck"><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span><span><strong><?php esc_html_e( 'Risk badge', 'techseba' ); ?></strong> — <?php esc_html_e( 'see each order’s risk level right in your order list.', 'techseba' ); ?></span></li>
			</ul>
			<a class="btn btn-gradient" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Get COD Guard', 'techseba' ); ?></a>
		</div>
		<div class="plugin-visual reveal" data-delay="1">
			<div class="mockup" aria-hidden="true">
				<div class="mockup-bar"><i class="r"></i><i class="y"></i><i class="g"></i><span class="url">WooCommerce → Orders</span></div>
				<div class="mockup-body">
					<h3><?php esc_html_e( 'Today’s orders', 'techseba' ); ?></h3>
					<p class="sub"><?php esc_html_e( 'Checked automatically by COD Guard.', 'techseba' ); ?></p>
					<div class="mock-row"><span class="who">#1024 · 01712-345678<small><?php esc_html_e( 'No previous orders', 'techseba' ); ?></small></span><span class="risk risk-low"><?php esc_html_e( 'Low', 'techseba' ); ?></span></div>
					<div class="mock-row"><span class="who">#1025 · 01812-345678<small><?php esc_html_e( '1 order in the last 24 hours', 'techseba' ); ?></small></span><span class="risk risk-med"><?php esc_html_e( 'Medium · Duplicate?', 'techseba' ); ?></span></div>
					<div class="mock-row"><span class="who">#1026 · 01912-345678<small><?php esc_html_e( '2 cancelled orders before', 'techseba' ); ?></small></span><span class="risk risk-high"><?php esc_html_e( 'High risk', 'techseba' ); ?></span></div>
					<div class="mock-row"><span class="who">12345<small><?php esc_html_e( 'Invalid number — checkout stopped', 'techseba' ); ?></small></span><span class="risk risk-high"><?php esc_html_e( 'Blocked', 'techseba' ); ?></span></div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ================= Process ================= -->
<section class="section">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow"><?php esc_html_e( 'How we work', 'techseba' ); ?></span>
			<h2><?php esc_html_e( 'A simple process,', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'no surprises', 'techseba' ); ?></span></h2>
			<p><?php esc_html_e( 'You always know what happens next, what it costs, and when it will be ready.', 'techseba' ); ?></p>
		</div>
		<div class="process-grid">
			<div class="step reveal"><div class="step-num">01</div><h3><?php esc_html_e( 'Listen', 'techseba' ); ?></h3><p><?php esc_html_e( 'Tell us the problem in plain words. We ask questions until we understand your business.', 'techseba' ); ?></p></div>
			<div class="step reveal" data-delay="1"><div class="step-num">02</div><h3><?php esc_html_e( 'Plan', 'techseba' ); ?></h3><p><?php esc_html_e( 'You get a clear plan with scope, price and timeline — before any work starts.', 'techseba' ); ?></p></div>
			<div class="step reveal" data-delay="2"><div class="step-num">03</div><h3><?php esc_html_e( 'Build', 'techseba' ); ?></h3><p><?php esc_html_e( 'We build step by step and show you progress, so feedback comes early, not at the end.', 'techseba' ); ?></p></div>
			<div class="step reveal" data-delay="3"><div class="step-num">04</div><h3><?php esc_html_e( 'Support', 'techseba' ); ?></h3><p><?php esc_html_e( 'After launch we stay reachable for fixes, updates and the next improvement.', 'techseba' ); ?></p></div>
		</div>
	</div>
</section>

<!-- ================= Pricing ================= -->
<section class="section section-soft" id="pricing">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow"><?php esc_html_e( 'Pricing', 'techseba' ); ?></span>
			<h2><?php esc_html_e( 'Honest pricing,', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'free and paid', 'techseba' ); ?></span></h2>
			<p><?php esc_html_e( 'Start free with our plugin, or pick a package. Final quote always depends on your exact needs — no hidden costs.', 'techseba' ); ?></p>
		</div>
		<div class="pricing-grid">
			<article class="price-card reveal">
				<h3><?php esc_html_e( 'COD Guard Free', 'techseba' ); ?></h3>
				<p class="plan-sub"><?php esc_html_e( 'For WooCommerce stores starting out', 'techseba' ); ?></p>
				<div class="price"><span class="cur">৳</span>0</div>
				<p class="price-note"><?php esc_html_e( 'Free forever · Pro version ৳499 in our shop', 'techseba' ); ?></p>
				<ul class="price-features">
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Phone number validation', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Duplicate order flag', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Phone blocklist', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Risk badge in order list', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'COD Guard Pro — ৳499, in our shop', 'techseba' ); ?></li>
				</ul>
				<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Get it free', 'techseba' ); ?></a>
			</article>
			<article class="price-card popular reveal" data-delay="1">
				<span class="popular-badge"><?php esc_html_e( 'Most Popular', 'techseba' ); ?></span>
				<h3><?php esc_html_e( 'Business Website', 'techseba' ); ?></h3>
				<p class="plan-sub"><?php esc_html_e( 'A complete website for your business', 'techseba' ); ?></p>
				<div class="price"><span class="cur">৳</span>9,999</div>
				<p class="price-note"><?php esc_html_e( 'One-time, starting price', 'techseba' ); ?></p>
				<ul class="price-features">
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Custom design around your brand', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Mobile-friendly & fast', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Contact & enquiry setup', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Basic SEO setup', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Launch support included', 'techseba' ); ?></li>
				</ul>
				<a class="btn btn-gradient" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start a project', 'techseba' ); ?></a>
			</article>
			<article class="price-card reveal" data-delay="2">
				<h3><?php esc_html_e( 'WooCommerce Store', 'techseba' ); ?></h3>
				<p class="plan-sub"><?php esc_html_e( 'Sell online with COD done right', 'techseba' ); ?></p>
				<div class="price"><span class="cur">৳</span>14,999</div>
				<p class="price-note"><?php esc_html_e( 'One-time, starting price', 'techseba' ); ?></p>
				<ul class="price-features">
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Everything in Business Website', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Products, cart & checkout setup', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'COD Guard installed & configured', 'techseba' ); ?></li>
					<li><?php echo $ts_check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Order management training', 'techseba' ); ?></li>
				</ul>
				<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Start a project', 'techseba' ); ?></a>
			</article>
		</div>
	</div>
</section>

<!-- ================= FAQ ================= -->
<section class="section" id="faq">
	<div class="container">
		<div class="section-head reveal">
			<span class="eyebrow"><?php esc_html_e( 'FAQ', 'techseba' ); ?></span>
			<h2><?php esc_html_e( 'Questions,', 'techseba' ); ?> <span class="grad-text"><?php esc_html_e( 'answered', 'techseba' ); ?></span></h2>
		</div>
		<div class="faq-wrap">
			<?php
			$ts_faqs = array(
				array(
					esc_html__( 'What does Techseba actually do?', 'techseba' ),
					esc_html__( 'We solve business problems with technology: websites, web apps, software and WordPress plugins. Some of our tools are free, some are paid — the goal is always the same, practical help for growing businesses.', 'techseba' ),
				),
				array(
					esc_html__( 'Is the COD Guard plugin really free?', 'techseba' ),
					esc_html__( 'Yes. Phone validation, duplicate detection, the blocklist and the risk badge are free. A Pro version with courier risk checks and SMS verification is planned for stores that need more.', 'techseba' ),
				),
				array(
					esc_html__( 'Do you work with clients outside Bangladesh?', 'techseba' ),
					esc_html__( 'Yes, we work online with clients worldwide. Our tools are built for small businesses everywhere, starting with the problems we know best from Bangladesh.', 'techseba' ),
				),
				array(
					esc_html__( 'How do I start a project?', 'techseba' ),
					esc_html__( 'Send us a message from the contact page or email thetechseba@gmail.com with a few lines about your problem. We reply with questions, then a clear plan and price before any work starts.', 'techseba' ),
				),
				array(
					esc_html__( 'What happens after my website launches?', 'techseba' ),
					esc_html__( 'We stay reachable. Updates, backups, security checks and small improvements can be covered by a care plan, or handled one task at a time — your choice.', 'techseba' ),
				),
			);
			foreach ( $ts_faqs as $ts_i => $ts_faq ) :
				?>
				<div class="faq-item reveal">
					<button class="faq-q" aria-expanded="false" aria-controls="faq-a-<?php echo esc_attr( $ts_i ); ?>">
						<span><?php echo esc_html( $ts_faq[0] ); ?></span>
						<span class="faq-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg></span>
					</button>
					<div class="faq-a" id="faq-a-<?php echo esc_attr( $ts_i ); ?>">
						<div class="faq-a-inner"><?php echo esc_html( $ts_faq[1] ); ?></div>
					</div>
				</div>
				<?php
			endforeach;
			?>
		</div>
	</div>
</section>

<!-- ================= CTA ================= -->
<section class="section" style="padding-top:0">
	<div class="container">
		<div class="cta-band reveal">
			<h2><?php esc_html_e( 'Have a project in mind?', 'techseba' ); ?></h2>
			<p><?php esc_html_e( 'Tell us the problem you are facing. We will reply with honest advice and a clear next step — no obligation.', 'techseba' ); ?></p>
			<a class="btn btn-white" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Get a Quote', 'techseba' ); ?></a>
		</div>
	</div>
</section>

<?php
get_footer();
