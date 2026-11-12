# AlertaCívica — Base de datos y almacenamiento de reportes

## Motor configurado

El proyecto usa **SQLite**. No necesita un servidor MySQL para funcionar en desarrollo.

- Archivo de base de datos: `database/database.sqlite`
- Configuración: `.env`
- Variable: `DB_CONNECTION=sqlite`
- Si `DB_DATABASE` no está definida, Laravel utiliza automáticamente `database/database.sqlite`.

## Cómo inicializar o reparar la base de datos

Desde la carpeta raíz del proyecto, ejecutar:

```bash
php artisan migrate
php artisan storage:link
```

La migración `2026_11_11_000003_repair_alerts_table_for_report_storage` corrige instalaciones en las que la tabla `alerts` quedó creada sin las columnas del reporte. No elimina los registros existentes.

Si se trata de una instalación completamente nueva y la base está vacía, `php artisan migrate` también crea las tablas y agrega las categorías iniciales.

> No ejecutar `php artisan migrate:fresh` en una instalación con información real: ese comando elimina todas las tablas y sus datos.

## Dónde se guarda cada dato

| Dato | Ubicación |
|---|---|
| Usuarios y cuentas | Tabla `users` |
| Categorías | Tabla `categories` |
| Reportes, descripción, dirección, coordenadas y estado | Tabla `alerts` |
| Rutas y tipos MIME de fotos/videos | Tabla `evidences` |
| Archivos físicos de fotos/videos | `storage/app/public/evidences/` |

La tabla `evidences` relaciona cada archivo con su reporte mediante `alert_id`. Los archivos se sirven públicamente a través del enlace `public/storage` creado por `php artisan storage:link`.

## Cómo abrir y administrar SQLite gráficamente

1. Instalar **DB Browser for SQLite** (aplicación gratuita para Windows, macOS y Linux): https://sqlitebrowser.org/
2. Abrir DB Browser y elegir **Open Database / Abrir base de datos**.
3. Seleccionar el archivo `database/database.sqlite` dentro de la carpeta del proyecto.
4. En **Browse Data / Explorar datos**, seleccionar `alerts` para consultar reportes, `users` para usuarios, `categories` para categorías y `evidences` para adjuntos.
5. Para guardar cambios hechos desde DB Browser, usar **Write Changes / Escribir cambios**.

También se puede abrir el archivo con una extensión de SQLite para Visual Studio Code. No es necesario instalar phpMyAdmin: phpMyAdmin administra MySQL/MariaDB, no este archivo SQLite.

## Cómo comprobar que se guardan reportes

Después de registrar un reporte desde una cuenta autenticada:

- En DB Browser, abrir `alerts` y comprobar que aparece una fila nueva.
- Abrir `evidences` para ver los registros de los archivos adjuntos.
- Revisar `storage/app/public/evidences/` para encontrar los archivos físicos.
- En la aplicación, entrar a **Mis solicitudes** para ver los reportes de la cuenta que inició sesión.

## Si Laravel informa que no encuentra el controlador SQLite

La instalación de PHP debe tener habilitadas las extensiones `pdo_sqlite` y `sqlite3`. En XAMPP/Windows, habilitarlas en el `php.ini` que utiliza la terminal y reiniciar Apache/terminal. Comprobar con:

```bash
php -m
```

Deben aparecer `PDO` y `pdo_sqlite` (y normalmente `sqlite3`).
