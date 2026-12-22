<?php
/**
 * Shop Collections & Promotions Custom Post Type
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Shop Collections Post Type
 */
function giftland_register_collection_cpt() {
	$labels = array(
		'name'                  => _x( 'Shop Collections', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'         => _x( 'Shop Collection', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'             => __( 'Shop Collections', 'giftland-thm' ),
		'name_admin_bar'        => __( 'Collection', 'giftland-thm' ),
		'all_items'             => __( 'All Collections', 'giftland-thm' ),
		'add_new_item'          => __( 'Add New Collection', 'giftland-thm' ),
		'add_new'               => __( 'Add New', 'giftland-thm' ),
		'new_item'              => __( 'New Collection', 'giftland-thm' ),
		'edit_item'             => __( 'Edit Collection', 'giftland-thm' ),
		'update_item'           => __( 'Update Collection', 'giftland-thm' ),
		'view_item'             => __( 'View Collection', 'giftland-thm' ),
		'search_items'          => __( 'Search Collections', 'giftland-thm' ),
		'not_found'             => __( 'No collections found', 'giftland-thm' ),
		'not_found_in_trash'    => __( 'No collections found in Trash', 'giftland-thm' ),
		'featured_image'        => __( 'Banner Image', 'giftland-thm' ),
		'set_featured_image'    => __( 'Set banner image', 'giftland-thm' ),
		'remove_featured_image' => __( 'Remove banner image', 'giftland-thm' ),
	);

	$args = array(
		'label'                 => __( 'Shop Collection', 'giftland-thm' ),
		'description'           => __( 'Curated gift hampers collections and promotional deals', 'giftland-thm' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 6,
		'menu_icon'             => 'dashicons-store',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
		'rewrite'               => array( 'slug' => 'collection' ),
	);

	register_post_type( 'giftland_collection', $args );
}
add_action( 'init', 'giftland_register_collection_cpt', 0 );

/**
 * Add Collection Meta Boxes
 */
function giftland_add_collection_metaboxes() {
	add_meta_box(
		'giftland_collection_details_mb',
		__( 'Collection / Banner Settings', 'giftland-thm' ),
		'giftland_render_collection_metabox',
		'giftland_collection',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'giftland_add_collection_metaboxes' );

function giftland_render_collection_metabox( $post ) {
	wp_nonce_field( 'giftland_collection_save_meta', 'giftland_collection_meta_nonce' );

	$tag        = get_post_meta( $post->ID, '_collection_tag', true );
	$discount   = get_post_meta( $post->ID, '_collection_discount', true );
	$btn_text   = get_post_meta( $post->ID, '_collection_btn_text', true );
	$btn_url    = get_post_meta( $post->ID, '_collection_btn_url', true );
	$is_deal    = get_post_meta( $post->ID, '_collection_is_deal', true );

	if ( empty( $btn_text ) ) {
		$btn_text = 'Explore Collection';
	}
	?>
	<div style="padding: 10px 0;">
		<p>
			<label for="collection_tag"><strong><?php esc_html_e( 'Sub-title / Badge Tag:', 'giftland-thm' ); ?></strong></label><br>
			<input type="text" id="collection_tag" name="_collection_tag" value="<?php echo esc_attr( $tag ); ?>" class="widefat" placeholder="e.g. Curated Luxury 2026">
		</p>
		<p>
			<label for="collection_discount"><strong><?php esc_html_e( 'Discount / Promo Headline:', 'giftland-thm' ); ?></strong></label><br>
			<input type="text" id="collection_discount" name="_collection_discount" value="<?php echo esc_attr( $discount ); ?>" class="widefat" placeholder="e.g. Up to 35% OFF on Birthday Boxes">
		</p>
		<div style="display: flex; gap: 20px;">
			<div style="flex: 1;">
				<label for="collection_btn_text"><strong><?php esc_html_e( 'Button Text:', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="collection_btn_text" name="_collection_btn_text" value="<?php echo esc_attr( $btn_text ); ?>" class="widefat">
			</div>
			<div style="flex: 2;">
				<label for="collection_btn_url"><strong><?php esc_html_e( 'Button URL / Filter Link:', 'giftland-thm' ); ?></strong></label><br>
				<input type="text" id="collection_btn_url" name="_collection_btn_url" value="<?php echo esc_attr( $btn_url ); ?>" class="widefat" placeholder="/shop/?category=hampers">
			</div>
		</div>
		<p style="margin-top: 15px;">
			<label>
				<input type="checkbox" name="_collection_is_deal" value="1" <?php checked( $is_deal, '1' ); ?>>
				<strong><?php esc_html_e( 'Featured as Deal of the Day Banner', 'giftland-thm' ); ?></strong>
			</label>
		</p>
	</div>
	<?php
}

function giftland_save_collection_metabox( $post_id ) {
	if ( ! isset( $_POST['giftland_collection_meta_nonce'] ) || ! wp_verify_nonce( $_POST['giftland_collection_meta_nonce'], 'giftland_collection_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( '_collection_tag', '_collection_discount', '_collection_btn_text', '_collection_btn_url' );
	foreach ( $fields as $f ) {
		if ( isset( $_POST[ $f ] ) ) {
			update_post_meta( $post_id, $f, sanitize_text_field( $_POST[ $f ] ) );
		}
	}
	update_post_meta( $post_id, '_collection_is_deal', isset( $_POST['_collection_is_deal'] ) ? '1' : '0' );
}
add_action( 'save_post_giftland_collection', 'giftland_save_collection_metabox' );

/**
 * Custom columns for Shop Collections list table in WP Admin
 */
function giftland_collection_columns( $columns ) {
	$new_columns = array(
		'cb'         => $columns['cb'],
		'title'      => __( 'Collection Title', 'giftland-thm' ),
		'badge_tag'  => __( 'Badge / Subtitle', 'giftland-thm' ),
		'discount'   => __( 'Headline / Discount', 'giftland-thm' ),
		'btn_action' => __( 'Button Action', 'giftland-thm' ),
		'is_deal'    => __( 'Deal of Day', 'giftland-thm' ),
		'date'       => $columns['date'],
	);
	return $new_columns;
}
add_filter( 'manage_giftland_collection_posts_columns', 'giftland_collection_columns' );

function giftland_collection_custom_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'badge_tag':
			$tag = get_post_meta( $post_id, '_collection_tag', true );
			echo ! empty( $tag ) ? '<span class="badge" style="background:#e0e7ff;color:#3730a3;padding:4px 8px;border-radius:12px;font-weight:600;">' . esc_html( $tag ) . '</span>' : '&mdash;';
			break;
		case 'discount':
			$disc = get_post_meta( $post_id, '_collection_discount', true );
			echo ! empty( $disc ) ? '<strong>' . esc_html( $disc ) . '</strong>' : '&mdash;';
			break;
		case 'btn_action':
			$btn_text = get_post_meta( $post_id, '_collection_btn_text', true ) ?: 'View';
			$btn_url  = get_post_meta( $post_id, '_collection_btn_url', true ) ?: home_url( '/shop' );
			echo '<a href="' . esc_url( $btn_url ) . '" target="_blank" class="button button-small">' . esc_html( $btn_text ) . ' &rarr;</a>';
			break;
		case 'is_deal':
			$is_deal = get_post_meta( $post_id, '_collection_is_deal', true );
			echo '1' === $is_deal ? '<span style="color:#16a34a;font-weight:bold;">&#10004; Active Deal</span>' : '<span style="color:#94a3b8;">Standard</span>';
			break;
	}
}
add_action( 'manage_giftland_collection_posts_custom_column', 'giftland_collection_custom_column_content', 10, 2 );

/**
 * Automatically seed Personalized Collection and Products
 */
function giftland_seed_personalized_content_auto() {
	if ( get_option( 'giftland_personalized_seed_v2' ) ) {
		return;
	}

	// 1. Ensure 'personalized' term exists in 'product_category'
	if ( ! term_exists( 'personalized', 'product_category' ) ) {
		wp_insert_term( 'Personalized', 'product_category', array(
			'slug'        => 'personalized',
			'description' => 'Custom engraved, monogrammed, and personalized keepsake gifts.',
		) );
	}

	// Ensure Cake, Cards, Teddy have terms
	$other_cats = array(
		'cakes'   => 'Cakes',
		'cards'   => 'Cards',
		'teddy'   => 'Teddy',
		'flowers' => 'Flowers',
		'toys'    => 'Toys',
	);
	foreach ( $other_cats as $c_slug => $c_name ) {
		if ( ! term_exists( $c_slug, 'product_category' ) ) {
			wp_insert_term( $c_name, 'product_category', array( 'slug' => $c_slug ) );
		}
	}

	// 2. Create Shop Collection entry for Personalized in giftland_collection
	$existing_collection = get_page_by_path( 'personalized-keepsakes-collection', OBJECT, 'giftland_collection' );
	if ( ! $existing_collection ) {
		$col_id = wp_insert_post( array(
			'post_title'   => 'Personalized Keepsakes Collection',
			'post_name'    => 'personalized-keepsakes-collection',
			'post_content' => 'Explore our bespoke collection of custom engraved, monogrammed, and personalized keepsake gifts crafted for your special celebrations.',
			'post_status'  => 'publish',
			'post_type'    => 'giftland_collection',
		) );
		if ( $col_id && ! is_wp_error( $col_id ) ) {
			update_post_meta( $col_id, '_collection_tag', 'Bespoke Handcrafted' );
			update_post_meta( $col_id, '_collection_discount', 'Up to 25% OFF on Custom Engraved Keepsakes' );
			update_post_meta( $col_id, '_collection_btn_text', 'Explore Personalized' );
			update_post_meta( $col_id, '_collection_btn_url', home_url( '/personalize/' ) );
			update_post_meta( $col_id, '_collection_is_deal', '0' );
		}
	}

	// Also create a featured Anniversary Luxury Box collection
	$ann_col = get_page_by_path( 'grand-anniversary-keepsake-chest', OBJECT, 'giftland_collection' );
	if ( ! $ann_col ) {
		$acol_id = wp_insert_post( array(
			'post_title'   => 'Grand Anniversary Keepsake Chest',
			'post_name'    => 'grand-anniversary-keepsake-chest',
			'post_content' => 'Limited-edition wooden chest filled with personalized engraved champagne flutes, artisan Swiss pralines, and preserved gold-leaf roses.',
			'post_status'  => 'publish',
			'post_type'    => 'giftland_collection',
		) );
		if ( $acol_id && ! is_wp_error( $acol_id ) ) {
			update_post_meta( $acol_id, '_collection_tag', 'Special Flash Offer' );
			update_post_meta( $acol_id, '_collection_discount', 'Save $56.00 Today with Complimentary Packaging' );
			update_post_meta( $acol_id, '_collection_btn_text', 'Shop Deal' );
			update_post_meta( $acol_id, '_collection_btn_url', home_url( '/shop/?category=personalized' ) );
			update_post_meta( $acol_id, '_collection_is_deal', '1' );
		}
	}

	// 3. Create Personalized Gift Products in giftland_product
	$personalized_products = array(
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

	foreach ( $personalized_products as $pdata ) {
		$existing = get_page_by_path( $pdata['slug'], OBJECT, 'giftland_product' );
		if ( ! $existing ) {
			$pid = wp_insert_post( array(
				'post_title'   => $pdata['title'],
				'post_name'    => $pdata['slug'],
				'post_content' => $pdata['content'],
				'post_status'  => 'publish',
				'post_type'    => 'giftland_product',
			) );
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_giftland_price', $pdata['price'] );
				update_post_meta( $pid, '_giftland_old_price', $pdata['old_price'] );
				update_post_meta( $pid, '_giftland_badge', $pdata['badge'] );
				update_post_meta( $pid, '_giftland_rating', $pdata['rating'] );
				update_post_meta( $pid, '_giftland_reviews_count', $pdata['reviews'] );
				update_post_meta( $pid, '_giftland_image_url', $pdata['img'] );
				update_post_meta( $pid, '_giftland_stock_status', 'instock' );

				wp_set_object_terms( $pid, 'personalized', 'product_category' );
				wp_set_object_terms( $pid, $pdata['occasions'], 'occasion' );
				wp_set_object_terms( $pid, $pdata['recipients'], 'recipient' );
			}
		} else {
			update_post_meta( $existing->ID, '_giftland_image_url', $pdata['img'] );
			wp_set_object_terms( $existing->ID, 'personalized', 'product_category', true );
			wp_set_object_terms( $existing->ID, $pdata['occasions'], 'occasion', true );
			wp_set_object_terms( $existing->ID, $pdata['recipients'], 'recipient', true );
		}
	}

	// 4. Also seed at least 1 item for Cakes, Cards, Teddy if empty
	$fillers = array(
		'cakes' => array(
			'title'     => 'Artisanal Belgian Chocolate Celebration Cake',
			'slug'      => 'artisanal-belgian-chocolate-cake',
			'content'   => 'Decadent multi-layered Belgian dark chocolate mousse cake with gold flake accents and edible flowers. Freshly baked to order.',
			'price'     => '36.00',
			'old_price' => '45.00',
			'badge'     => 'Fresh Baked',
			'rating'    => '4.9',
			'reviews'   => '56',
			'img'       => '',
			'recipients'=> array( 'for-her', 'for-him', 'couples', 'coworkers' ),
			'occasions' => array( 'birthday', 'anniversary', 'holiday' ),
		),
		'cards' => array(
			'title'     => 'Handmade Gold Foil Calligraphy Greeting Card Box',
			'slug'      => 'handmade-gold-foil-greeting-card-box',
			'content'   => 'Set of 6 letterpress greeting cards with hand-stamped gold foil detailing, custom embossed envelopes, and wax seal stickers.',
			'price'     => '18.00',
			'old_price' => '24.00',
			'badge'     => 'Handcrafted',
			'rating'    => '4.8',
			'reviews'   => '31',
			'img'       => '',
			'recipients'=> array( 'for-her', 'for-him', 'coworkers', 'couples' ),
			'occasions' => array( 'birthday', 'anniversary', 'corporate', 'graduation' ),
		),
		'teddy' => array(
			'title'     => 'Plush Velvet Huggable Keepsake Teddy Bear',
			'slug'      => 'plush-velvet-huggable-teddy-bear',
			'content'   => 'Ultra-soft premium plush teddy bear wearing an embroidered satin bowtie. Hypoallergenic, washable, and wonderfully cuddly.',
			'price'     => '24.00',
			'old_price' => '32.00',
			'badge'     => 'Bestseller',
			'rating'    => '4.9',
			'reviews'   => '62',
			'img'       => '',
			'recipients'=> array( 'kids', 'for-her', 'couples' ),
			'occasions' => array( 'birthday', 'baby-shower', 'anniversary' ),
		),
	);

	foreach ( $fillers as $cat_slug => $fdata ) {
		$ex = get_page_by_path( $fdata['slug'], OBJECT, 'giftland_product' );
		if ( ! $ex ) {
			$f_id = wp_insert_post( array(
				'post_title'   => $fdata['title'],
				'post_name'    => $fdata['slug'],
				'post_content' => $fdata['content'],
				'post_status'  => 'publish',
				'post_type'    => 'giftland_product',
			) );
			if ( $f_id && ! is_wp_error( $f_id ) ) {
				update_post_meta( $f_id, '_giftland_price', $fdata['price'] );
				update_post_meta( $f_id, '_giftland_old_price', $fdata['old_price'] );
				update_post_meta( $f_id, '_giftland_badge', $fdata['badge'] );
				update_post_meta( $f_id, '_giftland_rating', $fdata['rating'] );
				update_post_meta( $f_id, '_giftland_reviews_count', $fdata['reviews'] );
				update_post_meta( $f_id, '_giftland_image_url', $fdata['img'] );
				update_post_meta( $f_id, '_giftland_stock_status', 'instock' );

				wp_set_object_terms( $f_id, $cat_slug, 'product_category' );
				wp_set_object_terms( $f_id, $fdata['occasions'], 'occasion' );
				wp_set_object_terms( $f_id, $fdata['recipients'], 'recipient' );
			}
		}
	}

	update_option( 'giftland_personalized_seed_v2', '1' );
}
// Auto-seeding disabled: live catalog is managed manually in WP admin (no demo products inserted on init).
// add_action( 'init', 'giftland_seed_personalized_content_auto', 20 );

