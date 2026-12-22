<?php
/**
 * Product Custom Post Type and Taxonomies
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Product Post Type
 */
function giftland_register_product_cpt() {
	$labels = array(
		'name'                  => _x( 'Gift Products', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'         => _x( 'Gift Product', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'             => __( 'Gift Products', 'giftland-thm' ),
		'name_admin_bar'        => __( 'Gift Product', 'giftland-thm' ),
		'archives'              => __( 'Product Archives', 'giftland-thm' ),
		'attributes'            => __( 'Product Attributes', 'giftland-thm' ),
		'parent_item_colon'     => __( 'Parent Product:', 'giftland-thm' ),
		'all_items'             => __( 'All Products', 'giftland-thm' ),
		'add_new_item'          => __( 'Add New Product', 'giftland-thm' ),
		'add_new'               => __( 'Add New', 'giftland-thm' ),
		'new_item'              => __( 'New Product', 'giftland-thm' ),
		'edit_item'             => __( 'Edit Product', 'giftland-thm' ),
		'update_item'           => __( 'Update Product', 'giftland-thm' ),
		'view_item'             => __( 'View Product', 'giftland-thm' ),
		'view_items'            => __( 'View Products', 'giftland-thm' ),
		'search_items'          => __( 'Search Products', 'giftland-thm' ),
		'not_found'             => __( 'No products found', 'giftland-thm' ),
		'not_found_in_trash'    => __( 'No products found in Trash', 'giftland-thm' ),
		'featured_image'        => __( 'Product Image', 'giftland-thm' ),
		'set_featured_image'    => __( 'Set product image', 'giftland-thm' ),
		'remove_featured_image' => __( 'Remove product image', 'giftland-thm' ),
		'use_featured_image'    => __( 'Use as product image', 'giftland-thm' ),
		'insert_into_item'      => __( 'Insert into product', 'giftland-thm' ),
		'uploaded_to_this_item' => __( 'Uploaded to this product', 'giftland-thm' ),
		'items_list'            => __( 'Products list', 'giftland-thm' ),
		'items_list_navigation' => __( 'Products list navigation', 'giftland-thm' ),
		'filter_items_list'     => __( 'Filter products list', 'giftland-thm' ),
	);

	$args = array(
		'label'                 => __( 'Gift Product', 'giftland-thm' ),
		'description'           => __( 'Curated gift items and hampers', 'giftland-thm' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'taxonomies'            => array( 'product_category', 'occasion', 'recipient' ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 5,
		'menu_icon'             => 'dashicons-gift',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => 'shop',
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
		'rewrite'               => array( 'slug' => 'product', 'with_front' => false ),
	);

	register_post_type( 'giftland_product', $args );
}
add_action( 'init', 'giftland_register_product_cpt', 0 );

/**
 * Register Product Taxonomies (Categories, Occasions, Recipients)
 */
function giftland_register_product_taxonomies() {
	// 1. Categories
	$cat_labels = array(
		'name'              => _x( 'Categories', 'taxonomy general name', 'giftland-thm' ),
		'singular_name'     => _x( 'Category', 'taxonomy singular name', 'giftland-thm' ),
		'search_items'      => __( 'Search Categories', 'giftland-thm' ),
		'all_items'         => __( 'All Categories', 'giftland-thm' ),
		'parent_item'       => __( 'Parent Category', 'giftland-thm' ),
		'parent_item_colon' => __( 'Parent Category:', 'giftland-thm' ),
		'edit_item'         => __( 'Edit Category', 'giftland-thm' ),
		'update_item'       => __( 'Update & Publish Category', 'giftland-thm' ),
		'add_new_item'      => __( 'Publish Category', 'giftland-thm' ),
		'new_item_name'     => __( 'New Category Name', 'giftland-thm' ),
		'menu_name'         => __( 'Categories', 'giftland-thm' ),
	);

	register_taxonomy( 'product_category', array( 'giftland_product' ), array(
		'hierarchical'      => true,
		'labels'            => $cat_labels,
		'show_ui'           => true,
		'show_admin_column' => false, // Handled in custom columns
		'query_var'         => true,
		'show_in_rest'      => false,
		'rewrite'           => array( 'slug' => 'product-category' ),
	) );

	// 2. Special Occasions
	$occ_labels = array(
		'name'              => _x( 'Special Occasions', 'taxonomy general name', 'giftland-thm' ),
		'singular_name'     => _x( 'Special Occasion', 'taxonomy singular name', 'giftland-thm' ),
		'search_items'      => __( 'Search Occasions', 'giftland-thm' ),
		'all_items'         => __( 'All Special Occasions', 'giftland-thm' ),
		'parent_item'       => __( 'Parent Occasion', 'giftland-thm' ),
		'parent_item_colon' => __( 'Parent Occasion:', 'giftland-thm' ),
		'edit_item'         => __( 'Edit Special Occasion', 'giftland-thm' ),
		'update_item'       => __( 'Update & Publish Occasion', 'giftland-thm' ),
		'add_new_item'      => __( 'Publish Special Occasion', 'giftland-thm' ),
		'new_item_name'     => __( 'New Occasion Name', 'giftland-thm' ),
		'menu_name'         => __( 'Special Occasions', 'giftland-thm' ),
	);

	register_taxonomy( 'occasion', array( 'giftland_product' ), array(
		'hierarchical'      => true,
		'labels'            => $occ_labels,
		'show_ui'           => true,
		'show_admin_column' => false, // Handled in custom columns
		'query_var'         => true,
		'show_in_rest'      => false,
		'rewrite'           => array( 'slug' => 'occasion' ),
	) );

	// 3. Gifts For Whom (Recipients)
	$rec_labels = array(
		'name'              => _x( 'Gifts For Whom', 'taxonomy general name', 'giftland-thm' ),
		'singular_name'     => _x( 'Recipient', 'taxonomy singular name', 'giftland-thm' ),
		'search_items'      => __( 'Search Recipients', 'giftland-thm' ),
		'all_items'         => __( 'All Gifts For Whom', 'giftland-thm' ),
		'parent_item'       => __( 'Parent Recipient', 'giftland-thm' ),
		'parent_item_colon' => __( 'Parent Recipient:', 'giftland-thm' ),
		'edit_item'         => __( 'Edit Recipient', 'giftland-thm' ),
		'update_item'       => __( 'Update & Publish Recipient', 'giftland-thm' ),
		'add_new_item'      => __( 'Publish Gift Recipient', 'giftland-thm' ),
		'new_item_name'     => __( 'New Recipient Name', 'giftland-thm' ),
		'menu_name'         => __( 'Gifts For Whom', 'giftland-thm' ),
	);

	register_taxonomy( 'recipient', array( 'giftland_product' ), array(
		'hierarchical'      => true, // Hierarchical gives clean checkboxes instead of tag input
		'labels'            => $rec_labels,
		'show_ui'           => true,
		'show_admin_column' => false, // Handled in custom columns
		'query_var'         => true,
		'show_in_rest'      => false,
		'rewrite'           => array( 'slug' => 'recipient' ),
	) );
}
add_action( 'init', 'giftland_register_product_taxonomies', 0 );

/**
 * Add Product Meta Boxes in Admin
 */
function giftland_add_product_metaboxes() {
	add_meta_box(
		'giftland_product_details_mb',
		__( 'Gift Product Details & Classification', 'giftland-thm' ),
		'giftland_render_product_metabox',
		'giftland_product',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'giftland_add_product_metaboxes' );

/**
 * Helper to render taxonomy checkboxes inside metabox
 */
function giftland_render_taxonomy_checklist( $post_id, $taxonomy, $title, $icon, $placeholder ) {
	$terms = get_terms( array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	) );
	$assigned = wp_get_object_terms( $post_id, $taxonomy, array( 'fields' => 'ids' ) );
	if ( is_wp_error( $assigned ) ) {
		$assigned = array();
	}
	?>
	<div class="gl-classification-card" data-tax="<?php echo esc_attr( $taxonomy ); ?>">
		<div class="gl-card-head">
			<span class="dashicons <?php echo esc_attr( $icon ); ?>"></span>
			<strong><?php echo esc_html( $title ); ?></strong>
		</div>
		<div class="gl-card-checklist" id="gl-checklist-<?php echo esc_attr( $taxonomy ); ?>">
			<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
				<?php foreach ( $terms as $term ) : ?>
					<label class="gl-term-label">
						<input type="checkbox" name="gl_tax[<?php echo esc_attr( $taxonomy ); ?>][]" value="<?php echo esc_attr( $term->term_id ); ?>" <?php checked( in_array( $term->term_id, $assigned, true ) ); ?>>
						<span><?php echo esc_html( $term->name ); ?></span>
					</label>
				<?php endforeach; ?>
			<?php else : ?>
				<p class="description" style="margin: 5px 0;"><?php esc_html_e( 'No items yet.', 'giftland-thm' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="gl-card-quick-add">
			<input type="text" class="gl-quick-add-input" placeholder="<?php echo esc_attr( $placeholder ); ?>">
			<button type="button" class="button button-secondary button-small gl-quick-add-btn" data-taxonomy="<?php echo esc_attr( $taxonomy ); ?>">
				<span class="dashicons dashicons-plus-alt2" style="vertical-align: -2px; font-size: 14px; width: 14px; height: 14px;"></span> <?php esc_html_e( 'Add', 'giftland-thm' ); ?>
			</button>
		</div>
	</div>
	<?php
}

/**
 * Render Product Meta Box Form
 */
function giftland_render_product_metabox( $post ) {
	wp_nonce_field( 'giftland_product_save_meta', 'giftland_product_meta_nonce' );

	$price         = get_post_meta( $post->ID, '_giftland_price', true );
	$old_price     = get_post_meta( $post->ID, '_giftland_old_price', true );
	$badge         = get_post_meta( $post->ID, '_giftland_badge', true );
	$badge_type    = get_post_meta( $post->ID, '_giftland_badge_type', true );
	$rating        = get_post_meta( $post->ID, '_giftland_rating', true );
	$reviews_count = get_post_meta( $post->ID, '_giftland_reviews_count', true );
	$stock_status  = get_post_meta( $post->ID, '_giftland_stock_status', true );
	$delivery_note = get_post_meta( $post->ID, '_giftland_delivery_note', true );
	$gallery_imgs  = get_post_meta( $post->ID, '_giftland_gallery_images', true );

	if ( empty( $stock_status ) ) {
		$stock_status = 'instock';
	}
	if ( '' === $rating || null === $rating ) {
		$rating = '0';
	}
	if ( '' === $reviews_count || null === $reviews_count ) {
		$reviews_count = '0';
	}
	?>
	<style>
		.gl-meta-row { display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 15px; }
		.gl-meta-col { flex: 1; min-width: 200px; }
		.gl-meta-col label { display: block; font-weight: 600; margin-bottom: 5px; }
		.gl-meta-col input, .gl-meta-col select, .gl-meta-col textarea { width: 100%; max-width: 100%; }

		/* Classification Grid */
		.gl-classification-wrap {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 16px;
			margin-top: 20px;
		}
		.gl-classification-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
			gap: 16px;
			margin-top: 12px;
		}
		.gl-classification-card {
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-radius: 6px;
			padding: 12px;
			display: flex;
			flex-direction: column;
		}
		.gl-card-head {
			display: flex;
			align-items: center;
			gap: 6px;
			padding-bottom: 8px;
			border-bottom: 1px solid #f1f5f9;
			margin-bottom: 8px;
			font-size: 13px;
			color: #0f172a;
		}
		.gl-card-head .dashicons {
			color: #e11d48;
		}
		.gl-card-checklist {
			max-height: 170px;
			overflow-y: auto;
			padding-right: 4px;
			display: flex;
			flex-direction: column;
			gap: 5px;
			margin-bottom: 10px;
			flex-grow: 1;
		}
		.gl-term-label {
			display: flex;
			align-items: center;
			gap: 6px;
			font-size: 13px;
			cursor: pointer;
			color: #334155;
			user-select: none;
		}
		.gl-term-label input[type="checkbox"] {
			margin: 0;
		}
		.gl-term-label:hover {
			color: #e11d48;
		}
		.gl-card-quick-add {
			display: flex;
			gap: 6px;
			padding-top: 8px;
			border-top: 1px dashed #e2e8f0;
		}
		.gl-card-quick-add input {
			flex: 1;
			font-size: 12px;
			padding: 2px 6px;
			height: 28px;
		}
		.gl-card-quick-add button {
			height: 28px;
			line-height: 26px;
			font-size: 12px;
			padding: 0 8px;
		}
	</style>

	<div class="gl-meta-box-wrap">
		<!-- Pricing & Sale -->
		<div class="gl-meta-row">
			<div class="gl-meta-col">
				<label for="giftland_price"><?php esc_html_e( 'Current Price (Rs.)', 'giftland-thm' ); ?></label>
				<input type="text" id="giftland_price" name="_giftland_price" value="<?php echo esc_attr( $price ); ?>" placeholder="1500">
				<span class="description"><?php esc_html_e( 'e.g. 1500', 'giftland-thm' ); ?></span>
			</div>
			<div class="gl-meta-col">
				<label for="giftland_old_price"><?php esc_html_e( 'Regular / Old Price (Rs.)', 'giftland-thm' ); ?></label>
				<input type="text" id="giftland_old_price" name="_giftland_old_price" value="<?php echo esc_attr( $old_price ); ?>" placeholder="2000">
				<span class="description"><?php esc_html_e( 'Optional strike-through price', 'giftland-thm' ); ?></span>
			</div>
		</div>

		<!-- Badge & Type -->
		<div class="gl-meta-row">
			<div class="gl-meta-col">
				<label for="giftland_badge"><?php esc_html_e( 'Badge Label', 'giftland-thm' ); ?></label>
				<input type="text" id="giftland_badge" name="_giftland_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="Best Seller, 20% OFF, New, Bespoke">
			</div>
			<div class="gl-meta-col">
				<label for="giftland_badge_type"><?php esc_html_e( 'Badge Style', 'giftland-thm' ); ?></label>
				<select id="giftland_badge_type" name="_giftland_badge_type">
					<option value="sale" <?php selected( $badge_type, 'sale' ); ?>><?php esc_html_e( 'Sale (Primary Pink/Red)', 'giftland-thm' ); ?></option>
					<option value="hot" <?php selected( $badge_type, 'hot' ); ?>><?php esc_html_e( 'Best Seller (Accent Gold)', 'giftland-thm' ); ?></option>
					<option value="new" <?php selected( $badge_type, 'new' ); ?>><?php esc_html_e( 'New (Dark Slate)', 'giftland-thm' ); ?></option>
				</select>
			</div>
		</div>

		<!-- Rating, Reviews, Stock -->
		<div class="gl-meta-row">
			<div class="gl-meta-col">
				<label for="giftland_rating"><?php esc_html_e( 'Average Rating (Auto from approved reviews)', 'giftland-thm' ); ?></label>
				<input type="number" step="0.1" min="0" max="5" id="giftland_rating" name="_giftland_rating" value="<?php echo esc_attr( $rating ); ?>" readonly style="background:#f1f5f9;">
			</div>
			<div class="gl-meta-col">
				<label for="giftland_reviews_count"><?php esc_html_e( 'Approved Review Count (Auto)', 'giftland-thm' ); ?></label>
				<input type="number" min="0" id="giftland_reviews_count" name="_giftland_reviews_count" value="<?php echo esc_attr( $reviews_count ); ?>" readonly style="background:#f1f5f9;">
			</div>
			<div class="gl-meta-col">
				<label for="giftland_stock_status"><?php esc_html_e( 'Stock Status', 'giftland-thm' ); ?></label>
				<select id="giftland_stock_status" name="_giftland_stock_status">
					<option value="instock" <?php selected( $stock_status, 'instock' ); ?>><?php esc_html_e( 'In Stock', 'giftland-thm' ); ?></option>
					<option value="outofstock" <?php selected( $stock_status, 'outofstock' ); ?>><?php esc_html_e( 'Out of Stock', 'giftland-thm' ); ?></option>
					<option value="preorder" <?php selected( $stock_status, 'preorder' ); ?>><?php esc_html_e( 'Pre-Order Only', 'giftland-thm' ); ?></option>
				</select>
			</div>
		</div>

		<div class="gl-meta-row">
			<div class="gl-meta-col">
				<label for="giftland_delivery_note"><?php esc_html_e( 'Dispatch / Delivery Note', 'giftland-thm' ); ?></label>
				<input type="text" id="giftland_delivery_note" name="_giftland_delivery_note" value="<?php echo esc_attr( $delivery_note ); ?>" placeholder="Dispatches in 24 hours &bull; Complimentary Gift Box">
			</div>
		</div>

		<div class="gl-meta-row">
			<div class="gl-meta-col">
				<label for="giftland_gallery_images"><?php esc_html_e( 'Extra Gallery Images (URLs separated by comma or new line)', 'giftland-thm' ); ?></label>
				<textarea id="giftland_gallery_images" name="_giftland_gallery_images" rows="3" placeholder="https://example.com/image1.jpg, https://example.com/image2.jpg"><?php echo esc_textarea( $gallery_imgs ); ?></textarea>
			</div>
		</div>

		<!-- ================================================================= -->
		<!-- PRODUCT CLASSIFICATION: Categories, Gifts For Whom, Special Occasions -->
		<!-- ================================================================= -->
		<input type="hidden" name="gl_tax_submitted" value="1">
		<div class="gl-classification-wrap">
			<div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
				<h4 style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a;">
					<span class="dashicons dashicons-filter" style="color: #e11d48; vertical-align: -2px;"></span>
					<?php esc_html_e( 'Product Targeting & Classification', 'giftland-thm' ); ?>
				</h4>
				<span class="description"><?php esc_html_e( 'Check options to enable instant filtering on Shop and Personalize pages.', 'giftland-thm' ); ?></span>
			</div>

			<div class="gl-classification-grid">
				<!-- 1. Categories -->
				<?php
				giftland_render_taxonomy_checklist(
					$post->ID,
					'product_category',
					__( 'Categories', 'giftland-thm' ),
					'dashicons-category',
					__( '+ Add new category...', 'giftland-thm' )
				);
				?>

				<!-- 2. Gifts For Whom -->
				<?php
				giftland_render_taxonomy_checklist(
					$post->ID,
					'recipient',
					__( 'Gifts For Whom', 'giftland-thm' ),
					'dashicons-groups',
					__( '+ Add new recipient...', 'giftland-thm' )
				);
				?>

				<!-- 3. Special Occasions -->
				<?php
				giftland_render_taxonomy_checklist(
					$post->ID,
					'occasion',
					__( 'Special Occasions', 'giftland-thm' ),
					'dashicons-calendar-alt',
					__( '+ Add new occasion...', 'giftland-thm' )
				);
				?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Save Product Meta and Taxonomies
 */
function giftland_save_product_metabox( $post_id ) {
	if ( ! isset( $_POST['giftland_product_meta_nonce'] ) || ! wp_verify_nonce( $_POST['giftland_product_meta_nonce'], 'giftland_product_save_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// 1. Save standard custom fields
	$fields = array(
		'_giftland_price',
		'_giftland_old_price',
		'_giftland_badge',
		'_giftland_badge_type',
		'_giftland_rating',
		'_giftland_reviews_count',
		'_giftland_stock_status',
		'_giftland_delivery_note',
		'_giftland_gallery_images',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			if ( $field === '_giftland_gallery_images' ) {
				update_post_meta( $post_id, $field, sanitize_textarea_field( $_POST[ $field ] ) );
			} else {
				update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}

	// 2. Save Taxonomies (Categories, Gifts For Whom, Special Occasions)
	$target_taxonomies = array( 'product_category', 'recipient', 'occasion' );
	foreach ( $target_taxonomies as $tax ) {
		$term_ids = array();
		if ( isset( $_POST['gl_tax'][ $tax ] ) && is_array( $_POST['gl_tax'][ $tax ] ) ) {
			$term_ids = array_merge( $term_ids, array_map( 'intval', $_POST['gl_tax'][ $tax ] ) );
		}
		if ( isset( $_POST['tax_input'][ $tax ] ) && is_array( $_POST['tax_input'][ $tax ] ) ) {
			$term_ids = array_merge( $term_ids, array_map( 'intval', $_POST['tax_input'][ $tax ] ) );
		}
		$term_ids = array_values( array_unique( array_filter( $term_ids ) ) );

		if ( ! empty( $term_ids ) ) {
			wp_set_object_terms( $post_id, $term_ids, $tax );
		} elseif ( isset( $_POST['gl_tax_submitted'] ) || isset( $_POST['tax_input'][ $tax ] ) ) {
			// Clear terms only if taxonomy inputs were submitted intentionally empty
			wp_set_object_terms( $post_id, array(), $tax );
		}
	}
}
add_action( 'save_post_giftland_product', 'giftland_save_product_metabox' );

/**
 * AJAX Handler for Quick Adding a Term from Product Editor
 */
function giftland_ajax_quick_add_term() {
	check_ajax_referer( 'giftland_product_save_meta', 'nonce' );

	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_send_json_error( array( 'message' => __( 'Permission denied.', 'giftland-thm' ) ) );
	}

	$taxonomy  = isset( $_POST['taxonomy'] ) ? sanitize_text_field( $_POST['taxonomy'] ) : '';
	$term_name = isset( $_POST['term_name'] ) ? sanitize_text_field( $_POST['term_name'] ) : '';

	if ( empty( $taxonomy ) || empty( $term_name ) || ! taxonomy_exists( $taxonomy ) ) {
		wp_send_json_error( array( 'message' => __( 'Invalid parameters.', 'giftland-thm' ) ) );
	}

	$inserted = wp_insert_term( $term_name, $taxonomy );
	if ( is_wp_error( $inserted ) ) {
		// If term already exists, fetch its ID
		if ( isset( $inserted->error_data['term_exists'] ) ) {
			$term_id = (int) $inserted->error_data['term_exists'];
			$term    = get_term( $term_id, $taxonomy );
			wp_send_json_success( array(
				'term_id'   => $term_id,
				'name'      => $term ? $term->name : $term_name,
				'taxonomy'  => $taxonomy,
			) );
		}
		wp_send_json_error( array( 'message' => $inserted->get_error_message() ) );
	}

	wp_send_json_success( array(
		'term_id'  => (int) $inserted['term_id'],
		'name'     => $term_name,
		'taxonomy' => $taxonomy,
	) );
}
add_action( 'wp_ajax_giftland_quick_add_term', 'giftland_ajax_quick_add_term' );

/**
 * Enqueue Quick Add JS Script on Product Edit Screen
 */
function giftland_admin_classification_script( $hook ) {
	if ( 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}
	$screen = get_current_screen();
	if ( ! $screen || 'giftland_product' !== $screen->post_type ) {
		return;
	}
	?>
	<script>
	jQuery(document).ready(function($) {
		$(document).on('click', '.gl-quick-add-btn', function(e) {
			e.preventDefault();
			var $btn = $(this);
			var tax = $btn.data('taxonomy');
			var $card = $btn.closest('.gl-classification-card');
			var $input = $card.find('.gl-quick-add-input');
			var termName = $.trim($input.val());
			var nonce = $('#giftland_product_meta_nonce').val();

			if (!termName) {
				$input.focus();
				return;
			}

			$btn.prop('disabled', true).text('Adding...');

			$.post(ajaxurl, {
				action: 'giftland_quick_add_term',
				taxonomy: tax,
				term_name: termName,
				nonce: nonce
			}, function(response) {
				$btn.prop('disabled', false).html('<span class="dashicons dashicons-plus-alt2" style="vertical-align: -2px; font-size: 14px; width: 14px; height: 14px;"></span> Add');
				if (response.success && response.data) {
					var termId = response.data.term_id;
					var name = response.data.name;
					var $list = $('#gl-checklist-' + tax);

					// Check if already in list
					var $existing = $list.find('input[value="' + termId + '"]');
					if ($existing.length) {
						$existing.prop('checked', true);
					} else {
						var html = '<label class="gl-term-label">' +
							'<input type="checkbox" name="gl_tax[' + tax + '][]" value="' + termId + '" checked="checked"> ' +
							'<span>' + $('<div>').text(name).html() + '</span>' +
							'</label>';
						$list.append(html);
					}
					$input.val('');
				} else {
					alert(response.data ? response.data.message : 'Error adding option');
				}
			}).fail(function() {
				$btn.prop('disabled', false).html('<span class="dashicons dashicons-plus-alt2" style="vertical-align: -2px; font-size: 14px; width: 14px; height: 14px;"></span> Add');
				alert('Connection error');
			});
		});

		// Allow Enter key to trigger Quick Add
		$(document).on('keypress', '.gl-quick-add-input', function(e) {
			if (e.which === 13) {
				e.preventDefault();
				$(this).siblings('.gl-quick-add-btn').click();
			}
		});
	});
	</script>
	<?php
}
add_action( 'admin_footer', 'giftland_admin_classification_script' );

/**
 * Admin Columns for Product CPT
 */
function giftland_product_custom_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $title ) {
		if ( $key === 'title' ) {
			$new_columns['gl_thumb'] = __( 'Image', 'giftland-thm' );
		}
		$new_columns[ $key ] = $title;
		if ( $key === 'title' ) {
			$new_columns['gl_price']      = __( 'Price', 'giftland-thm' );
			$new_columns['gl_category']   = __( 'Categories', 'giftland-thm' );
			$new_columns['gl_recipient']  = __( 'Gifts For Whom', 'giftland-thm' );
			$new_columns['gl_occasion']   = __( 'Special Occasions', 'giftland-thm' );
			$new_columns['gl_badge']      = __( 'Badge', 'giftland-thm' );
			$new_columns['gl_stock']      = __( 'Stock', 'giftland-thm' );
		}
	}
	return $new_columns;
}
add_filter( 'manage_giftland_product_posts_columns', 'giftland_product_custom_columns' );

function giftland_product_custom_column_data( $column, $post_id ) {
	switch ( $column ) {
		case 'gl_thumb':
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, array( 45, 45 ), array( 'style' => 'border-radius: 6px; object-fit: cover;' ) );
			} else {
				echo '<span style="color:#aaa;">—</span>';
			}
			break;
		case 'gl_price':
			$price     = get_post_meta( $post_id, '_giftland_price', true );
			$old_price = get_post_meta( $post_id, '_giftland_old_price', true );
			if ( $price ) {
				echo '<strong>' . esc_html( giftland_format_npr_price( $price ) ) . '</strong>';
				if ( $old_price ) {
					echo ' <del style="color:#999; font-size:12px;">' . esc_html( giftland_format_npr_price( $old_price ) ) . '</del>';
				}
			} else {
				echo '—';
			}
			break;
		case 'gl_category':
			$terms = get_the_term_list( $post_id, 'product_category', '', ', ' );
			echo ! empty( $terms ) ? $terms : '<span style="color:#aaa;">—</span>';
			break;
		case 'gl_recipient':
			$terms = get_the_term_list( $post_id, 'recipient', '', ', ' );
			echo ! empty( $terms ) ? $terms : '<span style="color:#aaa;">—</span>';
			break;
		case 'gl_occasion':
			$terms = get_the_term_list( $post_id, 'occasion', '', ', ' );
			echo ! empty( $terms ) ? $terms : '<span style="color:#aaa;">—</span>';
			break;
		case 'gl_badge':
			$badge = get_post_meta( $post_id, '_giftland_badge', true );
			echo $badge ? '<span style="background:#e11d48; color:#fff; padding:2px 8px; border-radius:4px; font-size:11px;">' . esc_html( $badge ) . '</span>' : '—';
			break;
		case 'gl_stock':
			$stock = get_post_meta( $post_id, '_giftland_stock_status', true );
			if ( $stock === 'outofstock' ) {
				echo '<span style="color:#dc2626; font-weight:600;">' . esc_html__( 'Out of Stock', 'giftland-thm' ) . '</span>';
			} else {
				echo '<span style="color:#16a34a; font-weight:600;">' . esc_html__( 'In Stock', 'giftland-thm' ) . '</span>';
			}
			break;
	}
}
add_action( 'manage_giftland_product_posts_custom_column', 'giftland_product_custom_column_data', 10, 2 );

/**
 * Add Taxonomy Filters to Admin Product List Table
 */
function giftland_filter_products_by_taxonomies( $post_type ) {
	if ( 'giftland_product' !== $post_type ) {
		return;
	}
	$taxonomies = array(
		'product_category' => __( 'All Categories', 'giftland-thm' ),
		'recipient'        => __( 'All Recipients', 'giftland-thm' ),
		'occasion'         => __( 'All Occasions', 'giftland-thm' ),
	);
	foreach ( $taxonomies as $tax_slug => $tax_label ) {
		$selected = isset( $_GET[ $tax_slug ] ) ? sanitize_text_field( $_GET[ $tax_slug ] ) : '';
		$terms    = get_terms( array( 'taxonomy' => $tax_slug, 'hide_empty' => false ) );
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			echo '<select name="' . esc_attr( $tax_slug ) . '" class="postform">';
			echo '<option value="">' . esc_html( $tax_label ) . '</option>';
			foreach ( $terms as $term ) {
				echo '<option value="' . esc_attr( $term->slug ) . '" ' . selected( $selected, $term->slug, false ) . '>' . esc_html( $term->name ) . ' (' . (int) $term->count . ')</option>';
			}
			echo '</select>';
		}
	}
}
add_action( 'restrict_manage_posts', 'giftland_filter_products_by_taxonomies' );

/**
 * Helper to format a raw price value in Nepali Rupees (Rs.)
 */
function giftland_format_npr_price( $raw_price ) {
	$stripped = str_ireplace( array( 'Rs.', 'Rs', 'NPR', '$', ',' ), '', (string) $raw_price );
	$clean    = preg_replace( '/[^0-9.]/', '', $stripped );
	if ( '' === $clean ) {
		return 'Rs. 0.00';
	}
	return 'Rs. ' . number_format( (float) $clean, 2 );
}

/**
 * Helper to fetch product price formatted in Rs.
 */
function giftland_get_product_price( $post_id ) {
	$price = get_post_meta( $post_id, '_giftland_price', true );
	if ( '' === $price || null === $price ) {
		return '';
	}
	return giftland_format_npr_price( $price );
}

/**
 * Warn admins when products are missing a price instead of showing a fake one.
 */
function giftland_admin_notice_missing_prices() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$missing = get_transient( 'giftland_missing_price_ids' );
	if ( false === $missing ) {
		$missing = get_posts(
			array(
				'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
				'post_status'    => 'publish',
				'posts_per_page' => 20,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_query'     => array(
					'relation' => 'OR',
					array(
						'key'     => '_giftland_price',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'   => '_giftland_price',
						'value' => '',
					),
				),
			)
		);
		set_transient( 'giftland_missing_price_ids', $missing, 12 * HOUR_IN_SECONDS );
	}
	if ( ! empty( $missing ) ) {
		echo '<div class="notice notice-warning"><p><strong>' . esc_html__( 'GiftLand:', 'giftland-thm' ) . '</strong> ';
		printf(
			/* translators: %d: number of products missing a price */
			esc_html__( '%d published product(s) have no price set and will show no price until updated.', 'giftland-thm' ),
			count( $missing )
		);
		echo '</p></div>';
	}
}
add_action( 'admin_notices', 'giftland_admin_notice_missing_prices' );

/**
 * Clear the missing-price notice cache when products are saved.
 */
function giftland_clear_missing_price_cache() {
	delete_transient( 'giftland_missing_price_ids' );
}
add_action( 'save_post_giftland_product', 'giftland_clear_missing_price_cache' );
add_action( 'save_post_giftland_personalized', 'giftland_clear_missing_price_cache' );

function giftland_get_product_old_price( $post_id ) {
	$old_price = get_post_meta( $post_id, '_giftland_old_price', true );
	if ( ! $old_price ) {
		return '';
	}
	return giftland_format_npr_price( $old_price );
}

/**
 * Category Image Term Meta for product_category
 */
function giftland_product_category_add_form_fields() {
	?>
	<div class="form-field term-image-wrap">
		<label for="product_category_image"><?php esc_html_e( 'Category Image URL', 'giftland-thm' ); ?></label>
		<input type="text" name="product_category_image" id="product_category_image" value="" style="width: 75%; margin-bottom: 8px;">
		<button type="button" class="button gl-upload-category-img-btn"><?php esc_html_e( 'Upload / Select Image', 'giftland-thm' ); ?></button>
		<p class="description"><?php esc_html_e( 'Upload an image or paste an image URL for this category card.', 'giftland-thm' ); ?></p>
	</div>
	<?php
}
add_action( 'product_category_add_form_fields', 'giftland_product_category_add_form_fields', 10 );

function giftland_product_category_edit_form_fields( $term ) {
	$image = get_term_meta( $term->term_id, 'product_category_image', true );
	?>
	<tr class="form-field term-image-wrap">
		<th scope="row"><label for="product_category_image"><?php esc_html_e( 'Category Image', 'giftland-thm' ); ?></label></th>
		<td>
			<div class="gl-category-img-preview" style="margin-bottom: 10px;">
				<?php if ( ! empty( $image ) ) : ?>
					<img src="<?php echo esc_url( $image ); ?>" style="max-width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd;" id="product_category_image_preview">
				<?php else : ?>
					<img src="" style="max-width: 120px; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid #ddd; display: none;" id="product_category_image_preview">
				<?php endif; ?>
			</div>
			<input type="text" name="product_category_image" id="product_category_image" value="<?php echo esc_url( $image ); ?>" style="width: 70%;">
			<button type="button" class="button gl-upload-category-img-btn"><?php esc_html_e( 'Upload / Select Image', 'giftland-thm' ); ?></button>
			<button type="button" class="button gl-remove-category-img-btn" style="<?php echo empty( $image ) ? 'display:none;' : ''; ?>"><?php esc_html_e( 'Remove', 'giftland-thm' ); ?></button>
			<p class="description"><?php esc_html_e( 'Upload an image or paste an image URL for this category card.', 'giftland-thm' ); ?></p>
		</td>
	</tr>
	<?php
}
add_action( 'product_category_edit_form_fields', 'giftland_product_category_edit_form_fields', 10 );

function giftland_save_product_category_meta( $term_id ) {
	if ( isset( $_POST['product_category_image'] ) ) {
		update_term_meta( $term_id, 'product_category_image', esc_url_raw( $_POST['product_category_image'] ) );
	}
}
add_action( 'created_product_category', 'giftland_save_product_category_meta', 10 );
add_action( 'edited_product_category', 'giftland_save_product_category_meta', 10 );

/**
 * Enqueue Media Uploader for Category Taxonomy admin screen
 */
function giftland_enqueue_term_media( $hook ) {
	if ( 'edit-tags.php' === $hook || 'term.php' === $hook ) {
		$screen = get_current_screen();
		if ( $screen && 'product_category' === $screen->taxonomy ) {
			wp_enqueue_media();
			add_action( 'admin_footer', 'giftland_term_media_inline_script' );
		}
	}
}
add_action( 'admin_enqueue_scripts', 'giftland_enqueue_term_media' );

function giftland_term_media_inline_script() {
	?>
	<script>
	jQuery(document).ready(function($) {
		var mediaUploader;
		$(document).on('click', '.gl-upload-category-img-btn', function(e) {
			e.preventDefault();
			var $btn = $(this);
			var $wrap = $btn.closest('.term-image-wrap');
			var $input = $wrap.find('#product_category_image');
			var $preview = $wrap.find('#product_category_image_preview');
			var $removeBtn = $wrap.find('.gl-remove-category-img-btn');

			mediaUploader = wp.media({
				title: 'Choose Category Image',
				button: { text: 'Use this image' },
				multiple: false
			});
			mediaUploader.on('select', function() {
				var attachment = mediaUploader.state().get('selection').first().toJSON();
				$input.val(attachment.url);
				if ($preview.length) {
					$preview.attr('src', attachment.url).show();
				}
				$removeBtn.show();
			});
			mediaUploader.open();
		});

		$(document).on('click', '.gl-remove-category-img-btn', function(e) {
			e.preventDefault();
			var $wrap = $(this).closest('.term-image-wrap');
			$wrap.find('#product_category_image').val('');
			$wrap.find('#product_category_image_preview').attr('src', '').hide();
			$(this).hide();
		});
	});
	</script>
	<?php
}

/**
 * Add "Status" Column to Product Taxonomies (Categories, Occasions, Recipients)
 */
function giftland_taxonomy_add_publish_status_column( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $title ) {
		$new_columns[ $key ] = $title;
		if ( 'slug' === $key ) {
			$new_columns['publish_status'] = __( 'Status', 'giftland-thm' );
		}
	}
	if ( ! isset( $new_columns['publish_status'] ) ) {
		$new_columns['publish_status'] = __( 'Status', 'giftland-thm' );
	}
	return $new_columns;
}
add_filter( 'manage_edit-product_category_columns', 'giftland_taxonomy_add_publish_status_column' );
add_filter( 'manage_edit-occasion_columns', 'giftland_taxonomy_add_publish_status_column' );
add_filter( 'manage_edit-recipient_columns', 'giftland_taxonomy_add_publish_status_column' );

function giftland_taxonomy_render_publish_status_column( $content, $column_name, $term_id ) {
	if ( 'publish_status' === $column_name ) {
		return '<span style="display:inline-flex; align-items:center; gap:4px; background:#10b981; color:#fff; font-size:11px; font-weight:700; padding:3px 10px; border-radius:12px;"><span class="dashicons dashicons-yes" style="font-size:14px; width:14px; height:14px; line-height:14px;"></span> ' . esc_html__( 'Published', 'giftland-thm' ) . '</span>';
	}
	return $content;
}
add_filter( 'manage_product_category_custom_column', 'giftland_taxonomy_render_publish_status_column', 10, 3 );
add_filter( 'manage_occasion_custom_column', 'giftland_taxonomy_render_publish_status_column', 10, 3 );
add_filter( 'manage_recipient_custom_column', 'giftland_taxonomy_render_publish_status_column', 10, 3 );

/**
 * WordPress Admin Publish UI & Button Enhancements
 * Ensures clear "Publish" action and notifications on taxonomy screens and post editors.
 */
function giftland_admin_publish_enhancements() {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	// Taxonomy Screens: Categories, Occasions, Recipients, FAQ Categories
	if ( 'edit-tags' === $screen->base || 'term' === $screen->base ) {
		$tax_name = '';
		if ( 'product_category' === $screen->taxonomy ) {
			$tax_name = 'Category';
		} elseif ( 'occasion' === $screen->taxonomy ) {
			$tax_name = 'Special Occasion';
		} elseif ( 'recipient' === $screen->taxonomy ) {
			$tax_name = 'Gift Recipient';
		} elseif ( 'faq_category' === $screen->taxonomy ) {
			$tax_name = 'FAQ Category';
		}

		if ( $tax_name ) {
			?>
			<style>
				/* Prominent primary Publish Button */
				#addtag input#submit, .edit-tag-actions input#submit, input#submit.button-primary {
					background: #2563eb !important;
					border-color: #1d4ed8 !important;
					color: #ffffff !important;
					font-weight: 700 !important;
					font-size: 14px !important;
					padding: 6px 22px !important;
					height: auto !important;
					border-radius: 6px !important;
					box-shadow: 0 1px 3px rgba(37, 99, 235, 0.3) !important;
					cursor: pointer !important;
					transition: all 0.15s ease-in-out !important;
				}
				#addtag input#submit:hover, input#submit.button-primary:hover {
					background: #1d4ed8 !important;
					border-color: #1e40af !important;
				}
				.gl-publish-callout {
					background: #eff6ff;
					border: 1px solid #bfdbfe;
					border-left: 4px solid #2563eb;
					padding: 12px 14px;
					border-radius: 6px;
					margin-bottom: 16px;
				}
				.gl-publish-callout h4 {
					margin: 0 0 4px;
					font-size: 13px;
					font-weight: 700;
					color: #1e40af;
					display: flex;
					align-items: center;
					gap: 6px;
				}
				.gl-publish-callout p {
					margin: 0;
					font-size: 12px;
					color: #1e3a8a;
					line-height: 1.4;
				}
				.gl-quick-publish-btn {
					margin-top: 8px;
					margin-bottom: 8px;
					display: inline-flex;
					align-items: center;
					gap: 6px;
					background: #2563eb;
					color: #fff !important;
					font-weight: 600;
					padding: 6px 16px;
					border-radius: 6px;
					text-decoration: none;
					cursor: pointer;
				}
			</style>
			<script>
			jQuery(document).ready(function($) {
				var taxName = '<?php echo esc_js( $tax_name ); ?>';
				
				// Ensure Add Form button text is "Publish Category / Occasion / Recipient"
				var $addSubmit = $('#addtag #submit');
				if ($addSubmit.length) {
					$addSubmit.val('Publish ' + taxName);

					// Inject helpful Callout banner above the form if not present
					if (!$('.gl-publish-callout').length) {
						var calloutHtml = '<div class="gl-publish-callout">' +
							'<h4><span class="dashicons dashicons-yes-alt" style="color:#2563eb;"></span> Ready to Publish to Website</h4>' +
							'<p>Enter the name below and click <strong>Publish ' + taxName + '</strong>. Published items immediately appear on your live website, filters, and product forms.</p>' +
							'</div>';
						$('#addtag').prepend(calloutHtml);
					}

					// Inject secondary top publish button next to name
					if (!$('#gl-top-publish-btn').length) {
						var $tagInput = $('#tag-name');
						if ($tagInput.length) {
							$('<button type="button" id="gl-top-publish-btn" class="button button-primary" style="margin-top:8px; background:#2563eb; font-weight:600;"><span class="dashicons dashicons-yes" style="vertical-align:middle; margin-right:4px;"></span> Publish ' + taxName + '</button>')
								.insertAfter($tagInput)
								.on('click', function(e) {
									e.preventDefault();
									$('#addtag').trigger('submit');
								});
						}
					}
				}

				// Ensure Edit Term button text is "Update & Publish"
				var $editSubmit = $('form#edittag input#submit');
				if ($editSubmit.length) {
					$editSubmit.val('Update & Publish ' + taxName);
				}
			});
			</script>
			<?php
		}
	}

	// Post Edit Screens (Gift Products, Collections, Pages)
	if ( in_array( $screen->base, array( 'post', 'post-new' ) ) ) {
		?>
		<style>
			/* High-visibility Publish Box & Button */
			#submitdiv #publish {
				background: #2563eb !important;
				border-color: #1d4ed8 !important;
				color: #ffffff !important;
				font-size: 14px !important;
				font-weight: 700 !important;
				padding: 6px 20px !important;
				height: auto !important;
				border-radius: 6px !important;
				box-shadow: 0 1px 3px rgba(37, 99, 235, 0.3) !important;
			}
			#submitdiv #publish:hover {
				background: #1d4ed8 !important;
				border-color: #1e40af !important;
			}
		</style>
		<?php
	}
}
add_action( 'admin_head', 'giftland_admin_publish_enhancements' );

/**
 * Top Admin Bar "+ New / Publish" Links
 */
function giftland_admin_bar_publish_links( $wp_admin_bar ) {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	// 1. Publish Gift Product
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-gift-product',
		'parent' => 'new-content',
		'title'  => __( 'Publish Gift Product', 'giftland-thm' ),
		'href'   => admin_url( 'post-new.php?post_type=giftland_product' ),
	) );

	// 2. Publish Category
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-category',
		'parent' => 'new-content',
		'title'  => __( 'Publish Category', 'giftland-thm' ),
		'href'   => admin_url( 'edit-tags.php?taxonomy=product_category&post_type=giftland_product' ),
	) );

	// 3. Publish Occasion
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-occasion',
		'parent' => 'new-content',
		'title'  => __( 'Publish Special Occasion', 'giftland-thm' ),
		'href'   => admin_url( 'edit-tags.php?taxonomy=occasion&post_type=giftland_product' ),
	) );

	// 4. Publish Recipient
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-recipient',
		'parent' => 'new-content',
		'title'  => __( 'Publish Gift Recipient', 'giftland-thm' ),
		'href'   => admin_url( 'edit-tags.php?taxonomy=recipient&post_type=giftland_product' ),
	) );

	// 5. Publish Collection
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-collection',
		'parent' => 'new-content',
		'title'  => __( 'Publish Shop Collection', 'giftland-thm' ),
		'href'   => admin_url( 'post-new.php?post_type=giftland_collection' ),
	) );

	// 6. Publish Contact Info
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-contact',
		'parent' => 'new-content',
		'title'  => __( 'Publish Contact Info', 'giftland-thm' ),
		'href'   => admin_url( 'admin.php?page=giftland-contact' ),
	) );

	// 7. Publish Personalized Gift
	$wp_admin_bar->add_node( array(
		'id'     => 'publish-personalized',
		'parent' => 'new-content',
		'title'  => __( 'Publish Personalized Gift', 'giftland-thm' ),
		'href'   => admin_url( 'post-new.php?post_type=giftland_product' ),
	) );
}
add_action( 'admin_bar_menu', 'giftland_admin_bar_publish_links', 80 );

/**
 * Add Personalized Gifts submenu directly under Gift Products
 */
function giftland_personalized_admin_menu() {
	add_submenu_page(
		'edit.php?post_type=giftland_product',
		__( 'Personalized Gifts', 'giftland-thm' ),
		__( 'Personalized Gifts', 'giftland-thm' ),
		'edit_posts',
		'edit.php?post_type=giftland_product&product_category=personalized'
	);
}
add_action( 'admin_menu', 'giftland_personalized_admin_menu', 20 );

/**
 * Automatically sync categories, occasions, and recipients across all products
 */
function giftland_sync_taxonomy_products_v3() {
	if ( get_option( 'giftland_taxonomy_seed_v5' ) ) {
		return;
	}

	$all_products = get_posts( array(
		'post_type'      => 'giftland_product',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	) );

	foreach ( $all_products as $p ) {
		$title_lower = strtolower( $p->post_title );

		// 1. Cakes
		if ( false !== strpos( $title_lower, 'cake' ) ) {
			wp_set_object_terms( $p->ID, 'cakes', 'product_category', true );
			wp_set_object_terms( $p->ID, array( 'birthday', 'anniversary', 'holiday' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'for-her', 'for-him', 'couples', 'coworkers' ), 'recipient', true );
		}

		// 2. Flowers & Rose
		if ( false !== strpos( $title_lower, 'flower' ) || false !== strpos( $title_lower, 'rose' ) ) {
			wp_set_object_terms( $p->ID, 'flowers', 'product_category', true );
			wp_set_object_terms( $p->ID, array( 'anniversary', 'birthday', 'holiday' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'for-her', 'couples' ), 'recipient', true );
		}

		// 3. Toys
		if ( false !== strpos( $title_lower, 'toy' ) ) {
			wp_set_object_terms( $p->ID, 'toys', 'product_category', true );
			wp_set_object_terms( $p->ID, array( 'birthday', 'baby-shower', 'holiday' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'kids', 'coworkers', 'for-him' ), 'recipient', true );
		}

		// 4. Teddy
		if ( false !== strpos( $title_lower, 'teddy' ) || false !== strpos( $title_lower, 'bear' ) ) {
			wp_set_object_terms( $p->ID, 'teddy', 'product_category', true );
			wp_set_object_terms( $p->ID, array( 'birthday', 'baby-shower', 'anniversary' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'kids', 'for-her', 'couples' ), 'recipient', true );
		}

		// 5. Cards
		if ( false !== strpos( $title_lower, 'card' ) ) {
			wp_set_object_terms( $p->ID, 'cards', 'product_category', true );
			wp_set_object_terms( $p->ID, array( 'birthday', 'anniversary', 'graduation', 'corporate', 'holiday' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'for-her', 'for-him', 'coworkers', 'couples' ), 'recipient', true );
		}

		// 6. Clock
		if ( false !== strpos( $title_lower, 'clock' ) ) {
			wp_set_object_terms( $p->ID, array( 'corporate', 'graduation', 'anniversary' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'for-him', 'coworkers' ), 'recipient', true );
		}

		// 7. Frames
		if ( false !== strpos( $title_lower, 'frame' ) ) {
			wp_set_object_terms( $p->ID, array( 'anniversary', 'graduation', 'birthday' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'couples', 'for-her', 'for-him' ), 'recipient', true );
		}

		// 8. Hamper
		if ( false !== strpos( $title_lower, 'hamper' ) ) {
			wp_set_object_terms( $p->ID, array( 'corporate', 'holiday', 'anniversary' ), 'occasion', true );
			wp_set_object_terms( $p->ID, array( 'coworkers', 'couples', 'for-him' ), 'recipient', true );
		}

		// 9. Personalized
		if ( false !== strpos( $title_lower, 'personal' ) || false !== strpos( $title_lower, 'engrav' ) || false !== strpos( $title_lower, 'monogram' ) ) {
			wp_set_object_terms( $p->ID, 'personalized', 'product_category', true );
		}
	}

	update_option( 'giftland_taxonomy_seed_v5', '1' );
}
add_action( 'init', 'giftland_sync_taxonomy_products_v3', 25 );
