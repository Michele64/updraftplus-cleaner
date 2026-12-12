=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, sikkerhedskopi, oprydning, vedligeholdelse
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sletter automatisk forældede UpdraftPlus-sikkerhedskopier lokalt OG på eksterne lagre (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus sletter ikke selv sine automatiske mellemliggende sikkerhedskopier ("Automatisk sikkerhedskopi før opdatering"). Med tiden optager de opbevaringspladserne og fortrænger almindelige sikkerhedskopier. Cleaner for UpdraftPlus rydder op i:

* **Sikkerhedskopier før opdatering** – alle undtagen de nyeste N
* **Almindelige sikkerhedskopier** – valgfrit, alle undtagen de nyeste N
* **Lokalt og eksternt** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Med simuleringstilstand til sikker afprøvning. Af sikkerhedshensyn gør pluginet først noget, når indstillingerne er gemt én gang. Indstillingerne findes under **Indstillinger → Cleaner for UpdraftPlus**.

Uafhængigt plugin – ikke tilknyttet eller godkendt af UpdraftPlus eller Team Updraft. "UpdraftPlus" er et varemærke tilhørende de respektive ejere.

== Installation ==

1. Download den aktuelle ZIP-fil fra [GitHub-repositoriet](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Upload den under **Plugins → Tilføj nyt → Upload plugin**, eller udpak den i `wp-content/plugins/`
3. Aktivér pluginet – det omdirigerer til indstillingssiden
4. Gennemgå indstillingerne, og klik én gang på **Gem**; først da er den automatiske oprydning aktiv

Opdateringer hentes automatisk fra GitHub-repositoriet, ingen separat opdateringsserver er nødvendig.

== Changelog ==

= 2.6.1 =
* Omdøbt til "Cleaner for UpdraftPlus"; tilføjet en note om, at pluginet er uafhængigt og ikke tilknyttet UpdraftPlus

= 2.6.0 =
* Nyt: automatiske opdateringer via GitHub-repositoriet
* Nyt: fuldt oversætteligt interface med oversættelser til engelsk, dansk, italiensk og fransk
* Fix: feltet "Behold almindelige sikkerhedskopier" manglede i formularen – værdien blev nulstillet til 0 ved hver lagring
* Fix: tidspunkter vises nu i webstedets tidszone
* Sikkerhed: "Ryd op i dobbelte cron-poster" er nu beskyttet af en nonce
* Alle gemte data fjernes, når pluginet slettes

= 2.5.1 =
* Oversigten viser alle sikkerhedskopier i én tabel; for hver type vises det, om den beholdes eller slettes

= 2.5.0 =
* Almindelige sikkerhedskopier kan valgfrit ryddes op (standard: fra)

= 2.4.0 =
* Standard for sæt fra før opdatering ændret til 1; omdirigering efter aktivering; oprydning kører først, når indstillingerne er gemt én gang

= 2.0.0 =
* Fjernsletning via UpdraftPlus-API'et; kun sikkerhedskopier før opdatering ryddes op; talrige rettelser af cron og filsøgning (2.1–2.3)

= 1.0.0 =
* Første version: lokal oprydning, WP-Cron, simuleringstilstand, log

Den detaljerede historik for tidligere versioner findes i plugin-koden (konstanten UDPC_CHANGELOG) og i [GitHub-commit-historikken](https://github.com/Michele64/updraftplus-cleaner/commits/main).

== Upgrade Notice ==

= 2.6.1 =
Kun navneændring og note, ingen funktionsændring.

= 2.6.0 =
Fra denne version kommer opdateringer automatisk via GitHub; version 2.5.x skal opdateres manuelt én gang (upload ZIP). Retter også, at "Behold almindelige sikkerhedskopier" blev nulstillet til 0 ved hver lagring. Ingen yderligere handling nødvendig.
