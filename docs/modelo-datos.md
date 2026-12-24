# Modelo de datos

Implementa el MVP aprobado de HerramientasYa: catálogo de herramientas gratuitas administrado desde Filament, sin registro público ni marketplace.

## Roles

- Visitante anónimo: navega, usa herramientas y envía contacto.
- Administrador: `users.is_admin = true`; único rol con acceso a `/admin`.
- Desarrollador: registra componentes de herramientas en código; no es un rol de base de datos.

`App\Models\User::canAccessPanel()` exige `is_admin`. No se instaló Spatie hasta que existan más roles.

## Tablas

### `users`

- Campos base de Laravel.
- `is_admin`: boolean, default `false`.
- `AdminUserSeeder` crea o actualiza el administrador usando `ADMIN_NAME`, `ADMIN_EMAIL` y `ADMIN_PASSWORD` de `backend/.env`.

### `categories`

- `name`, `slug` único, `description` nullable, `icon` nullable.
- `sort_order`, `is_active`.
- `meta_title`, `meta_description`.
- `timestamps`.
- Relación: una categoría tiene muchas herramientas.
- No se puede borrar una categoría con herramientas (`restrictOnDelete`).

### `tools`

- `category_id`: FK obligatoria, restrict on delete.
- `name`, `slug` único.
- `short_description`, `description`, `how_to_use`.
- `component_key`: identifica el componente registrado en código.
- `status`: enum `draft` o `published`.
- `is_featured`, `sort_order`.
- `published_at`: se asigna al publicar por primera vez.
- `search_keywords`: sinónimos para búsqueda simple.
- `meta_title`, `meta_description`.
- `timestamps`.
- `status` se castea a `App\Enums\ToolStatus`.
- Scope `visible()`: publicada, con `published_at` y categoría activa.
- Scope `featured()` y `ordered()`.

### `tool_images`

- `tool_id`: FK con cascade on delete.
- `path`, `alt_text`, `is_cover`, `sort_order`.
- `timestamps`.
- La portada única se garantiza en el modelo: al marcar una imagen como portada, las demás de la herramienta se desmarcan.
- Al borrar una imagen o una herramienta se elimina el archivo del disco `public`.

### `contact_messages`

- `name`, `email`, `subject` nullable, `message`.
- `is_read`, `read_at`.
- `timestamps`.
- `markAsRead()` actualiza estado y fecha.
- Scope `unread()`.
- El formulario público de contacto guarda aquí los mensajes; el administrador los consulta en Filament.

## Visibilidad pública

Una herramienta es visible cuando:

1. `status = published`.
2. `published_at` no es nulo.
3. Su categoría tiene `is_active = true`.

Borradores y herramientas de categorías inactivas quedan fuera de catálogo, detalle y sitemap.

## Seeders

- `AdminUserSeeder`: administrador desde variables `ADMIN_*`.
- `CategorySeeder`: 10 categorías iniciales.
- `ToolSeeder`: 62 herramientas publicadas con metadatos y SEO inicial.

```bash
docker compose exec backend php artisan db:seed --force
```

El catálogo se actualiza por `slug`; no duplica registros al reejecutar.

## Policies

- `CategoryPolicy`: `delete()` además exige que la categoría no tenga herramientas.
- `ToolPolicy`
- `ToolImagePolicy`
- `ContactMessagePolicy`

Todas autorizan operaciones de administración solo a `is_admin`. `ContactMessagePolicy::create()` devuelve `false` porque los mensajes solo nacen del formulario público.

## Registro de componentes

`App\Support\ToolRegistry` lee `config/herramientasya.php` y expone las claves válidas para `tools.component_key`. Los 8 componentes Livewire están implementados en `app/Livewire/Tools` y se renderizan en el detalle público.

## Archivos principales

- Migraciones: `backend/database/migrations/2026_12_18_*`.
- Modelos: `backend/app/Models`.
- Enum: `backend/app/Enums/ToolStatus.php`.
- Factories: `backend/database/factories`.
- Seeders: `backend/database/seeders`.
- Policies: `backend/app/Policies`.
- Configuración admin: `backend/config/herramientasya.php`.
