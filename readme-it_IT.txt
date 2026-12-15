=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, pulizia, manutenzione
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Elimina automaticamente i backup obsoleti di UpdraftPlus in locale E su archivi remoti (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus non elimina da solo i propri backup intermedi automatici ("Backup automatico prima dell'aggiornamento"). Con il tempo occupano gli slot di retention ed escludono i backup regolari. Cleaner for UpdraftPlus pulisce:

* **Backup pre-aggiornamento** – tutti tranne i più recenti N
* **Backup regolari** – facoltativo, tutti tranne i più recenti N
* **Età minima** – facoltativo: i set vengono eliminati solo se sono anche più vecchi di X giorni
* **Conservazione a livelli** – opzionale per i backup regolari: viene mantenuto il più recente di ogni giorno, settimana, mese e anno; numero per livello regolabile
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

= 2.13.7 =
* Aggiunte traduzioni: spagnolo, portoghese (Brasile), olandese, polacco, giapponese e cinese (semplificato).

= 2.13.6 =
* L'inglese è ora la lingua di origine (tedesco, danese, italiano e francese come traduzioni); l'update checker è passato alla 6.x e il popup «Visualizza dettagli» ora ripiega anche sulla stessa lingua (ad es. de_AT mostra il testo tedesco).

= 2.13.5 =
* Il controllo degli aggiornamenti viene ora caricato solo nel backend, nel cron e in WP-CLI; nel frontend risparmia circa 20 file PHP per richiesta

= 2.13.4 =
* Pagina delle impostazioni: il modulo ha ora più spazio, le righe della conservazione a livelli non vanno più a capo; sugli schermi stretti modulo e panoramica sono impilati

= 2.13.3 =
* Conservazione a livelli: i campi di selezione mostrano ora "spento" invece di "0"

= 2.13.2 =
* Conservazione a livelli: i campi di selezione sono più stretti e mostrano solo "0" per zero

= 2.13.1 =
* Correzione: con il livello delle ore della conservazione a livelli il testo mostra ora il totale e si aggiorna quando si modificano le ore

= 2.13.0 =
* Correzione: i backup bloccati in UpdraftPlus ("elimina solo manualmente") non vengono mai eliminati e non contano nelle regole di conservazione

= 2.12.1 =
* Conservazione a livelli: il totale tiene conto dell'intervallo di backup impostato in UpdraftPlus (ad es. ogni 4 ore) invece di presumere backup orari

= 2.12.0 =
* Novità: livello «Entro N ore mantieni tutti» nella conservazione a livelli – ad es. con backup orari si mantengono tutti quelli delle ultime 24 ore e poi il più recente di ogni giorno

= 2.11.0 =
* Novità: avviso nella conservazione a livelli quando UpdraftPlus stesso mantiene meno backup di quelli richiesti dai livelli

= 2.10.0 =
* Conservazione a livelli più chiara: righe come "Per 7 giorni: uno al giorno" con campi di selezione; quando la conservazione a livelli è attiva, "Mantieni backup regolari" mostra il numero totale ed è disattivato (come l'età minima)

= 2.9.1 =
* Conservazione a livelli: la nota "viene sempre mantenuto il backup più recente" compare ora una sola volta nel testo introduttivo e le righe della selezione sono più brevi

= 2.9.0 =
* La descrizione della conservazione a livelli mostra la selezione attuale e si aggiorna subito quando si modificano i numeri

= 2.8.1 =
* Correzione: i campi della conservazione a livelli sono ora disposti in modo ordinato uno sotto l'altro

= 2.8.0 =
* Novità: conservazione a livelli per i backup regolari – viene mantenuto il backup più recente di ogni giorno, settimana, mese e anno; il numero per livello è regolabile (predefinito: disattivata)
* La panoramica mostra perché un backup viene mantenuto (il più recente del giorno, della settimana, del mese o dell'anno)

= 2.7.1 =
* Correzione: con la pagina delle impostazioni aperta veniva evidenziata la voce di menu sbagliata (UpdraftPlus) – l'indirizzo della pagina ora è options-general.php?page=udpc-cleaner, il vecchio indirizzo viene reindirizzato

= 2.7.0 =
* Novità: regola di retention "Età minima" – un set viene eliminato solo se non è tra i più recenti N ed è più vecchio di X giorni (separata per backup pre-aggiornamento e regolari, predefinito 0 = disattivata)
* La panoramica mostra se un set viene mantenuto per il numero o per l'età minima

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

= 2.13.5 =
Carica il controllo degli aggiornamenti solo nel backend, nel cron e in WP-CLI; meno file PHP per richiesta frontend.

= 2.13.4 =
Layout della pagina delle impostazioni più chiaro.

= 2.13.3 =
I campi della conservazione a livelli mostrano "spento" invece di "0".

= 2.13.2 =
Campi di selezione più stretti nella conservazione a livelli.

= 2.13.1 =
Il totale della conservazione a livelli reagisce ora anche al livello delle ore.

= 2.13.0 =
I backup bloccati di UpdraftPlus sono ora protetti in modo affidabile dall'eliminazione.

= 2.12.1 =
Totale più preciso per il livello delle ore.

= 2.12.0 =
Nuovo livello «mantieni tutti entro N ore» nella conservazione a livelli (predefinito: disattivato).

= 2.11.0 =
Nuovo avviso quando l'impostazione di conservazione di UpdraftPlus ostacola la conservazione a livelli.

= 2.10.0 =
Impostazioni della conservazione a livelli più chiare, con campi di selezione.

= 2.9.1 =
Descrizione più chiara della conservazione a livelli.

= 2.9.0 =
La descrizione della conservazione a livelli si aggiorna ora subito in base ai numeri impostati.

= 2.8.1 =
Disposizione più chiara dei campi della conservazione a livelli.

= 2.8.0 =
Nuova conservazione a livelli opzionale per i backup regolari. Disattivata per impostazione predefinita: le impostazioni esistenti non cambiano.

= 2.7.1 =
Corregge l'evidenziazione errata del menu. L'indirizzo della pagina delle impostazioni è cambiato; il vecchio indirizzo viene reindirizzato.

= 2.7.0 =
Nuova regola di retention facoltativa "Età minima". Con i valori predefiniti (0) il comportamento esistente non cambia.

= 2.6.1 =
Solo cambio di nome e avviso, nessuna modifica funzionale.

= 2.6.0 =
Da questa versione gli aggiornamenti arrivano automaticamente tramite GitHub; la versione 2.5.x va aggiornata una volta a mano (caricando lo ZIP). Corregge inoltre il fatto che "Mantieni i backup regolari" veniva azzerato a ogni salvataggio. Nessuna ulteriore azione necessaria.
