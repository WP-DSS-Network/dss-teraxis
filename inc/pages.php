<?php
/**
 * Páginas interiores: qué secciones (inc/sections.php) lleva cada una mientras no esté maquetada con Elementor.
 */
defined( 'ABSPATH' ) || exit;

function teraxis_services() {
	static $services = null;
	return $services ??= require __DIR__ . '/services.php';
}

/**
 * Título, foto y textos propios de una página (cabecera y servicio), por slug.
 */
function teraxis_page_data( $post_id = 0 ) {
	$pages = teraxis_services() + [
		'servicios'      => [ 'title' => 'Nuestras especialidades', 'image' => 6511 ],
		'sobre-nosotros' => [
			'title' => 'Sobre nosotros',
			'image' => 6473,
			'lead'  => 'Nuestros fisioterapeutas están comprometidos en proporcionar atención personalizada y especializada',
		],
	];
	return $pages[ get_post_field( 'post_name', $post_id ?: get_the_ID() ) ] ?? [];
}

function teraxis_page_sections( $post_id ) {
	$slug = get_post_field( 'post_name', $post_id );
	if ( isset( teraxis_services()[ $slug ] ) ) {
		return [ 'page_hero', 'service', 'booking', 'care', 'muka', 'contact', 'posts', 'podiatry' ];
	}
	return [
		'servicios'      => [ 'page_hero', 'specialties', 'muka', 'posts', 'podiatry', 'instagram' ],
		'sobre-nosotros' => [ 'page_hero', 'about', 'about_services', 'care', 'muka', 'posts', 'podiatry' ],
	][ $slug ] ?? [];
}

add_filter( 'dss_home_sections', fn() => [ 'hero', 'profile', 'services', 'booking', 'benefits', 'muka', 'care', 'clinic', 'posts', 'contact', 'podiatry', 'instagram' ] );

add_filter( 'page_template', function ( $template ) {
	$id = get_queried_object_id();
	return ! get_page_template_slug( $id ) && teraxis_page_sections( $id ) && ! dss_use_elementor_content( $id )
		? get_theme_file_path( 'templates/sections.php' )
		: $template;
} );

// Al abrir una de estas páginas en Elementor, se rellena con sus mismas secciones.
add_filter( 'dss_elementor_seed_sections', fn( $sections, $post_id ) => $sections ?: teraxis_page_sections( $post_id ), 10, 2 );

// La web ya tiene sus páginas: con estos slugs el core las reutiliza en vez de crear otras.
add_filter( 'dss_required_pages', fn() => [
	'inicio'                    => 'Inicio',
	'servicios'                 => 'Servicios',
	'sobre-nosotros'            => 'Sobre nosotros',
	'blog'                      => 'Blog',
	'aviso-legal'               => 'Aviso legal',
	'politica-de-privacidad'    => 'Política de privacidad',
	'politica-de-cookies'       => 'Política de cookies',
	'politica-de-accesibilidad' => 'Política de accesibilidad',
] );

add_filter( 'dss_menu_defaults', function ( $menus ) {
	$main = [
		[ 'Inicio', 'inicio' ],
		[ 'Servicios', 'servicios' ],
		[ 'Sobre nosotros', 'sobre-nosotros' ],
		[ 'Blog', 'blog' ],
	];
	$menus['primary'][1] = [ ...$main, [ 'Cita Whatsapp', 'reservas' ] ];
	$menus['footer'][1]  = [ ...$main, [ 'Reservas', 'reservas' ] ];
	$menus['legal'][1]   = [
		[ 'Aviso legal', 'aviso-legal' ],
		[ 'Política de accesibilidad', 'politica-de-accesibilidad' ],
		[ 'Política de cookies', 'politica-de-cookies' ],
		[ 'Política de privacidad', 'politica-de-privacidad' ],
	];
	return $menus;
} );

// Al activar: el blog y el menú de la web con Salient pasan a las ubicaciones del core.
add_action( 'dss_installed', function ( $ids ) {
	if ( ! get_option( 'page_for_posts' ) ) {
		update_option( 'page_for_posts', $ids['blog'] );
	}
	if ( ! get_privacy_policy_url() ) {
		update_option( 'wp_page_for_privacy_policy', $ids['politica-de-privacidad'] );
	}
	$locations = get_nav_menu_locations();
	$menu      = wp_get_nav_menu_object( 'Index' );
	if ( $menu && empty( $locations['primary'] ) ) {
		set_theme_mod( 'nav_menu_locations', [ 'primary' => $menu->term_id ] + $locations );
	}
} );
