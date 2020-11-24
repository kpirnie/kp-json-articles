<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOArt_Settings {

    // hold our options
    private $gyoart_options;

    // add in our settings
    private function gyoart_add_settings( ) {

        // initialize our settings
        $this -> init_settings( );

        // add the menu item
        $this -> add_menu( );

    }

    // initialize our settings
    protected function init_settings( ) {
        add_action( 'admin_init', function( ) {
			register_setting(
				'gyoart_option_group', // option_group
				'gyoart_option_name', // option_name
				array( $this, 'gyoart_sanitize' ) // sanitize_callback
            );
			add_settings_section(
				'gyoart_setting_section', // id
				'', // title
				function( ) { return false; }, // callback
				'gyoart_admin' // page
            );
			add_settings_field(
				'gyoart_json_endpoint', // id
				'What site are we pulling this from?', // title
				array( $this, 'gyoart_json_endpoint_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
			);
			add_settings_field(
				'gyoart_json_permalink', // id
				'Rewrite URL base?', // title
				array( $this, 'gyoart_json_permalink_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
			);
			add_settings_field(
				'gyoart_json_cat_permalink', // id
				'Rewrite Category URL base?', // title
				array( $this, 'gyoart_json_cat_permalink_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
			);
			add_settings_field(
				'gyoart_json_tag_permalink', // id
				'Rewrite Tag URL base?', // title
				array( $this, 'gyoart_json_tag_permalink_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
			);
			add_settings_field(
				'gyoart_article_display_count', // id
				'How many articles should we display per page?', // title
				array( $this, 'gyoart_article_display_count_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
			);
			add_settings_field(
				'gyoart_article_count', // id
				'How many articles should we pull?', // title
				array( $this, 'gyoart_article_count_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
			);
			add_settings_field(
				'gyoart_article_specific_cats', // id
				'Pull specific categories:', // title
				array( $this, 'gyoart_article_specific_cats_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
            );
			add_settings_field(
				'gyoart_article_specific_tags', // id
				'Pull specific tags:', // title
				array( $this, 'gyoart_article_specific_tags_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
            );
			add_settings_field(
				'gyoart_article_specific_dates', // id
				'Pull a specific date range:', // title
				array( $this, 'gyoart_article_specific_dates_callback' ), // callback
				'gyoart_admin', // page
				'gyoart_setting_section' // section
            );
        } );
    }

    // add the menu item
    protected function add_menu( ) {
		add_action( 'admin_menu', function( ) {
			add_submenu_page( 'edit.php?post_type=gyo_json_art', 
				__( 'Settings' ), 
				__( 'Settings' ), 
				'manage_options', 
				'gyo_art_settings',
				array( $this, 'create_settings_page' ) ); 
			add_submenu_page( 'edit.php?post_type=gyo_json_art', 
				__( 'Sync' ), 
				__( 'Sync' ), 
				'manage_options', 
				'gyo_art_settings&art_sync=1',
				function( ) {
					return '';
				} ); 
		} );
    }

    // create our settings page
	function create_settings_page( ) {
		$this -> gyoart_options = get_option( 'gyoart_option_name' );
		add_thickbox( );
		if( isset( $_GET['art_sync'] ) && $_GET['art_sync'] == '1' ){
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
			<form method="post" action="options.php" id="gyoa_form">
				<?php
					wp_nonce_field( 'update-options' );
					settings_fields( 'gyoart_option_group' );
					do_settings_sections( 'gyoart_admin' );
					//submit_button( );
				?>
				<p class="submit">
					<input name="submit" id="submit" class="button button-primary" value="Save Changes" type="submit"><br /><hr />
					<a id="sync" href="?post_type=gyo_json_art&page=gyo_art_settings&art_sync=1" class="button button-success">Sync Now</a><br />
					<small>Please be patient, as this may take awhile.</small>
					<script type="text/javascript">
						jQuery(document).ready(function() {   
							jQuery("#sync").click(function() {                 
								tb_show( "", "TB_inline?width=640&height=50&inlineId=sync-overlay" );
								jQuery('#gyoa_form').submit();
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
    public function gyoart_json_endpoint_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_json_endpoint]" id="gyoart_json_endpoint" value="%s" placeholder="%s"><br /><small><strong>NOTE: </strong>You will need to make sure your provider allows publicly accessing the Wordpress JSON API, in order for this to work.</small>',
            isset( $this->gyoart_options['gyoart_json_endpoint'] ) ? esc_attr( $this->gyoart_options['gyoart_json_endpoint']) : null,
            get_site_url( )
		);
    }

    public function gyoart_json_permalink_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_json_permalink]" id="gyoart_json_permalink" value="%s" placeholder="%s">',
            isset( $this->gyoart_options['gyoart_json_permalink'] ) ? esc_attr( $this->gyoart_options['gyoart_json_permalink']) : null,
            'our-articles'
		);
    }
    public function gyoart_json_cat_permalink_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_json_cat_permalink]" id="gyoart_json_cat_permalink" value="%s" placeholder="%s">',
            isset( $this->gyoart_options['gyoart_json_cat_permalink'] ) ? esc_attr( $this->gyoart_options['gyoart_json_cat_permalink']) : null,
            'category'
		);
    }
    public function gyoart_json_tag_permalink_callback( ) {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_json_tag_permalink]" id="gyoart_json_tag_permalink" value="%s" placeholder="%s">',
            isset( $this->gyoart_options['gyoart_json_tag_permalink'] ) ? esc_attr( $this->gyoart_options['gyoart_json_tag_permalink']) : null,
            'tag'
		);
	}
	public function gyoart_article_display_count_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_article_display_count]" id="gyoart_article_display_count" value="%s">',
			isset( $this->gyoart_options['gyoart_article_display_count'] ) ? esc_attr( $this->gyoart_options['gyoart_article_display_count']) : 5
		);
	}
	public function gyoart_article_count_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_article_count]" id="gyoart_article_count" value="%s"><br /><small>Wordpress has imposed a limit of 100 articles.</small>',
			isset( $this->gyoart_options['gyoart_article_count'] ) ? esc_attr( $this->gyoart_options['gyoart_article_count']) : 20
		);
	}
    public function gyoart_article_specific_cats_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_article_specific_cats]" id="gyoart_article_specific_cats" value="%s"><br /><small>Comma-delimited list of category slugs to pull from.  Leave blank to pull all.</small>',
			isset( $this->gyoart_options['gyoart_article_specific_cats'] ) ? esc_attr( $this->gyoart_options['gyoart_article_specific_cats']) : null
		);
	}
    public function gyoart_article_specific_tags_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_article_specific_tags]" id="gyoart_article_specific_tags" value="%s"><br /><small>Comma-delimited list of tag slugs to pull from.  Leave blank to pull all.</small>',
			isset( $this->gyoart_options['gyoart_article_specific_tags'] ) ? esc_attr( $this->gyoart_options['gyoart_article_specific_tags']) : null
		);
	}
    public function gyoart_article_specific_dates_callback() {
		printf(
			'<input class="regular-text" type="text" name="gyoart_option_name[gyoart_article_specific_dates]" id="gyoart_article_specific_dates" value="%s" placeholder="MM/YYYY - MM/YYYY"><br /><small>Leave blank to pull all.</small>',
			isset( $this->gyoart_options['gyoart_article_specific_dates'] ) ? esc_attr( $this->gyoart_options['gyoart_article_specific_dates']) : null
		);
	}

    // fields sanitization
    public function gyoart_sanitize( $input ) { 
        $sanitary_values = array();
		if ( isset( $input['gyoart_json_endpoint'] ) ) {
			$sanitary_values['gyoart_json_endpoint'] = sanitize_text_field( $input['gyoart_json_endpoint'] );
		}
		if ( isset( $input['gyoart_json_permalink'] ) ) {
			$sanitary_values['gyoart_json_permalink'] = sanitize_text_field( $input['gyoart_json_permalink'] );
		}
		if ( isset( $input['gyoart_json_cat_permalink'] ) ) {
			$sanitary_values['gyoart_json_cat_permalink'] = sanitize_text_field( $input['gyoart_json_cat_permalink'] );
		}
		if ( isset( $input['gyoart_json_tag_permalink'] ) ) {
			$sanitary_values['gyoart_json_tag_permalink'] = sanitize_text_field( $input['gyoart_json_tag_permalink'] );
		}
		if ( isset( $input['gyoart_article_display_count'] ) ) {
			$sanitary_values['gyoart_article_display_count'] = intval( $input['gyoart_article_display_count'] );
        }
		if ( isset( $input['gyoart_article_count'] ) ) {
			$sanitary_values['gyoart_article_count'] = intval( $input['gyoart_article_count'] );
        }
		if ( isset( $input['gyoart_article_specific_cats'] ) ) {
			$sanitary_values['gyoart_article_specific_cats'] = sanitize_text_field( $input['gyoart_article_specific_cats'] );
		}
		if ( isset( $input['gyoart_article_specific_tags'] ) ) {
			$sanitary_values['gyoart_article_specific_tags'] = sanitize_text_field( $input['gyoart_article_specific_tags'] );
		}
		if ( isset( $input['gyoart_article_specific_dates'] ) ) {
			$sanitary_values['gyoart_article_specific_dates'] = sanitize_text_field( $input['gyoart_article_specific_dates'] );
		}

		return $sanitary_values;
    }

}
