<?php
/**
 * Footer de Teraxis: el del core con el lema y la dirección enlazada al mapa.
 */
defined( 'ABSPATH' ) || exit;

$phone   = dss_mod( 'dss_phone' );
$email   = dss_mod( 'dss_email' );
$address = dss_mod( 'dss_address' );
$legal   = array_filter( [ dss_mod( 'dss_company' ), dss_mod( 'dss_cif' ) ] );
$contact = array_filter( [
	$phone ? '<a href="' . esc_attr( dss_tel( $phone ) ) . '">' . esc_html( $phone ) . '</a>' : '',
	$email ? '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>' : '',
	$address ? '<a href="' . esc_url( dss_home_defaults( 'contact' )['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $address ) . '</a>' : '',
	esc_html( dss_mod( 'dss_hours' ) ),
] );
?>
<footer class="dss-footer">
	<div class="dss-footer__inner">
		<div class="dss-footer__brand">
			<?php dss_logo( 'light', 'dss-footer__logo' ); ?>
			<p class="tx-footer__claim"><?php esc_html_e( 'Nuestros fisioterapeutas estudian tus dolencias y te ofrecen la atención que verdaderamente necesitas', 'teraxis' ); ?></p>
			<?php if ( $legal ) : ?>
				<p class="dss-footer__legal"><?php echo implode( '<br>', array_map( 'esc_html', $legal ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php endif; ?>
			<?php dss_social_nav( 'dss-social dss-footer__social' ); ?>
		</div>

		<div class="dss-footer__col">
			<p class="dss-footer__title"><?php echo esc_html( $args['explore_title'] ?? __( 'Menú', 'teraxis' ) ); ?></p>
			<?php dss_nav( 'footer', 'dss-footer__list' ); ?>
		</div>

		<div class="dss-footer__col">
			<p class="dss-footer__title"><?php echo esc_html( $args['contact_title'] ?? __( 'Contacto', 'teraxis' ) ); ?></p>
			<ul class="dss-footer__list">
				<?php foreach ( $contact as $item ) : ?>
					<li><?php echo $item; // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
				<?php endforeach; ?>
			</ul>
		</div>

		<div class="dss-footer__bottom">
			<p><?php echo esc_html( dss_copyright( $args['copyright'] ?? '' ) ); ?></p>
			<?php dss_nav( 'legal', 'dss-footer__legal-nav' ); ?>
		</div>
	</div>
</footer>
