<?php
/**
 * Custom post types, taxonomy, admin columns and the theme guide page.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the portfolio CPT and its categories, the services CPT and the
 * private inquiry store.
 */
function b44_register_post_types() {
	register_post_type( 'portfolio', array(
		'labels'        => array(
			'name'               => __( 'نمونه‌کارها', 'base-44' ),
			'singular_name'      => __( 'پروژه', 'base-44' ),
			'menu_name'          => __( 'نمونه‌کارها', 'base-44' ),
			'add_new'            => __( 'افزودن پروژه', 'base-44' ),
			'add_new_item'       => __( 'افزودن پروژه تازه', 'base-44' ),
			'edit_item'          => __( 'ویرایش پروژه', 'base-44' ),
			'new_item'           => __( 'پروژه تازه', 'base-44' ),
			'view_item'          => __( 'نمایش پروژه', 'base-44' ),
			'search_items'       => __( 'جست‌وجوی پروژه‌ها', 'base-44' ),
			'not_found'          => __( 'پروژه‌ای یافت نشد.', 'base-44' ),
			'not_found_in_trash' => __( 'پروژه‌ای در زباله‌دان نیست.', 'base-44' ),
			'all_items'          => __( 'همه پروژه‌ها', 'base-44' ),
			'featured_image'     => __( 'تصویر شاخص', 'base-44' ),
			'set_featured_image' => __( 'انتخاب تصویر شاخص', 'base-44' ),
		),
		'public'        => true,
		'has_archive'   => true,
		'menu_icon'     => 'dashicons-art',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'thumbnail', 'excerpt', 'revisions' ),
		'taxonomies'    => array( 'portfolio_category' ),
		'rewrite'       => array( 'slug' => 'portfolio', 'with_front' => false ),
		'show_in_rest'  => true,
	) );

	register_taxonomy( 'portfolio_category', array( 'portfolio' ), array(
		'labels'            => array(
			'name'              => __( 'دسته‌های نمونه‌کار', 'base-44' ),
			'singular_name'     => __( 'دسته نمونه‌کار', 'base-44' ),
			'search_items'      => __( 'جست‌وجوی دسته‌ها', 'base-44' ),
			'all_items'         => __( 'همه دسته‌ها', 'base-44' ),
			'parent_item'       => __( 'دسته مادر', 'base-44' ),
			'parent_item_colon' => __( 'دسته مادر:', 'base-44' ),
			'edit_item'         => __( 'ویرایش دسته', 'base-44' ),
			'update_item'       => __( 'به‌روزرسانی دسته', 'base-44' ),
			'add_new_item'      => __( 'افزودن دسته تازه', 'base-44' ),
			'new_item_name'     => __( 'نام دسته تازه', 'base-44' ),
			'menu_name'         => __( 'دسته‌ها', 'base-44' ),
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'portfolio-category', 'with_front' => false ),
	) );

	register_post_type( 'b44_service', array(
		'labels'          => array(
			'name'          => __( 'خدمات', 'base-44' ),
			'singular_name' => __( 'خدمت', 'base-44' ),
			'add_new'       => __( 'افزودن خدمت', 'base-44' ),
			'add_new_item'  => __( 'افزودن خدمت تازه', 'base-44' ),
			'edit_item'     => __( 'ویرایش خدمت', 'base-44' ),
			'all_items'     => __( 'همه خدمات', 'base-44' ),
			'not_found'     => __( 'خدمتی یافت نشد.', 'base-44' ),
		),
		'public'          => false,
		'publicly_queryable' => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-screenoptions',
		'menu_position'   => 6,
		'supports'        => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		'has_archive'     => false,
		'rewrite'         => false,
		'query_var'       => false,
	) );

	register_post_type( 'b44_inquiry', array(
		'labels'          => array(
			'name'          => __( 'درخواست‌ها', 'base-44' ),
			'singular_name' => __( 'درخواست', 'base-44' ),
			'edit_item'     => __( 'جزئیات درخواست', 'base-44' ),
			'all_items'     => __( 'همه درخواست‌ها', 'base-44' ),
			'not_found'     => __( 'درخواستی ثبت نشده است.', 'base-44' ),
			'search_items'  => __( 'جست‌وجوی درخواست‌ها', 'base-44' ),
		),
		'public'          => false,
		'publicly_queryable' => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 7,
		'supports'        => array( 'title' ),
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
		'has_archive'     => false,
		'rewrite'         => false,
		'query_var'       => false,
	) );

	register_post_type( 'b44_testimonial', array(
		'labels'          => array(
			'name'          => __( 'نظرات مشتریان', 'base-44' ),
			'singular_name' => __( 'نظر مشتری', 'base-44' ),
			'add_new'       => __( 'افزودن نظر', 'base-44' ),
			'add_new_item'  => __( 'افزودن نظر تازه', 'base-44' ),
			'edit_item'     => __( 'ویرایش نظر', 'base-44' ),
			'all_items'     => __( 'همه نظرات', 'base-44' ),
			'not_found'     => __( 'نظری ثبت نشده است.', 'base-44' ),
			'featured_image'=> __( 'تصویر مشتری', 'base-44' ),
			'set_featured_image' => __( 'انتخاب تصویر مشتری', 'base-44' ),
		),
		'public'          => false,
		'publicly_queryable' => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-format-quote',
		'menu_position'   => 8,
		'supports'        => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
		'has_archive'     => false,
		'rewrite'         => false,
		'query_var'       => false,
	) );

	register_post_type( 'b44_faq', array(
		'labels'          => array(
			'name'          => __( 'سوالات متداول', 'base-44' ),
			'singular_name' => __( 'سوال', 'base-44' ),
			'add_new'       => __( 'افزودن سوال', 'base-44' ),
			'add_new_item'  => __( 'افزودن سوال تازه', 'base-44' ),
			'edit_item'     => __( 'ویرایش سوال', 'base-44' ),
			'all_items'     => __( 'همه سوال‌ها', 'base-44' ),
			'not_found'     => __( 'سوالی ثبت نشده است.', 'base-44' ),
		),
		'public'          => false,
		'publicly_queryable' => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-editor-help',
		'menu_position'   => 9,
		'supports'        => array( 'title', 'editor', 'page-attributes' ),
		'has_archive'     => false,
		'rewrite'         => false,
		'query_var'       => false,
	) );
}
add_action( 'init', 'b44_register_post_types' );

/**
 * Portfolio list columns.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function b44_portfolio_columns( $columns ) {
	$new = array();

	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['b44_thumb'] = __( 'تصویر', 'base-44' );
		}
		$new[ $key ] = $label;
	}

	$new['b44_client'] = __( 'کارفرما', 'base-44' );
	$new['b44_media']  = __( 'نوع رسانه', 'base-44' );

	return $new;
}
add_filter( 'manage_portfolio_posts_columns', 'b44_portfolio_columns' );

/**
 * Render portfolio columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function b44_portfolio_column_content( $column, $post_id ) {
	if ( 'b44_thumb' === $column ) {
		if ( has_post_thumbnail( $post_id ) ) {
			echo get_the_post_thumbnail( $post_id, array( 64, 64 ), array( 'style' => 'width:56px;height:56px;object-fit:cover;border-radius:2px;' ) );
		} else {
			echo '<span aria-hidden="true">—</span>';
		}
	}

	if ( 'b44_client' === $column ) {
		echo esc_html( get_post_meta( $post_id, '_b44_client', true ) ?: '—' );
	}

	if ( 'b44_media' === $column ) {
		$types = array(
			'image'   => __( 'تصویر', 'base-44' ),
			'gallery' => __( 'گالری', 'base-44' ),
			'video'   => __( 'ویدیو', 'base-44' ),
		);
		$type = get_post_meta( $post_id, '_b44_media_type', true ) ?: 'image';
		echo esc_html( $types[ $type ] ?? $types['image'] );
	}
}
add_action( 'manage_portfolio_posts_custom_column', 'b44_portfolio_column_content', 10, 2 );

/**
 * Inquiry list columns.
 *
 * @param array $columns Existing columns.
 * @return array
 */
function b44_inquiry_columns( $columns ) {
	return array(
		'cb'          => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'title'       => __( 'نام', 'base-44' ),
		'b44_contact' => __( 'راه تماس', 'base-44' ),
		'b44_service' => __( 'خدمت', 'base-44' ),
		'b44_budget'  => __( 'بودجه / زمان', 'base-44' ),
		'b44_file'    => __( 'پیوست', 'base-44' ),
		'date'        => __( 'تاریخ', 'base-44' ),
	);
}
add_filter( 'manage_b44_inquiry_posts_columns', 'b44_inquiry_columns' );

/**
 * Render inquiry columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 */
function b44_inquiry_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'b44_contact':
			$email    = get_post_meta( $post_id, '_b44_email', true );
			$telegram = get_post_meta( $post_id, '_b44_telegram', true );
			$phone    = get_post_meta( $post_id, '_b44_phone', true );

			if ( $email ) {
				printf( '<a href="mailto:%1$s" dir="ltr">%1$s</a><br>', esc_attr( $email ) );
			}
			if ( $telegram ) {
				printf( '<span dir="ltr">@%s</span><br>', esc_html( ltrim( $telegram, '@' ) ) );
			}
			if ( $phone ) {
				printf( '<span dir="ltr">%s</span>', esc_html( $phone ) );
			}
			break;

		case 'b44_service':
			echo esc_html( get_post_meta( $post_id, '_b44_service', true ) ?: '—' );
			break;

		case 'b44_budget':
			$budget   = get_post_meta( $post_id, '_b44_budget', true );
			$timeline = get_post_meta( $post_id, '_b44_timeline', true );
			echo esc_html( implode( ' / ', array_filter( array( $budget, $timeline ) ) ) ?: '—' );
			break;

		case 'b44_file':
			$file = get_post_meta( $post_id, '_b44_file_name', true );
			echo $file ? esc_html( $file ) : '—';
			break;
	}
}
add_action( 'manage_b44_inquiry_posts_custom_column', 'b44_inquiry_column_content', 10, 2 );

/**
 * Count unread inquiries for the admin menu bubble.
 *
 * @return int
 */
function b44_unread_inquiry_count() {
	$count = get_transient( 'b44_unread_inquiries' );

	if ( false === $count ) {
		$query = new WP_Query( array(
			'post_type'      => 'b44_inquiry',
			'post_status'    => array( 'private', 'publish' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_query'     => array(
				array(
					'key'     => '_b44_read',
					'compare' => 'NOT EXISTS',
				),
			),
		) );
		$count = (int) $query->found_posts;
		set_transient( 'b44_unread_inquiries', $count, MINUTE_IN_SECONDS * 5 );
	}

	return (int) $count;
}

/**
 * Add the unread bubble to the inquiries menu item.
 */
function b44_inquiry_menu_bubble() {
	global $menu;

	$count = b44_unread_inquiry_count();
	if ( ! $count ) {
		return;
	}

	foreach ( $menu as $index => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=b44_inquiry' === $item[2] ) {
			$menu[ $index ][0] .= sprintf(
				' <span class="awaiting-mod"><span class="pending-count">%s</span></span>',
				esc_html( b44_fa_digits( (string) $count ) )
			);
		}
	}
}
add_action( 'admin_menu', 'b44_inquiry_menu_bubble', 999 );

/**
 * Mark an inquiry as read when it is opened.
 */
function b44_mark_inquiry_read() {
	$screen = get_current_screen();

	if ( $screen && 'b44_inquiry' === $screen->post_type && isset( $_GET['post'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		update_post_meta( absint( $_GET['post'] ), '_b44_read', 1 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		delete_transient( 'b44_unread_inquiries' );
	}
}
add_action( 'admin_head', 'b44_mark_inquiry_read' );

/**
 * Admin guide page: "Appearance > راهنمای بیس ۴۴".
 */
function b44_guide_menu() {
	add_theme_page(
		__( 'راهنمای بیس ۴۴', 'base-44' ),
		__( 'راهنمای بیس ۴۴', 'base-44' ),
		'edit_theme_options',
		'b44-guide',
		'b44_guide_page'
	);
}
add_action( 'admin_menu', 'b44_guide_menu' );

/**
 * Guide page output.
 */
function b44_guide_page() {
	$customize = admin_url( 'customize.php' );
	$portfolio = admin_url( 'edit.php?post_type=portfolio' );
	$services  = admin_url( 'edit.php?post_type=b44_service' );
	?>
	<div class="wrap b44-guide">
		<h1><?php esc_html_e( 'راهنمای راه‌اندازی قالب بیس ۴۴', 'base-44' ); ?></h1>
		<p class="b44-guide__lead"><?php esc_html_e( 'این قالب بدون نیاز به کدنویسی مدیریت می‌شود. چهار گام زیر برای شروع کافی است.', 'base-44' ); ?></p>

		<ol class="b44-guide__steps">
			<li>
				<h2><?php esc_html_e( '۱. هویت و تماس', 'base-44' ); ?></h2>
				<p>
					<?php esc_html_e( 'در پیشخوان به «نمایش › سفارشی‌سازی › تنظیمات بیس ۴۴» بروید و نام، ایمیل، آی‌دی تلگرام، تلفن و اینستاگرام را وارد کنید.', 'base-44' ); ?>
					<a href="<?php echo esc_url( $customize ); ?>"><?php esc_html_e( 'باز کردن سفارشی‌سازی', 'base-44' ); ?></a>
				</p>
			</li>
			<li>
				<h2><?php esc_html_e( '۲. هیرو صفحه اصلی', 'base-44' ); ?></h2>
				<p><?php esc_html_e( 'در همان پنل، بخش «هیرو» تصویر پس‌زمینه، تیتر، زیرتیتر و دکمه اصلی را کنترل می‌کند. اگر تصویری انتخاب نکنید، تصویر پیش‌فرض قالب استفاده می‌شود.', 'base-44' ); ?></p>
			</li>
			<li>
				<h2><?php esc_html_e( '۳. نمونه‌کارها و خدمات', 'base-44' ); ?></h2>
				<p>
					<?php esc_html_e( 'هر پروژه یک «نمونه‌کار» است: تصویر شاخص، دسته و کادر «جزئیات پروژه» (نوع رسانه، گالری، ویدیو، کارفرما، یادداشت) را پر کنید.', 'base-44' ); ?>
					<a href="<?php echo esc_url( $portfolio ); ?>"><?php esc_html_e( 'نمونه‌کارها', 'base-44' ); ?></a> ·
					<a href="<?php echo esc_url( $services ); ?>"><?php esc_html_e( 'خدمات', 'base-44' ); ?></a>
				</p>
			</li>
			<li>
				<h2><?php esc_html_e( '۴. فرم سفارش', 'base-44' ); ?></h2>
				<p><?php esc_html_e( 'درخواست‌های فرم هم به ایمیل مدیر ارسال می‌شوند و هم در منوی «درخواست‌ها» ذخیره می‌شوند. برای ارسال مطمئن ایمیل، یک افزونه SMTP مثل WP Mail SMTP نصب کنید.', 'base-44' ); ?></p>
			</li>
		</ol>

		<h2><?php esc_html_e( 'اتصال به تلگرام', 'base-44' ); ?></h2>
		<p><?php esc_html_e( 'کافی است در تنظیمات، آی‌دی تلگرام (بدون @) یا لینک کامل t.me را وارد کنید؛ همه دکمه‌های «گفتگو در تلگرام» به‌طور خودکار ساخته می‌شوند.', 'base-44' ); ?></p>

		<h2><?php esc_html_e( 'فاز دوم: اسکرول سه‌بعدی', 'base-44' ); ?></h2>
		<p><?php esc_html_e( 'هیرو با پوشش ‎#hero-portal‎ و نشانه‌های داده‌ای آماده است؛ در فایل assets/js/interaction.js تابع B44.registerScrollScene برای افزودن صحنه‌های اسکرول در دسترس است.', 'base-44' ); ?></p>
	</div>
	<?php
}
