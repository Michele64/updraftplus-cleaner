<?php
/**
 * Plugin Name:       Cleaner for UpdraftPlus
 * Plugin URI:        https://github.com/Michele64/updraftplus-cleaner
 * Description:       Automatically deletes outdated UpdraftPlus backups locally AND on remote storage (Google Drive, S3, Dropbox, …). Independent plugin, not affiliated with UpdraftPlus.
 * Version:           2.13.7
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            Michele Chesi
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       updraftplus-cleaner
 * Domain Path:       /languages
 */

defined( 'ABSPATH' ) || exit;

/**
 * Automatic updates via GitHub releases (Plugin Update Checker 6.x, bundled in lib/).
 *
 * Only initialised in the backend and on cron, so the frontend is not slowed down.
 * Optional: define( 'UDPC_GITHUB_TOKEN', 'github_pat_...' ) in wp-config.php (rate limit / private repo).
 */
function udpc_init_updater() {
    if ( ! is_admin() && ! wp_doing_cron() && ! ( defined( 'WP_CLI' ) && WP_CLI ) ) {
        return;
    }
    $loader = __DIR__ . '/lib/plugin-update-checker/plugin-update-checker.php';
    if ( ! is_readable( $loader ) ) {
        return;
    }
    require_once $loader;

    $checker = \YahnisElsts\PluginUpdateChecker\v6\PucFactory::buildUpdateChecker(
        'https://github.com/Michele64/updraftplus-cleaner/',
        __FILE__,
        'updraftplus-cleaner'
    );
    $checker->setBranch( 'main' );
    $checker->getVcsApi()->enableReleaseAssets();
    if ( defined( 'UDPC_GITHUB_TOKEN' ) && UDPC_GITHUB_TOKEN ) {
        $checker->setAuthentication( UDPC_GITHUB_TOKEN );
    }
    // "View details" popup: replace the sections with the localized readme-<locale>.txt.
    $checker->addResultFilter( 'udpc_localize_plugin_info' );
}
add_action( 'init', 'udpc_init_updater', 20 );

/**
 * Replaces the plugin-info sections with those of readme-<locale>.txt (same-language fallback).
 *
 * @param object      $info     Plugin info from the update checker.
 * @param object|null $response Raw API response (unused).
 * @return object
 */
function udpc_localize_plugin_info( $info, $response = null ) {
    if ( ! is_object( $info ) || ! isset( $info->sections ) ) {
        return $info;
    }
    $locale = determine_locale();
    $file   = __DIR__ . '/readme-' . $locale . '.txt';
    if ( ! is_readable( $file ) ) {
        $same = glob( __DIR__ . '/readme-' . substr( $locale, 0, 2 ) . '_*.txt' );
        if ( empty( $same ) ) {
            return $info;
        }
        $file = $same[0];
    }
    $names = array(
        'description'    => 'description',
        'installation'   => 'installation',
        'changelog'      => 'changelog',
        'upgrade notice' => 'upgrade_notice',
    );
    $key   = '';
    $buf   = array();
    $out   = array();
    foreach ( preg_split( '/\R/', (string) file_get_contents( $file ) ) as $line ) {
        if ( preg_match( '/^==\s*(.+?)\s*==$/', $line, $m ) ) {
            $name = strtolower( $m[1] );
            $key  = isset( $names[ $name ] ) ? $names[ $name ] : '';
            if ( $key ) {
                $buf[ $key ] = array();
            }
            continue;
        }
        if ( $key ) {
            $buf[ $key ][] = $line;
        }
    }
    foreach ( $buf as $k => $lines ) {
        $html = '';
        $list = false;
        foreach ( $lines as $l ) {
            $l = trim( $l );
            if ( preg_match( '/^(?:\*|\d+\.)\s+(.*)$/', $l, $m ) ) {
                if ( ! $list ) {
                    $html .= '<ul>';
                    $list  = true;
                }
                $html .= '<li>' . udpc_readme_inline( $m[1] ) . '</li>';
                continue;
            }
            if ( $list ) {
                $html .= '</ul>';
                $list  = false;
            }
            if ( preg_match( '/^=\s*(.+?)\s*=$/', $l, $m ) ) {
                $html .= '<h4>' . esc_html( $m[1] ) . '</h4>';
            } elseif ( '' !== $l ) {
                $html .= '<p>' . udpc_readme_inline( $l ) . '</p>';
            }
        }
        if ( $list ) {
            $html .= '</ul>';
        }
        $out[ $k ] = $html;
    }
    $info->sections = array_merge( (array) $info->sections, $out );
    return $info;
}

/**
 * Escapes a readme line and turns [text](https://url) into links.
 *
 * @param string $text Readme line.
 * @return string
 */
function udpc_readme_inline( $text ) {
    return preg_replace_callback(
        '/\[([^\]]+)\]\((https:\/\/[^)\s]+)\)/',
        function ( $m ) {
            return '<a href="' . esc_url( $m[2] ) . '">' . esc_html( $m[1] ) . '</a>';
        },
        esc_html( $text )
    );
}

// The version number lives only in the plugin header (a single place, maintained by hand and checked by release.sh).
$udpc_header = get_file_data( __FILE__, [ 'Version' => 'Version' ] );
define( 'UDPC_VERSION',   $udpc_header['Version'] );
unset( $udpc_header );
// Slug of the settings page. Deliberately WITHOUT the prefix "updraftplus": menu highlighting and scripts
// of other plugins react to page slugs that start with or contain "updraftplus".
define( 'UDPC_SLUG',      'udpc-cleaner' );
define( 'UDPC_LEGACY_SLUG', 'updraftplus-cleaner' ); // slug up to 2.7.0, is redirected
define( 'UDPC_OPTION',    'udpc_settings' );
define( 'UDPC_CRON_HOOK', 'udpc_scheduled_cleanup' );

define( 'UDPC_CHANGELOG', serialize( [
    '2.5.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Overview shows all backups in one table – pre-update ones marked, regular ones listed separately',
        'Status shows for each type whether it is kept or deleted',
    ]],
    '2.5.0' => [ 'date' => '2026-05-20', 'changes' => [
        'New: optionally clean up regular backups (keep_regular, default 0 = disabled)',
        'Settings field and overview show both types separately',
        'Log table with separate columns for regular sets',
    ]],
    '2.4.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Default value of keep_sets changed from 3 to 1 – otherwise pre-update sets push out regular backups',
        'Description explains why 1 is recommended',
    ]],
    '2.4.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Automatic redirect to the settings page after plugin activation',
    ]],
    '2.4.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: "No local files" is no longer an error – sets that exist only remotely are shown as info',
        'Error counter now only shows real errors (e.g. unlink failed)',
    ]],
    '2.4.1' => [ 'date' => '2026-05-20', 'changes' => [
        'After saving: notice that automatic cleanup is active and that a manual start is possible',
    ]],
    '2.4.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Security: cleanup only runs after the settings have been saved for the first time',
        'Admin warning while the plugin has not been configured yet',
    ]],
    '2.3.8' => [ 'date' => '2026-05-20', 'changes' => [
        'Cron display adjusted: no wrong schedule any more when WP-Cron is replaced by a server cron job',
        'Debug tools removed',
    ]],
    '2.3.7' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: wp_schedule_event is called directly in the handler instead of via udpc_save_opts',
        'Cron event is set to now + 5 min after saving',
    ]],
    '2.3.6' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug: show cron entries directly from the WP array',
    ]],
    '2.3.5' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: cron cleanup now uses all three methods including direct array manipulation (_set_cron_array)',
    ]],
    '2.3.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (critical): udpc_clear_cron now uses wp_unschedule_hook() – previously old cron entries were not really removed',
    ]],
    '2.3.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: parse error caused by a duplicate <?php tag fixed',
    ]],
    '2.3.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: cron event is always set in the future (+60s) when saving and rescheduling',
        'Warning if the cron event lies in the past, with a link to reschedule',
    ]],
    '2.3.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: cron event is only shown if auto cleanup is active AND the event lies in the future',
    ]],
    '2.3.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug tool removed – plugin is production-ready',
    ]],
    '2.2.5' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (critical): file names with NONCE-TYPE (hyphen) were not found, only NONCE_TYPE (underscore)',
        'File search now supports both schemes plus a general nonce fallback',
        'Log files (.txt) are explicitly excluded when deleting',
    ]],
    '2.2.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug: shows the actual file names when glob fails',
    ]],
    '2.2.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug: error message when no local files are found for a set (shows path + nonce)',
        'Errors are now displayed directly instead of inside a collapsed details block',
    ]],
    '2.2.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (critical): the fallback path without DB history deleted ALL backup sets without a type filter – disabled',
        'Without UpdraftPlus DB history nothing is deleted any more; an error is reported instead',
    ]],
    '2.2.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (critical): local files were not deleted – the glob pattern did not recognise .gz.crypt and other extensions',
        'File search now uses nonce-based glob without an extension filter',
    ]],
    '2.2.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (critical): older pre-update backups without the autobackup flag were not recognised',
        'Filter now checks autobackup=true OR label="Automatic backup before update"',
    ]],
    '2.1.9' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug tool: shows raw backup history fields to check the autobackup flag',
    ]],
    '2.1.8' => [ 'date' => '2026-05-20', 'changes' => [
        'Display: full/manual backups are counted separately and explicitly marked as untouched',
        'Result message clearly shows only pre-update sets, with a note about ignored full backups',
    ]],
    '2.1.7' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: udpc_clear_cron() removes ALL duplicate cron entries (cause of the many log entries)',
        'Admin warning when duplicate cron entries exist, with a link to clean them up',
        'Activation cleans up existing cron duplicates automatically',
    ]],
    '2.1.6' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: log was not displayed – direct update_option instead of udpc_save_opts when saving the log',
        'Fix: udpc_save_opts only reschedules cron when explicitly requested (reschedule_cron=true)',
    ]],
    '2.1.5' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: result display uses the log entry as a fallback if the transient has expired',
        'Transient lifetime increased from 60s to 300s',
        'Result message shows ℹ️ instead of ✅ when nothing was deleted',
    ]],
    '2.1.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: deleted counter was 0 due to missing sets_deleted in the fallback path and a cache problem',
        'Fix: sets_deleted without ?? 0 fallback – the value is now always correct',
    ]],
    '2.1.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: "Deleted" now shows the number of sets, not of files',
    ]],
    '2.1.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Backend shows only the latest changelog entry',
    ]],
    '2.1.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Button text "▶️ Clean up now" directly in the button instead of a separate heading',
    ]],
    '2.1.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Only pre-update backups (autobackup=true) are cleaned up – regular backups are never touched',
        'Versioning and changelog in the admin interface',
        'Plugin URI removed, author changed to Michele Chesi',
    ]],
    '2.0.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Remote deletion via the UpdraftPlus API (Google Drive, S3, Dropbox, FTP, OneDrive, …)',
        'Support for UpdraftPlus_BackupHistory::delete_backup() (from UD 1.22+)',
        'Fallback to direct storage objects for older versions',
        'Configured remote services are shown in the admin',
        'Log table with separate columns for local and remote actions',
    ]],
    '1.0.0' => [ 'date' => '2026-05-20', 'changes' => [
        'First version: local cleanup of outdated backup sets',
        'WP-Cron integration with configurable interval',
        'Dry-run mode (simulation)',
        'Admin interface under Settings → UpdraftPlus Cleaner',
        'Log of the last 20 cleanup runs',
    ]],
] ) );

add_action( 'init', function () {
    load_plugin_textdomain( 'updraftplus-cleaner', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );

/**
 * Changelog for display in the backend. New versions are added here at the top
 * (translatable); older entries are kept unchanged in UDPC_CHANGELOG.
 */
function udpc_get_changelog() {
    $current = [
        '2.13.7' => [ 'date' => '2026-12-14', 'changes' => [
            __( 'Added translations for Spanish, Portuguese (Brazil), Dutch, Polish, Japanese and Chinese (Simplified)', 'updraftplus-cleaner' ),
        ]],
        '2.13.6' => [ 'date' => '2026-12-14', 'changes' => [
            __( 'English is now the source language (German, Danish, Italian and French as translations); update checker upgraded to 6.x with a localized “View details” popup', 'updraftplus-cleaner' ),
        ]],
        '2.13.5' => [ 'date' => '2026-12-14', 'changes' => [
            __( 'The update checker is now only loaded in the backend, on cron and in WP-CLI; in the frontend this saves around 20 PHP files per request', 'updraftplus-cleaner' ),
        ]],
        '2.13.4' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Settings page: the form now has more room, the rows of the tiered retention no longer wrap; on narrow screens the form and the overview are stacked', 'updraftplus-cleaner' ),
        ]],
        '2.13.3' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Tiered retention: the selection fields now show “off” instead of “0”', 'updraftplus-cleaner' ),
        ]],
        '2.13.2' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Tiered retention: the selection fields are narrower and show just “0” for zero', 'updraftplus-cleaner' ),
        ]],
        '2.13.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: with the hours tier of the tiered retention the text now shows the total and updates when the hours are changed', 'updraftplus-cleaner' ),
        ]],
        '2.13.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: backups locked in UpdraftPlus (“only delete manually”) are never deleted and do not count towards the retention rules', 'updraftplus-cleaner' ),
        ]],
        '2.12.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Tiered retention: the total takes the configured UpdraftPlus backup interval (e.g. every 4 hours) into account instead of assuming hourly backups', 'updraftplus-cleaner' ),
        ]],
        '2.12.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Tiered retention: new tier “Within N hours keep all” – e.g. with hourly backups keep all of the last 24 hours and the newest per day after that', 'updraftplus-cleaner' ),
        ]],
        '2.11.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Warning in the tiered retention settings when UpdraftPlus itself keeps fewer backups than the tiers need', 'updraftplus-cleaner' ),
        ]],
        '2.10.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Clearer tiered retention: rows such as “For 7 days: one per day” with selection fields; while the tiered retention is active, “Keep regular backups” shows the total number and is disabled (like the minimum age)', 'updraftplus-cleaner' ),
        ]],
        '2.9.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Tiered retention: the note “the newest backup is kept each time” now appears once in the introductory text, and the lines of the selection are shorter', 'updraftplus-cleaner' ),
        ]],
        '2.9.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'The description of the tiered retention shows the current selection and updates immediately when the numbers are changed', 'updraftplus-cleaner' ),
        ]],
        '2.8.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: the input fields of the tiered retention are now neatly arranged one below the other', 'updraftplus-cleaner' ),
        ]],
        '2.8.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'New: tiered retention for regular backups – the newest backup of each day, week, month and year is kept, the number per tier is adjustable (default: off)', 'updraftplus-cleaner' ),
            __( 'The overview shows why a backup is kept (newest of the day, week, month or year)', 'updraftplus-cleaner' ),
        ]],
        '2.7.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: with the settings page open, the wrong admin menu item (UpdraftPlus) was highlighted – the page address is now options-general.php?page=udpc-cleaner, the old address redirects', 'updraftplus-cleaner' ),
        ]],
        '2.7.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'New: “Minimum age” retention rule – a set is only deleted if it is not among the newest N and is older than X days (separate for pre-update and regular backups, default 0 = off)', 'updraftplus-cleaner' ),
            __( 'The overview shows whether a set is kept because of the count or because of the minimum age', 'updraftplus-cleaner' ),
        ]],
        '2.6.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Renamed to "Cleaner for UpdraftPlus"; added a note that the plugin is independent and not affiliated with UpdraftPlus', 'updraftplus-cleaner' ),
        ]],
        '2.6.0' => [ 'date' => '2026-12-11', 'changes' => [
            __( 'New: automatic updates via the GitHub repository', 'updraftplus-cleaner' ),
            __( 'New: fully translatable interface, with translations for English, Danish, Italian and French', 'updraftplus-cleaner' ),
            __( 'Fix: the “Keep regular backups” field was missing from the form – the value was reset to 0 on every save', 'updraftplus-cleaner' ),
            __( 'Fix: times are now shown in the site\'s time zone', 'updraftplus-cleaner' ),
            __( 'Security: “Clean up duplicate cron entries” is now protected by a nonce', 'updraftplus-cleaner' ),
            __( 'All stored data is removed when the plugin is deleted', 'updraftplus-cleaner' ),
        ]],
    ];
    return $current + unserialize( UDPC_CHANGELOG );
}

/* =========================================================
   Activation / Deactivation
   ========================================================= */

register_activation_hook( __FILE__, 'udpc_activate' );
register_deactivation_hook( __FILE__, 'udpc_deactivate' );

function udpc_activate() {
    if ( ! get_option( UDPC_OPTION ) ) {
        update_option( UDPC_OPTION, udpc_defaults() );
    }
    udpc_clear_cron();
    udpc_schedule();
    // Redirect to the settings page after activation
    add_option( 'udpc_redirect_after_activation', true );
}

add_action( 'admin_init', function() {
    if ( get_option( 'udpc_redirect_after_activation' ) ) {
        delete_option( 'udpc_redirect_after_activation' );
        wp_redirect( admin_url( 'options-general.php?page=' . UDPC_SLUG ) );
        exit;
    }
} );

function udpc_deactivate() {
    udpc_clear_cron();
}

/**
 * Removes ALL scheduled instances of the cron hook (including duplicates).
 */
function udpc_clear_cron() {
    // Method 1: wp_unschedule_hook (WP 4.9+) – removes all instances
    if ( function_exists( 'wp_unschedule_hook' ) ) {
        wp_unschedule_hook( UDPC_CRON_HOOK );
    }
    // Method 2: wp_clear_scheduled_hook – removes all instances with empty args
    wp_clear_scheduled_hook( UDPC_CRON_HOOK );
    // Method 3: delete directly in the cron array (nuclear option)
    $crons = _get_cron_array();
    if ( is_array( $crons ) ) {
        foreach ( $crons as $ts => $hooks ) {
            if ( isset( $hooks[ UDPC_CRON_HOOK ] ) ) {
                unset( $crons[ $ts ][ UDPC_CRON_HOOK ] );
                if ( empty( $crons[ $ts ] ) ) unset( $crons[ $ts ] );
            }
        }
        _set_cron_array( $crons );
    }
}

function udpc_defaults() {
    return [
        'keep_sets'      => 1,
        'keep_regular'   => 0,   // 0 = do not clean up regular backups
        'min_age_days'         => 0, // Retention: only delete pre-update sets from this age on (0 = off)
        'min_age_regular_days' => 0, // Retention: only delete regular sets from this age on (0 = off)
        'gfs_enabled'    => false, // Tiered retention for regular sets (replaces keep_regular/min_age_regular_days)
        'gfs_hours'      => 0,     // keep all backups of the last N hours (0 = off)
        'gfs_daily'      => 7,     // per day of the last N days keep the newest backup
        'gfs_weekly'     => 4,     // per week of the last N weeks keep the newest backup
        'gfs_monthly'    => 12,    // per month of the last N months keep the newest backup
        'gfs_yearly'     => 3,     // per year of the last N years keep the newest backup
        'auto_clean'     => true,
        'schedule'       => 'daily',
        'dry_run'        => false,
        'delete_remote'  => true,   // also delete remote backups
        'log_entries'    => [],
        'configured'     => false, // true after the first save
    ];
}

/* =========================================================
   Cron
   ========================================================= */

add_action( UDPC_CRON_HOOK, 'udpc_run_cleanup' );

function udpc_schedule() {
    $opts = udpc_get_opts();
    if ( empty( $opts['auto_clean'] ) ) return;
    if ( ! wp_next_scheduled( UDPC_CRON_HOOK ) ) {
        wp_schedule_event( time(), $opts['schedule'], UDPC_CRON_HOOK );
    }
}

/* =========================================================
   Einstellungen
   ========================================================= */

function udpc_get_opts() {
    return wp_parse_args( get_option( UDPC_OPTION, [] ), udpc_defaults() );
}

function udpc_save_opts( array $new, $reschedule_cron = false ) {
    $merged = array_merge( udpc_get_opts(), $new );
    update_option( UDPC_OPTION, $merged );
    if ( $reschedule_cron ) {
        udpc_clear_cron();
        if ( ! empty( $merged['auto_clean'] ) ) {
            // +60s buffer so the event is safely in the future
            wp_schedule_event( time() + 60, $merged['schedule'], UDPC_CRON_HOOK );
        }
    }
}

/* =========================================================
   UpdraftPlus-Objekt holen
   ========================================================= */

function udpc_get_updraftplus() {
    if ( ! class_exists( 'UpdraftPlus' ) ) return null;
    global $updraftplus;
    return ( isset( $updraftplus ) && $updraftplus instanceof UpdraftPlus ) ? $updraftplus : null;
}

/* =========================================================
   Backup-Verzeichnis
   ========================================================= */

function udpc_get_backup_dir() {
    $ud = udpc_get_updraftplus();
    if ( $ud && method_exists( $ud, 'backups_dir_location' ) ) {
        return trailingslashit( $ud->backups_dir_location() );
    }
    $ud_opt = get_option( 'updraft_dir', '' );
    if ( $ud_opt ) {
        $dir = str_replace( [ '{ABSPATH}', 'ABSPATH' ], ABSPATH, $ud_opt );
        $dir = preg_replace( '/\{.*?\}/', '', $dir );
        if ( is_dir( $dir ) ) return trailingslashit( $dir );
    }
    return trailingslashit( WP_CONTENT_DIR . '/updraft' );
}

/* =========================================================
   Backup-History aus UpdraftPlus-DB
   ========================================================= */

/**
 * Returns backup sets from the UpdraftPlus database, sorted by timestamp descending.
 * Format: [ timestamp => backup_array, ... ]
 *
 * @param bool $autobackup_only If true, only sets with 'autobackup' => true (pre-update backups).
 */
/**
 * Is the set locked in UpdraftPlus ("Only allow this backup to be deleted manually", field always_keep)?
 * Locked sets are never deleted and do not count towards the quantities of the retention rules.
 */
function udpc_is_locked( $backup ) {
    return is_array( $backup ) && ! empty( $backup['always_keep'] );
}

function udpc_get_history_sets( $autobackup_only = false, $exclude_locked = false ) {
    $history = get_option( 'updraft_backup_history', [] );
    if ( ! is_array( $history ) || empty( $history ) ) return [];
    if ( $autobackup_only ) {
        $history = array_filter( $history, function( $b ) {
            // Neuere UpdraftPlus-Versionen setzen autobackup=true
            if ( ! empty( $b['autobackup'] ) ) return true;
            // Older versions only have the label field
            if ( isset( $b['label'] ) && $b['label'] === 'Automatische Sicherung vor Update' ) return true;
            return false;
        } );
    }
    if ( $exclude_locked ) {
        $history = array_filter( $history, function( $b ) { return ! udpc_is_locked( $b ); } );
    }
    krsort( $history ); // neueste zuerst
    return $history;
}

/* =========================================================
   Retention-Regel
   ========================================================= */

/**
 * Decides whether a backup set is kept or deleted.
 *
 * A set is only deleted if BOTH conditions apply:
 *   1. It is not among the newest $keep sets of its type (rank > $keep).
 *   2. It is older than $min_age_days days (0 = age rule off).
 *
 * With $min_age_days = 0 the rule behaves exactly like the pure count rule of earlier versions.
 *
 * @param int      $rank         Position innerhalb des Typs, neuestes Set = 1.
 * @param int      $timestamp    Timestamp of the set (key of the UpdraftPlus history).
 * @param int      $keep         Number of sets that are always kept.
 * @param int      $min_age_days Minimum age in days (0 = off).
 * @param int|null $now          Current timestamp (for tests only).
 * @return string 'newest' (among the newest N), 'young' (younger than the minimum age) or 'delete'.
 */
function udpc_retention_decision( $rank, $timestamp, $keep, $min_age_days, $now = null ) {
    if ( (int) $rank <= (int) $keep ) {
        return 'newest';
    }
    $min_age_days = max( 0, (int) $min_age_days );
    if ( $min_age_days > 0 ) {
        $now = ( null === $now ) ? time() : (int) $now;
        if ( ( $now - (int) $timestamp ) < $min_age_days * DAY_IN_SECONDS ) {
            return 'young';
        }
    }
    return 'delete';
}

/**
 * Tiered retention (grandfather-father-son) for a list of timestamps.
 *
 * For each tier, in each of the last N periods that contain backups, the NEWEST
 * backup is kept: per day, per week, per month, per year.
 * A backup is kept as soon as it is selected in at least one tier.
 * The newest backup is always kept.
 *
 * @param int[] $timestamps Timestamps of the sets (any order).
 * @param array $limits     [ 'daily' => N, 'weekly' => N, 'monthly' => N, 'yearly' => N ] (0 = tier off).
 * @param DateTimeZone|null $tz Time zone for the periods (default: the site's time zone).
 * @param int|null $now Current timestamp (for tests only).
 * @return array Zeitstempel => 'recent'|'daily'|'weekly'|'monthly'|'yearly'|'newest'|'delete'
 *               ('recent' = younger than the configured number of hours, all are kept)
 */
function udpc_gfs_plan( array $timestamps, array $limits, $tz = null, $now = null ) {
    if ( null === $tz ) {
        $tz = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
    }
    $timestamps = array_values( array_unique( array_map( 'intval', $timestamps ) ) );
    rsort( $timestamps ); // neueste zuerst

    $tiers = [
        'daily'   => 'Y-m-d',
        'weekly'  => 'o-W',  // ISO week (Monday to Sunday) with ISO year
        'monthly' => 'Y-m',
        'yearly'  => 'Y',
    ];

    $now   = ( null === $now ) ? time() : (int) $now;
    $hours = max( 0, (int) ( $limits['hours'] ?? 0 ) );
    $plan  = [];
    foreach ( $timestamps as $ts ) {
        // Tier 0: all backups of the last N hours are kept (e.g. the hourly backups of a day)
        $plan[ $ts ] = ( $hours > 0 && ( $now - $ts ) < $hours * HOUR_IN_SECONDS ) ? 'recent' : 'delete';
    }

    foreach ( $tiers as $tier => $format ) {
        $max  = max( 0, (int) ( $limits[ $tier ] ?? 0 ) );
        $seen = [];
        if ( 0 === $max ) continue;
        foreach ( $timestamps as $ts ) {
            $bucket = ( new DateTime( '@' . $ts ) )->setTimezone( $tz )->format( $format );
            if ( isset( $seen[ $bucket ] ) ) continue;      // there is a newer backup in this period
            if ( count( $seen ) >= $max ) break;           // N periods are already taken
            $seen[ $bucket ] = true;
            if ( 'delete' === $plan[ $ts ] ) {
                $plan[ $ts ] = $tier;                      // first (finest) matching tier as the reason
            }
        }
    }

    if ( $timestamps && 'delete' === $plan[ $timestamps[0] ] ) {
        $plan[ $timestamps[0] ] = 'newest';
    }
    return $plan;
}

/**
 * Texts for the tiered retention setting (server and JavaScript use the same strings).
 * %s in the lines is replaced by the select field.
 */
function udpc_gfs_strings() {
    return [
        'hours'   => __( 'Within %s hours keep all', 'updraftplus-cleaner' ),
        'daily'   => __( 'For %s days: one per day', 'updraftplus-cleaner' ),
        'weekly'  => __( 'For %s weeks: one per week', 'updraftplus-cleaner' ),
        'monthly' => __( 'For %s months: one per month', 'updraftplus-cleaner' ),
        'yearly'  => __( 'Beyond that, keep %s years (one per year)', 'updraftplus-cleaner' ),
        'none'    => __( 'All tiers are set to 0 – only the newest backup is kept.', 'updraftplus-cleaner' ),
        'warn'    => __( 'Warning: according to its settings, UpdraftPlus keeps only %1$d backups (files) and %2$d (database) and deletes everything older with every backup. The tiers need up to %3$d – raise the number of backups to retain in the UpdraftPlus settings to at least this value, otherwise the tiered retention cannot take effect.', 'updraftplus-cleaner' ),
        'total_h' => __( 'At most %1$d backups are kept: all of the last %2$d hours (up to %3$d with your UpdraftPlus schedule) plus at most %4$d from the other tiers. Fewer if the periods overlap; everything else is deleted.', 'updraftplus-cleaner' ),
        'total'   => __( 'At most %d backups are kept (fewer if the periods overlap). Everything else is deleted.', 'updraftplus-cleaner' ),
    ];
}

/**
 * UpdraftPlus retention setting (files / database) or null if it cannot be determined.
 *
 * @return array|null [ 'files' => int, 'db' => int ]
 */
function udpc_updraft_retention() {
    $files = get_option( 'updraft_retain', null );
    if ( null === $files || false === $files || '' === $files ) return null;
    $files = is_numeric( $files ) ? (int) $files : 1;
    $db    = get_option( 'updraft_retain_db', $files );
    $db    = is_numeric( $db ) ? (int) $db : 1;
    return [ 'files' => $files, 'db' => $db ];
}

/**
 * Smallest backup interval (in hours) from the UpdraftPlus schedules for files and database.
 * Manual or unknown schedules do not count; without a value 1 (worst case) is used.
 */
function udpc_updraft_interval_hours() {
    $map = [
        'everyhour' => 1, 'every2hours' => 2, 'every4hours' => 4, 'every8hours' => 8,
        'twicedaily' => 12, 'every12hours' => 12, 'daily' => 24, 'weekly' => 168, 'fortnightly' => 336, 'monthly' => 720,
    ];
    $files = get_option( 'updraft_interval', 'manual' );
    $db    = get_option( 'updraft_interval_database', $files );
    $found = [];
    foreach ( [ $files, $db ] as $iv ) {
        if ( is_string( $iv ) && isset( $map[ $iv ] ) ) $found[] = $map[ $iv ];
    }
    return $found ? max( 1, min( $found ) ) : 1;
}

/** Choices per tier (the saved value is always included). */
function udpc_gfs_choices( $tier, $current = null ) {
    $base = [
        'hours'   => [ 0, 6, 12, 24, 36, 48, 72, 168 ],
        'daily'   => [ 0, 1, 2, 3, 5, 7, 10, 14, 21, 30 ],
        'weekly'  => [ 0, 1, 2, 3, 4, 5, 6, 8, 12 ],
        'monthly' => [ 0, 1, 2, 3, 6, 9, 12, 18, 24, 36 ],
        'yearly'  => [ 0, 1, 2, 3, 4, 5, 7, 10, 15, 20, 25 ],
    ];
    $list = $base[ $tier ];
    if ( null !== $current && ! in_array( (int) $current, $list, true ) ) {
        $list[] = (int) $current;
        sort( $list );
    }
    return $list;
}

/** Select field (HTML) for a tier. */
function udpc_gfs_select( $tier, $current ) {
    $id  = 'gfs_' . $tier;
    $out = '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" style="width:5.5em;min-width:0;">';
    foreach ( udpc_gfs_choices( $tier, $current ) as $n ) {
        $out .= '<option value="' . (int) $n . '"' . selected( (int) $current, $n, false ) . '>'
              . esc_html( 0 === $n ? __( 'off', 'updraftplus-cleaner' ) : (string) $n ) . '</option>';
    }
    return $out . '</select>';
}

/**
 * Total number of backups kept at most, and description text.
 *
 * @return array [ 'sum' => int, 'text' => string ]
 */
function udpc_gfs_describe( $daily, $weekly, $monthly, $yearly, $hours = 0, $interval = 1 ) {
    $L     = udpc_gfs_strings();
    $tiers = max( 0, (int) $daily ) + max( 0, (int) $weekly ) + max( 0, (int) $monthly ) + max( 0, (int) $yearly );
    $hours = max( 0, (int) $hours );
    // 'sum' = highest required number of backups; at most ceil(hours / backup interval) sets fit into the hours
    $per_h = (int) ceil( $hours / max( 1, (int) $interval ) );
    $sum   = $tiers + $per_h;
    if ( $hours > 0 ) {
        $text = sprintf( $L['total_h'], $sum, $hours, $per_h, $tiers );
    } else {
        $text = $tiers ? sprintf( $L['total'], $tiers ) : $L['none'];
    }
    return [ 'sum' => $sum, 'tiers' => $tiers, 'hours' => $hours, 'text' => $text ];
}

/**
 * Decision for all regular sets: tiered retention OR count/minimum age.
 *
 * @param int[]    $timestamps Timestamps of all regular sets.
 * @param array    $opts       Plugin-Einstellungen (udpc_get_opts()).
 * @param int|null $now        Current timestamp (for tests only).
 * @return array Zeitstempel => 'newest'|'young'|'recent'|'daily'|'weekly'|'monthly'|'yearly'|'delete'
 *               (with count 0 and no tiers: everything 'newest', nothing is cleaned up)
 */
function udpc_regular_decisions( array $timestamps, array $opts, $now = null ) {
    $timestamps = array_values( array_unique( array_map( 'intval', $timestamps ) ) );
    rsort( $timestamps );

    if ( ! empty( $opts['gfs_enabled'] ) ) {
        return udpc_gfs_plan( $timestamps, [
            'hours'   => $opts['gfs_hours'] ?? 0,
            'daily'   => $opts['gfs_daily'] ?? 0,
            'weekly'  => $opts['gfs_weekly'] ?? 0,
            'monthly' => $opts['gfs_monthly'] ?? 0,
            'yearly'  => $opts['gfs_yearly'] ?? 0,
        ], null, $now );
    }

    $out  = [];
    $keep = (int) ( $opts['keep_regular'] ?? 0 );
    $rank = 0;
    foreach ( $timestamps as $ts ) {
        $rank++;
        $out[ $ts ] = ( 0 === $keep )
            ? 'newest'
            : udpc_retention_decision( $rank, $ts, $keep, (int) ( $opts['min_age_regular_days'] ?? 0 ), $now );
    }
    return $out;
}

/* =========================================================
   Backup-Sets aus dem Dateisystem parsen (Fallback)
   ========================================================= */

function udpc_parse_backup_sets_from_files( $dir ) {
    if ( ! is_dir( $dir ) ) return [];
    $files = glob( $dir . 'backup_*' );
    if ( ! $files ) return [];

    $sets = [];
    foreach ( $files as $filepath ) {
        $filename = basename( $filepath );
        if ( ! preg_match(
            '/^backup_(\d{4}-\d{2}-\d{2}-\d{4})_(.+?)_([a-f0-9]{12,})_([\w-]+?)(?:-\d+)?\.\w+/',
            $filename, $m
        ) ) continue;

        $date_str = $m[1];
        $hash     = $m[3];
        $set_key  = $date_str . '_' . $hash;
        $ts       = udpc_parse_date( $date_str );

        if ( ! isset( $sets[ $set_key ] ) ) {
            $sets[ $set_key ] = [
                'timestamp' => $ts,
                'date_str'  => $date_str,
                'hash'      => $hash,
                'files'     => [],
                'db_entry'  => null,
            ];
        }
        $sets[ $set_key ]['files'][] = $filepath;
    }

    uasort( $sets, fn( $a, $b ) => $b['timestamp'] - $a['timestamp'] );
    return $sets;
}

function udpc_parse_date( $date_str ) {
    if ( preg_match( '/^(\d{4})-(\d{2})-(\d{2})-(\d{2})(\d{2})$/', $date_str, $m ) ) {
        return mktime( (int)$m[4], (int)$m[5], 0, (int)$m[2], (int)$m[3], (int)$m[1] );
    }
    return 0;
}

/* =========================================================
   Remote deletion via the UpdraftPlus API
   ========================================================= */

/**
 * Deletes a backup set on all configured remote storages.
 *
 * UpdraftPlus stores per set in the history:
 *   $backup['nonce']   = Hash/Nonce des Sets
 *   $backup['service'] = 'googledrive' | 'dropbox' | 's3' | 'ftp' | ...
 *   $backup['db']      = [ 'size' => ..., 'url' => ... ]   (Typ → Dateiinfo)
 *
 * The class UpdraftPlus_BackupHistory::delete_backup() or
 * the internal method delete_files() does the actual deletion.
 */
function udpc_delete_remote_set( $backup_timestamp, $backup_data, &$log ) {
    $ud = udpc_get_updraftplus();
    if ( ! $ud ) {
        $log[] = __( 'UpdraftPlus not loaded – remote deletion skipped.', 'updraftplus-cleaner' );
        return;
    }

    // Methode 1: UpdraftPlus_BackupHistory::delete_backup() (ab UpdraftPlus 1.22+)
    if ( class_exists( 'UpdraftPlus_BackupHistory' ) &&
         method_exists( 'UpdraftPlus_BackupHistory', 'delete_backup' ) ) {
        $result = UpdraftPlus_BackupHistory::delete_backup( $backup_timestamp, true, true, true );
        if ( $result ) {
            $log[] = sprintf( __( 'Remote deleted via BackupHistory::delete_backup (ts=%d)', 'updraftplus-cleaner' ), $backup_timestamp );
        } else {
            $log[] = sprintf( __( 'BackupHistory::delete_backup returned false (ts=%d)', 'updraftplus-cleaner' ), $backup_timestamp );
        }
        return;
    }

    // Method 2: directly via the storage objects of the configured services
    $services = isset( $backup_data['service'] ) ? (array) $backup_data['service'] : [];
    if ( empty( $services ) ) {
        // Read from the global UpdraftPlus configuration
        $services_raw = get_option( 'updraft_service', [] );
        $services = is_array( $services_raw ) ? $services_raw : [ $services_raw ];
    }

    $nonce = isset( $backup_data['nonce'] ) ? $backup_data['nonce'] : '';
    $types = [ 'db', 'plugins', 'themes', 'uploads', 'others', 'wpcore' ];

    foreach ( $services as $service ) {
        if ( empty( $service ) || 'none' === $service ) continue;

        $storage = udpc_get_storage_object( $service );
        if ( ! $storage ) {
            $log[] = sprintf( __( 'Storage object for “%s” not available.', 'updraftplus-cleaner' ), $service );
            continue;
        }

        foreach ( $types as $type ) {
            if ( empty( $backup_data[ $type ] ) ) continue;
            $files_info = $backup_data[ $type ];
            // Can be an array of files or a single file
            $filenames = udpc_extract_filenames( $files_info, $type, $nonce, $backup_timestamp );

            foreach ( $filenames as $filename ) {
                if ( method_exists( $storage, 'delete_files' ) ) {
                    $del = $storage->delete_files( $filename );
                    $log[] = ( $del )
                        ? sprintf( __( 'Remote [%1$s] deleted: %2$s', 'updraftplus-cleaner' ), $service, $filename )
                        : sprintf( __( 'Remote [%1$s] error while deleting: %2$s', 'updraftplus-cleaner' ), $service, $filename );
                } elseif ( method_exists( $storage, 'delete' ) ) {
                    $del = $storage->delete( $filename );
                    $log[] = ( $del )
                        ? sprintf( __( 'Remote [%1$s] deleted: %2$s', 'updraftplus-cleaner' ), $service, $filename )
                        : sprintf( __( 'Remote [%1$s] error while deleting: %2$s', 'updraftplus-cleaner' ), $service, $filename );
                } else {
                    $log[] = sprintf( __( 'Remote [%s]: no delete() method found.', 'updraftplus-cleaner' ), $service );
                }
            }
        }
    }
}

/**
 * Instantiates the UpdraftPlus storage object for a service.
 */
function udpc_get_storage_object( $service ) {
    $ud = udpc_get_updraftplus();
    if ( ! $ud ) return null;

    // UpdraftPlus loads storage classes on demand
    $class_map = [
        'googledrive' => 'UpdraftPlus_BackupModule_googledrive',
        'dropbox'     => 'UpdraftPlus_BackupModule_dropbox',
        's3'          => 'UpdraftPlus_BackupModule_s3',
        's3generic'   => 'UpdraftPlus_BackupModule_s3generic',
        'dreamobjects'=> 'UpdraftPlus_BackupModule_dreamobjects',
        'ftp'         => 'UpdraftPlus_BackupModule_ftp',
        'sftp'        => 'UpdraftPlus_BackupModule_sftp',
        'onedrive'    => 'UpdraftPlus_BackupModule_onedrive',
        'azure'       => 'UpdraftPlus_BackupModule_azure',
        'backblaze'   => 'UpdraftPlus_BackupModule_backblaze',
        'webdav'      => 'UpdraftPlus_BackupModule_webdav',
        'pcloud'      => 'UpdraftPlus_BackupModule_pcloud',
        'email'       => 'UpdraftPlus_BackupModule_email',
    ];

    $class = isset( $class_map[ $service ] ) ? $class_map[ $service ] : null;

    // Try to load the class if it has not been loaded yet
    if ( $class && ! class_exists( $class ) ) {
        $plugin_dir = plugin_dir_path( __FILE__ );
        // UpdraftPlus-Pfad ermitteln
        $ud_dir = trailingslashit( WP_PLUGIN_DIR ) . 'updraftplus/';
        $possible_paths = [
            $ud_dir . "methods/{$service}.php",
            $ud_dir . "addons/{$service}.php",
        ];
        foreach ( $possible_paths as $path ) {
            if ( file_exists( $path ) ) {
                require_once $path;
                break;
            }
        }
    }

    if ( $class && class_exists( $class ) ) {
        return new $class();
    }

    // Fallback: UpdraftPlus eigene Factory
    if ( method_exists( $ud, 'get_storage_object' ) ) {
        return $ud->get_storage_object( $service );
    }

    return null;
}

/**
 * Extracts file names from a backup type entry.
 */
function udpc_extract_filenames( $files_info, $type, $nonce, $timestamp ) {
    $filenames = [];

    if ( is_array( $files_info ) ) {
        // Can be ['size'=>..., 'url'=>'filename.zip'] or [0=>'file1.zip', 1=>'file2.zip']
        if ( isset( $files_info['url'] ) ) {
            $filenames[] = basename( $files_info['url'] );
        } elseif ( isset( $files_info[0] ) && is_string( $files_info[0] ) ) {
            foreach ( $files_info as $f ) {
                if ( is_string( $f ) ) $filenames[] = basename( $f );
            }
        }
    } elseif ( is_string( $files_info ) ) {
        $filenames[] = basename( $files_info );
    }

    // Fallback: construct the file name from nonce and type
    if ( empty( $filenames ) && $nonce ) {
        $date = date( 'Y-m-d-Hi', $timestamp );
        $site = sanitize_title( get_bloginfo( 'name' ) );
        $filenames[] = "backup_{$date}_{$site}_{$nonce}_{$type}.zip";
    }

    return $filenames;
}

/* =========================================================
   Haupt-Bereinigung
   ========================================================= */

function udpc_run_cleanup( $dry_run = null ) {
    $opts          = udpc_get_opts();

    // Safety: do not run before the settings have been saved once
    if ( empty( $opts['configured'] ) ) {
        return [ 'skipped' => true, 'reason' => __( 'Please save the settings first.', 'updraftplus-cleaner' ) ];
    }

    $dry_run       = ( $dry_run !== null ) ? (bool) $dry_run : (bool) $opts['dry_run'];
    $keep          = max( 1, (int) $opts['keep_sets'] );
    $keep_regular  = (int) $opts['keep_regular']; // 0 = do not clean up
    $min_age       = max( 0, (int) $opts['min_age_days'] );         // 0 = age rule off
    $min_age_reg   = max( 0, (int) $opts['min_age_regular_days'] ); // 0 = age rule off
    $gfs           = ! empty( $opts['gfs_enabled'] );               // Tiered retention for regular sets
    $now           = time();
    $delete_remote = (bool) $opts['delete_remote'];
    $dir           = udpc_get_backup_dir();

    $result = [
        'timestamp'           => current_time( 'mysql' ),
        'dry_run'             => $dry_run,
        'delete_remote'       => $delete_remote,
        'keep'                => $keep,
        'keep_regular'        => $keep_regular,
        'min_age_days'        => $min_age,
        'min_age_regular_days'=> $min_age_reg,
        'gfs_enabled'         => $gfs,
        'dir'               => $dir,
        'sets'                => 0,
        'sets_deleted'        => 0,
        'sets_regular'        => 0,
        'sets_regular_deleted'=> 0,
        'deleted_local'       => [],
        'deleted_remote'      => [],
        'kept'                => [],
        'errors'              => [],
        'deleted_remote_only' => [],
    ];

    // 1) Pre-Update-Sicherungen bereinigen
    $history = udpc_get_history_sets( true, true ); // gesperrte (always_keep) Sets bleiben unangetastet

    if ( ! empty( $history ) ) {
        $result['sets'] = count( $history );
        $i = 0;

        foreach ( $history as $ts_key => $backup ) {
            $i++;
            $nonce    = isset( $backup['nonce'] ) ? $backup['nonce'] : '';
            $label    = date( 'Y-m-d H:i', (int) $ts_key ) . ( $nonce ? " [{$nonce}]" : '' );

            if ( 'delete' !== udpc_retention_decision( $i, (int) $ts_key, $keep, $min_age, $now ) ) {
                $result['kept'][] = $label;
                continue;
            }

            $result['sets_deleted']++;

            if ( $dry_run ) {
                $result['deleted_local'][]  = sprintf( __( '[DRY-RUN] Local: %s', 'updraftplus-cleaner' ), $label );
                if ( $delete_remote ) {
                    $result['deleted_remote'][] = sprintf( __( '[DRY-RUN] Remote: %s', 'updraftplus-cleaner' ), $label );
                }
                continue;
            }

            // 1) Delete local files
            $local_files = udpc_find_local_files_for_set( $dir, $nonce, (int) $ts_key );
            if ( empty( $local_files ) ) {
                // Not an error – files only exist remotely (UpdraftPlus deletes local copies after upload)
                $result['deleted_remote_only'][] = $nonce;
            }
            foreach ( $local_files as $file ) {
                if ( @unlink( $file ) ) {
                    $result['deleted_local'][] = basename( $file );
                } else {
                    $result['errors'][] = sprintf( __( 'Local: could not delete: %s', 'updraftplus-cleaner' ), basename( $file ) );
                }
            }

            // 2) Delete remote files
            if ( $delete_remote ) {
                $remote_log = [];
                udpc_delete_remote_set( (int) $ts_key, $backup, $remote_log );
                foreach ( $remote_log as $entry ) {
                    $result['deleted_remote'][] = $entry;
                }
            }

            // 3) DB-Eintrag entfernen
            udpc_remove_db_entry( (int) $ts_key );
        }

    } else {
        // No DB history available – delete nothing to be safe
        $result['errors'][] = __( 'No UpdraftPlus backup history found. Cleanup aborted.', 'updraftplus-cleaner' );
    }

    // 2) Clean up regular backups (tiered retention or keep_regular > 0)
    if ( $gfs || $keep_regular > 0 ) {
        $regular = array_filter( udpc_get_history_sets( false, true ), function( $b ) {
            if ( ! empty( $b['autobackup'] ) ) return false;
            if ( isset( $b['label'] ) && $b['label'] === 'Automatische Sicherung vor Update' ) return false;
            return true;
        } );
        $result['sets_regular'] = count( $regular );
        $reg_decisions = udpc_regular_decisions( array_keys( $regular ), $opts, $now );
        foreach ( $regular as $ts_key => $backup ) {
            $nonce = isset( $backup['nonce'] ) ? $backup['nonce'] : '';
            $label = date( 'Y-m-d H:i', (int) $ts_key ) . ( $nonce ? " [{$nonce}]" : '' );
            if ( 'delete' !== ( $reg_decisions[ (int) $ts_key ] ?? 'newest' ) ) {
                continue;
            }
            $result['sets_regular_deleted']++;
            if ( $dry_run ) {
                $result['deleted_local'][]  = sprintf( __( '[DRY-RUN] Regular local: %s', 'updraftplus-cleaner' ), $label );
                if ( $delete_remote ) {
                    $result['deleted_remote'][] = sprintf( __( '[DRY-RUN] Regular remote: %s', 'updraftplus-cleaner' ), $label );
                }
                continue;
            }
            // Delete locally
            $local_files = udpc_find_local_files_for_set( $dir, $nonce, (int) $ts_key );
            if ( empty( $local_files ) ) {
                $result['deleted_remote_only'][] = $nonce;
            }
            foreach ( $local_files as $file ) {
                if ( @unlink( $file ) ) {
                    $result['deleted_local'][] = basename( $file );
                } else {
                    $result['errors'][] = sprintf( __( 'Local: could not delete: %s', 'updraftplus-cleaner' ), basename( $file ) );
                }
            }
            // Delete remotely
            if ( $delete_remote ) {
                $remote_log = [];
                udpc_delete_remote_set( (int) $ts_key, $backup, $remote_log );
                foreach ( $remote_log as $entry ) {
                    $result['deleted_remote'][] = $entry;
                }
            }
            // DB-Eintrag entfernen
            udpc_remove_db_entry( (int) $ts_key );
        }
    }

    // Save the log directly (no cron reset, no array_merge with defaults)
    $all_opts = get_option( UDPC_OPTION, [] );
    $log = isset( $all_opts['log_entries'] ) ? $all_opts['log_entries'] : [];
    array_unshift( $log, $result );
    $all_opts['log_entries'] = array_slice( $log, 0, 20 );
    update_option( UDPC_OPTION, $all_opts );

    return $result;
}

/**
 * Finds local files for a set by nonce or timestamp.
 */
function udpc_find_local_files_for_set( $dir, $nonce, $timestamp ) {
    if ( $nonce ) {
        // Schema 1: backup_DATE_SITE_NONCE_TYPE.ext  (neuere UD-Versionen)
        $matches = glob( $dir . 'backup_*_' . $nonce . '_*' );
        if ( $matches ) return array_filter( $matches, fn($f) => !str_ends_with($f, '.txt') );
        // Schema 2: backup_DATE_SITE_NONCE-TYPE.ext  (older UD versions)
        $matches = glob( $dir . 'backup_*_' . $nonce . '-*' );
        if ( $matches ) return array_filter( $matches, fn($f) => !str_ends_with($f, '.txt') );
        // Schema 3: anything containing the nonce (general fallback)
        $matches = glob( $dir . '*' . $nonce . '*' );
        if ( $matches ) return array_filter( $matches, fn($f) => !str_ends_with($f, '.txt') );
    }
    // Fallback: by date
    $date_prefix = 'backup_' . date( 'Y-m-d-Hi', $timestamp );
    $all = glob( $dir . $date_prefix . '*' );
    return array_filter( $all ?: [], fn($f) => !str_ends_with($f, '.txt') );
}

/**
 * Removes the DB entry from updraft_backup_history.
 */
function udpc_remove_db_entry( $timestamp ) {
    $history = get_option( 'updraft_backup_history', [] );
    if ( ! is_array( $history ) ) return;
    foreach ( array_keys( $history ) as $ts_key ) {
        if ( abs( (int) $ts_key - $timestamp ) < 120 ) {
            unset( $history[ $ts_key ] );
        }
    }
    update_option( 'updraft_backup_history', $history );
}

/* =========================================================
   Detect remote services (for the status display)
   ========================================================= */

function udpc_get_configured_services() {
    $services_raw = get_option( 'updraft_service', [] );
    $services = is_array( $services_raw ) ? $services_raw : [ $services_raw ];
    $services = array_filter( $services, fn( $s ) => ! empty( $s ) && 'none' !== $s );
    return array_values( $services );
}

/* =========================================================
   Admin
   ========================================================= */

add_action( 'admin_menu', 'udpc_add_menu' );

function udpc_add_menu() {
    add_options_page(
        'Cleaner for UpdraftPlus',
        'Cleaner for UpdraftPlus',
        'manage_options',
        UDPC_SLUG,
        'udpc_settings_page'
    );
}

/**
 * Reliably highlights "Settings → Cleaner for UpdraftPlus" in the admin menu.
 * Runs late (priority 999) so other plugins do not override the highlighting.
 */
function udpc_menu_parent_file( $parent_file ) {
    global $plugin_page;
    return ( UDPC_SLUG === $plugin_page ) ? 'options-general.php' : $parent_file;
}
function udpc_menu_submenu_file( $submenu_file ) {
    global $plugin_page;
    return ( UDPC_SLUG === $plugin_page ) ? UDPC_SLUG : $submenu_file;
}
add_filter( 'parent_file',  'udpc_menu_parent_file',  999 );
add_filter( 'submenu_file', 'udpc_menu_submenu_file', 999 );

/**
 * Target URL for the old page address (options-general.php?page=updraftplus-cleaner) or ''.
 * Other parameters (e.g. udpc_saved) are preserved.
 */
function udpc_legacy_redirect_url() {
    global $pagenow;
    if ( 'options-general.php' === $pagenow && isset( $_GET['page'] ) && UDPC_LEGACY_SLUG === $_GET['page'] ) {
        return add_query_arg( 'page', UDPC_SLUG );
    }
    return '';
}
add_action( 'admin_init', function() {
    $url = udpc_legacy_redirect_url();
    if ( $url ) {
        wp_safe_redirect( $url );
        exit;
    }
} );

/**
 * Outputs a text with a few allowed markup tags (strong, em, small, br).
 * The tags are inserted via %-placeholders so they do not appear in the translation.
 */
function udpc_kses( $html ) {
    return wp_kses( $html, [
        'strong' => [],
        'em'     => [],
        'br'     => [],
        'small'  => [ 'style' => [] ],
    ] );
}

add_action( 'admin_init', 'udpc_handle_actions' );

function udpc_handle_actions() {
    if ( ! current_user_can( 'manage_options' ) ) return;

    if ( isset( $_POST['udpc_save'] ) && check_admin_referer( 'udpc_settings' ) ) {
        $schedule = isset( $_POST['schedule'] ) ? sanitize_key( wp_unslash( $_POST['schedule'] ) ) : 'daily';
        $old_opts = udpc_get_opts();
        $new_opts = [
            'keep_sets'     => max( 1, (int) ( $_POST['keep_sets'] ?? 1 ) ),
            // With tiered retention active the two fields are disabled (not submitted): keep the old value
            'keep_regular'  => max( 0, (int) ( $_POST['keep_regular'] ?? $old_opts['keep_regular'] ) ),
            'min_age_days'         => min( 3650, max( 0, (int) ( $_POST['min_age_days'] ?? 0 ) ) ),
            'min_age_regular_days' => min( 3650, max( 0, (int) ( $_POST['min_age_regular_days'] ?? $old_opts['min_age_regular_days'] ) ) ),
            'gfs_enabled'   => ! empty( $_POST['gfs_enabled'] ),
            'gfs_hours'     => min( 720, max( 0, (int) ( $_POST['gfs_hours'] ?? 0 ) ) ),
            'gfs_daily'     => min( 365, max( 0, (int) ( $_POST['gfs_daily'] ?? 0 ) ) ),
            'gfs_weekly'    => min( 520, max( 0, (int) ( $_POST['gfs_weekly'] ?? 0 ) ) ),
            'gfs_monthly'   => min( 240, max( 0, (int) ( $_POST['gfs_monthly'] ?? 0 ) ) ),
            'gfs_yearly'    => min( 100, max( 0, (int) ( $_POST['gfs_yearly'] ?? 0 ) ) ),
            'auto_clean'    => ! empty( $_POST['auto_clean'] ),
            'schedule'      => in_array( $schedule, [ 'hourly', 'twicedaily', 'daily', 'weekly' ], true ) ? $schedule : 'daily',
            'dry_run'       => ! empty( $_POST['dry_run'] ),
            'delete_remote' => ! empty( $_POST['delete_remote'] ),
        ];
        $new_opts['configured'] = true;
        // Save options without cron reset
        udpc_save_opts( $new_opts, false );
        // Reset cron separately
        udpc_clear_cron();
        if ( ! empty( $new_opts['auto_clean'] ) ) {
            wp_schedule_event( time() + 300, $new_opts['schedule'], UDPC_CRON_HOOK );
        }
        wp_redirect( add_query_arg( 'udpc_saved', '1', menu_page_url( UDPC_SLUG, false ) ) );
        exit;
    }

    if ( isset( $_GET['udpc_fix_cron'] ) && check_admin_referer( 'udpc_fix_cron' ) ) {
        udpc_clear_cron();
        $opts = udpc_get_opts();
        if ( ! empty( $opts['auto_clean'] ) ) {
            wp_schedule_event( time() + 60, $opts['schedule'], UDPC_CRON_HOOK );
        }
        wp_redirect( add_query_arg( 'udpc_cron_fixed', '1', menu_page_url( UDPC_SLUG, false ) ) );
        exit;
    }

    if ( isset( $_POST['udpc_run'] ) && check_admin_referer( 'udpc_settings' ) ) {
        $result = udpc_run_cleanup();
        set_transient( 'udpc_last_result', $result, 300 );
        wp_redirect( add_query_arg( 'udpc_ran', '1', menu_page_url( UDPC_SLUG, false ) ) );
        exit;
    }
}

/**
 * Is the backup set an automatic backup before an update?
 */
function udpc_is_pre_update( $backup ) {
    return ! empty( $backup['autobackup'] )
        || ( isset( $backup['label'] ) && $backup['label'] === 'Automatische Sicherung vor Update' );
}

function udpc_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) wp_die( esc_html__( 'No access.', 'updraftplus-cleaner' ) );

    $opts        = udpc_get_opts();
    $dir         = udpc_get_backup_dir();
    $all_history = udpc_get_history_sets( false );  // all sets (for counters and table)
    $history     = udpc_get_history_sets( true );   // pre-update sets only
    $services    = udpc_get_configured_services();
    $ud_aktiv    = (bool) udpc_get_updraftplus();
    ?>
    <div class="wrap">
        <h1>🗑️ Cleaner for UpdraftPlus <span style="font-size:13px;font-weight:normal;color:#666;">v<?php echo esc_html( UDPC_VERSION ); ?></span></h1>
        <p class="description"><?php echo esc_html__( 'Independent plugin – not affiliated with or endorsed by UpdraftPlus or Team Updraft.', 'updraftplus-cleaner' ); ?></p>

        <?php if ( isset( $_GET['udpc_saved'] ) ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>✅ <?php esc_html_e( 'Settings saved.', 'updraftplus-cleaner' ); ?>
                <?php if ( ! empty( $opts['auto_clean'] ) ) : ?>
                    – <?php echo udpc_kses( sprintf( __( 'Automatic cleanup is active. To run it right away, click %s.', 'updraftplus-cleaner' ), '<strong>' . esc_html__( '▶️ Clean up now', 'updraftplus-cleaner' ) . '</strong>' ) ); ?>
                <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if ( empty( $opts['configured'] ) ) : ?>
            <div class="notice notice-warning">
                <p>⚠️ <?php echo udpc_kses( sprintf( __( '%1$sNot configured yet.%2$s Please review the settings and click %3$sSave%4$s once – only then is automatic cleanup enabled.', 'updraftplus-cleaner' ), '<strong>', '</strong>', '<strong>', '</strong>' ) ); ?></p>
            </div>
        <?php endif; ?>

        <?php if ( ! $ud_aktiv ) : ?>
            <div class="notice notice-warning"><p>⚠️ <?php echo udpc_kses( sprintf( __( '%1$sUpdraftPlus is not active.%2$s Remote deletion is not available. Only local files can be cleaned up.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p></div>
        <?php endif; ?>

        <?php
        // Detect duplicate cron entries
        $cron_count = 0;
        foreach ( (array) _get_cron_array() as $hooks ) {
            if ( isset( $hooks[ UDPC_CRON_HOOK ] ) ) $cron_count += count( $hooks[ UDPC_CRON_HOOK ] );
        }
        if ( $cron_count > 1 ) : ?>
            <div class="notice notice-warning is-dismissible">
                <p>⚠️ <?php echo udpc_kses( sprintf( __( '%1$s%2$d duplicate cron entries%3$s found (bug from an earlier version).', 'updraftplus-cleaner' ), '<strong>', $cron_count, '</strong>' ) ); ?>
                   <a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'udpc_fix_cron', '1', menu_page_url( UDPC_SLUG, false ) ), 'udpc_fix_cron' ) ); ?>"><?php esc_html_e( 'Clean up now', 'updraftplus-cleaner' ); ?></a>
                </p>
            </div>
        <?php endif; ?>

        <?php
        $last = get_transient( 'udpc_last_result' );
        // Fallback: letzten Log-Eintrag verwenden falls Transient abgelaufen
        if ( isset( $_GET['udpc_ran'] ) && ! $last && ! empty( $opts['log_entries'] ) ) {
            $last = $opts['log_entries'][0];
        }
        if ( isset( $_GET['udpc_ran'] ) && $last ) :
            delete_transient( 'udpc_last_result' );
        ?>
            <?php if ( ! empty( $last['skipped'] ) ) : ?>
                <div class="notice notice-warning is-dismissible"><p><?php echo esc_html( $last['reason'] ); ?></p></div>
            <?php else : ?>
            <div class="notice notice-info is-dismissible">
                <p><strong><?php
                    if ( $last['dry_run'] ) {
                        esc_html_e( '🔍 Simulation run completed', 'updraftplus-cleaner' );
                    } elseif ( $last['sets_deleted'] > 0 ) {
                        esc_html_e( '✅ Cleanup completed', 'updraftplus-cleaner' );
                    } else {
                        esc_html_e( 'ℹ️ Cleanup completed', 'updraftplus-cleaner' );
                    }
                ?></strong> – <?php echo esc_html( $last['timestamp'] ); ?></p>
                <p>
                    <strong><?php esc_html_e( 'Pre-update:', 'updraftplus-cleaner' ); ?></strong>
                    <?php echo esc_html( sprintf( __( '%d found', 'updraftplus-cleaner' ), (int) $last['sets'] ) ); ?> &nbsp;|&nbsp;
                    <?php echo esc_html( sprintf( __( '%d kept', 'updraftplus-cleaner' ), count( $last['kept'] ) ) ); ?> &nbsp;|&nbsp;
                    <?php echo esc_html( sprintf( __( '%d deleted', 'updraftplus-cleaner' ), (int) $last['sets_deleted'] ) ); ?>
                    <?php if ( ! empty( $last['sets_regular'] ) || ! empty( $last['keep_regular'] ) ) : ?>
                    &nbsp;&nbsp;<strong><?php esc_html_e( 'Regular:', 'updraftplus-cleaner' ); ?></strong>
                    <?php echo esc_html( sprintf( __( '%d found', 'updraftplus-cleaner' ), (int) ( $last['sets_regular'] ?? 0 ) ) ); ?> &nbsp;|&nbsp;
                    <?php echo esc_html( sprintf( __( '%d deleted', 'updraftplus-cleaner' ), (int) ( $last['sets_regular_deleted'] ?? 0 ) ) ); ?>
                    <?php endif; ?>
                    &nbsp;&nbsp;<strong><?php esc_html_e( 'Remote actions:', 'updraftplus-cleaner' ); ?></strong> <?php echo count( $last['deleted_remote'] ); ?>
                    &nbsp;|&nbsp;<strong><?php esc_html_e( 'Errors:', 'updraftplus-cleaner' ); ?></strong> <?php echo count( $last['errors'] ); ?>
                    <?php if ( ! empty( $last['deleted_remote_only'] ) ) : ?>
                    <br><small style="color:#888;">ℹ️ <?php echo esc_html( sprintf( __( '%d set(s) exist only remotely – this is normal.', 'updraftplus-cleaner' ), count( $last['deleted_remote_only'] ) ) ); ?></small>
                    <?php endif; ?>
                </p>
                <?php if ( $last['deleted_local'] ) : ?>
                    <details><summary><?php echo esc_html( sprintf( __( 'Deleted locally (%d)', 'updraftplus-cleaner' ), count( $last['deleted_local'] ) ) ); ?></summary>
                        <ul style="font-size:12px;"><?php foreach ( $last['deleted_local'] as $f ) echo '<li>' . esc_html( $f ) . '</li>'; ?></ul>
                    </details>
                <?php endif; ?>
                <?php if ( $last['deleted_remote'] ) : ?>
                    <details><summary><?php echo esc_html( sprintf( __( 'Remote log (%d)', 'updraftplus-cleaner' ), count( $last['deleted_remote'] ) ) ); ?></summary>
                        <ul style="font-size:12px;"><?php foreach ( $last['deleted_remote'] as $f ) echo '<li>' . esc_html( $f ) . '</li>'; ?></ul>
                    </details>
                <?php endif; ?>
                <?php if ( $last['errors'] ) : ?>
                    <p style="color:red;font-weight:bold;">⚠️ <?php echo esc_html( sprintf( __( 'Errors/notes (%d):', 'updraftplus-cleaner' ), count( $last['errors'] ) ) ); ?></p>
                    <ul style="font-size:12px;color:red;"><?php foreach ( $last['errors'] as $e ) echo '<li>' . esc_html( $e ) . '</li>'; ?></ul>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        <?php endif; ?>

        <style>
            .udpc-cols { display:grid; grid-template-columns:minmax(0,3fr) minmax(0,2fr); gap:24px; max-width:1400px; margin-top:16px; }
            .udpc-cols .form-table th { width:170px; }
            .udpc-gfs-row { white-space:nowrap; }
            .udpc-gfs-row select { vertical-align:baseline; }
            @media (max-width:1100px) { .udpc-cols { grid-template-columns:minmax(0,1fr); } }
        </style>
        <div class="udpc-cols">

            <!-- EINSTELLUNGEN -->
            <div>
                <h2>⚙️ <?php esc_html_e( 'Settings', 'updraftplus-cleaner' ); ?></h2>
                <form method="post" action="">
                    <?php wp_nonce_field( 'udpc_settings' ); ?>
                    <table class="form-table">
                        <tr>
                            <th><label for="keep_sets"><?php esc_html_e( 'Keep pre-update sets', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="keep_sets" name="keep_sets"
                                       value="<?php echo (int) $opts['keep_sets']; ?>"
                                       min="1" max="99" class="small-text">
                                <p class="description"><?php echo udpc_kses( sprintf( __( 'Recommended: %1$s1%2$s – otherwise pre-update sets use up UpdraftPlus\'s retention and push out regular backups. Only the newest %3$sN%4$s sets are kept, all older ones are deleted.', 'updraftplus-cleaner' ), '<strong>', '</strong>', '<em>', '</em>' ) ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="min_age_days"><?php esc_html_e( 'Pre-update: minimum age (days)', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="min_age_days" name="min_age_days"
                                       value="<?php echo (int) $opts['min_age_days']; ?>"
                                       min="0" max="3650" class="small-text">
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s = no minimum age. A pre-update set is only deleted if it is not among the newest %3$sN%4$s sets and is older than this number of days. Newer sets are always kept.', 'updraftplus-cleaner' ), '<strong>', '</strong>', '<em>', '</em>' ) ); ?></p>
                            </td>
                        </tr>
                        <?php
                        $gfs_on   = ! empty( $opts['gfs_enabled'] );
                        $gfs_str  = udpc_gfs_strings();
                        $gfs_desc = udpc_gfs_describe( $opts['gfs_daily'], $opts['gfs_weekly'], $opts['gfs_monthly'], $opts['gfs_yearly'], $opts['gfs_hours'], udpc_updraft_interval_hours() );
                        ?>
                        <tr>
                            <th><label for="keep_regular"><?php esc_html_e( 'Keep regular backups', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="keep_regular" name="keep_regular"
                                       value="<?php echo (int) ( $gfs_on ? $gfs_desc['sum'] : $opts['keep_regular'] ); ?>"
                                       data-orig="<?php echo (int) $opts['keep_regular']; ?>"
                                       min="0" max="99" class="small-text"<?php disabled( $gfs_on ); ?>>
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s = do not clean up regular backups (UpdraftPlus manages them itself via its own retention setting). With a value above 0, only the newest sets are kept and older ones are deleted.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="min_age_regular_days"><?php esc_html_e( 'Regular: minimum age (days)', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="min_age_regular_days" name="min_age_regular_days"
                                       value="<?php echo (int) $opts['min_age_regular_days']; ?>"
                                       min="0" max="3650" class="small-text"<?php disabled( $gfs_on ); ?>>
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s = no minimum age. Only applies if the number of regular backups to keep is greater than 0: a regular set is then only deleted if it is not among the newest sets and is older than this number of days.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="gfs_enabled"><?php esc_html_e( 'Regular: tiered retention', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="gfs_enabled" name="gfs_enabled"
                                       <?php checked( $opts['gfs_enabled'] ); ?>>
                                <label for="gfs_enabled"><?php esc_html_e( 'Thin out older regular backups (the newest backup is always kept)', 'updraftplus-cleaner' ); ?></label>
                                <div id="udpc-gfs-rows" style="margin:10px 0 4px;line-height:2.2;<?php echo $gfs_on ? '' : 'opacity:.55;'; ?>">
                                    <?php foreach ( [ 'hours', 'daily', 'weekly', 'monthly', 'yearly' ] as $tier ) : ?>
                                        <div class="udpc-gfs-row"><?php echo sprintf( esc_html( $gfs_str[ $tier ] ), udpc_gfs_select( $tier, $opts[ 'gfs_' . $tier ] ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
                                    <?php endforeach; ?>
                                </div>
                                <p class="description" id="udpc-gfs-total"><?php echo esc_html( $gfs_desc['text'] ); ?></p>
                                <?php
                                $ud_ret    = udpc_updraft_retention();
                                $warn_show = $gfs_on && $ud_ret && $gfs_desc['sum'] > 0 && min( $ud_ret['files'], $ud_ret['db'] ) < $gfs_desc['sum'];
                                ?>
                                <p id="udpc-gfs-warn" class="notice notice-warning inline" style="padding:8px 12px;margin:8px 0;<?php echo $warn_show ? '' : 'display:none;'; ?>"><?php
                                    if ( $ud_ret ) echo esc_html( sprintf( $gfs_str['warn'], $ud_ret['files'], $ud_ret['db'], $gfs_desc['sum'] ) );
                                ?></p>
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s switches a tier off. While tiered retention is active, “Keep regular backups” shows the total number and is disabled, as is “Regular: minimum age”.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p>
                                <script>
                                (function () {
                                    var S = <?php echo wp_json_encode( $gfs_str ); ?>;
                                    var R = <?php echo wp_json_encode( $ud_ret ); ?>;
                                    var tiers = [ 'gfs_daily', 'gfs_weekly', 'gfs_monthly', 'gfs_yearly' ];
                                    var hoursId = 'gfs_hours';
                                    var IV = <?php echo (int) udpc_updraft_interval_hours(); ?>;
                                    var $ = function ( id ) { return document.getElementById( id ); };
                                    function render() {
                                        var t = 0, i, v, h, sum, on = $( 'gfs_enabled' ).checked;
                                        for ( i = 0; i < tiers.length; i++ ) {
                                            v = parseInt( $( tiers[ i ] ).value, 10 );
                                            t += ( isNaN( v ) || v < 0 ) ? 0 : v;
                                        }
                                        h = parseInt( $( hoursId ).value, 10 );
                                        h = ( isNaN( h ) || h < 0 ) ? 0 : h;
                                        sum = t + Math.ceil( h / IV );
                                        $( 'udpc-gfs-total' ).textContent = h ? S.total_h.replace( '%1$d', sum ).replace( '%2$d', h ).replace( '%3$d', Math.ceil( h / IV ) ).replace( '%4$d', t ) : ( t ? S.total.replace( '%d', t ) : S.none );
                                        $( 'udpc-gfs-rows' ).style.opacity = on ? '' : '.55';
                                        var warn = $( 'udpc-gfs-warn' );
                                        if ( R && on && sum > 0 && Math.min( R.files, R.db ) < sum ) {
                                            warn.textContent = S.warn.replace( '%1$d', R.files ).replace( '%2$d', R.db ).replace( '%3$d', sum );
                                            warn.style.display = '';
                                        } else {
                                            warn.style.display = 'none';
                                        }
                                        var keep = $( 'keep_regular' ), age = $( 'min_age_regular_days' );
                                        if ( on ) {
                                            keep.value = sum;
                                        } else {
                                            keep.value = keep.getAttribute( 'data-orig' );
                                        }
                                        keep.disabled = on;
                                        age.disabled = on;
                                    }
                                    for ( var i = 0; i < tiers.length; i++ ) $( tiers[ i ] ).addEventListener( 'change', render );
                                    $( hoursId ).addEventListener( 'change', render );
                                    $( 'gfs_enabled' ).addEventListener( 'change', render );
                                    render();
                                })();
                                </script>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="delete_remote"><?php esc_html_e( 'Delete remote backups', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="delete_remote" name="delete_remote"
                                       <?php checked( $opts['delete_remote'] ); ?>>
                                <label for="delete_remote"><?php esc_html_e( 'Also delete outdated backups on remote storage', 'updraftplus-cleaner' ); ?></label>
                                <?php if ( ! empty( $services ) ) : ?>
                                    <p class="description"><?php esc_html_e( 'Configured services:', 'updraftplus-cleaner' ); ?>
                                        <strong><?php echo esc_html( implode( ', ', $services ) ); ?></strong>
                                    </p>
                                <?php elseif ( $ud_aktiv ) : ?>
                                    <p class="description" style="color:#888;"><?php esc_html_e( 'No remote storage configured in UpdraftPlus.', 'updraftplus-cleaner' ); ?></p>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="auto_clean"><?php esc_html_e( 'Clean up automatically', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="auto_clean" name="auto_clean"
                                       <?php checked( $opts['auto_clean'] ); ?>>
                                <label for="auto_clean"><?php esc_html_e( 'Enable WP-Cron job', 'updraftplus-cleaner' ); ?></label>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="schedule"><?php esc_html_e( 'Frequency', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <select id="schedule" name="schedule">
                                    <?php
                                    $schedules = [
                                        'hourly'     => __( 'Hourly', 'updraftplus-cleaner' ),
                                        'twicedaily' => __( 'Twice daily', 'updraftplus-cleaner' ),
                                        'daily'      => __( 'Daily', 'updraftplus-cleaner' ),
                                        'weekly'     => __( 'Weekly', 'updraftplus-cleaner' ),
                                    ];
                                    foreach ( $schedules as $val => $label ) {
                                        printf( '<option value="%s" %s>%s</option>', esc_attr( $val ), selected( $opts['schedule'], $val, false ), esc_html( $label ) );
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="dry_run"><?php esc_html_e( 'Simulation mode', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="dry_run" name="dry_run"
                                       <?php checked( $opts['dry_run'] ); ?>>
                                <label for="dry_run"><?php esc_html_e( 'Only simulate – do not actually delete anything', 'updraftplus-cleaner' ); ?></label>
                            </td>
                        </tr>
                    </table>
                    <p class="submit">
                        <button type="submit" name="udpc_save" class="button-primary"><?php esc_html_e( '💾 Save', 'updraftplus-cleaner' ); ?></button>
                    </p>
                </form>

                <form method="post" action="">
                    <?php wp_nonce_field( 'udpc_settings' ); ?>
                    <?php if ( $opts['dry_run'] ) : ?>
                        <p style="color:#b45309;">⚠️ <?php esc_html_e( 'Simulation mode is active – nothing will be deleted.', 'updraftplus-cleaner' ); ?></p>
                    <?php endif; ?>
                    <p>
                        <button type="submit" name="udpc_run" class="button button-secondary">
                            <?php esc_html_e( '▶️ Clean up now', 'updraftplus-cleaner' ); ?>
                        </button>
                    </p>
                </form>

                <?php if ( ! empty( $opts['auto_clean'] ) ) :
                    $next = wp_next_scheduled( UDPC_CRON_HOOK );
                    if ( $next && $next > time() ) : ?>
                        <p style="color:#666;font-size:12px;">
                            ⏰ <?php echo udpc_kses( sprintf( __( 'Next automatic cleanup: %s', 'updraftplus-cleaner' ), '<strong>' . esc_html( wp_date( 'j. F Y, H:i', $next ) ) . '</strong>' ) ); ?>
                        </p>
                    <?php else : ?>
                        <p style="color:#888;font-size:12px;">
                            ℹ️ <?php esc_html_e( 'Automatically active – cleanup runs on the next WordPress page view after the scheduled interval.', 'updraftplus-cleaner' ); ?><br>
                            <small>(<?php esc_html_e( 'WP-Cron may be replaced by a server cron job on this hosting – that is normal.', 'updraftplus-cleaner' ); ?>)</small>
                        </p>
                    <?php endif;
                endif; ?>
            </div>

            <!-- BACKUP OVERVIEW -->
            <div>
                <h2>📂 <?php esc_html_e( 'Pre-update backups', 'updraftplus-cleaner' ); ?></h2>
                <p style="color:#666;font-size:12px;"><?php esc_html_e( 'Directory:', 'updraftplus-cleaner' ); ?> <code><?php echo esc_html( $dir ); ?></code></p>
                <?php
                $regular_sets = array_filter( $all_history, function ( $b ) {
                    return ! udpc_is_pre_update( $b );
                } );
                $reg_decisions = udpc_regular_decisions( array_keys( array_filter( $regular_sets, function ( $b ) { return ! udpc_is_locked( $b ); } ) ), $opts );
                ?>
                <p style="font-size:12px;">
                    <?php esc_html_e( 'All backups:', 'updraftplus-cleaner' ); ?> <strong><?php echo count( $all_history ); ?></strong> &nbsp;|&nbsp;
                    <?php esc_html_e( 'Pre-update:', 'updraftplus-cleaner' ); ?> <strong><?php echo count( $history ); ?></strong> &nbsp;|&nbsp;
                    <?php esc_html_e( 'Regular:', 'updraftplus-cleaner' ); ?> <strong><?php echo count( $regular_sets ); ?></strong>
                    <?php if ( ! empty( $opts['gfs_enabled'] ) ) : ?>
                    <br><span style="color:#27ae60;">✅ <?php echo esc_html( sprintf( __( 'Pre-update: keep the newest %d.', 'updraftplus-cleaner' ), (int) $opts['keep_sets'] ) ); ?></span>
                    <br><span style="color:#27ae60;">🗓️ <?php echo esc_html( sprintf( __( 'Regular (tiered): keep one backup for each of the last %1$d days, %2$d weeks, %3$d months and %4$d years (0 = tier off).', 'updraftplus-cleaner' ), (int) $opts['gfs_daily'], (int) $opts['gfs_weekly'], (int) $opts['gfs_monthly'], (int) $opts['gfs_yearly'] ) ); ?></span>
                    <?php elseif ( $opts['keep_regular'] > 0 ) : ?>
                    <br><span style="color:#27ae60;">✅ <?php echo esc_html( sprintf( __( 'Pre-update: keep the newest %1$d. Regular: keep the newest %2$d.', 'updraftplus-cleaner' ), (int) $opts['keep_sets'], (int) $opts['keep_regular'] ) ); ?></span>
                    <?php else : ?>
                    <br><span style="color:#27ae60;">✅ <?php echo esc_html( sprintf( __( 'Pre-update: keep the newest %d. Regular backups are not cleaned up.', 'updraftplus-cleaner' ), (int) $opts['keep_sets'] ) ); ?></span>
                    <?php endif; ?>
                    <?php if ( (int) $opts['min_age_days'] > 0 || ( empty( $opts['gfs_enabled'] ) && (int) $opts['min_age_regular_days'] > 0 ) ) : ?>
                    <br><span style="color:#27ae60;">⏳ <?php echo esc_html( sprintf( __( 'Minimum age before deletion: pre-update %1$d days, regular %2$d days (0 = no minimum age).', 'updraftplus-cleaner' ), (int) $opts['min_age_days'], (int) $opts['min_age_regular_days'] ) ); ?></span>
                    <?php endif; ?>
                </p>

                <?php if ( empty( $all_history ) ) : ?>
                    <p><em><?php esc_html_e( 'No backups found.', 'updraftplus-cleaner' ); ?></em></p>
                <?php else :
                    $pre_i = 0; $reg_i = 0;
                ?>
                    <table class="widefat striped" style="font-size:12px;">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Date', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Type', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Services', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Status', 'updraftplus-cleaner' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ( $all_history as $ts_key => $backup ) :
                            $is_pre       = udpc_is_pre_update( $backup );
                            $set_services = isset( $backup['service'] ) ? (array) $backup['service'] : [];
                            $set_services = array_filter( $set_services, fn( $s ) => $s && 'none' !== $s );

                            $is_lock = udpc_is_locked( $backup );
                            if ( $is_pre ) {
                                if ( ! $is_lock ) $pre_i++;
                                $decision   = $is_lock ? 'locked' : udpc_retention_decision( $pre_i, (int) $ts_key, (int) $opts['keep_sets'], (int) $opts['min_age_days'] );
                                $age_days   = (int) $opts['min_age_days'];
                                $type_label = '<span style="color:#0073aa;font-weight:bold;">' . esc_html__( '⬆ Pre-update', 'updraftplus-cleaner' ) . '</span>';
                            } else {
                                $reg_i++;
                                $decision   = $is_lock ? 'locked' : ( $reg_decisions[ (int) $ts_key ] ?? 'newest' );
                                $age_days   = (int) $opts['min_age_regular_days'];
                                $type_label = '<span style="color:#555;">' . esc_html__( '● Regular', 'updraftplus-cleaner' ) . '</span>';
                            }
                            $keep_this = 'delete' !== $decision;
                        ?>
                            <tr>
                                <td><?php echo esc_html( wp_date( 'j.n.Y H:i', (int) $ts_key ) ); ?></td>
                                <td><?php echo $type_label; // bereits escaped ?></td>
                                <td>
                                    <?php if ( $set_services ) : ?>
                                        <?php echo esc_html( implode( ', ', $set_services ) ); ?>
                                    <?php else : ?>
                                        <span style="color:#aaa;"><?php esc_html_e( 'local only', 'updraftplus-cleaner' ); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ( $keep_this ) : ?>
                                        <span style="color:green;"><?php
                                            switch ( $decision ) {
                                                case 'locked':
                                                    esc_html_e( '🔒 Locked – never deleted', 'updraftplus-cleaner' );
                                                    break;
                                                case 'young':
                                                    echo esc_html( sprintf( __( '✅ Keep (younger than %d days)', 'updraftplus-cleaner' ), $age_days ) );
                                                    break;
                                                case 'recent':
                                                    echo esc_html( sprintf( __( '✅ Keep (within the last %d hours)', 'updraftplus-cleaner' ), (int) $opts['gfs_hours'] ) );
                                                    break;
                                                case 'daily':
                                                    esc_html_e( '✅ Keep (newest of the day)', 'updraftplus-cleaner' );
                                                    break;
                                                case 'weekly':
                                                    esc_html_e( '✅ Keep (newest of the week)', 'updraftplus-cleaner' );
                                                    break;
                                                case 'monthly':
                                                    esc_html_e( '✅ Keep (newest of the month)', 'updraftplus-cleaner' );
                                                    break;
                                                case 'yearly':
                                                    esc_html_e( '✅ Keep (newest of the year)', 'updraftplus-cleaner' );
                                                    break;
                                                default:
                                                    esc_html_e( '✅ Keep', 'updraftplus-cleaner' );
                                            }
                                        ?></span>
                                    <?php else : ?>
                                        <span style="color:red;"><?php
                                            echo ( $opts['delete_remote'] && $set_services )
                                                ? esc_html__( '🗑️ Delete (local+remote)', 'updraftplus-cleaner' )
                                                : esc_html__( '🗑️ Delete (local)', 'updraftplus-cleaner' );
                                        ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <?php if ( ! empty( $opts['log_entries'] ) ) : ?>
                    <h2 style="margin-top:24px;">📋 <?php esc_html_e( 'Recent runs', 'updraftplus-cleaner' ); ?></h2>
                    <table class="widefat striped" style="font-size:11px;">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Time', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Pre-upd.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Kept', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Del.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Reg.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Reg. del.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Rem.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Err.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Mode', 'updraftplus-cleaner' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ( array_slice( $opts['log_entries'], 0, 10 ) as $entry ) :
                            if ( ! isset( $entry['kept'] ) ) continue; // ignore skipped runs without statistics ?>
                            <tr>
                                <td><?php echo esc_html( $entry['timestamp'] ); ?></td>
                                <td><?php echo (int) $entry['sets']; ?></td>
                                <td><?php echo count( $entry['kept'] ); ?></td>
                                <td><?php echo (int) $entry['sets_deleted']; ?></td>
                                <td><?php echo (int) ( $entry['sets_regular'] ?? 0 ); ?></td>
                                <td><?php echo (int) ( $entry['sets_regular_deleted'] ?? 0 ); ?></td>
                                <td><?php echo isset( $entry['deleted_remote'] ) ? count( $entry['deleted_remote'] ) : '–'; ?></td>
                                <td><?php echo count( $entry['errors'] ); ?></td>
                                <td><?php echo $entry['dry_run'] ? '🔍' : '✅'; ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <!-- CHANGELOG -->
                <h2 style="margin-top:24px;">📋 <?php esc_html_e( 'Recently changed', 'updraftplus-cleaner' ); ?></h2>
                <?php
                $latest = array_slice( udpc_get_changelog(), 0, 1, true );
                foreach ( $latest as $ver => $info ) : ?>
                    <p style="margin:6px 0 2px;"><strong>v<?php echo esc_html( $ver ); ?></strong>
                       <span style="color:#888;font-size:11px;"><?php echo esc_html( $info['date'] ); ?></span></p>
                    <ul style="margin:0 0 6px 16px;font-size:12px;list-style:disc;">
                        <?php foreach ( $info['changes'] as $c ) : ?>
                            <li><?php echo esc_html( $c ); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
    <?php
}

add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), function ( $links ) {
    array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . UDPC_SLUG ) ) . '">' . esc_html__( 'Settings', 'updraftplus-cleaner' ) . '</a>' );
    return $links;
} );
