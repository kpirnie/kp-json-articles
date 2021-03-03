<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// check if the class already exists
if( ! class_exists( 'KP_JA_PostTypes' ) ) {

	class KP_JA_PostTypes {

		// add in our CPT
		public function kp_ja_add_post_types( ) {
			
			// get the rewrite base for this
			$_rewrite = ( get_ja_option( 'json_permalink' ) ) ?? 'our-articles';

			// setup some labels for our arguments
			$labels = array( 'name' => 'KP JSON Articles', 
							'singular_name' => 'Article', 
							'menu_name' => 'JSON Articles', );

			// setup the arguments for the post type
			$args = array( 'label' => '', 
				'labels' => $labels, 
				'supports' => array( 'title', 'editor', 'page-attributes', 'thumbnail', 'custom-fields' ), 
				'taxonomies'  => array( 'kp_json_art_cats', 'kp_json_art_tags' ), 
				'hierarchical' => true, 
				'public' => true, 
				'show_ui' => true, 
				'show_in_menu' => true, 
				'menu_position' => 5, 
				'menu_icon'  => 'dashicons-clipboard', 
				'show_in_admin_bar' => false, 
				'show_in_nav_menus' => true, 
				'can_export' => true, 
				'has_archive' => true, 
				'exclude_from_search' => false, 
				'publicly_queryable' => true, 
				'query_var' => 'kp_json_art', 
				'show_in_rest' => false,
				'capability_type' => 'post',
				'rewrite' => array( 'slug' => $_rewrite ),

			);

			// register the post type
			register_post_type( 'kp_json_art', $args );

			// flush the rewrites so we can have permalinks
			flush_rewrite_rules( );

		}

	}

}