<?php
/**
 * Listado de productores autorizados.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
tvt_banner( 'Productores' );
?>
<main id="contenido" class="tv-main tv-wrap" tabindex="-1">
	<?php if ( have_posts() ) : ?>
		<div class="tv-grid">
			<?php
			while ( have_posts() ) {
				the_post();
				tvt_card( get_the_ID(), 'productor' );
			}
			?>
		</div>
	<?php else : ?>
		<p>Pronto presentaremos a los productores que autoricen la publicación de su perfil.</p>
	<?php endif; ?>
</main>
<?php
get_footer();
