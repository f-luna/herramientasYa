# Panel Filament

Panel administrativo: `http://localhost:8080/admin`.

- Filament `v5.12.6`.
- Livewire `v4.4.13`.
- Acceso exclusivo para `users.is_admin = true`.
- Sin registro público ni creación de usuarios desde el panel.

## Navegación

Grupo **Catálogo**:

- Categorías.
- Herramientas.

Grupo **Comunicación**:

- Mensajes. Muestra badge con cantidad de mensajes sin leer.

El dashboard muestra:

- Total de herramientas y cuántas son visibles.
- Herramientas publicadas.
- Borradores.
- Categorías activas sobre total.
- Mensajes sin leer.

## Categorías

`backend/app/Filament/Resources/Categories/CategoryResource.php`.

- Listado con búsqueda, filtro activas/inactivas, conteo de herramientas y orden manual.
- Crear y editar con slug automático desde el nombre.
- Campos: nombre, slug único, descripción, icono Heroicon, orden, activa, SEO.
- No se puede eliminar una categoría con herramientas; la policy lo bloquea.
- Reordenamiento con `sort_order`.

## Herramientas

`backend/app/Filament/Resources/Tools/ToolResource.php`.

- Listado con búsqueda, filtros por categoría, estado y destacadas.
- Conteo de imágenes y orden manual.
- Formulario en secciones: información general, contenido, SEO y búsqueda.
- Campos: categoría, componente, nombre, slug único, estado, fecha de publicación, destacada, orden, descripción corta, descripción, cómo usarla, palabras clave y SEO.
- `description` y `how_to_use` usan RichEditor. El contenido público debe renderizarse sanitizado.
- `published_at` se completa automáticamente al guardar como publicada si está vacío.

### Componentes registrados

`backend/app/Support/ToolRegistry.php` lee `backend/config/herramientasya.php`.

Claves iniciales:

- `percentage-calculator`
- `unit-converter`
- `word-counter`
- `password-generator`
- `slug-generator`
- `json-formatter`
- `basic-calculator`
- `scientific-calculator`
- `interest-calculator`
- `image-compressor`
- `image-resizer`
- `image-converter`
- `image-cropper`
- `favicon-generator`
- `text-comparator`
- `html-validator`
- `rule-of-three`
- `qr-generator`

El admin elige una clave registrada; no escribe código. Los componentes Livewire correspondientes se implementan en la fase del sitio público.

### Imágenes

`backend/app/Filament/Resources/Tools/RelationManagers/ImagesRelationManager.php`.

- Gestión desde la pestaña **Imágenes** al editar una herramienta.
- Disco `public`, directorio `tools`.
- Formatos JPG, PNG y WebP; máximo 2 MB.
- Campos: archivo, texto alternativo, portada y orden.
- Solo puede existir una portada por herramienta; el modelo desmarca la anterior.
- Al borrar una imagen o una herramienta se elimina el archivo físico.

El entrypoint ejecuta `php artisan storage:link` si falta `public/storage`. El enlace está ignorado por Git.

## Mensajes de contacto

`backend/app/Filament/Resources/ContactMessages/ContactMessageResource.php`.

- Solo listar y ver; no permite crear ni editar mensajes.
- Filtro leídos/sin leer y búsqueda por nombre, correo, asunto o mensaje.
- Acción **Marcar como leído** en tabla y vista; actualiza `is_read` y `read_at`.
- Eliminación individual y masiva autorizada por policy.

## Autorización

Policies:

- `CategoryPolicy`
- `ToolPolicy`
- `ToolImagePolicy`
- `ContactMessagePolicy`

Todas autorizan solo a administradores, excepto `ContactMessagePolicy::create()` que siempre devuelve `false`.

## Pruebas

- `backend/tests/Feature/AdminPanelTest.php`: acceso y redirección.
- `backend/tests/Feature/AdminResourcesTest.php`: render de páginas y bloqueo a no admin.
- `backend/tests/Feature/AdminResourceActionsTest.php`: crear categoría, crear herramienta publicada, subir portada y marcar mensaje como leído.

```bash
docker compose exec backend php artisan test
```
