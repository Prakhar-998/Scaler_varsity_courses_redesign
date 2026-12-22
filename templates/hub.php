<?php
/**
 * Hub: /{base}/
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="vfc vfc-hub">
	<?php vfc_preview_banner(); ?>
	<?php vfc_breadcrumbs( array( array( 'Blog', home_url( '/' ) ), array( 'Free Courses', '' ) ) ); ?>

	<header class="vfc-hero">
		<span class="vfc-pill">Free · Certificate included</span>
		<h1>Free Courses with Certificates</h1>
		<p class="vfc-lead">Self-paced <?php echo esc_html( vfc_opt( 'brand' ) ); ?> courses, free to learn, with quick checks and a free certificate when you pass the final assessment. Fill one short form and every lesson unlocks.</p>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="vfc-cards">
			<?php
			while ( have_posts() ) :
				the_post();
				$cid    = get_the_ID();
				$counts = vfc_course_counts( $cid );
				$badge  = vfc_meta( $cid, 'badge' );
				?>
				<a class="vfc-card" href="<?php the_permalink(); ?>">
					<div class="vfc-card-img">
						<?php
						if ( has_post_thumbnail() ) {
							the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) );
						}
						?>
						<span class="vfc-card-tags">
							<?php if ( $badge ) : ?><span class="vfc-badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
							<span class="vfc-chip">Free certificate</span>
						</span>
					</div>
					<div class="vfc-card-body">
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						<p class="vfc-meta">
							<?php
							$bits = array_filter( array(
								vfc_meta( $cid, 'level' ),
								$counts['lessons'] ? $counts['lessons'] . ' lessons' : '',
								vfc_meta( $cid, 'duration' ),
							) );
							echo esc_html( implode( ' · ', $bits ) );
							?>
						</p>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p>New free courses are on the way.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
