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

} );

// let's make sure the plugin is activated
if( in_array( KPJA_DIRNAME . '/' . KPJA_FILENAME, apply_filters( 'active_plugins', get_option( 'active_plugins' ) ) ) ) {

    // if this function does not exist
    if( ! function_exists( 'get_ja_option' ) ) {

        // get our options
        function get_ja_option( string $_opt ) {

            // get the option
            return get_option( '_kp_ja_' . $_opt );

        }

    }

    // add the actual command
    // WP_CLI::add_command( 'kp_ja sync', 'KP_JA_Sync' );

    // setup our autoload
    spl_autoload_register( function( $_cls ) {

        // reformat the class name to match the file name for inclusion
        $_class = strtolower( str_ireplace( '_', '-', $_cls ) );

        // check if we're in CLI or not
        if( defined( 'WP_CLI' ) ) {

            // we are, so let's pull the CLI classes
            //$_path = KPJA_PATH . '/cli/work/' . $_class . '.php';
        } else {

            // we're not, so let's pull the non-cli classes
            $_path = KPJA_PATH . '/work/inc/' . $_class . '.php';
        }

        // if the file exists
        if( file_exists( $_path ) ) {

            // include it once
            include_once( $_path );
        }

    } );    

    // if we are not in the CLI
    if( ! defined( 'WP_CLI' ) ) {

        // inject a custom jquery script to the admin only
        add_action( 'admin_enqueue_scripts', function( $hook ) {

            // enqueue our custom script
            wp_enqueue_script( 'kp_ja_script', plugin_dir_url( KPJA_DIRNAME . '/' . KPJA_FILENAME ) . '/work/custom.js', array( 'jquery' ) );

            // localize our ajax
            wp_localize_script( 'kp_ja_script', 'kp_ja_ao', array( 'ajax_url' => admin_url( 'admin-ajax.php' ), ) );

        } );

        // now add in our ajaxian hook
        add_action( 'wp_ajax_kp_ja_manual_sync', function( ) {

            // include our sync class
            include_once( KPJA_PATH . '/sync/kp-ja-sync.php' );

            // fire it up
            $_sync = new KP_JA_Sync( );
            $_sync -> run_sync( );

        }, PHP_INT_MAX );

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

            // create our sidebar
            $_sidebar = new KP_JA_Sidebar( );
            $_sidebar -> kp_ja_add_sidebar( );

        }, PHP_INT_MAX );

        // after the theme is setup we can use it
        add_action( 'after_setup_theme', function( ) {

            // require the package
            require_once( KPJA_PATH . '/vendor/autoload.php' );
            \Carbon_Fields\Carbon_Fields::boot( );

            // create our widgets
            $_widget = new KP_JA_Widgets( );
            $_widget -> kp_ja_add_widgets( );
        
        }, ( PHP_INT_MAX - 1 ) );

        // on wp
        add_action( 'wp', function( ) {

            // fire up the templating
            $_template = new KP_JA_Templating( );
            $_template -> kp_ja_add_templating( );

        }, PHP_INT_MAX );

        // fired off after we save
        add_filter( 'carbon_fields_theme_options_container_saved', function( ) {

            // flush all rewrites
            flush_rewrite_rules( );

        } );
    
    } else {

        // we are in the CLI

    }

}
