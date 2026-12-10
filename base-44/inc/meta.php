<?php
/**
 * Portfolio meta boxes: media type, gallery, video, client and notes.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the project details meta box.
 */
function b44_add_project_meta_box() {
	add_meta_box(
		'b44_project_meta',
		__( 'جزئیات پروژه', 'base-44' ),
		'b44_project_meta_box',
		'portfolio',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'b44_add_project_meta_box' );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Current post.
 */
function b44_project_meta_box( $post ) {
	wp_nonce_field( 'b44_project_meta', 'b44_project_meta_nonce' );

	$media_type = get_post_meta( $post->ID, '_b44_media_type', true ) ?: 'image';
	$gallery    = b44_get_gallery_ids( $post->ID );
	$video_url  = get_post_meta( $post->ID, '_b44_video_url', true );
	$poster_id  = (int) get_post_meta( $post->ID, '_b44_video_poster', true );
	$client     = get_post_meta( $post->ID, '_b44_client', true );
	$year       = get_post_meta( $post->ID, '_b44_year', true );
	$notes      = get_post_meta( $post->ID, '_b44_notes', true );
	$featured   = get_post_meta( $post->ID, '_b44_featured', true );
	?>
	<div class="b44-fields">
		<p class="b44-fields__row">
			<label for="b44_media_type"><strong><?php esc_html_e( 'نوع رسانه', 'base-44' ); ?></strong></label>
			<select name="b44_media_type" id="b44_media_type">
				<option value="image" <?php selected( $media_type, 'image' ); ?>><?php esc_html_e( 'تک‌تصویر', 'base-44' ); ?></option>
				<option value="gallery" <?php selected( $media_type, 'gallery' ); ?>><?php esc_html_e( 'گالری چندتصویری', 'base-44' ); ?></option>
				<option value="video" <?php selected( $media_type, 'video' ); ?>><?php esc_html_e( 'ویدیو', 'base-44' ); ?></option>
			</select>
			<span class="description"><?php esc_html_e( 'تصویر شاخص همان تصویر اصلی کارت است؛ گالری و ویدیو داخل لایت‌باکس نمایش داده می‌شوند.', 'base-44' ); ?></span>
		</p>

		<div class="b44-fields__group" data-b44-field="gallery">
			<label><strong><?php esc_html_e( 'تصاویر گالری', 'base-44' ); ?></strong></label>
			<input type="hidden" name="b44_gallery_ids" id="b44_gallery_ids" value="<?php echo esc_attr( implode( ',', $gallery ) ); ?>">
			<p>
				<button type="button" class="button" id="b44-gallery-add"><?php esc_html_e( 'افزودن / انتخاب تصاویر', 'base-44' ); ?></button>
				<button type="button" class="button-link" id="b44-gallery-clear"><?php esc_html_e( 'پاک کردن', 'base-44' ); ?></button>
			</p>
			<ul class="b44-gallery-preview" id="b44-gallery-preview">
				<?php foreach ( $gallery as $attachment_id ) : ?>
					<?php $thumb = wp_get_attachment_image( $attachment_id, array( 90, 90 ) ); ?>
					<?php if ( $thumb ) : ?>
						<li data-id="<?php echo esc_attr( $attachment_id ); ?>"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="b44-fields__group" data-b44-field="video">
			<p class="b44-fields__row">
				<label for="b44_video_url"><strong><?php esc_html_e( 'لینک ویدیو', 'base-44' ); ?></strong></label>
				<input type="url" class="widefat" dir="ltr" name="b44_video_url" id="b44_video_url" value="<?php echo esc_attr( $video_url ); ?>" placeholder="https://www.aparat.com/v/…">
				<span class="description"><?php esc_html_e( 'لینک آپارات، یوتیوب، ویمئو یا فایل mp4. برای ویدیوی آپلودشده در کتابخانه، آدرس فایل را وارد کنید.', 'base-44' ); ?></span>
			</p>
			<p class="b44-fields__row">
				<label><strong><?php esc_html_e( 'تصویر پوستر ویدیو', 'base-44' ); ?></strong></label>
				<input type="hidden" name="b44_video_poster" id="b44_video_poster" value="<?php echo esc_attr( $poster_id ?: '' ); ?>">
				<span class="b44-poster-preview" id="b44-poster-preview">
					<?php
					if ( $poster_id ) {
						echo wp_get_attachment_image( $poster_id, array( 160, 90 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</span>
				<button type="button" class="button" id="b44-poster-select"><?php esc_html_e( 'انتخاب پوستر', 'base-44' ); ?></button>
				<button type="button" class="button-link" id="b44-poster-clear"><?php esc_html_e( 'حذف', 'base-44' ); ?></button>
			</p>
		</div>

		<div class="b44-fields__grid">
			<p>
				<label for="b44_client"><strong><?php esc_html_e( 'کارفرما / برند', 'base-44' ); ?></strong></label>
				<input type="text" class="widefat" name="b44_client" id="b44_client" value="<?php echo esc_attr( $client ); ?>">
			</p>
			<p>
				<label for="b44_year"><strong><?php esc_html_e( 'سال پروژه', 'base-44' ); ?></strong></label>
				<input type="text" class="widefat" name="b44_year" id="b44_year" value="<?php echo esc_attr( $year ); ?>" placeholder="۱۴۰۳">
			</p>
		</div>

		<p>
			<label for="b44_notes"><strong><?php esc_html_e( 'یادداشت پروژه', 'base-44' ); ?></strong></label>
			<textarea name="b44_notes" id="b44_notes" class="widefat" rows="4"><?php echo esc_textarea( $notes ); ?></textarea>
			<span class="description"><?php esc_html_e( 'توضیح کوتاه سفارش، نتیجه یا جزئیات فنی که در صفحه پروژه نمایش داده می‌شود.', 'base-44' ); ?></span>
		</p>

		<p>
			<label>
				<input type="checkbox" name="b44_featured" value="1" <?php checked( $featured, '1' ); ?>>
				<?php esc_html_e( 'نمایش در ویترین صفحه اصلی', 'base-44' ); ?>
			</label>
		</p>
	</div>
	<?php
}

/**
 * Gallery attachment IDs for a project.
 *
 * @param int $post_id Post ID.
 * @return int[]
 */
function b44_get_gallery_ids( $post_id ) {
	$raw = get_post_meta( $post_id, '_b44_gallery', true );

	if ( is_array( $raw ) ) {
		return array_map( 'absint', $raw );
	}

	if ( is_string( $raw ) && '' !== $raw ) {
		return array_map( 'absint', explode( ',', $raw ) );
	}

	return array();
}

/**
 * Save project meta.
 *
 * @param int $post_id Post ID.
 */
function b44_save_project_meta( $post_id ) {
	if ( ! isset( $_POST['b44_project_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['b44_project_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'b44_project_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$media_type = isset( $_POST['b44_media_type'] ) ? sanitize_key( wp_unslash( $_POST['b44_media_type'] ) ) : 'image';
	if ( ! in_array( $media_type, array( 'image', 'gallery', 'video' ), true ) ) {
		$media_type = 'image';
	}
	update_post_meta( $post_id, '_b44_media_type', $media_type );

	$gallery_raw = isset( $_POST['b44_gallery_ids'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_gallery_ids'] ) ) : '';
	$gallery     = array_filter( array_map( 'absint', explode( ',', $gallery_raw ) ) );
	update_post_meta( $post_id, '_b44_gallery', array_values( $gallery ) );

	$video_url = isset( $_POST['b44_video_url'] ) ? esc_url_raw( wp_unslash( $_POST['b44_video_url'] ) ) : '';
	update_post_meta( $post_id, '_b44_video_url', $video_url );

	update_post_meta( $post_id, '_b44_video_poster', isset( $_POST['b44_video_poster'] ) ? absint( $_POST['b44_video_poster'] ) : 0 );
	update_post_meta( $post_id, '_b44_client', isset( $_POST['b44_client'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_client'] ) ) : '' );
	update_post_meta( $post_id, '_b44_year', isset( $_POST['b44_year'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_year'] ) ) : '' );
	update_post_meta( $post_id, '_b44_notes', isset( $_POST['b44_notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['b44_notes'] ) ) : '' );

	if ( isset( $_POST['b44_featured'] ) ) {
		update_post_meta( $post_id, '_b44_featured', '1' );
	} else {
		delete_post_meta( $post_id, '_b44_featured' );
	}
}
add_action( 'save_post_portfolio', 'b44_save_project_meta' );
