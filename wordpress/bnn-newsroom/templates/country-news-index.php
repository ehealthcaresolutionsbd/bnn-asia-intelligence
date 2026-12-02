<?php
/**
 * Country News index (replaces the look of the existing /country-news/ page; the page itself is kept).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$index    = home_url( '/' . bnn_nr_index_slug() . '/' );
$selected = isset( $_GET['country'] ) ? sanitize_title( wp_unslash( $_GET['country'] ) ) : ''; // phpcs:ignore
$paged    = max( 1, get_query_var( 'paged' ), isset( $_GET['pg'] ) ? (int) $_GET['pg'] : 1 ); // phpcs:ignore
$terms    = get_terms( array( 'taxonomy' => 'country_select', 'hide_empty' => true, 'orderby' => 'name' ) );
$current  = $selected ? get_term_by( 'slug', $selected, 'country_select' ) : null;

$args = array(
	'post_type'      => 'country_news',
	'posts_per_page' => 13,
	'paged'          => $paged,
	'post_status'    => 'publish',
);
if ( $current ) {
	$args['tax_query'] = array( array( 'taxonomy' => 'country_select', 'field' => 'term_id', 'terms' => $current->term_id ) ); // phpcs:ignore
}
$q = new WP_Query( $args );
?>
<main id="bnn-main" class="bnn-index" role="main">
	<header class="bnn-index__head">
		<div class="bnn-wrap">
			<p class="bnn-kicker"><?php esc_html_e( 'Country Monitoring', 'bnn-newsroom' ); ?></p>
			<h1>
				<?php
				if ( $current ) {
					echo bnn_nr_flag( $current->name, 44 ) . ' '; // phpcs:ignore
					printf( esc_html__( 'Press freedom alerts: %s', 'bnn-newsroom' ), esc_html( $current->name ) );
				} else {
					esc_html_e( 'Press freedom alerts from across Asia', 'bnn-newsroom' );
				}
				?>
			</h1>
			<p class="bnn-index__lead"><?php esc_html_e( 'BNN Asia documents arrests, attacks, killings, enforced disappearances and legal harassment of journalists, online activists and human rights defenders, and calls for justice in every case.', 'bnn-newsroom' ); ?></p>

			<?php if ( $terms && ! is_wp_error( $terms ) ) : ?>
				<nav class="bnn-filter" aria-label="<?php esc_attr_e( 'Filter by country', 'bnn-newsroom' ); ?>">
					<a class="bnn-chip<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( $index ); ?>"><?php esc_html_e( 'All countries', 'bnn-newsroom' ); ?></a>
					<?php foreach ( $terms as $t ) : ?>
						<a class="bnn-chip<?php echo ( $current && $current->term_id === $t->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'country', $t->slug, $index ) ); ?>">
							<?php echo bnn_nr_flag( $t->name, 18 ); // phpcs:ignore ?> <?php echo esc_html( $t->name ); ?> <span class="bnn-chip__n"><?php echo (int) $t->count; ?></span>
						</a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</header>

	<div class="bnn-wrap bnn-index__body">
		<?php if ( $q->have_posts() ) : ?>
			<?php
			$i = 0;
			while ( $q->have_posts() ) :
				$q->the_post();
				$pid = get_the_ID();
				if ( 0 === $i && 1 === $paged ) :
					$term = bnn_nr_country_term( $pid );
					?>
					<article class="bnn-lead">
						<a class="bnn-lead__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
							<?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'large', array( 'loading' => 'eager', 'sizes' => '(max-width: 900px) 100vw, 60vw' ) ); } ?>
						</a>
						<div class="bnn-lead__body">
							<div class="bnn-card__meta">
								<span class="bnn-tag bnn-tag--solid"><?php esc_html_e( 'Latest', 'bnn-newsroom' ); ?></span>
								<?php if ( $term ) : ?><span class="bnn-tag"><?php echo esc_html( $term->name ); ?></span><?php endif; ?>
								<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( bnn_nr_datetime( $pid ) ); ?></time>
							</div>
							<h2 class="bnn-lead__title"><a href="<?php the_permalink(); ?>"><?php echo esc_html( bnn_nr_clean_title( get_the_title() ) ); ?></a></h2>
							<p class="bnn-lead__excerpt"><?php echo esc_html( bnn_nr_excerpt( $pid, 45 ) ); ?></p>
							<a class="bnn-btn" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read the full alert', 'bnn-newsroom' ); ?></a>
						</div>
					</article>
					<div class="bnn-grid">
					<?php
				else :
					if ( 0 === $i ) {
						echo '<div class="bnn-grid">';
					}
					echo bnn_nr_card( $pid ); // phpcs:ignore
				endif;
				$i++;
			endwhile;
			echo '</div>';
			wp_reset_postdata();

			if ( $q->max_num_pages > 1 ) :
				?>
				<nav class="bnn-pager" aria-label="<?php esc_attr_e( 'Pagination', 'bnn-newsroom' ); ?>">
					<?php
					for ( $p = 1; $p <= $q->max_num_pages; $p++ ) {
						$url = add_query_arg( array_filter( array( 'country' => $selected, 'pg' => $p > 1 ? $p : null ) ), $index );
						printf( '<a class="bnn-pager__n%s" href="%s"%s>%d</a>', $p === $paged ? ' is-active' : '', esc_url( $url ), $p === $paged ? ' aria-current="page"' : '', (int) $p );
					}
					?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<div class="bnn-empty">
				<h2><?php esc_html_e( 'No alerts published for this country yet.', 'bnn-newsroom' ); ?></h2>
				<p><?php esc_html_e( 'BNN Asia monitors every country in Asia. New alerts appear here as soon as they are verified.', 'bnn-newsroom' ); ?></p>
				<a class="bnn-btn" href="<?php echo esc_url( $index ); ?>"><?php esc_html_e( 'See all alerts', 'bnn-newsroom' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
