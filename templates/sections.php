<?php
/**
 * Página interior por secciones (inc/pages.php → teraxis_page_sections()). Maquetada con Elementor se usa page.php del core.
 */
defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		foreach ( teraxis_page_sections( get_the_ID() ) as $section ) {
			get_template_part( 'template-parts/home/' . $section, null, dss_home_defaults( $section ) );
		}
	}
	?>
</main>
<?php
get_footer();
