# Deploy a PHP 8.4 / Laravel 13 — guía completa

Rama: `migracion-php84`. Este documento es para el día del deploy. **No subir nada hasta que los otros 3 sitios del mismo servidor estén migrados**, porque el cambio de versión de PHP en el servidor afecta a todos a la vez.

Estado verificado en local (2026-10-27): `composer audit` sin avisos, 192 rutas cargan, home y login responden 200, CSRF activo, 68 pantallas del CMS comparadas contra las vistas viejas sin diferencias.

---

## 0. Orden general

1. Migrar los otros 3 sitios y probarlos en local con `php84`.
2. Backup de los 4 sitios (archivos + bases).
3. Cambiar PHP a 8.4 en el servidor (panel del hosting).
4. Subir este sitio (sección 3).
5. Limpiar caches (sección 4).
6. Probar (sección 6).
7. Si algo falla: sección 7.

---

## 1. Requisitos del servidor (controlar ANTES de cambiar la versión)

Laravel 13 + las librerías del proyecto necesitan estas **extensiones de PHP** activas en el PHP 8.4 del servidor:

| Extensión | Para qué sirve |
|---|---|
| `pdo_mysql` | Conectarse a la base MySQL. Sin esto el sitio no abre. |
| `mbstring`, `openssl`, `tokenizer`, `ctype`, `json`, `fileinfo`, `xml`/`dom`, `session`, `curl` | Las pide Laravel. Casi siempre vienen activas. |
| `gd` (o `imagick`) | La usa `intervention/image` para procesar imágenes subidas (`app/Municipalidad/FileManagement.php`, `Image::make($file)`). Sin esto fallan las **subidas de imágenes** (noticias, eventos, etc.); el resto del sitio anda. `config/image.php` tiene `'driver' => 'gd'`. |

### ¿Cómo sé si están?
Opción A (la más simple, en el panel): cPanel / Plesk → **"Select PHP Version"** / **"Selector de PHP"** / **"Extensiones PHP"** → elegir 8.4 → ver la lista con casillas. Las activas están tildadas.

Opción B (con un archivo temporal): crear `public/chequeo.php` con:
```php
<?php
foreach (['pdo_mysql','mbstring','openssl','tokenizer','ctype','json','fileinfo','xml','dom','curl','gd','imagick'] as $e) {
    echo $e . ': ' . (extension_loaded($e) ? 'OK' : 'FALTA') . "<br>";
}
echo 'PHP ' . PHP_VERSION;
```
Subirlo, abrir `https://tu-dominio/chequeo.php`, y **borrarlo de inmediato** (no dejarlo online).

### ¿Cómo lo agrego si falta?
- En el mismo selector de PHP del panel: tildar la casilla de la extensión y guardar.
- Si el panel no deja: pedirle al soporte del hosting "activar la extensión `gd` (o `pdo_mysql`, etc.) en PHP 8.4 para mi cuenta".
- **Si `gd` no se puede pero `imagick` sí**: cambiar en `config/image.php` `'driver' => 'gd'` por `'driver' => 'imagick'` (acordate que `config/` no aparece en Source Control: subirlo a mano).
- Si ninguna de las dos está disponible: las subidas de imágenes no van a funcionar; hay que resolverlo con el hosting antes de subir.

---

## 2. Antes de subir

- [ ] Backup de los archivos del sitio (bajar la carpeta completa por FileZilla) y de la base (phpMyAdmin → Exportar).
- [ ] Anotar el `.env` actual del servidor (guardar una copia).
- [ ] Idealmente probar primero en un subdominio/carpeta de prueba con el mismo PHP 8.4.
- [ ] Elegir un horario de poco tráfico.

---

## 3. Qué subir por FileZilla

### 3.1 Paquete de deploy ya armado (para `vendor/`)
Carpeta fuera del repo: `C:\laragon\deploy-php84\site`. Es una copia del proyecto con `vendor/` instalado **solo de producción** (7.170 archivos, 28,8 MB, vs. 9.767 archivos / 69 MB del vendor de desarrollo; no incluye phpunit, ignition, etc.). También tiene `bootstrap/cache/packages.php` y `services.php` generados sin paquetes de desarrollo. Probado: 192 rutas, home 200.

**Subir de esa carpeta:**
- `vendor/` completo (primero borrar el `vendor/` del servidor — ver sección 5 — para que no queden paquetes viejos).
- `bootstrap/cache/packages.php` y `bootstrap/cache/services.php`.

**Si cambia `composer.lock` o hay que regenerarla:** (PowerShell)
```powershell
$src='C:\laragon\www\municipalidad-tsas'; $dst='C:\laragon\deploy-php84\site'
Remove-Item $dst -Recurse -Force
New-Item -ItemType Directory -Force $dst | Out-Null
robocopy $src $dst /E /XD vendor node_modules .git storage public\storage /XF .env laravel.log /NFL /NDL /NJH /NJS /NP
New-Item -ItemType Directory -Force "$dst\storage\framework\views","$dst\storage\framework\cache\data","$dst\storage\framework\sessions","$dst\storage\logs"
Remove-Item "$dst\bootstrap\cache\*.php" -Force
Set-Location $dst
$env:COMPOSER_MEMORY_LIMIT='-1'
$env:PATH='C:\laragon\bin\php\php-8.4.27-Win32-vs17-x64;'+$env:PATH
php84 C:\laragon\bin\composer\composer84.phar install --no-dev -o --no-interaction
```
(o `composer84 install --no-dev -o` con los alias del perfil de PowerShell).

### 3.2 Archivos modificados del proyecto
Desde `C:\laragon\www\municipalidad-tsas` (en VS Code → Source Control se ven todos salvo `config/app.php`):

**Raíz**
- `composer.json`
- `composer.lock`

**Configuración — ⚠️ NO aparece en Source Control (`config/*` está en `.gitignore`)**
- `config/app.php` (se quitaron los alias `Form` y `Html`)
- `config/image.php` solo si hubo que pasar a `imagick` (ver sección 1)

**App**
- `app/Http/Controllers/AppBaseController.php`
- `app/Http/Controllers/PermissionController.php`
- `app/Http/Controllers/RolController.php`
- `app/Http/Kernel.php`
- `app/Http/Middleware/VerifyCsrfToken.php`
- `app/Providers/AppServiceProvider.php` (namespace de vistas `adminlte-templates`; se quitó el log de SQL)

**Rutas**
- `routes/web.php` (`/csp-report` sin sesión: soluciona los deslogueos aleatorios)

**Vistas (89 archivos)**
- `resources/views/auth/passwords/confirm.blade.php`
- Todo `resources/views/cms/**` modificado: archivos, aviso_oficial, boletin_oficial, categorias, convocatorias, eventos, fdt (licitaciones, tickets…), grillas, instituciones, line_ups, noticias, reporte_economico, rols, seccion_informacion, situacion_financiera, talleres, usuarios. Subir **la carpeta `resources/views/cms/` completa** es más simple que ir archivo por archivo (si en el servidor no hay vistas de `cms` propias que no estén en el repo).

**No subir** (solo referencia local): `PENDIENTES-MIGRACION.md`, `DEPLOY-PHP84.md`, `CLAUDE.md`, `PLAN-MEJORAS.md`.

### 3.3 `.env` del servidor (editar a mano, no se sube el local)
- [ ] `APP_ENV=production`
- [ ] `APP_DEBUG=false` (con `true` se filtran claves y rutas en los errores)
- [ ] `APP_KEY` **el mismo de siempre** (si cambia se invalidan sesiones y datos cifrados)
- [ ] `APP_URL=https://dominio-real`
- [ ] `LOG_LEVEL=warning` (el local está en `debug`)
- [ ] `SESSION_SECURE_COOKIE=true` si el sitio va por HTTPS
- [ ] Las variables de BD (`DB_*`) y mail (`MAIL_*`) quedan como están
- [ ] No renombrar `CACHE_DRIVER`, `FILESYSTEM_DRIVER`, `BROADCAST_DRIVER`: `config/` usa esos nombres

---

## 4. Qué limpiar en el servidor DESPUÉS de subir
Borrar el **contenido** (no la carpeta) de:
- `storage/framework/views/`
- `storage/framework/cache/data/` (importante: Spatie permission v6 cambió la clave de caché de permisos)
- (opcional) `storage/framework/sessions/` — las sesiones actuales se pueden cerrar igual; habrá que volver a loguearse.
- `storage/logs/laravel.log` si pesa mucho (localmente llegó a 43 MB por el log de SQL que ya se eliminó). Los `csp-*.log` crecen por el relevamiento de CSP; ver CLAUDE.md.

Si algo no se refleja: borrar también `bootstrap/cache/*.php` **excepto** subir de nuevo `packages.php` y `services.php` del paquete de deploy (si se borran y no se regeneran, Laravel los recrea solo, pero entonces incluiría paquetes de desarrollo si el vendor los tuviera; con el vendor no-dev no pasa).

---

## 5. Qué borrar en el servidor
- [ ] `vendor/` entero antes de subir el nuevo (para que no queden paquetes eliminados).
- [ ] Paquetes que ya no existen (se van con el borrado de `vendor/`): `laravelcollective/html`, `infyomlabs/*`, `fruitcake/laravel-cors`, `facade/ignition`.
- [ ] Cualquier `public/chequeo.php` / `phpinfo.php` que hayas subido.
- [ ] (opcional, local) `config/infyom/` ya no se usa; si existe en el server se puede borrar.

---

## 6. Qué probar después de subir
Sitio público:
- [ ] Home carga con estilos, sin error 500.
- [ ] Noticias (listado y detalle), eventos, boletín oficial, avisos, transparencia fiscal, Fiesta del Trigo, menús/secciones.
- [ ] Buscador, formularios públicos si hay.

CMS (con usuario Admin y con otro rol):
- [ ] Login y logout.
- [ ] **Navegar 10 minutos sin que te mande al login** (era el bug de `/csp-report`).
- [ ] Noticias: crear con imágenes (usa `intervention/image`), editar, borrar.
- [ ] Roles: crear/editar rol y tildar permisos; `Permisos`; Usuarios: crear/editar asignando rol.
- [ ] Eventos (con archivo), boletín oficial, avisos, categorías, archivos, talleres, grillas, line-up, convocatorias, FDT tickets/licitaciones: crear, editar y **borrar** uno de cada uno.
- [ ] Un usuario con rol limitado: que solo vea lo permitido.
- [ ] `/seccionInformacion`, `/edit-section/{id}`: ver nota de pendientes (el módulo es raro, revisar luego).
- [ ] Revisar `storage/logs/laravel.log` por errores nuevos.
- [ ] Encabezado CSP report-only sigue activo (ver CLAUDE.md).

---

## 7. Si algo falla

| Síntoma | Causa probable | Qué hacer |
|---|---|---|
| Pantalla en blanco o "Your PHP version … does not satisfy" | El dominio sigue en PHP < 8.3 | Poner PHP 8.4 en el panel |
| Error 500 sin detalle | Falta una extensión o caché vieja | Mirar `storage/logs/laravel.log` y revisar sección 1 y 4 |
| "could not find driver" | Falta `pdo_mysql` | Activarla (sección 1) |
| Falla al subir imágenes: "GD Library extension not available" / "Driver not found" | Falta `gd` | Activar `gd`; o `imagick` + `'driver' => 'imagick'` en `config/image.php` |
| "Class … not found" / "Facade\Ignition…" | `vendor/` mezclado o caché de paquetes vieja | Borrar `vendor/` del server, resubir completo; subir `packages.php`/`services.php` del paquete de deploy |
| "No hint path defined for [flash]" o `[adminlte-templates]` | Falta `AppServiceProvider.php` nuevo o `composer.json`/`vendor` desactualizado | Subir `app/Providers/AppServiceProvider.php` y el vendor |
| `PermissionDoesNotExist` al guardar rol | Falta `RolController.php`/`PermissionController.php` nuevos | Subirlos |
| 419 "Page expired" en formularios | Falta `VerifyCsrfToken.php` nuevo, o caché de sesión | Subirlo; limpiar caches; recargar la página |
| Te manda seguido al login | Falta `routes/web.php` nuevo (`/csp-report` sin sesión) | Subirlo |
| Permisos "raros" o usuarios sin acceso | Caché de permisos vieja | Borrar `storage/framework/cache/data/` |
| Cambios de vistas que no se ven | Vistas compiladas viejas | Borrar `storage/framework/views/` |
| Nada de lo anterior | — | **Rollback**: PHP 7.4 en el panel + restaurar el backup de archivos (y base si hiciera falta) |

---

## 8. Pendientes que NO bloquean el deploy (ver `PENDIENTES-MIGRACION.md`)
Imágenes base64 en Summernote (límite de 64 KB en `noticias.descripcion`), revisar ABM de secciones, Open Graph/Twitter Cards, `intervention/image` v3/v4, mail (SwiftMailer → Symfony Mailer: probar un envío si el sitio manda mails), `config/cors.php`, estilos lentos en `artisan serve`, CSP real (mes de relevamiento ya vencido: ver CLAUDE.md), HSTS y headers.
