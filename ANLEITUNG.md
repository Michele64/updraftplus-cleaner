# UpdraftPlus Cleaner – Anleitung

**Version 2.5.0 · Autor: Michele Chesi · Lizenz: GPL-2.0+**

---

## Was macht das Plugin?

UpdraftPlus löscht automatische Zwischensicherungen („Automatische Sicherung vor Update") nicht selbst. Diese belegen mit der Zeit die Retention-Plätze und verdrängen reguläre Sicherungen.

Das Plugin bereinigt automatisch:

- **Pre-Update-Sicherungen** – alle außer den neuesten N
- **Reguläre Sicherungen** – optional, alle außer den neuesten N
- **Lokal und remote** (Dropbox, Google Drive, S3, FTP, OneDrive, …)

Vollständige Sicherungen ohne Typ-Markierung werden vom regulären Bereiniger erfasst – Pre-Update-Sets immer separat.

---

## Installation

1. ZIP-Datei herunterladen
2. WordPress-Admin → **Plugins → Installieren → Plugin hochladen**
3. ZIP auswählen und installieren
4. **Aktivieren** – das Plugin leitet automatisch zur Einstellungsseite weiter

---

## Erste Einrichtung

Nach der Aktivierung erscheint die Warnung **„Noch nicht konfiguriert"** – das Plugin tut solange nichts.

1. Einstellungen prüfen und anpassen (siehe unten)
2. **Speichern** klicken
3. Optional: **▶️ Jetzt bereinigen** für sofortige Ausführung

---

## Einstellungen

### Pre-Update-Sets behalten
Anzahl der neuesten „Automatische Sicherung vor Update"-Sets die behalten werden.

**Empfehlung: 1** – mehr als eine Pre-Update-Sicherung wird selten benötigt. Zu viele belegen die UpdraftPlus-Retention und verdrängen reguläre Sicherungen.

### Reguläre Sicherungen behalten
Anzahl der neuesten regulären Sicherungen die behalten werden.

- **0** (Standard) = reguläre Sicherungen nicht bereinigen, UpdraftPlus verwaltet sie selbst über die eigene Retention-Einstellung
- **> 0** = nur die neuesten N regulären Sets behalten, ältere werden gelöscht

### Remote-Backups löschen
Veraltete Sicherungen auch auf konfigurierten Remote-Speichern löschen (Dropbox, Google Drive, S3, FTP usw.).

Aktiviert = lokal **und** remote löschen.  
Deaktiviert = nur lokale Dateien löschen.

### Automatisch bereinigen
WP-Cron-Job aktivieren. Die Bereinigung läuft dann automatisch im eingestellten Intervall.

> **Hinweis für one.com und andere Hoster mit echtem Server-Cronjob:** Der nächste Ausführungszeitpunkt wird nicht angezeigt, da WP-Cron durch einen Server-Cronjob ersetzt ist. Die Bereinigung läuft trotzdem korrekt.

### Häufigkeit
Intervall des automatischen Cron-Jobs: stündlich, zweimal täglich, täglich oder wöchentlich.

### Simulationsmodus
Wenn aktiviert: das Plugin zeigt was gelöscht werden würde, löscht aber nichts. Empfohlen für den ersten Test.

---

## Backup-Übersicht

Die rechte Spalte der Einstellungsseite zeigt:

- Gesamtzahl aller Sicherungen
- Davon Pre-Update-Sets und reguläre Sets
- Status jedes Pre-Update-Sets: **Behalten** oder **Wird gelöscht**
- Log der letzten 20 Bereinigungsläufe

---

## Erkennung von Pre-Update-Sicherungen

Das Plugin erkennt Pre-Update-Sicherungen anhand von zwei Merkmalen (je nach UpdraftPlus-Version):

- Feld `autobackup = true` in der Backup-History (neuere UD-Versionen)
- Feld `label = "Automatische Sicherung vor Update"` (ältere UD-Versionen)

Alle anderen Sicherungen gelten als regulär.

---

## Remote-Löschung

Das Plugin unterstützt alle gängigen UpdraftPlus-Remote-Speicher:

Google Drive, Dropbox, Amazon S3, S3-kompatibel, FTP, SFTP, OneDrive, Azure, Backblaze, WebDAV, pCloud

Die Remote-Löschung erfolgt über die interne UpdraftPlus-API:
1. `UpdraftPlus_BackupHistory::delete_backup()` (bevorzugt, ab UD 1.22+)
2. Direkt über die Storage-Klassen des jeweiligen Dienstes (Fallback)

Sets die **nur remote** existieren (lokale Kopie nach Upload gelöscht) werden korrekt erkannt und remote gelöscht – kein Fehler.

---

## Häufige Fragen

**Werden vollständige Sicherungen gelöscht?**  
Nein – solange `Reguläre Sicherungen behalten = 0` eingestellt ist. Dann berührt das Plugin ausschließlich Pre-Update-Sets.

**Was passiert wenn ich „Lokalen Ordner erneut durchsuchen" klicke?**  
UpdraftPlus liest alle Dateien im Backup-Verzeichnis neu ein. Sicherungen deren Dateien bereits gelöscht wurden erscheinen dann nicht mehr. Nur der DB-Eintrag zu löschen ohne die Dateien würde nach diesem Scan wieder auftauchen – das Plugin löscht daher immer Dateien **und** DB-Eintrag.

**Fehler: „Keine lokalen Dateien gefunden"**  
Kein echtes Problem – das Set existiert nur auf dem Remote-Speicher (UpdraftPlus löscht lokale Kopien nach erfolgreichem Upload). Remote-Löschung funktioniert trotzdem.

**Der Cron läuft sofort nach Aktivierung**  
Nicht mehr – seit v2.4.0 läuft das Plugin erst nach dem ersten Speichern der Einstellungen.

---

## Versionsverlauf (Kurzfassung)

| Version | Wichtigste Änderung |
|---------|---------------------|
| 2.5.0 | Reguläre Sicherungen optional bereinigen |
| 2.4.x | Weiterleitung nach Aktivierung, Schutz vor vorzeitigem Lauf |
| 2.3.x | Cron-Fixes, Anzeigeverbesserungen |
| 2.2.x | Fix: Dateinamen mit Bindestrich-Schema, Fallback-Pfad deaktiviert |
| 2.1.x | Fix: label-basierte Pre-Update-Erkennung, Versionierung |
| 2.0.0 | Remote-Löschung über UpdraftPlus-API |
| 1.0.0 | Erste Version: lokale Bereinigung |
