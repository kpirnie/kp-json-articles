<?php
// We don't want to allow direct access to this
defined('ABSPATH') OR die('No direct script access allowed');

$_path = dirname( __FILE__, 1 );

// Plugin Activation
register_activation_hook( $_path . '/gyoarticles.php', function( ) {
        
} );

// Plugin De-Activation
register_deactivation_hook( $_path . '/gyoarticles.php', function( ) {

	// dump our CPT
	unregister_post_type( 'gyo_json_art' );

} );

// Plugin Includes
foreach ( scandir( dirname ( __FILE__ ) . '/inc' ) as $filename ) {
	$path = dirname( __FILE__ ) . '/inc/' . $filename;
	if ( is_file( $path ) ) {
		include_once ( $path );
	}
}

// Fire Us Up
add_action('init', function( ) {
	new class {
        Use GYOArt_Settings, GYOArt_Processor, GYOArt_PostTypes, GYOArt_Taxonomies, GYOArt_Permissions,
            GYOArt_Sidebar, GYOArt_Widgets, GYOArt_Shortcodes, GYOArt_Templating;
		
		public function __construct ( ) {

            // add in our settings
            $this -> gyoart_add_settings( );

            // add in our custom taxonomies
            $this -> gyoart_add_taxonomies( );

            // add in our CPT
            $this -> gyoart_add_post_types( );

            // add in our work processor
            $this -> gyoart_do_the_pull( );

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
}, 0);

// Common Functions
if( ! function_exists( 'unique_multidim_array' ) ) {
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
    wp_enqueue_script( 'my_custom_script', plugin_dir_url( __FILE__ ) . '/custom.js' );

} );


