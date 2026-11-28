<?php
/**
 * The header for The Blue Ravens theme.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blueraven_assets_url = trailingslashit( get_template_directory_uri() ) . 'assets/images/';
$blueraven_is_front   = is_front_page();
$blueraven_home_base  = $blueraven_is_front ? '' : trailingslashit( home_url( '/' ) );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#060A12">
	<?php if ( ! has_site_icon() ) : ?>
		<link rel="icon" type="image/png" href="<?php echo esc_url( $blueraven_assets_url . 'logo.png' ); ?>">
	<?php endif; ?>
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'blueraven' ); ?>
</a>

<!-- Navigation -->
<header class="site-header" id="top">
	<div class="container nav-container">
		<a href="<?php echo esc_url( $blueraven_is_front ? '#top' : home_url( '/' ) ); ?>" class="brand" aria-label="<?php esc_attr_e( 'The Blue Ravens Home', 'blueraven' ); ?>">
			<?php
			if ( has_custom_logo() ) {
				$blueraven_logo_id  = get_theme_mod( 'custom_logo' );
				$blueraven_logo_src = wp_get_attachment_image_url( $blueraven_logo_id, 'full' );
				if ( $blueraven_logo_src ) {
					echo '<img src="' . esc_url( $blueraven_logo_src ) . '" alt="' . esc_attr( get_bloginfo( 'name' ) ) . '" class="brand-logo" width="44" height="44" />';
				}
			} else {
				?>
				<img src="<?php echo esc_url( $blueraven_assets_url . 'logo.png' ); ?>" alt="The Blue Ravens Emblem" class="brand-logo" width="44" height="44" />
				<?php
			}
			?>
			<div class="brand-text">
				<span class="brand-name">THE BLUE RAVENS</span>
				<span class="brand-sub">GAME STUDIO</span>
			</div>
		</a>

		<nav class="nav-links" id="navMenu" aria-label="<?php esc_attr_e( 'Primary Navigation', 'blueraven' ); ?>">
			<a href="<?php echo esc_url( $blueraven_home_base . '#top' ); ?>" class="nav-link<?php echo $blueraven_is_front ? ' active' : ''; ?>"><?php esc_html_e( 'Home', 'blueraven' ); ?></a>
			<a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>" class="nav-link"><?php esc_html_e( 'Games', 'blueraven' ); ?></a>
			<a href="<?php echo esc_url( $blueraven_home_base . '#services' ); ?>" class="nav-link"><?php esc_html_e( 'Services', 'blueraven' ); ?></a>
			<a href="<?php echo esc_url( $blueraven_home_base . '#about' ); ?>" class="nav-link"><?php esc_html_e( 'About', 'blueraven' ); ?></a>
			<a href="<?php echo esc_url( $blueraven_home_base . '#contact' ); ?>" class="nav-link"><?php esc_html_e( 'Contact', 'blueraven' ); ?></a>
			<a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>" class="btn btn-primary btn-sm nav-cta"><?php esc_html_e( 'Explore Games', 'blueraven' ); ?></a>
		</nav>

		<button
			class="nav-toggle"
			id="navToggle"
			type="button"
			aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'blueraven' ); ?>"
			aria-expanded="false"
			aria-controls="navMenu"
		>
			<span></span>
			<span></span>
			<span></span>
		</button>
	</div>
</header>
