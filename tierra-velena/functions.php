<?php
/**
 * Tierra Veleña – funciones del tema.
 *
 * Configuración del tema, utilidades de plantilla, integración con WooCommerce,
 * banner por sección, galería de la portada y gestión de caché.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TVT_VERSION', '2.6.1' );

/* Módulo de contenido y asistente: productores, cultura, pago simulado, contacto. */
require_once get_template_directory() . '/inc/contenido.php';

/* ---------- Configuración básica ---------- */
add_action( 'after_setup_theme', 'tvt_setup' );
function tvt_setup() {
	load_theme_textdomain( 'tierra-velena', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus(
		array(
			'primary' => 'Menú principal',
			'footer'  => 'Menú del pie de página',
		)
	);
}

add_action( 'wp_enqueue_scripts', 'tvt_assets' );
function tvt_assets() {
	wp_enqueue_style( 'tierra-velena', get_stylesheet_uri(), array(), TVT_VERSION );
	wp_enqueue_script( 'tierra-velena', get_template_directory_uri() . '/assets/js/main.js', array(), TVT_VERSION, true );
}

/* ---------- Utilidades ---------- */
function tvt_img( $file ) {
	return esc_url( get_template_directory_uri() . '/assets/img/' . $file );
}

/* Devuelve la URL de una página por su "slug" o una cadena vacía si no existe (así no se dibujan botones muertos). */
function tvt_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

function tvt_has_wc() {
	return class_exists( 'WooCommerce' );
}

function tvt_shop_url() {
	return tvt_has_wc() ? wc_get_page_permalink( 'shop' ) : '';
}

function tvt_icon( $name ) {
	$attrs = 'width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"';
	$paths = array(
		'search' => '<circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/>',
		'store'  => '<path d="M3 9l1.5-5h15L21 9"/><path d="M4 9v11h16V9"/><path d="M3 9a3 3 0 0 0 6 0 3 3 0 0 0 6 0 3 3 0 0 0 6 0"/><path d="M10 20v-6h4v6"/>',
		'user'   => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/>',
		'cart'   => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M2 3h3l3 12h11l2-8H6"/>',
		'menu'   => '<path d="M4 6h16M4 12h16M4 18h16"/>',
		'close'  => '<path d="M5 5l14 14M19 5L5 19"/>',
	);
	return isset( $paths[ $name ] ) ? '<svg ' . $attrs . '>' . $paths[ $name ] . '</svg>' : '';
}

function tvt_cart_count() {
	if ( tvt_has_wc() && function_exists( 'WC' ) && WC()->cart ) {
		return (int) WC()->cart->get_cart_contents_count();
	}
	return 0;
}

/* Fragmento AJAX de WooCommerce: actualiza el contador del encabezado (span.tv-cartcount) al añadir productos, sin recargar. */
add_filter( 'woocommerce_add_to_cart_fragments', 'tvt_cart_fragment' );
function tvt_cart_fragment( $fragments ) {
	$fragments['span.tv-cartcount'] = '<span class="tv-cartcount">' . tvt_cart_count() . '</span>';
	return $fragments;
}

/* ---------- Menú de respaldo ---------- */
/* Si aún no se ha asignado un menú en el panel, se muestran solo enlaces que sí existen. */
function tvt_fallback_menu() {
	$items = array(
		'Inicio'              => home_url( '/' ),
		'¿Quiénes somos?'     => home_url( '/#quienes-somos' ),
		'Galería'             => home_url( '/#galeria' ),
		'Tienda'              => tvt_shop_url(),
		'Productores'         => tvt_page_url( 'nuestros-productores' ),
		'Cultura y tradición' => tvt_page_url( 'cultura-velena' ),
		'Vélez'               => tvt_page_url( 'conoce-velez' ),
		'Contacto'            => tvt_page_url( 'contacto' ),
	);
	echo '<ul class="tv-menu">';
	foreach ( $items as $label => $url ) {
		if ( $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
	}
	echo '</ul>';
}

function tvt_footer_fallback_menu() {
	$items = array(
		'Ayuda y avisos' => tvt_page_url( 'ayuda-y-avisos' ),
		'Contacto'       => tvt_page_url( 'contacto' ),
	);
	echo '<ul class="tv-menu">';
	foreach ( $items as $label => $url ) {
		if ( $url ) {
			echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
		}
	}
	echo '</ul>';
}

/* ---------- Tarjetas reutilizables (productores y cultura) ---------- */
function tvt_card( $post_id, $kind ) {
	$url = get_permalink( $post_id );
	echo '<article class="tv-card">';
	if ( has_post_thumbnail( $post_id ) ) {
		echo '<a class="tv-card__img" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . get_the_post_thumbnail( $post_id, 'medium_large' ) . '</a>';
	} else {
		/* Sin imagen destacada: se usa una ilustración del tema (iconos/productor.svg o iconos/montana.svg). */
		$ico = ( 'productor' === $kind ) ? 'productor' : 'montana';
		echo '<a class="tv-card__img tv-card__img--ilustracion" href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true"><img src="' . tvt_img( 'iconos/' . $ico . '.svg' ) . '" width="120" height="120" alt=""></a>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	echo '<h3 class="tv-card__t"><a href="' . esc_url( $url ) . '">' . esc_html( get_the_title( $post_id ) ) . '</a></h3>';
	if ( 'productor' === $kind ) {
		$oficio = get_post_meta( $post_id, '_tv_oficio', true );
		if ( $oficio ) {
			echo '<p>' . esc_html( $oficio ) . '</p>';
		}
		echo '<a class="tv-link" href="' . esc_url( $url ) . '">Ver perfil</a>';
	} else {
		$extracto = get_the_excerpt( $post_id );
		echo '<p>' . esc_html( wp_trim_words( wp_strip_all_tags( $extracto ), 28 ) ) . '</p>';
		$fuente = get_post_meta( $post_id, '_tv_fuente', true );
		if ( $fuente ) {
			echo '<p class="tv-card__fuente">Fuente: ' . esc_html( $fuente ) . '</p>';
		}
		echo '<a class="tv-link" href="' . esc_url( $url ) . '">Leer más</a>';
	}
	echo '</article>';
}

/* ---------- WooCommerce: estructura y catálogo ---------- */
/*
 * Sustituye el contenedor y la barra lateral predeterminados de WooCommerce por el <main> del tema
 * (tvt_wc_open / tvt_wc_close) e inserta la barra de filtros antes del listado de productos.
 */
add_action( 'init', 'tvt_wc_layout' );
function tvt_wc_layout() {
	if ( ! tvt_has_wc() ) {
		return;
	}
	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
	add_action( 'woocommerce_before_main_content', 'tvt_wc_open', 10 );
	add_action( 'woocommerce_after_main_content', 'tvt_wc_close', 10 );
	add_action( 'woocommerce_before_shop_loop', 'tvt_shop_tools', 5 );
}
function tvt_wc_open() {
	echo '<main id="contenido" class="tv-main tv-wrap" tabindex="-1">';
}
function tvt_wc_close() {
	echo '</main>';
}

add_filter( 'loop_shop_columns', function () {
	return 4;
} );

/*
 * Tamaño de imagen del catálogo. WooCommerce usa por defecto "woocommerce_thumbnail" (300 × 300, recortada al
 * centro); ese recorte se aplica al generar la miniatura y no puede revertirse con CSS. "medium_large"
 * (768 px de ancho) conserva las proporciones originales y se ve nítido en pantallas de alta densidad.
 */
add_filter( 'single_product_archive_thumbnail_size', function () {
	return 'medium_large';
} );

/* Barra de filtros del catálogo: buscador [tv_buscador] (si está registrado) y enlaces a las categorías de producto, excepto la categoría sin clasificar. */
function tvt_shop_tools() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return;
	}
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
	if ( is_wp_error( $terms ) ) {
		return;
	}
	$current = is_tax( 'product_cat' ) ? get_queried_object_id() : 0;
	echo '<div class="tv-filtros">';
	if ( shortcode_exists( 'tv_buscador' ) ) {
		echo do_shortcode( '[tv_buscador]' );
	}
	echo '<nav class="tv-chips" aria-label="Categorías de productos"><a class="tv-chip' . ( $current ? '' : ' is-activa' ) . '" href="' . esc_url( tvt_shop_url() ) . '">Todos</a>';
	foreach ( $terms as $t ) {
		if ( in_array( $t->slug, array( 'uncategorized', 'sin-categorizar' ), true ) ) {
			continue;
		}
		$link = get_term_link( $t );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		echo '<a class="tv-chip' . ( (int) $t->term_id === (int) $current ? ' is-activa' : '' ) . '" href="' . esc_url( $link ) . '">' . esc_html( $t->name ) . '</a>';
	}
	echo '</nav></div>';
}

/* ---------- Banner de cada página (fondo, guirnalda y colibrí) ---------- */
/* Devuelve la variante de color del banner según el tipo de página; se usa como sufijo de la clase tv-banner--{variante}. */
function tvt_variant() {
	if ( is_post_type_archive( 'tv_productor' ) || is_singular( 'tv_productor' ) || is_page( 'nuestros-productores' ) ) {
		return 'rosado';
	}
	if ( is_post_type_archive( 'tv_cultura' ) || is_singular( 'tv_cultura' ) || is_page( 'cultura-velena' ) ) {
		return 'cielo';
	}
	if ( is_page( 'conoce-velez' ) ) {
		return 'terracota';
	}
	if ( is_page( 'contacto' ) ) {
		return 'amarillo';
	}
	if ( tvt_has_wc() && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		return 'verde';
	}
	return 'crema';
}

function tvt_subtitle() {
	$map = array(
		'rosado'    => 'Las personas detrás de cada producto',
		'cielo'     => 'Tradición y patrimonio de Vélez, con su fuente',
		'terracota' => 'Folclore, flores y sabores de Santander',
		'amarillo'  => 'Escríbale al equipo del proyecto',
	);
	$v = tvt_variant();
	if ( 'verde' === $v && tvt_has_wc() && ( is_shop() || is_product_taxonomy() ) ) {
		return 'Artesanías y productos tradicionales de Vélez, Santander';
	}
	return isset( $map[ $v ] ) ? $map[ $v ] : '';
}

/* Iconos de instrumentos típicos del banner, según la variante. Entre las variantes se reparten 12 instrumentos; la guitarra aparece en la portada. */
function tvt_banner_instrumentos() {
	$map = array(
		'verde'     => array( 'alfandoque', 'chucho' ),
		'rosado'    => array( 'cucharas', 'esterilla' ),
		'cielo'     => array( 'tiple', 'requinto', 'bandola' ),
		'terracota' => array( 'guacharaca', 'carraca' ),
		'amarillo'  => array( 'flauta-de-cana' ),
		'crema'     => array( 'zambumbia', 'quiribillo' ),
	);
	$v   = tvt_variant();
	$out = '';
	foreach ( isset( $map[ $v ] ) ? $map[ $v ] : array() as $slug ) {
		$out .= '<img src="' . tvt_img( 'iconos/' . $slug . '.svg' ) . '" width="56" height="56" alt="">';
	}
	return $out ? '<div class="tv-banner__inst" aria-hidden="true">' . $out . '</div>' : '';
}

function tvt_banner( $title, $sub = null ) {
	$sub = ( null === $sub ) ? tvt_subtitle() : $sub;
	echo '<section class="tv-banner tv-banner--' . esc_attr( tvt_variant() ) . '"><div class="tv-wrap tv-banner__in"><div class="tv-banner__txt"><h1 class="tv-banner__t">' . esc_html( $title ) . '</h1>';
	if ( $sub ) {
		echo '<p class="tv-banner__s">' . esc_html( $sub ) . '</p>';
	}
	echo '</div>' . tvt_banner_instrumentos() . '<img class="tv-banner__colibri" src="' . tvt_img( 'colibri.svg' ) . '" alt="" width="160" height="120"></div><div class="tv-banner__guirnalda" aria-hidden="true"></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput
}

function tvt_icono( $name, $size = 64 ) {
	return '<img class="tv-icono" src="' . tvt_img( 'iconos/' . $name . '.svg' ) . '" width="' . (int) $size . '" height="' . (int) $size . '" alt="">'; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* El título lo dibuja el banner, así WooCommerce no lo repite. */
add_filter( 'woocommerce_show_page_title', '__return_false' );


/* ---------- Ícono del sitio (pestaña del navegador y barra de administración): el del tema ---------- */
add_filter(
	'get_site_icon_url',
	function () {
		return get_template_directory_uri() . '/assets/img/icono-512.png';
	}
);

/* ---------- Galería «Vélez en imágenes» (portada) ---------- */
/*
 * Devuelve las diapositivas de la galería. Si la opción tvt_galeria_ids contiene IDs de adjuntos, se usan
 * esas imágenes ('propia' => true); en caso contrario se usan las fotos incluidas en assets/img/fotos/
 * ('propia' => false).
 */
function tvt_galeria_items() {
	$ids = array_filter( array_map( 'absint', explode( ',', (string) get_option( 'tvt_galeria_ids', '' ) ) ) );
	$out = array();
	foreach ( $ids as $id ) {
		$src = wp_get_attachment_image_url( $id, 'large' );
		if ( $src ) {
			$alt   = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$mini  = wp_get_attachment_image_url( $id, 'medium' );
			$out[] = array( 'src' => $src, 'thumb' => $mini ? $mini : $src, 'alt' => $alt ? $alt : 'Fotografía de Vélez, Santander', 'cap' => wp_get_attachment_caption( $id ) );
		}
	}
	if ( $out ) {
		return array( 'items' => $out, 'propia' => true );
	}
	/* Respaldo: fotos incluidas en el tema. Se sustituyen al guardar una selección en el panel «Galería de Vélez». */
	$f = array(
		array( 'iglesia-plaza.jpg', 'Iglesia de Vélez vista desde la plaza, con sus dos torres', 'La iglesia y la plaza de Vélez' ),
		array( 'traje-mujer.jpg', 'Mujer con el traje típico veleño: blusa blanca bordada, falda plisada azul y sombrero', 'Traje típico veleño' ),
		array( 'iglesia-blanca.jpg', 'Iglesia de Vélez con fachada blanca y detalles rojos, vista desde lo alto con las montañas al fondo', 'La iglesia de Vélez entre las montañas' ),
		array( 'traje-hombre.jpg', 'Hombre con el traje típico veleño y sombrero', 'Traje típico veleño' ),
		array( 'iglesia-torre.jpg', 'Torre con reloj y cúpula de la iglesia de Vélez', 'Torre de la iglesia' ),
	);
	foreach ( $f as $x ) {
		$base  = get_template_directory_uri() . '/assets/img/fotos/';
		$out[] = array( 'src' => $base . $x[0], 'thumb' => $base . 'min/' . $x[0], 'alt' => $x[1], 'cap' => $x[2] );
	}
	return array( 'items' => $out, 'propia' => false );
}

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Galería de Vélez', 'Galería de Vélez', 'edit_theme_options', 'tvt-galeria', 'tvt_galeria_admin', 'dashicons-format-gallery', 4 );
	}
);
add_action( 'admin_post_tvt_guardar_galeria', 'tvt_guardar_galeria' );
add_action( 'admin_post_tvt_vaciar_cache', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'Sin permiso.' );
	}
	check_admin_referer( 'tvt_cache' );
	tvt_purgar_cache();
	wp_safe_redirect( add_query_arg( array( 'page' => 'tvt-galeria', 'ok' => 2 ), admin_url( 'admin.php' ) ) );
	exit;
} );
function tvt_guardar_galeria() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( 'Sin permiso.' );
	}
	check_admin_referer( 'tvt_galeria' );
	$ids = isset( $_POST['ids'] ) ? preg_replace( '/[^0-9,]/', '', wp_unslash( $_POST['ids'] ) ) : '';
	update_option( 'tvt_galeria_ids', $ids );
	tvt_purgar_cache();
	wp_safe_redirect( add_query_arg( array( 'page' => 'tvt-galeria', 'ok' => 1 ), admin_url( 'admin.php' ) ) );
	exit;
}
/*
 * Página de administración «Galería de Vélez». Los adjuntos se eligen con el selector de medios de WordPress;
 * el orden y la eliminación se resuelven en el navegador y se guardan como lista de IDs en tvt_galeria_ids.
 * Incluye también el botón que vacía la caché (tvt_purgar_cache).
 */
function tvt_galeria_admin() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	wp_enqueue_media();
	$ids  = array_filter( array_map( 'absint', explode( ',', (string) get_option( 'tvt_galeria_ids', '' ) ) ) );
	$init = array();
	foreach ( $ids as $id ) {
		$u = wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( $u ) {
			$init[] = array( 'id' => $id, 'url' => $u );
		}
	}
	echo '<div class="wrap"><h1>Galería de Vélez (carrusel de la portada)</h1>';
	if ( isset( $_GET['ok'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-success"><p>' . ( 2 === (int) $_GET['ok'] ? 'Caché vaciada.' : 'Galería guardada. Abra la portada para verla.' ) . '</p></div>'; // phpcs:ignore WordPress.Security.NonceVerification
	}
	echo '<p>Elija las fotos del carrusel. Si no elige ninguna, se muestran las fotos e ilustraciones que vienen con el tema. Para cambiarlas: pulse «Añadir fotos», elija o suba las suyas, ordénelas con ◀ ▶, quite las que no quiera y pulse «Guardar galería». Para borrar todas sus fotos y volver a las del tema, quítelas todas y guarde. <strong>Use solo fotos propias o con permiso</strong> y escriba el crédito en el campo «Leyenda» de cada foto (Medios > foto): se muestra sobre la foto en el carrusel.</p>';
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'tvt_galeria' );
	echo '<input type="hidden" name="action" value="tvt_guardar_galeria"><input type="hidden" id="tvt-ids" name="ids" value="' . esc_attr( implode( ',', $ids ) ) . '">';
	echo '<p><button type="button" class="button button-primary" id="tvt-add">Añadir fotos</button> ';
	echo '<button type="submit" class="button button-primary">Guardar galería</button></p>';
	echo '<div id="tvt-lista" style="display:flex;flex-wrap:wrap;gap:12px"></div></form>';
	echo '<hr><form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '">';
	wp_nonce_field( 'tvt_cache' );
	echo '<input type="hidden" name="action" value="tvt_vaciar_cache"><p><strong>¿Los visitantes no ven los últimos cambios?</strong> Pulse este botón para vaciar la caché del sitio.</p><p><button type="submit" class="button">Vaciar caché del sitio</button></p></form></div>';
	?>
	<script>
	jQuery(function ($) {
		var items = <?php echo wp_json_encode( $init ); ?>;
		var $ids = $('#tvt-ids'), $l = $('#tvt-lista'), frame;
		function pintar() {
			$l.empty();
			items.forEach(function (it, i) {
				var $c = $('<div style="width:130px;text-align:center"></div>');
				$c.append('<img src="' + it.url + '" style="width:130px;height:130px;object-fit:cover;border-radius:8px;display:block" alt="">');
				$c.append($('<button type="button" class="button-link">◀</button>').on('click', function () { if (i > 0) { items.splice(i - 1, 0, items.splice(i, 1)[0]); pintar(); } }));
				$c.append(' ').append($('<button type="button" class="button-link-delete">Quitar</button>').on('click', function () { items.splice(i, 1); pintar(); }));
				$c.append(' ').append($('<button type="button" class="button-link">▶</button>').on('click', function () { if (i < items.length - 1) { items.splice(i + 1, 0, items.splice(i, 1)[0]); pintar(); } }));
				$l.append($c);
			});
			$ids.val(items.map(function (x) { return x.id; }).join(','));
		}
		$('#tvt-add').on('click', function () {
			frame = wp.media({ title: 'Fotos para el carrusel', multiple: true, library: { type: 'image' }, button: { text: 'Añadir al carrusel' } });
			frame.on('select', function () {
				frame.state().get('selection').each(function (a) {
					a = a.toJSON();
					if (!items.some(function (x) { return x.id === a.id; })) {
						items.push({ id: a.id, url: (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url });
					}
				});
				pintar();
			});
			frame.open();
		});
		pintar();
	});
	</script>
	<?php
}


/* Genera el marcado de la galería (cambio de foto por desvanecimiento; comportamiento en assets/js/galeria.js). Se usa en la portada y mediante el shortcode [tv_galeria]. */
function tvt_galeria_html() {
	wp_enqueue_script( 'tvt-galeria', get_template_directory_uri() . '/assets/js/galeria.js', array(), TVT_VERSION, true );
	$g = tvt_galeria_items();
	$n = count( $g['items'] );
	$h = '<section id="galeria" class="tv-seccion tv-wrap tv-galeria" aria-labelledby="tv-gal-t"><h2 id="tv-gal-t" class="tv-titulo">Vélez en imágenes</h2>';
	$h .= '<div class="tv-gal" data-tv-carrusel tabindex="0" role="region" aria-roledescription="carrusel" aria-label="Fotografías de Vélez. Use las flechas del teclado para cambiar de foto."><div class="tv-gal__marco">';
	foreach ( $g['items'] as $i => $it ) {
		$cap = ! empty( $it['cap'] ) ? esc_attr( wp_strip_all_tags( $it['cap'] ) ) : '';
		$h  .= '<figure class="tv-slide" data-cap="' . $cap . '" aria-roledescription="diapositiva" aria-label="' . esc_attr( ( $i + 1 ) . ' de ' . $n ) . '">';
		$h  .= '<span class="tv-slide__fondo" aria-hidden="true" style="background-image:url(\'' . esc_url( $it['src'] ) . '\')"></span>';
		$h  .= '<img src="' . esc_url( $it['src'] ) . '" alt="' . esc_attr( $it['alt'] ) . '"' . ( 0 === $i ? '' : ' loading="lazy"' ) . ' decoding="async"></figure>';
	}
	$h .= '<button type="button" class="tv-gal__btn tv-gal__btn--prev" aria-label="Foto anterior">‹</button><button type="button" class="tv-gal__btn tv-gal__btn--next" aria-label="Foto siguiente">›</button></div>';
	$h .= '<div class="tv-gal__barra"><p class="tv-gal__cap" aria-live="polite"></p><div class="tv-gal__ctl"><span class="tv-gal__num"></span><button type="button" class="tv-gal__pausa" aria-label="Pausar el cambio automático">❚❚</button></div></div>';
	if ( $n > 1 ) {
		$h .= '<ul class="tv-gal__mini" aria-label="Miniaturas">';
		foreach ( $g['items'] as $i => $it ) {
			$h .= '<li><button type="button" aria-label="' . esc_attr( 'Ver la foto ' . ( $i + 1 ) ) . '"><img src="' . esc_url( $it['thumb'] ) . '" alt="" loading="lazy" decoding="async"></button></li>';
		}
		$h .= '</ul>';
	}
	$h .= '</div>';
	if ( ! $g['propia'] && current_user_can( 'edit_theme_options' ) ) {
		$h .= '<p class="tv-creditos"><a href="' . esc_url( admin_url( 'admin.php?page=tvt-galeria' ) ) . '">Cambiar o añadir fotos (solo lo ve quien administra)</a></p>';
	}
	return $h . '</section>';
}
add_shortcode( 'tv_galeria', 'tvt_galeria_html' );

/* ---------- Caché: que los visitantes (sin sesión) vean siempre la versión actual ---------- */
/* Vacía la caché de los plugins y servicios de caché más comunes. Si no hay ninguno, no hace nada. */
function tvt_purgar_cache() {
	if ( function_exists( 'wp_cache_clear_cache' ) ) { wp_cache_clear_cache(); }
	if ( function_exists( 'w3tc_flush_all' ) ) { w3tc_flush_all(); }
	if ( function_exists( 'rocket_clean_domain' ) ) { rocket_clean_domain(); }
	if ( function_exists( 'sg_cachepress_purge_cache' ) ) { sg_cachepress_purge_cache(); }
	if ( function_exists( 'wpfc_clear_all_cache' ) ) { wpfc_clear_all_cache( true ); }
	if ( class_exists( 'autoptimizeCache' ) && method_exists( 'autoptimizeCache', 'clearall' ) ) { autoptimizeCache::clearall(); }
	do_action( 'litespeed_purge_all' );
	do_action( 'wpo_cache_flush' );
	do_action( 'tvt_purgar_cache' );
	if ( function_exists( 'wp_cache_flush' ) ) { wp_cache_flush(); }
}
/* Vacía la caché una sola vez por versión: compara TVT_VERSION con la opción tvt_ver_cache, incluso si el tema ya estaba activo. */
add_action( 'admin_init', function () {
	if ( get_option( 'tvt_ver_cache' ) !== TVT_VERSION ) {
		tvt_purgar_cache();
		update_option( 'tvt_ver_cache', TVT_VERSION );
	}
} );
add_action( 'after_switch_theme', 'tvt_purgar_cache' );
/* Las páginas públicas para visitantes sin sesión se marcan como no almacenables en caché (DONOTCACHEPAGE y nocache_headers()). */
add_action( 'template_redirect', function () {
	if ( is_admin() || is_user_logged_in() ) {
		return;
	}
	if ( ! defined( 'DONOTCACHEPAGE' ) ) {
		define( 'DONOTCACHEPAGE', true );
	}
	nocache_headers();
}, 1 );
