<?php
/**
 * Foundix theme functions.
 *
 * @package Foundix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'style.css' );
	}
);

/**
 * Load the typefaces used by the existing Foundix identity.
 * Self-hosting the font files can replace this request before production launch.
 */
add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style(
			'foundix-fonts',
			'https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap',
			array(),
			null
		);

		wp_enqueue_style(
			'foundix-theme',
			get_stylesheet_uri(),
			array( 'foundix-fonts' ),
			wp_get_theme()->get( 'Version' )
		);
	}
);
