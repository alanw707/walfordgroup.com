# Local WordPress Docker Environment

This repo includes a local Docker Compose environment for developing the Walford Group WordPress theme.

## Services

- WordPress: <http://localhost:8091>
- phpMyAdmin: <http://localhost:8092>
- MariaDB: internal service name `db`

## First Run

```bash
cp .env.example .env
./scripts/bootstrap-local.sh
```

The bootstrap script starts Docker, installs WordPress if needed, activates the theme, creates the MVP pages, and configures the homepage/permalinks.

Default local admin after bootstrap:

```text
admin / WalfordLocal!2026
```

Installed settings:

- Site title: `Walford Group`
- Site URL: `http://localhost:8091`
- Search engine visibility: discouraged for local development
- Permalinks: `/%postname%/`

## Theme Development

The custom theme is mounted from:

```text
wordpress/wp-content/themes/walfordgroup
```

into the container at:

```text
/var/www/html/wp-content/themes/walfordgroup
```

The bootstrap script activates **Walford Group** automatically. You can also activate it manually in WordPress Admin → Appearance → Themes.

## WP-CLI

Run WP-CLI commands through the tool profile:

```bash
docker compose --profile tools run --rm wpcli wp --info
```

Example after WordPress is installed:

```bash
docker compose --profile tools run --rm wpcli wp theme list
```

## Stop / Reset

Stop containers:

```bash
docker compose down
```

Full local reset, including database and WordPress files stored in Docker volumes:

```bash
docker compose down -v
```

Do not run the reset command unless you are okay losing the local WordPress database/uploads/plugins stored in Docker volumes.
