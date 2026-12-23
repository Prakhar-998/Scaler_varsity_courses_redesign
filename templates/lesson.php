<?php
/**
 * Lesson (and final assessment): /{base}/{course}/{lesson}/
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$lid      = get_the_ID();
	$course   = vfc_lesson_course( $lid );
	$cid      = $course ? $course->ID : 0;
	$all      = $cid ? vfc_course_lessons( $cid ) : array();
	$ids      = wp_list_pluck( $all, 'ID' );
	$pos      = array_search( $lid, $ids, true );
	$total    = count( $all );
	$prev     = ( false !== $pos && $pos > 0 ) ? $all[ $pos - 1 ] : null;
	$next     = ( false !== $pos && $pos < $total - 1 ) ? $all[ $pos + 1 ] : null;
	$is_final = (bool) vfc_meta( $lid, 'is_final' );
	$final    = $cid ? vfc_final_lesson( $cid ) : null;
	$n_lessons = $total - ( $final ? 1 : 0 );
	$gate     = (bool) vfc_opt( 'gate_enabled' );
	$prog     = $cid ? vfc_programme_link( $cid ) : null;
	$summary  = vfc_meta( $lid, 'summary' );
	$checks   = vfc_parse_quick_check( vfc_meta( $lid, 'quick_check' ) );
	$media    = vfc_media_html( vfc_meta( $lid, 'media_url' ) );
	if ( $media && $gate ) {
		// Media loads only after unlock (JS swaps data-vfc-src → src).
		$media = preg_replace( '/<(iframe|video)([^>]*?)\ssrc=/i', '<$1$2 data-vfc-src=', $media );
	}
	$mod_no   = vfc_meta( $lid, 'module_no' );
	?>
	<div class="vfc-readbar" aria-hidden="true"><span></span></div>
	<div class="vfc vfc-lesson" data-course="<?php echo esc_attr( $cid ); ?>" data-lesson="<?php echo esc_attr( $lid ); ?>" data-total="<?php echo esc_attr( $n_lessons ); ?>"<?php echo $is_final ? ' data-final="1"' : ''; ?><?php echo $prev ? ' data-prev="' . esc_url( get_permalink( $prev ) ) . '"' : ''; ?><?php echo $next ? ' data-next="' . esc_url( get_permalink( $next ) ) . '"' : ''; ?>>
		<?php vfc_preview_banner(); ?>

		<?php if ( $course ) : ?>
			<div class="vfc-progress">
				<a href="<?php echo esc_url( get_permalink( $course ) ); ?>"><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M12 5l-5 5 5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><?php echo esc_html( $course->post_title ); ?></a>
				<span class="vfc-meter vfc-course-meter" title="Lessons done"><span></span></span>
				<span class="vfc-progress-label"><?php echo $is_final ? 'Final assessment' : esc_html( sprintf( 'Lesson %d of %d', $pos + 1, max( 1, $n_lessons ) ) ); ?></span>
			</div>
		<?php endif; ?>

		<div class="vfc-grid">
			<aside class="vfc-toc" aria-label="Course contents">
				<button class="vfc-toc-toggle" type="button" aria-expanded="false" aria-controls="vfc-toc-inner">
					<span>Course contents</span>
					<svg class="vfc-chev" viewBox="0 0 20 20" aria-hidden="true"><path d="M5 8l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</button>
				<div class="vfc-toc-inner" id="vfc-toc-inner">
					<?php foreach ( $cid ? vfc_course_modules( $cid ) : array() as $m ) : ?>
						<p class="vfc-toc-mod">Module <?php echo esc_html( $m['no'] ); ?>: <?php echo esc_html( $m['title'] ); ?></p>
						<ul>
							<?php foreach ( $m['lessons'] as $l ) : ?>
								<li<?php echo $l->ID === $lid ? ' class="is-current"' : ''; ?> data-lesson="<?php echo esc_attr( $l->ID ); ?>"><a href="<?php echo esc_url( get_permalink( $l ) ); ?>"<?php echo $l->ID === $lid ? ' aria-current="page"' : ''; ?>><span class="vfc-dot" aria-hidden="true"></span><?php echo esc_html( get_the_title( $l ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
					<?php if ( $final ) : ?>
						<p class="vfc-toc-mod">Certificate</p>
						<ul><li class="vfc-toc-final<?php echo $final->ID === $lid ? ' is-current' : ''; ?>"><a href="<?php echo esc_url( get_permalink( $final ) ); ?>"><span class="vfc-dot" aria-hidden="true"></span><?php echo esc_html( get_the_title( $final ) ); ?></a></li></ul>
					<?php endif; ?>
				</div>
			</aside>

			<article class="vfc-main">
				<p class="vfc-kicker">
					<?php if ( $is_final ) : ?>
						<span>Final assessment</span>
					<?php else : ?>
						<?php if ( $mod_no ) : ?><span>Module <?php echo esc_html( $mod_no ); ?></span><?php endif; ?>
						<?php if ( false !== $pos ) : ?><span>Lesson <?php echo esc_html( $pos + 1 ); ?></span><?php endif; ?>
					<?php endif; ?>
					<?php $rt = vfc_meta( $lid, 'read_time' ); if ( $rt ) : ?><span><?php echo esc_html( $rt ); ?></span><?php endif; ?>
				</p>
				<h1><?php the_title(); ?></h1>
				<p class="vfc-byline">By <?php echo esc_html( vfc_opt( 'brand' ) ); ?>, updated <?php echo esc_html( get_the_modified_date( 'F Y' ) ); ?></p>

				<?php if ( $summary ) : ?>
					<div class="vfc-summary"><p class="vfc-summary-h"><?php echo $is_final ? 'How it works' : 'In this lesson'; ?></p><p><?php echo esc_html( $summary ); ?></p></div>
				<?php endif; ?>

				<?php if ( $media ) : ?>
					<div class="vfc-media">
						<?php echo $media; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped URL / core oEmbed. ?>
						<?php if ( $gate ) : ?>
							<a class="vfc-media-lock" href="#vfc-gate">
								<svg viewBox="0 0 48 48" aria-hidden="true"><circle cx="24" cy="24" r="23" fill="rgba(255,255,255,.12)"/><path d="M19 15l15 9-15 9z" fill="#fff"/></svg>
								<span>Fill the short form below to watch this lesson</span>
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php if ( $is_final ) : ?>
					<div class="vfc-final-lock" hidden>
						<h2>Finish the course to unlock the assessment</h2>
						<p class="vfc-final-lock-count"></p>
						<ul class="vfc-final-lock-list"></ul>
						<a class="vfc-btn vfc-final-lock-go" href="#">Continue the course</a>
					</div>
				<?php endif; ?>
				<div class="vfc-body entry-content<?php echo $gate ? ' vfc-gated' : ''; ?>">
					<?php the_content(); ?>
				</div>
				<?php if ( $is_final && $cid && vfc_meta( $cid, 'cert_template_id' ) ) : ?>
					<section class="vfc-resend" data-course="<?php echo esc_attr( $cid ); ?>" aria-labelledby="vfc-resend-h">
						<h2 id="vfc-resend-h">Already passed? Get your certificate again</h2>
						<p>Enter the email you used for the course and we'll send the certificate again, with its PDF and verification link. Up to twice a day.</p>
						<form class="vfc-resend-form" novalidate>
							<label class="screen-reader-text" for="vfc-resend-email">Email</label>
							<input id="vfc-resend-email" type="email" name="email" autocomplete="email" placeholder="you@example.com" required>
							<button class="vfc-btn" type="submit">Email my certificate</button>
						</form>
						<p class="vfc-resend-msg" role="status" aria-live="polite" hidden></p>
					</section>
				<?php endif; ?>

				<?php
				if ( $gate ) {
					if ( ! vfc_opt( 'lead_endpoint' ) && current_user_can( 'manage_options' ) ) {
						echo '<p class="vfc-preview">Admin note: add the lead form endpoint in Free Courses → Settings.</p>';
					}
					echo vfc_gate_form( $course ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
				}
				?>

				<?php if ( $checks ) : ?>
					<section class="vfc-quiz vfc-after-gate" aria-labelledby="vfc-quiz-h" data-total="<?php echo esc_attr( count( $checks ) ); ?>">
						<div class="vfc-quiz-head">
							<h2 id="vfc-quiz-h">Quick check</h2>
							<p class="vfc-quiz-count"><span data-vfc-answered>0</span> of <?php echo esc_html( count( $checks ) ); ?> answered</p>
						</div>
						<?php foreach ( $checks as $qi => $q ) : ?>
							<fieldset class="vfc-q">
								<legend class="vfc-q-text"><?php echo esc_html( $q['q'] ); ?></legend>
								<?php foreach ( $q['opts'] as $o ) : ?>
									<button type="button" class="vfc-opt" data-ok="<?php echo $o['ok'] ? '1' : '0'; ?>">
										<span class="vfc-opt-mark" aria-hidden="true"></span><span><?php echo esc_html( $o['t'] ); ?></span>
									</button>
								<?php endforeach; ?>
								<p class="vfc-why" hidden><?php echo esc_html( $q['why'] ); ?></p>
							</fieldset>
						<?php endforeach; ?>
						<div class="vfc-score" hidden aria-live="polite">
							<p></p>
							<button type="button" class="vfc-linkbtn" data-vfc-retry>Try again</button>
						</div>
					</section>
				<?php endif; ?>

				<nav class="vfc-pager vfc-after-gate" aria-label="Lesson navigation">
					<?php if ( $prev ) : ?>
						<a class="vfc-prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><small>Previous</small><span><?php echo esc_html( get_the_title( $prev ) ); ?></span></a>
					<?php else : ?><span></span><?php endif; ?>
					<?php if ( $next ) : ?>
						<a class="vfc-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><small><?php echo vfc_meta( $next->ID, 'is_final' ) ? 'Up next: your certificate' : 'Next lesson'; ?></small><span><?php echo esc_html( get_the_title( $next ) ); ?></span>
							<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M8 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</a>
					<?php endif; ?>
				</nav>
				<p class="vfc-keys vfc-after-gate">Tip: use the <kbd>←</kbd> and <kbd>→</kbd> keys to move between lessons.</p>
			</article>

			<aside class="vfc-side">
				<?php if ( $final && ! $is_final ) : ?>
					<div class="vfc-side-card">
						<?php echo vfc_certificate_html( 'Your name', vfc_cert_title( $course ), 'vfc-cert-mini' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
						<p>Finish the lessons and pass the final assessment to get this certificate.</p>
						<a class="vfc-btn vfc-btn-block" href="<?php echo esc_url( get_permalink( $final ) ); ?>">Go to the final assessment</a>
					</div>
				<?php endif; ?>
				<?php echo vfc_programme_card( $prog, 'lesson_sidebar' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
			</aside>
		</div>
		<div class="vfc-toast" role="status" aria-live="polite"></div>
		<?php echo vfc_programme_band( $prog, 'lesson_band' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
	</div>
	<?php
endwhile;

get_footer();
