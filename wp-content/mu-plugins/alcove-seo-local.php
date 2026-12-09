<?php
/**
 * Plugin Name: L'Alcove – SEO local (schema.org)
 * Description: Transforme l'Organisation déclarée par Yoast en Restaurant + Hôtel (adresse, téléphone, horaires…) pour le référencement local. Voir README.md.
 * Version: 1.0.0
 * Author: Maintenance du site
 *
 * Données à tenir à jour ici si l'établissement change (horaires, téléphone…).
 */

defined( 'ABSPATH' ) || exit;

const ALCOVE_BUSINESS = array(
	'telephone'       => '+33 5 61 09 84 80',
	'email'           => 'contact@restaurant-alcove.fr',
	'priceRange'      => '€€',
	'servesCuisine'   => array( 'Française', 'Cuisine traditionnelle', 'Tapas' ),
	'numberOfRooms'   => 7,
	'acceptsReservations' => true,
	'address'         => array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => '290 chemin des Placettes',
		'postalCode'      => '31340',
		'addressLocality' => 'Villemur-sur-Tarn',
		'addressRegion'   => 'Occitanie',
		'addressCountry'  => 'FR',
	),
	// Horaires publiés sur la page « Nous situer / nous contacter ».
	'hours'           => array(
		array( array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday' ), '07:30', '21:30' ),
		array( array( 'Saturday' ), '08:30', '22:00' ),
		array( array( 'Sunday' ), '08:30', '17:00' ),
	),
	'sameAs'          => array(
		'https://www.facebook.com/lalcovehoterestaurant',
		'https://www.instagram.com/lalcovehotelrestaurant/',
	),
);

/**
 * Enrichit la pièce « Organization » du graphe Yoast.
 * Un seul nœud multi-type évite les doublons d'entités dans Google.
 */
add_filter(
	'wpseo_schema_organization',
	static function ( $data ) {
		$b = ALCOVE_BUSINESS;

		$data['@type']               = array( 'Organization', 'Restaurant', 'Hotel' );
		$data['url']                 = home_url( '/' );
		$data['telephone']           = $b['telephone'];
		$data['email']               = $b['email'];
		$data['priceRange']          = $b['priceRange'];
		$data['servesCuisine']       = $b['servesCuisine'];
		$data['numberOfRooms']       = $b['numberOfRooms'];
		$data['acceptsReservations'] = $b['acceptsReservations'];
		$data['address']             = $b['address'];
		$data['hasMap']              = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( "L'Alcove 290 chemin des Placettes 31340 Villemur-sur-Tarn" );
		$data['sameAs']              = array_values( array_unique( array_merge( (array) ( $data['sameAs'] ?? array() ), $b['sameAs'] ) ) );

		if ( ! empty( $data['logo']['url'] ) && empty( $data['image'] ) ) {
			$data['image'] = $data['logo']['url'];
		}

		$data['openingHoursSpecification'] = array_map(
			static fn( $h ) => array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => $h[0],
				'opens'     => $h[1],
				'closes'    => $h[2],
			),
			$b['hours']
		);

		return $data;
	}
);
