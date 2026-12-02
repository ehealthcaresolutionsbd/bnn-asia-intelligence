<?php
/**
 * Single country news alert.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

while ( have_posts() ) :
	the_post();
	$id      = get_the_ID();
	$term    = bnn_nr_country_term( $id );
	$country = $term ? $term->name : '';
	$title   = get_the_title();
	$alert   = bnn_nr_is_alert( $title );
	$index   = home_url( '/' . bnn_nr_index_slug() . '/' );
	$thumb   = get_post_thumbnail_id( $id );
	$caption = $thumb ? wp_get_attachment_caption( $thumb ) : '';
	$updated = get_the_modified_time( 'U' ) - get_the_time( 'U' ) > DAY_IN_SECONDS;
	?>
	<main id="bnn-main" class="bnn-article" role="main">

		<header class="bnn-hero<?php echo $thumb ? ' bnn-hero--image' : ''; ?>">
			<?php if ( $thumb ) : ?>
				<div class="bnn-hero__bg"><?php echo wp_get_attachment_image( $thumb, 'bnn-hero', false, array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) ); ?></div>
			<?php endif; ?>
			<div class="bnn-wrap bnn-hero__inner">
				<nav class="bnn-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bnn-newsroom' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bnn-newsroom' ); ?></a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $index ); ?>"><?php esc_html_e( 'Country News', 'bnn-newsroom' ); ?></a>
					<?php if ( $term ) : ?>
						<span aria-hidden="true">/</span>
						<a href="<?php echo esc_url( add_query_arg( 'country', $term->slug, $index ) ); ?>"><?php echo esc_html( $country ); ?></a>
					<?php endif; ?>
				</nav>
				<div class="bnn-hero__tags">
					<?php if ( $term ) : ?>
						<span class="bnn-tag bnn-tag--solid"><?php echo bnn_nr_flag( $country, 22 ); // phpcs:ignore ?> <?php echo esc_html( $country ); ?></span>
					<?php endif; ?>
					<?php if ( $alert ) : ?><span class="bnn-tag bnn-tag--alert"><?php esc_html_e( 'Alert', 'bnn-newsroom' ); ?></span><?php endif; ?>
					<span class="bnn-tag bnn-tag--ghost"><?php esc_html_e( 'Country Monitoring', 'bnn-newsroom' ); ?></span>
				</div>
				<h1 class="bnn-hero__title"><?php echo esc_html( bnn_nr_clean_title( $title ) ); ?></h1>
				<div class="bnn-hero__meta">
					<span><?php esc_html_e( 'By BNN Asia', 'bnn-newsroom' ); ?></span>
					<span class="bnn-dot" aria-hidden="true"></span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( bnn_nr_datetime( $id ) ); ?></time>
					<?php if ( $updated ) : ?>
						<span class="bnn-dot" aria-hidden="true"></span>
						<span><?php printf( esc_html__( 'Updated %s', 'bnn-newsroom' ), esc_html( wp_date( 'j F Y', get_the_modified_time( 'U' ) ) ) ); ?></span>
					<?php endif; ?>
					<span class="bnn-dot" aria-hidden="true"></span>
					<span><?php printf( esc_html( _n( '%d min read', '%d min read', bnn_nr_reading_time( $id ), 'bnn-newsroom' ) ), (int) bnn_nr_reading_time( $id ) ); ?></span>
				</div>
			</div>
			<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
		</header>

		<div class="bnn-wrap bnn-article__layout">
			<article class="bnn-article__main" id="post-<?php echo (int) $id; ?>">
				<?php if ( $thumb && $caption ) : ?>
					<p class="bnn-figcaption"><?php echo wp_kses_post( $caption ); ?></p>
				<?php endif; ?>
				<div class="bnn-article__body">
					<?php echo bnn_nr_article_content( $id ); // phpcs:ignore -- filtered post content ?>
				</div>
				<?php echo bnn_nr_share( $id ); // phpcs:ignore ?>
			</article>

			<aside class="bnn-article__aside" aria-label="<?php esc_attr_e( 'About this alert', 'bnn-newsroom' ); ?>">
				<div class="bnn-box">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Country file', 'bnn-newsroom' ); ?></p>
					<?php if ( $term ) : ?>
						<p class="bnn-box__country"><?php echo bnn_nr_flag( $country, 32 ); // phpcs:ignore ?> <?php echo esc_html( $country ); ?></p>
						<?php
						$profile = get_page_by_path( sanitize_title( $country ), OBJECT, 'country_profile' );
						if ( $profile ) :
							?>
							<a class="bnn-btn bnn-btn--block" href="<?php echo esc_url( get_permalink( $profile ) ); ?>"><?php esc_html_e( 'Country profile', 'bnn-newsroom' ); ?></a>
						<?php endif; ?>
						<a class="bnn-btn bnn-btn--block bnn-btn--line" href="<?php echo esc_url( add_query_arg( 'country', $term->slug, $index ) ); ?>"><?php printf( esc_html__( 'All alerts on %s', 'bnn-newsroom' ), esc_html( $country ) ); ?></a>
					<?php endif; ?>
				</div>
				<div class="bnn-box bnn-box--dark">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Report a case', 'bnn-newsroom' ); ?></p>
					<p><?php esc_html_e( 'Are you a journalist or rights defender in Asia facing threats? BNN Asia documents cases and advocates for those targeted.', 'bnn-newsroom' ); ?></p>
					<a class="bnn-btn bnn-btn--block" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact BNN Asia', 'bnn-newsroom' ); ?></a>
				</div>
			</aside>
		</div>

		<?php
		$related_args = array(
			'post_type'           => 'country_news',
			'posts_per_page'      => 3,
			'post__not_in'        => array( $id ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		);
		if ( $term ) {
			$related_args['tax_query'] = array( array( 'taxonomy' => 'country_select', 'field' => 'term_id', 'terms' => $term->term_id ) ); // phpcs:ignore
		}
		$related = get_posts( $related_args );
		if ( count( $related ) < 3 ) {
			$more    = get_posts( array( 'post_type' => 'country_news', 'posts_per_page' => 3 - count( $related ), 'post__not_in' => array_merge( array( $id ), wp_list_pluck( $related, 'ID' ) ), 'no_found_rows' => true ) );
			$related = array_merge( $related, $more );
		}
		if ( $related ) :
			?>
			<section class="bnn-related">
				<div class="bnn-wrap">
					<div class="bnn-section-head">
						<p class="bnn-kicker"><?php esc_html_e( 'Keep reading', 'bnn-newsroom' ); ?></p>
						<h2><?php esc_html_e( 'More from Country Monitoring', 'bnn-newsroom' ); ?></h2>
						<a class="bnn-link" href="<?php echo esc_url( $index ); ?>"><?php esc_html_e( 'View all alerts', 'bnn-newsroom' ); ?> →</a>
					</div>
					<div class="bnn-grid">
						<?php foreach ( $related as $r ) { echo bnn_nr_card( $r->ID ); } // phpcs:ignore ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
