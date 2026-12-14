=== Techseba ===
Contributors: techseba
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 3.3.0
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Custom professional theme for Techseba — Your trusted tech partner. ThemeForest-grade design: Kalles-structure header (logo left, menu, search/account/cart icons) + sticky white header, two-column hero with dashboard mockup and floating cards, trust strip, services bento grid, dark featured-plugin section, 4-step process, pricing cards, FAQ accordion and gradient CTA. Blue-to-teal brand gradient used as a 10% accent on a light navy/slate base, Poppins typography, scroll-reveal animation (prefers-reduced-motion respected), four-column light footer with newsletter band, mobile bottom navigation (Home/Shop/Cart/Account) and back-to-top button, and full WooCommerce support. No page builder needed.

== Installation ==

1. Upload the theme zip via Appearance > Themes > Add New > Upload Theme, then activate.
2. Appearance > Customize > Site Identity: upload the Techseba logo.
3. Appearance > Menus: assign a menu to "Primary Menu" (and optionally "Footer Menu").
4. Settings > Reading: set a static front page (the front-page.php design shows automatically on the homepage).

== Shortcodes ==

* [techseba_wishlist] — the visitor's wishlist (heart buttons on product cards and product pages, saved in their browser via localStorage; header badge shows the real count). A page slugged "wishlist" automatically uses the Wishlist template.
* [techseba_contact_form] — contact form (name/email/subject/message, nonce + honeypot) that emails thetechseba@gmail.com with the visitor as Reply-To, plus a WhatsApp chat button. A floating WhatsApp button also appears site-wide.

== Menu labels ==

Add the CSS class "menu-label-new" or "menu-label-offer" to any Primary Menu item (Appearance > Menus > Screen Options > CSS Classes) to show a small New/Offer pill label on it.

== Changelog ==

= 3.3.0 =
* P0 audit fixes: product card images use object-fit:contain with padding so nothing is cropped; mobile announcement/utility bars no longer overlap and horizontal overflow is clipped site-wide; built-in wishlist (heart buttons on cards + product page, localStorage, real header badge count, [techseba_wishlist] shortcode + Wishlist page template auto-applied to /wishlist/); [techseba_contact_form] shortcode (nonce + honeypot, wp_mail to thetechseba@gmail.com, success message) with WhatsApp button and a floating WhatsApp button site-wide; homepage category tiles hide Uncategorized/empty categories and are smaller; cart prices back to normal size with a Continue Shopping button; Privacy/Terms/Refund links in the footer; homepage pricing matches the shop (Business Website ৳9,999, WooCommerce Store ৳14,999, COD Guard free + Pro ৳499).

= 3.2.0 =
* Kalles fashion-demo three-bar header: (1) 42px blue-to-teal gradient announcement bar with two rotating messages and a close button, (2) 48px light-gray utility bar with phone/email on the left, an offer with Shop Now link in the center and Kushtia, Bangladesh location on the right, (3) 75px white main header with the Techseba logo on the left, centered 16px menu with New/Offer pill labels, and search/account/wishlist/cart outline icons with black count badges on the right. The main bar hides on scroll down and reveals on scroll up; mobile keeps hamburger + logo on the left with simplified bars.

= 3.1.0 =
* Kalles-structure header with the Techseba logo on the left: announcement bar on top, logo then Primary Menu on the left, thin search/account/cart icons with a cart count badge on the right (AJAX add-to-cart keeps the badge fresh), expandable product search dropdown, sticky white header with shadow on scroll, New/Offer menu pill labels, and a mobile layout with hamburger + logo on the left and search/cart on the right. The old navy top bar and "Get a Quote" button are gone.

= 3.0.0 =
* Kalles-inspired commerce layer: announcement bar, borderless product cards with orange discount badge and hover Add to Cart pill, pill buttons (blue, teal on hover), centered section headings with gradient rule, trust bar, category tiles with item counts, homepage product grid, newsletter band, light footer with white bottom bar, mobile bottom nav with cart count, back-to-top button, menu New/Offer labels, and a sidebar.php + WooCommerce sidebar removal so no default sidebar ever appears.

= 2.0.0 =
* Complete redesign: professional agency-grade layout, bento services, pricing, FAQ, animations.

= 1.0.0 =
* Initial release.
