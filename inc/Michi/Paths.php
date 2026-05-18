<?php
/**
 * Paths/version helpers for Michi theme assets (stylesheet directory).
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi;

/**
 * Static helpers used by Michi_* components.
 */
final class Paths {

	/**
	 * Constructor guard.
	 */
	private function __construct() {
	}

	/**
	 * Absolute filesystem path to the active theme directory.
	 */
	public static function dir(): string {
		return get_stylesheet_directory();
	}

	/**
	 * URI to the active theme directory.
	 */
	public static function uri(): string {
		return get_stylesheet_directory_uri();
	}

	/**
	 * Theme version from style.css header.
	 */
	public static function version(): string {
		static $ver = null;
		if ( null === $ver ) {
			$v = wp_get_theme()->get( 'Version' );
			$ver = ( is_string( $v ) && '' !== $v ) ? $v : '1.0.0';
		}
		return $ver;
	}
}
