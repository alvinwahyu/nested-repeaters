=== Elementor Nested Repeater ===
Contributors: alvinwahyu
Tags: elementor, repeater, nested, control
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPL v3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Custom nested repeater control for Elementor page builder, allowing for complex hierarchical data structures in your widgets.

== Description ==

Elementor Nested Repeater is a powerful plugin that extends Elementor's capabilities by providing a custom nested repeater control. This allows developers and designers to create more complex and hierarchical content structures within their custom widgets.

== Features ==

* Custom nested repeater control for Elementor
* Support for unlimited nesting levels
* Easy-to-use interface for managing nested items
* Fully integrated with Elementor's control system
* Extensible and developer-friendly
* Demo widget included to showcase functionality

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/elementor-nested-repeater/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Ensure Elementor is installed and activated
4. Start using the nested repeater control in your custom widgets

== Requirements ==

* WordPress 5.0 or higher
* Elementor 3.0.0 or higher
* PHP 7.4 or higher

== Usage ==

### In Your Custom Widget

```php
$this->add_control(
    'nested_items',
    [
        'label' => __( 'Nested Items', 'your-textdomain' ),
        'type' => 'nested-repeater',
        'fields' => [
            [
                'name' => 'item_title',
                'label' => __( 'Title', 'your-textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXT,
            ],
            [
                'name' => 'item_description',
                'label' => __( 'Description', 'your-textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
            ],
        ],
        'title_field' => '{{{ item_title }}}',
    ]
);
```

### Accessing Data in Your Widget

```php
$settings = $this->get_settings_for_display();

if ( ! empty( $settings['nested_items'] ) ) {
    foreach ( $settings['nested_items'] as $item ) {
        echo $item['item_title'];
        echo $item['item_description'];
    }
}
```

== Changelog ==

= 1.0.0 =
* Initial release
* Nested repeater control
* Demo widget
* Documentation and examples

== License ==

This plugin is licensed under the GPL v3 or later.
