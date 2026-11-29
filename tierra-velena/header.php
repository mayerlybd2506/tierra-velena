<?php
/**
 * Encabezado de Tierra Veleña.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$tv_shop = tvt_shop_url();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="tv-skip" href="#contenido">Saltar al contenido</a>
<div class="tv-aviso-top" role="note"><strong>Prototipo académico UNAD:</strong> los pedidos son de prueba y no se realiza ningún cobro. No ingrese datos bancarios.</div>
<header class="tv-header">
	<div class="tv-wrap tv-header__in">
		<a class="tv-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Tierra Veleña, ir al inicio">
			<img src="<?php echo tvt_img( 'simbolo.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" width="58" height="58" alt="">
			<span class="tv-logo__txt"><span class="tv-logo__n">TIERRA VELEÑA</span><span class="tv-logo__s">Vélez · Santander</span></span>
		</a>
		<button class="tv-burger" type="button" aria-expanded="false" aria-controls="tv-nav">
			<span class="tv-ico-abrir"><?php echo tvt_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<span class="tv-ico-cerrar"><?php echo tvt_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
			<span class="screen-reader-text">Menú</span>
		</button>
		<nav id="tv-nav" class="tv-nav" aria-label="Principal">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'tv-menu',
					'depth'          => 1,
					'fallback_cb'    => 'tvt_fallback_menu',
				)
			);
			?>
		</nav>
		<div class="tv-iconos">
			<button class="tv-ibtn" type="button" id="tv-abrir-busqueda" aria-expanded="false" aria-controls="tv-buscapanel" aria-label="Buscar productos"><?php echo tvt_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></button>
			<?php if ( $tv_shop ) : ?>
				<a class="tv-ibtn" href="<?php echo esc_url( $tv_shop ); ?>" aria-label="Ir al catálogo de productos"><?php echo tvt_icon( 'store' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<a class="tv-ibtn" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" aria-label="Mi cuenta"><?php echo tvt_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
				<a class="tv-ibtn tv-ibtn--carrito" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="Ver el carrito de compras"><?php echo tvt_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span class="tv-cartcount"><?php echo (int) tvt_cart_count(); ?></span></a>
			<?php endif; ?>
		</div>
	</div>
	<div class="tv-buscapanel" id="tv-buscapanel" hidden>
		<div class="tv-wrap">
			<form class="tv-buscaform" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<label class="screen-reader-text" for="tv-q">Buscar productos</label>
				<input id="tv-q" type="search" name="s" placeholder="Buscar productos, por ejemplo: bocadillo" value="<?php echo esc_attr( is_search() ? get_search_query() : '' ); ?>">
				<input type="hidden" name="post_type" value="product">
				<button class="tv-btn tv-btn--verde" type="submit">Buscar</button>
			</form>
		</div>
	</div>
	<div class="tv-cinta" aria-hidden="true"></div>
</header>
