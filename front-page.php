<?php
/**
 * The front page template.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="site-main">
	<section class="hero">
		<div class="container hero-inner">
			<p class="hero-eyebrow"><?php esc_html_e( 'Welcome', 'blueraven' ); ?></p>
			<h1 class="hero-title"><?php bloginfo( 'name' ); ?></h1>
			<?php
			$blueraven_description = get_bloginfo( 'description', 'display' );
			if ( $blueraven_description || is_customize_preview() ) :
				?>
				<p class="hero-subtitle"><?php echo esc_html( $blueraven_description ); ?></p>
			<?php endif; ?>
			<div class="hero-actions">
				<a class="btn btn-primary" href="#latest-content">
					<?php esc_html_e( 'Explore Content', 'blueraven' ); ?>
				</a>
			</div>
		</div>
	</section>

	<section id="latest-content" class="front-content">
		<div class="container">
			<?php if ( 'page' === get_option( 'show_on_front' ) ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'page' );
				endwhile;
				?>
			<?php else : ?>
				<header class="section-header">
					<h2 class="section-title"><?php esc_html_e( 'Latest Posts', 'blueraven' ); ?></h2>
				</header>

				<?php if ( have_posts() ) : ?>
					<div class="post-grid">
						<?php
						while ( have_posts() ) :
							the_post();
							get_template_part( 'template-parts/content', get_post_type() );
						endwhile;
						?>
					</div>

					<?php
					the_posts_pagination(
						array(
							'prev_text' => esc_html__( '&larr; Previous', 'blueraven' ),
							'next_text' => esc_html__( 'Next &rarr;', 'blueraven' ),
						)
					);
				else :
					get_template_part( 'template-parts/content', 'none' );
				endif;
				?>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
