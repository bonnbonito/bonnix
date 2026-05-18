<?php
/**
 * GitHub theme update checker bootstrap.
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Updater;

use WP_Rig\WP_Rig\Component_Interface;
use WP_Rig\WP_Rig\Michi\Paths;

/**
 * Loads Plugin Update Checker for michi-theme releases.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-updater';
	}

	/**
	 * Require updater and attach to GitHub repo.
	 */
	public function initialize() {
		$updater_file = Paths::dir() . '/updater/updater.php';
		if ( ! file_exists( $updater_file ) ) {
			return;
		}

		require_once $updater_file;

		if ( ! class_exists( \TMM\PluginUpdateChecker\v5\PucFactory::class ) ) {
			return;
		}

		$checker = \TMM\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
			'https://github.com/bonn-tmm/michi-theme',
			Paths::dir() . '/functions.php',
			'michi-theme'
		);
		$checker->setBranch( 'master' );
	}
}
