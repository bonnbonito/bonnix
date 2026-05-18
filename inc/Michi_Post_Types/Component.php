<?php
/**
 * Michi dealer CPT, dealer_region taxonomy, rewrite rules.
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Post_Types;

use WP_Rig\WP_Rig\Component_Interface;
use WP_Term;

/**
 * Registers michi_dealer and dealer_region.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-post-types';
	}

	/**
	 * Register hooks.
	 */
	public function initialize() {
		add_action( 'init', array( $this, 'register_michi_dealer_cpt' ) );
		add_action( 'init', array( $this, 'register_dealer_region_taxonomy' ) );
		add_action( 'init', array( $this, 'allow_html_dealer_region_description' ) );
		add_action( 'dealer_region_edit_form_fields', array( $this, 'dealer_region_edit_description_field' ), 1 );
		add_action( 'dealer_region_add_form_fields', array( $this, 'dealer_region_add_description_field' ), 1 );
		add_action( 'init', array( $this, 'dealer_locator_rewrite_rules' ) );
		add_filter( 'query_vars', array( $this, 'dealer_locator_query_vars' ) );
		add_action( 'init', array( $this, 'flush_rewrite_rules' ), 999 );
		add_action( 'admin_footer', array( $this, 'dealer_region_hide_default_description' ) );
	}

	/**
	 * Register the Michi Dealer CPT.
	 */
	public function register_michi_dealer_cpt(): void {
		$labels = array(
			'name'                  => _x( 'Michi Dealers', 'Post type general name', 'wp-rig' ),
			'singular_name'         => _x( 'Michi Dealer', 'Post type singular name', 'wp-rig' ),
			'menu_name'             => _x( 'Michi Dealers', 'Admin Menu text', 'wp-rig' ),
			'name_admin_bar'        => _x( 'Michi Dealer', 'Add New on Toolbar', 'wp-rig' ),
			'add_new'               => __( 'Add New', 'wp-rig' ),
			'add_new_item'          => __( 'Add New Dealer', 'wp-rig' ),
			'new_item'              => __( 'New Dealer', 'wp-rig' ),
			'edit_item'             => __( 'Edit Dealer', 'wp-rig' ),
			'view_item'             => __( 'View Dealer', 'wp-rig' ),
			'all_items'             => __( 'All Dealers', 'wp-rig' ),
			'search_items'          => __( 'Search Dealers', 'wp-rig' ),
			'parent_item_colon'     => __( 'Parent Dealers:', 'wp-rig' ),
			'not_found'             => __( 'No dealers found.', 'wp-rig' ),
			'not_found_in_trash'    => __( 'No dealers found in Trash.', 'wp-rig' ),
			'archives'              => _x( 'Dealer archives', 'The post type archive label used in nav menus.', 'wp-rig' ),
			'insert_into_item'      => _x( 'Insert into dealer', 'Overrides the "Insert into post" phrase', 'wp-rig' ),
			'uploaded_to_this_item' => _x( 'Uploaded to this dealer', 'Overrides the "Uploaded to this post" phrase', 'wp-rig' ),
			'filter_items_list'     => _x( 'Filter dealers list', 'Screen reader text for the filter links', 'wp-rig' ),
			'items_list_navigation' => _x( 'Dealers list navigation', 'Screen reader text for the pagination', 'wp-rig' ),
			'items_list'            => _x( 'Dealers list', 'Screen reader text for the items list', 'wp-rig' ),
		);

		$args = array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => true,
			'rewrite'            => array( 'slug' => 'dealer' ),
			'capability_type'    => 'post',
			'has_archive'        => true,
			'hierarchical'       => false,
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-location',
			'show_in_rest'       => true,
			'supports'           => array( 'title', 'editor', 'thumbnail' ),
			'description'        => __( 'Michi authorized dealers and distributors.', 'wp-rig' ),
		);

		register_post_type( 'michi_dealer', $args );
	}

	/**
	 * Register the Dealer Region Taxonomy.
	 */
	public function register_dealer_region_taxonomy(): void {
		$labels = array(
			'name'                       => _x( 'Regions', 'Taxonomy general name', 'wp-rig' ),
			'singular_name'              => _x( 'Region', 'Taxonomy singular name', 'wp-rig' ),
			'search_items'               => __( 'Search Regions', 'wp-rig' ),
			'popular_items'              => __( 'Popular Regions', 'wp-rig' ),
			'all_items'                  => __( 'All Regions', 'wp-rig' ),
			'parent_item'                => __( 'Parent Region', 'wp-rig' ),
			'parent_item_colon'          => __( 'Parent Region:', 'wp-rig' ),
			'edit_item'                  => __( 'Edit Region', 'wp-rig' ),
			'update_item'                => __( 'Update Region', 'wp-rig' ),
			'add_new_item'               => __( 'Add New Region', 'wp-rig' ),
			'new_item_name'              => __( 'New Region Name', 'wp-rig' ),
			'separate_items_with_commas' => __( 'Separate regions with commas', 'wp-rig' ),
			'add_or_remove_items'        => __( 'Add or remove regions', 'wp-rig' ),
			'choose_from_most_used'      => __( 'Choose from the most used regions', 'wp-rig' ),
			'not_found'                  => __( 'No regions found.', 'wp-rig' ),
			'menu_name'                  => __( 'Regions', 'wp-rig' ),
			'back_to_items'              => __( '&larr; Back to Regions', 'wp-rig' ),
		);

		$args = array(
			'labels'            => $labels,
			'hierarchical'      => true,
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'dealer-region' ),
		);

		register_taxonomy( 'dealer_region', 'michi_dealer', $args );
	}

	/**
	 * Allow HTML in dealer_region taxonomy descriptions.
	 */
	public function allow_html_dealer_region_description(): void {
		remove_filter( 'pre_term_description', 'wp_filter_kses' );
		remove_filter( 'term_description', 'wp_kses_data' );
	}

	/**
	 * Rich text description on edit term screen.
	 *
	 * @param WP_Term $term Term.
	 */
	public function dealer_region_edit_description_field( WP_Term $term ): void {
		?>
<tr class="form-field term-description-wrap">
  <th scope="row"><label for="description">
	  <?php esc_html_e( 'Description', 'wp-rig' ); ?>
	</label></th>
  <td>
	<?php
				wp_editor(
					html_entity_decode( $term->description, ENT_QUOTES, 'UTF-8' ),
					'dealer_region_description',
					array(
						'textarea_name' => 'description',
						'textarea_rows' => 10,
						'media_buttons' => true,
						'tinymce'       => true,
						'quicktags'     => true,
					)
				);
				?>
	<p class="description">
	  <?php esc_html_e( 'The description is displayed on the frontend when this region has no dealers.', 'wp-rig' ); ?>
	</p>
  </td>
</tr>
		<?php
	}

	/**
	 * Rich text description on add term screen.
	 */
	public function dealer_region_add_description_field(): void {
		?>
<div class="form-field term-description-wrap">
  <label for="dealer_region_description">
	<?php esc_html_e( 'Description', 'wp-rig' ); ?>
  </label>
		<?php
			wp_editor(
				'',
				'dealer_region_description',
				array(
					'textarea_name' => 'description',
					'textarea_rows' => 7,
					'media_buttons' => true,
					'tinymce'       => true,
					'quicktags'     => true,
				)
			);
			?>
  <p class="description">
	<?php esc_html_e( 'The description is displayed on the frontend when this region has no dealers.', 'wp-rig' ); ?>
  </p>
</div>
		<?php
	}

	/**
	 * Flush rewrite rules once after theme carries dealer locator rules.
	 */
	public function flush_rewrite_rules(): void {
		if ( 'bonnix_v1' !== get_option( 'bonnix_michi_dealer_flush_rewrite_rules' ) ) {
			flush_rewrite_rules( false );
			update_option( 'bonnix_michi_dealer_flush_rewrite_rules', 'bonnix_v1' );
		}
	}

	/**
	 * Query vars for dealer finder URLs.
	 *
	 * @param string[] $vars Vars.
	 * @return string[]
	 */
	public function dealer_locator_query_vars( array $vars ): array {
		$vars[] = 'dealer_country';
		$vars[] = 'dealer_state';
		return $vars;
	}

	/**
	 * Resolve dealer finder page by slug.
	 */
	public function get_dealer_finder_page(): ?\WP_Post {
		$slugs = array( 'dealer-locator', 'dealers', 'dealer-finder' );
		foreach ( $slugs as $slug ) {
			$page = get_page_by_path( $slug );
			if ( $page && 'publish' === $page->post_status ) {
				return $page;
			}
		}
		return null;
	}

	/**
	 * Rewrite rules for /dealers/{country}/{state}/.
	 */
	public function dealer_locator_rewrite_rules(): void {
		$page = $this->get_dealer_finder_page();
		if ( ! $page ) {
			return;
		}

		$slug    = $page->post_name;
		$page_id = $page->ID;

		add_rewrite_rule(
			'^' . preg_quote( $slug, '/' ) . '/([^/]+)/([^/]+)/?$',
			'index.php?page_id=' . $page_id . '&dealer_country=$matches[1]&dealer_state=$matches[2]',
			'top'
		);
		add_rewrite_rule(
			'^' . preg_quote( $slug, '/' ) . '/([^/]+)/?$',
			'index.php?page_id=' . $page_id . '&dealer_country=$matches[1]',
			'top'
		);
	}

	/**
	 * Hide default taxonomy description textarea (custom wp_editor is used).
	 */
	public function dealer_region_hide_default_description(): void {
		$screen = get_current_screen();
		if ( ! $screen || 'edit-dealer_region' !== $screen->id ) {
			return;
		}
		?>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var d = document.querySelector('textarea#description');
  if (d) {
	var row = d.closest('.form-field');
	if (row) row.remove();
  }
  var tag = document.querySelector('.term-description-wrap textarea#tag-description');
  if (tag) {
	var wrap = tag.closest('.form-field');
	if (wrap) wrap.remove();
  }
});
</script>
		<?php
	}
}
