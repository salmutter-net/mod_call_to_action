# mod_call_to_action

A Joomla module for a centered call-to-action block with an optional eyebrow, a title, an optional subtitle line, and a CTA button.

## Features

- **Eyebrow**: Small label above the title (optional)
- **Title**: Main heading (required)
- **Subtitle**: Single line below the title (optional)
- **CTA Button**: Optional, with linktype switch (URL, Article, Menu)
- **CSS-Architektur**: Base + Local – works across all templates
- **JS-Architektur**: Template-local JS auto-loaded as `type="module"` when present
- **Standalone**: No dependencies, works with any template

## Requirements

- Joomla 4.x oder 5.x
- PHP 8.0+

## Installation

1. ZIP erstellen:
   ```bash
   cd modules/mod_call_to_action
   zip -r mod_call_to_action.zip . -x "*.scss" -x "README.md"
   ```

2. In Joomla installieren:
   **System → Install → Extensions → Upload Package File**

3. Modul anlegen:
   **Content → Site Modules → New → mod_call_to_action**

## Configuration

| Field | Description |
|-------|-------------|
| **eyebrow** | Small label above the title (optional) |
| **title** | Main heading (required) |
| **subtitle** | Single line below the title (optional) |
| **cta_linktype** | None / URL / Article / Menu |
| **cta_text** | Button label |
| **cta_target** | `_self` or `_blank` (URL only) |

## Template Integration

The module uses a **Base + Local** asset architecture. Base CSS is always loaded from the module. The template can provide additional CSS and JS which are auto-detected and loaded.

### Local CSS

```
media/templates/site/{template}/css/mod_call_to_action/local.css
```

### Local JS

```
media/templates/site/{template}/js/mod_call_to_action/local.js
```

Loaded as `type="module"`.

### With Laravel Mix / webpack

```js
.sass('html/mod_call_to_action/local.scss', mediaPath + '/css/mod_call_to_action/local.css')
.js('js/mod_call_to_action/local.js',       mediaPath + '/js/mod_call_to_action')
```

## File Structure

```
mod_call_to_action/
├── mod_call_to_action.xml       # Manifest
├── mod_call_to_action.php       # Entry point
├── tmpl/
│   └── default.php              # Layout
└── media/css/
    └── default.css              # Base CSS (always loaded)

templates/yourtemplate/
├── html/mod_call_to_action/     # Layout override (optional)
│   └── default.php
├── css/mod_call_to_action/
│   └── local.css                # Local CSS (optional, auto-detected)
└── js/mod_call_to_action/
    └── local.js                 # Local JS (optional, auto-detected, type=module)
```

## Changelog

### 1.0.0
- Initial release
- Eyebrow, title, subtitle, CTA
- Base + Local CSS/JS architecture
