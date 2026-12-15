<?php
/**
 * Plugin Name: L'Alcove – Tags Google supplémentaires
 * Description: Ajoute des identifiants Google (GA4 « G-… », Google Ads « AW-… ») au tag déjà inséré par Site Kit. Un seul gtag.js est chargé ; Site Kit ne gère qu'une propriété GA4. Voir README.md.
 * Version: 1.0.0
 * Author: Maintenance du site
 */

defined( 'ABSPATH' ) || exit;

/**
 * Identifiants à ajouter (en plus de G-ZZBBFCJ0D8, géré par Site Kit).
 * Exemple : array( 'G-XXXXXXXXXX', 'AW-123456789' )
 */
const ALCOVE_EXTRA_GTAG_IDS = array();

/*
 * Hook officiel de Site Kit, appelé juste avant l'insertion de gtag.js.
 * Le tag supplémentaire hérite donc des règles de Site Kit : pas de suivi des
 * utilisateurs connectés, pas d'insertion tant que Site Kit n'est pas configuré.
 */
add_action(
	'googlesitekit_setup_gtag',
	static function ( $gtag ) {
		foreach ( ALCOVE_EXTRA_GTAG_IDS as $id ) {
			if ( preg_match( '/^(G|AW|GT|DC)-[A-Z0-9]+$/', $id ) ) {
				$gtag->add_tag( $id );
			}
		}
	}
);
