<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

trait GYOArt_Permissions {

    // add in our permissions settings for this.
    private function gyoart_mod_permissions( ) {

        // change the view link on the admin page to open in a new tab...
        add_filter( 'post_type_link', function( $permalink, $post ) {
            global $pagenow;
            if( $post -> post_type == 'kp_json_art' && $pagenow == 'edit.php' ) {
                $permalink .= '" target="_blank';
            }
            return $permalink;
        }, 10, 2 );

        // make sure the yoast columns are dumped...
        add_filter( 'manage_edit-kp_json_art_columns', function ( $columns ) {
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

        add_action( 'admin_init', function( ) {

            // get our roles global
            global $wp_roles;

            // hold our capabilities
            $_caps = array(
                'read_kp_json_art',
                'edit_kp_json_art',
                'delete_kp_json_art',
                'edit_kp_json_arts',
                'delete_kp_json_arts',
                'publish_kp_json_art',

            );

            // loop over each role
            foreach( $wp_roles -> roles as $role ) {

                // get the role object
                $_the_role = get_role( strtolower( $role['name'] ) );

                // loop over the array or capabilities to remove
                foreach ( $_caps as $cap ) {
     
                    // Remove the capability.
                    $_the_role -> remove_cap( $cap );
                }

            }

        }, 10, 0 );

        add_action( 'admin_menu', function( ) {

			// Hide sidebar link
			global $submenu;
			unset( $submenu['edit.php?post_type=kp_json_art'][10] );

			// Hide link on listing page
			if ( isset( $_GET['post_type'] ) && $_GET['post_type'] == 'kp_json_art' ) {
				echo '<style type="text/css">.page-title-action { display:none; }</style>';
			}

		} );


    }

}