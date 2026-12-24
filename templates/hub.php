<?php
/**
 * Hub: /{base}/
 */
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;
?>
<div class="vfc vfc-hub">
	<?php vfc_preview_banner(); ?>
	<?php vfc_breadcrumbs( array( array( 'Blog', home_url( '/' ) ), array( 'Free courses', '' ) ) ); ?>

	<header class="vfc-warm vfc-hub-hero">
		<?php echo vfc_contours(); // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG. ?>
		<div class="vfc-warm-in">
			<div class="vfc-hero-copy">
				<p class="vfc-over">Free courses from <?php echo esc_html( vfc_opt( 'brand' ) ); ?></p>
				<h1>Learn it free. Prove it with a certificate.</h1>
				<p class="vfc-lead">Self-paced courses on the skills employers are hiring for. Every lesson is free, each one ends with a quick check, and you earn a verifiable certificate when you pass the final assessment.</p>
				<?php if ( have_posts() ) : ?><a class="vfc-btn vfc-btn-light" href="#vfc-courses">Browse courses<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M10 4v12M5 11l5 5 5-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg></a><?php endif; ?>
			</div>
			<?php echo vfc_certificate_html( 'Your name', 'Your course name', 'vfc-cert-hero vfc-cert-tilt' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="vfc-section-head" id="vfc-courses"><h2>All free courses</h2><p><?php echo esc_html( sprintf( _n( '%d course', '%d courses', $wp_query->found_posts ), $wp_query->found_posts ) ); ?>, each with a free certificate.</p></div>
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
						<?php if ( $badge ) : ?><span class="vfc-badge"><?php echo esc_html( $badge ); ?></span><?php endif; ?>
					</div>
					<span class="vfc-card-label"><svg class="vfc-seal-xs" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="3 3"/><circle cx="32" cy="32" r="22" fill="currentColor"/><path d="M22 33l7 7 14-15" fill="none" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg><span><strong><?php echo esc_html( vfc_opt( 'brand' ) ); ?></strong><small>Free course with certificate</small></span></span>
					<div class="vfc-card-body">
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
						<ul class="vfc-facts"><?php foreach ( $facts as $f ) : ?><li><?php echo esc_html( $f ); ?></li><?php endforeach; ?></ul>
						<div class="vfc-card-progress" hidden><span class="vfc-meter"><span></span></span><small></small></div>
						<span class="vfc-card-go">Start for free<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg></span>
					</div>
				</a>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p class="vfc-empty">New free courses are being written. Check back soon, or explore the blog in the meantime.</p>
	<?php endif; ?>

	<?php $faqs = vfc_hub_faqs(); if ( $faqs ) : ?>
		<section class="vfc-hub-faq" aria-labelledby="vfc-hub-faq-h">
			<h2 id="vfc-hub-faq-h">Frequently asked questions</h2>
			<div class="vfc-hub-faq-list">
				<?php foreach ( $faqs as $f ) : ?>
					<details class="vfc-hub-faq-item">
						<summary><h3 class="has-medium-font-size"><?php echo esc_html( $f['q'] ); ?></h3><span class="vfc-hub-faq-icon" aria-hidden="true"></span></summary>
						<p><?php echo esc_html( $f['a'] ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>

	<?php
	// Same orange programme band as the course and lesson pages, for the first course on the page.
	$vfc_first = ! empty( $wp_query->posts ) ? $wp_query->posts[0] : null;
	$vfc_prog  = $vfc_first ? vfc_programme_link( $vfc_first->ID ) : null;
	echo vfc_programme_band( $vfc_prog, 'hub_band' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
	?>
</div>
<?php
get_footer();
