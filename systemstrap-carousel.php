<?php
/**
 * Plugin Name: SystemStrap Carousel
 * Plugin URI: https://github.com/systemstrap/systemstrap-carousel
 * Description: Standalone carousel runtime and variations for SystemStrap.
 * Version: 1.0.0
 * Author: SystemStrap
 * License: GPL-2.0+
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Enqueue carousel assets if the content requires it.
 */
function systemstrap_carousel_enqueue_assets() {
	if ( ! is_singular() ) {
		return;
	}

	$post = get_post();
	if ( ! $post ) {
		return;
	}

	// We look for variations of the carousel (which contain is-style-system-carousel classes or the metadata names)
	$has_carousel = (
		strpos( $post->post_content, 'is-style-system-carousel' ) !== false ||
		strpos( $post->post_content, 'systemNavPosition' ) !== false
	);

	if ( $has_carousel ) {
		$plugin_url = plugin_dir_url( __FILE__ );
		$plugin_ver = '1.0.0';

		wp_enqueue_style(
			'splide-core',
			$plugin_url . 'assets/vendor/splide/splide.min.css',
			array(),
			'4.1.3'
		);

		wp_enqueue_style(
			'system-carousel-runtime',
			$plugin_url . 'assets/css/carousel-runtime.css',
			array( 'splide-core' ),
			$plugin_ver
		);

		wp_enqueue_script(
			'splide-core',
			$plugin_url . 'assets/vendor/splide/splide.min.js',
			array(),
			'4.1.3',
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);

		wp_enqueue_script(
			'system-carousel-nav',
			$plugin_url . 'assets/js/carousel-nav.js',
			array( 'splide-core' ),
			$plugin_ver,
			array( 'in_footer' => true, 'strategy' => 'defer' )
		);

		wp_localize_script(
			'system-carousel-nav',
			'systemstrapCarousel',
			array(
				'pluginUrl' => $plugin_url,
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'systemstrap_carousel_enqueue_assets' );

/**
 * Enqueue block editor assets for the carousel variations.
 */
function systemstrap_carousel_enqueue_block_editor_assets() {
	$plugin_url = plugin_dir_url( __FILE__ );
	$plugin_ver = '1.0.0';

	// Enqueue CSS
	wp_enqueue_style(
		'splide-core-editor',
		$plugin_url . 'assets/vendor/splide/splide.min.css',
		array(),
		'4.1.3'
	);

	wp_enqueue_style(
		'system-carousel-editor',
		$plugin_url . 'assets/css/carousel-runtime.css',
		array( 'wp-edit-blocks', 'splide-core-editor' ),
		$plugin_ver
	);

	// Enqueue JS Variations
	wp_enqueue_script(
		'system-carousel-variation',
		$plugin_url . 'assets/js/variations/strap-carousel.js',
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-i18n' ),
		$plugin_ver,
		true
	);
	
	wp_localize_script(
		'system-carousel-variation',
		'systemstrapCarousel',
		array(
			'pluginUrl' => $plugin_url,
		)
	);

	wp_enqueue_script(
		'system-carousel-controls',
		$plugin_url . 'assets/js/variations/strap-controls.js',
		array( 'wp-blocks', 'wp-element', 'wp-components', 'wp-hooks', 'wp-i18n', 'wp-block-editor' ),
		$plugin_ver,
		true
	);

	wp_enqueue_script(
		'splide-core-editor',
		$plugin_url . 'assets/vendor/splide/splide.min.js',
		array(),
		'4.1.3',
		true
	);

	wp_enqueue_script(
		'system-carousel-editor-preview',
		$plugin_url . 'assets/js/carousel-editor-preview.js',
		array( 'splide-core-editor' ),
		$plugin_ver,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'systemstrap_carousel_enqueue_block_editor_assets' );
