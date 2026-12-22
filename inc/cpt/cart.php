<?php
/**
 * Cart & Orders Custom Post Type
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Orders CPT
 */
function giftland_register_order_cpt() {
	$labels = array(
		'name'                  => _x( 'Gift Orders', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'         => _x( 'Gift Order', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'             => __( 'Gift Orders', 'giftland-thm' ),
		'name_admin_bar'        => __( 'Order', 'giftland-thm' ),
		'all_items'             => __( 'All Orders', 'giftland-thm' ),
		'add_new_item'          => __( 'Add New Order', 'giftland-thm' ),
		'add_new'               => __( 'Add New', 'giftland-thm' ),
		'new_item'              => __( 'New Order', 'giftland-thm' ),
		'edit_item'             => __( 'View / Edit Order', 'giftland-thm' ),
		'search_items'          => __( 'Search Orders', 'giftland-thm' ),
		'not_found'             => __( 'No orders found', 'giftland-thm' ),
		'not_found_in_trash'    => __( 'No orders in Trash', 'giftland-thm' ),
	);

	$args = array(
		'label'                 => __( 'Gift Order', 'giftland-thm' ),
		'description'           => __( 'Customer gift checkout orders', 'giftland-thm' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'custom-fields' ),
		'hierarchical'          => false,
		'public'                => false,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 7,
		'menu_icon'             => 'dashicons-cart',
		'show_in_admin_bar'     => false,
		'show_in_nav_menus'     => false,
		'can_export'            => true,
		'has_archive'           => false,
		'exclude_from_search'   => true,
		'publicly_queryable'    => false,
		'capability_type'       => 'post',
		'show_in_rest'          => false,
	);

	register_post_type( 'gift_order', $args );
}
add_action( 'init', 'giftland_register_order_cpt', 0 );

/**
 * Add Order Details Meta Box
 */
function giftland_add_order_metaboxes() {
	add_meta_box(
		'giftland_order_details_mb',
		__( 'Order Information & Customer Details', 'giftland-thm' ),
		'giftland_render_order_metabox',
		'gift_order',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'giftland_add_order_metaboxes' );

function giftland_render_order_metabox( $post ) {
	$customer_name   = get_post_meta( $post->ID, '_customer_name', true );
	$customer_email  = get_post_meta( $post->ID, '_customer_email', true );
	$customer_phone  = get_post_meta( $post->ID, '_customer_phone', true );
	$delivery_city   = get_post_meta( $post->ID, '_delivery_city', true );
	$shipping_addr   = get_post_meta( $post->ID, '_shipping_address', true );
	$gift_message    = get_post_meta( $post->ID, '_gift_card_message', true );
	$order_total     = get_post_meta( $post->ID, '_order_total', true );
	$order_status    = get_post_meta( $post->ID, '_order_status', true );
	$order_items     = get_post_meta( $post->ID, '_order_items_summary', true );
	$order_number    = get_post_meta( $post->ID, '_order_number', true );

	if ( empty( $order_status ) ) {
		$order_status = 'Pending';
	}
	?>
	<table class="form-table">
		<tr>
			<th><label>Order Number:</label></th>
			<td><strong><?php echo esc_html( $order_number ? $order_number : '#' . $post->ID ); ?></strong></td>
		</tr>
		<tr>
			<th><label>Order Status:</label></th>
			<td>
				<select name="_order_status">
					<option value="Pending" <?php selected( $order_status, 'Pending' ); ?>>Pending</option>
					<option value="Processing" <?php selected( $order_status, 'Processing' ); ?>>Processing (Gift Assembling)</option>
					<option value="Dispatched" <?php selected( $order_status, 'Dispatched' ); ?>>Dispatched / In Transit</option>
					<option value="Delivered" <?php selected( $order_status, 'Delivered' ); ?>>Delivered</option>
					<option value="Cancelled" <?php selected( $order_status, 'Cancelled' ); ?>>Cancelled</option>
				</select>
			</td>
		</tr>
		<tr>
			<th><label>Customer Name:</label></th>
			<td><input type="text" name="_customer_name" value="<?php echo esc_attr( $customer_name ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label>Customer Email:</label></th>
			<td><input type="email" name="_customer_email" value="<?php echo esc_attr( $customer_email ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label>Phone Number:</label></th>
			<td><input type="text" name="_customer_phone" value="<?php echo esc_attr( $customer_phone ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label>Delivery City / Country:</label></th>
			<td><input type="text" name="_delivery_city" value="<?php echo esc_attr( $delivery_city ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label>Delivery Address:</label></th>
			<td><textarea name="_shipping_address" rows="3" class="large-text"><?php echo esc_textarea( $shipping_addr ); ?></textarea></td>
		</tr>
		<tr>
			<th><label>Gift Greeting Card Note:</label></th>
			<td><textarea name="_gift_card_message" rows="3" class="large-text" readonly style="background:#f9f9f9;"><?php echo esc_textarea( $gift_message ); ?></textarea></td>
		</tr>
		<tr>
			<th><label>Order Total Amount:</label></th>
			<td><input type="text" name="_order_total" value="<?php echo esc_attr( $order_total ); ?>" class="regular-text"></td>
		</tr>
		<tr>
			<th><label>Items Summary:</label></th>
			<td><textarea name="_order_items_summary" rows="5" class="large-text" readonly style="background:#f9f9f9;"><?php echo esc_textarea( $order_items ); ?></textarea></td>
		</tr>
	</table>
	<?php
}

function giftland_save_order_metabox( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( '_order_status', '_customer_name', '_customer_email', '_customer_phone', '_delivery_city', '_shipping_address', '_order_total' );
	foreach ( $fields as $f ) {
		if ( isset( $_POST[ $f ] ) ) {
			update_post_meta( $post_id, $f, sanitize_text_field( $_POST[ $f ] ) );
		}
	}
}
add_action( 'save_post_gift_order', 'giftland_save_order_metabox' );

/**
 * Admin Columns for Orders
 */
function giftland_order_custom_columns( $columns ) {
	return array(
		'cb'         => '<input type="checkbox" />',
		'title'      => __( 'Order #', 'giftland-thm' ),
		'customer'   => __( 'Customer', 'giftland-thm' ),
		'total'      => __( 'Total', 'giftland-thm' ),
		'status'     => __( 'Status', 'giftland-thm' ),
		'date'       => __( 'Date', 'giftland-thm' ),
	);
}
add_filter( 'manage_gift_order_posts_columns', 'giftland_order_custom_columns' );

function giftland_order_custom_column_data( $column, $post_id ) {
	switch ( $column ) {
		case 'customer':
			$name  = get_post_meta( $post_id, '_customer_name', true );
			$email = get_post_meta( $post_id, '_customer_email', true );
			echo '<strong>' . esc_html( $name ? $name : 'Guest' ) . '</strong><br><small style="color:#777;">' . esc_html( $email ) . '</small>';
			break;
		case 'total':
			$total = get_post_meta( $post_id, '_order_total', true );
			echo '<span style="font-weight:700; color:#e11d48;">' . ( $total ? esc_html( $total ) : 'Rs. 0.00' ) . '</span>';
			break;
		case 'status':
			$status = get_post_meta( $post_id, '_order_status', true );
			$bg = '#e0e7ff'; $color = '#4338ca';
			if ( $status === 'Delivered' ) { $bg = '#dcfce7'; $color = '#15803d'; }
			if ( $status === 'Processing' ) { $bg = '#fef3c7'; $color = '#b45309'; }
			if ( $status === 'Cancelled' ) { $bg = '#fee2e2'; $color = '#b91c1c'; }
			echo '<span style="background:' . $bg . '; color:' . $color . '; padding:3px 10px; border-radius:12px; font-weight:600; font-size:12px;">' . esc_html( $status ? $status : 'Pending' ) . '</span>';
			break;
	}
}
add_action( 'manage_gift_order_posts_custom_column', 'giftland_order_custom_column_data', 10, 2 );

/**
 * Generate a unique human-readable order number.
 *
 * @return string
 */
function giftland_generate_order_number() {
	$prefix = 'GL-' . gmdate( 'ymd' ) . '-';
	do {
		$number = $prefix . wp_rand( 1000, 9999 );
		$exists = get_posts(
			array(
				'post_type'      => 'gift_order',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => '_order_number',
				'meta_value'     => $number,
			)
		);
	} while ( ! empty( $exists ) );

	return $number;
}

/**
 * Get the display order number for an order.
 *
 * @param int $order_id Order post ID.
 * @return string
 */
function giftland_get_order_number( $order_id ) {
	$number = get_post_meta( $order_id, '_order_number', true );
	return $number ? $number : '#' . absint( $order_id );
}

/**
 * Format an amount for order storage.
 *
 * @param float $amount Amount.
 * @return string
 */
function giftland_format_order_amount( $amount ) {
	if ( function_exists( 'giftland_format_npr_price' ) ) {
		return giftland_format_npr_price( $amount );
	}
	return 'Rs. ' . number_format( (float) $amount, 2 );
}

/**
 * Sanitize a personalization payload.
 *
 * @param mixed $raw Raw payload.
 * @return array
 */
function giftland_sanitize_personalization( $raw ) {
	if ( ! is_array( $raw ) ) {
		return array();
	}
	return array(
		'recipient' => isset( $raw['recipient'] ) ? sanitize_text_field( wp_unslash( $raw['recipient'] ) ) : '',
		'message'   => isset( $raw['message'] ) ? sanitize_textarea_field( wp_unslash( $raw['message'] ) ) : '',
		'ribbon'    => isset( $raw['ribbon'] ) ? sanitize_text_field( wp_unslash( $raw['ribbon'] ) ) : '',
	);
}

/**
 * Validate and price the cart payload sent by the browser.
 *
 * @param string $json Raw JSON payload.
 * @return array|WP_Error
 */
function giftland_build_order_from_cart( $json ) {
	$items = json_decode( (string) $json, true );
	if ( ! is_array( $items ) || empty( $items ) ) {
		return new WP_Error( 'giftland_empty_cart', __( 'Your cart is empty. Please add a gift before checking out.', 'giftland-thm' ) );
	}

	$allowed_types = array( 'giftland_product', 'giftland_personalized' );
	$lines         = array();
	$stored_items  = array();
	$subtotal      = 0.0;

	foreach ( $items as $item ) {
		$product_id = isset( $item['id'] ) ? absint( $item['id'] ) : 0;
		$qty        = isset( $item['qty'] ) ? absint( $item['qty'] ) : 0;
		$qty        = max( 1, min( 99, $qty ) );

		if ( ! $product_id || ! in_array( get_post_type( $product_id ), $allowed_types, true ) || 'publish' !== get_post_status( $product_id ) ) {
			return new WP_Error( 'giftland_invalid_item', __( 'One of the items in your cart is no longer available. Please refresh the page and try again.', 'giftland-thm' ) );
		}

		$price_raw = get_post_meta( $product_id, '_giftland_price', true );
		if ( '' === $price_raw || null === $price_raw ) {
			return new WP_Error( 'giftland_missing_price', __( 'One of the items in your cart does not have a valid price. Please contact us for help.', 'giftland-thm' ) );
		}

		$price      = (float) preg_replace( '/[^0-9.]/', '', str_ireplace( array( 'Rs.', 'Rs', 'NPR', '$', ',' ), '', (string) $price_raw ) );
		$line_total = $price * $qty;
		$subtotal  += $line_total;

		$personalization = giftland_sanitize_personalization( $item['personalization'] ?? array() );
		$title           = get_the_title( $product_id );
		$line            = $title . ' x' . $qty . ' — ' . giftland_format_order_amount( $line_total );

		if ( ! empty( $personalization['recipient'] ) ) {
			$line .= ' | Tag: ' . $personalization['recipient'];
		}
		if ( ! empty( $personalization['message'] ) ) {
			$line .= ' | Card: ' . $personalization['message'];
		}
		if ( ! empty( $personalization['ribbon'] ) ) {
			$line .= ' | Ribbon: ' . $personalization['ribbon'];
		}

		$lines[]        = '• ' . $line;
		$stored_items[] = array(
			'id'              => $product_id,
			'title'           => $title,
			'qty'             => $qty,
			'price'           => $price,
			'line_total'      => $line_total,
			'personalization' => $personalization,
		);
	}

	$coupon_code = isset( $_POST['coupon_code'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) : '';
	$discount    = 0.0;
	if ( '' !== $coupon_code ) {
		$coupon = giftland_get_coupon( $coupon_code );
		if ( ! $coupon ) {
			return new WP_Error( 'giftland_invalid_coupon', __( 'The coupon code is not valid. Please remove it and try again.', 'giftland-thm' ) );
		}
		$discount = giftland_get_coupon_discount( $coupon_code, $subtotal );
	}

	$shipping = giftland_calculate_shipping( $subtotal );
	$total    = max( 0, $subtotal - $discount + $shipping );

	return array(
		'items'       => $stored_items,
		'summary'     => implode( "\n", $lines ),
		'subtotal'    => $subtotal,
		'discount'    => $discount,
		'shipping'    => $shipping,
		'total'       => $total,
		'coupon_code' => $discount > 0 ? strtoupper( $coupon_code ) : '',
	);
}

/**
 * Handle Order Submission via AJAX.
 */
function giftland_ajax_submit_order() {
	check_ajax_referer( 'giftland_order_nonce', 'security' );

	if ( ! giftland_rate_limit( 'submit_order', 10, HOUR_IN_SECONDS ) ) {
		giftland_rate_limit_error();
	}
	if ( giftland_is_spam_submission( 'company' ) ) {
		wp_send_json_error( array( 'message' => __( 'Your order could not be submitted. Please try again.', 'giftland-thm' ) ) );
	}

	$name    = isset( $_POST['customer_name'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_name'] ) ) : '';
	$email   = isset( $_POST['customer_email'] ) ? sanitize_email( wp_unslash( $_POST['customer_email'] ) ) : '';
	$phone   = isset( $_POST['customer_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['customer_phone'] ) ) : '';
	$city    = isset( $_POST['delivery_city'] ) ? sanitize_text_field( wp_unslash( $_POST['delivery_city'] ) ) : '';
	$address = isset( $_POST['customer_address'] ) ? sanitize_textarea_field( wp_unslash( $_POST['customer_address'] ) ) : '';
	$message = isset( $_POST['gift_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['gift_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === $phone || '' === $address ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name, a valid email, phone number and delivery address.', 'giftland-thm' ) ), 422 );
	}

	$cart_json = isset( $_POST['order_cart_json'] ) ? wp_unslash( $_POST['order_cart_json'] ) : '';
	$order     = giftland_build_order_from_cart( $cart_json );
	if ( is_wp_error( $order ) ) {
		wp_send_json_error( array( 'message' => $order->get_error_message() ), 422 );
	}

	$order_number = giftland_generate_order_number();
	$order_title  = 'Order #' . $order_number . ' - ' . $name;

	$order_id = wp_insert_post(
		array(
			'post_title'  => $order_title,
			'post_type'   => 'gift_order',
			'post_status' => 'publish',
		)
	);

	if ( is_wp_error( $order_id ) || ! $order_id ) {
		wp_send_json_error( array( 'message' => __( 'Could not process order. Please try again.', 'giftland-thm' ) ) );
	}

	update_post_meta( $order_id, '_order_number', $order_number );
	update_post_meta( $order_id, '_customer_name', $name );
	update_post_meta( $order_id, '_customer_email', $email );
	update_post_meta( $order_id, '_customer_phone', $phone );
	update_post_meta( $order_id, '_delivery_city', $city );
	update_post_meta( $order_id, '_shipping_address', $address );
	update_post_meta( $order_id, '_gift_card_message', $message );
	update_post_meta( $order_id, '_order_total', giftland_format_order_amount( $order['total'] ) );
	update_post_meta( $order_id, '_order_subtotal', giftland_format_order_amount( $order['subtotal'] ) );
	update_post_meta( $order_id, '_order_discount', giftland_format_order_amount( $order['discount'] ) );
	update_post_meta( $order_id, '_order_shipping', giftland_format_order_amount( $order['shipping'] ) );
	update_post_meta( $order_id, '_order_coupon', $order['coupon_code'] );
	update_post_meta( $order_id, '_order_items_summary', $order['summary'] );
	update_post_meta( $order_id, '_order_items_json', wp_json_encode( $order['items'] ) );
	update_post_meta( $order_id, '_order_status', 'Pending' );

	// Notify store admin by email.
	$admin_email = apply_filters( 'giftland_order_notification_email', get_option( 'admin_email' ) );
	if ( $admin_email ) {
		$mail_subject = sprintf(
			/* translators: 1: order number, 2: customer name */
			__( 'New gift order %1$s from %2$s', 'giftland-thm' ),
			$order_number,
			$name
		);
		$mail_body = sprintf(
			/* translators: 1: order number, 2: name, 3: email, 4: phone, 5: city, 6: address, 7: message, 8: items, 9: total, 10: admin link */
			__(
				"New gift order received.\n\nOrder: %1\$s\nCustomer: %2\$s\nEmail: %3\$s\nPhone: %4\$s\nCity/Country: %5\$s\nAddress: %6\$s\nGift Message: %7\$s\n\nItems:\n%8\$s\n\nTotal: %9\$s\n\nManage order: %10\$s",
				'giftland-thm'
			),
			$order_number,
			$name,
			$email,
			$phone,
			$city,
			$address,
			$message,
			$order['summary'],
			giftland_format_order_amount( $order['total'] ),
			admin_url( 'post.php?post=' . $order_id . '&action=edit' )
		);
		wp_mail( $admin_email, $mail_subject, $mail_body );
	}

	wp_send_json_success(
		array(
			'order_id'     => $order_id,
			'order_number' => $order_number,
			'status'       => 'Pending',
			'total'        => giftland_format_order_amount( $order['total'] ),
			'message'      => __( 'Thank you! Your gift order has been received. Send the WhatsApp message to confirm delivery details.', 'giftland-thm' ),
		)
	);
}
add_action( 'wp_ajax_giftland_submit_order', 'giftland_ajax_submit_order' );
add_action( 'wp_ajax_nopriv_giftland_submit_order', 'giftland_ajax_submit_order' );

/**
 * Validate a coupon code (server-side source of truth).
 */
function giftland_ajax_validate_coupon() {
	check_ajax_referer( 'giftland_coupon_nonce', 'security' );

	if ( ! giftland_rate_limit( 'validate_coupon', 30, 10 * MINUTE_IN_SECONDS ) ) {
		giftland_rate_limit_error();
	}

	$code = isset( $_POST['coupon_code'] ) ? sanitize_text_field( wp_unslash( $_POST['coupon_code'] ) ) : '';
	$coupon = giftland_get_coupon( $code );
	if ( ! $coupon ) {
		wp_send_json_error( array( 'message' => __( 'Invalid coupon code.', 'giftland-thm' ) ), 404 );
	}

	$rate = 'percent' === $coupon['type'] ? ( (float) $coupon['amount'] / 100 ) : 0;
	wp_send_json_success(
		array(
			'code'          => strtoupper( $code ),
			'label'         => $coupon['label'],
			'discount_rate' => $rate,
		)
	);
}
add_action( 'wp_ajax_giftland_validate_coupon', 'giftland_ajax_validate_coupon' );
add_action( 'wp_ajax_nopriv_giftland_validate_coupon', 'giftland_ajax_validate_coupon' );

/**
 * Look up an order by number + email.
 */
function giftland_ajax_track_order() {
	check_ajax_referer( 'giftland_track_nonce', 'security' );

	if ( ! giftland_rate_limit( 'track_order', 12, 10 * MINUTE_IN_SECONDS ) ) {
		giftland_rate_limit_error();
	}

	$number = isset( $_POST['order_number'] ) ? sanitize_text_field( wp_unslash( $_POST['order_number'] ) ) : '';
	$email  = isset( $_POST['order_email'] ) ? sanitize_email( wp_unslash( $_POST['order_email'] ) ) : '';

	if ( '' === $number || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter your order number and the email used at checkout.', 'giftland-thm' ) ), 422 );
	}

	$orders = get_posts(
		array(
			'post_type'      => 'gift_order',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => array(
				'relation' => 'AND',
				array(
					'key'   => '_order_number',
					'value' => $number,
				),
				array(
					'key'   => '_customer_email',
					'value' => $email,
				),
			),
		)
	);

	if ( empty( $orders ) ) {
		wp_send_json_error( array( 'message' => __( 'No order was found with those details. Please check the order number and email address.', 'giftland-thm' ) ), 404 );
	}

	$order_id = (int) $orders[0];
	$status   = get_post_meta( $order_id, '_order_status', true ) ?: 'Pending';
	$total    = get_post_meta( $order_id, '_order_total', true );
	$items    = get_post_meta( $order_id, '_order_items_summary', true );
	$date     = get_the_date( 'j M Y', $order_id );

	wp_send_json_success(
		array(
			'order_number' => get_post_meta( $order_id, '_order_number', true ) ?: '#' . $order_id,
			'status'       => $status,
			'total'        => $total,
			'items'        => $items,
			'date'         => $date,
		)
	);
}
add_action( 'wp_ajax_giftland_track_order', 'giftland_ajax_track_order' );
add_action( 'wp_ajax_nopriv_giftland_track_order', 'giftland_ajax_track_order' );
