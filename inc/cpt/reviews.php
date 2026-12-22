<?php
/**
 * Product Reviews & Ratings
 *
 * Stores customer reviews as a moderatable custom post type, calculates real
 * average ratings and counts for each product, and handles review submissions.
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Product Review CPT
 */
function giftland_register_review_cpt() {
	$labels = array(
		'name'               => _x( 'Product Reviews', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'      => _x( 'Product Review', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'          => __( 'Product Reviews', 'giftland-thm' ),
		'all_items'          => __( 'All Reviews', 'giftland-thm' ),
		'add_new'            => __( 'Add New', 'giftland-thm' ),
		'add_new_item'       => __( 'Add New Review', 'giftland-thm' ),
		'edit_item'          => __( 'Edit Review', 'giftland-thm' ),
		'new_item'           => __( 'New Review', 'giftland-thm' ),
		'search_items'       => __( 'Search Reviews', 'giftland-thm' ),
		'not_found'          => __( 'No reviews found', 'giftland-thm' ),
		'not_found_in_trash' => __( 'No reviews in Trash', 'giftland-thm' ),
	);

	register_post_type(
		'product_review',
		array(
			'labels'              => $labels,
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 8,
			'menu_icon'           => 'dashicons-star-filled',
			'supports'            => array( 'title', 'editor' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'has_archive'         => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'show_in_rest'        => false,
		)
	);
}
add_action( 'init', 'giftland_register_review_cpt', 0 );

/**
 * Get the product ID linked to a review.
 *
 * @param int $review_id Review post ID.
 * @return int
 */
function giftland_get_review_product_id( $review_id ) {
	return absint( get_post_meta( $review_id, '_review_product_id', true ) );
}

/**
 * Query approved reviews for a product.
 *
 * @param int $product_id Product post ID.
 * @param int $limit      Max reviews to fetch (-1 for all).
 * @return array { count:int, avg:float, review_ids:int[] }
 */
function giftland_get_product_review_summary( $product_id, $limit = -1 ) {
	$product_id = absint( $product_id );
	$summary    = array(
		'count'      => 0,
		'avg'        => 0,
		'review_ids' => array(),
	);

	if ( ! $product_id || ! post_type_exists( 'product_review' ) ) {
		return $summary;
	}

	$review_ids = get_posts(
		array(
			'post_type'      => 'product_review',
			'post_status'    => 'publish',
			'posts_per_page' => $limit,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'meta_query'     => array(
				array(
					'key'     => '_review_product_id',
					'value'   => $product_id,
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	$review_ids = is_array( $review_ids ) ? array_map( 'intval', $review_ids ) : array();
	$count      = count( $review_ids );
	$sum        = 0;

	foreach ( $review_ids as $rid ) {
		$sum += (float) get_post_meta( $rid, '_review_rating', true );
	}

	$summary['count']      = $count;
	$summary['avg']        = $count > 0 ? round( $sum / $count, 1 ) : 0;
	$summary['review_ids'] = $review_ids;

	return $summary;
}

/**
 * Recalculate and store rating / review count meta on a product.
 *
 * @param int $product_id Product post ID.
 */
function giftland_sync_product_rating_meta( $product_id ) {
	$product_id = absint( $product_id );
	if ( ! $product_id ) {
		return;
	}

	$summary = giftland_get_product_review_summary( $product_id );
	update_post_meta( $product_id, '_giftland_rating', $summary['count'] > 0 ? $summary['avg'] : '0' );
	update_post_meta( $product_id, '_giftland_reviews_count', $summary['count'] );
}

/**
 * Keep product rating meta in sync when a review is saved.
 */
function giftland_sync_review_on_save( $post_id, $post ) {
	if ( ! $post || 'product_review' !== $post->post_type || wp_is_post_revision( $post_id ) ) {
		return;
	}
	giftland_sync_product_rating_meta( giftland_get_review_product_id( $post_id ) );
}
add_action( 'save_post_product_review', 'giftland_sync_review_on_save', 20, 2 );

/**
 * Keep product rating meta in sync when a review status changes (approve, trash, untrash).
 */
function giftland_sync_review_on_status_change( $new_status, $old_status, $post ) {
	if ( ! $post || 'product_review' !== $post->post_type || $new_status === $old_status ) {
		return;
	}
	giftland_sync_product_rating_meta( giftland_get_review_product_id( $post->ID ) );
}
add_action( 'transition_post_status', 'giftland_sync_review_on_status_change', 20, 3 );

/**
 * One-time cleanup: replace legacy hardcoded rating / review-count meta with
 * values calculated from actual approved reviews.
 */
function giftland_maybe_sync_all_product_ratings() {
	if ( '1' === get_option( 'giftland_reviews_meta_synced_v1' ) ) {
		return;
	}
	if ( ! post_type_exists( 'giftland_product' ) ) {
		return;
	}

	$product_ids = get_posts(
		array(
			'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
		)
	);

	foreach ( $product_ids as $pid ) {
		giftland_sync_product_rating_meta( $pid );
	}

	update_option( 'giftland_reviews_meta_synced_v1', '1' );
}
add_action( 'init', 'giftland_maybe_sync_all_product_ratings', 99 );

/**
 * Render star icons for a given rating (0 - 5).
 *
 * @param float $rating Rating value.
 * @return string HTML.
 */
function giftland_render_star_rating( $rating ) {
	$rating = max( 0, min( 5, (float) $rating ) );
	$html   = '<span class="gl-stars" aria-label="' . esc_attr( sprintf( __( 'Rated %.1f out of 5', 'giftland-thm' ), $rating ) ) . '">';

	for ( $i = 1; $i <= 5; $i++ ) {
		if ( $rating >= $i - 0.25 ) {
			$class = 'bi-star-fill';
		} elseif ( $rating >= $i - 0.75 ) {
			$class = 'bi-star-half';
		} else {
			$class = 'bi-star';
		}
		$html .= '<i class="bi ' . esc_attr( $class ) . '"></i>';
	}

	$html .= '</span>';
	return $html;
}

/**
 * Check whether an email belongs to a customer who has placed an order.
 *
 * @param string $email Customer email.
 * @return bool
 */
function giftland_is_verified_buyer_email( $email ) {
	$email = sanitize_email( $email );
	if ( ! $email ) {
		return false;
	}

	$orders = get_posts(
		array(
			'post_type'      => 'gift_order',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array(
					'key'     => '_customer_email',
					'value'   => $email,
					'compare' => '=',
				),
			),
		)
	);

	return ! empty( $orders );
}

/**
 * Admin Columns for Product Reviews
 */
function giftland_review_custom_columns( $columns ) {
	return array(
		'cb'          => '<input type="checkbox" />',
		'title'       => __( 'Review', 'giftland-thm' ),
		'gl_product'  => __( 'Product', 'giftland-thm' ),
		'gl_rating'   => __( 'Rating', 'giftland-thm' ),
		'gl_author'   => __( 'Reviewer', 'giftland-thm' ),
		'gl_verified' => __( 'Verified Buyer', 'giftland-thm' ),
		'date'        => __( 'Submitted', 'giftland-thm' ),
	);
}
add_filter( 'manage_product_review_posts_columns', 'giftland_review_custom_columns' );

function giftland_review_custom_column_data( $column, $post_id ) {
	switch ( $column ) {
		case 'gl_product':
			$pid = giftland_get_review_product_id( $post_id );
			if ( $pid ) {
				echo '<a href="' . esc_url( get_edit_post_link( $pid ) ) . '"><strong>' . esc_html( get_the_title( $pid ) ) . '</strong></a>';
			} else {
				echo '&mdash;';
			}
			break;
		case 'gl_rating':
			$rating = absint( get_post_meta( $post_id, '_review_rating', true ) );
			echo esc_html( $rating . ' / 5' );
			break;
		case 'gl_author':
			$name  = get_post_meta( $post_id, '_review_author_name', true );
			$email = get_post_meta( $post_id, '_review_author_email', true );
			echo esc_html( $name ? $name : 'Anonymous' );
			if ( $email ) {
				echo '<br><small style="color:#777;">' . esc_html( $email ) . '</small>';
			}
			break;
		case 'gl_verified':
			echo get_post_meta( $post_id, '_review_verified', true ) ? '<span style="color:#16a34a; font-weight:600;">Yes</span>' : '&mdash;';
			break;
	}
}
add_action( 'manage_product_review_posts_custom_column', 'giftland_review_custom_column_data', 10, 2 );

/**
 * Review Details Meta Box
 */
function giftland_add_review_metabox() {
	add_meta_box(
		'giftland_review_details_mb',
		__( 'Review Details', 'giftland-thm' ),
		'giftland_render_review_metabox',
		'product_review',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'giftland_add_review_metabox' );

function giftland_render_review_metabox( $post ) {
	wp_nonce_field( 'giftland_review_meta_save', 'giftland_review_meta_nonce' );

	$product_id = giftland_get_review_product_id( $post->ID );
	$rating     = absint( get_post_meta( $post->ID, '_review_rating', true ) );
	$name       = get_post_meta( $post->ID, '_review_author_name', true );
	$email      = get_post_meta( $post->ID, '_review_author_email', true );
	$verified   = (bool) get_post_meta( $post->ID, '_review_verified', true );
	?>
	<p>
		<label for="gl_review_product_id"><strong><?php esc_html_e( 'Product', 'giftland-thm' ); ?></strong></label><br>
		<select id="gl_review_product_id" name="gl_review_product_id" style="width:100%;">
			<option value=""><?php esc_html_e( '— Select product —', 'giftland-thm' ); ?></option>
			<?php
			$products = get_posts(
				array(
					'post_type'      => array( 'giftland_product', 'giftland_personalized' ),
					'post_status'    => 'publish',
					'posts_per_page' => 300,
					'orderby'        => 'title',
					'order'          => 'ASC',
				)
			);
			foreach ( $products as $product ) :
				?>
				<option value="<?php echo esc_attr( $product->ID ); ?>" <?php selected( $product_id, $product->ID ); ?>><?php echo esc_html( $product->post_title ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="gl_review_rating"><strong><?php esc_html_e( 'Rating (1-5)', 'giftland-thm' ); ?></strong></label><br>
		<input type="number" id="gl_review_rating" name="gl_review_rating" min="1" max="5" value="<?php echo esc_attr( $rating ? $rating : 5 ); ?>" style="width:100%;">
	</p>
	<p>
		<label for="gl_review_author_name"><strong><?php esc_html_e( 'Reviewer Name', 'giftland-thm' ); ?></strong></label><br>
		<input type="text" id="gl_review_author_name" name="gl_review_author_name" value="<?php echo esc_attr( $name ); ?>" style="width:100%;">
	</p>
	<p>
		<label for="gl_review_author_email"><strong><?php esc_html_e( 'Reviewer Email', 'giftland-thm' ); ?></strong></label><br>
		<input type="email" id="gl_review_author_email" name="gl_review_author_email" value="<?php echo esc_attr( $email ); ?>" style="width:100%;">
	</p>
	<p>
		<label>
			<input type="checkbox" name="gl_review_verified" value="1" <?php checked( $verified ); ?>>
			<?php esc_html_e( 'Verified Buyer', 'giftland-thm' ); ?>
		</label>
	</p>
	<?php
}

function giftland_save_review_metabox( $post_id ) {
	if ( ! isset( $_POST['giftland_review_meta_nonce'] ) || ! wp_verify_nonce( $_POST['giftland_review_meta_nonce'], 'giftland_review_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$product_id = isset( $_POST['gl_review_product_id'] ) ? absint( $_POST['gl_review_product_id'] ) : 0;
	$rating     = isset( $_POST['gl_review_rating'] ) ? min( 5, max( 1, absint( $_POST['gl_review_rating'] ) ) ) : 5;
	$name       = isset( $_POST['gl_review_author_name'] ) ? sanitize_text_field( wp_unslash( $_POST['gl_review_author_name'] ) ) : '';
	$email      = isset( $_POST['gl_review_author_email'] ) ? sanitize_email( wp_unslash( $_POST['gl_review_author_email'] ) ) : '';
	$verified   = isset( $_POST['gl_review_verified'] ) ? 1 : 0;

	$old_product_id = giftland_get_review_product_id( $post_id );

	if ( $product_id ) {
		update_post_meta( $post_id, '_review_product_id', $product_id );
	}
	update_post_meta( $post_id, '_review_rating', $rating );
	update_post_meta( $post_id, '_review_author_name', $name );
	update_post_meta( $post_id, '_review_author_email', $email );
	update_post_meta( $post_id, '_review_verified', $verified );

	if ( $old_product_id && (int) $old_product_id !== (int) $product_id ) {
		giftland_sync_product_rating_meta( $old_product_id );
	}
	if ( $product_id ) {
		giftland_sync_product_rating_meta( $product_id );
	}
}
add_action( 'save_post_product_review', 'giftland_save_review_metabox', 10 );

/**
 * Validate and store a review submission.
 *
 * @param array $data Unsanitized input.
 * @return array|WP_Error Array with message/pending on success, WP_Error on failure.
 */
function giftland_process_review_submission( $data ) {
	// Honeypot check.
	if ( ! empty( $data['website'] ) ) {
		return new WP_Error( 'review_spam', __( 'Your review could not be submitted.', 'giftland-thm' ) );
	}

	if ( ! giftland_rate_limit( 'submit_review', 5, 15 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error( 'review_rate_limit', __( 'Too many review attempts. Please wait a few minutes and try again.', 'giftland-thm' ), array( 'status' => 429 ) );
	}

	$product_id   = isset( $data['product_id'] ) ? absint( $data['product_id'] ) : 0;
	$rating       = isset( $data['rating'] ) ? absint( $data['rating'] ) : 0;
	$author_name  = isset( $data['author_name'] ) ? sanitize_text_field( wp_unslash( $data['author_name'] ) ) : '';
	$author_email = isset( $data['author_email'] ) ? sanitize_email( wp_unslash( $data['author_email'] ) ) : '';
	$review_title = isset( $data['review_title'] ) ? sanitize_text_field( wp_unslash( $data['review_title'] ) ) : '';
	$review_body  = isset( $data['review_content'] ) ? sanitize_textarea_field( wp_unslash( $data['review_content'] ) ) : '';

	$allowed_types = array( 'giftland_product', 'giftland_personalized' );
	if ( ! $product_id || ! in_array( get_post_type( $product_id ), $allowed_types, true ) ) {
		return new WP_Error( 'review_product', __( 'Invalid product for this review.', 'giftland-thm' ) );
	}
	if ( $rating < 1 || $rating > 5 ) {
		return new WP_Error( 'review_rating', __( 'Please select a star rating from 1 to 5.', 'giftland-thm' ) );
	}
	if ( '' === $author_name ) {
		return new WP_Error( 'review_name', __( 'Please enter your name.', 'giftland-thm' ) );
	}
	if ( ! is_email( $author_email ) ) {
		return new WP_Error( 'review_email', __( 'Please enter a valid email address.', 'giftland-thm' ) );
	}

	$body_length = function_exists( 'mb_strlen' ) ? mb_strlen( $review_body ) : strlen( $review_body );
	if ( $body_length < 10 ) {
		return new WP_Error( 'review_short', __( 'Please write at least 10 characters in your review.', 'giftland-thm' ) );
	}
	if ( $body_length > 3000 ) {
		return new WP_Error( 'review_long', __( 'Your review is too long. Please keep it under 3,000 characters.', 'giftland-thm' ) );
	}

	// Prevent duplicate reviews from the same email for the same product.
	$duplicate = get_posts(
		array(
			'post_type'      => 'product_review',
			'post_status'    => array( 'pending', 'publish' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'     => '_review_product_id',
					'value'   => $product_id,
					'compare' => '=',
					'type'    => 'NUMERIC',
				),
				array(
					'key'     => '_review_author_email',
					'value'   => $author_email,
					'compare' => '=',
				),
			),
		)
	);

	if ( ! empty( $duplicate ) ) {
		return new WP_Error( 'review_duplicate', __( 'You have already submitted a review for this product.', 'giftland-thm' ) );
	}

	$verified = function_exists( 'giftland_is_verified_buyer_email' ) ? giftland_is_verified_buyer_email( $author_email ) : false;

	$review_id = wp_insert_post(
		array(
			'post_type'    => 'product_review',
			'post_status'  => 'pending',
			'post_title'   => $review_title ? $review_title : sprintf( 'Review by %s', $author_name ),
			'post_content' => $review_body,
			'post_author'  => 0,
		),
		true
	);

	if ( is_wp_error( $review_id ) || ! $review_id ) {
		return new WP_Error( 'review_save', __( 'Your review could not be saved. Please try again.', 'giftland-thm' ) );
	}

	update_post_meta( $review_id, '_review_product_id', $product_id );
	update_post_meta( $review_id, '_review_rating', $rating );
	update_post_meta( $review_id, '_review_author_name', $author_name );
	update_post_meta( $review_id, '_review_author_email', $author_email );
	update_post_meta( $review_id, '_review_verified', $verified ? 1 : 0 );

	// Notify the store admin about the new review awaiting moderation.
	$product_title = get_the_title( $product_id );
	$admin_email   = apply_filters( 'giftland_review_notification_email', get_option( 'admin_email' ) );
	if ( $admin_email ) {
		$subject = sprintf(
			/* translators: %s: product name */
			__( 'New review awaiting moderation: %s', 'giftland-thm' ),
			$product_title
		);
		$message = sprintf(
			/* translators: 1: reviewer name, 2: reviewer email, 3: rating, 4: product name, 5: review text, 6: admin URL */
			__( "A new review has been submitted for \"%4\$s\".\n\nReviewer: %1\$s (%2\$s)\nRating: %3\$d/5\n\nReview:\n%5\$s\n\nApprove or moderate: %6\$s", 'giftland-thm' ),
			$author_name,
			$author_email,
			$rating,
			$product_title,
			$review_body,
			admin_url( 'post.php?post=' . $review_id . '&action=edit' )
		);
		wp_mail( $admin_email, $subject, $message );
	}

	return array(
		'message' => __( 'Thank you! Your review has been submitted and will appear once it is approved.', 'giftland-thm' ),
		'pending' => true,
		'id'      => $review_id,
	);
}

/**
 * Handle Review Submission via AJAX.
 */
function giftland_ajax_submit_review() {
	check_ajax_referer( 'giftland_review_nonce', 'security' );

	$result = giftland_process_review_submission( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above.
	if ( is_wp_error( $result ) ) {
		$data   = $result->get_error_data();
		$status = ( is_array( $data ) && ! empty( $data['status'] ) ) ? (int) $data['status'] : 200;
		wp_send_json_error( array( 'message' => $result->get_error_message() ), $status );
	}

	wp_send_json_success( $result );
}
add_action( 'wp_ajax_giftland_submit_review', 'giftland_ajax_submit_review' );
add_action( 'wp_ajax_nopriv_giftland_submit_review', 'giftland_ajax_submit_review' );

/**
 * Non-JavaScript fallback for the review form. Redirects back to the product
 * with a status code so the template can show a notice.
 */
function giftland_handle_review_post() {
	if ( empty( $_POST['gl_review_submit'] ) || ! is_singular( array( 'giftland_product', 'giftland_personalized' ) ) ) {
		return;
	}
	$nonce = isset( $_POST['security'] ) ? sanitize_text_field( wp_unslash( $_POST['security'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'giftland_review_nonce' ) ) {
		wp_safe_redirect( add_query_arg( 'review_status', 'error', get_permalink() ) . '#writeReview' );
		exit;
	}

	$result = giftland_process_review_submission( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- verified above.
	$status = is_wp_error( $result ) ? 'error' : 'success';
	wp_safe_redirect( add_query_arg( 'review_status', $status, get_permalink() ) . '#writeReview' );
	exit;
}
add_action( 'template_redirect', 'giftland_handle_review_post' );
