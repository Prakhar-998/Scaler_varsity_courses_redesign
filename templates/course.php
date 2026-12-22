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
		'Modules'      => $counts['modules'] ? $counts['modules'] . ' modules · ' . $counts['lessons'] . ' lessons' : '',
		'Format'       => vfc_meta( $cid, 'format' ),
	) );
	?>
	<div class="vfc vfc-course">
		<?php vfc_preview_banner(); ?>
		<?php vfc_breadcrumbs( array( array( 'Blog', home_url( '/' ) ), array( 'Free Courses', vfc_hub_url() ), array( get_the_title(), '' ) ) ); ?>

		<div class="vfc-course-top">
			<header class="vfc-hero">
				<div class="vfc-pills"><span class="vfc-pill">Free course</span><span class="vfc-pill">Certificate included</span></div>
				<h1><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?><p class="vfc-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>

				<?php if ( $stats ) : ?>
					<dl class="vfc-stats">
						<?php foreach ( $stats as $k => $v ) : ?>
							<div><dt><?php echo esc_html( $k ); ?></dt><dd><?php echo esc_html( $v ); ?></dd></div>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>

				<?php if ( $skills ) : ?>
					<h2 class="vfc-h3">Skills you'll gain</h2>
					<ul class="vfc-skills"><?php foreach ( $skills as $s ) : ?><li><?php echo esc_html( $s ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>

				<div class="vfc-ctas">
					<?php if ( $first ) : ?><a class="vfc-btn" href="<?php echo esc_url( get_permalink( $first ) ); ?>">Start Lesson 1, free →</a><?php endif; ?>
					<?php if ( $modules ) : ?><a class="vfc-btn vfc-btn-ghost" href="#vfc-outline">See the course outline</a><?php endif; ?>
				</div>
				<p class="vfc-byline">By <?php the_author(); ?> · Updated <?php echo esc_html( get_the_modified_date( 'F Y' ) ); ?></p>
			</header>

			<aside class="vfc-cert-card">
				<div class="vfc-cert-preview" aria-hidden="true">
					<small><?php echo esc_html( vfc_opt( 'brand' ) ); ?></small>
					<strong>Certificate of Completion</strong>
					<span>This certifies that</span>
					<em>Your Name</em>
					<span>has completed <?php the_title(); ?> and passed the final assessment.</span>
				</div>
				<h2 class="vfc-h3">Earn your free certificate</h2>
				<ul class="vfc-ticks">
					<li>Learn every lesson free, no account or password</li>
					<li>Pass the final assessment</li>
					<li>Certificate emailed to you, with a verification link</li>
					<li>Shareable on LinkedIn and your CV</li>
				</ul>
				<?php if ( $first ) : ?><a class="vfc-btn vfc-btn-block" href="<?php echo esc_url( get_permalink( $first ) ); ?>">Start the course, free →</a><?php endif; ?>
				<p class="vfc-fine">You'll fill one short form before the lessons. By submitting it, you agree that we may contact you about our programmes.</p>
			</aside>
		</div>

		<div class="vfc-prose entry-content"><?php the_content(); ?></div>

		<?php if ( $modules ) : ?>
			<section class="vfc-outline" id="vfc-outline">
				<h2>Course outline</h2>
				<?php foreach ( $modules as $m ) : ?>
					<details class="vfc-module" <?php echo 1 === $m['no'] ? 'open' : ''; ?>>
						<summary>
							<span class="vfc-mod-no">Module <?php echo esc_html( str_pad( (string) $m['no'], 2, '0', STR_PAD_LEFT ) ); ?></span>
							<strong><?php echo esc_html( $m['title'] ); ?></strong>
							<span class="vfc-mod-count"><?php echo esc_html( sprintf( _n( '%d lesson', '%d lessons', count( $m['lessons'] ) ), count( $m['lessons'] ) ) ); ?></span>
						</summary>
						<ol>
							<?php foreach ( $m['lessons'] as $l ) : ?>
								<li><a href="<?php echo esc_url( get_permalink( $l ) ); ?>"><?php echo esc_html( get_the_title( $l ) ); ?></a></li>
							<?php endforeach; ?>
						</ol>
					</details>
				<?php endforeach; ?>
				<?php if ( $final ) : ?>
					<a class="vfc-module vfc-module-final" href="<?php echo esc_url( get_permalink( $final ) ); ?>">
						<span class="vfc-mod-no">Final</span><strong><?php echo esc_html( get_the_title( $final ) ); ?></strong>
					</a>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<?php if ( $prog ) : ?>
			<section class="vfc-band">
				<div>
					<small>Next step after this course</small>
					<h2>Ready to go further?</h2>
				</div>
				<a class="vfc-btn vfc-btn-light" href="<?php echo esc_url( $prog['url'] ); ?>" data-vfc-event="programme_click"><?php echo esc_html( $prog['label'] ); ?> →</a>
			</section>
		<?php endif; ?>
	</div>
	<?php
endwhile;

get_footer();
