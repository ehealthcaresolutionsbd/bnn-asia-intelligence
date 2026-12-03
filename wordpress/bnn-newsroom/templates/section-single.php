<?php
/**
 * Single press release / subject publication.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
list( $type, $cfg ) = bnn_nr_current_section();
get_header();

while ( have_posts() ) :
	the_post();
	$id       = get_the_ID();
	$terms    = get_the_terms( $id, $cfg['tax'] );
	$terms    = ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();
	$topics   = ! empty( $cfg['topic'] ) ? get_the_terms( $id, $cfg['topic'] ) : array();
	$topic    = ( $topics && ! is_wp_error( $topics ) ) ? $topics[0]->name : '';
	$index    = home_url( '/' . $cfg['page'] . '/' );
	$thumb    = get_post_thumbnail_id( $id );
	$critical = 'Critical' === get_post_meta( $id, '_pr_urgency', true );
	?>
	<main id="bnn-main" class="bnn-article" role="main">
		<header class="bnn-hero<?php echo $thumb ? ' bnn-hero--image' : ''; ?>">
			<?php if ( $thumb ) : ?>
				<div class="bnn-hero__bg"><?php echo wp_get_attachment_image( $thumb, 'bnn-hero', false, array( 'loading' => 'eager', 'alt' => '' ) ); ?></div>
			<?php endif; ?>
			<div class="bnn-wrap bnn-hero__inner">
				<nav class="bnn-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'bnn-newsroom' ); ?>">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'bnn-newsroom' ); ?></a><span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $index ); ?>"><?php echo esc_html( $cfg['plural'] ); ?></a>
				</nav>
				<div class="bnn-hero__tags">
					<span class="bnn-tag bnn-tag--solid"><?php echo esc_html( $topic ? $topic : $cfg['label'] ); ?></span>
					<?php if ( $critical ) : ?><span class="bnn-tag bnn-tag--alert"><?php esc_html_e( 'Urgent appeal', 'bnn-newsroom' ); ?></span><?php endif; ?>
					<?php foreach ( array_slice( $terms, 0, 4 ) as $t ) : ?>
						<span class="bnn-tag bnn-tag--ghost"><?php echo bnn_nr_flag( $t->name, 18 ); // phpcs:ignore ?> <?php echo esc_html( $t->name ); ?></span>
					<?php endforeach; ?>
				</div>
				<h1 class="bnn-hero__title"><?php the_title(); ?></h1>
				<div class="bnn-hero__meta">
					<span><?php esc_html_e( 'BNN Asia', 'bnn-newsroom' ); ?></span><span class="bnn-dot" aria-hidden="true"></span>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( bnn_nr_datetime( $id, false ) ); ?></time><span class="bnn-dot" aria-hidden="true"></span>
					<span><?php printf( esc_html__( '%d min read', 'bnn-newsroom' ), (int) bnn_nr_reading_time( $id ) ); ?></span>
				</div>
			</div>
			<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
		</header>
		<div class="bnn-wrap bnn-article__layout">
			<article class="bnn-article__main">
				<div class="bnn-article__body"><?php echo bnn_nr_raw_content( $id ); // phpcs:ignore ?></div>
				<?php echo bnn_nr_share( $id ); // phpcs:ignore ?>
			</article>
			<aside class="bnn-article__aside">
				<div class="bnn-box">
					<p class="bnn-box__kicker"><?php echo esc_html( $cfg['label'] ); ?></p>
					<dl class="bnn-facts">
						<div><dt><?php esc_html_e( 'Published', 'bnn-newsroom' ); ?></dt><dd><?php echo esc_html( get_the_date( 'j M Y' ) ); ?></dd></div>
						<?php if ( $terms ) : ?><div><dt><?php esc_html_e( 'Countries', 'bnn-newsroom' ); ?></dt><dd><?php echo esc_html( implode( ', ', wp_list_pluck( array_slice( $terms, 0, 3 ), 'name' ) ) . ( count( $terms ) > 3 ? ' +' . ( count( $terms ) - 3 ) : '' ) ); ?></dd></div><?php endif; ?>
						<?php if ( $topic ) : ?><div><dt><?php esc_html_e( 'Subject', 'bnn-newsroom' ); ?></dt><dd><?php echo esc_html( $topic ); ?></dd></div><?php endif; ?>
					</dl>
					<a class="bnn-btn bnn-btn--block bnn-btn--line" href="<?php echo esc_url( $index ); ?>"><?php printf( esc_html__( 'All %s', 'bnn-newsroom' ), esc_html( strtolower( $cfg['plural'] ) ) ); ?></a>
				</div>
				<div class="bnn-box bnn-box--dark">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Media contact', 'bnn-newsroom' ); ?></p>
					<p><?php esc_html_e( 'For interviews and comment, contact the BNN Asia press office.', 'bnn-newsroom' ); ?></p>
					<a class="bnn-btn bnn-btn--block" href="mailto:info@bnnasia.org">info@bnnasia.org</a>
				</div>
			</aside>
		</div>
		<?php
		$more = get_posts( array( 'post_type' => $type, 'posts_per_page' => 3, 'post__not_in' => array( $id ), 'no_found_rows' => true ) );
		if ( $more ) :
			?>
			<section class="bnn-related"><div class="bnn-wrap">
				<div class="bnn-section-head"><p class="bnn-kicker"><?php esc_html_e( 'Keep reading', 'bnn-newsroom' ); ?></p><h2><?php printf( esc_html__( 'More %s', 'bnn-newsroom' ), esc_html( strtolower( $cfg['plural'] ) ) ); ?></h2><a class="bnn-link" href="<?php echo esc_url( $index ); ?>"><?php esc_html_e( 'View all', 'bnn-newsroom' ); ?> →</a></div>
				<div class="bnn-grid"><?php foreach ( $more as $m ) { echo bnn_nr_card( $m->ID, 'bnn-card', array( 'tax' => $cfg['tax'], 'base' => $index, 'cta' => $cfg['cta'], 'label' => $cfg['label'] ) ); } // phpcs:ignore ?></div>
			</div></section>
		<?php endif; ?>
	</main>
	<?php
endwhile;
get_footer();
