<?php
/**
 * Especialidades: tarjetas con foto; la primera, más ancha.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'specialties', $args ?? [] );
$tag  = dss_tag( 'item', 'h2' );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-tiles">
		<?php foreach ( $args['items'] as $item ) : ?>
			<a class="tx-tile" href="<?php echo esc_url( $item['url'] ); ?>">
				<?php dss_image( $item['image'], 'tx-tile__img' ); ?>
				<span class="tx-tile__body">
					<<?php echo $tag; ?> class="tx-tile__title"><?php echo esc_html( $item['title'] ); ?></<?php echo $tag; ?>>
					<span class="tx-tile__more"><?php echo esc_html( $args['button'] ); ?></span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</section>
