<?php
/**
 * Template part for displaying post cards in loops.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<a class="post-card-media" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php the_post_thumbnail( 'medium_large', array( 'class' => 'post-card-image' ) ); ?>
		</a>
	<?php endif; ?>

	<div class="post-card-body">
		<header class="entry-header">
			<?php if ( 'post' === get_post_type() ) : ?>
				<div class="entry-meta">
					<?php
					blueraven_posted_on();
					blueraven_posted_by();
					?>
				</div>
			<?php endif; ?>

			<?php
			the_title(
				'<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">',
				'</a></h2>'
			);
			?>
		</header>

		<div class="entry-summary">
			<?php the_excerpt(); ?>
		</div>

		<footer class="entry-footer">
			<a class="read-more" href="<?php the_permalink(); ?>">
				<?php esc_html_e( 'Read more', 'blueraven' ); ?>
				<span aria-hidden="true">&rarr;</span>
			</a>
		</footer>
	</div>
</article>
