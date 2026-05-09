# Walford Group Theme Development Plan

## Theme Location

```text
wordpress/wp-content/themes/walfordgroup
```

This is a custom WordPress block theme for the local Docker WordPress install.

## Current Build

The theme includes:

- `style.css` — WordPress theme metadata
- `functions.php` — theme supports, asset loading, brand helpers, favicon links, block pattern category, body classes
- `theme.json` — colors, typography, spacing, buttons, layout widths
- `assets/css/theme.css` — luxury dark visual system and responsive styles
- `parts/header.html` — sticky header/navigation/CTA
- `parts/footer.html` — footer links and conversion paths
- `templates/front-page.html` — homepage layout
- `templates/page.html` — default page layout
- `templates/index.html`, `single.html`, `archive.html`, `404.html` — fallbacks
- `patterns/` — reusable hero, services, process, gallery, dayclub, party band, and CTA sections

## Design Direction

- Premium VIP / entertainment / corporate event hosting
- Dark luxury base: black, charcoal, deep navy
- Accents: champagne, gold, cream, white
- Cinematic placeholder visuals until approved client imagery is available
- Strong CTAs: Plan Your Event, Request VIP Hosting, Book a Consultation

## Local URLs

- Site: <http://localhost:8091>
- Admin: <http://localhost:8091/wp-admin>
- phpMyAdmin: <http://localhost:8092>

Local admin:

```text
admin / WalfordLocal!2026
```

## Development Workflow

1. Edit theme files locally in `wordpress/wp-content/themes/walfordgroup`.
2. Refresh the browser; the theme directory is bind-mounted into WordPress.
3. Use Appearance → Editor to inspect templates/patterns.
4. Keep final copy/media editable through pages and blocks where possible.
5. Use approved client imagery only; current visuals are CSS placeholders.

## Activation Command

```bash
DOCKER_CONFIG=/tmp/docker-no-creds docker compose --profile tools run --rm wpcli wp theme activate walfordgroup --path=/var/www/html
```

## Validation Checklist

- Homepage loads without block errors
- Header/footer links work
- MVP pages render: Home, Services, About
- Mobile nav opens and closes
- CTA buttons are visible and keyboard focusable
- No unapproved photos/videos are committed
- Replace placeholder email/phone once client details are confirmed
- Add a form plugin or dedicated contact route if needed after MVP
