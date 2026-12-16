<?php
/**
 * Site header: floating vellum navigation bar.
 *
 * @package Base44
 */

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<script>document.documentElement.classList.add('b44-js');</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="b44-site">
	<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'رفتن به محتوا', 'base-44' ); ?></a>

	<header id="masthead" class="b44-header" data-b44-header>
		<span class="b44-progress" data-b44-progress aria-hidden="true"></span>

		<div class="b44-header__inner">
			<a class="b44-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php if ( has_custom_logo() ) : ?>
					<?php
					$b44_logo_id = get_theme_mod( 'custom_logo' );
					echo wp_get_attachment_image( $b44_logo_id, 'full', false, array(
						'class' => 'b44-brand__logo',
						'alt'   => get_bloginfo( 'name' ),
					) );
					?>
				<?php else : ?>
					<span class="b44-brand__mark" aria-hidden="true">ح</span>
					<span class="b44-brand__text">
						<span class="b44-brand__name"><?php echo esc_html( b44_opt( 'brand_name' ) ); ?></span>
						<span class="b44-brand__latin"><?php echo esc_html( b44_opt( 'brand_latin' ) ); ?></span>
					</span>
				<?php endif; ?>
				<span class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			</a>

			<nav id="site-navigation" class="b44-nav" aria-label="<?php esc_attr_e( 'منوی اصلی', 'base-44' ); ?>" data-b44-nav>
				<?php
				wp_nav_menu( array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'nav__list',
					'depth'          => 1,
					'fallback_cb'    => 'b44_nav_fallback',
				) );
				?>
			</nav>

			<div class="b44-header__actions">
				<a class="b44-header__cta" href="<?php echo esc_url( b44_cta_url( 'start_project_url', '/#contact' ) ); ?>">
					<span><?php echo esc_html( b44_opt( 'start_project_label' ) ); ?></span>
					<?php echo b44_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>

				<button class="b44-burger" type="button" aria-expanded="false" aria-controls="site-navigation" data-b44-burger>
					<span class="b44-burger__box" aria-hidden="true">
						<span></span><span></span>
					</span>
					<span class="screen-reader-text"><?php esc_html_e( 'منو', 'base-44' ); ?></span>
				</button>
			</div>
		</div>
	</header>

	<main id="main" class="b44-main">
