<?php
/**
 * Highfield Primary School Theme Functions
 *
 * @package Highfield_Primary
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme setup
 */
function highfield_theme_setup() {
	// Add theme support
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );

	// Register navigation menu
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'highfield-primary' ),
	) );

	// Add custom logo support
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 300,
		'flex-height' => true,
		'flex-width'  => true,
		'header-text' => array( 'site-title', 'site-description' ),
	) );

	// Set content width
	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'highfield_theme_setup' );

/**
 * Enqueue scripts and styles
 */
function highfield_enqueue_assets() {
	// Google Fonts
	wp_enqueue_style(
		'highfield-fonts',
		'https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Open+Sans:wght@400;600&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style(
		'highfield-style',
		get_stylesheet_uri(),
		array( 'highfield-fonts' ),
		'1.0.0'
	);

	// Custom CSS
	wp_enqueue_style(
		'highfield-custom',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'highfield-style' ),
		'1.0.0'
	);

	// Minimal JavaScript (if needed)
	wp_enqueue_script(
		'highfield-script',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		'1.0.0',
		true
	);
}
add_action( 'wp_enqueue_scripts', 'highfield_enqueue_assets' );

/**
 * Include template functions
 */
require_once get_template_directory() . '/inc/template-functions.php';
require_once get_template_directory() . '/inc/template-hooks.php';
