# Elementor Nested Repeater

A custom nested repeater control for Elementor page builder that allows developers to create complex hierarchical data structures in their custom widgets.

## Features

✨ **Custom Nested Repeater Control** - Extends Elementor's controls system
🎯 **Unlimited Nesting** - Create as many nested levels as needed
🎨 **Easy to Use** - Simple and intuitive interface
🔧 **Developer Friendly** - Well-documented and extensible
📦 **Demo Widget** - Included example widget showing usage

## Installation

1. Download or clone this repository into your WordPress plugins directory
2. Activate the plugin through the WordPress admin panel
3. Ensure Elementor is installed and activated
4. Start using the nested repeater in your custom widgets

## Requirements

- WordPress 5.0 or higher
- Elementor 3.0.0 or higher
- PHP 7.4 or higher

## Usage

### Basic Example

In your custom Elementor widget:

```php
$this->add_control(
    'menu_items',
    [
        'label' => __( 'Menu Items', 'textdomain' ),
        'type' => 'nested-repeater',
        'fields' => [
            [
                'name' => 'menu_title',
                'label' => __( 'Title', 'textdomain' ),
                'type' => \Elementor\Controls_Manager::TEXT,
            ],
            [
                'name' => 'submenu_items',
                'label' => __( 'Submenu Items', 'textdomain' ),
                'type' => 'nested-repeater',
                'fields' => [
                    [
                        'name' => 'submenu_title',
                        'label' => __( 'Submenu Title', 'textdomain' ),
                        'type' => \Elementor\Controls_Manager::TEXT,
                    ],
                    [
                        'name' => 'submenu_url',
                        'label' => __( 'URL', 'textdomain' ),
                        'type' => \Elementor\Controls_Manager::URL,
                    ],
                ],
                'title_field' => '{{{ submenu_title }}}',
            ],
        ],
        'title_field' => '{{{ menu_title }}}',
    ]
);
```

### Rendering Data

In your widget's render method:

```php
protected function render() {
    $settings = $this->get_settings_for_display();
    
    foreach ( $settings['menu_items'] as $item ) {
        echo '<h3>' . esc_html( $item['menu_title'] ) . '</h3>';
        
        if ( ! empty( $item['submenu_items'] ) ) {
            echo '<ul>';
            foreach ( $item['submenu_items'] as $submenu ) {
                echo '<li><a href="' . esc_url( $submenu['submenu_url']['url'] ) . '">' 
                    . esc_html( $submenu['submenu_title'] ) . '</a></li>';
            }
            echo '</ul>';
        }
    }
}
```

## File Structure

```
elementor-nested-repeater/
├── elementor-nested-repeater.php       Main plugin file
├── includes/
│   ├── class-controls.php              Controls loader
│   └── class-widgets.php               Widget registration
├── controls/
│   └── nested-repeater.php             Nested repeater control
├── widgets/
│   └── demo-nested-repeater-widget.php Demo widget
├── assets/
│   ├── css/
│   │   ├── admin.css                   Admin styles
│   │   └── control.css                 Control styles
│   └── js/
│       ├── admin.js                    Admin scripts
│       └── nested-repeater.js          Control logic
├── languages/                          Translation files
├── readme.txt                          WordPress readme
└── README.md                           This file
```

## API Documentation

### Control Type: `nested-repeater`

#### Parameters

| Parameter | Type | Description |
|-----------|------|-------------|
| `label` | string | Label for the control |
| `type` | string | Must be `'nested-repeater'` |
| `fields` | array | Array of field definitions |
| `title_field` | string | Elementor pattern for item title |
| `button_label` | string | Label for the add button (default: 'Add Item') |
| `description` | string | Help text for the control |

#### Field Definition

Each field in the `fields` array should be an array with at least:

```php
[
    'name' => 'field_key',           // Unique identifier
    'label' => 'Field Label',        // Display label
    'type' => Controls_Manager::TEXT, // Field type
]
```

## Advanced Usage

### Multiple Nesting Levels

You can nest repeaters within repeaters to create multi-level hierarchies:

```php
$this->add_control(
    'level_1',
    [
        'label' => 'Level 1',
        'type' => 'nested-repeater',
        'fields' => [
            [
                'name' => 'title_1',
                'label' => 'Title',
                'type' => Controls_Manager::TEXT,
            ],
            [
                'name' => 'level_2',
                'label' => 'Level 2',
                'type' => 'nested-repeater',
                'fields' => [
                    // ... more fields
                ],
            ],
        ],
    ]
);
```

## Extending the Plugin

You can extend the plugin by creating custom field types or modifying the control behavior. Hook into:

- `elementor/controls/controls_registered` - Register custom controls
- `elementor_pro/widgets/widgets_registered` - Register custom widgets

## Troubleshooting

### Control not appearing
- Ensure Elementor 3.0.0 or higher is installed
- Check browser console for JavaScript errors
- Verify PHP error log for any PHP notices/warnings

### Data not saving
- Clear WordPress object cache
- Check database permissions
- Verify field names don't conflict with reserved keywords

## Support

For issues, questions, or contributions, please visit the repository.

## License

GPL v3 or later. See LICENSE file for details.

## Changelog

### Version 1.0.0
- Initial release
- Nested repeater control
- Demo widget
- Full documentation

## Credits

Developed by Alvin Wahyu
