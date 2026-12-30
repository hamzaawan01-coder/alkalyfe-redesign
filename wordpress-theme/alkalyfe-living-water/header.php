<?php
/**
 * Header Template — AlkaLyfe Living Water
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_landing  = is_front_page();
$nav_class   = $is_landing ? 'site-nav' : 'site-nav is-scrolled is-inner-page';
$bag_count   = ( class_exists( 'WooCommerce' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$home_prefix = $is_landing ? '' : trailingslashit( home_url() );
$logo_url    = get_theme_file_uri( 'assets/images/real-droplet.webp' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <header class="<?php echo esc_attr( $nav_class ); ?>" id="site-nav">
    <div class="nav-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup" aria-label="<?php esc_attr_e( 'AlkaLyfe Home', 'alkalyfe' ); ?>">
        <?php if ( has_custom_logo() ) : ?>
          <?php
          $custom_logo_id = get_theme_mod( 'custom_logo' );
          $custom_logo    = wp_get_attachment_image_src( $custom_logo_id, 'full' );
          if ( $custom_logo ) :
          ?>
            <img src="<?php echo esc_url( $custom_logo[0] ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="brand-logo-img" />
          <?php endif; ?>
        <?php else : ?>
          <img src="<?php echo esc_url( $logo_url ); ?>" alt="AlkaLyfe — the way of life!" class="brand-logo-img" width="80" height="72" />
        <?php endif; ?>
        <span class="brand-text">
          <span class="brand-name"><?php bloginfo( 'name' ); ?></span>
          <span class="brand-sub">the way of life</span>
        </span>
      </a>

      <nav class="nav-links" aria-label="<?php esc_attr_e( 'Primary Navigation', 'alkalyfe' ); ?>">
        <?php
        if ( has_nav_menu( 'primary' ) ) {
          wp_nav_menu(
            array(
              'theme_location' => 'primary',
              'container'      => false,
              'items_wrap'     => '%3$s',
              'depth'          => 1,
            )
          );
        } else {
          ?>
          <a href="<?php echo esc_url( $home_prefix . '#editions' ); ?>">Shop Water</a>
          <a href="<?php echo esc_url( $home_prefix . '#story' ); ?>">Our Story</a>
          <a href="<?php echo esc_url( $home_prefix . '#standards' ); ?>">Pure Standards</a>
          <a href="<?php echo esc_url( $home_prefix . '#voices' ); ?>">Community</a>
          <a href="<?php echo esc_url( $home_prefix . '#faqs' ); ?>">FAQs</a>
          <a href="<?php echo esc_url( $home_prefix . '#delivery' ); ?>">UK Delivery</a>
          <?php
        }
        ?>
      </nav>

      <div class="nav-actions">
        <a href="<?php echo esc_url( $home_prefix . '#ritual' ); ?>" class="btn-nav-subtle">Subscribe &amp; Save</a>
        <button type="button" class="btn-bag" id="open-bag-btn" aria-label="<?php esc_attr_e( 'Open shopping bag', 'alkalyfe' ); ?>">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" />
            <path d="M3 6h18" />
            <path d="M16 10a4 4 0 0 1-8 0" />
          </svg>
          <span>Bag</span>
          <span class="bag-count" id="nav-bag-count"><?php echo esc_html( $bag_count ); ?></span>
        </button>
        <button type="button" class="btn-menu-mobile" id="mobile-menu-btn" aria-label="<?php esc_attr_e( 'Toggle menu', 'alkalyfe' ); ?>" aria-expanded="false">
          <span></span>
          <span></span>
        </button>
      </div>
    </div>

    <div class="mobile-nav-drawer" id="mobile-nav-drawer">
      <a href="<?php echo esc_url( $home_prefix . '#editions' ); ?>" class="mobile-nav-link">Shop Water</a>
      <a href="<?php echo esc_url( $home_prefix . '#story' ); ?>" class="mobile-nav-link">Our Story</a>
      <a href="<?php echo esc_url( $home_prefix . '#standards' ); ?>" class="mobile-nav-link">Pure Standards</a>
      <a href="<?php echo esc_url( $home_prefix . '#voices' ); ?>" class="mobile-nav-link">Community</a>
      <a href="<?php echo esc_url( $home_prefix . '#faqs' ); ?>" class="mobile-nav-link">FAQs</a>
      <a href="<?php echo esc_url( $home_prefix . '#delivery' ); ?>" class="mobile-nav-link">UK Delivery</a>
    </div>
  </header>
