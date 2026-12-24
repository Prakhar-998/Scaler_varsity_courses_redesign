<?php
/**
 * Free Courses -> Certificate design.
 *
 * Writes a Varsity-branded layout into a course's PressPrimer certificate
 * template (logo, ember accents, Playfair Display + Source Sans 3, credential
 * ID, issuer, date, QR), keeps the previous layout so it can be restored, and
 * can email the admin a fresh test certificate.
 *
 * PressPrimer stores a snapshot of the layout with every certificate, so a
 * new design shows on certificates issued after it is applied; existing ones
 * keep the design they were issued with.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=vfc_course', 'Certificate design', 'Certificate design', 'manage_options', 'vfc-cert-design', 'vfc_cert_design_page' );
} );

/** PressPrimer Certificate classes this page needs. */
function vfc_ppcert_ready() {
	return class_exists( 'PressPrimer_Certificate_Template' ) && class_exists( 'PressPrimer_Certificate_Layout_Validator' ) && function_exists( 'ppcert_issue_certificate' );
}

/**
 * The plugin's logo files as Media Library attachments (PressPrimer image
 * elements take an attachment ID). Imported once, then reused.
 */
function vfc_brand_attachment( $which ) {
	$files = array(
		'logo' => array( 'varsity-logo.png', 'Varsity by InterviewBit logo' ),
		'mark' => array( 'varsity-mark.png', 'Varsity V mark' ),
		'bg'   => array( 'cert-bg.jpg', 'Varsity certificate background' ),
	);
	if ( ! isset( $files[ $which ] ) ) {
		return 0;
	}
	$saved = (array) get_option( 'vfc_brand_media', array() );
	$slot  = $which . ':' . substr( (string) md5_file( VFC_DIR . 'assets/img/' . $files[ $which ][0] ), 0, 8 ); // a changed file is imported again
	if ( ! empty( $saved[ $slot ] ) && get_post( (int) $saved[ $slot ] ) ) {
		return (int) $saved[ $slot ];
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( $files[ $which ][0] );
	if ( ! $tmp || ! copy( VFC_DIR . 'assets/img/' . $files[ $which ][0], $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload( array( 'name' => $files[ $which ][0], 'tmp_name' => $tmp ), 0, $files[ $which ][1] );
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $files[ $which ][1] );
	$saved[ $slot ] = (int) $id;
	update_option( 'vfc_brand_media', $saved, false );
	return (int) $id;
}

/** The Varsity certificate layout for a course (A4 landscape, 842 x 595 pt). */
function vfc_cert_layout( $course_id ) {
	$counts = vfc_course_counts( $course_id );
	$title  = vfc_cert_title( $course_id );
	$facts  = array();
	if ( $counts['lessons'] ) {
		$facts[] = $counts['lessons'] . ' lessons';
	}
	$dur = trim( (string) vfc_meta( $course_id, 'duration' ) );
	if ( '' !== $dur ) {
		$facts[] = preg_replace( array( '/^~\s*/', '/\s*hours?$/i' ), '', $dur ) . ' learning hours';
	}
	// {{source.score}} is filled at issue with "· Score 17/20" (vfc_cert_score_override()); empty otherwise.
	$facts_line = implode( ' · ', $facts ) . ( $facts ? ' ' : '' ) . '{{source.score}}';

	$ink   = '#1d110a';
	$muted = '#5f5049';
	$faint = '#8a7a70';
	$ember = '#ee5a24';
	$font  = 'source-sans-3';
	$cw    = 842;

	$text = function ( $id, $x, $y, $w, $h, $content, $size, $color, $bold = false, $align = 'center' ) use ( $font ) {
		return array( 'id' => $id, 'type' => 'text', 'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h, 'z' => 10,
			'props' => array( 'content' => $content, 'font_family' => $font, 'font_size' => $size, 'color' => $color, 'align' => $align, 'line_height' => 1.2, 'bold' => $bold, 'italic' => false ) );
	};
	$merge = function ( $id, $x, $y, $w, $h, $token, $size, $color, $bold = false, $align = 'center' ) use ( $font ) {
		return array( 'id' => $id, 'type' => 'merge_field', 'x' => $x, 'y' => $y, 'w' => $w, 'h' => $h, 'z' => 10,
			'props' => array( 'token' => $token, 'font_family' => $font, 'font_size' => $size, 'color' => $color, 'align' => $align, 'line_height' => 1.2, 'bold' => $bold, 'italic' => false ) );
	};
	$line = function ( $id, $x, $y, $w, $color, $sw ) {
		return array( 'id' => $id, 'type' => 'shape', 'x' => $x, 'y' => $y, 'w' => $w, 'h' => 1, 'z' => 2,
			'props' => array( 'shape' => 'line', 'stroke_color' => $color, 'stroke_width' => $sw, 'fill_color' => '', 'radius' => 0 ) );
	};
	$mid = function ( $w ) use ( $cw ) {
		return ( $cw - $w ) / 2;
	};

	// Centred layout. Frame and corner brackets come from assets/img/cert-bg.jpg (tools/cert-art.php).
	$el = array(
		$text( 'el_vheadng1', $mid( 600 ), 132, 600, 30, 'CERTIFICATE OF COMPLETION', 24, $ink ),
		$line( 'el_vrule001', $mid( 84 ), 174, 84, $ember, 3 ),
		$text( 'el_vcertif1', $mid( 500 ), 204, 500, 20, 'This is to certify that', 13.5, $muted ),
		$merge( 'el_vname001', $mid( 700 ), 232, 700, 62, '{{recipient.full_name}}', 46, $ember ),
		$line( 'el_vnameln1', $mid( 420 ), 302, 420, '#d9cdc4', 0.9 ),
		$text( 'el_vcompl01', $mid( 600 ), 324, 600, 20, 'has successfully completed the free online course', 13.5, $muted ),
		$text( 'el_vcourse1', $mid( 720 ), 352, 720, 44, $title, 32, $ink ),
		$text( 'el_vfacts01', $mid( 600 ), 405, 600, 20, $facts_line, 12.5, $muted ),
		$line( 'el_vsigln01', 92, 492, 196, $ink, 0.9 ),
		$merge( 'el_vissuer1', 72, 500, 236, 20, '{{certificate.issuer_name}}', 13, $ink ),
		$text( 'el_vsigcap1', 72, 520, 236, 16, 'Authorised signatory', 10.5, $faint ),
		array( 'id' => 'el_vqrcode1', 'type' => 'qr', 'x' => 644, 'y' => 456, 'w' => 86, 'h' => 86, 'z' => 10, 'props' => array( 'dark_color' => $ink, 'light_color' => '' ) ),
		$text( 'el_vcidval1', 587, 546, 200, 14, 'ID {{certificate.credential_id}}', 9, $faint ),
	);

	$logo = vfc_brand_attachment( 'logo' );
	if ( $logo ) {
		$el[] = array( 'id' => 'el_vlogo001', 'type' => 'image', 'x' => $mid( 220 ), 'y' => 54, 'w' => 220, 'h' => 54, 'z' => 10, 'props' => array( 'attachment_id' => $logo, 'fit' => 'contain', 'opacity' => 1 ) );
	} else {
		$el[] = $text( 'el_vlogotx1', $mid( 400 ), 70, 400, 26, 'Varsity by InterviewBit', 20, $ink, true );
	}
	$bg = vfc_brand_attachment( 'bg' );

	return array(
		'layout_schema_version' => 2,
		'page'                  => array( 'size' => 'a4', 'orientation' => 'landscape', 'width' => 842, 'height' => 595 ),
		'background'            => array( 'color' => '#fffaf4', 'attachment_id' => (int) $bg ),
		'elements'              => $el,
	);
}

/** Merge override that prints the learner's score on the certificate ("· Score 17/20"). */
function vfc_cert_score_override( $points, $max, $percent = null ) {
	if ( is_numeric( $points ) && is_numeric( $max ) && (float) $max > 0 ) {
		$fmt = function ( $n ) {
			return rtrim( rtrim( number_format( (float) $n, 1, '.', '' ), '0' ), '.' );
		};
		return array( 'source.score' => '· Score ' . $fmt( $points ) . '/' . $fmt( $max ) );
	}
	if ( is_numeric( $percent ) ) {
		return array( 'source.score' => '· Score ' . round( (float) $percent ) . '%' );
	}
	return array( 'source.score' => '' );
}

/** True when a template's layout is the Varsity design (it carries our element IDs). */
function vfc_cert_is_varsity( $tpl ) {
	if ( ! $tpl || empty( $tpl->layout['elements'] ) ) {
		return false;
	}
	foreach ( $tpl->layout['elements'] as $e ) {
		if ( isset( $e['id'] ) && 'el_vname001' === $e['id'] ) {
			return true;
		}
	}
	return false;
}

/** Courses that have a certificate template. */
function vfc_cert_courses() {
	$out = array();
	foreach ( get_posts( array( 'post_type' => 'vfc_course', 'post_status' => 'any', 'numberposts' => 50 ) ) as $c ) {
		$t = absint( vfc_meta( $c->ID, 'cert_template_id' ) );
		if ( $t ) {
			$out[ $c->ID ] = array( 'course' => $c, 'template' => $t );
		}
	}
	return $out;
}

function vfc_cert_design_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	echo '<div class="wrap"><h1>Certificate design</h1>';
	if ( ! vfc_ppcert_ready() ) {
		echo '<div class="notice notice-error"><p>PressPrimer Certificate (2.1 or newer) is not active.</p></div></div>';
		return;
	}
	$courses = vfc_cert_courses();
	if ( ! $courses ) {
		echo '<p>No course has a certificate template yet (course field "Certificate template ID").</p></div>';
		return;
	}

	$notice = '';
	if ( isset( $_POST['vfc_cert_action'], $_POST['vfc_course'] ) && check_admin_referer( 'vfc_cert_design' ) ) {
		$cid = absint( $_POST['vfc_course'] );
		if ( isset( $courses[ $cid ] ) ) {
			try {
				$notice = vfc_cert_design_action( sanitize_key( wp_unslash( $_POST['vfc_cert_action'] ) ), $cid, $courses[ $cid ]['template'] );
			} catch ( Throwable $e ) {
				$notice = '<div class="notice notice-error"><p>' . esc_html( 'Error: ' . $e->getMessage() . ' (' . basename( $e->getFile() ) . ':' . $e->getLine() . ')' ) . '</p></div>';
			}
		} else {
			$notice = '<div class="notice notice-error"><p>That course has no certificate template.</p></div>';
		}
	}
	if ( $notice ) {
		echo wp_kses_post( $notice );
	}

	$user = wp_get_current_user();
	foreach ( $courses as $cid => $row ) {
		$tpl    = PressPrimer_Certificate_Template::get( $row['template'] );
		$backup = get_option( 'vfc_cert_backup_' . $row['template'] );
		echo '<div class="card" style="max-width:760px;padding:16px 20px">';
		echo '<h2 style="margin-top:0">' . esc_html( get_the_title( $row['course'] ) ) . '</h2>';
		echo '<p>PressPrimer template <strong>#' . esc_html( $row['template'] ) . '</strong>' . ( $tpl ? ': ' . esc_html( $tpl->title ) : ' (not found)' ) . '<br>Course name on the certificate: <strong>' . esc_html( vfc_cert_title( $cid ) ) . '</strong> (course field "Course name on the certificate")<br>Issuer: <strong>' . esc_html( vfc_cert_issuer_name( get_bloginfo( 'name' ) ) ) . '</strong> (Settings → Certificate issuer)</p>';
		echo '<p class="description">Apply writes the Varsity layout into this template: centred, logo on top, ember frame with corner brackets, the learner\'s name in ember, course, lessons, hours and quiz score, signatory, QR code and credential ID. The current layout is saved first so you can restore it. Certificates issued before keep their old design; new ones (and the test below) use the new one.</p>';
		$is_varsity = vfc_cert_is_varsity( $tpl );
		$applied    = get_option( 'vfc_cert_applied_' . $row['template'] );
		echo '<p><strong>Current design: </strong>' . ( $is_varsity ? '<span style="color:#008a20">Varsity design</span>' . ( $applied ? ' (applied ' . esc_html( wp_date( 'j M Y, H:i', (int) $applied ) ) . ')' : '' ) : '<span style="color:#b32d2e">old design, not yet applied</span>' ) . '</p>';
		echo '<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">';
		$buttons = array(
			'apply'   => array( $is_varsity ? 'Re-apply Varsity design' : 'Apply Varsity design', 'button button-primary', '' ),
			'test'    => array( 'Email me a test certificate', 'button', $is_varsity ? '' : ' disabled title="Apply the design first"' ),
		);
		if ( $backup ) {
			$buttons['restore'] = array( 'Restore previous design', 'button', ' onclick="return confirm(\'Put the previous design back?\')"' );
		}
		foreach ( $buttons as $act => $b ) {
			echo '<form method="post" style="margin:0">';
			wp_nonce_field( 'vfc_cert_design' );
			echo '<input type="hidden" name="vfc_course" value="' . esc_attr( $cid ) . '">';
			echo '<input type="hidden" name="vfc_cert_action" value="' . esc_attr( $act ) . '">';
			echo '<button type="submit" class="' . esc_attr( $b[1] ) . '"' . $b[2] . '>' . esc_html( $b[0] ) . '</button>'; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed attributes
			echo '</form>';
		}
		echo '</div>';
		echo '<p class="description">The test certificate goes to ' . esc_html( $user->user_email ) . ' as ' . esc_html( $user->display_name ) . '. It is a real certificate in Certificates → Certificates; revoke or delete it there after checking.</p>';
		echo '</div>';
	}
	echo '</div>';
}

/** Runs one button; returns an admin notice. */
function vfc_cert_design_action( $action, $course_id, $template_id ) {
	$ok  = function ( $m ) { return '<div class="notice notice-success"><p>' . esc_html( $m ) . '</p></div>'; };
	$bad = function ( $m ) { return '<div class="notice notice-error"><p>' . esc_html( $m ) . '</p></div>'; };
	$tpl = PressPrimer_Certificate_Template::get( $template_id );
	if ( ! $tpl ) {
		return $bad( 'Template #' . $template_id . ' was not found.' );
	}

	if ( 'apply' === $action || 'restore' === $action ) {
		if ( 'apply' === $action ) {
			if ( ! get_option( 'vfc_cert_backup_' . $template_id ) ) {
				update_option( 'vfc_cert_backup_' . $template_id, array( 'layout' => $tpl->layout, 'title' => $tpl->title, 'saved' => time() ), false );
			}
			$raw   = vfc_cert_layout( $course_id );
			$title = vfc_cert_title( $course_id );
		} else {
			$b = get_option( 'vfc_cert_backup_' . $template_id );
			if ( ! $b || empty( $b['layout'] ) ) {
				return $bad( 'There is no saved design to restore.' );
			}
			$raw   = (array) $b['layout'];
			$title = (string) $b['title'];
		}
		$stored = isset( $tpl->layout['page'] ) ? array( 'stored_page' => $tpl->layout['page'] ) : array();
		$clean  = PressPrimer_Certificate_Layout_Validator::validate( $raw, $stored );
		if ( is_wp_error( $clean ) ) {
			$msgs = array();
			foreach ( $clean->get_error_codes() as $code ) {
				foreach ( $clean->get_error_messages( $code ) as $m ) {
					$msgs[] = $m;
				}
			}
			return $bad( 'PressPrimer rejected the layout: ' . implode( ' | ', array_slice( $msgs, 0, 6 ) ) );
		}
		$res = PressPrimer_Certificate_Template::update( $template_id, array( 'layout' => $clean, 'title' => $title ) );
		if ( is_wp_error( $res ) ) {
			return $bad( $res->get_error_message() );
		}
		if ( 'restore' === $action ) {
			delete_option( 'vfc_cert_applied_' . $template_id );
			delete_option( 'vfc_cert_backup_' . $template_id );
			return $ok( 'Previous design restored on template #' . $template_id . '.' );
		}
		$after = PressPrimer_Certificate_Template::get( $template_id );
		if ( ! vfc_cert_is_varsity( $after ) ) {
			return $bad( 'PressPrimer accepted the save but the template still has the old layout. Nothing was changed.' );
		}
		update_option( 'vfc_cert_applied_' . $template_id, time(), false );
		return $ok( 'Varsity design applied to template #' . $template_id . ' ("' . $title . '"). Use "Email me a test certificate" to see it.' );
	}

	if ( 'test' === $action ) {
		if ( ! vfc_cert_is_varsity( $tpl ) ) {
			return $bad( 'The template still has the old design, so a test would look the same as before. Click "Apply Varsity design" first.' );
		}
		$user = wp_get_current_user();
		add_filter( 'option_blogname', 'vfc_cert_issuer_name' );
		$res = ppcert_issue_certificate( array(
			'template_id'  => $template_id,
			'recipient_id' => (int) $user->ID,
			'source_type'  => 'manual',
			'issued_by'    => (int) $user->ID,
			'force'        => true,
			'merge_overrides' => vfc_cert_score_override( 17, 20 ), // sample score on the test
		) );
		remove_filter( 'option_blogname', 'vfc_cert_issuer_name' );
		if ( is_wp_error( $res ) ) {
			return $bad( 'Could not issue the test certificate: ' . $res->get_error_message() );
		}
		return $ok( 'Test certificate issued and emailed to ' . $user->user_email . '. You can also open it from Certificates → Certificates.' );
	}
	return '';
}
