# Docker deployment

Krayin CRM se despliega con Docker Compose y usa MariaDB 11.4. PostgreSQL no
está soportado por el código actual: hay migraciones y consultas específicas de
MySQL (`JSON_EXTRACT`, `DATEDIFF`, `GROUP_CONCAT`, etc.).

## Puesta en marcha

```bash
cp docker/.env.example .env
# Edita .env y sustituye todos los valores "replace-with-*".
# Puedes generar APP_KEY con: docker compose run --rm app php artisan key:generate

docker compose up -d --build
docker compose logs -f app
```

La aplicación queda disponible en:

- CRM: http://localhost:8000
- Login: http://localhost:8000/admin/login
- Reverb (WebSockets): http://localhost:8080

Si cambias `APP_PORT` o `REVERB_PORT` en `.env`, usa los nuevos puertos en las
URLs. La configuración de NGINX conserva el cabecero `Host` (incluido el puerto)
para que los assets y los formularios del admin apunten al mismo puerto.

El usuario administrador se crea automáticamente con `ADMIN_EMAIL` y
`ADMIN_PASSWORD` del fichero `.env`.

## Servicios

| Servicio | Imagen | Función |
|---|---|---|
| `app` | `php:8.3-fpm-bookworm` + NGINX + Supervisor | CRM, cola, planificador y Reverb |
| `db` | `mariadb:11.4` | Base de datos |
| `redis` | `redis:7-alpine` | Caché, sesiones, colas y broadcasting |

## Comandos útiles

```bash
docker compose ps
docker compose logs -f app
docker compose exec app supervisorctl status
docker compose restart app
docker compose down
docker compose down -v   # ¡Borra también la base de datos!
```

El contenedor `app` ejecuta la instalación inicial una sola vez. Si la base de
datos ya está instalada, omite el instalador automáticamente.

