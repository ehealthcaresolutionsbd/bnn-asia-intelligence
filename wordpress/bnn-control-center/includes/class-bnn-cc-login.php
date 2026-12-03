<?php
/**
 * Branded sign-in screen for /admin.
 *
 * The form posts to WordPress' own wp-login.php, so authentication, cookies,
 * rate limiting and any security plugin you add all keep working untouched —
 * only the appearance is ours.
 *
 * @package BNN_Control_Center
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BNN_CC_Login {

	/**
	 * Render the sign-in page and exit.
	 */
	public static function render() {
		$s        = bnn_cc_settings();
		$t        = bnn_cc_tokens();
		$redirect = isset( $_GET['redirect_to'] ) ? esc_url_raw( wp_unslash( $_GET['redirect_to'] ) ) : admin_url(); // phpcs:ignore WordPress.Security.NonceVerification
		$failed   = isset( $_GET['login'] ) && 'failed' === $_GET['login']; // phpcs:ignore WordPress.Security.NonceVerification
		$out      = isset( $_GET['loggedout'] ); // phpcs:ignore WordPress.Security.NonceVerification
		?>
		<!doctype html>
		<html <?php language_attributes(); ?>>
		<head>
			<meta charset="<?php bloginfo( 'charset' ); ?>">
			<meta name="viewport" content="width=device-width, initial-scale=1">
			<meta name="robots" content="noindex, nofollow">
			<title><?php echo esc_html( get_bloginfo( 'name' ) . ' — ' . $s['panel_name'] ); ?></title>
			<link rel="icon" href="<?php echo esc_url( get_site_icon_url( 32 ) ); ?>">
			<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap">
			<style>
				*{box-sizing:border-box}
				body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;
					background:<?php echo esc_attr( $t['ink'] ); ?>;font-family:'Manrope',-apple-system,sans-serif;padding:20px}
				.card{background:#fff;border-radius:12px;padding:40px;width:100%;max-width:390px;box-shadow:0 20px 60px rgba(0,0,0,.35)}
				.brand{text-align:center;margin-bottom:26px}
				.mark{display:inline-block;background:<?php echo esc_attr( $t['red'] ); ?>;color:#fff;font-weight:800;
					letter-spacing:1px;padding:5px 12px;border-radius:4px;font-size:20px}
				.logo{max-width:180px;max-height:56px}
				.sub{display:block;margin-top:10px;font-size:12px;letter-spacing:2px;text-transform:uppercase;color:<?php echo esc_attr( $t['muted'] ); ?>}
				label{display:block;margin-bottom:16px}
				label span{display:block;font-size:13px;font-weight:700;margin-bottom:6px}
				input[type=text],input[type=password]{width:100%;padding:12px;border:1px solid #ccc;border-radius:5px;font-size:15px;font-family:inherit}
				.remember{font-size:13px;display:flex;align-items:center;gap:8px;font-weight:500}
				button{width:100%;background:<?php echo esc_attr( $t['red'] ); ?>;color:#fff;border:none;padding:13px;border-radius:4px;
					font-weight:700;font-size:14px;cursor:pointer;font-family:inherit;margin-top:8px}
				button:hover{background:<?php echo esc_attr( $t['red_deep'] ); ?>}
				.msg{padding:11px 14px;border-radius:6px;font-size:14px;margin-bottom:18px}
				.msg-err{background:#fdecec;color:<?php echo esc_attr( $t['red_deep'] ); ?>;border:1px solid #f5c4c4}
				.msg-ok{background:#e7f6ee;color:#1e8e5a;border:1px solid #b8e6cd}
				.foot{text-align:center;color:<?php echo esc_attr( $t['muted'] ); ?>;font-size:12px;margin:22px 0 0}
				.foot a{color:<?php echo esc_attr( $t['muted'] ); ?>}
			</style>
		</head>
		<body>
			<div class="card">
				<div class="brand">
					<?php if ( $s['logo_url'] ) : ?>
						<img class="logo" src="<?php echo esc_url( $s['logo_url'] ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
					<?php else : ?>
						<span class="mark"><?php echo esc_html( $s['brand_mark'] ); ?><?php echo esc_html( $s['brand_accent'] ); ?></span>
					<?php endif; ?>
					<span class="sub"><?php echo esc_html( $s['panel_name'] ); ?></span>
				</div>

				<?php if ( $failed ) : ?>
					<div class="msg msg-err"><?php esc_html_e( 'Incorrect username or password.', 'bnn-cc' ); ?></div>
				<?php elseif ( $out ) : ?>
					<div class="msg msg-ok"><?php esc_html_e( 'You have been signed out.', 'bnn-cc' ); ?></div>
				<?php endif; ?>

				<form method="post" action="<?php echo esc_url( site_url( 'wp-login.php', 'login_post' ) ); ?>">
					<label>
						<span><?php esc_html_e( 'Username or email', 'bnn-cc' ); ?></span>
						<input type="text" name="log" autocomplete="username" required autofocus>
					</label>
					<label>
						<span><?php esc_html_e( 'Password', 'bnn-cc' ); ?></span>
						<input type="password" name="pwd" autocomplete="current-password" required>
					</label>
					<label class="remember"><input type="checkbox" name="rememberme" value="forever"> <?php esc_html_e( 'Keep me signed in', 'bnn-cc' ); ?></label>
					<input type="hidden" name="redirect_to" value="<?php echo esc_attr( $redirect ); ?>">
					<button type="submit"><?php esc_html_e( 'Sign in', 'bnn-cc' ); ?></button>
				</form>

				<p class="foot">
					<a href="<?php echo esc_url( wp_lostpassword_url( bnn_cc_url() ) ); ?>"><?php esc_html_e( 'Forgot password?', 'bnn-cc' ); ?></a>
					· <?php echo esc_html( get_bloginfo( 'name' ) ); ?>
				</p>
			</div>
		</body>
		</html>
		<?php
	}
}
