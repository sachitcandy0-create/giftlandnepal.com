<?php
/**
 * Security, rate-limiting and shared helper functions.
 *
 * @package giftland-thm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the best available client IP address.
 *
 * @return string
 */
function giftland_get_client_ip() {
	$candidates = array( 'HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' );
	foreach ( $candidates as $key ) {
		if ( empty( $_SERVER[ $key ] ) ) {
			continue;
		}
		$value = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
		if ( 'HTTP_X_FORWARDED_FOR' === $key ) {
			$value = trim( explode( ',', $value )[0] );
		}
		if ( filter_var( $value, FILTER_VALIDATE_IP ) ) {
			return $value;
		}
	}
	return '0.0.0.0';
}

/**
 * Simple transient-based rate limiter.
 *
 * @param string $action Unique action key.
 * @param int    $limit  Allowed requests per window.
 * @param int    $window Window length in seconds.
 * @return bool True when the request is allowed.
 */
function giftland_rate_limit( $action, $limit = 5, $window = 600 ) {
	$key  = 'giftland_rl_' . md5( $action . '|' . giftland_get_client_ip() );
	$data = get_transient( $key );

	if ( ! is_array( $data ) || empty( $data['start'] ) || ( time() - (int) $data['start'] ) > $window ) {
		$data = array(
			'count' => 0,
			'start' => time(),
		);
	}

	$data['count'] = (int) $data['count'] + 1;
	set_transient( $key, $data, $window );

	return $data['count'] <= $limit;
}

/**
 * Send a standard rate-limit JSON error.
 */
function giftland_rate_limit_error() {
	wp_send_json_error(
		array(
			'message' => __( 'Too many requests. Please wait a few minutes and try again.', 'giftland-thm' ),
		),
		429
	);
}

/**
 * Check a honeypot field.
 *
 * @param string $field Field name.
 * @return bool True when spam was detected.
 */
function giftland_is_spam_submission( $field = 'company' ) {
	return ! empty( $_POST[ $field ] );
}

/**
 * Normalize a phone number to international format for Nepal.
 *
 * @param string $phone Raw phone value.
 * @return string
 */
function giftland_normalize_phone_number( $phone ) {
	$phone = trim( (string) $phone );
	if ( '' === $phone ) {
		return '';
	}

	$has_plus = ( 0 === strpos( $phone, '+' ) );
	$digits   = preg_replace( '/\D/', '', $phone );

	if ( '' === $digits ) {
		return $phone;
	}

	if ( $has_plus ) {
		return '+' . $digits;
	}
	if ( 10 === strlen( $digits ) && '9' === $digits[0] ) {
		return '+977' . $digits;
	}
	if ( 11 === strlen( $digits ) && '0' === $digits[0] ) {
		return '+977' . substr( $digits, 1 );
	}
	if ( 0 === strpos( $digits, '977' ) ) {
		return '+' . $digits;
	}

	return $phone;
}

/**
 * Build a dialable tel: URL from a phone value.
 *
 * @param string $phone Raw phone value.
 * @return string
 */
function giftland_phone_tel_url( $phone ) {
	$normalized = giftland_normalize_phone_number( $phone );
	return 'tel:' . preg_replace( '/[^\d+]/', '', $normalized );
}

/**
 * Format a phone number for display.
 *
 * @param string $phone Raw phone value.
 * @return string
 */
function giftland_format_phone_display( $phone ) {
	$normalized = giftland_normalize_phone_number( $phone );
	if ( 0 === strpos( $normalized, '+977' ) && 13 === strlen( $normalized ) ) {
		$local = substr( $normalized, 4 );
		return '+977 ' . substr( $local, 0, 3 ) . ' ' . substr( $local, 3, 3 ) . ' ' . substr( $local, 6 );
	}
	return $normalized;
}

/**
 * Return the store brand name used in templates.
 *
 * @return string
 */
function giftland_site_brand() {
	$name = trim( wp_strip_all_tags( get_bloginfo( 'name' ) ) );
	if ( '' === $name || 'giftland' === strtolower( $name ) ) {
		return 'GiftLand';
	}
	return $name;
}

/**
 * Replace legacy US/EST support copy with the current Nepal copy.
 *
 * @param string $text Raw text.
 * @return string
 */
function giftland_normalize_contact_copy( $text ) {
	$text = (string) $text;
	$text = preg_replace( '/\blive chat\b/i', 'WhatsApp', $text );
	$text = preg_replace( '/\b9\s*(?:am|AM)\s*[-–]\s*9\s*(?:pm|PM)\s*(?:EST|NPT)\b/i', '9 AM – 7 PM NPT', $text );
	$text = preg_replace( '/\b9:?00\s*(?:am|AM)\s*[-–]\s*(?:7|9):?00\s*(?:pm|PM)\s*(?:EST|NPT)\b/i', '9:00 AM – 7:00 PM NPT', $text );
	$text = preg_replace( '/\bEST\b/i', 'NPT', $text );
	return $text;
}

/**
 * Normalize legacy address copy into a readable Nepal address.
 *
 * @param string $address Raw address.
 * @return string
 */
function giftland_normalize_address( $address ) {
	$address = trim( (string) $address );
	if ( '' === $address ) {
		return 'Hetauda-4, Parijat Path, Makwanpur, Nepal';
	}
	$compact = strtolower( preg_replace( '/[\s,]+/', '', $address ) );
	if ( false !== strpos( $compact, 'hetauda-4,parijatpath' ) || 'hetauda4parijatpath' === $compact ) {
		return 'Hetauda-4, Parijat Path, Makwanpur, Nepal';
	}
	$address = preg_replace( '/\s*,\s*/', ', ', $address );
	return $address;
}

/**
 * Default Nepal contact details used across templates and Customizer.
 *
 * @return array
 */
function giftland_default_contact_details() {
	return array(
		'phone'   => '9843876498',
		'email'   => 'hello@giftland.com.np',
		'address' => 'Hetauda-4, Parijat Path, Makwanpur, Nepal',
		'hours'   => 'Everyday · 9:00 AM – 7:00 PM NPT',
		'help'    => 'Our stylists are available on WhatsApp Monday through Sunday, 9 AM – 7 PM NPT.',
	);
}

/**
 * Normalize the footer hours so incomplete values still show a usable time.
 *
 * @param string $hours Raw hours text.
 * @return string
 */
function giftland_normalize_footer_hours( $hours ) {
	$hours = trim( (string) $hours );
	if ( '' === $hours ) {
		return 'Everyday · 9:00 AM – 7:00 PM NPT';
	}
	if ( ! preg_match( '/\d/', $hours ) ) {
		$hours .= ' · 9:00 AM – 7:00 PM NPT';
	}
	return giftland_normalize_contact_copy( $hours );
}

/**
 * Resolve the store contact phone, replacing legacy US defaults.
 *
 * @param string $phone Raw phone.
 * @return string
 */
function giftland_resolve_contact_phone( $phone ) {
	$defaults = giftland_default_contact_details();
	$phone    = trim( (string) $phone );
	if ( '' === $phone || false !== strpos( $phone, '800' ) || false !== strpos( $phone, '443-8526' ) ) {
		return $defaults['phone'];
	}
	return giftland_normalize_phone_number( $phone );
}

/**
 * Resolve the store contact email, replacing legacy US defaults.
 *
 * @param string $email Raw email.
 * @return string
 */
function giftland_resolve_contact_email( $email ) {
	$defaults = giftland_default_contact_details();
	$email    = trim( (string) $email );
	if ( '' === $email || ! is_email( $email ) || 'concierge@giftland.com' === strtolower( $email ) ) {
		return $defaults['email'];
	}
	return $email;
}

/**
 * Resolve the store address, replacing legacy US defaults.
 *
 * @param string $address Raw address.
 * @return string
 */
function giftland_resolve_contact_address( $address ) {
	$defaults = giftland_default_contact_details();
	$address  = trim( (string) $address );
	$compact  = strtolower( preg_replace( '/[\s,]+/', '', $address ) );
	if ( '' === $address || false !== strpos( $compact, 'evergreen' ) || false !== strpos( $compact, 'newyork' ) || false !== strpos( $compact, 'ny' ) && false !== strpos( $compact, '742' ) ) {
		return $defaults['address'];
	}
	return giftland_normalize_address( $address );
}

/**
 * Resolve the help card copy, replacing legacy live-chat/EST text.
 *
 * @param string $text Raw copy.
 * @return string
 */
function giftland_resolve_help_copy( $text ) {
	$text = giftland_normalize_contact_copy( $text );
	if ( '' === trim( $text ) || false !== stripos( $text, 'live chat' ) || false !== stripos( $text, 'EST' ) ) {
		$defaults = giftland_default_contact_details();
		return $defaults['help'];
	}
	return $text;
}

/**
 * Return the available coupon definitions (server-side source of truth).
 *
 * @return array
 */
function giftland_get_coupons() {
	return apply_filters(
		'giftland_coupons',
		array(
			'GIFT20' => array(
				'type'   => 'percent',
				'amount' => 20,
				'label'  => '20% off',
			),
		)
	);
}

/**
 * Look up a coupon by code.
 *
 * @param string $code Coupon code.
 * @return array|null
 */
function giftland_get_coupon( $code ) {
	$code = strtoupper( trim( (string) $code ) );
	if ( '' === $code ) {
		return null;
	}
	$coupons = giftland_get_coupons();
	return isset( $coupons[ $code ] ) ? $coupons[ $code ] : null;
}

/**
 * Calculate the discount amount for a coupon.
 *
 * @param string $code     Coupon code.
 * @param float  $subtotal Cart subtotal.
 * @return float
 */
function giftland_get_coupon_discount( $code, $subtotal ) {
	$coupon = giftland_get_coupon( $code );
	if ( ! $coupon || $subtotal <= 0 ) {
		return 0.0;
	}
	if ( 'percent' === $coupon['type'] ) {
		return round( $subtotal * ( (float) $coupon['amount'] / 100 ), 2 );
	}
	if ( 'fixed' === $coupon['type'] ) {
		return min( $subtotal, (float) $coupon['amount'] );
	}
	return 0.0;
}

/**
 * Delivery cost for a subtotal.
 *
 * @param float $subtotal Cart subtotal.
 * @return float
 */
function giftland_calculate_shipping( $subtotal = 0 ) {
	return (float) apply_filters( 'giftland_shipping_cost', 0, $subtotal );
}

/**
 * Human-readable delivery label.
 *
 * @return string
 */
function giftland_get_shipping_label() {
	return __( 'Free delivery across Nepal', 'giftland-thm' );
}

/**
 * Return a readable label for the applied coupon.
 *
 * @param string $code Coupon code.
 * @return string
 */
function giftland_get_coupon_label( $code ) {
	$coupon = giftland_get_coupon( $code );
	if ( ! $coupon || empty( $coupon['label'] ) ) {
		return __( 'Coupon discount', 'giftland-thm' );
	}
	return $coupon['label'];
}
