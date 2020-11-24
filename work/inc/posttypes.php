<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOArt_PostTypes {

    // add in our CPT
    private function gyoart_add_post_types( ) {
		
		// get the rewrite base for this
		$_rewrite = ( get_option( 'gyoart_option_name' )['gyoart_json_permalink'] ) ?? 'our-articles';

		$labels = array( 'name' => 'KP JSON Articles', 
						 'singular_name' => 'Article', 
						 'menu_name' => 'KP JSON Articles', );
		$args = array( 'label' => '', 
			'labels' => $labels, 
			'supports' => array( 'title', 'editor', 'page-attributes', 'thumbnail', 'custom-fields' ), 
			'taxonomies'  => array( 'kp_json_art_cats', 'kp_json_art_tags' ), 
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
			'query_var' => 'kp_json_art', 
			'show_in_rest' => false,
			//'capability_type' => 'post',
			'capabilities' => array(
					'read_post' => 'read_kp_json_art',
					'edit_post' => 'edit_kp_json_art',
					'delete_post' => 'delete_kp_json_art',
					'edit_posts ' => 'edit_kp_json_arts',
					'delete_posts' => 'delete_kp_json_arts',
					'publish_posts' => 'publish_kp_json_art',
			),
			'map_meta_cap' => true,
			'rewrite' => array( 'slug' => $_rewrite ),

			);
		register_post_type( 'kp_json_art', $args );
		flush_rewrite_rules( );

	}

}