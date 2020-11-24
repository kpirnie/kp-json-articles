<?php

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

/*
Plugin Name:  KP JSON Articles
Plugin URI:   https://kevinpirnie
Description:  KP JSON Articles pulls in articles from another wordpress site based on the json endpoint configured
Version:      0.1.91
Author:       Kevin C Pirnie
Author URI:   https://kevinpirnie.com
License:      GPLv2
License URI:  http://www.gnu.org/licenses/gpl-2.0.html
*/

// Include our "work"
require dirname( __FILE__ ) . '/work/common.php';
