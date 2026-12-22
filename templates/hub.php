<?php
/**
 * Hub: /{base}/
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="vfc vfc-hub">
	<?php vfc_preview_banner(); ?>
	<?php vfc_breadcrumbs( array( array( 'Blog', home_url( '/' ) ), array( 'Free courses', '' ) ) ); ?>

	<header class="vfc-hub-hero">
		<div>
			<h1>Free courses with certificates</h1>
			<p class="vfc-lead">Self-paced courses from <?php echo esc_html( vfc_opt( 'brand' ) ); ?>. Read and watch every lesson for free, check what you've learnt as you go, and earn a certificate when you pass the final assessment.</p>
		</div>
		<?php echo vfc_certificate_html( 'Your name', 'a free course', 'vfc-cert-hero' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="vfc-cards">
			<?php
			while ( have_posts() ) :
				the_post();
				$cid    = get_the_ID();
				$counts = vfc_course_counts( $cid );
				$badge  = vfc_meta( $cid, 'badge' );
				$facts  = array_filter( array(
					vfc_meta( $cid, 'level' ),
					$counts['lessons'] ? sprintf( _n( '%d lesson', '%d lessons', $counts['lessons'] ), $counts['lessons'] ) : '',
					vfc_meta( $cid, 'duration' ),
				) );
				?>
				<a class="vfc-card" href="<?php the_permalink(); ?>" data-course="<?php echo esc_attr( $cid ); ?>" data-total="<?php echo esc_attr( $counts['lessons'] ); ?>">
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
						<ul class="vfc-facts"><?php foreach ( $facts as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?></ul>
						<div class="vfc-card-progress" hidden><span class="vfc-meter"><span></span></span><small></small></div>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p class="vfc-empty">New free courses are being written. Check back soon, or explore the blog in the meantime.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
