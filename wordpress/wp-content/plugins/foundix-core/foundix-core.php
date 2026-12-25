<?php
/**
 * Plugin Name: Foundix Core
 * Description: Portable content types and business functionality for Foundix websites.
 * Version: 0.1.0
 * Requires at least: 6.6
 * Requires PHP: 8.1
 * Author: Foundix
 * Text Domain: foundix-core
 *
 * @package FoundixCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the Foundix project content type.
 *
 * Portfolio content belongs to the plugin, not the theme, so it remains
 * available if the site changes themes.
 */
function foundix_core_register_project_type() {
	$labels = array(
		'name'                  => __( 'Projects', 'foundix-core' ),
		'singular_name'         => __( 'Project', 'foundix-core' ),
		'add_new_item'          => __( 'Add New Project', 'foundix-core' ),
		'edit_item'             => __( 'Edit Project', 'foundix-core' ),
		'new_item'              => __( 'New Project', 'foundix-core' ),
		'view_item'             => __( 'View Project', 'foundix-core' ),
		'search_items'          => __( 'Search Projects', 'foundix-core' ),
		'not_found'             => __( 'No projects found.', 'foundix-core' ),
		'not_found_in_trash'    => __( 'No projects found in Trash.', 'foundix-core' ),
		'all_items'             => __( 'All Projects', 'foundix-core' ),
		'menu_name'             => __( 'Projects', 'foundix-core' ),
	);

	register_post_type(
		'foundix_project',
		array(
			'labels'             => $labels,
			'public'             => true,
			'show_in_rest'       => true,
			'has_archive'        => true,
			'rewrite'            => array( 'slug' => 'work' ),
			'menu_icon'          => 'dashicons-portfolio',
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
		)
	);
}
add_action( 'init', 'foundix_core_register_project_type' );
