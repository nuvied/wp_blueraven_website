<?php
/**
 * Custom search form template.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blueraven_search_id = wp_unique_id( 'search-form-' );
?>

<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $blueraven_search_id ); ?>">
		<?php esc_html_e( 'Search for:', 'blueraven' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $blueraven_search_id ); ?>"
		class="search-field"
		placeholder="<?php esc_attr_e( 'Search&hellip;', 'blueraven' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	>
	<button type="submit" class="btn btn-primary search-submit">
		<?php esc_html_e( 'Search', 'blueraven' ); ?>
	</button>
</form>
