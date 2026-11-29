<?php
/**
 * Plantilla única para el catálogo, categorías, ficha de producto y búsqueda de WooCommerce.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
if ( ! is_product() ) {
	if ( is_search() ) {
		$tv_titulo = 'Resultados para «' . get_search_query() . '»';
	} elseif ( is_product_taxonomy() ) {
		$tv_titulo = single_term_title( '', false );
	} else {
		$tv_titulo = woocommerce_page_title( false );
	}
	tvt_banner( $tv_titulo );
}
woocommerce_content();
get_footer();
