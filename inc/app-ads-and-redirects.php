<?php
/**
 * Serve /app-ads.txt directly and redirect ravengamestudio.com to theblueravens.com.
 *
 * Serving /app-ads.txt with HTTP 200 on both domains (before any domain redirect)
 * ensures Google AdMob / IAB crawlers can verify both domains without cross-domain
 * redirect failures.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Handle /app-ads.txt requests and ravengamestudio.com domain redirects early.
 */
function blueraven_handle_app_ads_and_redirects() {
	if ( defined( 'WP_CLI' ) && WP_CLI ) {
		return;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path        = (string) wp_parse_url( $request_uri, PHP_URL_PATH );
	$path        = '/' . ltrim( $path, '/' );

	// 1. Serve /app-ads.txt directly on any domain pointing to this WordPress site.
	if ( '/app-ads.txt' === strtolower( $path ) ) {
		$file = get_template_directory() . '/app-ads.txt';
		if ( file_exists( $file ) && is_readable( $file ) ) {
			status_header( 200 );
			header( 'Content-Type: text/plain; charset=utf-8' );
			header( 'Cache-Control: public, max-age=3600' );
			// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			echo file_get_contents( $file );
			exit;
		}
	}

	// 2. Redirect ravengamestudio.com (all non-app-ads.txt URLs) to theblueravens.com.
	$host = isset( $_SERVER['HTTP_HOST'] ) ? strtolower( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';
	$host = preg_replace( '/:\d+$/', '', $host );

	if ( 'ravengamestudio.com' === $host || 'www.ravengamestudio.com' === $host ) {
		wp_redirect( 'https://theblueravens.com/', 301, 'Blue Raven Domain Redirect' );
		exit;
	}
}
add_action( 'init', 'blueraven_handle_app_ads_and_redirects', 1 );

/**
 * Automatically route Terms and Privacy Policy URLs (including legacy .html paths)
 * even if corresponding WordPress Pages have not been created yet.
 *
 * @param string $template Resolved template path.
 * @return string
 */
function blueraven_route_legal_pages( $template ) {
	if ( is_admin() ) {
		return $template;
	}

	$request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path        = trim( (string) wp_parse_url( $request_uri, PHP_URL_PATH ), '/' );
	$path_lower  = strtolower( $path );

	$terms_slugs   = array( 'terms', 'terms.html' );
	$privacy_slugs = array( 'privacy-policy', 'privacypolicy', 'privacypolicy.html', 'privacypolicycs.html' );

	if ( in_array( $path_lower, $terms_slugs, true ) ) {
		status_header( 200 );
		global $wp_query;
		if ( $wp_query ) {
			$wp_query->is_404 = false;
		}
		return get_template_directory() . '/page-terms.php';
	}

	if ( in_array( $path_lower, $privacy_slugs, true ) ) {
		status_header( 200 );
		global $wp_query;
		if ( $wp_query ) {
			$wp_query->is_404 = false;
		}
		return get_template_directory() . '/page-privacy-policy.php';
	}

	return $template;
}
add_filter( 'template_include', 'blueraven_route_legal_pages', 99 );
