=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, sauvegarde, nettoyage, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.6.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Supprime automatiquement les sauvegardes UpdraftPlus obsolètes en local ET sur les stockages distants (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus ne supprime pas lui-même ses sauvegardes intermédiaires automatiques (« Sauvegarde automatique avant mise à jour »). Avec le temps, elles occupent les emplacements de rétention et évincent les sauvegardes régulières. Cleaner for UpdraftPlus nettoie :

* **Sauvegardes avant mise à jour** – toutes sauf les N plus récentes
* **Sauvegardes régulières** – facultatif, toutes sauf les N plus récentes
* **En local et à distance** (Google Drive, Dropbox, S3, FTP, OneDrive, …)

Avec un mode simulation pour tester sans risque. Par sécurité, l'extension ne fait rien tant que les réglages n'ont pas été enregistrés une fois. Les réglages se trouvent sous **Réglages → Cleaner for UpdraftPlus**.

Extension indépendante – non affiliée à UpdraftPlus ou Team Updraft, ni approuvée par eux. « UpdraftPlus » est une marque de ses propriétaires respectifs.

== Installation ==

1. Télécharger le fichier ZIP actuel depuis le [dépôt GitHub](https://github.com/Michele64/updraftplus-cleaner/releases)
2. Le charger via **Extensions → Ajouter → Téléverser une extension**, ou le décompresser dans `wp-content/plugins/`
3. Activer l'extension – elle redirige vers la page des réglages
4. Vérifier les réglages et cliquer une fois sur **Enregistrer** ; ce n'est qu'alors que le nettoyage automatique est actif

Les mises à jour sont récupérées automatiquement depuis le dépôt GitHub — aucun serveur de mise à jour séparé n'est nécessaire.

== Changelog ==

= 2.6.1 =
* Renommé en « Cleaner for UpdraftPlus » ; ajout d'une mention indiquant que l'extension est indépendante et non affiliée à UpdraftPlus

= 2.6.0 =
* Nouveau : mises à jour automatiques via le dépôt GitHub
* Nouveau : interface entièrement traduisible, avec traductions en anglais, danois, italien et français
* Correction : le champ « Conserver les sauvegardes régulières » manquait dans le formulaire – la valeur était remise à 0 à chaque enregistrement
* Correction : les heures s'affichent désormais dans le fuseau horaire du site
* Sécurité : « Nettoyer les entrées cron en double » est désormais protégé par un nonce
* Toutes les données enregistrées sont supprimées lors de la suppression de l'extension

= 2.5.1 =
* L'aperçu affiche toutes les sauvegardes dans un seul tableau ; pour chaque type, il indique si elle est conservée ou supprimée

= 2.5.0 =
* Les sauvegardes régulières peuvent être nettoyées en option (par défaut : désactivé)

= 2.4.0 =
* Valeur par défaut des jeux avant mise à jour ramenée à 1 ; redirection après l'activation ; le nettoyage ne démarre qu'après le premier enregistrement des réglages

= 2.0.0 =
* Suppression distante via l'API d'UpdraftPlus ; seules les sauvegardes avant mise à jour sont nettoyées ; nombreuses corrections du cron et de la recherche de fichiers (2.1–2.3)

= 1.0.0 =
* Première version : nettoyage local, WP-Cron, mode simulation, journal

L'historique détaillé des versions antérieures se trouve dans le code de l'extension (constante UDPC_CHANGELOG) et dans l'[historique des commits GitHub](https://github.com/Michele64/updraftplus-cleaner/commits/main).

== Upgrade Notice ==

= 2.6.1 =
Changement de nom et mention uniquement, aucune modification fonctionnelle.

= 2.6.0 =
À partir de cette version, les mises à jour arrivent automatiquement via GitHub ; la version 2.5.x doit être mise à jour une fois à la main (téléverser le ZIP). Corrige aussi le fait que « Conserver les sauvegardes régulières » était remis à 0 à chaque enregistrement. Aucune autre action nécessaire.
