# Cleaner for UpdraftPlus – Anleitung und Entwicklerhinweise

Aktuelle Version: **2.6.1** (Schema `major.minor.patch`; die Versionsnummer steht nur im Plugin-Header, `UDPC_VERSION` wird daraus gelesen) · Autor: Michele Chesi · Lizenz: GPL-2.0-or-later

> Unabhängiges Plugin – nicht mit UpdraftPlus oder Team Updraft verbunden und nicht von ihnen unterstützt. Der frühere Name war „UpdraftPlus Cleaner"; Ordner, Slug und interne Namen sind unverändert geblieben.

---

## Was macht das Plugin?

UpdraftPlus löscht automatische Zwischensicherungen („Automatische Sicherung vor Update") nicht selbst. Diese belegen mit der Zeit die Retention-Plätze und verdrängen reguläre Sicherungen.

Das Plugin bereinigt automatisch:

- **Pre-Update-Sicherungen** – alle außer den neuesten N
- **Reguläre Sicherungen** – optional, alle außer den neuesten N
- **Lokal und remote** (Dropbox, Google Drive, S3, FTP, OneDrive, …)

---

## Installation und Updates

1. ZIP-Datei herunterladen (GitHub → Releases)
2. WordPress-Admin → **Plugins → Installieren → Plugin hochladen**
3. **Aktivieren** – das Plugin leitet zur Einstellungsseite weiter

**Ab 2.6.0 kommen Updates automatisch über GitHub** (Plugin Update Checker; Prüfung ca. alle 12 Stunden, sofort über „Nach Updates suchen"). Seiten mit 2.5.x oder älter müssen **einmal manuell** auf 2.6.0 aktualisiert werden: ZIP hochladen, WordPress fragt, ob das vorhandene Plugin ersetzt werden soll (Ordnername `updraftplus-cleaner`). Die Einstellungen bleiben erhalten.

Bei 403-Fehlern des Update-Checkers (Rate-Limit bei Shared-Hosting-IPs) in der `wp-config.php` der Seite:

```php
define( 'UDPC_GITHUB_TOKEN', 'github_pat_...' );
```

---

## Erste Einrichtung

Nach der Aktivierung erscheint die Warnung **„Noch nicht konfiguriert"** – das Plugin tut solange nichts.

1. Einstellungen prüfen und anpassen
2. **Speichern** klicken
3. Optional: **▶️ Jetzt bereinigen** für sofortige Ausführung

---

## Einstellungen

| Einstellung | Standard | Bedeutung |
|---|---|---|
| Pre-Update-Sets behalten | 1 | Neueste N „Automatische Sicherung vor Update"-Sets bleiben. Empfehlung 1, sonst verdrängen sie reguläre Sicherungen. |
| Reguläre Sicherungen behalten | 0 | 0 = reguläre Sicherungen nicht bereinigen (UpdraftPlus verwaltet sie selbst). Größer 0 = nur die neuesten N behalten. |
| Remote-Backups löschen | an | Auch auf Remote-Speichern löschen; aus = nur lokale Dateien. |
| Automatisch bereinigen | an | WP-Cron-Job aktivieren. |
| Häufigkeit | täglich | stündlich, zweimal täglich, täglich, wöchentlich. |
| Simulationsmodus | aus | Zeigt, was gelöscht würde, löscht aber nichts. Empfohlen für den ersten Test. |

> Bei Hostern mit echtem Server-Cronjob (z. B. one.com) wird der nächste Termin nicht angezeigt, die Bereinigung läuft trotzdem.

Die rechte Spalte zeigt alle Sicherungen mit Typ, Diensten und Status (behalten / wird gelöscht) sowie das Log der letzten Läufe.

---

## Erkennung von Pre-Update-Sicherungen

- Feld `autobackup = true` in der Backup-History (neuere UpdraftPlus-Versionen)
- Feld `label = "Automatische Sicherung vor Update"` (ältere Versionen)

Alle anderen Sicherungen gelten als regulär.

## Remote-Löschung

Unterstützt: Google Drive, Dropbox, Amazon S3, S3-kompatibel, FTP, SFTP, OneDrive, Azure, Backblaze, WebDAV, pCloud. Über die UpdraftPlus-API: bevorzugt `UpdraftPlus_BackupHistory::delete_backup()`, sonst direkt über die Storage-Klassen. Sets, die **nur remote** existieren, werden erkannt und remote gelöscht – kein Fehler.

---

## Häufige Fragen

**Werden vollständige Sicherungen gelöscht?** Nein, solange „Reguläre Sicherungen behalten" auf 0 steht.

**Warum löscht das Plugin auch den Datenbank-Eintrag?** UpdraftPlus liest bei „Lokalen Ordner erneut durchsuchen" alle Dateien neu ein. Würde nur der Eintrag gelöscht, tauchten Sets nach dem Scan wieder auf – daher immer Dateien **und** Eintrag.

**„Keine lokalen Dateien gefunden"?** Kein Fehler: UpdraftPlus löscht lokale Kopien nach erfolgreichem Upload, das Set existiert nur remote.

---

## Entwicklung und Release

### Dateien

- `updraftplus-cleaner.php` – gesamte Plugin-Logik (Funktionen mit Präfix `udpc_`)
- `uninstall.php` – entfernt Einstellungen und Cron beim Löschen (UpdraftPlus-Daten bleiben unberührt)
- `languages/` – `.pot`, `.po`, `.mo` für en_US, en_GB, da_DK, it_IT, fr_FR
- `readme.txt`, `readme-{locale}.txt` – Quelle für das „Details anzeigen"-Popup (lokalisiert)
- `vendor/plugin-update-checker/` – Updates über GitHub
- `bump-version.sh` – Version setzen, optional committen, pushen, Release erstellen
- `.gitignore`, `.gitattributes` – `export-ignore` hält Doku, Skript und `.po`/`.pot` aus dem Release-ZIP

### Neue Version veröffentlichen

1. Änderung machen und auf einer Testseite prüfen
2. Changelog-Eintrag `= x.y.z =` in `readme.txt` und allen `readme-{locale}.txt` ergänzen, Upgrade Notice falls nötig
3. Neue Version oben in `udpc_get_changelog()` eintragen (übersetzbar mit `__()`); ältere Einträge bleiben in `UDPC_CHANGELOG`
4. Neue oder geänderte Texte in `.pot`, `.po` und `.mo` (en, da, it, fr) nachziehen
5. `./bump-version.sh x.y.z --yes --release` – setzt die Version (Header, readmes), committet, pusht und erstellt das GitHub-Release `vx.y.z` mit dem Changelog-Text (setzt `gh auth login` voraus)

### Hinweise

- Zeitangaben mit `wp_date()` ausgeben, nicht mit `date_i18n()` (das würde echte Zeitstempel um die Zeitzone verschieben).
- Der Update-Checker aktiviert das Plugin nicht neu; Einrichtung, die nach einem Update nötig ist, gehört nicht in den Aktivierungs-Hook.
- Interne Bezeichner (`udpc_*`, `UDPC_*`, Option `udpc_settings`, Cron-Hook `udpc_scheduled_cleanup`) nicht umbenennen, sie sind auf bestehenden Seiten im Einsatz.

---

## Versionsverlauf (Kurzfassung)

| Version | Wichtigste Änderung |
|---------|---------------------|
| 2.6.1 | Umbenannt in „Cleaner for UpdraftPlus", Hinweis auf Unabhängigkeit |
| 2.6.0 | Updates über GitHub, Übersetzungen (en/da/it/fr), Fix: Feld „Reguläre Sicherungen behalten", Zeitzone, Nonce, uninstall.php |
| 2.5.x | Reguläre Sicherungen optional bereinigen, gemeinsame Übersicht |
| 2.4.x | Weiterleitung nach Aktivierung, Schutz vor vorzeitigem Lauf |
| 2.3.x | Cron-Fixes, Anzeigeverbesserungen |
| 2.2.x | Fix: Dateinamen mit Bindestrich-Schema, Fallback-Pfad deaktiviert |
| 2.1.x | Fix: label-basierte Pre-Update-Erkennung, Versionierung |
| 2.0.0 | Remote-Löschung über UpdraftPlus-API |
| 1.0.0 | Erste Version: lokale Bereinigung |
