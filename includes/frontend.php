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

add_filter( 'body_class', function ( $c ) {
	if ( vfc_is_cert_page() ) {
		$c[] = 'vfc-cert-page'; // PressPrimer's certificate and verify pages, in our design (screens.php)
		if ( vfc_is_verify_page() && ! empty( $_GET['ppcert_id'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$c[] = 'vfc-verify-result'; // a link to one certificate: hide the lookup form
		}
	}
	if ( vfc_is_course_page() ) {
		$c[] = 'vfc-page';
		if ( vfc_opt( 'wide_lessons' ) ) {
			$c[] = 'vfc-wide'; // 0.8.1 wide lesson layout (Settings → Lesson layout)
		}
	}
	return $c;
} );

/**
 * Public URL of a plugin asset, under a file name that changes with its content.
 *
 * The live site has two caches that ignore `?ver=`: CloudFront (query strings
 * are not part of its cache key) and LiteSpeed's own Brotli copy of static
 * files, which kept serving the 0.5.1 CSS after the 0.6.x update. A new file
 * name is a new object to both. So assets/vfc.css is copied once to
 * uploads/vfc-assets/vfc.<content hash>.css and served from there; copies
 * older than 30 days are removed. If uploads isn't writable, fall back to the plugin file with
 * the hash as `?ver=`.
 */
function vfc_asset_url( $file ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$src = VFC_DIR . 'assets/' . $file;
	if ( ! is_readable( $src ) ) {
		return $cache[ $file ] = VFC_URL . 'assets/' . $file;
	}
	$hash     = substr( md5_file( $src ), 0, 10 );
	$fallback = VFC_URL . 'assets/' . $file . '?ver=' . $hash;
	$up       = wp_upload_dir( null, false );
	if ( ! empty( $up['error'] ) ) {
		return $cache[ $file ] = $fallback;
	}
	$dir  = trailingslashit( $up['basedir'] ) . 'vfc-assets';
	$name = preg_replace( '/\.(\w+)$/', '.' . $hash . '.$1', basename( $file ) ); // images live in a subfolder
	$dst  = $dir . '/' . $name;
	if ( ! file_exists( $dst ) ) {
		if ( ! wp_mkdir_p( $dir ) || ! @copy( $src, $dst . '.tmp' ) || ! @rename( $dst . '.tmp', $dst ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors
			return $cache[ $file ] = $fallback;
		}
		$base = pathinfo( basename( $file ), PATHINFO_FILENAME );
		$ext  = pathinfo( $file, PATHINFO_EXTENSION );
		// Cached pages (NitroPack) still point at older copies for a while.
		foreach ( (array) glob( $dir . '/' . $base . '.*.' . $ext ) as $old ) {
			if ( $old !== $dst && filemtime( $old ) < time() - 30 * DAY_IN_SECONDS ) {
				wp_delete_file( $old );
			}
		}
	}
	return $cache[ $file ] = set_url_scheme( trailingslashit( $up['baseurl'] ) . 'vfc-assets/' . $name );
}

add_action( 'wp_enqueue_scripts', function () {
	if ( ! vfc_is_course_page() && ! vfc_is_cert_page() ) {
		return;
	}
	// Varsity's own typefaces (same as interviewbit.com/varsity): Space Grotesk headings, DM Sans text.
	wp_enqueue_style( 'vfc-fonts', 'https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Source+Sans+3:wght@400;700&family=Space+Grotesk:wght@400;500;600&display=swap', array(), null );
	wp_enqueue_style( 'vfc', vfc_asset_url( 'vfc.css' ), array( 'vfc-fonts' ), null );
	wp_enqueue_script( 'vfc', vfc_asset_url( 'vfc.js' ), array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	$course = null;
	$lesson = null;
	if ( is_singular( 'vfc_lesson' ) ) {
		$lesson = get_queried_object();
		$course = vfc_lesson_course( $lesson->ID );
	} elseif ( is_singular( 'vfc_course' ) ) {
		$course = get_queried_object();
	}
	wp_localize_script( 'vfc', 'VFC', array(
		'endpoint'   => 'ajax', // leads are checked and sent by admin-ajax (leads.php); the Sheet URL stays private
		'courseId'   => $course ? $course->ID : 0,
		'courseName' => $course ? $course->post_title : '',
		'lessonId'   => $lesson ? $lesson->ID : 0,
		'lessonName' => $lesson ? $lesson->post_title : '',
		// For analytics (dataLayer vfc_* events): hub, course, lesson or final.
		'pageType'   => $lesson ? ( vfc_meta( $lesson->ID, 'is_final' ) ? 'final' : 'lesson' ) : ( $course ? 'course' : 'hub' ),
		'module'     => $lesson ? (string) vfc_meta( $lesson->ID, 'module_no' ) : '',
		'order'      => $lesson ? (string) vfc_meta( $lesson->ID, 'order' ) : '',
		'preview'    => vfc_is_live() ? 0 : 1,
		'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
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
			. '.vfc-revealing > :nth-child(n+' . ( $n + 1 ) . '){animation:vfc-reveal .6s cubic-bezier(.2,.7,.2,1) both}'
			. "</style>\n";
	}
}, 1 );

/** The one-time lead form. */
function vfc_gate_form( $course ) {
	$roles = vfc_lines( vfc_opt( 'roles' ) );
	ob_start();
	?>
	<section class="vfc-gate" id="vfc-gate" aria-labelledby="vfc-gate-title">
		<div class="vfc-gate-copy">
			<p class="vfc-tag">Free, takes 30 seconds</p>
			<h2 id="vfc-gate-title">Keep reading this lesson</h2>
			<p>Tell us a little about yourself to unlock every lesson of <?php echo esc_html( $course ? $course->post_title : 'this course' ); ?>. You'll only be asked once on this device.</p>
			<form class="vfc-form" novalidate>
				<div class="vfc-row">
					<label class="vfc-field"><span>First name</span><input name="first_name" autocomplete="given-name" required data-vfc-bind="first"></label>
					<label class="vfc-field"><span>Last name</span><input name="last_name" autocomplete="family-name" data-vfc-bind="last"></label>
				</div>
				<label class="vfc-field"><span>Email</span><input name="email" type="email" autocomplete="email" required></label>
				<label class="vfc-field"><span>WhatsApp number</span>
					<span class="vfc-phone"><span>+91</span><input name="phone" type="tel" inputmode="numeric" autocomplete="tel-national" pattern="[6-9][0-9]{9}" maxlength="10" required></span>
				</label>
				<label class="vfc-field"><span>I am a</span>
					<select name="role" required>
						<option value="">Select one</option>
						<?php foreach ( $roles as $r ) : ?>
							<option><?php echo esc_html( $r ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<?php if ( vfc_opt( 'turnstile_site' ) && vfc_opt( 'turnstile_secret' ) ) : ?><div class="cf-turnstile vfc-captcha" data-sitekey="<?php echo esc_attr( vfc_opt( 'turnstile_site' ) ); ?>" data-size="flexible" data-theme="light" data-appearance="interaction-only"></div><?php endif; ?>
				<label class="vfc-hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
				<label class="vfc-check"><input type="checkbox" name="consent" value="yes" required> <span><?php echo esc_html( vfc_opt( 'consent_text' ) ); ?></span></label>
				<button type="submit" class="vfc-btn vfc-btn-block"><span class="vfc-btn-label">Unlock all lessons</span></button>
				<p class="vfc-error" role="alert" hidden></p>
			</form>
		</div>
		<div class="vfc-gate-cert">
			<?php echo vfc_certificate_html( 'Your name', $course ? vfc_cert_title( $course ) : 'this course', 'vfc-cert-live' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
			<p class="vfc-note">Type your name as you want it to appear on your certificate.</p>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * The certificate preview (the page's signature element).
 * [data-vfc-name] is filled with the learner's name by JS when known.
 */
function vfc_certificate_html( $name, $course_title, $class = '' ) {
	// Mirrors the PDF certificate (vfc_cert_layout() in certificate-design.php): same background, positions in % of the A4 page.
	ob_start();
	?>
	<figure class="vfc-cert <?php echo esc_attr( $class ); ?>" aria-label="Sample certificate: Varsity by InterviewBit Certificate of Excellence">
		<div class="vfc-cert-paper" style="background-image:url(<?php echo esc_url( vfc_asset_url( 'img/cert-bg-web.jpg' ) ); ?>)">
			<p class="vfc-cert-name" data-vfc-name data-placeholder="<?php echo esc_attr( $name ); ?>"><?php echo esc_html( $name ); ?></p>
			<?php list( $vfc_main, $vfc_sub ) = vfc_cert_title_parts( $course_title ); ?>
			<p class="vfc-cert-course<?php echo 'Your course name' === $course_title ? ' is-placeholder' : ''; ?><?php echo '' !== $vfc_sub ? ' is-split' : ''; ?>"><?php echo esc_html( $vfc_main ); ?><?php if ( '' !== $vfc_sub ) : ?><span class="vfc-cert-course-sub"><?php echo esc_html( $vfc_sub ); ?></span><?php endif; ?></p>
			<p class="vfc-cert-date<?php echo '' !== $vfc_sub ? ' is-split' : ''; ?>">Issued on <?php echo esc_html( wp_date( 'F j, Y' ) ); ?></p>
			<img class="vfc-cert-qr" src="<?php echo esc_url( vfc_asset_url( 'img/cert-qr.svg' ) ); ?>" width="25" height="25" alt="" loading="lazy" decoding="async">
			<p class="vfc-cert-id">ID VRS-XXXX-XXXX</p>
			<p class="vfc-cert-issuer">Varsity by InterviewBit</p>
			<p class="vfc-cert-issued-by">Issued by</p>
		</div>
	</figure>
	<?php
	return ob_get_clean();
}

/** Slow-drifting contour lines behind the warm bands (decorative). */
function vfc_contours() {
	$paths = '';
	for ( $i = 0; $i < 9; $i++ ) {
		$r = 120 + $i * 70;
		$paths .= '<circle cx="1180" cy="520" r="' . $r . '"/>';
	}
	return '<svg class="vfc-contours" viewBox="0 0 1440 640" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false"><g fill="none" stroke="currentColor" stroke-width="1">' . $paths . '</g></svg>';
}

/** Small reusable bits for templates. */
function vfc_breadcrumbs( $items, $sep = ' › ' ) {
	echo '<nav class="vfc-crumbs" aria-label="Breadcrumb">';
	$last = count( $items ) - 1;
	foreach ( $items as $i => $it ) {
		if ( $i === $last || empty( $it[1] ) ) {
			echo '<span>' . esc_html( $it[0] ) . '</span>';
		} else {
			echo '<a href="' . esc_url( $it[1] ) . '">' . esc_html( $it[0] ) . '</a><span aria-hidden="true">' . esc_html( $sep ) . '</span>';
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

/**
 * Course and lesson FAQs open on click, like the free courses page FAQ: under an H2 that names FAQs,
 * each H3 question and the blocks after it (until the next H3 or H2) become a closed <details>.
 */
add_filter( 'the_content', 'vfc_faq_dropdowns', 20 );
function vfc_faq_dropdowns( $html ) {
	if ( ! is_singular( array( 'vfc_course', 'vfc_lesson' ) ) || false === stripos( $html, '<h3' ) ) {
		return $html;
	}
	if ( ! preg_match( '#<h2\b[^>]*>[^<]*\b(?:FAQs?|frequently asked)\b[^<]*</h2>#i', $html, $m, PREG_OFFSET_CAPTURE ) ) {
		return $html;
	}
	$start = $m[0][1] + strlen( $m[0][0] );
	$end   = stripos( $html, '<h2', $start );
	$end   = false === $end ? strlen( $html ) : $end;
	$items = preg_split( '#(?=<h3\b)#i', substr( $html, $start, $end - $start ) );
	$out   = array_shift( $items ); // anything before the first question
	$list  = '';
	foreach ( $items as $item ) {
		if ( ! preg_match( '#^(<h3\b[^>]*>.*?</h3>)(.*)$#is', $item, $q ) ) {
			$list .= $item;
			continue;
		}
		$list .= '<details class="vfc-hub-faq-item"><summary>' . $q[1] . '<span class="vfc-hub-faq-icon" aria-hidden="true"></span></summary><div class="vfc-faq-answer">' . trim( $q[2] ) . '</div></details>';
	}
	return substr( $html, 0, $start ) . $out . '<div class="vfc-hub-faq-list vfc-faq-list">' . $list . '</div>' . substr( $html, $end );
}
