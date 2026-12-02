<?php
/**
 * Country profile page (country_profile post type).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$country = get_the_title();
	$counts  = bnn_nr_case_counts( $country );
	$total   = array_sum( $counts );
	$index   = home_url( '/' . bnn_nr_index_slug() . '/' );
	$term    = get_term_by( 'name', $country, 'country_select' );

	$news = array();
	if ( $term ) {
		$news = get_posts(
			array(
				'post_type'      => 'country_news',
				'posts_per_page' => 6,
				'no_found_rows'  => true,
				'tax_query'      => array( array( 'taxonomy' => 'country_select', 'field' => 'term_id', 'terms' => $term->term_id ) ), // phpcs:ignore
			)
		);
	}
	$latest = $news ? $news[0] : null;
	?>
	<main id="bnn-main" class="bnn-country" role="main">
		<header class="bnn-chero">
			<div class="bnn-wrap bnn-chero__inner">
				<nav class="bnn-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bnn-newsroom' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bnn-newsroom' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( home_url( '/asia-index/' ) ); ?>"><?php esc_html_e( 'Countries', 'bnn-newsroom' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( $country ); ?></span>
				</nav>
				<div class="bnn-chero__title">
					<?php echo bnn_nr_flag( $country, 72 ); // phpcs:ignore ?>
					<div>
						<p class="bnn-kicker"><?php esc_html_e( 'Country profile · Press freedom & human rights', 'bnn-newsroom' ); ?></p>
						<h1><?php echo esc_html( $country ); ?></h1>
					</div>
				</div>
				<div class="bnn-stats">
					<?php
					$labels = array(
						'Killed'     => __( 'Journalists killed', 'bnn-newsroom' ),
						'Imprisoned' => __( 'Journalists imprisoned', 'bnn-newsroom' ),
						'Missing'    => __( 'Journalists missing', 'bnn-newsroom' ),
					);
					foreach ( $labels as $k => $label ) :
						?>
						<div class="bnn-stat bnn-stat--<?php echo esc_attr( strtolower( $k ) ); ?>">
							<span class="bnn-stat__n" data-count="<?php echo (int) $counts[ $k ]; ?>"><?php echo (int) $counts[ $k ]; ?></span>
							<span class="bnn-stat__l"><?php echo esc_html( $label ); ?></span>
							<span class="bnn-stat__bar"><span style="width:<?php echo $total ? (int) round( 100 * $counts[ $k ] / $total ) : 0; ?>%"></span></span>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="bnn-chero__src"><?php esc_html_e( 'Documented cases in the BNN Asia journalist database. Figures are updated as cases are verified.', 'bnn-newsroom' ); ?></p>
			</div>
		</header>

		<div class="bnn-wrap bnn-article__layout">
			<article class="bnn-article__main">
				<p class="bnn-kicker"><?php esc_html_e( 'Overview', 'bnn-newsroom' ); ?></p>
				<div class="bnn-article__body bnn-article__body--profile">
					<?php the_content(); ?>
				</div>
			</article>
			<aside class="bnn-article__aside">
				<div class="bnn-box">
					<p class="bnn-box__kicker"><?php esc_html_e( 'At a glance', 'bnn-newsroom' ); ?></p>
					<dl class="bnn-facts">
						<div><dt><?php esc_html_e( 'Documented cases', 'bnn-newsroom' ); ?></dt><dd><?php echo (int) $total; ?></dd></div>
						<div><dt><?php esc_html_e( 'BNN alerts', 'bnn-newsroom' ); ?></dt><dd><?php echo $term ? (int) $term->count : 0; ?></dd></div>
						<?php if ( $latest ) : ?>
							<div><dt><?php esc_html_e( 'Latest alert', 'bnn-newsroom' ); ?></dt><dd><?php echo esc_html( bnn_nr_datetime( $latest->ID, false ) ); ?></dd></div>
						<?php endif; ?>
					</dl>
					<a class="bnn-btn bnn-btn--block" href="<?php echo esc_url( home_url( '/asia-index/' ) ); ?>"><?php esc_html_e( 'BNN Asia Index 2026', 'bnn-newsroom' ); ?></a>
					<a class="bnn-btn bnn-btn--block bnn-btn--line" href="<?php echo esc_url( home_url( '/country-intelligence/' ) ); ?>"><?php esc_html_e( 'Country intelligence report', 'bnn-newsroom' ); ?></a>
					<a class="bnn-btn bnn-btn--block bnn-btn--line" href="<?php echo esc_url( home_url( '/compare-countries/' ) ); ?>"><?php esc_html_e( 'Compare countries', 'bnn-newsroom' ); ?></a>
				</div>
				<div class="bnn-box bnn-box--dark">
					<p class="bnn-box__kicker"><?php esc_html_e( 'How we work', 'bnn-newsroom' ); ?></p>
					<p><?php esc_html_e( 'Country assessments combine verified case data, a survey of BNN Asia members and correspondents across Asia, and machine-assisted media monitoring, reviewed by our editorial and research team.', 'bnn-newsroom' ); ?></p>
					<a class="bnn-link bnn-link--light" href="<?php echo esc_url( home_url( '/methodology/' ) ); ?>"><?php esc_html_e( 'Read the methodology', 'bnn-newsroom' ); ?> →</a>
				</div>
			</aside>
		</div>

		<section class="bnn-related">
			<div class="bnn-wrap">
				<div class="bnn-section-head">
					<p class="bnn-kicker"><?php esc_html_e( 'Country Monitoring', 'bnn-newsroom' ); ?></p>
					<h2><?php printf( esc_html__( 'Latest alerts on %s', 'bnn-newsroom' ), esc_html( $country ) ); ?></h2>
					<?php if ( $term ) : ?>
						<a class="bnn-link" href="<?php echo esc_url( add_query_arg( 'country', $term->slug, $index ) ); ?>"><?php esc_html_e( 'All alerts', 'bnn-newsroom' ); ?> →</a>
					<?php endif; ?>
				</div>
				<?php if ( $news ) : ?>
					<div class="bnn-grid">
						<?php foreach ( $news as $n ) { echo bnn_nr_card( $n->ID ); } // phpcs:ignore ?>
					</div>
				<?php else : ?>
					<div class="bnn-empty bnn-empty--inline">
						<p><?php printf( esc_html__( 'BNN Asia has not published an alert on %s yet. We continue to monitor the country.', 'bnn-newsroom' ), esc_html( $country ) ); ?></p>
						<a class="bnn-btn bnn-btn--line" href="<?php echo esc_url( $index ); ?>"><?php esc_html_e( 'See alerts from across Asia', 'bnn-newsroom' ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</main>
	<?php
endwhile;

get_footer();
