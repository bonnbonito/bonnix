<?php
/**
 * Home slider + product gallery shortcodes (Swiper, Fancybox).
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Slider;

use WP_Rig\WP_Rig\Component_Interface;
use WP_Rig\WP_Rig\Michi\Paths;

/**
 * Swiper-based sliders and Fancybox gallery.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-slider';
	}

	/**
	 * Register assets and shortcodes.
	 */
	public function initialize() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_shortcode( 'home_slider', array( $this, 'home_slider_shortcode' ) );
		add_shortcode( 'michi_gallery', array( $this, 'product_gallery_shortcode' ) );
	}

	/**
	 * Register / enqueue vendor + theme slider assets.
	 */
	public function enqueue_assets(): void {
		$swiper_css_rel = '/assets/css/swiper/swiper-bundle.min.css';
		$swiper_js_rel = '/assets/js/swiper/swiper-bundle.min.js';
		$fancybox_css_rel = '/assets/css/fancybox/fancybox.css';

		$swiper_ver = '11.2.10';
		$fancybox_ver = '5.0.36';

		wp_register_style( 'swiper-css', Paths::uri() . $swiper_css_rel, array(), $swiper_ver );
		wp_register_style( 'fancybox-css', Paths::uri() . $fancybox_css_rel, array(), $fancybox_ver );
		wp_register_style( 'michi-gallery', Paths::uri() . '/assets/css/slider/michi-gallery.css', array( 'swiper-css', 'fancybox-css' ), Paths::version() );
		wp_register_script( 'swiper-bundle', Paths::uri() . $swiper_js_rel, array(), $swiper_ver, true );

		wp_register_script( 'michi-gallery-config', false, array(), Paths::version(), false );
		wp_localize_script(
			'michi-gallery-config',
			'michiThemeAssets',
			array(
				'assetsBaseUrl' => trailingslashit( untrailingslashit( Paths::uri() ) . '/assets' ),
				'assetsBasePath' => trailingslashit( untrailingslashit( Paths::dir() ) . '/assets' ),
			)
		);

		wp_enqueue_script_module(
			'michi-gallery',
			Paths::uri() . '/assets/js/slider/michi-gallery.js',
			array(),
			Paths::version()
		);
		wp_enqueue_script_module(
			'fancybox-init',
			Paths::uri() . '/assets/js/fancybox/fancybox-init.js',
			array(),
			Paths::version()
		);
		wp_register_script( 'home-slider', Paths::uri() . '/assets/js/slider/home-slider.js', array( 'swiper-bundle' ), Paths::version(), true );
		wp_register_style( 'home-slider', Paths::uri() . '/assets/css/slider/home-slider.css', array( 'swiper-css' ), Paths::version() );

		wp_enqueue_style( 'fancybox-css' );
		wp_enqueue_script_module( 'fancybox-init' );

		if ( is_singular( 'michi-product' ) ) {
			wp_enqueue_style( 'swiper-css' );
			wp_enqueue_script( 'swiper-bundle' );
		}

		if ( is_front_page() ) {
			wp_enqueue_style( 'swiper-css' );
			wp_enqueue_script( 'swiper-bundle' );
			wp_enqueue_script( 'home-slider' );
			wp_enqueue_style( 'home-slider' );
		}
	}

	/**
	 * Shortcode: [home_slider]
	 *
	 * @param array<string, string>|string|null $atts Attributes.
	 */
	public function home_slider_shortcode( $atts ): string {
		$atts = shortcode_atts(
			array(
				'field' => 'slider',
				'post_id' => get_the_ID(),
				'class' => '',
			),
			$atts,
			'home_slider'
		);

		if ( ! function_exists( 'get_field' ) ) {
			return '';
		}

		$rows = get_field( $atts['field'], $atts['post_id'] );
		if ( empty( $rows ) || ! is_array( $rows ) ) {
			return '';
		}

		$slides = array();

		foreach ( $rows as $row ) {
			if ( empty( $row['image'] ) ) {
				continue;
			}

			$image = $row['image'];

			if ( is_numeric( $image ) ) {
				$image_id = (int) $image;
				$image_url = wp_get_attachment_image_url( $image_id, 'full' );
				$image_alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true );
			} elseif ( is_array( $image ) ) {
				$image_id = ! empty( $image['ID'] ) ? (int) $image['ID'] : 0;
				$image_url = ! empty( $image['url'] ) ? $image['url'] : '';
				$image_alt = isset( $image['alt'] ) ? $image['alt'] : '';
			} else {
				$image_id = 0;
				$image_url = (string) $image;
				$image_alt = '';
			}

			if ( empty( $image_url ) ) {
				continue;
			}

			$slides[] = array(
				'id' => $image_id,
				'url' => $image_url,
				'alt' => $image_alt,
			);
		}

		if ( empty( $slides ) ) {
			return '';
		}

		$unique_id = wp_unique_id( 'tmm-swiper-' );

		$classes = 'slider-wrap';
		if ( ! empty( $atts['class'] ) ) {
			$extra_classes = preg_split( '/\s+/', trim( (string) $atts['class'] ) );
			$extra_classes = array_filter( array_map( 'sanitize_html_class', $extra_classes ) );
			if ( ! empty( $extra_classes ) ) {
				$classes .= ' ' . implode( ' ', $extra_classes );
			}
		}

		ob_start();
		?>
		<div id="<?php echo esc_attr( $unique_id ); ?>" data-tmm-swiper-slider="<?php echo esc_attr( $unique_id ); ?>"
			data-pagination="custom-pagination" class="<?php echo esc_attr( $classes ); ?> swiper">
			<div class="swiper-wrapper">
				<?php foreach ( $slides as $slide ) : ?>
					<div class="swiper-slide">
						<?php if ( ! empty( $slide['id'] ) ) : ?>
							<?php echo wp_get_attachment_image( $slide['id'], 'full', false, array( 'loading' => 'lazy' ) ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( $slide['url'] ); ?>" alt="<?php echo esc_attr( $slide['alt'] ); ?>"
								loading="lazy" />
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php

		return ob_get_clean();
	}

	/**
	 * Shortcode: [michi_gallery]
	 */
	public function product_gallery_shortcode(): string {
		if ( ! function_exists( 'get_field' ) ) {
			return '';
		}

		$images = get_field( 'product_gallery' );
		if ( empty( $images ) || ! is_array( $images ) ) {
			return '';
		}

		wp_enqueue_style( 'michi-gallery' );
		wp_enqueue_script( 'swiper-bundle' );
		wp_enqueue_script( 'michi-gallery-config' );
		wp_enqueue_script_module( 'michi-gallery' );

		$unique_id = wp_unique_id( 'michi-' );

		ob_start();
		?>
		<div id="<?php echo esc_attr( $unique_id ); ?>" class="michi-gallery-container"
			data-gallery-id="<?php echo esc_attr( $unique_id ); ?>">
			<div class="swiper main-slider">
				<div class="swiper-wrapper michi-fancybox-gallery">
					<?php foreach ( $images as $image ) : ?>
						<?php
						$full_url = isset( $image['url'] ) ? $image['url'] : '';
						$large_url = isset( $image['sizes']['large'] ) ? $image['sizes']['large'] : $full_url;
						$img_alt = isset( $image['alt'] ) ? $image['alt'] : '';
						$video_url = isset( $image['ID'] ) ? get_post_meta( (int) $image['ID'], 'video_url', true ) : '';
						if ( ! empty( $video_url ) ) {
							$full_url = esc_url( $video_url );
						}
						?>
						<?php if ( ! empty( $full_url ) ) : ?>
							<div class="swiper-slide">
								<div class="product-image-wrapper <?php echo esc_attr( $video_url ? 'video-wrapper' : '' ); ?>">
									<a href="<?php echo esc_url( $full_url ); ?>" data-fancybox="<?php echo esc_attr( $unique_id ); ?>"
										data-width="100%" data-height="100%">
										<?php if ( ! empty( $video_url ) ) : ?>
											<div class="video-overlay">
												<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
													stroke="currentColor" class="size-6">
													<path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
													<path stroke-linecap="round" stroke-linejoin="round"
														d="M15.91 11.672a.375.375 0 0 1 0 .656l-5.603 3.113a.375.375 0 0 1-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112Z" />
												</svg>

											</div>
										<?php endif; ?>
										<img src="<?php echo esc_url( $large_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" />
									</a>
								</div>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="swiper thumbs-slider">
				<div class="swiper-wrapper">
					<?php foreach ( $images as $image ) : ?>
						<?php
						$full_url = isset( $image['url'] ) ? $image['url'] : '';
						$thumb_url = isset( $image['sizes']['thumbnail'] ) ? $image['sizes']['thumbnail'] : ( isset( $image['sizes']['large'] ) ? $image['sizes']['large'] : $full_url );
						?>
						<?php if ( ! empty( $full_url ) ) : ?>
							<div class="swiper-slide">
								<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php esc_attr_e( 'Thumbnail', 'wp-rig' ); ?>" />
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php

		return ob_get_clean();
	}
}
