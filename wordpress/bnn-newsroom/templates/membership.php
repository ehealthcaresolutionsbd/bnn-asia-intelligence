<?php
/**
 * Membership landing (/membership/). Reads categories from the BNN Membership
 * plugin (read-only); applications go to /membership-apply/.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$apply  = home_url( '/membership-apply/' );
$login  = home_url( '/membership-login/' );
$verify = home_url( '/membership-verify/' );
$cats   = class_exists( 'BNN_Mem_Categories' ) ? BNN_Mem_Categories::all( true ) : array();
$money  = function ( $c ) {
	if ( ! empty( $c['is_free'] ) || (float) $c['fee'] <= 0 ) {
		return __( 'Free', 'bnn-newsroom' );
	}
	return class_exists( 'BNN_Mem_Settings' ) ? BNN_Mem_Settings::money( $c['fee'] ) : number_format_i18n( (float) $c['fee'], 2 );
};
$benefits = array(
	array( 'id', __( 'Verifiable press ID', 'bnn-newsroom' ), __( 'A press ID card at standard card size, with a QR code anyone can check in seconds.', 'bnn-newsroom' ) ),
	array( 'cert', __( 'Certificate of membership', 'bnn-newsroom' ), __( 'A signed certificate for your office wall, your portfolio or your visa file.', 'bnn-newsroom' ) ),
	array( 'shield', __( 'Confidential support channel', 'bnn-newsroom' ), __( 'A direct, private line to our team when you are threatened, detained or at risk.', 'bnn-newsroom' ) ),
	array( 'bell', __( 'Country crisis alerts', 'bnn-newsroom' ), __( 'Alerts targeted to the country you are reporting from, when it matters most.', 'bnn-newsroom' ) ),
);
$icons = array(
	'id'     => '<path d="M3 6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="9" cy="11" r="2.2"/><path d="M5.8 16.5c.6-1.6 1.8-2.4 3.2-2.4s2.6.8 3.2 2.4M14 10h4M14 13.5h3"/>',
	'cert'   => '<path d="M6 3h12v12H6z"/><path d="M9 7h6M9 10h4"/><circle cx="12" cy="17" r="3"/><path d="m10.5 19.5-1 2.5 2.5-1 2.5 1-1-2.5"/>',
	'shield' => '<path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/><path d="m9 12 2 2 4-4"/>',
	'bell'   => '<path d="M6 16V11a6 6 0 1 1 12 0v5l1.5 2h-15z"/><path d="M10 20a2 2 0 0 0 4 0"/>',
);
?>
<main id="bnn-main" class="bnn-index bnn-mem" role="main">
	<header class="bnn-hero bnn-mem__hero">
		<div class="bnn-wrap bnn-hero__inner bnn-mem__grid">
			<div>
				<p class="bnn-kicker"><?php esc_html_e( 'BNN Asia membership', 'bnn-newsroom' ); ?></p>
				<h1 class="bnn-hero__title"><?php esc_html_e( 'A press identity that travels with you.', 'bnn-newsroom' ); ?></h1>
				<p class="bnn-baro__lead"><?php esc_html_e( 'Join a network of journalists across Asia: a verifiable press ID, a direct channel to our team when you are at risk, and crisis alerts for the country you report from.', 'bnn-newsroom' ); ?></p>
				<div class="bnn-mem__cta">
					<a class="bnn-btn" href="<?php echo esc_url( $apply ); ?>"><?php esc_html_e( 'Apply for membership', 'bnn-newsroom' ); ?></a>
					<a class="bnn-btn bnn-btn--ghostlight" href="<?php echo esc_url( $login ); ?>"><?php esc_html_e( 'Member sign in', 'bnn-newsroom' ); ?></a>
				</div>
			</div>
			<div class="bnn-idcard" aria-hidden="true">
				<div class="bnn-idcard__top"><span class="bnn-idcard__logo">BNN<em>ASIA</em></span><span class="bnn-idcard__tag"><?php esc_html_e( 'PRESS', 'bnn-newsroom' ); ?></span></div>
				<div class="bnn-idcard__body">
					<span class="bnn-idcard__photo"></span>
					<span class="bnn-idcard__lines"><i></i><i></i><i class="s"></i><i class="s"></i></span>
				</div>
				<div class="bnn-idcard__foot"><span>BNNASIA26 ••••</span><span class="bnn-idcard__qr"></span></div>
			</div>
		</div>
		<svg class="bnn-hero__edge" viewBox="0 0 1440 40" preserveAspectRatio="none" aria-hidden="true"><path d="M0 22 L60 18 L120 26 L190 15 L260 24 L330 17 L410 27 L480 19 L560 25 L640 14 L720 23 L800 18 L880 27 L960 16 L1040 24 L1120 18 L1200 26 L1280 17 L1360 24 L1440 19 L1440 40 L0 40 Z"/></svg>
	</header>

	<section class="bnn-wrap bnn-mem__sec">
		<div class="bnn-section-head"><p class="bnn-kicker"><?php esc_html_e( 'What you get', 'bnn-newsroom' ); ?></p><h2><?php esc_html_e( 'Built for journalists working under pressure', 'bnn-newsroom' ); ?></h2></div>
		<div class="bnn-mem__benefits">
			<?php foreach ( $benefits as $b ) : ?>
				<div class="bnn-mem__benefit">
					<svg viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $icons[ $b[0] ]; // phpcs:ignore ?></svg>
					<h3><?php echo esc_html( $b[1] ); ?></h3>
					<p><?php echo esc_html( $b[2] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</section>

	<?php if ( $cats ) : ?>
		<section class="bnn-mem__plans"><div class="bnn-wrap">
			<div class="bnn-section-head"><p class="bnn-kicker"><?php esc_html_e( 'Membership categories', 'bnn-newsroom' ); ?></p><h2><?php esc_html_e( 'Choose the category that fits your work', 'bnn-newsroom' ); ?></h2></div>
			<div class="bnn-mem__cards">
				<?php foreach ( $cats as $c ) : ?>
					<div class="bnn-mem__card">
						<h3><?php echo esc_html( $c['name'] ); ?></h3>
						<p class="bnn-mem__price"><?php echo esc_html( $money( $c ) ); ?></p>
						<p class="bnn-mem__period"><?php printf( esc_html__( 'Valid for %d days', 'bnn-newsroom' ), (int) $c['period_days'] ); ?></p>
						<?php if ( ! empty( $c['description'] ) ) : ?><p class="bnn-mem__desc"><?php echo esc_html( $c['description'] ); ?></p><?php endif; ?>
						<a class="bnn-btn bnn-btn--line bnn-btn--block" href="<?php echo esc_url( $apply ); ?>"><?php esc_html_e( 'Apply', 'bnn-newsroom' ); ?></a>
					</div>
				<?php endforeach; ?>
			</div>
		</div></section>
	<?php endif; ?>

	<section class="bnn-wrap bnn-mem__sec bnn-mem__split">
		<div class="bnn-box">
			<p class="bnn-box__kicker"><?php esc_html_e( 'Who can join', 'bnn-newsroom' ); ?></p>
			<p><?php esc_html_e( 'Membership is open to journalists based in or residing in Asia. Every application is reviewed by hand with the documents you supply: a press card, published work, or a letter from your newsroom.', 'bnn-newsroom' ); ?></p>
			<ol class="bnn-mem__steps">
				<li><strong><?php esc_html_e( 'Apply online', 'bnn-newsroom' ); ?></strong> <?php esc_html_e( 'about ten minutes', 'bnn-newsroom' ); ?></li>
				<li><strong><?php esc_html_e( 'Document review', 'bnn-newsroom' ); ?></strong> <?php esc_html_e( 'by our membership team', 'bnn-newsroom' ); ?></li>
				<li><strong><?php esc_html_e( 'Get your press ID', 'bnn-newsroom' ); ?></strong> <?php esc_html_e( 'card and certificate in your dashboard', 'bnn-newsroom' ); ?></li>
			</ol>
		</div>
		<div class="bnn-box bnn-box--dark">
			<p class="bnn-box__kicker"><?php esc_html_e( 'Verify a press ID', 'bnn-newsroom' ); ?></p>
			<p><?php esc_html_e( 'Editors, officials and event organisers can confirm any BNN Asia press ID card.', 'bnn-newsroom' ); ?></p>
			<form class="bnn-mv__form bnn-mv__form--inline" method="get" action="<?php echo esc_url( $verify ); ?>">
				<label class="screen-reader-text" for="bnn-mem-verify"><?php esc_html_e( 'Membership number', 'bnn-newsroom' ); ?></label>
				<input id="bnn-mem-verify" type="text" name="bnn_id" placeholder="BNNASIA260001" required>
				<button type="submit" class="bnn-btn"><?php esc_html_e( 'Verify', 'bnn-newsroom' ); ?></button>
			</form>
		</div>
	</section>

	<section class="bnn-alertband"><div class="bnn-wrap bnn-alertband__in">
		<div><p class="bnn-alertband__k"><?php esc_html_e( 'Already a member?', 'bnn-newsroom' ); ?></p><h2><?php esc_html_e( 'Download your press ID, renew, or contact our team.', 'bnn-newsroom' ); ?></h2></div>
		<a class="bnn-btn bnn-btn--white" href="<?php echo esc_url( $login ); ?>"><?php esc_html_e( 'Go to your dashboard', 'bnn-newsroom' ); ?></a>
	</div></section>
</main>
<?php
get_footer();
