=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, bereinigung, wartung
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Löscht automatisch veraltete UpdraftPlus-Sicherungen lokal UND auf Remote-Speichern (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus löscht automatische Zwischensicherungen („Automatische Sicherung vor Update") nicht selbst. Diese belegen mit der Zeit die Retention-Plätze und verdrängen reguläre Sicherungen. Cleaner for UpdraftPlus bereinigt:

* **Pre-Update-Sicherungen** – alle außer den neuesten N
* **Reguläre Sicherungen** – optional, alle außer den neuesten N
* **Mindestalter** – optional: Sets werden nur gelöscht, wenn sie zusätzlich älter als X Tage sind
* **Staffel-Aufbewahrung** – optional für reguläre Sicherungen: je Tag, Woche, Monat und Jahr bleibt die neueste erhalten, Anzahl je Stufe einstellbar
* **Lokal und remote** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Mit Simulationsmodus zum gefahrlosen Ausprobieren. Aus Sicherheitsgründen tut das Plugin erst etwas, nachdem die Einstellungen einmal gespeichert wurden. Die Einstellungen finden sich unter **Einstellungen → Cleaner for UpdraftPlus**.

Unabhängiges Plugin – nicht mit UpdraftPlus oder Team Updraft verbunden und nicht von ihnen unterstützt. „UpdraftPlus" ist eine Marke der jeweiligen Inhaber.

== Installation ==

1. Die aktuelle ZIP-Datei aus dem [GitHub-Repository](https://github.com/Michele64/updraftplus-cleaner/releases) herunterladen
2. Unter **Plugins → Installieren → Plugin hochladen** hochladen, oder in `wp-content/plugins/` entpacken
3. Plugin aktivieren – es leitet zur Einstellungsseite weiter
4. Einstellungen prüfen und einmal **Speichern**; erst dann ist die automatische Bereinigung aktiv

Updates werden automatisch über das GitHub-Repository bezogen, kein zusätzlicher Update-Server nötig.

== Changelog ==

= 2.13.7 =
* Übersetzungen ergänzt: Spanisch, Portugiesisch (Brasilien), Niederländisch, Polnisch, Japanisch und Chinesisch (vereinfacht).

= 2.13.6 =
* Englisch ist jetzt die Quellsprache (Deutsch, Dänisch, Italienisch und Französisch als Übersetzungen); der Update-Checker wurde auf 6.x aktualisiert, und das Popup „Details ansehen“ fällt jetzt auch auf dieselbe Sprache zurück (z. B. zeigt de_AT den deutschen Text).

= 2.13.5 =
* Der Update-Checker wird nur noch im Backend, bei Cron und in WP-CLI geladen; im Frontend spart das rund 20 PHP-Dateien pro Aufruf

= 2.13.4 =
* Einstellungsseite: Das Formular hat jetzt mehr Platz, die Zeilen der Staffel-Aufbewahrung brechen nicht mehr um; auf schmalen Bildschirmen stehen Formular und Übersicht untereinander

= 2.13.3 =
* Staffel-Aufbewahrung: In den Auswahlfeldern steht statt „0" jetzt „aus"

= 2.13.2 =
* Staffel-Aufbewahrung: Die Auswahlfelder sind schmaler und zeigen bei 0 nur noch „0"

= 2.13.1 =
* Fix: Bei der Stundenstufe der Staffel zeigt der Text jetzt die Gesamtzahl und passt sich beim Ändern der Stunden an

= 2.13.0 =
* Fix: In UpdraftPlus gesperrte Sicherungen („nur manuell löschen") werden nie gelöscht und zählen nicht zu den Mengen der Aufbewahrungsregeln

= 2.12.1 =
* Staffel-Aufbewahrung: Die Gesamtzahl berücksichtigt den eingestellten UpdraftPlus-Sicherungsabstand (z. B. alle 4 Stunden) statt stündlicher Sicherungen

= 2.12.0 =
* Neu: Staffel-Aufbewahrung mit Stufe „Innerhalb von N Stunden alle behalten" – z. B. bei stündlichen Sicherungen alle der letzten 24 Stunden und danach je Tag die neueste

= 2.11.0 =
* Neu: Warnhinweis bei der Staffel-Aufbewahrung, wenn UpdraftPlus selbst weniger Sicherungen behält, als die Staffel benötigt

= 2.10.0 =
* Staffel-Aufbewahrung übersichtlicher: Zeilen „Alle 7 Tage eine pro Tag" usw. mit Auswahlfeldern; „Reguläre Sicherungen behalten" zeigt bei aktiver Staffel die Gesamtzahl und ist (wie das Mindestalter) deaktiviert

= 2.9.1 =
* Staffel-Aufbewahrung: Der Hinweis „es bleibt jeweils die neueste Sicherung" steht jetzt einmal im Einleitungstext, die Zeilen der Auswahl sind kürzer

= 2.9.0 =
* Die Beschreibung der Staffel-Aufbewahrung zeigt die aktuelle Auswahl und passt sich beim Ändern der Zahlen sofort an

= 2.8.1 =
* Fix: Die Eingabefelder der Staffel-Aufbewahrung stehen jetzt übersichtlich untereinander

= 2.8.0 =
* Neu: Staffel-Aufbewahrung für reguläre Sicherungen – je Tag, Woche, Monat und Jahr bleibt die neueste Sicherung erhalten, die Anzahl je Stufe ist einstellbar (Standard: aus)
* Die Übersicht zeigt, aus welchem Grund eine Sicherung behalten wird (neueste des Tages, der Woche, des Monats oder des Jahres)

= 2.7.1 =
* Fix: Bei geöffneter Einstellungsseite wurde im Admin-Menü der falsche Punkt (UpdraftPlus) hervorgehoben – die Seiten-Adresse lautet jetzt options-general.php?page=udpc-cleaner, die alte Adresse leitet weiter

= 2.7.0 =
* Neu: Retention-Regel „Mindestalter" – ein Set wird nur gelöscht, wenn es nicht zu den neuesten N gehört und älter als X Tage ist (getrennt für Pre-Update- und reguläre Sicherungen, Standard 0 = aus)
* Die Übersicht zeigt, ob ein Set wegen der Anzahl oder wegen des Mindestalters behalten wird

= 2.6.1 =
* Umbenannt in „Cleaner for UpdraftPlus"; Hinweis, dass das Plugin unabhängig und nicht mit UpdraftPlus verbunden ist

= 2.6.0 =
* Neu: Automatische Updates über das GitHub-Repository
* Neu: Oberfläche vollständig übersetzbar, Übersetzungen für Englisch, Dänisch, Italienisch und Französisch
* Fix: Das Feld „Reguläre Sicherungen behalten" fehlte im Formular – der Wert wurde bei jedem Speichern auf 0 zurückgesetzt
* Fix: Zeitangaben werden in der Zeitzone der Website angezeigt
* Sicherheit: „Doppelte Cron-Einträge bereinigen" ist jetzt durch ein Nonce geschützt
* Beim Löschen des Plugins werden alle gespeicherten Daten entfernt

= 2.5.1 =
* Übersicht zeigt alle Sicherungen in einer Tabelle; für jeden Typ wird angezeigt, ob behalten oder gelöscht wird

= 2.5.0 =
* Reguläre Sicherungen können optional bereinigt werden (Standard: aus)

= 2.4.0 =
* Standardwert für Pre-Update-Sets auf 1 geändert; Weiterleitung nach der Aktivierung; die Bereinigung läuft erst nach dem ersten Speichern der Einstellungen

= 2.0.0 =
* Remote-Löschung über die UpdraftPlus-API; es werden nur Pre-Update-Sicherungen bereinigt; zahlreiche Korrekturen an Cron und Dateisuche (2.1–2.3)

= 1.0.0 =
* Erste Version: lokale Bereinigung, WP-Cron, Simulationsmodus, Log

Der ausführliche Verlauf früherer Versionen steht im Plugin-Code (Konstante UDPC_CHANGELOG) und im [GitHub-Commit-Verlauf](https://github.com/Michele64/updraftplus-cleaner/commits/main).

== Upgrade Notice ==

= 2.13.5 =
Lädt den Update-Checker nur noch im Backend, bei Cron und in WP-CLI; im Frontend weniger PHP-Dateien pro Aufruf.

= 2.13.4 =
Übersichtlicheres Layout der Einstellungsseite.

= 2.13.3 =
Auswahlfelder der Staffel zeigen „aus" statt „0".

= 2.13.2 =
Schmalere Auswahlfelder in der Staffel-Aufbewahrung.

= 2.13.1 =
Die Gesamtzahl der Staffel reagiert jetzt auch auf die Stundenstufe.

= 2.13.0 =
Gesperrte UpdraftPlus-Sicherungen werden jetzt zuverlässig nicht gelöscht.

= 2.12.1 =
Genauere Gesamtzahl bei der Stundenstufe der Staffel.

= 2.12.0 =
Neue Stufe „Stunden alle behalten" in der Staffel-Aufbewahrung (Standard: aus).

= 2.11.0 =
Neuer Warnhinweis, wenn die UpdraftPlus-Retention die Staffel-Aufbewahrung ausbremst.

= 2.10.0 =
Übersichtlichere Einstellung der Staffel-Aufbewahrung mit Auswahlfeldern.

= 2.9.1 =
Verständlichere Beschreibung der Staffel-Aufbewahrung.

= 2.9.0 =
Die Beschreibung der Staffel-Aufbewahrung passt sich sofort den eingestellten Zahlen an.

= 2.8.1 =
Übersichtlichere Eingabefelder bei der Staffel-Aufbewahrung.

= 2.8.0 =
Neue optionale Staffel-Aufbewahrung für reguläre Sicherungen. Standardmäßig ausgeschaltet – bestehende Einstellungen ändern sich nicht.

= 2.7.1 =
Behebt die falsche Menü-Hervorhebung. Die Adresse der Einstellungsseite hat sich geändert, die alte Adresse leitet weiter.

= 2.7.0 =
Neue optionale Retention-Regel „Mindestalter". Mit den Standardwerten (0) ändert sich nichts am bisherigen Verhalten.

= 2.6.1 =
Nur Namensänderung und Hinweis, keine Funktionsänderung.

= 2.6.0 =
Ab dieser Version kommen Updates automatisch über GitHub; Version 2.5.x muss einmal von Hand aktualisiert werden (ZIP hochladen). Behebt außerdem, dass „Reguläre Sicherungen behalten" bei jedem Speichern auf 0 zurückgesetzt wurde. Kein weiterer Handlungsbedarf.
