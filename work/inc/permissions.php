<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

trait GYOArt_Permissions {

    // add in our permissions settings for this.
    private function gyoart_mod_permissions( ) {

        // change the view link on the admin page to open in a new tab...
        add_filter( 'post_type_link', function( $permalink, $post ) {
            global $pagenow;
            if( $post -> post_type == 'gyo_json_art' && $pagenow == 'edit.php' ) {
                $permalink .= '" target="_blank';
            }
            return $permalink;
        }, 10, 2 );

        // make sure the yoast columns are dumped...
        add_filter( 'manage_edit-gyo_json_art_columns', function ( $columns ) {
            unset( $columns['wpseo-score'] );
            unset( $columns['wpseo-score-readability'] );
            unset( $columns['wpseo-title'] );
            unset( $columns['wpseo-metadesc'] );
            unset( $columns['wpseo-focuskw'] );
            unset( $columns['wpseo-links'] );
            unset( $columns['wpseo-linked'] );
            unset( $columns['gadwp_stats'] );
            return $columns;
        }, 10, 1 );
        

    }

}