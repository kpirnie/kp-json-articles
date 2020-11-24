<?php
// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait GYOArt_Sidebar {

    // add in our sidebar
    private function gyoart_add_sidebar( ) {
        register_sidebar(
            array (
                'name' => __( 'JSON Articles' ),
                'id' => 'gyoart_sidebar',
                'description' => __( 'Widgets in this sidebar will be shown on the JSON Article pages.' ),
                'before_widget' => '<div class="widget-content">',
                'after_widget' => "</div>",
                'before_title' => '<h2 class="widget-title">',
                'after_title' => '</h2>',
            )
        );
}

}