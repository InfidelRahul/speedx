# SpeedX Theme - Frontend Edit Fields Reference

## Overview
SpeedX allows inline frontend editing for permitted users using a mini TinyMCE editor. This document lists all editable fields and their configurations.

## Configuration
- **Mini Toolbar**: bold, italic, link, unlink, bullist, numlist
- **Full Toolbar** (backend): All standard TinyMCE buttons
- **Text Domain**: neomorph

## Editable Post Fields

### Post Title
| Property | Value |
|----------|-------|
| Field ID | `post_title` |
| Element | `h1`, `.entry-title` |
| Editor Type | Inline text |
| Permissions | `edit_post` |
| Sanitization | `sanitize_text_field` |

### Post Content
| Property | Value |
|----------|-------|
| Field ID | `post_content` |
| Element | `.entry-content` |
| Editor Type | Mini TinyMCE |
| Permissions | `edit_post` |
| Sanitization | `wp_kses_post` |

### Post Excerpt
| Property | Value |
|----------|-------|
| Field ID | `post_excerpt` |
| Element | `.entry-excerpt` |
| Editor Type | Textarea or mini TinyMCE |
| Permissions | `edit_post` |
| Sanitization | `sanitize_textarea_field` |

### Post Meta
| Property | Value |
|----------|-------|
| Field ID | `_neomorph_*` |
| Element | Varies |
| Editor Type | Depends on field type |
| Permissions | `edit_post_meta` |
| Sanitization | Field-specific |

## Editable Page Fields

In addition to post fields, pages have:

### Hero Title
| Property | Value |
|----------|-------|
| Field ID | `_neomorph_hero_title` |
| Element | `.hero-title` |
| Editor Type | Inline text |
| Permissions | `edit_post_meta` |
| Sanitization | `sanitize_text_field` |

### Hero Subtitle
| Property | Value |
|----------|-------|
| Field ID | `_neomorph_hero_subtitle` |
| Element | `.hero-subtitle` |
| Editor Type | Textarea |
| Permissions | `edit_post_meta` |
| Sanitization | `sanitize_textarea_field` |

### CTA Button Text
| Property | Value |
|----------|-------|
| Field ID | `_neomorph_cta_button_text` |
| Element | `.cta-button` |
| Editor Type | Inline text |
| Permissions | `edit_post_meta` |
| Sanitization | `sanitize_text_field` |

## WooCommerce Editable Fields

### Product Price
| Property | Value |
|----------|-------|
| Field ID | `_regular_price` |
| Element | `.price` |
| Editor Type | Number input |
| Permissions | `edit_product` |
| Sanitization | `wc_format_decimal` |

### Product Short Description
| Property | Value |
|----------|-------|
| Field ID | `post_excerpt` |
| Element | `.product-short-description` |
| Editor Type | Mini TinyMCE |
| Permissions | `edit_product` |
| Sanitization | `wp_kses_post` |

### Product Description
| Property | Value |
|----------|-------|
| Field ID | `post_content` |
| Element | `.product-description` |
| Editor Type | Mini TinyMCE |
| Permissions | `edit_product` |
| Sanitization | `wp_kses_post` |

## JavaScript Implementation

### Edit Trigger

```javascript
window.Neomorph.FrontendEdit = {
    init() {
        this.bindEvents();
    },
    
    bindEvents() {
        // Double-click to edit
        document.addEventListener('dblclick', (e) => {
            const editable = e.target.closest('[data-neo-editable]');
            if (editable && this.canEdit(editable)) {
                this.startEditing(editable);
            }
        });
        
        // Save on blur or Enter key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                this.saveCurrentEdit();
            }
            if (e.key === 'Escape') {
                this.cancelEdit();
            }
        });
    },
    
    canEdit(element) {
        const postId = element.dataset.postId;
        return window.Neomorph.userCanEdit && postId;
    },
    
    startEditing(element) {
        const field = element.dataset.field;
        const postId = element.dataset.postId;
        const currentValue = element.innerHTML;
        
        // Create editor
        this.createEditor(element, field, currentValue);
    },
    
    createEditor(element, field, content) {
        // Initialize mini TinyMCE
        tinymce.init({
            selector: `[data-field="${field}"]`,
            inline: true,
            toolbar: 'bold italic link unlink bullist numlist',
            menubar: false,
            plugins: 'link lists',
            setup: (editor) => {
                editor.on('blur', () => this.saveEdit(editor));
            }
        });
    },
    
    saveEdit(editor) {
        const content = editor.getContent();
        const field = editor.targetElm.dataset.field;
        const postId = editor.targetElm.dataset.postId;
        
        fetch(window.Neomorph.ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': window.Neomorph.nonce
            },
            body: JSON.stringify({
                action: 'neomorph_ajax_edit_update',
                post_id: postId,
                field: field,
                value: content
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                this.showSuccessMessage();
                editor.destroy();
            } else {
                this.showErrorMessage(data.data.error);
            }
        });
    }
};
```

## HTML Data Attributes

Editable elements use these data attributes:

```html
<!-- Post title -->
<h1 data-neo-editable data-field="post_title" data-post-id="123">Title</h1>

<!-- Post content -->
<div class="entry-content" data-neo-editable data-field="post_content" data-post-id="123">
    Content here...
</div>

<!-- Post excerpt -->
<div class="entry-excerpt" data-neo-editable data-field="post_excerpt" data-post-id="123">
    Excerpt text...
</div>

<!-- Custom meta field -->
<div class="hero-title" data-neo-editable data-field="_neomorph_hero_title" data-post-id="123">
    Hero Title
</div>
```

## Permission Check

```php
function neomorph_can_frontend_edit($post_id = null) {
    if (!$post_id) {
        $post_id = get_the_ID();
    }
    
    // Check if frontend editing is enabled
    if (!neomorph_get_option('frontend_edit_enabled', true)) {
        return false;
    }
    
    // Check user role
    $allowed_roles = neomorph_get_option('frontend_edit_roles', ['administrator', 'editor']);
    $current_user = wp_get_current_user();
    $user_role = reset($current_user->roles);
    
    if (!in_array($user_role, $allowed_roles)) {
        return false;
    }
    
    // Check capability
    if (!current_user_can('edit_post', $post_id)) {
        return false;
    }
    
    // Check per-page disable
    $disabled = get_post_meta($post_id, '_neomorph_disable_frontend_edit', true);
    if ($disabled) {
        return false;
    }
    
    return true;
}
```

## Visual Indicators

When in edit mode, editable elements show:
- Dashed border outline
- Edit icon on hover
- Tooltip "Double-click to edit"
- Highlighted background on focus

```css
[data-neo-editable] {
    position: relative;
    cursor: text;
}

[data-neo-editable]:hover::after {
    content: "✏️";
    position: absolute;
    top: 0;
    right: 0;
    font-size: 12px;
    opacity: 0.7;
}

[data-neo-editable].neo-editing {
    outline: 2px dashed #0073aa;
    outline-offset: 2px;
}
```

## Security Considerations

1. Always verify nonce before saving
2. Check user capabilities for each field
3. Sanitize all input based on field type
4. Use `wp_kses_post()` for rich text content
5. Validate field names against whitelist
6. Log all edits for audit trail
