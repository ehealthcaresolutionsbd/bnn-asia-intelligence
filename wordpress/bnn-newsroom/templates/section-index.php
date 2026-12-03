<?php
/**
 * Listing for press releases (/press/) and subject publications (/subjects/).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$sec = bnn_nr_current_section();
if ( ! $sec ) {
	include get_page_template();
	return;
}
list( $type, $cfg ) = $sec;
get_header();

$base     = get_permalink();
$selected = isset( $_GET['country'] ) ? sanitize_title( wp_unslash( $_GET['country'] ) ) : ''; // phpcs:ignore
$paged    = max( 1, isset( $_GET['pg'] ) ? (int) $_GET['pg'] : 1 ); // phpcs:ignore
$used     = get_terms( array( 'taxonomy' => $cfg['tax'], 'hide_empty' => true, 'orderby' => 'name' ) );
$current  = $selected ? get_term_by( 'slug', $selected, $cfg['tax'] ) : null;

$args = array( 'post_type' => $type, 'posts_per_page' => 12, 'paged' => $paged, 'post_status' => 'publish' );
if ( $current ) {
	$args['tax_query'] = array( array( 'taxonomy' => $cfg['tax'], 'field' => 'term_id', 'terms' => $current->term_id ) ); // phpcs:ignore
}
$q = new WP_Query( $args );
?>
<main id="bnn-main" class="bnn-index" role="main">
	<header class="bnn-index__head">
		<div class="bnn-wrap">
			<p class="bnn-kicker"><?php echo esc_html( $cfg['plural'] ); ?></p>
			<h1><?php echo esc_html( $current ? $cfg['title'] . ': ' . $current->name : $cfg['title'] ); ?></h1>
			<p class="bnn-index__lead"><?php echo esc_html( $cfg['lead'] ); ?></p>
			<?php if ( $used && ! is_wp_error( $used ) && count( $used ) > 1 ) : ?>
				<nav class="bnn-filter" aria-label="<?php esc_attr_e( 'Filter by country', 'bnn-newsroom' ); ?>">
					<a class="bnn-chip<?php echo $current ? '' : ' is-active'; ?>" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'All countries', 'bnn-newsroom' ); ?></a>
					<?php foreach ( $used as $t ) : ?>
						<a class="bnn-chip<?php echo ( $current && $current->term_id === $t->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'country', $t->slug, $base ) ); ?>"><?php echo bnn_nr_flag( $t->name, 18 ); // phpcs:ignore ?> <?php echo esc_html( $t->name ); ?> <span class="bnn-chip__n"><?php echo (int) $t->count; ?></span></a>
					<?php endforeach; ?>
				</nav>
			<?php endif; ?>
		</div>
	</header>
	<div class="bnn-wrap bnn-index__body">
		<?php if ( $q->have_posts() ) : ?>
			<div class="bnn-grid">
				<?php
				while ( $q->have_posts() ) {
					$q->the_post();
					echo bnn_nr_card( get_the_ID(), 'bnn-card', array( 'tax' => $cfg['tax'], 'base' => $base, 'cta' => $cfg['cta'], 'label' => $cfg['label'] ) ); // phpcs:ignore
				}
				wp_reset_postdata();
				?>
			</div>
			<?php if ( $q->max_num_pages > 1 ) : ?>
				<nav class="bnn-pager" aria-label="<?php esc_attr_e( 'Pagination', 'bnn-newsroom' ); ?>">
					<?php
					for ( $p = 1; $p <= $q->max_num_pages; $p++ ) {
						$url = add_query_arg( array_filter( array( 'country' => $selected, 'pg' => $p > 1 ? $p : null ) ), $base );
						printf( '<a class="bnn-pager__n%s" href="%s">%d</a>', $p === $paged ? ' is-active' : '', esc_url( $url ), (int) $p );
					}
					?>
				</nav>
			<?php endif; ?>
		<?php else : ?>
			<div class="bnn-empty"><h2><?php esc_html_e( 'Nothing published here yet.', 'bnn-newsroom' ); ?></h2><a class="bnn-btn" href="<?php echo esc_url( $base ); ?>"><?php esc_html_e( 'See all', 'bnn-newsroom' ); ?></a></div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
