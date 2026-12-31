<?php
/**
 * Podología: panel con foto a sangre en un lado.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'podiatry', $args ?? [] );
$tag = dss_tag( 'title', 'h2' );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-panel tx-panel--blue tx-podiatry">
		<div class="tx-panel__body">
			<<?php echo $tag; ?> class="tx-panel__title"><?php echo dss_lines( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
			<p class="tx-panel__text"><?php echo dss_lines( $args['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php dss_button( $args['button'], $args['url'], 'light' ); ?>
		</div>
		<?php dss_image( $args['image'], 'tx-podiatry__img' ); ?>
	</div>
</section>
