<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
?>

<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Primary Sidebar', 'blueraven' ); ?>">
	<?php dynamic_sidebar( 'sidebar-1' ); ?>
</aside>
