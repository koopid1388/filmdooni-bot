<?php
/**
 * SEO: meta description, Open Graph and JSON-LD structured data.
 * Everything here steps aside when a dedicated SEO plugin is active.
 *
 * @package Base44
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Whether a dedicated SEO plugin already handles meta output.
 *
 * @return bool
 */
function b44_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

/**
 * A description for the current view.
 *
 * @return string
 */
function b44_meta_description() {
	if ( is_front_page() ) {
		$text = wp_strip_all_tags( (string) b44_opt( 'hero_subtitle' ) );
	} elseif ( is_singular() ) {
		$text = get_the_excerpt();
		if ( ! $text ) {
			$text = wp_strip_all_tags( get_the_content() );
		}
	} elseif ( is_archive() ) {
		$text = wp_strip_all_tags( get_the_archive_description() );
	} else {
		$text = get_bloginfo( 'description' );
	}

	return trim( wp_html_excerpt( $text, 158, '…' ) );
}

/**
 * Social meta tags.
 */
function b44_social_meta() {
	if ( b44_has_seo_plugin() ) {
		return;
	}

	$description = b44_meta_description();
	$title       = is_front_page() ? get_bloginfo( 'name' ) . ' — ' . get_bloginfo( 'description' ) : wp_get_document_title();
	$image       = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$image = get_the_post_thumbnail_url( get_the_ID(), 'b44-wide' );
	} elseif ( is_front_page() ) {
		$image = b44_hero_image_url();
	}

	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'portfolio' ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );

	if ( $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	}
}
add_action( 'wp_head', 'b44_social_meta', 5 );

/**
 * JSON-LD graph for the studio and its work.
 */
function b44_structured_data() {
	if ( b44_has_seo_plugin() ) {
		return;
	}

	$home     = home_url( '/' );
	$name     = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$person   = wp_specialchars_decode( (string) b44_opt( 'brand_name' ), ENT_QUOTES );
	$same_as  = array_values( array_filter( wp_list_pluck( b44_social_links(), 'url' ) ) );
	$graph    = array();

	$graph[] = array(
		'@type'       => 'Person',
		'@id'         => $home . '#person',
		'name'        => $person,
		'url'         => $home,
		'image'       => b44_hero_image_url(),
		'jobTitle'    => __( 'طراح گرافیک و هویت بصری', 'base-44' ),
		'description' => wp_strip_all_tags( (string) b44_opt( 'about_text' ) ),
		'email'       => b44_email() ? 'mailto:' . b44_email() : '',
		'sameAs'      => $same_as,
		'knowsAbout'  => array( __( 'هویت بصری', 'base-44' ), __( 'طراحی لوگو', 'base-44' ), __( 'طراحی پوستر', 'base-44' ), __( 'طراحی گرافیک', 'base-44' ) ),
	);

	$graph[] = array(
		'@type'       => 'ProfessionalService',
		'@id'         => $home . '#studio',
		'name'        => $name,
		'url'         => $home,
		'image'       => b44_hero_image_url(),
		'description' => wp_strip_all_tags( (string) b44_opt( 'hero_subtitle' ) ),
		'founder'     => array( '@id' => $home . '#person' ),
		'areaServed'  => (string) b44_opt( 'location' ),
		'priceRange'  => '$$',
		'sameAs'      => $same_as,
	);

	$graph[] = array(
		'@type'     => 'WebSite',
		'@id'       => $home . '#website',
		'url'       => $home,
		'name'      => $name,
		'inLanguage'=> 'fa-IR',
		'publisher' => array( '@id' => $home . '#studio' ),
	);

	if ( is_singular( 'portfolio' ) ) {
		$graph[] = array(
			'@type'       => 'CreativeWork',
			'name'        => get_the_title(),
			'url'         => get_permalink(),
			'dateCreated' => get_the_date( 'c' ),
			'creator'     => array( '@id' => $home . '#person' ),
			'description' => b44_meta_description(),
			'image'       => get_the_post_thumbnail_url( get_the_ID(), 'b44-wide' ) ?: '',
			'about'       => wp_strip_all_tags( get_post_meta( get_the_ID(), '_b44_client', true ) ),
		);
	}

	if ( is_front_page() ) {
		$faqs = b44_get_faqs();

		if ( $faqs ) {
			$questions = array();

			foreach ( $faqs as $faq ) {
				$questions[] = array(
					'@type'          => 'Question',
					'name'           => wp_strip_all_tags( get_the_title( $faq ) ),
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => wp_strip_all_tags( get_the_content( null, false, $faq ) ),
					),
				);
			}

			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $home . '#faq',
				'mainEntity' => $questions,
			);
		}
	}

	if ( is_singular( 'portfolio' ) ) {
		$graph[] = array(
			'@type'           => 'BreadcrumbList',
			'@id'             => get_permalink() . '#breadcrumb',
			'itemListElement' => array(
				array(
					'@type'    => 'ListItem',
					'position' => 1,
					'name'     => __( 'صفحه اصلی', 'base-44' ),
					'item'     => $home,
				),
				array(
					'@type'    => 'ListItem',
					'position' => 2,
					'name'     => __( 'نمونه‌کارها', 'base-44' ),
					'item'     => get_post_type_archive_link( 'portfolio' ),
				),
				array(
					'@type'    => 'ListItem',
					'position' => 3,
					'name'     => get_the_title(),
					'item'     => get_permalink(),
				),
			),
		);
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array_map( 'b44_clean_schema', $graph ),
	);

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_head', 'b44_structured_data', 6 );

/**
 * Drop empty schema properties so the graph stays valid.
 *
 * @param array $node Schema node.
 * @return array
 */
function b44_clean_schema( $node ) {
	foreach ( $node as $key => $value ) {
		if ( '' === $value || array() === $value || null === $value ) {
			unset( $node[ $key ] );
		}
	}

	return $node;
}
