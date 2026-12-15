=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, sikkerhedskopi, oprydning, vedligeholdelse
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Sletter automatisk forældede UpdraftPlus-sikkerhedskopier lokalt OG på eksterne lagre (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus sletter ikke selv sine automatiske mellemliggende sikkerhedskopier ("Automatisk sikkerhedskopi før opdatering"). Med tiden optager de opbevaringspladserne og fortrænger almindelige sikkerhedskopier. Cleaner for UpdraftPlus rydder op i:

* **Sikkerhedskopier før opdatering** – alle undtagen de nyeste N
* **Almindelige sikkerhedskopier** – valgfrit, alle undtagen de nyeste N
* **Mindstealder** – valgfrit: sæt slettes kun, hvis de desuden er ældre end X dage
* **Trinvis opbevaring** – valgfrit for almindelige sikkerhedskopier: den nyeste pr. dag, uge, måned og år beholdes, antal pr. trin kan indstilles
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

= 2.13.7 =
* Tilføjet oversættelser: spansk, portugisisk (Brasilien), hollandsk, polsk, japansk og kinesisk (forenklet).

= 2.13.6 =
* Engelsk er nu kildesproget (tysk, dansk, italiensk og fransk som oversættelser); opdateringskontrollen er opgraderet til 6.x, og „Se detaljer“-popup'en falder nu også tilbage til samme sprog (fx viser de_AT den tyske tekst).

= 2.13.5 =
* Opdateringskontrollen indlæses nu kun i backend, ved cron og i WP-CLI; i frontend sparer det omkring 20 PHP-filer pr. forespørgsel

= 2.13.4 =
* Indstillingssiden: Formularen har nu mere plads, linjerne i den trinvise opbevaring brydes ikke længere; på smalle skærme står formular og oversigt under hinanden

= 2.13.3 =
* Trinvis opbevaring: Valgfelterne viser nu "fra" i stedet for "0"

= 2.13.2 =
* Trinvis opbevaring: Valgfelterne er smallere og viser kun "0" ved nul

= 2.13.1 =
* Fix: Ved timetrinnet i den trinvise opbevaring viser teksten nu det samlede antal og opdateres, når timerne ændres

= 2.13.0 =
* Fix: Sikkerhedskopier, der er låst i UpdraftPlus ("slet kun manuelt"), slettes aldrig og tæller ikke med i opbevaringsreglerne

= 2.12.1 =
* Trinvis opbevaring: Det samlede antal tager højde for det indstillede UpdraftPlus-sikkerhedskopiinterval (f.eks. hver 4. time) i stedet for at forudsætte timevise sikkerhedskopier

= 2.12.0 =
* Nyt: trinvis opbevaring med trinnet "Inden for N timer beholdes alle" – f.eks. ved timevise sikkerhedskopier beholdes alle fra de seneste 24 timer og derefter den nyeste pr. dag

= 2.11.0 =
* Nyt: advarsel ved trinvis opbevaring, når UpdraftPlus selv beholder færre sikkerhedskopier, end trinene kræver

= 2.10.0 =
* Mere overskuelig trinvis opbevaring: linjer som "I 7 dage: én pr. dag" med valgfelter; når den trinvise opbevaring er aktiv, viser "Behold almindelige sikkerhedskopier" det samlede antal og er deaktiveret (ligesom mindstealderen)

= 2.9.1 =
* Trinvis opbevaring: Oplysningen "den nyeste sikkerhedskopi beholdes hver gang" står nu én gang i indledningsteksten, og linjerne i valget er kortere

= 2.9.0 =
* Beskrivelsen af den trinvise opbevaring viser det aktuelle valg og opdateres straks, når tallene ændres

= 2.8.1 =
* Fix: Indtastningsfelterne til trinvis opbevaring står nu overskueligt under hinanden

= 2.8.0 =
* Nyt: trinvis opbevaring af almindelige sikkerhedskopier – den nyeste sikkerhedskopi pr. dag, uge, måned og år beholdes, antallet pr. trin kan indstilles (standard: fra)
* Oversigten viser, hvorfor en sikkerhedskopi beholdes (nyeste i dagen, ugen, måneden eller året)

= 2.7.1 =
* Fix: Når indstillingssiden var åben, blev det forkerte menupunkt (UpdraftPlus) fremhævet i admin-menuen – sidens adresse er nu options-general.php?page=udpc-cleaner, den gamle adresse omdirigerer

= 2.7.0 =
* Nyt: opbevaringsreglen "Mindstealder" – et sæt slettes kun, hvis det ikke er blandt de nyeste N og er ældre end X dage (adskilt for sikkerhedskopier fra før opdatering og almindelige, standard 0 = fra)
* Oversigten viser, om et sæt beholdes på grund af antallet eller på grund af mindstealderen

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

= 2.13.5 =
Indlæser opdateringskontrollen kun i backend, ved cron og i WP-CLI; færre PHP-filer pr. frontend-forespørgsel.

= 2.13.4 =
Mere overskueligt layout på indstillingssiden.

= 2.13.3 =
Valgfelterne i den trinvise opbevaring viser "fra" i stedet for "0".

= 2.13.2 =
Smallere valgfelter i den trinvise opbevaring.

= 2.13.1 =
Det samlede antal i den trinvise opbevaring reagerer nu også på timetrinnet.

= 2.13.0 =
Låste UpdraftPlus-sikkerhedskopier er nu pålideligt beskyttet mod sletning.

= 2.12.1 =
Mere præcist samlet antal ved timetrinnet.

= 2.12.0 =
Nyt trin "behold alle inden for N timer" i den trinvise opbevaring (standard: fra).

= 2.11.0 =
Ny advarsel, når UpdraftPlus' opbevaringsindstilling forhindrer den trinvise opbevaring.

= 2.10.0 =
Mere overskuelige indstillinger til trinvis opbevaring med valgfelter.

= 2.9.1 =
Mere forståelig beskrivelse af den trinvise opbevaring.

= 2.9.0 =
Beskrivelsen af den trinvise opbevaring opdateres nu straks efter de indstillede tal.

= 2.8.1 =
Mere overskuelig opsætning af felterne til trinvis opbevaring.

= 2.8.0 =
Ny valgfri trinvis opbevaring af almindelige sikkerhedskopier. Som standard slået fra – eksisterende indstillinger ændres ikke.

= 2.7.1 =
Rettet forkert menufremhævning. Indstillingssidens adresse er ændret; den gamle adresse omdirigerer.

= 2.7.0 =
Ny valgfri opbevaringsregel "Mindstealder". Med standardværdierne (0) ændres den hidtidige adfærd ikke.

= 2.6.1 =
Kun navneændring og note, ingen funktionsændring.

= 2.6.0 =
Fra denne version kommer opdateringer automatisk via GitHub; version 2.5.x skal opdateres manuelt én gang (upload ZIP). Retter også, at "Behold almindelige sikkerhedskopier" blev nulstillet til 0 ved hver lagring. Ingen yderligere handling nødvendig.
