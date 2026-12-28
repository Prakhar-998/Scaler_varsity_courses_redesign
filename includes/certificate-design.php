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
	$title = vfc_cert_title( $course_id );
	list( $main, $sub ) = vfc_cert_title_parts( $title );

	$ink   = '#1d110a';
	$muted = '#5f5049';
	$faint = '#8a7a70';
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
	$mid = function ( $w ) use ( $cw ) {
		return ( $cw - $w ) / 2;
	};

	// The design (frame, logo, heading, signature, medal, stamp) is the background image
	// assets/img/cert-bg.jpg, built by tools/cert-bg.php from tools/cert-design.png.
	// Only the learner-specific parts are live; positions match the gaps left in the image.
	$el = array(
		$merge( 'el_vname001', $mid( 760 ), 218, 760, 64, '{{recipient.full_name}}', 50, '#e8501f', true ),
	);
	if ( '' === $sub ) {
		$el[] = $text( 'el_vcourse1', $mid( 780 ), 333, 780, 38, $title, 27.5, $ink, true );
		$el[] = $text( 'el_vdate001', $mid( 400 ), 377, 400, 20, 'Issued on {{certificate.issue_date}}', 14, $muted );
	} else {
		// 0.26.2: two-part names on two lines, the part after the colon smaller and without the colon.
		$el[] = $text( 'el_vcourse1', $mid( 780 ), 326, 780, 30, $main, 25, $ink, true );
		$el[] = $text( 'el_vcourse2', $mid( 780 ), 357, 780, 20, $sub, 15.5, $ink, true );
		$el[] = $text( 'el_vdate001', $mid( 400 ), 383, 400, 18, 'Issued on {{certificate.issue_date}}', 13, $muted );
	}
	$el = array_merge( $el, array(
		array( 'id' => 'el_vqrcode1', 'type' => 'qr', 'x' => 646, 'y' => 452, 'w' => 92, 'h' => 92, 'z' => 10, 'props' => array( 'dark_color' => $ink, 'light_color' => '' ) ),
		$text( 'el_vcidval1', 592, 543, 200, 16, 'ID {{certificate.credential_id}}', 11, $faint ),
		// 0.23.3: the brand sits on the signature line like a signature, "Issued by" under the line.
		$text( 'el_vissuer1', 101, 472, 168, 20, 'Varsity by InterviewBit', 14, $ink, true ),
		$text( 'el_vissuedb', 101, 504, 168, 16, 'Issued by', 11, $muted ),
	) );
	$bg = vfc_brand_attachment( 'bg' );

	return array(
		'layout_schema_version' => 2,
		'page'                  => array( 'size' => 'a4', 'orientation' => 'landscape', 'width' => 842, 'height' => 595 ),
		'background'            => array( 'color' => '#fffaf4', 'attachment_id' => (int) $bg ),
		'elements'              => $el,
	);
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

/** Issued certificates of a template whose frozen copy differs from the template's current design. */
function vfc_cert_old_issued( $template_id ) {
	global $wpdb;
	$tpl = class_exists( 'PressPrimer_Certificate_Template' ) ? PressPrimer_Certificate_Template::get( $template_id ) : null;
	if ( ! $tpl || empty( $tpl->layout_json ) || ! class_exists( 'PressPrimer_Certificate_Certificate' ) ) {
		return array();
	}
	$table = PressPrimer_Certificate_Certificate::table();
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	return $wpdb->get_results( $wpdb->prepare( "SELECT id, credential_id, title, layout_schema_version, layout_snapshot_json FROM {$table} WHERE template_id = %d AND status <> 'revoked' AND layout_snapshot_json <> %s", $template_id, (string) $tpl->layout_json ) );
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
		echo '<p class="description">Apply writes the Varsity layout into this template: the Certificate of Excellence design with "Varsity by InterviewBit" under the signature line, the medal and the stamp, plus the learner\'s name, course, issue date, QR code and credential ID. The current layout is saved first so you can restore it. Certificates issued before keep their old design; new ones (and the test below) use the new one.</p>';
		$is_varsity = vfc_cert_is_varsity( $tpl );
		$applied    = get_option( 'vfc_cert_applied_' . $row['template'] );
		echo '<p><strong>Current design: </strong>' . ( $is_varsity ? '<span style="color:#008a20">Varsity design</span>' . ( $applied ? ' (applied ' . esc_html( wp_date( 'j M Y, H:i', (int) $applied ) ) . ')' : '' ) : '<span style="color:#b32d2e">old design, not yet applied</span>' ) . '</p>';
		echo '<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center">';
		$buttons = array(
			'apply'   => array( $is_varsity ? 'Re-apply Varsity design' : 'Apply Varsity design', 'button button-primary', '' ),
			'test'    => array( 'Email me a test certificate', 'button', $is_varsity ? '' : ' disabled title="Apply the design first"' ),
		);
		$old_n = $is_varsity ? count( vfc_cert_old_issued( (int) $row['template'] ) ) : 0;
		if ( $old_n ) {
			$buttons['upgrade'] = array( 'Move ' . $old_n . ' older certificate' . ( 1 === $old_n ? '' : 's' ) . ' to this design', 'button', ' onclick="return confirm(\'Their PDFs, previews and resent emails will show the Varsity design. Name, date and ID stay the same. Continue?\')"' );
		}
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

	if ( 'upgrade' === $action ) {
		if ( ! vfc_cert_is_varsity( $tpl ) ) {
			return $bad( 'Apply the Varsity design first.' );
		}
		global $wpdb;
		$rows   = vfc_cert_old_issued( $template_id );
		$backup = get_option( 'vfc_cert_snapshot_backup_' . $template_id, array() );
		$done   = 0;
		foreach ( $rows as $r ) {
			if ( ! isset( $backup[ $r->id ] ) ) { // first copy kept, so the original can always be put back
				$backup[ $r->id ] = array( 'layout' => $r->layout_snapshot_json, 'schema' => (int) $r->layout_schema_version, 'title' => $r->title );
			}
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery
			$ok_row = $wpdb->update(
				PressPrimer_Certificate_Certificate::table(),
				array( 'layout_snapshot_json' => (string) $tpl->layout_json, 'layout_schema_version' => (int) $tpl->layout_schema_version, 'title' => $tpl->title ),
				array( 'id' => (int) $r->id ),
				array( '%s', '%d', '%s' ),
				array( '%d' )
			);
			if ( false !== $ok_row ) {
				$done++;
				if ( class_exists( 'PressPrimer_Certificate_Preview_Service' ) ) {
					PressPrimer_Certificate_Preview_Service::delete( (string) $r->credential_id ); // the cached picture is redrawn on next view
				}
			}
		}
		update_option( 'vfc_cert_snapshot_backup_' . $template_id, $backup, false );
		return $ok( $done . ' older certificate' . ( 1 === $done ? '' : 's' ) . ' moved to the Varsity design. Their name, date and ID did not change. The original designs are kept in option vfc_cert_snapshot_backup_' . $template_id . '.' );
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
		) );
		remove_filter( 'option_blogname', 'vfc_cert_issuer_name' );
		if ( is_wp_error( $res ) ) {
			return $bad( 'Could not issue the test certificate: ' . $res->get_error_message() );
		}
		return $ok( 'Test certificate issued and emailed to ' . $user->user_email . '. You can also open it from Certificates → Certificates.' );
	}
	return '';
}

/**
 * Since 0.24.1: once per design change, an admin page load re-applies the Varsity design to every
 * template that already uses it and moves issued certificates to it, so certificate and verify pages
 * show the current design (no co-founder signature) without clicking the buttons. Backups are kept as
 * with the buttons. Templates still on PressPrimer's own design are left alone.
 */
add_action( 'admin_init', function () {
	$want = '0.26.2:' . substr( (string) md5_file( VFC_DIR . 'assets/img/cert-bg.jpg' ), 0, 8 );
	if ( get_option( 'vfc_cert_auto_v' ) === $want || ! current_user_can( 'manage_options' ) || wp_doing_ajax() || ! vfc_ppcert_ready() ) {
		return;
	}
	foreach ( vfc_cert_courses() as $cid => $row ) {
		$tpl = PressPrimer_Certificate_Template::get( $row['template'] );
		if ( ! vfc_cert_is_varsity( $tpl ) ) {
			continue;
		}
		try {
			vfc_cert_design_action( 'apply', $cid, $row['template'] );
			vfc_cert_design_action( 'upgrade', $cid, $row['template'] );
		} catch ( Throwable $e ) {
			return; // tried again on the next admin page
		}
	}
	update_option( 'vfc_cert_auto_v', $want, false );
}, 20 );

/**
 * A new course gets its own certificate template on import: a copy of a template already on the Varsity
 * design (so email and other settings match), published, linked to the course, with the course's
 * certificate title written in by "Apply Varsity design". Returns a line for the import log.
 */
/**
 * The course's certificate name changed on import (0.26.1): put the new name on its template (title and
 * certificate_name) and, if the template is on the Varsity design, re-apply it so the name printed on the
 * certificate changes too. Certificates already issued keep their own snapshot.
 */
function vfc_cert_rename_template( $course_id, $template_id ) {
	if ( ! vfc_ppcert_ready() || ! $template_id ) {
		return '';
	}
	$tpl = PressPrimer_Certificate_Template::get( $template_id );
	if ( ! $tpl ) {
		return 'Certificate template #' . $template_id . ' was not found, so its name was not changed.';
	}
	$name     = vfc_cert_title( $course_id );
	$settings = is_array( $tpl->settings ) ? $tpl->settings : array();
	$settings['certificate_name'] = $name;
	PressPrimer_Certificate_Template::update( $template_id, array( 'title' => $name, 'settings' => $settings ) );
	if ( vfc_cert_is_varsity( $tpl ) ) {
		vfc_cert_design_action( 'apply', $course_id, $template_id );
		return 'Certificate template #' . $template_id . ' renamed to "' . $name . '" and the Varsity design re-applied with the new name.';
	}
	return 'Certificate template #' . $template_id . ' renamed to "' . $name . '". It is not on the Varsity design, so check the course name printed on it.';
}

function vfc_cert_auto_template( $course_id ) {
	if ( ! vfc_ppcert_ready() || ! method_exists( 'PressPrimer_Certificate_Template', 'duplicate' ) ) {
		return 'Certificate template not created: PressPrimer Certificate is not active.';
	}
	$source = 0;
	foreach ( vfc_cert_courses() as $cid => $row ) {
		if ( (int) $cid !== (int) $course_id && vfc_cert_is_varsity( PressPrimer_Certificate_Template::get( $row['template'] ) ) ) {
			$source = (int) $row['template'];
			break;
		}
	}
	if ( ! $source ) {
		return 'Certificate template not created: no other course has a template on the Varsity design to copy.';
	}
	$new = PressPrimer_Certificate_Template::duplicate( $source, get_current_user_id() );
	if ( is_wp_error( $new ) ) {
		return 'Certificate template not created: ' . $new->get_error_message();
	}
	$copy     = PressPrimer_Certificate_Template::get( (int) $new );
	$settings = $copy && is_array( $copy->settings ) ? $copy->settings : array();
	$settings['certificate_name'] = vfc_cert_title( $course_id );
	PressPrimer_Certificate_Template::update( (int) $new, array( 'status' => 'published', 'title' => vfc_cert_title( $course_id ), 'settings' => $settings ) );
	update_post_meta( $course_id, '_vfc_cert_template_id', (int) $new );
	vfc_cert_design_action( 'apply', $course_id, (int) $new );
	$after = PressPrimer_Certificate_Template::get( (int) $new );
	return 'Created certificate template #' . (int) $new . ' (copy of #' . $source . ') for this course' . ( vfc_cert_is_varsity( $after ) ? ', with the Varsity design.' : '. Open Free Courses → Certificate design and click Apply Varsity design.' );
}

