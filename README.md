# Walford Group Website

Planning and build repo for the new **walfordgroup.com** website.

## Project Direction

Walford Group should feel like a premium VIP, entertainment, and corporate event hosting brand — not a generic corporate services site.

Primary brand reference:
- Instagram: https://www.instagram.com/walfordgroup/

## Platform

- WordPress hosting, matching Alan's existing client hosting workflow
- Custom block theme: `wordpress/wp-content/themes/walfordgroup`
- Full-site-editing templates, reusable block patterns, and a dark luxury design system
- Keep plugins lean; add forms/SEO/performance only as needed

## Core Goal

Convert visitors into qualified event/VIP inquiries through a polished, luxury hospitality website with strong visuals, clear service categories, and simple booking/contact CTAs.

## Local WordPress Development

Run the local WordPress environment with Docker:

```bash
cp .env.example .env
./scripts/bootstrap-local.sh
```

- WordPress: http://localhost:8091
- phpMyAdmin: http://localhost:8092
- Custom theme path: `wordpress/wp-content/themes/walfordgroup`
- Local admin after bootstrap: `admin` / `WalfordLocal!2026`

See `docs/local-docker.md` for details, WP-CLI usage, and reset commands.

## Deployment

GitHub Actions workflow: `.github/workflows/deploy.yml`

Behavior:
- Pull requests to `main`: validate shell/PHP only.
- Push/merge to `main`: deploy to production.
- Manual `workflow_dispatch`: deploy selected branch to production.

Required repository secrets:
- `HOSTINGER_SSH_HOST`
- `HOSTINGER_SSH_USER`
- `HOSTINGER_SSH_PRIVATE_KEY`
- `HOSTINGER_SSH_PORT` — usually `65002` for Hostinger SSH.
- `HOSTINGER_REMOTE_ROOT` — defaults to `domains/walfordgroup.com/public_html` if omitted.
- `RECAPTCHA_SITE_KEY`
- `RECAPTCHA_SECRET_KEY`

Deploy script preserves the safety gate with `HOSTINGER_BACKUP_CONFIRMED=yes` inside Actions.

## Key Docs

- `docs/site-plan.md` — full website plan
- `docs/content-checklist.md` — copy/assets needed from client
- `docs/wordpress-build-checklist.md` — implementation checklist
- `docs/local-docker.md` — local Docker WordPress setup
- `docs/theme-development-plan.md` — custom theme structure and workflow
- `docs/media-sources.md` — temporary stock media notes
