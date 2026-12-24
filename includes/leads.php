<?php
/**
 * Lead form, server side (0.20.0).
 *
 * The browser posts the unlock form to admin-ajax (action vfc_lead). WordPress
 * checks every field, the Cloudflare Turnstile captcha (when keys are set in
 * Settings), a per-IP limit and a time-on-form check, then forwards the lead
 * to the Google Sheet endpoint. The endpoint URL is no longer printed in the
 * page, so the Sheet can't be filled directly.
 */

defined( 'ABSPATH' ) || exit;

/** Throwaway inbox domains that are refused. */
function vfc_disposable_domains() {
	return array(
		'mailinator.com', 'yopmail.com', 'guerrillamail.com', 'guerrillamail.net', 'sharklasers.com', 'grr.la', '10minutemail.com',
		'10minutemail.net', 'tempmail.com', 'temp-mail.org', 'temp-mail.io', 'tempmail.net', 'tempmailo.com', 'tempail.com', 'throwawaymail.com',
		'trashmail.com', 'trashmail.de', 'getnada.com', 'nada.email', 'dispostable.com', 'maildrop.cc', 'mailnesia.com', 'mintemail.com',
		'fakeinbox.com', 'emailondeck.com', 'moakt.com', 'mohmal.com', 'spamgourmet.com', 'mailcatch.com', 'mytemp.email', 'tmpmail.org',
		'tmail.ws', 'burnermail.io', 'inboxkitten.com', 'mail.tm', 'emailfake.com', 'fakemail.net', 'getairmail.com', 'yopmail.net',
		'discard.email', 'spam4.me', 'mvrht.net', 'byom.de', 'linshiyouxiang.net', '1secmail.com', '1secmail.org', 'example.com',
		'example.org', 'test.com', 'email.com', 'mail.com.test',
	);
}

/** Common misspellings of big mail providers => the right domain. */
function vfc_email_typos() {
	return array(
		'gmial.com' => 'gmail.com', 'gmai.com' => 'gmail.com', 'gamil.com' => 'gmail.com', 'gmail.co' => 'gmail.com', 'gmail.con' => 'gmail.com',
		'gmail.cm' => 'gmail.com', 'gmaill.com' => 'gmail.com', 'gnail.com' => 'gmail.com', 'gmal.com' => 'gmail.com', 'gmail.in' => 'gmail.com',
		'gmail.om' => 'gmail.com', 'gmali.com' => 'gmail.com', 'yaho.com' => 'yahoo.com', 'yahoo.co' => 'yahoo.com', 'yahoo.con' => 'yahoo.com',
		'yhoo.com' => 'yahoo.com', 'hotmal.com' => 'hotmail.com', 'hotmail.co' => 'hotmail.com', 'hotmial.com' => 'hotmail.com',
		'outlok.com' => 'outlook.com', 'outlook.co' => 'outlook.com', 'outllok.com' => 'outlook.com', 'rediffmail.co' => 'rediffmail.com',
		'iclod.com' => 'icloud.com', 'icloud.co' => 'icloud.com',
	);
}

/** Words that are never a real name or mailbox. */
function vfc_junk_words() {
	return array( 'test', 'testing', 'tester', 'asdf', 'asdfg', 'asdfgh', 'qwerty', 'qwert', 'abc', 'abcd', 'abcde', 'xyz', 'name', 'firstname', 'lastname',
		'user', 'admin', 'fake', 'none', 'null', 'na', 'nil', 'demo', 'sample', 'dummy', 'random', 'hello', 'hi', 'aaa', 'xxx', 'zzz', 'qwe', 'sdf',
		'jkl', 'zxc', 'zxcv', 'lorem', 'ipsum', 'foo', 'bar', 'nobody', 'noname', 'anonymous', 'unknown', 'spam', 'no' );
}

/** True for strings like "aaaa", "ababab", "asdfasdf". */
function vfc_is_repetitive( $s ) {
	$s = strtolower( preg_replace( '/[^a-z0-9]/i', '', (string) $s ) );
	if ( strlen( $s ) < 3 ) {
		return false;
	}
	if ( count( array_unique( str_split( $s ) ) ) <= 1 ) {
		return true;
	}
	for ( $n = 1; $n <= (int) floor( strlen( $s ) / 2 ); $n++ ) {
		if ( 0 === strlen( $s ) % $n && str_repeat( substr( $s, 0, $n ), strlen( $s ) / $n ) === $s ) {
			return true;
		}
	}
	return false;
}

/** Check a name; returns '' or what's wrong. */
function vfc_check_name( $name, $label, $required ) {
	$name = trim( preg_replace( '/\s+/u', ' ', (string) $name ) );
	if ( '' === $name ) {
		return $required ? 'Add your ' . $label . '.' : '';
	}
	if ( ! preg_match( "/^[\p{L}][\p{L}\p{M} .'-]*$/u", $name ) ) {
		return 'Your ' . $label . ' can only have letters.';
	}
	$letters = preg_replace( '/[^\p{L}]/u', '', $name );
	if ( mb_strlen( $letters ) < 2 && $required ) {
		return 'Add your full ' . $label . '.';
	}
	if ( mb_strlen( $name ) > 40 ) {
		return 'Your ' . $label . ' looks too long.';
	}
	$low = strtolower( $letters );
	if ( in_array( strtolower( str_replace( ' ', '', $name ) ), vfc_junk_words(), true ) || vfc_is_repetitive( $low ) ) {
		return 'Add your real ' . $label . '. It goes on your certificate.';
	}
	// Latin names need a vowel somewhere (y counts), e.g. "Rhythm" passes, "Bcdfg" doesn't.
	if ( preg_match( '/^[a-z]+$/', $low ) && strlen( $low ) > 3 && ! preg_match( '/[aeiouy]/', $low ) ) {
		return 'Add your real ' . $label . '. It goes on your certificate.';
	}
	return '';
}

/** Check an email; returns '' or what's wrong. */
function vfc_check_email( $email ) {
	$email = strtolower( trim( (string) $email ) );
	if ( ! is_email( $email ) || ! preg_match( '/^[^\s@]+@[^\s@]+\.[a-z]{2,}$/', $email ) ) {
		return 'Add a valid email address.';
	}
	list( $local, $domain ) = explode( '@', $email, 2 );
	$typos = vfc_email_typos();
	if ( isset( $typos[ $domain ] ) ) {
		return 'Did you mean ' . $local . '@' . $typos[ $domain ] . '?';
	}
	foreach ( vfc_disposable_domains() as $d ) {
		if ( $domain === $d || substr( $domain, -strlen( '.' . $d ) ) === '.' . $d ) {
			return 'Use your own email address. Temporary inboxes can\'t receive the certificate.';
		}
	}
	$plain = preg_replace( '/[^a-z]/', '', $local );
	if ( in_array( $plain, vfc_junk_words(), true ) || vfc_is_repetitive( $local ) ) {
		return 'Use the email address you actually check. Your certificate is sent there.';
	}
	// A domain that can't receive mail. Only when the server can look it up, and never blocks if DNS is down.
	if ( function_exists( 'checkdnsrr' ) && ! in_array( $domain, array( 'gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'rediffmail.com', 'yahoo.in', 'live.com' ), true ) ) {
		$key = 'vfc_mx_' . md5( $domain );
		$ok  = get_transient( $key );
		if ( false === $ok ) {
			$ok = ( checkdnsrr( $domain, 'MX' ) || checkdnsrr( $domain, 'A' ) ) ? 'y' : 'n';
			set_transient( $key, $ok, DAY_IN_SECONDS );
		}
		if ( 'n' === $ok ) {
			return 'That email domain doesn\'t receive mail. Check the spelling.';
		}
	}
	return '';
}

/** Check an Indian mobile number (10 digits, without +91); returns '' or what's wrong. */
function vfc_check_phone( $digits ) {
	$d = preg_replace( '/\D/', '', (string) $digits );
	if ( 12 === strlen( $d ) && 0 === strpos( $d, '91' ) ) {
		$d = substr( $d, 2 );
	}
	if ( ! preg_match( '/^[6-9]\d{9}$/', $d ) ) {
		return 'Add a 10-digit mobile number starting with 6, 7, 8 or 9.';
	}
	$seq = '01234567890123456789';
	$rev = strrev( $seq );
	if ( count( array_unique( str_split( $d ) ) ) < 4 || false !== strpos( $seq, $d ) || false !== strpos( $rev, $d ) || vfc_is_repetitive( $d ) ) {
		return 'Add your real mobile number.';
	}
	return '';
}

/** Every field at once: [ field => message ] for what's wrong (empty when all good). */
function vfc_check_lead( array $in ) {
	$bad = array();
	$m   = vfc_check_name( $in['first_name'] ?? '', 'first name', true );
	if ( $m ) {
		$bad['first_name'] = $m;
	}
	$m = vfc_check_name( $in['last_name'] ?? '', 'last name', false );
	if ( $m ) {
		$bad['last_name'] = $m;
	}
	$m = vfc_check_email( $in['email'] ?? '' );
	if ( $m ) {
		$bad['email'] = $m;
	}
	$m = vfc_check_phone( $in['phone'] ?? '' );
	if ( $m ) {
		$bad['phone'] = $m;
	}
	if ( empty( $in['role'] ) ) {
		$bad['role'] = 'Choose who you are.';
	}
	if ( 'yes' !== ( $in['consent'] ?? '' ) ) {
		$bad['consent'] = 'Tick the box to continue.';
	}
	return $bad;
}

/** Cloudflare Turnstile check. True when no keys are set (captcha off). */
function vfc_turnstile_ok( $token ) {
	$secret = (string) vfc_opt( 'turnstile_secret' );
	if ( '' === $secret || '' === (string) vfc_opt( 'turnstile_site' ) ) {
		return true;
	}
	if ( '' === (string) $token ) {
		return false;
	}
	$res = wp_remote_post( 'https://challenges.cloudflare.com/turnstile/v0/siteverify', array(
		'timeout' => 8,
		'body'    => array( 'secret' => $secret, 'response' => $token, 'remoteip' => vfc_client_ip() ),
	) );
	if ( is_wp_error( $res ) ) {
		return true; // Cloudflare unreachable: don't lock real learners out
	}
	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	return ! empty( $body['success'] );
}

function vfc_client_ip() {
	$ip = isset( $_SERVER['HTTP_CF_CONNECTING_IP'] ) ? $_SERVER['HTTP_CF_CONNECTING_IP'] : ( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	return (string) filter_var( wp_unslash( $ip ), FILTER_VALIDATE_IP );
}

/**
 * admin-ajax vfc_lead. No nonce: pages are cached by NitroPack, and Turnstile,
 * the field checks and the IP limit do that job.
 */
function vfc_ajax_lead() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$raw = isset( $_POST['lead'] ) ? json_decode( wp_unslash( $_POST['lead'] ), true ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
	$tok = isset( $_POST['captcha'] ) ? sanitize_text_field( wp_unslash( $_POST['captcha'] ) ) : '';
	// phpcs:enable
	if ( ! is_array( $raw ) ) {
		wp_send_json( array( 'ok' => false, 'msg' => 'Something went wrong. Refresh the page and try again.' ) );
	}
	// Bots: honeypot filled, or the form was filled in under 2 seconds. Pretend it worked, store nothing.
	if ( ! empty( $raw['website'] ) || ( isset( $raw['ms'] ) && (int) $raw['ms'] > 0 && (int) $raw['ms'] < 2000 ) ) {
		wp_send_json( array( 'ok' => true ) );
	}
	$ip    = vfc_client_ip();
	$limit = 'vfc_lead_ip_' . md5( $ip );
	$n     = (int) get_transient( $limit );
	if ( $n >= 8 && ! current_user_can( 'edit_posts' ) ) {
		wp_send_json( array( 'ok' => false, 'msg' => 'Too many tries from this network. Try again in an hour.' ) );
	}
	set_transient( $limit, $n + 1, HOUR_IN_SECONDS );

	$bad = vfc_check_lead( $raw );
	if ( $bad ) {
		wp_send_json( array( 'ok' => false, 'fields' => $bad, 'msg' => reset( $bad ) ) );
	}
	if ( ! vfc_turnstile_ok( $tok ) ) {
		wp_send_json( array( 'ok' => false, 'captcha' => true, 'msg' => 'Please complete the security check and try again.' ) );
	}

	$keep = array( 'first_name', 'last_name', 'email', 'role', 'course', 'page_url', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'referrer', 'visitor_id', 'user_agent' );
	$lead = array();
	foreach ( $keep as $k ) {
		$lead[ $k ] = sanitize_text_field( (string) ( $raw[ $k ] ?? '' ) );
	}
	$lead['email']   = strtolower( $lead['email'] );
	$lead['phone']   = '+91' . substr( preg_replace( '/\D/', '', (string) $raw['phone'] ), -10 );
	$lead['consent'] = 'yes';

	$endpoint = (string) vfc_opt( 'lead_endpoint' );
	if ( $endpoint ) {
		$res = wp_remote_post( $endpoint, array(
			'timeout'     => 12,
			'redirection' => 5,
			'headers'     => array( 'Content-Type' => 'text/plain;charset=utf-8' ),
			'body'        => wp_json_encode( $lead ),
		) );
		if ( is_wp_error( $res ) ) {
			error_log( 'VFC lead: Sheet endpoint failed: ' . $res->get_error_message() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
		}
	}
	wp_send_json( array( 'ok' => true ) );
}
add_action( 'wp_ajax_vfc_lead', 'vfc_ajax_lead' );
add_action( 'wp_ajax_nopriv_vfc_lead', 'vfc_ajax_lead' );

/** Turnstile's script, only on pages that show the unlock form. */
add_action( 'wp_enqueue_scripts', function () {
	if ( vfc_opt( 'turnstile_site' ) && vfc_opt( 'turnstile_secret' ) && is_singular( 'vfc_lesson' ) && vfc_opt( 'gate_enabled' ) ) {
		wp_enqueue_script( 'cf-turnstile', 'https://challenges.cloudflare.com/turnstile/v0/api.js', array(), null, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
}, 20 );
