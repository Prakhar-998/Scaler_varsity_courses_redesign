<?php
/**
 * Data helpers used by the templates.
 */

defined( 'ABSPATH' ) || exit;

/** Course post a lesson belongs to, or null. */
function vfc_lesson_course( $lesson_id ) {
	$cid = (int) vfc_meta( $lesson_id, 'course' );
	if ( ! $cid ) {
		return null;
	}
	$c = get_post( $cid );
	return ( $c && 'vfc_course' === $c->post_type ) ? $c : null;
}

/** Published lessons of a course, in course order (final assessment last). */
function vfc_course_lessons( $course_id ) {
	static $cache = array();
	if ( isset( $cache[ $course_id ] ) ) {
		return $cache[ $course_id ];
	}
	$lessons = get_posts( array(
		'post_type'      => 'vfc_lesson',
		'post_status'    => 'publish',
		'posts_per_page' => 500,
		'meta_key'       => '_vfc_course', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'     => (string) $course_id, // phpcs:ignore WordPress.DB.SlowDBQuery
		'no_found_rows'  => true,
	) );
	usort( $lessons, function ( $a, $b ) {
		$fa = (int) (bool) vfc_meta( $a->ID, 'is_final' );
		$fb = (int) (bool) vfc_meta( $b->ID, 'is_final' );
		if ( $fa !== $fb ) {
			return $fa - $fb;
		}
		$oa = (int) vfc_meta( $a->ID, 'order' );
		$ob = (int) vfc_meta( $b->ID, 'order' );
		return $oa === $ob ? strcmp( $a->post_title, $b->post_title ) : $oa - $ob;
	} );
	return $cache[ $course_id ] = $lessons;
}

/** Lessons grouped by module: [ ['no'=>1,'title'=>'…','lessons'=>[…]], … ] */
function vfc_course_modules( $course_id ) {
	$mods = array();
	foreach ( vfc_course_lessons( $course_id ) as $l ) {
		if ( vfc_meta( $l->ID, 'is_final' ) ) {
			continue;
		}
		$no = (int) vfc_meta( $l->ID, 'module_no' );
		if ( ! isset( $mods[ $no ] ) ) {
			$mods[ $no ] = array( 'no' => $no, 'title' => vfc_meta( $l->ID, 'module_title' ), 'lessons' => array() );
		}
		$mods[ $no ]['lessons'][] = $l;
	}
	ksort( $mods );
	return array_values( $mods );
}

function vfc_final_lesson( $course_id ) {
	foreach ( vfc_course_lessons( $course_id ) as $l ) {
		if ( vfc_meta( $l->ID, 'is_final' ) ) {
			return $l;
		}
	}
	return null;
}

function vfc_first_lesson( $course_id ) {
	$all = vfc_course_lessons( $course_id );
	return $all ? $all[0] : null;
}

/** Counts for cards/stats. */
function vfc_course_counts( $course_id ) {
	$mods = vfc_course_modules( $course_id );
	$n    = 0;
	foreach ( $mods as $m ) {
		$n += count( $m['lessons'] );
	}
	return array( 'modules' => count( $mods ), 'lessons' => $n );
}

function vfc_programme_link( $course_id ) {
	$url   = vfc_meta( $course_id, 'programme_url' );
	$label = vfc_meta( $course_id, 'programme_label' );
	if ( ! $url ) {
		$url   = vfc_opt( 'programme_url' );
		$label = $label ? $label : vfc_opt( 'programme_label' );
	}
	if ( ! $url ) {
		return null;
	}
	$points = array_filter( array_map( 'trim', explode( "\n", (string) vfc_meta( $course_id, 'programme_points' ) ) ) );
	return array(
		'url'    => $url,
		'label'  => $label ? $label : 'Explore the programme',
		'title'  => (string) vfc_meta( $course_id, 'programme_title' ),
		'org'    => (string) vfc_meta( $course_id, 'programme_org' ),
		'badge'  => (string) vfc_meta( $course_id, 'programme_badge' ),
		'hook'   => (string) vfc_meta( $course_id, 'programme_hook' ),
		'points' => array_slice( array_values( $points ), 0, 5 ),
	);
}

/**
 * The paid-programme card in the lesson sidebar: the strongest call to action
 * on a lesson, so it is an ember card with the programme's facts and a button.
 * Works without details too (title falls back to the link text).
 */
function vfc_programme_card( $prog, $where ) {
	if ( ! $prog ) {
		return '';
	}
	$arrow = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
	$tick  = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M3 8.5l3.2 3.2L13 4.8" fill="none" stroke="currentColor" stroke-width="2.2"/></svg>';
	$title = $prog['title'] ? $prog['title'] : $prog['label'];
	ob_start();
	?>
	<div class="vfc-prog-card">
		<div class="vfc-prog-top">
			<span class="vfc-prog-org"><?php echo esc_html( $prog['org'] ? $prog['org'] : 'Going further' ); ?></span>
			<?php if ( $prog['badge'] ) : ?><span class="vfc-prog-badge"><?php echo esc_html( $prog['badge'] ); ?></span><?php endif; ?>
		</div>
		<p class="vfc-prog-title"><?php echo esc_html( $title ); ?></p>
		<?php if ( $prog['points'] ) : ?>
			<ul class="vfc-prog-points">
				<?php foreach ( array_slice( $prog['points'], 0, 4 ) as $pt ) : ?><li><?php echo $tick; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?><span><?php echo esc_html( $pt ); ?></span></li><?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="vfc-btn vfc-btn-block vfc-btn-light" href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click" data-vfc-where="<?php echo esc_attr( $where ); ?>">See the programme<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
	</div>
	<?php
	return ob_get_clean();
}

/**
 * Slim programme pitch at the end of a lesson, above the pager: reaches
 * readers who finish (and mobile, where the sidebar sits far below).
 */
function vfc_programme_strip( $prog ) {
	if ( ! $prog ) {
		return '';
	}
	$hook = $prog['hook'] ? $prog['hook'] : 'Want to go further? Learn this live in a full programme.';
	ob_start();
	?>
	<aside class="vfc-prog-strip vfc-after-gate" aria-label="Programme">
		<div>
			<p class="vfc-prog-strip-over"><?php echo esc_html( $prog['org'] ? $prog['org'] : 'Going further' ); ?><?php if ( $prog['badge'] ) : ?> · <?php echo esc_html( $prog['badge'] ); ?><?php endif; ?></p>
			<p class="vfc-prog-strip-hook"><?php echo esc_html( $hook ); ?></p>
		</div>
		<a class="vfc-btn" href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click" data-vfc-where="lesson_end">See the programme<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg></a>
	</aside>
	<?php
	return ob_get_clean();
}

function vfc_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/** Embed HTML for a lesson's external media (video lives off WordPress). */
function vfc_media_html( $url ) {
	if ( ! $url ) {
		return '';
	}
	if ( preg_match( '/\.(mp4|webm|m4v)(\?|$)/i', $url ) ) {
		return '<video controls preload="none" playsinline src="' . esc_url( $url ) . '"></video>';
	}
	// YouTube / Vimeo: build the embed URL directly (no remote oEmbed call, works behind caches).
	if ( preg_match( '#(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})#', $url, $m ) ) {
		return '<iframe src="' . esc_url( 'https://www.youtube-nocookie.com/embed/' . $m[1] . '?rel=0' ) . '" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen title="Lesson video"></iframe>';
	}
	if ( preg_match( '#vimeo\.com/(?:video/)?(\d+)(?:/([a-f0-9]+))?#', $url, $m ) ) {
		$src = 'https://player.vimeo.com/video/' . $m[1] . ( ! empty( $m[2] ) ? '?h=' . $m[2] : '' );
		return '<iframe src="' . esc_url( $src ) . '" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Lesson video"></iframe>';
	}
	$oembed = wp_oembed_get( $url );
	if ( $oembed ) {
		return $oembed;
	}
	// Google Drive "view" links → embeddable preview.
	if ( preg_match( '#drive\.google\.com/file/d/([^/]+)#', $url, $m ) ) {
		$url = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
	}
	return '<iframe src="' . esc_url( $url ) . '" loading="lazy" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen title="Lesson video"></iframe>';
}

/**
 * Parse the quick-check text into questions.
 * Format per question (blank line between questions):
 *   Q: question
 *   - wrong option
 *   * correct option
 *   > explanation
 */
function vfc_parse_quick_check( $text ) {
	$out = array();
	foreach ( preg_split( '/\n\s*\n/', str_replace( "\r", '', (string) $text ) ) as $block ) {
		$q = array( 'q' => '', 'opts' => array(), 'why' => '' );
		foreach ( explode( "\n", trim( $block ) ) as $line ) {
			$line = trim( $line );
			if ( preg_match( '/^Q:\s*(.+)$/i', $line, $m ) ) {
				$q['q'] = $m[1];
			} elseif ( preg_match( '/^([*-])\s*(.+)$/', $line, $m ) ) {
				$q['opts'][] = array( 't' => $m[2], 'ok' => '*' === $m[1] );
			} elseif ( preg_match( '/^>\s*(.+)$/', $line, $m ) ) {
				$q['why'] .= ( $q['why'] ? ' ' : '' ) . $m[1];
			}
		}
		if ( $q['q'] && count( $q['opts'] ) > 1 ) {
			$out[] = $q;
		}
	}
	return $out;
}
