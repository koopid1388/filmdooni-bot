<?php
/**
 * Demo content for the Base44 preview sandbox.
 *
 * Creates portfolio projects, services, FAQs, journal posts and the About /
 * Journal pages so the theme renders a complete, populated site. Idempotent:
 * it exits immediately when the site already has published projects.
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
 * Import a bundled theme image into the media library.
 *
 * @param string $relative Path relative to the theme root.
 * @param string $title    Attachment title.
 * @param string $alt      Alt text.
 * @return int Attachment ID (0 on failure).
 */
function b44_seed_import( $relative, $title, $alt ) {
	$source = trailingslashit( get_template_directory() ) . ltrim( $relative, '/' );

	if ( ! file_exists( $source ) ) {
		return 0;
	}

	$uploads = wp_upload_dir();
	wp_mkdir_p( $uploads['path'] );

	$filename = wp_unique_filename( $uploads['path'], basename( $source ) );
	$target   = trailingslashit( $uploads['path'] ) . $filename;

	if ( ! copy( $source, $target ) ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => wp_check_filetype( $target )['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$target
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $target ) );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );

	return (int) $attachment_id;
}

/* -------------------------------------------------------------------------
   Media
   ------------------------------------------------------------------------- */
$media = array(
	'branding'   => b44_seed_import( 'assets/img/work-branding.jpg', 'هویت بصری و ست اداری', 'ست کامل هویت بصری شامل کارت ویزیت، پاکت و لوگوتایپ روی کاغذ کتان' ),
	'logo'       => b44_seed_import( 'assets/img/work-logo.jpg', 'لوگوی مونوگرام با فویل طلایی', 'لوگوی برجسته با فویل طلایی روی کاغذ کتان کرم' ),
	'poster'     => b44_seed_import( 'assets/img/work-poster.jpg', 'پوستر قاب‌شده در نور عصر', 'پوستر قاب‌شده روی دیوار گچی با سایه بلند نور عصر' ),
	'social'     => b44_seed_import( 'assets/img/work-social.jpg', 'قالب اینستاگرام روی گوشی', 'گوشی روی پایه سنگی با نمایش شبکه اجتماعی برند' ),
	'advertising'=> b44_seed_import( 'assets/img/work-advertising.jpg', 'آگهی مجله و چاپ', 'مجله باز روی پارچه کتان با صفحه تبلیغاتی مینیمال' ),
	'packaging'  => b44_seed_import( 'assets/img/work-packaging.jpg', 'بسته‌بندی محصول', 'جعبه‌های مات کرم و کیف کاغذی با نشان طلایی' ),
	'video'      => b44_seed_import( 'assets/img/work-video.jpg', 'فریم تیزر تبلیغاتی', 'فریم سینمایی از پرده کتان و گلدان سرامیکی در نور عصر' ),
	'guidelines' => b44_seed_import( 'assets/img/work-guidelines.jpg', 'کتاب برند و نمونه رنگ', 'دفترچه هویت بصری باز با نمونه رنگ و خط‌کش' ),
	'about'      => b44_seed_import( 'assets/img/about-studio.jpg', 'میز کار طراحی', 'میز طراحی با اسکیس، نمونه رنگ و فنجان چای' ),
);

/* -------------------------------------------------------------------------
   Portfolio categories
   ------------------------------------------------------------------------- */
$categories = array(
	'brand-identity' => 'هویت بصری و برندینگ',
	'logo-design'    => 'طراحی لوگو',
	'poster-design'  => 'طراحی پوستر',
	'banner-design'  => 'طراحی بنر',
	'social-media'   => 'طراحی شبکه‌های اجتماعی',
	'advertising'    => 'طراحی تبلیغاتی',
	'video-editing'  => 'تدوین ویدئو',
);

$term_ids = array();
foreach ( $categories as $slug => $name ) {
	$term = term_exists( $slug, 'portfolio_category' );
	if ( ! $term ) {
		$term = wp_insert_term( $name, 'portfolio_category', array( 'slug' => $slug ) );
	}
	$term_ids[ $slug ] = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
}

/* -------------------------------------------------------------------------
   Projects
   ------------------------------------------------------------------------- */
$projects = array(
	array(
		'title'     => 'هویت بصری برند «آرام»',
		'category'  => 'brand-identity',
		'client'    => 'آرام هوم',
		'year'      => '۱۴۰۳',
		'image'     => 'branding',
		'gallery'   => array( 'branding', 'guidelines', 'logo' ),
		'excerpt'   => 'هویت بصری کامل برای یک برند خانه و سبک زندگی با زبانی گرم، آرام و ماندگار.',
		'content'   => '<p>«آرام» یک برند خانه و سبک زندگی است که می‌خواست در بازاری پر از طرح‌های پرصدا، آرام و مطمئن دیده شود. پروژه با شنیدن داستان برند و مخاطبش شروع شد و با یک سیستم بصری منسجم به پایان رسید.</p><p>خروجی نهایی شامل لوگوتایپ، پالت رنگ، تایپوگرافی، ست اداری، بسته‌بندی و کتاب برند است؛ سیستمی که در هر نقطه تماس، یک صدا دارد.</p>',
		'objective' => 'ساخت هویتی که هم در قفسه فروشگاه دیده شود و هم در فضای دیجیتال آرام و قابل تشخیص بماند؛ با حفظ حس دست‌ساز و طبیعی برند.',
		'concept'   => 'کانسپت «سایه‌های نرم»: خطوط منحنی، بافت کاغذ کتان و فضای خالی سخاوتمندانه. نشانه برند از فرم قوس نور روی دیوار گرفته شده است.',
		'process'   => 'پس از پژوهش و مصاحبه، سه مسیر بصری طراحی شد. مسیر منتخب در سه مرحله اصلاح و در نهایت روی کاغذ کتان با فویل طلایی اجرا شد.',
		'notes'     => 'لوگو، پالت، تایپوگرافی، ست اداری و کتاب برند در ۲۴ صفحه.',
		'featured'  => 1,
	),
	array(
		'title'     => 'لوگوی «ماهرو»',
		'category'  => 'logo-design',
		'client'    => 'ماهرو',
		'year'      => '۱۴۰۳',
		'image'     => 'logo',
		'gallery'   => array( 'logo', 'branding', 'guidelines' ),
		'excerpt'   => 'یک مونوگرام ظریف با اجرای فویل طلایی؛ ساده در نگاه اول، دقیق در جزئیات.',
		'content'   => '<p>«ماهرو» برای یک استودیو کوچک طراحی جواهر، نشانه‌ای می‌خواست که هم لوکس باشد و هم بدون توضیح فهمیده شود. نتیجه، یک مونوگرام هندسی است که در اندازه‌های کوچک هم خوانا می‌ماند.</p><p>نشانه در سه اجرا تحویل داده شد: فویل طلایی روی کاغذ کتان، مهر برجسته و نسخه تک‌رنگ برای چاپ دیجیتال.</p>',
		'objective' => 'طراحی نشانه‌ای که در ابعاد ۸ میلی‌متر روی انگشتر و در ابعاد بیلبورد یکسان کار کند.',
		'concept'   => 'ترکیب دو حرف با یک قوس مشترک؛ قوسی که هم هلال ماه است و هم مسیر نور روی سنگ.',
		'process'   => 'بیش از چهل اسکیس دستی، سه مسیر دیجیتال و دو مرحله تست چاپ روی کاغذهای مختلف.',
		'notes'     => 'فویل طلایی روی کاغذ کتان ۳۵۰ گرم؛ مهر برجسته ۲ میلی‌متر.',
		'featured'  => 1,
	),
	array(
		'title'     => 'پوستر مجموعه «سکوت»',
		'category'  => 'poster-design',
		'client'    => 'گالری سکوت',
		'year'      => '۱۴۰۲',
		'image'     => 'poster',
		'gallery'   => array( 'poster', 'advertising', 'guidelines' ),
		'excerpt'   => 'پوستر نمایشگاهی با ترکیب‌بندی مینیمال و نور طبیعی؛ طراحی برای دیده‌شدن از فاصله.',
		'content'   => '<p>پوستر نمایشگاه «سکوت» برای فضای گالری طراحی شد؛ جایی که پوستر بخشی از اثر است، نه تبلیغ آن. ترکیب‌بندی بر پایه یک قوس بزرگ و یک خط طلایی بنا شده است.</p><p>نسخه چاپی در ابعاد ۷۰×۱۰۰ سانتی‌متر روی کاغذ مات و نسخه دیجیتال برای شبکه‌های اجتماعی اجرا شد.</p>',
		'objective' => 'پوستری که از ده متری خوانده شود و در عین حال در فاصله نزدیک جزئیات داشته باشد.',
		'concept'   => 'فضای خالی به‌عنوان عنصر اصلی طراحی؛ سکوت بصری که توجه را به یک شکل واحد هدایت می‌کند.',
		'process'   => 'سه نسخه با تراکم‌های متفاوت چاپ و در نور گالری بررسی شد؛ نسخه نهایی با کمترین عناصر انتخاب شد.',
		'notes'     => 'چاپ ۷۰×۱۰۰ سانتی‌متر، کاغذ مات ۲۵۰ گرم.',
		'featured'  => 1,
	),
	array(
		'title'     => 'قالب اینستاگرام «رها»',
		'category'  => 'social-media',
		'client'    => 'رها',
		'year'      => '۱۴۰۳',
		'image'     => 'social',
		'gallery'   => array( 'social', 'branding', 'poster' ),
		'excerpt'   => 'یک سیستم پست و استوری برای فیدی که در هر اسکرول یک‌دست دیده می‌شود.',
		'content'   => '<p>«رها» هر هفته چند پست منتشر می‌کند و مشکل اصلی، نبودِ ریتم بصری در فید بود. یک سیستم قالب‌بندی‌شده طراحی شد که تیم داخلی بتواند بدون طراح، محتوای تازه بسازد.</p><p>خروجی شامل ۹ قالب پست، ۶ قالب استوری و راهنمای کوتاه استفاده است.</p>',
		'objective' => 'ایجاد یک‌دستی بصری در فید و کاهش زمان تولید محتوا برای تیم داخلی.',
		'concept'   => 'شبکه‌ای از کادرهای گرم با یک نوار طلایی ثابت؛ نشانه‌ای که در هر پست تکرار می‌شود.',
		'process'   => 'طراحی قالب‌ها، تست روی ۲۴ پست واقعی و اصلاح فاصله‌ها برای خوانایی در موبایل.',
		'notes'     => '۹ قالب پست و ۶ قالب استوری با راهنمای استفاده.',
		'featured'  => 1,
	),
	array(
		'title'     => 'کمپین تبلیغاتی «نور»',
		'category'  => 'advertising',
		'client'    => 'گروه نور',
		'year'      => '۱۴۰۲',
		'image'     => 'advertising',
		'gallery'   => array( 'advertising', 'poster', 'video' ),
		'excerpt'   => 'کمپین چاپی و دیجیتال با یک تصویر واحد و تایپ درشت؛ ساده، گرم و به‌یادماندنی.',
		'content'   => '<p>کمپین «نور» برای معرفی خط تازه محصولات طراحی شد. ایده اصلی، تکرار یک تصویر و یک جمله در همه فرمت‌ها بود تا پیام در ذهن بماند.</p><p>اجرا شامل آگهی مجله، بیلبورد شهری، بنر دیجیتال و نسخه‌های شبکه‌های اجتماعی است.</p>',
		'objective' => 'معرفی خط محصول تازه با بودجه محدود و اثرگذاری بالا در فضای شهری و دیجیتال.',
		'concept'   => 'یک منبع نور، یک شیء، یک جمله. حذف هر عنصری که پیام را ضعیف می‌کرد.',
		'process'   => 'طراحی سه فرمت پایه، تست خوانایی از فاصله‌های مختلف و آماده‌سازی فایل‌های چاپ.',
		'notes'     => 'آگهی مجله، بیلبورد ۶×۳ متر و ست بنر دیجیتال.',
		'featured'  => 1,
	),
	array(
		'title'     => 'بسته‌بندی «اُس»',
		'category'  => 'brand-identity',
		'client'    => 'اُس',
		'year'      => '۱۴۰۳',
		'image'     => 'packaging',
		'gallery'   => array( 'packaging', 'branding', 'logo' ),
		'excerpt'   => 'بسته‌بندی مات و آرام برای محصولی که کیفیت را در لمس نشان می‌دهد.',
		'content'   => '<p>«اُس» محصولات مراقبت پوست تولید می‌کند و بسته‌بندی باید حس طبیعی و آرام برند را منتقل می‌کرد. جعبه‌های مات کرم با نوار بژ و نشان طلایی انتخاب شدند.</p><p>سیستم بسته‌بندی برای سه سایز محصول و یک کیف خرید طراحی شد.</p>',
		'objective' => 'بسته‌بندی‌ای که در قفسه از رقبای براق متمایز باشد و حس دست‌ساز داشته باشد.',
		'concept'   => 'بافت کاغذ مات، رنگ‌های خاکی و یک نشان کوچک طلایی؛ سکوت بصری به‌جای فریاد.',
		'process'   => 'نمونه‌سازی سه بافت کاغذ، تست چاپ دو رنگ و بررسی در نور طبیعی فروشگاه.',
		'notes'     => 'سه سایز جعبه، کیف کاغذی و برچسب مهر.',
		'featured'  => 1,
	),
	array(
		'title'     => 'تیزر «خانه»',
		'category'  => 'video-editing',
		'client'    => 'خانه',
		'year'      => '۱۴۰۳',
		'image'     => 'video',
		'gallery'   => array( 'video', 'guidelines', 'about' ),
		'excerpt'   => 'تدوین یک تیزر ۳۰ ثانیه‌ای با ریتم آرام، رنگ گرم و صدای طبیعی فضا.',
		'content'   => '<p>تیزر «خانه» برای معرفی یک برند داخلی تولید شد. تدوین بر پایه ریتم آرام و تنفس تصویر بنا شد تا حس گرما و آرامش فضا منتقل شود.</p><p>کار شامل انتخاب نماها، تدوین، اصلاح رنگ و طراحی تایپوگرافی متحرک است.</p>',
		'objective' => 'ساخت تیزری که بدون گفتار، حس برند را در سی ثانیه منتقل کند.',
		'concept'   => 'نور عصر، پرده‌های در حرکت و یک شیء ثابت در کادر؛ سادگی به‌عنوان امضای بصری.',
		'process'   => 'انتخاب نما از سه ساعت فوتیج، تدوین سه نسخه و اصلاح رنگ نهایی روی مانیتور کالیبره.',
		'notes'     => 'تیزر ۳۰ ثانیه‌ای، اصلاح رنگ و تایپوگرافی متحرک.',
		'featured'  => 1,
	),
);

$order = 0;
foreach ( $projects as $project ) {
	$order++;

	$post_id = wp_insert_post( array(
		'post_type'    => 'portfolio',
		'post_status'  => 'publish',
		'post_title'   => $project['title'],
		'post_excerpt' => $project['excerpt'],
		'post_content' => $project['content'],
		'menu_order'   => $order,
	) );

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		continue;
	}

	if ( ! empty( $term_ids[ $project['category'] ] ) ) {
		wp_set_object_terms( $post_id, array( $term_ids[ $project['category'] ] ), 'portfolio_category' );
	}

	$featured_image = $media[ $project['image'] ] ?? 0;
	if ( $featured_image ) {
		set_post_thumbnail( $post_id, $featured_image );
	}

	$gallery = array();
	foreach ( $project['gallery'] as $key ) {
		if ( ! empty( $media[ $key ] ) ) {
			$gallery[] = (int) $media[ $key ];
		}
	}

	update_post_meta( $post_id, '_b44_media_type', 'gallery' );
	update_post_meta( $post_id, '_b44_gallery', array_values( array_unique( $gallery ) ) );
	update_post_meta( $post_id, '_b44_client', $project['client'] );
	update_post_meta( $post_id, '_b44_year', $project['year'] );
	update_post_meta( $post_id, '_b44_notes', $project['notes'] );
	update_post_meta( $post_id, '_b44_objective', $project['objective'] );
	update_post_meta( $post_id, '_b44_concept', $project['concept'] );
	update_post_meta( $post_id, '_b44_process', $project['process'] );

	if ( $project['featured'] ) {
		update_post_meta( $post_id, '_b44_featured', '1' );
	}
}

/* -------------------------------------------------------------------------
   Services
   ------------------------------------------------------------------------- */
$services = array(
	array( 'طراحی هویت بصری', 'Visual Identity', 'identity', "تعریف شخصیت بصری برند.\nطراحی عناصر گرافیکی هماهنگ." ),
	array( 'طراحی لوگو و برندینگ', 'Logo Design & Branding', 'logo', "طراحی لوگوی اختصاصی.\nایجاد هویت متمایز برای کسب‌وکارها." ),
	array( 'طراحی پوستر و بنر', 'Poster & Banner Design', 'poster', "طراحی تبلیغات چاپی و دیجیتال.\nطراحی کمپین‌های بصری." ),
	array( 'طراحی محتوای شبکه‌های اجتماعی', 'Social Media Design', 'social', "طراحی پست و استوری.\nایجاد قالب‌های گرافیکی یکپارچه." ),
	array( 'طراحی گرافیک تبلیغاتی', 'Advertising Design', 'ad', 'طراحی محتوای تبلیغاتی و بازاریابی.' ),
	array( 'تدوین و ادیت ویدئو', 'Video Editing', 'video', 'تدوین ویدئوهای تبلیغاتی و محتوای بصری.' ),
);

$service_order = 0;
foreach ( $services as $service ) {
	$service_order++;

	$service_id = wp_insert_post( array(
		'post_type'    => 'b44_service',
		'post_status'  => 'publish',
		'post_title'   => $service[0],
		'post_excerpt' => str_replace( "\n", ' ', $service[3] ),
		'post_content' => $service[3],
		'menu_order'   => $service_order,
	) );

	if ( ! is_wp_error( $service_id ) && $service_id ) {
		update_post_meta( $service_id, '_b44_service_latin', $service[1] );
		update_post_meta( $service_id, '_b44_service_icon', $service[2] );
	}
}

/* -------------------------------------------------------------------------
   FAQ
   ------------------------------------------------------------------------- */
$faqs = array(
	array( 'چگونه می‌توانم سفارش طراحی ثبت کنم؟', 'از همین صفحه، فرم «ارسال درخواست همکاری» را پر کنید. کافی است نام، شماره تماس، نوع خدمت و توضیح کوتاهی از پروژه را بنویسید؛ در نخستین فرصت پاسخ می‌دهم.' ),
	array( 'برای شروع پروژه چه اطلاعاتی لازم است؟', 'نام و معرفی کسب‌وکار، مخاطب هدف، نمونه‌هایی که می‌پسندید و بازه زمانی موردنظر. اگر لوگو یا فایل‌های قبلی دارید، در همان فرم پیوست کنید.' ),
	array( 'هزینه طراحی چگونه محاسبه می‌شود؟', 'هزینه بر پایه دامنه کار، تعداد خروجی‌ها و تعداد مراحل بازبینی تعیین می‌شود. پس از بررسی توضیحات پروژه، یک پیشنهاد شفاف با مراحل و زمان‌بندی دریافت می‌کنید.' ),
	array( 'مدت زمان انجام پروژه چقدر است؟', 'بستگی به نوع پروژه دارد؛ یک لوگو معمولاً چند روز کاری و یک هویت بصری کامل چند هفته زمان می‌برد. زمان دقیق پیش از شروع، در پیشنهاد پروژه مشخص می‌شود.' ),
	array( 'آیا امکان اصلاح طرح وجود دارد؟', 'بله. در هر پروژه دو مرحله بازبینی توافق‌شده در نظر گرفته می‌شود تا نتیجه دقیقاً با انتظار شما هم‌راستا باشد.' ),
	array( 'آیا پروژه‌ها به‌صورت اختصاصی طراحی می‌شوند؟', 'همه طرح‌ها اختصاصی و برای همان برند ساخته می‌شوند؛ از قالب‌های آماده استفاده نمی‌شود و حقوق استفاده از طرح نهایی به کارفرما منتقل می‌شود.' ),
	array( 'چگونه می‌توانم نمونه‌کارهای بیشتری ببینم؟', 'بخش «نمونه‌کارها» را ببینید و با فیلتر دسته‌بندی، پروژه‌های نزدیک به حوزه کاری خودتان را انتخاب کنید. هر پروژه صفحه‌ای کامل با تصاویر و جزئیات دارد.' ),
);

$faq_order = 0;
foreach ( $faqs as $faq ) {
	$faq_order++;

	wp_insert_post( array(
		'post_type'    => 'b44_faq',
		'post_status'  => 'publish',
		'post_title'   => $faq[0],
		'post_content' => $faq[1],
		'menu_order'   => $faq_order,
	) );
}

/* -------------------------------------------------------------------------
   Journal posts
   ------------------------------------------------------------------------- */
$posts = array(
	array(
		'title'   => 'اهمیت هویت بصری در موفقیت برندها',
		'image'   => 'guidelines',
		'excerpt' => 'هویت بصری فقط لوگو نیست؛ سیستمی است که باعث می‌شود مخاطب شما را بشناسد، به شما اعتماد کند و به‌یاد بسپارد.',
		'body'    => '<p>وقتی از هویت بصری حرف می‌زنیم، از مجموعه‌ای از تصمیم‌ها حرف می‌زنیم: رنگ، تایپوگرافی، فاصله‌ها، عکاسی و لحن. این تصمیم‌ها در کنار هم یک زبان می‌سازند؛ زبانی که مخاطب پیش از خواندن متن، آن را حس می‌کند.</p><p>برندهایی که هویت منسجم دارند، در هر نقطه تماس — از بسته‌بندی تا صفحه اینستاگرام — یک صدا دارند. همین یک‌دستی است که اعتماد می‌سازد و انتخاب را آسان می‌کند.</p><h2>از کجا شروع کنیم؟</h2><p>پیش از طراحی، باید بدانیم برند چه می‌گوید و برای چه کسی. پژوهش کوتاه اما دقیق، از هر تصمیم بصری مهم‌تر است.</p><p>بعد از آن، سیستم طراحی می‌شود: پالت رنگ، تایپوگرافی، گرید و قواعد استفاده. سیستم، تضمین می‌کند هویت در گذر زمان و با تغییر تیم، یک‌دست بماند.</p>',
	),
	array(
		'title'   => 'ویژگی‌های یک لوگوی حرفه‌ای',
		'image'   => 'logo',
		'excerpt' => 'لوگوی خوب در یک نگاه فهمیده می‌شود، در کوچک‌ترین اندازه خوانا می‌ماند و سال‌ها بدون از مد افتادن دوام می‌آورد.',
		'body'    => '<p>لوگو یک تصویر تزئینی نیست؛ کوتاه‌ترین راه معرفی برند است. یک لوگوی حرفه‌ای سه ویژگی اصلی دارد: سادگی، تمایز و دوام.</p><h2>سادگی</h2><p>هر عنصر اضافه، بار شناختی مخاطب را بیشتر می‌کند. لوگوی خوب با کمترین عناصر، بیشترین معنا را منتقل می‌کند.</p><h2>تمایز</h2><p>لوگو باید در دسته خودش قابل تشخیص باشد. پیش از طراحی، بررسی رقبا ضروری است تا ناخواسته شبیه کسی نشویم.</p><h2>دوام</h2><p>ترندها می‌آیند و می‌روند. لوگویی که بر پایه اصول هندسی و تایپوگرافی درست ساخته شود، دهه‌ها کار می‌کند.</p>',
	),
	array(
		'title'   => 'رنگ‌ها چگونه بر هویت برند تأثیر می‌گذارند؟',
		'image'   => 'branding',
		'excerpt' => 'رنگ، سریع‌ترین ابزار انتقال احساس است؛ پیش از آنکه مخاطب کلمه‌ای بخواند، رنگ پیام را می‌رساند.',
		'body'    => '<p>رنگ‌ها حافظه بصری می‌سازند. وقتی مخاطب رنگ یک برند را می‌بیند، پیش از خواندن نام آن، حس برند را به‌یاد می‌آورد. به همین دلیل انتخاب پالت رنگ یک تصمیم استراتژیک است، نه سلیقه‌ای.</p><h2>پالت، نه یک رنگ</h2><p>یک رنگ به‌تنهایی هویت نمی‌سازد. پالت باید شامل رنگ اصلی، رنگ‌های پشتیبان و یک رنگ تأکید باشد که با نسبت مشخص استفاده شوند.</p><h2>نور و متریال</h2><p>رنگ روی کاغذ، صفحه نمایش و بسته‌بندی متفاوت دیده می‌شود. تست رنگ در شرایط واقعی، بخشی از فرآیند طراحی است.</p>',
	),
	array(
		'title'   => 'تفاوت طراحی زیبا و طراحی مؤثر',
		'image'   => 'poster',
		'excerpt' => 'طراحی زیبا چشم را نگه می‌دارد؛ طراحی مؤثر کاری می‌کند که مخاطب قدم بعدی را بردارد.',
		'body'    => '<p>زیبایی، شرط لازم است اما کافی نیست. طراحی مؤثر سه پرسش را پاسخ می‌دهد: برای چه کسی؟ چه پیامی؟ و چه اقدامی باید اتفاق بیفتد؟</p><h2>سلسله‌مراتب</h2><p>وقتی همه چیز مهم باشد، هیچ چیز مهم نیست. طراحی مؤثر با سلسله‌مراتب روشن، نگاه مخاطب را هدایت می‌کند.</p><h2>خوانایی و دسترسی</h2><p>کنتراست کافی، اندازه مناسب متن و فاصله‌های درست، بخشی از حرفه‌ای بودن کار است؛ نه جزئیات تزئینی.</p><p>در پایان، طراحی مؤثر با نتیجه سنجیده می‌شود: تماس بیشتر، فروش بیشتر یا شناخته‌شدن بیشتر.</p>',
	),
);

foreach ( $posts as $index => $post ) {
	$post_id = wp_insert_post( array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => $post['title'],
		'post_excerpt' => $post['excerpt'],
		'post_content' => $post['body'],
		'post_date'    => gmdate( 'Y-m-d H:i:s', strtotime( '-' . ( $index * 9 + 4 ) . ' days' ) ),
	) );

	if ( ! is_wp_error( $post_id ) && $post_id && ! empty( $media[ $post['image'] ] ) ) {
		set_post_thumbnail( $post_id, $media[ $post['image'] ] );
	}
}

/* -------------------------------------------------------------------------
   Pages
   ------------------------------------------------------------------------- */
$about_page = get_page_by_path( 'about' );
if ( ! $about_page ) {
	$about_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'درباره من',
		'post_name'    => 'about',
		'post_excerpt' => 'طراح گرافیک و هویت بصری؛ با نگاهی به جزئیات و باور به اینکه طراحی خوب، هویت می‌سازد.',
		'post_content' => '<p>من حنانه پوربه‌زاد هستم؛ طراح گرافیک و هویت بصری. مسیر کاری من از علاقه به تایپوگرافی و کاغذ شروع شد و امروز به طراحی هویت برند، پوستر، محتوای شبکه‌های اجتماعی و تدوین ویدئو رسیده است.</p><h2>رویکرد من</h2><p>هر پروژه با شنیدن شروع می‌شود. پیش از هر طرح، تلاش می‌کنم کسب‌وکار، مخاطب و هدفش را بشناسم. بعد از آن، ایده‌ها به یک زبان بصری روشن تبدیل می‌شوند؛ زبانی که ساده، ماندگار و قابل اجرا باشد.</p><h2>چطور کار می‌کنیم؟</h2><p>همکاری در چهار گام پیش می‌رود: شناخت نیازها، شکل‌گیری ایده، طراحی و اجرا، بازبینی و تحویل. در تمام مسیر، ارتباط مستقیم و شفاف است و شما دقیقاً می‌دانید پروژه در کدام مرحله قرار دارد.</p><h2>چه چیزی برایم مهم است؟</h2><p>جزئیات. کیفیت اجرا. و اینکه طراحی فقط زیبا نباشد، بلکه کار کند.</p>',
	) );
}

$blog_page = get_page_by_path( 'blog' );
if ( ! $blog_page ) {
	$blog_page_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'مجله خلاقیت',
		'post_name'    => 'blog',
		'post_content' => '',
	) );

	if ( ! is_wp_error( $blog_page_id ) && $blog_page_id ) {
		update_option( 'page_for_posts', $blog_page_id );
	}
}

$home_page = get_page_by_path( 'home' );
if ( ! $home_page ) {
	$home_page_id = wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => 'خانه',
		'post_name'    => 'home',
		'post_content' => '',
	) );

	if ( ! is_wp_error( $home_page_id ) && $home_page_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_page_id );
	}
}

/* -------------------------------------------------------------------------
   Site identity
   ------------------------------------------------------------------------- */
update_option( 'blogname', 'حنانه پوربه‌زاد' );
update_option( 'blogdescription', 'طراح گرافیک و هویت بصری' );
update_option( 'timezone_string', 'Asia/Tehran' );

echo 'seed: created ' . count( $projects ) . ' projects, ' . count( $services ) . ' services, ' . count( $faqs ) . ' FAQs and ' . count( $posts ) . " posts\n";
