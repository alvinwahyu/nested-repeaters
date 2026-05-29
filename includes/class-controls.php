<?php
/**
 * Controls Loader Class
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Elementor_Nested_Repeater_Controls {

	/**
	 * Constructor
	 */
	public function __construct() {
		add_action( 'elementor/controls/controls_registered', [ $this, 'register_controls' ] );
	}

	/**
	 * Register custom controls
	 */
	public function register_controls() {
		require_once ENR_PLUGIN_DIR . 'controls/nested-repeater.php';
	}
}

new Elementor_Nested_Repeater_Controls();
