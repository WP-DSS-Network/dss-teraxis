<?php
/**
 * Nuestra clínica: texto a un lado y fotos escalonadas al otro.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'clinic', $args ?? [] );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-clinic">
		<?php dss_section_head( '', $args['title'], $args['text'] ); ?>
		<div class="tx-gallery">
			<?php foreach ( $args['items'] as $item ) : ?>
				<div class="tx-gallery__item"><?php dss_image( $item['image'], 'dss-photo__img', __( 'Clínica Teraxis', 'teraxis' ) ); ?></div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
