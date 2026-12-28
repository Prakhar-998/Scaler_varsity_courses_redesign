<?php
/**
 * Free Courses → Import course.
 * Upload one JSON file; creates (or updates) the course, its lessons, the
 * final assessment lesson and, if PressPrimer Quiz is active, the question
 * bank and a dynamic quiz embedded in the final lesson.
 *
 * Re-importing the same course slug updates text in place and never
 * creates a second quiz.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=vfc_course', 'Import course', 'Import course', 'manage_options', 'vfc-import', 'vfc_render_import_page' );
} );

function vfc_render_import_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$report = null;
	if ( isset( $_POST['vfc_import_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['vfc_import_nonce'] ), 'vfc_import' ) ) {
		$raw     = '';
		$bundled = vfc_bundled_courses();
		$pick    = isset( $_POST['vfc_bundled'] ) ? sanitize_file_name( wp_unslash( $_POST['vfc_bundled'] ) ) : '';
		if ( ! empty( $_FILES['vfc_json']['tmp_name'] ) && is_uploaded_file( $_FILES['vfc_json']['tmp_name'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
			$raw = file_get_contents( $_FILES['vfc_json']['tmp_name'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput, WordPress.WP.AlternativeFunctions
		} elseif ( $pick && isset( $bundled[ $pick ] ) ) {
			$raw = include $bundled[ $pick ];
		}
		$data = json_decode( (string) $raw, true );
		$report = is_array( $data )
			? vfc_import_course( $data, array(
				'status'            => isset( $_POST['vfc_status'] ) ? sanitize_key( wp_unslash( $_POST['vfc_status'] ) ) : ( empty( $_POST['vfc_publish'] ) ? 'draft' : 'publish' ),
				'create_quiz'       => ! empty( $_POST['vfc_quiz'] ),
				'replace_questions' => ! empty( $_POST['vfc_replace_questions'] ),
			) )
			: new WP_Error( 'vfc_bad_json', 'That file is not valid course JSON.' );
	}
	?>
	<div class="wrap">
		<h1>Import course</h1>
		<p>Import a course that ships with the plugin, or upload a course JSON file. Lessons are created in order. Importing the same course again updates its text in place and keeps the existing quiz, unless you tick "Replace the quiz questions" below.</p>
		<?php if ( is_wp_error( $report ) ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( $report->get_error_message() ); ?></p></div>
		<?php elseif ( is_array( $report ) ) : ?>
			<div class="notice notice-success"><p><strong>Imported.</strong> <a href="<?php echo esc_url( get_permalink( $report['course_id'] ) ); ?>">View course</a> · <a href="<?php echo esc_url( get_edit_post_link( $report['course_id'] ) ); ?>">Edit course</a></p>
			<ul style="list-style:disc;margin-left:20px"><?php foreach ( $report['log'] as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul></div>
		<?php endif; ?>
		<form method="post" enctype="multipart/form-data">
			<?php wp_nonce_field( 'vfc_import', 'vfc_import_nonce' ); ?>
			<?php $bundled = vfc_bundled_courses(); ?>
			<?php if ( $bundled ) : ?>
				<p><label for="vfc_bundled"><strong>Course in this plugin version (<?php echo esc_html( VFC_VERSION ); ?>)</strong></label><br>
				<select name="vfc_bundled" id="vfc_bundled">
					<?php foreach ( $bundled as $key => $path ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $key . ' (built ' . wp_date( 'j M Y, H:i', filemtime( $path ) ) . ')' ); ?></option>
					<?php endforeach; ?>
				</select></p>
				<p><label for="vfc_json">Or upload a JSON file instead (used if you choose one)</label><br>
			<?php else : ?>
				<p>
			<?php endif; ?>
			<input type="file" name="vfc_json" id="vfc_json" accept=".json,application/json" <?php echo $bundled ? '' : 'required'; ?>></p>
			<p><label for="vfc-status">After import, the course is </label><select id="vfc-status" name="vfc_status"><option value="publish">Published (visitors can see it)</option><option value="private">Private (only logged-in admins and editors see it, at its real URLs)</option><option value="draft">Draft</option></select></p><p class="description">Use Private to check a new course on the live site first, then import again with Published to launch it.</p>
			<p><label><input type="checkbox" name="vfc_quiz" value="1" <?php checked( vfc_pp_quiz_ready() ); ?> <?php disabled( ! vfc_pp_quiz_ready() ); ?>> Create the final assessment in PressPrimer Quiz<?php echo vfc_pp_quiz_ready() ? '' : ' (PressPrimer Quiz 3.2+ not active)'; ?></label></p>
			<?php if ( vfc_pp_quiz_ready() ) : ?>
				<p><label><input type="checkbox" name="vfc_replace_questions" value="1"> Replace the quiz questions with the ones in this file</label><br>
				<span class="description">Only if the course already has a quiz. A new question bank is made and the quiz switches to it; the old bank stays, so past attempts and certificates keep working. Nothing happens if the questions haven't changed.</span></p>
			<?php endif; ?>
			<?php submit_button( 'Import course' ); ?>
		</form>
	</div>
	<?php
}

/**
 * Course files shipped inside the plugin: courses/<slug>.php, each returning
 * the course JSON as a string (PHP, so the answer key can't be read from the
 * web the way a .json file in the plugin folder could).
 *
 * @return array file name => absolute path.
 */
function vfc_bundled_courses() {
	$out = array();
	foreach ( (array) glob( VFC_DIR . 'courses/*.php' ) as $path ) {
		$out[ basename( $path ) ] = $path;
	}
	return $out;
}

/** Quick-check array → the text format the lesson field uses. */
function vfc_quick_check_text( $checks ) {
	if ( is_string( $checks ) ) {
		return $checks;
	}
	$blocks = array();
	foreach ( (array) $checks as $c ) {
		$lines = array( 'Q: ' . $c['q'] );
		foreach ( array_values( $c['options'] ) as $i => $o ) {
			$lines[] = ( (int) $c['correct'] === $i ? '* ' : '- ' ) . $o;
		}
		if ( ! empty( $c['why'] ) ) {
			$lines[] = '> ' . $c['why'];
		}
		$blocks[] = implode( "\n", $lines );
	}
	return implode( "\n\n", $blocks );
}

function vfc_upsert_post( $type, $slug, $fields, $find_meta = array(), $old_slugs = array() ) {
	$q = array( 'post_type' => $type, 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1 );
	if ( $find_meta ) {
		$q['meta_query'] = array( array( 'key' => key( $find_meta ), 'value' => (string) current( $find_meta ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	}
	$found = get_posts( $q );
	if ( ! $found && $old_slugs ) { // renamed course: update the existing post (its old URL then 301s, see post-types.php)
		unset( $q['name'] );
		$q['post_name__in'] = array_map( 'sanitize_title', (array) $old_slugs );
		$found = get_posts( $q );
		if ( $found ) {
			$prev = $found[0]->post_name;
			if ( ! in_array( $prev, (array) get_post_meta( $found[0]->ID, '_wp_old_slug' ), true ) ) {
				add_post_meta( $found[0]->ID, '_wp_old_slug', $prev );
			}
		}
	}
	$post  = array_merge( array( 'post_type' => $type, 'post_name' => $slug ), $fields );
	if ( $find_meta ) {
		$post['meta_input'] = array( key( $find_meta ) => (string) current( $find_meta ) );
	}
	if ( $found ) {
		$post['ID'] = $found[0]->ID;
		return array( wp_update_post( wp_slash( $post ), true ), false );
	}
	$id = wp_insert_post( wp_slash( $post ), true );
	// New lessons: keep the clean slug if it is free within this course (WP checks site-wide on insert).
	if ( ! is_wp_error( $id ) && 'vfc_lesson' === $type && $find_meta && get_post_field( 'post_name', $id ) !== $slug ) {
		$clash = get_posts( array( 'post_type' => $type, 'name' => $slug, 'post_status' => 'any', 'numberposts' => 1, 'fields' => 'ids', 'post__not_in' => array( $id ), 'meta_query' => $q['meta_query'] ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( ! $clash ) {
			global $wpdb;
			$wpdb->update( $wpdb->posts, array( 'post_name' => $slug ), array( 'ID' => $id ) );
			clean_post_cache( $id );
		}
	}
	return array( $id, true );
}

function vfc_set_seo( $post_id, $seo ) {
	if ( ! empty( $seo['title'] ) ) {
		update_post_meta( $post_id, '_yoast_wpseo_title', sanitize_text_field( $seo['title'] ) );
	}
	if ( ! empty( $seo['description'] ) ) {
		update_post_meta( $post_id, '_yoast_wpseo_metadesc', sanitize_text_field( $seo['description'] ) );
	}
	if ( ! empty( $seo['focus_keyword'] ) ) {
		update_post_meta( $post_id, '_yoast_wpseo_focuskw', sanitize_text_field( $seo['focus_keyword'] ) );
	}
}

/**
 * @return array|WP_Error { course_id, log[] }
 */
function vfc_import_course( array $d, array $opts ) {
	$log    = array();
	$status = in_array( $opts['status'], array( 'publish', 'private' ), true ) ? $opts['status'] : 'draft';
	$c      = $d['course'] ?? array();
	if ( empty( $c['title'] ) || empty( $c['slug'] ) || empty( $d['modules'] ) ) {
		return new WP_Error( 'vfc_bad_course', 'The file needs course.title, course.slug and at least one module.' );
	}
	$author = get_current_user_id();

	list( $cid, $new ) = vfc_upsert_post( 'vfc_course', sanitize_title( $c['slug'] ), array(
		'post_title'   => sanitize_text_field( $c['title'] ),
		'post_excerpt' => sanitize_textarea_field( $c['excerpt'] ?? '' ),
		'post_content' => wp_kses_post( $c['content'] ?? '' ),
		'post_status'  => $status,
		'post_author'  => $author,
		'menu_order'   => absint( $c['order'] ?? 0 ),
	), array(), isset( $c['old_slugs'] ) ? (array) $c['old_slugs'] : array() );
	if ( is_wp_error( $cid ) ) {
		return $cid;
	}
	$log[] = ( $new ? 'Created' : 'Updated' ) . ' course: ' . $c['title'];
	$old_cert_title = $new ? '' : vfc_cert_title( $cid );
	foreach ( array( 'card_title', 'coming_name', 'level', 'duration', 'format', 'badge', 'programme_label', 'programme_title', 'programme_org', 'programme_org_sub', 'programme_monogram', 'programme_badge', 'programme_hook', 'cert_title', 'category', 'card_art' ) as $k ) {
		if ( isset( $c[ $k ] ) ) {
			update_post_meta( $cid, '_vfc_' . $k, sanitize_text_field( $c[ $k ] ) );
		}
	}
	if ( isset( $c['programme_url'] ) ) {
		update_post_meta( $cid, '_vfc_programme_url', esc_url_raw( $c['programme_url'] ) );
	}
	foreach ( array( 'outcomes', 'programme_stats' ) as $k ) {
		if ( isset( $c[ $k ] ) ) {
			update_post_meta( $cid, '_vfc_' . $k, sanitize_textarea_field( implode( "\n", (array) $c[ $k ] ) ) );
		}
	}
	if ( isset( $c['programme_points'] ) ) {
		update_post_meta( $cid, '_vfc_programme_points', sanitize_textarea_field( implode( "\n", (array) $c['programme_points'] ) ) );
	}
	if ( isset( $c['skills'] ) ) {
		update_post_meta( $cid, '_vfc_skills', sanitize_textarea_field( implode( "\n", (array) $c['skills'] ) ) );
	}
	vfc_set_seo( $cid, $c['seo'] ?? array() );

	$order = 0;
	foreach ( $d['modules'] as $mi => $m ) {
		foreach ( (array) ( $m['lessons'] ?? array() ) as $l ) {
			$order++;
			if ( empty( $l['title'] ) || empty( $l['slug'] ) ) {
				continue;
			}
			list( $lid, $lnew ) = vfc_upsert_post( 'vfc_lesson', sanitize_title( $l['slug'] ), array(
				'post_title'   => sanitize_text_field( $l['title'] ),
				'post_excerpt' => sanitize_textarea_field( $l['summary'] ?? '' ),
				'post_content' => wp_kses_post( $l['content'] ?? '' ),
				'post_status'  => $status,
				'post_author'  => $author,
			), array( '_vfc_course' => $cid ) );
			if ( is_wp_error( $lid ) ) {
				$log[] = 'Lesson failed: ' . $l['title'] . ' (' . $lid->get_error_message() . ')';
				continue;
			}
			$meta = array(
				'course'       => (string) $cid,
				'module_no'    => (string) ( $mi + 1 ),
				'module_title' => sanitize_text_field( $m['title'] ?? '' ),
				'order'        => (string) $order,
				'read_time'    => sanitize_text_field( $l['read_time'] ?? '' ),
				'summary'      => sanitize_textarea_field( $l['summary'] ?? '' ),
				'media_url'    => esc_url_raw( $l['media_url'] ?? '' ),
				'quick_check'  => sanitize_textarea_field( vfc_quick_check_text( $l['quick_check'] ?? '' ) ),
			);
			foreach ( $meta as $k => $v ) {
				'' === $v ? delete_post_meta( $lid, '_vfc_' . $k ) : update_post_meta( $lid, '_vfc_' . $k, $v );
			}
			delete_post_meta( $lid, '_vfc_is_final' );
			vfc_set_seo( $lid, $l['seo'] ?? array() );
			$log[] = ( $lnew ? 'Created' : 'Updated' ) . ' lesson ' . $order . ': ' . $l['title'];
		}
	}

	// Final assessment lesson + PressPrimer quiz.
	$f = $d['final'] ?? null;
	if ( $f && ! empty( $f['slug'] ) ) {
		$quiz_id = absint( vfc_meta( $cid, 'ppq_quiz_id' ) );
		if ( ! $quiz_id && ! empty( $opts['create_quiz'] ) && ! empty( $f['quiz']['questions'] ) ) {
			$res = vfc_pp_create_assessment( $f['quiz']['title'] ?? ( $c['title'] . ' final assessment' ), $f['quiz']['questions'], $f['quiz'] );
			if ( is_wp_error( $res ) ) {
				$log[] = 'Quiz not created: ' . $res->get_error_message();
			} else {
				$quiz_id = $res;
				update_post_meta( $cid, '_vfc_ppq_quiz_id', (string) $quiz_id );
				update_post_meta( $cid, '_vfc_ppq_questions_hash', vfc_pp_questions_hash( $f['quiz']['questions'] ) );
				$log[] = 'Created PressPrimer quiz #' . $quiz_id . ' with ' . count( $f['quiz']['questions'] ) . ' questions in its bank (' . min( count( $f['quiz']['questions'] ), (int) ( $f['quiz']['question_count'] ?? 20 ) ) . ' per attempt).';
			}
		} elseif ( $quiz_id && ! empty( $opts['replace_questions'] ) && ! empty( $f['quiz']['questions'] ) ) {
			$hash = vfc_pp_questions_hash( $f['quiz']['questions'] );
			if ( vfc_meta( $cid, 'ppq_questions_hash' ) === $hash ) {
				$log[] = 'Quiz #' . $quiz_id . ' already has these questions. Nothing changed.';
			} else {
				$res = vfc_pp_replace_questions( $quiz_id, $f['quiz']['title'] ?? ( $c['title'] . ' final assessment' ), $f['quiz']['questions'], $f['quiz'] );
				if ( is_wp_error( $res ) ) {
					$log[] = 'Quiz questions not replaced: ' . $res->get_error_message();
				} else {
					list( $new_bank, $made, $old_bank ) = $res;
					update_post_meta( $cid, '_vfc_ppq_questions_hash', $hash );
					$log[] = 'Quiz #' . $quiz_id . ' now uses question bank #' . $new_bank . ' (' . $made . ' questions, ' . min( $made, (int) ( $f['quiz']['question_count'] ?? 20 ) ) . ' per attempt).'
						. ( $old_bank ? ' The old bank #' . $old_bank . ' is untouched; delete it in PressPrimer once you are happy.' : '' );
				}
			}
		} elseif ( $quiz_id ) {
			$log[] = 'Kept existing PressPrimer quiz #' . $quiz_id . ' and its questions.';
		}
		$content = wp_kses_post( $f['content'] ?? '' );
		if ( $quiz_id ) {
			$content .= "\n<!-- wp:shortcode -->\n[pressprimer_quiz id=\"" . $quiz_id . "\"]\n<!-- /wp:shortcode -->";
		}
		list( $fid, $fnew ) = vfc_upsert_post( 'vfc_lesson', sanitize_title( $f['slug'] ), array(
			'post_title'   => sanitize_text_field( $f['title'] ?? 'Final assessment' ),
			'post_content' => $content,
			'post_status'  => $status,
			'post_author'  => $author,
		), array( '_vfc_course' => $cid ) );
		if ( ! is_wp_error( $fid ) ) {
			update_post_meta( $fid, '_vfc_course', (string) $cid );
			update_post_meta( $fid, '_vfc_is_final', '1' );
			update_post_meta( $fid, '_vfc_order', '999' );
			update_post_meta( $fid, '_vfc_summary', sanitize_textarea_field( $f['summary'] ?? '' ) );
			update_post_meta( $fid, '_vfc_read_time', sanitize_text_field( $f['read_time'] ?? '' ) );
			vfc_set_seo( $fid, $f['seo'] ?? array() );
			$log[] = ( $fnew ? 'Created' : 'Updated' ) . ' final assessment page.';
		}
	}
	if ( ! vfc_meta( $cid, 'cert_template_id' ) && function_exists( 'vfc_cert_auto_template' ) ) {
		$log[] = vfc_cert_auto_template( $cid );
	} elseif ( '' !== $old_cert_title && $old_cert_title !== vfc_cert_title( $cid ) && function_exists( 'vfc_cert_rename_template' ) ) {
		$log[] = vfc_cert_rename_template( $cid, (int) vfc_meta( $cid, 'cert_template_id' ) );
	}
	if ( ! vfc_meta( $cid, 'cert_template_id' ) ) {
		$log[] = 'Next: design and publish a certificate template, then put its ID in the course\'s "Certificate template ID" field.';
	}
	flush_rewrite_rules( false );
	return array( 'course_id' => $cid, 'log' => $log );
}
