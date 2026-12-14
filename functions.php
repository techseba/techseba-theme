<?php
/**
 * Techseba theme functions.
 *
 * @package Techseba
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TECHSEBA_VERSION', '3.3.0' );

/**
 * Theme setup.
 */
function techseba_setup() {
	load_theme_textdomain( 'techseba', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 320,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// WooCommerce.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'techseba' ),
		'footer'  => esc_html__( 'Footer Menu', 'techseba' ),
	) );
}
add_action( 'after_setup_theme', 'techseba_setup' );

/**
 * Enqueue styles and scripts.
 */
function techseba_scripts() {
	wp_enqueue_style( 'techseba-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'techseba-style', get_stylesheet_uri(), array( 'techseba-fonts' ), TECHSEBA_VERSION );
	wp_enqueue_script( 'techseba-main', get_template_directory_uri() . '/assets/js/main.js', array(), TECHSEBA_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'techseba_scripts' );

/**
 * Content width.
 */
function techseba_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'techseba_content_width', 1200 );
}
add_action( 'after_setup_theme', 'techseba_content_width', 0 );

/**
 * WooCommerce wrapper: use theme container.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function techseba_woocommerce_wrapper_start() {
	echo '<div class="content-area"><div class="container">';
}
add_action( 'woocommerce_before_main_content', 'techseba_woocommerce_wrapper_start', 10 );

function techseba_woocommerce_wrapper_end() {
	echo '</div></div>';
}
add_action( 'woocommerce_after_main_content', 'techseba_woocommerce_wrapper_end', 10 );

/**
 * Excerpt length.
 */
function techseba_excerpt_length() {
	return 22;
}
add_filter( 'excerpt_length', 'techseba_excerpt_length' );

/**
 * No sidebar anywhere: stop WooCommerce rendering the core
 * theme-compat fallback sidebar on shop/product pages.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Kalles-style discount badge: "-25%" instead of "Sale!".
 */
function techseba_sale_flash( $html, $post, $product ) {
	if ( ! $product || ! $product->is_on_sale() ) {
		return $html;
	}
	$percent = 0;
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $child_id ) {
			$variation = wc_get_product( $child_id );
			if ( $variation && $variation->is_on_sale() && (float) $variation->get_regular_price() > 0 ) {
				$p = round( ( (float) $variation->get_regular_price() - (float) $variation->get_sale_price() ) / (float) $variation->get_regular_price() * 100 );
				$percent = max( $percent, $p );
			}
		}
	} elseif ( (float) $product->get_regular_price() > 0 ) {
		$percent = round( ( (float) $product->get_regular_price() - (float) $product->get_sale_price() ) / (float) $product->get_regular_price() * 100 );
	}
	if ( $percent <= 0 ) {
		return $html;
	}
	return '<span class="onsale ts-sale-badge">-' . esc_html( $percent ) . '%</span>';
}
add_filter( 'woocommerce_sale_flash', 'techseba_sale_flash', 10, 3 );

/**
 * Keep the mobile bottom-nav cart count fresh after AJAX add-to-cart.
 */
function techseba_cart_count_fragment( $fragments ) {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['span.ts-cart-count'] = '<span class="ts-count-badge ts-cart-count">' . esc_html( $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'techseba_cart_count_fragment' );

/**
 * Wishlist (theme-built, localStorage — no plugin needed).
 *
 * Heart buttons on product cards + single product page; the list lives
 * in the visitor's browser and renders on /wishlist/ via the
 * [techseba_wishlist] shortcode or the Wishlist page template.
 */
function techseba_wishlist_button( $product, $extra_class = '' ) {
	if ( ! $product ) {
		return;
	}
	$image_id  = $product->get_image_id();
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'woocommerce_thumbnail' ) : '';
	?>
	<button type="button" class="ts-wishlist-btn <?php echo esc_attr( $extra_class ); ?>"
		data-wishlist-id="<?php echo esc_attr( $product->get_id() ); ?>"
		data-wishlist-title="<?php echo esc_attr( $product->get_name() ); ?>"
		data-wishlist-price="<?php echo esc_attr( wp_strip_all_tags( $product->get_price_html() ) ); ?>"
		data-wishlist-url="<?php echo esc_url( get_permalink( $product->get_id() ) ); ?>"
		data-wishlist-image="<?php echo esc_url( $image_url ); ?>"
		aria-pressed="false"
		aria-label="<?php esc_attr_e( 'Add to wishlist', 'techseba' ); ?>">
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/></svg>
		<?php if ( false !== strpos( $extra_class, 'ts-wishlist-btn--single' ) ) : ?>
			<span class="ts-wishlist-btn-label"><?php esc_html_e( 'Add to wishlist', 'techseba' ); ?></span>
		<?php endif; ?>
	</button>
	<?php
}

/** Heart button on shop/archive product cards. */
function techseba_wishlist_loop_button() {
	global $product;
	techseba_wishlist_button( $product );
}
add_action( 'woocommerce_before_shop_loop_item', 'techseba_wishlist_loop_button', 5 );

/** Heart button under the single-product add-to-cart form. */
function techseba_wishlist_single_button() {
	global $product;
	techseba_wishlist_button( $product, 'ts-wishlist-btn--single' );
}
add_action( 'woocommerce_single_product_summary', 'techseba_wishlist_single_button', 35 );

/** [techseba_wishlist] — JS fills this from localStorage. */
function techseba_wishlist_shortcode() {
	ob_start();
	?>
	<div class="ts-wishlist" data-ts-wishlist>
		<p class="ts-wishlist-empty"><?php esc_html_e( 'Your wishlist is empty. Tap the heart on any product to save it here.', 'techseba' ); ?></p>
		<div class="ts-wishlist-items"></div>
		<p class="ts-wishlist-shop"><a class="btn btn-gradient" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><?php esc_html_e( 'Continue shopping', 'techseba' ); ?></a></p>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'techseba_wishlist', 'techseba_wishlist_shortcode' );

/** Use the Wishlist template automatically for a page slugged "wishlist". */
function techseba_wishlist_template( $template ) {
	if ( is_page( 'wishlist' ) ) {
		$wishlist_template = get_template_directory() . '/page-wishlist.php';
		if ( file_exists( $wishlist_template ) ) {
			return $wishlist_template;
		}
	}
	return $template;
}
add_filter( 'template_include', 'techseba_wishlist_template' );

/**
 * Contact form shortcode: [techseba_contact_form]
 *
 * Sends to thetechseba@gmail.com via wp_mail with the visitor as
 * Reply-To. Nonce + honeypot protected.
 */
function techseba_contact_form_shortcode() {
	$notice  = '';
	$is_sent = false;
	$values  = array(
		'name'    => '',
		'email'   => '',
		'subject' => '',
		'message' => '',
	);

	if ( isset( $_POST['techseba_contact_submit'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- nonce verified below.
		if ( ! isset( $_POST['techseba_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['techseba_contact_nonce'] ) ), 'techseba_contact_form' ) ) {
			$notice = esc_html__( 'Security check failed. Please try again.', 'techseba' );
		} elseif ( ! empty( $_POST['techseba_website'] ) ) { // Honeypot: bots fill this hidden field.
			$is_sent = true; // Pretend success, send nothing.
		} else {
			$values['name']    = isset( $_POST['techseba_name'] ) ? sanitize_text_field( wp_unslash( $_POST['techseba_name'] ) ) : '';
			$values['email']   = isset( $_POST['techseba_email'] ) ? sanitize_email( wp_unslash( $_POST['techseba_email'] ) ) : '';
			$values['subject'] = isset( $_POST['techseba_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['techseba_subject'] ) ) : '';
			$values['message'] = isset( $_POST['techseba_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['techseba_message'] ) ) : '';

			if ( '' === $values['name'] || '' === $values['message'] || ! is_email( $values['email'] ) ) {
				$notice = esc_html__( 'Please fill in your name, a valid email and your message.', 'techseba' );
			} else {
				$subject = '' !== $values['subject']
					/* translators: %s: subject typed by the visitor. */
					? sprintf( esc_html__( 'Techseba website: %s', 'techseba' ), $values['subject'] )
					: esc_html__( 'New message from the Techseba website', 'techseba' );
				$body    = sprintf(
					/* translators: 1: name, 2: email, 3: message. */
					esc_html__( "Name: %1\$s\nEmail: %2\$s\n\n%3\$s", 'techseba' ),
					$values['name'],
					$values['email'],
					$values['message']
				);
				$headers = array(
					'Content-Type: text/plain; charset=UTF-8',
					'Reply-To: ' . $values['name'] . ' <' . $values['email'] . '>',
				);
				$is_sent = wp_mail( 'thetechseba@gmail.com', $subject, $body, $headers );
				if ( ! $is_sent ) {
					$notice = esc_html__( 'Sorry, the message could not be sent. Please email us at thetechseba@gmail.com or message us on WhatsApp.', 'techseba' );
				}
			}
		}
	}

	ob_start();
	?>
	<div class="ts-contact">
		<?php if ( $is_sent ) : ?>
			<p class="ts-contact-notice ts-contact-success" role="status"><?php esc_html_e( 'Thank you! Your message has been sent. We usually reply within one business day.', 'techseba' ); ?></p>
		<?php else : ?>
			<?php if ( '' !== $notice ) : ?>
				<p class="ts-contact-notice ts-contact-error" role="alert"><?php echo esc_html( $notice ); ?></p>
			<?php endif; ?>
			<form class="ts-contact-form" method="post" action="">
				<?php wp_nonce_field( 'techseba_contact_form', 'techseba_contact_nonce' ); ?>
				<p class="ts-honeypot" aria-hidden="true">
					<label><?php esc_html_e( 'Leave this field empty', 'techseba' ); ?>
						<input type="text" name="techseba_website" value="" tabindex="-1" autocomplete="off">
					</label>
				</p>
				<div class="ts-contact-row">
					<p>
						<label for="techseba-name"><?php esc_html_e( 'Your name', 'techseba' ); ?> *</label>
						<input type="text" id="techseba-name" name="techseba_name" value="<?php echo esc_attr( $values['name'] ); ?>" required>
					</p>
					<p>
						<label for="techseba-email"><?php esc_html_e( 'Your email', 'techseba' ); ?> *</label>
						<input type="email" id="techseba-email" name="techseba_email" value="<?php echo esc_attr( $values['email'] ); ?>" required>
					</p>
				</div>
				<p>
					<label for="techseba-subject"><?php esc_html_e( 'Subject', 'techseba' ); ?></label>
					<input type="text" id="techseba-subject" name="techseba_subject" value="<?php echo esc_attr( $values['subject'] ); ?>">
				</p>
				<p>
					<label for="techseba-message"><?php esc_html_e( 'Your message', 'techseba' ); ?> *</label>
					<textarea id="techseba-message" name="techseba_message" rows="6" required><?php echo esc_textarea( $values['message'] ); ?></textarea>
				</p>
				<p class="ts-contact-actions">
					<button type="submit" name="techseba_contact_submit" value="1"><?php esc_html_e( 'Send message', 'techseba' ); ?></button>
					<a class="btn btn-outline ts-whatsapp-btn" href="https://wa.me/8801742381047?text=<?php echo esc_attr( rawurlencode( 'Hello Techseba, I have a question.' ) ); ?>" target="_blank" rel="noopener">
						<?php esc_html_e( 'Chat on WhatsApp', 'techseba' ); ?>
					</a>
				</p>
			</form>
		<?php endif; ?>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'techseba_contact_form', 'techseba_contact_form_shortcode' );

/** "Continue Shopping" button on the classic cart page. */
function techseba_cart_continue_shopping() {
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	echo '<a class="button ts-continue-shopping" href="' . esc_url( $shop_url ) . '">' . esc_html__( 'Continue Shopping', 'techseba' ) . '</a>';
}
add_action( 'woocommerce_cart_actions', 'techseba_cart_continue_shopping' );
