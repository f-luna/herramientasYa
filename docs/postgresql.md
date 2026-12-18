# PostgreSQL

## Configuración

- Imagen: `postgres:17-alpine`.
- Servicio Compose: `db`.
- Contenedor: `herramientasya-db`.
- Base: `herramientasya`.
- Usuario: `herramientasya`.
- Contraseña: `DB_PASSWORD` definida en `.env`.
- Volumen: `herramientasya-postgres-data` montado en `/var/lib/postgresql/data`.
- Red: `herramientasya`.
- Puerto `5432`: no publicado en macOS.

Laravel usa:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=herramientasya
DB_USERNAME=herramientasya
DB_PASSWORD=la_misma_clave_que_en_la_raiz
```

El healthcheck ejecuta:

```text
pg_isready -U "$POSTGRES_USER" -d "$POSTGRES_DB"
```

`backend` depende de `db` con `condition: service_healthy`.

## Acceso

```bash
docker compose exec db psql -U herramientasya -d herramientasya
```

Consulta directa:

```bash
docker compose exec -T db psql -U herramientasya -d herramientasya -c "\dt"
docker compose exec -T db psql -U herramientasya -d herramientasya -c "SELECT version();"
```

Comprobar desde PHP:

```bash
docker compose exec backend php artisan migrate:status
docker compose exec backend php artisan tinker --execute="echo DB::selectOne('select version() as version')->version;"
```

No se publica `5432`, por lo que no debes conectarte con `localhost:5432` desde macOS. Usa `docker compose exec` o añade un túnel solo si lo necesitas de forma temporal.

## Persistencia

El volumen nombrado `herramientasya-postgres-data` conserva los datos aunque se ejecute:

```bash
docker compose down
docker compose stop
docker compose restart
```

Solo se elimina con:

```bash
docker compose down -v
```

Ese comando borra la base de datos. Úsalo únicamente cuando quieras reiniciar desde cero.

## Respaldo

Script incluido:

```bash
./scripts/backup-db.sh
```

Genera un archivo `.dump` en formato custom de PostgreSQL dentro de `database/backups/`. Requiere que el servicio `db` esté iniciado. Los respaldos están ignorados por Git.

Respaldo manual equivalente:

```bash
docker compose exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" --format=custom' \
  > database/backups/herramientasya-manual.dump
```

## Restauración

La restauración sobrescribe objetos de la base. Confirma antes de ejecutarla en una base con datos importantes.

```bash
docker compose exec -T db sh -c 'pg_restore -U "$POSTGRES_USER" -d "$POSTGRES_DB" --clean --if-exists' \
  < database/backups/herramientasya-AAAAMMDD-HHMMSS.dump
```

Para validar un respaldo sin tocar la base principal, crea una base temporal:

```bash
docker compose exec -T db sh -c 'createdb -U "$POSTGRES_USER" herramientasya_restore_test'
docker compose exec -T db sh -c 'pg_restore -U "$POSTGRES_USER" -d herramientasya_restore_test' \
  < database/backups/herramientasya-AAAAMMDD-HHMMSS.dump
docker compose exec -T db sh -c 'dropdb -U "$POSTGRES_USER" herramientasya_restore_test'
```

## Cambio de contraseña

PostgreSQL inicializa el usuario y la contraseña solo cuando el volumen está vacío. Si cambias `DB_PASSWORD` después:

- Actualiza la contraseña del rol con `ALTER USER herramientasya WITH PASSWORD '...';`, o
- elimina el volumen con `docker compose down -v` y vuelve a iniciar, aceptando la pérdida de datos.

Mantén el mismo valor en `.env` y `backend/.env`.
