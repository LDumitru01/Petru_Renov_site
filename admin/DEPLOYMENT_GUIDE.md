# 📋 Guía de Despliegue - Panel de Administración

Guía completa para desplegar e instalar el panel de administración de Petru Renov.

---

## 📑 Tabla de Contenidos

1. [Pre-requisitos](#-pre-requisitos)
2. [Lista de Verificación Pre-Despliegue](#-lista-de-verificación-pre-despliegue)
3. [Configuración de Base de Datos](#-configuración-de-base-de-datos)
4. [Configuración de Archivos](#-configuración-de-archivos)
5. [Permisos de Archivos](#-permisos-de-archivos)
6. [Ejecución de Tests](#-ejecución-de-tests)
7. [Hardening de Seguridad](#-hardening-de-seguridad)
8. [Verificación Post-Despliegue](#-verificación-post-despliegue)
9. [Solución de Problemas](#-solución-de-problemas)

---

## 📦 Pre-requisitos

### Requisitos del Servidor

| Componente | Versión Mínima | Versión Recomendada |
|------------|----------------|---------------------|
| PHP | 7.4 | 8.0 o superior |
| MySQL | 5.7 | 8.0 o superior |
| Apache | 2.4 | 2.4 o superior |
| Espacio en Disco | 1 GB | 5 GB o más |

### Extensiones de PHP Requeridas

Verifica que las siguientes extensiones estén habilitadas:

```bash
# En el archivo php.ini, asegúrate de que estas extensiones estén descomentadas:
extension=pdo_mysql
extension=mysqli
extension=mbstring
extension=gd
extension=fileinfo
extension=json
extension=session
```

### Verificación de Extensiones

Puedes verificar las extensiones instaladas creando un archivo `info.php`:

```php
<?php
phpinfo();
?>
```

⚠️ **IMPORTANTE:** Elimina este archivo después de verificar.

---

## ✅ Lista de Verificación Pre-Despliegue

Marca cada ítem antes de proceder:

- [ ] Servidor web (Apache/Nginx) instalado y funcionando
- [ ] PHP 7.4+ instalado con todas las extensiones requeridas
- [ ] MySQL 5.7+ instalado y accesible
- [ ] Backup de la base de datos existente (si aplica)
- [ ] Credenciales de base de datos disponibles
- [ ] Acceso FTP/SSH al servidor
- [ ] Certificado SSL configurado (para producción)
- [ ] Nombre de dominio apuntando al servidor (para producción)

---

## 🗄️ Configuración de Base de Datos

### Paso 1: Crear Base de Datos

Conéctate a MySQL y crea la base de datos:

```sql
-- Opción A: Usando línea de comandos
mysql -u root -p

-- Dentro de MySQL:
CREATE DATABASE petru_renov CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

```sql
-- Crear usuario específico para la aplicación (recomendado para producción)
CREATE USER 'petru_admin'@'localhost' IDENTIFIED BY 'TU_CONTRASEÑA_SEGURA';
GRANT ALL PRIVILEGES ON petru_renov.* TO 'petru_admin'@'localhost';
FLUSH PRIVILEGES;
```

### Paso 2: Backup de Base de Datos Existente

⚠️ **MUY IMPORTANTE:** Si ya tienes datos, haz un backup primero:

```bash
# Backup completo
mysqldump -u root -p petru_renov > backup_$(date +%Y%m%d_%H%M%S).sql

# Verificar que el backup se creó correctamente
ls -lh backup_*.sql
```

### Paso 3: Ejecutar Migraciones

Ejecuta el archivo de migraciones que contiene toda la estructura:

```bash
# Opción A: Usando línea de comandos
mysql -u petru_admin -p petru_renov < admin/database/migrations.sql

# Opción B: Usando phpMyAdmin
# 1. Abre phpMyAdmin
# 2. Selecciona la base de datos 'petru_renov'
# 3. Ve a la pestaña "Importar"
# 4. Selecciona el archivo admin/database/migrations.sql
# 5. Haz clic en "Continuar"
```

### Paso 4: Crear Usuario Administrador

Después de ejecutar las migraciones, crea el primer usuario administrador:

```bash
# Opción A: Usar el script create-admin-user.php
# Navega a: http://tu-dominio.com/create-admin-user.php
# Completa el formulario y crea el usuario

# Opción B: Insertar directamente en MySQL
```

```sql
-- Insertar usuario admin (password: admin123)
INSERT INTO admin_users (username, email, password, created_at, updated_at) 
VALUES (
    'admin',
    'admin@petrurenov.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    NOW(),
    NOW()
);
```

⚠️ **SEGURIDAD:** Cambia la contraseña inmediatamente después del primer login.

### Paso 5: Verificar Tablas Creadas

Verifica que todas las tablas se crearon correctamente:

```sql
USE petru_renov;
SHOW TABLES;
```

Deberías ver estas tablas:
- `admin_users`
- `services`
- `testimonials`
- `blog_posts`
- `blog_categories`
- `blog_tags`
- `blog_post_tags`
- `media_library`
- `contact_messages`

---

## ⚙️ Configuración de Archivos

### Paso 1: Configurar Base de Datos

Edita el archivo [`config/database.php`](../../config/database.php):

```php
<?php
// Configuración de base de datos
define('DB_HOST', 'localhost');          // Host de la base de datos
define('DB_NAME', 'petru_renov');        // Nombre de la base de datos
define('DB_USER', 'petru_admin');        // Usuario de la base de datos
define('DB_PASS', 'TU_CONTRASEÑA_AQUÍ'); // Contraseña
define('DB_CHARSET', 'utf8mb4');

// Configuración de conexión PDO
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        error_log("Database connection error: " . $e->getMessage());
        die("Error de conexión a la base de datos. Por favor contacte al administrador.");
    }
}
?>
```

### Paso 2: Configurar Variables de Entorno

Edita el archivo [`config/env.php`](../../config/env.php):

```php
<?php
// Configuración del entorno
define('ENVIRONMENT', 'production'); // 'development' o 'production'
define('BASE_URL', 'https://petrurenov.com'); // URL base del sitio
define('ADMIN_EMAIL', 'admin@petrurenov.com'); // Email del administrador

// Configuración de sesión
define('SESSION_LIFETIME', 7200); // 2 horas en segundos
define('SESSION_NAME', 'PETRU_ADMIN_SESSION');

// Configuración de subida de archivos
define('UPLOAD_MAX_SIZE', 5242880); // 5MB en bytes
define('UPLOAD_PATH', __DIR__ . '/../assets/images/upload/');
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf']);

// Configuración de seguridad
define('CSRF_TOKEN_EXPIRE', 3600); // 1 hora
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutos

// Mostrar errores (solo en desarrollo)
if (ENVIRONMENT === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/php-errors.log');
}
?>
```

### Paso 3: Verificar Rutas de Upload

Asegúrate de que existan los directorios de upload:

```bash
# En Linux/Mac
mkdir -p assets/images/upload/blog
mkdir -p assets/images/upload/services
mkdir -p assets/images/upload/gallery
mkdir -p assets/images/upload/members
mkdir -p assets/images/upload/news
mkdir -p assets/images/upload/partners

# En Windows (CMD)
mkdir assets\images\upload\blog
mkdir assets\images\upload\services
mkdir assets\images\upload\gallery
mkdir assets\images\upload\members
mkdir assets\images\upload\news
mkdir assets\images\upload\partners
```

---

## 🔐 Permisos de Archivos

### En Servidores Linux/Unix

Establece los permisos correctos:

```bash
# Permisos para directorios
find . -type d -exec chmod 755 {} \;

# Permisos para archivos
find . -type f -exec chmod 644 {} \;

# Permisos especiales para directorios de escritura
chmod -R 775 assets/images/upload/
chmod -R 775 logs/

# Ownership (ajusta según tu configuración)
chown -R www-data:www-data .

# O si usas un usuario diferente:
# chown -R usuario:grupo .
```

### En Servidores Windows/XAMPP

1. Haz clic derecho en la carpeta `assets/images/upload`
2. Propiedades → Seguridad
3. Asegúrate de que el usuario del servidor web tenga permisos de escritura

### Verificación de Permisos

Crea un script de prueba [`test-permissions.php`](test-permissions.php):

```php
<?php
$uploadDir = __DIR__ . '/assets/images/upload/';
if (is_writable($uploadDir)) {
    echo "✓ Directorio de upload es escribible";
} else {
    echo "✗ ERROR: Directorio de upload NO es escribible";
}
?>
```

---

## 🧪 Ejecución de Tests

Después de la configuración, ejecuta la suite de tests para verificar que todo funciona:

### Test 1: Conexión de Base de Datos

```
URL: http://tu-dominio.com/admin/tests/test-database.php
```

Este test verifica:
- ✓ Conexión a la base de datos
- ✓ Existencia de todas las tablas
- ✓ Estructura de columnas
- ✓ Relaciones (Foreign Keys)

**Resultado esperado:** ≥ 90% de tests pasados

### Test 2: Operaciones CRUD

```
URL: http://tu-dominio.com/admin/tests/test-crud.php
```

Este test verifica:
- ✓ Create (crear registros)
- ✓ Read (leer registros)
- ✓ Update (actualizar registros)
- ✓ Delete (eliminar registros)
- ✓ Limpieza automática de datos de prueba

**Resultado esperado:** 100% de tests pasados

### Test 3: Seguridad

```
URL: http://tu-dominio.com/admin/tests/test-security.php
```

Este test verifica:
- ✓ Tokens CSRF
- ✓ Prevención de SQL Injection
- ✓ Prevención de XSS
- ✓ Validación de archivos
- ✓ Configuración de sesiones
- ✓ Hashing de contraseñas

**Resultado esperado:** ≥ 95% de tests pasados

### Test 4: Integración Frontend

```
URL: http://tu-dominio.com/admin/tests/test-frontend.php
```

Este test verifica:
- ✓ Posts en blog.php
- ✓ Posts individuales en post.php
- ✓ Filtrado por categorías
- ✓ Filtrado por etiquetas
- ✓ Contenido multiidioma
- ✓ Contador de vistas
- ✓ Paginación

**Resultado esperado:** ≥ 85% de tests pasados

---

## 🔒 Hardening de Seguridad

### 1. Cambiar Contraseña de Administrador

**INMEDIATAMENTE** después del primer login:

1. Ve a: Admin Panel → Configuración → Perfil
2. Cambia la contraseña por una segura:
   - Mínimo 12 caracteres
   - Mayúsculas y minúsculas
   - Números y símbolos

### 2. Configurar .htaccess

Crea/actualiza el archivo [`.htaccess`](../../.htaccess) en la raíz:

```apache
# Protección de archivos sensibles
<FilesMatch "^(\.env|config\.php|database\.php|\.htaccess|\.git)">
    Order allow,deny
    Deny from all
</FilesMatch>

# Deshabilitar listado de directorios
Options -Indexes

# Proteger admin con IP (opcional)
# <Directory "/ruta/a/admin">
#     Order deny,allow
#     Deny from all
#     Allow from 192.168.1.100
# </Directory>

# Forzar HTTPS (descomentar en producción)
# RewriteEngine On
# RewriteCond %{HTTPS} off
# RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Protección contra hotlinking
RewriteEngine on
RewriteCond %{HTTP_REFERER} !^$
RewriteCond %{HTTP_REFERER} !^http(s)?://(www\.)?petrurenov.com [NC]
RewriteRule \.(jpg|jpeg|png|gif|webp)$ - [NC,F,L]

# Headers de seguridad
<IfModule mod_headers.c>
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
</IfModule>

# Límites de subida
php_value upload_max_filesize 10M
php_value post_max_size 10M
php_value memory_limit 256M
php_value max_execution_time 300
```

### 3. Proteger Directorio Admin

Añade autenticación HTTP adicional (opcional):

```bash
# Crear archivo .htpasswd
htpasswd -c /ruta/segura/.htpasswd admin_user

# En admin/.htaccess
AuthType Basic
AuthName "Área Restringida"
AuthUserFile /ruta/segura/.htpasswd
Require valid-user
```

### 4. Configurar SSL/HTTPS

⚠️ **CRÍTICO para producción:**

```bash
# Si usas Let's Encrypt (certbot)
sudo certbot --apache -d petrurenov.com -d www.petrurenov.com

# Verificar renovación automática
sudo certbot renew --dry-run
```

### 5. Limitar Intentos de Login

Implementa rate limiting en [`admin/login.php`](login.php) (ya implementado).

### 6. Configurar Backups Automáticos

Crea un script de backup [`backup.sh`](backup.sh):

```bash
#!/bin/bash
# Backup automático de base de datos

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/ruta/a/backups"
DB_NAME="petru_renov"
DB_USER="petru_admin"
DB_PASS="TU_CONTRASEÑA"

# Crear directorio si no existe
mkdir -p $BACKUP_DIR

# Dump de base de datos
mysqldump -u$DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_backup_$DATE.sql.gz

# Eliminar backups antiguos (más de 30 días)
find $BACKUP_DIR -name "db_backup_*.sql.gz" -mtime +30 -delete

echo "Backup completado: db_backup_$DATE.sql.gz"
```

Añade a cron:

```bash
# Editar crontab
crontab -e

# Añadir línea para backup diario a las 2 AM
0 2 * * * /ruta/a/backup.sh >> /var/log/backup.log 2>&1
```

### 7. Eliminar Archivos de Test

⚠️ **IMPORTANTE:** En producción, elimina:

```bash
rm -f create-admin-user.php
rm -f test-permissions.php
rm -f info.php
rm -f debug-services.php
rm -f test-services.php
rm -rf admin/tests/
```

O renómbralos con extensión `.txt` para que no sean ejecutables.

---

## ✔️ Verificación Post-Despliegue

### Checklist Final

- [ ] Tests de base de datos pasados (≥90%)
- [ ] Tests CRUD pasados (100%)
- [ ] Tests de seguridad pasados (≥95%)
- [ ] Tests frontend pasados (≥85%)
- [ ] Login funciona correctamente
- [ ] Contraseña de admin cambiada
- [ ] HTTPS habilitado (producción)
- [ ] Archivos de test eliminados
- [ ] Backups configurados
- [ ] Permisos de archivos correctos
- [ ] .htaccess configurado
- [ ] Blog muestra contenido correctamente
- [ ] Subida de imágenes funciona
- [ ] Emails de contact funcionan

### Test Manual

1. **Login:** Accede a `/admin` y verifica login
2. **Dashboard:** Verifica que las estadísticas se muestran
3. **Crear Post:** Crea un post de prueba
4. **Verificar Frontend:** Verifica que aparece en `/blog.php`
5. **Subir Imagen:** Prueba la biblioteca multimedia
6. **Verificar Servicio:** Crea un servicio y verifica en `/services.php`
7. **contact:** Envía un mensaje de prueba
8. **Multiidioma:** Cambia entre RO/ES y verifica contenido

---

## 🔧 Solución de Problemas

### Error: "No se puede conectar a la base de datos"

**Causa:** Credenciales incorrectas o MySQL no está corriendo

**Solución:**
```bash
# Verificar que MySQL está corriendo
sudo systemctl status mysql

# Si no está corriendo, iniciarlo
sudo systemctl start mysql

# Verificar credenciales
mysql -u petru_admin -p
```

### Error: "Headers already sent"

**Causa:** Espacio en blanco antes de `<?php`

**Solución:**
- Verifica que no hay espacios/líneas antes de `<?php`
- Asegúrate de que los archivos están en UTF-8 sin BOM

### Error: "Permission denied" al subir archivos

**Causa:** Permisos incorrectos en directorio upload

**Solución:**
```bash
chmod -R 775 assets/images/upload/
chown -R www-data:www-data assets/images/upload/
```

### Error: "CSRF token mismatch"

**Causa:** Sesiones no funcionan correctamente

**Solución:**
```bash
# Verificar permisos de directorio de sesiones
chmod 1733 /var/lib/php/sessions

# O configurar directorio personalizado en php.ini
session.save_path = "/ruta/a/sessions"
```

### Error 500 en admin

**Causa:** Error de PHP

**Solución:**
1. Habilita display_errors temporalmente en `config/env.php`
2. Revisa logs: `tail -f /var/log/apache2/error.log`
3. Verifica extensiones PHP requeridas

### Las imágenes no se muestran

**Causa:** Rutas incorrectas o permisos

**Solución:**
```bash
# Verificar que existe el directorio
ls -la assets/images/upload/

# Verificar permisos
chmod -R 755 assets/images/upload/

# Verificar en código que las rutas son relativas
```

### Blog no muestra posts

**Causa:** Posts no publicados o error en consulta

**Solución:**
```sql
-- Verificar status de posts
SELECT id, title_ro, status FROM blog_posts;

-- Cambiar a publicado si es necesario
UPDATE blog_posts SET status = 'published' WHERE id = 1;
```

### Contraseña olvidada

**Solución:**
```sql
-- Resetear contraseña (password: admin123)
UPDATE admin_users 
SET password = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' 
WHERE username = 'admin';
```

---

## 📞 Soporte

Si encuentras problemas no cubiertos en esta guía:

1. Revisa los logs de errores de PHP y Apache
2. Verifica que cumples todos los pre-requisitos
3. Ejecuta los tests para identificar el área problemática
4. Consulta la documentación adicional:
   - [`README.md`](README.md) - Información general
   - [`USUARIO_MANUAL.md`](USUARIO_MANUAL.md) - Manual de usuario

---

## 📝 Notas Finales

- **Backups:** Siempre haz backup antes de actualizar
- **Seguridad:** Mantén PHP y MySQL actualizados
- **Monitoreo:** Revisa logs regularmente
- **Optimización:** Considera usar caché (Redis/Memcached) para producción
- **CDN:** Para mejor rendimiento, considera usar CDN para assets estáticos

---

## 📊 Métricas de Éxito

El despliegue se considera exitoso cuando:

- ✅ Todos los tests pasan con ≥85%
- ✅ Login funciona sin errores
- ✅ CRUD completo funciona en todos los módulos
- ✅ El frontend muestra contenido del admin
- ✅ Las imágenes se suben correctamente
- ✅ El sistema está asegurado según las mejores prácticas
- ✅ Los backups están configurados

---

**Última actualización:** Febrero 2026  
**Versión:** 1.0.0
