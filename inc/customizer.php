<?php
/**
 * GiftLand Theme Customizer
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add custom panels, sections, and settings to the WordPress Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function giftland_thm_customize_register( $wp_customize ) {
	$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
	$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
	$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

	// =========================================================================
	// 1. Header & Top Bar Section (Top-Level Menu)
	// =========================================================================
	$wp_customize->add_section(
		'giftland_header_section',
		array(
			'title'       => __( 'Header & Top Bar Options', 'giftland-thm' ),
			'description' => __( 'Configure the announcement bar, contact info, brand title, and call-to-action button.', 'giftland-thm' ),
			'priority'    => 25,
		)
	);

	// Top Bar Toggle
	$wp_customize->add_setting(
		'giftland_topbar_enable',
		array(
			'default'           => true,
			'sanitize_callback' => 'giftland_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'giftland_topbar_enable',
		array(
			'label'       => __( 'Enable Top Notification Bar', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'checkbox',
		)
	);

	// Top Bar Announcement
	$wp_customize->add_setting(
		'giftland_topbar_announcement',
		array(
			'default'           => 'Special: <strong>Free Gift Wrapping</strong> &amp; Greeting Card on all orders!',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'giftland_topbar_announcement',
		array(
			'label'       => __( 'Top Bar Announcement Text (HTML allowed)', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'textarea',
		)
	);

	// Top Bar Phone
	$wp_customize->add_setting(
		'giftland_header_phone',
		array(
			'default'           => '+977 9843 876 498',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_header_phone',
		array(
			'label'       => __( 'Phone Number Display', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Top Bar Phone Link
	$wp_customize->add_setting(
		'giftland_header_phone_url',
		array(
			'default'           => 'tel:+9779843876498',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'giftland_header_phone_url',
		array(
			'label'       => __( 'Phone Link URL (e.g. tel:+9779843876498). Leave empty to build from the phone number.', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Track Order Link
	$wp_customize->add_setting(
		'giftland_header_track_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'giftland_header_track_url',
		array(
			'label'       => __( 'Track Order Page URL', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Brand Logo Text Prefix
	$wp_customize->add_setting(
		'giftland_brand_prefix',
		array(
			'default'           => 'Gift',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_brand_prefix',
		array(
			'label'       => __( 'Brand Logo Title (Prefix)', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Brand Logo Text Suffix
	$wp_customize->add_setting(
		'giftland_brand_suffix',
		array(
			'default'           => 'Land',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_brand_suffix',
		array(
			'label'       => __( 'Brand Logo Accent (Suffix)', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Search Input Placeholder
	$wp_customize->add_setting(
		'giftland_search_placeholder',
		array(
			'default'           => 'Search gifts, flowers, hampers...',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_search_placeholder',
		array(
			'label'       => __( 'Search Bar Placeholder', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Header CTA Text
	$wp_customize->add_setting(
		'giftland_cta_text',
		array(
			'default'           => 'Shop Now',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_cta_text',
		array(
			'label'       => __( 'Header CTA Button Text', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// Header CTA Link
	$wp_customize->add_setting(
		'giftland_cta_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'giftland_cta_url',
		array(
			'label'       => __( 'Header CTA Button URL', 'giftland-thm' ),
			'section'     => 'giftland_header_section',
			'type'        => 'text',
		)
	);

	// =========================================================================
	// 2. Homepage Hero Banner & Delivery Notice (Top-Level Menu)
	// =========================================================================
	$wp_customize->add_section(
		'giftland_hero_section',
		array(
			'title'       => __( 'Homepage Hero Banner & Notice', 'giftland-thm' ),
			'description' => __( 'Customize the panoramic festive banner slider and delivery notice strip (Giftmandu style).', 'giftland-thm' ),
			'priority'    => 25.5,
		)
	);

	// Hero Toggle
	$wp_customize->add_setting(
		'giftland_hero_enable',
		array(
			'default'           => true,
			'sanitize_callback' => 'giftland_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_enable',
		array(
			'label'       => __( 'Show Hero Carousel Banner', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'checkbox',
		)
	);

	// Hero Tagline / Subtitle
	$wp_customize->add_setting(
		'giftland_hero_badge',
		array(
			'default'           => 'Exclusive Offer Going',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_badge',
		array(
			'label'       => __( 'Hero Tagline / Subtitle', 'giftland-thm' ),
			'description' => __( 'Appears above the main headline (e.g. Exclusive Offer Going)', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'text',
		)
	);

	// Hero Title First Line
	$wp_customize->add_setting(
		'giftland_hero_title',
		array(
			'default'           => 'A Little Something',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_title',
		array(
			'label'       => __( 'Hero Headline (Line 1)', 'giftland-thm' ),
			'description' => __( 'First line of the big bold title', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'text',
		)
	);

	// Hero Title Second Line / Highlight
	$wp_customize->add_setting(
		'giftland_hero_highlight',
		array(
			'default'           => "They'll Remember.",
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_highlight',
		array(
			'label'       => __( 'Hero Headline (Line 2)', 'giftland-thm' ),
			'description' => __( 'Second line of the headline', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'text',
		)
	);

	// Hero CTA Button Text
	$wp_customize->add_setting(
		'giftland_hero_btn1_text',
		array(
			'default'           => 'Shop Collection',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_btn1_text',
		array(
			'label'       => __( 'Hero Button Text', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'text',
		)
	);

	// Hero CTA Button Destination URL
	$wp_customize->add_setting(
		'giftland_hero_btn1_url',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_btn1_url',
		array(
			'label'       => __( 'Hero Button Link URL (leave empty for default /shop)', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'text',
		)
	);

	// Hero Slideshow Height (px)
	$wp_customize->add_setting(
		'giftland_hero_image_height',
		array(
			'default'           => 560,
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_image_height',
		array(
			'label'       => __( 'Hero Slideshow Height (px)', 'giftland-thm' ),
			'description' => __( 'Height in pixels for the full-width hero slideshow. Default: 560px.', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 320,
				'max'  => 800,
				'step' => 10,
			),
		)
	);

	// Hero Image Fit Mode
	$wp_customize->add_setting(
		'giftland_hero_image_fit',
		array(
			'default'           => 'cover',
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'giftland_hero_image_fit',
		array(
			'label'       => __( 'Image Sizing & Fit', 'giftland-thm' ),
			'description' => __( 'Choose how images fit into the full-width slideshow. "Cover - Edge to edge" fills the banner beautifully across all screens.', 'giftland-thm' ),
			'section'     => 'giftland_hero_section',
			'type'        => 'select',
			'choices'     => array(
				'cover'   => __( 'Fill frame (Cover - Edge to edge)', 'giftland-thm' ),
				'contain' => __( 'Fit entire image (Contain - No cropping)', 'giftland-thm' ),
			),
		)
	);

	// Hero Slideshow Image 1 (Pink Ribbon Box)
	$wp_customize->add_setting(
		'giftland_hero_image',
		array(
			'default'           => get_template_directory_uri() . '/assets/images/dashain-banner.jpg',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'giftland_hero_image',
			array(
				'label'       => __( 'Hero Slide 1 - Image', 'giftland-thm' ),
				'description' => __( 'Main signature gift box image.', 'giftland-thm' ),
				'section'     => 'giftland_hero_section',
			)
		)
	);

	// Hero Slideshow Image 2
	$wp_customize->add_setting(
		'giftland_hero_image_2',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'giftland_hero_image_2',
			array(
				'label'       => __( 'Hero Slide 2 - Image', 'giftland-thm' ),
				'description' => __( 'Celebration & gourmet hamper image.', 'giftland-thm' ),
				'section'     => 'giftland_hero_section',
			)
		)
	);

	// Hero Slideshow Image 3
	$wp_customize->add_setting(
		'giftland_hero_image_3',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'giftland_hero_image_3',
			array(
				'label'       => __( 'Hero Slide 3 - Image', 'giftland-thm' ),
				'description' => __( 'Spa & aromatherapy gift box image.', 'giftland-thm' ),
				'section'     => 'giftland_hero_section',
			)
		)
	);

	// Hero Slideshow Image 4
	$wp_customize->add_setting(
		'giftland_hero_image_4',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'giftland_hero_image_4',
			array(
				'label'       => __( 'Hero Slide 4 - Image', 'giftland-thm' ),
				'description' => __( 'Personalized keepsakes image.', 'giftland-thm' ),
				'section'     => 'giftland_hero_section',
			)
		)
	);

	// Hero Slideshow Image 5
	$wp_customize->add_setting(
		'giftland_hero_image_5',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'giftland_hero_image_5',
			array(
				'label'       => __( 'Hero Slide 5 - Image', 'giftland-thm' ),
				'description' => __( 'Festive special surprise gift box image.', 'giftland-thm' ),
				'section'     => 'giftland_hero_section',
			)
		)
	);

	// Delivery Notice Toggle
	$wp_customize->add_setting(
		'giftland_delivery_notice_enable',
		array(
			'default'           => false,
			'sanitize_callback' => 'giftland_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'giftland_delivery_notice_enable',
		array(
			'label'   => __( 'Show Delivery Notice Ticker Bar', 'giftland-thm' ),
			'section' => 'giftland_hero_section',
			'type'    => 'checkbox',
		)
	);

	// Delivery Notice KTM
	$wp_customize->add_setting(
		'giftland_delivery_notice_ktm',
		array(
			'default'           => 'Same Day Express Delivery (Order by 6 PM)',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_delivery_notice_ktm',
		array(
			'label'   => __( 'Inside Kathmandu Notice', 'giftland-thm' ),
			'section' => 'giftland_hero_section',
			'type'    => 'text',
		)
	);

	// Delivery Notice All Nepal
	$wp_customize->add_setting(
		'giftland_delivery_notice_nepal',
		array(
			'default'           => 'Fast Doorstep Delivery across 70+ Cities',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_delivery_notice_nepal',
		array(
			'label'   => __( 'Outside KTM / All Nepal Notice', 'giftland-thm' ),
			'section' => 'giftland_hero_section',
			'type'    => 'text',
		)
	);

	// =========================================================================
	// 3. Value Perks Section
	// =========================================================================
	$wp_customize->add_section(
		'giftland_perks_section',
		array(
			'title'       => __( 'Homepage: Value Perks (Features)', 'giftland-thm' ),
			'description' => __( 'Customize the 4 highlight feature boxes below the hero slider.', 'giftland-thm' ),
			'priority'    => 25.6,
		)
	);

	$wp_customize->add_setting( 'giftland_perks_enable', array( 'default' => true, 'sanitize_callback' => 'giftland_sanitize_checkbox' ) );
	$wp_customize->add_control( 'giftland_perks_enable', array( 'label' => __( 'Show Value Perks Section', 'giftland-thm' ), 'section' => 'giftland_perks_section', 'type' => 'checkbox' ) );

	$default_perks = array(
		1 => array( 'icon' => 'bi-truck', 'title' => 'Free Delivery', 'desc' => 'Free delivery across Nepal on all orders' ),
		2 => array( 'icon' => 'bi-gift', 'title' => 'Free Gift Packaging', 'desc' => 'Signature ribbon boxes & wax seal' ),
		3 => array( 'icon' => 'bi-shield-check', 'title' => 'Secure Checkout', 'desc' => 'Personal order confirmation on WhatsApp' ),
		4 => array( 'icon' => 'bi-headset', 'title' => 'Gifting Concierge', 'desc' => 'Expert advice for custom corporate gifts' ),
	);

	foreach ( $default_perks as $p_num => $p_data ) {
		// Perk Icon
		$wp_customize->add_setting( "giftland_perk{$p_num}_icon", array( 'default' => $p_data['icon'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "giftland_perk{$p_num}_icon", array( 'label' => sprintf( __( 'Perk %d - Bootstrap Icon Class', 'giftland-thm' ), $p_num ), 'description' => __( 'e.g. bi-truck, bi-gift, bi-shield-check, bi-headset', 'giftland-thm' ), 'section' => 'giftland_perks_section', 'type' => 'text' ) );

		// Perk Title
		$wp_customize->add_setting( "giftland_perk{$p_num}_title", array( 'default' => $p_data['title'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "giftland_perk{$p_num}_title", array( 'label' => sprintf( __( 'Perk %d - Title', 'giftland-thm' ), $p_num ), 'section' => 'giftland_perks_section', 'type' => 'text' ) );

		// Perk Desc
		$wp_customize->add_setting( "giftland_perk{$p_num}_desc", array( 'default' => $p_data['desc'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "giftland_perk{$p_num}_desc", array( 'label' => sprintf( __( 'Perk %d - Description', 'giftland-thm' ), $p_num ), 'section' => 'giftland_perks_section', 'type' => 'text' ) );
	}

	// =========================================================================
	// 4. Shop by Category Section
	// =========================================================================
	$wp_customize->add_section(
		'giftland_categories_section',
		array(
			'title'       => __( 'Homepage: Shop by Category', 'giftland-thm' ),
			'description' => __( 'Customize headings for the round category cards section.', 'giftland-thm' ),
			'priority'    => 25.7,
		)
	);

	$wp_customize->add_setting( 'giftland_categories_enable', array( 'default' => true, 'sanitize_callback' => 'giftland_sanitize_checkbox' ) );
	$wp_customize->add_control( 'giftland_categories_enable', array( 'label' => __( 'Show Categories Section', 'giftland-thm' ), 'section' => 'giftland_categories_section', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'giftland_categories_badge', array( 'default' => 'Browse Collections', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_categories_badge', array( 'label' => __( 'Category Badge / Subtitle', 'giftland-thm' ), 'section' => 'giftland_categories_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_categories_title', array( 'default' => 'Shop by Category', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_categories_title', array( 'label' => __( 'Category Section Main Title', 'giftland-thm' ), 'section' => 'giftland_categories_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_categories_link_text', array( 'default' => 'View All Collections', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_categories_link_text', array( 'label' => __( 'View All Link Text', 'giftland-thm' ), 'section' => 'giftland_categories_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_categories_link_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'giftland_categories_link_url', array( 'label' => __( 'View All Link URL (leave empty for default /shop)', 'giftland-thm' ), 'section' => 'giftland_categories_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_categories_count', array( 'default' => 6, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'giftland_categories_count', array( 'label' => __( 'Number of Categories to Display', 'giftland-thm' ), 'section' => 'giftland_categories_section', 'type' => 'number', 'input_attrs' => array( 'min' => 2, 'max' => 18, 'step' => 1 ) ) );

	// =========================================================================
	// 5. Trending Gift Boxes / Products Section
	// =========================================================================
	$wp_customize->add_section(
		'giftland_products_section',
		array(
			'title'       => __( 'Homepage: Trending Products Grid', 'giftland-thm' ),
			'description' => __( 'Customize headings and product count for the main trending gifts grid.', 'giftland-thm' ),
			'priority'    => 25.8,
		)
	);

	$wp_customize->add_setting( 'giftland_products_enable', array( 'default' => true, 'sanitize_callback' => 'giftland_sanitize_checkbox' ) );
	$wp_customize->add_control( 'giftland_products_enable', array( 'label' => __( 'Show Trending Products Section', 'giftland-thm' ), 'section' => 'giftland_products_section', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'giftland_products_badge', array( 'default' => 'Curated For You', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_products_badge', array( 'label' => __( 'Products Badge / Subtitle', 'giftland-thm' ), 'section' => 'giftland_products_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_products_title', array( 'default' => 'Trending Gift Boxes', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_products_title', array( 'label' => __( 'Products Section Title', 'giftland-thm' ), 'section' => 'giftland_products_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_products_count', array( 'default' => 8, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'giftland_products_count', array( 'label' => __( 'Number of Products to Display', 'giftland-thm' ), 'section' => 'giftland_products_section', 'type' => 'number', 'input_attrs' => array( 'min' => 4, 'max' => 24, 'step' => 4 ) ) );

	// =========================================================================
	// 6. Deal of the Day Banner Section
	// =========================================================================
	$wp_customize->add_section(
		'giftland_deal_section',
		array(
			'title'       => __( 'Homepage: Deal of the Day Banner', 'giftland-thm' ),
			'description' => __( 'Customize the countdown flash offer banner.', 'giftland-thm' ),
			'priority'    => 25.9,
		)
	);

	$wp_customize->add_setting( 'giftland_deal_enable', array( 'default' => true, 'sanitize_callback' => 'giftland_sanitize_checkbox' ) );
	$wp_customize->add_control( 'giftland_deal_enable', array( 'label' => __( 'Show Deal of the Day Banner', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'giftland_deal_badge', array( 'default' => 'Free Delivery Across Nepal', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_deal_badge', array( 'label' => __( 'Deal Badge Tag', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_title', array( 'default' => 'Gifts Worth Remembering, Delivered Free', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_deal_title', array( 'label' => __( 'Deal Headline Title', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_desc', array( 'default' => 'Handpicked hampers, personalized keepsakes and celebration boxes — prepared with care and delivered to your door anywhere in Nepal.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'giftland_deal_desc', array( 'label' => __( 'Deal Description Text', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'giftland_deal_price', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_deal_price', array( 'label' => __( 'Deal Sale Price', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_old_price', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_deal_old_price', array( 'label' => __( 'Deal Original Price', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_btn_text', array( 'default' => 'Shop Gifts', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_deal_btn_text', array( 'label' => __( 'Deal Button Text', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_btn_url', array( 'default' => '/shop', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'giftland_deal_btn_url', array( 'label' => __( 'Deal Button Link URL', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_target_date', array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_deal_target_date', array( 'label' => __( 'Countdown Target Date (e.g. 2026-12-31 23:59:59)', 'giftland-thm' ), 'description' => __( 'Leave empty to hide the countdown. When set and passed, the deal section hides automatically.', 'giftland-thm' ), 'section' => 'giftland_deal_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_deal_image', array( 'default' => get_template_directory_uri() . '/assets/images/dashain-banner.jpg', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'giftland_deal_image', array( 'label' => __( 'Deal Product Image', 'giftland-thm' ), 'section' => 'giftland_deal_section' ) ) );

	// =========================================================================
	// 7. Customer Testimonials Section
	// =========================================================================
	$wp_customize->add_section(
		'giftland_testimonials_section',
		array(
			'title'       => __( 'Homepage: Customer Reviews', 'giftland-thm' ),
			'description' => __( 'Customize the 3 review cards in the "Loved by Senders & Receivers" section.', 'giftland-thm' ),
			'priority'    => 25.95,
		)
	);

	$wp_customize->add_setting( 'giftland_testimonials_enable', array( 'default' => true, 'sanitize_callback' => 'giftland_sanitize_checkbox' ) );
	$wp_customize->add_control( 'giftland_testimonials_enable', array( 'label' => __( 'Show Testimonials Section', 'giftland-thm' ), 'section' => 'giftland_testimonials_section', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'giftland_testimonials_badge', array( 'default' => 'Real Customer Reviews', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_testimonials_badge', array( 'label' => __( 'Reviews Badge Tag', 'giftland-thm' ), 'section' => 'giftland_testimonials_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_testimonials_title', array( 'default' => 'Loved by Senders & Receivers', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_testimonials_title', array( 'label' => __( 'Reviews Section Title', 'giftland-thm' ), 'section' => 'giftland_testimonials_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_testimonials_desc', array( 'default' => 'Over 50,000 gifts delivered safely to celebrate birthdays, milestones, and heartfelt moments.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'giftland_testimonials_desc', array( 'label' => __( 'Reviews Section Subtitle', 'giftland-thm' ), 'section' => 'giftland_testimonials_section', 'type' => 'textarea' ) );

	$default_testimonials = array(
		1 => array( 'name' => 'Sita Sharma', 'role' => 'Verified Buyer • Kathmandu', 'text' => 'Ordered a curated gift hamper for my sister’s birthday. The wrapping was beautiful and the handwritten note made her day!', 'avatar' => '', 'rating' => 5 ),
		2 => array( 'name' => 'Ramesh Adhikari', 'role' => 'Corporate Gifting • Lalitpur', 'text' => 'We ordered personalized gifts for our team. The GiftLand team confirmed everything on WhatsApp and delivered on schedule.', 'avatar' => '', 'rating' => 5 ),
		3 => array( 'name' => 'Anisha Gurung', 'role' => 'Verified Buyer • Pokhara', 'text' => 'The personalized keepsake arrived safely packed and looked even better in person. Highly recommended!', 'avatar' => '', 'rating' => 5 ),
	);

	foreach ( $default_testimonials as $t_num => $t_data ) {
		$wp_customize->add_setting( "giftland_testi{$t_num}_text", array( 'default' => $t_data['text'], 'sanitize_callback' => 'sanitize_textarea_field' ) );
		$wp_customize->add_control( "giftland_testi{$t_num}_text", array( 'label' => sprintf( __( 'Review %d - Quote Text', 'giftland-thm' ), $t_num ), 'section' => 'giftland_testimonials_section', 'type' => 'textarea' ) );

		$wp_customize->add_setting( "giftland_testi{$t_num}_name", array( 'default' => $t_data['name'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "giftland_testi{$t_num}_name", array( 'label' => sprintf( __( 'Review %d - Customer Name', 'giftland-thm' ), $t_num ), 'section' => 'giftland_testimonials_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "giftland_testi{$t_num}_role", array( 'default' => $t_data['role'], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( "giftland_testi{$t_num}_role", array( 'label' => sprintf( __( 'Review %d - Location / Sub-label', 'giftland-thm' ), $t_num ), 'section' => 'giftland_testimonials_section', 'type' => 'text' ) );

		$wp_customize->add_setting( "giftland_testi{$t_num}_rating", array( 'default' => 5, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control( "giftland_testi{$t_num}_rating", array( 'label' => sprintf( __( 'Review %d - Star Rating (1 to 5)', 'giftland-thm' ), $t_num ), 'section' => 'giftland_testimonials_section', 'type' => 'number', 'input_attrs' => array( 'min' => 1, 'max' => 5, 'step' => 1 ) ) );

		$wp_customize->add_setting( "giftland_testi{$t_num}_avatar", array( 'default' => $t_data['avatar'], 'sanitize_callback' => 'esc_url_raw' ) );
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "giftland_testi{$t_num}_avatar", array( 'label' => sprintf( __( 'Review %d - Avatar Photo', 'giftland-thm' ), $t_num ), 'section' => 'giftland_testimonials_section' ) ) );
	}

	// =========================================================================
	// 8. Newsletter Section
	// =========================================================================
	$wp_customize->add_section(
		'giftland_newsletter_section',
		array(
			'title'       => __( 'Homepage: Newsletter Banner', 'giftland-thm' ),
			'description' => __( 'Customize the "Get 20% Off Your First Gift" newsletter banner.', 'giftland-thm' ),
			'priority'    => 25.98,
		)
	);

	$wp_customize->add_setting( 'giftland_newsletter_enable', array( 'default' => true, 'sanitize_callback' => 'giftland_sanitize_checkbox' ) );
	$wp_customize->add_control( 'giftland_newsletter_enable', array( 'label' => __( 'Show Newsletter Banner', 'giftland-thm' ), 'section' => 'giftland_newsletter_section', 'type' => 'checkbox' ) );

	$wp_customize->add_setting( 'giftland_newsletter_badge', array( 'default' => 'Special Subscriber Perk', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_newsletter_badge', array( 'label' => __( 'Newsletter Badge Tag', 'giftland-thm' ), 'section' => 'giftland_newsletter_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_newsletter_title', array( 'default' => 'Get 20% Off Your First Gift', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_newsletter_title', array( 'label' => __( 'Newsletter Headline', 'giftland-thm' ), 'section' => 'giftland_newsletter_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_newsletter_desc', array( 'default' => 'Join the GiftLand VIP club to receive exclusive holiday gift guides, early access to limited hampers, and special seasonal discounts.', 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'giftland_newsletter_desc', array( 'label' => __( 'Newsletter Description', 'giftland-thm' ), 'section' => 'giftland_newsletter_section', 'type' => 'textarea' ) );

	$wp_customize->add_setting( 'giftland_newsletter_btn_text', array( 'default' => 'Get My 20% Off', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_newsletter_btn_text', array( 'label' => __( 'Newsletter Button Text', 'giftland-thm' ), 'section' => 'giftland_newsletter_section', 'type' => 'text' ) );

	$wp_customize->add_setting( 'giftland_newsletter_note', array( 'default' => 'We respect your privacy. Unsubscribe at any time.', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'giftland_newsletter_note', array( 'label' => __( 'Privacy Footnote', 'giftland-thm' ), 'section' => 'giftland_newsletter_section', 'type' => 'text' ) );

	// =========================================================================
	// 9. Footer & Social Options (Top-Level Menu)
	// =========================================================================
	$wp_customize->add_section(
		'giftland_footer_section',
		array(
			'title'       => __( 'Footer & Social Options', 'giftland-thm' ),
			'description' => __( 'Customize footer branding, about bio, social media profiles, and contact address.', 'giftland-thm' ),
			'priority'    => 26,
		)
	);

	// Footer Logo (Light / Inverted version for dark background)
	$wp_customize->add_setting(
		'giftland_footer_logo',
		array(
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'giftland_footer_logo',
			array(
				'label'       => __( 'Footer Logo (Light / White Version)', 'giftland-thm' ),
				'description' => __( 'Upload a separate light or white logo for the dark footer background. If empty, falls back to the main site logo.', 'giftland-thm' ),
				'section'     => 'giftland_footer_section',
			)
		)
	);

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'giftland_footer_logo',
			array(
				'selector'        => '.footer-gl .site-logo',
				'render_callback' => function() {
					$footer_logo = get_theme_mod( 'giftland_footer_logo' );
					if ( ! empty( $footer_logo ) ) {
						echo '<a href="' . esc_url( home_url( '/' ) ) . '" class="custom-logo-link" rel="home"><img src="' . esc_url( $footer_logo ) . '" class="custom-logo footer-logo" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '"></a>';
					} elseif ( function_exists( 'the_custom_logo' ) && has_custom_logo() ) {
						the_custom_logo();
					}
				},
			)
		);
	}

	// Footer Bio
	$wp_customize->add_setting(
		'giftland_footer_bio',
		array(
			'default'           => 'Curating meaningful gift hampers, personalized keepsakes, and celebratory surprises for life’s most cherished moments.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_bio',
		array(
			'label'       => __( 'Footer About Bio Text', 'giftland-thm' ),
			'section'     => 'giftland_footer_section',
			'type'        => 'textarea',
		)
	);

	// Social Links
	$socials = array(
		'giftland_facebook_url'  => __( 'Facebook URL', 'giftland-thm' ),
		'giftland_instagram_url' => __( 'Instagram URL', 'giftland-thm' ),
		'giftland_whatsapp_url'  => __( 'WhatsApp Link or Number', 'giftland-thm' ),
		'giftland_pinterest_url' => __( 'Pinterest URL', 'giftland-thm' ),
		'giftland_tiktok_url'    => __( 'TikTok URL', 'giftland-thm' ),
	);
	foreach ( $socials as $s_id => $s_label ) {
		$sanitize = ( $s_id === 'giftland_whatsapp_url' ) ? 'sanitize_text_field' : 'esc_url_raw';
		$wp_customize->add_setting(
			$s_id,
			array(
				'default'           => '',
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control(
			$s_id,
			array(
				'label'       => $s_label,
				'description' => ( $s_id === 'giftland_whatsapp_url' ) ? __( 'e.g. +9779800000000 or https://wa.me/9779800000000', 'giftland-thm' ) : '',
				'section'     => 'giftland_footer_section',
				'type'        => ( $s_id === 'giftland_whatsapp_url' ) ? 'text' : 'url',
			)
		);
	}

	// Column Titles
	$wp_customize->add_setting(
		'giftland_footer_col2_title',
		array(
			'default'           => 'Quick Shop',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_col2_title',
		array(
			'label'   => __( 'Column 2 Title', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_footer_col3_title',
		array(
			'default'           => 'Customer Care',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_col3_title',
		array(
			'label'   => __( 'Column 3 Title', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_footer_col4_title',
		array(
			'default'           => 'Get In Touch',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_col4_title',
		array(
			'label'   => __( 'Column 4 Title', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'text',
		)
	);

	// Address
	$wp_customize->add_setting(
		'giftland_footer_address',
		array(
			'default'           => 'Hetauda-4, Parijat Path, Makwanpur, Nepal',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_address',
		array(
			'label'   => __( 'Showroom / Physical Address', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'text',
		)
	);

	// Email
	$wp_customize->add_setting(
		'giftland_footer_email',
		array(
			'default'           => 'hello@giftland.com.np',
			'sanitize_callback' => 'sanitize_email',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_email',
		array(
			'label'   => __( 'Concierge Contact Email', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'email',
		)
	);

	// Working Hours
	$wp_customize->add_setting(
		'giftland_footer_hours',
		array(
			'default'           => 'Everyday · 9:00 AM – 7:00 PM NPT',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_hours',
		array(
			'label'   => __( 'Store / Concierge Hours', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'text',
		)
	);

	// Online Badge Text
	$wp_customize->add_setting(
		'giftland_footer_badge_text',
		array(
			'default'           => 'Gifting Concierge Available',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_badge_text',
		array(
			'label'   => __( 'Status Badge Text', 'giftland-thm' ),
			'section' => 'giftland_footer_section',
			'type'    => 'text',
		)
	);

	// Copyright Text
	$wp_customize->add_setting(
		'giftland_footer_copyright',
		array(
			'default'           => '&copy; {year} GiftLand Boutique. All rights reserved.',
			'sanitize_callback' => 'wp_kses_post',
		)
	);
	$wp_customize->add_control(
		'giftland_footer_copyright',
		array(
			'label'       => __( 'Copyright Text ({year} will be replaced with current year)', 'giftland-thm' ),
			'section'     => 'giftland_footer_section',
			'type'        => 'textarea',
		)
	);

	// =========================================================================
	// 10. Shop Page Options
	// =========================================================================
	$wp_customize->add_section(
		'giftland_shop_section',
		array(
			'title'       => __( 'Shop Page Options', 'giftland-thm' ),
			'description' => __( 'Configure the banner badge, headline, and description for the main Shop page.', 'giftland-thm' ),
			'priority'    => 27,
		)
	);

	$wp_customize->add_setting(
		'giftland_shop_hero_badge',
		array(
			'default'           => 'Handcrafted & Ready to Ship',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_shop_hero_badge',
		array(
			'label'   => __( 'Shop Banner Badge', 'giftland-thm' ),
			'section' => 'giftland_shop_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_shop_hero_title',
		array(
			'default'           => 'Curated Gift Catalog',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_shop_hero_title',
		array(
			'label'   => __( 'Shop Banner Title', 'giftland-thm' ),
			'section' => 'giftland_shop_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_shop_hero_subtitle',
		array(
			'default'           => 'Explore thoughtfully crafted hampers, personalized keepsakes, and timeless treasures for every special celebration.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'giftland_shop_hero_subtitle',
		array(
			'label'   => __( 'Shop Banner Subtitle', 'giftland-thm' ),
			'section' => 'giftland_shop_section',
			'type'    => 'textarea',
		)
	);

	// =========================================================================
	// 11. Personalize Page Options
	// =========================================================================
	$wp_customize->add_section(
		'giftland_personalize_section',
		array(
			'title'       => __( 'Personalize Page Options', 'giftland-thm' ),
			'description' => __( 'Configure the headline, subtitle, badge, and Gift Finder texts for the Personalize page.', 'giftland-thm' ),
			'priority'    => 28,
		)
	);

	$wp_customize->add_setting(
		'giftland_personalize_hero_badge',
		array(
			'default'           => 'Bespoke Handcrafted',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_personalize_hero_badge',
		array(
			'label'   => __( 'Personalize Banner Badge', 'giftland-thm' ),
			'section' => 'giftland_personalize_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_personalize_hero_title',
		array(
			'default'           => 'Personalized Gifts & Keepsakes',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_personalize_hero_title',
		array(
			'label'   => __( 'Personalize Banner Title', 'giftland-thm' ),
			'section' => 'giftland_personalize_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_personalize_hero_subtitle',
		array(
			'default'           => 'Custom engraved, monogrammed, and uniquely crafted keepsakes tailored just for your loved ones.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'giftland_personalize_hero_subtitle',
		array(
			'label'   => __( 'Personalize Banner Subtitle', 'giftland-thm' ),
			'section' => 'giftland_personalize_section',
			'type'    => 'textarea',
		)
	);

	$wp_customize->add_setting(
		'giftland_personalize_finder_title',
		array(
			'default'           => 'Instant Gift Finder',
			'sanitize_callback' => 'sanitize_text_field',
		)
	);
	$wp_customize->add_control(
		'giftland_personalize_finder_title',
		array(
			'label'   => __( 'Gift Finder Title', 'giftland-thm' ),
			'section' => 'giftland_personalize_section',
			'type'    => 'text',
		)
	);

	$wp_customize->add_setting(
		'giftland_personalize_finder_subtitle',
		array(
			'default'           => 'Pick your parameters to see curated pairings tailored for your celebration.',
			'sanitize_callback' => 'sanitize_textarea_field',
		)
	);
	$wp_customize->add_control(
		'giftland_personalize_finder_subtitle',
		array(
			'label'   => __( 'Gift Finder Subtitle', 'giftland-thm' ),
			'section' => 'giftland_personalize_section',
			'type'    => 'textarea',
		)
	);
}
add_action( 'customize_register', 'giftland_thm_customize_register' );

/**
 * Sanitize Checkbox
 */
function giftland_sanitize_checkbox( $checked ) {
	return ( ( isset( $checked ) && true == $checked ) ? true : false );
}
