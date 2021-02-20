<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// Plugin Activation
register_activation_hook( KPJA_PATH . '/kp-json-articles.php', function( ) {
        
    // really nothing to do here

} );

// Plugin De-Activation
register_deactivation_hook( KPJA_PATH . '/kp-json-articles.php', function( ) {

    // un-register the category taxonomy
    unregister_taxonomy( 'kp_json_art_cats' );

    // un-register the tags taxonomy
    unregister_taxonomy( 'kp_json_art_tags' );

    // de-register the CPT
    unregister_post_type( 'kp_json_art' );

    // remove our settings
    unregister_setting( 'kp_ja_option_group', 'kp_ja_option_name' );

} );

// let's make sure the plugin is activated
if( in_array( KPJA_DIRNAME . '/' . KPJA_FILENAME, apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

    // Plugin Includes
    foreach ( scandir( KPJA_PATH . '/work/inc' ) as $filename ) {

        // gather the path
        $path = KPJA_PATH . '/work/inc/' . $filename;
        
        // if what we found is indeed a file
        if ( is_file( $path ) ) {

            // include it
            include_once ( $path );
        }
    }

    // inject a custom jquery script to the admin only
    add_action( 'admin_enqueue_scripts', function( $hook ) {

        // enqueue our custom script
        wp_enqueue_script( 'kp_ja_script', KPJA_PATH . '/work/custom.js' );

    } );

    // fire up the admin pages
    add_action( 'carbon_fields_register_fields', function( ) {

        // add in our admin pages
        $_admin = new KP_JA_Settings( );
        $_admin -> kp_ja_add_admin_pages( );

    }, PHP_INT_MAX );

    // fire up everything else
    add_action( 'init', function( ) {

        // pull in the taxonomy creation
        $_tax = new KP_JA_Taxonomies( );
        $_tax -> kp_ja_add_taxonomies( );

        // pull in the custom post type
        $_pt = new KP_JA_PostTypes( );
        $_pt -> kp_ja_add_post_types( );

        // post type permissions
        $_perms = new KP_JA_Permissions( );
        $_perms -> kp_ja_mod_permissions( );

    }, PHP_INT_MAX );

    // add the sync menu page
    add_action( 'admin_menu', function( ) {

        // add in our admin pages
        $_sync = new KP_JA_Settings( );
        $_sync -> kp_ja_add_sync_page( );

    }, PHP_INT_MAX );

    /*
    // Fire Us Up
    add_action( 'init', function( ) {

        new class {
            Use KP_JA_Settings, KP_JA_Processor, KP_JA_PostTypes, KP_JA_Taxonomies, KP_JA_Permissions,
            KP_JA_Sidebar, KP_JA_Widgets, KP_JA_Shortcodes, KP_JA_Templating;
            
            public function __construct ( ) {

                // add in our settings
                $this -> kp_ja_add_settings( );

                // add in our custom taxonomies
                $this -> kp_ja_add_taxonomies( );

                // add in our CPT
                $this -> kp_ja_add_post_types( );

                // add in our work processor
                $this -> kp_ja_do_the_pull( );

                // modify our permissions.  all we want for these articles is read-only access
                // but we still need to be able to delete the categories/tags, and view the admin page
                $this -> kp_ja_mod_permissions( );

                // add in our template processing
                $this -> kp_ja_add_templating( );          
                
                // add in our sidebar
                $this -> kp_ja_add_sidebar( );

                // create our widgets
                $this -> kp_ja_add_widgets( );

                // add in our shortcodes
                $this -> kp_ja_add_shortcodes( );
                
            }
            
        };
        
    }, 0 );
    */

    // after the theme is setup we can use it
    add_action( 'after_setup_theme', function( ) {

        // require the package
        require_once( KPJA_PATH . '/vendor/autoload.php' );
        \Carbon_Fields\Carbon_Fields::boot( );
    
    }, ( PHP_INT_MAX - 1 ) );


}
