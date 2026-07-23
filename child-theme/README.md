# SpeedX Child Theme

A child theme for **SpeedX** - A high-performance, accessibility-ready WordPress theme.

## Installation

1. **Download Parent Theme**: Ensure the parent theme `speedx` is installed and activated first.
2. **Install Child Theme**: 
   - Upload the `child-theme` folder to `/wp-content/themes/`
   - OR: Zip the `child-theme` folder and upload via WordPress Admin > Appearance > Themes > Add New > Upload Theme
3. **Activate**: Go to Appearance > Themes and activate "SpeedX Child"

## What's Included

- `style.css` - Child theme stylesheet with sample customizations
- `functions.php` - Functions file that loads parent theme and includes examples
- `sample-overrides/` - Example template overrides
- `README.md` - This documentation file

## How to Customize

### Adding Custom CSS

Edit `style.css` and add your custom CSS at the bottom. The parent theme's styles are loaded automatically.

Example:
```css
/* Change primary color */
:root {
    --speedx-primary-color: #ff6b35;
}
```

### Adding Custom Functions

Edit `functions.php` and add your custom PHP functions at the bottom. The parent theme's functions are loaded automatically.

Example:
```php
// Add custom image size
add_image_size( 'custom-size', 800, 600, true );
```

### Overriding Parent Templates

To override a parent theme template file:

1. Copy the file from parent theme (e.g., `speedx/template-parts/header/default.php`)
2. Create the same directory structure in your child theme
3. Paste the file and modify it

Example structure:
```
child-theme/
└── template-parts/
    └── header/
        └── default.php  (your custom version)
```

See `sample-overrides/` folder for examples.

## Sample Overrides Included

- `footer.php` - Example of overriding the footer template
- `custom-functions.php` - Example of adding custom functionality

## Best Practices

1. **Always use the child theme** for any customizations
2. **Never edit parent theme files** directly (your changes will be lost on update)
3. **Test updates** on a staging site before applying to production
4. **Keep backups** of your customizations

## Support

For support or issues, please visit: https://github.com/InfidelRahul/SpeedX/issues

## License

GNU General Public License v2 or later
