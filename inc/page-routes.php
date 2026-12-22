<?php
/**
 * GiftLand Theme Page Routing & Auto-Setup
 *
 * Ensures /shop, /cart, /about, /contact, and /product-details routes always
 * load their templates seamlessly, even if permalinks were not flushed or
 * pages were not manually created yet in WP Admin.
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Automatically flush rewrite rules once to register CPT archives and custom rewrite slugs.
 */
function giftland_auto_flush_rewrite_rules() {
	$flush_version = '1.3.1';
	if ( get_option( 'giftland_rewrite_flushed_version' ) !== $flush_version ) {
		// Ensure custom post types are registered before flushing
		if ( function_exists( 'giftland_register_product_cpt' ) ) {
			giftland_register_product_cpt();
		}
		if ( function_exists( 'giftland_register_collection_cpt' ) ) {
			giftland_register_collection_cpt();
		}
		flush_rewrite_rules( false );
		update_option( 'giftland_rewrite_flushed_version', $flush_version );
	}
}
add_action( 'init', 'giftland_auto_flush_rewrite_rules', 99 );

/**
 * Flush rules on theme switch/activation
 */
function giftland_theme_activation_setup() {
	if ( function_exists( 'giftland_register_product_cpt' ) ) {
		giftland_register_product_cpt();
	}
	if ( function_exists( 'giftland_register_collection_cpt' ) ) {
		giftland_register_collection_cpt();
	}
	flush_rewrite_rules( false );
}
add_action( 'after_switch_theme', 'giftland_theme_activation_setup' );

/**
 * Default theme pages created once on activation / first admin visit.
 *
 * @return array
 */
function giftland_get_default_theme_pages() {
	return array(
		'shop' => array(
			'title'    => 'Shop',
			'template' => 'page-shop.php',
		),
		'cart' => array(
			'title'    => 'Cart',
			'template' => 'page-cart.php',
		),
		'about' => array(
			'title'    => 'About Us',
			'template' => 'page-about.php',
		),
		'contact' => array(
			'title'    => 'Contact Us',
			'template' => 'page-contact.php',
			'content'  => 'We would love to hear from you. Whether you need custom corporate hampers, order assistance, or personal gifting advice, reach out to our gifting team below.',
		),
		'product-details' => array(
			'title'    => 'Product Details',
			'template' => 'page-product-details.php',
		),
		'personalize'     => array(
			'title'    => 'Personalize',
			'template' => 'page-personalize.php',
		),
		'wishlist'        => array(
			'title'    => 'Wishlist',
			'template' => 'page-wishlist.php',
		),
		'order-tracking'  => array(
			'title'    => 'Order Tracking',
			'template' => 'page-order-tracking.php',
		),
		'my-account'      => array(
			'title'    => 'My Account',
			'template' => 'page-my-account.php',
		),
	);
}

/**
 * 2. Create default theme pages only once (never on every init request).
 *    Existing content, including posts named "hello-world", is never deleted.
 */
function giftland_auto_create_theme_pages() {
	if ( get_option( 'giftland_default_pages_version' ) === '1.1' ) {
		return;
	}

	$default_pages = giftland_get_default_theme_pages();
	$page_created  = false;

	foreach ( $default_pages as $slug => $data ) {
		$existing_page = get_page_by_path( $slug );
		if ( ! $existing_page ) {
			$page_id = wp_insert_post(
				array(
					'post_title'     => $data['title'],
					'post_name'      => $slug,
					'post_status'    => 'publish',
					'post_type'      => 'page',
					'comment_status' => 'closed',
					'post_content'   => isset( $data['content'] ) ? $data['content'] : '',
				)
			);

			if ( $page_id && ! is_wp_error( $page_id ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
				$page_created = true;
			}
		} else {
			$current_tpl = get_post_meta( $existing_page->ID, '_wp_page_template', true );
			if ( empty( $current_tpl ) || 'default' === $current_tpl ) {
				update_post_meta( $existing_page->ID, '_wp_page_template', $data['template'] );
			}
		}
	}

	update_option( 'giftland_default_pages_version', '1.1' );

	if ( $page_created ) {
		flush_rewrite_rules( false );
	}
}
add_action( 'after_switch_theme', 'giftland_auto_create_theme_pages', 20 );
add_action( 'admin_init', 'giftland_auto_create_theme_pages', 20 );

/**
 * 3. Bulletproof Fallback: Intercept 404 for theme routes and load correct templates.
 * If WordPress doesn't recognize /shop, /cart, etc. because of stale rewrite rules
 * or missing pages, this catches it and renders the page immediately.
 */
function giftland_fallback_theme_routes() {
	if ( ! is_404() ) {
		return;
	}

	$request_path = isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '';
	$path = trim( (string) parse_url( $request_path, PHP_URL_PATH ), '/' );

	// Strip WordPress subdirectory if installed in a subfolder
	$site_path = trim( (string) parse_url( home_url(), PHP_URL_PATH ), '/' );
	if ( ! empty( $site_path ) && strpos( $path, $site_path ) === 0 ) {
		$path = trim( substr( $path, strlen( $site_path ) ), '/' );
	}

	$segments = array_values(
		array_filter(
			explode( '/', $path ),
			static function ( $segment ) {
				return '' !== $segment;
			}
		)
	);

	// Only exact single-segment theme routes may be recovered. Sub-paths such as
	// /shop/does-not-exist/ must continue to return a real 404.
	if ( 1 !== count( $segments ) ) {
		return;
	}

	$slug = strtolower( $segments[0] );

	$routes = array(
		'shop'            => 'page-shop.php',
		'cart'            => 'page-cart.php',
		'about'           => 'page-about.php',
		'contact'         => 'page-contact.php',
		'product-details' => 'page-product-details.php',
		'personalize'     => 'page-personalize.php',
		'wishlist'        => 'page-wishlist.php',
		'order-tracking'  => 'page-order-tracking.php',
		'my-account'      => 'page-my-account.php',
	);

	if ( isset( $routes[ $slug ] ) ) {
		global $wp_query;
		$wp_query->is_404 = false;
		status_header( 200 );

		$template = locate_template( array( $routes[ $slug ] ) );
		if ( $template ) {
			include $template;
			exit;
		}
	}
}
add_action( 'template_redirect', 'giftland_fallback_theme_routes', 1 );

/**
 * 4. Include Gift Products in search queries
 */
function giftland_filter_search_query( $query ) {
	if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
		$query->set( 'post_type', array( 'giftland_product', 'post' ) );
	}
}
add_action( 'pre_get_posts', 'giftland_filter_search_query' );
