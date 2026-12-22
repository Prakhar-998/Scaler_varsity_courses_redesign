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
	$pct      = ( false !== $pos && $total ) ? round( ( $pos + 1 ) / $total * 100 ) : 0;
	?>
	<div class="vfc vfc-lesson" data-course="<?php echo esc_attr( $cid ); ?>" data-lesson="<?php echo esc_attr( $lid ); ?>">
		<?php vfc_preview_banner(); ?>

		<?php if ( $course ) : ?>
			<div class="vfc-progress">
				<a href="<?php echo esc_url( get_permalink( $course ) ); ?>">← <?php echo esc_html( $course->post_title ); ?></a>
				<span class="vfc-bar" role="progressbar" aria-valuenow="<?php echo esc_attr( $pct ); ?>" aria-valuemin="0" aria-valuemax="100"><span style="width:<?php echo esc_attr( $pct ); ?>%"></span></span>
				<span><?php echo $is_final ? 'Final assessment' : esc_html( sprintf( 'Lesson %d of %d', $pos + 1, max( 1, $total - ( $final ? 1 : 0 ) ) ) ); ?></span>
			</div>
		<?php endif; ?>

		<div class="vfc-grid">
			<aside class="vfc-toc" aria-label="Course contents">
				<button class="vfc-toc-toggle" type="button" aria-expanded="false">Course contents</button>
				<div class="vfc-toc-inner">
					<p class="vfc-toc-title">Course contents</p>
					<?php foreach ( $cid ? vfc_course_modules( $cid ) : array() as $m ) : ?>
						<p class="vfc-toc-mod">Module <?php echo esc_html( str_pad( (string) $m['no'], 2, '0', STR_PAD_LEFT ) ); ?> · <?php echo esc_html( $m['title'] ); ?></p>
						<ul>
							<?php foreach ( $m['lessons'] as $l ) : ?>
								<li<?php echo $l->ID === $lid ? ' class="is-current"' : ''; ?> data-lesson="<?php echo esc_attr( $l->ID ); ?>"><a href="<?php echo esc_url( get_permalink( $l ) ); ?>"<?php echo $l->ID === $lid ? ' aria-current="page"' : ''; ?>><?php echo esc_html( get_the_title( $l ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php endforeach; ?>
					<?php if ( $final ) : ?>
						<p class="vfc-toc-mod">Final</p>
						<ul><li<?php echo $final->ID === $lid ? ' class="is-current"' : ''; ?>><a href="<?php echo esc_url( get_permalink( $final ) ); ?>"><?php echo esc_html( get_the_title( $final ) ); ?></a></li></ul>
					<?php endif; ?>
				</div>
			</aside>

			<article class="vfc-main">
				<p class="vfc-kicker">
					<?php
					echo esc_html( implode( ' · ', array_filter( array(
						$is_final ? 'Final assessment' : ( $mod_no ? 'Module ' . str_pad( $mod_no, 2, '0', STR_PAD_LEFT ) : '' ),
						( ! $is_final && false !== $pos ) ? 'Lesson ' . ( $pos + 1 ) : '',
						vfc_meta( $lid, 'read_time' ),
					) ) ) );
					?>
				</p>
				<h1><?php the_title(); ?></h1>
				<p class="vfc-byline">By <?php the_author(); ?> · Updated <?php echo esc_html( get_the_modified_date( 'F Y' ) ); ?> <span class="vfc-pill"><?php echo $is_final ? 'Free certificate' : 'Free course'; ?></span></p>

				<?php if ( $summary ) : ?>
					<div class="vfc-summary"><strong><?php echo $is_final ? 'How it works' : 'In this lesson'; ?></strong><p><?php echo esc_html( $summary ); ?></p></div>
				<?php endif; ?>

				<?php if ( $media ) : ?>
					<div class="vfc-media">
						<?php echo $media; // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped URL / core oEmbed. ?>
						<?php if ( $gate ) : ?><a class="vfc-media-lock" href="#vfc-gate">Fill the short form to watch this lesson</a><?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="vfc-body entry-content<?php echo $gate ? ' vfc-gated' : ''; ?>">
					<?php the_content(); ?>
				</div>

				<?php
				if ( $gate ) {
					if ( ! vfc_opt( 'lead_endpoint' ) && current_user_can( 'manage_options' ) ) {
						echo '<p class="vfc-preview">Admin note: add the lead form endpoint in Free Courses → Settings.</p>';
					}
					echo vfc_gate_form( $course ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
				}
				?>

				<?php if ( $checks ) : ?>
					<section class="vfc-quiz vfc-after-gate" aria-label="Quick check">
						<h2>Quick check</h2>
						<?php foreach ( $checks as $qi => $q ) : ?>
							<div class="vfc-q" data-q="<?php echo esc_attr( $qi ); ?>">
								<p class="vfc-q-text"><?php echo esc_html( ( $qi + 1 ) . '. ' . $q['q'] ); ?></p>
								<?php foreach ( $q['opts'] as $o ) : ?>
									<button type="button" class="vfc-opt" data-ok="<?php echo $o['ok'] ? '1' : '0'; ?>"><?php echo esc_html( $o['t'] ); ?></button>
								<?php endforeach; ?>
								<?php if ( $q['why'] ) : ?><p class="vfc-why" hidden><?php echo esc_html( $q['why'] ); ?></p><?php endif; ?>
							</div>
						<?php endforeach; ?>
					</section>
				<?php endif; ?>

				<nav class="vfc-pager vfc-after-gate" aria-label="Lesson navigation">
					<?php if ( $prev ) : ?>
						<a class="vfc-prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><small>Previous</small><?php echo esc_html( get_the_title( $prev ) ); ?></a>
					<?php else : ?><span></span><?php endif; ?>
					<?php if ( $next ) : ?>
						<a class="vfc-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><small>Next</small><?php echo esc_html( get_the_title( $next ) ); ?> →</a>
					<?php endif; ?>
				</nav>
			</article>

			<aside class="vfc-side">
				<?php if ( $final && ! $is_final ) : ?>
					<div class="vfc-side-card">
						<h2 class="vfc-h3">Get a free certificate for this course</h2>
						<p>Finish the lessons and pass the final assessment. Shareable on LinkedIn.</p>
						<a class="vfc-btn vfc-btn-block" href="<?php echo esc_url( get_permalink( $final ) ); ?>">Get your certificate →</a>
					</div>
				<?php endif; ?>
				<?php if ( $prog ) : ?>
					<div class="vfc-side-card vfc-side-prog">
						<small>Going further</small>
						<a href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click"><?php echo esc_html( $prog['label'] ); ?> →</a>
					</div>
				<?php endif; ?>
			</aside>
		</div>
	</div>
	<?php
endwhile;

get_footer();
