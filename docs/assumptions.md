# SpeedX Theme - Project Assumptions

## Technical Assumptions

### WordPress Environment
1. WordPress 6.0 or higher is required
2. PHP 8.1 or higher is available on the server
3. MySQL 5.7+ or MariaDB 10.3+ is used
4. mod_rewrite is enabled for pretty permalinks
5. WordPress is installed in the standard directory structure

### Plugin Dependencies
1. Redux Framework plugin is installed and activated separately (not bundled)
2. WooCommerce plugin is optional and can be enabled/disabled via Redux option
3. No other page builders are assumed to be present
4. Classic Editor plugin is not required; Gutenberg is supported

### Server Configuration
1. Apache or Nginx web server with proper rewrite rules
2. PHP memory limit of at least 256MB
3. max_execution_time of at least 60 seconds
4. File upload limits sufficient for theme assets
5. HTTPS is recommended but not required

### Asset Loading
1. jQuery 4 is loaded locally for frontend only
2. WordPress core jQuery is used in admin area
3. Bootstrap Icons are loaded locally (no CDN)
4. No external CSS frameworks are used
5. All vendor assets are included in the theme

## Design Assumptions

### Neomorphic Design
1. Neomorphic design uses subtle shadows and highlights
2. Light and dark mode variants are provided
3. Design tokens are defined as CSS variables
4. Fallbacks are provided for older browsers

### Typography
1. System fonts are used by default for performance
2. Custom fonts can be added via Redux options
3. Font sizes use rem units for accessibility
4. Line heights follow readability best practices

### Layout
1. Mobile-first responsive approach
2. Breakpoints: 576px, 768px, 992px, 1200px, 1400px
3. Container max-width is 1320px
4. Grid system uses CSS Grid and Flexbox

## User Experience Assumptions

### Navigation
1. Primary navigation is in the header
2. Mobile navigation collapses to hamburger menu
3. Dropdown menus support two levels deep
4. Mega menus are not included by default

### Dark Mode
1. Default behavior is auto (follows system preference)
2. Users can manually toggle light/dark mode
3. Preference is saved in localStorage
4. No flash of incorrect theme on page load

### AJAX Features
1. AJAX is enabled by default
2. Users can disable AJAX per-page if needed
3. Loading states are shown during AJAX operations
4. Error messages are displayed on failure
5. Graceful degradation if JavaScript is disabled

### Frontend Editing
1. Only administrators and editors can edit by default
2. Double-click triggers edit mode
3. Mini TinyMCE toolbar is limited to essential buttons
4. Changes are saved via AJAX
5. Visual indicators show editable elements

## Content Assumptions

### Post Types
1. Standard posts and pages are fully supported
2. Custom post types can use theme templates
3. WooCommerce products have custom templates when enabled

### Media
1. Featured images are used for posts and pages
2. Responsive images with srcset are generated
3. Lazy loading is enabled for images
4. SVG uploads are allowed with proper sanitization

### Sidebars
1. Default sidebar is registered
2. Custom sidebars can be created via Redux
3. Sidebars can be assigned per-page/post
4. Widgets use WordPress widget API

## Accessibility Assumptions

### WCAG Compliance
1. Target compliance level is WCAG 2.1 AA
2. Color contrast ratios meet minimum requirements
3. Keyboard navigation is fully supported
4. Focus indicators are visible
5. ARIA labels are used where semantic HTML is insufficient

### Screen Readers
1. Semantic HTML is used throughout
2. Skip link is provided
3. Form labels are always present
4. Images have alt text
5. Interactive elements have accessible names

### Motion
1. Reduced motion preference is respected
2. Animations can be disabled
3. No auto-playing media without user consent

## Performance Assumptions

### Optimization
1. CSS and JS are minified in production
2. Source maps are only in development
3. Critical CSS is inlined for above-fold content
4. Non-critical CSS is loaded asynchronously
5. JavaScript is deferred or async where possible

### Caching
1. Browser caching headers are set
2. Object caching is used where available
3. Transients are used for expensive operations
4. Cache busting uses filemtime and version numbers

### Database
1. No direct database queries when WP APIs suffice
2. Query optimization follows WordPress best practices
3. Prepared statements are used for any custom queries
4. Indexes are considered for custom tables

## Security Assumptions

### Input/Output
1. All input is sanitized on entry
2. All output is escaped on exit
3. Nonces verify all state-changing operations
4. Capabilities are checked before actions

### Data Protection
1. User data is never exposed in public endpoints
2. Sensitive information is not logged
3. REST API endpoints have permission callbacks
4. CORS is properly configured

### Updates
1. Theme update mechanism follows WordPress standards
2. Security patches are prioritized
3. Backward compatibility is maintained where possible

## Browser Support

### Desktop Browsers
1. Chrome (last 2 versions)
2. Firefox (last 2 versions)
3. Safari (last 2 versions)
4. Edge (last 2 versions)

### Mobile Browsers
1. iOS Safari (last 2 versions)
2. Chrome Mobile (last 2 versions)
3. Samsung Internet (last 2 versions)

### Not Supported
1. Internet Explorer 11 and below
2. Opera Mini
3. Older browser versions without modern CSS/JS support

## Development Assumptions

### Code Quality
1. WordPress Coding Standards are followed
2. ESLint and Stylelint are used for linting
3. Code is documented with PHPDoc and JSDoc
4. Complex logic has inline comments

### Version Control
1. Git is used for version control
2. Semantic versioning (MAJOR.MINOR.PATCH)
3. Changelog is maintained
4. Release tags are created

### Build Process
1. npm scripts handle asset compilation
2. Sass is used for CSS preprocessing
3. Babel transpiles modern JavaScript
4. Webpack bundles assets

## Limitations

### Known Constraints
1. Header/footer builder requires JavaScript
2. Frontend editing requires visual editor capability
3. AJAX features require JavaScript enabled
4. Some features degrade gracefully without JavaScript

### Out of Scope
1. Full site editing (FSE) / block theme features
2. Multi-site specific functionality
3. E-commerce beyond WooCommerce integration
4. Membership or subscription features
5. Advanced custom fields integration (use ACF plugin)

## Future Considerations

### Potential Enhancements
1. Block editor patterns library
2. Additional pre-built templates
3. More header/footer elements
4. Integration with popular form plugins
5. Performance monitoring dashboard

### Deprecation Policy
1. Deprecated features are marked with @deprecated
2. Deprecation notices are logged
3. Removed features are documented in changelog
4. Minimum 2 minor versions deprecation period
