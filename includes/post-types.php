<?php
/**
 * Courses and lessons, and their URLs:
 *   /{base}/                    hub (course archive)
 *   /{base}/{course}/           course landing page
 *   /{base}/{course}/{lesson}/  lesson (incl. the final assessment)
 */

defined( 'ABSPATH' ) || exit;

function vfc_register_post_types() {
	$base = vfc_opt( 'base_slug' );

	register_post_type( 'vfc_course', array(
		'labels'       => array(
			'name'          => 'Free Courses',
			'singular_name' => 'Course',
			'add_new_item'  => 'Add course',
			'edit_item'     => 'Edit course',
			'all_items'     => 'Courses',
			'menu_name'     => 'Free Courses',
		),
		'public'       => true,
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-welcome-learn-more',
		'has_archive'  => $base,
		'rewrite'      => array( 'slug' => $base, 'with_front' => false ),
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author', 'page-attributes' ),
	) );

	register_post_type( 'vfc_lesson', array(
		'labels'       => array(
			'name'          => 'Lessons',
			'singular_name' => 'Lesson',
			'add_new_item'  => 'Add lesson',
			'edit_item'     => 'Edit lesson',
			'all_items'     => 'Lessons',
		),
		'public'       => true,
		'show_in_rest' => true,
		'show_in_menu' => 'edit.php?post_type=vfc_course',
		'has_archive'  => false,
		'query_var'    => 'vfc_lesson',
		'rewrite'      => false, // URLs built below, under the course.
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author' ),
	) );

	add_rewrite_tag( '%vfc_course_slug%', '([^/]+)' );
	add_rewrite_tag( '%vfc_old_url%', '([01])' );
	// Lessons live at /<base>/<course>/<lesson>/ (again since 0.26.0). Indexing doesn't depend on the URL:
	// seo.php noindexes every lesson by post type. The 0.12.0-0.25.x address /<base>/<course>/lesson/<lesson>/
	// only redirects (301) to the lesson's address. This more specific rule must stay first.
	add_rewrite_rule(
		'^' . preg_quote( $base, '#' ) . '/([^/]+)/' . VFC_LESSON_SEGMENT . '/([^/]+)/?$',
		'index.php?vfc_lesson=$matches[2]&vfc_course_slug=$matches[1]&vfc_old_url=1',
		'top'
	);
	add_rewrite_rule(
		'^' . preg_quote( $base, '#' ) . '/([^/]+)/([^/]+)/?$',
		'index.php?vfc_lesson=$matches[2]&vfc_course_slug=$matches[1]',
		'top'
	);
}

/** Rewrite rules changed in a plugin update: flush once (updates don't run the activation hook). */
add_action( 'init', function () {
	if ( (int) get_option( 'vfc_rewrite_ver' ) !== VFC_REWRITE_VER ) {
		update_option( 'vfc_rewrite_ver', VFC_REWRITE_VER );
		flush_rewrite_rules( false );
	}
}, 99 );
add_action( 'init', 'vfc_register_post_types' );

add_action( 'init', function () {
	if ( get_option( 'vfc_flush_rewrite' ) ) {
		delete_option( 'vfc_flush_rewrite' );
		flush_rewrite_rules();
	}
}, 99 );

/** Lesson permalink: /{base}/{course}/{lesson}/ */
add_filter( 'post_type_link', function ( $link, $post ) {
	if ( 'vfc_lesson' !== $post->post_type ) {
		return $link;
	}
	$course = vfc_lesson_course( $post->ID );
	if ( ! $course || ! $post->post_name ) {
		return $link; // Falls back to ?vfc_lesson=… until assigned/saved.
	}
	return home_url( user_trailingslashit( vfc_opt( 'base_slug' ) . '/' . $course->post_name . '/' . $post->post_name ) );
}, 10, 2 );

/** A lesson opened under the wrong course slug is a 404 (no duplicate URLs). */
add_action( 'template_redirect', function () {
	$cslug = get_query_var( 'vfc_course_slug' );
	if ( ! $cslug || ! is_singular( 'vfc_lesson' ) ) {
		return;
	}
	$course = vfc_lesson_course( get_queried_object_id() );
	if ( $course && $course->post_name !== $cslug && in_array( $cslug, (array) get_post_meta( $course->ID, '_wp_old_slug' ), true ) ) {
		wp_safe_redirect( get_permalink( get_queried_object_id() ), 301 ); // course was renamed
		exit;
	}
	if ( ! $course || $course->post_name !== $cslug ) {
		vfc_force_404();
		return;
	}
	if ( get_query_var( 'vfc_old_url' ) ) {
		wp_safe_redirect( get_permalink( get_queried_object_id() ), 301 );
		exit;
	}
}, 5 );

/** Lesson slugs only need to be unique within their course (so every course can have /final-assessment/). */
add_filter( 'wp_unique_post_slug', function ( $slug, $post_id, $status, $type, $parent, $original ) {
	if ( 'vfc_lesson' !== $type || $slug === $original ) {
		return $slug;
	}
	$course = (int) get_post_meta( $post_id, '_vfc_course', true );
	if ( ! $course && isset( $_POST['vfc_meta']['course'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$course = absint( $_POST['vfc_meta']['course'] ); // phpcs:ignore WordPress.Security.NonceVerification
	}
	if ( ! $course ) {
		return $slug;
	}
	$clash = get_posts( array(
		'post_type'    => 'vfc_lesson',
		'name'         => $original,
		'post_status'  => 'any',
		'numberposts'  => 1,
		'fields'       => 'ids',
		'post__not_in' => array( (int) $post_id ),
		'meta_key'     => '_vfc_course', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'   => (string) $course, // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	return $clash ? $slug : $original;
}, 10, 6 );

/** /{base}/{course}/{lesson}/ resolves the lesson inside that course. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	$cslug = $q->get( 'vfc_course_slug' );
	if ( ! $cslug || ! $q->get( 'vfc_lesson' ) ) {
		return;
	}
	$course = get_page_by_path( $cslug, OBJECT, 'vfc_course' );
	if ( ! $course ) {
		$course = vfc_course_by_old_slug( $cslug );
	}
	if ( $course ) {
		$q->set( 'meta_query', array( array( 'key' => '_vfc_course', 'value' => (string) $course->ID ) ) );
	}
} );

function vfc_force_404() {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}

/** A course whose earlier slug was $slug (WordPress keeps it in _wp_old_slug when the slug changes). */
function vfc_course_by_old_slug( $slug ) {
	$ids = get_posts( array( 'post_type' => 'vfc_course', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids', 'meta_key' => '_wp_old_slug', 'meta_value' => sanitize_title( $slug ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	return $ids ? get_post( $ids[0] ) : null;
}

/** Old course URL (/{base}/{old-slug}/) 301s to the renamed course. */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$slug = get_query_var( 'vfc_course' );
	if ( ! $slug ) {
		$slug = get_query_var( 'vfc_course_slug' );
	}
	$course = $slug ? vfc_course_by_old_slug( $slug ) : null;
	if ( $course ) {
		wp_safe_redirect( get_permalink( $course ), 301 );
		exit;
	}
}, 0 );
