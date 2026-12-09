<?php
/**
 * Optimisation SEO de L'Alcove — script idempotent (peut être relancé sans risque).
 *
 * Usage (depuis la racine du site) :  php tools/seo-setup.php
 * Utilise les accès BDD de wp-config.php et ne charge PAS WordPress.
 * Après exécution : vider le cache LiteSpeed et lancer « Optimisation des données SEO » dans Yoast.
 *
 * Voir README.md, section « SEO ».
 */

// --- Connexion via wp-config.php (sans charger WordPress) -------------------
$cfg = file_get_contents(__DIR__ . '/../wp-config.php');
$get = fn($k) => preg_match("/define\(\s*'$k',\s*'([^']*)'/", $cfg, $m) ? $m[1] : '';
preg_match('/\$table_prefix\s*=\s*\'([^\']+)\'/', $cfg, $m);
$P = $m[1] ?? 'wp_';
$db = new mysqli($get('DB_HOST'), $get('DB_USER'), $get('DB_PASSWORD'), $get('DB_NAME'));
$db->set_charset('utf8mb4');

function q($sql, ...$args) {
    global $db;
    $st = $db->prepare($sql);
    if ($args) $st->bind_param(str_repeat('s', count($args)), ...$args);
    $st->execute();
    return $st;
}
function get_opt($name) {
    global $P;
    $r = q("SELECT option_value FROM {$P}options WHERE option_name=?", $name)->get_result()->fetch_row();
    return $r ? $r[0] : null;
}
function set_opt($name, $value) {
    global $P;
    if (get_opt($name) === null) q("INSERT INTO {$P}options (option_name, option_value, autoload) VALUES (?,?, 'yes')", $name, $value);
    else q("UPDATE {$P}options SET option_value=? WHERE option_name=?", $value, $name);
}
function set_meta($post_id, $key, $value) {
    global $P;
    $id = (string) $post_id;
    $r = q("SELECT meta_id FROM {$P}postmeta WHERE post_id=? AND meta_key=?", $id, $key)->get_result()->fetch_row();
    if ($r) q("UPDATE {$P}postmeta SET meta_value=? WHERE meta_id=?", $value, (string) $r[0]);
    else q("INSERT INTO {$P}postmeta (post_id, meta_key, meta_value) VALUES (?,?,?)", $id, $key, $value);
}
function upd_serialized($name, array $changes) {
    $v = unserialize(get_opt($name) ?? 'a:0:{}');
    foreach ($changes as $k => $x) $v[$k] = $x;
    set_opt($name, serialize($v));
}

// --- 1. Identité du site ----------------------------------------------------
const BRAND = "L'Alcove Hôtel Restaurant";
set_opt('blogname', BRAND);
set_opt('blogdescription', 'Hôtel, restaurant et guinguette à Villemur-sur-Tarn, près de Toulouse');
echo "✓ Nom et slogan du site\n";

// --- 2. Réglages Yoast ------------------------------------------------------
upd_serialized('wpseo_titles', [
    'website_name'            => BRAND,
    'alternate_website_name'  => "L'Alcôve",
    'company_name'            => BRAND,
    'company_or_person'       => 'company',
    'separator'               => 'sc-dash',
    'title-home-wpseo'        => '%%sitename%% %%sep%% %%sitedesc%%',
    'metadesc-home-wpseo'     => "Hôtel, restaurant et guinguette dans une ancienne ferme à Villemur-sur-Tarn, au nord de Toulouse. Cuisine de saison, grande terrasse, 7 chambres.",
    'disable-attachment'      => true,   // pages « pièce jointe » → redirection vers le fichier (210 pages pauvres en moins)
    'disable-date'            => true,   // archives par date : contenu dupliqué
    'disable-author'          => true,   // archive auteur inutile + évite l'énumération des comptes
    'noindex-tax-post_tag'    => true,   // 3 étiquettes quasi vides
    'noindex-tax-ngg_tag'     => true,   // étiquettes NextGEN
    'noindex-tax-post_format' => true,
    'breadcrumbs-enable'      => true,
]);
upd_serialized('wpseo', [
    // Ménage du <head> : moins de bruit pour les robots, rien d'utile perdu
    'remove_shortlinks'           => true,
    'remove_rsd_wlw_links'        => true,
    'remove_generator'            => true,   // masque la version de WordPress
    'remove_emoji_scripts'        => true,
    'remove_powered_by_header'    => true,
    'remove_pingback_header'      => true,
    'remove_feed_global_comments' => true,
    'remove_feed_post_comments'   => true,
    'remove_feed_authors'         => true,
    'remove_atom_rdf_feeds'       => true,
    'remove_oembed_links'         => false,
]);
set_opt('wp_attachment_pages_enabled', '0');
upd_serialized('wpseo_social', [
    'facebook_site' => 'https://www.facebook.com/lalcovehoterestaurant',
    'other_social_urls' => ['https://www.instagram.com/lalcovehotelrestaurant/'],
]);
echo "✓ Réglages Yoast (titres, indexation, réseaux sociaux, nettoyage du <head>)\n";

// --- 3. Titres, descriptions et mots-clés par page --------------------------
// [slug => [titre SEO, meta description, expression clé]]
$pages = [
    'accueil' => ["L'Alcove - Hôtel Restaurant à Villemur-sur-Tarn (31)",
        "Hôtel, restaurant et guinguette dans une ancienne ferme à Villemur-sur-Tarn, au nord de Toulouse. Cuisine de saison, grande terrasse et 7 chambres au calme.",
        'hôtel restaurant Villemur-sur-Tarn'],
    'hotel' => ["Hôtel à Villemur-sur-Tarn : 7 chambres au calme - L'Alcove",
        "Séjournez dans une ancienne ferme de caractère aux portes de Villemur-sur-Tarn, au nord de Toulouse : 7 chambres confortables, bar, terrasse et restaurant.",
        'hôtel Villemur-sur-Tarn'],
    'restaurant' => ["Carte du restaurant, cuisine de saison - L'Alcove",
        "La carte du restaurant L'Alcove à Villemur-sur-Tarn : cuisine généreuse et produits de saison, le soir et le week-end, en salle ou en terrasse.",
        'restaurant Villemur-sur-Tarn'],
    'menu' => ["Menus et formules du midi dès 16,50 € - L'Alcove",
        "Formules rapides du lundi au vendredi midi dès 16,50 €, menus le soir et le week-end. Restaurant L'Alcove à Villemur-sur-Tarn, près de Toulouse.",
        'menu restaurant Villemur-sur-Tarn'],
    'groupes-seminaire' => ["Groupes, séminaires et réceptions près de Toulouse - L'Alcove",
        "Séminaires, repas de groupe et réceptions dans notre ancienne ferme traditionnelle à Villemur-sur-Tarn, au nord de Toulouse. Plusieurs espaces disponibles.",
        'séminaire près de Toulouse'],
    'tapas' => ["Guinguette et tapas à Villemur-sur-Tarn - L'Alcove",
        "La guinguette de L'Alcove : tapas, soirées et concerts l'été, du mercredi au samedi soir, à Villemur-sur-Tarn. Réservez votre table en ligne.",
        'guinguette Villemur-sur-Tarn'],
    'nous-situer-nous-contacter' => ["Contact et accès - L'Alcove, Villemur-sur-Tarn",
        "L'Alcove, 290 chemin des Placettes, 31340 Villemur-sur-Tarn. Tél. 05 61 09 84 80. Horaires d'ouverture, itinéraire et coordonnées.",
        'contact L\'Alcove Villemur-sur-Tarn'],
    'galerie' => ["Galerie photos de l'hôtel restaurant - L'Alcove",
        "Photos de L'Alcove : l'ancienne ferme, les chambres, la salle, la terrasse, la guinguette et nos plats à Villemur-sur-Tarn.",
        'photos L\'Alcove'],
    'menu-de-noel-2026' => ["Menu de Noël 2026 - Restaurant L'Alcove",
        "Le menu de Noël 2026 du restaurant L'Alcove à Villemur-sur-Tarn, près de Toulouse. Réservation conseillée au 05 61 09 84 80.",
        'menu de Noël Villemur-sur-Tarn'],
    'recrutement' => ["Recrutement : L'Alcove recrute à Villemur-sur-Tarn",
        "L'Alcove Hôtel Restaurant recrute pour la saison ou à l'année à Villemur-sur-Tarn (31). Contactez-nous au 05 61 09 84 80.",
        'recrutement restaurant Villemur-sur-Tarn'],
    'concerts-de-l-ete-restaurant-hotel-tapas-piscine' => ["Événements et concerts de l'été - L'Alcove",
        "Concerts et soirées de l'été à L'Alcove : restaurant, guinguette tapas et piscine à Villemur-sur-Tarn. Découvrez la programmation.",
        'concerts Villemur-sur-Tarn'],
];

// Corrections de contenu : slug « Recrutement » hérité d'un ancien menu, fautes dans les titres
q("UPDATE {$P}posts SET post_name='recrutement' WHERE post_name='menu-fetes-des-mamans-dimanche-29-05-2022' AND post_type='page'");
q("UPDATE {$P}posts SET post_title='Menu de Noël 2026' WHERE post_name='menu-de-noel-2026' AND post_type='page'");
q("UPDATE {$P}posts SET post_title='Événements / Concerts' WHERE post_name='concerts-de-l-ete-restaurant-hotel-tapas-piscine' AND post_type='post'");

foreach ($pages as $slug => [$title, $desc, $kw]) {
    $r = q("SELECT ID FROM {$P}posts WHERE post_name=? AND post_status='publish' AND post_type IN ('page','post')", $slug)->get_result()->fetch_row();
    if (!$r) { echo "  ! page introuvable : $slug\n"; continue; }
    set_meta($r[0], '_yoast_wpseo_title', $title);
    set_meta($r[0], '_yoast_wpseo_metadesc', $desc);
    set_meta($r[0], '_yoast_wpseo_focuskw', $kw);
    printf("✓ %-50s titre %2d car. / desc %3d car.\n", $slug, mb_strlen($title), mb_strlen($desc));
}

// --- 4. Textes alternatifs des images ---------------------------------------
/** Transforme un titre de fichier en texte alternatif lisible, ou null s'il n'a pas de sens. */
function clean_alt(string $title): ?string {
    $t = preg_replace('/\.(jpe?g|png|webp|gif)$/i', '', trim($title, " ."));
    $t = preg_replace('/[-_]+/', ' ', $t);
    $t = preg_replace('/\b(scaled|cropped|copie|copy|\d+x\d+)\b/i', '', $t);              // suffixes WordPress / tailles
    $t = preg_replace('/\b(?=[0-9a-f]*[a-f])(?=[0-9a-f]*\d)[0-9a-f]{4,}\b/i', '', $t);    // morceaux d'empreinte hexadécimale
    $t = trim(preg_replace('/\s+/', ' ', $t));
    // Exploitable = au moins 2 mots de 3+ lettres, pas un nom généré (appareil photo, Facebook, Messenger…)
    if (preg_match_all('/\p{L}{3,}/u', $t) < 2 || preg_match('/^(img|dsc|image|annotation|screenshot|capture|photo|messenger)\b/i', $t)) return null;
    $t = mb_strtoupper(mb_substr($t, 0, 1)) . mb_strtolower(mb_substr($t, 1));
    return str_ireplace(
        [' l alcove', 'alcove', 'villemur sur tarn', 'rerstaurant', 'erstaurant', 'touloue', 'noel', 'fevrier', '20262'],
        [" L'Alcove", 'Alcove', 'Villemur-sur-Tarn', 'restaurant', 'restaurant', 'Toulouse', 'Noël', 'février', '2026'],
        $t
    );
}

$fallback = [ // contexte selon la page parente
    'galerie' => "Photo de L'Alcove, hôtel restaurant à Villemur-sur-Tarn",
    'tapas'   => "Guinguette tapas de L'Alcove à Villemur-sur-Tarn",
    'hotel'   => "Chambre de l'hôtel L'Alcove à Villemur-sur-Tarn",
    'menu'    => "Menu du restaurant L'Alcove",
    'restaurant' => "Carte du restaurant L'Alcove",
    'recrutement' => "L'Alcove recrute",
];
$imgs = $db->query("SELECT a.ID, a.post_title, p.post_name parent
    FROM {$P}posts a LEFT JOIN {$P}posts p ON p.ID=a.post_parent
    LEFT JOIN {$P}postmeta m ON m.post_id=a.ID AND m.meta_key='_wp_attachment_image_alt'
    WHERE a.post_type='attachment' AND a.post_mime_type LIKE 'image%' AND (m.meta_value IS NULL OR m.meta_value='')");
$altById = []; $n = $nf = 0;
while ($i = $imgs->fetch_assoc()) {
    $alt = clean_alt($i['post_title']);
    if ($alt !== null) {
        $n++;
    } else {
        $alt = $fallback[$i['parent'] ?? ''] ?? "L'Alcove, hôtel restaurant à Villemur-sur-Tarn";
        $nf++;
    }
    set_meta($i['ID'], '_wp_attachment_image_alt', $alt);
    $altById[$i['ID']] = $alt;
}
echo "✓ Textes alternatifs : $n tirés du titre de l'image, $nf génériques (à affiner, voir README)\n";

// Reporter les alt dans le HTML des contenus (les blocs Image figent alt="" au moment de l'insertion)
$all = [];
$r = $db->query("SELECT post_id, meta_value FROM {$P}postmeta WHERE meta_key='_wp_attachment_image_alt' AND meta_value<>''");
while ($x = $r->fetch_row()) $all[(int) $x[0]] = $x[1];
$posts = $db->query("SELECT ID, post_content FROM {$P}posts WHERE post_status='publish' AND post_type IN ('page','post') AND post_content LIKE '%alt=\"\"%'");
$fixed = 0;
while ($p = $posts->fetch_assoc()) {
    $c = preg_replace_callback('/<img\b[^>]*>/i', function ($m) use ($all, &$fixed) {
        $tag = $m[0];
        if (!str_contains($tag, 'alt=""') || !preg_match('/wp-image-(\d+)/', $tag, $id) || empty($all[(int) $id[1]])) return $tag;
        $fixed++;
        return str_replace('alt=""', 'alt="' . htmlspecialchars($all[(int) $id[1]], ENT_QUOTES) . '"', $tag);
    }, $p['post_content']);
    if ($c !== $p['post_content']) q("UPDATE {$P}posts SET post_content=? WHERE ID=?", $c, (string) $p['ID']);
}
echo "✓ $fixed balises <img> complétées dans les contenus\n";

// --- 5. Forcer Yoast à recalculer ses données -------------------------------
$db->query("TRUNCATE {$P}yoast_indexable");
$db->query("TRUNCATE {$P}yoast_indexable_hierarchy");
$db->query("TRUNCATE {$P}yoast_seo_links");
upd_serialized('wpseo', ['indexables_indexing_completed' => false, 'indexing_reason' => 'seo-setup']);
echo "✓ Index Yoast remis à zéro (reconstruit automatiquement à la visite des pages / via l'admin)\n";
