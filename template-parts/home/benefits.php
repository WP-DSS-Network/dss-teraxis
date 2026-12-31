<?php
/**
 * Beneficios: tarjetas con foto y lista en etiquetas.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'benefits', $args ?? [] );
$tag = dss_tag( 'title', 'h2' );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-benefits">
		<?php foreach ( $args['items'] as $item ) : ?>
			<article class="tx-benefit">
				<div class="tx-benefit__media"><?php dss_image( $item['image'], 'tx-benefit__img' ); ?></div>
				<<?php echo $tag; ?> class="tx-benefit__title"><?php echo dss_lines( $item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
				<ul class="tx-tags">
					<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $item['list'] ) ) ) as $line ) : ?>
						<li><?php echo esc_html( $line ); ?></li>
					<?php endforeach; ?>
				</ul>
				<a class="tx-more" href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $args['button'] ); ?><span class="screen-reader-text">: <?php echo esc_html( $item['title'] ); ?></span></a>
			</article>
		<?php endforeach; ?>
	</div>
</section>
