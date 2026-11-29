# Pruebas

Casos de prueba para hacer en un WordPress con WooCommerce instalado.

| ID | Req. | Pasos | Resultado esperado |
|---|---|---|---|
| TC-01 | – | Subir y activar el tema | Sin pantalla blanca ni error PHP |
| TC-02 | – | Pasos 1 y 2 del asistente | Estado: todo «✓ Listo» |
| TC-03 | – | Mirar logo y pestaña del navegador | Se ve TIERRA VELEÑA |
| TC-04 | RNF-01 | Pulsar cada opción del menú | Cada una abre su página |
| TC-05 | – | Pulsar logo, tienda, carrito, cuenta, lupa | Inicio, Catálogo, Carrito, Mi cuenta, panel de búsqueda |
| TC-06 | RF-01 | Abrir catálogo y un producto | La ficha carga con precio y botón amarillo |
| TC-07 | RF-02 | Buscar «falda» y un texto inexistente | Resultados / «sin coincidencias» |
| TC-08 | RF-02 | Filtrar con los botones de categoría | Solo esa categoría |
| TC-09 | RF-05 | Agregar, cambiar cantidad, eliminar | Resumen y contador se actualizan |
| TC-10 | RF-05/08 | Finalizar compra | Aviso de prototipo y solo «Pago simulado» |
| TC-11 | RF-08 | Pagar sin marcar la casilla | Error que pide aceptar el aviso |
| TC-12 | RF-05 | Completar con casilla marcada | Pedido de prueba creado, sin cobro |
| TC-13 | RF-03 | Producto con productor → su perfil | Llega al perfil correcto |
| TC-14 | RNF-04 | Perfil sin autorización | No aparece en listado; 404 para visitantes |
| TC-15 | RF-04 | Abrir un contenido cultural | Muestra «Fuente» |
| TC-16 | – | Enviar formulario de contacto | Confirmación; correo recibido si el hosting lo permite |
| TC-17 | RF-07 | Celular o ventana angosta | Menú con botón, sin desborde horizontal |
| TC-18 | RNF-02 | Tab por todo el sitio | Foco visible y orden lógico |
| TC-19 | – | Revisar visualmente portada, logo, banners, colibrí y guirnalda | Se ven completos y sin cortes |
| TC-19b | – | Revisar la iglesia de la portada y los 13 instrumentos de «El sonido del folclor veleño» | Se reconoce cada instrumento; ninguno queda cortado |
| TC-19c | RF-04 | Abrir «Instrumentos del folclor veleño» en Cultura | Muestra la lista de fuentes |
| TC-20 | – | Las tipografías se ven como Bitter (títulos) y Source Sans (texto) | Sí |
| TC-21 | RNF-03 | Lighthouse y WAVE/axe | Registrar valores reales |
| TC-22 | – | Rastrear enlaces rotos | Cero enlaces rotos |
| TC-23 | – | Pulsar **Paso 2** del asistente y abrir la dirección principal | Aparece «¿Quiénes somos?» (hero + texto + fotos), no el catálogo |
| TC-24 | – | Menú: Inicio, ¿Quiénes somos?, Tienda | Inicio y ¿Quiénes somos? quedan en la portada (ancla); Tienda abre el catálogo |
| TC-25 | – | Abrir la Tienda con 9 productos | 4 tarjetas por fila en computador; fotos completas; nombres en 1-3 líneas |
| TC-26 | – | «Añadir al carrito» desde una tarjeta | El contador del carrito sube sin recargar; aparece «Ver carrito» |
| TC-27 | – | Si las fotos del catálogo se ven recortadas | Regenerar miniaturas con un plugin de regeneración |
| TC-28 | – | Abrir `/sample-page/` | Redirige a `/quienes-somos/` |
