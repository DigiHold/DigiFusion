<?php
/**
 * DigiFusion screen under Appearance: the dashboard, and the screens DigiFusion Pro adds.
 *
 * @package DigiFusion
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * DigiFusion Dashboard Class
 */
class DigiFusion_Dashboard {

	/**
	 * Instance of this class.
	 *
	 * @var DigiFusion_Dashboard|null
	 */
	private static $instance = null;

	/**
	 * Plugins the dashboard recommends.
	 *
	 * @var array
	 */
	private $plugins = array(
		'digiblocks'   => array(
			'name'           => 'DigiBlocks',
			'slug'           => 'digiblocks/digiblocks.php',
			'repo_slug'      => 'digiblocks',
			'learn_more_url' => 'https://digihold.me/wordpress-gutenberg-blocks/',
		),
		'digicommerce' => array(
			'name'           => 'DigiCommerce',
			'slug'           => 'digicommerce/digicommerce.php',
			'repo_slug'      => 'digicommerce',
			'learn_more_url' => 'https://digihold.me/wordpress-ecommerce-plugin/',
		),
	);

	/**
	 * Hides the DigiFusion Pro box of the dashboard for this user, for good.
	 */
	public function hide_upgrade() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to change these settings.', 'digifusion' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'digifusion_hide_upgrade' );
		update_user_meta( get_current_user_id(), 'digifusion_hide_upgrade', 1 );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'themes.php?page=digifusion' ) );
		exit;
	}

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_post_digifusion_hide_upgrade', array( $this, 'hide_upgrade' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_filter( 'admin_footer_text', array( $this, 'footer_text' ), 99 );
		add_filter( 'update_footer', array( $this, 'update_footer' ), 99 );
		add_action( 'wp_ajax_digifusion_install_plugin', array( $this, 'ajax_install_plugin' ) );
		add_action( 'wp_ajax_digifusion_activate_plugin', array( $this, 'ajax_activate_plugin' ) );
	}

	/**
	 * Get instance of this class.
	 *
	 * @return DigiFusion_Dashboard
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		add_submenu_page(
			'themes.php',
			__( 'DigiFusion', 'digifusion' ),
			__( 'DigiFusion', 'digifusion' ),
			'manage_options',
			'digifusion',
			array( $this, 'render_dashboard_page' )
		);
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook_suffix The current admin page.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		$version = DIGIFUSION_VERSION;

		if ( 'appearance_page_digifusion' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'digifusion-dashboard', DIGIFUSION_URI . 'assets/css/admin/admin.css', array(), $version );
		wp_enqueue_script( 'digifusion-dashboard-js', DIGIFUSION_URI . 'assets/js/admin/admin.js', array(), $version, true );
		wp_localize_script(
			'digifusion-dashboard-js',
			'digifusionVars',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'digifusion_plugin_action' ),
				'strings'  => array(
					'installing' => __( 'Installing', 'digifusion' ),
					'activating' => __( 'Activating', 'digifusion' ),
					'active'     => __( 'Active', 'digifusion' ),
					'error'      => __( 'Something went wrong. Reload the page and try again.', 'digifusion' ),
					'unsaved'    => __( 'You have changes to save', 'digifusion' ),
				),
			)
		);
	}

	/**
	 * Screens of the DigiFusion page, by tab: the dashboard here, the others from DigiFusion Pro.
	 *
	 * @return array<string, string|array> Tab => label, or a label and an address.
	 */
	public function screens() {
		$screens = array(
			'dashboard' => __( 'Dashboard', 'digifusion' ),
			'customize' => array(
				'label' => __( 'Customize', 'digifusion' ),
				'url'   => admin_url( 'customize.php' ),
			),
		);

		// DigiFusion Pro 1.0.x has its own pages but not the filter.
		if ( $this->is_old_pro() ) {
			$screens['builder'] = array(
				'label' => __( 'Site Builder', 'digifusion' ),
				'url'   => admin_url( 'edit.php?post_type=digi_builder' ),
			);
			$screens['ai']      = array(
				'label' => __( 'Write with AI', 'digifusion' ),
				'url'   => admin_url( 'admin.php?page=digifusion-ai' ),
			);
			$screens['license'] = array(
				'label' => __( 'License', 'digifusion' ),
				'url'   => admin_url( 'admin.php?page=digifusion-updates' ),
			);
		}

		/**
		 * Screens shown as tabs in the header of the DigiFusion page.
		 *
		 * @since 1.1.0
		 *
		 * @param array $screens Tab => label, or tab => array( 'label', 'url' ) for a link to another screen.
		 */
		return (array) apply_filters( 'digifusion_admin_screens', $screens );
	}

	/**
	 * Address of a tab.
	 *
	 * @param string $tab Tab.
	 * @return string
	 */
	public static function screen_url( $tab ) {
		return admin_url( 'dashboard' === $tab ? 'themes.php?page=digifusion' : 'themes.php?page=digifusion&tab=' . $tab );
	}

	/**
	 * Whether a DigiFusion Pro older than 1.1.0 runs, which prints its screens with their own header.
	 *
	 * @return bool
	 */
	private function is_old_pro() {
		return defined( 'DIGIFUSION_PRO_VERSION' ) && version_compare( DIGIFUSION_PRO_VERSION, '1.1.0', '<' );
	}

	/**
	 * Check if plugin is installed.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return bool
	 */
	public function is_plugin_installed( $plugin_slug ) {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
		$installed_plugins = get_plugins();
		return isset( $installed_plugins[ $plugin_slug ] );
	}

	/**
	 * Check if plugin is active.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return bool
	 */
	public function is_plugin_active( $plugin_slug ) {
		return is_plugin_active( $plugin_slug );
	}

	/**
	 * Check if DigiFusion Pro is active.
	 *
	 * @return bool
	 */
	public function is_digifusion_pro_active() {
		return class_exists( 'DigiFusion_Pro' );
	}

	/**
	 * State of a recommended plugin: active, inactive or not_installed.
	 *
	 * @param string $plugin_key Plugin key.
	 * @return string
	 */
	public function get_plugin_status( $plugin_key ) {
		if ( ! isset( $this->plugins[ $plugin_key ] ) ) {
			return 'unknown';
		}
		$slug = $this->plugins[ $plugin_key ]['slug'];
		if ( ! $this->is_plugin_installed( $slug ) ) {
			return 'not_installed';
		}
		return $this->is_plugin_active( $slug ) ? 'active' : 'inactive';
	}

	/**
	 * Checks the request of an install or activate button and returns its plugin.
	 *
	 * @param string $capability Capability the action needs.
	 * @return array Plugin configuration with its key.
	 */
	private function checked_plugin( $capability ) {
		if ( ! check_ajax_referer( 'digifusion_plugin_action', 'nonce', false ) ) {
			wp_send_json_error( __( 'The page has expired. Reload it and try again.', 'digifusion' ), 403 );
		}
		if ( ! current_user_can( $capability ) ) {
			wp_send_json_error( __( 'You are not allowed to do this.', 'digifusion' ), 403 );
		}
		$key = isset( $_POST['plugin'] ) ? sanitize_key( wp_unslash( $_POST['plugin'] ) ) : '';
		if ( ! isset( $this->plugins[ $key ] ) ) {
			wp_send_json_error( __( 'This plugin is not one the dashboard recommends.', 'digifusion' ) );
		}
		return $this->plugins[ $key ] + array( 'key' => $key );
	}

	/**
	 * AJAX: installs then activates a recommended plugin from WordPress.org.
	 */
	public function ajax_install_plugin() {
		$plugin = $this->checked_plugin( 'install_plugins' );

		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';

		$api = plugins_api(
			'plugin_information',
			array(
				'slug'   => $plugin['repo_slug'],
				'fields' => array( 'sections' => false ),
			)
		);
		if ( is_wp_error( $api ) ) {
			wp_send_json_error( $api->get_error_message() );
		}

		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$install  = $upgrader->install( $api->download_link );
		if ( is_wp_error( $install ) || ! $install ) {
			wp_send_json_error( is_wp_error( $install ) ? $install->get_error_message() : __( 'The plugin could not be installed.', 'digifusion' ) );
		}

		if ( current_user_can( 'activate_plugins' ) ) {
			$activate = activate_plugin( $plugin['slug'] );
			if ( is_wp_error( $activate ) ) {
				wp_send_json_error( $activate->get_error_message() );
			}
		}

		wp_send_json_success( array( 'status' => $this->get_plugin_status( $plugin['key'] ) ) );
	}

	/**
	 * AJAX: activates an installed recommended plugin.
	 */
	public function ajax_activate_plugin() {
		$plugin   = $this->checked_plugin( 'activate_plugins' );
		$activate = activate_plugin( $plugin['slug'] );
		if ( is_wp_error( $activate ) ) {
			wp_send_json_error( $activate->get_error_message() );
		}
		wp_send_json_success( array( 'status' => $this->get_plugin_status( $plugin['key'] ) ) );
	}

	/**
	 * Get plugins configuration.
	 *
	 * @return array
	 */
	public function get_plugins() {
		return $this->plugins;
	}

	/**
	 * Header of every DigiFusion screen.
	 *
	 * @param string $current Current tab.
	 */
	public function render_header( $current ) {
		$screens = $this->screens();
		include DIGIFUSION_DIR . 'includes/admin/header.php';
	}

	/**
	 * Render the DigiFusion page: the header, then the dashboard or the screen of DigiFusion Pro.
	 */
	public function render_dashboard_page() {
		$screens = $this->screens();
		$tab     = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks the screen to show.
		if ( ! isset( $screens[ $tab ] ) || is_array( $screens[ $tab ] ) ) {
			$tab = 'dashboard';
		}

		?>
		<div class="wrap digifusion-admin-wrap">
			<?php
			$this->render_header( $tab );
			if ( 'dashboard' === $tab ) {
				include DIGIFUSION_DIR . 'includes/admin/dashboard.php';
			} else {
				/**
				 * Prints the screen of a tab added through `digifusion_admin_screens`.
				 *
				 * @since 1.1.0
				 */
				do_action( "digifusion_admin_screen_{$tab}" );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Footer text of the DigiFusion screens.
	 *
	 * @param string $text Footer text.
	 * @return string
	 */
	public function footer_text( $text ) {
		$screen = get_current_screen();

		if ( $screen && 'appearance_page_digifusion' === $screen->id ) {
			$text = sprintf(
				/* translators: %s: link to the reviews of DigiFusion on WordPress.org */
				esc_html__( 'Thank you for building with DigiFusion. A %s on WordPress.org helps other people find it.', 'digifusion' ),
				'<a href="https://wordpress.org/support/theme/digifusion/reviews/#new-post" target="_blank" rel="noopener noreferrer">' . esc_html__( 'review', 'digifusion' ) . '</a>'
			);
		}

		return $text;
	}

	/**
	 * Version of DigiFusion beside the version of WordPress.
	 *
	 * @param string $version Version text.
	 * @return string
	 */
	public function update_footer( $version ) {
		$screen = get_current_screen();

		if ( $screen && 'appearance_page_digifusion' === $screen->id ) {
			$version .= sprintf( ' | %1$s %2$s', 'DigiFusion', esc_html( DIGIFUSION_VERSION ) );
		}

		return $version;
	}
}

// Initialize the dashboard.
DigiFusion_Dashboard::get_instance();
