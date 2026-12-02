<?php
/**
 * Contact page (replaces the look of the existing /contact/ page; the page itself is kept).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$email = apply_filters( 'bnn_nr_contact_email', 'info@bnnasia.org' );

$form_id = 0;
$forms   = get_posts( array( 'post_type' => 'wpforms', 'posts_per_page' => 20, 'post_status' => 'publish', 'fields' => 'ids' ) );
foreach ( $forms as $fid ) {
	if ( false !== stripos( get_the_title( $fid ), 'contact' ) ) {
		$form_id = $fid;
		break;
	}
}
?>
<main id="bnn-main" class="bnn-contact" role="main">
	<header class="bnn-index__head bnn-contact__head">
		<div class="bnn-wrap">
			<p class="bnn-kicker"><?php esc_html_e( 'Get in touch', 'bnn-newsroom' ); ?></p>
			<h1><?php esc_html_e( 'Contact BNN Asia', 'bnn-newsroom' ); ?></h1>
			<p class="bnn-index__lead"><?php esc_html_e( 'BNN Asia works across every country in Asia to defend press freedom, protect journalists and support independent media. Our international headquarters is in New York City.', 'bnn-newsroom' ); ?></p>
		</div>
	</header>

	<section class="bnn-alertband" aria-labelledby="bnn-emergency">
		<div class="bnn-wrap bnn-alertband__in">
			<div>
				<p class="bnn-alertband__k"><?php esc_html_e( 'Emergency assistance', 'bnn-newsroom' ); ?></p>
				<h2 id="bnn-emergency"><?php esc_html_e( 'Are you a journalist in danger?', 'bnn-newsroom' ); ?></h2>
				<p><?php esc_html_e( 'If you or a colleague face arrest, attack, threats or surveillance because of your work, write to us with “URGENT” in the subject line. Tell us where you are, what happened and how we can safely reach you. Do not send sensitive documents until we agree a secure channel.', 'bnn-newsroom' ); ?></p>
			</div>
			<a class="bnn-btn bnn-btn--white" href="<?php echo esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( 'URGENT: journalist safety' ) ); ?>"><?php esc_html_e( 'Send an urgent message', 'bnn-newsroom' ); ?></a>
		</div>
	</section>

	<div class="bnn-wrap bnn-contact__body">
		<section class="bnn-mailcard" aria-labelledby="bnn-mail">
			<div>
				<p class="bnn-kicker"><?php esc_html_e( 'One address for everything', 'bnn-newsroom' ); ?></p>
				<h2 id="bnn-mail"><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></h2>
				<p><?php esc_html_e( 'Press and media, partnerships, donations, membership and volunteering, research and data, or anything else — write to this address and our team will route your message to the right desk.', 'bnn-newsroom' ); ?></p>
			</div>
			<a class="bnn-btn" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php esc_html_e( 'Email BNN Asia', 'bnn-newsroom' ); ?></a>
		</section>

		<section class="bnn-contact__split">
			<div class="bnn-contact__form">
				<p class="bnn-kicker"><?php esc_html_e( 'Write to us', 'bnn-newsroom' ); ?></p>
				<h2><?php esc_html_e( 'Send a message', 'bnn-newsroom' ); ?></h2>
				<?php
				if ( $form_id && shortcode_exists( 'wpforms' ) ) {
					echo do_shortcode( '[wpforms id="' . (int) $form_id . '" title="false" description="false"]' );
				} else {
					printf( '<p>%s <a href="%s">%s</a>.</p>', esc_html__( 'Email us at', 'bnn-newsroom' ), esc_url( 'mailto:' . $email ), esc_html( $email ) );
				}
				?>
			</div>
			<aside class="bnn-contact__hq">
				<div class="bnn-box">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Headquarters', 'bnn-newsroom' ); ?></p>
					<p class="bnn-hq__name">Borderless News Network Asia</p>
					<p><?php esc_html_e( 'New York City, United States', 'bnn-newsroom' ); ?></p>
					<dl class="bnn-facts">
						<div><dt><?php esc_html_e( 'Email', 'bnn-newsroom' ); ?></dt><dd><a href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a></dd></div>
						<div><dt><?php esc_html_e( 'Coverage', 'bnn-newsroom' ); ?></dt><dd><?php esc_html_e( 'Every country in Asia', 'bnn-newsroom' ); ?></dd></div>
					</dl>
					<a class="bnn-btn bnn-btn--block" href="<?php echo esc_url( home_url( '/membership/' ) ); ?>"><?php esc_html_e( 'Become a member', 'bnn-newsroom' ); ?></a>
					<a class="bnn-btn bnn-btn--block bnn-btn--line" href="<?php echo esc_url( home_url( '/donation/' ) ); ?>"><?php esc_html_e( 'Support our work', 'bnn-newsroom' ); ?></a>
				</div>
				<div class="bnn-box bnn-box--dark">
					<p class="bnn-box__kicker"><?php esc_html_e( 'Staying safe', 'bnn-newsroom' ); ?></p>
					<p><?php esc_html_e( 'Use a personal device and account you trust. If your email may be monitored, ask us for an alternative channel before sharing details.', 'bnn-newsroom' ); ?></p>
				</div>
			</aside>
		</section>
	</div>
</main>
<?php
get_footer();
