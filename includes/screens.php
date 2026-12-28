<?php
/**
 * Final quiz and certificate screens in the Varsity design (Figma frames 08–14).
 *
 * PressPrimer Quiz and PressPrimer Certificate render these pages; this file
 * only adds our words, buttons and the real certificate picture through their
 * hooks. The look is the "Quiz and certificate screens" block in vfc.css.
 */

defined( 'ABSPATH' ) || exit;

/** Our course for a PressPrimer quiz object, or 0 when the quiz isn't one of ours. */
function vfc_screen_course( $quiz ) {
	return ( is_object( $quiz ) && ! empty( $quiz->id ) ) ? vfc_course_for_quiz( $quiz->id ) : 0;
}

/** Course whose certificate template is $template_id. */
function vfc_course_for_template( $template_id ) {
	if ( ! $template_id ) {
		return 0;
	}
	$ids = get_posts( array(
		'post_type'   => 'vfc_course',
		'post_status' => array( 'publish', 'private', 'draft' ),
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_vfc_cert_template_id', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => (string) absint( $template_id ), // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	return $ids ? (int) $ids[0] : 0;
}

/** PressPrimer's certificate page (/certificate/<id>/). */
function vfc_is_cert_view_page() {
	return '' !== (string) get_query_var( 'ppcert_credential' );
}

/** PressPrimer's "Verify a certificate" page. */
function vfc_is_verify_page() {
	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) || 'page' !== $post->post_type ) {
		return false;
	}
	// The verify block's name isn't documented, so match the shortcode, any ppcert / pressprimer-certificate block, or the page slug.
	return has_shortcode( $post->post_content, 'ppcert_verify' ) || (bool) preg_match( '#wp:(ppcert|pressprimer-certificate)/#', $post->post_content ) || 'verify-certificate' === $post->post_name;
}

function vfc_is_cert_page() {
	return vfc_is_cert_view_page() || vfc_is_verify_page();
}

/** The certificate row a credential ID names (null when unknown). */
function vfc_cert_row( $credential ) {
	if ( '' === (string) $credential || ! class_exists( 'PressPrimer_Certificate_Certificate' ) || ! class_exists( 'PressPrimer_Certificate_Credential_ID_Service' ) ) {
		return null;
	}
	$row = PressPrimer_Certificate_Certificate::get_by_credential_id( PressPrimer_Certificate_Credential_ID_Service::normalize( (string) $credential ) );
	return $row ? $row : null;
}

/** Link to the learner's certificate page, for the "Claim certificate" button after a pass. */
function vfc_cert_view_url_for( $course_id, $attempt ) {
	if ( ! function_exists( 'ppcert_certificate_view_url' ) || ! class_exists( 'PressPrimer_Certificate_Certificate' ) ) {
		return '';
	}
	$uid   = ! empty( $attempt->user_id ) ? absint( $attempt->user_id ) : 0;
	$email = $uid ? '' : ( ! empty( $attempt->guest_email ) ? (string) $attempt->guest_email : vfc_learner_from_cookies()['email'] );
	if ( ! $uid && ! is_email( $email ) ) {
		return '';
	}
	$id  = (int) get_post_meta( $course_id, '_vfc_cert_' . md5( strtolower( $uid ? 'u' . $uid : $email ) ), true );
	$row = $id ? PressPrimer_Certificate_Certificate::get( $id ) : null;
	return ( $row && ! empty( $row->credential_id ) ) ? ppcert_certificate_view_url( $row->credential_id ) : '';
}

/** "Ready for the next step?" box with the course's programme, or ''. */
function vfc_screen_programme_box( $course_id, $title = 'Ready for the next step?' ) {
	$url = $course_id ? vfc_meta( $course_id, 'programme_url' ) : '';
	if ( ! $url ) {
		return '';
	}
	$name = vfc_meta( $course_id, 'programme_title' );
	$hook = vfc_meta( $course_id, 'programme_hook' ); // written for lesson pages, so only a fallback
	$text = $name ? 'The ' . $name . ' programme builds on this course, with live classes and projects.' : ( $hook ? $hook : 'Keep going with a full programme, taught live.' );
	return '<div class="vfc-next">'
		. '<p class="vfc-next-title">' . esc_html( $title ) . '</p>'
		. '<p class="vfc-next-text">' . esc_html( $text ) . '</p>'
		. '<a class="vfc-next-link" href="' . esc_url( $url ) . '" data-vfc-cta="result_programme">Know more →</a>'
		. '</div>';
}

/* ---------- Button and heading words (PressPrimer's own strings) ---------- */

add_filter( 'gettext_pressprimer-quiz', function ( $t, $text ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $t;
	}
	static $map = array(
		'Start Quiz'     => 'Start quiz',
		'Retake Quiz'    => 'Retry quiz',
		'Review Answers' => 'Review answers',
		'Submit Quiz'    => 'Submit quiz',
	);
	return isset( $map[ $text ] ) ? $map[ $text ] : $t;
}, 10, 2 );

add_filter( 'gettext_pressprimer-certificate', function ( $t, $text ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $t;
	}
	static $map = array(
		'Valid certificate'       => 'Certificate verified',
		'Verify this certificate' => 'Verify page',
		'Recipient'               => 'Issued to',
		'Certificate'             => 'Course',
		'Credential ID'           => 'Certificate ID',
		'Issued'                  => 'Issued on',
	);
	return isset( $map[ $text ] ) ? $map[ $text ] : $t;
}, 10, 2 );

/* ---------- 08 Quiz intro ---------- */

add_action( 'pressprimer_quiz_before_quiz_meta', function ( $quiz ) {
	if ( vfc_screen_course( $quiz ) ) {
		echo '<p class="vfc-qz-lead">Questions from every lesson of the course. Pass it to get your free Varsity certificate.</p>';
	}
} );

add_action( 'pressprimer_quiz_after_quiz_meta', function ( $quiz ) {
	if ( ! vfc_screen_course( $quiz ) ) {
		return;
	}
	echo '<div class="vfc-qz-rules"><p class="vfc-qz-rules-title">Before you start</p><ul>'
		. '<li>The timer starts when you click Start quiz, so set aside the time shown above.</li>'
		. '<li>Questions are picked at random from a larger bank, so a retry shows new ones.</li>'
		. '<li>Reach the passing score to get your certificate. It is emailed to you with a link anyone can use to verify it.</li>'
		. '</ul></div>';
} );

/* ---------- 10 / 11 Quiz result ---------- */

add_filter( 'pressprimer_quiz_results_sections', function ( $sections, $attempt, $quiz ) {
	if ( ! vfc_screen_course( $quiz ) || ! is_array( $sections ) ) {
		return $sections;
	}
	return array_values( array_diff( $sections, array( 'header', 'category_breakdown', 'confidence' ) ) );
}, 10, 3 );

add_filter( 'pressprimer_quiz_results_score_html', function ( $html, $attempt, $quiz, $results ) {
	if ( ! vfc_screen_course( $quiz ) ) {
		return $html;
	}
	return '<span class="vfc-ring-num">' . (int) $results['correct_count'] . '/' . (int) $results['total_count'] . '</span>'
		. '<span class="vfc-ring-pct">' . esc_html( (string) round( (float) $attempt->score_percent ) ) . '% score</span>';
}, 10, 4 );

add_action( 'pressprimer_quiz_results_after_score', function ( $attempt, $quiz ) {
	$course_id = vfc_screen_course( $quiz );
	if ( ! $course_id ) {
		return;
	}
	$pass = esc_html( (string) round( (float) $quiz->pass_percent ) ) . '%';
	if ( empty( $attempt->passed ) ) {
		echo '<h2 class="vfc-res-title">Almost there</h2>'
			. '<p class="vfc-res-sub">You need ' . $pass . ' to pass. Go over the lessons again, then retry.</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
		return;
	}
	echo '<h2 class="vfc-res-title">You passed</h2>'
		. '<p class="vfc-res-sub">Pass mark is ' . $pass . '. Your free certificate is ready.</p>'; // phpcs:ignore WordPress.Security.EscapeOutput
	if ( vfc_meta( $course_id, 'cert_template_id' ) ) {
		$email = ! empty( $attempt->guest_email ) ? $attempt->guest_email : vfc_learner_from_cookies()['email'];
		echo '<p class="vfc-cert-sent">We have also emailed it'
			. ( $email ? ' to ' . esc_html( $email ) : '' )
			. ', with a verification link you can add to LinkedIn.</p>';
	}
}, 10, 2 );

add_action( 'pressprimer_quiz_results_actions_start', function ( $attempt, $quiz ) {
	$course_id = vfc_screen_course( $quiz );
	if ( ! $course_id ) {
		return;
	}
	echo '<span class="vfc-res-ours" hidden></span>'; // lets the CSS drop "Email Results" (the certificate email covers it)
	if ( empty( $attempt->passed ) ) {
		return;
	}
	echo '<span class="vfc-res-passed" hidden></span>'; // and "Retry quiz" after a pass
	$url = vfc_cert_view_url_for( $course_id, $attempt );
	if ( $url ) {
		echo '<a class="ppq-button ppq-button-primary vfc-claim-cert" href="' . esc_url( $url ) . '" data-vfc-cta="claim_certificate">Claim certificate</a>';
	}
}, 10, 2 );

add_action( 'pressprimer_quiz_results_actions_end', function ( $attempt, $quiz ) {
	$course_id = vfc_screen_course( $quiz );
	if ( $course_id && empty( $attempt->passed ) ) {
		echo '<a class="ppq-button vfc-review-lessons" href="' . esc_url( get_permalink( $course_id ) . '#vfc-outline' ) . '">Review lessons</a>';
	}
}, 10, 2 );

add_action( 'pressprimer_quiz_after_results', function ( $attempt, $quiz ) {
	$course_id = vfc_screen_course( $quiz );
	if ( $course_id && ! empty( $attempt->passed ) ) {
		echo vfc_screen_programme_box( $course_id ); // phpcs:ignore WordPress.Security.EscapeOutput
	} elseif ( $course_id ) {
		echo '<p class="vfc-res-foot">Questions change on each attempt, so a retry shows new ones.</p>';
	}
}, 10, 2 );

/* ---------- 13 Certificate page (/certificate/<id>/) ---------- */

add_filter( 'ppcert_view_page_actions', function ( $actions, $certificate, $status ) {
	if ( ! is_array( $actions ) || 'revoked' === $status || empty( $certificate->credential_id ) || ! function_exists( 'ppcert_verification_url' ) ) {
		return $actions;
	}
	$verify = ppcert_verification_url( $certificate->credential_id );
	$title  = class_exists( 'PressPrimer_Certificate_Certificate' ) ? PressPrimer_Certificate_Certificate::display_title( $certificate ) : '';
	$issued = ! empty( $certificate->issued_at ) ? strtotime( (string) $certificate->issued_at . ' UTC' ) : time();
	$out    = array();
	if ( isset( $actions['download'] ) ) {
		$out['download'] = $actions['download'];
	}
	$out['linkedin'] = array(
		'label'   => 'Add to LinkedIn',
		'url'     => add_query_arg( array(
			'startTask'        => 'CERTIFICATION_NAME',
			'name'             => rawurlencode( $title ),
			'organizationName' => rawurlencode( vfc_cert_issuer_name() ),
			'issueYear'        => gmdate( 'Y', $issued ),
			'issueMonth'       => gmdate( 'n', $issued ),
			'certUrl'          => rawurlencode( $verify ),
			'certId'           => rawurlencode( (string) $certificate->credential_id ),
		), 'https://www.linkedin.com/profile/add' ),
		'class'   => 'vfc-cert-act vfc-cert-linkedin',
		'new_tab' => true,
	);
	$out['copy']     = array(
		'label' => 'Copy verify link',
		'url'   => $verify,
		'class' => 'vfc-cert-act vfc-copy-link',
	);
	$out['x']        = array(
		'label'   => 'Share on X',
		'url'     => add_query_arg( array(
			'text' => rawurlencode( 'I earned a free Varsity certificate in ' . $title . '.' ),
			'url'  => rawurlencode( $verify ),
		), 'https://twitter.com/intent/tweet' ),
		'class'   => 'vfc-cert-act vfc-cert-x',
		'new_tab' => true,
	);
	foreach ( $actions as $key => $action ) {
		if ( ! isset( $out[ $key ] ) && 'verify' !== $key ) {
			$out[ $key ] = $action; // anything another add-on put there
		}
	}
	return $out;
}, 20, 3 );

/** Heading above the certificate, and the programme box beside it. */
add_filter( 'the_content', function ( $content ) {
	if ( ! vfc_is_cert_view_page() || ! in_the_loop() || false === strpos( $content, 'ppcert-view' ) ) {
		return $content;
	}
	$row = vfc_cert_row( get_query_var( 'ppcert_credential' ) );
	if ( ! $row ) {
		return $content;
	}
	$name   = PressPrimer_Certificate_Certificate::recipient_name( $row );
	$title  = PressPrimer_Certificate_Certificate::display_title( $row );
	$first  = trim( strtok( (string) $name, ' ' ) );
	$course = vfc_course_for_template( isset( $row->template_id ) ? (int) $row->template_id : 0 );
	$head   = '<div class="vfc-cp-head"><h2>' . esc_html( $first ? 'Congratulations, ' . $first . '!' : 'Your certificate' ) . '</h2>'
		. ( $title ? '<p>' . esc_html( ( $first ? 'You earned' : 'Earned:' ) . ' the Varsity free certificate in ' . $title . '.' ) . '</p>' : '' ) . '</div>';
	$side   = '<div class="vfc-cp-id"><span>Certificate ID</span><strong>' . esc_html( PressPrimer_Certificate_Certificate::display_credential_id( $row ) ) . '</strong></div>';
	$next   = vfc_screen_programme_box( $course, 'Turn this into a career move' );
	$pos    = strrpos( $content, '</div>' );
	if ( false !== $pos ) {
		$content = substr( $content, 0, $pos ) . $next . substr( $content, $pos );
	}
	return '<div class="vfc-certpage">' . $head . $content . '</div>';
}, 30 );

/* ---------- 14 Public certificate verify ---------- */

add_filter( 'ppcert_verification_display', function ( $display, $certificate, $result ) {
	if ( is_array( $display ) && is_array( $result ) && isset( $result['status'] ) && 'valid' === $result['status'] && empty( $display['intro'] ) ) {
		$display['intro'] = 'This certificate was issued by ' . vfc_cert_issuer_name() . '.';
	}
	return $display;
}, 10, 3 );

/** Under a verified result: the certificate itself, and the next steps. */
add_filter( 'the_content', function ( $content ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public read-only lookup, like PressPrimer's own.
	$id = isset( $_GET['ppcert_id'] ) ? sanitize_text_field( wp_unslash( $_GET['ppcert_id'] ) ) : '';
	if ( '' === $id || ! in_the_loop() || ! vfc_is_verify_page() || false === strpos( $content, 'ppcert-verify__status--valid' ) ) {
		return $content;
	}
	$row = vfc_cert_row( $id );
	if ( ! $row || ! class_exists( 'PressPrimer_Certificate_Preview_Service' ) ) {
		return $content;
	}
	$img    = PressPrimer_Certificate_Preview_Service::get_or_create( $row );
	$img    = is_string( $img ) ? vfc_cert_preview_inline( $img ) : $img;
	$course = vfc_course_for_template( isset( $row->template_id ) ? (int) $row->template_id : 0 );
	$out    = '<div class="vfc-vf-more">';
	if ( ! is_wp_error( $img ) && $img ) {
		$out .= '<figure class="vfc-vf-cert"><img src="' . esc_url( $img, array( 'http', 'https', 'data' ) ) . '" alt="' . esc_attr( 'Certificate issued to ' . PressPrimer_Certificate_Certificate::recipient_name( $row ) ) . '"></figure>';
	}
	$out .= '<p class="vfc-vf-btns">';
	if ( $course && 'publish' === get_post_status( $course ) ) {
		$out .= '<a class="vfc-vf-btn is-accent" href="' . esc_url( get_permalink( $course ) ) . '">View course</a>';
	}
	$out .= '<a class="vfc-vf-btn" href="' . esc_url( get_permalink() ) . '">Verify another</a></p></div>';
	return $content . $out;
}, 30 );

/**
 * PressPrimer's certificate picture keeps one static URL, so CloudFront kept the old picture
 * (with the signature) after the design changed. On the verify and certificate pages the picture
 * is put into the page itself instead (0.24.2), so it is always the current render.
 */
function vfc_cert_preview_inline( $url ) {
	$up = wp_upload_dir();
	$base = trailingslashit( $up['baseurl'] ) . 'ppcert/previews/';
	$u    = strtok( (string) $url, '?' );
	if ( 0 !== strpos( $u, $base ) && 0 !== strpos( set_url_scheme( $u, 'https' ), set_url_scheme( $base, 'https' ) ) ) {
		return $url;
	}
	$path = trailingslashit( $up['basedir'] ) . 'ppcert/previews/' . basename( $u );
	if ( ! preg_match( '/^[0-9A-Za-z-]+\.png$/', basename( $u ) ) || ! is_readable( $path ) || filesize( $path ) > 3000000 ) {
		return $url;
	}
	return 'data:image/png;base64,' . base64_encode( (string) file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
}

/* Certificate page: PressPrimer prints the picture itself, so swap its URL in the page output. */
add_action( 'template_redirect', function () {
	if ( ! function_exists( 'vfc_is_cert_page' ) || ! vfc_is_cert_page() ) {
		return;
	}
	ob_start( function ( $html ) {
		return preg_replace_callback( '#(<figure class="ppcert-view__preview"><img[^>]*?\ssrc=")([^"]+)(")#', function ( $m ) {
			return $m[1] . vfc_cert_preview_inline( html_entity_decode( $m[2] ) ) . $m[3];
		}, $html );
	} );
}, 1 );

/* ---------- Varsity footer (copied from interviewbit.com/varsity), last thing on every plugin page ---------- */

function vfc_site_footer_cols() {
	$v = 'https://www.interviewbit.com/varsity/';
	return array(
		'IIT Delhi'           => array(
			'Advanced Certification in AI: From ML to Agentic AI' => $v . 'iit-delhi/ml-to-agentic-ai',
			'Advanced Certification in AI Product Management and Leadership' => $v . 'iit-delhi/ai-product-management',
			'Advanced Certificate in Generative & Agentic AI with a Specialization in FDE (Batch-04)' => $v . 'iit-delhi/generative-ai',
			'Advanced Certificate in AI Forward Deployed Engineering (Batch-02)' => $v . 'iit-delhi/ai-engineering',
			'Certification in Applied Quantum Computing and AI' => $v . 'iit-delhi/quantum-computing',
		),
		'IIM Tiruchirappalli' => array(
			'Certificate Programme in AI-Powered Operations & Process Transformation' => $v . 'iim-trichy/ai-operations',
			'Certificate Programme in AI-Powered Marketing & Growth Strategy' => $v . 'iim-trichy/ai-marketing',
		),
		'IIT Kharagpur'       => array(
			'Advanced Certification in Forward Deployed Engineering: Building Agentic AI Systems' => $v . 'iit-kharagpur/forward-deployed-engineering',
		),
		'IIIT Hyderabad'      => array(
			'Online MSc in Data Science with AI Specialisation' => $v . 'iiit-hyderabad/online-msc-data-science',
		),
		'Read More'           => array(
			'Varsity Blogs' => $v . 'blog/',
		),
	);
}

/**
 * UTMs on every footer link, in the same scheme as the programme links (source varsity_blog, medium free_course),
 * with campaign footer; content = the course slug, or free-courses on the hub, certificate on certificate pages.
 */
function vfc_site_footer_utm() {
	$content = 'free-courses';
	if ( vfc_is_cert_page() ) {
		$content = 'certificate';
	} elseif ( is_singular( 'vfc_course' ) ) {
		$content = get_queried_object()->post_name;
	} elseif ( is_singular( 'vfc_lesson' ) ) {
		$course  = vfc_lesson_course( get_queried_object_id() );
		$content = $course ? $course->post_name : 'free-courses';
	}
	return array(
		'utm_source'   => 'varsity_blog',
		'utm_medium'   => 'free_course',
		'utm_campaign' => 'footer',
		'utm_content'  => $content,
	);
}

add_action( 'wp_footer', function () {
	if ( ! vfc_is_course_page() && ! vfc_is_cert_page() ) {
		return;
	}
	$cols = '';
	$utm  = vfc_site_footer_utm();
	foreach ( vfc_site_footer_cols() as $head => $links ) {
		$cols .= '<div class="vfc-sf-col"><p class="vfc-sf-head">' . esc_html( $head ) . '</p><ul>';
		foreach ( $links as $label => $url ) {
			$cols .= '<li><a href="' . esc_url( add_query_arg( $utm, $url ) ) . '" data-vfc-cta="site_footer">' . esc_html( $label ) . '</a></li>';
		}
		$cols .= '</ul></div>';
	}
	echo '<footer class="vfc-sf" aria-label="Varsity programmes"><div class="vfc-sf-in">'
		. '<div class="vfc-sf-brand"><a href="' . esc_url( add_query_arg( $utm, 'https://www.interviewbit.com/varsity/' ) ) . '"><img src="' . esc_url( VFC_URL . 'assets/img/varsity-logo.png' ) . '" alt="Varsity by InterviewBit" width="180" height="48" loading="lazy"></a>'
		. '<p>AI Programmes offered by India\'s premier institutes.</p>'
		. '<p class="vfc-sf-copy">&copy; ' . esc_html( gmdate( 'Y' ) ) . ' InterviewBit Varsity &mdash; All rights reserved.</p></div>'
		. '<div class="vfc-sf-cols">' . $cols . '</div>'
		. '</div></footer>'
		// Above the theme's own footer; if that footer is only a copyright line, hide it (ours carries the copyright).
		. '<script>(function(){var s=document.querySelector(".vfc-sf"),f=document.querySelector("#footer, .ct-footer, #colophon, .site-footer");if(s&&f&&f!==s&&!f.contains(s)){var t=(f.innerText||"").trim();if(t.length<160&&/\u00a9|copyright|rights reserved/i.test(t)){var b=f.querySelector(".ct-back-to-top");if(b)document.body.appendChild(b);f.style.display="none";}else f.parentNode.insertBefore(s,f);}})();</script>';
}, 5 );
