<?php
/**
 * Data helpers used by the templates.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hub FAQ from Settings: "Q: ..." / "A: ..." blocks separated by blank lines.
 *
 * @return array[] Each array( 'q' => string, 'a' => string ).
 */
function vfc_hub_faqs() {
	$out = array();
	foreach ( preg_split( '/\R\s*\R/', trim( (string) vfc_opt( 'hub_faq' ) ) ) as $block ) {
		$q = '';
		$a = array();
		foreach ( preg_split( '/\R/', trim( $block ) ) as $line ) {
			$line = trim( $line );
			if ( '' === $q && preg_match( '/^Q:\s*(.+)$/i', $line, $m ) ) {
				$q = $m[1];
			} elseif ( '' !== $q && '' !== $line ) {
				$a[] = preg_replace( '/^A:\s*/i', '', $line );
			}
		}
		if ( '' !== $q && $a ) {
			$out[] = array( 'q' => $q, 'a' => implode( ' ', $a ) );
		}
	}
	return $out;
}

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
		// A Private course (being checked before launch) shows its private lessons to admins and editors.
		'post_status'    => current_user_can( 'read_private_posts' ) ? array( 'publish', 'private' ) : 'publish',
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

/** Course title without "Free … with Certificate", for the hub card (the card already says both). */
function vfc_short_title( $course_id ) {
	$card = trim( (string) vfc_meta( $course_id, 'card_title' ) );
	if ( '' !== $card ) {
		return $card; // since 0.26.1: the listing name set in course.json
	}
	$t = get_the_title( $course_id );
	$s = preg_replace( array( '/^Free\s+/i', '/\s+with\s+(?:a\s+)?(?:free\s+)?certificate.*$/i' ), '', $t );
	return '' !== trim( $s ) ? $s : $t;
}

/** Category on the hub card and filter chips. */
function vfc_course_category( $course_id ) {
	$cat = vfc_meta( $course_id, 'category' );
	if ( '' !== $cat ) {
		return $cat;
	}
	$slug = get_post_field( 'post_name', $course_id );
	if ( false !== strpos( $slug, 'forward-deployed' ) ) {
		return 'AI Engineering';
	}
	return false !== strpos( $slug, 'agentic' ) ? 'Agentic AI' : 'AI';
}

/** Coming soon cards from Settings: [ [ title, category, art key ], ... ], minus any that are already real courses. */
/**
 * Coming soon cards: "Name | Category | picture | description" per line.
 * Old built-in lists (0.19.0 to 0.21.8) are swapped for the current one once,
 * so a site that never edited the list gets the new cards without a Settings change.
 */
add_action( 'init', function () {
	if ( get_option( 'vfc_coming_v' ) === '0.23.2' ) {
		return;
	}
	$o   = get_option( 'vfc_settings', array() );
	$cur = isset( $o['hub_coming'] ) ? trim( str_replace( "\r", '', (string) $o['hub_coming'] ) ) : '';
	$old = array(
		'',
		'Forward Deployed Engineering | AI Engineering | fde',
		"Forward Deployed Engineering | AI Engineering | fde\nGenerative AI and Prompt Engineering | Generative AI | genai\nMachine Learning Foundations | Machine Learning | ml\nAI Product Management | Product Management | product\nPython for Data Science | Data Science | data\nAI for Marketing and Growth | AI for Business | marketing\nAI for Operations and Process Automation | AI for Business | ops",
		"Forward Deployed Engineering | AI Engineering | fde\nAI for Business Analysts | AI for Business | data\nAI Evals for Everyone | AI Engineering | ml\nAI Product Management | Product Management | product\nAI Automation | AI for Business | ops",
	);
	if ( is_array( $o ) && in_array( $cur, $old, true ) ) {
		$o['hub_coming'] = vfc_defaults()['hub_coming'];
		update_option( 'vfc_settings', $o );
	}
	update_option( 'vfc_coming_v', '0.23.2', false );
}, 5 );

function vfc_hub_coming( array $real_titles = array() ) {
	$real = array_map( 'strtolower', $real_titles );
	$out  = array();
	// A list saved before 0.22.0 (FDE only, or an old built-in list) is ignored and the current built-in
	// list is used, so the 8 coming soon cards show without editing Settings. A list typed by hand is kept.
	$saved = trim( str_replace( "\r", '', (string) vfc_opt( 'hub_coming' ) ) );
	$keys  = array_map( function ( $l ) { return strtolower( trim( explode( '|', $l )[0] ) ); }, vfc_lines( $saved ) );
	$old   = array( array(), array( 'forward deployed engineering' ),
		array( 'forward deployed engineering', 'generative ai and prompt engineering', 'machine learning foundations', 'ai product management', 'python for data science', 'ai for marketing and growth', 'ai for operations and process automation' ),
		array( 'forward deployed engineering', 'ai for business analysts', 'ai evals for everyone', 'ai product management', 'ai automation' ) );
	if ( in_array( $keys, $old, true ) ) {
		$saved = vfc_defaults()['hub_coming'];
	}
	foreach ( vfc_lines( $saved ) as $line ) {
		$p = array_map( 'trim', explode( '|', $line ) );
		if ( '' === $p[0] ) {
			continue;
		}
		// Hidden once a published course carries the card's name inside its title or certificate title
		// ("Forward Deployed Engineering" in "Introduction to AI Forward Deployed Engineering").
		$name = strtolower( $p[0] );
		foreach ( $real as $r ) {
			if ( '' !== $r && false !== strpos( $r, $name ) ) {
				continue 2;
			}
		}
		$out[] = array( $p[0], isset( $p[1] ) && '' !== $p[1] ? $p[1] : 'More courses', sanitize_key( $p[2] ?? 'default' ), $p[3] ?? '' );
	}
	return $out;
}

/** URL of a card picture by its key: assets/img/card-art/<key>.jpg (0.23.0 illustrations), else <key>.svg, else default. */
function vfc_card_art_src( $key ) {
	$key = sanitize_key( $key );
	foreach ( array( $key . '.jpg', $key . '.svg', 'default.svg' ) as $f ) {
		if ( '' !== $key && file_exists( VFC_DIR . 'assets/img/card-art/' . $f ) || 'default.svg' === $f ) {
			return vfc_asset_url( 'img/card-art/' . $f ); // renamed copy, so CloudFront never serves an old picture
		}
	}
}
/** URL of the banner picture on the hub card (assets/img/card-art/<key>.svg). */
function vfc_card_art_url( $course_id ) {
	$key  = sanitize_key( vfc_meta( $course_id, 'card_art' ) );
	$slug = get_post_field( 'post_name', $course_id );
	if ( '' === $key ) {
		$key = false !== strpos( $slug, 'forward-deployed' ) ? 'fde' : ( false !== strpos( $slug, 'agentic' ) ? 'agentic' : 'default' );
	}
	return vfc_card_art_src( $key );
}

/** Number in the course's reading time, e.g. "~2 hours" gives "2". */
function vfc_course_hours( $course_id ) {
	return preg_match( '/(\d+(?:\.\d+)?)/', vfc_meta( $course_id, 'duration' ), $m ) ? $m[1] : '';
}

/** A lesson's H2 headings (its chapters), leaving out FAQs, exercises and wrap-ups. */
function vfc_lesson_chapters( $lesson_id ) {
	preg_match_all( '#<h2\b[^>]*>(.*?)</h2>#is', (string) get_post_field( 'post_content', $lesson_id ), $m );
	$out = array();
	foreach ( $m[1] as $h ) {
		$h = trim( wp_strip_all_tags( html_entity_decode( $h, ENT_QUOTES, 'UTF-8' ) ) );
		if ( '' === $h || preg_match( '/^(faqs?|frequently|try this|quick check|key takeaways|summary|recap|what.s next|before you start|make it better)/i', $h ) ) {
			continue;
		}
		$out[] = $h;
	}
	return $out;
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
		'org_sub'  => (string) vfc_meta( $course_id, 'programme_org_sub' ),
		'monogram' => (string) vfc_meta( $course_id, 'programme_monogram' ),
		'stats'    => vfc_programme_stats( $course_id ),
		'hook'   => (string) vfc_meta( $course_id, 'programme_hook' ),
		'points' => array_slice( array_values( $points ), 0, 5 ),
	);
}

/** Programme facts for the card: "value|label" lines, at most 4. */
function vfc_programme_stats( $course_id ) {
	$out = array();
	foreach ( vfc_lines( vfc_meta( $course_id, 'programme_stats' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( '' !== $parts[0] ) {
			$out[] = array( 'v' => $parts[0], 'l' => isset( $parts[1] ) ? $parts[1] : '' );
		}
	}
	return array_slice( $out, 0, 4 );
}

/** Course name as printed on the certificate (e.g. "Agentic AI Fundamentals: Build Your First AI Agent"). */
/**
 * A two-part certificate name ("Forward Deployed Engineering: Take AI from Demo to Production") as
 * [ main, subtitle ], split at the first ": " and without the colon. One-part names give [ name, '' ].
 * The certificate and its previews print the subtitle on its own, smaller line (0.26.2).
 */
function vfc_cert_title_parts( $title ) {
	$p = preg_split( '/:\s+/', trim( (string) $title ), 2 );
	return ( 2 === count( $p ) && '' !== trim( $p[0] ) && '' !== trim( $p[1] ) ) ? array( trim( $p[0] ), trim( $p[1] ) ) : array( trim( (string) $title ), '' );
}

function vfc_cert_title( $course ) {
	$course = get_post( $course );
	if ( ! $course ) {
		return '';
	}
	$t = (string) vfc_meta( $course->ID, 'cert_title' );
	return '' !== $t ? $t : $course->post_title;
}

/**
 * The paid-programme card in the lesson sidebar: dark "admissions" bar with
 * a live dot, the institute, the programme name, four facts and a button.
 * Works without details too (title falls back to the link text).
 */
function vfc_programme_card( $prog, $where ) {
	if ( ! $prog ) {
		return '';
	}
	$arrow = '<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>';
	$title = $prog['title'] ? $prog['title'] : $prog['label'];
	ob_start();
	?>
	<div class="vfc-prog-card">
		<?php if ( $prog['badge'] ) : ?><p class="vfc-prog-bar"><span class="vfc-live-dot" aria-hidden="true"></span><?php echo esc_html( $prog['badge'] ); ?></p><?php endif; ?>
		<div class="vfc-prog-in">
			<?php if ( $prog['org'] ) : ?>
				<div class="vfc-prog-inst">
					<?php if ( $prog['monogram'] ) : ?><span class="vfc-prog-mono" aria-hidden="true"><?php echo esc_html( $prog['monogram'] ); ?></span><?php endif; ?>
					<span><strong><?php echo esc_html( $prog['org'] ); ?></strong><?php if ( $prog['org_sub'] ) : ?><small><?php echo esc_html( $prog['org_sub'] ); ?></small><?php endif; ?></span>
				</div>
			<?php endif; ?>
			<p class="vfc-prog-title"><a href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click" data-vfc-where="<?php echo esc_attr( $where ); ?>_title"><?php echo esc_html( $title ); ?></a></p>
			<?php if ( $prog['stats'] ) : ?>
				<dl class="vfc-prog-stats">
					<?php foreach ( $prog['stats'] as $st ) : ?><div><dt><?php echo esc_html( $st['v'] ); ?></dt><dd><?php echo esc_html( $st['l'] ); ?></dd></div><?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<a class="vfc-btn vfc-btn-block" href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click" data-vfc-where="<?php echo esc_attr( $where ); ?>">See the programme<?php echo $arrow; // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?></a>
		</div>
	</div>
	<?php
	return ob_get_clean();
}

/** Full-width programme band (course page and lesson pages). */
function vfc_programme_band( $prog, $where ) {
	if ( ! $prog ) {
		return '';
	}
	ob_start();
	?>
	<section class="vfc-warm vfc-band">
		<?php echo vfc_contours(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
		<div>
			<?php if ( $prog['org'] ) : ?><p class="vfc-over"><?php echo esc_html( $prog['org'] . ( $prog['org_sub'] ? ' · ' . $prog['org_sub'] : '' ) ); ?></p><?php endif; ?>
			<h2><?php echo esc_html( $prog['title'] ? $prog['title'] : 'Want to go further than the free course?' ); ?></h2>
			<?php if ( $prog['points'] ) : ?>
				<ul class="vfc-band-points"><?php foreach ( array_slice( $prog['points'], 0, 4 ) as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?></ul>
			<?php else : ?>
				<p>Live classes, mentors and projects in a full programme.</p>
			<?php endif; ?>
		</div>
		<a class="vfc-btn vfc-btn-light" href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click" data-vfc-where="<?php echo esc_attr( $where ); ?>"><?php echo esc_html( $prog['label'] ); ?><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg></a>
	</section>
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

/** Private courses and lessons (checked before launch) keep their real titles, without "Private:". */
add_filter( 'private_title_format', function ( $format, $post ) {
	return $post && in_array( get_post_type( $post ), array( 'vfc_course', 'vfc_lesson' ), true ) ? '%s' : $format;
}, 10, 2 );
