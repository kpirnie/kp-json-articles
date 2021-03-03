<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// we also only want to allow CLI access
defined( 'WP_CLI' ) OR die( 'Only CLI access allowed' );

// check if the class already exists
if( ! class_exists( 'KP_JA_CLI' ) ) {

    class KP_JA_CLI {

        public function __construct( ) {

            // add the actual command
            WP_CLI::add_command( 'kp_ja sync', function( ) {

                // include our syncing class
                include_once( KPJA_PATH . '/sync/kp-ja-sync.php' );

                // pull in the sync class and run it
                $_sync = new KP_JA_Sync( );
                $_sync -> run_sync( );

            } );
            
        }

    }

}