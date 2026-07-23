# SpeedX Theme - Header/Footer Builder Schema

## Overview
The SpeedX theme includes drag-and-drop header and footer builders similar to Avada/The7. Users can create custom layouts by arranging elements in rows and columns.

## Builder Data Structure

### Header/Footer Item Schema

```json
{
  "id": "unique-element-id",
  "type": "element-type",
  "settings": {},
  "position": 0
}
```

### Layout Schema

```json
{
  "version": "1.0",
  "rows": [
    {
      "id": "row-1",
      "columns": [
        {
          "width": "1/3",
          "elements": []
        },
        {
          "width": "1/3",
          "elements": []
        },
        {
          "width": "1/3",
          "elements": []
        }
      ],
      "settings": {
        "height": "auto",
        "verticalAlign": "middle",
        "backgroundColor": "",
        "textColor": ""
      }
    }
  ]
}
```

## Available Header Elements

| Element ID | Name | Description | Settings |
|------------|------|-------------|----------|
| `logo` | Logo | Site logo | size, link, retina_logo |
| `menu` | Navigation Menu | Primary menu | menu_id, dropdown_style |
| `search` | Search | Search form | type (minimal/ajax/modal) |
| `social` | Social Icons | Social media links | icon_size, spacing |
| `button` | CTA Button | Call-to-action button | text, url, style |
| `html` | Custom HTML | Custom HTML content | html_content |
| `widget` | Widget Area | Sidebar widget area | widget_area_id |
| `text` | Text | Rich text element | content, typography |
| `icon` | Icon | Single icon | icon, link, size |
| `spacer` | Spacer | Vertical space | height |
| `divider` | Divider | Horizontal line | width, style |
| `dark_mode_toggle` | Dark Mode Toggle | Light/dark switch | style, position |
| `cart` | WooCommerce Cart | Shopping cart icon | show_count, show_total |

## Available Footer Elements

| Element ID | Name | Description | Settings |
|------------|------|-------------|----------|
| `copyright` | Copyright | Copyright text | text, show_year |
| `menu` | Footer Menu | Footer navigation | menu_id |
| `social` | Social Icons | Social media links | icon_size, spacing |
| `widget` | Widget Area | Footer widget | widget_area_id |
| `logo` | Logo | Site logo | size, link |
| `text` | Text | Rich text | content |
| `html` | Custom HTML | Custom HTML | html_content |
| `back_to_top` | Back to Top | Scroll to top button | style, icon |
| `newsletter` | Newsletter | Email signup | form_id, placeholder |
| `contact_info` | Contact Info | Address/phone/email | fields_to_show |
| `spacer` | Spacer | Vertical space | height |
| `divider` | Divider | Horizontal line | width, style |

## Column Width Options

- `1/1` (100%)
- `1/2` (50%)
- `1/3` (33.33%)
- `2/3` (66.66%)
- `1/4` (25%)
- `3/4` (75%)
- `1/5` (20%)
- `1/6` (16.66%)

## Row Settings

| Setting | Type | Description | Default |
|---------|------|-------------|---------|
| `height` | string | Row height (auto/px/vh) | auto |
| `verticalAlign` | string | Flex alignment (top/middle/bottom) | middle |
| `backgroundColor` | color | Background color | transparent |
| `textColor` | color | Text color | inherit |
| `paddingTop` | number | Top padding (px) | 0 |
| `paddingBottom` | number | Bottom padding (px) | 0 |
| `borderTop` | string | Top border | none |
| `borderBottom` | string | Bottom border | none |

## Storage

Header and footer layouts are stored as post meta on custom post types:
- **Header**: Post type `neo_header`, meta key `_neomorph_builder_data`
- **Footer**: Post type `neo_footer`, meta key `_neomorph_builder_data`

### Global Assignment

Global header/footer assignments are stored in Redux options:
- `header_global`: ID of global header (or 'none')
- `footer_global`: ID of global footer (or 'none')

### Per-Page Override

Per-page overrides use post meta:
- `_neomorph_header`: 'default', 'none', or header ID
- `_neomorph_footer`: 'default', 'none', or footer ID

## Element Rendering

### PHP Template Example

```php
function neomorph_render_builder_element($element) {
    $type = $element['type'];
    $settings = isset($element['settings']) ? $element['settings'] : [];
    
    switch ($type) {
        case 'logo':
            neomorph_render_logo($settings);
            break;
        case 'menu':
            neomorph_render_menu($settings);
            break;
        case 'search':
            neomorph_render_search($settings);
            break;
        // ... more cases
    }
}

function neomorph_render_logo($settings) {
    $size = isset($settings['size']) ? $settings['size'] : 'medium';
    $link = isset($settings['link']) ? esc_url($settings['link']) : home_url('/');
    
    echo '<a href="' . $link . '" class="neo-header__logo">';
    the_custom_logo();
    echo '</a>';
}
```

### JavaScript Builder State

```javascript
window.Neomorph.Builder = {
    state: {
        currentLayout: 'header',
        rows: [],
        selectedElement: null,
        draggedElement: null
    },
    
    addRow(columnsConfig) {
        // Add new row with specified column configuration
    },
    
    addElement(rowId, columnId, elementType) {
        // Add element to specific column
    },
    
    moveElement(from, to) {
        // Move element between positions
    },
    
    updateElementSettings(elementId, settings) {
        // Update element configuration
    },
    
    save() {
        // Save layout via AJAX
    }
};
```

## AJAX Endpoints

| Endpoint | Method | Description |
|----------|--------|-------------|
| `neomorph/v1/builder/save` | POST | Save builder layout |
| `neomorph/v1/builder/get/{id}` | GET | Get builder layout |
| `neomorph/v1/builder/preview` | POST | Get preview HTML |

## Accessibility Requirements

- All interactive elements must be keyboard accessible
- Drag-and-drop must have keyboard alternatives
- ARIA labels for all builder controls
- Focus management during editing
- Screen reader announcements for changes
