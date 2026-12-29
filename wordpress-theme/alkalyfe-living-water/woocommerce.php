<?php
/**
 * WooCommerce Wrapper Template (Shop, Single Product, Cart, Checkout, My Account)
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="wp-inner-main wp-wc-main">
  <div class="container wp-wc-container">
    <?php
    if ( function_exists( 'woocommerce_content' ) ) {
      woocommerce_content();
    }
    ?>
  </div>
</main>
<?php
get_footer();
