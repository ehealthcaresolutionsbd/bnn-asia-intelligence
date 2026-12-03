<?php
/**
 * Membership verification (/membership-verify/). Uses the BNN Membership
 * plugin's own lookup (read-only).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$number = '';
foreach ( array( 'bnn_id', 'id' ) as $k ) {
	if ( ! empty( $_GET[ $k ] ) ) { // phpcs:ignore
		$number = sanitize_text_field( wp_unslash( $_GET[ $k ] ) ); // phpcs:ignore
		break;
	}
}
$prefix = class_exists( 'BNN_Mem_Settings' ) ? BNN_Mem_Settings::get( 'number_prefix', 'BNNASIA' ) : 'BNNASIA';
?>
<main id="bnn-main" class="bnn-index bnn-mv" role="main">
	<header class="bnn-hero bnn-mv__hero">
		<div class="bnn-wrap bnn-hero__inner">
			<p class="bnn-kicker"><?php esc_html_e( 'Verification', 'bnn-newsroom' ); ?></p>
			<h1 class="bnn-hero__title"><?php esc_html_e( 'Verify a BNN Asia press ID', 'bnn-newsroom' ); ?></h1>
			<p class="bnn-baro__lead"><?php esc_html_e( 'Scan the QR code on the card or type the membership number to confirm that it is genuine and current.', 'bnn-newsroom' ); ?></p>
		</div>
		<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
	</header>
	<section class="bnn-wrap bnn-mv__wrap">
		<div class="bnn-mv__panel">
			<form class="bnn-mv__form" method="get" action="<?php echo esc_url( get_permalink() ); ?>">
				<label for="bnn-verify-id"><?php esc_html_e( 'Membership number', 'bnn-newsroom' ); ?></label>
				<div class="bnn-mv__row">
					<input type="text" id="bnn-verify-id" name="bnn_id" value="<?php echo esc_attr( $number ); ?>" placeholder="<?php echo esc_attr( $prefix . '260001' ); ?>" autocomplete="off" required>
					<button type="submit" class="bnn-btn"><?php esc_html_e( 'Verify', 'bnn-newsroom' ); ?></button>
				</div>
			</form>
			<?php if ( '' !== $number && class_exists( 'BNN_Mem_Cards' ) ) : ?>
				<div class="bnn-mv__result" role="status"><?php echo BNN_Mem_Cards::verification_result( $number ); // phpcs:ignore ?></div>
			<?php endif; ?>
		</div>
		<aside class="bnn-mv__info">
			<div class="bnn-box">
				<p class="bnn-box__kicker"><?php esc_html_e( 'What this check shows', 'bnn-newsroom' ); ?></p>
				<p><?php esc_html_e( 'A verified result confirms the holder’s name, photo, membership number, category, country and validity date. Nothing else about the member is disclosed.', 'bnn-newsroom' ); ?></p>
				<p><?php esc_html_e( 'If a number does not appear here, it was not issued by BNN Asia.', 'bnn-newsroom' ); ?></p>
			</div>
			<div class="bnn-box bnn-box--dark">
				<p class="bnn-box__kicker"><?php esc_html_e( 'Report a fake card', 'bnn-newsroom' ); ?></p>
				<p><?php esc_html_e( 'Seen a card that does not verify? Tell us so we can act.', 'bnn-newsroom' ); ?></p>
				<a class="bnn-btn bnn-btn--block" href="mailto:info@bnnasia.org?subject=Press%20ID%20verification">info@bnnasia.org</a>
			</div>
		</aside>
	</section>
</main>
<?php
get_footer();
