<?php
/**
 * Portada de Tierra Veleña.
 *
 * @package tierra-velena
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$tv_shop  = tvt_shop_url();
$tv_prod  = tvt_page_url( 'nuestros-productores' );
$tv_cult  = tvt_page_url( 'cultura-velena' );
$tv_velez = tvt_page_url( 'conoce-velez' );
$tv_ayuda = tvt_page_url( 'ayuda-y-avisos' );

/*
 * La portada muestra la página estática configurada en Ajustes > Lectura (por defecto «¿Quiénes somos?»).
 * El título, texto, fotos y botones provienen del editor de páginas; esta plantilla solo aporta el marco visual.
 * Si la página tiene imagen destacada, esa imagen reemplaza la ilustración del banner.
 */
$tv_es_pagina = is_page();
$tv_hero_foto = '';
if ( $tv_es_pagina && has_post_thumbnail( get_queried_object_id() ) ) {
	$tv_alt       = trim( (string) get_post_meta( get_post_thumbnail_id( get_queried_object_id() ), '_wp_attachment_image_alt', true ) );
	$tv_hero_foto = get_the_post_thumbnail( get_queried_object_id(), 'large', array( 'class' => 'tv-hero__foto', 'alt' => $tv_alt ? $tv_alt : 'Fotografía de Vélez, Santander' ) );
}
?>
<main id="contenido" tabindex="-1">

	<section class="tv-hero" aria-labelledby="tv-hero-t">
		<div class="tv-wrap tv-hero__in">
			<div class="tv-hero__texto">
				<p class="tv-eyebrow">Vélez, Santander</p>
				<h1 id="tv-hero-t" class="tv-hero__titulo">Tierra Veleña</h1>
				<p class="tv-hero__lema">Productos artesanales y tradicionales de Vélez, con la historia de quienes los elaboran y el contexto cultural que los rodea.</p>
				<div class="tv-hero__botones">
					<?php if ( $tv_shop ) : ?><a class="tv-btn tv-btn--verde" href="<?php echo esc_url( $tv_shop ); ?>">Explorar el catálogo</a><?php endif; ?>
					<?php if ( $tv_prod ) : ?><a class="tv-btn tv-btn--terracota" href="<?php echo esc_url( $tv_prod ); ?>">Conocer a los productores</a><?php endif; ?>
					<?php if ( $tv_cult ) : ?><a class="tv-btn tv-btn--rosado" href="<?php echo esc_url( $tv_cult ); ?>">Cultura y tradición</a><?php endif; ?>
				</div>
			</div>
			<div class="tv-hero__arte">
				<?php if ( $tv_hero_foto ) : ?>
					<?php echo $tv_hero_foto; // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<?php else : ?>
					<img src="<?php echo tvt_img( 'hero.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" width="640" height="460" alt="Ilustración de un pueblo de montaña con una iglesia de dos torres y cúpula, bugambilias y guayabas">
				<?php endif; ?>
			</div>
		</div>
	</section>

	<div class="tv-guirnalda" aria-hidden="true"></div>

	<?php echo tvt_galeria_html(); // phpcs:ignore WordPress.Security.EscapeOutput ?>

	<?php if ( $tv_es_pagina ) : ?>
	<section id="quienes-somos" class="tv-seccion tv-wrap tv-quienes" aria-labelledby="tv-quienes-t">
		<div class="tv-quienes__grid">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
			<article class="tv-pagina tv-quienes__texto">
				<h2 id="tv-quienes-t" class="tv-pagina__t"><?php the_title(); ?></h2>
				<div class="tv-contenido"><?php the_content(); ?></div>
				<?php edit_post_link( 'Editar esta página (solo la ve quien administra el sitio)', '<p class="tv-editar">', '</p>' ); ?>
			</article>
			<?php endwhile; ?>
			<aside class="tv-quienes__aside" aria-label="Ilustraciones de Vélez">
				<figure class="tv-postal">
					<img src="<?php echo tvt_img( 'iglesia.svg' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>" width="400" height="318" alt="Ilustración de la iglesia de Vélez con sus dos torres de cúpulas blancas y rojas">
				</figure>
				<ul class="tv-sellos" aria-hidden="true">
					<li><?php echo tvt_icono( 'guayaba', 56 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
					<li><?php echo tvt_icono( 'bocadillo', 56 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
					<li><?php echo tvt_icono( 'flor', 56 ); // phpcs:ignore WordPress.Security.EscapeOutput ?></li>
				</ul>
			</aside>
		</div>
	</section>
	<?php elseif ( current_user_can( 'manage_options' ) ) : ?>
	<section class="tv-seccion tv-wrap"><p class="tv-aviso"><strong>Aviso para quien administra:</strong> la portada aún no es una página estática. Vaya a <em>Tierra Veleña &gt; Paso 2</em> para dejar «¿Quiénes somos?» como página de inicio.</p></section>
	<?php endif; ?>

	<section class="tv-seccion tv-seccion--arena" aria-labelledby="tv-tres-t">
		<div class="tv-wrap">
			<h2 id="tv-tres-t" class="tv-titulo">Producto, productor y cultura en un mismo lugar</h2>
		<div class="tv-grid tv-grid--3">
			<article class="tv-card tv-card--verde">
				<?php echo tvt_icono( 'cesta' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h3 class="tv-card__t">El producto</h3>
				<p>Artesanías y productos tradicionales de Vélez, presentados con claridad y listos para añadir al carrito de prueba.</p>
				<?php if ( $tv_shop ) : ?><a class="tv-link" href="<?php echo esc_url( $tv_shop ); ?>">Ver el catálogo</a><?php endif; ?>
			</article>
			<article class="tv-card tv-card--terracota">
				<?php echo tvt_icono( 'productor' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h3 class="tv-card__t">El productor</h3>
				<p>Cada producto se vincula con quien lo elabora. Los perfiles solo se publican con autorización de cada persona.</p>
				<?php if ( $tv_prod ) : ?><a class="tv-link" href="<?php echo esc_url( $tv_prod ); ?>">Conocer a los productores</a><?php endif; ?>
			</article>
			<article class="tv-card tv-card--rosado">
				<?php echo tvt_icono( 'tiple' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<h3 class="tv-card__t">La cultura</h3>
				<p>Contenidos sobre la tradición y el patrimonio de Vélez, siempre con su fuente identificable.</p>
				<?php if ( $tv_cult ) : ?><a class="tv-link" href="<?php echo esc_url( $tv_cult ); ?>">Leer sobre cultura</a><?php endif; ?>
			</article>
		</div>
		</div>
	</section>

	<?php
	/* Sección única de productos recientes y categorías. */
	$tv_terms = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) ) : array();
	$tv_cats  = array();
	if ( ! is_wp_error( $tv_terms ) ) {
		foreach ( $tv_terms as $t ) {
			if ( ! in_array( $t->slug, array( 'uncategorized', 'sin-categorizar' ), true ) ) {
				$tv_cats[] = $t;
			}
		}
	}
	if ( tvt_has_wc() ) :
		$tv_ids = wc_get_products( array( 'limit' => 4, 'status' => 'publish', 'return' => 'ids', 'orderby' => 'date', 'order' => 'DESC' ) );
		if ( $tv_ids ) :
			?>
	<section class="tv-seccion tv-seccion--productos tv-wrap" aria-labelledby="tv-dest-t">
		<h2 id="tv-dest-t" class="tv-titulo">Productos recientes</h2>
			<?php if ( $tv_cats ) : ?>
		<div class="tv-chips tv-chips--grandes">
				<?php
				foreach ( $tv_cats as $t ) {
					$link = get_term_link( $t );
					if ( ! is_wp_error( $link ) ) {
						echo '<a class="tv-chip" href="' . esc_url( $link ) . '">' . esc_html( $t->name ) . '</a>';
					}
				}
				?>
		</div>
			<?php endif; ?>
			<?php echo do_shortcode( '[products limit="4" columns="4" orderby="date" order="DESC"]' ); ?>
			<?php if ( $tv_shop ) : ?><p class="tv-centro"><a class="tv-btn tv-btn--verde" href="<?php echo esc_url( $tv_shop ); ?>">Ver toda la tienda</a></p><?php endif; ?>
	</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	$tv_cq = new WP_Query(
		array(
			'post_type'      => 'tv_cultura',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
			'meta_query'     => array( array( 'key' => '_tv_fuente', 'value' => '', 'compare' => '!=' ) ),
		)
	);
	if ( $tv_cq->have_posts() ) :
		?>
	<section class="tv-seccion tv-seccion--arena" aria-labelledby="tv-cult-t">
		<div class="tv-wrap">
			<h2 id="tv-cult-t" class="tv-titulo">Cultura y tradición</h2>
			<div class="tv-grid tv-grid--3">
				<?php
				while ( $tv_cq->have_posts() ) {
					$tv_cq->the_post();
					tvt_card( get_the_ID(), 'cultura' );
				}
				wp_reset_postdata();
				?>
			</div>
			<?php if ( $tv_cult ) : ?><p class="tv-centro"><a class="tv-btn tv-btn--rosado" href="<?php echo esc_url( $tv_cult ); ?>">Ver todos los contenidos</a></p><?php endif; ?>
		</div>
	</section>
	<?php endif; ?>

	<?php
	$tv_instr = array(
		'tiple' => 'Tiple', 'requinto' => 'Requinto', 'guitarra' => 'Guitarra', 'bandola' => 'Bandola', 'guacharaca' => 'Guacharaca',
		'carraca' => 'Carraca', 'quiribillo' => 'Quiribillo', 'esterilla' => 'Esterilla', 'alfandoque' => 'Alfandoque',
		'zambumbia' => 'Zambumbia', 'cucharas' => 'Cucharas', 'chucho' => 'Chuchos', 'flauta-de-cana' => 'Flautas de caña',
	);
	$tv_ins_q = get_posts( array( 'post_type' => 'tv_cultura', 'post_status' => 'publish', 'numberposts' => 1, 'meta_key' => '_tv_demo_key', 'meta_value' => 'cult_instrumentos', 'fields' => 'ids' ) );
	?>
	<section class="tv-seccion tv-wrap" aria-labelledby="tv-instr-t">
		<h2 id="tv-instr-t" class="tv-titulo">El sonido del folclor veleño</h2>
		<ul class="tv-instr">
			<?php foreach ( $tv_instr as $slug => $nombre ) : ?>
				<li class="tv-instr__i"><?php echo tvt_icono( $slug ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( $nombre ); ?></span></li>
			<?php endforeach; ?>
		</ul>
		<p class="tv-centro">Ilustraciones representativas.<?php if ( $tv_ins_q ) : ?> <a class="tv-link" href="<?php echo esc_url( get_permalink( $tv_ins_q[0] ) ); ?>">Lea sobre los instrumentos y sus fuentes</a><?php endif; ?></p>
	</section>

	<?php
	$tv_pq = new WP_Query(
		array(
			'post_type'      => 'tv_productor',
			'posts_per_page' => 3,
			'no_found_rows'  => true,
			'meta_query'     => array( array( 'key' => '_tv_autorizado', 'value' => '1' ) ),
		)
	);
	?>
	<section class="tv-seccion tv-seccion--arena" aria-labelledby="tv-prod-t">
		<div class="tv-wrap">
		<h2 id="tv-prod-t" class="tv-titulo">Quienes elaboran los productos</h2>
		<?php if ( $tv_pq->have_posts() ) : ?>
			<div class="tv-grid tv-grid--3">
				<?php
				while ( $tv_pq->have_posts() ) {
					$tv_pq->the_post();
					tvt_card( get_the_ID(), 'productor' );
				}
				wp_reset_postdata();
				?>
			</div>
			<?php if ( $tv_prod ) : ?><p class="tv-centro"><a class="tv-btn tv-btn--terracota" href="<?php echo esc_url( $tv_prod ); ?>">Ver todos los productores</a></p><?php endif; ?>
		<?php else : ?>
			<p class="tv-centro">Pronto presentaremos a los productores que autoricen la publicación de su perfil.</p>
		<?php endif; ?>
		</div>
	</section>

	<div class="tv-guirnalda" aria-hidden="true"></div>
	<section class="tv-banda" aria-labelledby="tv-proto-t">
		<div class="tv-wrap">
			<?php echo tvt_icono( 'guayaba', 72 ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			<h2 id="tv-proto-t" class="tv-banda__t">Un prototipo académico</h2>
			<p>Tierra Veleña es el proyecto de grado de Ingeniería de Sistemas de la UNAD. La compra es una simulación: no se cobra ni se procesan pagos reales.</p>
			<p>
				<?php if ( $tv_ayuda ) : ?><a class="tv-btn tv-btn--amarillo" href="<?php echo esc_url( $tv_ayuda ); ?>">Leer ayuda y avisos</a><?php endif; ?>
				<?php if ( $tv_velez ) : ?><a class="tv-btn tv-btn--claro" href="<?php echo esc_url( $tv_velez ); ?>">Conocer Vélez</a><?php endif; ?>
			</p>
		</div>
	</section>
</main>
<?php
get_footer();
