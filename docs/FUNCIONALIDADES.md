# Funcionalidades

Los códigos RF y RNF vienen de la tabla 4 del documento de la Fase 3.

## Tema `tierra-velena`

| Parte | Qué hace | Requisito |
|---|---|---|
| Logo | Muestra TIERRA VELEÑA con la iglesia, la guayaba y la bugambilia. Lleva al inicio | – |
| Diseño | Cada sección tiene un banner de color con guirnalda y colibrí, fondo de flores, iconos dibujados y tipografías propias (ver `CATALOGO_DISENO.md`) | RNF-01 |
| Menú | Menú principal que se edita en Apariencia > Menús. Si no existe, muestra solo los enlaces que sí tienen página | RNF-01 |
| Iconos del encabezado | Buscar, tienda, cuenta y carrito. El carrito muestra la cantidad y se actualiza solo | RF-01, RF-05 |
| Celular | Botón para abrir el menú. Se puede usar con el teclado y se cierra con Escape | RF-07 |
| Portada | Ilustración principal, tres accesos (catálogo, productores y cultura), categorías, productos recientes, cultura, productores y aviso de prototipo. Un botón solo aparece si su página existe | RF-01, RF-03, RF-04 |
| Catálogo | Tarjetas de producto, filtros por categoría, buscador por texto, categoría y productor, orden y paginación | RF-01, RF-02 |
| Productores | Lista y perfil de cada uno con sus productos | RF-03 |
| Cultura | Lista y detalle, siempre con la fuente a la vista | RF-04 |
| Accesibilidad | Enlace «Saltar al contenido», foco visible, etiquetas en iconos y formularios, y menos movimiento si el usuario lo pide | RNF-02 |
| Galería | «Vélez en imágenes»: foto grande, miniaturas, flechas, teclado, deslizar con el dedo y pausa. Se administra en *Galería de Vélez* y también se puede poner con `[tv_galeria]` | – |
| Caché | Al actualizar el tema o guardar la galería se vacía la caché de los plugins más comunes. También hay un botón «Vaciar caché del sitio» | – |
| Pie de página | Marca, menú, aviso de prototipo y créditos académicos | RF-08 |

## Contenido y asistente (`inc/contenido.php`)

| Qué hace | Requisito |
|---|---|
| Crea los tipos *Productores* y *Contenido cultural* con oficio, zona, autorización, fuente, autoría y fecha de consulta | RF-03, RF-04, RF-06 |
| Un productor sin autorización o un contenido sin fuente no se muestra al público | RNF-04 |
| Cada producto tiene un cuadro para elegir su productor y su contexto cultural | RF-03 |
| Códigos cortos: `[tv_buscador]`, `[tv_productores]` y `[tv_cultura]` | RF-02 |
| Pago simulado: es el único método. Hay un aviso en el carrito y en el pago, y una casilla que se debe aceptar | RF-05, RF-08 |
| Formulario `[tv_contacto]` con protección contra spam y consentimiento según la Ley 1581. Envía el mensaje al correo del administrador | RNF-04 |
| Asistente de 4 pasos: tienda, páginas y menú, cultura, y datos de demostración (opcional y reversible) | RNF-05 |
| Guarda una copia del contenido de las páginas que modifica | RNF-05 |

## Páginas que crea el asistente

Inicio (con «¿Quiénes somos?»), Tienda, Productores, Cultura y tradición, Conoce Vélez, Contacto y Ayuda y avisos. El Carrito y Finalizar compra se dejan con los códigos cortos de WooCommerce.

## Contenido cultural base

Se basa en tres normas: la Ley 1602 de 2012 (folclore veleño), la Resolución 35076 de 2017 de la SIC (denominación de origen del bocadillo veleño) y la Ley 2184 de 2022 (oficios artesanales). Cada texto muestra su fuente.
