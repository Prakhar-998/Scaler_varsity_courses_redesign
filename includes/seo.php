<?php
/**
 * Indexing control while in preview, sitemaps, and Course / ItemList schema.
 */

defined( 'ABSPATH' ) || exit;

/* Preview mode: noindex everywhere (core + Yoast). */
add_filter( 'wp_robots', function ( $robots ) {
	if ( vfc_is_course_page() && ! vfc_is_live() ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );

add_filter( 'wpseo_robots', function ( $value ) {
	return ( vfc_is_course_page() && ! vfc_is_live() ) ? 'noindex, nofollow' : $value;
} );

add_filter( 'wpseo_sitemap_exclude_post_type', function ( $exclude, $post_type ) {
	if ( in_array( $post_type, array( 'vfc_course', 'vfc_lesson' ), true ) && ! vfc_is_live() ) {
		return true;
	}
	return $exclude;
}, 10, 2 );

/* Yoast breadcrumbs: Hub › Course › Lesson. */
add_filter( 'wpseo_breadcrumb_links', function ( $links ) {
	if ( ! is_singular( 'vfc_lesson' ) ) {
		return $links;
	}
	$course = vfc_lesson_course( get_queried_object_id() );
	if ( ! $course ) {
		return $links;
	}
	$last = array_pop( $links );
	$links[] = array( 'url' => vfc_hub_url(), 'text' => 'Free Courses' );
	$links[] = array( 'url' => get_permalink( $course ), 'text' => $course->post_title );
	$links[] = $last;
	return $links;
} );

function vfc_provider_schema() {
	return array(
		'@type'  => 'Organization',
		'name'   => vfc_opt( 'provider' ),
		'sameAs' => home_url( '/' ),
	);
}

function vfc_course_schema( $course ) {
	$counts = vfc_course_counts( $course->ID );
	$data   = array(
		'@type'                => 'Course',
		'name'                 => get_the_title( $course ),
		'description'          => wp_strip_all_tags( get_the_excerpt( $course ) ),
		'url'                  => get_permalink( $course ),
		'provider'             => vfc_provider_schema(),
		'isAccessibleForFree'  => true,
		'inLanguage'           => 'en',
		'educationalLevel'     => vfc_meta( $course->ID, 'level' ),
		'offers'               => array(
			'@type'         => 'Offer',
			'category'      => 'Free',
			'price'         => 0,
			'priceCurrency' => 'INR',
		),
		'hasCourseInstance'    => array(
			'@type'      => 'CourseInstance',
			'courseMode' => 'Online',
			'courseWorkload' => vfc_meta( $course->ID, 'duration' ),
		),
		'numberOfCredits'      => null,
		'teaches'              => vfc_lines( vfc_meta( $course->ID, 'skills' ) ),
		'syllabusSections'     => array(),
	);
	foreach ( vfc_course_modules( $course->ID ) as $m ) {
		$data['syllabusSections'][] = array(
			'@type'       => 'Syllabus',
			'name'        => $m['title'] ? $m['title'] : 'Module ' . $m['no'],
			'description' => implode( ', ', wp_list_pluck( $m['lessons'], 'post_title' ) ),
		);
	}
	if ( has_post_thumbnail( $course ) ) {
		$data['image'] = get_the_post_thumbnail_url( $course, 'large' );
	}
	unset( $data['numberOfCredits'] );
	return array_filter( $data, function ( $v ) {
		return '' !== $v && array() !== $v && null !== $v;
	} );
}

add_action( 'wp_head', function () {
	$graph = null;
	if ( is_singular( 'vfc_course' ) ) {
		$graph = array( '@context' => 'https://schema.org' ) + vfc_course_schema( get_queried_object() );
	} elseif ( is_post_type_archive( 'vfc_course' ) ) {
		$items = array();
		$i     = 1;
		foreach ( get_posts( array( 'post_type' => 'vfc_course', 'post_status' => 'publish', 'numberposts' => 50, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $c ) {
			$items[] = array( '@type' => 'ListItem', 'position' => $i++, 'item' => vfc_course_schema( $c ) );
		}
		if ( $items ) {
			$graph = array( '@context' => 'https://schema.org', '@type' => 'ItemList', 'itemListElement' => $items );
		}
	}
	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 20 );
