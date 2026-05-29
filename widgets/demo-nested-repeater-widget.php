<?php
/**
 * Demo Nested Repeater Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Demo_Nested_Repeater_Widget extends Widget_Base {

	/**
	 * Get widget name.
	 */
	public function get_name() {
		return 'demo-nested-repeater';
	}

	/**
	 * Get widget title.
	 */
	public function get_title() {
		return __( 'Demo Nested Repeater', 'elementor-nested-repeater' );
	}

	/**
	 * Get widget icon.
	 */
	public function get_icon() {
		return 'eicon-loop-builder';
	}

	/**
	 * Get widget categories.
	 */
	public function get_categories() {
		return [ 'general' ];
	}

	/**
	 * Register widget controls.
	 */
	protected function register_controls() {
		$this->start_controls_section(
			'content_section',
			[
				'label' => __( 'Content', 'elementor-nested-repeater' ),
			]
		);

		$this->add_control(
			'items',
			[
				'label'       => __( 'Items', 'elementor-nested-repeater' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => [
					[
						'name'        => 'item_title',
						'label'       => __( 'Title', 'elementor-nested-repeater' ),
						'type'        => Controls_Manager::TEXT,
						'default'     => __( 'Item Title', 'elementor-nested-repeater' ),
						'label_block' => true,
					],
					[
						'name'        => 'nested_items',
						'label'       => __( 'Nested Items', 'elementor-nested-repeater' ),
						'type'        => 'nested-repeater',
						'fields'      => [
							[
								'name'        => 'nested_title',
								'label'       => __( 'Nested Title', 'elementor-nested-repeater' ),
								'type'        => Controls_Manager::TEXT,
								'default'     => __( 'Nested Item', 'elementor-nested-repeater' ),
							],
							[
								'name'        => 'nested_description',
								'label'       => __( 'Description', 'elementor-nested-repeater' ),
								'type'        => Controls_Manager::TEXTAREA,
								'default'     => __( 'Item description', 'elementor-nested-repeater' ),
							],
						],
						'title_field' => '{{{ nested_title }}}',
					],
				],
				'title_field' => '{{{ item_title }}}',
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'style_section',
			[
				'label' => __( 'Style', 'elementor-nested-repeater' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);

		$this->add_control(
			'title_color',
			[
				'label'     => __( 'Title Color', 'elementor-nested-repeater' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .item-title' => 'color: {{VALUE}}',
				],
			]
		);

		$this->end_controls_section();
	}

	/**
	 * Render widget output on the frontend.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		?>
		<div class="demo-nested-repeater-wrapper">
			<?php if ( ! empty( $settings['items'] ) ) : ?>
				<?php foreach ( $settings['items'] as $item ) : ?>
					<div class="nested-item">
						<h3 class="item-title"><?php echo esc_html( $item['item_title'] ); ?></h3>
						<?php if ( ! empty( $item['nested_items'] ) ) : ?>
							<ul class="nested-items-list">
								<?php foreach ( $item['nested_items'] as $nested_item ) : ?>
									<li class="nested-item-inner">
										<h4><?php echo esc_html( $nested_item['nested_title'] ); ?></h4>
										<p><?php echo wp_kses_post( $nested_item['nested_description'] ); ?></p>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
		<?php
	}
}
