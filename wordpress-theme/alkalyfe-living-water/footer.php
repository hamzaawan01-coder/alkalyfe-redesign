<?php
/**
 * Footer Template & Slide-Over WooCommerce Shopping Bag Drawer
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$instagram_url = alkalyfe_opt( 'alkalyfe_instagram_url', 'https://www.instagram.com/alkalyfeuk/' );
$hq_address    = alkalyfe_opt( 'alkalyfe_hq_address', 'Fern Hill Business Centre, Todd St, Fernhill, Bury BL9 5BJ, UK' );
$wc_active     = class_exists( 'WooCommerce' );
$checkout_url  = ( $wc_active && function_exists( 'wc_get_checkout_url' ) ) ? wc_get_checkout_url() : home_url( '/checkout/' );
$shop_url      = ( $wc_active && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
?>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-brand">
        <div class="footer-logo-row">
          <img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/real-droplet.webp' ) ); ?>" alt="AlkaLyfe" class="footer-logo-img" width="34" height="47" />
          <span class="footer-brand-name"><?php bloginfo( 'name' ); ?></span>
        </div>
        <p>Experience clean, refreshing hydration with AlkaLyfe — our premium alkaline water designed to support your body&rsquo;s natural balance and fuel your everyday performance.</p>
      </div>

      <div class="footer-links">
        <?php
        if ( has_nav_menu( 'footer' ) ) {
          wp_nav_menu(
            array(
              'theme_location' => 'footer',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'depth'          => 1,
            )
          );
        } else {
          ?>
          <a href="<?php echo esc_url( $shop_url ); ?>">Shop</a>
          <a href="<?php echo esc_url( home_url( '/subscriptions/' ) ); ?>">Subscriptions</a>
          <a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About Us</a>
          <a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">FAQs</a>
          <a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact &amp; Delivery</a>
          <a href="<?php echo esc_url( $instagram_url ); ?>" target="_blank" rel="noopener noreferrer">Instagram (@alkalyfeuk)</a>
          <?php
        }
        ?>
      </div>

      <div class="footer-meta">
        <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?> UK. All rights reserved.</span>
        <span><?php echo esc_html( $hq_address ); ?></span>
      </div>
    </div>
  </footer>

  <!-- Slide-Over Shopping Bag Drawer (Synced with WooCommerce when active) -->
  <div class="bag-backdrop" id="bag-backdrop" hidden></div>
  <aside class="bag-drawer" id="bag-drawer" aria-label="<?php esc_attr_e( 'Shopping bag', 'alkalyfe' ); ?>" aria-hidden="true">
    <div class="bag-header">
      <div>
        <span class="eyebrow">Your Order</span>
        <h3>Shopping Bag</h3>
      </div>
      <button type="button" class="bag-close" id="close-bag-btn" aria-label="<?php esc_attr_e( 'Close bag', 'alkalyfe' ); ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 6 6 18M6 6l12 12" />
        </svg>
      </button>
    </div>

    <div class="bag-shipping-bar" id="bag-shipping-bar">
      <p id="bag-shipping-text">Free UK delivery on orders over &pound;25 or any subscription.</p>
      <div class="shipping-track"><span id="bag-shipping-fill"></span></div>
    </div>

    <div class="bag-items" id="bag-items"></div>

    <div class="bag-footer" id="bag-footer">
      <div class="bag-totals">
        <div class="bag-row"><span>Subtotal</span><strong id="bag-subtotal">&pound;0.00</strong></div>
        <div class="bag-row"><span>UK Delivery</span><strong id="bag-delivery">&pound;2.50</strong></div>
        <div class="bag-row bag-row-total"><span>Estimated Total</span><strong id="bag-total">&pound;0.00</strong></div>
      </div>

      <?php if ( $wc_active ) : ?>
        <a href="<?php echo esc_url( $checkout_url ); ?>" class="btn-primary btn-checkout" id="bag-checkout-btn">Proceed to Checkout</a>
      <?php else : ?>
        <button type="button" class="btn-primary btn-checkout" id="bag-checkout-btn">Proceed to Checkout</button>
        <div class="checkout-toast" id="checkout-toast" hidden>
          <strong>Activate WooCommerce for Live Checkout</strong>
          <p>Install and activate WooCommerce to connect this bag directly to Apple Pay, Google Pay, PayPal, and card checkout.</p>
        </div>
      <?php endif; ?>

      <div class="payment-methods" aria-label="Accepted payment methods">
        <span>Apple Pay</span><span>Google Pay</span><span>Shop Pay</span><span>Visa</span><span>Mastercard</span><span>Amex</span><span>Maestro</span><span>PayPal</span>
      </div>
    </div>
  </aside>

<?php wp_footer(); ?>
</body>
</html>
