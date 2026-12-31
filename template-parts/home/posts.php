<?php
/**
 * Últimas entradas del blog con la tarjeta del core.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'posts', $args ?? [] );

$recent = new WP_Query( [ 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] );
if ( ! $recent->have_posts() ) {
	return;
}
?>
<section class="dss-sec dss-sec--alt tx-posts">
	<div class="dss-sec__inner">
		<div class="tx-head">
			<?php dss_section_head( '', $args['title'] ); ?>
			<?php dss_button( $args['button'], dss_page_url( 'blog' ), 'outline' ); ?>
		</div>
		<div class="dss-cards">
			<?php
			while ( $recent->have_posts() ) {
				$recent->the_post();
				get_template_part( 'template-parts/content', 'card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
