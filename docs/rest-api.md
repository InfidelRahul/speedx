# SpeedX Theme - REST API Documentation

## Overview
SpeedX provides a custom REST API for theme functionality, extending WordPress REST API.

## Configuration
- **Namespace**: `neomorph/v1`
- **Authentication**: Cookie authentication for logged-in users, nonce for AJAX-style requests

## Endpoints

### 1. Builder Endpoints

#### Save Builder Layout
```
POST /wp-json/neomorph/v1/builder/save
```

**Request Body**:
```json
{
    "type": "header|footer",
    "id": 123,
    "layout": {...}
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "message": "Layout saved successfully"
    }
}
```

#### Get Builder Layout
```
GET /wp-json/neomorph/v1/builder/{type}/{id}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "id": 123,
        "type": "header",
        "layout": {...}
    }
}
```

#### Preview Builder
```
POST /wp-json/neomorph/v1/builder/preview
```

**Request Body**:
```json
{
    "type": "header|footer",
    "layout": {...}
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<header>...</header>"
    }
}
```

### 2. Dark Mode Endpoint

#### Toggle Dark Mode
```
POST /wp-json/neomorph/v1/dark-mode/toggle
```

**Request Body**:
```json
{
    "mode": "light|dark|auto"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "mode": "dark"
    }
}
```

#### Get User Preference
```
GET /wp-json/neomorph/v1/dark-mode/preference
```

**Response**:
```json
{
    "success": true,
    "data": {
        "mode": "auto",
        "system_prefers_dark": false
    }
}
```

### 3. Frontend Edit Endpoints

#### Update Field
```
POST /wp-json/neomorph/v1/edit/update
```

**Request Body**:
```json
{
    "post_id": 123,
    "field": "post_title|post_content|excerpt",
    "value": "New content",
    "_wpnonce": "nonce_value"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "message": "Field updated successfully",
        "field": "post_title",
        "value": "New content"
    }
}
```

#### Get Editable Fields
```
GET /wp-json/neomorph/v1/edit/fields/{post_id}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "post_id": 123,
        "editable_fields": [
            {
                "name": "post_title",
                "label": "Title",
                "type": "text"
            },
            {
                "name": "post_content",
                "label": "Content",
                "type": "wysiwyg"
            }
        ],
        "can_edit": true
    }
}
```

### 4. AJAX Proxy Endpoints

#### Load More Posts
```
GET /wp-json/neomorph/v1/posts/load
```

**Query Parameters**:
- `page` (int): Page number
- `category` (string): Category slug (optional)
- `last_id` (int): Last post ID (optional)

**Response**:
```json
{
    "success": true,
    "data": {
        "posts": [...],
        "has_more": true,
        "next_page": 3
    }
}
```

#### Search
```
GET /wp-json/neomorph/v1/search
```

**Query Parameters**:
- `s` (string): Search term
- `post_type` (string): Post type (optional, default: 'post')
- `per_page` (int): Results per page (optional, default: 10)

**Response**:
```json
{
    "success": true,
    "data": {
        "results": [...],
        "total": 25,
        "pages\": 3
    }
}
```

### 5. Sidebar Endpoints

#### Get Sidebars
```
GET /wp-json/neomorph/v1/sidebars
```

**Response**:
```json
{
    "success": true,
    "data": {
        "sidebars": [
            {
                "id": "sidebar-1",
                "name": "Main Sidebar",
                "description": "Default sidebar"
            }
        ]
    }
}
```

#### Assign Sidebar
```
POST /wp-json/neomorph/v1/sidebars/assign
```

**Request Body**:
```json
{
    "post_id": 123,
    "sidebar_id": "sidebar-1"
}
```

**Response**:
```json
{
    "success": true,
    "data": {
        "message": "Sidebar assigned successfully"
    }
}
```

### 6. WooCommerce Endpoints (if enabled)

#### Quick View
```
GET /wp-json/neomorph/v1/products/{id}/quick-view
```

**Response**:
```json
{
    "success": true,
    "data": {
        "html": "<div class='product-quick-view'>...</div>"
    }
}
```

#### Cart Fragment
```
GET /wp-json/neomorph/v1/cart/fragment
```

**Response**:
```json
{
    "success": true,
    "data": {
        "fragment": "<div class='cart-widget'>...</div>",
        "count": 3,
        "total": "$45.00"
    }
}
```

## Permission Callbacks

All endpoints implement permission callbacks:

```php
'permission_callback' => function() {
    // Public endpoints
    return true;
}
```

```php
'permission_callback' => function($request) {
    // Protected endpoints - check edit capability
    $post_id = $request->get_param('post_id');
    return current_user_can('edit_post', $post_id);
}
```

```php
'permission_callback' => function($request) {
    // Admin-only endpoints
    return current_user_can('manage_options');
}
```

## Argument Validation

All endpoints validate arguments:

```php
'args' => [
    'post_id' => [
        'required' => true,
        'validate_callback' => function($param) {
            return is_numeric($param) && $param > 0;
        },
        'sanitize_callback' => 'absint'
    ],
    'field' => [
        'required' => true,
        'validate_callback' => function($param) {
            return in_array($param, ['post_title', 'post_content', 'excerpt']);
        },
        'sanitize_callback' => 'sanitize_text_field'
    ]
]
```

## Registration Example

```php
function neomorph_register_rest_routes() {
    register_rest_route('neomorph/v1', '/builder/save', [
        'methods' => 'POST',
        'callback' => 'neomorph_rest_save_builder',
        'permission_callback' => function() {
            return current_user_can('manage_options');
        },
        'args' => [
            'type' => [
                'required' => true,
                'sanitize_callback' => 'sanitize_text_field'
            ],
            'id' => [
                'required' => true,
                'sanitize_callback' => 'absint'
            ],
            'layout' => [
                'required' => true,
                'sanitize_callback' => 'neomorph_sanitize_layout'
            ]
        ]
    ]);
}
add_action('rest_api_init', 'neomorph_register_rest_routes');
```

## Error Responses

### 400 Bad Request
```json
{
    "code": "rest_invalid_param",
    "message": "Invalid parameter(s): field",
    "data": {
        "status": 400
    }
}
```

### 401 Unauthorized
```json
{
    "code": "rest_forbidden",
    "message": "Sorry, you are not allowed to do that.",
    "data": {
        "status": 401
    }
}
```

### 404 Not Found
```json
{
    "code": "rest_not_found",
    "message": "Post not found.",
    "data": {
        "status": 404
    }
}
```

## Rate Limiting

Consider implementing rate limiting for public endpoints to prevent abuse.
