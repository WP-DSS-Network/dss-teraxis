<?php
/**
 * Feed de Instagram (plugin Elfsight). Sin el plugin no sale.
 */
defined( 'ABSPATH' ) || exit;

$args = dss_home_args( 'instagram', $args ?? [] );

if ( ! preg_match( '/^\[([\w-]+)/', trim( $args['shortcode'] ), $match ) || ! shortcode_exists( $match[1] ) ) {
	return;
}
?>
<section class="dss-sec">
	<div class="dss-sec__inner">
		<?php dss_section_head( '', $args['title'], '', true ); ?>
		<?php echo do_shortcode( $args['shortcode'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
	</div>
</section>
