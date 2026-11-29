<?php
/**
 * Páginas generales (incluye carrito, finalizar compra y mi cuenta de WooCommerce).
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
tvt_banner( single_post_title( '', false ) );
?>
<main id="contenido" class="tv-main tv-wrap" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'tv-pagina' ); ?>>
			<div class="tv-contenido"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
