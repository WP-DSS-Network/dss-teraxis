<?php
/**
 * Contacto: datos y mapa en panel azul, formulario al lado.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'contact', $args ?? [] );
$phone   = dss_mod( 'dss_phone' );
$email   = dss_mod( 'dss_email' );
$address = dss_mod( 'dss_address' );
?>
<section class="dss-sec" id="contacto">
	<div class="dss-sec__inner tx-contact">
		<div class="tx-contact__info">
			<?php dss_section_head( '', $args['title'] ); ?>
			<ul class="tx-contact__list">
				<?php if ( $phone ) : ?>
					<li><a href="<?php echo esc_attr( dss_tel( $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a></li>
				<?php endif; ?>
				<?php if ( $email ) : ?>
					<li><a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></li>
				<?php endif; ?>
				<?php if ( $address ) : ?>
					<li><a href="<?php echo esc_url( $args['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $address ); ?></a></li>
				<?php endif; ?>
			</ul>
			<?php get_template_part( 'template-parts/blocks/map', null, [ 'label' => __( 'Cómo llegar', 'teraxis' ) ] ); ?>
		</div>
		<div class="tx-contact__form"><?php dss_render_form( 'contacto' ); ?></div>
	</div>
</section>
