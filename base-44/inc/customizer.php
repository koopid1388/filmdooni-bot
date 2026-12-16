<?php
/**
 * Customizer: identity, homepage sections, contact channels and form settings.
 *
 * Every string rendered on the front page lives here, so the site can be
 * re-written from the dashboard without touching a template.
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
		/* Identity */
		'brand_name'          => __( 'حنانه پوربه‌زاد', 'base-44' ),
		'brand_latin'         => 'HANANEH POURBEHZAD',
		'role_latin'          => 'GRAPHIC DESIGNER & VISUAL CREATIVE',
		'email'               => get_option( 'admin_email' ),
		'phone'               => '',
		'telegram'            => 'hanapb',
		'instagram'           => 'hanapb',
		'behance'             => 'hanapb',
		'linkedin'            => '',
		'whatsapp'            => '',
		'location'            => __( 'تهران، ایران', 'base-44' ),
		'start_project_label' => __( 'شروع یک پروژه', 'base-44' ),
		'start_project_url'   => '#contact',
		'footer_tagline'      => __( 'طراح گرافیک و هویت بصری؛ خلق هویت‌های متمایز و ماندگار برای کسب‌وکارها.', 'base-44' ),

		/* Hero */
		'hero_image'          => B44_URI . '/assets/img/hero-studio.jpg',
		'hero_image_alt'      => __( 'میز کار آتلیه با لپ‌تاپ، فنجان قهوه، دفتر طراحی و گل خشک در نور عصر', 'base-44' ),
		'hero_eyebrow'        => 'GRAPHIC DESIGNER & VISUAL CREATIVE',
		'hero_title'          => __( 'ایده‌های شما، با نگاه خلاقانه من جان می‌گیرند.', 'base-44' ),
		'hero_subtitle'       => __( 'من حنانه پوربه‌زاد هستم؛ طراح گرافیک و هویت بصری. به کسب‌وکارها کمک می‌کنم تا با طراحی حرفه‌ای، هویتی متمایز و ماندگار بسازند.', 'base-44' ),
		'hero_cta_label'      => __( 'مشاهده نمونه‌کارها', 'base-44' ),
		'hero_cta_url'        => '#portfolio',
		'hero_cta2_label'     => __( 'شروع همکاری', 'base-44' ),
		'hero_cta2_url'       => '#contact',
		'hero_caption'        => 'BRAND IDENTITY · LOGO · POSTER · SOCIAL · MOTION',
		'hero_rail'           => 'TEHRAN · IRAN',

		/* Marquee */
		'marquee_items'       => "BRAND IDENTITY\nLOGO DESIGN\nART DIRECTION\nPACKAGING\nSOCIAL MEDIA\nMOTION DESIGN",

		/* About */
		'about_eyebrow'       => __( 'درباره من', 'base-44' ),
		'about_title'         => __( 'طراحی برای من فقط زیبایی نیست؛ راهی برای بیان هویت است.', 'base-44' ),
		'about_text'          => __( "من حنانه پوربه‌زاد هستم؛ طراح گرافیک و هویت بصری. باور دارم طراحی مؤثر از تلاقی خلاقیت، ارتباط بصری، تفکر استراتژیک و وسواس در جزئیات شکل می‌گیرد.\n\nهر پروژه را با شنیدن شروع می‌کنم: کسب‌وکار شما چه می‌گوید، مخاطبش چه می‌بیند و چه چیزی باید در ذهن بماند. از آن نقطه، یک زبان بصری منسجم می‌سازم که در همه‌ی نقاط تماس برند — از لوگو و بسته‌بندی تا پوستر و محتوای شبکه‌های اجتماعی — یک صدا داشته باشد.", 'base-44' ),
		'about_philosophy'    => __( "خلاقیت در خدمت پیام، نه تزئین.\nارتباط بصری روشن و بی‌درنگ.\nتفکر استراتژیک پیش از اجرا.", 'base-44' ),
		'about_cta_label'     => __( 'بیشتر درباره من', 'base-44' ),
		'about_cta_url'       => '',
		'about_image'         => '',
		'about_image_alt'     => __( 'میز طراحی با اسکیس‌ها، نمونه رنگ و قلم', 'base-44' ),

		/* Services */
		'services_eyebrow'    => __( 'خدمات', 'base-44' ),
		'services_title'      => __( 'چه کاری می‌توانیم با هم خلق کنیم؟', 'base-44' ),
		'services_lead'       => __( 'از شکل‌گیری یک ایده تا خلق یک هویت بصری منسجم، در کنار شما هستم.', 'base-44' ),

		/* Portfolio */
		'portfolio_eyebrow'   => __( 'نمونه‌کارها', 'base-44' ),
		'portfolio_title'     => __( 'دنیایی از ایده‌ها و تجربه‌های بصری', 'base-44' ),
		'portfolio_lead'      => __( 'هر پروژه داستانی دارد؛ داستانی که با ایده، خلاقیت و جزئیات شکل می‌گیرد.', 'base-44' ),
		'showcase_count'      => 6,
		'showcase_source'     => 'featured',

		/* Featured */
		'featured_eyebrow'    => __( 'پروژه‌های منتخب', 'base-44' ),
		'featured_title'      => __( 'از ایده تا اجرا؛ نگاهی به دنیای پروژه‌های من', 'base-44' ),
		'featured_lead'       => __( 'هر پروژه یک مطالعه‌ی موردی است: از مسئله و کانسپت تا اجرای نهایی.', 'base-44' ),

		/* Process */
		'process_eyebrow'     => __( 'فرآیند همکاری', 'base-44' ),
		'process_title'       => __( 'یک همکاری خلاقانه، از اینجا شروع می‌شود', 'base-44' ),
		'process_lead'        => __( 'چهار گام روشن که مسیر پروژه را شفاف و قابل پیش‌بینی می‌کند.', 'base-44' ),
		'process_1_title'     => __( 'شناخت نیازها', 'base-44' ),
		'process_1_text'      => __( 'آشنایی با کسب‌وکار، اهداف و انتظارات شما.', 'base-44' ),
		'process_2_title'     => __( 'شکل‌گیری ایده', 'base-44' ),
		'process_2_text'      => __( 'بررسی مسیرهای خلاقانه و انتخاب کانسپت مناسب.', 'base-44' ),
		'process_3_title'     => __( 'طراحی و اجرا', 'base-44' ),
		'process_3_text'      => __( 'تبدیل ایده به یک خروجی بصری حرفه‌ای.', 'base-44' ),
		'process_4_title'     => __( 'بازبینی و تحویل', 'base-44' ),
		'process_4_text'      => __( 'اعمال اصلاحات توافق‌شده و تحویل پروژه نهایی.', 'base-44' ),

		/* Why */
		'why_eyebrow'         => __( 'چرا همکاری با من؟', 'base-44' ),
		'why_title'           => __( 'جزئیات کوچک، تفاوت‌های بزرگ می‌سازند.', 'base-44' ),
		'why_lead'            => __( 'طراحی خوب در نگاه اول دیده می‌شود؛ طراحی حرفه‌ای در استفاده‌ی روزمره حس می‌شود.', 'base-44' ),
		'why_items'           => __( "طراحی اختصاصی و متناسب با هویت هر برند.\nتوجه به جزئیات و کیفیت اجرا.\nارتباط مستقیم و شفاف با طراح.\nشناخت نیاز و هدف کسب‌وکار.\nتعهد به زمان‌بندی توافق‌شده.\nارائه خروجی حرفه‌ای و کاربردی.", 'base-44' ),

		/* Testimonials */
		'testimonials_eyebrow' => __( 'نظرات مشتریان', 'base-44' ),
		'testimonials_title'  => __( 'تجربه همکاری از نگاه مشتریان', 'base-44' ),
		'testimonials_lead'   => __( 'این بخش فقط با بازخورد واقعی مشتریان نمایش داده می‌شود.', 'base-44' ),

		/* Journal */
		'journal_eyebrow'     => __( 'مجله خلاقیت', 'base-44' ),
		'journal_title'       => __( 'نگاهی به دنیای طراحی و خلاقیت', 'base-44' ),
		'journal_lead'        => __( 'یادداشت‌هایی درباره هویت بصری، تایپوگرافی و تصمیم‌های طراحی.', 'base-44' ),

		/* Contact */
		'contact_eyebrow'     => __( 'ثبت سفارش', 'base-44' ),
		'contact_title'       => __( 'ایده‌ای در ذهن دارید؟ بیایید آن را واقعی کنیم.', 'base-44' ),
		'contact_lead'        => __( 'برای شروع یک همکاری خلاقانه، درباره پروژه‌تان با من صحبت کنید.', 'base-44' ),
		'contact_submit_label' => __( 'ارسال درخواست همکاری', 'base-44' ),
		'contact_note'        => __( 'پاسخ‌گویی: شنبه تا پنجشنبه، ۱۰ تا ۱۹ — معمولاً کمتر از ۲۴ ساعت.', 'base-44' ),
		'contact_image'       => '',
		'inquiry_email'       => get_option( 'admin_email' ),
		'inquiry_max_mb'      => 8,
		'inquiry_note'        => __( 'فایل‌های مجاز: JPG، PNG، WEBP، PDF و ZIP.', 'base-44' ),

		/* Social */
		'social_eyebrow'      => __( 'شبکه‌های اجتماعی', 'base-44' ),
		'social_title'        => __( 'بیشتر از دنیای طراحی من ببینید', 'base-44' ),
		'social_lead'         => __( 'کارهای تازه، فرآیند طراحی و جزئیات پروژه‌ها را در این شبکه‌ها به اشتراک می‌گذارم.', 'base-44' ),

		/* FAQ */
		'faq_eyebrow'         => __( 'سوالات متداول', 'base-44' ),
		'faq_title'           => __( 'سوالات متداول', 'base-44' ),
		'faq_lead'            => __( 'اگر پاسخ سوال‌تان اینجا نبود، در فرم سفارش بپرسید.', 'base-44' ),

		/* Final CTA */
		'final_eyebrow'       => __( 'یک قدم تا شروع', 'base-44' ),
		'final_title'         => __( 'بیایید چیزی متفاوت خلق کنیم.', 'base-44' ),
		'final_text'          => __( 'هر برند بزرگ، با یک ایده شروع می‌شود. شاید ایده بعدی شما، آغاز یک همکاری فوق‌العاده باشد.', 'base-44' ),
		'final_cta_label'     => __( 'شروع یک پروژه جدید', 'base-44' ),
		'final_cta_url'       => '#contact',
	);
}

/**
 * Field groups rendered into the Customizer.
 *
 * @return array
 */
function b44_customizer_schema() {
	return array(
		'b44_identity'      => array(
			'title'  => __( 'هویت و اطلاعات تماس', 'base-44' ),
			'fields' => array(
				array( 'brand_name', __( 'نام نمایشی', 'base-44' ), 'text' ),
				array( 'brand_latin', __( 'نام لاتین (نشانه زیر لوگو)', 'base-44' ), 'text' ),
				array( 'role_latin', __( 'عنوان حرفه‌ای لاتین', 'base-44' ), 'text' ),
				array( 'location', __( 'موقعیت', 'base-44' ), 'text' ),
				array( 'start_project_label', __( 'متن دکمه «شروع پروژه»', 'base-44' ), 'text' ),
				array( 'start_project_url', __( 'لینک دکمه «شروع پروژه»', 'base-44' ), 'text' ),
				array( 'footer_tagline', __( 'توضیح کوتاه در پابرگ', 'base-44' ), 'textarea' ),
				array( 'email', __( 'ایمیل', 'base-44' ), 'email' ),
				array( 'phone', __( 'تلفن', 'base-44' ), 'text' ),
				array( 'telegram', __( 'تلگرام (آی‌دی یا لینک)', 'base-44' ), 'text' ),
				array( 'instagram', __( 'اینستاگرام (آی‌دی یا لینک)', 'base-44' ), 'text' ),
				array( 'behance', __( 'بی‌هنس (آی‌دی یا لینک)', 'base-44' ), 'text' ),
				array( 'linkedin', __( 'لینکدین (لینک کامل)', 'base-44' ), 'text' ),
				array( 'whatsapp', __( 'واتس‌اپ (شماره با کد کشور)', 'base-44' ), 'text' ),
			),
		),
		'b44_hero'          => array(
			'title'  => __( 'هیرو صفحه اصلی', 'base-44' ),
			'fields' => array(
				array( 'hero_image', __( 'تصویر هیرو', 'base-44' ), 'image' ),
				array( 'hero_image_alt', __( 'متن جایگزین تصویر هیرو', 'base-44' ), 'text' ),
				array( 'hero_eyebrow', __( 'برچسب بالای عنوان', 'base-44' ), 'text' ),
				array( 'hero_title', __( 'عنوان اصلی (H1)', 'base-44' ), 'textarea' ),
				array( 'hero_subtitle', __( 'زیرتیتر', 'base-44' ), 'textarea' ),
				array( 'hero_cta_label', __( 'متن دکمه اصلی', 'base-44' ), 'text' ),
				array( 'hero_cta_url', __( 'لینک دکمه اصلی', 'base-44' ), 'text' ),
				array( 'hero_cta2_label', __( 'متن دکمه دوم', 'base-44' ), 'text' ),
				array( 'hero_cta2_url', __( 'لینک دکمه دوم', 'base-44' ), 'text' ),
				array( 'hero_caption', __( 'نوار پایین هیرو (لاتین)', 'base-44' ), 'text' ),
				array( 'hero_rail', __( 'نشانه کنار هیرو', 'base-44' ), 'text' ),
				array( 'marquee_items', __( 'نوار تخصص‌ها (هر مورد در یک خط)', 'base-44' ), 'lines' ),
			),
		),
		'b44_about'         => array(
			'title'  => __( 'بخش درباره من', 'base-44' ),
			'fields' => array(
				array( 'about_image', __( 'تصویر بخش درباره من', 'base-44' ), 'image' ),
				array( 'about_image_alt', __( 'متن جایگزین تصویر', 'base-44' ), 'text' ),
				array( 'about_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'about_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'about_text', __( 'متن معرفی', 'base-44' ), 'textarea' ),
				array( 'about_philosophy', __( 'اصول طراحی (هر مورد در یک خط)', 'base-44' ), 'lines' ),
				array( 'about_cta_label', __( 'متن دکمه', 'base-44' ), 'text' ),
				array( 'about_cta_url', __( 'لینک دکمه (خالی = صفحه «درباره من»)', 'base-44' ), 'text' ),
			),
		),
		'b44_services'      => array(
			'title'  => __( 'بخش خدمات', 'base-44' ),
			'fields' => array(
				array( 'services_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'services_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'services_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_portfolio'     => array(
			'title'  => __( 'ویترین نمونه‌کارها', 'base-44' ),
			'fields' => array(
				array( 'portfolio_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'portfolio_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'portfolio_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
				array( 'showcase_count', __( 'تعداد پروژه در صفحه اصلی', 'base-44' ), 'number' ),
				array( 'showcase_source', __( 'کدام پروژه‌ها نمایش داده شوند؟', 'base-44' ), 'select', array(
					'featured' => __( 'فقط پروژه‌های «منتخب»', 'base-44' ),
					'latest'   => __( 'آخرین پروژه‌ها', 'base-44' ),
				) ),
			),
		),
		'b44_featured'      => array(
			'title'  => __( 'پروژه‌های منتخب (مطالعه موردی)', 'base-44' ),
			'fields' => array(
				array( 'featured_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'featured_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'featured_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_process'       => array(
			'title'  => __( 'فرآیند همکاری', 'base-44' ),
			'fields' => array(
				array( 'process_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'process_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'process_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
				array( 'process_1_title', __( 'گام ۱ — عنوان', 'base-44' ), 'text' ),
				array( 'process_1_text', __( 'گام ۱ — توضیح', 'base-44' ), 'textarea' ),
				array( 'process_2_title', __( 'گام ۲ — عنوان', 'base-44' ), 'text' ),
				array( 'process_2_text', __( 'گام ۲ — توضیح', 'base-44' ), 'textarea' ),
				array( 'process_3_title', __( 'گام ۳ — عنوان', 'base-44' ), 'text' ),
				array( 'process_3_text', __( 'گام ۳ — توضیح', 'base-44' ), 'textarea' ),
				array( 'process_4_title', __( 'گام ۴ — عنوان', 'base-44' ), 'text' ),
				array( 'process_4_text', __( 'گام ۴ — توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_why'           => array(
			'title'  => __( 'چرا همکاری با من؟', 'base-44' ),
			'fields' => array(
				array( 'why_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'why_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'why_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
				array( 'why_items', __( 'مزیت‌ها (هر مورد در یک خط)', 'base-44' ), 'lines' ),
			),
		),
		'b44_testimonials'  => array(
			'title'  => __( 'نظرات مشتریان', 'base-44' ),
			'fields' => array(
				array( 'testimonials_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'testimonials_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'testimonials_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_journal'       => array(
			'title'  => __( 'مجله خلاقیت', 'base-44' ),
			'fields' => array(
				array( 'journal_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'journal_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'journal_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_contact'       => array(
			'title'  => __( 'فرم سفارش و تماس', 'base-44' ),
			'fields' => array(
				array( 'contact_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'contact_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'contact_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
				array( 'contact_submit_label', __( 'متن دکمه ارسال', 'base-44' ), 'text' ),
				array( 'contact_note', __( 'یادداشت کنار فرم', 'base-44' ), 'textarea' ),
				array( 'contact_image', __( 'تصویر کنار فرم', 'base-44' ), 'image' ),
				array( 'inquiry_email', __( 'ایمیل دریافت درخواست‌ها', 'base-44' ), 'email' ),
				array( 'inquiry_max_mb', __( 'حداکثر حجم فایل (مگابایت)', 'base-44' ), 'number' ),
				array( 'inquiry_note', __( 'راهنمای فایل پیوست', 'base-44' ), 'textarea' ),
			),
		),
		'b44_social'        => array(
			'title'  => __( 'شبکه‌های اجتماعی', 'base-44' ),
			'fields' => array(
				array( 'social_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'social_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'social_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_faq'           => array(
			'title'  => __( 'سوالات متداول', 'base-44' ),
			'fields' => array(
				array( 'faq_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'faq_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'faq_lead', __( 'توضیح', 'base-44' ), 'textarea' ),
			),
		),
		'b44_final'         => array(
			'title'  => __( 'دعوت نهایی', 'base-44' ),
			'fields' => array(
				array( 'final_eyebrow', __( 'برچسب بخش', 'base-44' ), 'text' ),
				array( 'final_title', __( 'عنوان', 'base-44' ), 'textarea' ),
				array( 'final_text', __( 'توضیح', 'base-44' ), 'textarea' ),
				array( 'final_cta_label', __( 'متن دکمه', 'base-44' ), 'text' ),
				array( 'final_cta_url', __( 'لینک دکمه', 'base-44' ), 'text' ),
			),
		),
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
		'title'       => __( 'تنظیمات قالب آتلیه', 'base-44' ),
		'description' => __( 'محتوای صفحه اصلی، اطلاعات تماس، شبکه‌های اجتماعی و فرم سفارش.', 'base-44' ),
		'priority'    => 20,
	) );

	foreach ( b44_customizer_schema() as $section_id => $section ) {
		$wp_customize->add_section( $section_id, array(
			'title' => $section['title'],
			'panel' => 'b44_panel',
		) );

		foreach ( $section['fields'] as $field ) {
			$id      = $field[0];
			$label   = $field[1];
			$type    = $field[2];
			$choices = isset( $field[3] ) ? $field[3] : array();
			$default = isset( $defaults[ $id ] ) ? $defaults[ $id ] : '';

			if ( 'image' === $type ) {
				$wp_customize->add_setting( $id, array(
					'default'           => $default,
					'sanitize_callback' => 'esc_url_raw',
				) );
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array(
					'label'   => $label,
					'section' => $section_id,
				) ) );
				continue;
			}

			$sanitize = 'sanitize_text_field';
			$control  = 'text';

			if ( 'textarea' === $type ) {
				$sanitize = 'wp_kses_post';
				$control  = 'textarea';
			} elseif ( 'lines' === $type ) {
				$sanitize = 'sanitize_textarea_field';
				$control  = 'textarea';
			} elseif ( 'email' === $type ) {
				$sanitize = 'sanitize_email';
				$control  = 'email';
			} elseif ( 'number' === $type ) {
				$sanitize = 'absint';
				$control  = 'number';
			} elseif ( 'select' === $type ) {
				$sanitize = 'b44_sanitize_select';
				$control  = 'select';
			}

			$wp_customize->add_setting( $id, array(
				'default'           => $default,
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			) );

			$args = array(
				'label'   => $label,
				'section' => $section_id,
				'type'    => $control,
			);

			if ( $choices ) {
				$args['choices'] = $choices;
			}

			$wp_customize->add_control( $id, $args );
		}
	}
}
add_action( 'customize_register', 'b44_customize_register' );

/**
 * Select sanitizer.
 *
 * @param string               $value   Raw value.
 * @param WP_Customize_Setting $setting Setting object.
 * @return string
 */
function b44_sanitize_select( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	$choices = $control ? $control->choices : array();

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
