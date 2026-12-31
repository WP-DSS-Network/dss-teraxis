<?php
/**
 * Texto del servicio con lateral de especialidades. Lo que venga vacío sale de inc/services.php según la página.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'service', $args ?? [] );
$data = array_filter( $args ) + teraxis_page_data() + $args;
$tag  = dss_tag( 'title', 'h2' );
$here = trailingslashit( (string) wp_parse_url( get_permalink(), PHP_URL_PATH ) );
?>
<section class="dss-sec">
	<div class="dss-sec__inner tx-service">
		<div class="dss-entry__content">
			<?php if ( $data['heading'] ) : ?>
				<<?php echo $tag; ?> class="tx-service__title"><?php echo esc_html( $data['heading'] ); ?></<?php echo $tag; ?>>
			<?php endif; ?>
			<div class="tx-service__intro"><?php echo wp_kses_post( $data['intro'] ); ?></div>
			<?php if ( $data['photo'] && (int) $data['photo'] !== (int) ( $data['image'] ?? 0 ) ) : ?>
				<div class="tx-service__photo"><?php dss_image( $data['photo'], 'dss-photo__img', '', '1536x1536', [ 'sizes' => '(min-width: 1024px) 860px, 100vw' ] ); ?></div>
			<?php endif; ?>
			<div><?php echo wp_kses_post( $data['body'] ); ?></div>
		</div>
		<nav class="tx-aside" aria-label="<?php esc_attr_e( 'Especialidades', 'teraxis' ); ?>">
			<p class="tx-aside__title"><?php esc_html_e( 'Nuestras especialidades', 'teraxis' ); ?></p>
			<ul>
				<?php foreach ( dss_home_defaults( 'specialties' )['items'] as $item ) : ?>
					<li><a href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $item['url'] === $here ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $item['title'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	</div>
</section>
