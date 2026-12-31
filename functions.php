<?php
/**
 * Theme hijo de DSS Theme Core para Teraxis. Se carga ANTES que el functions.php del core:
 * aquí solo filtros y acciones; las funciones del core (dss_*) se usan dentro de los callbacks y plantillas.
 */
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/sections.php';
require_once __DIR__ . '/inc/pages.php';

add_filter( 'dss_config', function ( $config ) {
	$config['brand']                  = 'Teraxis';
	$config['fonts']                  = 'https://fonts.googleapis.com/css2?family=Figtree:wght@400..700&display=swap';
	$config['backgrounds']['primary'] = __( 'Azul', 'teraxis' );
	return $config;
} );

// Datos de la clínica por defecto; se editan en DSS Core.
add_filter( 'dss_customizer_sections', function ( $sections ) {
	$defaults = [
		'dss_company' => [
			'dss_address'  => 'Calle San Fernando, 31, 41540 La Puebla de Cazalla (Sevilla)',
			'dss_phone'    => '+34 666 220 152',
			'dss_whatsapp' => '34666220152',
			'dss_email'    => 'info@teraxis.es',
			'dss_map'      => '37.2211816, -5.3166433',
		],
		'dss_options' => [ 'dss_logo_light' => 6301 ],
	];
	foreach ( $defaults as $section => $fields ) {
		foreach ( $fields as $key => $value ) {
			$sections[ $section ]['fields'][ $key ][1] = $value;
		}
	}
	return $sections;
} );

// dss_logo() lee custom_logo sin pasar por los valores por defecto de DSS Core.
add_filter( 'theme_mod_custom_logo', fn( $id ) => $id ?: 6043 );

/**
 * Entradas y páginas legales siguen guardadas con WPBakery/Salient: se quitan sus shortcodes y queda el texto.
 */
add_filter( 'the_content', function ( $content ) {
	if ( ! str_contains( $content, '[vc_' ) ) {
		return $content;
	}
	$content = preg_replace( '/\[\/?(?:vc|nectar)_[^\]]*\]/', "\n\n", $content );
	return preg_replace( '/<(\/?)h1\b/i', '<$1h2', $content ); // El h1 ya lo pone el banner.
}, 1 );

// Páginas sin imagen destacada (legales, blog): foto de cabecera de la web en lugar del placeholder.
add_filter( 'post_thumbnail_id', fn( $id, $post ) => $id ?: ( 'page' === get_post_type( $post ) ? 6489 : $id ), 10, 2 );

/**
 * Animaciones de entrada (mu-plugin CDT Block Reveal) para el marcado propio.
 * El panel de reserva no usa "clip": la máscara cortaría la ilustración que sobresale.
 */
add_filter( 'dss_reveal_selectors', function ( $groups ) {
	array_push( $groups['up'], '#main .tx-hero__body > *', '#main .tx-split > div:first-child:not(.dss-sec__head) > *', '#main .tx-rows > *', '#main .tx-text', '#main .tx-head > .dss-btn', '#main .tx-booking .tx-panel', '#main .tx-benefits > *', '#main .tx-contact', '#main .tx-aside' );
	array_push( $groups['zoom'], '#main .tx-cards > *', '#main .tx-tiles > *', '#main .tx-gallery > *' );
	array_push( $groups['clip'], '#main .tx-hero__media', '#main .tx-panel--tint', '#main .tx-podiatry', '#main .tx-muka' );
	return $groups;
} );
