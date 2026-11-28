<?php
/**
 * The front page template — The Blue Ravens Game Studio.
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$blueraven_assets_url = trailingslashit( get_template_directory_uri() ) . 'assets/images/';
$blueraven_terms_url  = home_url( '/terms/' );
$blueraven_priv_url   = get_privacy_policy_url() ? get_privacy_policy_url() : home_url( '/privacy-policy/' );

get_header();
?>

<main id="primary">
	<!-- Hero Section -->
	<section class="hero" aria-label="Introduction">
		<div class="hero-backdrop" aria-hidden="true">
			<img src="<?php echo esc_url( $blueraven_assets_url . 'hero-bg.jpg' ); ?>" alt="" class="hero-bg-img" />
			<div class="hero-overlay"></div>
			<div class="hero-grid"></div>
		</div>

		<div class="container hero-content">
			<div class="hero-text reveal">
				<div class="eyebrow">
					<span class="pulse-dot"></span>
					MOBILE ACTION &amp; TACTICAL GAME STUDIO
				</div>
				<h1>
					Forging High-Impact <span class="text-accent">Tactical Mobile Games</span>
				</h1>
				<p class="hero-lead">
					The Blue Ravens builds responsive, high-FPS 3D shooters and precision action experiences engineered for players around the globe.
				</p>

				<div class="hero-actions">
					<a href="#games" class="btn btn-primary">
						<span>Explore Our Games</span>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<line x1="5" y1="12" x2="19" y2="12"></line>
							<polyline points="12 5 19 12 12 19"></polyline>
						</svg>
					</a>
					<a href="#contact" class="btn btn-outline">Partner With Us</a>
				</div>
			</div>

			<div class="hero-metrics reveal">
				<div class="metric-item">
					<span class="metric-value">60 FPS</span>
					<span class="metric-label">Mobile-Optimized 3D</span>
				</div>
				<div class="metric-divider"></div>
				<div class="metric-item">
					<span class="metric-value">Unity 3D</span>
					<span class="metric-label">Core Engine Pipeline</span>
				</div>
				<div class="metric-divider"></div>
				<div class="metric-item">
					<span class="metric-value">Android</span>
					<span class="metric-label">Google Play Publishing</span>
				</div>
				<div class="metric-divider"></div>
				<div class="metric-item">
					<span class="metric-value">Action</span>
					<span class="metric-label">FPS &amp; Sniper Focus</span>
				</div>
			</div>
		</div>
	</section>

	<!-- Featured Games Section -->
	<section class="section games-section" id="games">
		<div class="container">
			<div class="section-header reveal">
				<div>
					<span class="section-kicker">PORTFOLIO</span>
					<h2 class="section-title">Featured Games</h2>
					<p class="section-subtitle">
						Tactical combat, sharp gunplay, and missions built from the ground up for mobile devices.
					</p>
				</div>

				<div class="filter-tabs" role="tablist" aria-label="Filter games by category">
					<button type="button" class="filter-btn active" data-filter="all" role="tab" aria-selected="true">All Titles</button>
					<button type="button" class="filter-btn" data-filter="fps" role="tab" aria-selected="false">Action FPS</button>
					<button type="button" class="filter-btn" data-filter="sniper" role="tab" aria-selected="false">Sniper</button>
					<button type="button" class="filter-btn" data-filter="upcoming" role="tab" aria-selected="false">Upcoming</button>
				</div>
			</div>

			<!-- Flagship Spotlight Card -->
			<article class="spotlight-card game-item reveal" data-category="fps">
				<div class="spotlight-media">
					<img
						src="<?php echo esc_url( $blueraven_assets_url . 'game-commando-banner.jpg' ); ?>"
						alt="Black Commando key art"
						class="spotlight-banner"
						loading="lazy"
					/>
					<div class="media-gradient"></div>
					<span class="status-badge badge-live">FLAGSHIP &bull; ANDROID</span>
					<img
						src="<?php echo esc_url( $blueraven_assets_url . 'CommandoIcon.png' ); ?>"
						alt="Black Commando App Icon"
						class="floating-app-icon"
						width="76"
						height="76"
					/>
				</div>

				<div class="spotlight-body">
					<div class="tag-row">
						<span class="tag">Tactical FPS</span>
						<span class="tag">Offline Missions</span>
						<span class="tag">3D Action</span>
					</div>

					<h3 class="spotlight-title">Black Commando</h3>
					<p class="spotlight-desc">
						Step behind enemy lines in an intense special-ops first-person shooter. Master modern assault rifles, breach fortified compounds, and complete high-stakes covert strike missions with smooth mobile controls.
					</p>

					<ul class="feature-list">
						<li>Multiple tactical campaign zones and escalating enemy AI squads</li>
						<li>Custom weapon loadout upgrades, optics, and combat gear</li>
						<li>Tuned for fast loading and smooth performance across Android devices</li>
					</ul>

					<div class="card-actions">
						<button type="button" class="btn btn-primary" data-game-modal="black-commando">
							Mission Briefing &amp; Details
						</button>
						<a href="<?php echo esc_url( $blueraven_terms_url ); ?>" class="btn btn-ghost">Terms</a>
						<a href="<?php echo esc_url( $blueraven_priv_url ); ?>" class="btn btn-ghost">Privacy</a>
					</div>
				</div>
			</article>

			<!-- Secondary Games Grid -->
			<div class="games-grid">
				<!-- Sniper Game -->
				<article class="game-card game-item reveal" data-category="sniper">
					<div class="game-card-media">
						<img
							src="<?php echo esc_url( $blueraven_assets_url . 'game-sniper-banner.jpg' ); ?>"
							alt="Silent Scope Sniper key art"
							class="game-card-img"
							loading="lazy"
						/>
						<div class="media-gradient"></div>
						<span class="status-badge badge-accent">TACTICAL SNIPER</span>
						<img
							src="<?php echo esc_url( $blueraven_assets_url . 'sniper_icon.png' ); ?>"
							alt="Sniper Game App Icon"
							class="card-app-icon"
							width="56"
							height="56"
						/>
					</div>

					<div class="game-card-body">
						<div class="tag-row">
							<span class="tag">Sniper</span>
							<span class="tag">Stealth</span>
							<span class="tag">Precision</span>
						</div>
						<h3 class="game-card-title">Raven Sniper Ops</h3>
						<p class="game-card-desc">
							Take the high ground, account for distance and target patrol routes, and neutralize high-value threats with surgical one-shot precision.
						</p>
						<div class="card-footer">
							<span class="platform-pill">Android &bull; Single Player</span>
							<button type="button" class="btn-link" data-game-modal="raven-sniper">
								View Details &rarr;
							</button>
						</div>
					</div>
				</article>

				<!-- Upcoming Game 1 -->
				<article class="game-card game-card-upcoming game-item reveal" data-category="upcoming fps">
					<div class="game-card-media upcoming-art">
						<div class="blueprint-grid" aria-hidden="true"></div>
						<div class="upcoming-emblem">
							<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
								<polygon points="12 2 2 7 12 12 22 7 12 2"></polygon>
								<polyline points="2 17 12 22 22 17"></polyline>
								<polyline points="2 12 12 17 22 12"></polyline>
							</svg>
							<span>CLASSIFIED BUILD</span>
						</div>
						<span class="status-badge badge-upcoming">IN DEVELOPMENT</span>
					</div>

					<div class="game-card-body">
						<div class="tag-row">
							<span class="tag">Upcoming</span>
							<span class="tag">Co-op Action</span>
							<span class="tag">3D Shooter</span>
						</div>
						<h3 class="game-card-title">Project: Alpha</h3>
						<p class="game-card-desc">
							Our next-generation urban stealth and rapid-extraction shooter featuring dynamic night-vision combat and modular weapon customization.
						</p>
						<div class="card-footer">
							<span class="platform-pill">Android &amp; iOS &bull; TBA</span>
							<button type="button" class="btn-link" data-game-modal="project-alpha">
								View Roadmap &rarr;
							</button>
						</div>
					</div>
				</article>

				<!-- Upcoming Game 2 -->
				<article class="game-card game-card-upcoming game-item reveal" data-category="upcoming">
					<div class="game-card-media upcoming-art upcoming-art-alt">
						<div class="blueprint-grid" aria-hidden="true"></div>
						<div class="upcoming-emblem">
							<svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
								<circle cx="12" cy="12" r="10"></circle>
								<line x1="22" y1="12" x2="18" y2="12"></line>
								<line x1="6" y1="12" x2="2" y2="12"></line>
								<line x1="12" y1="6" x2="12" y2="2"></line>
								<line x1="12" y1="22" x2="12" y2="18"></line>
							</svg>
							<span>PROTOTYPE PHASE</span>
						</div>
						<span class="status-badge badge-upcoming">COMING SOON</span>
					</div>

					<div class="game-card-body">
						<div class="tag-row">
							<span class="tag">Upcoming</span>
							<span class="tag">Arena Combat</span>
							<span class="tag">Tactical</span>
						</div>
						<h3 class="game-card-title">Devilwood</h3>
						<p class="game-card-desc">
							Fast-paced tactical skirmishes designed for bite-sized mobile sessions, rewarding smart positioning, squad synergy, and reflex gunplay.
						</p>
						<div class="card-footer">
							<span class="platform-pill">Mobile &bull; Early Concept</span>
							<button type="button" class="btn-link" data-game-modal="devilwood">
								View Concept &rarr;
							</button>
						</div>
					</div>
				</article>
			</div>
		</div>
	</section>

	<!-- Studio Services Section -->
	<section class="section services-section" id="services">
		<div class="container">
			<div class="section-header center-header reveal">
				<span class="section-kicker">WHAT WE DO</span>
				<h2 class="section-title">Studio Capabilities</h2>
				<p class="section-subtitle">
					End-to-end mobile game craftsmanship—from core combat mechanics to global store release.
				</p>
			</div>

			<div class="services-grid">
				<div class="service-card reveal">
					<div class="service-icon">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<rect x="2" y="6" width="20" height="12" rx="2"></rect>
							<path d="M6 12h4"></path>
							<path d="M8 10v4"></path>
							<line x1="15" y1="13" x2="15.01" y2="13"></line>
							<line x1="18" y1="11" x2="18.01" y2="11"></line>
						</svg>
					</div>
					<h3>3D Mobile Game Development</h3>
					<p>
						Full-cycle Unity 3D production tailored for mobile hardware, balancing atmospheric visuals with crisp frame rates and low battery footprint.
					</p>
				</div>

				<div class="service-card reveal">
					<div class="service-icon">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<circle cx="12" cy="12" r="10"></circle>
							<circle cx="12" cy="12" r="6"></circle>
							<circle cx="12" cy="12" r="2"></circle>
						</svg>
					</div>
					<h3>Tactical FPS &amp; AI Systems</h3>
					<p>
						Responsive touch gunplay, smart cover-seeking enemy AI, weapon progression economies, and tightly paced mission level design.
					</p>
				</div>

				<div class="service-card reveal">
					<div class="service-icon">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
						</svg>
					</div>
					<h3>LiveOps &amp; Publishing</h3>
					<p>
						Google Play deployment, AdMob &amp; IAP integration, telemetry-driven balancing, and continuous post-launch updates that keep players engaged.
					</p>
				</div>
			</div>
		</div>
	</section>

	<!-- About Section -->
	<section class="section about-section" id="about">
		<div class="container about-grid">
			<div class="about-visual reveal">
				<div class="emblem-showcase">
					<div class="emblem-glow" aria-hidden="true"></div>
					<img src="<?php echo esc_url( $blueraven_assets_url . 'logo.png' ); ?>" alt="The Blue Ravens Official Logo" class="emblem-img" width="160" height="160" />
					<div class="emblem-caption">
						<span class="emblem-title">THE BLUE RAVENS</span>
						<span class="emblem-domain">theblueravens.com</span>
					</div>
				</div>
			</div>

			<div class="about-copy reveal">
				<span class="section-kicker">ABOUT THE STUDIO</span>
				<h2 class="section-title">Precision, Speed, and Unforgettable Action</h2>
				<p>
					<strong>The Blue Ravens</strong> is an independent game studio dedicated to bringing console-inspired tactical intensity to mobile players. Every title we ship is built around tight controls, atmospheric environments, and rewarding progression.
				</p>
				<p>
					Whether you are breaching a hostile compound in <em>Black Commando</em> or lining up a long-range shot in <em>Raven Sniper Ops</em>, our focus stays the same: pure gameplay feel, zero clutter, and reliable performance on the devices players carry every day.
				</p>

				<div class="about-pillars">
					<div class="pillar">
						<span class="pillar-num">01</span>
						<div>
							<h4>Player-First Controls</h4>
							<p>Intuitive mobile aiming, clean HUD layouts, and instant action.</p>
						</div>
					</div>
					<div class="pillar">
						<span class="pillar-num">02</span>
						<div>
							<h4>Performance Obsessed</h4>
							<p>Optimized shaders, assets, and memory budgets for broad device reach.</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Contact Section -->
	<section class="section contact-section" id="contact">
		<div class="container contact-grid">
			<div class="contact-info reveal">
				<span class="section-kicker">GET IN TOUCH</span>
				<h2 class="section-title">Player Support &amp; Studio Inquiries</h2>
				<p class="section-subtitle">
					Have feedback on one of our games, need player support, or want to discuss publishing and collaborations? Reach out directly.
				</p>

				<div class="contact-cards">
					<a href="mailto:naveed.blueraven@gmail.com" class="contact-item">
						<div class="contact-icon">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
								<polyline points="22,6 12,13 2,6"></polyline>
							</svg>
						</div>
						<div>
							<span class="contact-label">Email Support</span>
							<span class="contact-value">naveed.blueraven@gmail.com</span>
						</div>
					</a>

					<div class="contact-item">
						<div class="contact-icon">
							<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
								<circle cx="12" cy="12" r="10"></circle>
								<line x1="2" y1="12" x2="22" y2="12"></line>
								<path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
							</svg>
						</div>
						<div>
							<span class="contact-label">Official Website</span>
							<span class="contact-value">theblueravens.com</span>
						</div>
					</div>
				</div>
			</div>

			<form class="contact-form reveal" id="contactForm" novalidate>
				<div class="form-row">
					<div class="form-group">
						<label for="contactName">Your Name</label>
						<input type="text" id="contactName" name="name" placeholder="Alex Mercer" required />
					</div>
					<div class="form-group">
						<label for="contactEmail">Email Address</label>
						<input type="email" id="contactEmail" name="email" placeholder="you@example.com" required />
					</div>
				</div>

				<div class="form-group">
					<label for="contactTopic">Topic</label>
					<select id="contactTopic" name="topic">
						<option value="Game Support">Game Support / Bug Report</option>
						<option value="Business & Publishing">Business &amp; Publishing</option>
						<option value="Game Feedback">Game Feedback</option>
						<option value="General Inquiry">General Inquiry</option>
					</select>
				</div>

				<div class="form-group">
					<label for="contactMessage">Message</label>
					<textarea id="contactMessage" name="message" rows="4" placeholder="Tell us how we can help..." required></textarea>
				</div>

				<button type="submit" class="btn btn-primary btn-full">Send Message</button>
				<p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
			</form>
		</div>
	</section>
</main>

<?php
get_footer();
