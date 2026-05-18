<?php
/**
 * ACF Local JSON paths for Michi field groups.
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_ACF_Config;

use WP_Rig\WP_Rig\Component_Interface;
use WP_Rig\WP_Rig\Michi\Paths;

/**
 * Points ACF Local JSON to this theme's acf-json directory.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-acf-config';
	}

	/**
	 * Register filters.
	 */
	public function initialize() {
		add_filter( 'acf/settings/save_json', array( $this, 'acf_json_save_point' ) );
		add_filter( 'acf/settings/load_json', array( $this, 'acf_json_load_point' ) );
	}

	/**
	 * Save path for ACF JSON.
	 *
	 * @param string $path Default path.
	 */
	public function acf_json_save_point( string $path ): string {
		return Paths::dir() . '/acf-json';
	}

	/**
	 * Load paths for ACF JSON.
	 *
	 * @param string[] $paths Paths.
	 * @return string[]
	 */
	public function acf_json_load_point( array $paths ): array {
		unset( $paths[0] );
		$paths[] = Paths::dir() . '/acf-json';
		return $paths;
	}
}
