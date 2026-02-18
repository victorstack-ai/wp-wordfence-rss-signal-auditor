# WP Wordfence RSS Signal Auditor

A WordPress plugin that adds a WP-CLI command to audit installed plugins against Wordfence RSS vulnerability signals.

## Why this exists

Before building this, I checked maintained options:

- `wpvulnerability/site-scanner` (actively updated) provides API-based scanning.
- `fullworks/vulnerability-scanner` (actively updated) provides WP-CLI scanning.

Those tools are solid and should be preferred for broad production scanning. This plugin is intentionally narrower: it consumes Wordfence RSS signals and highlights possible overlaps with installed plugin versions, which is useful for feed-driven workflows and quick signal triage.

## Command

```bash
wp wordfence-audit plugins --items=10 --format=table
```

Options:

- `--feed-url=<url>` defaults to `https://www.wordfence.com/blog/feed/`
- `--items=<number>` max RSS entries to inspect
- `--format=<format>` `table|json|csv|yaml`

## How matching works

1. Parse RSS items and extract plugin slugs from `wordpress.org/plugins/<slug>/` links.
2. Extract version constraints from advisory text (`up to`, `<=`, and inclusive ranges).
3. Compare installed plugin versions using `version_compare`.
4. Output only `affected` and `possible-match` rows.

## Development

```bash
composer install
composer test
```
