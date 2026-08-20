# NERVA Website

The official website for [NERVA (XNV)](https://nerva.one), a private, CPU-mineable cryptocurrency based on Monero's Cryptonight protocol.

Built with plain HTML5, custom CSS, and vanilla JavaScript. No frameworks, no build step, no dependencies to install.

## Tech Stack

- **PHP** (minimal, used only for version constants and download links)
- **CSS** (custom, CSS variables for theming, no Bootstrap or Tailwind)
- **JavaScript** (vanilla ES6, no jQuery)
- **Fonts**: Inter and JetBrains Mono via Google Fonts
- **Icons**: Inline SVG (no icon font CDN)

## Features

- Dark/light theme toggle (saved to localStorage)
- Responsive layout (mobile hamburger menu, breakpoints at 768px and 900px)
- Scroll-triggered reveal animations via Intersection Observer
- Animated stat counters
- Glassmorphism navbar with blur on scroll
- CSS-only accordion for FAQ and Mission sections (keyboard accessible)
- Paper wallet generator (uses cnUtil from the Nerva codebase)
- Node map embedded from map.nerva.one
- Reduced motion support for accessibility

## Project Structure

```
.
├── index.php              Main page (all sections in one file)
├── version.php            Version constants and download URLs
├── getbinaries.php        Redirect helper for binary downloads
├── .htaccess              Apache config
├── css/
│   └── style.css          All custom styles (dark + light themes)
├── js/
│   ├── script.js          Theme toggle, nav, scroll reveal, counters
│   └── paperwallet/       Paper wallet generator (cnUtil, QR, languages)
├── images/                Logos and graphics
├── content/               Static content (facts, quotes)
├── donate/                Donation page
├── crowdgift/             Crowdgift campaign page
└── favicon.ico
```

## Getting Started

### Requirements

- PHP 7.4+ (or 8.x)
- Apache with mod_rewrite (or nginx with PHP-FPM)

### Local Development

```bash
# Using PHP's built-in server
php -S localhost:8080

# Or use Apache/XAMPP/MAMP
# Point your web root to this directory
```

Open `http://localhost:8080` in your browser.

No `npm install`, no build step, no compilation needed.

### Configuration

Edit `version.php` to update download links and version numbers when new releases are published:

```php
define('CLI_VERSION', 'v0.1.8.0');
define('CLI_CODENAME', 'Speed');
define('GUI_VERSION', 'v0.3.3.0');
// ... download URLs for each platform
```

## Deployment

This is a static PHP site. Upload all files to your web hosting:

```bash
# Via SCP
scp -r . user@yourserver:/var/www/nerva-website/

# Via rsync
rsync -avz --exclude='.git' ./ user@yourserver:/var/www/nerva-website/
```

Works on any shared hosting with PHP support. No database, no Node.js, no build pipeline.

## Customization

### Colors

All colors are defined as CSS variables at the top of `css/style.css`:

```css
:root {
    --accent: #00d4aa;      /* Primary accent color */
    --bg: #0a0e14;          /* Background */
    --text: #e8ecf4;        /* Text color */
    /* ... */
}
```

Change `--accent` to rebrand the entire site in seconds.

### Sections

All sections live in `index.php`. Each section is wrapped in a `<section>` tag with an `id` for navigation anchor links:

```html
<section class="section" id="features">
    <!-- content -->
</section>
```

## Browser Support

- Chrome, Firefox, Safari, Edge (last 2 versions)
- Intersection Observer falls back gracefully (content shows immediately)
- Mobile Safari and Chrome tested

## Contributing

1. Fork this repository
2. Create your feature branch (`git checkout -b feature/improvement`)
3. Commit your changes (`git commit -m 'Add some improvement'`)
4. Push to the branch (`git push origin feature/improvement`)
5. Open a Pull Request

## Links

- [NERVA Website](https://nerva.one)
- [Documentation](https://docs.nerva.one)
- [Block Explorer](https://explorer.nerva.one)
- [Node Map](https://map.nerva.one)
- [GitHub](https://github.com/nerva-project)
- [Discord](https://discord.gg/ufysfvcFwe)

## License

MIT License. See [LICENSE](LICENSE) for details.

Copyright (c) 2018-present NERVA Project
