<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

$_path = dirname( __FILE__, 1 );

// Plugin Activation
register_activation_hook( $_path . '/kp-json-articles.php', function( ) {
        
    // really nothing to do here

} );

// Plugin De-Activation
register_deactivation_hook( $_path . '/kp-json-articles.php', function( ) {

    // un-register the category taxonomy
    unregister_taxonomy( 'kp_json_art_cats' );

    // un-register the tags taxonomy
    unregister_taxonomy( 'kp_json_art_tags' );

    // de-register the CPT
    unregister_post_type( 'kp_json_art' );

    // remove our settings
    unregister_setting( 'kp_ja_option_group', 'kp_ja_option_name' );

} );

// Plugin Includes
foreach ( scandir( dirname ( __FILE__ ) . '/inc' ) as $filename ) {

    // gather the path
    $path = dirname( __FILE__ ) . '/inc/' . $filename;
    
    // if what we found is indeed a file
	if ( is_file( $path ) ) {

        // include it
		include_once ( $path );
	}
}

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

// inject a custom jquery script to the admin only
add_action( 'admin_enqueue_scripts', function( $hook ) {

    // enqueue our custom script
    wp_enqueue_script( 'kp_ja_script', plugin_dir_url( __FILE__ ) . '/custom.js' );

} );


