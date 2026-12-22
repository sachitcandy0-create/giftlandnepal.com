<?php
/**
 * Personalized Gifts Custom Post Type
 * Dedicated admin menu and management for Personalized Gifts
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Personalized Gifts Post Type
 */
function giftland_register_personalized_cpt() {
	$labels = array(
		'name'                  => _x( 'Personalized Gifts', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'         => _x( 'Personalized Gift', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'             => __( 'Personalized Gifts', 'giftland-thm' ),
		'name_admin_bar'        => __( 'Personalized Gift', 'giftland-thm' ),
		'archives'              => __( 'Personalized Archives', 'giftland-thm' ),
		'attributes'            => __( 'Item Attributes', 'giftland-thm' ),
		'parent_item_colon'     => __( 'Parent Item:', 'giftland-thm' ),
		'all_items'             => __( 'All Personalized Gifts', 'giftland-thm' ),
		'add_new_item'          => __( 'Add New Personalized Gift', 'giftland-thm' ),
		'add_new'               => __( 'Add New', 'giftland-thm' ),
		'new_item'              => __( 'New Personalized Gift', 'giftland-thm' ),
		'edit_item'             => __( 'Edit Personalized Gift', 'giftland-thm' ),
		'update_item'           => __( 'Update Personalized Gift', 'giftland-thm' ),
		'view_item'             => __( 'View Personalized Gift', 'giftland-thm' ),
		'view_items'            => __( 'View Personalized Gifts', 'giftland-thm' ),
		'search_items'          => __( 'Search Personalized Gifts', 'giftland-thm' ),
		'not_found'             => __( 'No personalized gifts found', 'giftland-thm' ),
		'not_found_in_trash'    => __( 'No personalized gifts found in Trash', 'giftland-thm' ),
		'featured_image'        => __( 'Product Image', 'giftland-thm' ),
		'set_featured_image'    => __( 'Set product image', 'giftland-thm' ),
		'remove_featured_image' => __( 'Remove product image', 'giftland-thm' ),
		'use_featured_image'    => __( 'Use as product image', 'giftland-thm' ),
		'insert_into_item'      => __( 'Insert into item', 'giftland-thm' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'giftland-thm' ),
		'items_list'            => __( 'Personalized gifts list', 'giftland-thm' ),
		'items_list_navigation' => __( 'Personalized gifts list navigation', 'giftland-thm' ),
		'filter_items_list'     => __( 'Filter personalized gifts list', 'giftland-thm' ),
	);

	$args = array(
		'label'                 => __( 'Personalized Gift', 'giftland-thm' ),
		'description'           => __( 'Bespoke, custom engraved, and personalized keepsakes', 'giftland-thm' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'taxonomies'            => array( 'product_category', 'occasion', 'recipient' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 6.5,
		'menu_icon'             => 'dashicons-art',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => 'personalize',
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
		'rewrite'               => array( 'slug' => 'personalized-gift', 'with_front' => false ),
	);

	register_post_type( 'giftland_personalized', $args );
}
add_action( 'init', 'giftland_register_personalized_cpt', 0 );

/**
 * Add Meta Boxes for Personalized Gifts
 */
function giftland_add_personalized_metaboxes() {
	add_meta_box(
		'giftland_personalized_details_mb',
		__( 'Personalized Gift Pricing & Customization Details', 'giftland-thm' ),
		'giftland_render_personalized_metabox',
		'giftland_personalized',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'giftland_add_personalized_metaboxes' );

function giftland_render_personalized_metabox( $post ) {
	wp_nonce_field( 'giftland_personalized_save_meta', 'giftland_personalized_meta_nonce' );

	$price         = get_post_meta( $post->ID, '_giftland_price', true );
	$old_price     = get_post_meta( $post->ID, '_giftland_old_price', true );
	$badge         = get_post_meta( $post->ID, '_giftland_badge', true ) ?: 'Bespoke';
	$rating        = get_post_meta( $post->ID, '_giftland_rating', true ) ?: '0';
	$reviews_count = get_post_meta( $post->ID, '_giftland_reviews_count', true ) ?: '0';
	$image_url     = get_post_meta( $post->ID, '_giftland_image_url', true );
	$custom_options= get_post_meta( $post->ID, '_giftland_custom_options', true );

	if ( empty( $custom_options ) ) {
		$custom_options = 'Custom Name / Monogram Initials / Custom Message';
	}
	?>
	<div style="padding: 10px 0;">
		<div style="display: flex; gap: 20px; margin-bottom: 15px;">
			<div style="flex: 1;">
				<label for="gl_p_price"><strong><?php esc_html_e( 'Regular Price (Rs.):', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="gl_p_price" name="_giftland_price" value="<?php echo esc_attr( $price ); ?>" class="widefat" placeholder="e.g. 1500">
			</div>
			<div style="flex: 1;">
				<label for="gl_p_old_price"><strong><?php esc_html_e( 'Old / Compare Price (Rs.):', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="gl_p_old_price" name="_giftland_old_price" value="<?php echo esc_attr( $old_price ); ?>" class="widefat" placeholder="e.g. 2000">
			</div>
			<div style="flex: 1;">
				<label for="gl_p_badge"><strong><?php esc_html_e( 'Badge Tag:', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="gl_p_badge" name="_giftland_badge" value="<?php echo esc_attr( $badge ); ?>" class="widefat" placeholder="e.g. Bespoke, Custom Engraved">
			</div>
		</div>

		<div style="display: flex; gap: 20px; margin-bottom: 15px;">
			<div style="flex: 1;">
				<label for="gl_p_rating"><strong><?php esc_html_e( 'Average Rating (Auto from approved reviews):', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="gl_p_rating" name="_giftland_rating" value="<?php echo esc_attr( $rating ); ?>" class="widefat" readonly style="background:#f1f5f9;">
			</div>
			<div style="flex: 1;">
				<label for="gl_p_reviews"><strong><?php esc_html_e( 'Approved Review Count (Auto):', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="gl_p_reviews" name="_giftland_reviews_count" value="<?php echo esc_attr( $reviews_count ); ?>" class="widefat" readonly style="background:#f1f5f9;">
			</div>
		</div>

		<p style="margin-bottom: 15px;">
			<label for="gl_p_img_url"><strong><?php esc_html_e( 'External Photo URL (Optional, or use Featured Image):', 'giftland-thm' ); ?></strong></label><br>
			<input type="text" id="gl_p_img_url" name="_giftland_image_url" value="<?php echo esc_attr( $image_url ); ?>" class="widefat" placeholder="https://example.com/gift-photo.jpg">
		</p>

		<p>
			<label for="gl_p_options"><strong><?php esc_html_e( 'Personalization / Customization Options:', 'giftland-thm' ); ?></strong></label><br>
			<input type="text" id="gl_p_options" name="_giftland_custom_options" value="<?php echo esc_attr( $custom_options ); ?>" class="widefat" placeholder="e.g. Laser Engraving, Initials, Custom Photo">
			<span class="description"><?php esc_html_e( 'Specify what the customer can customize on this product.', 'giftland-thm' ); ?></span>
		</p>
	</div>
	<?php
}

function giftland_save_personalized_metabox( $post_id ) {
	if ( ! isset( $_POST['giftland_personalized_meta_nonce'] ) || ! wp_verify_nonce( $_POST['giftland_personalized_meta_nonce'], 'giftland_personalized_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( '_giftland_price', '_giftland_old_price', '_giftland_badge', '_giftland_rating', '_giftland_reviews_count', '_giftland_image_url', '_giftland_custom_options' );
	foreach ( $fields as $f ) {
		if ( isset( $_POST[ $f ] ) ) {
			update_post_meta( $post_id, $f, sanitize_text_field( $_POST[ $f ] ) );
		}
	}

	// Always ensure taxonomy term 'personalized' is attached
	wp_set_object_terms( $post_id, 'personalized', 'product_category', true );
}
add_action( 'save_post_giftland_personalized', 'giftland_save_personalized_metabox' );

/**
 * Custom Admin Columns for Personalized Gifts
 */
function giftland_personalized_columns( $columns ) {
	$new_columns = array(
		'cb'         => $columns['cb'],
		'gl_thumb'   => __( 'Image', 'giftland-thm' ),
		'title'      => __( 'Gift Title', 'giftland-thm' ),
		'price'      => __( 'Price', 'giftland-thm' ),
		'badge'      => __( 'Badge', 'giftland-thm' ),
		'occasions'  => __( 'Occasions', 'giftland-thm' ),
		'recipients' => __( 'Recipients', 'giftland-thm' ),
		'date'       => $columns['date'],
	);
	return $new_columns;
}
add_filter( 'manage_giftland_personalized_posts_columns', 'giftland_personalized_columns' );

function giftland_personalized_custom_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'gl_thumb':
			$img = get_the_post_thumbnail_url( $post_id, 'thumbnail' ) ?: get_post_meta( $post_id, '_giftland_image_url', true );
			if ( $img ) {
				echo '<img src="' . esc_url( $img ) . '" style="width:50px;height:50px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">';
			} else {
				echo '<div style="width:50px;height:50px;background:#f1f5f9;border-radius:6px;display:flex;align-items:center;justify-content:center;color:#94a3b8;"><span class="dashicons dashicons-art"></span></div>';
			}
			break;
		case 'price':
			$p = get_post_meta( $post_id, '_giftland_price', true );
			$op = get_post_meta( $post_id, '_giftland_old_price', true );
			$p_formatted = function_exists( 'giftland_format_npr_price' ) ? giftland_format_npr_price( $p ) : 'Rs. ' . number_format( (float) str_replace( array( '$', ',' ), '', $p ), 2 );
			echo '<strong>' . esc_html( $p_formatted ) . '</strong>';
			if ( ! empty( $op ) ) {
				$op_formatted = function_exists( 'giftland_format_npr_price' ) ? giftland_format_npr_price( $op ) : 'Rs. ' . number_format( (float) str_replace( array( '$', ',' ), '', $op ), 2 );
				echo ' <span style="text-decoration:line-through;color:#94a3b8;font-size:12px;">' . esc_html( $op_formatted ) . '</span>';
			}
			break;
		case 'badge':
			$b = get_post_meta( $post_id, '_giftland_badge', true );
			echo ! empty( $b ) ? '<span class="badge" style="background:#fee2e2;color:#991b1b;padding:4px 8px;border-radius:12px;font-weight:600;">' . esc_html( $b ) . '</span>' : '&mdash;';
			break;
		case 'occasions':
			$terms = get_the_term_list( $post_id, 'occasion', '', ', ' );
			echo ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms : '&mdash;';
			break;
		case 'recipients':
			$terms = get_the_term_list( $post_id, 'recipient', '', ', ' );
			echo ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms : '&mdash;';
			break;
	}
}
add_action( 'manage_giftland_personalized_posts_custom_column', 'giftland_personalized_custom_column_content', 10, 2 );

/**
 * Seed sample products into giftland_personalized CPT so the menu is populated right away
 */
function giftland_seed_cpt_personalized_auto() {
	if ( get_option( 'giftland_personalized_cpt_seed_v1' ) ) {
		return;
	}

	$personalized_items = array(
		array(
			'title'     => 'Personalized Monogrammed Leather Travel Folio',
			'slug'      => 'personalized-monogrammed-leather-travel-folio',
			'content'   => 'Handcrafted full-grain leather travel organizer with customized hot-stamped gold foil monogramming. Includes compartments for passport, boarding pass, cards, and pens.',
			'price'     => '39.00',
			'old_price' => '48.00',
			'badge'     => 'Bespoke',
			'rating'    => '4.9',
			'reviews'   => '49',
			'img'       => '',
			'recipients'=> array( 'for-him', 'coworkers', 'couples' ),
			'occasions' => array( 'anniversary', 'corporate', 'birthday' ),
		),
		array(
			'title'     => 'Custom Name Engraved Wooden Watch Box with Glass Top',
			'slug'      => 'custom-name-engraved-wooden-watch-box',
			'content'   => 'Solid walnut wood timepiece display case featuring laser-etched custom name and anniversary date on the clear tempered glass lid. Holds 6 watches with velvet pillows.',
			'price'     => '58.00',
			'old_price' => '72.00',
			'badge'     => 'Custom Engraved',
			'rating'    => '5.0',
			'reviews'   => '84',
			'img'       => '',
			'recipients'=> array( 'for-him', 'couples' ),
			'occasions' => array( 'anniversary', 'birthday', 'corporate' ),
		),
		array(
			'title'     => 'Personalized 18K Gold Plated Bar Pendant Necklace',
			'slug'      => 'personalized-18k-gold-plated-bar-pendant',
			'content'   => 'Delicate 18K gold-plated stainless steel bar necklace precision laser-engraved with your coordinates, roman numerals, or loved one’s name. Non-tarnish and hypoallergenic.',
			'price'     => '42.00',
			'old_price' => '55.00',
			'badge'     => 'Made to Order',
			'rating'    => '4.9',
			'reviews'   => '112',
			'img'       => '',
			'recipients'=> array( 'for-her', 'couples' ),
			'occasions' => array( 'anniversary', 'birthday', 'holiday' ),
		),
		array(
			'title'     => 'Custom Engraved Marble & Acacia Charcuterie Board',
			'slug'      => 'custom-engraved-marble-acacia-board',
			'content'   => 'Heavy natural white marble paired with sustainably sourced acacia wood, laser engraved with family monogram and established year. Includes cheese knife set.',
			'price'     => '46.00',
			'old_price' => '60.00',
			'badge'     => 'Laser Engraved',
			'rating'    => '4.8',
			'reviews'   => '67',
			'img'       => '',
			'recipients'=> array( 'couples', 'coworkers', 'for-her' ),
			'occasions' => array( 'anniversary', 'holiday', 'corporate' ),
		),
		array(
			'title'     => 'Custom Monogrammed Leather Passport & Luggage Tag Set',
			'slug'      => 'custom-monogrammed-passport-luggage-tag',
			'content'   => 'Luxurious genuine leather travel accessories foil-stamped with recipient initials. Protects your documents in style for every journey.',
			'price'     => '34.00',
			'old_price' => '45.00',
			'badge'     => 'Popular',
			'rating'    => '4.9',
			'reviews'   => '93',
			'img'       => '',
			'recipients'=> array( 'couples', 'for-him', 'for-her' ),
			'occasions' => array( 'anniversary', 'holiday', 'graduation' ),
		),
		array(
			'title'     => 'Personalized Crystal Whiskey Decanter & Tumbler Set',
			'slug'      => 'personalized-crystal-whiskey-decanter-set',
			'content'   => 'Hand-blown lead-free crystal decanter with 2 matching tumblers, etched with personalized initials or custom crest. Beautifully presented in wooden gift box.',
			'price'     => '68.00',
			'old_price' => '85.00',
			'badge'     => 'Luxury Gift',
			'rating'    => '5.0',
			'reviews'   => '58',
			'img'       => '',
			'recipients'=> array( 'for-him', 'coworkers', 'couples' ),
			'occasions' => array( 'anniversary', 'corporate', 'birthday' ),
		),
	);

	foreach ( $personalized_items as $item ) {
		$existing = get_page_by_path( $item['slug'], OBJECT, 'giftland_personalized' );
		if ( ! $existing ) {
			$pid = wp_insert_post( array(
				'post_title'   => $item['title'],
				'post_name'    => $item['slug'],
				'post_content' => $item['content'],
				'post_status'  => 'publish',
				'post_type'    => 'giftland_personalized',
			) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_giftland_price', $item['price'] );
				update_post_meta( $pid, '_giftland_old_price', $item['old_price'] );
				update_post_meta( $pid, '_giftland_badge', $item['badge'] );
				update_post_meta( $pid, '_giftland_rating', $item['rating'] );
				update_post_meta( $pid, '_giftland_reviews_count', $item['reviews'] );
				update_post_meta( $pid, '_giftland_image_url', $item['img'] );
				update_post_meta( $pid, '_giftland_stock_status', 'instock' );

				wp_set_object_terms( $pid, 'personalized', 'product_category' );
				wp_set_object_terms( $pid, $item['occasions'], 'occasion' );
				wp_set_object_terms( $pid, $item['recipients'], 'recipient' );
			}
		}
	}

	update_option( 'giftland_personalized_cpt_seed_v1', '1' );
}
// Auto-seeding disabled: live catalog is managed manually in WP admin (no demo products inserted on init).
// add_action( 'init', 'giftland_seed_cpt_personalized_auto', 22 );
