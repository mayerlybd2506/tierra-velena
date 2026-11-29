<?php
/**
 * Tierra Veleña – contenido y asistente de configuración.
 *
 * Incluye: productores con autorización, contenido cultural con fuente, vínculo con productos de WooCommerce,
 * buscador, pago simulado, formulario de contacto y asistente de configuración.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ============ 1. Tipos de contenido ============ */
add_action( 'init', 'tv_register_types' );
function tv_register_types() {
	register_post_type( 'tv_productor', array(
		'labels'       => array(
			'name' => 'Productores', 'singular_name' => 'Productor', 'menu_name' => 'Productores',
			'add_new' => 'Añadir productor', 'add_new_item' => 'Añadir nuevo productor', 'edit_item' => 'Editar productor',
			'all_items' => 'Todos los productores', 'search_items' => 'Buscar productores', 'not_found' => 'No se encontraron productores',
		),
		'public'       => true,
		'has_archive'  => 'productores',
		'rewrite'      => array( 'slug' => 'productor' ),
		'menu_icon'    => 'dashicons-groups',
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
	register_post_type( 'tv_cultura', array(
		'labels'       => array(
			'name' => 'Contenido cultural', 'singular_name' => 'Contenido cultural', 'menu_name' => 'Contenido cultural',
			'add_new' => 'Añadir contenido', 'add_new_item' => 'Añadir contenido cultural', 'edit_item' => 'Editar contenido cultural',
			'all_items' => 'Todo el contenido cultural', 'search_items' => 'Buscar contenido', 'not_found' => 'No se encontró contenido',
		),
		'public'       => true,
		'has_archive'  => 'cultura',
		'rewrite'      => array( 'slug' => 'cultura' ),
		'menu_icon'    => 'dashicons-book-alt',
		'show_in_rest' => true,
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
}

/* ============ 2. Categorías base (solo crea, nunca borra) ============ */
function tv_create_categories() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}
	$cats = array( 'Trajes típicos', 'Faldas', 'Artesanías en fique', 'Cestería', 'Instrumentos musicales', 'Bocadillo veleño', 'Gastronomía' );
	foreach ( $cats as $cat ) {
		if ( ! term_exists( $cat, 'product_cat' ) ) {
			wp_insert_term( $cat, 'product_cat' );
		}
	}
}
add_action( 'init', function () {
	if ( ! get_option( 'tv_categories_done' ) && taxonomy_exists( 'product_cat' ) ) {
		tv_create_categories();
		update_option( 'tv_categories_done', 1 );
	}
}, 30 );

/* ============ 3. Cuadros de datos en el administrador ============ */
add_action( 'add_meta_boxes', 'tv_add_meta_boxes' );
function tv_add_meta_boxes() {
	add_meta_box( 'tv_productor_box', 'Datos del productor', 'tv_productor_box_html', 'tv_productor', 'normal', 'high' );
	add_meta_box( 'tv_cultura_box', 'Fuente del contenido', 'tv_cultura_box_html', 'tv_cultura', 'normal', 'high' );
	add_meta_box( 'tv_producto_box', 'Productor y contexto cultural', 'tv_producto_box_html', 'product', 'side', 'default' );
}

function tv_productor_box_html( $post ) {
	wp_nonce_field( 'tv_save_meta', 'tv_nonce' );
	$oficio = get_post_meta( $post->ID, '_tv_oficio', true );
	$zona   = get_post_meta( $post->ID, '_tv_zona', true );
	$auth   = get_post_meta( $post->ID, '_tv_autorizado', true );
	echo '<p><label><strong>Oficio o producto que elabora</strong><br><input type="text" name="tv_oficio" value="' . esc_attr( $oficio ) . '" style="width:100%"></label></p>';
	echo '<p><label><strong>Zona (vereda o barrio, sin dirección exacta)</strong><br><input type="text" name="tv_zona" value="' . esc_attr( $zona ) . '" style="width:100%"></label></p>';
	echo '<p><label><input type="checkbox" name="tv_autorizado" value="1" ' . checked( $auth, '1', false ) . '> <strong>Tengo autorización escrita del productor para publicar este perfil, su historia y sus fotos.</strong></label></p>';
	echo '<p style="color:#666">Si no marca esta casilla, el perfil NO se mostrará al público aunque esté publicado.</p>';
}

function tv_cultura_box_html( $post ) {
	wp_nonce_field( 'tv_save_meta', 'tv_nonce' );
	$fuente = get_post_meta( $post->ID, '_tv_fuente', true );
	$autor  = get_post_meta( $post->ID, '_tv_autoria', true );
	$fecha  = get_post_meta( $post->ID, '_tv_fecha_consulta', true );
	echo '<p><label><strong>Fuente (obligatoria para que se muestre)</strong><br><input type="text" name="tv_fuente" value="' . esc_attr( $fuente ) . '" style="width:100%" placeholder="Ej.: Ley 1602 de 2012, Congreso de Colombia"></label></p>';
	echo '<p><label><strong>Autoría o atribución</strong><br><input type="text" name="tv_autoria" value="' . esc_attr( $autor ) . '" style="width:100%"></label></p>';
	echo '<p><label><strong>Fecha de consulta</strong><br><input type="date" name="tv_fecha_consulta" value="' . esc_attr( $fecha ) . '"></label></p>';
}

function tv_producto_box_html( $post ) {
	wp_nonce_field( 'tv_save_meta', 'tv_nonce' );
	$sel_prod = (int) get_post_meta( $post->ID, '_tv_productor_id', true );
	$sel_cult = array_map( 'intval', (array) get_post_meta( $post->ID, '_tv_cultura_ids', true ) );
	$statuses = array( 'publish', 'draft', 'private' );
	$productores = get_posts( array( 'post_type' => 'tv_productor', 'post_status' => $statuses, 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
	$culturas    = get_posts( array( 'post_type' => 'tv_cultura', 'post_status' => $statuses, 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );

	echo '<p><label><strong>Productor</strong><br><select name="tv_productor_id" style="width:100%"><option value="0">— Ninguno —</option>';
	foreach ( $productores as $p ) {
		echo '<option value="' . (int) $p->ID . '" ' . selected( $sel_prod, $p->ID, false ) . '>' . esc_html( $p->post_title ) . '</option>';
	}
	echo '</select></label></p>';
	echo '<p><label><strong>Contenido cultural (puede elegir varios)</strong><br><select name="tv_cultura_ids[]" multiple style="width:100%;min-height:90px">';
	foreach ( $culturas as $c ) {
		echo '<option value="' . (int) $c->ID . '" ' . selected( in_array( $c->ID, $sel_cult, true ), true, false ) . '>' . esc_html( $c->post_title ) . '</option>';
	}
	echo '</select></label></p>';
}

add_action( 'save_post', 'tv_save_meta', 10, 2 );
function tv_save_meta( $post_id, $post ) {
	if ( ! isset( $_POST['tv_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['tv_nonce'] ) ), 'tv_save_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	if ( 'tv_productor' === $post->post_type ) {
		update_post_meta( $post_id, '_tv_oficio', isset( $_POST['tv_oficio'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_oficio'] ) ) : '' );
		update_post_meta( $post_id, '_tv_zona', isset( $_POST['tv_zona'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_zona'] ) ) : '' );
		update_post_meta( $post_id, '_tv_autorizado', ! empty( $_POST['tv_autorizado'] ) ? '1' : '0' );
	}
	if ( 'tv_cultura' === $post->post_type ) {
		update_post_meta( $post_id, '_tv_fuente', isset( $_POST['tv_fuente'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_fuente'] ) ) : '' );
		update_post_meta( $post_id, '_tv_autoria', isset( $_POST['tv_autoria'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_autoria'] ) ) : '' );
		update_post_meta( $post_id, '_tv_fecha_consulta', isset( $_POST['tv_fecha_consulta'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_fecha_consulta'] ) ) : '' );
	}
	if ( 'product' === $post->post_type ) {
		update_post_meta( $post_id, '_tv_productor_id', isset( $_POST['tv_productor_id'] ) ? absint( $_POST['tv_productor_id'] ) : 0 );
		$ids = isset( $_POST['tv_cultura_ids'] ) ? array_map( 'absint', (array) wp_unslash( $_POST['tv_cultura_ids'] ) ) : array();
		update_post_meta( $post_id, '_tv_cultura_ids', $ids );
	}
}

/* ============ 4. Privacidad: solo se muestra lo autorizado / con fuente ============ */
/*
 * Criterio de publicación: un productor es visible solo si tiene la autorización marcada (_tv_autorizado = 1);
 * un contenido cultural, solo si tiene fuente (_tv_fuente no vacío). Corresponde a RNF-04 y RF-04.
 */
function tv_is_visible( $post_id ) {
	$type = get_post_type( $post_id );
	if ( 'tv_productor' === $type ) {
		return '1' === get_post_meta( $post_id, '_tv_autorizado', true );
	}
	if ( 'tv_cultura' === $type ) {
		return '' !== trim( (string) get_post_meta( $post_id, '_tv_fuente', true ) );
	}
	return true;
}

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'tv_productor';
	return $vars;
} );

/*
 * Aplica el criterio de tv_is_visible() a la consulta principal de los archivos de productores y de cultura
 * (meta_query). Además filtra productos por productor con el parámetro de URL tv_productor, que envía [tv_buscador].
 */
add_action( 'pre_get_posts', 'tv_filter_queries' );
function tv_filter_queries( $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'tv_productor' ) ) {
		$q->set( 'meta_query', array( array( 'key' => '_tv_autorizado', 'value' => '1' ) ) );
	}
	if ( $q->is_post_type_archive( 'tv_cultura' ) ) {
		$q->set( 'meta_query', array( array( 'key' => '_tv_fuente', 'value' => '', 'compare' => '!=' ) ) );
	}
	$pid = absint( $q->get( 'tv_productor' ) );
	if ( $pid && ( $q->is_search() || $q->is_post_type_archive( 'product' ) || $q->is_tax( 'product_cat' ) ) ) {
		$mq   = (array) $q->get( 'meta_query' );
		$mq[] = array( 'key' => '_tv_productor_id', 'value' => $pid );
		$q->set( 'meta_query', $mq );
	}
}

/* Responde 404 en la ficha individual de un productor o contenido que no cumple tv_is_visible(), salvo para quien puede editarlo. */
add_action( 'template_redirect', 'tv_block_unauthorized' );
function tv_block_unauthorized() {
	if ( is_singular( array( 'tv_productor', 'tv_cultura' ) ) && ! tv_is_visible( get_queried_object_id() ) && ! current_user_can( 'edit_post', get_queried_object_id() ) ) {
		global $wp_query;
		$wp_query->set_404();
		status_header( 404 );
		nocache_headers();
	}
}

/* ============ 5. Detalles en páginas de productor y de cultura ============ */
/*
 * Añade datos estructurados al contenido de la vista individual (solo en el bucle principal):
 * productor -> aviso si es de demostración, oficio, zona y productos asociados (hasta 12);
 * contenido cultural -> fuente, autoría y fecha de consulta.
 */
add_filter( 'the_content', 'tv_append_details' );
function tv_append_details( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$id = get_the_ID();

	if ( 'tv_productor' === get_post_type( $id ) ) {
		$pre = '';
		if ( '1' === get_post_meta( $id, '_tv_demo', true ) ) {
			$pre = '<div class="tv-aviso" role="note"><strong>Perfil de demostración (ficticio):</strong> este productor no existe. Se usa solo para probar la plataforma y será reemplazado por productores reales con autorización.</div>';
		}
		$html   = '<ul class="tv-datos">';
		$oficio = get_post_meta( $id, '_tv_oficio', true );
		$zona   = get_post_meta( $id, '_tv_zona', true );
		if ( $oficio ) {
			$html .= '<li><strong>Oficio:</strong> ' . esc_html( $oficio ) . '</li>';
		}
		if ( $zona ) {
			$html .= '<li><strong>Zona:</strong> ' . esc_html( $zona ) . '</li>';
		}
		$html .= '</ul>';
		$q = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 12, 'meta_key' => '_tv_productor_id', 'meta_value' => $id, 'no_found_rows' => true ) );
		if ( $q->have_posts() ) {
			$html .= '<h3>Productos de este productor</h3><ul class="tv-lista">';
			while ( $q->have_posts() ) {
				$q->the_post();
				$html .= '<li><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		wp_reset_postdata();
		return $pre . $content . $html;
	}

	if ( 'tv_cultura' === get_post_type( $id ) ) {
		$html  = '<div class="tv-fuente"><p><strong>Fuente:</strong> ' . esc_html( get_post_meta( $id, '_tv_fuente', true ) ) . '</p>';
		$autor = get_post_meta( $id, '_tv_autoria', true );
		$fecha = get_post_meta( $id, '_tv_fecha_consulta', true );
		if ( $autor ) {
			$html .= '<p><strong>Autoría:</strong> ' . esc_html( $autor ) . '</p>';
		}
		if ( $fecha ) {
			$html .= '<p><strong>Fecha de consulta:</strong> ' . esc_html( $fecha ) . '</p>';
		}
		return $content . $html . '</div>';
	}
	return $content;
}

/* ============ 6. Ficha de producto: "Elaborado por" y contexto cultural ============ */
function tv_product_box_front( $product_id ) {
	$html    = '';
	$prod_id = (int) get_post_meta( $product_id, '_tv_productor_id', true );
	if ( $prod_id && 'publish' === get_post_status( $prod_id ) && tv_is_visible( $prod_id ) ) {
		$html .= '<p><strong>Elaborado por:</strong> <a href="' . esc_url( get_permalink( $prod_id ) ) . '">' . esc_html( get_the_title( $prod_id ) ) . '</a></p>';
	}
	$items = '';
	foreach ( array_map( 'intval', (array) get_post_meta( $product_id, '_tv_cultura_ids', true ) ) as $cid ) {
		if ( $cid && 'publish' === get_post_status( $cid ) && tv_is_visible( $cid ) ) {
			$items .= '<li><a href="' . esc_url( get_permalink( $cid ) ) . '">' . esc_html( get_the_title( $cid ) ) . '</a> <small>(Fuente: ' . esc_html( get_post_meta( $cid, '_tv_fuente', true ) ) . ')</small></li>';
		}
	}
	if ( $items ) {
		$html .= '<p><strong>Contexto cultural:</strong></p><ul class="tv-lista">' . $items . '</ul>';
	}
	return $html ? '<div class="tv-ficha-extra">' . $html . '</div>' : '';
}

/*
 * Compatibilidad con plantillas de bloques: antepone el cuadro de productor y contexto cultural al bloque
 * woocommerce/product-details y marca $GLOBALS['tv_ficha_printed'] para que tv_classic_product_box() no lo
 * imprima por segunda vez en plantillas clásicas.
 */
add_filter( 'render_block', 'tv_render_product_block', 10, 2 );
function tv_render_product_block( $block_content, $block ) {
	if ( isset( $block['blockName'] ) && 'woocommerce/product-details' === $block['blockName'] && is_singular( 'product' ) ) {
		$GLOBALS['tv_ficha_printed'] = true;
		return tv_product_box_front( get_the_ID() ) . $block_content;
	}
	return $block_content;
}

add_action( 'woocommerce_after_single_product_summary', 'tv_classic_product_box', 5 );
function tv_classic_product_box() {
	if ( empty( $GLOBALS['tv_ficha_printed'] ) ) {
		echo tv_product_box_front( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
}

/* Imagen de reemplazo ilustrada para productos sin foto */
add_filter( 'woocommerce_placeholder_img_src', function () {
	return get_template_directory_uri() . '/assets/img/placeholder.svg';
} );

/* ============ 7. Compra simulada: nunca hay pago real ============ */

/* Solo se ofrece el método "Pago simulado" (contra entrega, renombrado). Cualquier otra pasarela queda oculta. */
add_filter( 'woocommerce_available_payment_gateways', 'tv_only_simulated_gateway' );
function tv_only_simulated_gateway( $gateways ) {
	if ( is_admin() ) {
		return $gateways;
	}
	return isset( $gateways['cod'] ) ? array( 'cod' => $gateways['cod'] ) : array();
}

function tv_proto_notice() {
	echo '<div class="tv-aviso" role="note"><strong>Prototipo académico:</strong> este pedido es de prueba y no genera ningún cobro real. No ingrese datos bancarios.</div>'; // phpcs:ignore WordPress.Security.EscapeOutput
}
add_action( 'woocommerce_before_cart', 'tv_proto_notice', 5 );
add_action( 'woocommerce_before_checkout_form', 'tv_proto_notice', 5 );

/* RF-08: el aviso debe aceptarse antes de completar el pedido de prueba. */
add_action( 'woocommerce_review_order_before_submit', 'tv_accept_field' );
function tv_accept_field() {
	woocommerce_form_field(
		'tv_acepta_prototipo',
		array(
			'type'     => 'checkbox',
			'class'    => array( 'form-row-wide' ),
			'label'    => 'Entiendo que Tierra Veleña es un prototipo académico, que este pedido es de prueba y que no se realizará ningún cobro.',
			'required' => true,
		),
		wc_get_post_data_by_key( 'tv_acepta_prototipo' )
	);
}
add_action( 'woocommerce_checkout_process', 'tv_accept_validate' );
function tv_accept_validate() {
	if ( empty( $_POST['tv_acepta_prototipo'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		wc_add_notice( 'Debe aceptar el aviso de prototipo para completar el pedido de prueba.', 'error' );
	}
}

/* ============ 8b. Formulario de contacto (sin plugins externos) ============ */
add_shortcode( 'tv_contacto', 'tv_shortcode_contacto' );
function tv_shortcode_contacto() {
	$estado = isset( $_GET['tv_envio'] ) ? sanitize_key( wp_unslash( $_GET['tv_envio'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$out    = '';
	if ( 'ok' === $estado ) {
		$out .= '<div class="tv-ok" role="status">Gracias. Su mensaje fue enviado al equipo del proyecto.</div>';
	} elseif ( 'error' === $estado ) {
		$out .= '<div class="tv-error" role="alert">No se pudo enviar el mensaje. Revise que todos los campos estén completos e inténtelo de nuevo.</div>';
	}
	$out .= '<form class="tv-form" method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	$out .= '<input type="hidden" name="action" value="tv_contacto">';
	$out .= wp_nonce_field( 'tv_contacto', 'tv_contacto_nonce', true, false );
	$out .= '<p><label for="tv-c-nombre">Nombre</label><br><input id="tv-c-nombre" type="text" name="tv_nombre" required autocomplete="name"></p>';
	$out .= '<p><label for="tv-c-correo">Correo electrónico</label><br><input id="tv-c-correo" type="email" name="tv_correo" required autocomplete="email"></p>';
	$out .= '<p><label for="tv-c-msg">Mensaje</label><br><textarea id="tv-c-msg" name="tv_mensaje" required></textarea></p>';
	$out .= '<p class="tv-trampa" aria-hidden="true"><label>No llenar este campo<input type="text" name="tv_web" tabindex="-1" autocomplete="off"></label></p>';
	$out .= '<p><label><input type="checkbox" name="tv_acepta" value="1" required> Autorizo el tratamiento de mis datos personales solo para responder este mensaje (Ley 1581 de 2012).</label></p>';
	$out .= '<p><button class="tv-btn tv-btn--verde" type="submit">Enviar mensaje</button></p></form>';
	return $out;
}

/*
 * Procesa el formulario de contacto: verifica el nonce, descarta envíos con el campo trampa (tv_web) relleno,
 * sanitiza y valida nombre, correo, mensaje y consentimiento, envía el mensaje con wp_mail() al correo del
 * administrador y redirige a la página de origen con tv_envio=ok o tv_envio=error.
 */
add_action( 'admin_post_nopriv_tv_contacto', 'tv_handle_contacto' );
add_action( 'admin_post_tv_contacto', 'tv_handle_contacto' );
function tv_handle_contacto() {
	$volver = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$volver = remove_query_arg( 'tv_envio', $volver );
	$nonce  = isset( $_POST['tv_contacto_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_contacto_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'tv_contacto' ) || ! empty( $_POST['tv_web'] ) ) {
		wp_safe_redirect( add_query_arg( 'tv_envio', 'error', $volver ) );
		exit;
	}
	$nombre  = isset( $_POST['tv_nombre'] ) ? sanitize_text_field( wp_unslash( $_POST['tv_nombre'] ) ) : '';
	$correo  = isset( $_POST['tv_correo'] ) ? sanitize_email( wp_unslash( $_POST['tv_correo'] ) ) : '';
	$mensaje = isset( $_POST['tv_mensaje'] ) ? sanitize_textarea_field( wp_unslash( $_POST['tv_mensaje'] ) ) : '';
	if ( '' === $nombre || ! is_email( $correo ) || '' === $mensaje || empty( $_POST['tv_acepta'] ) ) {
		wp_safe_redirect( add_query_arg( 'tv_envio', 'error', $volver ) );
		exit;
	}
	$cuerpo  = "Mensaje recibido desde el formulario de contacto de Tierra Veleña.\n\nNombre: " . $nombre . "\nCorreo: " . $correo . "\n\n" . $mensaje . "\n";
	$headers = array( 'Reply-To: ' . $nombre . ' <' . $correo . '>' );
	$enviado = wp_mail( get_option( 'admin_email' ), 'Contacto Tierra Veleña: ' . $nombre, $cuerpo, $headers );
	wp_safe_redirect( add_query_arg( 'tv_envio', $enviado ? 'ok' : 'error', $volver ) );
	exit;
}

/* ============ 8. Shortcodes: productores, cultura y buscador ============ */
add_shortcode( 'tv_productores', 'tv_shortcode_productores' );
function tv_shortcode_productores() {
	$q = new WP_Query( array( 'post_type' => 'tv_productor', 'posts_per_page' => 24, 'meta_query' => array( array( 'key' => '_tv_autorizado', 'value' => '1' ) ), 'no_found_rows' => true ) );
	if ( ! $q->have_posts() ) {
		return '<p>Pronto presentaremos a nuestros productores.</p>';
	}
	$out = '<div class="tv-grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$out .= '<article class="tv-card">';
		if ( has_post_thumbnail() ) {
			$out .= '<a href="' . esc_url( get_permalink() ) . '">' . get_the_post_thumbnail( null, 'medium' ) . '</a>';
		}
		$out .= '<h3><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
		$oficio = get_post_meta( get_the_ID(), '_tv_oficio', true );
		if ( $oficio ) {
			$out .= '<p>' . esc_html( $oficio ) . '</p>';
		}
		$out .= '</article>';
	}
	wp_reset_postdata();
	return $out . '</div>';
}

add_shortcode( 'tv_cultura', 'tv_shortcode_cultura' );
function tv_shortcode_cultura() {
	$q = new WP_Query( array( 'post_type' => 'tv_cultura', 'posts_per_page' => 24, 'meta_query' => array( array( 'key' => '_tv_fuente', 'value' => '', 'compare' => '!=' ) ), 'no_found_rows' => true ) );
	if ( ! $q->have_posts() ) {
		return '<p>Pronto publicaremos contenidos culturales.</p>';
	}
	$out = '<div class="tv-grid">';
	while ( $q->have_posts() ) {
		$q->the_post();
		$out .= '<article class="tv-card"><h3><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h3>';
		$out .= '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ? get_the_excerpt() : get_the_content() ), 30 ) ) . '</p>';
		$out .= '<p><small>Fuente: ' . esc_html( get_post_meta( get_the_ID(), '_tv_fuente', true ) ) . '</small></p></article>';
	}
	wp_reset_postdata();
	return $out . '</div>';
}

add_shortcode( 'tv_buscador', 'tv_shortcode_buscador' );
function tv_shortcode_buscador() {
	$cur_s    = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
	$cur_cat  = isset( $_GET['product_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['product_cat'] ) ) : '';
	$cur_prod = isset( $_GET['tv_productor'] ) ? absint( $_GET['tv_productor'] ) : 0;
	$cats     = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) : array();
	if ( is_wp_error( $cats ) ) {
		$cats = array();
	}
	$prods = get_posts( array( 'post_type' => 'tv_productor', 'numberposts' => -1, 'meta_key' => '_tv_autorizado', 'meta_value' => '1', 'orderby' => 'title', 'order' => 'ASC' ) );

	$out  = '<form class="tv-buscador" role="search" method="get" action="' . esc_url( home_url( '/' ) ) . '" aria-label="Buscar productos">';
	$out .= '<input type="hidden" name="post_type" value="product">';
	$out .= '<input type="search" name="s" value="' . esc_attr( $cur_s ) . '" placeholder="Buscar productos…" aria-label="Buscar productos">';
	$out .= '<select name="product_cat" aria-label="Categoría"><option value="">Todas las categorías</option>';
	foreach ( $cats as $c ) {
		if ( in_array( $c->slug, array( 'uncategorized', 'sin-categorizar' ), true ) ) {
			continue;
		}
		$out .= '<option value="' . esc_attr( $c->slug ) . '" ' . selected( $cur_cat, $c->slug, false ) . '>' . esc_html( $c->name ) . '</option>';
	}
	$out .= '</select>';
	$out .= '<select name="tv_productor" aria-label="Productor"><option value="">Todos los productores</option>';
	foreach ( $prods as $p ) {
		$out .= '<option value="' . (int) $p->ID . '" ' . selected( $cur_prod, $p->ID, false ) . '>' . esc_html( $p->post_title ) . '</option>';
	}
	$out .= '</select><button type="submit" class="tv-btn tv-btn--verde">Buscar</button></form>';
	return $out;
}

/* ============ 9. Panel "Tierra Veleña": asistente de configuración ============ */
add_action( 'after_switch_theme', 'tv_activate' );
function tv_activate() {
	tv_register_types();
	flush_rewrite_rules();
}

add_action( 'admin_menu', 'tv_admin_menu' );
function tv_admin_menu() {
	add_menu_page( 'Tierra Veleña', 'Tierra Veleña', 'manage_options', 'tierra-velena', 'tv_admin_page', 'dashicons-store', 3 );
}

function tv_form( $action, $label, $class = 'button button-primary', $confirm = '' ) {
	$out  = '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" style="display:inline-block;margin:0 8px 8px 0">';
	$out .= wp_nonce_field( $action, '_wpnonce', true, false );
	$out .= '<input type="hidden" name="action" value="' . esc_attr( $action ) . '">';
	$js   = $confirm ? ' onclick="return confirm(\'' . esc_js( $confirm ) . '\');"' : '';
	$out .= '<button class="' . esc_attr( $class ) . '" type="submit"' . $js . '>' . esc_html( $label ) . '</button></form>';
	return $out;
}

/* Exige el permiso manage_options y valida el nonce de la acción del asistente. */
function tv_guard( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Sin permisos.' );
	}
	check_admin_referer( $action );
}

function tv_done( $msg ) {
	wp_safe_redirect( admin_url( 'admin.php?page=tierra-velena&tv_msg=' . rawurlencode( $msg ) ) );
	exit;
}

/* Páginas que gestiona Tierra Veleña: slug => título y contenido. */
function tv_managed_pages() {
	$ayuda  = '<h2>Alcance del prototipo</h2><p>Tierra Veleña es un prototipo académico del proyecto de grado de Ingeniería de Sistemas de la UNAD. No hay operación comercial: los pedidos son de prueba.</p>';
	$ayuda .= '<h2>Pago simulado</h2><p>El proceso de compra termina en un pedido de prueba. No se cobra, no se procesan pagos reales y no se deben ingresar datos bancarios.</p>';
	$ayuda .= '<h2>Privacidad y autorización</h2><p>Los perfiles, historias y fotografías de los productores solo se publican con su autorización específica, conforme a la Ley 1581 de 2012 sobre protección de datos personales.</p>';
	$ayuda .= '<h2>Accesibilidad</h2><p>El sitio se revisa con referencia a las pautas WCAG 2.2. Las herramientas automáticas no certifican el cumplimiento total; si encuentra una barrera, repórtela mediante la página de contacto.</p>';
	$ayuda .= '<h2>Contenido cultural</h2><p>Cada contenido cultural muestra su fuente. La plataforma no sustituye los mecanismos institucionales de protección del patrimonio.</p>';

	$velez  = '<p>Vélez, en el departamento de Santander (Colombia), tiene una identidad cultural estrechamente vinculada con sus manifestaciones folclóricas, sus prácticas artesanales y sus actividades productivas tradicionales.</p>';
	$velez .= '<h2>Patrimonio cultural inmaterial</h2><p>El Congreso de la República declaró patrimonio cultural inmaterial de la Nación el Folclore Veleño, el Festival Nacional de la Guabina y el Tiple, el Desfile de las Flores y la Parranda Veleña (Ley 1602 de 2012).</p>';
	$velez .= '<h2>Productos y expresiones</h2><p>Entre los productos y expresiones asociados al territorio se encuentran la indumentaria tradicional, la fabricación de instrumentos musicales folclóricos y el Bocadillo Veleño, protegido mediante Denominación de Origen (Resolución 35076 de 2017 de la Superintendencia de Industria y Comercio).</p>';
	$velez .= '<h2>Fuentes</h2><ul><li>Congreso de Colombia. (2012). Ley 1602 de 2012.</li><li>Superintendencia de Industria y Comercio. (2017). Resolución 35076 del 15 de junio de 2017.</li></ul>';

	return array(
		'nuestros-productores' => array( 'title' => 'Productores', 'content' => '<p>Conozca a las personas que elaboran los productos de Tierra Veleña. Solo se publican perfiles con autorización de cada productor.</p>[tv_productores]' ),
		'cultura-velena'       => array( 'title' => 'Cultura y tradición', 'content' => '<p>Contenidos sobre la tradición y el patrimonio de Vélez, siempre con su fuente identificable.</p>[tv_cultura]' ),
		'conoce-velez'         => array( 'title' => 'Conoce Vélez', 'content' => $velez ),
		'contacto'             => array( 'title' => 'Contacto', 'content' => '<p>Escriba al equipo del proyecto. Su mensaje se envía al correo del administrador del sitio.</p>[tv_contacto]' ),
		'ayuda-y-avisos'       => array( 'title' => 'Ayuda y avisos', 'content' => $ayuda ),
	);
}

/* Crea una página SOLO si no existe (nunca sobrescribe una existente). */
function tv_create_page( $slug, $title, $content ) {
	$id = wp_insert_post( wp_slash( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug, 'post_content' => $content ) ) );
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/*
 * Localiza la página «¿Quiénes somos?» ya publicada: primero por los slugs quienes-somos y sample-page
 * (WordPress crea esa página con la dirección /sample-page/) y, si no, por título entre todas las
 * páginas publicadas. Devuelve su ID o 0 si no existe.
 */
function tv_find_quienes() {
	foreach ( array( 'quienes-somos', 'sample-page' ) as $slug ) {
		$p = get_page_by_path( $slug );
		if ( $p && 'publish' === $p->post_status && preg_match( '/qui[eé]nes\s+somos/iu', $p->post_title ) ) {
			return (int) $p->ID;
		}
	}
	foreach ( get_pages( array( 'post_status' => 'publish' ) ) as $p ) {
		if ( preg_match( '/qui[eé]nes\s+somos/iu', $p->post_title ) ) {
			return (int) $p->ID;
		}
	}
	return 0;
}

/* Texto base de «¿Quiénes somos?» (sin fotos), usado solo si la página no existe en el sitio. */
function tv_quienes_contenido() {
	$f = get_template_directory() . '/inc/quienes-somos.html';
	return is_readable( $f ) ? (string) file_get_contents( $f ) : '';
}

/*
 * Crea el menú si no existe y AÑADE los enlaces que le falten (no borra ni reordena los que ya tenga).
 * Cada elemento: array( etiqueta, 'page'|'custom', id de página | URL ).
 */
function tv_build_menu( $name, $items ) {
	$menu = wp_get_nav_menu_object( $name );
	$mid  = $menu ? (int) $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $mid ) || ! $mid ) {
		return 0;
	}
	$have_ids  = array();
	$have_urls = array();
	foreach ( (array) wp_get_nav_menu_items( $mid ) as $it ) {
		if ( 'post_type' === $it->type ) {
			$have_ids[] = (int) $it->object_id;
		} else {
			$have_urls[] = untrailingslashit( $it->url );
		}
	}
	$pos = count( $have_ids ) + count( $have_urls );
	foreach ( $items as $it ) {
		if ( empty( $it[2] ) ) {
			continue;
		}
		if ( 'page' === $it[1] ) {
			if ( in_array( (int) $it[2], $have_ids, true ) ) {
				continue;
			}
			$args = array(
				'menu-item-title'     => $it[0],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => (int) $it[2],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			);
		} else {
			if ( in_array( untrailingslashit( $it[2] ), $have_urls, true ) ) {
				continue;
			}
			$args = array(
				'menu-item-title'  => $it[0],
				'menu-item-url'    => $it[2],
				'menu-item-type'   => 'custom',
				'menu-item-status' => 'publish',
			);
		}
		$args['menu-item-position'] = ++$pos;
		wp_update_nav_menu_item( $mid, 0, $args );
	}
	return (int) $mid;
}

/* Arma (o completa) el menú principal y el del pie con las páginas que existan, y los asigna al tema. */
function tv_refresh_menus() {
	$pid = function ( $slug ) {
		$p = get_page_by_path( $slug );
		return ( $p && 'publish' === $p->post_status ) ? (int) $p->ID : 0;
	};
	$front   = ( 'page' === get_option( 'show_on_front' ) ) ? (int) get_option( 'page_on_front' ) : 0;
	$quienes = tv_find_quienes();
	$shop    = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	$cart    = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'cart' ) : 0;

	$items = array();
	if ( $front ) {
		$items[] = array( 'Inicio', 'page', $front );
	} else {
		$items[] = array( 'Inicio', 'custom', home_url( '/' ) );
	}
	if ( $quienes && $quienes === $front ) {
		$items[] = array( '¿Quiénes somos?', 'custom', home_url( '/#quienes-somos' ) ); /* ancla dentro de la portada */
	} elseif ( $quienes ) {
		$items[] = array( '¿Quiénes somos?', 'page', $quienes );
	}
	$items[] = array( 'Galería', 'custom', home_url( '/#galeria' ) );
	$items[] = array( 'Tienda', 'page', $shop );
	$items[] = array( 'Productores', 'page', $pid( 'nuestros-productores' ) );
	$items[] = array( 'Cultura y tradición', 'page', $pid( 'cultura-velena' ) );
	$items[] = array( 'Vélez', 'page', $pid( 'conoce-velez' ) );
	$items[] = array( 'Contacto', 'page', $pid( 'contacto' ) );
	$main    = tv_build_menu( 'Menú principal Tierra Veleña', $items );
	$foot    = tv_build_menu(
		'Pie de página Tierra Veleña',
		array(
			array( 'Ayuda y avisos', 'page', $pid( 'ayuda-y-avisos' ) ),
			array( 'Contacto', 'page', $pid( 'contacto' ) ),
			array( 'Carrito', 'page', $cart ),
		)
	);
	$locs = get_theme_mod( 'nav_menu_locations' );
	$locs = is_array( $locs ) ? $locs : array();
	if ( $main ) {
		$locs['primary'] = $main;
	}
	if ( $foot ) {
		$locs['footer'] = $foot;
	}
	set_theme_mod( 'nav_menu_locations', $locs );
}

/* Crea un contenido identificado por la clave _tv_demo_key, o devuelve el existente: la operación es idempotente. */
function tv_keyed_post( $key, $args, $meta = array() ) {
	$found = get_posts( array( 'post_type' => 'any', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_tv_demo_key', 'meta_value' => $key, 'fields' => 'ids' ) );
	if ( $found ) {
		return (int) $found[0];
	}
	$args['post_status'] = 'publish';
	$id                  = wp_insert_post( wp_slash( $args ), true );
	if ( is_wp_error( $id ) ) {
		return 0;
	}
	update_post_meta( $id, '_tv_demo_key', $key );
	foreach ( $meta as $k => $v ) {
		update_post_meta( $id, $k, $v );
	}
	return (int) $id;
}

function tv_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$msgs = array(
		'store'      => 'Tienda preparada: pesos colombianos, impuestos de ejemplo desactivados y pago simulado activado.',
		'home'       => '«¿Quiénes somos?» es ahora la página de inicio. La tienda sigue en su propia página y el menú quedó armado. Abra la dirección principal del sitio para comprobarlo.',
		'home_new'   => 'No se encontró la página «¿Quiénes somos?»: se creó con el texto base (sin fotos) y quedó como página de inicio. Agregue las fotos desde Páginas > Editar.',
		'home_error' => 'No se pudo crear la página «¿Quiénes somos?». No se cambió nada.',
		'pages'      => 'Páginas que faltaban creadas (las que ya existían no se tocaron), contenido cultural creado y menús completados.',
		'demo'       => 'Datos de demostración cargados (productores y productos ficticios, marcados como tales).',
		'undo'       => 'Datos de demostración eliminados.',
	);
	$msg  = isset( $_GET['tv_msg'] ) ? sanitize_key( wp_unslash( $_GET['tv_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap"><h1>Tierra Veleña</h1>';
	if ( isset( $msgs[ $msg ] ) ) {
		echo '<div class="notice notice-success"><p>' . esc_html( $msgs[ $msg ] ) . '</p></div>';
	}

	$ok  = '<span style="color:#1d7a34;font-weight:700">&#10003; Listo</span>';
	$no  = '<span style="color:#b3261e;font-weight:700">&#10007; Pendiente</span>';
	$wc  = class_exists( 'WooCommerce' );
	$th  = ( 'tierra-velena' === get_stylesheet() );
	$fp  = ( 'page' === get_option( 'show_on_front' ) ) ? (int) get_option( 'page_on_front' ) : 0;
	$qid = tv_find_quienes();
	$shp = ( $wc && function_exists( 'wc_get_page_id' ) ) ? (int) wc_get_page_id( 'shop' ) : 0;
	$loc = get_nav_menu_locations();
	echo '<h2>Estado</h2><table class="widefat striped" style="max-width:640px"><tbody>';
	echo '<tr><td>WooCommerce instalado y activo</td><td>' . ( $wc ? $ok : $no ) . '</td></tr>';
	echo '<tr><td>Tema "Tierra Veleña" activado</td><td>' . ( $th ? $ok : $no ) . '</td></tr>';
	echo '<tr><td>Página «¿Quiénes somos?» encontrada en el sitio</td><td>' . ( $qid ? $ok : $no ) . '</td></tr>';
	echo '<tr><td>«¿Quiénes somos?» es la página de inicio</td><td>' . ( ( $qid && $fp === $qid ) ? $ok : $no ) . '</td></tr>';
	echo '<tr><td>La tienda es una página independiente (no es la portada)</td><td>' . ( ( $shp > 0 && $shp !== $fp ) ? $ok : $no ) . '</td></tr>';
	echo '<tr><td>Menú principal asignado</td><td>' . ( ! empty( $loc['primary'] ) ? $ok : $no ) . '</td></tr>';
	echo '</tbody></table>';
	if ( ! $wc || ! $th ) {
		echo '<p><strong>Antes de seguir:</strong> instale y active WooCommerce y active el tema Tierra Veleña (Apariencia &gt; Temas).</p>';
	}

	echo '<h2>Paso 1. Preparar la tienda</h2><p>Pone la moneda en pesos colombianos (sin decimales), desactiva los impuestos de ejemplo, activa el método "Pago simulado (prototipo)" y desactiva transferencia y cheque, de modo que no exista ningún pago real.</p>';
	echo tv_form( 'tv_setup_store', 'Preparar la tienda' ); // phpcs:ignore WordPress.Security.EscapeOutput

	echo '<h2>Paso 2. Dejar «¿Quiénes somos?» como página de inicio</h2><p>Busca la página «¿Quiénes somos?» que ya existe en el sitio (normalmente tiene la dirección <code>/sample-page/</code>) y la pone como <strong>página de inicio</strong>. <strong>No borra ni reemplaza nada:</strong> la tienda sigue en su propia página, el texto y las fotos de «¿Quiénes somos?» se conservan y se siguen editando en <em>Páginas</em>. Cambios que sí hace: (1) la dirección de esa página pasa de <code>/sample-page/</code> a <code>/quienes-somos/</code> (la dirección <code>/sample-page/</code> redirige sola); (2) el botón «inicio a MI TIENDA» apuntaba a la portada y ahora apunta a la tienda (el contenido de la página queda guardado como copia en el campo personalizado <code>_tv_backup_content</code>); (3) arma el menú: Inicio, ¿Quiénes somos?, Tienda y las demás secciones que existan. Si la página no existiera, se crea con el texto base. Se puede pulsar más de una vez.</p>';
	echo tv_form( 'tv_setup_home', 'Dejar «¿Quiénes somos?» como inicio' ); // phpcs:ignore WordPress.Security.EscapeOutput

	echo '<h2>Paso 3. Crear las páginas que falten y el contenido cultural</h2><p>Crea Productores, Cultura y tradición, Conoce Vélez, Contacto y Ayuda y avisos <strong>solo si no existen</strong> (las que ya existen no se tocan), crea 4 contenidos culturales con su fuente y completa el menú. No modifica el carrito ni el pago.</p>';
	echo tv_form( 'tv_setup_pages', 'Crear páginas que falten' ); // phpcs:ignore WordPress.Security.EscapeOutput

	echo '<h2>Paso 4 (opcional). Datos de demostración</h2><p>Crea 3 productores y 3 productos <strong>ficticios</strong>, marcados como tales, solo para probar catálogo, carrito y compra de prueba. Cuando tenga productores reales, elimínelos con el segundo botón (solo borra lo que este paso creó).</p>';
	echo tv_form( 'tv_load_demo', 'Cargar datos de demostración' ); // phpcs:ignore WordPress.Security.EscapeOutput
	echo tv_form( 'tv_remove_demo', 'Eliminar datos de demostración', 'button', 'Se eliminarán únicamente los productores y productos de demostración. ¿Continuar?' ); // phpcs:ignore WordPress.Security.EscapeOutput

	/* Páginas ajenas al tema (se excluyen las gestionadas, las de WooCommerce y quienes-somos/sample-page): solo se listan para revisión manual. */
	$gest = array_keys( tv_managed_pages() );
	$gest[] = 'quienes-somos';
	$gest[] = 'sample-page';
	$excl = array();
	if ( $wc ) {
		foreach ( array( 'shop', 'cart', 'checkout', 'myaccount', 'terms' ) as $k ) {
			$excl[] = (int) wc_get_page_id( $k );
		}
	}
	$otras = array();
	foreach ( get_pages( array( 'post_status' => 'publish,draft,private' ) ) as $p ) {
		if ( in_array( $p->post_name, $gest, true ) || in_array( (int) $p->ID, $excl, true ) ) {
			continue;
		}
		$otras[] = $p;
	}
	echo '<h2>Otras páginas del sitio</h2>';
	if ( $otras ) {
		echo '<p>Estas páginas no pertenecen a Tierra Veleña. Revíselas y, si no las necesita, envíelas a la papelera (el asistente no las toca).</p><ul style="list-style:disc;padding-left:20px">';
		foreach ( $otras as $p ) {
			echo '<li><a href="' . esc_url( get_edit_post_link( $p->ID ) ) . '">' . esc_html( $p->post_title ? $p->post_title : '(sin título)' ) . '</a> (' . esc_html( $p->post_status ) . ')</li>';
		}
		echo '</ul>';
	} else {
		echo '<p>No hay otras páginas.</p>';
	}
	echo '</div>';
}

/*
 * Paso 1. Configura la moneda (COP, sin decimales, separadores colombianos), desactiva el cálculo de impuestos,
 * habilita la pasarela "cod" como «Pago simulado», desactiva bacs, cheque y paypal, y crea las categorías base.
 */
add_action( 'admin_post_tv_setup_store', 'tv_do_setup_store' );
function tv_do_setup_store() {
	tv_guard( 'tv_setup_store' );
	update_option( 'woocommerce_currency', 'COP' );
	update_option( 'woocommerce_currency_pos', 'left' );
	update_option( 'woocommerce_price_num_decimals', '0' );
	update_option( 'woocommerce_price_thousand_sep', '.' );
	update_option( 'woocommerce_price_decimal_sep', ',' );
	update_option( 'woocommerce_calc_taxes', 'no' );
	update_option(
		'woocommerce_cod_settings',
		array(
			'enabled'            => 'yes',
			'title'              => 'Pago simulado (prototipo, sin cobro real)',
			'description'        => 'Pedido de prueba: no se cobra nada ni se piden datos bancarios.',
			'instructions'       => 'Gracias. Este es un pedido de prueba del prototipo académico; no se realizó ningún cobro.',
			'enable_for_methods' => array(),
			'enable_for_virtual' => 'yes',
		)
	);
	foreach ( array( 'bacs', 'cheque', 'paypal' ) as $gw ) {
		$opt = get_option( 'woocommerce_' . $gw . '_settings', array() );
		if ( ! is_array( $opt ) ) {
			$opt = array();
		}
		$opt['enabled'] = 'no';
		update_option( 'woocommerce_' . $gw . '_settings', $opt );
	}
	tv_create_categories();
	tv_done( 'store' );
}

add_action( 'admin_post_tv_setup_home', 'tv_do_setup_home' );
function tv_do_setup_home() {
	tv_guard( 'tv_setup_home' );
	tv_done( tv_apply_home() );
}

/*
 * Paso 2. Localiza la página «¿Quiénes somos?» o, si no existe, la crea desde inc/quienes-somos.html;
 * la establece como página de inicio y reconstruye los menús. Devuelve la clave del mensaje que muestra el panel
 * (home, home_new o home_error).
 */
function tv_apply_home() {
	$creada = false;
	$id     = tv_find_quienes();
	if ( ! $id ) {
		$texto = tv_quienes_contenido();
		$id    = $texto ? tv_create_page( 'quienes-somos', '¿Quiénes somos?', $texto ) : 0;
		if ( ! $id ) {
			return 'home_error';
		}
		update_post_meta( $id, '_tv_origen', 'creada-desde-el-texto-base' );
		$creada = true;
	} else {
		$page    = get_post( $id );
		$content = $page->post_content;
		$shop    = tvt_shop_url();
		/* Reapunta el botón «inicio a MI TIENDA» a la tienda (la portada pasa a ser esta página) y guarda una copia del contenido en el meta _tv_backup_content. */
		if ( $shop && false !== strpos( $content, 'inicio a MI TIENDA' ) ) {
			$nuevo = preg_replace_callback(
				'#(<a class="wp-block-button__link[^"]*"[^>]*href=")[^"]*("[^>]*>)inicio a MI TIENDA(</a>)#u',
				function ( $m ) use ( $shop ) {
					return $m[1] . esc_url( $shop ) . $m[2] . 'Ir a la tienda' . $m[3];
				},
				$content,
				1
			);
			if ( is_string( $nuevo ) && $nuevo !== $content ) {
				update_post_meta( $id, '_tv_backup_content', $content );
				wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $nuevo ) ) );
			}
		}
		/* Cambia el slug sample-page por quienes-somos si este último está libre; WordPress redirige /sample-page/ a la nueva dirección. */
		if ( 'sample-page' === $page->post_name && ! get_page_by_path( 'quienes-somos' ) ) {
			wp_update_post( wp_slash( array( 'ID' => $id, 'post_name' => 'quienes-somos' ) ) );
		}
	}
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $id );
	/* La tienda no se modifica; únicamente se renombra su título si era «Catálogo». */
	if ( function_exists( 'wc_get_page_id' ) ) {
		$shop_id = (int) wc_get_page_id( 'shop' );
		if ( $shop_id > 0 && 'Catálogo' === get_the_title( $shop_id ) ) {
			wp_update_post( wp_slash( array( 'ID' => $shop_id, 'post_title' => 'Tienda' ) ) );
		}
	}
	if ( ! get_option( 'blogdescription' ) ) {
		update_option( 'blogdescription', 'Productos artesanales y tradicionales de Vélez, Santander' );
	}
	tv_refresh_menus();
	return $creada ? 'home_new' : 'home';
}

add_action( 'admin_post_tv_setup_pages', 'tv_do_setup_pages' );
function tv_do_setup_pages() {
	tv_guard( 'tv_setup_pages' );
	foreach ( tv_managed_pages() as $slug => $d ) {
		if ( ! get_page_by_path( $slug ) ) {
			tv_create_page( $slug, $d['title'], $d['content'] );
		}
	}
	tv_create_categories();
	/* Contenido cultural base con su fuente normativa; cada entrada se crea solo si no existe (clave _tv_demo_key). */
	$base = array(
		'cult_folclore'  => array( 'Folclore Veleño, patrimonio cultural inmaterial de la Nación', 'El Congreso de la República declaró patrimonio cultural inmaterial de la Nación el Folclore Veleño, el Festival Nacional de la Guabina y el Tiple, el Desfile de las Flores y la Parranda Veleña.', 'Ley 1602 de 2012, Congreso de Colombia' ),
		'cult_bocadillo' => array( 'Bocadillo Veleño y su Denominación de Origen', 'La Superintendencia de Industria y Comercio informa que el Bocadillo Veleño está protegido mediante la Resolución 35076 del 15 de junio de 2017, que establece una zona geográfica delimitada que comprende, entre otros municipios, a Vélez. Cualquier uso comercial del nombre debe respetar las condiciones de protección.', 'Resolución 35076 de 2017, Superintendencia de Industria y Comercio (SIC)' ),
		'cult_instrumentos' => array( 'Instrumentos del folclor veleño', 'En los conjuntos folclóricos de la provincia de Vélez se combinan instrumentos de cuerda, como el tiple, el requinto y la guitarra, con instrumentos de percusión y raspado, como el chucho, el alfandoque, la carraca, la guacharaca, el quiribillo y la esterilla, y con la zambumbia, de sonido grave. Otros instrumentos asociados a la guabina y a la música andina son la bandola, las cucharas de madera y la flauta de caña. Muchos de ellos los elaboran los propios músicos y artesanos de la región: la esterilla se arma con cañas amarradas con cabuya y se toca frotándola; el chucho se hace con media totuma que contiene semillas y se cubre con tela; y la carraca puede elaborarse con la quijada de un burro. Las ilustraciones del sitio son representativas y no reproducen un modelo específico.', 'Vanguardia (12 de junio de 2024), Los sonidos del folclor en manos de Israel Atuesta; Cáceres, S. (s. f.), sitio sobre instrumentos del folclor veleño (sites.google.com/view/soniacaceresmrp); Observatorio de Cultura de la Universidad de los Andes (OPCA), Festival Nacional de la Guabina y el Tiple; Ministerio de Cultura de Colombia, set de iniciación Andino Centro Oriente; Wikipedia, Guabina', 'Tierra Veleña, a partir de las fuentes citadas (por verificar con el tutor antes de la entrega final)', '2026-11-28' ),
		'cult_oficios'   => array( 'Marco legal de los oficios artesanales', 'La Ley 2184 de 2022 establece el régimen jurídico para el fortalecimiento y la sostenibilidad de los oficios artísticos, artesanales y del patrimonio cultural.', 'Ley 2184 de 2022, Congreso de la República de Colombia' ),
	);
	foreach ( $base as $key => $d ) {
		tv_keyed_post(
			$key,
			array( 'post_type' => 'tv_cultura', 'post_title' => $d[0], 'post_content' => '<p>' . $d[1] . '</p>', 'post_excerpt' => $d[1] ),
			array( '_tv_fuente' => $d[2], '_tv_autoria' => isset( $d[3] ) ? $d[3] : 'Tierra Veleña, a partir del texto de la norma citada', '_tv_fecha_consulta' => isset( $d[4] ) ? $d[4] : '' )
		);
	}
	tv_refresh_menus();
	flush_rewrite_rules();
	tv_done( 'pages' );
}

/* Paso 4 (opcional). Crea 3 productores y 3 productos ficticios, marcados con _tv_demo = 1 para poder eliminarlos después. */
add_action( 'admin_post_tv_load_demo', 'tv_do_load_demo' );
function tv_do_load_demo() {
	tv_guard( 'tv_load_demo' );
	tv_create_categories();
	$nota = '<p>Perfil de demostración. Este productor es ficticio y se usa solo para probar la plataforma. Será reemplazado por productores reales que autoricen su publicación.</p>';
	$prod = array();
	$defs = array(
		'tejidos' => array( 'Taller de Tejidos Ejemplo (ficticio)', 'Tejeduría y fibras naturales (ejemplo)' ),
		'costura' => array( 'Costurera Ejemplo (ficticio)', 'Confección de faldas y trajes típicos (ejemplo)' ),
		'dulces'  => array( 'Dulcería Ejemplo (ficticio)', 'Dulces tradicionales (ejemplo)' ),
	);
	foreach ( $defs as $k => $d ) {
		$prod[ $k ] = tv_keyed_post( 'prod_' . $k, array( 'post_type' => 'tv_productor', 'post_title' => $d[0], 'post_content' => $nota, 'post_excerpt' => $d[1] ), array( '_tv_oficio' => $d[1], '_tv_zona' => 'Vélez, Santander (ejemplo)', '_tv_autorizado' => '1', '_tv_demo' => '1' ) );
	}
	if ( class_exists( 'WC_Product_Simple' ) ) {
		$f     = get_posts( array( 'post_type' => 'tv_cultura', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_tv_demo_key', 'meta_value' => 'cult_folclore', 'fields' => 'ids' ) );
		$folk  = $f ? (int) $f[0] : 0;
		$items = array(
			'falda'  => array( 'Falda tradicional de ejemplo (demostración)', 'Faldas', 85000, 'costura' ),
			'trajem' => array( 'Traje típico de ejemplo, mujer (demostración)', 'Trajes típicos', 180000, 'costura' ),
			'trajeh' => array( 'Traje típico de ejemplo, hombre (demostración)', 'Trajes típicos', 150000, 'costura' ),
		);
		foreach ( $items as $k => $it ) {
			$exists = get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'numberposts' => 1, 'meta_key' => '_tv_demo_key', 'meta_value' => 'wc_' . $k, 'fields' => 'ids' ) );
			if ( $exists ) {
				continue;
			}
			$p = new WC_Product_Simple();
			$p->set_name( $it[0] );
			$p->set_status( 'publish' );
			$p->set_catalog_visibility( 'visible' );
			$p->set_regular_price( (string) $it[2] );
			$p->set_short_description( 'Producto de demostración para probar el catálogo. No está a la venta; el precio y la imagen son de ejemplo.' );
			$p->set_description( 'Producto de demostración creado para validar el catálogo, la ficha de producto, el carrito y el pedido de prueba del prototipo.' );
			$term = get_term_by( 'name', $it[1], 'product_cat' );
			if ( $term ) {
				$p->set_category_ids( array( (int) $term->term_id ) );
			}
			$p->set_manage_stock( false );
			$p->set_stock_status( 'instock' );
			$pid = $p->save();
			update_post_meta( $pid, '_tv_demo_key', 'wc_' . $k );
			update_post_meta( $pid, '_tv_demo', '1' );
			update_post_meta( $pid, '_tv_productor_id', isset( $prod[ $it[3] ] ) ? $prod[ $it[3] ] : 0 );
			update_post_meta( $pid, '_tv_cultura_ids', $folk ? array( $folk ) : array() );
		}
	}
	tv_done( 'demo' );
}

/* Elimina definitivamente solo los productores y productos marcados con _tv_demo = 1. */
add_action( 'admin_post_tv_remove_demo', 'tv_do_remove_demo' );
function tv_do_remove_demo() {
	tv_guard( 'tv_remove_demo' );
	$ids = get_posts( array( 'post_type' => array( 'tv_productor', 'product' ), 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => '_tv_demo', 'meta_value' => '1', 'fields' => 'ids' ) );
	foreach ( $ids as $id ) {
		wp_delete_post( $id, true );
	}
	tv_done( 'undo' );
}
