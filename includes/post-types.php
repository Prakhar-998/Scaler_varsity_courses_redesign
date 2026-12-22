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
	add_rewrite_rule(
		'^' . preg_quote( $base, '#' ) . '/([^/]+)/([^/]+)/?$',
		'index.php?vfc_lesson=$matches[2]&vfc_course_slug=$matches[1]',
		'top'
	);
}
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
	if ( ! $course || $course->post_name !== $cslug ) {
		vfc_force_404();
	}
}, 5 );

function vfc_force_404() {
	global $wp_query;
	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
