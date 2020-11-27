<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_JA_Settings {

    // hold our options
    private $kp_ja_options;

    // add in our settings
    private function kp_ja_add_settings( ) {

        // initialize our settings
        $this -> kp_ja_init_settings( );

        // add the menu item
        $this -> kp_ja_add_menu( );

    }

    // initialize our settings
    protected function kp_ja_init_settings( ) {

		// hook into our admin initialization
        add_action( 'admin_init', function( ) {

			// if our transient is gone 
			if( delete_transient( 'kp_ja_flush_rewrites' ) ) {
				flush_rewrite_rules( );
			}

			// register our settings
			register_setting(
				'kp_ja_option_group', // option_group
				'kp_ja_option_name', // option_name
				array( $this, 'kp_ja_sanitize' ) // sanitize_callback
            );
			add_settings_section(
				'kp_ja_setting_section', // id
				'', // title
				function( ) { return false; }, // callback
				'kp_ja_admin' // page
            );
			add_settings_field(
				'kp_ja_json_endpoint', // id
				'What site are we pulling this from?', // title
				array( $this, 'kp_ja_json_endpoint_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
			);
			add_settings_field(
				'kp_ja_json_permalink', // id
				'Rewrite URL base?', // title
				array( $this, 'kp_ja_json_permalink_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
			);
			add_settings_field(
				'kp_ja_json_cat_permalink', // id
				'Rewrite Category URL base?', // title
				array( $this, 'kp_ja_json_cat_permalink_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
			);
			add_settings_field(
				'kp_ja_json_tag_permalink', // id
				'Rewrite Tag URL base?', // title
				array( $this, 'kp_ja_json_tag_permalink_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
			);
			add_settings_field(
				'kp_ja_article_display_count', // id
				'How many articles should we display per page?', // title
				array( $this, 'kp_ja_article_display_count_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
			);
			add_settings_field(
				'kp_ja_article_count', // id
				'How many articles should we pull?', // title
				array( $this, 'kp_ja_article_count_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
			);
			add_settings_field(
				'kp_ja_article_specific_cats', // id
				'Pull specific categories:', // title
				array( $this, 'kp_ja_article_specific_cats_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
            );
			add_settings_field(
				'kp_ja_article_specific_tags', // id
				'Pull specific tags:', // title
				array( $this, 'kp_ja_article_specific_tags_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
            );
			add_settings_field(
				'kp_ja_article_specific_dates', // id
				'Pull a specific date range:', // title
				array( $this, 'kp_ja_article_specific_dates_callback' ), // callback
				'kp_ja_admin', // page
				'kp_ja_setting_section' // section
            );
        } );
    }

    // add the menu item
    protected function kp_ja_add_menu( ) {

		// hook into the admin menu
		add_action( 'admin_menu', function( ) {

			// add some sub pages
			add_submenu_page( 'edit.php?post_type=kp_json_art', 
				__( 'Settings' ), 
				__( 'Settings' ), 
				'manage_options', 
				'kp_ja_settings',
				array( $this, 'kp_ja_create_settings_page' ) ); 
			add_submenu_page( 'edit.php?post_type=kp_json_art', 
				__( 'Sync' ), 
				__( 'Sync' ), 
				'manage_options', 
				'kp_ja_settings&kp_ja_art_sync=1',
				function( ) {
					return '';
				} ); 
		} );
    }

    // create our settings page
	function kp_ja_create_settings_page( ) {

		// get our options
		$this -> kp_ja_options = get_option( 'kp_ja_option_name' );

		// add thickbox for our syncer
		add_thickbox( );

		// if we're syncing...
		if( isset( $_GET['kp_ja_art_sync'] ) && $_GET['kp_ja_art_sync'] == '1' ){
			?>
			<div class="notice notice-success is-dismissible">
				<p><?php _e( 'Your feed feed has been successfully synced.' ); ?></p>
			</div>
			<?php
		}
		?>
		<div class="wrap">
			<h2>JSON Articles Feed</h2>
			<p>Configure your JSON Feed below. Please contact your provider for the necessary information.</p>
			<p><strong>NOTE:</strong> If you are pulling more than 20 articles, wp-admin may timeout.  Please use the CLI instead: <code>wp kp_ja_sync run_sync</code></p>
			<form method="post" action="options.php" id="kp_ja_form">
				<?php
					wp_nonce_field( 'update-options' );
					settings_fields( 'kp_ja_option_group' );
					do_settings_sections( 'kp_ja_admin' );
					//submit_button( );
				?>
				<p class="submit">
					<input name="submit" id="submit" class="button button-primary" value="Save Changes" type="submit"><br /><hr />
					<a id="sync" href="?post_type=kp_json_art&page=kp_ja_settings&kp_ja_art_sync=1" class="button button-success">Sync Now</a><br />
					<small>Please be patient, as this may take awhile.</small>
					<script type="text/javascript">
						jQuery(document).ready(function() {   
							jQuery("#sync").click(function() {  

								tb_show( "", "TB_inline?width=640&height=50&inlineId=sync-overlay" );
								jQuery('#kp_ja_form').submit();
							});
						});             
					</script>
				</p>
			</form>
			<div id="sync-overlay" style="display:none;">
				<p>This page will refresh once the sync has completed.  Please be patient, this may take a bit to complete.</p>
			</div>
		</div>
		<?php
	}

    // field callbacks
    public function kp_ja_json_endpoint_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_json_endpoint]" id="kp_ja_json_endpoint" value="%s" placeholder="%s"><br /><small><strong>NOTE: </strong>You will need to make sure your provider allows publicly accessing the Wordpress JSON API, in order for this to work.</small>',
            isset( $this->kp_ja_options['kp_ja_json_endpoint'] ) ? esc_attr( $this->kp_ja_options['kp_ja_json_endpoint']) : null,
            get_site_url( )
		);
    }

    public function kp_ja_json_permalink_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_json_permalink]" id="kp_ja_json_permalink" value="%s" placeholder="%s">',
            isset( $this->kp_ja_options['kp_ja_json_permalink'] ) ? esc_attr( $this->kp_ja_options['kp_ja_json_permalink']) : null,
            'our-articles'
		);
    }
    public function kp_ja_json_cat_permalink_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_json_cat_permalink]" id="kp_ja_json_cat_permalink" value="%s" placeholder="%s">',
            isset( $this->kp_ja_options['kp_ja_json_cat_permalink'] ) ? esc_attr( $this->kp_ja_options['kp_ja_json_cat_permalink']) : null,
            'category'
		);
    }
    public function kp_ja_json_tag_permalink_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_json_tag_permalink]" id="kp_ja_json_tag_permalink" value="%s" placeholder="%s">',
            isset( $this->kp_ja_options['kp_ja_json_tag_permalink'] ) ? esc_attr( $this->kp_ja_options['kp_ja_json_tag_permalink']) : null,
            'tag'
		);
	}
	public function kp_ja_article_display_count_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_article_display_count]" id="kp_ja_article_display_count" value="%s">%s',
			isset( $this->kp_ja_options['kp_ja_article_display_count'] ) ? esc_attr( $this->kp_ja_options['kp_ja_article_display_count']) : 5,
			'<br /><small><strong>NOTE:</strong> If you are pulling more than 20 articles, wp-admin may timeout.  Please use the CLI instead: <code>wp kp_ja_sync run_sync</code></small>'
		);
	}
	public function kp_ja_article_count_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_article_count]" id="kp_ja_article_count" value="%s"><br /><small>Wordpress has imposed a limit of 100 articles.</small>',
			isset( $this->kp_ja_options['kp_ja_article_count'] ) ? esc_attr( $this->kp_ja_options['kp_ja_article_count']) : 20
		);
	}
    public function kp_ja_article_specific_cats_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_article_specific_cats]" id="kp_ja_article_specific_cats" value="%s"><br /><small>Comma-delimited list of category slugs to pull from.  Leave blank to pull all.</small>',
			isset( $this->kp_ja_options['kp_ja_article_specific_cats'] ) ? esc_attr( $this->kp_ja_options['kp_ja_article_specific_cats']) : null
		);
	}
    public function kp_ja_article_specific_tags_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_article_specific_tags]" id="kp_ja_article_specific_tags" value="%s"><br /><small>Comma-delimited list of tag slugs to pull from.  Leave blank to pull all.</small>',
			isset( $this->kp_ja_options['kp_ja_article_specific_tags'] ) ? esc_attr( $this->kp_ja_options['kp_ja_article_specific_tags']) : null
		);
	}
    public function kp_ja_article_specific_dates_callback() {
		printf(
			'<input class="regular-text" type="text" name="kp_ja_option_name[kp_ja_article_specific_dates]" id="kp_ja_article_specific_dates" value="%s" placeholder="MM/YYYY - MM/YYYY"><br /><small>Leave blank to pull all.</small>',
			isset( $this->kp_ja_options['kp_ja_article_specific_dates'] ) ? esc_attr( $this->kp_ja_options['kp_ja_article_specific_dates']) : null
		);
	}

    // fields sanitization
    public function kp_ja_sanitize( $input ) { 

		// setup a transient here so we know to flush the rewrites in case they are changed here
		set_transient( 'kp_ja_flush_rewrites', true );

		// hold our return array
		$sanitary_values = array( );
		
		// sanitize our input
		if ( isset( $input['kp_ja_json_endpoint'] ) ) {
			$sanitary_values['kp_ja_json_endpoint'] = sanitize_text_field( $input['kp_ja_json_endpoint'] );
		}
		if ( isset( $input['kp_ja_json_permalink'] ) ) {
			$sanitary_values['kp_ja_json_permalink'] = sanitize_text_field( $input['kp_ja_json_permalink'] );
		}
		if ( isset( $input['kp_ja_json_cat_permalink'] ) ) {
			$sanitary_values['kp_ja_json_cat_permalink'] = sanitize_text_field( $input['kp_ja_json_cat_permalink'] );
		}
		if ( isset( $input['kp_ja_json_tag_permalink'] ) ) {
			$sanitary_values['kp_ja_json_tag_permalink'] = sanitize_text_field( $input['kp_ja_json_tag_permalink'] );
		}
		if ( isset( $input['kp_ja_article_display_count'] ) ) {
			$sanitary_values['kp_ja_article_display_count'] = intval( $input['kp_ja_article_display_count'] );
        }
		if ( isset( $input['kp_ja_article_count'] ) ) {
			$sanitary_values['kp_ja_article_count'] = intval( $input['kp_ja_article_count'] );
        }
		if ( isset( $input['kp_ja_article_specific_cats'] ) ) {
			$sanitary_values['kp_ja_article_specific_cats'] = sanitize_text_field( $input['kp_ja_article_specific_cats'] );
		}
		if ( isset( $input['kp_ja_article_specific_tags'] ) ) {
			$sanitary_values['kp_ja_article_specific_tags'] = sanitize_text_field( $input['kp_ja_article_specific_tags'] );
		}
		if ( isset( $input['kp_ja_article_specific_dates'] ) ) {
			$sanitary_values['kp_ja_article_specific_dates'] = sanitize_text_field( $input['kp_ja_article_specific_dates'] );
		}

		// return our sanitized values
		return $sanitary_values;
    }

}
