<?php
/** 
 * Documentation
 * 
 * This is the documentation admin page
 * 
 * @since 7.3
 * @author Kevin Pirnie <me@kpirnie.com>
 * @package Kevin's Framework
 * 
*/

// We don't want to allow direct access to this
defined( 'ABSPATH' ) OR die( 'No direct script access allowed' );

?>
<style type="text/css">
.kpja_settings {margin:0 0 10px 25px;list-style:disc;}
</style>
<h3>Main Settings</h3>
<ul class="kpja_settings">
    <li><strong>Page: </strong> <code>wp-admin/edit.php?post_type=kp_json_art&page=kpja_settings</code></li>
    <li>
        <h4>Site URL</h4>
        <p>The full URL to the site you wish to attempt to pull articles from, ex...  http(s)://yoursite.com</p>
        <p><strong>NOTES: </strong> The site you are pulling from must allow the JSON API, and you do not need to know the endpoints for the posts, the plugin takes care of that for you.</p>
    </li>
    <li>
        <h4>Article Permalink</h4>
        <p>The base permalink for displaying the articles.</p>
    </li>
    <li>
        <h4>Category Permalink</h4>
        <p>The base permalink for displaying the article categories.</p>
    </li>
    <li>
        <h4>Tag Permalink</h4>
        <p>The base permalink for displaying the article tags.</p>
    </li>
    <li>
        <h4>Article Display Count</h4>
        <p>How many articles should be displayed per page?</p>
    </li>
    <li>
        <h4>Article Pull Count</h4>
        <p>How many articles should the sync pull?</p>
        <p><strong>NOTE: </strong> Wordpress JSON only allows a maximum of 100 articles.</p>
    </li>
    <li>
        <h4>Category Filter</h4>
        <p>Comma-delimited list of categories from the originating site to pull the articles from.</p>
        <p><strong>NOTE: </strong> Defaults to all Categories</p>
    </li>
    <li>
        <h4>Tag Filter</h4>
        <p>Comma-delimited list of tags from the originating site to pull the articles from.</p>
        <p><strong>NOTE: </strong> Defaults to all Tags</p>
    </li>
    <li>
        <h4>Date Filter - Start</h4>
        <p>"Published On" start date pull the articles from the originating site.</p>
        <p><strong>NOTE: </strong> Defaults to all</p>
    </li>
    <li>
        <h4>Date Filter - End</h4>
        <p>"Published On" end date pull the articles from the originating site.</p>
        <p><strong>NOTE: </strong> Defaults to all</p>
    </li>
</ul>
<h3>Sync Settings</h3>
<ul class="kpja_settings">
    <li><strong>Page: </strong> <code>wp-admin/edit.php?post_type=kp_json_art&page=kpja_sync</code></li>
    <li>
        <h4>Sync Span</h4>
        <p>Select the span of time that you would like to sync the articles.  Pulls the pre-exising Wordpress scheduling.</p>
    </li>
    <li>
        <h4>Manual Sync</h4>
        <p>Click to manually sync the articles, please stay on the page while it is running to prevent any interuptions.</p>
        <p><strong>NOTE: </strong> I do not recommend doing this for any pull over 10 or so articles.  It could timeout.</p>
    </li>
    <li>
        <h4>CLI Sync</h4>
        <p>Log into your webservers shell, and run the following command in your sites root: <code>wp kp_ja sync</code>.</p>
        <p>NOTE: If your site is a multisite install, specifically a subdomain type, please add this flag to your command: <code>--url=http(s)://THEURLTOYOURSITE.ext</code></p>
    </li>
</ul>
<h3>Sidebar &amp; Widgets</h3>
<ul class="kpja_settings">
<li>
        <h4>Sidebar - JSON Articles</h4>
        <p>We added a sidebar for use in the article templates if you need to.</p>
    </li>
    <li>
        <h4>Widgets</h4>
        <ul class="kpja_settings">
            <li>
                <h4>JSON Article Categories</h4>
                <p>Works exactly like the built-in "Categories" widget, except pulls from these JSON Articles.</p>
            </li>
            <li>
                <h4>JSON Article Tags</h4>
                <p>Displays a tag cloud of the JSON Articles Tags.</p>
            </li>
            <li>
                <h4>JSON Recent Articles</h4>
                <p>Displays a menu of the most recent JSON Articles.</p>
            </li>
        </ul>
    </li>
</ul>
<h3>Articles and Templates</h3>
<ul class="kpja_settings">
    <li>
        <h4>Files - main location: <code>wp-content/THISPLUGIN/templates/*</code></h4>
        <p>To override our template simply copy them to your themes root directory, and make your modifications.</p>
        <ul class="kpja_settings">
        <li>
                <code>kpja-archives.php</code>
                <p>This is the main article listing page, just like your <code>archive.php</code> or <code>index.php</code> template files.</p>
            </li>
            <li>
                <code>kpja-category.php</code>
                <p>This is the article category listing page, just like your <code>category.php</code> template file.</p>
            </li>
            <li>
                <code>kpja-single.php</code>
                <p>This is the single article page, just like your <code>single.php</code> template file.</p>
            </li>
            <li>
                <code>kpja-tag.php</code>
                <p>This is the article tag listing page, just like your <code>tag.php</code> template file.</p>
            </li>
        </ul>
    </li>
</ul>
