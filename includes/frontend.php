<?php
/**
 * Front end: preview-mode lock, templates, assets, lead gate.
 */

defined( 'ABSPATH' ) || exit;

function vfc_is_course_page() {
	return is_post_type_archive( 'vfc_course' ) || is_singular( array( 'vfc_course', 'vfc_lesson' ) );
}

/** Preview mode: only editors can see course pages; everyone else gets a 404. */
add_action( 'template_redirect', function () {
	if ( vfc_is_course_page() && ! vfc_is_live() && ! current_user_can( 'edit_posts' ) ) {
		vfc_force_404();
	}
}, 1 );

/** Keep courses out of site search until live. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() || ! $q->is_main_query() || ! $q->is_search() || vfc_is_live() ) {
		return;
	}
	$types = $q->get( 'post_type' );
	if ( empty( $types ) || 'any' === $types ) {
		$types = array_values( array_diff( get_post_types( array( 'exclude_from_search' => false ) ), array( 'vfc_course', 'vfc_lesson' ) ) );
		$q->set( 'post_type', $types );
	}
} );

add_filter( 'template_include', function ( $template ) {
	if ( is_404() ) {
		return $template;
	}
	$name = '';
	if ( is_post_type_archive( 'vfc_course' ) ) {
		$name = 'hub.php';
	} elseif ( is_singular( 'vfc_course' ) ) {
		$name = 'course.php';
	} elseif ( is_singular( 'vfc_lesson' ) ) {
		$name = 'lesson.php';
	}
	if ( ! $name ) {
		return $template;
	}
	$theme = locate_template( 'varsity-free-courses/' . $name ); // Optional theme override.
	return $theme ? $theme : VFC_DIR . 'templates/' . $name;
}, 99 );

/** Hub lists courses in "Order" (page attributes) order. */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_post_type_archive( 'vfc_course' ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		$q->set( 'posts_per_page', 50 );
	}
} );

add_action( 'wp_enqueue_scripts', function () {
	if ( ! vfc_is_course_page() ) {
		return;
	}
	wp_enqueue_style( 'vfc', VFC_URL . 'assets/vfc.css', array(), VFC_VERSION );
	wp_enqueue_script( 'vfc', VFC_URL . 'assets/vfc.js', array(), VFC_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	$course = null;
	$lesson = null;
	if ( is_singular( 'vfc_lesson' ) ) {
		$lesson = get_queried_object();
		$course = vfc_lesson_course( $lesson->ID );
	} elseif ( is_singular( 'vfc_course' ) ) {
		$course = get_queried_object();
	}
	wp_localize_script( 'vfc', 'VFC', array(
		'endpoint'   => vfc_opt( 'lead_endpoint' ),
		'courseId'   => $course ? $course->ID : 0,
		'courseName' => $course ? $course->post_title : '',
		'lessonId'   => $lesson ? $lesson->ID : 0,
		'lessonName' => $lesson ? $lesson->post_title : '',
		'preview'    => vfc_is_live() ? 0 : 1,
	) );
} );

/**
 * Runs in <head> before paint so returning learners never see the gate flash.
 * Unlock is stored in localStorage + a cookie (no login).
 */
add_action( 'wp_head', function () {
	if ( ! vfc_is_course_page() ) {
		return;
	}
	echo "<script>(function(){try{var u=localStorage.getItem('vfc_lead')||document.cookie.indexOf('vfc_unlocked=1')>-1;if(u)document.documentElement.classList.add('vfc-unlocked');}catch(e){}})();</script>\n";

	if ( is_singular( 'vfc_lesson' ) && vfc_opt( 'gate_enabled' ) ) {
		$n = (int) vfc_opt( 'gate_after' );
		// Everything after the first N blocks of the lesson body stays in the HTML (indexable) but is hidden until unlocked.
		echo '<style>html:not(.vfc-unlocked) .vfc-gated > :nth-child(n+' . ( $n + 1 ) . '){display:none}'
			. ( 0 === $n ? '' : 'html:not(.vfc-unlocked) .vfc-gated > :nth-child(' . $n . '){-webkit-mask-image:linear-gradient(#000 30%,transparent);mask-image:linear-gradient(#000 30%,transparent)}' )
			. "</style>\n";
	}
}, 1 );

/** The one-time lead form. */
function vfc_gate_form( $course ) {
	$roles = vfc_lines( vfc_opt( 'roles' ) );
	ob_start();
	?>
	<section class="vfc-gate" id="vfc-gate" aria-labelledby="vfc-gate-title">
		<span class="vfc-tag">Free · 30 seconds</span>
		<h2 id="vfc-gate-title">Continue reading this lesson</h2>
		<p>Tell us a little about yourself to unlock every lesson of <?php echo esc_html( $course ? $course->post_title : 'this course' ); ?>.</p>
		<ul class="vfc-ticks">
			<li>Full access to every lesson, video and quick check</li>
			<li>Free certificate after the final assessment</li>
			<li>One form: you won't be asked again on this device</li>
		</ul>
		<form class="vfc-form" novalidate>
			<div class="vfc-row">
				<label>First name<input name="first_name" autocomplete="given-name" required></label>
				<label>Last name<input name="last_name" autocomplete="family-name"></label>
			</div>
			<label>Email<input name="email" type="email" autocomplete="email" required></label>
			<label>WhatsApp number
				<span class="vfc-phone"><span>+91</span><input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" required></span>
			</label>
			<label>I am a…
				<select name="role" required>
					<option value="">Select one</option>
					<?php foreach ( $roles as $r ) : ?>
						<option><?php echo esc_html( $r ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="vfc-hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
			<label class="vfc-check"><input type="checkbox" name="consent" value="yes" required> <span><?php echo esc_html( vfc_opt( 'consent_text' ) ); ?></span></label>
			<p class="vfc-note">Use your full name as you want it on your certificate.</p>
			<button type="submit" class="vfc-btn">Unlock all lessons →</button>
			<p class="vfc-error" role="alert" hidden></p>
		</form>
	</section>
	<?php
	return ob_get_clean();
}

/** Small reusable bits for templates. */
function vfc_breadcrumbs( $items ) {
	echo '<nav class="vfc-crumbs" aria-label="Breadcrumb">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $it ) {
		if ( $i === $last || empty( $it[1] ) ) {
			echo '<span>' . esc_html( $it[0] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a><span aria-hidden="true"> › </span>';
		}
	}
	echo '</nav>';
}

function vfc_hub_url() {
	return get_post_type_archive_link( 'vfc_course' );
}

function vfc_preview_banner() {
	if ( ! vfc_is_live() ) {
		echo '<div class="vfc-preview">Preview mode: only logged-in editors can see this page. It is not indexed.</div>';
	}
}
