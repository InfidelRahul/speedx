# SpeedX Theme - Feature Matrix

## Overview
SpeedX is a modern hybrid WordPress theme with neomorphic design, featuring drag-and-drop header/footer builders, dark mode, AJAX functionality, and frontend editing capabilities.

## Core Features

| Feature | Status | Description |
|---------|--------|-------------|
| Neomorphic Design System | ✅ | Complete design system with CSS variables for light/dark modes |
| Redux Framework Integration | ✅ | External plugin integration with enable/disable options |
| jQuery 4 Frontend | ✅ | Local jQuery 4 for frontend only |
| Bootstrap Icons | ✅ | Local Bootstrap Icons, no Bootstrap CSS/JS |
| WooCommerce Support | ✅ | Optional WooCommerce support via Redux option |
| Dark Mode | ✅ | Light/Dark/Auto/Manual toggle options |
| Header Builder | ✅ | Drag-and-drop header builder (Avada/The7 style) |
| Footer Builder | ✅ | Drag-and-drop footer builder |
| Global Headers/Footers | ✅ | Site-wide header/footer assignments |
| Per-Page Overrides | ✅ | Header, footer, sidebar, layout, dark mode overrides |
| Custom Sidebars | ✅ | Per-page/post sidebar assignment |
| AJAX Partial Reload | ✅ | Posts, pages, comments, pagination, search, forms |
| Frontend Editing | ✅ | Inline editing with mini TinyMCE |
| Backend Editing | ✅ | Full TinyMCE integration |
| Page Templates | ✅ | Full width, landing, left sidebar, right sidebar, blank |

## Technical Standards

| Standard | Implementation |
|----------|----------------|
| PHP Version | 8.1+ |
| WordPress Standards | Latest |
| Text Domain | neomorph |
| Prefix (PHP) | neomorph_ |
| Prefix (CSS) | .neo- |
| Prefix (JS) | window.Neomorph |
| Redux opt_name | neomorph_options |
| REST Namespace | neomorph/v1 |
| Accessibility | WCAG 2.1 AA compliant |
| RTL Support | ✅ |
| Mobile-First | ✅ |
| Reduced Motion | ✅ |

## Security & Performance

| Feature | Implementation |
|---------|----------------|
| Output Escaping | ✅ All output escaped |
| Input Sanitization | ✅ All input sanitized |
| Nonce Verification | ✅ All AJAX/REST actions |
| Permission Callbacks | ✅ All REST routes |
| Local Assets | ✅ No CDN in production |
| Lazy Loading | ✅ Images |
| Responsive Images | ✅ srcset support |
| Cache Busting | ✅ Theme version + filemtime |

## Accessibility Features

| Feature | Status |
|---------|--------|
| Skip Link | ✅ |
| ARIA Labels | ✅ Where necessary |
| Keyboard Navigation | ✅ Drawers, modals, menus, toggles |
| Focus States | ✅ Visible focus indicators |
| Reduced Motion | ✅ prefers-reduced-motion support |
| RTL Support | ✅ |

## State Management

| State Type | Implementation |
|------------|----------------|
| Empty States | ✅ Visible empty states |
| Loading States | ✅ Loading indicators |
| Error States | ✅ Error messages |
| Success States | ✅ Success feedback |
| Disabled States | ✅ Disabled styling |
