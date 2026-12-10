# Laravel JWT API Login

Paquete Composer para instalar en Laravel 13 con PHP 8.3 o posterior de la rama 8.x la base de autenticación de Songbook. Incluye registro, inicio de sesión con JWT, verificación de correo, cambio y recuperación de contraseña, y consulta del usuario autenticado.

## Instalar en una aplicación nueva

Ejecutá estos comandos desde la raíz de una aplicación Laravel 13.

~~~powershell
composer require ntfrnk/laravel-jwt-api-login
php artisan vendor:publish --tag=api-scaffold
~~~

Al publicar el scaffolding, el paquete agrega `JWT_KEY` y `JWT_ENCODE` al archivo `.env` si faltan. La clave se genera con 32 bytes aleatorios y el algoritmo predeterminado es `HS256`. Los valores que ya estén definidos se conservan al volver a publicar.

Configurá el transporte de correo de Laravel para recibir los códigos de verificación y recuperación. Con la base de datos de la aplicación configurada, ejecutá lo siguiente.

~~~powershell
php artisan config:clear
php artisan route:clear
php artisan migrate
php artisan route:list --path=api/auth
~~~

El proveedor registra automáticamente las rutas publicadas en `routes/api-auth.php`. Los endpoints `GET /api/auth/me` y `POST /api/auth/change-password` esperan el encabezado `Authorization: Bearer <token>`.

## Personalizar el scaffolding

Los archivos de `stubs/` conservan su ubicación relativa en la aplicación. Por ejemplo, `stubs/app/Classes/ResponseMaker.php` se copia a `app/Classes/ResponseMaker.php`. Podés volver a publicar para agregar archivos nuevos. Laravel conserva por defecto los archivos que ya existen.

La migración usa la tabla `users` estándar y agrega las tablas de perfiles, sesiones de inicio de sesión y códigos. En aplicaciones con un esquema de usuarios personalizado o rutas de autenticación propias, revisá la integración antes de ejecutar las migraciones.

## Publicación

Validá los metadatos con `composer validate --strict` y subí el paquete a un repositorio Git público con `composer.json` en la raíz. Creá un tag de Git con el número de versión y subilo al repositorio. Registrá la URL HTTPS del repositorio en [Packagist](https://packagist.org/packages/submit). Para las versiones siguientes, subí un tag nuevo.

## Licencia

Distribuido bajo la [licencia MIT](LICENSE).
