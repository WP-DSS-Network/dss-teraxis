<?php
/**
 * Panel de Muka Psicología: la foto ya trae el fondo morado.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'muka', $args ?? [] );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-muka">
		<?php dss_image( $args['image'], 'tx-muka__bg', '', 'full', [ 'sizes' => '100vw' ] ); ?>
		<div class="tx-muka__body">
			<?php echo wp_get_attachment_image( $args['logo'], 'medium', false, [ 'class' => 'tx-muka__logo', 'alt' => 'Muka Psicología' ] ); ?>
			<p class="tx-muka__text"><?php echo dss_lines( $args['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php dss_button( $args['button'], $args['url'], 'light' ); ?>
		</div>
	</div>
</section>
