<?php
/**
 * Template Functions
 *
 * @package Highfield_Primary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get page title
 */
function highfield_get_page_title() {
	if ( is_front_page() ) {
		return get_bloginfo( 'name' );
	} elseif ( is_page() ) {
		return get_the_title();
	} elseif ( is_single() ) {
		return get_the_title();
	} elseif ( is_archive() ) {
		return get_the_archive_title();
	} elseif ( is_search() ) {
		return sprintf( esc_html__( 'Search Results for: %s', 'highfield-primary' ), get_search_query() );
	} elseif ( is_404() ) {
		return esc_html__( 'Page Not Found', 'highfield-primary' );
	}
	return get_bloginfo( 'name' );
}

/**
 * Display placeholder text
 */
function highfield_placeholder( $type = 'image', $label = '' ) {
	$label = $label ? $label : ucfirst( $type );
	
	switch ( $type ) {
		case 'image':
			return '<div class="image-placeholder">[PHOTO: ' . esc_html( $label ) . ' - To be provided]</div>';
		
		case 'text':
			return '<p class="placeholder-text">[' . esc_html( $label ) . ': To be provided]</p>';
		
		default:
			return '[' . esc_html( $label ) . ': To be provided]';
	}
}
