<?php
/**
 * Presentación del fisioterapeuta: nombre a un lado, titulación en lista al otro (una línea por punto).
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'profile', $args ?? [] );
$tag = dss_tag( 'title', 'h2' );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-split">
		<div>
			<<?php echo $tag; ?> class="dss-sec__title"><?php echo dss_lines( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
			<p class="tx-pill"><?php echo esc_html( $args['subtitle'] ); ?></p>
		</div>
		<ul class="tx-rows">
			<?php foreach ( array_filter( array_map( 'trim', explode( "\n", $args['text'] ) ) ) as $line ) : ?>
				<li><?php echo esc_html( $line ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
