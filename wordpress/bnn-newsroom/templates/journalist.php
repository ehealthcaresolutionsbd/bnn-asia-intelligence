<?php
/**
 * Single journalist case record (/journalist/{slug}/).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$loc     = wp_get_post_terms( $id, 'location', array( 'fields' => 'names' ) );
	$country = ( ! is_wp_error( $loc ) && $loc ) ? $loc[0] : get_post_meta( $id, '_bnn_country', true );
	$st      = wp_get_post_terms( $id, 'incident_type', array( 'fields' => 'names' ) );
	$status  = ( ! is_wp_error( $st ) && $st ) ? $st[0] : '';
	$org     = get_post_meta( $id, '_bnn_org', true );
	$date    = get_post_meta( $id, '_bnn_date', true );
	$motive  = get_post_meta( $id, '_bnn_death_type', true );
	$thumb   = get_post_thumbnail_id( $id );
	$baro    = home_url( '/barometer/' );
	$status_class = $status ? strtolower( preg_replace( '/[^a-z]/i', '', $status ) ) : 'unknown';
	$status_label = array(
		'Killed'     => __( 'Killed', 'bnn-newsroom' ),
		'Imprisoned' => __( 'Imprisoned', 'bnn-newsroom' ),
		'Missing'    => __( 'Missing', 'bnn-newsroom' ),
	);
	$date_out = '';
	if ( $date ) {
		$ts       = strtotime( $date );
		$date_out = $ts ? date_i18n( 'j F Y', $ts ) : $date;
	}
	$body = trim( wp_strip_all_tags( get_post_field( 'post_content', $id ) ) );
	?>
	<main id="bnn-main" class="bnn-article bnn-case" role="main">
		<header class="bnn-hero bnn-case__hero">
			<div class="bnn-wrap bnn-hero__inner bnn-case__grid">
				<div>
					<nav class="bnn-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bnn-newsroom' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bnn-newsroom' ); ?></a><span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( $baro ); ?>"><?php esc_html_e( 'Press Freedom Barometer', 'bnn-newsroom' ); ?></a>
					</nav>
					<div class="bnn-hero__tags">
						<span class="bnn-status bnn-status--<?php echo esc_attr( $status_class ); ?>"><?php echo esc_html( isset( $status_label[ $status ] ) ? $status_label[ $status ] : ( $status ? $status : __( 'Case record', 'bnn-newsroom' ) ) ); ?></span>
						<?php if ( $country ) : ?><span class="bnn-tag bnn-tag--ghost"><?php echo bnn_nr_flag( $country, 18 ); // phpcs:ignore ?> <?php echo esc_html( $country ); ?></span><?php endif; ?>
					</div>
					<h1 class="bnn-hero__title"><?php the_title(); ?></h1>
					<p class="bnn-case__sub">
						<?php
						$bits = array_filter( array( $org, $country, $date_out ) );
						echo esc_html( $bits ? implode( ' · ', $bits ) : __( 'Journalist case record', 'bnn-newsroom' ) );
						?>
					</p>
				</div>
				<div class="bnn-case__portrait">
					<?php
					if ( $thumb ) {
						echo wp_get_attachment_image( $thumb, 'medium_large', false, array( 'loading' => 'eager', 'alt' => get_the_title() ) );
					} else {
						$initials = '';
						foreach ( array_slice( preg_split( '/\s+/', get_the_title() ), 0, 2 ) as $w ) {
							$initials .= function_exists( 'mb_substr' ) ? mb_substr( $w, 0, 1 ) : substr( $w, 0, 1 );
						}
						echo '<span class="bnn-case__initials" aria-hidden="true">' . esc_html( strtoupper( $initials ) ) . '</span>';
					}
					?>
				</div>
			</div>
			<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
		</header>
		<div class="bnn-wrap bnn-article__layout">
			<article class="bnn-article__main">
				<div class="bnn-case__facts">
					<div><span><?php esc_html_e( 'Status', 'bnn-newsroom' ); ?></span><strong><?php echo esc_html( $status ? $status : '—' ); ?></strong></div>
					<div><span><?php esc_html_e( 'Country', 'bnn-newsroom' ); ?></span><strong><?php echo esc_html( $country ? $country : '—' ); ?></strong></div>
					<div><span><?php esc_html_e( 'Media outlet', 'bnn-newsroom' ); ?></span><strong><?php echo esc_html( $org ? $org : '—' ); ?></strong></div>
					<div><span><?php esc_html_e( 'Date', 'bnn-newsroom' ); ?></span><strong><?php echo esc_html( $date_out ? $date_out : '—' ); ?></strong></div>
					<?php if ( $motive ) : ?><div><span><?php esc_html_e( 'Type / motive', 'bnn-newsroom' ); ?></span><strong><?php echo esc_html( $motive ); ?></strong></div><?php endif; ?>
				</div>
				<div class="bnn-article__body">
					<?php if ( $body ) : ?>
						<?php echo bnn_nr_raw_content( $id ); // phpcs:ignore ?>
					<?php else : ?>
						<p><?php echo esc_html( sprintf( __( 'BNN Asia has recorded this case as part of its Press Freedom Barometer, which documents journalists killed, imprisoned or missing in connection with their work across Asia. %s', 'bnn-newsroom' ), $country ? sprintf( __( 'This record relates to %s.', 'bnn-newsroom' ), $country ) : '' ) ); ?></p>
						<p><?php esc_html_e( 'Case records are reviewed and updated as new verified information becomes available. If you have information about this case, please contact our team.', 'bnn-newsroom' ); ?></p>
					<?php endif; ?>
				</div>
				<?php echo bnn_nr_share( $id ); // phpcs:ignore ?>
			</article>
			<aside class="bnn-article__aside">
				<div class="bnn-box">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Press Freedom Barometer', 'bnn-newsroom' ); ?></p>
					<p><?php esc_html_e( 'Every case is verified by BNN Asia and kept on record so that no attack on a journalist goes unnoticed.', 'bnn-newsroom' ); ?></p>
					<a class="bnn-btn bnn-btn--block" href="<?php echo esc_url( $baro ); ?>"><?php esc_html_e( 'Explore all cases', 'bnn-newsroom' ); ?></a>
				</div>
				<div class="bnn-box bnn-box--dark">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Have information?', 'bnn-newsroom' ); ?></p>
					<p><?php esc_html_e( 'Send verified details or corrections to our research desk. Sources are protected.', 'bnn-newsroom' ); ?></p>
					<a class="bnn-btn bnn-btn--block" href="mailto:info@bnnasia.org">info@bnnasia.org</a>
				</div>
			</aside>
		</div>
		<?php
		$q = array( 'post_type' => 'journalist', 'posts_per_page' => 4, 'post__not_in' => array( $id ), 'no_found_rows' => true );
		if ( $loc && ! is_wp_error( $loc ) ) {
			$q['tax_query'] = array( array( 'taxonomy' => 'location', 'field' => 'name', 'terms' => $country ) ); // phpcs:ignore
		}
		$others = get_posts( $q );
		if ( $others ) :
			?>
			<section class="bnn-related"><div class="bnn-wrap">
				<div class="bnn-section-head"><p class="bnn-kicker"><?php esc_html_e( 'Case records', 'bnn-newsroom' ); ?></p><h2><?php echo esc_html( $country ? sprintf( __( 'Other cases in %s', 'bnn-newsroom' ), $country ) : __( 'Other cases', 'bnn-newsroom' ) ); ?></h2><a class="bnn-link" href="<?php echo esc_url( $baro ); ?>"><?php esc_html_e( 'View all', 'bnn-newsroom' ); ?> →</a></div>
				<div class="bnn-cases">
					<?php
					foreach ( $others as $o ) :
						$os = wp_get_post_terms( $o->ID, 'incident_type', array( 'fields' => 'names' ) );
						$os = ( ! is_wp_error( $os ) && $os ) ? $os[0] : '';
						$oo = get_post_meta( $o->ID, '_bnn_org', true );
						?>
						<a class="bnn-casecard" href="<?php echo esc_url( get_permalink( $o ) ); ?>">
							<span class="bnn-status bnn-status--<?php echo esc_attr( $os ? strtolower( $os ) : 'unknown' ); ?>"><?php echo esc_html( $os ? $os : __( 'Case', 'bnn-newsroom' ) ); ?></span>
							<strong><?php echo esc_html( get_the_title( $o ) ); ?></strong>
							<span><?php echo esc_html( $oo ? $oo : '' ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div></section>
		<?php endif; ?>
	</main>
	<?php
endwhile;
get_footer();
