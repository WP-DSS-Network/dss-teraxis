<?php
/**
 * Reserva: panel azul con la ilustración sobresaliendo.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'booking', $args ?? [] );
$tag = dss_tag( 'title', 'h2' );
?>
<section class="dss-sec tx-booking">
	<div class="dss-sec__inner tx-panel tx-panel--blue">
		<div class="tx-panel__body">
			<<?php echo $tag; ?> class="tx-panel__title"><?php echo dss_lines( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
			<?php dss_button( $args['button'], $args['url'], 'light' ); ?>
		</div>
		<?php dss_image( $args['image'], 'tx-booking__img' ); ?>
	</div>
</section>
