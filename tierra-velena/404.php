<?php
/**
 * Página no encontrada.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
tvt_banner( 'No encontramos esa página', '' );
?>
<main id="contenido" class="tv-main tv-wrap tv-centro" tabindex="-1">
	<p>Puede que el enlace haya cambiado. Vuelva al inicio o revise el catálogo.</p>
	<p>
		<a class="tv-btn tv-btn--verde" href="<?php echo esc_url( home_url( '/' ) ); ?>">Volver al inicio</a>
		<?php if ( tvt_shop_url() ) : ?><a class="tv-btn tv-btn--terracota" href="<?php echo esc_url( tvt_shop_url() ); ?>">Ver el catálogo</a><?php endif; ?>
	</p>
</main>
<?php
get_footer();
