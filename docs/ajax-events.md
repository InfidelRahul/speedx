# SpeedX Theme - AJAX Events Reference

## Overview
SpeedX implements AJAX partial reloads for various components to improve user experience without full page refreshes.

## Configuration
- **AJAX URL**: `admin-ajax.php`
- **Nonce Action**: `neomorph_ajax_nonce`
- **Nonce Name**: `neomorph_nonce`

## Frontend AJAX Events

### 1. Pagination

**Event**: `neomorph_ajax_pagination`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_pagination',
    nonce: neomorphData.nonce,
    paged: 2,
    query_vars: {...}
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<div class='neo-posts'>...</div>",
        "max_pages": 10,
        "current_page": 2
    }
}
```

### 2. Search

**Event**: `neomorph_ajax_search`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_search',
    nonce: neomorphData.nonce,
    s: 'search term',
    post_type: 'post'
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<article>...</article>",
        "count": 5,
        "has_more": false
    }
}
```

### 3. Comments Submit

**Event**: `neomorph_ajax_comment_submit`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_comment_submit',
    nonce: neomorphData.nonce,
    comment_post_ID: 123,
    author: 'Name',
    email: 'email@example.com',
    url: 'https://example.com',
    comment: 'Comment text'
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<li class='comment'>...</li>",
        "message": "Comment submitted successfully",
        "status": "pending" // or "approved"
    }
}
```

### 4. Comments Load More

**Event**: `neomorph_ajax_comments_load`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_comments_load',
    nonce: neomorphData.nonce,
    post_id: 123,
    page: 2
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<ol class='comments'>...</ol>",
        "has_more": true
    }
}
```

### 5. Form Submission

**Event**: `neomorph_ajax_form_submit`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_form_submit',
    nonce: neomorphData.nonce,
    form_id: 'contact-form',
    fields: {...}
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "message": "Form submitted successfully",
        "redirect": "https://example.com/thank-you" // optional
    }
}
```

### 6. Add to Cart (WooCommerce)

**Event**: `neomorph_ajax_add_to_cart`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_add_to_cart',
    nonce: neomorphData.nonce,
    product_id: 456,
    quantity: 1,
    variation_id: 0
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "fragment": "<div class='widget_shopping_cart'>...</div>",
        "cart_count": 3,
        "cart_total": "$45.00",
        "message": "Product added to cart"
    }
}
```

### 7. Quick View (WooCommerce)

**Event**: `neomorph_ajax_quick_view`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_quick_view',
    nonce: neomorphData.nonce,
    product_id: 456
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<div class='neo-quick-view'>...</div>"
    }
}
```

### 8. Load More Posts

**Event**: `neomorph_ajax_load_more`

**Request Data**:
```javascript
{
    action: 'neomorph_ajax_load_more',
    nonce: neomorphData.nonce,
    page: 2,
    category: 'news',
    last_post_id: 123
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<article>...</article><article>...</article>",
        "has_more": true,
        "next_page": 3
    }
}
```

## Backend Handler Pattern

```php
function neomorph_handle_ajax_action() {
    // Verify nonce
    check_ajax_referer('neomorph_ajax_nonce', 'neomorph_nonce');
    
    // Sanitize input
    $paged = isset($_POST['paged']) ? absint($_POST['paged']) : 1;
    
    // Process request
    $args = [
        'paged' => $paged,
        'post_type' => 'post',
        'posts_per_page' => 10
    ];
    
    $query = new WP_Query($args);
    
    // Generate HTML
    ob_start();
    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            get_template_part('template-parts/content', get_post_type());
        }
    }
    $html = ob_get_clean();
    
    wp_reset_postdata();
    
    // Return response
    wp_send_json_success([
        'html' => $html,
        'max_pages' => $query->max_num_pages,
        'current_page' => $paged
    ]);
}
add_action('wp_ajax_neomorph_ajax_pagination', 'neomorph_handle_ajax_action');
add_action('wp_ajax_nopriv_neomorph_ajax_pagination', 'neomorph_handle_ajax_action');
```

## JavaScript Helper

```javascript
window.Neomorph.AJAX = {
    url: neomorphData.ajaxUrl,
    nonce: neomorphData.nonce,
    
    request(action, data) {
        return jQuery.ajax({
            url: this.url,
            type: 'POST',
            data: {
                action: action,
                neomorph_nonce: this.nonce,
                ...data
            },
            dataType: 'json'
        });
    },
    
    loadMorePosts(page, container) {
        this.request('neomorph_ajax_load_more', { page })
            .done(response => {
                if (response.success) {
                    container.append(response.data.html);
                }
            });
    },
    
    submitForm(formElement) {
        const formData = new FormData(formElement);
        return this.request('neomorph_ajax_form_submit', formData);
    }
};
```

## Error Handling

All AJAX handlers should:
1. Verify nonce
2. Check user capabilities when needed
3. Sanitize all input
4. Validate data types
5. Return appropriate error messages

Error Response Format:
```json
{
    "success": false,
    "data": {
        "error": "Error message",
        "code": "error_code"
    }
}
```

## Security Considerations

- All AJAX actions require nonce verification
- Privileged actions check user capabilities
- Input is sanitized and validated
- Output is escaped before returning
- Rate limiting may be applied to prevent abuse
