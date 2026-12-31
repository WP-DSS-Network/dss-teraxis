<?php
/**
 * Nuestros servicios: titular fijo a un lado y texto al otro.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'about_services', $args ?? [] );
?>
<section class="dss-sec dss-sec--alt">
	<div class="dss-sec__inner tx-split">
		<?php dss_section_head( '', $args['title'], '', false ); ?>
		<div class="tx-text"><?php dss_paragraphs( $args['text'], 'dss-sec__lead' ); ?></div>
	</div>
</section>
