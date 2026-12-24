<?php
/**
 * Reads and sanitizes the plugin options.
 *
 * @package SiteEssentials
 */

namespace Site_Essentials;

defined( 'ABSPATH' ) || exit;

/**
 * One option row holds everything, so there is a single autoloaded query.
 */
class Options {

	const NAME = 'site_essentials';

	/**
	 * Default values.
	 *
	 * @return array<string, int|string>
	 */
	public static function defaults() {
		return array(
			'login_branding'   => 1,
			'login_background' => '#0f172a',
			'login_button'     => '#2563eb',
			'head_cleanup'     => 1,
			'disable_xmlrpc'   => 1,
			'schema'           => 1,
		);
	}

	/**
	 * All options, merged with the defaults.
	 *
	 * @return array<string, int|string>
	 */
	public function all() {
		return wp_parse_args( (array) get_option( self::NAME, array() ), self::defaults() );
	}

	/**
	 * Single option value.
	 *
	 * @param string $key Option key.
	 * @return int|string
	 */
	public function get( $key ) {
		$all = $this->all();
		return isset( $all[ $key ] ) ? $all[ $key ] : '';
	}

	/**
	 * Whether a switch is on.
	 *
	 * @param string $key Option key.
	 * @return bool
	 */
	public function enabled( $key ) {
		return (bool) $this->get( $key );
	}

	/**
	 * Sanitize callback for register_setting().
	 *
	 * @param mixed $input Raw form input.
	 * @return array<string, int|string>
	 */
	public static function sanitize( $input ) {
		$input = is_array( $input ) ? $input : array();
		$clean = array();

		foreach ( self::defaults() as $key => $default ) {
			if ( is_int( $default ) ) {
				$clean[ $key ] = empty( $input[ $key ] ) ? 0 : 1;
				continue;
			}
			$color         = isset( $input[ $key ] ) ? sanitize_hex_color( $input[ $key ] ) : '';
			$clean[ $key ] = $color ? $color : $default;
		}

		return $clean;
	}
}
