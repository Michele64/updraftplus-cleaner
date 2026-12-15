# Cleaner for UpdraftPlus

**Version:** 2.13.7

A WordPress plugin that automatically deletes outdated UpdraftPlus backups — locally **and** on remote storage (Google Drive, Dropbox, S3, FTP, OneDrive, …).

> Independent plugin – not affiliated with or endorsed by UpdraftPlus or Team Updraft. "UpdraftPlus" is a trademark of its respective owners.

## Problem

UpdraftPlus does not delete its automatic "backup before update" sets by itself. Over time they use up the retention slots and push out regular backups.

## Features

- Cleans up **pre-update backups** (keeps the newest N, default 1)
- Optionally cleans up **regular backups** too (keeps the newest N, default off)
- Optional **minimum age** retention rule (days), separate for both types: a set is only deleted if it is outside the newest N **and** older than X days (default 0 = off)
- Optional **tiered retention** for regular backups (grandfather-father-son): keeps the newest backup of each of the last N days, weeks, months and years and deletes the rest (default off)
- Deletes **locally and on remote storage** via the UpdraftPlus API, and removes the history entry
- Runs automatically via WP-Cron (hourly / twice daily / daily / weekly) or on demand
- **Simulation mode** (dry run) for safe testing
- Does nothing until the settings have been saved once
- Log of the last 20 runs
- **Automatic updates via this GitHub repository** (Plugin Update Checker)
- Translations: English (source), German, Danish, Italian, French, Spanish, Portuguese (Brazil), Dutch, Polish, Japanese, Chinese (Simplified)

## Installation

1. Download the latest release ZIP from the [Releases](../../releases) page
2. Upload it via **Plugins → Add New → Upload Plugin**, or extract it into `wp-content/plugins/`
3. Activate the plugin — it redirects to the settings page
4. Review the settings and click **Save** once; only then is automatic cleanup active

Settings: **Settings → Cleaner for UpdraftPlus**. Use the simulation mode first to see what would be deleted.

Updating from 2.5.x or older (the plugin was formerly called "UpdraftPlus Cleaner"): install 2.6.x manually once (upload the ZIP over the existing plugin); from then on updates arrive automatically.

## Requirements

- WordPress 6.0+
- PHP 7.4+
- UpdraftPlus (for remote deletion; local files can be cleaned without it)

## GitHub token (optional)

If the update check fails with a 403 error (GitHub rate limit on shared hosting IPs), set a read-only token per site in `wp-config.php`:

```php
define( 'UDPC_GITHUB_TOKEN', 'github_pat_...' );
```

## Versioning

[Semantic Versioning](https://semver.org/) (`major.minor.patch`). The version in the plugin header must match the Git release tag (header `2.6.0` → tag `v2.6.0`). Set it by hand everywhere; `./release.sh` only reads it, checks consistency and publishes. More in [updraftplus-cleaner.md](updraftplus-cleaner.md).

## License

GPL-2.0-or-later — the bundled Plugin Update Checker library has its own license, see [lib/plugin-update-checker/license.txt](lib/plugin-update-checker/license.txt).

## Author

Michele Chesi — [chesi.net](https://chesi.net/)
