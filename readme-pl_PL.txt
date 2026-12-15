=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, backup, cleanup, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatycznie usuwa nieaktualne kopie zapasowe UpdraftPlus lokalnie ORAZ w zdalnym magazynie (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus sam nie usuwa swoich automatycznych kopii pośrednich („Automatyczna kopia przed aktualizacją”). Z czasem zajmują one miejsca retencji i wypychają regularne kopie. Cleaner for UpdraftPlus czyści:

* **Kopie sprzed aktualizacji** – wszystkie poza N najnowszymi
* **Regularne kopie** – opcjonalnie, wszystkie poza N najnowszymi
* **Minimalny wiek** – opcjonalnie: zestawy są usuwane tylko wtedy, gdy są też starsze niż X dni
* **Retencja warstwowa** – opcjonalnie dla regularnych kopii: zachowywana jest najnowsza kopia z każdego dnia, tygodnia, miesiąca i roku, liczba na poziom jest regulowana
* **Lokalnie i zdalnie** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Zawiera tryb symulacji do bezpiecznego testowania. Ze względów bezpieczeństwa wtyczka nic nie robi, dopóki ustawienia nie zostaną raz zapisane. Ustawienia znajdziesz w **Ustawienia → Cleaner for UpdraftPlus**.

Niezależna wtyczka – niepowiązana z UpdraftPlus ani Team Updraft i przez nich niepolecana. „UpdraftPlus” jest znakiem towarowym odpowiednich właścicieli.

== Installation ==

1. Pobierz aktualny plik ZIP z [repozytorium GitHub](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Prześlij go w **Wtyczki → Dodaj nową → Wyślij wtyczkę na serwer** lub rozpakuj do `wp-content/plugins/`
3. Aktywuj wtyczkę – nastąpi przekierowanie na stronę ustawień
4. Sprawdź ustawienia i kliknij raz **Zapisz**; dopiero wtedy automatyczne czyszczenie jest aktywne

Aktualizacje są pobierane automatycznie z repozytorium GitHub – osobny serwer aktualizacji nie jest potrzebny.

== Changelog ==

= 2.13.7 =
* Dodano tłumaczenia: hiszpański, portugalski (Brazylia), niderlandzki, polski, japoński i chiński (uproszczony).

= 2.13.6 =
* Angielski jest teraz językiem źródłowym (niemiecki, duński, włoski i francuski jako tłumaczenia); moduł sprawdzania aktualizacji zaktualizowano do wersji 6.x, a okno „Szczegóły” korzysta teraz także z tego samego języka (np. de_AT pokazuje tekst niemiecki).

= 2.13.5 =
* Moduł sprawdzania aktualizacji jest teraz ładowany tylko w panelu, przy cronie i w WP-CLI; w frontendzie oszczędza to około 20 plików PHP na żądanie.

= 2.13.4 =
* Strona ustawień: formularz ma teraz więcej miejsca, wiersze retencji warstwowej już się nie łamią; na wąskich ekranach formularz i przegląd są ułożone jeden pod drugim.

= 2.13.3 =
* Retencja warstwowa: pola wyboru pokazują teraz „wył.” zamiast „0”.

Szczegółowa historia wcześniejszych wersji znajduje się w kodzie wtyczki (stała UDPC_CHANGELOG) oraz w [historii commitów na GitHubie](https://github.com/Michele64/updraftplus-cleaner/commits/main).
