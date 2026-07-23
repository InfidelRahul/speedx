# SpeedX Theme - Page Meta Fields Reference

## Meta Box Configuration
- **Meta Prefix**: `_neomorph_`
- **Text Domain**: neomorph

## Global Meta Fields (All Post Types)

| Meta Key | Type | Description | Values | Default |
|----------|------|-------------|--------|---------|
| `_neomorph_layout` | select | Page layout | full-width, left-sidebar, right-sidebar, blank | default |
| `_neomorph_header` | select | Header override | default, custom-{id}, none | default |
| `_neomorph_footer` | select | Footer override | default, custom-{id}, none | default |
| `_neomorph_sidebar` | select | Sidebar override | default, none, {sidebar-id} | default |
| `_neomorph_dark_mode` | select | Dark mode override | default, light, dark, auto | default |
| `_neomorph_disable_ajax` | checkbox | Disable AJAX for this page | true/false | false |
| `_neomorph_disable_frontend_edit` | checkbox | Disable frontend editing | true/false | false |
| `_neomorph_custom_css` | textarea | Page-specific CSS | - | - |
| `_neomorph_custom_js` | textarea | Page-specific JavaScript | - | - |

## Post-Specific Meta Fields

| Meta Key | Type | Description | Values | Default |
|----------|------|-------------|--------|---------|
| `_neomorph_featured_image_position` | select | Featured image position | top, bottom, hidden, background | top |
| `_neomorph_author_box` | checkbox | Show author box | true/false | true |
| `_neomorph_related_posts` | checkbox | Show related posts | true/false | true |
| `_neomorph_social_share` | checkbox | Show social sharing | true/false | true |
| `_neomorph_reading_time` | checkbox | Show reading time | true/false | true |

## Page-Specific Meta Fields

| Meta Key | Type | Description | Values | Default |
|----------|------|-------------|--------|---------|
| `_neomorph_landing_page` | checkbox | Landing page mode (no header/footer) | true/false | false |
| `_neomorph_hero_section` | checkbox | Show hero section | true/false | true |
| `_neomorph_hero_title` | text | Hero title | - | - |
| `_neomorph_hero_subtitle` | textarea | Hero subtitle | - | - |
| `_neomorph_hero_image` | image | Hero background image | URL | - |
| `_neomorph_cta_button_text` | text | CTA button text | - | - |
| `_neomorph_cta_button_url` | text | CTA button URL | URL | - |

## WooCommerce-Specific Meta Fields

| Meta Key | Type | Description | Values | Default |
|----------|------|-------------|--------|---------|
| `_neomorph_product_layout` | select | Product page layout | default, full-width, gallery-left | default |
| `_neomorph_hide_price` | checkbox | Hide product price | true/false | false |
| `_neomorph_hide_add_to_cart` | checkbox | Hide add to cart | true/false | false |
| `_neomorph_hide_reviews` | checkbox | Hide reviews tab | true/false | false |

## Usage Examples

### Get Meta Value
```php
// Get layout for current post
$layout = get_post_meta(get_the_ID(), '_neomorph_layout', true);
if (empty($layout)) {
    $layout = 'default'; // Fallback
}

// Check if AJAX is disabled
$disable_ajax = get_post_meta(get_the_ID(), '_neomorph_disable_ajax', true);
if (!$disable_ajax) {
    // Enable AJAX functionality
}
```

### In Template Files
```php
// Apply layout class
$layout = get_post_meta(get_the_ID(), '_neomorph_layout', true);
$body_class = '';
switch ($layout) {
    case 'full-width':
        $body_class = 'neo-layout-full-width';
        break;
    case 'left-sidebar':
        $body_class = 'neo-layout-left-sidebar';
        break;
    case 'right-sidebar':
        $body_class = 'neo-layout-right-sidebar';
        break;
    case 'blank':
        $body_class = 'neo-layout-blank';
        break;
    default:
        $body_class = 'neo-layout-default';
}
```

### Conditional Header
```php
$header_override = get_post_meta(get_the_ID(), '_neomorph_header', true);
if ($header_override === 'none') {
    // Don't load header
} elseif ($header_override && strpos($header_override, 'custom-') === 0) {
    // Load custom header
    $header_id = str_replace('custom-', '', $header_override);
    get_template_part('template-parts/header/custom', $header_id);
} else {
    // Load default header
    get_header();
}
```

## Meta Registration Example

```php
function neomorph_register_meta() {
    // Layout meta
    register_post_meta('', '_neomorph_layout', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    
    // Dark mode meta
    register_post_meta('', '_neomorph_dark_mode', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
    
    // Disable AJAX meta
    register_post_meta('', '_neomorph_disable_ajax', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'boolean',
    ]);
}
add_action('init', 'neomorph_register_meta');
```

## Priority Order

When determining settings, the priority order is:
1. Page/Post Meta (highest priority)
2. Redux Options
3. Theme Defaults (lowest priority)

This allows per-page overrides of global settings.
