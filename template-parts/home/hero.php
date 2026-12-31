<?php
/**
 * Portada: titular y botones a un lado, foto y acceso a WhatsApp al otro.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'hero', $args ?? [] );
$tag   = dss_tag( 'title', 'h1' );
$phone = dss_mod( 'dss_phone' );
?>
<section class="tx-hero tx-hero--home">
	<div class="tx-hero__inner">
		<div class="tx-hero__body">
			<<?php echo $tag; ?> class="tx-hero__title"><?php echo dss_lines( $args['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></<?php echo $tag; ?>>
			<p class="tx-hero__lead"><?php echo dss_lines( $args['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<div class="tx-hero__actions">
				<?php dss_button( $args['button'], $args['url'] ); ?>
				<?php dss_button( $args['button2'], $args['url2'], 'outline' ); ?>
			</div>
		</div>
		<div class="tx-hero__media">
			<?php dss_image( $args['image'], 'tx-hero__img', '', '1536x1536', [ 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '(min-width: 1024px) 640px, 100vw' ] ); ?>
			<?php if ( $phone && dss_whatsapp_url() ) : ?>
				<a class="tx-hero__card" href="<?php echo esc_url( dss_whatsapp_url() ); ?>" target="_blank" rel="noopener">
					<span class="tx-hero__card-icon"><?php echo dss_icon( 'whatsapp', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
					<span><?php esc_html_e( 'Cita por WhatsApp', 'teraxis' ); ?><strong><?php echo esc_html( $phone ); ?></strong></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
