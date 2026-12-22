<?php
/**
 * Contact Inquiries & FAQs Custom Post Types
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Contact Inquiries and FAQs CPT
 */
function giftland_register_contact_cpts() {
	// 1. Contact Inquiries CPT
	$inquiry_labels = array(
		'name'               => _x( 'Contact Inquiries', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'      => _x( 'Inquiry', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'          => __( 'Inquiries', 'giftland-thm' ),
		'all_items'          => __( 'All Inquiries', 'giftland-thm' ),
		'add_new'            => __( 'Add New', 'giftland-thm' ),
		'new_item'           => __( 'New Inquiry', 'giftland-thm' ),
		'edit_item'          => __( 'View Inquiry', 'giftland-thm' ),
		'search_items'       => __( 'Search Inquiries', 'giftland-thm' ),
		'not_found'          => __( 'No inquiries found', 'giftland-thm' ),
		'not_found_in_trash' => __( 'No inquiries in Trash', 'giftland-thm' ),
	);

	register_post_type( 'contact_inquiry', array(
		'label'               => __( 'Contact Inquiry', 'giftland-thm' ),
		'description'         => __( 'Messages submitted via contact concierge form', 'giftland-thm' ),
		'labels'              => $inquiry_labels,
		'supports'            => array( 'title', 'editor' ),
		'hierarchical'        => false,
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'giftland-contact',
		'menu_position'       => 8,
		'menu_icon'           => 'dashicons-phone',
		'show_in_admin_bar'   => false,
		'show_in_nav_menus'   => false,
		'can_export'          => true,
		'publicly_queryable'  => false,
		'capability_type'     => 'post',
		'show_in_rest'        => false,
	) );

	// 2. FAQs CPT
	$faq_labels = array(
		'name'               => _x( 'FAQs', 'Post Type General Name', 'giftland-thm' ),
		'singular_name'      => _x( 'FAQ', 'Post Type Singular Name', 'giftland-thm' ),
		'menu_name'          => __( 'FAQs', 'giftland-thm' ),
		'all_items'          => __( 'All FAQs', 'giftland-thm' ),
		'add_new_item'       => __( 'Publish FAQ', 'giftland-thm' ),
		'add_new'            => __( 'Add New', 'giftland-thm' ),
		'new_item'           => __( 'New FAQ', 'giftland-thm' ),
		'edit_item'          => __( 'Edit FAQ', 'giftland-thm' ),
		'update_item'        => __( 'Update & Publish FAQ', 'giftland-thm' ),
		'search_items'       => __( 'Search FAQs', 'giftland-thm' ),
		'not_found'          => __( 'No FAQs found', 'giftland-thm' ),
		'not_found_in_trash' => __( 'No FAQs in Trash', 'giftland-thm' ),
	);

	register_post_type( 'giftland_faq', array(
		'label'               => __( 'FAQ', 'giftland-thm' ),
		'labels'              => $faq_labels,
		'supports'            => array( 'title', 'editor' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 9,
		'menu_icon'           => 'dashicons-format-chat',
		'show_in_admin_bar'   => false,
		'show_in_nav_menus'   => false,
		'publicly_queryable'  => false,
		'capability_type'     => 'post',
		'show_in_rest'        => false,
	) );

	// FAQ Taxonomy
	register_taxonomy( 'faq_category', array( 'giftland_faq' ), array(
		'hierarchical'      => true,
		'labels'            => array(
			'name'          => __( 'FAQ Categories', 'giftland-thm' ),
			'singular_name' => __( 'FAQ Category', 'giftland-thm' ),
			'add_new_item'  => __( 'Publish FAQ Category', 'giftland-thm' ),
			'update_item'   => __( 'Update & Publish FAQ Category', 'giftland-thm' ),
		),
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => false,
		'rewrite'           => array( 'slug' => 'faq-category' ),
	) );
}
add_action( 'init', 'giftland_register_contact_cpts', 0 );

/**
 * Add Inquiry Details Meta Box
 */
function giftland_add_inquiry_metaboxes() {
	add_meta_box(
		'giftland_inquiry_details_mb',
		__( 'Sender & Inquiry Details', 'giftland-thm' ),
		'giftland_render_inquiry_metabox',
		'contact_inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'giftland_add_inquiry_metaboxes' );

function giftland_render_inquiry_metabox( $post ) {
	$sender_name  = get_post_meta( $post->ID, '_sender_name', true );
	$sender_email = get_post_meta( $post->ID, '_sender_email', true );
	$sender_phone = get_post_meta( $post->ID, '_sender_phone', true );
	$subject      = get_post_meta( $post->ID, '_inquiry_subject', true );
	$message      = get_post_meta( $post->ID, '_inquiry_message', true );
	?>
	<table class="form-table">
		<tr>
			<th><label>Sender Name:</label></th>
			<td><strong><?php echo esc_html( $sender_name ? $sender_name : '—' ); ?></strong></td>
		</tr>
		<tr>
			<th><label>Email Address:</label></th>
			<td><a href="mailto:<?php echo esc_attr( $sender_email ); ?>"><?php echo esc_html( $sender_email ? $sender_email : '—' ); ?></a></td>
		</tr>
		<tr>
			<th><label>Phone Number:</label></th>
			<td><a href="tel:<?php echo esc_attr( $sender_phone ); ?>"><?php echo esc_html( $sender_phone ? $sender_phone : '—' ); ?></a></td>
		</tr>
		<tr>
			<th><label>Subject / Topic:</label></th>
			<td><?php echo esc_html( $subject ? $subject : 'General' ); ?></td>
		</tr>
		<tr>
			<th><label>Message Content:</label></th>
			<td><div style="background:#f4f4f4; padding:15px; border-radius:6px; font-size:14px; line-height:1.6;"><?php echo nl2br( esc_html( $message ? $message : $post->post_content ) ); ?></div></td>
		</tr>
	</table>
	<?php
}

/**
 * Admin Columns for Inquiries
 */
function giftland_inquiry_custom_columns( $columns ) {
	return array(
		'cb'      => '<input type="checkbox" />',
		'title'   => __( 'Subject', 'giftland-thm' ),
		'sender'  => __( 'Sender', 'giftland-thm' ),
		'email'   => __( 'Email', 'giftland-thm' ),
		'phone'   => __( 'Phone', 'giftland-thm' ),
		'date'    => __( 'Date Sent', 'giftland-thm' ),
	);
}
add_filter( 'manage_contact_inquiry_posts_columns', 'giftland_inquiry_custom_columns' );

function giftland_inquiry_custom_column_data( $column, $post_id ) {
	switch ( $column ) {
		case 'sender':
			echo esc_html( get_post_meta( $post_id, '_sender_name', true ) );
			break;
		case 'email':
			echo esc_html( get_post_meta( $post_id, '_sender_email', true ) );
			break;
		case 'phone':
			echo esc_html( get_post_meta( $post_id, '_sender_phone', true ) );
			break;
	}
}
add_action( 'manage_contact_inquiry_posts_custom_column', 'giftland_inquiry_custom_column_data', 10, 2 );

/**
 * AJAX Handler for Contact Form Submissions
 */
/**
 * Validate, store and email a contact inquiry. Shared by AJAX and non-JS POST.
 *
 * @return array|WP_Error
 */
function giftland_process_contact_submission() {
	if ( ! giftland_rate_limit( 'submit_contact', 5, 10 * MINUTE_IN_SECONDS ) ) {
		return new WP_Error( 'giftland_rate_limited', __( 'Too many requests. Please wait a few minutes and try again.', 'giftland-thm' ), array( 'status' => 429 ) );
	}
	if ( giftland_is_spam_submission( 'company' ) ) {
		return new WP_Error( 'giftland_spam', __( 'Your message could not be sent. Please try again.', 'giftland-thm' ), array( 'status' => 422 ) );
	}

	$name    = isset( $_POST['sender_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_name'] ) ) : '';
	$email   = isset( $_POST['sender_email'] ) ? sanitize_email( wp_unslash( $_POST['sender_email'] ) ) : '';
	$phone   = isset( $_POST['sender_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_phone'] ) ) : '';
	$subject = isset( $_POST['inquiry_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['inquiry_subject'] ) ) : 'General Inquiries';
	$message = isset( $_POST['inquiry_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['inquiry_message'] ) ) : '';

	if ( '' === $name || ! is_email( $email ) || '' === trim( $message ) ) {
		return new WP_Error( 'giftland_invalid', __( 'Please enter your name, a valid email address and a message.', 'giftland-thm' ), array( 'status' => 422 ) );
	}
	if ( function_exists( 'mb_strlen' ) ? mb_strlen( $message ) > 5000 : strlen( $message ) > 5000 ) {
		return new WP_Error( 'giftland_too_long', __( 'Your message is too long. Please keep it under 5,000 characters.', 'giftland-thm' ), array( 'status' => 422 ) );
	}

	$phone = '' !== $phone ? giftland_normalize_phone_number( $phone ) : '';

	$post_id = wp_insert_post( array(
		'post_title'   => $subject . ' - ' . $name,
		'post_content' => $message,
		'post_type'    => 'contact_inquiry',
		'post_status'  => 'publish',
	) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return new WP_Error( 'giftland_insert_failed', __( 'There was an issue sending your message. Please try again.', 'giftland-thm' ), array( 'status' => 500 ) );
	}

	update_post_meta( $post_id, '_sender_name', $name );
	update_post_meta( $post_id, '_sender_email', $email );
	update_post_meta( $post_id, '_sender_phone', $phone );
	update_post_meta( $post_id, '_inquiry_subject', $subject );
	update_post_meta( $post_id, '_inquiry_message', $message );

	// Notify the store so inquiries are not only stored in WP admin.
	$notify_email = apply_filters( 'giftland_contact_notification_email', get_option( 'admin_email' ) );
	if ( $notify_email ) {
		$mail_subject = sprintf(
			/* translators: 1: inquiry subject, 2: sender name */
			__( 'Contact inquiry: %1$s — %2$s', 'giftland-thm' ),
			$subject,
			$name
		);
		$mail_body = sprintf(
			/* translators: 1: name, 2: email, 3: phone, 4: subject, 5: message, 6: admin link */
			__( "New contact inquiry received.\n\nName: %1\$s\nEmail: %2\$s\nPhone: %3\$s\nSubject: %4\$s\n\nMessage:\n%5\$s\n\nView inquiry: %6\$s", 'giftland-thm' ),
			$name,
			$email,
			$phone ? $phone : '—',
			$subject,
			$message,
			admin_url( 'post.php?post=' . $post_id . '&action=edit' )
		);
		$headers = array( 'Reply-To: ' . $name . ' <' . $email . '>' );
		wp_mail( $notify_email, $mail_subject, $mail_body, $headers );
	}

	return array(
		'message' => __( 'Thank you! Your message has been sent to our gifting team. We will respond shortly.', 'giftland-thm' ),
		'id'      => $post_id,
	);
}

/**
 * Handle contact form via AJAX.
 */
function giftland_ajax_submit_contact() {
	check_ajax_referer( 'giftland_contact_nonce', 'security' );

	$result = giftland_process_contact_submission();
	if ( is_wp_error( $result ) ) {
		$status = isset( $result->get_error_data()['status'] ) ? (int) $result->get_error_data()['status'] : 422;
		wp_send_json_error( array( 'message' => $result->get_error_message() ), $status );
	}

	wp_send_json_success( $result );
}
add_action( 'wp_ajax_giftland_submit_contact', 'giftland_ajax_submit_contact' );
add_action( 'wp_ajax_nopriv_giftland_submit_contact', 'giftland_ajax_submit_contact' );

/**
 * Non-JavaScript fallback handler for the contact form.
 */
function giftland_handle_contact_post() {
	if ( ! isset( $_SERVER['REQUEST_METHOD'] ) || 'POST' !== $_SERVER['REQUEST_METHOD'] ) {
		return;
	}
	if ( empty( $_POST['gl_contact_submit'] ) ) {
		return;
	}

	$redirect = wp_get_referer();
	if ( ! $redirect ) {
		$redirect = home_url( '/contact/' );
	}
	$redirect = remove_query_arg( 'contact_status', $redirect );

	$nonce = isset( $_POST['security'] ) ? sanitize_text_field( wp_unslash( $_POST['security'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'giftland_contact_nonce' ) ) {
		wp_safe_redirect( add_query_arg( 'contact_status', 'error', $redirect ) . '#giftlandContactForm' );
		exit;
	}

	$result = giftland_process_contact_submission();
	$status = is_wp_error( $result ) ? 'error' : 'success';
	wp_safe_redirect( add_query_arg( 'contact_status', $status, $redirect ) . '#giftlandContactForm' );
	exit;
}
add_action( 'template_redirect', 'giftland_handle_contact_post' );


/**
 * Add Contact Page Sections Meta Box (Outside Customizer)
 * Allows editing all Contact page details directly in WordPress Pages -> Edit Contact.
 */
function giftland_add_contact_page_metabox() {
	global $post;
	if ( ! $post || 'page' !== $post->post_type ) {
		return;
	}

	$template = get_post_meta( $post->ID, '_wp_page_template', true );
	$slug     = $post->post_name;

	if ( 'page-contact.php' === $template || 'contact' === $slug ) {
		add_meta_box(
			'giftland_contact_page_sections_mb',
			__( 'Contact Page Sections & Details (Edit Directly Outside Customizer)', 'giftland-thm' ),
			'giftland_render_contact_page_metabox',
			'page',
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'giftland_add_contact_page_metabox' );

function giftland_render_contact_page_metabox( $post ) {
	wp_nonce_field( 'giftland_contact_page_meta_save', 'giftland_contact_page_nonce' );

	$defaults = giftland_default_contact_details();

	$hero_title    = get_post_meta( $post->ID, '_giftland_contact_hero_title', true ) ?: 'Contact Our Gifting Concierge';
	$hero_subtitle = get_post_meta( $post->ID, '_giftland_contact_hero_subtitle', true ) ?: 'We’re here to assist with custom corporate hampers, order inquiries, and personal gifting advice.';

	$phone_title   = get_post_meta( $post->ID, '_giftland_contact_phone_title', true ) ?: 'Call Our Gifting Team';
	$phone         = giftland_resolve_contact_phone( get_post_meta( $post->ID, '_giftland_contact_phone', true ) ?: $defaults['phone'] );
	$phone_desc    = get_post_meta( $post->ID, '_giftland_contact_phone_desc', true ) ?: 'Speak directly with a personal concierge.';

	$email_title   = get_post_meta( $post->ID, '_giftland_contact_email_title', true ) ?: 'Email & Inquiries';
	$email         = giftland_resolve_contact_email( get_post_meta( $post->ID, '_giftland_contact_email', true ) ?: $defaults['email'] );
	$email_desc    = get_post_meta( $post->ID, '_giftland_contact_email_desc', true ) ?: 'We respond within 2 to 4 business hours.';

	$addr_title    = get_post_meta( $post->ID, '_giftland_contact_address_title', true ) ?: 'Visit Our Showroom';
	$addr          = giftland_resolve_contact_address( get_post_meta( $post->ID, '_giftland_contact_address', true ) ?: $defaults['address'] );
	$addr_desc     = get_post_meta( $post->ID, '_giftland_contact_address_desc', true ) ?: 'Browse in person & pick up gift boxes.';

	$form_badge    = get_post_meta( $post->ID, '_giftland_contact_form_badge', true ) ?: 'Send a Message';
	$form_title    = get_post_meta( $post->ID, '_giftland_contact_form_title', true ) ?: 'How Can We Help You Celebrate?';
	$form_desc     = get_post_meta( $post->ID, '_giftland_contact_form_desc', true ) ?: 'Whether you need a custom corporate gift hamper or advice on a personalized gift, we’re here to assist.';

	$faq_badge     = get_post_meta( $post->ID, '_giftland_contact_faq_badge', true ) ?: 'Common Questions';
	$faq_title     = get_post_meta( $post->ID, '_giftland_contact_faq_title', true ) ?: 'Frequently Asked Questions';

	$help_title    = get_post_meta( $post->ID, '_giftland_contact_help_title', true ) ?: 'Need a quick custom recommendation?';
	$help_desc     = giftland_resolve_help_copy( get_post_meta( $post->ID, '_giftland_contact_help_desc', true ) ?: $defaults['help'] );
	?>
	<style>
		.gl-contact-mb-section {
			background: #f8fafc;
			border: 1px solid #e2e8f0;
			border-radius: 8px;
			padding: 16px;
			margin-bottom: 20px;
		}
		.gl-contact-mb-title {
			font-size: 14px;
			font-weight: 700;
			color: #0f172a;
			margin-top: 0;
			margin-bottom: 12px;
			display: flex;
			align-items: center;
			gap: 6px;
		}
		.gl-contact-mb-title .dashicons {
			color: #e11d48;
		}
		.gl-contact-mb-grid {
			display: grid;
			grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
			gap: 16px;
		}
		.gl-contact-mb-field {
			margin-bottom: 12px;
		}
		.gl-contact-mb-field label {
			display: block;
			font-weight: 600;
			font-size: 12px;
			margin-bottom: 4px;
			color: #334155;
		}
		.gl-contact-mb-field input, .gl-contact-mb-field textarea {
			width: 100%;
		}
	</style>

	<p class="description" style="margin-top: 0; margin-bottom: 16px;">
		<?php esc_html_e( 'Customize every section of the Contact page right here inside WordPress without having to open the Customizer. You can also write general text in the main page editor above to display above the contact cards.', 'giftland-thm' ); ?>
	</p>

	<!-- 1. Header Banner -->
	<div class="gl-contact-mb-section">
		<h4 class="gl-contact-mb-title"><span class="dashicons dashicons-format-image"></span> Banner Header</h4>
		<div class="gl-contact-mb-field">
			<label><?php esc_html_e( 'Banner Title', 'giftland-thm' ); ?></label>
			<input type="text" name="_giftland_contact_hero_title" value="<?php echo esc_attr( $hero_title ); ?>">
		</div>
		<div class="gl-contact-mb-field">
			<label><?php esc_html_e( 'Banner Subtitle', 'giftland-thm' ); ?></label>
			<textarea name="_giftland_contact_hero_subtitle" rows="2"><?php echo esc_textarea( $hero_subtitle ); ?></textarea>
		</div>
	</div>

	<!-- 2. Contact Info Cards -->
	<div class="gl-contact-mb-section">
		<h4 class="gl-contact-mb-title"><span class="dashicons dashicons-id-alt"></span> 3 Contact Information Cards</h4>
		<div class="gl-contact-mb-grid">
			<!-- Phone Card -->
			<div style="background: #fff; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
				<h5 style="margin: 0 0 10px; color: #e11d48;"><span class="dashicons dashicons-phone"></span> Phone Card</h5>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Card Title', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_phone_title" value="<?php echo esc_attr( $phone_title ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Phone Number (Link)', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_phone" value="<?php echo esc_attr( $phone ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Description Subtitle', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_phone_desc" value="<?php echo esc_attr( $phone_desc ); ?>">
				</div>
			</div>

			<!-- Email Card -->
			<div style="background: #fff; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
				<h5 style="margin: 0 0 10px; color: #e11d48;"><span class="dashicons dashicons-email"></span> Email Card</h5>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Card Title', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_email_title" value="<?php echo esc_attr( $email_title ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Email Address', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_email" value="<?php echo esc_attr( $email ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Description Subtitle', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_email_desc" value="<?php echo esc_attr( $email_desc ); ?>">
				</div>
			</div>

			<!-- Showroom Card -->
			<div style="background: #fff; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
				<h5 style="margin: 0 0 10px; color: #e11d48;"><span class="dashicons dashicons-location-alt"></span> Showroom Card</h5>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Card Title', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_address_title" value="<?php echo esc_attr( $addr_title ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Physical Address', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_address" value="<?php echo esc_attr( $addr ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Description Subtitle', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_address_desc" value="<?php echo esc_attr( $addr_desc ); ?>">
				</div>
			</div>
		</div>
	</div>

	<!-- 3. Form & FAQ Section -->
	<div class="gl-contact-mb-section">
		<h4 class="gl-contact-mb-title"><span class="dashicons dashicons-email-alt"></span> Contact Form &amp; FAQ Titles</h4>
		<div class="gl-contact-mb-grid">
			<div style="background: #fff; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
				<h5 style="margin: 0 0 10px; color: #0f172a;">Contact Form Labels</h5>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Form Badge Label', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_form_badge" value="<?php echo esc_attr( $form_badge ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Form Headline', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_form_title" value="<?php echo esc_attr( $form_title ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'Form Introductory Description', 'giftland-thm' ); ?></label>
					<textarea name="_giftland_contact_form_desc" rows="2"><?php echo esc_textarea( $form_desc ); ?></textarea>
				</div>
			</div>

			<div style="background: #fff; padding: 12px; border: 1px solid #cbd5e1; border-radius: 6px;">
				<h5 style="margin: 0 0 10px; color: #0f172a;">FAQ &amp; WhatsApp Labels</h5>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'FAQ Badge Label', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_faq_badge" value="<?php echo esc_attr( $faq_badge ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'FAQ Headline', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_faq_title" value="<?php echo esc_attr( $faq_title ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'WhatsApp Card Title', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_help_title" value="<?php echo esc_attr( $help_title ); ?>">
				</div>
				<div class="gl-contact-mb-field">
					<label><?php esc_html_e( 'WhatsApp Card Description', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_help_desc" value="<?php echo esc_attr( $help_desc ); ?>">
				</div>
			</div>
		</div>
	</div>
	<?php
}

function giftland_save_contact_page_metabox( $post_id ) {
	if ( ! isset( $_POST['giftland_contact_page_nonce'] ) || ! wp_verify_nonce( $_POST['giftland_contact_page_nonce'], 'giftland_contact_page_meta_save' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	$fields = array(
		'_giftland_contact_hero_title',
		'_giftland_contact_hero_subtitle',
		'_giftland_contact_phone_title',
		'_giftland_contact_phone',
		'_giftland_contact_phone_desc',
		'_giftland_contact_email_title',
		'_giftland_contact_email',
		'_giftland_contact_email_desc',
		'_giftland_contact_address_title',
		'_giftland_contact_address',
		'_giftland_contact_address_desc',
		'_giftland_contact_form_badge',
		'_giftland_contact_form_title',
		'_giftland_contact_form_desc',
		'_giftland_contact_faq_badge',
		'_giftland_contact_faq_title',
		'_giftland_contact_help_title',
		'_giftland_contact_help_desc',
	);

	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			if ( strpos( $field, 'desc' ) !== false || strpos( $field, 'subtitle' ) !== false ) {
				update_post_meta( $post_id, $field, sanitize_textarea_field( $_POST[ $field ] ) );
			} else {
				update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
			}
		}
	}
}
add_action( 'save_post_page', 'giftland_save_contact_page_metabox' );

/**
 * Register Top-Level Contact Admin Menu
 */
function giftland_register_contact_admin_menu() {
	$contact_page    = get_page_by_path( 'contact' );
	$contact_page_id = $contact_page ? $contact_page->ID : 0;

	// Top-level "Contact" Menu in Admin Sidebar
	add_menu_page(
		__( 'Contact Us', 'giftland-thm' ),
		__( 'Contact', 'giftland-thm' ),
		'edit_pages',
		'giftland-contact',
		'giftland_render_contact_hub_page',
		'dashicons-phone',
		8
	);

	// Submenu 1: Contact Details & Publish (replaces default first item title)
	add_submenu_page(
		'giftland-contact',
		__( 'Contact Details & Sections', 'giftland-thm' ),
		__( 'Contact Details & Publish', 'giftland-thm' ),
		'edit_pages',
		'giftland-contact',
		'giftland_render_contact_hub_page'
	);

	// Submenu 2: Inquiries (Customer Messages)
	add_submenu_page(
		'giftland-contact',
		__( 'Contact Inquiries', 'giftland-thm' ),
		__( 'Inquiries (Messages)', 'giftland-thm' ),
		'edit_pages',
		'edit.php?post_type=contact_inquiry'
	);

	// Submenu 3: Edit in Classic Page Editor
	if ( $contact_page_id ) {
		add_submenu_page(
			'giftland-contact',
			__( 'Edit Contact Page', 'giftland-thm' ),
			__( 'Edit in Page Editor', 'giftland-thm' ),
			'edit_pages',
			'post.php?post=' . $contact_page_id . '&action=edit'
		);
	}

	// Submenu 4: FAQs
	add_submenu_page(
		'giftland-contact',
		__( 'FAQs', 'giftland-thm' ),
		__( 'FAQs', 'giftland-thm' ),
		'edit_pages',
		'edit.php?post_type=giftland_faq'
	);
}
add_action( 'admin_menu', 'giftland_register_contact_admin_menu' );

/**
 * Render Contact Hub & Settings Page
 */
function giftland_render_contact_hub_page() {
	// Auto-create or fetch contact page
	$contact_page = get_page_by_path( 'contact' );
	if ( ! $contact_page ) {
		$new_id = wp_insert_post( array(
			'post_title'   => 'Contact Us',
			'post_name'    => 'contact',
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_content' => 'We would love to hear from you. Reach out to our gifting concierge below.',
		) );
		if ( $new_id && ! is_wp_error( $new_id ) ) {
			update_post_meta( $new_id, '_wp_page_template', 'page-contact.php' );
			$contact_page_id = $new_id;
		} else {
			$contact_page_id = 0;
		}
	} else {
		$contact_page_id = $contact_page->ID;
	}

	$saved_notice = false;

	// Handle Save & Publish
	if ( isset( $_POST['giftland_publish_contact_settings'] ) && check_admin_referer( 'giftland_save_contact_hub', 'giftland_contact_hub_nonce' ) ) {
		$fields = array(
			'_giftland_contact_hero_title',
			'_giftland_contact_hero_subtitle',
			'_giftland_contact_phone_title',
			'_giftland_contact_phone',
			'_giftland_contact_phone_desc',
			'_giftland_contact_email_title',
			'_giftland_contact_email',
			'_giftland_contact_email_desc',
			'_giftland_contact_address_title',
			'_giftland_contact_address',
			'_giftland_contact_address_desc',
			'_giftland_contact_form_badge',
			'_giftland_contact_form_title',
			'_giftland_contact_form_desc',
			'_giftland_contact_faq_badge',
			'_giftland_contact_faq_title',
			'_giftland_contact_help_title',
			'_giftland_contact_help_desc',
		);

		$settings = array();
		foreach ( $fields as $field ) {
			if ( isset( $_POST[ $field ] ) ) {
				$val = ( strpos( $field, 'desc' ) !== false || strpos( $field, 'subtitle' ) !== false ) 
					? sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) 
					: sanitize_text_field( wp_unslash( $_POST[ $field ] ) );
				
				if ( $contact_page_id ) {
					update_post_meta( $contact_page_id, $field, $val );
				}
				$settings[ $field ] = $val;
			}
		}
		update_option( 'giftland_contact_settings', $settings );
		$saved_notice = true;
	}

	// Fetch current values
	$opts     = get_option( 'giftland_contact_settings', array() );
	$defaults = giftland_default_contact_details();

	$hero_title    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_hero_title', true ) : '' ) ?: ( $opts['_giftland_contact_hero_title'] ?? 'Contact Our Gifting Concierge' );
	$hero_subtitle = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_hero_subtitle', true ) : '' ) ?: ( $opts['_giftland_contact_hero_subtitle'] ?? 'We’re here to assist with custom corporate hampers, order inquiries, and personal gifting advice.' );

	$phone_title   = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_phone_title', true ) : '' ) ?: ( $opts['_giftland_contact_phone_title'] ?? 'Call Our Gifting Team' );
	$phone         = giftland_resolve_contact_phone( ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_phone', true ) : '' ) ?: ( $opts['_giftland_contact_phone'] ?? $defaults['phone'] ) );
	$phone_desc    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_phone_desc', true ) : '' ) ?: ( $opts['_giftland_contact_phone_desc'] ?? 'Speak directly with a personal concierge.' );

	$email_title   = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_email_title', true ) : '' ) ?: ( $opts['_giftland_contact_email_title'] ?? 'Email & Inquiries' );
	$email         = giftland_resolve_contact_email( ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_email', true ) : '' ) ?: ( $opts['_giftland_contact_email'] ?? $defaults['email'] ) );
	$email_desc    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_email_desc', true ) : '' ) ?: ( $opts['_giftland_contact_email_desc'] ?? 'We respond within 2 to 4 business hours.' );

	$addr_title    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_address_title', true ) : '' ) ?: ( $opts['_giftland_contact_address_title'] ?? 'Visit Our Showroom' );
	$addr          = giftland_resolve_contact_address( ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_address', true ) : '' ) ?: ( $opts['_giftland_contact_address'] ?? $defaults['address'] ) );
	$addr_desc     = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_address_desc', true ) : '' ) ?: ( $opts['_giftland_contact_address_desc'] ?? 'Browse in person & pick up gift boxes.' );

	$form_badge    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_form_badge', true ) : '' ) ?: ( $opts['_giftland_contact_form_badge'] ?? 'Send a Message' );
	$form_title    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_form_title', true ) : '' ) ?: ( $opts['_giftland_contact_form_title'] ?? 'How Can We Help You Celebrate?' );
	$form_desc     = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_form_desc', true ) : '' ) ?: ( $opts['_giftland_contact_form_desc'] ?? 'Whether you need a custom corporate gift hamper or advice on a personalized gift, we’re here to assist.' );

	$faq_badge     = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_faq_badge', true ) : '' ) ?: ( $opts['_giftland_contact_faq_badge'] ?? 'Common Questions' );
	$faq_title     = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_faq_title', true ) : '' ) ?: ( $opts['_giftland_contact_faq_title'] ?? 'Frequently Asked Questions' );

	$help_title    = ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_help_title', true ) : '' ) ?: ( $opts['_giftland_contact_help_title'] ?? 'Need a quick custom recommendation?' );
	$help_desc     = giftland_resolve_help_copy( ( $contact_page_id ? get_post_meta( $contact_page_id, '_giftland_contact_help_desc', true ) : '' ) ?: ( $opts['_giftland_contact_help_desc'] ?? $defaults['help'] ) );

	// Inquiry count
	$inquiry_count = wp_count_posts( 'contact_inquiry' )->publish;
	?>
	<div class="wrap gl-contact-admin-wrap" style="max-width: 1100px;">
		<h1 style="display:flex; align-items:center; gap:10px; font-weight:700; color:#0f172a; margin-bottom:10px;">
			<span class="dashicons dashicons-phone" style="font-size:30px; width:30px; height:30px; color:#2563eb;"></span>
			<?php esc_html_e( 'Contact & Concierge Management', 'giftland-thm' ); ?>
		</h1>

		<p style="font-size:14px; color:#64748b; margin-bottom:20px;">
			<?php esc_html_e( 'Manage all contact information, phone numbers, email, showroom cards, and concierge inquiries in one central place. Click "Publish Contact Details" to immediately update your live website.', 'giftland-thm' ); ?>
		</p>

		<?php if ( $saved_notice ) : ?>
			<div class="notice notice-success is-dismissible" style="border-left-color: #10b981; padding: 12px 16px;">
				<p style="font-size: 14px; font-weight: 600; color: #065f46; margin: 0;">
					<span class="dashicons dashicons-yes-alt" style="color: #10b981;"></span>
					<?php esc_html_e( 'Contact details published successfully! Your live Contact page has been updated.', 'giftland-thm' ); ?>
				</p>
			</div>
		<?php endif; ?>

		<!-- Top Action Bar -->
		<div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; background:#fff; padding:14px 20px; border-radius:8px; border:1px solid #e2e8f0; margin-bottom:24px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
			<a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" target="_blank" class="button" style="display:inline-flex; align-items:center; gap:6px; font-weight:600;">
				<span class="dashicons dashicons-external"></span> <?php esc_html_e( 'View Live Contact Page', 'giftland-thm' ); ?>
			</a>
			<?php if ( $contact_page_id ) : ?>
				<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $contact_page_id . '&action=edit' ) ); ?>" class="button" style="display:inline-flex; align-items:center; gap:6px;">
					<span class="dashicons dashicons-edit"></span> <?php esc_html_e( 'Edit in Standard Page Editor', 'giftland-thm' ); ?>
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=contact_inquiry' ) ); ?>" class="button" style="display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-email-alt"></span> <?php printf( esc_html__( 'Customer Inquiries (%d)', 'giftland-thm' ), intval( $inquiry_count ) ); ?>
			</a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=giftland_faq' ) ); ?>" class="button" style="display:inline-flex; align-items:center; gap:6px;">
				<span class="dashicons dashicons-format-chat"></span> <?php esc_html_e( 'Manage FAQs', 'giftland-thm' ); ?>
			</a>
		</div>

		<form method="post" action="">
			<?php wp_nonce_field( 'giftland_save_contact_hub', 'giftland_contact_hub_nonce' ); ?>

			<!-- 1. Header Banner -->
			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
				<h3 style="margin-top:0; margin-bottom:14px; font-size:16px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-format-image" style="color:#2563eb;"></span> <?php esc_html_e( '1. Banner Header', 'giftland-thm' ); ?>
				</h3>
				<div style="margin-bottom:12px;">
					<label style="display:block; font-weight:600; font-size:13px; margin-bottom:5px;"><?php esc_html_e( 'Banner Title', 'giftland-thm' ); ?></label>
					<input type="text" name="_giftland_contact_hero_title" value="<?php echo esc_attr( $hero_title ); ?>" class="regular-text" style="width:100%; max-width:650px;">
				</div>
				<div>
					<label style="display:block; font-weight:600; font-size:13px; margin-bottom:5px;"><?php esc_html_e( 'Banner Subtitle', 'giftland-thm' ); ?></label>
					<textarea name="_giftland_contact_hero_subtitle" rows="2" style="width:100%; max-width:650px;"><?php echo esc_textarea( $hero_subtitle ); ?></textarea>
				</div>
			</div>

			<!-- 2. Contact Information Cards -->
			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:20px; margin-bottom:20px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
				<h3 style="margin-top:0; margin-bottom:14px; font-size:16px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-id-alt" style="color:#2563eb;"></span> <?php esc_html_e( '2. Direct Contact Information Cards (Phone, Email, Showroom)', 'giftland-thm' ); ?>
				</h3>
				<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:18px;">
					<!-- Phone Card -->
					<div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:16px;">
						<h4 style="margin:0 0 12px; color:#2563eb; font-size:14px; display:flex; align-items:center; gap:6px;">
							<span class="dashicons dashicons-phone"></span> <?php esc_html_e( 'Phone Card', 'giftland-thm' ); ?>
						</h4>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Card Title', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_phone_title" value="<?php echo esc_attr( $phone_title ); ?>" style="width:100%;">
						</div>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Phone Number (Link)', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_phone" value="<?php echo esc_attr( $phone ); ?>" style="width:100%;">
						</div>
						<div>
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Description Subtitle', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_phone_desc" value="<?php echo esc_attr( $phone_desc ); ?>" style="width:100%;">
						</div>
					</div>

					<!-- Email Card -->
					<div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:16px;">
						<h4 style="margin:0 0 12px; color:#2563eb; font-size:14px; display:flex; align-items:center; gap:6px;">
							<span class="dashicons dashicons-email"></span> <?php esc_html_e( 'Email Card', 'giftland-thm' ); ?>
						</h4>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Card Title', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_email_title" value="<?php echo esc_attr( $email_title ); ?>" style="width:100%;">
						</div>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Email Address', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_email" value="<?php echo esc_attr( $email ); ?>" style="width:100%;">
						</div>
						<div>
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Description Subtitle', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_email_desc" value="<?php echo esc_attr( $email_desc ); ?>" style="width:100%;">
						</div>
					</div>

					<!-- Showroom Card -->
					<div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:16px;">
						<h4 style="margin:0 0 12px; color:#2563eb; font-size:14px; display:flex; align-items:center; gap:6px;">
							<span class="dashicons dashicons-location-alt"></span> <?php esc_html_e( 'Showroom Card', 'giftland-thm' ); ?>
						</h4>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Card Title', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_address_title" value="<?php echo esc_attr( $addr_title ); ?>" style="width:100%;">
						</div>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Physical Address', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_address" value="<?php echo esc_attr( $addr ); ?>" style="width:100%;">
						</div>
						<div>
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Description Subtitle', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_address_desc" value="<?php echo esc_attr( $addr_desc ); ?>" style="width:100%;">
						</div>
					</div>
				</div>
			</div>

			<!-- 3. Form & FAQ Section -->
			<div style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:20px; margin-bottom:24px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
				<h3 style="margin-top:0; margin-bottom:14px; font-size:16px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-email-alt" style="color:#2563eb;"></span> <?php esc_html_e( '3. Contact Form & FAQ Labels', 'giftland-thm' ); ?>
				</h3>
				<div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:18px;">
					<div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:16px;">
						<h4 style="margin:0 0 12px; font-size:14px; color:#0f172a; font-weight:700;"><?php esc_html_e( 'Contact Form Labels', 'giftland-thm' ); ?></h4>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Form Badge Label', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_form_badge" value="<?php echo esc_attr( $form_badge ); ?>" style="width:100%;">
						</div>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Form Headline', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_form_title" value="<?php echo esc_attr( $form_title ); ?>" style="width:100%;">
						</div>
						<div>
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'Form Description', 'giftland-thm' ); ?></label>
							<textarea name="_giftland_contact_form_desc" rows="2" style="width:100%;"><?php echo esc_textarea( $form_desc ); ?></textarea>
						</div>
					</div>

					<div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:6px; padding:16px;">
						<h4 style="margin:0 0 12px; font-size:14px; color:#0f172a; font-weight:700;"><?php esc_html_e( 'FAQ & WhatsApp Labels', 'giftland-thm' ); ?></h4>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'FAQ Badge Label', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_faq_badge" value="<?php echo esc_attr( $faq_badge ); ?>" style="width:100%;">
						</div>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'FAQ Headline', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_faq_title" value="<?php echo esc_attr( $faq_title ); ?>" style="width:100%;">
						</div>
						<div style="margin-bottom:10px;">
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'WhatsApp Card Title', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_help_title" value="<?php echo esc_attr( $help_title ); ?>" style="width:100%;">
						</div>
						<div>
							<label style="display:block; font-size:12px; font-weight:600; margin-bottom:4px;"><?php esc_html_e( 'WhatsApp Description', 'giftland-thm' ); ?></label>
							<input type="text" name="_giftland_contact_help_desc" value="<?php echo esc_attr( $help_desc ); ?>" style="width:100%;">
						</div>
					</div>
				</div>
			</div>

			<!-- Large Publish Button -->
			<div style="padding:15px 0 25px;">
				<button type="submit" name="giftland_publish_contact_settings" class="button button-primary button-hero" style="background:#2563eb; border-color:#1d4ed8; font-weight:700; font-size:15px; padding:8px 28px; border-radius:6px; display:inline-flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-yes-alt" style="font-size:20px; width:20px; height:20px;"></span>
					<?php esc_html_e( 'Publish Contact Details', 'giftland-thm' ); ?>
				</button>
			</div>
		</form>

		<!-- Recent Inquiries Section -->
		<div style="background:#fff; border:1px solid #e2e8f0; border-radius:8px; padding:20px; margin-top:20px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
			<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
				<h3 style="margin:0; font-size:16px; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:8px;">
					<span class="dashicons dashicons-email-alt" style="color:#2563eb;"></span> <?php esc_html_e( 'Recent Customer Inquiries', 'giftland-thm' ); ?>
				</h3>
				<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=contact_inquiry' ) ); ?>" class="button button-secondary">
					<?php esc_html_e( 'View All Inquiries', 'giftland-thm' ); ?>
				</a>
			</div>

			<?php
			$recent_inquiries = get_posts( array(
				'post_type'      => 'contact_inquiry',
				'posts_per_page' => 5,
				'post_status'    => 'publish',
			) );

			if ( ! empty( $recent_inquiries ) ) :
			?>
				<table class="wp-list-table widefat fixed striped posts" style="border:1px solid #e2e8f0;">
					<thead>
						<tr>
							<th style="font-weight:700;"><?php esc_html_e( 'Sender', 'giftland-thm' ); ?></th>
							<th style="font-weight:700;"><?php esc_html_e( 'Email', 'giftland-thm' ); ?></th>
							<th style="font-weight:700;"><?php esc_html_e( 'Subject / Message', 'giftland-thm' ); ?></th>
							<th style="font-weight:700;"><?php esc_html_e( 'Date', 'giftland-thm' ); ?></th>
							<th style="font-weight:700; width:100px;"><?php esc_html_e( 'Action', 'giftland-thm' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $recent_inquiries as $inq ) : 
							$s_name  = get_post_meta( $inq->ID, '_sender_name', true );
							$s_email = get_post_meta( $inq->ID, '_sender_email', true );
						?>
						<tr>
							<td><strong><?php echo esc_html( $s_name ? $s_name : 'Anonymous' ); ?></strong></td>
							<td><a href="mailto:<?php echo esc_attr( $s_email ); ?>"><?php echo esc_html( $s_email ? $s_email : '—' ); ?></a></td>
							<td><?php echo esc_html( $inq->post_title ); ?></td>
							<td><?php echo esc_html( get_the_date( 'M j, Y g:i a', $inq->ID ) ); ?></td>
							<td>
								<a href="<?php echo esc_url( admin_url( 'post.php?post=' . $inq->ID . '&action=edit' ) ); ?>" class="button button-small">
									<?php esc_html_e( 'View', 'giftland-thm' ); ?>
								</a>
							</td>
						</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php else : ?>
				<div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:6px; padding:20px; text-align:center; color:#64748b;">
					<p style="margin:0; font-size:14px;"><?php esc_html_e( 'No customer inquiries yet. Messages submitted by visitors on your live website will appear here automatically.', 'giftland-thm' ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
	<?php
}

/**
 * Add Status Column to FAQ Category
 */
function giftland_faq_category_columns( $columns ) {
	$columns['publish_status'] = __( 'Status', 'giftland-thm' );
	return $columns;
}
add_filter( 'manage_edit-faq_category_columns', 'giftland_faq_category_columns' );

function giftland_faq_category_column_data( $content, $column_name, $term_id ) {
	if ( 'publish_status' === $column_name ) {
		return '<span style="display:inline-flex; align-items:center; gap:4px; background:#10b981; color:#fff; font-size:11px; font-weight:700; padding:3px 10px; border-radius:12px;"><span class="dashicons dashicons-yes" style="font-size:14px; width:14px; height:14px; line-height:14px;"></span> ' . esc_html__( 'Published', 'giftland-thm' ) . '</span>';
	}
	return $content;
}
add_filter( 'manage_faq_category_custom_column', 'giftland_faq_category_column_data', 10, 3 );

/**
 * AJAX handler for the homepage newsletter form.
 *
 * Stores subscribers in a site option and notifies the store admin.
 */
function giftland_ajax_subscribe_newsletter() {
	check_ajax_referer( 'giftland_newsletter_nonce', 'security' );

	if ( ! giftland_rate_limit( 'newsletter', 5, 10 * MINUTE_IN_SECONDS ) ) {
		giftland_rate_limit_error();
	}
	if ( giftland_is_spam_submission( 'company' ) ) {
		wp_send_json_error( array( 'message' => __( 'Your subscription could not be processed. Please try again.', 'giftland-thm' ) ) );
	}

	$email = isset( $_POST['newsletter_email'] ) ? sanitize_email( wp_unslash( $_POST['newsletter_email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'giftland-thm' ) ), 422 );
	}

	$subscribers = get_option( 'giftland_newsletter_subscribers', array() );
	if ( ! is_array( $subscribers ) ) {
		$subscribers = array();
	}
	$normalized = strtolower( $email );
	if ( in_array( $normalized, array_map( 'strtolower', $subscribers ), true ) ) {
		wp_send_json_success( array( 'message' => __( 'You are already on the list! Use code GIFT20 for 20% off your first gift.', 'giftland-thm' ) ) );
	}

	$subscribers[] = $email;
	update_option( 'giftland_newsletter_subscribers', array_values( array_unique( $subscribers ) ), false );

	$notify_email = apply_filters( 'giftland_newsletter_notification_email', get_option( 'admin_email' ) );
	if ( $notify_email ) {
		wp_mail(
			$notify_email,
			__( 'New GiftLand newsletter subscriber', 'giftland-thm' ),
			sprintf( "A new subscriber joined the GiftLand list:\n\n%s\n", $email )
		);
	}

	wp_send_json_success( array(
		'message' => __( 'Welcome to GiftLand! Use code GIFT20 for 20% off your first gift.', 'giftland-thm' ),
	) );
}
add_action( 'wp_ajax_giftland_subscribe_newsletter', 'giftland_ajax_subscribe_newsletter' );
add_action( 'wp_ajax_nopriv_giftland_subscribe_newsletter', 'giftland_ajax_subscribe_newsletter' );
