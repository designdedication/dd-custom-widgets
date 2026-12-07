# DD Custom Widgets

Custom Elementor widgets by Design Dedication. They are lightweight in-house replacements for third-party and AI-generated widgets.

## Requirements

- WordPress 6.0+
- Elementor (free or Pro)
- PHP 7.4+

## Installation

1. Zip the `dd-custom-widgets` folder, then upload it in **Plugins > Add New > Upload**, or push it through MainWP.
2. Activate the plugin.
3. In the Elementor editor, the widgets appear under the **Design Dedication** category. They are also listed under General.

## Widgets

| Widget | What it does |
|---|---|
| **Dual Color Heading** | A heading with an accent-colored portion that has its own color and typography. |
| **Dual-Style Headline** | A headline where selected words get accent styling, by word count or by target words. It has optional staggered word animations and a hover color. |
| **Featured Card** | A background-image card with a title row and icon. On hover, a panel reveals a description and button. Overlay colors, icon rotation and transition timing are adjustable. |
| **Hover Slider Banner** | A linked banner with a title and icon. Reveal text slides in on hover, with optional background change and scale animation. |
| **Marquee** | A continuously scrolling row of text and icon items, with optional links. It can run horizontal or vertical, reversed, and pause on hover, with adjustable speed. |
| **Before After Image** | A draggable comparison slider between two images. It supports horizontal or vertical orientation, before/after labels, and a styled handle. |

## How it loads

- CSS and JS are registered once and load only on pages that use the widget.
- Styling is set in each widget's Style tab. Use Elementor Global Colors and Fonts in those controls rather than custom CSS.

## File structure

```
dd-custom-widgets/
├── dd-custom-widgets.php     Registers widgets, category and assets
├── widgets/                  One class-dd-*.php file per widget
└── assets/
    ├── css/                  One stylesheet per widget
    └── js/                   Scripts for marquee, before-after, dual-style headline
```

## Adding a widget

1. Add `widgets/class-dd-your-widget.php` with a class named `DD_Your_Widget` that extends `\Elementor\Widget_Base`.
2. Register it in `dd_custom_widgets_register()`.
3. Register its CSS and JS in `dd_custom_widgets_register_assets()`, and return the handles from the widget's `get_style_depends()` and `get_script_depends()`.

## Changelog

### 1.0.0
- Initial Design Dedication release.
