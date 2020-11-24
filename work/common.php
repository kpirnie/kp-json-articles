<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

$_path = dirname( __FILE__, 1 );

// Plugin Activation
register_activation_hook( $_path . '/kp-json-articles.php', function( ) {
        
    // really nothing to do here

} );

// Plugin De-Activation
register_deactivation_hook( $_path . '/kp-json-articles.php', function( ) {

	// dump our CPT
	unregister_post_type( 'kp_json_art' );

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
        Use KP_JA_Settings, KP_JA_Processor, GYOArt_PostTypes, GYOArt_Taxonomies, GYOArt_Permissions,
            GYOArt_Sidebar, GYOArt_Widgets, GYOArt_Shortcodes, GYOArt_Templating;
		
		public function __construct ( ) {

            // add in our settings
            $this -> kp_ja_add_settings( );

            // add in our custom taxonomies
            $this -> gyoart_add_taxonomies( );

            // add in our CPT
            $this -> gyoart_add_post_types( );

            // add in our work processor
            $this -> kp_ja_do_the_pull( );

            // modify our permissions.  all we want for these articles is read-only access
            // but we still need to be able to delete the categories/tags, and view the admin page
            $this -> gyoart_mod_permissions( );

            // add in our template processing
            $this -> gyoart_add_templating( );          
            
            // add in our sidebar
            $this -> gyoart_add_sidebar( );

            // create our widgets
            $this -> gyoart_add_widgets( );

            // add in our shortcodes
            $this -> gyoart_add_shortcodes( );
            
		}
		
    };
    
}, 0 );

// Common Functions
if( ! function_exists( 'unique_multidim_array' ) ) {

    // only return the unique array
    function unique_multidim_array( $array, $key ) { 
        $temp_array = array(); 
        $i = 0; 
        $key_array = array(); 			
        foreach( $array as $val ) { 
            if ( ! in_array( $val[$key], $key_array ) ) { 
                $key_array[$i] = $val[$key]; 
                $temp_array[$i] = $val; 
            }
            $i++; 
        } 

        return $temp_array; 
    } 
}

// inject a custom jquery script to the admin only
add_action( 'admin_enqueue_scripts', function( $hook ) {

    // enqueue our custom script
    wp_enqueue_script( 'kp_ja_script', plugin_dir_url( __FILE__ ) . '/custom.js' );

} );


