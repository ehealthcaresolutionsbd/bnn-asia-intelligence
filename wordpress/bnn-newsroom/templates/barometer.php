<?php
/**
 * Press Freedom Barometer page (/barometer/). Wraps the existing
 * [bnn_asia_ultimate] database with a newsroom hero and Asia-wide totals.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$counts = bnn_nr_case_counts( '' );
$total  = array_sum( $counts );
$labels = array(
	'Killed'     => __( 'Journalists killed', 'bnn-newsroom' ),
	'Imprisoned' => __( 'Journalists imprisoned', 'bnn-newsroom' ),
	'Missing'    => __( 'Journalists missing', 'bnn-newsroom' ),
);
?>
<main id="bnn-main" class="bnn-index bnn-baro" role="main">
	<header class="bnn-hero bnn-baro__hero">
		<div class="bnn-wrap bnn-hero__inner">
			<p class="bnn-kicker"><?php esc_html_e( 'Press Freedom Barometer', 'bnn-newsroom' ); ?></p>
			<h1 class="bnn-hero__title"><?php esc_html_e( 'Every journalist attacked in Asia, on the record.', 'bnn-newsroom' ); ?></h1>
			<p class="bnn-baro__lead"><?php esc_html_e( 'BNN Asia documents journalists and media workers killed, imprisoned or missing because of their work. Each case is checked by our research team and kept on a permanent public record.', 'bnn-newsroom' ); ?></p>
			<div class="bnn-stats">
				<?php foreach ( $labels as $k => $label ) : ?>
					<div class="bnn-stat bnn-stat--<?php echo esc_attr( strtolower( $k ) ); ?>">
						<span class="bnn-stat__n"><?php echo esc_html( number_format_i18n( $counts[ $k ] ) ); ?></span>
						<span class="bnn-stat__l"><?php echo esc_html( $label ); ?></span>
						<span class="bnn-stat__bar"><span style="width:<?php echo $total ? (int) round( 100 * $counts[ $k ] / $total ) : 0; ?>%"></span></span>
					</div>
				<?php endforeach; ?>
			</div>
			<p class="bnn-baro__note"><?php printf( esc_html__( '%s verified case records across Asia · updated continuously', 'bnn-newsroom' ), esc_html( number_format_i18n( $total ) ) ); ?></p>
		</div>
		<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
	</header>
	<section class="bnn-wrap bnn-baro__how">
		<div><span class="bnn-baro__num">01</span><h3><?php esc_html_e( 'Monitored', 'bnn-newsroom' ); ?></h3><p><?php esc_html_e( 'Reports from correspondents, partner organisations and media across the region.', 'bnn-newsroom' ); ?></p></div>
		<div><span class="bnn-baro__num">02</span><h3><?php esc_html_e( 'Verified', 'bnn-newsroom' ); ?></h3><p><?php esc_html_e( 'Each case is cross-checked before it is added, and corrected when new facts emerge.', 'bnn-newsroom' ); ?></p></div>
		<div><span class="bnn-baro__num">03</span><h3><?php esc_html_e( 'Recorded', 'bnn-newsroom' ); ?></h3><p><?php esc_html_e( 'Cases stay on the public record so that no attack on the press is forgotten.', 'bnn-newsroom' ); ?></p></div>
	</section>
	<section class="bnn-wrap bnn-baro__db">
		<div class="bnn-section-head"><p class="bnn-kicker"><?php esc_html_e( 'Database', 'bnn-newsroom' ); ?></p><h2><?php esc_html_e( 'Search the case records', 'bnn-newsroom' ); ?></h2></div>
		<div class="bnn-baro__app"><?php echo do_shortcode( '[bnn_asia_ultimate]' ); // phpcs:ignore ?></div>
	</section>
	<section class="bnn-alertband"><div class="bnn-wrap bnn-alertband__in">
		<div><p class="bnn-alertband__k"><?php esc_html_e( 'Report a case', 'bnn-newsroom' ); ?></p><h2><?php esc_html_e( 'Know of a journalist under attack?', 'bnn-newsroom' ); ?></h2><p><?php esc_html_e( 'Send us verified details. We protect our sources.', 'bnn-newsroom' ); ?></p></div>
		<a class="bnn-btn bnn-btn--white" href="mailto:info@bnnasia.org">info@bnnasia.org</a>
	</div></section>
</main>
<?php
get_footer();
