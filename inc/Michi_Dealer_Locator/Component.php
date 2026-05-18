<?php
/**
 * Dealer finder shortcode, assets, and REST API routes.
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Dealer_Locator;

use WP_Rig\WP_Rig\Component_Interface;
use WP_Rig\WP_Rig\Michi\Paths;

/**
 * [michi_dealer_finder] + /wp-json/michi/v1/* .
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-dealer-locator';
	}

	/**
	 * Register REST routes and shortcode.
	 */
	public function initialize() {
		add_action(
			'rest_api_init',
			static function () {
				Rest_Data::instance()->register_routes();
			}
		);
		add_shortcode( 'michi_dealer_finder', array( $this, 'dealer_finder_shortcode' ) );
	}

	/**
	 * Enqueue dealer finder CSS/JS module.
	 */
	public function enqueue_dealer_finder_assets(): void {
		wp_enqueue_style(
			'michi-dealer-finder-style',
			Paths::uri() . '/assets/css/dealer-finder/style.css',
			array(),
			Paths::version()
		);

		wp_enqueue_script_module(
			'michi-dealer-finder-view',
			Paths::uri() . '/assets/js/dealer-finder/dealer-finder.js',
			array( '@wordpress/interactivity' ),
			Paths::version()
		);
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array<string, string>|string|null $atts Attributes.
	 */
	public function dealer_finder_shortcode( $atts ): string {
		$data = Rest_Data::instance();

		$atts = shortcode_atts(
			array(
				'heading'      => __( 'Find a Dealer by Country & State/Region', 'wp-rig' ),
				'subheading'   => __( 'Select your state from the list below to jump directly to available authorized dealers.', 'wp-rig' ),
				'show_sidebar' => 'yes',
			),
			$atts,
			'michi_dealer_finder'
		);

		$show_sidebar = in_array( strtolower( (string) $atts['show_sidebar'] ), array( 'yes', '1', 'true' ), true );

		$this->enqueue_dealer_finder_assets();

		$countries_list        = $data->get_countries();
		$selected_country      = sanitize_text_field( get_query_var( 'dealer_country', '' ) ) ?: 'united-states';
		$selected_state        = sanitize_text_field( get_query_var( 'dealer_state', '' ) );
		$states_list           = $data->get_states_by_country_slug( $selected_country );
		$dealers_by_cs         = $data->get_dealers_by_country_and_state();
		$selected_country_name = $data->get_country_name_by_slug( $selected_country ) ?: 'United States';
		$selected_state_name   = $data->get_state_name_by_slug( $selected_state, $selected_country ) ?: '';
		$selected_dealers      = array();
		if ( $selected_country_name && $selected_state_name && isset( $dealers_by_cs[ $selected_country_name ][ $selected_state_name ] ) ) {
			$selected_dealers = $dealers_by_cs[ $selected_country_name ][ $selected_state_name ];
		}
		$dealer_count = count( $selected_dealers );

		wp_interactivity_state(
			'michi-dealer-finder',
			array(
				'baseUrl'         => get_home_url() . '/dealers/',
				'countries'       => $countries_list,
				'dealers'         => $dealers_by_cs,
				'selectedCountry' => $selected_country,
				'selectedState'   => $selected_state,
			)
		);

		$context_args = array(
			'statesList'          => $states_list,
			'selectedCountryName' => $selected_country_name,
			'selectedStateName'   => $selected_state_name,
			'noDealersText'       => 'There are no authorized Michi dealers in ' . $selected_state_name . ' yet — but we’re growing. If you’re a specialist audio retailer passionate about high-performance audio, we’d love to hear from you.',
			'dealersList'         => $selected_dealers,
			'dealerCount'         => $dealer_count,
			'dealerCountText'     => 'NO DEALERS CURRENTLY LISTED',
		);
		if ( $selected_country_name && $selected_state_name ) {
			$context_args['dealersList'] = $selected_dealers;
			if ( $dealer_count > 0 ) {
				$context_args['dealerCountText'] = sprintf(
					/* translators: %s: number of dealers */
					_n( '%s Authorized Dealer', '%s Authorized Dealers', $dealer_count, 'wp-rig' ),
					$dealer_count
				);
			}
		}

		ob_start();
		?>
		<div class="michi-dealer-finder" data-wp-interactive="michi-dealer-finder" <?php echo wp_interactivity_data_wp_context( $context_args ); ?>>
			<div class="dealer-finder-content">
				<?php if ( $show_sidebar ) : ?>
					<aside class="dealer-states-sidebar">
						<div class="dealer-finder-filters">
							<div class="filter-group">
								<label for="country-select"><?php esc_html_e( 'CHOOSE A COUNTRY', 'wp-rig' ); ?></label>

								<select id="country-select" data-wp-bind--value="state.selectedCountry"
									data-wp-on--change="actions.selectCountry">
									<option value="">
										<?php esc_html_e( 'Select a country', 'wp-rig' ); ?>
									</option>
									<template data-wp-each="state.countries" data-wp-each-key="context.item.slug">
										<option data-wp-bind--value="context.item.slug" data-wp-text="context.item.name"></option>
									</template>
								</select>

							</div>
						</div>
						<h3 data-wp-bind--hidden="!state.selectedCountry"><?php esc_html_e( 'STATE/REGION', 'wp-rig' ); ?></h3>
						<ul id="states-list">
							<template data-wp-each="context.statesList" data-wp-each-key="context.item.slug">
								<li>
									<a data-wp-bind--href="state.baseUrl + '/' + state.selectedCountry + '/' + context.item.slug"
										data-wp-on--click="actions.selectState" data-wp-class--active="callbacks.isStateActive"
										data-wp-text="context.item.name"></a>
								</li>
							</template>
						</ul>

						<div class="filter-group" data-wp-bind--hidden="!state.selectedCountry">
							<select id="state-list-mobile" data-wp-bind--value="state.selectedState"
								data-wp-on--change="actions.selectStateMobile" class="mobile-state-select">
								<option value="">
									<?php esc_html_e( 'Select a state', 'wp-rig' ); ?>
								</option>
								<template data-wp-each="context.statesList" data-wp-each-key="context.item.slug">
									<option data-wp-bind--value="context.item.slug" data-wp-text="context.item.name"></option>
								</template>
							</select>
						</div>
					</aside>
				<?php endif; ?>
				<div class="dealer-results">

					<p data-wp-bind--hidden="!callbacks.shouldShowStatePrompt">
						<?php esc_html_e( 'Please select a state or region from the list.', 'wp-rig' ); ?>
					</p>

					<p data-wp-bind--hidden="!callbacks.shouldShowCountryPrompt">
						<?php esc_html_e( 'Please select a country to begin.', 'wp-rig' ); ?>
					</p>

					<div id="dealer-listings" data-wp-bind--hidden="!state.selectedState">
						<h2 class="state-heading" data-wp-bind--id="state.selectedState" data-wp-text="context.selectedStateName">
						</h2><span class="dealer-count" data-wp-text="context.dealerCountText"></span>

						<div class="empty-region-card" data-wp-bind--hidden="!callbacks.isDealersListEmpty">
							<div class="empty-region-icon"><img src="<?php echo esc_url( home_url( '/wp-content/uploads/2026/04/shake.png' ) ); ?>"
									alt="<?php esc_attr_e( 'Become a dealer', 'wp-rig' ); ?>"></div>
							<h3 class="empty-region-heading"><?php esc_html_e( 'Become a Michi Dealer', 'wp-rig' ); ?></h3>
							<p class="empty-region-text" data-wp-text="context.noDealersText"></p>
							<a href="<?php echo esc_url( home_url( '/become-a-dealer' ) ); ?>" class="empty-region-cta"><?php esc_html_e( 'Apply to become a dealer →', 'wp-rig' ); ?></a>
						</div>


						<template data-wp-each="context.dealersList" data-wp-each-key="context.item.id">
							<div class="dealer-card">
								<h3 class="dealer-name" data-wp-text="context.item.name"></h3>
								<p class="dealer-address" data-wp-text="context.item.fullAddress"></p>
								<div class="dealer-contact-info">
									<span class="dealer-phone"><strong><?php esc_html_e( 'PHONE', 'wp-rig' ); ?></strong>
										<a data-wp-bind--href="context.item.phoneUrl" data-wp-text="context.item.phone" target="_blank"
											rel="noopener"></a>
									</span>

									<span class="dealer-website">
										<strong><?php esc_html_e( 'WEB', 'wp-rig' ); ?></strong>
										<a data-wp-bind--href="context.item.websiteUrl" target="_blank" rel="noopener"
											data-wp-text="context.item.website"></a>
									</span>
								</div>
								<p class="dealer-types"><strong><?php esc_html_e( 'SERVICES:', 'wp-rig' ); ?></strong>
									<span data-wp-text="context.item.services"></span>
								</p>
							</div>
						</template>
					</div>
				</div>
			</div>
		</div>
		<?php
		$html = ob_get_clean();
		return function_exists( 'wp_interactivity_process_directives' )
			? wp_interactivity_process_directives( $html )
			: $html;
	}
}
