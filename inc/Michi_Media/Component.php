<?php
/**
 * Media library attachment meta (video URL for gallery).
 *
 * @package wp_rig
 */

namespace WP_Rig\WP_Rig\Michi_Media;

use WP_Post;
use WP_Rig\WP_Rig\Component_Interface;

/**
 * Adds video URL field to attachments.
 */
class Component implements Component_Interface {

	/**
	 * Component slug.
	 */
	public function get_slug(): string {
		return 'michi-media';
	}

	/**
	 * Register media attachment fields.
	 */
	public function initialize() {
		add_filter( 'attachment_fields_to_edit', array( $this, 'add_video_url_field' ), 10, 2 );
		add_filter( 'attachment_fields_to_save', array( $this, 'save_video_url_field' ), 10, 2 );
	}

	/**
	 * Video URL field in attachment modal.
	 *
	 * @param array<string, mixed> $form_fields Fields.
	 * @param WP_Post               $post       Attachment.
	 * @return array<string, mixed>
	 */
	public function add_video_url_field( array $form_fields, WP_Post $post ): array {
		$form_fields['video_url'] = array(
			'label' => __( 'Video URL', 'wp-rig' ),
			'input' => 'text',
			'value' => get_post_meta( $post->ID, 'video_url', true ),
			'helps' => __( 'Enter the full URL for the video (YouTube, Vimeo, or MP4)', 'wp-rig' ),
		);
		return $form_fields;
	}

	/**
	 * Persist video URL.
	 *
	 * @param array<string, mixed> $post        Post data.
	 * @param array<string, mixed> $attachment Attachment POST.
	 * @return array<string, mixed>
	 */
	public function save_video_url_field( array $post, array $attachment ): array {
		if ( isset( $attachment['video_url'] ) ) {
			update_post_meta( $post['ID'], 'video_url', esc_url_raw( $attachment['video_url'] ) );
		}
		return $post;
	}
}
