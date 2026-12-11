<?php
/**
 * Customizer: hero, identity, contact channels, about and form settings.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every theme setting.
 *
 * @return array
 */
function b44_defaults() {
	return array(
		'hero_image'        => B44_URI . '/assets/img/hero.jpg',
		'hero_eyebrow'      => __( 'استودیو طراحی گرافیک و تدوین ویدیو', 'base-44' ),
		'hero_title'        => __( 'استودیو گرافیک حنانه پوربهزاد', 'base-44' ),
		'hero_title_latin'  => 'HANANEH POURBEHZAD GRAPHIC STUDIO',
		'hero_subtitle'     => __( 'هویت بصری، محتوای شبکه‌های اجتماعی و ویدیویی که دیده می‌شود؛ با دقت کارگاه چاپ و وسواس یک استودیو.', 'base-44' ),
		'hero_cta_label'    => __( 'مشاهده نمونه‌کارها', 'base-44' ),
		'hero_cta_url'      => '#portfolio',
		'hero_cta2_label'   => __( 'گفتگو در تلگرام', 'base-44' ),
		'brand_name'        => __( 'استودیو گرافیک حنانه پوربهزاد', 'base-44' ),
		'brand_latin'       => 'HANANEH POURBEHZAD GRAPHIC STUDIO',
		'brand_mark'        => 'ح',
		'gallery_title'     => __( 'گالری سه‌بعدی استودیو', 'base-44' ),
		'gallery_lead'      => __( 'با اسکرول در راهروی گالری جلو بروید؛ روی هر قاب کلیک کنید تا در نمای نزدیک باز شود.', 'base-44' ),
		'gallery_count'     => 10,
		'telegram'          => 'hanapb',
		'email'             => get_option( 'admin_email' ),
		'phone'             => '',
		'instagram'         => '',
		'location'          => __( 'تهران، ایران', 'base-44' ),
		'about_title'       => __( 'کارِ من ساختن تصویری است که برند را از «دیده شدن» به «به‌یاد ماندن» می‌برد.', 'base-44' ),
		'about_text'        => __( 'من حنانه پوربهزاد هستم؛ طراح گرافیک و تدوینگر ویدیو. از هویت بصری و کاتالوگ‌های چاپی تا کاور ریلز، بیلبورد و کارت ویزیت NFC، هر پروژه را مثل یک شیء فیزیکی می‌سازم: با متریال درست، نور درست و جزئیاتی که در نگاه اول دیده نمی‌شوند اما حس می‌شوند.', 'base-44' ),
		'about_image'       => '',
		'about_stat1_value' => '۸+',
		'about_stat1_label' => __( 'سال تجربه', 'base-44' ),
		'about_stat2_value' => '۱۲۰+',
		'about_stat2_label' => __( 'پروژه تحویل‌شده', 'base-44' ),
		'about_stat3_value' => '۴۰+',
		'about_stat3_label' => __( 'برند همراه', 'base-44' ),
		'showcase_count'    => 6,
		'showcase_source'   => 'featured',
		'inquiry_email'     => get_option( 'admin_email' ),
		'inquiry_max_mb'    => 8,
		'inquiry_note'      => __( 'فایل‌های مجاز: JPG، PNG، WEBP، PDF و ZIP.', 'base-44' ),
	);
}

/**
 * Register Customizer settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 */
function b44_customize_register( $wp_customize ) {
	$defaults = b44_defaults();

	$wp_customize->add_panel( 'b44_panel', array(
		'title'       => __( 'تنظیمات استودیو گرافیک', 'base-44' ),
		'description' => __( 'محتوای صفحه اصلی، گالری سه‌بعدی، اطلاعات تماس و فرم سفارش.', 'base-44' ),
		'priority'    => 20,
	) );

	/* ---------------------------------------------------------------- Hero */
	$wp_customize->add_section( 'b44_hero', array(
		'title' => __( 'هیرو صفحه اصلی', 'base-44' ),
		'panel' => 'b44_panel',
	) );

	$wp_customize->add_setting( 'hero_image', array(
		'default'           => $defaults['hero_image'],
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'hero_image', array(
		'label'       => __( 'تصویر هیرو', 'base-44' ),
		'description' => __( 'تصویر تمام‌عرض بالای صفحه اصلی. خالی بگذارید تا تصویر پیش‌فرض قالب استفاده شود.', 'base-44' ),
		'section'     => 'b44_hero',
	) ) );

	$hero_text = array(
		'hero_eyebrow'     => array( __( 'تیتر کوچک بالای عنوان', 'base-44' ), 'text' ),
		'hero_title'       => array( __( 'عنوان اصلی (H1)', 'base-44' ), 'text' ),
		'hero_title_latin' => array( __( 'نشانه لاتین زیر عنوان', 'base-44' ), 'text' ),
		'hero_subtitle'    => array( __( 'زیرتیتر', 'base-44' ), 'textarea' ),
		'hero_cta_label'   => array( __( 'متن دکمه اصلی', 'base-44' ), 'text' ),
		'hero_cta_url'     => array( __( 'لینک دکمه اصلی', 'base-44' ), 'url' ),
		'hero_cta2_label'  => array( __( 'متن دکمه دوم', 'base-44' ), 'text' ),
	);

	foreach ( $hero_text as $key => $meta ) {
		b44_add_setting( $wp_customize, 'b44_hero', $key, $meta[0], $defaults[ $key ], $meta[1] );
	}

	/* ------------------------------------------------------------- Identity */
	$wp_customize->add_section( 'b44_identity', array(
		'title'       => __( 'هویت و اطلاعات تماس', 'base-44' ),
		'description' => __( 'این مقادیر در هدر، پابرگ و کارت تماس فرم سفارش استفاده می‌شوند.', 'base-44' ),
		'panel'       => 'b44_panel',
	) );

	$identity = array(
		'brand_name'  => array( __( 'نام نمایشی', 'base-44' ), 'text' ),
		'brand_latin' => array( __( 'زیرنویس لاتین', 'base-44' ), 'text' ),
		'brand_mark'  => array( __( 'نشانه کنار لوگو (یک یا دو حرف)', 'base-44' ), 'text' ),
		'telegram'    => array( __( 'تلگرام (آی‌دی بدون @ یا لینک کامل)', 'base-44' ), 'text' ),
		'email'       => array( __( 'ایمیل', 'base-44' ), 'email' ),
		'phone'       => array( __( 'تلفن (اختیاری)', 'base-44' ), 'text' ),
		'instagram'   => array( __( 'اینستاگرام (آی‌دی یا لینک)', 'base-44' ), 'text' ),
		'location'    => array( __( 'موقعیت', 'base-44' ), 'text' ),
	);

	foreach ( $identity as $key => $meta ) {
		b44_add_setting( $wp_customize, 'b44_identity', $key, $meta[0], $defaults[ $key ], $meta[1] );
	}

	/* ---------------------------------------------------------------- About */
	$wp_customize->add_section( 'b44_about', array(
		'title' => __( 'درباره من', 'base-44' ),
		'panel' => 'b44_panel',
	) );

	$wp_customize->add_setting( 'about_image', array(
		'default'           => '',
		'sanitize_callback' => 'esc_url_raw',
	) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'about_image', array(
		'label'       => __( 'تصویر بخش درباره من', 'base-44' ),
		'description' => __( 'پرتره یا تصویری از فضای کار.', 'base-44' ),
		'section'     => 'b44_about',
	) ) );

	b44_add_setting( $wp_customize, 'b44_about', 'about_title', __( 'عنوان', 'base-44' ), $defaults['about_title'], 'textarea' );
	b44_add_setting( $wp_customize, 'b44_about', 'about_text', __( 'متن', 'base-44' ), $defaults['about_text'], 'textarea' );

	foreach ( array( 1, 2, 3 ) as $i ) {
		b44_add_setting( $wp_customize, 'b44_about', 'about_stat' . $i . '_value', sprintf( __( 'آمار %s — عدد', 'base-44' ), b44_fa_digits( (string) $i ) ), $defaults[ 'about_stat' . $i . '_value' ], 'text' );
		b44_add_setting( $wp_customize, 'b44_about', 'about_stat' . $i . '_label', sprintf( __( 'آمار %s — برچسب', 'base-44' ), b44_fa_digits( (string) $i ) ), $defaults[ 'about_stat' . $i . '_label' ], 'text' );
	}

	/* ------------------------------------------------------------ Portfolio */
	$wp_customize->add_section( 'b44_portfolio', array(
		'title' => __( 'ویترین نمونه‌کارها', 'base-44' ),
		'panel' => 'b44_panel',
	) );

	b44_add_setting( $wp_customize, 'b44_portfolio', 'showcase_count', __( 'تعداد پروژه در صفحه اصلی', 'base-44' ), $defaults['showcase_count'], 'number' );

	$wp_customize->add_setting( 'showcase_source', array(
		'default'           => $defaults['showcase_source'],
		'sanitize_callback' => 'b44_sanitize_select',
	) );
	$wp_customize->add_control( 'showcase_source', array(
		'label'   => __( 'کدام پروژه‌ها نمایش داده شوند؟', 'base-44' ),
		'section' => 'b44_portfolio',
		'type'    => 'select',
		'choices' => array(
			'featured' => __( 'فقط پروژه‌های «ویترین»', 'base-44' ),
			'latest'   => __( 'آخرین پروژه‌ها', 'base-44' ),
		),
	) );

	/* ---------------------------------------------------------- 3D gallery */
	$wp_customize->add_section( 'b44_gallery', array(
		'title'       => __( 'گالری سه‌بعدی', 'base-44' ),
		'description' => __( 'صحنه‌ای که با اسکرول از صفحه لپ‌تاپ وارد آن می‌شوید. پروژه‌ها از بخش «نمونه‌کارها» خوانده می‌شوند.', 'base-44' ),
		'panel'       => 'b44_panel',
	) );

	b44_add_setting( $wp_customize, 'b44_gallery', 'gallery_title', __( 'عنوان گالری', 'base-44' ), $defaults['gallery_title'], 'text' );
	b44_add_setting( $wp_customize, 'b44_gallery', 'gallery_lead', __( 'توضیح کوتاه گالری', 'base-44' ), $defaults['gallery_lead'], 'textarea' );
	b44_add_setting( $wp_customize, 'b44_gallery', 'gallery_count', __( 'تعداد قاب‌های گالری', 'base-44' ), $defaults['gallery_count'], 'number' );

	/* -------------------------------------------------------------- Inquiry */
	$wp_customize->add_section( 'b44_inquiry', array(
		'title' => __( 'فرم سفارش', 'base-44' ),
		'panel' => 'b44_panel',
	) );

	b44_add_setting( $wp_customize, 'b44_inquiry', 'inquiry_email', __( 'ایمیل دریافت درخواست‌ها', 'base-44' ), $defaults['inquiry_email'], 'email' );
	b44_add_setting( $wp_customize, 'b44_inquiry', 'inquiry_max_mb', __( 'حداکثر حجم فایل (مگابایت)', 'base-44' ), $defaults['inquiry_max_mb'], 'number' );
	b44_add_setting( $wp_customize, 'b44_inquiry', 'inquiry_note', __( 'یادداشت زیر فایل پیوست', 'base-44' ), $defaults['inquiry_note'], 'textarea' );
}
add_action( 'customize_register', 'b44_customize_register' );

/**
 * Small helper to register a setting + control pair.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @param string               $section      Section id.
 * @param string               $id           Setting id.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type.
 */
function b44_add_setting( $wp_customize, $section, $id, $label, $default, $type = 'text' ) {
	$sanitize = 'sanitize_text_field';

	if ( 'textarea' === $type ) {
		$sanitize = 'wp_kses_post';
	} elseif ( 'url' === $type ) {
		$sanitize = 'esc_url_raw';
	} elseif ( 'email' === $type ) {
		$sanitize = 'sanitize_email';
	} elseif ( 'number' === $type ) {
		$sanitize = 'absint';
	}

	$wp_customize->add_setting( $id, array(
		'default'           => $default,
		'sanitize_callback' => $sanitize,
		'transport'         => 'refresh',
	) );

	$wp_customize->add_control( $id, array(
		'label'   => $label,
		'section' => $section,
		'type'    => 'textarea' === $type ? 'textarea' : ( 'number' === $type ? 'number' : ( 'email' === $type || 'url' === $type ? 'url' : 'text' ) ),
	) );
}

/**
 * Select sanitizer.
 *
 * @param string               $value   Raw value.
 * @param WP_Customize_Setting $setting Setting object.
 * @return string
 */
function b44_sanitize_select( $value, $setting ) {
	$choices = $setting->manager->get_control( $setting->id )->choices;

	return array_key_exists( $value, $choices ) ? $value : $setting->default;
}

/**
 * Read a theme setting with its shipped default.
 *
 * @param string $key     Setting key.
 * @param mixed  $default Optional fallback.
 * @return mixed
 */
function b44_opt( $key, $default = '' ) {
	$defaults = b44_defaults();
	$fallback = isset( $defaults[ $key ] ) ? $defaults[ $key ] : $default;
	$value    = get_theme_mod( $key, $fallback );

	return ( '' === $value || null === $value ) ? $fallback : $value;
}
