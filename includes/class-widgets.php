<?php
/**
 * Widgets Loader Class
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class Elementor_Nested_Repeater_Widgets {

	/**
	 * Register widgets
	 */
	public static function register_widgets() {
		// Load demo widget that uses nested repeater
		require_once ENR_PLUGIN_DIR . 'widgets/demo-nested-repeater-widget.php';

		\Elementor\Plugin::instance()->widgets_manager->register( new Demo_Nested_Repeater_Widget() );
	}
}
