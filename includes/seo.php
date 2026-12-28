<?php
/**
 * Indexing control while in preview, sitemaps, and Course / ItemList schema.
 */

defined( 'ABSPATH' ) || exit;

/**
 * What search engines may index.
 * - Preview (not live): nothing, noindex + nofollow.
 * - Live: the hub and course pages; lessons unless Settings -> "Let Google
 *   index lesson pages" is off. Final-assessment pages never (a quiz shell).
 */
function vfc_robots_rule() {
	if ( function_exists( 'vfc_is_cert_page' ) && vfc_is_cert_page() ) {
		return 'noindex, nofollow'; // certificate and verify pages carry learners' names: never indexed (0.18.1)
	}
	if ( ! vfc_is_course_page() ) {
		return '';
	}
	if ( ! vfc_is_live() ) {
		return 'noindex, nofollow';
	}
	if ( is_singular( 'vfc_lesson' ) ) {
		return 'noindex, follow'; // every lesson, final assessment included, by post type (not URL): only the hub and course pages are indexed
	}
	return '';
}

/** Same rule as an HTTP header, so it holds even if a theme or SEO plugin drops the meta tag. */
add_action( 'template_redirect', function () {
	$rule = vfc_robots_rule();
	if ( $rule && ! headers_sent() ) {
		header( 'X-Robots-Tag: ' . $rule );
	}
}, 20 );

add_filter( 'wp_robots', function ( $robots ) {
	$rule = vfc_robots_rule();
	if ( $rule ) {
		$robots['noindex'] = true;
		if ( false !== strpos( $rule, 'nofollow' ) ) {
			$robots['nofollow'] = true;
		} else {
			$robots['follow'] = true;
		}
		unset( $robots['max-image-preview'] );
	}
	return $robots;
} );

add_filter( 'wpseo_robots', function ( $value ) {
	$rule = vfc_robots_rule();
	return $rule ? $rule : $value;
} );

add_filter( 'wpseo_sitemap_exclude_post_type', function ( $exclude, $post_type ) {
	if ( 'vfc_course' === $post_type && ! vfc_is_live() ) {
		return true;
	}
	if ( 'vfc_lesson' === $post_type ) {
		return true;
	}
	return $exclude;
}, 10, 2 );

// Final-assessment lessons never go in the sitemap.
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	$finals = get_posts( array( 'post_type' => 'vfc_lesson', 'fields' => 'ids', 'numberposts' => 50, 'meta_key' => '_vfc_is_final', 'meta_value' => '1' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return array_merge( (array) $ids, $finals );
} );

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
	if ( is_singular( 'vfc_lesson' ) && ! vfc_meta( get_queried_object_id(), 'is_final' ) ) {
		$lesson = get_queried_object();
		$course = vfc_lesson_course( $lesson->ID );
		$graph  = array(
			'@context'            => 'https://schema.org',
			'@type'               => 'Article',
			'headline'            => get_the_title( $lesson ),
			'url'                 => get_permalink( $lesson ),
			'datePublished'       => get_the_date( 'c', $lesson ),
			'dateModified'        => get_the_modified_date( 'c', $lesson ),
			'author'              => vfc_provider_schema(),
			'publisher'           => vfc_provider_schema(),
			'isPartOf'            => $course ? array( '@type' => 'Course', 'name' => get_the_title( $course ), 'url' => get_permalink( $course ) ) : null,
			'isAccessibleForFree' => true,
		);
		// The rest of a lesson opens after a free sign-up form: mark it as a
		// registration wall so hiding it isn't read as cloaking.
		if ( vfc_opt( 'gate_enabled' ) ) {
			$graph['isAccessibleForFree'] = false;
			$graph['hasPart']             = array( '@type' => 'WebPageElement', 'isAccessibleForFree' => false, 'cssSelector' => '.vfc-gated' );
		}
		$graph = array_filter( $graph, function ( $v ) {
			return null !== $v; // keep isAccessibleForFree = false
		} );
	}
	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	}
}, 20 );

/** Keep the verify-certificate page out of the Yoast sitemap (the /certificate/<id>/ pages are virtual and never listed). */
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function ( $ids ) {
	$page = get_page_by_path( 'verify-certificate' );
	if ( $page ) {
		$ids[] = (int) $page->ID;
	}
	return $ids;
} );
