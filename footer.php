<?php
/**
 * The template for displaying the footer and Game Details modal.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blueraven_assets_url = trailingslashit( get_template_directory_uri() ) . 'assets/images/';
$blueraven_is_front   = is_front_page();
$blueraven_home_base  = $blueraven_is_front ? '' : trailingslashit( home_url( '/' ) );
$blueraven_terms_url  = home_url( '/terms/' );
$blueraven_priv_url   = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' );
?>

<!-- Footer -->
<footer class="site-footer" id="colophon">
	<div class="container footer-grid">
		<div class="footer-brand">
			<a href="<?php echo esc_url( $blueraven_is_front ? '#top' : home_url( '/' ) ); ?>" class="brand">
				<img src="<?php echo esc_url( $blueraven_assets_url . 'logo.png' ); ?>" alt="The Blue Ravens" class="brand-logo" width="38" height="38" />
				<div class="brand-text">
					<span class="brand-name">THE BLUE RAVENS</span>
					<span class="brand-sub">GAME STUDIO</span>
				</div>
			</a>
			<p class="footer-tagline">
				Crafting high-impact tactical shooters and mobile action games.
			</p>
		</div>

		<div class="footer-col">
			<h4>Navigation</h4>
			<ul>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#top' ); ?>">Home</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>">Games</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#services' ); ?>">Services</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#about' ); ?>">About</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#contact' ); ?>">Contact</a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h4>Titles</h4>
			<ul>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>" data-game-modal="black-commando">Black Commando</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>" data-game-modal="raven-sniper">Raven Sniper Ops</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>" data-game-modal="project-alpha">Project: Alpha</a></li>
				<li><a href="<?php echo esc_url( $blueraven_home_base . '#games' ); ?>" data-game-modal="devilwood">Devilwood</a></li>
			</ul>
		</div>

		<div class="footer-col">
			<h4>Legal &amp; Compliance</h4>
			<ul>
				<li><a href="<?php echo esc_url( $blueraven_priv_url ); ?>">Privacy Policy</a></li>
				<li><a href="<?php echo esc_url( $blueraven_terms_url ); ?>">Terms of Service</a></li>
				<li><a href="<?php echo esc_url( home_url( '/app-ads.txt' ) ); ?>">app-ads.txt</a></li>
			</ul>
		</div>
	</div>

	<div class="container footer-bottom">
		<p>&copy; <span id="currentYear"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> The Blue Ravens. All rights reserved.</p>
		<p class="footer-domain">theblueravens.com</p>
	</div>
</footer>

<!-- Game Details Modal -->
<div class="modal-backdrop" id="gameModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
	<div class="modal-dialog">
		<button type="button" class="modal-close" id="modalClose" aria-label="<?php esc_attr_e( 'Close game details', 'blueraven' ); ?>">
			<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
				<line x1="18" y1="6" x2="6" y2="18"></line>
				<line x1="6" y1="6" x2="18" y2="18"></line>
			</svg>
		</button>
		<div class="modal-media" id="modalMedia"></div>
		<div class="modal-body">
			<div class="tag-row" id="modalTags"></div>
			<h3 class="modal-title" id="modalTitle"></h3>
			<p class="modal-desc" id="modalDesc"></p>
			<div class="modal-meta-grid" id="modalMeta"></div>
			<h4 class="modal-subhead">Key Highlights</h4>
			<ul class="feature-list" id="modalFeatures"></ul>
			<div class="modal-actions" id="modalActions"></div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
