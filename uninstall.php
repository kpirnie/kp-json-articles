<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) || ! WP_UNINSTALL_PLUGIN ||
	dirname( WP_UNINSTALL_PLUGIN ) != dirname( plugin_basename( __FILE__ ) ) ) {
	exit;
}


// delete our data
global $wpdb;

$p_table = $wpdb -> posts;
$pm_table = $wpdb -> postmeta;
$tr_table = $wpdb -> term_relationships;
$t_table = $wpdb -> terms;
$tt_table = $wpdb -> term_taxonomy;
$sql = "DELETE p, tr, pm FROM {$p_table} p LEFT JOIN {$tr_table} tr ON (p.ID = tr.object_id) LEFT JOIN {$pm_table} pm ON (p.ID = pm.post_id)
		WHERE p.post_type = 'gyo_json_art';";
$wpdb -> query( $sql );

$sql = "DELETE t, tt FROM {$t_table} t LEFT JOIN {$tt_table} tt ON (t.term_id = tt.term_id) WHERE tt.taxonomy IN ( 'gyo_json_art_cats' );";
$wpdb -> query( $sql );

$sql = "DELETE t, tt FROM {$t_table} t LEFT JOIN {$tt_table} tt ON (t.term_id = tt.term_id) WHERE tt.taxonomy IN ( 'gyo_json_art_tags' );";
$wpdb->query( $sql );


// de-register the CPT
unregister_post_type( 'gyo_json_art' );

// remove our settings
unregister_setting( 'gyoart_option_group', 'gyoart_option_name' );
