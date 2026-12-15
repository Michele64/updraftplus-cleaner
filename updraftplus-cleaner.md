# Cleaner for UpdraftPlus – Anleitung und Entwicklerhinweise

**Version:** 2.13.7

Schema `major.minor.patch`; die Versionsnummer steht im Plugin-Header, `UDPC_VERSION` wird daraus gelesen · Autor: Michele Chesi · Lizenz: GPL-2.0-or-later

> Unabhängiges Plugin – nicht mit UpdraftPlus oder Team Updraft verbunden und nicht von ihnen unterstützt. Der frühere Name war „UpdraftPlus Cleaner"; Ordner, Slug und interne Namen sind unverändert geblieben.

---

## Was macht das Plugin?

UpdraftPlus löscht automatische Zwischensicherungen („Automatische Sicherung vor Update") nicht selbst. Diese belegen mit der Zeit die Retention-Plätze und verdrängen reguläre Sicherungen.

Das Plugin bereinigt automatisch:

- **Pre-Update-Sicherungen** – alle außer den neuesten N
- **Reguläre Sicherungen** – optional, alle außer den neuesten N
- **Mindestalter** – optional, je Typ getrennt: Sets werden nur gelöscht, wenn sie zusätzlich älter als X Tage sind (siehe „Retention-Regel")
- **Staffel-Aufbewahrung** – optional für reguläre Sicherungen: je Tag, Woche, Monat und Jahr bleibt die neueste erhalten (siehe „Staffel-Aufbewahrung")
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
| Pre-Update: Mindestalter (Tage) | 0 | 0 = aus. Größer 0 = ein Pre-Update-Set wird erst gelöscht, wenn es älter als diese Anzahl Tage ist (zusätzlich zur Anzahl-Regel). |
| Reguläre Sicherungen behalten | 0 | 0 = reguläre Sicherungen nicht bereinigen (UpdraftPlus verwaltet sie selbst). Größer 0 = nur die neuesten N behalten. |
| Reguläre: Mindestalter (Tage) | 0 | 0 = aus. Wirkt nur, wenn „Reguläre Sicherungen behalten" größer als 0 ist. |
| Reguläre: Staffel-Aufbewahrung | aus | Ausdünnen älterer regulärer Sicherungen (siehe „Staffel-Aufbewahrung"). Vier Zahlen: Tage (7), Wochen (4), Monate (12), Jahre (3); 0 = Stufe aus. Bei aktiver Staffel gelten „Reguläre Sicherungen behalten" und „Reguläre: Mindestalter" nicht. |
| Remote-Backups löschen | an | Auch auf Remote-Speichern löschen; aus = nur lokale Dateien. |
| Automatisch bereinigen | an | WP-Cron-Job aktivieren. |
| Häufigkeit | täglich | stündlich, zweimal täglich, täglich, wöchentlich. |
| Simulationsmodus | aus | Zeigt, was gelöscht würde, löscht aber nichts. Empfohlen für den ersten Test. |

> Bei Hostern mit echtem Server-Cronjob (z. B. one.com) wird der nächste Termin nicht angezeigt, die Bereinigung läuft trotzdem.

Die rechte Spalte zeigt alle Sicherungen mit Typ, Diensten und Status (behalten / wird gelöscht) sowie das Log der letzten Läufe.

---

## Retention-Regel (ab 2.7.0)

Je Typ (Pre-Update, regulär) gilt dieselbe Regel. Ein Set wird **nur gelöscht, wenn beide Bedingungen zutreffen**:

1. Es gehört **nicht** zu den neuesten N Sets seines Typs (Rang > N).
2. Es ist **älter** als das Mindestalter in Tagen (0 = Altersregel aus).

Beispiel (N = 1, Mindestalter 30): Pre-Update-Sets von vor 1, 5, 20 und 40 Tagen → nur das 40 Tage alte wird gelöscht; die 5 und 20 Tage alten bleiben, weil sie jünger als 30 Tage sind. Mit Mindestalter 0 (Standard) würden alle außer dem neuesten gelöscht – exakt das Verhalten früherer Versionen, bestehende Seiten ändern sich also nicht.

- Die Anzahl N schützt immer: die neuesten N Sets bleiben unabhängig vom Alter erhalten.
- Das Alter wird am Zeitstempel des Sets in der UpdraftPlus-Historie gemessen; genau X Tage alte Sets gelten bereits als „älter".
- Die Altersregel allein bereinigt **keine** regulären Sicherungen: bei „Reguläre Sicherungen behalten" = 0 bleibt alles unberührt.
- Der Simulationsmodus und die Übersichtstabelle verwenden dieselbe Entscheidungsfunktion (`udpc_retention_decision()`); die Tabelle zeigt „Behalten (jünger als X Tage)", wenn ein Set nur wegen des Mindestalters bleibt.
- Die Regel „Alter ODER Anzahl" (strengere gewinnt) gibt es bewusst nicht: sie würde nach einem Update-Marathon frische Sets löschen.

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
- `languages/` – `.pot`, `.po`, `.mo` für de_DE, da_DK, it_IT, fr_FR, es_ES, pt_BR, nl_NL, pl_PL, ja, zh_CN (Quellsprache der Texte ist Englisch)
- `readme.txt`, `readme-{locale}.txt` – Quelle für das „Details anzeigen"-Popup (lokalisiert)
- `lib/plugin-update-checker/` – Plugin Update Checker 6.x, Updates über GitHub-Releases (wird nur im Backend, bei Cron und in WP-CLI geladen, siehe `udpc_init_updater()`, Init-Priorität 20; Popup „Details ansehen“ zeigt die lokalisierte `readme-{locale}.txt` über `udpc_localize_plugin_info()`; im Frontend entfallen so rund 20 PHP-Dateien pro Aufruf)
- `release.sh` – liest die Version (ändert keine Dateien), prüft sie in Header, `README.md`, dieser Datei und allen readmes, committet, taggt, pusht und erstellt das GitHub-Release mit ZIP-Asset
- `.gitignore`, `.gitattributes` – `export-ignore` hält Doku, Skript und `.po`/`.pot` aus dem Release-ZIP

### Neue Version veröffentlichen

1. Änderung machen und auf einer Testseite prüfen
2. Changelog-Eintrag `= x.y.z =` in `readme.txt` und allen `readme-{locale}.txt` ergänzen, Upgrade Notice falls nötig
3. Neue Version oben in `udpc_get_changelog()` eintragen (übersetzbar mit `__()`); ältere Einträge bleiben in `UDPC_CHANGELOG`
4. Neue oder geänderte Texte in `.pot`, `.po` und `.mo` (de, da, it, fr) nachziehen; Quelltexte sind Englisch
5. Version von Hand überall eintragen (Header, `**Version:**` in `README.md` und dieser Datei, `Stable tag` in allen readmes), dann `./release.sh` – committet, pusht und erstellt das GitHub-Release `vx.y.z` (setzt `gh auth login` voraus)

### Hinweise

- Zeitangaben mit `wp_date()` ausgeben, nicht mit `date_i18n()` (das würde echte Zeitstempel um die Zeitzone verschieben).
- Der Update-Checker aktiviert das Plugin nicht neu; Einrichtung, die nach einem Update nötig ist, gehört nicht in den Aktivierungs-Hook.
- Interne Bezeichner (`udpc_*`, `UDPC_*`, Option `udpc_settings`, Cron-Hook `udpc_scheduled_cleanup`) nicht umbenennen, sie sind auf bestehenden Seiten im Einsatz.

---

## Staffel-Aufbewahrung (ab 2.8.0)

Für **reguläre** Sicherungen (nicht für Pre-Update-Sets) gibt es optional eine Staffel nach dem Prinzip Großvater-Vater-Sohn. Pro Stufe bleibt in jedem der letzten N Zeiträume, in denen es Sicherungen gibt, die jeweils **neueste** erhalten:

| Stufe | Einstellung (Standard) | Es bleibt … |
|---|---|---|
| Stunden (davor) | aus | **alle** Sicherungen der letzten N Stunden bleiben, z. B. 24 bei stündlichen Sicherungen; danach greifen die Stufen darunter |
| Täglich | 7 Tage | die neueste Sicherung jedes der letzten 7 Tage mit Sicherungen |
| Wöchentlich | 4 Wochen | die neueste Sicherung jeder der letzten 4 Kalenderwochen (ISO, Montag bis Sonntag) |
| Monatlich | 12 Monate | die neueste Sicherung jedes der letzten 12 Monate |
| Jährlich | 3 Jahre | die neueste Sicherung jedes der letzten 3 Jahre |

Eine Sicherung bleibt, sobald sie in **mindestens einer** Stufe ausgewählt ist; alles andere wird gelöscht (lokal und remote, wenn aktiviert). Beispiel: Es gibt tägliche Sicherungen. Die letzten 7 Tage bleiben vollständig, aus den Wochen davor bleibt je eine pro Woche, aus den Monaten davor je eine pro Monat, und aus den Jahren davor je eine pro Jahr.

- Zur Auswahl stehen gängige Werte (z. B. Jahre 0–25, Monate 0–36); ein bereits gespeicherter Wert bleibt immer wählbar. 0 schaltet eine Stufe aus.
- **Stundenstufe:** Mit „Innerhalb von 24 Stunden alle behalten“ und „Alle 7 Tage eine pro Tag“ bleiben bei stündlichen Sicherungen alle der letzten 24 Stunden erhalten, ältere werden auf die neueste je Tag ausgedünnt. Die Gesamtzahl liest dafür den Zeitplan aus UpdraftPlus (Dateien und Datenbank, jeweils der kürzere Abstand: 2, 4, 8, 12 Stunden, täglich …) und rechnet mit Stunden ÷ Abstand Sicherungen, bei unbekanntem oder manuellem Zeitplan mit einer Sicherung pro Stunde (ungünstigster Fall). Hinweis: In UpdraftPlus ist „stündlich“ nur für die Datenbank wählbar, für Dateien erst ab alle 2 Stunden.
- Die **neueste Sicherung bleibt immer erhalten**, auch wenn alle Stufen auf 0 stehen.
- Die Zeiträume richten sich nach der Zeitzone der Website.
- Die vier Stufen werden als Sätze mit **Auswahlfeldern** eingestellt („Alle 7 Tage eine pro Tag“, „Alle 4 Wochen eine pro Woche“, „Alle 12 Monate eine pro Monat“, „Darüber hinaus 3 Jahre behalten“). Darunter steht die **Gesamtzahl** („Es bleiben höchstens 26 Sicherungen …“); sie aktualisiert sich sofort. Bei aktiver Staffel zeigt „Reguläre Sicherungen behalten“ diese Gesamtzahl und ist – wie „Reguläre: Mindestalter“ – deaktiviert; deren gespeicherte Werte bleiben erhalten und gelten wieder, sobald die Staffel ausgeschaltet wird.
- Ist die Staffel aktiv, gelten „Reguläre Sicherungen behalten" und „Reguläre: Mindestalter" nicht. Pre-Update-Sets sind nicht betroffen und folgen weiter „Pre-Update-Sets behalten" samt Mindestalter.
- **Zusammenspiel mit UpdraftPlus:** UpdraftPlus löscht am Ende jeder Sicherung alles außer den neuesten N Sets (Einstellung „aufzubewahrende Sicherungen“, getrennt für Dateien und Datenbank). Steht dieser Wert unter der Gesamtzahl der Staffel, kann die Staffel nicht greifen; das Plugin zeigt dann einen Warnhinweis (live beim Ändern der Auswahl). Abhilfe: den Wert in UpdraftPlus mindestens auf die Gesamtzahl der Staffel erhöhen.
- Standard ist **aus** – bestehende Seiten ändern sich beim Update nicht. Zum Ausprobieren zuerst den Simulationsmodus einschalten: Die Tabelle zeigt je Sicherung, ob und warum sie bleibt („neueste des Tages / der Woche / des Monats / des Jahres").
- Technik: `udpc_gfs_plan()` berechnet die Auswahl, `udpc_regular_decisions()` wählt zwischen Staffel und Anzahl/Mindestalter; Bereinigung, Simulation und Tabelle nutzen dieselbe Funktion.

---

## Gesperrte Sicherungen (ab 2.13.0)

In UpdraftPlus kann ein Set als „nur manuell löschen“ gesperrt werden (Feld `always_keep` in der Historie). Das Plugin löscht solche Sets **nie** – weder bei Pre-Update-Sets noch bei regulären Sicherungen, mit oder ohne Staffel. Sie zählen auch **nicht** zu den Mengen der Regeln („neueste N“, Staffel-Gesamtzahl): Die Anzahl gilt für die nicht gesperrten Sets. (UpdraftPlus selbst zählt gesperrte Sets nur mit, solange sein Limit noch nicht erreicht ist; deshalb kann bei vielen gesperrten Sets die UpdraftPlus-Retention dort früher greifen.) Die Übersichtstabelle zeigt sie als „🔒 Gesperrt – wird nie gelöscht“. Vor 2.13.0 wurde das Feld nicht beachtet.

---

## Versionsverlauf (Kurzfassung)

| Version | Wichtigste Änderung |
|---------|---------------------|
| 2.13.7 | Übersetzungen für Spanisch, Portugiesisch (Brasilien), Niederländisch, Polnisch, Japanisch und Chinesisch samt lokalisierten `readme-<locale>.txt` |
| 2.13.6 | Quellsprache jetzt Englisch (de/da/it/fr als Übersetzungen), Update-Checker 6.x in `lib/`, lokalisiertes „Details ansehen“-Popup mit Sprach-Fallback, Plugin URI auf GitHub, `bump-version.sh` durch `release.sh` ersetzt |
| 2.13.5 | Update-Checker wird nur noch im Backend, bei Cron und in WP-CLI geladen (im Frontend rund 20 PHP-Dateien weniger pro Aufruf) |
| 2.13.4 | Layout: Formular breiter (Spalten 3:2), Staffel-Zeilen brechen nicht um, unter 1100 px stehen Formular und Übersicht untereinander |
| 2.13.3 | Staffel: Auswahlfelder zeigen „aus“ statt „0“ |
| 2.13.2 | Staffel: schmalere Auswahlfelder, bei 0 steht nur „0“ |
| 2.13.1 | Fix: Gesamtzahl-Text der Staffel nennt bei der Stundenstufe die Summe und aktualisiert sich beim Ändern der Stunden |
| 2.13.0 | Fix: in UpdraftPlus gesperrte Sicherungen („nur manuell löschen“, `always_keep`) werden nie gelöscht und zählen nicht mit; Tabelle zeigt „Gesperrt“ |
| 2.12.1 | Gesamtzahl der Staffel rechnet mit dem UpdraftPlus-Sicherungsabstand (2, 4, 8, 12 Stunden …) statt mit stündlichen Sicherungen |
| 2.12.0 | Staffel: neue Stufe „Innerhalb von N Stunden alle behalten“ (z. B. stündliche Sicherungen 24 Stunden lang vollständig, danach je Tag die neueste) |
| 2.11.0 | Warnhinweis, wenn die Retention von UpdraftPlus (Dateien/Datenbank) kleiner ist als die Gesamtzahl der Staffel |
| 2.10.0 | Staffel-Aufbewahrung als Sätze mit Auswahlfeldern („Alle 7 Tage eine pro Tag“ …); „Reguläre Sicherungen behalten“ zeigt bei aktiver Staffel die Gesamtzahl und ist zusammen mit dem Mindestalter deaktiviert |
| 2.9.1 | Staffel-Aufbewahrung: „es bleibt jeweils die neueste Sicherung" einmal im Einleitungstext, kürzere Zeilen in der Auswahl |
| 2.9.0 | Beschreibung der Staffel-Aufbewahrung zeigt die aktuelle Auswahl und aktualisiert sich beim Ändern der Zahlen sofort (JavaScript) |
| 2.8.1 | Fix: Eingabefelder der Staffel-Aufbewahrung übersichtlich untereinander angeordnet |
| 2.8.0 | Staffel-Aufbewahrung für reguläre Sicherungen (je Tag, Woche, Monat, Jahr die neueste; Anzahl je Stufe einstellbar), Übersicht zeigt den Grund |
| 2.7.1 | Fix: falscher Menüpunkt (UpdraftPlus) im Admin-Menü hervorgehoben; Seiten-Adresse jetzt `options-general.php?page=udpc-cleaner` (alte Adresse leitet weiter) |
| 2.7.0 | Retention-Regel „Mindestalter" (Tage) für Pre-Update- und reguläre Sicherungen, Statusanzeige „jünger als X Tage" |
| 2.6.1 | Umbenannt in „Cleaner for UpdraftPlus", Hinweis auf Unabhängigkeit |
| 2.6.0 | Updates über GitHub, Übersetzungen (en/da/it/fr), Fix: Feld „Reguläre Sicherungen behalten", Zeitzone, Nonce, uninstall.php |
| 2.5.x | Reguläre Sicherungen optional bereinigen, gemeinsame Übersicht |
| 2.4.x | Weiterleitung nach Aktivierung, Schutz vor vorzeitigem Lauf |
| 2.3.x | Cron-Fixes, Anzeigeverbesserungen |
| 2.2.x | Fix: Dateinamen mit Bindestrich-Schema, Fallback-Pfad deaktiviert |
| 2.1.x | Fix: label-basierte Pre-Update-Erkennung, Versionierung |
| 2.0.0 | Remote-Löschung über UpdraftPlus-API |
| 1.0.0 | Erste Version: lokale Bereinigung |
