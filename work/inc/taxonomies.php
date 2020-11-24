<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOArt_Taxonomies {

    // add in our custom taxonomies
    private function gyoart_add_taxonomies( ) {

        // get the rewrite base for these
		$_cat_rewrite = ( empty( get_option( 'gyoart_option_name' )['gyoart_json_cat_permalink'] ) ) ? 'category' : get_option( 'gyoart_option_name' )['gyoart_json_cat_permalink'];
		$_tag_rewrite = ( empty( get_option( 'gyoart_option_name' )['gyoart_json_tag_permalink'] ) ) ? 'tag' : get_option( 'gyoart_option_name' )['gyoart_json_tag_permalink'];
        $_rewrite = ( empty( get_option( 'gyoart_option_name' )['gyoart_json_permalink'] ) ) ? 'our-articles' : get_option( 'gyoart_option_name' )['gyoart_json_permalink'];
        
        // categories
        register_taxonomy( 'gyo_json_art_cats', 'gyo_json_art', array(
			'label' => __( 'Categories' ),
            'rewrite' => array( 'slug' => $_rewrite . '/' . $_cat_rewrite, 'with_front' => false ),
            'hierarchical' => true,
			'public' => true,
			'publicly_queryable' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
        ) );
        flush_rewrite_rules( );
        
        // tags
        register_taxonomy( 'gyo_json_art_tags', 'gyo_json_art', array(
			'label' => __( 'Tags' ),
            'rewrite' => array( 'slug' => $_rewrite . '/' . $_tag_rewrite, 'with_front' => false ),
            'hierarchical' => false,
			'public' => true,
			'publicly_queryable' => true,
			'show_in_rest' => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => false,
        ) );
        flush_rewrite_rules( );

    }

}