<?php
/**
 * Asia Ranking page (/asia-ranking/). Shows the 2025 reference ranking from
 * the existing [asia_ranking_index] tool until the BNN Asia Index 2026 is
 * released, with a clear "in progress" notice and source credit.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$research = home_url( '/methodology/' );
$survey   = home_url( '/country-survey/' );
?>
<main id="bnn-main" class="bnn-index bnn-rank" role="main">
	<header class="bnn-hero bnn-rank__hero">
		<div class="bnn-wrap bnn-hero__inner">
			<p class="bnn-kicker"><?php esc_html_e( 'Asia Ranking', 'bnn-newsroom' ); ?></p>
			<h1 class="bnn-hero__title"><?php esc_html_e( 'Press freedom across Asia, country by country.', 'bnn-newsroom' ); ?></h1>
			<p class="bnn-baro__lead"><?php esc_html_e( 'Below is the 2025 reference ranking. It will be replaced by the BNN Asia Index 2026 as soon as the final results are published.', 'bnn-newsroom' ); ?></p>
		</div>
		<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
	</header>

	<section class="bnn-wrap">
		<div class="bnn-upcoming">
			<div class="bnn-upcoming__badge"><span class="bnn-upcoming__pulse" aria-hidden="true"></span><?php esc_html_e( 'In progress', 'bnn-newsroom' ); ?></div>
			<div class="bnn-upcoming__text">
				<h2><?php esc_html_e( 'BNN Asia Index 2026 is being prepared', 'bnn-newsroom' ); ?></h2>
				<p><?php esc_html_e( 'A large BNN Asia team of researchers, country contributors and survey participants from across Asia is working on the 2026 edition, combining a human survey with large-scale media data. The final ranking will appear here once it is complete.', 'bnn-newsroom' ); ?></p>
			</div>
			<div class="bnn-upcoming__nums">
				<div><strong>48</strong><span><?php esc_html_e( 'countries', 'bnn-newsroom' ); ?></span></div>
				<div><strong>9.1M+</strong><span><?php esc_html_e( 'events analysed', 'bnn-newsroom' ); ?></span></div>
				<div><strong>96M+</strong><span><?php esc_html_e( 'articles reviewed', 'bnn-newsroom' ); ?></span></div>
			</div>
			<div class="bnn-upcoming__cta">
				<a class="bnn-btn" href="<?php echo esc_url( $survey ); ?>"><?php esc_html_e( 'Join the survey', 'bnn-newsroom' ); ?></a>
				<a class="bnn-btn bnn-btn--line" href="<?php echo esc_url( $research ); ?>"><?php esc_html_e( 'About the research', 'bnn-newsroom' ); ?></a>
			</div>
		</div>
	</section>

	<section class="bnn-wrap bnn-rank__tool">
		<div class="bnn-section-head"><p class="bnn-kicker"><?php esc_html_e( 'Reference ranking', 'bnn-newsroom' ); ?></p><h2><?php esc_html_e( '2025 ranking of Asian countries', 'bnn-newsroom' ); ?></h2></div>
		<div class="bnn-rank__app"><?php echo do_shortcode( '[asia_ranking_index]' ); // phpcs:ignore ?></div>
		<p class="bnn-rank__src"><?php esc_html_e( 'Source of the 2025 reference ranking and earlier years: RSF World Press Freedom Index. Shown for reference until the BNN Asia Index 2026 is published.', 'bnn-newsroom' ); ?></p>
	</section>
</main>
<?php
get_footer();
