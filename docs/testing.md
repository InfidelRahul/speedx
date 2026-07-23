# SpeedX Theme - Testing Guide

## Overview
This document outlines testing procedures for the SpeedX theme to ensure quality and functionality.

## Prerequisites

- WordPress 6.0+
- PHP 8.1+
- Redux Framework plugin installed
- WooCommerce (optional, for testing WooCommerce features)

## Automated Testing

### PHPUnit Tests

Run unit tests:
```bash
cd /path/to/wordpress/wp-content/themes/speedx
phpunit
```

Test structure:
```
tests/
├── unit/
│   ├── test-setup.php
│   ├── test-enqueue.php
│   ├── template-functions.php
│   └── test-ajax-handlers.php
├── integration/
│   ├── test-builder.php
│   ├── test-dark-mode.php
│   └── test-frontend-edit.php
└── bootstrap.php
```

### JavaScript Tests

Run Jest tests:
```bash
npm test
```

Test structure:
```
tests/js/
├── ajax-handler.test.js
├── dark-mode.test.js
├── builder.test.js
└── frontend-edit.test.js
```

## Manual Testing Checklist

### 1. Installation & Setup

- [ ] Theme activates without errors
- [ ] No PHP warnings or notices in debug mode
- [ ] Redux options panel appears in admin
- [ ] All default options are set correctly

### 2. Design System

- [ ] Neomorphic design elements render correctly
- [ ] CSS variables are properly defined
- [ ] Light mode displays correctly
- [ ] Dark mode displays correctly
- [ ] Auto mode follows system preference
- [ ] Manual toggle works as expected

### 3. Header Builder

- [ ] Header builder UI loads in admin
- [ ] Can add/remove header elements
- [ ] Can drag and drop elements
- [ ] Can configure element settings
- [ ] Can save header layout
- [ ] Header displays correctly on frontend
- [ ] Sticky header works
- [ ] Transparent header works on front page

### 4. Footer Builder

- [ ] Footer builder UI loads in admin
- [ ] Can add/remove footer elements
- [ ] Can drag and drop elements
- [ ] Can configure element settings
- [ ] Can save footer layout
- [ ] Footer displays correctly on frontend

### 5. Dark Mode

- [ ] Dark mode toggle appears (if enabled)
- [ ] Toggle switches between light/dark
- [ ] Preference is saved in localStorage
- [ ] Auto mode respects system preference
- [ ] No flash of wrong theme on load
- [ ] All components have dark mode styles

### 6. AJAX Functionality

- [ ] AJAX pagination works
- [ ] AJAX search returns results
- [ ] AJAX comment submission works
- [ ] AJAX load more posts works
- [ ] AJAX form submission works
- [ ] Loading states display correctly
- [ ] Error states display correctly
- [ ] Success messages display correctly

### 7. Frontend Editing

- [ ] Editable fields are marked with data attributes
- [ ] Double-click triggers editor (for permitted users)
- [ ] Mini TinyMCE initializes correctly
- [ ] Content saves via AJAX
- [ ] Success message displays after save
- [ ] Error message displays on failure
- [ ] Non-permitted users cannot edit
- [ ] Disabled pages cannot be edited

### 8. Page Templates

- [ ] Full width template works
- [ ] Landing page template works
- [ ] Left sidebar template works
- [ ] Right sidebar template works
- [ ] Blank template works

### 9. Per-Page Overrides

- [ ] Can override header per page
- [ ] Can override footer per page
- [ ] Can override sidebar per page
- [ ] Can override layout per page
- [ ] Can override dark mode per page
- [ ] Can disable AJAX per page
- [ ] Can disable frontend edit per page

### 10. Custom Sidebars

- [ ] Can create custom sidebars
- [ ] Can assign sidebars to pages/posts
- [ ] Sidebars display correct widgets

### 11. WooCommerce Integration

- [ ] WooCommerce support enables/disables via option
- [ ] Product templates work correctly
- [ ] Cart AJAX update works
- [ ] Quick view modal works
- [ ] Checkout process works
- [ ] Dark mode applies to WooCommerce pages

### 12. Accessibility

- [ ] Skip link is visible on focus
- [ ] All interactive elements are keyboard accessible
- [ ] Focus states are visible
- [ ] ARIA labels are present where needed
- [ ] Color contrast meets WCAG AA
- [ ] Reduced motion preference is respected
- [ ] Screen reader testing passes

### 13. Performance

- [ ] Page load time is acceptable
- [ ] Images lazy load correctly
- [ ] Responsive images serve correct sizes
- [ ] CSS/JS minification works (if enabled)
- [ ] No unnecessary database queries
- [ ] Transients are used appropriately

### 14. Security

- [ ] All output is escaped
- [ ] All input is sanitized
- [ ] Nonces verify correctly
- [ ] User capabilities are checked
- [ ] No direct database queries without preparation
- [ ] REST API endpoints have permission callbacks

### 15. RTL Support

- [ ] RTL stylesheet loads for RTL languages
- [ ] Layout mirrors correctly in RTL
- [ ] Icons and arrows flip appropriately
- [ ] Text alignment is correct

### 16. Browser Compatibility

Test in:
- [ ] Chrome (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Edge (latest)
- [ ] Mobile browsers (iOS Safari, Chrome Mobile)

### 17. Responsive Design

- [ ] Mobile view (< 768px) works correctly
- [ ] Tablet view (768px - 1024px) works correctly
- [ ] Desktop view (> 1024px) works correctly
- [ ] Navigation collapses to mobile menu
- [ ] Touch interactions work on mobile

## Debug Mode Testing

Enable WordPress debug mode:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

Check for:
- [ ] No PHP notices
- [ ] No PHP warnings
- [ ] No deprecated function usage
- [ ] No JavaScript console errors

## Code Quality Checks

### PHP_CodeSniffer
```bash
phpcs --standard=WordPress .
```

### ESLint
```bash
npm run lint
```

### Stylelint
```bash
npm run lint:css
```

## Performance Testing

### Tools
- Google PageSpeed Insights
- GTmetrix
- WebPageTest

### Targets
- First Contentful Paint: < 1.5s
- Time to Interactive: < 3.5s
- Total Blocking Time: < 300ms
- Cumulative Layout Shift: < 0.1

## Accessibility Testing

### Tools
- WAVE browser extension
- axe DevTools
- Lighthouse accessibility audit
- Screen reader (NVDA, VoiceOver, JAWS)

### Targets
- WCAG 2.1 AA compliance
- 100% Lighthouse accessibility score

## Documentation Verification

- [ ] All features documented
- [ ] Code comments for complex logic
- [ ] README.md is up to date
- [ ] Changelog updated with changes

## Pre-Release Checklist

Before releasing a new version:
- [ ] All tests pass
- [ ] No debug errors
- [ ] Documentation updated
- [ ] Version number incremented
- [ ] Changelog updated
- [ ] Assets minified for production
- [ ] Source maps removed from production
- [ ] Tested on fresh WordPress install
- [ ] Tested with default plugins
- [ ] Tested with common third-party plugins
