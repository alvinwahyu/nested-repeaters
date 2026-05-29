<?php
/**
 * Nested Repeater Control
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

use Elementor\Controls_Manager;
use Elementor\Control_Base_Multiple;

if ( ! class_exists( 'Elementor\Control_Base_Multiple' ) ) {
	return;
}

class Nested_Repeater_Control extends Control_Base_Multiple {

	/**
	 * Get control type.
	 */
	public function get_type() {
		return 'nested-repeater';
	}

	/**
	 * Get default settings.
	 */
	protected function get_default_settings() {
		return array_merge(
			parent::get_default_settings(),
			[
				'fields'           => [],
				'title_field'      => '',
				'item_actions'     => [],
				'button_label'     => __( 'Add Item', 'elementor-nested-repeater' ),
			]
		);
	}

	/**
	 * Render control template.
	 */
	protected function content_template() {
		?>
		<label class="elementor-control-title">{{{ data.label }}}</label>
		<div class="elementor-control-field-description">{{{ data.description }}}</div>
		<div class="elementor-nested-repeater-container">
			<div class="elementor-nested-repeater-items"></div>
			<button class="button button-primary elementor-add-nested-item" type="button">
				{{{ data.button_label }}}
			</button>
		</div>
		<?php
	}

	/**
	 * Enqueue control scripts and styles.
	 */
	public function enqueue() {
		wp_enqueue_script(
			'nested-repeater-control',
			ENR_ASSETS_URL . 'js/nested-repeater.js',
			[ 'jquery', 'backbone', 'wp-util', 'elementor-editor' ],
			ENR_VERSION,
			true
		);

		wp_enqueue_style(
			'nested-repeater-control',
			ENR_ASSETS_URL . 'css/control.css',
			[],
			ENR_VERSION
		);
	}
}

Controls_Manager::register_control( 'nested-repeater', 'Nested_Repeater_Control' );
