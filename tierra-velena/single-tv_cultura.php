<?php
/**
 * Vista individual de contenido cultural. La fuente, la autoría y la fecha de consulta se añaden desde tv_append_details().
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
tvt_banner( single_post_title( '', false ) );

$tv_tipo = get_post_type();
$tv_back = '';
$tv_txt  = '';
if ( 'tv_productor' === $tv_tipo ) {
	$tv_back = tvt_page_url( 'nuestros-productores' );
	$tv_txt  = 'Volver a los productores';
} elseif ( 'tv_cultura' === $tv_tipo ) {
	$tv_back = tvt_page_url( 'cultura-velena' );
	$tv_txt  = 'Volver a cultura y tradición';
}
?>
<main id="contenido" class="tv-main tv-wrap" tabindex="-1">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'tv-pagina' ); ?>>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="tv-pagina__img"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="tv-contenido"><?php the_content(); ?></div>
			<?php if ( $tv_back ) : ?>
				<p><a class="tv-link" href="<?php echo esc_url( $tv_back ); ?>">&larr; <?php echo esc_html( $tv_txt ); ?></a></p>
			<?php endif; ?>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
