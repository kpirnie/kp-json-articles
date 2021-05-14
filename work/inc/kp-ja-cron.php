<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

// check if the class already exists
if( ! class_exists( 'KP_JA_Cron' ) ) {

    class KP_JA_Cron {

        // create the cron job
        public function kp_ja_create_cron_job( ) : void {

            // get the span setting
            $_span = get_ja_option( 'article_sync_span' );

            // create a hook to run our sync
            add_action( 'kp_ja_sync_cron', function( ) {
            
                // run the sync
                $this -> kp_ja_cron_run_sync( );
                
            } );

            // make sure we're only scheduling this once
            if( ! wp_next_scheduled( 'kp_ja_sync_cron' ) ) {

                // schedule the event
                wp_schedule_event( time( ), $_span, 'kp_ja_sync_cron' );  
            
            }

        }

        // the actual job
        private function kp_ja_cron_run_sync( ) : void {

            // include our sync class
            include_once( KPJA_PATH . '/sync/kp-ja-sync.php' );

            // fire it up
            $_sync = new KP_JA_Sync( );
            $_sync -> run_sync( );

        }

    }

}