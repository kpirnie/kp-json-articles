<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_JA_Widgets {

	// add in a few custom widgets
	private function kp_ja_add_widgets( ) {

		// register our widgets
		register_widget( 'KP_JA_Cat_Widget' );
		register_widget( 'KP_JA_Tag_Widget' );
		register_widget( 'KP_JA_Recent_Widget' );
	}

}

// Build our recent posts widget
class KP_JA_Recent_Widget extends WP_Widget {

	// fire up our widget functionality
	function __construct( ) {
		parent::__construct( 'KP_JA_Recent_Widget',
							'JSON Recent Articles',
							array( 'description' => 'Displays your recent JSON Articles.' ) );
	}
	
	// hook the update
	function update( $new, $old ) {
		$_old = $old;
		$_old['title'] = strip_tags( $new['title'] );
		$_old['numberOfPosts'] = strip_tags( $new['numberOfPosts'] );		
		return $_old;
	}
	
	// hook the actual widget form
	function form( $inst ) {
		$title = ( $inst ) ? esc_attr( $inst['title'] ) : '' ;
		$numberOfPosts = ( $inst ) ? esc_attr( $inst['numberOfPosts'] ) : 5 ;
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'numberOfPosts' ); ?>"><?php echo __( 'Title' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" />
		</p>
		<p>
			<label for="<?php echo $this->get_field_id( 'numberOfPosts' ); ?>"><?php echo __( 'Number of Posts' ); ?></label>
			<select id="<?php echo $this->get_field_id( 'numberOfPosts' ); ?>" name="<?php echo $this->get_field_name( 'numberOfPosts' ); ?>">
			<?php
				for( $x = 1; $x <= 10; ++$x ) {
					?>
					<option <?php echo $x == $numberOfPosts ? 'selected="selected"' : ''; ?> value="<?php echo $x; ?>"><?php echo $x; ?></option>
					<?php
				}
				?>
			</select>
		</p>
		<?php
	}	
	
	function widget( $args, $inst ){
		extract( $args );
		global $is_widget;
		$is_widget = true;
		$title = apply_filters( 'widget_title', $inst['title'] );
		$num_posts = $inst['numberOfPosts'];
		echo $before_widget;
		if( $title ) {
			echo $before_title . $title . $after_title;
		}
		$this -> get_kp_ja_recents( $num_posts );
		echo $after_widget;
	}
	
	function get_kp_ja_recents( $num_posts ) {
		
		$qry = new WP_Query( array( 
			'post_type' => 'kp_json_art', 'posts_per_page' => $num_posts, 'orderby' => 
			'date', 'order' => 'DESC' ) );
		$rs = $qry->get_posts( );
		if( $rs ){
			echo '<ul>';
			foreach($rs as $p) {
				$_link = get_the_permalink( $p -> ID );
				echo '<li>';
				echo '	<a href="' . $_link . '" title="' . $p -> post_title . '">';
				echo $p -> post_title;
				echo '	</a>';
				echo '</li>';
			}
			echo '</ul>';
		}
		wp_reset_query();
	}
}

// Build our tag cloud widget
class KP_JA_Tag_Widget extends WP_Widget {
	
	function __construct( ) {

		parent::__construct( 'KP_JA_Tag_Widget',
							'JSON Article Tags',
							array( 'description' => 'Displays your JSON Article Tags Cloud.' ) );
	}
	
	function update( $new, $old ) {
		$_old = $old;
		$_old['title'] = strip_tags( $new['title'] );
		return $_old;
	}
	
	function form( $inst ) {
		$title = ( $inst ) ? esc_attr( $inst['title'] ) : '' ;
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php echo __( 'Title' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" />
		</p>
		<?php
	}	
	
	function widget( $args, $inst ){
		extract( $args );
		$title = apply_filters( 'widget_title', $inst['title'] );
		echo $before_widget;
		if( $title ) {
			echo $before_title . $title . $after_title;
		}
		echo '<p>';
		$this -> get_kp_ja_tags( );
		echo '</p>';
		echo $after_widget;
	}
	
	function get_kp_ja_tags( ) {
		wp_tag_cloud( array( 'taxonomy' => 'kp_json_art_tags', 'echo' => true ) );
	}
}

// Build our category widget
class KP_JA_Cat_Widget extends WP_Widget {
	
	function __construct( ) {
		parent::__construct( 'KP_JA_Cat_Widget',
							'JSON Article Categories',
							array( 'description' => 'Displays your JSON Article Categories.' ) );
	}
	
	function update( $new, $old ) {
		$_old = $old;
		$_old['title'] = strip_tags( $new['title'] );
		$_old['hierarchical'] = ! empty( $new['hierarchical'] ) ? 1 : 0;
        $_old['count'] = ! empty( $new['count'] ) ? 1 : 0;
        $_old['dropdown'] = ! empty( $new['dropdown'] ) ? 1 : 0;
		return $_old;
	}
	
	function form( $inst ) {
		$hierarchical = filter_var( $inst['hierarchical'], FILTER_VALIDATE_BOOLEAN ) ?? false;
		$showcount = filter_var( $inst['count'], FILTER_VALIDATE_BOOLEAN ) ?? false;
		$dropdown = filter_var( $inst['dropdown'], FILTER_VALIDATE_BOOLEAN ) ?? false;
		$title = ( $inst ) ? esc_attr( $inst['title'] ) : '' ;
		?>
		<p>
			<label for="<?php echo $this->get_field_id( 'title' ); ?>"><?php echo __( 'Title' ); ?></label>
			<input class="widefat" id="<?php echo $this->get_field_id( 'title' ); ?>" name="<?php echo $this->get_field_name( 'title' ); ?>" type="text" value="<?php echo $title; ?>" />
		</p>
		<div class="all-options">
			<input type="checkbox" class="checkbox" id="<?php echo $this->get_field_id('count'); ?>" name="<?php echo $this->get_field_name('count'); ?>"<?php checked( $showcount ); ?> />
			<label for="<?php echo $this->get_field_id('count'); ?>"><?php _e( 'Show Post Counts' ); ?></label><br />
			<input type="checkbox" class="checkbox" id="<?php echo $this->get_field_id('hierarchical'); ?>" name="<?php echo $this->get_field_name('hierarchical'); ?>"<?php checked( $hierarchical ); ?> />
			<label for="<?php echo $this->get_field_id('hierarchical'); ?>"><?php _e( 'Show Hierarchy' ); ?></label><br/>
			<input type="checkbox" class="checkbox" id="<?php echo $this->get_field_id('dropdown'); ?>" name="<?php echo $this->get_field_name('dropdown'); ?>"<?php checked( $dropdown ); ?> />
			<label for="<?php echo $this->get_field_id('dropdown'); ?>"><?php _e( 'Display as Dropdown' ); ?></label><br /><br />
		</div>
		<?php
	}	
	
	function widget( $args, $inst ){
		extract( $args );
		$title = apply_filters( 'widget_title', $inst['title'] );
		echo $before_widget;
		if( $title ) {
			echo $before_title . $title . $after_title;
		}
		$this -> get_kp_ja_cats( 0, $inst );
		echo $after_widget;
	}
	
	function get_kp_ja_cats( $_parent, $inst ) {
		// get the settings
		$hierarchical = filter_var( $inst['hierarchical'], FILTER_VALIDATE_BOOLEAN ) ?? false;
		$showcount = filter_var( $inst['count'], FILTER_VALIDATE_BOOLEAN ) ?? false;
		$dropdown = filter_var( $inst['dropdown'], FILTER_VALIDATE_BOOLEAN ) ?? false;
		// we'll also need the set permalink slug from the plugin options
		$_cat_rewrite = ( empty( get_option( 'kp_ja_option_name' )['kp_ja_json_cat_permalink'] ) ) ? 'category' : get_option( 'kp_ja_option_name' )['kp_ja_json_cat_permalink'];
		if( $dropdown ) {
			$args = array(
				'orderby' => 'name',
				'order' => 'ASC', 
				'show_option_all'    => false,
				'show_option_none'   => '',
				'show_count'         => $showcount,
				'echo'               => 1,
				'hierarchical'       => $hierarchical,
				'class'              => 'form-control',
				'depth'              => 0,
				'taxonomy'           => 'kp_json_art_cats',
				'hide_if_empty'      => true, 
				'parent' => $_parent,
				'show_option_none' => 'Select Category',
				'value_field' => 'slug',
			);

			?>
			<form action="<?php echo get_bloginfo( 'url' ); ?>" method="get">
				<?php wp_dropdown_categories( $args ); ?>
				<script type="text/javascript">
					var dropdown = document.getElementById("cat");
					function onCatChange() {
						if ( dropdown.options[dropdown.selectedIndex].value != -1 ) {
							location.href = "<?php echo $_cat_rewrite; ?>/" + dropdown.options[dropdown.selectedIndex].value;
						}
					}
					dropdown.onchange = onCatChange;
				</script>
			</form>
			<?php
		} else {
			$args = array(
				'orderby' => 'name',
				'order' => 'ASC', 
				'show_option_all'    => false,
				'show_option_none'   => '',
				'show_count'         => $showcount,
				'echo'               => 1,
				'hierarchical'       => $hierarchical,
				'class'              => 'form-control',
				'depth'              => 0,
				'taxonomy'           => 'kp_json_art_cats',
				'hide_if_empty'      => true, 
				'parent' => $_parent
			);
			$terms = get_terms( $args );
				?>
				<ul class="kp_ja-cats-widget-list">
					<?php
						foreach( $terms as $term ) {
							$term_link = get_term_link( $term );
							if ( is_wp_error( $term_link ) ) {
								continue;
							}
							echo '<li>';
							echo '	<a href="' . esc_url( $term_link ) . '">';
							echo $term->name;
							echo '	</a>';
							echo ' (' . $term -> count . ')';
							$this -> get_kp_ja_cats( $term -> term_id, $inst );
							echo '</li>';
						}
					?>
			</ul>			
			<?php
		}
	}
	
}
