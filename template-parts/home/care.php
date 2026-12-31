<?php
/**
 * El cuidado de tu cuerpo: frase destacada, botón e ilustración sobre panel claro.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'care', $args ?? [] );
$tag = dss_tag( 'title', 'h2' );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-panel tx-panel--tint">
		<div class="tx-panel__body">
			<<?php echo $tag; ?> class="tx-panel__title"><?php echo dss_lines( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
			<?php dss_button( $args['button'], $args['url'] ); ?>
		</div>
		<?php dss_image( $args['image'], 'tx-care__img' ); ?>
	</div>
</section>
