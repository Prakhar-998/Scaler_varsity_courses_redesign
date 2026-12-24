<?php
/**
 * Course landing page: /{base}/{course}/  (layout from the Figma "02 Course landing page" frame)
 * The editor content's "Who this course is for" section fills the first box; the rest of the
 * content (intro, FAQs) follows the lesson list.
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$cid      = get_the_ID();
	$counts   = vfc_course_counts( $cid );
	$lessons  = array();
	foreach ( vfc_course_modules( $cid ) as $mod ) {
		$lessons = array_merge( $lessons, $mod['lessons'] );
	}
	$first    = vfc_first_lesson( $cid );
	$final    = vfc_final_lesson( $cid );
	$prog     = vfc_programme_link( $cid );
	$hours    = vfc_course_hours( $cid );
	$outcomes = vfc_lines( vfc_meta( $cid, 'outcomes' ) );

	$chapters = array();
	$nchap    = 0;
	foreach ( $lessons as $l ) {
		$chapters[ $l->ID ] = vfc_lesson_chapters( $l->ID );
		$nchap             += count( $chapters[ $l->ID ] );
	}
	// Second figure: modules when the course has several, otherwise chapters.
	$second = $counts['modules'] > 1 ? array( $counts['modules'], _n( 'module', 'modules', $counts['modules'] ) ) : array( $nchap, _n( 'chapter', 'chapters', $nchap ) );
	$stats  = array_filter( array(
		array( $counts['lessons'], _n( 'lesson', 'lessons', $counts['lessons'] ) ),
		$second[0] ? $second : null,
		$hours ? array( $hours, 'learning hours' ) : null,
		vfc_meta( $cid, 'level' ) ? array( vfc_meta( $cid, 'level' ), 'level' ) : null,
	) );
	$summary = implode( ' · ', array_filter( array(
		sprintf( _n( '%d lesson', '%d lessons', $counts['lessons'] ), $counts['lessons'] ),
		$second[0] ? $second[0] . ' ' . $second[1] : '',
		$hours ? $hours . ' ' . ( '1' === $hours ? 'hour' : 'hours' ) . ( $final ? ', with the final quiz' : '' ) : '',
	) ) );

	// Split the editor content: "Who this course is for" goes in its box, the rest below the lesson list.
	$content = apply_filters( 'the_content', get_the_content() );
	$who     = '';
	if ( preg_match( '#<h2\b[^>]*>\s*Who\s+(?:this|the)\s+course\s+is\s+for.*?</h2>(.*?)(?=<h2\b|$)#is', $content, $m ) ) {
		$who     = trim( $m[1] );
		$content = str_replace( $m[0], '', $content );
	}
	$varsity = preg_replace( '#blog/?$#', '', home_url( '/' ) );
	?>
	<div class="vfc vfc-course vfc-x" data-course="<?php echo esc_attr( $cid ); ?>" data-total="<?php echo esc_attr( $counts['lessons'] ); ?>">
		<?php vfc_preview_banner(); ?>

		<header class="vfc-xc-hero">
			<div class="vfc-xc-hero-in">
				<div class="vfc-xc-hero-copy">
					<?php vfc_breadcrumbs( array( array( vfc_opt( 'brand' ), $varsity ), array( 'Free Courses', vfc_hub_url() ), array( get_the_title(), '' ) ), ' / ' ); ?>
					<p class="vfc-xc-tags"><span class="vfc-xc-tag-free">Free</span><span class="vfc-xc-tag-cert">Certificate</span></p>
					<h1 class="vfc-xc-h1"><?php the_title(); ?></h1>
					<p class="vfc-xc-display" aria-hidden="true"><?php echo esc_html( vfc_cert_title( $cid ) ); ?></p>
					<?php if ( has_excerpt() ) : ?><p class="vfc-xc-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
					<?php if ( $stats ) : ?>
						<dl class="vfc-xc-stats">
							<?php foreach ( $stats as $st ) : ?><div><dt><?php echo esc_html( $st[1] ); ?></dt><dd><?php echo esc_html( $st[0] ); ?></dd></div><?php endforeach; ?>
						</dl>
					<?php endif; ?>
					<div class="vfc-resume" hidden><span class="vfc-meter"><span></span></span><p></p></div>
					<div class="vfc-xc-ctas">
						<?php if ( $first ) : ?><a class="vfc-xbtn vfc-start" href="<?php echo esc_url( get_permalink( $first ) ); ?>"><span class="vfc-btn-label">Start free course</span></a><?php endif; ?>
						<span class="vfc-xc-note">No credit card · Lifetime access</span>
					</div>
				</div>
				<?php echo vfc_certificate_html( 'Your name', vfc_cert_title( $cid ), 'vfc-cert-hero vfc-xc-cert' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
			</div>
		</header>

		<?php if ( $who || $outcomes ) : ?>
			<h2 class="vfc-xc-name"><?php echo esc_html( vfc_cert_title( $cid ) ); ?></h2>
			<div class="vfc-xc-boxes">
				<?php if ( $who ) : ?>
					<section class="vfc-xc-box vfc-xc-who"><h2>Who this is for</h2><div class="vfc-xc-box-text"><?php echo $who; // phpcs:ignore WordPress.Security.EscapeOutput -- post content ?></div></section>
				<?php endif; ?>
				<?php if ( $outcomes ) : ?>
					<section class="vfc-xc-box"><h2>What you'll learn</h2><ul class="vfc-xc-ticks"><?php foreach ( $outcomes as $o ) : ?><li><?php echo esc_html( $o ); ?></li><?php endforeach; ?></ul></section>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<?php if ( $lessons ) : ?>
			<section class="vfc-xc-content" id="vfc-outline" aria-labelledby="vfc-outline-h">
				<h2 id="vfc-outline-h">Course content</h2>
				<p class="vfc-xc-sum"><?php echo esc_html( $summary ); ?></p>
				<ol class="vfc-mod-lessons vfc-xc-lessons">
					<?php foreach ( $lessons as $i => $l ) : $rt = vfc_meta( $l->ID, 'read_time' ); ?>
						<li data-lesson="<?php echo esc_attr( $l->ID ); ?>">
							<a href="<?php echo esc_url( get_permalink( $l ) ); ?>">
								<span class="vfc-xc-no" aria-hidden="true"><?php echo (int) $i + 1; ?></span>
								<span class="vfc-xc-ltext"><strong><?php echo esc_html( get_the_title( $l ) ); ?></strong><?php if ( $chapters[ $l->ID ] ) : ?><small><?php echo esc_html( implode( ' · ', $chapters[ $l->ID ] ) ); ?></small><?php endif; ?></span>
								<?php if ( $rt ) : ?><span class="vfc-xc-time"><?php echo esc_html( $rt ); ?></span><?php endif; ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ol>
				<?php if ( $final ) : $frt = vfc_meta( $final->ID, 'read_time' ); ?>
					<a class="vfc-module-final vfc-xc-final" href="<?php echo esc_url( get_permalink( $final ) ); ?>">
						<span class="vfc-xc-no" aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M5 10.5l3.2 3.2L15 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
						<span class="vfc-xc-ltext"><strong><?php echo esc_html( get_the_title( $final ) ); ?></strong><small>Pass the final quiz and your certificate is emailed to you</small></span>
						<?php if ( $frt ) : ?><span class="vfc-xc-time"><?php echo esc_html( $frt ); ?></span><?php endif; ?>
					</a>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php if ( trim( wp_strip_all_tags( $content ) ) ) : ?>
			<div class="vfc-prose vfc-xc-prose entry-content"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput -- post content ?></div>
		<?php endif; ?>

		<?php echo vfc_programme_band( $prog, 'course_band' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
	</div>
	<?php
endwhile;

get_footer();
