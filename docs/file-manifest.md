# SpeedX Theme - File Manifest

## Theme Root Files

| File | Purpose | Status |
|------|---------|--------|
| style.css | Theme stylesheet with metadata | ✅ |
| functions.php | Main theme functions | ✅ |
| index.php | Main template file | ✅ |
| header.php | Default header template | ✅ |
| footer.php | Default footer template | ✅ |
| sidebar.php | Default sidebar template | ✅ |
| front-page.php | Front page template | ✅ |
| home.php | Blog posts index | ✅ |
| single.php | Single post template | ✅ |
| page.php | Page template | ✅ |
| archive.php | Archive template | ✅ |
| search.php | Search results | ✅ |
| 404.php | 404 error page | ✅ |
| comments.php | Comments template | ✅ |

## Template Parts

| Directory | Files | Purpose |
|-----------|-------|---------|
| template-parts/header/ | *.php | Header builder components |
| template-parts/footer/ | *.php | Footer builder components |
| template-parts/content/ | *.php | Content display templates |
| template-parts/comments/ | *.php | Comment display templates |

## Page Templates

| File | Purpose |
|------|---------|
| templates/full-width.php | Full width layout |
| templates/landing.php | Landing page (no header/footer) |
| templates/left-sidebar.php | Left sidebar layout |
| templates/right-sidebar.php | Right sidebar layout |
| templates/blank.php | Blank canvas |

## Assets

### CSS
| Directory | Files | Purpose |
|-----------|-------|---------|
| assets/css/ | main.css | Main stylesheet |
| assets/css/ | dark-mode.css | Dark mode styles |
| assets/css/ | neomorphic.css | Neomorphic design tokens (SpeedX design system) |
| assets/vendor/bootstrap-icons/ | bootstrap-icons.css | Bootstrap Icons |

### JavaScript
| Directory | Files | Purpose |
|-----------|-------|---------|
| assets/js/ | main.js | Main JavaScript |
| assets/js/ | ajax-handler.js | AJAX functionality |
| assets/js/ | frontend-edit.js | Frontend editing |
| assets/js/ | dark-mode.js | Dark mode toggle |
| assets/js/ | builder.js | Header/footer builder |
| assets/vendor/jquery/ | jquery.min.js | jQuery 4 |

## Includes

| Directory | Files | Purpose |
|-----------|-------|---------|
| includes/ | class-setup.php | Theme setup |
| includes/ | class-enqueue.php | Asset enqueuing |
| includes/ | class-customizer.php | Customizer settings |
| includes/ | class-redux-config.php | Redux configuration |
| includes/ | class-meta-boxes.php | Meta boxes |
| includes/ | class-ajax-handlers.php | AJAX handlers |
| includes/ | class-rest-api.php | REST API endpoints |
| includes/ | class-frontend-edit.php | Frontend editing |
| includes/ | class-header-footer-builder.php | Builder logic |
| includes/ | class-woocommerce.php | WooCommerce support |
| includes/ | class-dark-mode.php | Dark mode handling |
| includes/ | class-accessibility.php | Accessibility features |
| includes/ | template-functions.php | Template helper functions |
| includes/ | template-tags.php | Template tags |

## Documentation

| File | Purpose |
|------|---------|
| docs/feature-matrix.md | Feature overview |
| docs/file-manifest.md | This file |
| docs/options.md | Redux options reference |
| docs/page-meta.md | Page meta fields |
| docs/builder-schema.md | Header/footer builder schema |
| docs/ajax-events.md | AJAX event reference |
| docs/rest-api.md | REST API documentation |
| docs/frontend-edit-fields.md | Editable fields list |
| docs/testing.md | Testing guide |
| docs/assumptions.md | Project assumptions |
| docs/changelog.md | Version history |
