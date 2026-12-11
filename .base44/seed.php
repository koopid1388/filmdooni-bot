<?php
/**
 * Demo content for the Base44 preview sandbox.
 *
 * Creates a handful of portfolio projects and services so the theme renders a
 * populated front page. Idempotent: it exits immediately when the site already
 * has published projects, so it is safe to run on every boot.
 *
 * @package Base44
 */

if ( ! defined( 'WP_CLI' ) ) {
	exit;
}

$existing = wp_count_posts( 'portfolio' );
if ( $existing && (int) $existing->publish > 0 ) {
	echo "seed: demo content already present\n";
	return;
}

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';

/**
 * Paint a warm studio-style placeholder image and return its attachment ID.
 *
 * @param int    $index    Palette index.
 * @param string $title    Attachment title.
 * @return int
 */
function b44_seed_image( $index, $title ) {
	$palettes = array(
		array( array( 246, 238, 227 ), array( 198, 160, 110 ) ),
		array( array( 233, 221, 205 ), array( 146, 110, 74 ) ),
		array( array( 245, 241, 235 ), array( 176, 146, 116 ) ),
		array( array( 60, 55, 50 ), array( 176, 140, 96 ) ),
		array( array( 239, 229, 214 ), array( 108, 92, 76 ) ),
		array( array( 250, 246, 240 ), array( 205, 174, 128 ) ),
	);

	$palette = $palettes[ $index % count( $palettes ) ];
	$from    = $palette[0];
	$to      = $palette[1];

	$width  = 1200;
	$height = 900;
	$image  = imagecreatetruecolor( $width, $height );

	// Diagonal gradient.
	for ( $y = 0; $y < $height; $y++ ) {
		for ( $x = 0; $x < $width; $x += 4 ) {
			$t = ( $x / $width * 0.55 ) + ( $y / $height * 0.45 );
			$r = (int) round( $from[0] + ( $to[0] - $from[0] ) * $t );
			$g = (int) round( $from[1] + ( $to[1] - $from[1] ) * $t );
			$b = (int) round( $from[2] + ( $to[2] - $from[2] ) * $t );
			$color = imagecolorallocate( $image, $r, $g, $b );
			imagefilledrectangle( $image, $x, $y, $x + 3, $y, $color );
		}
	}

	// A soft translucent disc for depth.
	$disc = imagecolorallocatealpha( $image, 255, 255, 255, 96 );
	imagefilledellipse( $image, (int) ( $width * 0.68 ), (int) ( $height * 0.32 ), 620, 620, $disc );
	$bar = imagecolorallocatealpha( $image, 40, 34, 28, 60 );
	imagefilledrectangle( $image, (int) ( $width * 0.1 ), (int) ( $height * 0.78 ), (int) ( $width * 0.46 ), (int) ( $height * 0.83 ), $bar );

	$uploads = wp_upload_dir();
	wp_mkdir_p( $uploads['path'] );
	$file = trailingslashit( $uploads['path'] ) . 'base-44-demo-' . ( $index + 1 ) . '.jpg';
	imagejpeg( $image, $file, 90 );
	imagedestroy( $image );

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$file
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $file ) );

	return (int) $attachment_id;
}

$images = array();
for ( $i = 0; $i < 6; $i++ ) {
	$images[ $i ] = b44_seed_image( $i, 'نمونه‌کار ' . ( $i + 1 ) );
}

// Portfolio categories.
$categories = array(
	'برندینگ'            => 'branding',
	'چاپ و کاتالوگ'      => 'print',
	'ویدیو و تدوین'      => 'video',
	'شبکه‌های اجتماعی'    => 'social',
);
$term_ids = array();
foreach ( $categories as $name => $slug ) {
	$term = term_exists( $name, 'portfolio_category' );
	if ( ! $term ) {
		$term = wp_insert_term( $name, 'portfolio_category', array( 'slug' => $slug ) );
	}
	$term_ids[ $slug ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
}

// Portfolio projects.
$projects = array(
	array(
		'title'    => 'کاتالوگ محصولات آرتا',
		'category' => 'print',
		'client'   => 'آرتا هوم',
		'year'     => '۱۴۰۳',
		'notes'    => 'کاتالوگ ۴۸ صفحه‌ای، کاغذ گلاسه ۱۳۵ گرم، صحافی چسب گرم.',
		'excerpt'  => 'کاتالوگ محصولات با عکاسی استودیویی و شبکه‌ی گرید آرام.',
		'image'    => 0,
		'featured' => 1,
	),
	array(
		'title'    => 'هویت بصری کافه آریا',
		'category' => 'branding',
		'client'   => 'کافه آریا',
		'year'     => '۱۴۰۳',
		'notes'    => 'لوگو، پالت، تایپوگرافی و کتاب برند در ۲۴ صفحه.',
		'excerpt'  => 'زبان بصری گرم و ساده برای یک کافه‌ی محله‌ای.',
		'image'    => 1,
		'featured' => 1,
	),
	array(
		'title'    => 'بیلبورد کمپین زمستان',
		'category' => 'print',
		'client'   => 'گروه نور',
		'year'     => '۱۴۰۲',
		'notes'    => 'طرح ۶×۳ متر، خوانایی از فاصله‌ی ۵۰ متر، چاپ بک‌لایت.',
		'excerpt'  => 'کمپین شهری با تایپ درشت و تصویر تک‌قاب.',
		'image'    => 2,
		'featured' => 1,
	),
	array(
		'title'    => 'تیزر تبلیغاتی هومکا',
		'category' => 'video',
		'client'   => 'هومکا',
		'year'     => '۱۴۰۳',
		'notes'    => 'تیزر ۳۰ ثانیه‌ای، تدوین ریتمیک، صداگذاری و اصلاح رنگ.',
		'excerpt'  => 'تیزر کوتاه برای کمپین دیجیتال با ریتم تند و رنگ گرم.',
		'image'    => 3,
		'media'    => 'video',
		'featured' => 1,
	),
	array(
		'title'    => 'پست‌های اینستاگرام رها',
		'category' => 'social',
		'client'   => 'رها',
		'year'     => '۱۴۰۲',
		'notes'    => '۲۴ پست و ۱۲ استوری با قالب یکدست.',
		'excerpt'  => 'مجموعه‌ی فید یکدست برای یک برند پوشاک.',
		'image'    => 4,
		'featured' => 1,
	),
	array(
		'title'    => 'کاور ریلز مجموعه نور',
		'category' => 'social',
		'client'   => 'مجموعه نور',
		'year'     => '۱۴۰۳',
		'notes'    => '۱۲ کاور عمودی با تایپ فارسی و کنتراست بالا.',
		'excerpt'  => 'کاورهای عمودی برای سری ریلز هفتگی.',
		'image'    => 5,
		'featured' => 1,
	),
	array(
		'title'    => 'پکیج کامل برند اُس',
		'category' => 'branding',
		'client'   => 'اُس',
		'year'     => '۱۴۰۲',
		'notes'    => 'هویت، بسته‌بندی، کاتالوگ و ویدیوی معرفی.',
		'excerpt'  => 'بسته‌ی کامل برند از لوگو تا ویدیوی معرفی.',
		'image'    => 1,
		'featured' => 0,
	),
);

$order = 0;
foreach ( $projects as $project ) {
	$order++;
	$post_id = wp_insert_post(
		array(
			'post_type'    => 'portfolio',
			'post_status'  => 'publish',
			'post_title'   => $project['title'],
			'post_excerpt' => $project['excerpt'],
			'post_content' => '<p>' . $project['excerpt'] . '</p><p>' . $project['notes'] . '</p>',
			'menu_order'   => $order,
		)
	);

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		continue;
	}

	if ( ! empty( $term_ids[ $project['category'] ] ) ) {
		wp_set_object_terms( $post_id, array( $term_ids[ $project['category'] ] ), 'portfolio_category' );
	}

	$image_id = $images[ $project['image'] ] ?? 0;
	if ( $image_id ) {
		set_post_thumbnail( $post_id, $image_id );
	}

	$media_type = isset( $project['media'] ) ? $project['media'] : 'image';
	update_post_meta( $post_id, '_b44_media_type', $media_type );
	if ( 'video' === $media_type && $image_id ) {
		update_post_meta( $post_id, '_b44_video_poster', $image_id );
	}
	update_post_meta( $post_id, '_b44_client', $project['client'] );
	update_post_meta( $post_id, '_b44_year', $project['year'] );
	update_post_meta( $post_id, '_b44_notes', $project['notes'] );
	update_post_meta( $post_id, '_b44_featured', $project['featured'] ? '1' : '0' );
}

// Services.
$services = array(
	array( 'طراحی گرافیک', 'پوستر، کاور، اینفوگرافیک و هر تصویری که باید در یک نگاه پیام را برساند.' ),
	array( 'هویت بصری برند', 'لوگو، رنگ، تایپوگرافی و کتاب برند؛ یک زبان بصری منسجم برای همه‌ی نقاط تماس.' ),
	array( 'چاپ و کاتالوگ', 'کاتالوگ، بروشور و بسته‌بندی با نظارت بر رنگ، کاغذ و صحافی تا لحظه تحویل.' ),
	array( 'بنر و بیلبورد', 'طرح‌های مقیاس‌پذیر برای فضای شهری و دیجیتال، با خوانایی از فاصله‌های دور.' ),
	array( 'محتوای شبکه‌های اجتماعی', 'پست، استوری و کاور ریلز با ریتم مشخص و هویت یکدست در فید.' ),
	array( 'تدوین ویدیو', 'تبلیغات کوتاه، ریلز و ویدیوی برند؛ از تدوین و ریتم تا صداگذاری و رنگ.' ),
);

$service_order = 0;
foreach ( $services as $service ) {
	$service_order++;
	$service_id = wp_insert_post(
		array(
			'post_type'    => 'b44_service',
			'post_status'  => 'publish',
			'post_title'   => $service[0],
			'post_excerpt' => $service[1],
			'post_content' => $service[1],
			'menu_order'   => $service_order,
		)
	);
	if ( ! is_wp_error( $service_id ) && $service_id ) {
		update_post_meta( $service_id, '_b44_service_order', $service_order );
	}
}

echo 'seed: created ' . count( $projects ) . " projects and " . count( $services ) . " services\n";
