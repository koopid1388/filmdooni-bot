<?php
/**
 * Order / inquiry form: validation, secure uploads, notification e-mail and
 * a dashboard record for every submission.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allowed upload extensions => mime types.
 *
 * @return array
 */
function b44_allowed_uploads() {
	return array(
		'jpg|jpeg' => 'image/jpeg',
		'png'      => 'image/png',
		'webp'     => 'image/webp',
		'pdf'      => 'application/pdf',
		'zip'      => 'application/zip',
		'mp4'      => 'video/mp4',
		'mov'      => 'video/quicktime',
	);
}

/**
 * Private upload directory for inquiry attachments.
 *
 * @return string Absolute path.
 */
function b44_inquiry_upload_dir() {
	$uploads = wp_upload_dir();
	$path    = trailingslashit( $uploads['basedir'] ) . 'b44-inquiries';

	if ( ! file_exists( $path ) ) {
		wp_mkdir_p( $path );
	}

	// Keep client reference files off the public web root.
	if ( ! file_exists( $path . '/.htaccess' ) ) {
		file_put_contents( $path . '/.htaccess', "Require all denied\n<IfModule !mod_authz_core.c>\nDeny from all\n</IfModule>\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_file_put_contents
	}

	if ( ! file_exists( $path . '/index.php' ) ) {
		file_put_contents( $path . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_file_put_contents
	}

	return $path;
}

/**
 * Convert a php.ini size string (e.g. "8M") to bytes.
 *
 * @param string $value Raw ini value.
 * @return int
 */
function b44_ini_bytes( $value ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return 0;
	}

	$number = (float) $value;
	$unit   = strtolower( substr( $value, -1 ) );

	if ( 'g' === $unit ) {
		$number *= GB_IN_BYTES;
	} elseif ( 'm' === $unit ) {
		$number *= MB_IN_BYTES;
	} elseif ( 'k' === $unit ) {
		$number *= KB_IN_BYTES;
	}

	return (int) $number;
}

/**
 * Real upload ceiling: the configured limit, capped by what PHP will accept.
 *
 * @return int Bytes.
 */
function b44_effective_upload_limit() {
	$limit = max( 1, (int) b44_opt( 'inquiry_max_mb', 8 ) ) * MB_IN_BYTES;

	foreach ( array( 'upload_max_filesize', 'post_max_size' ) as $key ) {
		$server = b44_ini_bytes( ini_get( $key ) );
		if ( $server > 0 ) {
			$limit = min( $limit, $server );
		}
	}

	// The multipart envelope adds a little weight on top of the file itself.
	if ( $limit > MB_IN_BYTES ) {
		$limit -= 512 * KB_IN_BYTES;
	}

	return max( (int) ( MB_IN_BYTES / 2 ), (int) $limit );
}

/**
 * Human-readable attachment rules shown under the file field.
 *
 * @return string
 */
function b44_file_hint_text() {
	$mb = max( 1, (int) floor( b44_effective_upload_limit() / MB_IN_BYTES ) );

	return sprintf(
		/* translators: 1: allowed formats note, 2: megabytes */
		__( '%1$s حداکثر حجم: %2$s مگابایت.', 'base-44' ),
		(string) b44_opt( 'inquiry_note' ),
		b44_fa_digits( (string) $mb )
	);
}

/**
 * Process one submission.
 *
 * @return array{success:bool,message:string,errors:array}
 */
function b44_process_inquiry() {
	$errors = array();

	// PHP discards the whole request body when it exceeds post_max_size, so
	// $_POST arrives empty; explain that instead of a confusing nonce error.
	if ( 'POST' === strtoupper( isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '' )
		&& empty( $_POST ) && ! empty( $_SERVER['CONTENT_LENGTH'] ) ) {
		return array(
			'success' => false,
			'message' => sprintf(
				/* translators: %s: megabytes */
				__( 'حجم فایل ارسالی از سقف سرور (%s مگابایت) بیشتر است. فایل کوچک‌تری بفرستید یا آن را در تلگرام بفرستید.', 'base-44' ),
				b44_fa_digits( (string) max( 1, (int) floor( b44_effective_upload_limit() / MB_IN_BYTES ) ) )
			),
			'errors'  => array(),
		);
	}

	if ( ! isset( $_POST['b44_inquiry_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['b44_inquiry_nonce'] ) ), 'b44_inquiry' ) ) {
		return array(
			'success' => false,
			'message' => __( 'نشست شما منقضی شده است؛ صفحه را تازه کنید و دوباره بفرستید.', 'base-44' ),
			'errors'  => array(),
		);
	}

	// Honeypot + time trap (bots fill hidden fields and submit instantly).
	$honeypot = isset( $_POST['b44_website'] ) ? trim( (string) wp_unslash( $_POST['b44_website'] ) ) : '';
	$stamp    = isset( $_POST['b44_ts'] ) ? absint( $_POST['b44_ts'] ) : 0;

	if ( '' !== $honeypot ) {
		return array(
			'success' => false,
			'message' => __( 'ارسال ناموفق بود. لطفاً از طریق تلگرام پیام دهید.', 'base-44' ),
			'errors'  => array(),
		);
	}

	if ( $stamp && ( time() - $stamp ) < 3 ) {
		return array(
			'success' => false,
			'message' => __( 'فرم خیلی سریع ارسال شد. لطفاً یک لحظه صبر کنید و دوباره تلاش کنید.', 'base-44' ),
			'errors'  => array(),
		);
	}

	// Simple rate limit: one submission per IP per minute.
	$ip_key = 'b44_rl_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown' );
	if ( get_transient( $ip_key ) ) {
		return array(
			'success' => false,
			'message' => __( 'درخواست قبلی شما ثبت شده است. لطفاً یک دقیقه بعد دوباره تلاش کنید.', 'base-44' ),
			'errors'  => array(),
		);
	}

	$name     = isset( $_POST['b44_name'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_name'] ) ) : '';
	$email    = isset( $_POST['b44_email'] ) ? sanitize_email( wp_unslash( $_POST['b44_email'] ) ) : '';
	$telegram = isset( $_POST['b44_telegram'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_telegram'] ) ) : '';
	$phone    = isset( $_POST['b44_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_phone'] ) ) : '';
	$service  = isset( $_POST['b44_service'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_service'] ) ) : '';
	$brief    = isset( $_POST['b44_brief'] ) ? sanitize_textarea_field( wp_unslash( $_POST['b44_brief'] ) ) : '';
	$links    = isset( $_POST['b44_links'] ) ? sanitize_textarea_field( wp_unslash( $_POST['b44_links'] ) ) : '';
	$timeline = isset( $_POST['b44_timeline'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_timeline'] ) ) : '';
	$budget   = isset( $_POST['b44_budget'] ) ? sanitize_text_field( wp_unslash( $_POST['b44_budget'] ) ) : '';

	if ( mb_strlen( $name ) < 3 ) {
		$errors['b44_name'] = __( 'نام و نام خانوادگی را کامل بنویسید.', 'base-44' );
	}

	if ( ! $email && ! $telegram && ! $phone ) {
		$errors['b44_email'] = __( 'برای پاسخ‌دادن، دست‌کم یکی از راه‌های تماس (ایمیل، تلگرام یا تلفن) را وارد کنید.', 'base-44' );
	} elseif ( $email && ! is_email( $email ) ) {
		$errors['b44_email'] = __( 'ایمیل واردشده معتبر نیست.', 'base-44' );
	}

	if ( ! $service ) {
		$errors['b44_service'] = __( 'نوع خدمت را انتخاب کنید.', 'base-44' );
	}

	if ( mb_strlen( $brief ) < 15 ) {
		$errors['b44_brief'] = __( 'توضیح پروژه را کمی کامل‌تر بنویسید (حداقل ۱۵ نویسه).', 'base-44' );
	}

	if ( $links && ! preg_match( '#^https?://#im', $links ) ) {
		$errors['b44_links'] = __( 'لینک‌ها باید با http یا https شروع شوند.', 'base-44' );
	}

	// Attachment: strict extension + real mime + size checks.
	$file_path = '';
	$file_name = '';

	if ( ! empty( $_FILES['b44_file']['name'] ) && UPLOAD_ERR_NO_FILE !== (int) $_FILES['b44_file']['error'] ) {
		$upload = $_FILES['b44_file']; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

		if ( UPLOAD_ERR_OK !== (int) $upload['error'] ) {
			$code = (int) $upload['error'];

			if ( in_array( $code, array( UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE ), true ) ) {
				$errors['b44_file'] = sprintf(
					/* translators: %s: megabytes */
					__( 'حجم فایل از سقف مجاز سرور بیشتر است. حداکثر %s مگابایت.', 'base-44' ),
					b44_fa_digits( (string) max( 1, (int) floor( b44_effective_upload_limit() / MB_IN_BYTES ) ) )
				);
			} elseif ( in_array( $code, array( UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_PARTIAL ), true ) ) {
				$errors['b44_file'] = __( 'ذخیره فایل روی سرور ممکن نشد. لطفاً فایل را در تلگرام بفرستید.', 'base-44' );
			} else {
				$errors['b44_file'] = __( 'بارگذاری فایل ناموفق بود. حجم یا نوع فایل را بررسی کنید.', 'base-44' );
			}
		} else {
			$max_bytes = b44_effective_upload_limit();

			if ( (int) $upload['size'] > $max_bytes ) {
				$errors['b44_file'] = sprintf(
					/* translators: %s: size in megabytes */
					__( 'حجم فایل بیشتر از %s مگابایت است.', 'base-44' ),
					b44_fa_digits( (string) max( 1, (int) floor( $max_bytes / MB_IN_BYTES ) ) )
				);
			} else {
				$check = wp_check_filetype_and_ext( $upload['tmp_name'], $upload['name'], b44_allowed_uploads() );

				if ( empty( $check['ext'] ) || empty( $check['type'] ) ) {
					$errors['b44_file'] = __( 'نوع فایل مجاز نیست. فقط تصویر، PDF، ZIP یا ویدیوی کوتاه بفرستید.', 'base-44' );
				} else {
					$dir      = b44_inquiry_upload_dir();
					$filename = wp_unique_filename( $dir, sanitize_file_name( $upload['name'] ) );
					$target   = trailingslashit( $dir ) . $filename;

					if ( ! @move_uploaded_file( $upload['tmp_name'], $target ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
						$errors['b44_file'] = __( 'ذخیره فایل روی سرور ممکن نشد. لطفاً بدون فایل بفرستید یا از تلگرام استفاده کنید.', 'base-44' );
					} else {
						$file_path = $target;
						$file_name = $filename;
					}
				}
			}
		}
	}

	if ( $errors ) {
		return array(
			'success' => false,
			'message' => __( 'لطفاً موارد مشخص‌شده را اصلاح کنید.', 'base-44' ),
			'errors'  => $errors,
		);
	}

	set_transient( $ip_key, 1, MINUTE_IN_SECONDS );

	$post_id = wp_insert_post( array(
		'post_type'   => 'b44_inquiry',
		'post_status' => 'private',
		'post_title'  => $name,
	), true );

	if ( is_wp_error( $post_id ) ) {
		return array(
			'success' => false,
			'message' => __( 'ثبت درخواست ممکن نشد. لطفاً از تلگرام پیام دهید.', 'base-44' ),
			'errors'  => array(),
		);
	}

	$meta = array(
		'_b44_email'     => $email,
		'_b44_telegram'  => ltrim( $telegram, '@' ),
		'_b44_phone'     => $phone,
		'_b44_service'   => $service,
		'_b44_brief'     => $brief,
		'_b44_links'     => $links,
		'_b44_timeline'  => $timeline,
		'_b44_budget'    => $budget,
		'_b44_file_name' => $file_name,
		'_b44_file_path' => $file_path,
	);

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, $key, $value );
	}

	b44_notify_inquiry( $post_id, $meta );

	return array(
		'success' => true,
		'message' => __( 'درخواست شما ثبت شد. حداکثر تا دو روز کاری پاسخ می‌دهم؛ اگر فوری است، در تلگرام پیام دهید.', 'base-44' ),
		'errors'  => array(),
	);
}

/**
 * Notify the studio and acknowledge the client.
 *
 * @param int   $post_id Inquiry post ID.
 * @param array $data    Submitted values.
 */
function b44_notify_inquiry( $post_id, $data ) {
	$to      = sanitize_email( (string) b44_opt( 'inquiry_email' ) );
	$to      = $to ? $to : get_option( 'admin_email' );
	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = sprintf(
		/* translators: 1: site name, 2: sender name */
		__( '[%1$s] درخواست تازه از %2$s', 'base-44' ),
		$site,
		get_the_title( $post_id )
	);

	$rows = array(
		__( 'نام', 'base-44' )        => get_the_title( $post_id ),
		__( 'ایمیل', 'base-44' )      => $data['_b44_email'],
		__( 'تلگرام', 'base-44' )     => $data['_b44_telegram'] ? '@' . $data['_b44_telegram'] : '',
		__( 'تلفن', 'base-44' )       => $data['_b44_phone'],
		__( 'خدمت', 'base-44' )       => $data['_b44_service'],
		__( 'زمان تحویل', 'base-44' ) => $data['_b44_timeline'],
		__( 'بودجه', 'base-44' )      => $data['_b44_budget'],
		__( 'پیوست', 'base-44' )      => $data['_b44_file_name'],
	);

	$body  = '<div dir="rtl" style="font-family:Tahoma,sans-serif;line-height:1.8">';
	$body .= '<h2 style="margin:0 0 12px">' . esc_html__( 'درخواست تازه از فرم سفارش', 'base-44' ) . '</h2>';
	$body .= '<table cellpadding="6" style="border-collapse:collapse">';

	foreach ( $rows as $label => $value ) {
		if ( ! $value ) {
			continue;
		}
		$body .= '<tr><td style="color:#7c6134;border-bottom:1px solid #e7dccd">' . esc_html( $label ) . '</td>';
		$body .= '<td style="border-bottom:1px solid #e7dccd">' . esc_html( $value ) . '</td></tr>';
	}

	$body .= '</table>';
	$body .= '<h3 style="margin:18px 0 6px">' . esc_html__( 'توضیح پروژه', 'base-44' ) . '</h3>';
	$body .= '<p style="white-space:pre-wrap">' . esc_html( $data['_b44_brief'] ) . '</p>';

	if ( $data['_b44_links'] ) {
		$body .= '<h3 style="margin:18px 0 6px">' . esc_html__( 'لینک‌های مرجع', 'base-44' ) . '</h3>';
		$body .= '<p style="white-space:pre-wrap">' . esc_html( $data['_b44_links'] ) . '</p>';
	}

	$body .= sprintf(
		'<p style="margin-top:18px"><a href="%s">%s</a></p>',
		esc_url( admin_url( 'post.php?post=' . $post_id . '&action=edit' ) ),
		esc_html__( 'مشاهده در پیشخوان', 'base-44' )
	);
	$body .= '</div>';

	$headers = array( 'Content-Type: text/html; charset=UTF-8' );

	if ( $data['_b44_email'] ) {
		$headers[] = 'Reply-To: ' . $data['_b44_email'];
	}

	wp_mail( $to, $subject, $body, $headers );

	// Acknowledge the client so the lead never feels lost.
	if ( $data['_b44_email'] ) {
		$thanks = '<div dir="rtl" style="font-family:Tahoma,sans-serif;line-height:1.9">';
		$thanks .= '<p>' . esc_html( sprintf( __( '%s عزیز، درخواست شما به دستم رسید.', 'base-44' ), get_the_title( $post_id ) ) ) . '</p>';
		$thanks .= '<p>' . esc_html__( 'حداکثر تا دو روز کاری بررسی می‌کنم و پاسخ می‌دهم. اگر عجله دارید، در تلگرام پیام دهید.', 'base-44' ) . '</p>';

		$telegram = b44_telegram_url();
		if ( $telegram ) {
			$thanks .= '<p><a href="' . esc_url( $telegram ) . '">' . esc_html__( 'گفتگو در تلگرام', 'base-44' ) . '</a></p>';
		}

		$thanks .= '<p style="color:#7c6134">' . esc_html( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ) . '</p>';
		$thanks .= '</div>';

		wp_mail(
			$data['_b44_email'],
			sprintf( __( 'دریافت درخواست شما — %s', 'base-44' ), wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) ),
			$thanks,
			array( 'Content-Type: text/html; charset=UTF-8' )
		);
	}
}

/**
 * AJAX endpoint used by the enhanced form.
 */
function b44_ajax_inquiry() {
	$result = b44_process_inquiry();

	if ( $result['success'] ) {
		wp_send_json_success( $result );
	}

	wp_send_json_error( $result );
}
add_action( 'wp_ajax_b44_submit_inquiry', 'b44_ajax_inquiry' );
add_action( 'wp_ajax_nopriv_b44_submit_inquiry', 'b44_ajax_inquiry' );

/**
 * No-JS fallback: POST to admin-post.php, then redirect back.
 */
function b44_admin_post_inquiry() {
	$result = b44_process_inquiry();
	$status = $result['success'] ? 'success' : 'error';
	$target = add_query_arg(
		array(
			'b44_status' => $status,
			'b44_msg'    => rawurlencode( $result['message'] ),
		),
		wp_get_referer() ? wp_get_referer() : home_url( '/' )
	);

	wp_safe_redirect( $target . '#inquiry' );
	exit;
}
add_action( 'admin_post_b44_submit_inquiry', 'b44_admin_post_inquiry' );
add_action( 'admin_post_nopriv_b44_submit_inquiry', 'b44_admin_post_inquiry' );

/**
 * Inquiry detail panel in the dashboard.
 */
function b44_add_inquiry_meta_box() {
	add_meta_box(
		'b44_inquiry_detail',
		__( 'جزئیات درخواست', 'base-44' ),
		'b44_inquiry_meta_box',
		'b44_inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'b44_add_inquiry_meta_box' );

/**
 * Render the inquiry detail panel.
 *
 * @param WP_Post $post Inquiry.
 */
function b44_inquiry_meta_box( $post ) {
	$fields = array(
		__( 'ایمیل', 'base-44' )       => get_post_meta( $post->ID, '_b44_email', true ),
		__( 'تلگرام', 'base-44' )      => get_post_meta( $post->ID, '_b44_telegram', true ),
		__( 'تلفن', 'base-44' )        => get_post_meta( $post->ID, '_b44_phone', true ),
		__( 'خدمت', 'base-44' )        => get_post_meta( $post->ID, '_b44_service', true ),
		__( 'زمان تحویل', 'base-44' )  => get_post_meta( $post->ID, '_b44_timeline', true ),
		__( 'بودجه', 'base-44' )       => get_post_meta( $post->ID, '_b44_budget', true ),
		__( 'لینک‌ها', 'base-44' )     => get_post_meta( $post->ID, '_b44_links', true ),
	);

	echo '<table class="widefat striped b44-inquiry-table"><tbody>';
	foreach ( $fields as $label => $value ) {
		if ( ! $value ) {
			continue;
		}
		printf( '<tr><th style="width:140px">%s</th><td>%s</td></tr>', esc_html( $label ), nl2br( esc_html( $value ) ) );
	}
	echo '</tbody></table>';

	$brief = get_post_meta( $post->ID, '_b44_brief', true );
	if ( $brief ) {
		echo '<h3>' . esc_html__( 'توضیح پروژه', 'base-44' ) . '</h3>';
		echo '<p style="white-space:pre-wrap">' . esc_html( $brief ) . '</p>';
	}

	$file_name = get_post_meta( $post->ID, '_b44_file_name', true );
	$file_path = get_post_meta( $post->ID, '_b44_file_path', true );

	if ( $file_name && $file_path && file_exists( $file_path ) ) {
		$url = wp_nonce_url(
			admin_url( 'admin-post.php?action=b44_download_inquiry_file&inquiry=' . $post->ID ),
			'b44_download_' . $post->ID
		);
		printf(
			'<p><strong>%s</strong> <a class="button" href="%s">%s</a></p>',
			esc_html__( 'پیوست:', 'base-44' ),
			esc_url( $url ),
			esc_html( $file_name )
		);
	}
}

/**
 * Stream a private attachment to a logged-in editor.
 */
function b44_download_inquiry_file() {
	$inquiry_id = isset( $_GET['inquiry'] ) ? absint( $_GET['inquiry'] ) : 0;

	if ( ! $inquiry_id || ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'دسترسی مجاز نیست.', 'base-44' ), 403 );
	}

	check_admin_referer( 'b44_download_' . $inquiry_id );

	$path = get_post_meta( $inquiry_id, '_b44_file_path', true );
	$dir  = b44_inquiry_upload_dir();

	if ( ! $path || ! file_exists( $path ) || 0 !== strpos( realpath( $path ), realpath( $dir ) ) ) {
		wp_die( esc_html__( 'فایل پیدا نشد.', 'base-44' ), 404 );
	}

	nocache_headers();
	header( 'Content-Type: application/octet-stream' );
	header( 'Content-Disposition: attachment; filename="' . basename( $path ) . '"' );
	header( 'Content-Length: ' . filesize( $path ) );
	readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_readfile
	exit;
}
add_action( 'admin_post_b44_download_inquiry_file', 'b44_download_inquiry_file' );
