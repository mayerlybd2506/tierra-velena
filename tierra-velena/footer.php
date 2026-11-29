<?php
/**
 * Pie de página de Tierra Veleña.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="tv-footer">
	<div class="tv-cinta" aria-hidden="true"></div>
	<div class="tv-wrap tv-footer__in">
		<div class="tv-footer__marca">
			<img src="<?php echo tvt_img( 'simbolo.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" width="64" height="64" alt="">
			<p class="tv-footer__n">TIERRA VELEÑA</p>
			<p>Productos artesanales y tradicionales de Vélez, Santander, con su productor y su contexto cultural.</p>
		</div>
		<nav class="tv-footer__nav" aria-label="Pie de página">
			<p class="tv-footer__h">Enlaces</p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'tv-menu',
					'depth'          => 1,
					'fallback_cb'    => 'tvt_footer_fallback_menu',
				)
			);
			?>
		</nav>
		<div class="tv-footer__aviso">
			<p class="tv-footer__h">Prototipo académico</p>
			<p>Proyecto de grado de Ingeniería de Sistemas, UNAD, desarrollado por Mayerly Barrera Díaz y Yennifer Yulixa Álvarez García. No se procesan pagos reales.</p>
			<p class="tv-footer__ver">Versión del sitio <?php echo esc_html( TVT_VERSION ); ?></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
