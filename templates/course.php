<?php
/**
 * Course landing page: /{base}/{course}/
 * Editor content (what the course is, who it's for, FAQs…) goes in the middle.
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) :
	the_post();
	$cid     = get_the_ID();
	$counts  = vfc_course_counts( $cid );
	$modules = vfc_course_modules( $cid );
	$first   = vfc_first_lesson( $cid );
	$final   = vfc_final_lesson( $cid );
	$skills  = vfc_lines( vfc_meta( $cid, 'skills' ) );
	$prog    = vfc_programme_link( $cid );
	$stats   = array_filter( array(
		'Level'        => vfc_meta( $cid, 'level' ),
		'Reading time' => vfc_meta( $cid, 'duration' ),
		'Lessons'      => $counts['lessons'] ? sprintf( '%d in %d %s', $counts['lessons'], $counts['modules'], _n( 'module', 'modules', $counts['modules'] ) ) : '',
		'Format'       => vfc_meta( $cid, 'format' ),
	) );
	?>
	<div class="vfc vfc-course" data-course="<?php echo esc_attr( $cid ); ?>" data-total="<?php echo esc_attr( $counts['lessons'] ); ?>">
		<?php vfc_preview_banner(); ?>
		<?php vfc_breadcrumbs( array( array( 'Blog', home_url( '/' ) ), array( 'Free courses', vfc_hub_url() ), array( get_the_title(), '' ) ) ); ?>

		<header class="vfc-warm vfc-course-hero">
			<?php echo vfc_contours(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
			<div class="vfc-warm-in">
				<div class="vfc-hero-copy">
					<p class="vfc-over">Free course<span aria-hidden="true"></span>Certificate included</p>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_excerpt() ) : ?><p class="vfc-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
					<div class="vfc-resume" hidden>
						<span class="vfc-meter"><span></span></span>
						<p></p>
					</div>
					<div class="vfc-ctas">
						<?php if ( $first ) : ?><a class="vfc-btn vfc-btn-light vfc-start" href="<?php echo esc_url( get_permalink( $first ) ); ?>"><span class="vfc-btn-label">Start lesson 1 for free</span><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg></a><?php endif; ?>
						<?php if ( $modules ) : ?><a class="vfc-btn vfc-btn-glass" href="#vfc-outline">See the course outline</a><?php endif; ?>
					</div>
				</div>
				<?php echo vfc_certificate_html( 'Your name', get_the_title(), 'vfc-cert-hero vfc-cert-tilt' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
			</div>
		</header>

		<?php if ( $stats ) : ?>
			<dl class="vfc-stats">
				<?php foreach ( $stats as $k => $v ) : ?>
					<div><dt><?php echo esc_html( $k ); ?></dt><dd><?php echo esc_html( $v ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>

		<div class="vfc-course-body">
			<div class="vfc-course-main">
				<?php // Skip the skill chips when the editor content already has its own "What you'll be able to do" section.
				if ( $skills && false === stripos( wp_strip_all_tags( get_the_content() ), 'be able to do' ) ) : ?>
					<section class="vfc-skillset">
						<h2>What you'll be able to do</h2>
						<ul class="vfc-skills"><?php foreach ( $skills as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ul>
					</section>
				<?php endif; ?>
		<div class="vfc-prose entry-content"><?php the_content(); ?></div>

		<?php if ( $modules ) : ?>
			<section class="vfc-outline" id="vfc-outline" aria-labelledby="vfc-outline-h">
				<div class="vfc-outline-head">
					<h2 id="vfc-outline-h">Course outline</h2>
					<button type="button" class="vfc-linkbtn" data-vfc-toggle-all>Expand all</button>
				</div>
				<div class="vfc-route" style="--vfc-route:0">
				<span class="vfc-route-line" aria-hidden="true"><span></span></span>
				<?php foreach ( $modules as $i => $m ) : ?>
					<details class="vfc-module" <?php echo 0 === $i ? 'open' : ''; ?>>
						<summary>
							<span class="vfc-mod-no">Module <?php echo esc_html( $m['no'] ); ?></span>
							<strong><?php echo esc_html( $m['title'] ); ?></strong>
							<span class="vfc-mod-count" data-vfc-modcount="<?php echo esc_attr( count( $m['lessons'] ) ); ?>"><?php echo esc_html( sprintf( _n( '%d lesson', '%d lessons', count( $m['lessons'] ) ), count( $m['lessons'] ) ) ); ?></span>
							<svg class="vfc-chev" viewBox="0 0 20 20" aria-hidden="true"><path d="M5 8l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
						</summary>
						<ol class="vfc-mod-lessons">
							<?php foreach ( $m['lessons'] as $l ) : ?>
								<li data-lesson="<?php echo esc_attr( $l->ID ); ?>"><a href="<?php echo esc_url( get_permalink( $l ) ); ?>"><span class="vfc-dot" aria-hidden="true"></span><?php echo esc_html( get_the_title( $l ) ); ?></a><?php $rt = vfc_meta( $l->ID, 'read_time' ); if ( $rt ) : ?><small><?php echo esc_html( $rt ); ?></small><?php endif; ?></li>
							<?php endforeach; ?>
						</ol>
					</details>
				<?php endforeach; ?>
				<?php if ( $final ) : ?>
					<a class="vfc-module vfc-module-final" href="<?php echo esc_url( get_permalink( $final ) ); ?>">
						<span class="vfc-mod-no">Final</span><strong><?php echo esc_html( get_the_title( $final ) ); ?></strong>
						<svg class="vfc-seal vfc-seal-sm" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="3 3"/><circle cx="32" cy="32" r="23" fill="currentColor"/><path d="M22 33l7 7 14-15" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</a>
				<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

			</div>
			<aside class="vfc-course-aside">
				<div class="vfc-howto">
					<h2>How the free certificate works</h2>
					<ol class="vfc-steps">
						<li><strong>Read the lessons.</strong> Fill one short form before lesson 1, then every lesson opens. No account or password.</li>
						<li><strong>Pass the final assessment.</strong> Multiple-choice questions across all modules, after you finish every lesson.</li>
						<li><strong>Get it by email.</strong> With a credential ID and a verification link you can add to LinkedIn.</li>
					</ol>
					<?php if ( $first ) : ?><a class="vfc-btn vfc-btn-block vfc-start" href="<?php echo esc_url( get_permalink( $first ) ); ?>"><span class="vfc-btn-label">Start lesson 1 for free</span></a><?php endif; ?>
					<p class="vfc-fine">By <?php echo esc_html( vfc_opt( 'brand' ) ); ?>, updated <?php echo esc_html( get_the_modified_date( 'F Y' ) ); ?></p>
				</div>
			</aside>
		</div>

		<?php if ( $prog ) : ?>
			<section class="vfc-warm vfc-band">
				<?php echo vfc_contours(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
				<div>
					<?php if ( $prog['org'] ) : ?><p class="vfc-over"><?php echo esc_html( $prog['org'] ); ?></p><?php endif; ?>
					<h2><?php echo esc_html( $prog['title'] ? $prog['title'] : 'Want to go further than the free course?' ); ?></h2>
					<?php if ( $prog['points'] ) : ?>
						<ul class="vfc-band-points"><?php foreach ( array_slice( $prog['points'], 0, 4 ) as $pt ) : ?><li><?php echo esc_html( $pt ); ?></li><?php endforeach; ?></ul>
					<?php else : ?>
						<p>Live classes, mentors and projects in a full programme.</p>
					<?php endif; ?>
				</div>
				<a class="vfc-btn vfc-btn-light" href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click" data-vfc-where="course_band"><?php echo esc_html( $prog['label'] ); ?><svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg></a>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
