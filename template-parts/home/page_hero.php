<?php
/**
 * Cabecera de página interior: título y foto de la página si no se indican otros.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'page_hero', $args ?? [] );
$page  = teraxis_page_data();
$tag   = dss_tag( 'title', 'h1' );
$lead  = $args['text'] ?: ( $page['lead'] ?? '' );
$image = $args['image'] ?: ( $page['image'] ?? get_post_thumbnail_id() );
?>
<section class="tx-hero">
	<div class="tx-hero__inner">
		<div class="tx-hero__body">
			<<?php echo $tag; ?> class="tx-hero__title"><?php echo dss_lines( $args['title'] ?: ( $page['title'] ?? get_the_title() ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
			<?php if ( $lead ) : ?>
				<p class="tx-hero__lead"><?php echo dss_lines( $lead ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<div class="tx-hero__actions"><?php dss_button( __( 'Pedir cita', 'teraxis' ), dss_page_url( 'reservas' ) ); ?></div>
		</div>
		<div class="tx-hero__media">
			<?php dss_image( $image, 'tx-hero__img', '', '1536x1536', [ 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 1280px, 100vw' ] ); ?>
		</div>
	</div>
</section>
