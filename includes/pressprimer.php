<?php
/**
 * PressPrimer Quiz + PressPrimer Certificate bridge.
 *
 * PressPrimer Certificate only awards quiz passes to logged-in users. Our
 * learners never log in, so when anyone passes a course's final quiz we
 * issue the certificate ourselves: to the account if logged in, otherwise
 * as a "one-off" certificate to the learner's name and email (core API,
 * ppcert_issue_certificate(), PressPrimer Certificate 2.1+). PressPrimer
 * then generates the PDF, the verification page and the email.
 */

defined( 'ABSPATH' ) || exit;

function vfc_pp_quiz_ready() {
	return class_exists( 'PressPrimer_Quiz_Quiz' ) && class_exists( 'PressPrimer_Quiz_Question' ) && method_exists( 'PressPrimer_Quiz_Question', 'create_with_content' );
}

function vfc_pp_cert_ready() {
	return function_exists( 'ppcert_issue_certificate' );
}

/** Course whose "PressPrimer quiz ID" matches. */
function vfc_course_for_quiz( $quiz_id ) {
	$ids = get_posts( array(
		'post_type'   => 'vfc_course',
		'post_status' => array( 'publish', 'private', 'draft' ),
		'numberposts' => 1,
		'fields'      => 'ids',
		'meta_key'    => '_vfc_ppq_quiz_id', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'  => (string) absint( $quiz_id ), // phpcs:ignore WordPress.DB.SlowDBQuery
	) );
	return $ids ? (int) $ids[0] : 0;
}

/** Name and email the learner gave in our lead form (sent as cookies by the final-assessment page). */
function vfc_learner_from_cookies() {
	$name  = isset( $_COOKIE['vfc_cert_name'] ) ? sanitize_text_field( rawurldecode( wp_unslash( $_COOKIE['vfc_cert_name'] ) ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$email = isset( $_COOKIE['vfc_cert_email'] ) ? sanitize_email( rawurldecode( wp_unslash( $_COOKIE['vfc_cert_email'] ) ) ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	return array( 'name' => mb_substr( $name, 0, 120 ), 'email' => $email );
}

add_action( 'pressprimer_quiz_quiz_passed', 'vfc_issue_certificate_on_pass', 20, 2 );

function vfc_issue_certificate_on_pass( $attempt, $quiz ) {
	if ( ! vfc_pp_cert_ready() || empty( $quiz->id ) ) {
		return;
	}
	$course_id = vfc_course_for_quiz( $quiz->id );
	$template  = $course_id ? absint( vfc_meta( $course_id, 'cert_template_id' ) ) : 0;
	if ( ! $template ) {
		return;
	}

	$user_id = ! empty( $attempt->user_id ) ? absint( $attempt->user_id ) : 0;
	$who     = vfc_learner_from_cookies();
	$email   = $user_id ? '' : ( ! empty( $attempt->guest_email ) ? sanitize_email( $attempt->guest_email ) : $who['email'] );
	if ( ! $user_id && ! is_email( $email ) ) {
		error_log( 'VFC certificate: no email for quiz ' . $quiz->id . ' attempt ' . ( $attempt->id ?? '?' ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		return;
	}
	$name = $who['name'];
	if ( '' === $name ) {
		$name = $user_id ? wp_get_current_user()->display_name : ucwords( str_replace( array( '.', '_', '-' ), ' ', strstr( $email, '@', true ) ) );
	}

	// One certificate per person per course (PressPrimer gives each one-off a new ID, so we de-duplicate).
	$key    = '_vfc_cert_' . md5( strtolower( $user_id ? 'u' . $user_id : $email ) );
	$exists = get_post_meta( $course_id, $key, true );
	if ( $exists ) {
		return;
	}

	$args = $user_id
		? array( 'template_id' => $template, 'recipient_id' => $user_id, 'source_type' => 'manual', 'issued_by' => 0 )
		: array(
			'template_id'  => $template,
			'recipient_id' => 0,
			'source_type'  => 'one_off',
			'issued_by'    => 0,
			'context'      => array( 'recipient' => array( 'name' => $name, 'email' => $email ) ),
		);
	if ( function_exists( 'vfc_cert_score_override' ) ) {
		$args['merge_overrides'] = vfc_cert_score_override( $attempt->score_points ?? null, $attempt->max_points ?? null, $attempt->score_percent ?? null );
	}

	add_filter( 'option_blogname', 'vfc_cert_issuer_name' ); // issuer name in the certificate and its email
	$result = ppcert_issue_certificate( $args );
	remove_filter( 'option_blogname', 'vfc_cert_issuer_name' );
	if ( is_wp_error( $result ) ) {
		error_log( 'VFC certificate: ' . $result->get_error_code() . ' ' . $result->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		return;
	}
	update_post_meta( $course_id, $key, (int) $result );
	// Tells the results page's JS to push vfc_certificate_issued once (no personal data in it).
	if ( ! headers_sent() ) {
		setcookie( 'vfc_cert_issued', (string) $course_id, array( 'expires' => time() + 900, 'path' => '/', 'secure' => is_ssl(), 'samesite' => 'Lax' ) );
	}

	if ( function_exists( 'vfc_log_event' ) ) {
		vfc_log_event( 'certificate_issued', $course_id );
	}
}

/** On the results screen, tell the learner where the certificate went. */
add_action( 'pressprimer_quiz_results_after_score', function ( $attempt, $quiz ) {
	if ( empty( $attempt->passed ) || empty( $quiz->id ) ) {
		return;
	}
	$course_id = vfc_course_for_quiz( $quiz->id );
	if ( ! $course_id || ! vfc_meta( $course_id, 'cert_template_id' ) ) {
		return;
	}
	$email = ! empty( $attempt->guest_email ) ? $attempt->guest_email : vfc_learner_from_cookies()['email'];
	echo '<div class="vfc-cert-sent"><strong>You passed.</strong> Your certificate is being emailed'
		. ( $email ? ' to ' . esc_html( $email ) : '' )
		. '. It includes a verification link you can add to LinkedIn.</div>';
}, 10, 2 );

/**
 * Fingerprint of a question list, stored on the course so a re-import with
 * unchanged questions doesn't build a second bank.
 */
function vfc_pp_questions_hash( array $questions ) {
	return md5( wp_json_encode( array_map( function ( $q ) {
		return array( $q['q'] ?? '', array_values( $q['options'] ?? array() ), (int) ( $q['correct'] ?? 0 ), $q['why'] ?? '' );
	}, array_values( $questions ) ) ) );
}

/**
 * A new private question bank holding every question.
 *
 * PressPrimer grades by answer index, so the correct flag follows the
 * position in `options`.
 *
 * @return array|WP_Error array( bank_id, number of questions created ).
 */
function vfc_pp_create_bank( $title, array $questions ) {
	$bank_id = PressPrimer_Quiz_Bank::create( array(
		'name'        => mb_substr( $title . ' – question bank ' . wp_date( 'Y-m-d H:i' ), 0, 190 ),
		'description' => 'Created by Varsity Free Courses importer.',
		'visibility'  => 'private',
	) );
	if ( is_wp_error( $bank_id ) ) {
		return $bank_id;
	}

	$made = 0;
	foreach ( $questions as $q ) {
		$answers = array();
		foreach ( array_values( $q['options'] ) as $i => $opt ) {
			$answers[] = array(
				'id'         => 'a' . ( $i + 1 ),
				'text'       => esc_html( $opt ),
				'is_correct' => (int) $q['correct'] === $i,
				'feedback'   => '',
				'order'      => $i + 1,
			);
		}
		$why = ! empty( $q['why'] ) ? '<p>' . esc_html( $q['why'] ) . '</p>' : '';
		$res = PressPrimer_Quiz_Question::create_with_content(
			array(
				'type'               => 'mc',
				'stem'               => '<p>' . esc_html( $q['q'] ) . '</p>',
				'answers'            => $answers,
				'feedback_correct'   => $why,
				'feedback_incorrect' => $why,
				'bank_ids'           => array( $bank_id ),
				'source'             => 'import',
				'status'             => 'published',
			),
			array( 'revision_source' => 'addon' )
		);
		if ( ! is_wp_error( $res ) ) {
			$made++;
		}
	}
	if ( ! $made ) {
		return new WP_Error( 'vfc_no_questions', 'No questions could be created.' );
	}
	return array( (int) $bank_id, $made );
}

/**
 * Create the final assessment in PressPrimer Quiz:
 * a question bank with every question, and a dynamic quiz that draws N at random.
 *
 * @return int|WP_Error Quiz ID.
 */
function vfc_pp_create_assessment( $title, array $questions, array $opts = array() ) {
	if ( ! vfc_pp_quiz_ready() ) {
		return new WP_Error( 'vfc_no_ppq', 'PressPrimer Quiz 3.2 or newer is not active.' );
	}
	$opts = wp_parse_args( $opts, array( 'question_count' => 20, 'pass_percent' => 70, 'time_limit_minutes' => 30, 'max_attempts' => 0 ) );

	$bank = vfc_pp_create_bank( $title, $questions );
	if ( is_wp_error( $bank ) ) {
		return $bank;
	}
	list( $bank_id, $made ) = $bank;

	$data = array(
		'title'              => mb_substr( $title, 0, 190 ),
		'status'             => 'published',
		'mode'               => 'timed',
		'generation_mode'    => 'dynamic',
		'pass_percent'       => (float) $opts['pass_percent'],
		'randomize_answers'  => 1,
		'randomize_questions'=> 1,
		'access_mode'        => 'guest_required',
	);
	if ( $opts['time_limit_minutes'] ) {
		$data['time_limit_seconds'] = max( 60, (int) $opts['time_limit_minutes'] * 60 );
	}
	if ( $opts['max_attempts'] ) {
		$data['max_attempts'] = (int) $opts['max_attempts'];
	}
	$quiz_id = PressPrimer_Quiz_Quiz::create( $data );
	if ( is_wp_error( $quiz_id ) ) {
		return $quiz_id;
	}
	$rule = PressPrimer_Quiz_Quiz_Rule::create( array(
		'quiz_id'        => $quiz_id,
		'bank_id'        => $bank_id,
		'question_count' => min( $made, (int) $opts['question_count'] ),
	) );
	if ( is_wp_error( $rule ) ) {
		return $rule;
	}
	return (int) $quiz_id;
}

/**
 * Swap an existing quiz's questions for a new set.
 *
 * Builds a new bank and points the quiz's rule at it. The old bank and its
 * questions are left alone, because past attempts and issued certificates
 * still refer to them; delete the old bank by hand once you're happy.
 *
 * @return array|WP_Error array( new bank ID, questions created, old bank ID ).
 */
function vfc_pp_replace_questions( $quiz_id, $title, array $questions, array $opts = array() ) {
	if ( ! vfc_pp_quiz_ready() || ! class_exists( 'PressPrimer_Quiz_Quiz_Rule' ) ) {
		return new WP_Error( 'vfc_no_ppq', 'PressPrimer Quiz 3.2 or newer is not active.' );
	}
	if ( ! PressPrimer_Quiz_Quiz::get( (int) $quiz_id ) ) {
		return new WP_Error( 'vfc_no_quiz', 'PressPrimer quiz #' . (int) $quiz_id . ' no longer exists.' );
	}
	$count = (int) ( $opts['question_count'] ?? 20 );
	$rules = PressPrimer_Quiz_Quiz_Rule::get_for_quiz( (int) $quiz_id );
	if ( count( $rules ) > 1 ) {
		return new WP_Error( 'vfc_many_rules', 'Quiz #' . (int) $quiz_id . ' draws from more than one bank, so it was changed outside the importer. Questions left as they are.' );
	}

	$bank = vfc_pp_create_bank( $title, $questions );
	if ( is_wp_error( $bank ) ) {
		return $bank;
	}
	list( $bank_id, $made ) = $bank;

	if ( $rules ) {
		$rule                 = $rules[0];
		$old_bank             = (int) $rule->bank_id;
		$rule->bank_id        = $bank_id;
		$rule->question_count = min( $made, $count );
		$saved                = $rule->save();
	} else {
		$old_bank = 0;
		$saved    = PressPrimer_Quiz_Quiz_Rule::create( array(
			'quiz_id'        => (int) $quiz_id,
			'bank_id'        => $bank_id,
			'question_count' => min( $made, $count ),
		) );
	}
	if ( is_wp_error( $saved ) ) {
		return $saved;
	}
	return array( $bank_id, $made, $old_bank );
}

/**
 * Fresh PressPrimer nonces for cached pages (NitroPack serves the final
 * assessment from cache; the nonce baked into that HTML expires within a day).
 * The final lesson's JS swaps these in on load. admin-ajax is never page-cached.
 */
function vfc_fresh_nonces() {
	nocache_headers();
	wp_send_json_success( array(
		'quiz'    => wp_create_nonce( 'pressprimer_quiz_nonce' ),
		'results' => wp_create_nonce( 'pressprimer_quiz_email_results' ),
	) );
}
add_action( 'wp_ajax_vfc_fresh_nonces', 'vfc_fresh_nonces' );
add_action( 'wp_ajax_nopriv_vfc_fresh_nonces', 'vfc_fresh_nonces' );

/**
 * PressPrimer Certificate shows the WordPress site name ("Varsity Blog") as
 * the issuer. Swap in the issuer from Free Courses -> Settings, but only where
 * certificates are shown: the verification page, the plugin's REST routes
 * (PDF, verify) and while a certificate is issued (above). The site name
 * stays as it is everywhere else.
 */
function vfc_cert_issuer_name( $name = '' ) {
	$issuer = function_exists( 'vfc_opt' ) ? (string) vfc_opt( 'issuer' ) : '';
	return '' !== $issuer ? $issuer : $name;
}

add_filter( 'rest_pre_dispatch', function ( $result, $server, $request ) {
	if ( 0 === strpos( (string) $request->get_route(), '/ppcert/' ) ) {
		add_filter( 'option_blogname', 'vfc_cert_issuer_name' );
	}
	return $result;
}, 10, 3 );

add_action( 'template_redirect', function () {
	$post = get_queried_object();
	if ( ! ( $post instanceof WP_Post ) || 'page' !== $post->post_type ) {
		return;
	}
	// The verify block's name isn't documented, so match the shortcode, any ppcert / pressprimer-certificate block, or the page slug.
	if ( has_shortcode( $post->post_content, 'ppcert_verify' ) || preg_match( '#wp:(ppcert|pressprimer-certificate)/#', $post->post_content ) || 'verify-certificate' === $post->post_name ) {
		add_filter( 'option_blogname', 'vfc_cert_issuer_name' );
	}
} );

/**
 * "Email my certificate" on the final-assessment page. Sends the existing
 * certificate again through PressPrimer (same email, PDF and link), only to
 * the address it was issued to. Limited to 2 a day per learner and course
 * (admins: no limit, for testing) and 10 a day per IP. No nonce: the page is
 * cached by NitroPack, and the request can only ever mail the owner.
 */
function vfc_ajax_resend_cert() {
	$course_id = isset( $_POST['course'] ) ? absint( $_POST['course'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification
	$email     = isset( $_POST['email'] ) ? strtolower( sanitize_email( wp_unslash( $_POST['email'] ) ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$user_id   = get_current_user_id();
	if ( ! $course_id || 'vfc_course' !== get_post_type( $course_id ) ) {
		wp_send_json_error( array( 'message' => 'This page is not linked to a course.' ), 400 );
	}
	if ( ! $user_id && ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Enter the email you used for the course.' ), 400 );
	}
	if ( ! class_exists( 'PressPrimer_Certificate_Email_Service' ) || ! method_exists( 'PressPrimer_Certificate_Email_Service', 'resend' ) ) {
		wp_send_json_error( array( 'message' => 'Certificates are not available right now. Please try later.' ), 503 );
	}

	$admin = current_user_can( 'manage_options' );
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$day   = gmdate( 'Ymd' );
	$ipkey = 'vfc_rs_ip_' . md5( $ip . $day );
	if ( ! $admin && (int) get_transient( $ipkey ) >= 10 ) {
		wp_send_json_error( array( 'message' => 'Too many requests today. Please try again tomorrow.' ), 429 );
	}
	set_transient( $ipkey, (int) get_transient( $ipkey ) + 1, DAY_IN_SECONDS );

	// Same key the issuer uses: logged-in users by ID, guests by email.
	$cert  = 0;
	$owner = '';
	foreach ( array_filter( array( is_email( $email ) ? $email : '', $user_id ? 'u' . $user_id : '' ) ) as $try ) {
		$cert = (int) get_post_meta( $course_id, '_vfc_cert_' . md5( $try ), true );
		if ( $cert ) {
			$owner = $try;
			break;
		}
	}
	if ( ! $cert ) {
		wp_send_json_error( array( 'message' => 'We could not find a certificate for this email on this course. Pass the final assessment with this email first.' ), 404 );
	}

	$key  = 'vfc_rs_' . md5( $owner . '|' . $course_id . '|' . $day );
	$used = (int) get_transient( $key );
	if ( ! $admin && $used >= 2 ) {
		wp_send_json_error( array( 'message' => 'You have already asked twice today. Please check your spam folder, or try again tomorrow.' ), 429 );
	}

	$sent = PressPrimer_Certificate_Email_Service::resend( $cert );
	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => 'We could not send the email just now. Please try again in a few minutes.' ), 500 );
	}
	set_transient( $key, $used + 1, DAY_IN_SECONDS );
	if ( function_exists( 'vfc_log_event' ) ) {
		vfc_log_event( 'certificate_resent', $course_id );
	}
	wp_send_json_success( array( 'message' => "Sent. It should arrive within a few minutes; check spam or promotions if you don't see it." ) );
}
add_action( 'wp_ajax_vfc_resend_cert', 'vfc_ajax_resend_cert' );
add_action( 'wp_ajax_nopriv_vfc_resend_cert', 'vfc_ajax_resend_cert' );

// PressPrimer's own issuer-name filter (2.1+): stored with each new
// certificate, so its PDF, email and verification page agree.
add_filter( 'ppcert_issuer_name', 'vfc_cert_issuer_name' );
