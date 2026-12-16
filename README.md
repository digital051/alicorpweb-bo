# Alicorp Bolivia — adaptación independiente

- País de noticias y banners: `2` (Bolivia), rutas públicas `/es` y `/en`, redirección de `/bol/es` y `/bol/en`.
- Docker local: `alicorpweb-bo.local`, `pma-alicorpweb-bo.local`, base `alicorpweb_bo`. No contiene SQL ni archivos de almacenamiento S3 exportados. Importar **solamente** datos de Bolivia; promociones, usuarios y documentos no tienen filtro por país en el esquema heredado. No importar una base de Ecuador o multipaís sin separar esas tablas previamente.
- Copiar `.env.bo.example` a `.env` si no existe y completar los valores de Bolivia. `public/config.php` utiliza el MariaDB local por defecto. Para staging/pro establecer `BO_APP_ENV` y `BO_STAGING_URL` / `BO_PRO_URL` y sus variables `_DB_HOST`, `_DB_NAME`, `_DB_USER`, `_DB_PASSWORD`, `_DB_PORT` respectivas. No reutilizar credenciales o dominios de Ecuador.
- Configurar `BO_KEY_WEB_RECAPCHA`, `BO_KEY_SECRET_RECAPCHA`, `BO_KEY_MAILGUN`, `BO_CONTACT_EMAILS` (separados por coma), `BO_GITHUB_OWNER`, `BO_GITHUB_REPO`, `BO_GITHUB_TOKEN` antes de probar login/contacto/deploy. No se incorporan secretos del proyecto original. No se confirmó el repositorio remoto de Bolivia ni los dominios de staging/pro. Configurar `BO_GTM_ID` para activar el GTM de Bolivia. Revisar también GTM y contenido corporativo/legal con el cliente.

## Local

```sh
cd ~/Proyectos/php/alicorpweb-bo
docker compose up -d
docker compose exec app composer install
```
Agregar `127.0.0.1 alicorpweb-bo.local pma-alicorpweb-bo.local` a `/etc/hosts` si no existe. Importar la base Bolivia y copiar los archivos de medios de Bolivia a `public/s3` manteniendo las rutas históricas. No ejecutar despliegues antes de validar la configuración independiente.

## Validaciones

Probar inicio ES/EN, B2B, consumo masivo, contacto, noticias y detalle, CRUD/duplicado de noticias/banners, promociones, login y almacenamiento. Los módulos sin país requieren base exclusiva. Las vistas históricas no enrutadas siguen incluidas por compatibilidad; no se activa el router dinámico. Se conserva la gestión de archivos incluida en el ZIP de origen.
