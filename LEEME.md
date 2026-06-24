# UrbaControl MVC — Guía de Instalación
## OTB SIDUMSS NORTE PLAN A — Cochabamba, Bolivia

---

## Paso 1 — Instalar XAMPP
Descarga: https://www.apachefriends.org — inicia **Apache** y **MySQL**.

## Paso 2 — Habilitar mod_rewrite
Edita `C:\xampp\apache\conf\httpd.conf`:
- Verifica que esta línea NO tenga `#`: `LoadModule rewrite_module modules/mod_rewrite.so`
- Dentro de `<Directory "C:/xampp/htdocs">` cambia `AllowOverride None` a `AllowOverride All`
- Reinicia Apache

## Paso 3 — Copiar el proyecto
Copia esta carpeta completa a:
```
C:\xampp\htdocs\urbacontrol\
```

## Paso 4 — Crear la base de datos
1. `http://localhost/phpmyadmin` → **Nueva** → nombre `urbacontrol` → cotejamiento `utf8mb4_unicode_ci` → Crear
2. Selecciona `urbacontrol` → pestaña **SQL** → pega todo `database.sql` → Continuar

## Paso 5 — Ejecutar setup.php
```
http://localhost/urbacontrol/setup.php
```
Esto regenera las contraseñas con el PHP de tu servidor. **Elimina `setup.php` después.**

## Paso 6 — Abrir el sistema
```
http://localhost/urbacontrol/
```

| Usuario  | Contraseña | Rol |
|----------|------------|-----|
| admin    | admin  | Administrador |


---

## Estructura
```
urbacontrol/
  index.php              ← Punto de entrada único (router)
  .htaccess               ← URLs limpias
  setup.php                ← Ejecutar una vez
  database.sql
  app/
    core/        Router, Controller, Model, Auth
    controllers/ Auth, Dashboard, Registro, Activos, Historial, Buscar, Viviendas, Usuarios, Reportes
    models/      Usuario, Vivienda, IngresoTaxi, IngresoPie
    views/       Una vista PHP por módulo + layouts/main.php y layouts/login.php
  assets/
    css/app.css
    js/app.js, autocomplete.js, reportes.js
  includes/
    config.php   ← BD, URL, datos de la urbanización
```

## Configuración
Edita `includes/config.php`:
```php
define('DB_PASS', 'tu_contraseña_mysql');
define('APP_URL', 'http://localhost/urbacontrol');
```

## Acceso desde otra PC en la red
1. `ipconfig` en la PC con XAMPP → anota la IP (ej. `192.168.1.100`)
2. `httpd.conf`: cambia `Require local` por `Require all granted` → reinicia Apache
3. `config.php`: `define('APP_URL', 'http://192.168.1.100/urbacontrol');`
4. Desde otra PC: `http://192.168.1.100/urbacontrol/`

## Respaldo
`phpMyAdmin` → `urbacontrol` → **Exportar** → SQL → Continuar → guarda el archivo.
