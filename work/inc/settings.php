<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// let's pull in the Carbon Fields Namespaces we're going to need
use Carbon_Fields\Container;
use Carbon_Fields\Field;

class KP_JA_Settings {

	// add in our admin pages
	public function kp_ja_add_admin_pages( ) : void {

		// create the settings page
		Container::make( 'theme_options', __( 'JSON Articles Settings' ) )
			-> set_page_menu_title( 'Settings' )
			-> set_page_file( 'kpja_settings' )
			-> set_page_parent( 'edit.php?post_type=kp_json_art' )
			-> where( 'current_user_role', 'IN', array( 'contributor', 'author', 'editor', 'administrator', 'super-admin' ) )
			-> add_fields( $this -> kp_ja_add_settings( ) );

		// hook into the current screen and change the settings button
        add_action( 'current_screen', function( ) { 

            // get the current screen
            global $current_screen;

			// if we're on the settings page
			if( $current_screen -> base == 'kp_json_art_page_kpja_settings' ) {

				// change the save button content
				add_action( 'admin_footer', function( ) {

					// utilize jquery to replace the text in the button
					echo '<script type="text/javascript">jQuery(".button-large").val("Update Your Settings");</script><style type="text/css">.kpja-half-field {width:50% !important; flex:none !important;}.kpja-third-field {width:33% !important; flex:none !important;}</style>';
				} );


			}

		}, PHP_INT_MAX );

	}

	// add the sync page
	public function kp_ja_add_sync_page( ) : void {

		// add the sync page
		add_submenu_page( 'edit.php?post_type=kp_json_art', 
			__( 'Sync' ), 
			__( 'Sync' ), 
			'manage_options', 
			'kp_ja_art_sync',
			function( ) {

				// include the sync page
				include_once( KPJA_PATH . '/work/sync.php' );
			} ); 

	}

    // add in our settings
	private function kp_ja_add_settings( ) : array {

		return array(

			// endpoint url
			Field::make( 'text', 'kp_ja_json_endpoint', __( 'Site URL to Pull From' ) )
				-> set_attributes( array( 'type' => 'url', 'placeholder' => 'http(s)://example.com/' ) )
				-> set_required( true )
				-> help_text( __( '<strong>NOTE: </strong>You will need to make sure your provider allows publicly accessing the Wordpress JSON API, in order for this to work.' ) ),
		
			// article permalink
			Field::make( 'text', 'kp_ja_json_permalink', __( 'Article Permalink' ) )
				-> set_default_value( 'our-articles' )
				-> set_classes( 'kpja-third-field' ),

			// category permalink
			Field::make( 'text', 'kp_ja_json_cat_permalink', __( 'Category Permalink' ) )
				-> set_default_value( 'category' )
				-> set_classes( 'kpja-third-field' ),

			// tag permalink
			Field::make( 'text', 'kp_ja_json_tag_permalink', __( 'Tag Permalink' ) )
				-> set_default_value( 'tag' )
				-> set_classes( 'kpja-third-field' ),

			// article display count
			Field::make( 'text', 'kp_ja_article_display_count', __( 'Article Display Count' ) )
				-> set_attributes( array( 'type' => 'number' ) )
				-> set_default_value( 10 )
				-> set_classes( 'kpja-half-field' ),
			
			// article pull count
			Field::make( 'text', 'kp_ja_article_count', __( 'Article Pull Count' ) )
				-> set_attributes( array( 'type' => 'number', 'max' => 100 ) )
				-> set_default_value( 10 )
				-> set_classes( 'kpja-half-field' )
				-> help_text( __( '<strong>NOTE:</strong> If you are pulling more than 20 articles, wp-admin may timeout.  Please use the CLI instead: <code>wp kp_ja_sync run_sync</code><br /><strong>NOTE: </strong>Wordpress has imposed a limit of 100 articles.' ) ),

			// categories to pull
			Field::make( 'text', 'kp_ja_article_specific_cats', __( 'Category Filter' ) )
				-> help_text( __( 'Comma-delimited list of category slugs to pull from.  Leave blank to pull all.' ) ),
			
			// tags to pull
			Field::make( 'text', 'kp_ja_article_specific_tags', __( 'Tag Filter' ) )
				-> help_text( __( 'Comma-delimited list of tag slugs to pull from.  Leave blank to pull all.' ) ),

			// date to pull start
			Field::make( 'date', 'kp_ja_article_specific_date_start', __( 'Date Filter - Start' ) )
				-> help_text( __( 'Leave blank to pull all.' ) )
				-> set_classes( 'kpja-half-field' )
				-> set_input_format( 'm/Y', 'm/Y' ),

			// date to pull end
			Field::make( 'date', 'kp_ja_article_specific_date_end', __( 'Date Filter - End' ) )
				-> help_text( __( 'Leave blank to pull all.' ) )
				-> set_classes( 'kpja-half-field' )
				-> set_input_format( 'm/Y', 'm/Y' ),

		);

	}

}
