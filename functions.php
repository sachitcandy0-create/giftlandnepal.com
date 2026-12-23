<?php
/**
 * giftland-thm functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package giftland-thm
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.6.7');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function giftland_thm_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on giftland-thm, use a find and replace
	 * to change 'giftland-thm' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('giftland-thm', get_template_directory() . '/languages');

	// Feeds are not used on this catalog site.
	remove_action('wp_head', 'feed_links', 2);
	remove_action('wp_head', 'feed_links_extra', 3);

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'giftland-thm'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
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

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'giftland_thm_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'giftland_thm_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function giftland_thm_content_width()
{
	$GLOBALS['content_width'] = apply_filters('giftland_thm_content_width', 640);
}
add_action('after_setup_theme', 'giftland_thm_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function giftland_thm_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'giftland-thm'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'giftland-thm'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'giftland_thm_widgets_init');

/**
 * Normalized WhatsApp number used for order messages.
 *
 * Accepts a number or a wa.me link from the Customizer and returns it in
 * international format (Nepal numbers automatically get the 977 prefix).
 *
 * @return string
 */
function giftland_get_whatsapp_number()
{
	$raw = get_theme_mod('giftland_whatsapp_url', '');
	if (empty($raw)) {
		return '9779843876498';
	}

	if (preg_match('~wa\.me/([0-9]+)~i', $raw, $matches)) {
		$raw = $matches[1];
	}

	$digits = preg_replace('/[^0-9]/', '', (string) $raw);
	if (empty($digits)) {
		return '9779843876498';
	}

	if (10 === strlen($digits) && 0 === strpos($digits, '98')) {
		$digits = '977' . $digits;
	} elseif (11 === strlen($digits) && 0 === strpos($digits, '0')) {
		$digits = '977' . substr($digits, 1);
	}

	return $digits;
}

/**
 * Build a wa.me link, optionally with a prefilled message.
 *
 * @param string $message Message text.
 * @return string
 */
function giftland_get_whatsapp_url($message = '')
{
	$url = 'https://wa.me/' . giftland_get_whatsapp_number();
	if ('' !== $message) {
		$url .= '?text=' . rawurlencode($message);
	}
	return $url;
}

/**
 * Preconnect to the Google Fonts hosts to reduce render-blocking latency.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Relation type.
 * @return array
 */
function giftland_resource_hints($urls, $relation_type)
{
	if ('preconnect' === $relation_type) {
		$urls[] = array('href' => 'https://fonts.googleapis.com');
		$urls[] = array('href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous');
	}
	return $urls;
}
add_filter('wp_resource_hints', 'giftland_resource_hints', 10, 2);

/**
 * Build a page description for meta tags.
 *
 * @return string
 */
function giftland_meta_description()
{
	$fallback = 'Thoughtful gifts, personalized keepsakes and celebration hampers delivered across Nepal.';
	$description = '';

	if (is_front_page()) {
		$description = get_theme_mod('giftland_hero_subtitle', '') ?: $fallback;
	} elseif (is_page('shop')) {
		$description = get_theme_mod('giftland_shop_hero_subtitle', '') ?: 'Browse curated gift hampers, keepsakes and personalized gifts from GiftLand Nepal.';
	} elseif (is_page('about')) {
		$description = 'Learn about GiftLand, a Nepal-based gifting studio curating meaningful gifts and keepsakes.';
	} elseif (is_page('contact')) {
		$description = 'Contact GiftLand for custom hampers, corporate gifting, order help and personal recommendations.';
	} elseif (is_singular()) {
		$post_id = get_queried_object_id();
		$excerpt = get_post_field('post_excerpt', $post_id);
		if ('' === trim((string) $excerpt)) {
			$excerpt = wp_strip_all_tags(get_post_field('post_content', $post_id));
		}
		$description = wp_trim_words($excerpt, 32, '…');
	}

	$description = wp_strip_all_tags((string) $description);
	return trim(wp_trim_words($description, 40, '…'));
}

/**
 * Output per-page SEO / social meta tags.
 */
function giftland_output_meta_tags()
{
	if (is_admin() || is_feed()) {
		return;
	}

	$title       = wp_get_document_title();
	$description = giftland_meta_description();
	$url         = home_url(add_query_arg(array(), $GLOBALS['wp']->request ?? ''));
	$image       = '';

	if (is_singular() && has_post_thumbnail()) {
		$image = get_the_post_thumbnail_url(get_queried_object_id(), 'large');
	}
	if (!$image) {
		$logo_id = get_theme_mod('custom_logo');
		if ($logo_id) {
			$image = wp_get_attachment_image_url($logo_id, 'full');
		}
	}

	echo "\n<!-- GiftLand SEO -->\n";
	if ($description) {
		echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
	}
	echo '<link rel="canonical" href="' . esc_url($url) . '">' . "\n";
	echo '<meta property="og:type" content="' . (is_singular() ? 'article' : 'website') . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
	if ($description) {
		echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr(giftland_site_brand()) . '">' . "\n";
	if ($image) {
		echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
	if ($description) {
		echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
	}
	if ($image) {
		echo '<meta name="twitter:image" content="' . esc_url($image) . '">' . "\n";
	}
}
add_action('wp_head', 'giftland_output_meta_tags', 1);

/**
 * Provide a real favicon when no WordPress Site Icon has been configured.
 */
function giftland_favicon_fallback()
{
	if (has_site_icon()) {
		return;
	}
	$logo_id = get_theme_mod('custom_logo');
	if ($logo_id) {
		$logo = wp_get_attachment_image_url($logo_id, 'full');
		if ($logo) {
			echo '<link rel="icon" href="' . esc_url($logo) . '">' . "\n";
			echo '<link rel="apple-touch-icon" href="' . esc_url($logo) . '">' . "\n";
			return;
		}
	}
	echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/assets/img/favicon.svg') . '" type="image/svg+xml">' . "\n";
}
add_action('wp_head', 'giftland_favicon_fallback', 2);

/**
 * Disable public RSS feeds (catalog site).
 */
function giftland_disable_feeds()
{
	if (is_feed()) {
		wp_safe_redirect(home_url('/'), 301);
		exit;
	}
}
add_action('template_redirect', 'giftland_disable_feeds', 1);


/**
 * Enqueue scripts and styles.
 */
function giftland_thm_scripts()
{
	// Google Fonts: Plus Jakarta Sans & Playfair Display
	wp_enqueue_style(
		'giftland-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap',
		array(),
		null
	);

	// Bootstrap 5.3 CSS
	wp_enqueue_style(
		'bootstrap',
		get_template_directory_uri() . '/assets/css/bootstrap.min.css',
		array(),
		'5.3.3'
	);

	// Bootstrap Icons CSS
	wp_enqueue_style(
		'bootstrap-icons',
		get_template_directory_uri() . '/assets/css/bootstrap-icons.min.css',
		array(),
		'1.11.3'
	);

	// GiftLand Custom Theme Styles
	wp_enqueue_style(
		'giftland-custom-style',
		get_template_directory_uri() . '/assets/css/style.css',
		array('bootstrap', 'bootstrap-icons'),
		_S_VERSION
	);

	// WordPress Theme Main Stylesheet
	wp_enqueue_style(
		'giftland-thm-style',
		get_stylesheet_uri(),
		array('giftland-custom-style'),
		_S_VERSION
	);
	wp_style_add_data('giftland-thm-style', 'rtl', 'replace');

	// Bootstrap 5.3 Bundle JS
	wp_enqueue_script(
		'bootstrap-bundle',
		get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js',
		array(),
		'5.3.3',
		true
	);

	// GiftLand Main JS (interactive features, cart, modals, countdown)
	wp_enqueue_script(
		'giftland-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array('bootstrap-bundle'),
		_S_VERSION,
		true
	);

	wp_localize_script(
		'giftland-main',
		'giftland_vars',
		array(
			'ajax_url' => admin_url('admin-ajax.php'),
			'order_nonce' => wp_create_nonce('giftland_order_nonce'),
			'contact_nonce' => wp_create_nonce('giftland_contact_nonce'),
			'review_nonce' => wp_create_nonce('giftland_review_nonce'),
			'coupon_nonce' => wp_create_nonce('giftland_coupon_nonce'),
			'newsletter_nonce' => wp_create_nonce('giftland_newsletter_nonce'),
			'track_nonce' => wp_create_nonce('giftland_track_nonce'),
			'whatsapp_number' => giftland_get_whatsapp_number(),
			'home_url' => home_url('/'),
			'deal_target_date' => get_theme_mod('giftland_deal_target_date', ''),
			'shipping_label' => giftland_get_shipping_label(),
		)
	);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'giftland_thm_scripts');

/**
 * Security, rate limiting and shared helpers.
 */
require get_template_directory() . '/inc/security.php';

/**
 * Custom Post Types & Taxonomies.
 */
require get_template_directory() . '/inc/cpt/product.php';
require get_template_directory() . '/inc/cpt/shop.php';
require get_template_directory() . '/inc/cpt/personalize.php';
require get_template_directory() . '/inc/cpt/cart.php';
require get_template_directory() . '/inc/cpt/contact.php';
require get_template_directory() . '/inc/cpt/reviews.php';
require get_template_directory() . '/inc/page-routes.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

