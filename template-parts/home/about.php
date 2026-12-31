<?php
/**
 * Quiénes somos: foto y texto con la sección del core, alternando el lado de la foto.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'about', $args ?? [] );

echo '<div class="tx-about">';
foreach ( $args['items'] as $i => $item ) {
	get_template_part( 'template-parts/blocks/section', null, [
		'title'      => $item['title'],
		'lead'       => $item['text'],
		'show_photo' => true,
		'image'      => $item['image'],
		'photo_side' => $i % 2 ? 'left' : 'right',
	] );
}
echo '</div>';
