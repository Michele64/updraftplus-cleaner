=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, pulizia, manutenzione
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Elimina automaticamente i backup obsoleti di UpdraftPlus in locale E su archivi remoti (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus non elimina da solo i propri backup intermedi automatici ("Backup automatico prima dell'aggiornamento"). Con il tempo occupano gli slot di retention ed escludono i backup regolari. Cleaner for UpdraftPlus pulisce:

* **Backup pre-aggiornamento** – tutti tranne i più recenti N
* **Backup regolari** – facoltativo, tutti tranne i più recenti N
* **In locale e in remoto** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Con modalità simulazione per provare senza rischi. Per sicurezza il plugin non fa nulla finché le impostazioni non sono state salvate almeno una volta. Le impostazioni si trovano in **Impostazioni → Cleaner for UpdraftPlus**.

Plugin indipendente – non affiliato né approvato da UpdraftPlus o Team Updraft. "UpdraftPlus" è un marchio dei rispettivi proprietari.

== Installation ==

1. Scaricare il file ZIP attuale dal [repository GitHub](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Caricarlo in **Plugin → Aggiungi nuovo → Carica plugin**, oppure estrarlo in `wp-content/plugins/`
3. Attivare il plugin – reindirizza alla pagina delle impostazioni
4. Controllare le impostazioni e fare clic una volta su **Salva**; solo allora la pulizia automatica è attiva

Gli aggiornamenti vengono recuperati automaticamente dal repository GitHub, non serve alcun server di aggiornamento separato.

== Changelog ==

= 2.6.1 =
* Rinominato in "Cleaner for UpdraftPlus"; aggiunta una nota che il plugin è indipendente e non affiliato a UpdraftPlus

= 2.6.0 =
* Novità: aggiornamenti automatici tramite il repository GitHub
* Novità: interfaccia completamente traducibile, con traduzioni in inglese, danese, italiano e francese
* Correzione: nel modulo mancava il campo "Mantieni i backup regolari" – il valore veniva azzerato a ogni salvataggio
* Correzione: gli orari vengono ora mostrati nel fuso orario del sito
* Sicurezza: "Pulisci le voci cron duplicate" è ora protetto da un nonce
* Alla cancellazione del plugin vengono rimossi tutti i dati salvati

= 2.5.1 =
* La panoramica mostra tutti i backup in un'unica tabella; per ogni tipo indica se viene mantenuto o eliminato

= 2.5.0 =
* I backup regolari possono essere puliti facoltativamente (predefinito: disattivato)

= 2.4.0 =
* Valore predefinito dei set pre-aggiornamento portato a 1; reindirizzamento dopo l'attivazione; la pulizia parte solo dopo il primo salvataggio delle impostazioni

= 2.0.0 =
* Eliminazione remota tramite l'API di UpdraftPlus; vengono puliti solo i backup pre-aggiornamento; numerose correzioni a cron e ricerca dei file (2.1–2.3)

= 1.0.0 =
* Prima versione: pulizia locale, WP-Cron, modalità simulazione, log

La cronologia dettagliata delle versioni precedenti è nel codice del plugin (costante UDPC_CHANGELOG) e nella [cronologia dei commit su GitHub](https://github.com/Michele64/updraftplus-cleaner/commits/main).

== Upgrade Notice ==

= 2.6.1 =
Solo cambio di nome e avviso, nessuna modifica funzionale.

= 2.6.0 =
Da questa versione gli aggiornamenti arrivano automaticamente tramite GitHub; la versione 2.5.x va aggiornata una volta a mano (caricando lo ZIP). Corregge inoltre il fatto che "Mantieni i backup regolari" veniva azzerato a ogni salvataggio. Nessuna ulteriore azione necessaria.
