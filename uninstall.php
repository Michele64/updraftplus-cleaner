<?php
/**
 * Removes all own data when the plugin is deleted.
 * Die Daten von UpdraftPlus selbst (updraft_*) bleiben unangetastet.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'udpc_settings' );
delete_option( 'udpc_redirect_after_activation' );
delete_transient( 'udpc_last_result' );

wp_clear_scheduled_hook( 'udpc_scheduled_cleanup' );
