# Pendientes — migración a PHP 8.4 / Laravel nuevo

Rama de trabajo: `migracion-php84`. Entorno local: `php84` y `composer84` (alias en el perfil de PowerShell), Composer 2.10.3.

## Estado de la migración

- [x] Laravel 8.83 → **9.52** corriendo sobre PHP 8.4 (home, rutas y login verificados).
- [x] Laravel 9 → **10.50.3** (php `^8.1`, sluggable ^10, tinker ^2.8, ignition ^2, collision ^7). Nota: Composer 2.10 bloquea las versiones con avisos de seguridad, por eso en los pasos intermedios (9 y 10, ya sin soporte) instala la rama `x-dev` y no un tag. Se resuelve al llegar a una versión soportada (12/13).
- [x] Laravel 10 → **11.57** (php `^8.2`, sluggable ^11, sanctum ^4, spatie/laravel-permission ^6, collision ^8, phpunit ^10.5). `laravelcollective/html` (tope Laravel 10) se reemplazó por el fork drop-in `rdx/laravelcollective-html` (mismo namespace `Collective\Html`). Se mantiene la estructura vieja de app (Kernel, `bootstrap/app.php`), que Laravel 11 todavía acepta.
  - Spatie v6 interpreta un string como *nombre* y solo un int como *id*: se corrigió `syncPermissions`/`syncRoles` con ids de formulario en `RolController` (store/update) y `PermissionController@store` usando `array_map('intval', ...)`. `UserController` no necesitó cambio (el formulario manda el nombre del rol).
  - Al subir `spatie/laravel-permission` 5 → 6 cambió la clave de caché de permisos: en el server hay que borrar `storage/framework/cache/data/` (o correr `/clear-cache`) y probar login/roles. Probar CMS logueado con distintos roles.
- [x] Laravel 11 → **12.70.1** (versión estable etiquetada; sluggable ^12, phpunit ^11.5, tinker ^2.10). `composer audit`: sin avisos de seguridad.
- [x] Laravel 12 → **13.38.0** (objetivo original: el Laravel más nuevo que soporte PHP 8.4). php `^8.3`, sluggable ^13, tinker ^3. `VerifyCsrfToken` (deprecated) → `PreventRequestForgery`. `minimum-stability` vuelto a `stable`. `composer audit` limpio.
- [x] **`Form::` reemplazado por Blade nativo en las 86 vistas y `laravelcollective-html` (y su fork) eliminado del proyecto** (composer.json, lock, vendor y los alias `Form`/`Html` de `config/app.php`). Se hizo con un conversor revisado y se verificó renderizando 68 pantallas del CMS (listados, crear, editar, con datos reales y usuario Admin) con las vistas viejas vs. las nuevas, comparando campo por campo: 0 diferencias salvo las intencionales (`<input type="submit">` → `<button type="submit">`; en roles, cada checkbox de permiso tiene su `id` y su `<label for>` apunta a él, antes apuntaban todos a un `for` inexistente).
  - Los POST/PUT/DELETE (guardar, borrar) no se pueden comparar por GET: hay que probarlos a mano en cada módulo.
  - Convención nueva para formularios: `<form method="POST" action="{{ route(...) }}">` + `@csrf` (+ `@method('PATCH'|'DELETE')`), valores con `old('campo', $modelo->campo ?? '')`, `@selected` / `@checked`.
- [ ] Probar el CMS logueado completo (listar, crear, editar, borrar en cada módulo) en cada salto.
- [x] `CLAUDE.md` actualizado a PHP 8.4 / Laravel 13 (versión de PHP, Composer, formularios Blade, InfyOm eliminado).

## Cambios ya hechos en el salto 8 → 9

- `composer.json`: se quitaron `fruitcake/laravel-cors`, `infyomlabs/laravel-generator` e `infyomlabs/adminlte-templates`; `facade/ignition` → `spatie/laravel-ignition`; se agregó `laracasts/flash` como dependencia propia (antes llegaba vía InfyOm).
- `app/Http/Controllers/AppBaseController.php`: se reemplazó `ResponseUtil` de InfyOm por los arrays equivalentes (misma respuesta JSON).
- `app/Http/Kernel.php`: middleware CORS ahora `\Illuminate\Http\Middleware\HandleCors`.
- `app/Providers/AppServiceProvider.php`: se registra el namespace de vistas `adminlte-templates` apuntando a `resources/views/vendor/adminlte-templates`.

## Pendientes de mejora (no son de la migración)

### Imágenes en noticias (Summernote) — `Data too long for column 'descripcion'`
- La columna `noticias.descripcion` es `TEXT` (64 KB). Summernote pega las imágenes como base64 dentro del HTML y supera ese límite. Pasaba también antes de migrar.
- Solución recomendada: usar el callback `onImageUpload` de Summernote, subir la imagen como archivo (reutilizando `App\Municipalidad\FileManagement`, en `storage/app/public/...`) y guardar solo la URL en el HTML. Requiere una ruta nueva de subida.
- Alternativa rápida (no recomendada): `ALTER TABLE noticias MODIFY descripcion MEDIUMTEXT`. Hay que avisar antes (tabla creada a mano) y correrlo también en producción.
- Revisar si pasa lo mismo en otros módulos que usan Summernote (eventos, etc.).

### Noticias: mejoras del formulario y de la vista pública
- **Inputs de imagen del CMS** (`resources/views/cms/noticias/fields.blade.php`): hoy dejan elegir archivos que no son imágenes y recién al guardar falla la validación. Revisar qué extensiones/mimes acepta realmente el backend (Form Request o controlador) y limitar el `accept` de los 5 inputs a esas mismas extensiones (hoy solo el primero tiene `accept="image/*"`).
- **Vista pública, detalle de noticia**: se muestra un ícono por cada categoría y queda feo. Mostrar un solo ícono para todas las categorías.
- **Vista pública, detalle de noticia**: acomodar la sección de "compartir noticia".
- **Vista previa al compartir enlaces (Open Graph + Twitter Cards)**: configurar las metaetiquetas `og:*` y `twitter:*` para que al compartir un enlace (WhatsApp, Facebook, X, etc.) aparezcan el título, la descripción y la imagen correctos. Empezar por el detalle de noticia (título, extracto de la descripción sin HTML, primera imagen con URL absoluta) y definir valores por defecto para el resto del sitio. Verificar con los depuradores de Facebook/X.

### Errores que ya existían en el CMS — CORREGIDOS
Fallaban igual en `main` (vistas generadas con nombres de ruta/vista mal escritos). Corregidos y verificados con HTTP 200: `cms/seccion_informacion/edit`, `cms/reporte_economico/show`, `cms/situacion_financiera/show`, `cms/rols/show` (layout `cms.layouts.app`, rutas e includes con el nombre correcto, botón "Volver"/"Cancelar") y `auth/passwords/confirm` (se quitó el enlace "Forgot Your Password?", cuya ruta está deshabilitada).

### ABM de Secciones de información (revisar y probablemente rehacer)
- Al probar la edición de una sección se vio que el flujo es raro: hay dos caminos de edición (`/seccionInformacion/{id}/edit` del resource, que estaba roto por una ruta mal escrita, y `/edit-section/{seccion}` → `indexSection`, que es el que se usa de verdad). La pantalla `edit` del resource solo se arregló para que no dé 500.
- Pendiente: revisar cómo funciona el módulo en general (controlador, repositorio, vistas `cms/seccion_informacion/*`, relación con las secciones públicas) y decidir si se rehace siguiendo el patrón Fdt (Eloquent directo + Form Requests + Policies). Hacerlo como tarea aparte.

### Backoffice
- AdminLTE 3.1 se carga por CDN y es independiente de la versión de Laravel; no hay urgencia de cambiarlo.
- Si se quiere modernizar el CMS, hacerlo como etapa aparte, después de estabilizar la migración (por ejemplo evaluar Filament).

### Dependencias
- `laravelcollective/html` (y el fork `rdx/...`) ya fueron eliminados: los formularios son Blade nativo.
- `composer audit`: hay 6 avisos de seguridad en 1 paquete. Revisar al terminar los saltos.
- `intervention/image` ^2.7 sigue andando en 8.4 (con avisos). Evaluar subir a v3.
- `config/infyom/laravel_generator.php` quedó sin uso; se puede borrar.
- Revisar `config/cors.php` y la config de mail (SwiftMailer salió en Laravel 9, ahora es Symfony Mailer).

### Estilos tardan en cargar (flash de contenido sin estilo)
- Observado en local con `php84 artisan serve` (2026-10-26): en cualquier página los estilos tardan unos segundos y se ve la página "rota" hasta que cargan.
- Hipótesis: `artisan serve` es de un solo hilo y lento con muchos assets; también pueden influir CDNs externos y el preloader. Comparar sirviendo el sitio por Laragon (Apache) y con `main` en PHP 7.4 antes de tocar nada.
- Si persiste en Apache, revisar el orden de carga de CSS/JS en los layouts (el commit `a39e7e1` ya adelantó el estilo del preloader), los recursos con SRI y la cantidad de requests externos.

### Otros
- ~~`DB::listen` que logueaba cada SQL~~ — eliminado de `AppServiceProvider` (también registraba los bindings, o sea datos personales y hashes, en `laravel.log`).

## Deploy (recordatorio)

- ⚠️ **`config/app.php` está modificado pero NO aparece en Source Control** (`.gitignore` línea 17: `/config/*`). Cambio: se quitaron los alias `Form` y `Html` (Collective). Hay que subirlo a mano. Si no se sube no rompe nada (los alias son de carga perezosa), pero queda inconsistente. Ojo también con otros archivos de `config/` y con `.env`: tampoco se versionan.

- No hay SSH ni Composer en el servidor: al terminar hay que subir por FileZilla `vendor/` completo, `composer.json`, `composer.lock`, `bootstrap/cache/` (o borrarlo en el server) y todos los archivos modificados.
- Verificar en el server que el PHP activo del sitio sea 8.4 antes de subir.
- Hacer backup del sitio actual (código y base) antes de subir.

## Paquete de deploy preparado (2026-10-27)
- Carpeta `C:\laragon\deploy-php84\site` (fuera del repo): copia del proyecto con `vendor/` instalado con `composer install --no-dev -o` (7.170 archivos, 28,8 MB, contra 9.767 archivos / 69 MB del vendor de desarrollo) y `bootstrap/cache/packages.php` y `services.php` generados sin paquetes de desarrollo. Probado: 192 rutas, home 200.
- Regenerar si cambia `composer.lock`.

> La guía completa del día del deploy (qué subir, qué borrar, qué controlar, qué probar y cómo resolver fallas) está en `DEPLOY-PHP84.md`.
