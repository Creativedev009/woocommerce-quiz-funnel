<?php
/**
 * Uninstall WooCommerce Quiz Funnel.
 *
 * Runs only when the plugin is deleted from wp-admin. Removes the
 * settings options and the leads table. Deactivating the plugin
 * keeps everything.
 *
 * @package WooQuizFunnel
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'woo_quiz_funnel_settings' );
delete_option( 'woo_quiz_funnel_db_version' );

global $wpdb;
$wqf_table = $wpdb->prefix . 'woo_quiz_funnel_leads';
$wpdb->query( "DROP TABLE IF EXISTS {$wqf_table}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL
