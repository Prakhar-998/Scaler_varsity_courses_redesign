<?php
/**
 * Course and lesson fields (meta boxes; work in the block editor too).
 */

defined( 'ABSPATH' ) || exit;

function vfc_course_fields() {
	return array(
		'level'           => array( 'Level', 'text', 'e.g. Beginner' ),
		'duration'        => array( 'Reading time', 'text', 'e.g. ~6 hours' ),
		'format'          => array( 'Format', 'text', 'e.g. Text + video + quizzes' ),
		'skills'          => array( 'Skills you\'ll gain', 'textarea', 'One per line (shown as chips)' ),
		'outcomes'        => array( 'What you\'ll learn', 'textarea', 'One outcome per line, shown in a box above the course text' ),
		'cert_title'      => array( 'Course name on the certificate', 'text', 'e.g. Agentic AI Fundamentals: Build Your First AI Agent (falls back to the course title)' ),
		'card_title'      => array( 'Name on the course card', 'text', 'Short name on the free courses page, e.g. Prompt Engineering Fundamentals (falls back to the title without "Free" and "with Certificate")' ),
		'coming_name'     => array( 'Replaces coming soon card', 'text', 'Name of a coming soon card this course replaces, if it differs from the course names (optional)' ),
		'badge'           => array( 'Card badge', 'text', 'e.g. NEW (optional)' ),
		'category'        => array( 'Category', 'text', 'Shown on the card and used by the filter chips on the free courses page, e.g. Agentic AI' ),
		'card_art'        => array( 'Card picture', 'text', 'agentic, fde or default (pictures in assets/img/card-art). Empty: picked from the course slug.' ),
		'programme_url'   => array( 'Programme link', 'url', 'Paid programme this course leads to (with UTMs)' ),
		'programme_label' => array( 'Programme link text', 'text', 'e.g. Explore the IIT Delhi FDE programme' ),
		'programme_title' => array( 'Programme name', 'text', 'Shown on the programme card, e.g. Advanced Certification in AI' ),
		'programme_org'   => array( 'Programme by', 'text', 'e.g. IIT Delhi' ),
		'programme_org_sub' => array( 'Programme by (second line)', 'text', 'e.g. Continuing Education Programme' ),
		'programme_monogram' => array( 'Programme monogram', 'text', 'Short letters in the round badge, e.g. IITD' ),
		'programme_stats' => array( 'Programme facts (card)', 'textarea', 'Up to 4 lines as value|label, e.g. 6|Months, online live' ),
		'programme_badge' => array( 'Programme tag', 'text', 'Short tag on the programme card, e.g. Admissions open (leave empty to hide)' ),
		'programme_hook'  => array( 'Programme pitch', 'text', 'One sentence shown under each lesson, e.g. Learn it live from IIT Delhi faculty' ),
		'programme_points'=> array( 'Programme highlights', 'textarea', 'One per line, 3–5 short facts from the programme page' ),
		'ppq_quiz_id'     => array( 'PressPrimer quiz ID', 'number', 'Final assessment quiz (PressPrimer Quiz → Quizzes, ID column). Filled automatically by the importer.' ),
		'cert_template_id'=> array( 'Certificate template ID', 'number', 'Published template in Certificates → Templates. Passing the quiz issues this certificate by email, no login needed.' ),
	);
}

function vfc_lesson_fields() {
	return array(
		'course'       => array( 'Course', 'course', '' ),
		'module_no'    => array( 'Module number', 'number', 'e.g. 1' ),
		'module_title' => array( 'Module title', 'text', 'Same text for every lesson in the module' ),
		'order'        => array( 'Lesson order', 'number', 'Position across the whole course: 1, 2, 3…' ),
		'read_time'    => array( 'Read time', 'text', 'e.g. 7 min read' ),
		'summary'      => array( '"In this lesson" summary', 'textarea', '1–3 sentences shown in a box above the lesson' ),
		'media_url'    => array( 'Video / media URL', 'url', 'YouTube, Vimeo, Bunny, Google Drive preview or .mp4 link. Shown only after the form.' ),
		'is_final'     => array( 'Final assessment', 'checkbox', 'This lesson is the final assessment (put the PressPrimer Quiz block in its content)' ),
		'quick_check'  => array( 'Quick check', 'textarea', "Q: Question?\n- wrong answer\n* right answer\n> Why it is right\n\n(blank line between questions)" ),
	);
}

function vfc_meta( $post_id, $key ) {
	return get_post_meta( $post_id, '_vfc_' . $key, true );
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'vfc_course_box', 'Course details', function ( $post ) {
		vfc_render_fields( $post, vfc_course_fields() );
	}, 'vfc_course', 'normal', 'high' );

	add_meta_box( 'vfc_lesson_box', 'Lesson details', function ( $post ) {
		vfc_render_fields( $post, vfc_lesson_fields() );
	}, 'vfc_lesson', 'normal', 'high' );
} );

function vfc_render_fields( $post, $fields ) {
	wp_nonce_field( 'vfc_save_meta', 'vfc_meta_nonce' );
	echo '<table class="form-table" role="presentation">';
	foreach ( $fields as $key => $def ) {
		list( $label, $type, $help ) = $def;
		$name = 'vfc_meta[' . $key . ']';
		$val  = vfc_meta( $post->ID, $key );
		echo '<tr><th scope="row"><label for="vfc-' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th><td>';
		switch ( $type ) {
			case 'textarea':
				echo '<textarea id="vfc-' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" rows="' . ( 'quick_check' === $key ? 10 : 3 ) . '" class="large-text" placeholder="' . esc_attr( $help ) . '">' . esc_textarea( $val ) . '</textarea>';
				break;
			case 'checkbox':
				echo '<label><input id="vfc-' . esc_attr( $key ) . '" type="checkbox" name="' . esc_attr( $name ) . '" value="1" ' . checked( $val, '1', false ) . '> ' . esc_html( $help ) . '</label>';
				$help = '';
				break;
			case 'course':
				$courses = get_posts( array( 'post_type' => 'vfc_course', 'post_status' => array( 'publish', 'draft', 'private', 'pending', 'future' ), 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
				echo '<select id="vfc-course" name="' . esc_attr( $name ) . '"><option value="">— Select course —</option>';
				foreach ( $courses as $c ) {
					echo '<option value="' . esc_attr( $c->ID ) . '" ' . selected( (int) $val, $c->ID, false ) . '>' . esc_html( $c->post_title ) . '</option>';
				}
				echo '</select>';
				break;
			default:
				echo '<input id="vfc-' . esc_attr( $key ) . '" type="' . esc_attr( $type ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" class="' . ( 'number' === $type ? 'small-text' : 'regular-text' ) . '">';
		}
		if ( $help && 'textarea' !== $type ) {
			echo '<p class="description">' . esc_html( $help ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! in_array( $post->post_type, array( 'vfc_course', 'vfc_lesson' ), true ) ) {
		return;
	}
	if ( ! isset( $_POST['vfc_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['vfc_meta_nonce'] ), 'vfc_save_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$fields = 'vfc_course' === $post->post_type ? vfc_course_fields() : vfc_lesson_fields();
	$in     = isset( $_POST['vfc_meta'] ) ? (array) wp_unslash( $_POST['vfc_meta'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per type below.

	foreach ( $fields as $key => $def ) {
		$type = $def[1];
		$raw  = $in[ $key ] ?? '';
		switch ( $type ) {
			case 'textarea':
				$v = sanitize_textarea_field( $raw );
				break;
			case 'url':
				$v = esc_url_raw( trim( $raw ) );
				break;
			case 'number':
			case 'course':
				$v = '' === $raw ? '' : (string) absint( $raw );
				break;
			case 'checkbox':
				$v = empty( $raw ) ? '' : '1';
				break;
			default:
				$v = sanitize_text_field( $raw );
		}
		if ( '' === $v ) {
			delete_post_meta( $post_id, '_vfc_' . $key );
		} else {
			update_post_meta( $post_id, '_vfc_' . $key, $v );
		}
	}
}, 10, 2 );

/* Lesson list columns: course, module, order. */
add_filter( 'manage_vfc_lesson_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['vfc_course'] = 'Course';
			$new['vfc_module'] = 'Module';
			$new['vfc_order']  = 'Order';
		}
	}
	return $new;
} );

add_action( 'manage_vfc_lesson_posts_custom_column', function ( $col, $post_id ) {
	if ( 'vfc_course' === $col ) {
		$c = vfc_lesson_course( $post_id );
		echo $c ? esc_html( $c->post_title ) : '<em>None</em>';
	} elseif ( 'vfc_module' === $col ) {
		echo esc_html( trim( vfc_meta( $post_id, 'module_no' ) . ' ' . vfc_meta( $post_id, 'module_title' ) ) );
		if ( vfc_meta( $post_id, 'is_final' ) ) {
			echo ' <strong>(Final)</strong>';
		}
	} elseif ( 'vfc_order' === $col ) {
		echo esc_html( vfc_meta( $post_id, 'order' ) );
	}
}, 10, 2 );
