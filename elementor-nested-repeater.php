<?php
/**
 * Plugin Name: Elementor Nested Repeater
 * Description: Custom nested repeater control for Elementor page builder
 * Version: 1.0.0
 * Author: Alvin Wahyu
 * Text Domain: elementor-nested-repeater
 * Domain Path: /languages
 * Requires: Elementor 3.0.0
 * Requires PHP: 7.4
 * License: GPL v3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

/**
 * Main Plugin Class
 */
class Elementor_Nested_Repeater {

	const VERSION = '1.0.0';
	const MINIMUM_ELEMENTOR_VERSION = '3.0.0';
	const MINIMUM_PHP_VERSION = '7.4';

	private static $_instance = null;

	/**
	 * Constructor
	 */
	private function __construct() {
		$this->define_constants();
		$this->init_hooks();
	}

	/**
	 * Singleton instance
	 */
	public static function instance() {
		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	/**
	 * Define plugin constants
	 */
	private function define_constants() {
		define( 'ENR_VERSION', self::VERSION );
		define( 'ENR_PLUGIN_FILE', __FILE__ );
		define( 'ENR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
		define( 'ENR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
		define( 'ENR_ASSETS_DIR', ENR_PLUGIN_DIR . 'assets/' );
		define( 'ENR_ASSETS_URL', ENR_PLUGIN_URL . 'assets/' );
	}

	/**
	 * Initialize hooks
	 */
	private function init_hooks() {
		add_action( 'plugins_loaded', [ $this, 'check_dependencies' ] );
		add_action( 'elementor/controls/controls_registered', [ $this, 'register_controls' ] );
		add_action( 'elementor_pro/widgets/widgets_registered', [ $this, 'register_widgets' ], 15 );
	}

	/**
	 * Check plugin dependencies
	 */
	public function check_dependencies() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_missing_main_plugin' ] );
			return;
		}

		if ( ! version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '>=' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_elementor_version' ] );
			return;
		}

		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', [ $this, 'admin_notice_minimum_php_version' ] );
			return;
		}

		$this->load_plugin();
	}

	/**
	 * Load plugin
	 */
	private function load_plugin() {
		require_once ENR_PLUGIN_DIR . 'includes/class-controls.php';
		require_once ENR_PLUGIN_DIR . 'includes/class-widgets.php';

		// Load admin styles and scripts
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
	}

	/**
	 * Register custom controls
	 */
	public function register_controls() {
		require_once ENR_PLUGIN_DIR . 'controls/nested-repeater.php';
	}

	/**
	 * Register widgets
	 */
	public function register_widgets() {
		require_once ENR_PLUGIN_DIR . 'includes/class-widgets.php';
		Elementor_Nested_Repeater_Widgets::register_widgets();
	}

	/**
	 * Enqueue admin assets
	 */
	public function enqueue_admin_assets() {
		wp_enqueue_style(
			'enr-admin-style',
			ENR_ASSETS_URL . 'css/admin.css',
			[],
			ENR_VERSION
		);

		wp_enqueue_script(
			'enr-admin-script',
			ENR_ASSETS_URL . 'js/admin.js',
			[ 'jquery', 'elementor-editor' ],
			ENR_VERSION,
			true
		);
	}

	/**
	 * Admin notice: Missing Elementor
	 */
	public function admin_notice_missing_main_plugin() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor */
			esc_html__( '"%1$s" requires "%2$s" to be installed and activated.', 'elementor-nested-repeater' ),
			'Elementor Nested Repeater',
			'Elementor'
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', esc_html( $message ) );
	}

	/**
	 * Admin notice: Minimum Elementor version
	 */
	public function admin_notice_minimum_elementor_version() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: Elementor version */
			esc_html__( '"%1$s" requires "%2$s" version %3$s or greater.', 'elementor-nested-repeater' ),
			'Elementor Nested Repeater',
			'Elementor',
			self::MINIMUM_ELEMENTOR_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', esc_html( $message ) );
	}

	/**
	 * Admin notice: Minimum PHP version
	 */
	public function admin_notice_minimum_php_version() {
		if ( isset( $_GET['activate'] ) ) {
			unset( $_GET['activate'] );
		}

		$message = sprintf(
			/* translators: 1: Plugin name 2: PHP version */
			esc_html__( '"%1$s" requires PHP version %2$s or greater.', 'elementor-nested-repeater' ),
			'Elementor Nested Repeater',
			self::MINIMUM_PHP_VERSION
		);

		printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', esc_html( $message ) );
	}
}

// Initialize the plugin
function elementor_nested_repeater_init() {
	return Elementor_Nested_Repeater::instance();
}

elementor_nested_repeater_init();

// Activation and deactivation hooks
register_activation_hook( __FILE__, 'elementor_nested_repeater_activate' );
register_deactivation_hook( __FILE__, 'elementor_nested_repeater_deactivate' );

function elementor_nested_repeater_activate() {
	// Activation logic here
}

function elementor_nested_repeater_deactivate() {
	// Deactivation logic here
}
