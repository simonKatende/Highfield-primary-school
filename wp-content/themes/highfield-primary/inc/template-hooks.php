<?php
/**
 * Template Hooks and Filters
 *
 * @package Highfield_Primary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle contact form submission
 */
function highfield_handle_contact_form() {
	// Verify nonce
	if ( ! isset( $_POST['highfield_contact_form_nonce'] ) || 
		 ! wp_verify_nonce( $_POST['highfield_contact_form_nonce'], 'highfield_contact_form_action' ) ) {
		wp_die( 'Security check failed' );
	}

	// Sanitize inputs
	$name    = sanitize_text_field( $_POST['contact_name'] ?? '' );
	$email   = sanitize_email( $_POST['contact_email'] ?? '' );
	$phone   = sanitize_text_field( $_POST['contact_phone'] ?? '' );
	$message = sanitize_textarea_field( $_POST['contact_message'] ?? '' );

	// Basic validation
	if ( empty( $name ) || empty( $email ) || empty( $message ) ) {
		wp_redirect( add_query_arg( 'contact', 'error', wp_get_referer() ) );
		exit;
	}

	// Send email (basic implementation)
	$to      = get_option( 'admin_email' );
	$subject = 'New Contact Form Submission from ' . get_bloginfo( 'name' );
	$body    = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	wp_mail( $to, $subject, $body, $headers );

	// Redirect with success message
	wp_redirect( add_query_arg( 'contact', 'success', wp_get_referer() ) );
	exit;
}
add_action( 'admin_post_highfield_contact_form', 'highfield_handle_contact_form' );
add_action( 'admin_post_nopriv_highfield_contact_form', 'highfield_handle_contact_form' );
