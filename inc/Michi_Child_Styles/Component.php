<?php
/**
 * Front-end enqueue for theme stylesheet (e.g. after Beaver Builder skin).
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Child_Styles;

use WP_Rig\WP_Rig\Component_Interface;
use WP_Rig\WP_Rig\Michi\Paths;

/**
 * Enqueues style.css with optional BB dependency.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-child-styles';
	}

	/**
	 * Register hooks.
	 */
	public function initialize() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 20 );
	}

	/**
	 * Enqueue main theme stylesheet.
	 */
	public function enqueue_styles(): void {
		$theme_path = Paths::dir() . '/style.css';
		$deps       = array();
		if ( wp_style_is( 'fl-automator-skin', 'registered' ) || wp_style_is( 'fl-automator-skin', 'enqueued' ) ) {
			$deps[] = 'fl-automator-skin';
		}
		wp_enqueue_style(
			'bonnix-michi-theme-style',
			Paths::uri() . '/style.css',
			$deps,
			file_exists( $theme_path ) ? (string) filemtime( $theme_path ) : Paths::version()
		);
	}
}
