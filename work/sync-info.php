<?php
/** 
 * Sync Info
 * 
 * This is the sync info admin page
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Framework
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) || die( 'No direct script access allowed' );

?>
<h1>Sync Information</h1>
<p>
    We hook into Wordpress Cron to schedule the syncing of your configured articles.  
    Unfortunately, this does not work quite like a server based cron job, and will only fire off when you have browsers clicking through your site.  
    However, It will fire the job the next available slot.
</p>
<p>If you would like to force the sync to occur right now, click the button.  Please only click the button once, and keep this window open until you receive a message back that the sync has been completed.</p>
<button class="button button-primary button-large kpja-sync-button" type="button">Manually Sync Now</button>
<div class="kpja-sync-message"></div>