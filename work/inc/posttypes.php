<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOArt_PostTypes {

    // add in our CPT
    private function gyoart_add_post_types( ) {
		
		// get the rewrite base for this
		$_rewrite = ( get_option( 'gyoart_option_name' )['gyoart_json_permalink'] ) ?? 'our-articles';

		$labels = array( 'name' => 'JSON Articles', 
						 'singular_name' => 'Article', 
						 'menu_name' => 'JSON Articles', );
		$args = array( 'label' => '', 
			'labels' => $labels, 
			'supports' => array( 'title', 'editor', 'page-attributes', 'thumbnail', 'custom-fields' ), 
			'taxonomies'  => array( 'gyo_json_art_cats', 'gyo_json_art_tags' ), 
			'hierarchical' => true, 
			'public' => true, 
			'show_ui' => true, 
			'show_in_menu' => true, 
			'menu_position' => 5, 
			'menu_icon'  => 'dashicons-welcome-write-blog', 
			'show_in_admin_bar' => false, 
			'show_in_nav_menus' => true, 
			'can_export' => true, 
			'has_archive' => true, 
			'exclude_from_search' => false, 
			'publicly_queryable' => true, 
			'query_var' => 'gyo_json_art', 
			'show_in_rest' => true,
			'capability_type' => 'post',
			'capabilities' => array(
					'create_posts' => false
			),
			'rewrite' => array( 'slug' => $_rewrite ),
			);
		register_post_type( 'gyo_json_art', $args );
		flush_rewrite_rules( );

	}

}