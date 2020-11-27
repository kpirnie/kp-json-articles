<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

trait KP_JA_Processor {

    // process the pull
    private function kp_ja_do_the_pull( ) {

        // do we really need to do the sync?
        $_sync = filter_var( ( $_GET['kp_ja_art_sync'] ) ?? false, FILTER_VALIDATE_BOOLEAN );

        // if we do, run it
        if( $_sync ) {

            // run the actual sync
            $_sync = new KP_JA_CLI_Sync( );

            // now run it
            $_sync -> run_sync( );

            // clean up
            unset( $_sync );

        }

    }

}