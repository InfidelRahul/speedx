# SpeedX Theme - Changelog

## [1.0.0] - Initial Release

### Added
- Complete neomorphic design system with CSS variables
- Dark mode support (light/dark/auto/manual)
- Header builder with drag-and-drop functionality
- Footer builder with drag-and-drop functionality
- Global header and footer assignments
- Per-page header, footer, sidebar, layout overrides
- Custom sidebars assignable per page/post
- AJAX partial reload for posts, pages, comments, pagination, search, forms
- Frontend inline editing with mini TinyMCE
- Backend editing with full TinyMCE
- Page templates: full width, landing, left sidebar, right sidebar, blank
- WooCommerce support with enable/disable option
- jQuery 4 loaded locally for frontend only
- Bootstrap Icons loaded locally
- Redux Framework integration (external plugin)
- REST API endpoints for theme features
- Accessibility features (skip link, keyboard navigation, ARIA)
- RTL support
- Mobile-first responsive design
- Reduced motion support
- Lazy loading images
- Responsive images with srcset
- Cache busting with theme version and filemtime

### Documentation
- Feature matrix documentation
- File manifest
- Redux options reference
- Page meta fields reference
- Builder schema documentation
- AJAX events reference
- REST API documentation
- Frontend edit fields reference
- Testing guide
- Project assumptions
- This changelog

### Technical Standards
- PHP 8.1+ compatibility
- WordPress coding standards compliance
- All output escaped
- All input sanitized
- Nonce verification for AJAX/REST
- Permission callbacks for REST API
- Text domain "neomorph" for translations
- Consistent prefixing (neomorph_, neo-, Neomorph)
- PHP namespace Neomorph for classes
- Local vendor assets (no CDN)
- No external CSS frameworks
- No Tailwind, Bootstrap CSS/JS
- Clean, modular, DRY code
- Single-responsibility functions/classes
- Descriptive variable names

### Security
- Capability checks for all privileged actions
- Nonce verification
- Input sanitization
- Output escaping
- REST API permission callbacks
- No direct database queries without preparation

### Performance
- Minified production assets
- Source maps for development only
- Lazy loading images
- Responsive images
- CSS and JS optimization
- Transient caching
- Browser caching headers

### Accessibility
- WCAG 2.1 AA target compliance
- Skip link
- Keyboard navigation
- Visible focus states
- ARIA labels where needed
- Reduced motion support
- Screen reader compatible

---

## Version History Format

- **[Version]** - Release date
- **Added** - New features
- **Changed** - Changes in existing functionality
- **Deprecated** - Soon-to-be removed features
- **Removed** - Removed features
- **Fixed** - Bug fixes
- **Security** - Security improvements

---

*For more details, see the documentation in the docs/ folder.*
