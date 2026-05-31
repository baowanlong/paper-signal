# Paper Signal

<div align="center">

![WordPress](https://img.shields.io/badge/WordPress-6.x-blue?logo=wordpress)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php)
![License](https://img.shields.io/badge/License-GPL--2.0-green)

**A modern, dark-themed WordPress blog theme with glassmorphism effects, animated starfield background, and responsive design.**

</div>

---

## Features

- **Animated Starfield Background** — Canvas-based twinkling stars that respond to mouse movement
- **Glassmorphism UI** — Frosted glass cards with backdrop blur and subtle gradients
- **Dark / Light Mode** — One-click theme toggle with system preference detection
- **Responsive Grid Layout** — Auto-adapting card grid for posts, sidebar, and featured content
- **Profile Hero Section** — Two-column intro card with avatar, tags, and bio
- **Sticky Navigation** — Fixed header with search, menu, and theme toggle
- **Friend Links Panel** — Configurable friend/blogroll section with icons
- **Quick Links** — Customizable shortcut grid (navigation, image hosting, etc.)
- **Twitter/X Timeline** — Cached tweet display in sidebar (configurable)
- **Auto Load More** — Infinite scroll for post archives (up to 3 pages, then pagination)
- **Code Window Styling** — Syntax-highlighted code blocks with window chrome
- **Custom Fonts** — Localized Chinese font (Douyin Sans) + Inter Variable + Font Awesome
- **SEO Friendly** — Semantic HTML5, Open Graph support, clean permalink structure
- **Performance Optimized** — Local font hosting, lazy loading, minimal external requests

## Installation

1. Download or clone this repository:
   ```bash
   git clone https://github.com/YOUR_USERNAME/paper-signal.git
   ```

2. Copy the `paper-signal` folder to your WordPress themes directory:
   ```
   wp-content/themes/paper-signal/
   ```

3. Activate the theme in **WordPress Admin → Appearance → Themes**

4. Configure the theme via **Appearance → Customize**

## Configuration

### Logo & Branding

Replace these files in `assets/`:
- `gui-ge-title-logo-header.png` — Header logo
- `gui-ge-title-logo.png` — Footer / favicon logo

Or define a custom logo in `functions.php`:
```php
define( 'PAPER_SIGNAL_HOME_TITLE_IMAGE', 'https://your-domain.com/your-logo.png' );
```

### Social Links

Edit `functions.php` and update the social links array:
```php
'social-link' => 'mailto://your-email@example.com',
```

### Friend Links

Edit `inc/sidebar.php` and update the `$paper_signal_friend_slots` array:
```php
$paper_signal_friend_slots = array(
    array(
        'mark' => '01',
        'name' => 'Blog Name',
        'desc' => 'Description',
        'url'  => 'https://example.com',
        'icon' => get_template_directory_uri() . '/assets/external/icon.png',
    ),
    // Add more...
);
```

### Quick Links

Edit `inc/sidebar.php` and update the `$paper_signal_quick_links` array.

### Navigation Menu

Register a menu in **Appearance → Menus** and assign it to the "Header" location.

### Widgets

The sidebar supports these widget areas:
- **公告板** (Announcements) — Notice card
- **随便看看** (Random Posts) — Random post suggestions
- **最新评论** (Recent Comments) — Latest comments display

## File Structure

```
paper-signal/
├── style.css              # Main stylesheet (CSS variables, responsive)
├── functions.php          # Theme setup, enqueues, custom functions
├── header.php             # Site header, navigation, starfield canvas
├── footer.php             # Site footer, social links, copyright
├── index.php              # Homepage template
├── single.php             # Single post template
├── archive.php            # Archive/category template
├── page.php               # Static page template
├── 404.php                # 404 error page
├── search.php             # Search results template
├── searchform.php         # Search form
├── comments.php           # Comments template
├── inc/
│   ├── intro.php          # Hero/profile section
│   ├── sidebar.php        # Sidebar widgets, friend links, quick links
│   └── featured.php       # Featured posts section
├── template-parts/
│   ├── content-card.php   # Post card template
│   └── content-featured.php # Featured card template
├── assets/
│   ├── css/
│   │   └── code-window.css
│   ├── js/
│   │   └── theme.js       # Starfield animation, interactions
│   ├── fonts/
│   │   ├── InterVariable.woff2
│   │   └── douyin-sans/   # Chinese font files
│   └── external/          # External badge/icon placeholders
├── fonts/
│   ├── all.min.css        # Font Awesome styles
│   └── fa-*.woff2         # Font Awesome font files
└── screenshot.png         # Theme preview image
```

## Customization

### Colors

Edit CSS variables in `style.css`:
```css
:root {
    --ps-bg: #111c2c;
    --ps-bg-soft: #18283c;
    --ps-surface: rgba(30,45,66,0.92);
    --ps-text: #f0f6ff;
    --ps-text-soft: #c3d1e2;
    --ps-accent: #8d9cff;
    --ps-accent-strong: #bbc6ff;
    --ps-line: #3c5574;
}
```

### Starfield

The starfield animation is in `assets/js/theme.js`. You can adjust:
- Star count and size
- Animation speed
- Mouse interaction intensity
- Color palette

### Font

The theme uses three font families:
- **Douyin Sans** — Chinese text (localized in `assets/fonts/douyin-sans/`)
- **Inter Variable** — Latin text (localized in `assets/fonts/`)
- **Font Awesome** — Icons (localized in `fonts/`)

To use a different Chinese font, replace the douyin-sans files and update `douyin-sans.css`.

## Requirements

- WordPress 6.0+
- PHP 8.0+
- Modern browser (Chrome, Firefox, Safari, Edge)

## License

This theme is licensed under the [GNU General Public License v2.0](LICENSE).

## Credits

- [Font Awesome](https://fontawesome.com/) — Icons
- [Inter](https://rsms.me/inter/) — Latin typeface
- [Douyin Sans](https://www.douyin.com/) — Chinese typeface
- [Travellings](https://www.travellings.cn/) — Blog ring network

## Contributing

Contributions are welcome! Please open an issue or submit a pull request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request
