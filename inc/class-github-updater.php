<?php
/**
 * GitHub Release Auto-Updater for Blue Raven.
 *
 * Checks the latest GitHub release and integrates with WordPress's native
 * theme update system (Appearance -> Themes & Dashboard -> Updates).
 *
 * @package BlueRaven
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'BlueRaven_GitHub_Updater' ) ) {
	/**
	 * Handles checking and installing theme updates from GitHub Releases.
	 */
	class BlueRaven_GitHub_Updater {

		/**
		 * GitHub repository in "owner/repo" format.
		 *
		 * @var string
		 */
		private $repo;

		/**
		 * Theme directory slug (parent theme stylesheet/template folder name).
		 *
		 * @var string
		 */
		private $theme_slug;

		/**
		 * Transient cache key.
		 *
		 * @var string
		 */
		private $cache_key;

		/**
		 * Cache lifetime in seconds (6 hours).
		 *
		 * @var int
		 */
		private $cache_ttl = 21600;

		/**
		 * Constructor.
		 *
		 * @param string $repo GitHub repository ("owner/repo").
		 */
		public function __construct( $repo ) {
			$this->repo       = trim( $repo, '/' );
			$this->theme_slug = get_template();
			$this->cache_key  = 'blueraven_gh_release_' . md5( $this->repo );

			add_filter( 'pre_set_site_transient_update_themes', array( $this, 'check_for_update' ) );
			add_filter( 'upgrader_source_selection', array( $this, 'fix_source_folder_name' ), 10, 4 );
			add_action( 'upgrader_process_complete', array( $this, 'purge_cache_after_update' ), 10, 2 );
		}

		/**
		 * Fetch the latest release metadata from GitHub (with transient caching).
		 *
		 * @param bool $force_refresh Whether to bypass the cached transient.
		 * @return object|false Release object on success, false on failure.
		 */
		private function get_latest_release( $force_refresh = false ) {
			if ( ! $force_refresh ) {
				$cached = get_transient( $this->cache_key );
				if ( false !== $cached ) {
					return 'error' === $cached ? false : $cached;
				}
			}

			$api_url = sprintf( 'https://api.github.com/repos/%s/releases/latest', $this->repo );
			$headers = array(
				'Accept'     => 'application/vnd.github+json',
				'User-Agent' => 'WordPress/' . get_bloginfo( 'version' ) . '; ' . home_url( '/' ),
			);

			if ( defined( 'BLUERAVEN_GITHUB_TOKEN' ) && BLUERAVEN_GITHUB_TOKEN ) {
				$headers['Authorization'] = 'Bearer ' . BLUERAVEN_GITHUB_TOKEN;
			}

			$response = wp_remote_get(
				$api_url,
				array(
					'timeout' => 10,
					'headers' => $headers,
				)
			);

			if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
				set_transient( $this->cache_key, 'error', 15 * MINUTE_IN_SECONDS );
				return false;
			}

			$release = json_decode( wp_remote_retrieve_body( $response ) );
			if ( ! is_object( $release ) || empty( $release->tag_name ) ) {
				set_transient( $this->cache_key, 'error', 15 * MINUTE_IN_SECONDS );
				return false;
			}

			set_transient( $this->cache_key, $release, $this->cache_ttl );

			return $release;
		}

		/**
		 * Resolve the downloadable .zip package URL from a GitHub release object.
		 *
		 * Prefers an explicitly attached .zip release asset over the auto-generated zipball.
		 *
		 * @param object $release GitHub release JSON object.
		 * @return string
		 */
		private function get_package_url( $release ) {
			if ( ! empty( $release->assets ) && is_array( $release->assets ) ) {
				foreach ( $release->assets as $asset ) {
					if (
						! empty( $asset->browser_download_url ) &&
						! empty( $asset->name ) &&
						preg_match( '/\.zip$/i', $asset->name )
					) {
						return $asset->browser_download_url;
					}
				}
			}

			return ! empty( $release->zipball_url ) ? $release->zipball_url : '';
		}

		/**
		 * Inject GitHub release update data into WordPress's theme update transient.
		 *
		 * @param object $transient WordPress update_themes transient.
		 * @return object
		 */
		public function check_for_update( $transient ) {
			if ( empty( $transient->checked ) ) {
				return $transient;
			}

			$force_refresh = is_admin() && isset( $_GET['force-check'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$release       = $this->get_latest_release( $force_refresh );

			if ( ! $release ) {
				return $transient;
			}

			$remote_version = ltrim( (string) $release->tag_name, 'vV' );
			$theme          = wp_get_theme( $this->theme_slug );
			$current_ver    = $theme->exists() ? (string) $theme->get( 'Version' ) : BLUERAVEN_VERSION;
			$package_url    = $this->get_package_url( $release );

			if ( empty( $package_url ) || empty( $remote_version ) ) {
				return $transient;
			}

			$update_data = array(
				'theme'        => $this->theme_slug,
				'new_version'  => $remote_version,
				'url'          => ! empty( $release->html_url ) ? $release->html_url : 'https://github.com/' . $this->repo,
				'package'      => $package_url,
				'requires'     => '6.4',
				'requires_php' => '7.4',
			);

			if ( version_compare( $remote_version, $current_ver, '>' ) ) {
				$transient->response[ $this->theme_slug ] = $update_data;
			} else {
				unset( $transient->response[ $this->theme_slug ] );
				$transient->no_update[ $this->theme_slug ] = $update_data;
			}

			return $transient;
		}

		/**
		 * Ensure the extracted update directory matches the installed theme slug.
		 *
		 * Prevents duplicate theme directories when GitHub zipballs or differently
		 * named release archives are extracted by WordPress.
		 *
		 * @param string      $source        File source location.
		 * @param string      $remote_source Remote file source location.
		 * @param WP_Upgrader $upgrader      WP_Upgrader instance.
		 * @param array       $hook_extra    Extra arguments passed to hooked filters.
		 * @return string|WP_Error
		 */
		public function fix_source_folder_name( $source, $remote_source, $upgrader, $hook_extra ) {
			global $wp_filesystem;

			if ( empty( $hook_extra['theme'] ) || $hook_extra['theme'] !== $this->theme_slug ) {
				return $source;
			}

			if ( ! $wp_filesystem ) {
				return $source;
			}

			$corrected_source = trailingslashit( $remote_source ) . trailingslashit( $this->theme_slug );

			if ( trailingslashit( $source ) === $corrected_source ) {
				return $source;
			}

			if ( $wp_filesystem->move( $source, $corrected_source, true ) ) {
				return $corrected_source;
			}

			return new WP_Error(
				'blueraven_rename_failed',
				esc_html__( 'Unable to rename the extracted theme directory for update.', 'blueraven' )
			);
		}

		/**
		 * Clear cached GitHub release data after a theme update finishes.
		 *
		 * @param WP_Upgrader $upgrader   WP_Upgrader instance.
		 * @param array       $hook_extra Update details.
		 */
		public function purge_cache_after_update( $upgrader, $hook_extra ) {
			if (
				! empty( $hook_extra['action'] ) &&
				'update' === $hook_extra['action'] &&
				! empty( $hook_extra['type'] ) &&
				'theme' === $hook_extra['type']
			) {
				delete_transient( $this->cache_key );
			}
		}
	}
}
