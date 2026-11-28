<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<div class="container container-narrow">
		<section class="error-404 not-found">
			<p class="error-code">404</p>
			<h1 class="page-title"><?php esc_html_e( 'Page not found', 'blueraven' ); ?></h1>
			<p class="error-message">
				<?php esc_html_e( 'The page you are looking for might have been moved, renamed, or does not exist.', 'blueraven' ); ?>
			</p>
			<?php get_search_form(); ?>
			<p class="error-home-link">
				<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'Back to Home', 'blueraven' ); ?>
				</a>
			</p>
		</section>
	</div>
</main>

<?php
get_footer();
