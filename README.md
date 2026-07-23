# SpeedX WordPress Theme

A high-performance, accessible WordPress theme with modern features.

## Description

SpeedX is a modern WordPress theme built with performance, accessibility, and flexibility in mind. It features a modular architecture that allows for easy customization and extension.

## Features

- **Modular Architecture**: Each feature is implemented as a separate module with a `register()` method
- **Namespace Autoloading**: PSR-4 autoloading with the `Neomorph` namespace
- **Hybrid Theme Support**: Full support for both classic and block editor workflows
- **Accessibility Ready**: Built with WCAG 2.1 guidelines in mind
- **Performance Optimized**: Minimal dependencies and optimized code structure
- **Translation Ready**: Full internationalization support

## Installation

### Requirements

- WordPress 6.0 or higher
- PHP 7.4 or higher

### Manual Installation

1. Download the theme files
2. Upload the `speedx` folder to `/wp-content/themes/`
3. Activate the theme through the WordPress admin panel under Appearance > Themes

### Future Installation Methods

- Composer support (planned)
- WP-CLI installation (planned)
- Child theme starter kit (planned)

## File Structure

```
speedx/
├── style.css              # Main stylesheet with theme header
├── functions.php          # Loads bootstrap file only
├── speedx-bootstrap.php   # Theme bootstrap initialization
├── index.php              # Fallback template
├── theme.json             # Block editor settings
├── inc/                   # Core PHP classes
│   ├── autoload.php       # PSR-4 autoloader
│   ├── Bootstrap.php      # Main bootstrap class
│   ├── helpers.php        # Helper functions
│   └── Modules/           # Feature modules
│       └── Core/
│           └── Setup.php  # Theme setup module
└── docs/                  # Documentation
    └── ...
```

## Documentation

See the `/docs/` directory for detailed documentation:

- `feature-matrix.md` - Complete feature overview
- `file-manifest.md` - File structure reference
- `assumptions.md` - Project assumptions
- `changelog.md` - Version history

## Development

### Module Architecture

Each feature in SpeedX is implemented as a class with a `register()` method:

```php
namespace Neomorph\Modules\Core;

class MyModule {
    public function register() {
        // Register hooks, filters, etc.
    }
}
```

### Helper Functions

Use the `neomorph()` helper to access theme services:

```php
// Get container instance
$container = neomorph();

// Call helper method
$result = neomorph('helper_method', $arg1, $arg2);
```

## License

GPL v2 or later. See [LICENSE](LICENSE) for details.

## Credits

- Author: InfidelRahul
- Repository: https://github.com/InfidelRahul/SpeedX

## Changelog

### 1.0.0
- Initial release
- Basic theme skeleton
- Module architecture
- Theme setup module
- Helper functions
