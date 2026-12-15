=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Verwijdert verouderde UpdraftPlus-back-ups automatisch lokaal EN op externe opslag (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus verwijdert zijn automatische tussentijdse back-ups (“Automatische back-up vóór update”) niet zelf. Na verloop van tijd gebruiken ze de bewaarplekken op en verdringen ze reguliere back-ups. Cleaner for UpdraftPlus ruimt op:

* **Back-ups van vóór updates** – alle behalve de nieuwste N
* **Reguliere back-ups** – optioneel, alle behalve de nieuwste N
* **Minimumleeftijd** – optioneel: sets worden alleen verwijderd als ze ook ouder zijn dan X dagen
* **Gelaagde bewaring** – optioneel voor reguliere back-ups: de nieuwste back-up van elke dag, week, maand en jaar blijft behouden, aantal per niveau instelbaar
* **Lokaal en op afstand** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Bevat een simulatiemodus om veilig te testen. Voor de veiligheid doet de plugin niets totdat de instellingen één keer zijn opgeslagen. De instellingen vind je onder **Instellingen → Cleaner for UpdraftPlus**.

Onafhankelijke plugin – niet gelieerd aan of goedgekeurd door UpdraftPlus of Team Updraft. “UpdraftPlus” is een handelsmerk van de respectieve eigenaren.

== Installation ==

1. Download de actuele ZIP uit de [GitHub-repository](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Upload hem via **Plugins → Nieuwe plugin → Plugin uploaden** of pak hem uit in `wp-content/plugins/`
3. Activeer de plugin – je wordt doorgestuurd naar de instellingenpagina
4. Controleer de instellingen en klik één keer op **Opslaan**; pas dan is automatisch opschonen actief

Updates worden automatisch uit de GitHub-repository opgehaald – een aparte updateserver is niet nodig.

== Changelog ==

= 2.13.7 =
* Vertalingen toegevoegd voor Spaans, Portugees (Brazilië), Nederlands, Pools, Japans en Chinees (vereenvoudigd).

= 2.13.6 =
* Engels is nu de brontaal (Duits, Deens, Italiaans en Frans als vertalingen); de update-checker is geüpgraded naar 6.x en de popup “Details bekijken” valt nu ook terug op dezelfde taal (bijv. de_AT toont de Duitse tekst).

= 2.13.5 =
* De update-checker wordt nu alleen nog geladen in de backend, bij cron en in WP-CLI; in de frontend scheelt dit ongeveer 20 PHP-bestanden per verzoek.

= 2.13.4 =
* Instellingenpagina: het formulier heeft nu meer ruimte, de rijen van de gelaagde bewaring breken niet meer af; op smalle schermen staan het formulier en het overzicht onder elkaar.

= 2.13.3 =
* Gelaagde bewaring: de selectievelden tonen nu “uit” in plaats van “0”.

De gedetailleerde geschiedenis van eerdere versies staat in de plugincode (constante UDPC_CHANGELOG) en in de [commitgeschiedenis op GitHub](https://github.com/Michele64/updraftplus-cleaner/commits/main).
