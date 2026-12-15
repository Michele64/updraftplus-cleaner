=== Cleaner for UpdraftPlus ===
Contributors: michelechesi
Tags: updraftplus, sauvegarde, nettoyage, maintenance
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 2.13.7
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Supprime automatiquement les sauvegardes UpdraftPlus obsolètes en local ET sur les stockages distants (Google Drive, S3, Dropbox, …).

== Description ==

UpdraftPlus ne supprime pas lui-même ses sauvegardes intermédiaires automatiques (« Sauvegarde automatique avant mise à jour »). Avec le temps, elles occupent les emplacements de rétention et évincent les sauvegardes régulières. Cleaner for UpdraftPlus nettoie :

* **Sauvegardes avant mise à jour** – toutes sauf les N plus récentes
* **Sauvegardes régulières** – facultatif, toutes sauf les N plus récentes
* **Âge minimum** – facultatif : les jeux ne sont supprimés que s'ils ont aussi plus de X jours
* **Conservation par paliers** – facultatif pour les sauvegardes régulières : la plus récente de chaque jour, semaine, mois et année est conservée, nombre par palier réglable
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

= 2.13.7 =
* Ajout de traductions : espagnol, portugais (Brésil), néerlandais, polonais, japonais et chinois (simplifié).

= 2.13.6 =
* L'anglais est désormais la langue source (allemand, danois, italien et français en traductions) ; le vérificateur de mises à jour passe en 6.x et la fenêtre « Voir les détails » se replie désormais aussi sur la même langue (p. ex. de_AT affiche le texte allemand).

= 2.13.5 =
* Le vérificateur de mises à jour n'est plus chargé que dans le backend, via cron et dans WP-CLI ; dans le frontend, cela économise environ 20 fichiers PHP par requête

= 2.13.4 =
* Page des réglages : le formulaire dispose de plus de place, les lignes de la conservation par paliers ne passent plus à la ligne ; sur les écrans étroits, le formulaire et l'aperçu sont superposés

= 2.13.3 =
* Conservation par paliers : les champs de sélection affichent désormais « arrêt » au lieu de « 0 »

= 2.13.2 =
* Conservation par paliers : les champs de sélection sont plus étroits et n'affichent que « 0 » pour zéro

= 2.13.1 =
* Correction : avec le palier des heures de la conservation par paliers, le texte affiche désormais le total et se met à jour lorsque les heures sont modifiées

= 2.13.0 =
* Correction : les sauvegardes verrouillées dans UpdraftPlus (« supprimer uniquement manuellement ») ne sont jamais supprimées et ne comptent pas dans les règles de conservation

= 2.12.1 =
* Conservation par paliers : le total tient compte de l'intervalle de sauvegarde réglé dans UpdraftPlus (p. ex. toutes les 4 heures) au lieu de supposer des sauvegardes horaires

= 2.12.0 =
* Nouveau : palier « Dans les N heures, tout conserver » dans la conservation par paliers – p. ex. avec des sauvegardes horaires, toutes celles des dernières 24 heures, puis la plus récente de chaque jour

= 2.11.0 =
* Nouveau : avertissement dans la conservation par paliers lorsque UpdraftPlus conserve lui-même moins de sauvegardes que les paliers n'en nécessitent

= 2.10.0 =
* Conservation par paliers plus claire : lignes du type « Pendant 7 jours : une par jour » avec des champs de sélection ; lorsque la conservation par paliers est active, « Conserver les sauvegardes régulières » affiche le nombre total et est désactivé (comme l'âge minimum)

= 2.9.1 =
* Conservation par paliers : la remarque « la sauvegarde la plus récente est chaque fois conservée » figure désormais une seule fois dans le texte d'introduction et les lignes de la sélection sont plus courtes

= 2.9.0 =
* La description de la conservation par paliers affiche la sélection actuelle et se met à jour immédiatement lorsque les nombres sont modifiés

= 2.8.1 =
* Correction : les champs de la conservation par paliers sont désormais disposés clairement les uns sous les autres

= 2.8.0 =
* Nouveau : conservation par paliers des sauvegardes régulières – la sauvegarde la plus récente de chaque jour, semaine, mois et année est conservée, le nombre par palier est réglable (par défaut : désactivée)
* L'aperçu indique pourquoi une sauvegarde est conservée (la plus récente du jour, de la semaine, du mois ou de l'année)

= 2.7.1 =
* Correction : lorsque la page de réglages était ouverte, le mauvais élément du menu d'administration (UpdraftPlus) était mis en surbrillance – l'adresse de la page est désormais options-general.php?page=udpc-cleaner, l'ancienne adresse redirige

= 2.7.0 =
* Nouveau : règle de rétention « Âge minimum » – un jeu n'est supprimé que s'il ne fait pas partie des N plus récents et a plus de X jours (séparée pour les sauvegardes avant mise à jour et régulières, par défaut 0 = désactivée)
* L'aperçu indique si un jeu est conservé en raison du nombre ou de l'âge minimum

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

= 2.13.5 =
Ne charge le vérificateur de mises à jour que dans le backend, via cron et dans WP-CLI ; moins de fichiers PHP par requête frontend.

= 2.13.4 =
Mise en page de la page des réglages plus claire.

= 2.13.3 =
Les champs de la conservation par paliers affichent « arrêt » au lieu de « 0 ».

= 2.13.2 =
Champs de sélection plus étroits dans la conservation par paliers.

= 2.13.1 =
Le total de la conservation par paliers réagit désormais aussi au palier des heures.

= 2.13.0 =
Les sauvegardes verrouillées d'UpdraftPlus sont désormais protégées de façon fiable contre la suppression.

= 2.12.1 =
Total plus précis pour le palier des heures.

= 2.12.0 =
Nouveau palier « tout conserver dans les N heures » dans la conservation par paliers (par défaut : désactivé).

= 2.11.0 =
Nouvel avertissement lorsque le réglage de rétention d'UpdraftPlus empêche la conservation par paliers.

= 2.10.0 =
Réglages de la conservation par paliers plus clairs, avec des champs de sélection.

= 2.9.1 =
Description plus claire de la conservation par paliers.

= 2.9.0 =
La description de la conservation par paliers se met désormais à jour immédiatement selon les nombres réglés.

= 2.8.1 =
Disposition plus claire des champs de la conservation par paliers.

= 2.8.0 =
Nouvelle conservation par paliers facultative pour les sauvegardes régulières. Désactivée par défaut – les réglages existants ne changent pas.

= 2.7.1 =
Corrige la mise en surbrillance erronée du menu. L'adresse de la page de réglages a changé ; l'ancienne adresse redirige.

= 2.7.0 =
Nouvelle règle de rétention facultative « Âge minimum ». Avec les valeurs par défaut (0), le comportement existant ne change pas.

= 2.6.1 =
Changement de nom et mention uniquement, aucune modification fonctionnelle.

= 2.6.0 =
À partir de cette version, les mises à jour arrivent automatiquement via GitHub ; la version 2.5.x doit être mise à jour une fois à la main (téléverser le ZIP). Corrige aussi le fait que « Conserver les sauvegardes régulières » était remis à 0 à chaque enregistrement. Aucune autre action nécessaire.
