<?php
/**
 * Hub: /{base}/  (layout from the Figma "01 Free courses hub" frame)
 */
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;

$vfc_cats  = array();
$vfc_names = array();
foreach ( $wp_query->posts as $vfc_p ) {
	$vfc_cats[ vfc_course_category( $vfc_p->ID ) ] = true;
	$vfc_names[] = vfc_short_title( $vfc_p->ID );
	$vfc_names[] = $vfc_p->post_title;
	$vfc_names[] = vfc_cert_title( $vfc_p->ID );
	$vfc_names[] = (string) vfc_meta( $vfc_p->ID, 'coming_name' );
}
$vfc_soon = vfc_hub_coming( $vfc_names );
foreach ( $vfc_soon as $vfc_s ) {
	$vfc_cats[ $vfc_s[1] ] = true;
}
?>
<div class="vfc vfc-hub vfc-x">
	<?php vfc_preview_banner(); ?>

	<header class="vfc-xh-hero">
		<div class="vfc-xh-hero-in">
			<div class="vfc-xh-hero-copy">
				<p class="vfc-xh-over">Free certification courses</p>
				<h1>Learn AI skills for free.<br>Earn a <?php echo esc_html( vfc_opt( 'brand' ) ); ?> certificate.</h1>
				<p class="vfc-xh-lead">Short, self-paced courses by <?php echo esc_html( vfc_opt( 'brand' ) ); ?>. Start in minutes, finish in a weekend.</p>
				<?php if ( have_posts() ) : ?><a class="vfc-xbtn vfc-xbtn-white" href="#vfc-courses">Browse all courses</a><?php endif; ?>
			</div>
			<?php echo vfc_certificate_html( 'Your name', 'Your course name', 'vfc-cert-hero vfc-xh-cert' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<section class="vfc-xh-all" id="vfc-courses" aria-labelledby="vfc-courses-h">
			<div class="vfc-xh-all-head">
				<div>
					<p class="vfc-x-over">All courses</p>
					<h2 id="vfc-courses-h">Pick a course and start learning</h2>
				</div>
				<label class="vfc-xh-search"><span class="screen-reader-text">Search free courses</span><input type="search" placeholder="Search free courses" data-vfc-search autocomplete="off"></label>
			</div>
			<?php if ( count( $vfc_cats ) > 1 ) : ?>
				<div class="vfc-xh-chips" role="group" aria-label="Filter by category">
					<button type="button" class="is-on" data-vfc-cat="" aria-pressed="true">All</button>
					<?php foreach ( array_keys( $vfc_cats ) as $vfc_c ) : ?>
						<button type="button" data-vfc-cat="<?php echo esc_attr( $vfc_c ); ?>" aria-pressed="false"><?php echo esc_html( $vfc_c ); ?></button>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<div class="vfc-xh-cards">
				<?php
				while ( have_posts() ) :
					the_post();
					$cid    = get_the_ID();
					$counts = vfc_course_counts( $cid );
					$cat    = vfc_course_category( $cid );
					$hours  = vfc_course_hours( $cid );
					$facts  = array_filter( array(
						$counts['lessons'] ? sprintf( _n( '%d lesson', '%d lessons', $counts['lessons'] ), $counts['lessons'] ) : '',
						$hours ? $hours . ' ' . ( '1' === $hours ? 'hr' : 'hrs' ) : vfc_meta( $cid, 'duration' ),
						vfc_meta( $cid, 'level' ),
					) );
					?>
					<a class="vfc-card vfc-xcard" href="<?php the_permalink(); ?>" data-course="<?php echo esc_attr( $cid ); ?>" data-total="<?php echo esc_attr( $counts['lessons'] ); ?>" data-cat="<?php echo esc_attr( $cat ); ?>">
						<span class="vfc-xcard-art"><img src="<?php echo esc_url( vfc_card_art_url( $cid ) ); ?>" width="410" height="130" alt="" loading="lazy" decoding="async"><span class="vfc-xcard-free">Free</span><?php $badge = vfc_meta( $cid, 'badge' ); if ( $badge ) : ?><span class="vfc-xcard-new"><?php echo esc_html( $badge ); ?></span><?php endif; ?></span>
						<span class="vfc-xcard-body">
							<span class="vfc-xcard-cat"><?php echo esc_html( $cat ); ?></span>
							<h3><?php echo esc_html( vfc_short_title( $cid ) ); ?></h3>
							<span class="vfc-xcard-facts"><?php echo esc_html( implode( ' · ', $facts ) ); ?></span>
							<span class="vfc-card-progress" hidden><span class="vfc-meter"><span></span></span><small></small></span>
							<span class="vfc-xcard-foot"><span class="vfc-xcard-cert">✓ Certificate included</span><span class="vfc-card-go">Start course<svg viewBox="0 0 20 20" aria-hidden="true"><path d="M4 10h11M11 5l5 5-5 5" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="square"/></svg></span></span>
						</span>
					</a>
				<?php endwhile; ?>
				<?php foreach ( $vfc_soon as $vfc_s ) : ?>
					<div class="vfc-card vfc-xcard is-soon" data-cat="<?php echo esc_attr( $vfc_s[1] ); ?>" aria-disabled="true">
						<span class="vfc-xcard-art"><img src="<?php echo esc_url( vfc_card_art_src( $vfc_s[2] ) ); ?>" width="410" height="130" alt="" loading="lazy" decoding="async"><span class="vfc-xcard-free">Free</span><span class="vfc-xcard-new">Coming soon</span></span>
						<span class="vfc-xcard-body">
							<span class="vfc-xcard-cat"><?php echo esc_html( $vfc_s[1] ); ?></span>
							<h3><?php echo esc_html( $vfc_s[0] ); ?></h3>
							<span class="vfc-xcard-facts"><?php echo esc_html( $vfc_s[3] ? $vfc_s[3] : 'Free course with certificate, launching soon' ); ?></span>
							<span class="vfc-xcard-foot"><span class="vfc-xcard-cert">✓ Certificate included</span><span class="vfc-card-go">Coming soon</span></span>
						</span>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="vfc-xh-none" hidden>No course matches that search yet.</p>
		</section>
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
</div>
<?php
get_footer();
