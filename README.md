# L'Alcove Hôtel Restaurant — site WordPress

Site vitrine de **L'Alcove**, hôtel (7 chambres), restaurant et guinguette tapas à Villemur-sur-Tarn (31), au nord de Toulouse.

| | |
|---|---|
| Production | https://www.restaurant-alcove.fr (hébergement Infomaniak, MariaDB 10.11, PHP 8.4) |
| Local | http://localhost/alcove (XAMPP : `C:\xampp8`, PHP 8.3, base `alcove`, utilisateur `root` sans mot de passe) |
| CMS | WordPress 7.1.5 en local (7.1.4 en production), langue fr_FR, préfixe de tables `wp_` |
| Thème | Accelerate 1.5.4 (ThemeGrill), **sans thème enfant** : personnalisations dans l'outil de personnalisation et le CSS additionnel |
| Comptes admin | `Alcove2020` (exploitant), `yann` (prestataire) |

> Ce document est mis à jour à chaque intervention. Voir le [journal des interventions](#journal-des-interventions) en bas de page.

---

## 1. Fonctionnel : ce que fait le site

| Page | URL | Rôle |
|---|---|---|
| Accueil | `/` | Présentation générale, terrasse, liens vers les offres |
| Hôtel | `/hotel/` | Les 7 chambres, bouton de réservation **Reservit** (moteur externe) |
| Carte | `/restaurant/` | Carte du soir et du week-end (tableaux **TablePress**) |
| Menus | `/menu/` | Formules du midi et menus |
| Guinguette / Tapas | `/tapas/` | Saison d'été, horaires, carte tapas |
| Groupes & séminaire | `/groupes-seminaire/` | Réceptions, séminaires, espaces |
| Galerie | `/galerie/` | Photos (**NextGEN Gallery** + galeries natives) |
| Nous situer / contact | `/nous-situer-nous-contacter/` | Adresse, horaires, carte (**WP Google Maps**), formulaire (**Contact Form 7**) |
| Menu de Noël 2026 | `/menu-de-noel-2026/` | Page saisonnière |
| Recrutement | `/recrutement/` | Offres d'emploi saisonnières |
| Agenda / Événements | `/category/agenda/` | Articles concerts et soirées |

**Réservations** : chambres via Reservit (widget « Réservez votre chambre »), tables via **Dish** (widget « Réservez une table », script `reservation.dish.co`). Ces deux services sont externes au site.

**Coordonnées affichées** : 290 chemin des Placettes, 31340 Villemur-sur-Tarn, 05 61 09 84 80, contact@restaurant-alcove.fr.

---

## 2. Technique

### 2.1 Plugins actifs (18)

| Plugin | Rôle | Remarque |
|---|---|---|
| wordpress-seo (Yoast) | SEO : titres, descriptions, sitemap, schema.org | Voir §4 |
| litespeed-cache | Cache et minification CSS/JS | Cache de pages actif seulement sur un serveur LiteSpeed (production). En local, seuls les CSS/JS optimisés sont servis |
| contact-form-7 | Formulaire de contact | |
| easy-wp-smtp | Envoi des e-mails par SMTP | Identifiants SMTP en base : les e-mails ne partent pas en local |
| akismet | Anti-spam des commentaires | |
| tablepress | Tableaux (carte, menus) | |
| nextgen-gallery | Galeries photo | Images dans `wp-content/gallery/` |
| wp-google-maps | Carte d'accès | |
| burst-statistics | Statistiques de visite (sans cookie) | Installe le mu-plugin `burst_rest_api_optimizer.php` |
| google-site-kit | Liaison Search Console / Analytics | Compte Google : restalc2021stats@gmail.com. GA4 `G-ZZBBFCJ0D8` (compte 213334158, propriété 294142668). Après une migration d'URL, corriger `googlesitekit_connected_proxy_url` (adresse encodée en base64, non traitée par le remplacement d'URL) ou reconnecter |
| updraftplus | Sauvegardes | Archives dans `wp-content/updraft/` (accès web bloqué) |
| internal-links | Maillage interne automatique | |
| post-expirator | Dépublication programmée | |
| post-order-by-category, post-tags-and-categories-for-pages | Tri des articles, catégories sur les pages | |
| add-to-any | Boutons de partage | |
| tw-recent-posts-widget | Widget « derniers articles » | |

### 2.2 Code propre au projet

| Fichier | Rôle |
|---|---|
| `wp-content/mu-plugins/alcove-seo-local.php` | Ajoute au schema Yoast les types **Restaurant + Hôtel** : adresse, téléphone, horaires, nombre de chambres, réseaux sociaux. **À mettre à jour si les horaires ou les coordonnées changent.** |
| `wp-content/mu-plugins/alcove-extra-gtags.php` | Ajoute des identifiants Google supplémentaires (GA4 `G-…`, Ads `AW-…`) au tag inséré par Site Kit, via son hook officiel `googlesitekit_setup_gtag` : un seul `gtag.js`, mêmes règles (pas de suivi des admins connectés). Mettre les identifiants dans `ALCOVE_EXTRA_GTAG_IDS`. Vide par défaut, donc sans effet |
| `tools/seo-setup.php` | Script SEO rejouable : nom du site, réglages Yoast, titres et descriptions des pages, textes alternatifs des images |
| `tools/verify-plugins.php` | Contrôle d'intégrité : compare chaque plugin aux sommes officielles de wordpress.org (lecture seule) |
| `tools/.htaccess` | Interdit l'accès web au dossier `tools/` |
| `.htaccess` (racine) | Blocs « Sécurité Alcove » et « Redirections SEO » ajoutés à la main, au-dessus du bloc WordPress |
| `wp-content/uploads/.htaccess` | Interdit l'exécution de scripts dans les médias |
| `wp-content/updraft/.htaccess` | Interdit l'accès web aux sauvegardes |

### 2.3 Réglages ajoutés à `wp-config.php`

```php
define( 'WP_ENVIRONMENT_TYPE', 'local' );   // mettre 'production' sur le serveur
define( 'DISALLOW_FILE_EDIT', true );       // pas d'éditeur de code dans l'admin
define( 'WP_DEBUG_LOG', true );             // log dans wp-content/debug.log si WP_DEBUG = true
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_POST_REVISIONS', 10 );
define( 'EMPTY_TRASH_DAYS', 15 );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );   // correctifs de sécurité du cœur automatiques
```

### 2.4 Outils en ligne de commande

- PHP : `C:\xampp8\php\php.exe` ; MySQL : `C:\xampp8\mysql\bin\mysql.exe -uroot alcove`
- WP-CLI : `C:\xampp8\tools\wp-cli.phar`, empreinte SHA-512 vérifiée.
  Usage : `php C:\xampp8\tools\wp-cli.phar <commande>` depuis la racine du site.

---

## 3. Sécurité

### 3.1 Incident : piratage de la production (vers le 22/07/2026)

La sauvegarde Updraft du 07/12/2026 contenait des traces d'une compromission :

| Trace | Détail | Traitement |
|---|---|---|
| Faux plugins | `WordPressCore`, `cach`, `core-fork`, `fix`, `hellos`, `aioseoextensions`, `wp-task-scheduler` (copie d'Akismet renommée), `wp-thermal-cybernetwork`, `wp-programme-structure`, `wp_pushup`, `task-controller`, `wp-coaching-adhocracy`, `wp-cybersystem-philosophy`, `plugins/wp_resta.php` | Non restaurés en local |
| Spam SEO | Page casino `uploads/3cb3399013f2160b0347155d5445bf8c.` ; 14 liens cachés (`height:10px; overflow:hidden`) vers des boutiques italiennes dans la page Recrutement ; 24 696 fausses pages produits indexées par Yoast | Supprimés |
| Configuration du malware | Options `primary_domain` = `v1.wp-0.cn`, `backup_domain` = `v1.2024a.ru` (serveurs de contrôle), `secret_key` | Supprimées |
| Emplacements de portes dérobées | `uploads/2020/09/themes/index.php`, `uploads/2020/11/images/index.php`, `uploads/js/` (vides) | En quarantaine |
| Verrouillage | `wp-content/.htaccess` qui bloquait tout PHP dans `wp-content` | Retiré |

**Vérifications passées (le 08/12/2026)** :
- Cœur WordPress : 3 872 fichiers conformes aux sommes officielles, aucun fichier en trop.
- Plugins : tous conformes à wordpress.org. Seul écart, `internal-links` embarque une version plus récente (2.1) d'une bibliothèque Team Updraft : légitime.
- Thème Accelerate : identique à l'archive officielle.
- Base de données : seulement 2 administrateurs, tâches planifiées (cron) saines, widgets légitimes (Dish, TripAdvisor, Reservit).

> ⚠️ **La production n'a pas été nettoyée** : ces fichiers y sont probablement toujours, et ils sont aussi dans les sauvegardes Updraft. Voir le §6.

### 3.2 Durcissement en place

- PHP interdit dans `uploads/`, sauvegardes inaccessibles depuis le web.
- `.htaccess` racine : pas de listage des dossiers ; `wp-config.php`, `readme.html`, ce `README.md`, `license.txt` et fichiers cachés bloqués ; `xmlrpc.php` bloqué ; énumération des comptes (`?author=N`) bloquée ; en-têtes `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- Éditeur de fichiers de l'admin désactivé, version de WordPress masquée (Yoast).
- Plugins inactifs retirés : `wordfence`, `wp-file-manager` (historique de failles critiques), `wp-optimize`, `vipers-video-quicktags-migrator`.

---

## 4. SEO

### 4.1 Constat avant intervention

- **Nom du site vide** : tous les titres s'affichaient « Accueil - », « Hôtel - »… et le H1 de l'accueil était vide.
- Aucune meta description, aucune expression clé.
- 205 images sur 210 sans texte alternatif.
- Schema.org limité à une « Organisation » sans adresse ni horaires.
- 210 pages « pièce jointe » indexables (contenu pauvre).
- Page Recrutement à l'URL `/menu-fetes-des-mamans-dimanche-29-05-2022/` et polluée de liens spam.
- Fautes dans les titres (« MENU DE NÖEL », « ÊVENEMENTS »).

### 4.2 Mis en place

| Action | Détail |
|---|---|
| Identité | Nom « L'Alcove Hôtel Restaurant », slogan « Hôtel, restaurant et guinguette à Villemur-sur-Tarn, près de Toulouse » |
| Titres et descriptions | Rédigés pour les 11 contenus publiés (titres ≤ 61 caractères, descriptions ≤ 156), avec une expression clé locale par page |
| Schema.org | Restaurant + Hôtel : adresse, téléphone, horaires, 7 chambres, cuisine, gamme de prix, Facebook, Instagram (mu-plugin) |
| Indexation | Pages pièce jointe redirigées vers le fichier ; archives date et auteur désactivées ; étiquettes en noindex |
| Fil d'Ariane | Activé dans Yoast (à afficher dans le thème si souhaité) |
| Images | 85 textes alternatifs tirés du nom de fichier, 120 génériques selon la page d'origine ; 63 balises `<img>` complétées dans les contenus |
| URL | `/recrutement/`, avec redirection 301 depuis l'ancienne adresse |
| `<head>` allégé | Shortlinks, RSD/WLW, générateur, emojis, flux de commentaires/auteurs/Atom supprimés |

### 4.3 À faire par l'exploitant

1. **Valider les horaires** du schema (`alcove-seo-local.php`). Ils viennent de la page contact (lun.–ven. 7h30–21h30, sam. 8h30–22h, dim. 8h30–17h), mais le widget du pied de page dit « fermé le dimanche soir » et la guinguette a ses propres horaires. Il faut une seule version, cohérente avec la fiche Google Business Profile.
2. **Remplacer les 120 textes alternatifs génériques** (« Photo de L'Alcove… ») par une vraie description : Médias → image → Texte alternatif. Renommer les photos avant envoi (`terrasse-guinguette-ete.jpg` plutôt que `549178866_…_n.jpg`).
3. **Enrichir les pages pauvres en texte** : Galerie et Menu de Noël n'ont aucun texte, Carte n'a qu'une phrase. Les menus en image ne sont pas lus par Google : préférer TablePress ou du texte.
4. **Google Business Profile** : vérifier que nom, adresse, téléphone et horaires sont identiques au site.
5. Après mise en production : soumettre `https://www.restaurant-alcove.fr/sitemap_index.xml` dans la Search Console et reconnecter Site Kit.

---

## 5. Procédures

### Sauvegarder (local)
```bash
mysqldump -uroot alcove | gzip > C:/xampp8/backups/alcove-AAAA-MM-JJ/alcove.sql.gz
tar -czf C:/xampp8/backups/alcove-AAAA-MM-JJ/wp-files.tgz --exclude=./wp-content/updraft .
```
Les médias (`wp-content/uploads`, `wp-content/gallery`) ne sont pas versionnés dans git : il faut les sauvegarder à part.

### Restaurer une sauvegarde Updraft en local (si l'assistant Updraft échoue)
L'assistant Updraft échouait en local par **dépassement du temps d'exécution PHP (300 s)** sur l'archive des médias (370 Mo). Procédure manuelle :
1. Dézipper `*-plugins.zip`, `*-themes.zip`, `*-uploads.zip`, `*-mu-plugins.zip` et `*-others.zip` dans `wp-content/`, **en excluant les faux plugins listés au §3.1**.
2. Supprimer `wp-content/.htaccess`, `object-cache.php` et `maintenance.php` (spécifiques au serveur).
3. Importer `*-db.gz` dans la base, puis remplacer `https://www.restaurant-alcove.fr` par `http://localhost/alcove` avec un outil qui respecte les données sérialisées (`wp search-replace`).
4. Relancer `php tools/seo-setup.php` si la base vient d'une sauvegarde antérieure au 08/12/2026.

### Mettre à jour (local)
1. Sauvegarder (voir plus haut).
2. Depuis la racine, plugin par plugin, en vérifiant les pages entre chaque :
   `php C:\xampp8\tools\wp-cli.phar plugin update <slug> --include-vcs`
   puis `theme update --all --include-vcs`, `core update --include-vcs`, `core update-db`, `language core update`, `language plugin update --all`, `language theme update --all`.
   > `--include-vcs` est obligatoire : sans lui, WordPress voit le dépôt git à la racine et **refuse toute mise à jour** (message « VCS checkout was detected »).
3. Contrôler : `php tools/verify-plugins.php` et parcourir toutes les pages du §1.
4. Note : lors de sa mise à jour, LiteSpeed Cache réécrit ses blocs du `.htaccess` et réinstalle `wp-content/object-cache.php` et `define('WP_CACHE', true)` dans `wp-config.php`. C'est normal ; les blocs manuels « Sécurité Alcove » et « Redirections SEO » sont conservés.

### Mettre en production (manuel, pas de CI/CD)
Faire dans l'ordre, après la sauvegarde complète de la production (Updraft + export de la base depuis l'hébergeur).

**a. Nettoyer la production d'abord** : sinon les portes dérobées restent en place.
1. Supprimer sur le serveur les faux plugins et fichiers du §3.1, ainsi que `wp-content/.htaccess` (blocage PHP posé par l'attaquant).
2. Remplacer **en totalité** (supprimer puis envoyer, ne pas fusionner) : `wp-admin/`, `wp-includes/`, les fichiers PHP de la racine, `wp-content/plugins/`, `wp-content/themes/`, `wp-content/mu-plugins/`, `wp-content/languages/`.
3. Supprimer les plugins retirés en local : `wordfence`, `wp-file-manager`, `wp-optimize`, `vipers-video-quicktags-migrator`.
4. Chercher du PHP dans les médias : `find wp-content/uploads -name "*.php"`. Seuls des `index.php` **vides** ou contenant « Silence is golden » sont acceptables.

**b. Envoyer les fichiers modifiés en local**

| Fichier / dossier | Action |
|---|---|
| `wp-admin/`, `wp-includes/`, fichiers `wp-*.php` et `index.php` de la racine | Remplacer (WordPress 7.1.5) |
| `wp-content/plugins/`, `wp-content/themes/`, `wp-content/mu-plugins/`, `wp-content/languages/` | Remplacer |
| `.htaccess` racine | Envoyer **`deploy/production.htaccess`** renommé en `.htaccess`. **Ne jamais envoyer le `.htaccess` local**, qui contient `/alcove/` |
| `wp-content/uploads/.htaccess` | Envoyer **`deploy/production-uploads.htaccess`** renommé en `.htaccess` |
| `wp-content/updraft/.htaccess` | Envoyer tel quel |
| `wp-config.php` | **Ne pas écraser.** Ajouter seulement le bloc « Environnement & durcissement » (§2.3) avec `WP_ENVIRONMENT_TYPE` = `production`, et régénérer les clés (https://api.wordpress.org/secret-key/1.1/salt/) |
| `tools/`, `README.md` | Facultatif (accès web bloqué par `.htaccess`) |
| `wp-content/uploads/`, `wp-content/gallery/` | Ne pas envoyer : rien n'a changé en local, sauf la suppression des fichiers de spam (étape a) |

**c. Base de données** : deux options.
- **Option 1, recommandée si le contenu n'a pas bougé en production depuis le 07/12/2026** : exporter la base locale, remplacer les URL (`wp search-replace 'http://localhost/alcove' 'https://www.restaurant-alcove.fr' --all-tables`, ou en SQL avec un outil qui respecte les données sérialisées), puis importer en production.
  Puis corriger l'adresse que Site Kit stocke en base64 : `UPDATE wp_options SET option_value = TO_BASE64('https://www.restaurant-alcove.fr/') WHERE option_name = 'googlesitekit_connected_proxy_url';`
- **Option 2, si du contenu a été modifié en production entre-temps** : garder la base de production et y rejouer le nettoyage :
  1. supprimer les options `primary_domain`, `backup_domain`, `secret_key` et `seraph_accel_*` ;
  2. supprimer les commentaires `spam` ;
  3. retirer le bloc `<div style="height: 10px; overflow: hidden;">…</div>` de la page Recrutement ;
  4. lancer `php tools/seo-setup.php` (ce script lit les accès dans `wp-config.php`).

**d. Après mise en ligne**
1. Ouvrir `/wp-admin` pour déclencher les migrations des plugins.
2. Vider le cache LiteSpeed (barre d'admin → LiteSpeed → Tout purger).
3. Yoast → Outils → « Optimisation des données SEO ».
4. Changer tous les mots de passe (§6).
5. Search Console : soumettre `sitemap_index.xml` et demander l'indexation de l'accueil. Reconnecter Site Kit si nécessaire.
6. Contrôler : toutes les pages du §1, formulaire de contact (envoi SMTP réel), widgets Dish et Reservit, et https://search.google.com/test/rich-results sur l'accueil.

---

## 6. Reste à faire

| Priorité | Tâche | État |
|---|---|---|
| 🔴 | **Nettoyer la production** : supprimer les faux plugins et fichiers du §3.1, réinstaller le cœur, les plugins et le thème depuis les sources officielles, supprimer les options `primary_domain`, `backup_domain` et `secret_key` | Non fait |
| 🔴 | **Changer tous les mots de passe** : 2 comptes admin, FTP/SSH, base de données, SMTP. Régénérer les clés de `wp-config.php` | Non fait |
| 🔴 | **Pousser en production** les mises à jour et corrections locales (§5, « Mettre en production ») | En attente des accès serveur du client |
| 🟠 | Purger les anciennes sauvegardes Updraft infectées, sur le serveur et dans le stockage distant | Non fait |
| 🟠 | Installer un plugin de sécurité à jour en production (Wordfence 9.x fraîchement installé, par exemple) | Non fait |
| 🟢 | Actions SEO de l'exploitant (§4.3) | Non fait |

Versions en local au 08/12/2026, toutes à jour. La production est encore sur les versions « avant ».

| Composant | Avant | En local |
|---|---|---|
| WordPress | 7.1.4 (prod) | 7.1.5 |
| accelerate (thème) | 1.5.4 | 1.6.0 |
| akismet | 5.7 | 5.7.2 |
| burst-statistics | 3.6.1 | 3.7.6 |
| contact-form-7 | 6.1.6 | 6.2.6 |
| easy-wp-smtp | 2.15.0 | 2.15.1 |
| google-site-kit | 1.183.0 | 1.193.0 |
| internal-links | 2.26.0 | 2.26.1 |
| litespeed-cache | 7.8.1 | 7.9.4 |
| nextgen-gallery | 4.2.3 | 4.6.2 |
| post-expirator | 4.10.3 | 4.12.0 |
| tablepress | 3.3.3 | 3.5.1 |
| updraftplus | 1.26.5 | 1.26.16 |
| wordpress-seo | 28.0 | 29.0 |
| wp-google-maps | 10.1.04 | 10.2.07 |
| add-to-any 1.8.18, post-order-by-category 1.05, post-tags-and-categories-for-pages 1.4.3, tw-recent-posts-widget 1.0.5 | — | déjà à jour |

---

## Journal des interventions

### 14/12/2026 — Tags Google
- Compte Google de Site Kit et du GA4 `G-ZZBBFCJ0D8` identifié : restalc2021stats@gmail.com (§2.1).
- Ajout du mu-plugin `alcove-extra-gtags.php` pour brancher d'autres tags Google sur le `gtag.js` de Site Kit (§2.2).
- Point RGPD : le site n'a pas de bandeau de consentement. GA4 et Google Ads déposent des cookies, ce qui exige un consentement préalable (CNIL). Prévoir un outil de gestion du consentement compatible Consent Mode v2 (par exemple Complianz ou CookieYes, ou le module de consentement de Site Kit avec un plugin de bannière).

### 09/12/2026 — Erreur 500 à la première mise en production
- Symptôme : erreur HTTP 500 **sans aucun message**, alors que `WP_DEBUG` et `display_errors` sont activés. PHP n'est donc pas exécuté : la requête est rejetée par Apache, ce qui pointe vers le `.htaccess`.
- Causes probables : la directive `Options` (souvent interdite en mutualisé) dans le `.htaccess` racine et dans `uploads/.htaccess` ; ou le `.htaccess` local envoyé avec `RewriteBase /alcove/`.
- Ajout de `deploy/production.htaccess` et `deploy/production-uploads.htaccess` : `Options` commenté, réécritures en `/` ; `deploy/` est inaccessible depuis le web.
- Test 1 : les deux `.htaccess` renommés, **toujours 500** → le `.htaccess` est écarté. Pas de `debug.log`, aucun journal serveur récent : le plantage survient avant que `wp-config.php` ne soit lu.
- Nouvelle piste : le pare-feu Wordfence (un `.user.ini` avec `auto_prepend_file` pointe vers `wordfence-waf.php`, qui charge `wp-content/plugins/wordfence/…`, supprimé). Autres pistes : un `auto_prepend_file` posé par l'attaquant, la version de PHP, les permissions.
- Outil ajouté : `deploy/diag-500.php`, à envoyer à la racine, ouvrir, puis **supprimer** ; il affiche l'erreur réelle.
- Résolution : _à compléter_.
- ⚠️ Après résolution, remettre `WP_DEBUG` à `false` et supprimer `display_errors` en production : sinon les chemins du serveur s'affichent publiquement en cas d'erreur.

### 08/12/2026 — Mises à jour (local)
- Sauvegarde préalable : `C:\xampp8\backups\alcove-2026-12-08-pre-updates\` (base + plugins, thèmes, traductions, mu-plugins).
- 13 plugins mis à jour un par un, chaque fois suivi d'un contrôle des pages (accueil, hôtel, menus, carte, tapas, galerie, contact, connexion) : aucune régression. Versions au §6.
- Thème Accelerate 1.5.4 → 1.6.0 ; 13 traductions mises à jour ; base déjà au bon schéma (61833).
- Contrôles après mise à jour : aucune erreur PHP, titres, descriptions et schema Restaurant + Hôtel toujours servis, règles de sécurité actives, redirection 301 Recrutement active.
- Point technique : `--include-vcs` est nécessaire à cause du dépôt git (§5).
- **Production non modifiée** : la mise en ligne se fera à la main, en attendant les accès serveur du client (procédure au §5).

### 08/12/2026 — Nettoyage, sécurité, SEO
- **Sauvegarde préalable** : `C:\xampp8\backups\alcove-2026-12-08-pre-maintenance\` (base `alcove.sql.gz`, fichiers `wp-files-sans-uploads.tgz`, `root.htaccess.bak`, dossier `quarantaine/` avec tout ce qui a été retiré).
- Contrôle d'intégrité du cœur, des plugins et du thème : sains (§3.1).
- Base : 11 commentaires spam, 24 696 entrées Yoast orphelines (spam), 24 723 lignes de hiérarchie et 92 liens orphelins, 10 transients expirés, 10 options d'un plugin désinstallé (`seraph_accel`), 3 options du malware supprimées ; liens spam cachés retirés de la page Recrutement. `wp_yoast_indexable` est passée de 24,6 Mo à 0,2 Mo.
- Fichiers : 4 plugins inactifs et les restes du piratage mis en quarantaine.
- Durcissement : `wp-config.php`, `.htaccess` racine, `uploads/.htaccess`, `updraft/.htaccess` (§3.2).
- SEO : voir §4.2.
- `.gitignore` complété (médias, sauvegardes, caches).
- Mises à jour reportées à l'intervention suivante (exécution de WP-CLI pas encore autorisée à ce moment-là).

### 08/12/2026 — Restauration locale
- Restauration manuelle de la sauvegarde Updraft du 07/12/2026 (l'assistant Updraft échouait par dépassement du temps d'exécution PHP), migration des URL vers `http://localhost/alcove`, faux plugins écartés.
