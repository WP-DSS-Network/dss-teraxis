<?php
/**
 * Servicios destacados: tarjetas con foto, icono y texto.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'services', $args ?? [] );
$tag = dss_tag( 'item', 'h3' );
?>
<section class="dss-sec dss-sec--alt">
	<div class="dss-sec__inner">
		<div class="tx-head">
			<?php dss_section_head( '', $args['title'] ); ?>
			<?php dss_button( $args['button'], $args['url'], 'outline' ); ?>
		</div>
		<div class="tx-cards">
			<?php foreach ( $args['items'] as $item ) : ?>
				<a class="tx-card" href="<?php echo esc_url( $item['url'] ); ?>">
					<span class="tx-card__media"><?php dss_image( $item['image'], 'tx-card__img', '', 'medium_large' ); ?></span>
					<span class="tx-card__icon"><?php echo wp_get_attachment_image( $item['icon'], 'medium', false, [ 'alt' => '' ] ); ?></span>
					<<?php echo $tag; ?> class="tx-card__title"><?php echo esc_html( $item['title'] ); ?></<?php echo $tag; ?>>
					<span class="tx-card__text"><?php echo dss_lines( $item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
