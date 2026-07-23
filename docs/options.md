# SpeedX Theme - Redux Options Reference

## Configuration
- **opt_name**: `neomorph_options`
- **Menu Title**: SpeedX Options
- **Page Slug**: neomorph-options
- **Text Domain**: neomorph

## Option Sections

### 1. General Settings
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| site_layout | select | Site layout (boxed/full-width) | full-width |
| enable_woocommerce | switch | Enable WooCommerce support | true |
| dark_mode_default | select | Default dark mode (light/dark/auto) | auto |

### 2. Header Builder
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| header_builder_enabled | switch | Enable header builder | true |
| header_layout | multi_select | Header elements order | logo,menu,search |
| header_height | spinner | Header height in pixels | 80 |
| header_sticky | switch | Sticky header | true |
| header_transparent | switch | Transparent header on front page | false |

### 3. Footer Builder
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| footer_builder_enabled | switch | Enable footer builder | true |
| footer_layout | multi_select | Footer elements order | copyright,social,menu |
| footer_columns | select | Footer widget columns | 4 |
| footer_copyright | textarea | Copyright text | © 2024 SpeedX |

### 4. Dark Mode Settings
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| dark_mode_toggle | switch | Show dark mode toggle | true |
| dark_mode_position | select | Toggle position (header/floating) | floating |
| dark_mode_auto_time | checkbox | Auto based on time | true |

### 5. Typography
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| font_family_body | typography | Body font family | System default |
| font_family_headings | typography | Headings font family | System default |
| font_size_base | spinner | Base font size | 16 |

### 6. Colors
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| color_primary | color | Primary brand color | #0073aa |
| color_secondary | color | Secondary color | #23282d |
| color_dark_bg | color | Dark mode background | #1a1a1a |
| color_light_bg | color | Light mode background | #ffffff |

### 7. Blog/Archive
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| posts_per_page | spinner | Posts per page | 10 |
| post_thumbnail | switch | Show post thumbnails | true |
| post_meta_author | switch | Show author meta | true |
| post_meta_date | switch | Show date meta | true |
| post_meta_comments | switch | Show comments count | true |

### 8. Single Post
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| single_featured_image | switch | Show featured image | true |
| single_author_box | switch | Show author box | true |
| single_related_posts | switch | Show related posts | true |
| single_social_share | switch | Show social sharing | true |

### 9. AJAX Settings
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| ajax_pagination | switch | Enable AJAX pagination | true |
| ajax_search | switch | Enable AJAX search | true |
| ajax_comments | switch | Enable AJAX comments | true |
| ajax_forms | switch | Enable AJAX form submission | true |

### 10. Frontend Editing
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| frontend_edit_enabled | switch | Enable frontend editing | true |
| frontend_edit_roles | multi_select | Roles allowed to edit | administrator,editor |
| tinymce_mini_toolbar | textarea | Mini toolbar buttons | bold,italic,link |

### 11. Sidebar Settings
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| default_sidebar | select | Default sidebar | right-sidebar |
| custom_sidebars | repeater | Custom sidebars list | - |

### 12. Performance
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| lazy_load_images | switch | Enable lazy loading | true |
| minify_css | switch | Minify CSS | true |
| minify_js | switch | Minify JS | true |
| preload_fonts | switch | Preload fonts | false |

### 13. Accessibility
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| skip_link_enabled | switch | Show skip link | true |
| focus_outline_visible | switch | Visible focus outline | true |
| reduced_motion_support | switch | Reduced motion | true |

### 14. Social Media
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| social_facebook | text | Facebook URL | - |
| social_twitter | text | Twitter URL | - |
| social_instagram | text | Instagram URL | - |
| social_linkedin | text | LinkedIn URL | - |
| social_youtube | text | YouTube URL | - |

### 15. Custom Code
| Field ID | Type | Description | Default |
|----------|------|-------------|---------|
| custom_css | textarea | Custom CSS | - |
| custom_js | textarea | Custom JavaScript | - |
| custom_header_scripts | textarea | Header scripts | - |
| custom_footer_scripts | textarea | Footer scripts | - |

## Usage Examples

```php
// Get an option value
$layout = neomorph_get_option('site_layout', 'full-width');

// Check if WooCommerce is enabled
if (neomorph_get_option('enable_woocommerce', true)) {
    // Load WooCommerce support
}

// Get dark mode default
$dark_mode = neomorph_get_option('dark_mode_default', 'auto');
```

## Helper Function

```php
/**
 * Get Redux option with fallback
 * @param string $key Option key
 * @param mixed $default Default value
 * @return mixed Option value
 */
function neomorph_get_option($key, $default = '') {
    global $neomorph_options;
    return isset($neomorph_options[$key]) ? $neomorph_options[$key] : $default;
}
```
