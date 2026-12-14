<?php
/**
 * Plugin Name:       Cleaner for UpdraftPlus
 * Description:       Löscht automatisch veraltete UpdraftPlus-Sicherungen lokal UND auf Remote-Speichern (Google Drive, S3, Dropbox, …). Unabhängiges Plugin, nicht mit UpdraftPlus verbunden.
 * Version:           2.13.5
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
 * Automatic updates via the public GitHub repo.
 *
 * Only called in the backend, on cron and in WP-CLI (see below): updates are only
 * checked and installed there, so the frontend does not load the ~20 updater files.
 */
function udpc_init_updater() {
    if ( ! file_exists( __DIR__ . '/vendor/plugin-update-checker/plugin-update-checker.php' ) ) {
        return;
    }
    require_once __DIR__ . '/vendor/plugin-update-checker/plugin-update-checker.php';

    $udpc_update_checker = YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
        'https://github.com/Michele64/updraftplus-cleaner/',
        __FILE__,
        'updraftplus-cleaner'
    );

    // Optionales GitHub-Token gegen 403-Fehler (Rate-Limit bei Shared-Hosting-IPs).
    // Je Seite in der wp-config.php setzen: define( 'UDPC_GITHUB_TOKEN', 'github_pat_...' );
    if ( defined( 'UDPC_GITHUB_TOKEN' ) && UDPC_GITHUB_TOKEN ) {
        $udpc_update_checker->setAuthentication( UDPC_GITHUB_TOKEN );
    }

    // Das „Details anzeigen"-Popup nutzt die readme.txt (Deutsch). Liegt für die
    // aktuelle Sprache eine readme-{locale}.txt daneben, ersetzt sie die Abschnitte.
    $udpc_update_checker->addResultFilter(
        function ( $info ) {
            $locale = function_exists( 'get_user_locale' ) ? get_user_locale() : get_locale();
            $file   = __DIR__ . '/readme-' . $locale . '.txt';

            if ( ! file_exists( $file ) || ! class_exists( 'PucReadmeParser' ) ) {
                return $info;
            }

            $parser = new PucReadmeParser();
            $parsed = $parser->parse_readme_contents( file_get_contents( $file ) );

            if ( ! empty( $parsed['sections'] ) ) {
                $info->sections = array_merge( (array) $info->sections, $parsed['sections'] );
            }
            if ( isset( $parsed['upgrade_notice'][ $info->version ] ) ) {
                $info->upgrade_notice = $parsed['upgrade_notice'][ $info->version ];
            }

            return $info;
        }
    );
}

if ( is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
    udpc_init_updater();
}

// Die Versionsnummer steht nur im Plugin-Header (eine Stelle, von bump-version.sh gepflegt).
$udpc_header = get_file_data( __FILE__, [ 'Version' => 'Version' ] );
define( 'UDPC_VERSION',   $udpc_header['Version'] );
unset( $udpc_header );
// Slug der Einstellungsseite. Bewusst OHNE das Präfix "updraftplus": Menü-Hervorhebung und Skripte
// anderer Plugins reagieren auf Seiten-Slugs, die mit "updraftplus" beginnen bzw. es enthalten.
define( 'UDPC_SLUG',      'udpc-cleaner' );
define( 'UDPC_LEGACY_SLUG', 'updraftplus-cleaner' ); // Slug bis 2.7.0, wird weitergeleitet
define( 'UDPC_OPTION',    'udpc_settings' );
define( 'UDPC_CRON_HOOK', 'udpc_scheduled_cleanup' );

define( 'UDPC_CHANGELOG', serialize( [
    '2.5.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Übersicht zeigt alle Sicherungen in einer Tabelle – Pre-Update markiert, reguläre separat ausgewiesen',
        'Status zeigt für jeden Typ ob behalten oder gelöscht wird',
    ]],
    '2.5.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Neu: Reguläre Sicherungen optional bereinigen (keep_regular, Standard 0 = deaktiviert)',
        'Einstellungsfeld und Übersicht zeigen beide Typen separat',
        'Log-Tabelle mit separaten Spalten für reguläre Sets',
    ]],
    '2.4.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Standardwert keep_sets von 3 auf 1 geändert – Pre-Update-Sets verdrängen sonst reguläre Sicherungen',
        'Beschreibung erklärt warum 1 empfohlen ist',
    ]],
    '2.4.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Nach Plugin-Aktivierung automatische Weiterleitung zur Einstellungsseite',
    ]],
    '2.4.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: "Keine lokalen Dateien" ist kein Fehler mehr – Sets die nur remote existieren werden als Info angezeigt',
        'Fehler-Zähler zeigt jetzt nur echte Fehler (z.B. unlink fehlgeschlagen)',
    ]],
    '2.4.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Nach dem Speichern: Hinweis dass automatische Bereinigung aktiv ist und manueller Start möglich',
    ]],
    '2.4.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Sicherheit: Bereinigung läuft erst nach erstem Speichern der Einstellungen',
        'Warnung im Admin solange Plugin noch nicht konfiguriert wurde',
    ]],
    '2.3.8' => [ 'date' => '2026-05-20', 'changes' => [
        'Cron-Anzeige angepasst: kein falscher Termin mehr wenn WP-Cron durch Server-Cronjob ersetzt ist',
        'Debug-Tools entfernt',
    ]],
    '2.3.7' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: wp_schedule_event direkt im Handler aufgerufen statt über udpc_save_opts',
        'Cron-Termin wird auf jetzt+5min gesetzt nach dem Speichern',
    ]],
    '2.3.6' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug: Cron-Einträge direkt aus WP-Array anzeigen',
    ]],
    '2.3.5' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Cron-Bereinigung nutzt jetzt alle drei Methoden inkl. direkter Array-Manipulation (_set_cron_array)',
    ]],
    '2.3.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (kritisch): udpc_clear_cron nutzt jetzt wp_unschedule_hook() – vorher wurden alte Cron-Einträge nicht wirklich entfernt',
    ]],
    '2.3.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Parse-Fehler durch doppeltes <?php Tag behoben',
    ]],
    '2.3.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Cron-Termin wird beim Speichern und bei Neuplanung immer in der Zukunft gesetzt (+60s)',
        'Warnung wenn Cron-Termin in der Vergangenheit liegt, mit Link zur Neuplanung',
    ]],
    '2.3.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Cron-Termin wird nur angezeigt wenn Auto-Bereinigung aktiv UND Termin in der Zukunft liegt',
    ]],
    '2.3.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug-Tool entfernt – Plugin ist produktionsreif',
    ]],
    '2.2.5' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (kritisch): Dateinamen mit NONCE-TYPE (Bindestrich) wurden nicht gefunden, nur NONCE_TYPE (Unterstrich)',
        'Dateisuche unterstützt jetzt beide Schemata plus allgemeinen Nonce-Fallback',
        'Log-Dateien (.txt) werden beim Löschen explizit ausgeschlossen',
    ]],
    '2.2.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug: zeigt tatsächliche Dateinamen wenn glob fehlschlägt',
    ]],
    '2.2.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug: Fehlermeldung wenn keine lokalen Dateien für ein Set gefunden werden (zeigt Pfad + Nonce)',
        'Fehler werden jetzt direkt sichtbar angezeigt statt in einem zugeklappten Details-Block',
    ]],
    '2.2.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (kritisch): Fallback-Pfad ohne DB-History löschte ALLE Backup-Sets ohne Typ-Filter – deaktiviert',
        'Ohne UpdraftPlus-DB-History wird jetzt nichts gelöscht sondern ein Fehler gemeldet',
    ]],
    '2.2.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (kritisch): Lokale Dateien wurden nicht gelöscht – glob-Pattern erkannte .gz.crypt und andere Endungen nicht',
        'Dateisuche nutzt jetzt Nonce-basiertes glob ohne Endungsfilter',
    ]],
    '2.2.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix (kritisch): Ältere Pre-Update-Sicherungen ohne autobackup-Flag wurden nicht erkannt',
        'Filter prüft jetzt autobackup=true ODER label="Automatische Sicherung vor Update"',
    ]],
    '2.1.9' => [ 'date' => '2026-05-20', 'changes' => [
        'Debug-Tool: zeigt rohe Backup-History-Felder um autobackup-Flag zu prüfen',
    ]],
    '2.1.8' => [ 'date' => '2026-05-20', 'changes' => [
        'Anzeige: Vollständige/manuelle Sicherungen werden explizit separat gezählt und als unberührt markiert',
        'Ergebnismeldung zeigt klar nur Pre-Update-Sets, mit Hinweis auf ignorierte vollständige Sicherungen',
    ]],
    '2.1.7' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: udpc_clear_cron() entfernt ALLE doppelten Cron-Einträge (Ursache der vielen Log-Einträge)',
        'Warnung im Admin wenn doppelte Cron-Einträge vorhanden, mit Link zur Bereinigung',
        'Aktivierung bereinigt vorhandene Cron-Duplikate automatisch',
    ]],
    '2.1.6' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Log wurde nicht angezeigt – direktes update_option statt udpc_save_opts beim Log-Speichern',
        'Fix: udpc_save_opts plant Cron nur noch neu wenn explizit gewünscht (reschedule_cron=true)',
    ]],
    '2.1.5' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Ergebnisanzeige nutzt Log-Eintrag als Fallback falls Transient abgelaufen',
        'Transient-Lebensdauer von 60s auf 300s erhöht',
        'Ergebnismeldung zeigt ℹ️ statt ✅ wenn nichts gelöscht wurde',
    ]],
    '2.1.4' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: Gelöscht-Zähler war 0 durch fehlenden sets_deleted im Fallback-Pfad und Cache-Problem',
        'Fix: sets_deleted ohne ?? 0 Fallback – Wert ist jetzt immer korrekt',
    ]],
    '2.1.3' => [ 'date' => '2026-05-20', 'changes' => [
        'Fix: "Gelöscht" zeigt korrekt die Anzahl der Sets, nicht der Dateien',
    ]],
    '2.1.2' => [ 'date' => '2026-05-20', 'changes' => [
        'Backend zeigt nur den neuesten Changelog-Eintrag an',
    ]],
    '2.1.1' => [ 'date' => '2026-05-20', 'changes' => [
        'Button-Text „▶️ Jetzt bereinigen" direkt im Button statt als separate Überschrift',
    ]],
    '2.1.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Nur Pre-Update-Sicherungen (autobackup=true) werden bereinigt – reguläre Backups werden nie angetastet',
        'Versionierung und Changelog im Admin-Interface',
        'Plugin URI entfernt, Author auf Michele Chesi geändert',
    ]],
    '2.0.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Remote-Löschung über UpdraftPlus-API (Google Drive, S3, Dropbox, FTP, OneDrive, …)',
        'Unterstützung für UpdraftPlus_BackupHistory::delete_backup() (ab UD 1.22+)',
        'Fallback auf direkte Storage-Objekte für ältere Versionen',
        'Konfigurierte Remote-Dienste werden im Admin angezeigt',
        'Log-Tabelle mit separaten Spalten für lokale und Remote-Aktionen',
    ]],
    '1.0.0' => [ 'date' => '2026-05-20', 'changes' => [
        'Erste Version: lokale Bereinigung veralteter Backup-Sets',
        'WP-Cron-Integration mit konfigurierbarem Intervall',
        'Dry-Run-Modus (Simulation)',
        'Admin-Interface unter Einstellungen → UpdraftPlus Cleaner',
        'Log der letzten 20 Bereinigungsläufe',
    ]],
] ) );

add_action( 'init', function () {
    load_plugin_textdomain( 'updraftplus-cleaner', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
} );

/**
 * Changelog für die Anzeige im Backend. Neue Versionen kommen hier oben
 * (übersetzbar) dazu; ältere Einträge stehen unverändert in UDPC_CHANGELOG.
 */
function udpc_get_changelog() {
    $current = [
        '2.13.5' => [ 'date' => '2026-12-14', 'changes' => [
            __( 'Der Update-Checker wird nur noch im Backend, bei Cron und in WP-CLI geladen; im Frontend spart das rund 20 PHP-Dateien pro Aufruf', 'updraftplus-cleaner' ),
        ]],
        '2.13.4' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Einstellungsseite: Das Formular hat jetzt mehr Platz, die Zeilen der Staffel-Aufbewahrung brechen nicht mehr um; auf schmalen Bildschirmen stehen Formular und Übersicht untereinander', 'updraftplus-cleaner' ),
        ]],
        '2.13.3' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Staffel-Aufbewahrung: In den Auswahlfeldern steht statt „0“ jetzt „aus“', 'updraftplus-cleaner' ),
        ]],
        '2.13.2' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Staffel-Aufbewahrung: Die Auswahlfelder sind schmaler und zeigen bei 0 nur noch „0“', 'updraftplus-cleaner' ),
        ]],
        '2.13.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: Bei der Stundenstufe der Staffel zeigt der Text jetzt die Gesamtzahl und passt sich beim Ändern der Stunden an', 'updraftplus-cleaner' ),
        ]],
        '2.13.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: In UpdraftPlus gesperrte Sicherungen („nur manuell löschen“) werden nie gelöscht und zählen nicht zu den Mengen der Aufbewahrungsregeln', 'updraftplus-cleaner' ),
        ]],
        '2.12.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Staffel-Aufbewahrung: Die Gesamtzahl berücksichtigt den eingestellten UpdraftPlus-Sicherungsabstand (z. B. alle 4 Stunden) statt stündlicher Sicherungen', 'updraftplus-cleaner' ),
        ]],
        '2.12.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Staffel-Aufbewahrung: neue Stufe „Innerhalb von N Stunden alle behalten“ – z. B. bei stündlichen Sicherungen alle der letzten 24 Stunden und danach je Tag die neueste', 'updraftplus-cleaner' ),
        ]],
        '2.11.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Warnhinweis bei der Staffel-Aufbewahrung, wenn UpdraftPlus selbst weniger Sicherungen behält, als die Staffel benötigt', 'updraftplus-cleaner' ),
        ]],
        '2.10.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Staffel-Aufbewahrung übersichtlicher: Zeilen „Alle 7 Tage eine pro Tag“ usw. mit Auswahlfeldern; „Reguläre Sicherungen behalten“ zeigt bei aktiver Staffel die Gesamtzahl und ist (wie das Mindestalter) deaktiviert', 'updraftplus-cleaner' ),
        ]],
        '2.9.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Staffel-Aufbewahrung: Der Hinweis „es bleibt jeweils die neueste Sicherung“ steht jetzt einmal im Einleitungstext, die Zeilen der Auswahl sind kürzer', 'updraftplus-cleaner' ),
        ]],
        '2.9.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Die Beschreibung der Staffel-Aufbewahrung zeigt die aktuelle Auswahl und passt sich beim Ändern der Zahlen sofort an', 'updraftplus-cleaner' ),
        ]],
        '2.8.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: Die Eingabefelder der Staffel-Aufbewahrung stehen jetzt übersichtlich untereinander', 'updraftplus-cleaner' ),
        ]],
        '2.8.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Neu: Staffel-Aufbewahrung für reguläre Sicherungen – je Tag, Woche, Monat und Jahr bleibt die neueste Sicherung erhalten, die Anzahl je Stufe ist einstellbar (Standard: aus)', 'updraftplus-cleaner' ),
            __( 'Die Übersicht zeigt, aus welchem Grund eine Sicherung behalten wird (neueste des Tages, der Woche, des Monats oder des Jahres)', 'updraftplus-cleaner' ),
        ]],
        '2.7.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Fix: Bei geöffneter Einstellungsseite wurde im Admin-Menü der falsche Punkt (UpdraftPlus) hervorgehoben – die Seiten-Adresse lautet jetzt options-general.php?page=udpc-cleaner, die alte Adresse leitet weiter', 'updraftplus-cleaner' ),
        ]],
        '2.7.0' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Neu: Retention-Regel „Mindestalter" – ein Set wird nur gelöscht, wenn es nicht zu den neuesten N gehört und älter als X Tage ist (getrennt für Pre-Update- und reguläre Sicherungen, Standard 0 = aus)', 'updraftplus-cleaner' ),
            __( 'Die Übersicht zeigt, ob ein Set wegen der Anzahl oder wegen des Mindestalters behalten wird', 'updraftplus-cleaner' ),
        ]],
        '2.6.1' => [ 'date' => '2026-12-12', 'changes' => [
            __( 'Umbenannt in „Cleaner for UpdraftPlus"; Hinweis, dass das Plugin unabhängig und nicht mit UpdraftPlus verbunden ist', 'updraftplus-cleaner' ),
        ]],
        '2.6.0' => [ 'date' => '2026-12-11', 'changes' => [
            __( 'Neu: Automatische Updates über das GitHub-Repository', 'updraftplus-cleaner' ),
            __( 'Neu: Oberfläche vollständig übersetzbar, Übersetzungen für Englisch, Dänisch, Italienisch und Französisch', 'updraftplus-cleaner' ),
            __( 'Fix: Das Feld „Reguläre Sicherungen behalten" fehlte im Formular – der Wert wurde bei jedem Speichern auf 0 zurückgesetzt', 'updraftplus-cleaner' ),
            __( 'Fix: Zeitangaben werden in der Zeitzone der Website angezeigt', 'updraftplus-cleaner' ),
            __( 'Sicherheit: „Doppelte Cron-Einträge bereinigen" ist jetzt durch ein Nonce geschützt', 'updraftplus-cleaner' ),
            __( 'Beim Löschen des Plugins werden alle gespeicherten Daten entfernt', 'updraftplus-cleaner' ),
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
    // Weiterleitung zur Einstellungsseite nach Aktivierung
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
 * Entfernt ALLE geplanten Instanzen des Cron-Hooks (auch doppelte).
 */
function udpc_clear_cron() {
    // Methode 1: wp_unschedule_hook (WP 4.9+) – entfernt alle Instanzen
    if ( function_exists( 'wp_unschedule_hook' ) ) {
        wp_unschedule_hook( UDPC_CRON_HOOK );
    }
    // Methode 2: wp_clear_scheduled_hook – entfernt alle Instanzen mit leeren Args
    wp_clear_scheduled_hook( UDPC_CRON_HOOK );
    // Methode 3: direkt im Cron-Array löschen (nuklear-Option)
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
        'keep_regular'   => 0,   // 0 = reguläre Sicherungen nicht bereinigen
        'min_age_days'         => 0, // Retention: Pre-Update-Sets erst ab diesem Alter löschen (0 = aus)
        'min_age_regular_days' => 0, // Retention: reguläre Sets erst ab diesem Alter löschen (0 = aus)
        'gfs_enabled'    => false, // Staffel-Aufbewahrung für reguläre Sets (ersetzt keep_regular/min_age_regular_days)
        'gfs_hours'      => 0,     // Sicherungen der letzten N Stunden alle behalten (0 = aus)
        'gfs_daily'      => 7,     // je Tag der letzten N Tage die neueste Sicherung behalten
        'gfs_weekly'     => 4,     // je Woche der letzten N Wochen die neueste Sicherung behalten
        'gfs_monthly'    => 12,    // je Monat der letzten N Monate die neueste Sicherung behalten
        'gfs_yearly'     => 3,     // je Jahr der letzten N Jahre die neueste Sicherung behalten
        'auto_clean'     => true,
        'schedule'       => 'daily',
        'dry_run'        => false,
        'delete_remote'  => true,   // Remote-Backups ebenfalls löschen
        'log_entries'    => [],
        'configured'     => false, // true nach erstem Speichern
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
            // +60s Puffer damit der Termin sicher in der Zukunft liegt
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
 * Liefert Backup-Sets aus der UpdraftPlus-Datenbank, sortiert nach Timestamp absteigend.
 * Format: [ timestamp => backup_array, ... ]
 *
 * @param bool $autobackup_only Wenn true, nur Sets mit 'autobackup' => true (Pre-Update-Sicherungen).
 */
/**
 * Ist das Set in UpdraftPlus gesperrt („Only allow this backup to be deleted manually“, Feld always_keep)?
 * Gesperrte Sets werden nie gelöscht und zählen nicht zu den Mengen der Retention-Regeln.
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
            // Ältere Versionen haben nur das label-Feld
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
 * Entscheidet, ob ein Backup-Set behalten oder gelöscht wird.
 *
 * Ein Set wird nur gelöscht, wenn BEIDE Bedingungen zutreffen:
 *   1. Es gehört nicht zu den neuesten $keep Sets seines Typs (Rang > $keep).
 *   2. Es ist älter als $min_age_days Tage (0 = Altersregel aus).
 *
 * Mit $min_age_days = 0 verhält sich die Regel exakt wie die reine Anzahl-Regel früherer Versionen.
 *
 * @param int      $rank         Position innerhalb des Typs, neuestes Set = 1.
 * @param int      $timestamp    Zeitstempel des Sets (Schlüssel der UpdraftPlus-History).
 * @param int      $keep         Anzahl der Sets, die immer bleiben.
 * @param int      $min_age_days Mindestalter in Tagen (0 = aus).
 * @param int|null $now          Aktueller Zeitstempel (nur für Tests).
 * @return string 'newest' (unter den neuesten N), 'young' (jünger als das Mindestalter) oder 'delete'.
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
 * Staffel-Aufbewahrung (Großvater-Vater-Sohn) für eine Liste von Zeitstempeln.
 *
 * Pro Stufe bleibt in jedem der letzten N Zeiträume, in dem es Sicherungen gibt,
 * die jeweils NEUESTE Sicherung erhalten: je Tag, je Woche, je Monat, je Jahr.
 * Eine Sicherung bleibt, sobald sie in mindestens einer Stufe ausgewählt ist.
 * Die neueste Sicherung bleibt immer erhalten.
 *
 * @param int[] $timestamps Zeitstempel der Sets (beliebige Reihenfolge).
 * @param array $limits     [ 'daily' => N, 'weekly' => N, 'monthly' => N, 'yearly' => N ] (0 = Stufe aus).
 * @param DateTimeZone|null $tz Zeitzone für die Zeiträume (Standard: Zeitzone der Website).
 * @param int|null $now Aktueller Zeitstempel (nur für Tests).
 * @return array Zeitstempel => 'recent'|'daily'|'weekly'|'monthly'|'yearly'|'newest'|'delete'
 *               ('recent' = jünger als die eingestellte Stundenzahl, alle bleiben)
 */
function udpc_gfs_plan( array $timestamps, array $limits, $tz = null, $now = null ) {
    if ( null === $tz ) {
        $tz = function_exists( 'wp_timezone' ) ? wp_timezone() : new DateTimeZone( 'UTC' );
    }
    $timestamps = array_values( array_unique( array_map( 'intval', $timestamps ) ) );
    rsort( $timestamps ); // neueste zuerst

    $tiers = [
        'daily'   => 'Y-m-d',
        'weekly'  => 'o-W',  // ISO-Woche (Montag bis Sonntag) mit ISO-Jahr
        'monthly' => 'Y-m',
        'yearly'  => 'Y',
    ];

    $now   = ( null === $now ) ? time() : (int) $now;
    $hours = max( 0, (int) ( $limits['hours'] ?? 0 ) );
    $plan  = [];
    foreach ( $timestamps as $ts ) {
        // Stufe 0: alle Sicherungen der letzten N Stunden bleiben (z. B. stündliche Sicherungen eines Tages)
        $plan[ $ts ] = ( $hours > 0 && ( $now - $ts ) < $hours * HOUR_IN_SECONDS ) ? 'recent' : 'delete';
    }

    foreach ( $tiers as $tier => $format ) {
        $max  = max( 0, (int) ( $limits[ $tier ] ?? 0 ) );
        $seen = [];
        if ( 0 === $max ) continue;
        foreach ( $timestamps as $ts ) {
            $bucket = ( new DateTime( '@' . $ts ) )->setTimezone( $tz )->format( $format );
            if ( isset( $seen[ $bucket ] ) ) continue;      // in diesem Zeitraum gibt es eine neuere Sicherung
            if ( count( $seen ) >= $max ) break;           // N Zeiträume sind schon belegt
            $seen[ $bucket ] = true;
            if ( 'delete' === $plan[ $ts ] ) {
                $plan[ $ts ] = $tier;                      // erste (feinste) passende Stufe als Grund
            }
        }
    }

    if ( $timestamps && 'delete' === $plan[ $timestamps[0] ] ) {
        $plan[ $timestamps[0] ] = 'newest';
    }
    return $plan;
}

/**
 * Texte für die Staffel-Einstellung (Server und JavaScript nutzen dieselben Strings).
 * %s in den Zeilen wird durch das Auswahlfeld ersetzt.
 */
function udpc_gfs_strings() {
    return [
        'hours'   => __( 'Innerhalb von %s Stunden alle behalten', 'updraftplus-cleaner' ),
        'daily'   => __( 'Alle %s Tage eine pro Tag', 'updraftplus-cleaner' ),
        'weekly'  => __( 'Alle %s Wochen eine pro Woche', 'updraftplus-cleaner' ),
        'monthly' => __( 'Alle %s Monate eine pro Monat', 'updraftplus-cleaner' ),
        'yearly'  => __( 'Darüber hinaus %s Jahre behalten (eine pro Jahr)', 'updraftplus-cleaner' ),
        'none'    => __( 'Alle Stufen stehen auf 0 – es bleibt nur die neueste Sicherung.', 'updraftplus-cleaner' ),
        'warn'    => __( 'Achtung: UpdraftPlus behält laut seinen Einstellungen nur %1$d Sicherungen (Dateien) bzw. %2$d (Datenbank) und löscht bei jeder Sicherung alles Ältere. Die Staffel braucht bis zu %3$d – erhöhe die Anzahl der aufzubewahrenden Sicherungen in den UpdraftPlus-Einstellungen mindestens auf diesen Wert, sonst kann die Staffel nicht greifen.', 'updraftplus-cleaner' ),
        'total_h' => __( 'Es bleiben höchstens %1$d Sicherungen: alle der letzten %2$d Stunden (bis zu %3$d bei deinem UpdraftPlus-Zeitplan) plus höchstens %4$d aus den übrigen Stufen. Bei Überschneidungen der Zeiträume weniger, alles andere wird gelöscht.', 'updraftplus-cleaner' ),
        'total'   => __( 'Es bleiben höchstens %d Sicherungen (bei Überschneidungen der Zeiträume weniger). Alles andere wird gelöscht.', 'updraftplus-cleaner' ),
    ];
}

/**
 * Retention-Einstellung von UpdraftPlus (Dateien / Datenbank) oder null, wenn nicht ermittelbar.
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
 * Kleinster Sicherungsabstand (in Stunden) aus den UpdraftPlus-Zeitplänen für Dateien und Datenbank.
 * Manuelle oder unbekannte Zeitpläne zählen nicht; ohne Angabe wird 1 (ungünstigster Fall) verwendet.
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

/** Auswahlmöglichkeiten je Stufe (der gespeicherte Wert ist immer dabei). */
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

/** Auswahlfeld (HTML) für eine Staffel-Stufe. */
function udpc_gfs_select( $tier, $current ) {
    $id  = 'gfs_' . $tier;
    $out = '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" style="width:5.5em;min-width:0;">';
    foreach ( udpc_gfs_choices( $tier, $current ) as $n ) {
        $out .= '<option value="' . (int) $n . '"' . selected( (int) $current, $n, false ) . '>'
              . esc_html( 0 === $n ? __( 'aus', 'updraftplus-cleaner' ) : (string) $n ) . '</option>';
    }
    return $out . '</select>';
}

/**
 * Gesamtzahl der höchstens behaltenen Sicherungen und Beschreibungstext.
 *
 * @return array [ 'sum' => int, 'text' => string ]
 */
function udpc_gfs_describe( $daily, $weekly, $monthly, $yearly, $hours = 0, $interval = 1 ) {
    $L     = udpc_gfs_strings();
    $tiers = max( 0, (int) $daily ) + max( 0, (int) $weekly ) + max( 0, (int) $monthly ) + max( 0, (int) $yearly );
    $hours = max( 0, (int) $hours );
    // 'sum' = höchste benötigte Zahl an Sicherungen; in den Stunden passen höchstens ceil(Stunden / Sicherungsabstand) Sets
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
 * Entscheidung für alle regulären Sets: Staffel-Aufbewahrung ODER Anzahl/Mindestalter.
 *
 * @param int[]    $timestamps Zeitstempel aller regulären Sets.
 * @param array    $opts       Plugin-Einstellungen (udpc_get_opts()).
 * @param int|null $now        Aktueller Zeitstempel (nur für Tests).
 * @return array Zeitstempel => 'newest'|'young'|'recent'|'daily'|'weekly'|'monthly'|'yearly'|'delete'
 *               (bei Anzahl 0 ohne Staffel: alles 'newest', es wird nichts bereinigt)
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
   Remote-Löschung über UpdraftPlus-API
   ========================================================= */

/**
 * Löscht ein Backup-Set auf allen konfigurierten Remote-Speichern.
 *
 * UpdraftPlus speichert pro Set in der History:
 *   $backup['nonce']   = Hash/Nonce des Sets
 *   $backup['service'] = 'googledrive' | 'dropbox' | 's3' | 'ftp' | ...
 *   $backup['db']      = [ 'size' => ..., 'url' => ... ]   (Typ → Dateiinfo)
 *
 * Die Klasse UpdraftPlus_BackupHistory::delete_backup() oder
 * die interne Methode delete_files() übernimmt das eigentliche Löschen.
 */
function udpc_delete_remote_set( $backup_timestamp, $backup_data, &$log ) {
    $ud = udpc_get_updraftplus();
    if ( ! $ud ) {
        $log[] = __( 'UpdraftPlus nicht geladen – Remote-Löschung übersprungen.', 'updraftplus-cleaner' );
        return;
    }

    // Methode 1: UpdraftPlus_BackupHistory::delete_backup() (ab UpdraftPlus 1.22+)
    if ( class_exists( 'UpdraftPlus_BackupHistory' ) &&
         method_exists( 'UpdraftPlus_BackupHistory', 'delete_backup' ) ) {
        $result = UpdraftPlus_BackupHistory::delete_backup( $backup_timestamp, true, true, true );
        if ( $result ) {
            $log[] = sprintf( __( 'Remote gelöscht via BackupHistory::delete_backup (ts=%d)', 'updraftplus-cleaner' ), $backup_timestamp );
        } else {
            $log[] = sprintf( __( 'BackupHistory::delete_backup gab false zurück (ts=%d)', 'updraftplus-cleaner' ), $backup_timestamp );
        }
        return;
    }

    // Methode 2: Direkt über Storage-Objekte der konfigurierten Dienste
    $services = isset( $backup_data['service'] ) ? (array) $backup_data['service'] : [];
    if ( empty( $services ) ) {
        // Aus globaler UpdraftPlus-Konfiguration lesen
        $services_raw = get_option( 'updraft_service', [] );
        $services = is_array( $services_raw ) ? $services_raw : [ $services_raw ];
    }

    $nonce = isset( $backup_data['nonce'] ) ? $backup_data['nonce'] : '';
    $types = [ 'db', 'plugins', 'themes', 'uploads', 'others', 'wpcore' ];

    foreach ( $services as $service ) {
        if ( empty( $service ) || 'none' === $service ) continue;

        $storage = udpc_get_storage_object( $service );
        if ( ! $storage ) {
            $log[] = sprintf( __( 'Storage-Objekt für „%s" nicht verfügbar.', 'updraftplus-cleaner' ), $service );
            continue;
        }

        foreach ( $types as $type ) {
            if ( empty( $backup_data[ $type ] ) ) continue;
            $files_info = $backup_data[ $type ];
            // Kann Array von Dateien oder einzelne Datei sein
            $filenames = udpc_extract_filenames( $files_info, $type, $nonce, $backup_timestamp );

            foreach ( $filenames as $filename ) {
                if ( method_exists( $storage, 'delete_files' ) ) {
                    $del = $storage->delete_files( $filename );
                    $log[] = ( $del )
                        ? sprintf( __( 'Remote [%1$s] gelöscht: %2$s', 'updraftplus-cleaner' ), $service, $filename )
                        : sprintf( __( 'Remote [%1$s] Fehler beim Löschen: %2$s', 'updraftplus-cleaner' ), $service, $filename );
                } elseif ( method_exists( $storage, 'delete' ) ) {
                    $del = $storage->delete( $filename );
                    $log[] = ( $del )
                        ? sprintf( __( 'Remote [%1$s] gelöscht: %2$s', 'updraftplus-cleaner' ), $service, $filename )
                        : sprintf( __( 'Remote [%1$s] Fehler beim Löschen: %2$s', 'updraftplus-cleaner' ), $service, $filename );
                } else {
                    $log[] = sprintf( __( 'Remote [%s]: Keine delete()-Methode gefunden.', 'updraftplus-cleaner' ), $service );
                }
            }
        }
    }
}

/**
 * Instanziiert das UpdraftPlus Storage-Objekt für einen Dienst.
 */
function udpc_get_storage_object( $service ) {
    $ud = udpc_get_updraftplus();
    if ( ! $ud ) return null;

    // UpdraftPlus lädt Storage-Klassen on-demand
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

    // Versuche, die Klasse zu laden falls noch nicht geladen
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
 * Extrahiert Dateinamen aus einem Backup-Typ-Eintrag.
 */
function udpc_extract_filenames( $files_info, $type, $nonce, $timestamp ) {
    $filenames = [];

    if ( is_array( $files_info ) ) {
        // Kann ['size'=>..., 'url'=>'filename.zip'] oder [0=>'file1.zip', 1=>'file2.zip'] sein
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

    // Fallback: Dateiname aus Nonce und Typ konstruieren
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

    // Sicherheit: nicht laufen bevor Einstellungen einmal gespeichert wurden
    if ( empty( $opts['configured'] ) ) {
        return [ 'skipped' => true, 'reason' => __( 'Bitte zuerst Einstellungen speichern.', 'updraftplus-cleaner' ) ];
    }

    $dry_run       = ( $dry_run !== null ) ? (bool) $dry_run : (bool) $opts['dry_run'];
    $keep          = max( 1, (int) $opts['keep_sets'] );
    $keep_regular  = (int) $opts['keep_regular']; // 0 = nicht bereinigen
    $min_age       = max( 0, (int) $opts['min_age_days'] );         // 0 = Altersregel aus
    $min_age_reg   = max( 0, (int) $opts['min_age_regular_days'] ); // 0 = Altersregel aus
    $gfs           = ! empty( $opts['gfs_enabled'] );               // Staffel-Aufbewahrung für reguläre Sets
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
                $result['deleted_local'][]  = sprintf( __( '[DRY-RUN] Lokal: %s', 'updraftplus-cleaner' ), $label );
                if ( $delete_remote ) {
                    $result['deleted_remote'][] = sprintf( __( '[DRY-RUN] Remote: %s', 'updraftplus-cleaner' ), $label );
                }
                continue;
            }

            // 1) Lokale Dateien löschen
            $local_files = udpc_find_local_files_for_set( $dir, $nonce, (int) $ts_key );
            if ( empty( $local_files ) ) {
                // Kein Fehler – Dateien existieren nur remote (UpdraftPlus löscht lokale Kopien nach Upload)
                $result['deleted_remote_only'][] = $nonce;
            }
            foreach ( $local_files as $file ) {
                if ( @unlink( $file ) ) {
                    $result['deleted_local'][] = basename( $file );
                } else {
                    $result['errors'][] = sprintf( __( 'Lokal: Konnte nicht löschen: %s', 'updraftplus-cleaner' ), basename( $file ) );
                }
            }

            // 2) Remote-Dateien löschen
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
        // Keine DB-History vorhanden – sicherheitshalber nichts löschen
        $result['errors'][] = __( 'Keine UpdraftPlus-Backup-History gefunden. Bereinigung abgebrochen.', 'updraftplus-cleaner' );
    }

    // 2) Reguläre Sicherungen bereinigen (Staffel-Aufbewahrung oder keep_regular > 0)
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
                $result['deleted_local'][]  = sprintf( __( '[DRY-RUN] Regulär lokal: %s', 'updraftplus-cleaner' ), $label );
                if ( $delete_remote ) {
                    $result['deleted_remote'][] = sprintf( __( '[DRY-RUN] Regulär remote: %s', 'updraftplus-cleaner' ), $label );
                }
                continue;
            }
            // Lokal löschen
            $local_files = udpc_find_local_files_for_set( $dir, $nonce, (int) $ts_key );
            if ( empty( $local_files ) ) {
                $result['deleted_remote_only'][] = $nonce;
            }
            foreach ( $local_files as $file ) {
                if ( @unlink( $file ) ) {
                    $result['deleted_local'][] = basename( $file );
                } else {
                    $result['errors'][] = sprintf( __( 'Lokal: Konnte nicht löschen: %s', 'updraftplus-cleaner' ), basename( $file ) );
                }
            }
            // Remote löschen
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

    // Log direkt speichern (kein Cron-Reset, kein array_merge mit Defaults)
    $all_opts = get_option( UDPC_OPTION, [] );
    $log = isset( $all_opts['log_entries'] ) ? $all_opts['log_entries'] : [];
    array_unshift( $log, $result );
    $all_opts['log_entries'] = array_slice( $log, 0, 20 );
    update_option( UDPC_OPTION, $all_opts );

    return $result;
}

/**
 * Sucht lokale Dateien für ein Set anhand von Nonce oder Timestamp.
 */
function udpc_find_local_files_for_set( $dir, $nonce, $timestamp ) {
    if ( $nonce ) {
        // Schema 1: backup_DATE_SITE_NONCE_TYPE.ext  (neuere UD-Versionen)
        $matches = glob( $dir . 'backup_*_' . $nonce . '_*' );
        if ( $matches ) return array_filter( $matches, fn($f) => !str_ends_with($f, '.txt') );
        // Schema 2: backup_DATE_SITE_NONCE-TYPE.ext  (ältere UD-Versionen)
        $matches = glob( $dir . 'backup_*_' . $nonce . '-*' );
        if ( $matches ) return array_filter( $matches, fn($f) => !str_ends_with($f, '.txt') );
        // Schema 3: irgendwas mit der Nonce (allgemeiner Fallback)
        $matches = glob( $dir . '*' . $nonce . '*' );
        if ( $matches ) return array_filter( $matches, fn($f) => !str_ends_with($f, '.txt') );
    }
    // Fallback: über Datum
    $date_prefix = 'backup_' . date( 'Y-m-d-Hi', $timestamp );
    $all = glob( $dir . $date_prefix . '*' );
    return array_filter( $all ?: [], fn($f) => !str_ends_with($f, '.txt') );
}

/**
 * Entfernt DB-Eintrag aus updraft_backup_history.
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
   Remote-Dienste erkennen (für Statusanzeige)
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
 * Hebt im Admin-Menü sicher "Einstellungen → Cleaner for UpdraftPlus" hervor.
 * Läuft spät (Priorität 999), damit andere Plugins die Hervorhebung nicht überschreiben.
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
 * Ziel-URL für die alte Seiten-Adresse (options-general.php?page=updraftplus-cleaner) oder ''.
 * Übrige Parameter (z. B. udpc_saved) bleiben erhalten.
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
 * Gibt einen Text mit wenigen erlaubten Auszeichnungs-Tags (strong, em, small, br) aus.
 * Die Tags werden über %-Platzhalter eingesetzt, damit sie nicht in der Übersetzung stehen.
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
            // Bei aktiver Staffel sind die beiden Felder deaktiviert (werden nicht gesendet): alten Wert behalten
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
        // Optionen ohne Cron-Reset speichern
        udpc_save_opts( $new_opts, false );
        // Cron separat zurücksetzen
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
 * Ist das Backup-Set eine automatische Sicherung vor einem Update?
 */
function udpc_is_pre_update( $backup ) {
    return ! empty( $backup['autobackup'] )
        || ( isset( $backup['label'] ) && $backup['label'] === 'Automatische Sicherung vor Update' );
}

function udpc_settings_page() {
    if ( ! current_user_can( 'manage_options' ) ) wp_die( esc_html__( 'Kein Zugriff.', 'updraftplus-cleaner' ) );

    $opts        = udpc_get_opts();
    $dir         = udpc_get_backup_dir();
    $all_history = udpc_get_history_sets( false );  // alle Sets (für Zähler und Tabelle)
    $history     = udpc_get_history_sets( true );   // nur Pre-Update-Sets
    $services    = udpc_get_configured_services();
    $ud_aktiv    = (bool) udpc_get_updraftplus();
    ?>
    <div class="wrap">
        <h1>🗑️ Cleaner for UpdraftPlus <span style="font-size:13px;font-weight:normal;color:#666;">v<?php echo esc_html( UDPC_VERSION ); ?></span></h1>
        <p class="description"><?php echo esc_html__( 'Unabhängiges Plugin – nicht mit UpdraftPlus oder Team Updraft verbunden und nicht von ihnen unterstützt.', 'updraftplus-cleaner' ); ?></p>

        <?php if ( isset( $_GET['udpc_saved'] ) ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>✅ <?php esc_html_e( 'Einstellungen gespeichert.', 'updraftplus-cleaner' ); ?>
                <?php if ( ! empty( $opts['auto_clean'] ) ) : ?>
                    – <?php echo udpc_kses( sprintf( __( 'Automatische Bereinigung aktiv. Für sofortige Ausführung: %s klicken.', 'updraftplus-cleaner' ), '<strong>' . esc_html__( '▶️ Jetzt bereinigen', 'updraftplus-cleaner' ) . '</strong>' ) ); ?>
                <?php endif; ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if ( empty( $opts['configured'] ) ) : ?>
            <div class="notice notice-warning">
                <p>⚠️ <?php echo udpc_kses( sprintf( __( '%1$sNoch nicht konfiguriert.%2$s Bitte Einstellungen prüfen und einmal %3$sSpeichern%4$s klicken – erst dann wird die automatische Bereinigung aktiviert.', 'updraftplus-cleaner' ), '<strong>', '</strong>', '<strong>', '</strong>' ) ); ?></p>
            </div>
        <?php endif; ?>

        <?php if ( ! $ud_aktiv ) : ?>
            <div class="notice notice-warning"><p>⚠️ <?php echo udpc_kses( sprintf( __( '%1$sUpdraftPlus ist nicht aktiv.%2$s Remote-Löschung ist nicht verfügbar. Nur lokale Dateien können bereinigt werden.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p></div>
        <?php endif; ?>

        <?php
        // Doppelte Cron-Einträge erkennen
        $cron_count = 0;
        foreach ( (array) _get_cron_array() as $hooks ) {
            if ( isset( $hooks[ UDPC_CRON_HOOK ] ) ) $cron_count += count( $hooks[ UDPC_CRON_HOOK ] );
        }
        if ( $cron_count > 1 ) : ?>
            <div class="notice notice-warning is-dismissible">
                <p>⚠️ <?php echo udpc_kses( sprintf( __( '%1$s%2$d doppelte Cron-Einträge%3$s gefunden (Bug aus früherer Version).', 'updraftplus-cleaner' ), '<strong>', $cron_count, '</strong>' ) ); ?>
                   <a href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'udpc_fix_cron', '1', menu_page_url( UDPC_SLUG, false ) ), 'udpc_fix_cron' ) ); ?>"><?php esc_html_e( 'Jetzt bereinigen', 'updraftplus-cleaner' ); ?></a>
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
                        esc_html_e( '🔍 Simulationslauf abgeschlossen', 'updraftplus-cleaner' );
                    } elseif ( $last['sets_deleted'] > 0 ) {
                        esc_html_e( '✅ Bereinigung abgeschlossen', 'updraftplus-cleaner' );
                    } else {
                        esc_html_e( 'ℹ️ Bereinigung abgeschlossen', 'updraftplus-cleaner' );
                    }
                ?></strong> – <?php echo esc_html( $last['timestamp'] ); ?></p>
                <p>
                    <strong><?php esc_html_e( 'Pre-Update:', 'updraftplus-cleaner' ); ?></strong>
                    <?php echo esc_html( sprintf( __( '%d gefunden', 'updraftplus-cleaner' ), (int) $last['sets'] ) ); ?> &nbsp;|&nbsp;
                    <?php echo esc_html( sprintf( __( '%d behalten', 'updraftplus-cleaner' ), count( $last['kept'] ) ) ); ?> &nbsp;|&nbsp;
                    <?php echo esc_html( sprintf( __( '%d gelöscht', 'updraftplus-cleaner' ), (int) $last['sets_deleted'] ) ); ?>
                    <?php if ( ! empty( $last['sets_regular'] ) || ! empty( $last['keep_regular'] ) ) : ?>
                    &nbsp;&nbsp;<strong><?php esc_html_e( 'Reguläre:', 'updraftplus-cleaner' ); ?></strong>
                    <?php echo esc_html( sprintf( __( '%d gefunden', 'updraftplus-cleaner' ), (int) ( $last['sets_regular'] ?? 0 ) ) ); ?> &nbsp;|&nbsp;
                    <?php echo esc_html( sprintf( __( '%d gelöscht', 'updraftplus-cleaner' ), (int) ( $last['sets_regular_deleted'] ?? 0 ) ) ); ?>
                    <?php endif; ?>
                    &nbsp;&nbsp;<strong><?php esc_html_e( 'Remote-Aktionen:', 'updraftplus-cleaner' ); ?></strong> <?php echo count( $last['deleted_remote'] ); ?>
                    &nbsp;|&nbsp;<strong><?php esc_html_e( 'Fehler:', 'updraftplus-cleaner' ); ?></strong> <?php echo count( $last['errors'] ); ?>
                    <?php if ( ! empty( $last['deleted_remote_only'] ) ) : ?>
                    <br><small style="color:#888;">ℹ️ <?php echo esc_html( sprintf( __( '%d Set(s) nur remote vorhanden – das ist normal.', 'updraftplus-cleaner' ), count( $last['deleted_remote_only'] ) ) ); ?></small>
                    <?php endif; ?>
                </p>
                <?php if ( $last['deleted_local'] ) : ?>
                    <details><summary><?php echo esc_html( sprintf( __( 'Lokal gelöscht (%d)', 'updraftplus-cleaner' ), count( $last['deleted_local'] ) ) ); ?></summary>
                        <ul style="font-size:12px;"><?php foreach ( $last['deleted_local'] as $f ) echo '<li>' . esc_html( $f ) . '</li>'; ?></ul>
                    </details>
                <?php endif; ?>
                <?php if ( $last['deleted_remote'] ) : ?>
                    <details><summary><?php echo esc_html( sprintf( __( 'Remote-Log (%d)', 'updraftplus-cleaner' ), count( $last['deleted_remote'] ) ) ); ?></summary>
                        <ul style="font-size:12px;"><?php foreach ( $last['deleted_remote'] as $f ) echo '<li>' . esc_html( $f ) . '</li>'; ?></ul>
                    </details>
                <?php endif; ?>
                <?php if ( $last['errors'] ) : ?>
                    <p style="color:red;font-weight:bold;">⚠️ <?php echo esc_html( sprintf( __( 'Fehler/Hinweise (%d):', 'updraftplus-cleaner' ), count( $last['errors'] ) ) ); ?></p>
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
                <h2>⚙️ <?php esc_html_e( 'Einstellungen', 'updraftplus-cleaner' ); ?></h2>
                <form method="post" action="">
                    <?php wp_nonce_field( 'udpc_settings' ); ?>
                    <table class="form-table">
                        <tr>
                            <th><label for="keep_sets"><?php esc_html_e( 'Pre-Update-Sets behalten', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="keep_sets" name="keep_sets"
                                       value="<?php echo (int) $opts['keep_sets']; ?>"
                                       min="1" max="99" class="small-text">
                                <p class="description"><?php echo udpc_kses( sprintf( __( 'Empfohlen: %1$s1%2$s – Pre-Update-Sets belegen sonst die UpdraftPlus-Retention und verdrängen reguläre Sicherungen. Nur die neuesten %3$sN%4$s Sets werden behalten, alle älteren gelöscht.', 'updraftplus-cleaner' ), '<strong>', '</strong>', '<em>', '</em>' ) ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="min_age_days"><?php esc_html_e( 'Pre-Update: Mindestalter (Tage)', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="min_age_days" name="min_age_days"
                                       value="<?php echo (int) $opts['min_age_days']; ?>"
                                       min="0" max="3650" class="small-text">
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s = kein Mindestalter. Ein Pre-Update-Set wird nur gelöscht, wenn es nicht zu den neuesten %3$sN%4$s Sets gehört und älter als diese Anzahl Tage ist. Jüngere Sets bleiben immer erhalten.', 'updraftplus-cleaner' ), '<strong>', '</strong>', '<em>', '</em>' ) ); ?></p>
                            </td>
                        </tr>
                        <?php
                        $gfs_on   = ! empty( $opts['gfs_enabled'] );
                        $gfs_str  = udpc_gfs_strings();
                        $gfs_desc = udpc_gfs_describe( $opts['gfs_daily'], $opts['gfs_weekly'], $opts['gfs_monthly'], $opts['gfs_yearly'], $opts['gfs_hours'], udpc_updraft_interval_hours() );
                        ?>
                        <tr>
                            <th><label for="keep_regular"><?php esc_html_e( 'Reguläre Sicherungen behalten', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="keep_regular" name="keep_regular"
                                       value="<?php echo (int) ( $gfs_on ? $gfs_desc['sum'] : $opts['keep_regular'] ); ?>"
                                       data-orig="<?php echo (int) $opts['keep_regular']; ?>"
                                       min="0" max="99" class="small-text"<?php disabled( $gfs_on ); ?>>
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s = reguläre Sicherungen nicht bereinigen (UpdraftPlus verwaltet sie selbst über die eigene Retention-Einstellung). Bei einem Wert größer als 0 werden nur die neuesten Sets behalten, ältere gelöscht.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="min_age_regular_days"><?php esc_html_e( 'Reguläre: Mindestalter (Tage)', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="number" id="min_age_regular_days" name="min_age_regular_days"
                                       value="<?php echo (int) $opts['min_age_regular_days']; ?>"
                                       min="0" max="3650" class="small-text"<?php disabled( $gfs_on ); ?>>
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s = kein Mindestalter. Gilt nur, wenn die Anzahl der zu behaltenden regulären Sicherungen größer als 0 ist: Ein reguläres Set wird dann nur gelöscht, wenn es nicht zu den neuesten Sets gehört und älter als diese Anzahl Tage ist.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="gfs_enabled"><?php esc_html_e( 'Reguläre: Staffel-Aufbewahrung', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="gfs_enabled" name="gfs_enabled"
                                       <?php checked( $opts['gfs_enabled'] ); ?>>
                                <label for="gfs_enabled"><?php esc_html_e( 'Ältere reguläre Sicherungen ausdünnen (es bleibt jeweils die neueste Sicherung)', 'updraftplus-cleaner' ); ?></label>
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
                                <p class="description"><?php echo udpc_kses( sprintf( __( '%1$s0%2$s schaltet eine Stufe aus. Bei aktiver Staffel zeigt „Reguläre Sicherungen behalten“ die Gesamtzahl und ist, wie „Reguläre: Mindestalter“, deaktiviert.', 'updraftplus-cleaner' ), '<strong>', '</strong>' ) ); ?></p>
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
                            <th><label for="delete_remote"><?php esc_html_e( 'Remote-Backups löschen', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="delete_remote" name="delete_remote"
                                       <?php checked( $opts['delete_remote'] ); ?>>
                                <label for="delete_remote"><?php esc_html_e( 'Veraltete Backups auch auf Remote-Speichern löschen', 'updraftplus-cleaner' ); ?></label>
                                <?php if ( ! empty( $services ) ) : ?>
                                    <p class="description"><?php esc_html_e( 'Konfigurierte Dienste:', 'updraftplus-cleaner' ); ?>
                                        <strong><?php echo esc_html( implode( ', ', $services ) ); ?></strong>
                                    </p>
                                <?php elseif ( $ud_aktiv ) : ?>
                                    <p class="description" style="color:#888;"><?php esc_html_e( 'Kein Remote-Speicher in UpdraftPlus konfiguriert.', 'updraftplus-cleaner' ); ?></p>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="auto_clean"><?php esc_html_e( 'Automatisch bereinigen', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="auto_clean" name="auto_clean"
                                       <?php checked( $opts['auto_clean'] ); ?>>
                                <label for="auto_clean"><?php esc_html_e( 'WP-Cron-Job aktivieren', 'updraftplus-cleaner' ); ?></label>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="schedule"><?php esc_html_e( 'Häufigkeit', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <select id="schedule" name="schedule">
                                    <?php
                                    $schedules = [
                                        'hourly'     => __( 'Stündlich', 'updraftplus-cleaner' ),
                                        'twicedaily' => __( 'Zweimal täglich', 'updraftplus-cleaner' ),
                                        'daily'      => __( 'Täglich', 'updraftplus-cleaner' ),
                                        'weekly'     => __( 'Wöchentlich', 'updraftplus-cleaner' ),
                                    ];
                                    foreach ( $schedules as $val => $label ) {
                                        printf( '<option value="%s" %s>%s</option>', esc_attr( $val ), selected( $opts['schedule'], $val, false ), esc_html( $label ) );
                                    }
                                    ?>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th><label for="dry_run"><?php esc_html_e( 'Simulationsmodus', 'updraftplus-cleaner' ); ?></label></th>
                            <td>
                                <input type="checkbox" id="dry_run" name="dry_run"
                                       <?php checked( $opts['dry_run'] ); ?>>
                                <label for="dry_run"><?php esc_html_e( 'Nur simulieren – nichts wirklich löschen', 'updraftplus-cleaner' ); ?></label>
                            </td>
                        </tr>
                    </table>
                    <p class="submit">
                        <button type="submit" name="udpc_save" class="button-primary"><?php esc_html_e( '💾 Speichern', 'updraftplus-cleaner' ); ?></button>
                    </p>
                </form>

                <form method="post" action="">
                    <?php wp_nonce_field( 'udpc_settings' ); ?>
                    <?php if ( $opts['dry_run'] ) : ?>
                        <p style="color:#b45309;">⚠️ <?php esc_html_e( 'Simulationsmodus aktiv – es wird nichts gelöscht.', 'updraftplus-cleaner' ); ?></p>
                    <?php endif; ?>
                    <p>
                        <button type="submit" name="udpc_run" class="button button-secondary">
                            <?php esc_html_e( '▶️ Jetzt bereinigen', 'updraftplus-cleaner' ); ?>
                        </button>
                    </p>
                </form>

                <?php if ( ! empty( $opts['auto_clean'] ) ) :
                    $next = wp_next_scheduled( UDPC_CRON_HOOK );
                    if ( $next && $next > time() ) : ?>
                        <p style="color:#666;font-size:12px;">
                            ⏰ <?php echo udpc_kses( sprintf( __( 'Nächste automatische Bereinigung: %s', 'updraftplus-cleaner' ), '<strong>' . esc_html( wp_date( 'j. F Y, H:i', $next ) ) . '</strong>' ) ); ?>
                        </p>
                    <?php else : ?>
                        <p style="color:#888;font-size:12px;">
                            ℹ️ <?php esc_html_e( 'Automatisch aktiv – Bereinigung läuft beim nächsten WordPress-Seitenaufruf nach dem geplanten Intervall.', 'updraftplus-cleaner' ); ?><br>
                            <small>(<?php esc_html_e( 'WP-Cron ist auf diesem Hosting möglicherweise durch einen Server-Cronjob ersetzt – das ist normal.', 'updraftplus-cleaner' ); ?>)</small>
                        </p>
                    <?php endif;
                endif; ?>
            </div>

            <!-- BACKUP-ÜBERSICHT -->
            <div>
                <h2>📂 <?php esc_html_e( 'Pre-Update-Sicherungen', 'updraftplus-cleaner' ); ?></h2>
                <p style="color:#666;font-size:12px;"><?php esc_html_e( 'Verzeichnis:', 'updraftplus-cleaner' ); ?> <code><?php echo esc_html( $dir ); ?></code></p>
                <?php
                $regular_sets = array_filter( $all_history, function ( $b ) {
                    return ! udpc_is_pre_update( $b );
                } );
                $reg_decisions = udpc_regular_decisions( array_keys( array_filter( $regular_sets, function ( $b ) { return ! udpc_is_locked( $b ); } ) ), $opts );
                ?>
                <p style="font-size:12px;">
                    <?php esc_html_e( 'Alle Sicherungen:', 'updraftplus-cleaner' ); ?> <strong><?php echo count( $all_history ); ?></strong> &nbsp;|&nbsp;
                    <?php esc_html_e( 'Pre-Update:', 'updraftplus-cleaner' ); ?> <strong><?php echo count( $history ); ?></strong> &nbsp;|&nbsp;
                    <?php esc_html_e( 'Reguläre:', 'updraftplus-cleaner' ); ?> <strong><?php echo count( $regular_sets ); ?></strong>
                    <?php if ( ! empty( $opts['gfs_enabled'] ) ) : ?>
                    <br><span style="color:#27ae60;">✅ <?php echo esc_html( sprintf( __( 'Pre-Update: neueste %d behalten.', 'updraftplus-cleaner' ), (int) $opts['keep_sets'] ) ); ?></span>
                    <br><span style="color:#27ae60;">🗓️ <?php echo esc_html( sprintf( __( 'Reguläre (Staffel): letzte %1$d Tage, %2$d Wochen, %3$d Monate und %4$d Jahre je eine Sicherung behalten (0 = Stufe aus).', 'updraftplus-cleaner' ), (int) $opts['gfs_daily'], (int) $opts['gfs_weekly'], (int) $opts['gfs_monthly'], (int) $opts['gfs_yearly'] ) ); ?></span>
                    <?php elseif ( $opts['keep_regular'] > 0 ) : ?>
                    <br><span style="color:#27ae60;">✅ <?php echo esc_html( sprintf( __( 'Pre-Update: neueste %1$d behalten. Reguläre: neueste %2$d behalten.', 'updraftplus-cleaner' ), (int) $opts['keep_sets'], (int) $opts['keep_regular'] ) ); ?></span>
                    <?php else : ?>
                    <br><span style="color:#27ae60;">✅ <?php echo esc_html( sprintf( __( 'Pre-Update: neueste %d behalten. Reguläre Sicherungen werden nicht bereinigt.', 'updraftplus-cleaner' ), (int) $opts['keep_sets'] ) ); ?></span>
                    <?php endif; ?>
                    <?php if ( (int) $opts['min_age_days'] > 0 || ( empty( $opts['gfs_enabled'] ) && (int) $opts['min_age_regular_days'] > 0 ) ) : ?>
                    <br><span style="color:#27ae60;">⏳ <?php echo esc_html( sprintf( __( 'Mindestalter vor dem Löschen: Pre-Update %1$d Tage, Reguläre %2$d Tage (0 = kein Mindestalter).', 'updraftplus-cleaner' ), (int) $opts['min_age_days'], (int) $opts['min_age_regular_days'] ) ); ?></span>
                    <?php endif; ?>
                </p>

                <?php if ( empty( $all_history ) ) : ?>
                    <p><em><?php esc_html_e( 'Keine Sicherungen gefunden.', 'updraftplus-cleaner' ); ?></em></p>
                <?php else :
                    $pre_i = 0; $reg_i = 0;
                ?>
                    <table class="widefat striped" style="font-size:12px;">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Datum', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Typ', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Dienste', 'updraftplus-cleaner' ); ?></th>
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
                                $type_label = '<span style="color:#0073aa;font-weight:bold;">' . esc_html__( '⬆ Pre-Update', 'updraftplus-cleaner' ) . '</span>';
                            } else {
                                $reg_i++;
                                $decision   = $is_lock ? 'locked' : ( $reg_decisions[ (int) $ts_key ] ?? 'newest' );
                                $age_days   = (int) $opts['min_age_regular_days'];
                                $type_label = '<span style="color:#555;">' . esc_html__( '● Regulär', 'updraftplus-cleaner' ) . '</span>';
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
                                        <span style="color:#aaa;"><?php esc_html_e( 'nur lokal', 'updraftplus-cleaner' ); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ( $keep_this ) : ?>
                                        <span style="color:green;"><?php
                                            switch ( $decision ) {
                                                case 'locked':
                                                    esc_html_e( '🔒 Gesperrt – wird nie gelöscht', 'updraftplus-cleaner' );
                                                    break;
                                                case 'young':
                                                    echo esc_html( sprintf( __( '✅ Behalten (jünger als %d Tage)', 'updraftplus-cleaner' ), $age_days ) );
                                                    break;
                                                case 'recent':
                                                    echo esc_html( sprintf( __( '✅ Behalten (innerhalb der letzten %d Stunden)', 'updraftplus-cleaner' ), (int) $opts['gfs_hours'] ) );
                                                    break;
                                                case 'daily':
                                                    esc_html_e( '✅ Behalten (neueste des Tages)', 'updraftplus-cleaner' );
                                                    break;
                                                case 'weekly':
                                                    esc_html_e( '✅ Behalten (neueste der Woche)', 'updraftplus-cleaner' );
                                                    break;
                                                case 'monthly':
                                                    esc_html_e( '✅ Behalten (neueste des Monats)', 'updraftplus-cleaner' );
                                                    break;
                                                case 'yearly':
                                                    esc_html_e( '✅ Behalten (neueste des Jahres)', 'updraftplus-cleaner' );
                                                    break;
                                                default:
                                                    esc_html_e( '✅ Behalten', 'updraftplus-cleaner' );
                                            }
                                        ?></span>
                                    <?php else : ?>
                                        <span style="color:red;"><?php
                                            echo ( $opts['delete_remote'] && $set_services )
                                                ? esc_html__( '🗑️ Löschen (lokal+remote)', 'updraftplus-cleaner' )
                                                : esc_html__( '🗑️ Löschen (lokal)', 'updraftplus-cleaner' );
                                        ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <?php if ( ! empty( $opts['log_entries'] ) ) : ?>
                    <h2 style="margin-top:24px;">📋 <?php esc_html_e( 'Letzte Läufe', 'updraftplus-cleaner' ); ?></h2>
                    <table class="widefat striped" style="font-size:11px;">
                        <thead>
                            <tr>
                                <th><?php esc_html_e( 'Zeitpunkt', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Pre-Upd.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Beh.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Gel.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Reg.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Reg.gel.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Rem.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Err.', 'updraftplus-cleaner' ); ?></th>
                                <th><?php esc_html_e( 'Modus', 'updraftplus-cleaner' ); ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ( array_slice( $opts['log_entries'], 0, 10 ) as $entry ) :
                            if ( ! isset( $entry['kept'] ) ) continue; // übersprungene Läufe ohne Statistik ignorieren ?>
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
                <h2 style="margin-top:24px;">📋 <?php esc_html_e( 'Zuletzt geändert', 'updraftplus-cleaner' ); ?></h2>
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
    array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=' . UDPC_SLUG ) ) . '">' . esc_html__( 'Einstellungen', 'updraftplus-cleaner' ) . '</a>' );
    return $links;
} );
