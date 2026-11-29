# Guía de instalación

El tema se instala en WordPress desde **Apariencia > Temas**. Antes, la carpeta `tierra-velena/` se comprime en un ZIP llamado `tierra-velena-tema.zip`. La carpeta debe quedar en la raíz del ZIP.

## 0. Copia de seguridad

Ir a **Herramientas > Exportar**, elegir «Todo el contenido» y descargar el archivo.

## 1. Instalar WooCommerce

Ir a **Plugins > Añadir nuevo plugin**, buscar **WooCommerce**, instalarlo y activarlo. Si abre su asistente, pulsar «Omitir».

## 2. Instalar el tema

1. Ir a **Apariencia > Temas > Añadir nuevo tema > Subir tema**, elegir `tierra-velena-tema.zip` y pulsar **Instalar ahora**.
2. Pulsar **Activar**. Debe verse el logo TIERRA VELEÑA.

Si algo falla:

- **«El archivo excede el tamaño máximo»:** el límite del hosting es muy bajo. Se puede pedir que lo suban o copiar la carpeta `tierra-velena` a `wp-content/themes/` desde el administrador de archivos del hosting.
- **«No se encontró style.css»:** se subió el ZIP equivocado. Hay que subir el ZIP del tema, no el del proyecto completo.
- **Error al activar:** copiar el mensaje completo y avisar al equipo.

## 3. Asistente de configuración

En el menú lateral aparece **Tierra Veleña**. Arriba hay una tabla de estado; al terminar, todo debe decir **✓ Listo**.

1. **Paso 1. Preparar la tienda:** pone los precios en pesos colombianos y deja solo el «Pago simulado».
2. **Paso 2. Dejar «¿Quiénes somos?» como página de inicio:** busca esa página, la pone como inicio y arma el menú. No borra la tienda ni el texto de la página. También cambia su dirección de `/sample-page/` a `/quienes-somos/` (`/sample-page/` redirige sola), apunta el botón «inicio a MI TIENDA» a la tienda y guarda una copia del contenido en el campo `_tv_backup_content`.
3. **Paso 3. Crear las páginas que faltan:** Productores, Cultura y tradición, Conoce Vélez, Contacto y Ayuda y avisos, más el contenido cultural. Solo crea lo que no existe.
4. **Paso 4 (opcional). Datos de demostración:** crea 3 productores y 3 productos ficticios. Se borran con el botón **Eliminar datos de demostración**.

Los textos se editan en *Páginas*. En «¿Quiénes somos?», la *Imagen destacada* cambia la ilustración grande de la portada. En cada productor, la *Imagen destacada* es su foto, y en cada producto se usa la *Imagen del producto*.

## 4. Enlaces permanentes

Ir a **Ajustes > Enlaces permanentes** y pulsar **Guardar cambios**, sin cambiar nada.

## 5. Comprobar que quedó bien

- La pestaña del navegador dice «Tierra Veleña».
- El pie de página muestra «Versión del sitio 2.6.1».
- La dirección principal abre la portada con «¿Quiénes somos?».
- El menú tiene: Inicio, ¿Quiénes somos?, Tienda, Productores, Cultura y tradición, Vélez y Contacto.
- La tienda muestra 4 productos por fila en computador, 2 o 3 en tableta y 1 en celular.
- Cada página tiene un banner de color con guirnalda y colibrí.

Después se siguen los casos de `docs/PRUEBAS.md`.

## Cargar datos reales

- **Productor:** *Productores > Añadir productor*. La casilla de autorización se marca solo si el productor dio permiso por escrito.
- **Producto:** *Productos > Añadir nuevo*. En el cuadro lateral se elige el productor y el contenido cultural.
- **Contenido cultural:** *Contenido cultural > Añadir*. Si no tiene «Fuente», no se muestra.

Los productos sin foto muestran una ilustración de guayabas.
