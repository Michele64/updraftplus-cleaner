=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically deletes outdated UpdraftPlus backups locally AND on remote storage (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus does not delete its automatic intermediate backups ("Automatic backup before update") by itself. Over time they use up the retention slots and push out regular backups. Cleaner for UpdraftPlus cleans up:

* **Pre-update backups** – all except the newest N
* **Regular backups** – optional, all except the newest N
* **Minimum age** – optional: sets are only deleted if they are also older than X days
* **Tiered retention** – optional for regular backups: the newest backup of each day, week, month and year is kept, number per tier adjustable
* **Locally and remotely** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Includes a simulation mode for safe testing. For safety, the plugin does nothing until the settings have been saved once. You will find the settings under **Settings → Cleaner for UpdraftPlus**.

Independent plugin – not affiliated with or endorsed by UpdraftPlus or Team Updraft. "UpdraftPlus" is a trademark of its respective owners.

== Installation ==

1. Download the current ZIP file from the [GitHub repository](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Upload it under **Plugins → Add New → Upload Plugin**, or extract it into `wp-content/plugins/`
3. Activate the plugin – it redirects to the settings page
4. Review the settings and click **Save** once; only then is automatic cleanup active

Updates are fetched automatically from the GitHub repository, no separate update server needed.

== Changelog ==

= 2.13.7 =
* Added translations for Spanish, Portuguese (Brazil), Dutch, Polish, Japanese and Chinese (Simplified).

= 2.13.6 =
* English is now the source language (German, Danish, Italian and French as translations); the update checker is upgraded to 6.x and the “View details” popup now also falls back to the same language (e.g. de_AT shows the German text).

= 2.13.5 =
* The update checker is now only loaded in the backend, on cron and in WP-CLI; in the frontend this saves around 20 PHP files per request

= 2.13.4 =
* Settings page: the form now has more room, the rows of the tiered retention no longer wrap; on narrow screens the form and the overview are stacked

= 2.13.3 =
* Tiered retention: the selection fields now show "off" instead of "0"

= 2.13.2 =
* Tiered retention: the selection fields are narrower and show just "0" for zero

= 2.13.1 =
* Fix: with the hours tier of the tiered retention the text now shows the total and updates when the hours are changed

= 2.13.0 =
* Fix: backups locked in UpdraftPlus ("only delete manually") are never deleted and do not count towards the retention rules

= 2.12.1 =
* Tiered retention: the total takes the configured UpdraftPlus backup interval (e.g. every 4 hours) into account instead of assuming hourly backups

= 2.12.0 =
* New: tiered retention tier "Within N hours keep all" – e.g. with hourly backups keep all of the last 24 hours and the newest per day after that

= 2.11.0 =
* New: warning in the tiered retention settings when UpdraftPlus itself keeps fewer backups than the tiers need

= 2.10.0 =
* Clearer tiered retention: rows such as "For 7 days: one per day" with selection fields; while the tiered retention is active, "Keep regular backups" shows the total number and is disabled (like the minimum age)

= 2.9.1 =
* Tiered retention: the note "the newest backup is kept each time" now appears once in the introductory text, and the lines of the selection are shorter

= 2.9.0 =
* The description of the tiered retention shows the current selection and updates immediately when the numbers are changed

= 2.8.1 =
* Fix: the input fields of the tiered retention are now neatly arranged one below the other

= 2.8.0 =
* New: tiered retention for regular backups – the newest backup of each day, week, month and year is kept, the number per tier is adjustable (default: off)
* The overview shows why a backup is kept (newest of the day, week, month or year)

= 2.7.1 =
* Fix: with the settings page open, the wrong admin menu item (UpdraftPlus) was highlighted – the page address is now options-general.php?page=udpc-cleaner, the old address redirects

= 2.7.0 =
* New: "Minimum age" retention rule – a set is only deleted if it is not among the newest N and is older than X days (separate for pre-update and regular backups, default 0 = off)
* The overview shows whether a set is kept because of the count or because of the minimum age

= 2.6.1 =
* Renamed to "Cleaner for UpdraftPlus"; added a note that the plugin is independent and not affiliated with UpdraftPlus

= 2.6.0 =
* New: automatic updates via the GitHub repository
* New: fully translatable interface, with translations for English, Danish, Italian and French
* Fix: the "Keep regular backups" field was missing from the form – the value was reset to 0 on every save
* Fix: times are now shown in the site's time zone
* Security: "Clean up duplicate cron entries" is now protected by a nonce
* All stored data is removed when the plugin is deleted

= 2.5.1 =
* Overview shows all backups in one table; for each type it shows whether it is kept or deleted

= 2.5.0 =
* Regular backups can optionally be cleaned up (default: off)

= 2.4.0 =
* Default for pre-update sets changed to 1; redirect after activation; cleanup only runs after the settings have been saved once

= 2.0.0 =
* Remote deletion via the UpdraftPlus API; only pre-update backups are cleaned up; numerous fixes to cron and file lookup (2.1–2.3)

= 1.0.0 =
* First version: local cleanup, WP-Cron, simulation mode, log

The detailed history of earlier versions is in the plugin code (constant UDPC_CHANGELOG) and the [GitHub commit history](https://github.com/Michele64/updraftplus-cleaner/commits/main).

== Upgrade Notice ==

= 2.13.5 =
Loads the update checker only in the backend, on cron and in WP-CLI; fewer PHP files per frontend request.

= 2.13.4 =
Clearer settings page layout.

= 2.13.3 =
Tiered retention fields show "off" instead of "0".

= 2.13.2 =
Narrower selection fields in the tiered retention.

= 2.13.1 =
The tiered retention total now also reacts to the hours tier.

= 2.13.0 =
Locked UpdraftPlus backups are now reliably protected from deletion.

= 2.12.1 =
More accurate total for the hours tier.

= 2.12.0 =
New "keep all within N hours" tier in the tiered retention (default: off).

= 2.11.0 =
New warning when the UpdraftPlus retention setting would defeat the tiered retention.

= 2.10.0 =
Clearer tiered retention settings with selection fields.

= 2.9.1 =
Clearer description of the tiered retention.

= 2.9.0 =
The tiered retention description now updates instantly to match your numbers.

= 2.8.1 =
Clearer layout of the tiered retention fields.

= 2.8.0 =
New optional tiered retention for regular backups. Off by default – existing settings do not change.

= 2.7.1 =
Fixes the wrong menu highlighting. The settings page address has changed; the old address redirects.

= 2.7.0 =
New optional retention rule "Minimum age". With the default values (0), nothing changes in the existing behavior.

= 2.6.1 =
Name change and notice only, no functional change.

= 2.6.0 =
From this version on, updates arrive automatically via GitHub; version 2.5.x has to be updated manually once (upload the ZIP). Also fixes "Keep regular backups" being reset to 0 on every save. No further action needed.
