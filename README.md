# Abstrengin Gallery

A lightweight WordPress image gallery plugin with multiple layouts, hover effects, and a smooth lightbox — no bloat, no paywalls, no unnecessary dependencies.

## Why This Plugin?

Most gallery plugins are overloaded with features you'll never use, nag you with upsells, and slow down your site. Abstrengin Gallery was purposefully built for simplicity: pick a layout, add your images, and you're done.

## Features

- **Three layouts** — 16:9 thumbnails grid, masonry, and mosaic
- **Lightbox** — fullscreen image viewer with keyboard, touch, and arrow navigation
- **Hover effects** — subtle zoom, dim, and overlay with magnifying glass icon
- **Gutenberg block** — select and preview galleries directly in the block editor
- **Shortcode** — `[abstrengin_gallery id="123"]` with optional layout/columns/gap overrides
- **Drag-to-reorder** — sort images visually in the admin
- **Responsive** — adapts to tablet and mobile breakpoints automatically
- **Zero external dependencies** — vanilla JS, no jQuery, no third-party libraries

## Installation

1. Download or clone this repository
2. Upload the `abstrengin-gallery` folder to `/wp-content/plugins/`
3. Activate the plugin in **Plugins → Installed Plugins**

## Usage

### Creating a Gallery

1. Go to **Image Gallery → Add New** in your WordPress admin
2. Enter a title and click **Add Images** to select from your media library
3. Drag images to reorder them
4. Choose a layout, column count, and gap size under **Gallery Settings**
5. Publish the gallery

### Displaying a Gallery

**Shortcode:**

```
[abstrengin_gallery id="123"]
```

Override settings inline:

```
[abstrengin_gallery id="123" layout="masonry" columns="4" gap="8"]
```

**Gutenberg Block:**

Add the **Abstrengin Gallery** block, select your gallery from the dropdown, and see a live preview in the editor.

### Layout Options

| Layout | Description |
|--------|-------------|
| **16:9** | Uniform thumbnail grid with fixed aspect ratio |
| **Masonry** | Variable-height images in flowing columns |
| **Mosaic** | CSS Grid with varied tile sizes for visual interest |

### Lightbox

Click any image to open the lightbox. Navigate with:
- Arrow keys (left/right)
- On-screen previous/next buttons
- Swipe left/right on touch devices
- Press **Escape** to close

## Requirements

- WordPress 5.0+
- PHP 7.4+

## License

This plugin is licensed under the [GPL-2.0+](LICENSE).

## Author

Built by [Abstract Engineer](https://abstractengineer.com)
