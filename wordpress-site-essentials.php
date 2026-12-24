<?php
/**
 * Plugin Name:       Site Essentials
 * Plugin URI:        https://github.com/WebDesignJam1/wordpress-site-essentials
 * Description:       Launch-day basics for a client site: branded login screen, head cleanup, XML-RPC switch and Organization + Breadcrumb schema.
 * Version:           1.0.0
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Author:            WebDesignJam
 * Author URI:        https://github.com/WebDesignJam1
 * License:           MIT
 * Text Domain:       site-essentials
 *
 * @package SiteEssentials
 */

defined( 'ABSPATH' ) || exit;

define( 'SITE_ESSENTIALS_FILE', __FILE__ );

require_once __DIR__ . '/includes/class-options.php';
require_once __DIR__ . '/includes/class-settings-page.php';
require_once __DIR__ . '/includes/class-login-branding.php';
require_once __DIR__ . '/includes/class-cleanup.php';
require_once __DIR__ . '/includes/class-schema.php';

add_action(
	'plugins_loaded',
	static function () {
		$options = new Site_Essentials\Options();

		( new Site_Essentials\Settings_Page( $options ) )->register();

		if ( $options->enabled( 'login_branding' ) ) {
			( new Site_Essentials\Login_Branding( $options ) )->register();
		}
		if ( $options->enabled( 'head_cleanup' ) || $options->enabled( 'disable_xmlrpc' ) ) {
			( new Site_Essentials\Cleanup( $options ) )->register();
		}
		if ( $options->enabled( 'schema' ) ) {
			( new Site_Essentials\Schema() )->register();
		}
	}
);
