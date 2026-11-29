<?php
/**
 * Archivos de entradas (categorías, etiquetas, fechas). El mismo código atiende búsqueda y listado general.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
if ( is_search() ) {
	tvt_banner( 'Resultados de la búsqueda', '' );
} elseif ( is_archive() ) {
	tvt_banner( wp_strip_all_tags( get_the_archive_title() ), '' );
} else {
	tvt_banner( 'Novedades', '' );
}
?>
<main id="contenido" class="tv-main tv-wrap" tabindex="-1">
	<?php if ( have_posts() ) : ?>
		<div class="tv-grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class( 'tv-card' ); ?>>
					<h2 class="tv-card__t"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 28 ) ); ?></p>
					<a class="tv-link" href="<?php the_permalink(); ?>">Leer más</a>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<p>No encontramos coincidencias. Pruebe con otra palabra.</p>
	<?php endif; ?>
</main>
<?php
get_footer();
