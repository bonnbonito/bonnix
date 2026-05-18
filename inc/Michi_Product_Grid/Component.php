<?php
/**
 * Product grid shortcode.
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Product_Grid;

use WP_Query;
use WP_Rig\WP_Rig\Component_Interface;
use WP_Rig\WP_Rig\Michi\Paths;

/**
 * [michi_product_grid] shortcode.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-product-grid';
	}

	/**
	 * Register shortcode and asset hook.
	 */
	public function initialize() {
		add_shortcode( 'michi_product_grid', array( $this, 'product_grid_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	/**
	 * Register grid stylesheet.
	 */
	public function enqueue_assets(): void {
		wp_register_style(
			'michi-product-grid-style',
			Paths::uri() . '/assets/css/product-grid/style.css',
			array(),
			Paths::version()
		);
	}

	/**
	 * Shortcode callback.
	 *
	 * @param array<string, string>|string|null $atts Attributes.
	 */
	public function product_grid_shortcode( $atts ): string {
		$params = shortcode_atts(
			array(
				'items' => -1,
			),
			$atts,
			'michi_product_grid'
		);

		global $wp_query;

		if ( is_archive() || is_home() || is_search() ) {
			$query = $wp_query;
		} else {
			$product_collection = function_exists( 'get_field' ) ? get_field( 'product_collection' ) : null;

			if ( ! $product_collection ) {
				return '';
			}

			$product_ids = wp_list_pluck( $product_collection, 'ID' );

			$query = new WP_Query(
				array(
					'post_type'      => 'michi-product',
					'post__in'       => $product_ids,
					'orderby'        => 'post__in',
					'posts_per_page' => (int) $params['items'],
				)
			);
		}

		ob_start();

		if ( $query->have_posts() ) :
			wp_enqueue_style( 'michi-product-grid-style' );
			?>

<div id="michi-grid" class="michi-flex-grid">
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();
				?>
  <div class="michi-child">
	<div class="product-loop-box">
	  <div class="product-loop-categories">
				<?php echo get_the_term_list( get_the_ID(), 'product-category', '', ' · ', '' ); ?>
	  </div>
	  <div class="product-loop-image">
		<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'full' ); ?></a>
	  </div>
	  <h3 class="product-loop-title">
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	  </h3>
	  <div class="product-loop-excerpt"><?php echo get_the_excerpt(); ?></div>
	  <div class="product-loop-tags">
				<?php
				$tags = wp_get_post_terms( get_the_ID(), 'product-tag', array( 'fields' => 'names' ) );
				if ( ! empty( $tags ) ) {
					foreach ( $tags as $tag ) {
						echo '<span class="michi-tag-item">' . esc_html( $tag ) . '</span> ';
					}
				}
				?>
	  </div>
	  <div class="product-loop-more">
		<a href="<?php the_permalink(); ?>" class="link-more">
		  <span class="fl-button-text"><?php esc_html_e( 'Explore', 'wp-rig' ); ?></span>
		  <i class="fas fa-arrow-right" aria-hidden="true"></i>
		</a>
	  </div>
	</div>
  </div>
				<?php
			endwhile;
			?>

			<?php if ( ! is_archive() ) : ?>
  <div class="michi-child last-loop">
				<?php echo do_shortcode( '[fl_builder_insert_layout id=1538]' ); ?>
  </div>
			<?php endif; ?>
</div>
			<?php
			wp_reset_postdata();
		endif;

		return ob_get_clean();
	}
}
