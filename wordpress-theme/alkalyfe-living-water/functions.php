<?php
/**
 * AlkaLyfe Living Water — Theme Setup, Enqueues, Customizer & WooCommerce Integration
 *
 * @package AlkaLyfe
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ALKALYFE_VERSION', '1.0.0' );

/**
 * 1. Theme Supports & Navigation Menus
 */
function alkalyfe_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 140,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Full WooCommerce support
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'alkalyfe' ),
			'footer'  => __( 'Footer Navigation', 'alkalyfe' ),
		)
	);
}
add_action( 'after_setup_theme', 'alkalyfe_setup' );

/**
 * 2. Helper: Get Theme Mod with Clean Default
 */
function alkalyfe_opt( $key, $default = '' ) {
	$val = get_theme_mod( $key, $default );
	return ( '' === $val || null === $val ) ? $default : $val;
}

/**
 * 3. Enqueue Styles & Scripts + Pass Live WooCommerce Config
 */
function alkalyfe_enqueue_assets() {
	wp_enqueue_style(
		'alkalyfe-google-fonts',
		'https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;0,9..144,700;1,9..144,400;1,9..144,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'alkalyfe-main',
		get_theme_file_uri( 'assets/css/alkalyfe.css' ),
		array( 'alkalyfe-google-fonts' ),
		ALKALYFE_VERSION
	);

	wp_enqueue_script(
		'alkalyfe-app',
		get_theme_file_uri( 'assets/js/alkalyfe.js' ),
		array(),
		ALKALYFE_VERSION,
		true
	);

	$wc_active    = class_exists( 'WooCommerce' );
	$id_500ml     = absint( alkalyfe_opt( 'alkalyfe_product_500ml_id', 702 ) );
	$id_250ml     = absint( alkalyfe_opt( 'alkalyfe_product_250ml_id', 686 ) );
	$price_500_ot = 23.99;
	$price_250_ot = 22.99;
	$url_500ml    = $wc_active ? get_permalink( $id_500ml ) : '';
	$url_250ml    = $wc_active ? get_permalink( $id_250ml ) : '';

	if ( $wc_active && function_exists( 'wc_get_product' ) ) {
		$prod_500 = wc_get_product( $id_500ml );
		if ( $prod_500 && '' !== $prod_500->get_price() ) {
			$price_500_ot = (float) $prod_500->get_price();
		}
		$prod_250 = wc_get_product( $id_250ml );
		if ( $prod_250 && '' !== $prod_250->get_price() ) {
			$price_250_ot = (float) $prod_250->get_price();
		}
	}

	wp_localize_script(
		'alkalyfe-app',
		'ALKALYFE_WP',
		array(
			'themeUri'    => trailingslashit( get_template_directory_uri() ),
			'ajaxUrl'     => admin_url( 'admin-ajax.php' ),
			'nonce'       => wp_create_nonce( 'alkalyfe_cart_nonce' ),
			'wcActive'    => $wc_active,
			'cartUrl'     => ( $wc_active && function_exists( 'wc_get_cart_url' ) ) ? wc_get_cart_url() : home_url( '/cart/' ),
			'checkoutUrl' => ( $wc_active && function_exists( 'wc_get_checkout_url' ) ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
			'shopUrl'     => ( $wc_active && function_exists( 'wc_get_page_permalink' ) ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ),
			'products'    => array(
				'500ml' => array(
					'wcId'           => $id_500ml,
					'name'           => 'AlkaLyfe 24 × 500ml Case',
					'subtitle'       => '12 Litres · pH 9.0+ Hydrogen-Rich',
					'image'          => get_theme_file_uri( 'assets/images/real-500ml-tight.webp' ),
					'onetimePrice'   => $price_500_ot,
					'subscribePrice' => (float) alkalyfe_opt( 'alkalyfe_price_500_sub', 21.99 ),
					'permalink'      => $url_500ml ? $url_500ml : home_url( '/shop/' ),
				),
				'250ml' => array(
					'wcId'           => $id_250ml,
					'name'           => 'AlkaLyfe 24 × 250ml Case',
					'subtitle'       => '6 Litres · pH 9.0+ Hydrogen-Rich',
					'image'          => get_theme_file_uri( 'assets/images/real-250ml-tight.webp' ),
					'onetimePrice'   => $price_250_ot,
					'subscribePrice' => (float) alkalyfe_opt( 'alkalyfe_price_250_sub', 20.99 ),
					'permalink'      => $url_250ml ? $url_250ml : home_url( '/shop/' ),
				),
			),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'alkalyfe_enqueue_assets' );

/**
 * 4. WooCommerce AJAX Cart Sync (Adds Real Products to WooCommerce Cart)
 */
function alkalyfe_get_wc_cart_payload() {
	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		return array(
			'count'    => 0,
			'subtotal' => 0,
			'items'    => array(),
		);
	}

	$items = array();
	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
		$product = $cart_item['data'];
		if ( ! $product ) {
			continue;
		}
		$thumb_id  = $product->get_image_id();
		$thumb_url = $thumb_id ? wp_get_attachment_image_url( $thumb_id, 'medium' ) : get_theme_file_uri( 'assets/images/real-500ml-tight.webp' );
		$items[]   = array(
			'key'       => $cart_item_key,
			'name'      => $product->get_name(),
			'image'     => $thumb_url,
			'mode'      => ! empty( $cart_item['alkalyfe_mode'] ) ? $cart_item['alkalyfe_mode'] : 'onetime',
			'freq'      => ! empty( $cart_item['alkalyfe_freq'] ) ? $cart_item['alkalyfe_freq'] : null,
			'unitPrice' => (float) $product->get_price(),
			'qty'       => (int) $cart_item['quantity'],
		);
	}

	return array(
		'count'    => (int) WC()->cart->get_cart_contents_count(),
		'subtotal' => (float) WC()->cart->get_subtotal(),
		'items'    => $items,
	);
}

function alkalyfe_ajax_add_to_cart() {
	check_ajax_referer( 'alkalyfe_cart_nonce', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error( array( 'message' => 'WooCommerce is not active.' ) );
	}

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$quantity   = isset( $_POST['quantity'] ) ? max( 1, absint( $_POST['quantity'] ) ) : 1;
	$mode       = isset( $_POST['mode'] ) ? sanitize_text_field( wp_unslash( $_POST['mode'] ) ) : 'onetime';
	$freq       = isset( $_POST['freq'] ) ? sanitize_text_field( wp_unslash( $_POST['freq'] ) ) : '';

	if ( ! $product_id || ! wc_get_product( $product_id ) ) {
		wp_send_json_error( array( 'message' => 'Product ID not found in WooCommerce. Update Product IDs under Appearance > Customize > AlkaLyfe.' ) );
	}

	$cart_item_data = array(
		'alkalyfe_mode' => $mode,
		'alkalyfe_freq' => $freq,
	);

	$added = WC()->cart->add_to_cart( $product_id, $quantity, 0, array(), $cart_item_data );
	if ( ! $added ) {
		wp_send_json_error( array( 'message' => 'Could not add product to cart.' ) );
	}

	WC()->cart->calculate_totals();
	wp_send_json_success( alkalyfe_get_wc_cart_payload() );
}
add_action( 'wp_ajax_alkalyfe_add_to_cart', 'alkalyfe_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_alkalyfe_add_to_cart', 'alkalyfe_ajax_add_to_cart' );

function alkalyfe_ajax_get_cart() {
	check_ajax_referer( 'alkalyfe_cart_nonce', 'nonce' );
	wp_send_json_success( alkalyfe_get_wc_cart_payload() );
}
add_action( 'wp_ajax_alkalyfe_get_cart', 'alkalyfe_ajax_get_cart' );
add_action( 'wp_ajax_nopriv_alkalyfe_get_cart', 'alkalyfe_ajax_get_cart' );

function alkalyfe_ajax_update_qty() {
	check_ajax_referer( 'alkalyfe_cart_nonce', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) || ! WC()->cart ) {
		wp_send_json_error();
	}

	$cart_key = isset( $_POST['cart_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_key'] ) ) : '';
	$qty      = isset( $_POST['qty'] ) ? max( 0, absint( $_POST['qty'] ) ) : 0;

	if ( $cart_key ) {
		WC()->cart->set_quantity( $cart_key, $qty, true );
	}

	wp_send_json_success( alkalyfe_get_wc_cart_payload() );
}
add_action( 'wp_ajax_alkalyfe_update_qty', 'alkalyfe_ajax_update_qty' );
add_action( 'wp_ajax_nopriv_alkalyfe_update_qty', 'alkalyfe_ajax_update_qty' );

/**
 * Sync navbar bag count across standard WooCommerce pages
 */
function alkalyfe_cart_count_fragment( $fragments ) {
	$count                         = ( class_exists( 'WooCommerce' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
	$fragments['#nav-bag-count']   = '<span class="bag-count" id="nav-bag-count">' . esc_html( $count ) . '</span>';
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'alkalyfe_cart_count_fragment' );

/**
 * 5. WordPress Customizer — Editable Copy, Product IDs & Contact Details
 */
function alkalyfe_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'alkalyfe_landing_section',
		array(
			'title'       => __( 'AlkaLyfe Landing & Store Settings', 'alkalyfe' ),
			'description' => __( 'Edit homepage copy, WooCommerce Product IDs, and UK dispatch contact details.', 'alkalyfe' ),
			'priority'    => 30,
		)
	);

	$fields = array(
		'alkalyfe_hero_left'       => array( 'Hero Headline (Left of Bottle)', 'Living', 'text' ),
		'alkalyfe_hero_right'      => array( 'Hero Headline (Right of Bottle)', 'Hydration', 'text' ),
		'alkalyfe_hero_tagline'    => array( 'Hero Tagline', 'Keep Hydrated. Stay Alkaline. Drink AlkaLyfe.', 'text' ),
		'alkalyfe_product_500ml_id'=> array( 'WooCommerce 24x500ml Product ID', '702', 'number' ),
		'alkalyfe_price_500_sub'   => array( '500ml Subscription Price (£)', '21.99', 'text' ),
		'alkalyfe_product_250ml_id'=> array( 'WooCommerce 24x250ml Product ID', '686', 'number' ),
		'alkalyfe_price_250_sub'   => array( '250ml Subscription Price (£)', '20.99', 'text' ),
		'alkalyfe_story_text'      => array( 'Brand Story Manifesto', 'AlkaLyfe began in Manchester in 2016 from a shared passion for health, athletics, and real hydration. We craft water the way living well demands: naturally sourced, multi-step purified, ionised to pH 9.0+, and enriched with molecular hydrogen — zero additives, pure vitality for everyday performance.', 'textarea' ),
		'alkalyfe_contact_email'   => array( 'Contact Email', 'info@alkalyfe.co.uk', 'email' ),
		'alkalyfe_hq_address'      => array( 'Headquarters Address', 'Fern Hill Business Centre, Todd St, Bury BL9 5BJ', 'text' ),
		'alkalyfe_instagram_url'   => array( 'Instagram Profile URL', 'https://www.instagram.com/alkalyfeuk/', 'url' ),
	);

	foreach ( $fields as $setting_id => $meta ) {
		$wp_customize->add_setting(
			$setting_id,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => ( 'url' === $meta[2] ) ? 'esc_url_raw' : ( ( 'email' === $meta[2] ) ? 'sanitize_email' : 'sanitize_textarea_field' ),
			)
		);

		$wp_customize->add_control(
			$setting_id,
			array(
				'label'   => $meta[0],
				'section' => 'alkalyfe_landing_section',
				'type'    => $meta[2],
			)
		);
	}
}
add_action( 'customize_register', 'alkalyfe_customize_register' );
