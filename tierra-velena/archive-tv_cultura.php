<?php
/**
 * Listado de contenido cultural con fuente.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
tvt_banner( 'Cultura y tradición' );
?>
<main id="contenido" class="tv-main tv-wrap" tabindex="-1">
	<?php if ( have_posts() ) : ?>
		<div class="tv-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				tvt_card( get_the_ID(), 'cultura' );
			}
			?>
		</div>
	<?php else : ?>
		<p>Pronto publicaremos contenidos culturales con su fuente.</p>
	<?php endif; ?>
</main>
<?php
get_footer();
