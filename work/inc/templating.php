<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOArt_Templating {

    // add in our template processing
    private function gyoart_add_templating( ) {
        add_filter( 'template_include', function( $template ) {
			global $post;
			if ( ( isset( $post ) ) && 'gyo_json_art' == $post -> post_type ) {
				// index
				if( is_post_type_archive( 'gyo_json_art' ) ) {
					$temp = locate_template( array( "gyojsonart-archive.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/gyojsonart-archive.php';
				}
				// single
				if( is_singular( 'gyo_json_art' ) ) {
					$temp = locate_template( array( "gyojsonart-single.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp :  dirname( __FILE__, 3 ) . '/templates/gyojsonart-single.php';
				}
				// category
				if( is_tax( 'gyo_json_art_cats' ) ) {
					$temp = locate_template( array( "gyojsonart-category.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/gyojsonart-category.php';
				}
				// tag
				if( is_tax( 'gyo_json_art_tags' ) ) {
					$temp = locate_template( array( "gyojsonart-tag.php" ) );
					$template = ( ! empty( $temp ) ) ? $temp : dirname( __FILE__, 3 ) . '/templates/gyojsonart-tag.php';
				}
				//var_dump( $template );
			}
			return $template;
		} );
    }


}