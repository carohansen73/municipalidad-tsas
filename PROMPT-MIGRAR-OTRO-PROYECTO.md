# Prompt para migrar otro proyecto a PHP 8.4 / Laravel 13

Copiar y pegar en una sesión nueva de Claude Code, abierta dentro de la carpeta del otro proyecto.

---

Quiero migrar este proyecto a **PHP 8.4 y al Laravel más nuevo que lo soporte** (hoy Laravel 13). Explicame cada paso mientras lo hacés, así voy entendiendo. Siempre elegí el camino más profesional y de buena práctica: es un sitio en producción, no quiero parches, forks no oficiales "por ahora" ni cosas atadas con alambre. Si tengo que modificar muchos archivos, lo hacemos.

**Entorno local (Laragon, Windows):**
- PHP 8.4.27 está instalado en paralelo en `C:\laragon\bin\php\php-8.4.27-Win32-vs17-x64\php.exe`. El PHP global sigue siendo 7.4 y no hay que tocarlo.
- En mi PowerShell tengo los alias `php84` y `composer84` (Composer 2.10.3 en `C:\laragon\bin\composer\composer84.phar`). Si desde tus herramientas no existen, usá las rutas completas y `COMPOSER_MEMORY_LIMIT=-1`, con `--no-interaction --no-scripts --no-ansi -W` cuando haga falta.
- No uses `php`/`composer` a secas: apuntan a 7.4.

**Reglas de trabajo:**
1. Trabajá en una rama nueva `migracion-php84` (creala si no existe). **Nunca hagas `git commit` ni `git push`**: reviso los cambios en Source Control de VS Code y subo a mano por FileZilla (no hay SSH ni consola en el servidor, y el estado del servidor puede diferir del repo).
2. **Nunca** corras `migrate:fresh`, `migrate:reset`, `migrate:rollback`, `db:wipe` ni nada que borre datos. Si hay que crear una migración para una tabla que ya podría existir, avisame y esperá confirmación.
3. Migrá **por saltos** (8→9→10→11→12→13), verificando que el sitio cargue en cada uno (rutas, vistas con `view:cache`, home y login con HTTP 200, CSRF sigue exigiéndose) y pedime que pruebe manualmente en los saltos importantes.
4. Al final de cada tarea, listame explícitamente qué archivos creaste, modificaste o hay que borrar, y marcá aparte los que **no aparecen en Source Control** (por ejemplo `config/*` si está en `.gitignore`).
5. Avisame antes de cualquier decisión que tenga costo o riesgo; no me hagas preguntas triviales.

**Lo que aprendí migrando `municipalidad-tsas` (aplicalo, pero verificá si corresponde):**
- Composer 2.10 bloquea versiones con avisos de seguridad; en los saltos intermedios ya sin soporte (9 y 10) instala ramas `x-dev`. Se resuelve al llegar a 12/13. Cerrá con `composer audit` limpio y `minimum-stability: stable`.
- Un `composer.json` guardado desde PowerShell 5.1 con `Set-Content -Encoding utf8` queda con BOM y se rompe: sacalo.
- Paquetes que suelen bloquear: `fruitcake/laravel-cors` (reemplazar por `\Illuminate\Http\Middleware\HandleCors`), `facade/ignition` → `spatie/laravel-ignition`, `infyomlabs/*` (sacarlo; ojo con dependencias que traía, como `laracasts/flash`, y con vistas que se resolvían por namespace de paquete), `laravelcollective/html` (tope Laravel 10) → **reemplazar por Blade nativo** (`<form>`, `@csrf`, `@method`, `old()`, `@selected`, `@checked`); no usar forks no oficiales. Para esa conversión usá un script y verificá comparando el HTML renderizado de las pantallas viejas contra las nuevas con un usuario autenticado.
- Laravel 13: `VerifyCsrfToken` pasa a extender `Illuminate\Foundation\Http\Middleware\PreventRequestForgery`. Se puede mantener la estructura vieja (Kernel, `bootstrap/app.php`).
- `spatie/laravel-permission` v6: un string en `syncPermissions`/`syncRoles` se interpreta como nombre, solo un int como id; si los formularios mandan ids, castear con `array_map('intval', ...)`. Cambia la clave de caché de permisos: hay que limpiar `storage/framework/cache/data/` en el servidor.
- Si `bootstrap/cache/packages.php` o `services.php` quedan viejos, aparecen errores "Class Facade\Ignition… not found": borrarlos y regenerar.
- Revisá que ninguna ruta de "reporte de CSP" u otras POST sin sesión pisen la cookie de sesión (hacerlas stateless).
- Revisá si algún `DB::listen` loguea todas las consultas con sus bindings (datos personales): sacarlo.
- `intervention/image` v2 sigue andando en 8.4 (con avisos). Necesita la extensión `gd` o `imagick` en el servidor.
- Revisá config de mail (SwiftMailer → Symfony Mailer) y `config/cors.php`.
- Antes de dar por cerrado: probé GET de todas las pantallas autenticadas, pero **guardar/borrar no se compara por GET**: pedime probar crear/editar/borrar en cada módulo.

**Entregables al final:**
1. Archivo `PENDIENTES-MIGRACION.md` con el estado de los saltos, cambios hechos y pendientes que no son de la migración.
2. Actualizá `CLAUDE.md` del proyecto (versión de PHP, uso de `php84`/`composer84`, convenciones nuevas).
3. Un `DEPLOY-PHP84.md` como el de `municipalidad-tsas`: requisitos del servidor (extensiones: `pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `ctype`, `json`, `fileinfo`, `xml`, `curl`, `gd`/`imagick`), cómo chequearlas y agregarlas, qué subir por FileZilla, qué borrar, qué limpiar, el `.env` de producción (`APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` igual, `LOG_LEVEL=warning`), qué probar y una tabla de síntoma/causa/solución con rollback.
4. Un `vendor/` de producción armado en una carpeta aparte, fuera del repo (`composer install --no-dev -o` sobre una copia del proyecto), para subir menos archivos y sin paquetes de desarrollo, con `bootstrap/cache/packages.php` y `services.php` regenerados.

Empezá revisando el estado actual (versión de Laravel y PHP en `composer.json`, `git status`, paquetes problemáticos) y proponeme el plan de saltos antes de tocar nada.
