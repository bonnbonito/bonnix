<?php
/**
 * Beaver Builder module tweaks (optional plugin).
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Beaver_Builder;

use WP_Rig\WP_Rig\Component_Interface;

/**
 * Adds Interactivity API fields to BB Box module when Beaver Builder is active.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-beaver-builder';
	}

	/**
	 * Register Beaver Builder filters.
	 */
	public function initialize() {
		add_filter( 'fl_builder_register_module_settings_form', array( $this, 'box_register_module_settings_form' ), 10, 2 );
		add_filter( 'fl_builder_module_attributes', array( $this, 'box_module_attributes' ), 10, 2 );
	}

	/**
	 * Register Box module settings section.
	 *
	 * @param mixed[] $form Module form config.
	 * @param string  $slug Module slug.
	 * @return mixed[]
	 */
	public function box_register_module_settings_form( $form, $slug ) {
		if ( 'box' !== $slug || ! isset( $form['general']['sections'] ) || ! is_array( $form['general']['sections'] ) ) {
			return $form;
		}

		$form['general']['sections']['wp_interactivity'] = array(
			'title'  => __( 'Interactivity', 'wp-rig' ),
			'fields' => array(
				'wp_interactive_id' => array(
					'label'   => __( 'Interactive ID', 'wp-rig' ),
					'type'    => 'text',
					'default' => '',
				),
				'wp_router_region'  => array(
					'label'   => __( 'Router Region', 'wp-rig' ),
					'type'    => 'text',
					'default' => '',
				),
			),
		);

		return $form;
	}

	/**
	 * Output data-wp-* attributes on Box module root.
	 *
	 * @param array<string, mixed> $attrs  Attributes.
	 * @param object                  $module Module instance.
	 * @return array<string, mixed>
	 */
	public function box_module_attributes( $attrs, $module ) {
		if ( 'box' !== $module->slug || empty( $module->settings ) ) {
			return $attrs;
		}

		$s = $module->settings;

		if ( ! empty( $s->wp_interactive_id ) ) {
			$attrs['data-wp-interactive'] = esc_attr( $s->wp_interactive_id );
		}
		if ( ! empty( $s->wp_router_region ) ) {
			$attrs['data-wp-router-region'] = esc_attr( $s->wp_router_region );
		}

		return $attrs;
	}
}
