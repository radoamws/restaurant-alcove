<?php
/**
 * Diagnostic d'erreur 500 — À ENVOYER À LA RACINE DU SITE, OUVRIR DANS LE NAVIGATEUR, PUIS SUPPRIMER AUSSITÔT.
 * (Ce fichier affiche des informations techniques sur le serveur.)
 *
 * Étapes : 1) environnement PHP  2) fichiers chargés avant WordPress (.user.ini / auto_prepend)
 *          3) syntaxe de wp-config.php  4) chargement réel de WordPress avec affichage de l'erreur fatale.
 */
ini_set( 'display_errors', '1' );
error_reporting( E_ALL );
header( 'Content-Type: text/html; charset=utf-8' );
$root = __DIR__;

echo '<h2>1. PHP</h2>';
echo 'Version : <b>' . PHP_VERSION . '</b> (WordPress 7.1 + plugins à jour : 8.1 minimum conseillé)<br>';
echo 'memory_limit : ' . ini_get( 'memory_limit' ) . '<br>';
$ext = array( 'mysqli', 'mbstring', 'json', 'curl', 'gd', 'xml', 'zip', 'openssl' );
foreach ( $ext as $e ) echo "$e : " . ( extension_loaded( $e ) ? 'ok' : '<b style="color:red">MANQUANTE</b>' ) . '<br>';

echo '<h2>2. Fichiers chargés avant WordPress</h2>';
$prepend = ini_get( 'auto_prepend_file' );
echo 'auto_prepend_file : <b>' . ( $prepend ? htmlspecialchars( $prepend ) : '(aucun)' ) . '</b>';
if ( $prepend ) echo file_exists( $prepend ) ? ' — existe' : ' — <b style="color:red">FICHIER INTROUVABLE (cause probable de la 500)</b>';
echo '<br>';
foreach ( array( '.user.ini', 'php.ini', 'wordfence-waf.php' ) as $f ) {
	if ( file_exists( "$root/$f" ) ) echo "<b>$f</b> présent :<pre>" . htmlspecialchars( file_get_contents( "$root/$f" ) ) . '</pre>';
	else echo "$f : absent<br>";
}

echo '<h2>3. Syntaxe de wp-config.php</h2>';
try {
	token_get_all( file_get_contents( "$root/wp-config.php" ), TOKEN_PARSE );
	echo 'Syntaxe OK<br>';
} catch ( ParseError $e ) {
	echo '<b style="color:red">ERREUR DE SYNTAXE ligne ' . $e->getLine() . ' : ' . htmlspecialchars( $e->getMessage() ) . '</b><br>';
}
echo 'Permissions : wp-config.php ' . substr( sprintf( '%o', fileperms( "$root/wp-config.php" ) ), -4 )
	. ', index.php ' . substr( sprintf( '%o', fileperms( "$root/index.php" ) ), -4 )
	. ', racine ' . substr( sprintf( '%o', fileperms( $root ) ), -4 ) . ' (attendu : 0644 / 0644 / 0755)<br>';
foreach ( array( 'wp-content/object-cache.php', 'wp-content/advanced-cache.php', 'wp-content/db.php' ) as $f ) {
	echo "$f : " . ( file_exists( "$root/$f" ) ? 'présent' : 'absent' ) . '<br>';
}

echo '<h2>4. Chargement de WordPress</h2>';
register_shutdown_function( function () {
	$e = error_get_last();
	if ( $e && in_array( $e['type'], array( E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR ), true ) ) {
		echo '<div style="background:#fdd;padding:1em;border:2px solid red"><b>ERREUR FATALE :</b><br>'
			. htmlspecialchars( $e['message'] ) . '<br><b>Fichier :</b> ' . htmlspecialchars( $e['file'] ) . ' <b>ligne</b> ' . $e['line'] . '</div>';
	}
} );
ob_start();
define( 'WP_USE_THEMES', false );
require $root . '/wp-load.php';
ob_end_clean();
echo '<b style="color:green">WordPress se charge correctement.</b> URL : ' . htmlspecialchars( home_url() ) . '<br>';
echo 'Plugins actifs : ' . htmlspecialchars( implode( ', ', (array) get_option( 'active_plugins' ) ) );
