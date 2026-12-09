<?php
/**
 * Vérifie l'intégrité des plugins installés contre les sommes officielles wordpress.org.
 * Usage : php tools/verify-plugins.php   (depuis la racine du site)
 * Lecture seule : ne modifie aucun fichier.
 */
$root = dirname(__DIR__) . '/wp-content/plugins';
foreach (glob("$root/*", GLOB_ONLYDIR) as $dir) {
    $slug = basename($dir);
    $version = null;
    foreach (glob("$dir/*.php") as $f) {
        $head = file_get_contents($f, false, null, 0, 8192);
        if (preg_match('/Plugin Name:/i', $head) && preg_match('/^[\s*]*Version:\s*(\S+)/mi', $head, $m)) { $version = $m[1]; break; }
    }
    $json = @file_get_contents("https://downloads.wordpress.org/plugin-checksums/$slug/$version.json");
    if (!$json) { printf("%-36s %-10s ?? pas de sommes officielles (plugin hors wordpress.org)\n", $slug, $version); continue; }
    $files = json_decode($json, true)['files'] ?? [];
    $modified = $missing = [];
    foreach ($files as $rel => $sums) {
        $p = "$dir/$rel";
        if (!file_exists($p)) { $missing[] = $rel; continue; }
        $md5 = is_array($sums['md5']) ? $sums['md5'] : [$sums['md5']];
        if (!in_array(md5_file($p), $md5, true)) $modified[] = $rel;
    }
    $extra = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $rel = ltrim(str_replace('\\', '/', substr($f->getPathname(), strlen($dir))), '/');
        if (!isset($files[$rel]) && preg_match('/\.(php|phtml|js)$/i', $rel)) $extra[] = $rel;
    }
    $status = ($modified || $extra) ? 'ALERTE' : 'OK';
    printf("%-36s %-10s %s  modifiés=%d manquants=%d php/js en trop=%d\n", $slug, $version, $status, count($modified), count($missing), count($extra));
    foreach (array_slice($modified, 0, 10) as $x) echo "    MODIFIÉ  $x\n";
    foreach (array_slice($extra, 0, 10) as $x) echo "    EN TROP  $x\n";
}
