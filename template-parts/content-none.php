<?php
/**
 * Template part for displaying a message that posts cannot be found.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="no-results not-found">
	<header class="page-header">
		<h2 class="page-title"><?php esc_html_e( 'Nothing found', 'blueraven' ); ?></h2>
	</header>

	<div class="page-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Sorry, no results matched your search terms. Please try again with different keywords.', 'blueraven' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'It seems we cannot find what you are looking for. Try searching below.', 'blueraven' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
