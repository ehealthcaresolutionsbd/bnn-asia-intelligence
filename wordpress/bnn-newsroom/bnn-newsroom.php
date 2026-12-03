<?php
/**
 * Plugin Name: BNN Asia Newsroom
 * Description: Professional newsroom templates for BNN Asia: country news articles, the Country News index and country profile pages. Uses the existing country_news, country_profile and journalist data; nothing is deleted or rewritten.
 * Version: 1.3.1
 * Author: BNN Asia
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: bnn-newsroom
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BNN_NR_VER', '1.3.1' );
define( 'BNN_NR_DIR', plugin_dir_path( __FILE__ ) );
define( 'BNN_NR_URL', plugin_dir_url( __FILE__ ) );

require_once BNN_NR_DIR . 'includes/site-fixes.php';

/* ------------------------------------------------------------------------
 * Templates
 * --------------------------------------------------------------------- */

/** Slug of the page that lists all country news (existing page). */
function bnn_nr_index_slug() {
	return apply_filters( 'bnn_nr_index_slug', 'country-news' );
}

function bnn_nr_is_index_page() {
	return is_page( bnn_nr_index_slug() );
}

function bnn_nr_is_contact_page() {
	return is_page( apply_filters( 'bnn_nr_contact_slug', 'contact' ) );
}

/** Section pages handled by the newsroom (page slug => template). */
function bnn_nr_pages() {
	return apply_filters( 'bnn_nr_pages', array(
		'press'       => 'section-index.php',
		'subjects'    => 'section-index.php',
		'barometer'   => 'barometer.php',
		'asia-ranking'=> 'asia-ranking.php',
		'membership'        => 'membership.php',
		'membership-verify' => 'membership-verify.php',
	) );
}

/** Configuration for press releases and subject publications. */
function bnn_nr_sections() {
	return array(
		'press_release' => array( 'page' => 'press', 'tax' => 'press_location', 'label' => __( 'Press release', 'bnn-newsroom' ), 'plural' => __( 'Press releases', 'bnn-newsroom' ), 'title' => __( 'Statements and press releases', 'bnn-newsroom' ), 'lead' => __( 'Official statements from BNN Asia on press freedom, the safety of journalists and human rights across Asia.', 'bnn-newsroom' ), 'cta' => __( 'Read the statement', 'bnn-newsroom' ) ),
		'subject_post'  => array( 'page' => 'subjects', 'tax' => 'subj_location', 'topic' => 'subj_category', 'label' => __( 'Analysis', 'bnn-newsroom' ), 'plural' => __( 'Subjects', 'bnn-newsroom' ), 'title' => __( 'Analysis and subject publications', 'bnn-newsroom' ), 'lead' => __( 'In-depth publications by BNN Asia on the issues that shape press freedom, human rights and governance in Asia.', 'bnn-newsroom' ), 'cta' => __( 'Read the publication', 'bnn-newsroom' ) ),
	);
}

function bnn_nr_current_section() {
	foreach ( bnn_nr_sections() as $type => $cfg ) {
		if ( is_singular( $type ) || is_page( $cfg['page'] ) ) {
			return array( $type, $cfg );
		}
	}
	return null;
}

function bnn_nr_is_ours() {
	if ( is_singular( array( 'country_news', 'country_profile', 'journalist', 'press_release', 'subject_post' ) ) || bnn_nr_is_index_page() || bnn_nr_is_contact_page() ) {
		return true;
	}
	foreach ( array_keys( bnn_nr_pages() ) as $slug ) {
		if ( is_page( $slug ) ) {
			return true;
		}
	}
	return false;
}

/** Post content without the inline layouts the older plugins add through the_content. */
function bnn_nr_raw_content( $post_id ) {
	$c = get_post_field( 'post_content', $post_id );
	$c = do_blocks( $c );
	$c = wptexturize( $c );
	$c = wpautop( $c );
	$c = shortcode_unautop( $c );
	$c = do_shortcode( $c );
	return function_exists( 'wp_filter_content_tags' ) ? wp_filter_content_tags( $c ) : $c;
}

add_filter( 'template_include', function ( $template ) {
	if ( is_singular( 'country_news' ) ) {
		return BNN_NR_DIR . 'templates/single-country-news.php';
	}
	if ( is_singular( 'country_profile' ) ) {
		return BNN_NR_DIR . 'templates/country-profile.php';
	}
	if ( bnn_nr_is_index_page() ) {
		return BNN_NR_DIR . 'templates/country-news-index.php';
	}
	if ( bnn_nr_is_contact_page() ) {
		return BNN_NR_DIR . 'templates/contact.php';
	}
	if ( is_singular( 'journalist' ) ) {
		return BNN_NR_DIR . 'templates/journalist.php';
	}
	if ( is_singular( array( 'press_release', 'subject_post' ) ) ) {
		return BNN_NR_DIR . 'templates/section-single.php';
	}
	foreach ( bnn_nr_pages() as $slug => $file ) {
		if ( is_page( $slug ) ) {
			return BNN_NR_DIR . 'templates/' . $file;
		}
	}
	return $template;
}, 99 );

add_action( 'wp_enqueue_scripts', function () {
	if ( bnn_nr_is_ours() ) {
		wp_enqueue_style( 'bnn-newsroom', BNN_NR_URL . 'assets/newsroom.css', array(), BNN_NR_VER );
		wp_enqueue_script( 'bnn-newsroom', BNN_NR_URL . 'assets/newsroom.js', array(), BNN_NR_VER, true );
	}
} );

/* Our membership templates carry their own styles; the plugin's generic
 * frontend sheet uses the same class names (.bnn-hero, .bnn-btn), so skip it there. */
add_action( 'wp_enqueue_scripts', function () {
	if ( is_page( array( 'membership', 'membership-verify' ) ) ) {
		wp_dequeue_style( 'bnn-mem-frontend' );
	}
}, 100 );

add_action( 'wp_enqueue_scripts', function () {
	if ( is_front_page() ) {
		wp_enqueue_style( 'bnn-newsroom-home', BNN_NR_URL . 'assets/home.css', array(), BNN_NR_VER );
	}
}, 30 );

add_filter( 'body_class', function ( $classes ) {
	if ( bnn_nr_is_ours() ) {
		$classes[] = 'bnn-newsroom';
	}
	return $classes;
} );

/* Better image sizes for cards and hero. */
add_action( 'after_setup_theme', function () {
	add_image_size( 'bnn-card', 800, 500, true );
	add_image_size( 'bnn-hero', 1920, 1080, false );
} );

/* ------------------------------------------------------------------------
 * Helpers
 * --------------------------------------------------------------------- */

/** ISO 3166 alpha-2 codes for the BNN Asia country list. */
function bnn_nr_iso() {
	return array(
		'Afghanistan' => 'AF', 'Armenia' => 'AM', 'Azerbaijan' => 'AZ', 'Bahrain' => 'BH', 'Bangladesh' => 'BD',
		'Bhutan' => 'BT', 'Brunei' => 'BN', 'Cambodia' => 'KH', 'China' => 'CN', 'Cyprus' => 'CY', 'Georgia' => 'GE',
		'India' => 'IN', 'Indonesia' => 'ID', 'Iran' => 'IR', 'Iraq' => 'IQ', 'Israel' => 'IL', 'Japan' => 'JP',
		'Jordan' => 'JO', 'Kazakhstan' => 'KZ', 'Kuwait' => 'KW', 'Kyrgyzstan' => 'KG', 'Laos' => 'LA',
		'Lebanon' => 'LB', 'Malaysia' => 'MY', 'Maldives' => 'MV', 'Mongolia' => 'MN', 'Myanmar' => 'MM',
		'Nepal' => 'NP', 'North Korea' => 'KP', 'Oman' => 'OM', 'Pakistan' => 'PK', 'Palestine' => 'PS',
		'Philippines' => 'PH', 'Qatar' => 'QA', 'Saudi Arabia' => 'SA', 'Singapore' => 'SG', 'South Korea' => 'KR',
		'Sri Lanka' => 'LK', 'Syria' => 'SY', 'Taiwan' => 'TW', 'Tajikistan' => 'TJ', 'Thailand' => 'TH',
		'Timor-Leste' => 'TL', 'Turkey' => 'TR', 'Turkmenistan' => 'TM', 'UAE' => 'AE',
		'United Arab Emirates' => 'AE', 'Uzbekistan' => 'UZ', 'Vietnam' => 'VN', 'Yemen' => 'YE',
	);
}

/** Flag as an image (emoji flags do not render on Windows). */
function bnn_nr_flag( $country, $w = 40 ) {
	$iso = bnn_nr_iso();
	if ( empty( $iso[ $country ] ) ) {
		return '';
	}
	$code = strtolower( $iso[ $country ] );
	return sprintf(
		'<img class="bnn-flag" src="%s" width="%d" height="%d" alt="%s" loading="lazy" decoding="async">',
		esc_url( 'https://flagcdn.com/w80/' . $code . '.png' ),
		(int) $w,
		(int) round( $w * 0.67 ),
		esc_attr( sprintf( /* translators: country */ __( 'Flag of %s', 'bnn-newsroom' ), $country ) )
	);
}

/** First country term of a country_news post. */
function bnn_nr_country_term( $post_id ) {
	$terms = get_the_terms( $post_id, 'country_select' );
	if ( empty( $terms ) || is_wp_error( $terms ) ) {
		return null;
	}
	return $terms[0];
}

/** Title without the "COUNTRY:" / "ALERT |" prefix used by the alert desk. */
function bnn_nr_clean_title( $title ) {
	$title = preg_replace( '/^[A-Z][A-Z \-]{1,30}:\s*/u', '', $title );
	$title = preg_replace( '/^ALERT\s*\|\s*/iu', '', $title );
	return trim( $title );
}

function bnn_nr_is_alert( $title ) {
	return (bool) preg_match( '/ALERT\s*\|/i', $title );
}

function bnn_nr_reading_time( $post_id ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	return max( 1, (int) ceil( $words / 220 ) );
}

function bnn_nr_excerpt( $post_id, $words = 28 ) {
	$text = has_excerpt( $post_id ) ? get_the_excerpt( $post_id ) : get_post_field( 'post_content', $post_id );
	$text = preg_replace( '/<p[^>]*class="[^"]*bnn-dateline[^"]*"[^>]*>.*?<\/p>/is', '', $text );
	$text = preg_replace( '/<figure\b.*?<\/figure>/is', '', $text );
	$text = preg_replace( '/^\s*<p[^>]*>\s*<strong[^>]*>[^<]{1,40}<\/strong>\s*[–-]\s*/u', '<p>', $text ); // drop dateline
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $text ) ), $words, '…' );
}

/** Date and time in the site timezone, e.g. "1 December 2026 · 10:03 AM EST". */
function bnn_nr_datetime( $post_id, $with_time = true ) {
	$ts   = get_post_timestamp( $post_id );
	$date = wp_date( 'j F Y', $ts );
	return $with_time ? $date . ' · ' . wp_date( 'g:i A T', $ts ) : $date;
}

/**
 * Post content for the single template: the hero already shows the date and the
 * featured image, so a leading dateline paragraph and a duplicate first image are left out.
 */
function bnn_nr_article_content( $post_id ) {
	$html = apply_filters( 'the_content', get_post_field( 'post_content', $post_id ) );
	$html = preg_replace( '/<p[^>]*class="[^"]*bnn-dateline[^"]*"[^>]*>.*?<\/p>/is', '', $html, 1 );
	$thumb = get_post_thumbnail_id( $post_id );
	if ( $thumb && preg_match( '/<figure\b[^>]*>.*?<\/figure>/is', $html, $m, PREG_OFFSET_CAPTURE ) && $m[0][1] < 400 ) {
		$src  = wp_get_attachment_url( $thumb );
		$base = $src ? preg_replace( '/\.[a-z]+$/i', '', basename( $src ) ) : '';
		if ( false !== strpos( $m[0][0], 'wp-image-' . $thumb ) || ( $base && false !== strpos( $m[0][0], $base ) ) ) {
			$html = substr_replace( $html, '', $m[0][1], strlen( $m[0][0] ) );
		}
	}
	return $html;
}

/** News card used on the index, country pages and related stories. */
function bnn_nr_card( $post_id, $size = 'bnn-card', $args = array() ) {
	$args    = wp_parse_args( $args, array( 'tax' => 'country_select', 'base' => home_url( '/' . bnn_nr_index_slug() . '/' ), 'cta' => __( 'Read the alert', 'bnn-newsroom' ), 'label' => '' ) );
	$terms   = get_the_terms( $post_id, $args['tax'] );
	$term    = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
	$title   = get_the_title( $post_id );
	$link    = get_permalink( $post_id );
	$alert   = bnn_nr_is_alert( $title ) || 'Critical' === get_post_meta( $post_id, '_pr_urgency', true );
	ob_start();
	?>
	<article class="bnn-card">
		<a class="bnn-card__media" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
			<?php
			if ( has_post_thumbnail( $post_id ) ) {
				echo get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy', 'sizes' => '(max-width: 760px) 100vw, 33vw' ) );
			} else {
				echo '<span class="bnn-card__placeholder"></span>';
			}
			?>
		</a>
		<div class="bnn-card__body">
			<div class="bnn-card__meta">
				<?php if ( $args['label'] ) : ?><span class="bnn-tag bnn-tag--dark"><?php echo esc_html( $args['label'] ); ?></span><?php endif; ?>
				<?php if ( $term ) : ?>
					<a class="bnn-tag" href="<?php echo esc_url( add_query_arg( 'country', $term->slug, $args['base'] ) ); ?>"><?php echo esc_html( $term->name ); ?></a>
				<?php endif; ?>
				<?php if ( $alert ) : ?><span class="bnn-tag bnn-tag--alert"><?php esc_html_e( 'Alert', 'bnn-newsroom' ); ?></span><?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( 'c', $post_id ) ); ?>"><?php echo esc_html( bnn_nr_datetime( $post_id, false ) ); ?></time>
			</div>
			<h3 class="bnn-card__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( bnn_nr_clean_title( $title ) ); ?></a></h3>
			<p class="bnn-card__excerpt"><?php echo esc_html( bnn_nr_excerpt( $post_id, 24 ) ); ?></p>
			<a class="bnn-card__more" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $args['cta'] ); ?> <span aria-hidden="true">→</span></a>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/** Share links (no third-party scripts). */
function bnn_nr_share( $post_id ) {
	$url   = rawurlencode( get_permalink( $post_id ) );
	$title = rawurlencode( wp_strip_all_tags( get_the_title( $post_id ) ) );
	$links = array(
		'X'        => "https://twitter.com/intent/tweet?url={$url}&text={$title}",
		'Facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
		'LinkedIn' => "https://www.linkedin.com/sharing/share-offsite/?url={$url}",
		'WhatsApp' => "https://wa.me/?text={$title}%20{$url}",
		'Email'    => "mailto:?subject={$title}&body={$url}",
	);
	$out = '<div class="bnn-share" aria-label="' . esc_attr__( 'Share this alert', 'bnn-newsroom' ) . '"><span class="bnn-share__label">' . esc_html__( 'Share', 'bnn-newsroom' ) . '</span>';
	foreach ( $links as $name => $href ) {
		$out .= '<a class="bnn-share__btn" href="' . esc_url( $href ) . '" target="_blank" rel="noopener nofollow">' . esc_html( $name ) . '</a>';
	}
	$out .= '<button type="button" class="bnn-share__btn bnn-copy" data-url="' . esc_attr( get_permalink( $post_id ) ) . '">' . esc_html__( 'Copy link', 'bnn-newsroom' ) . '</button></div>';
	return $out;
}

/**
 * Journalist case counts for one country (Killed / Imprisoned / Missing),
 * cached for 6 hours. Same rules as the Press Freedom Barometer.
 */
function bnn_nr_case_counts( $country ) {
	$key    = 'bnn_nr_counts_' . md5( $country );
	$counts = get_transient( $key );
	if ( is_array( $counts ) ) {
		return $counts;
	}
	$counts = array( 'Killed' => 0, 'Imprisoned' => 0, 'Missing' => 0 );
	$ids    = get_posts( array( 'post_type' => 'journalist', 'posts_per_page' => -1, 'fields' => 'ids', 'no_found_rows' => true ) );
	foreach ( $ids as $id ) {
		$loc = wp_get_post_terms( $id, 'location', array( 'fields' => 'names' ) );
		$cn  = ( ! is_wp_error( $loc ) && $loc ) ? $loc[0] : get_post_meta( $id, '_bnn_country', true );
		if ( '' !== $country && $cn !== $country ) {
			continue;
		}
		$st = wp_get_post_terms( $id, 'incident_type', array( 'fields' => 'names' ) );
		$st = ( ! is_wp_error( $st ) && $st ) ? $st[0] : '';
		if ( isset( $counts[ $st ] ) ) {
			$counts[ $st ]++;
		}
	}
	set_transient( $key, $counts, 6 * HOUR_IN_SECONDS );
	return $counts;
}

add_action( 'save_post_journalist', function () {
	global $wpdb;
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '\_transient\_bnn\_nr\_counts\_%' OR option_name LIKE '\_transient\_timeout\_bnn\_nr\_counts\_%'" ); // phpcs:ignore
} );

/* ------------------------------------------------------------------------
 * SEO: NewsArticle schema when Rank Math is not doing it.
 * --------------------------------------------------------------------- */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'country_news' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}
	$id    = get_queried_object_id();
	$img   = get_the_post_thumbnail_url( $id, 'full' );
	$data  = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'NewsArticle',
		'headline'      => wp_strip_all_tags( get_the_title( $id ) ),
		'datePublished' => get_the_date( 'c', $id ),
		'dateModified'  => get_the_modified_date( 'c', $id ),
		'image'         => $img ? array( $img ) : array(),
		'author'        => array( '@type' => 'Organization', 'name' => 'BNN Asia', 'url' => home_url( '/' ) ),
		'publisher'     => array( '@type' => 'Organization', 'name' => 'Borderless News Network Asia', 'url' => home_url( '/' ) ),
		'mainEntityOfPage' => get_permalink( $id ),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}, 20 );

/* ------------------------------------------------------------------------
 * Copy updates on Elementor-built research pages (the Elementor data is not touched).
 * --------------------------------------------------------------------- */
function bnn_nr_copy_fixes( $html ) {
	if ( ! is_page( 'methodology' ) ) {
		return $html;
	}
	return str_replace(
		'How BNN Asia builds its 2026 Asia Index from its own analysis of millions of news events, combined with official statistics. Every number shows its uncertainty, and every editorial change is published with a reason.',
		'How BNN Asia’s research team, country correspondents and members across Asia build the 2026 Asia Index — combining a country assessment survey, large-scale analysis of news data, verified incidents and official statistics, reviewed by our editorial board.',
		$html
	);
}
add_filter( 'elementor/frontend/the_content', 'bnn_nr_copy_fixes', 99 );
add_filter( 'the_content', 'bnn_nr_copy_fixes', 99 );
