# Panel de Administración - Petru Renov

Panel de administración completo para el sitio web de Petru Renov, desarrollado con PHP, MySQL y Tailwind CSS.

---

## 📚 Documentación Completa

- 📖 **[Manual de Usuario (Franceza)](USUARIO_MANUAL.md)** - Guía completa de uso del panel
- 🚀 **[Guía de Despliegue](DEPLOYMENT_GUIDE.md)** - Instrucciones detalladas de instalación y configuración
- 🧪 **[Suite de Tests](#-suite-de-tests)** - Herramientas de verificación y testing
- 🔧 **[Instalador Automático](install.php)** - Script de instalación con un click

---

## 📋 Características

### Módulos Principales

1. **Dashboard**
   - Estadísticas en tiempo real
   - Resumen de servicios activos
   - Mensajes no leídos
   - Testimoniales publicados
   - Acceso rápido a funciones principales

2. **Gestión de Servicios**
   - CRUD completo (Crear, Leer, Actualizar, Eliminar)
   - Carga de imágenes
   - Iconos SVG personalizados
   - Colores de gradiente
   - Servicios principales (destacados en home)
   - Orden de visualización
   - Estado activo/inactivo

3. **Gestión de Testimoniales**
   - CRUD completo
   - Sistema de rating (estrellas)
   - Orden de visualización
   - Estado activo/inactivo

4. **Mensajes de contact**
   - Visualización de mensajes recibidos
   - Estado leído/no leído
   - Vista detallada de cada mensaje
   - Enlaces directos para responder (email/teléfono)
   - Eliminación de mensajes

5. **Configuración del Sitio**
   - Información de contact
   - Horarios de atención
   - Meta tags SEO
   - Actualización en tiempo real

## 🚀 Instalación Rápida

### Opción 1: Instalador Automático (Recomendado)

1. Sube todos los archivos al servidor
2. Ve a: `http://tu-dominio.com/admin/install.php`
3. Sigue los pasos del instalador
4. **Elimina `install.php`** después de completar

### Opción 2: Instalación Manual (Avanzada)

Ver la **[Guía de Despliegue Completa](DEPLOYMENT_GUIDE.md)** para instrucciones detalladas.

## 🚀 Instalación (Método Anterior)

### Requisitos Previos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- XAMPP/WAMP/MAMP (para desarrollo local)

### Pasos de Instalación

1. **Base de Datos**
   ```sql
   -- Importa el archivo database.sql
   mysql -u root -p petru_renov_db < database.sql
   ```

2. **Configuración**
   - Asegúrate de que la configuración de la base de datos en [`config/database.php`](../config/database.php:1) sea correcta
   - Verifica las credenciales (DB_HOST, DB_NAME, DB_USER, DB_PASS)

3. **Usuario Administrador**
   - Usuario por defecto: `admin`
   - Contraseña por defecto: `admin123`
   - **IMPORTANTE**: Cambia la contraseña después del primer login

4. **Permisos de Carpetas**
   ```bash
   # En sistemas Unix/Linux
   chmod 777 assets/images/upload/services/
   ```

## 🧪 Suite de Tests

Después de la instalación, ejecuta los tests para verificar que todo funciona correctamente:

### Tests Disponibles

1. **[Test de Base de Datos](tests/test-database.php)**
   - URL: `/admin/tests/test-database.php`
   - Verifica: Conexión, tablas, estructura, relaciones
   - Esperado: ≥90% de tests pasados

2. **[Test de Operaciones CRUD](tests/test-crud.php)**
   - URL: `/admin/tests/test-crud.php`
   - Verifica: Create, Read, Update, Delete en todos los módulos
   - Esperado: 100% de tests pasados
   - Auto-limpieza: Sí (elimina datos de prueba)

3. **[Test de Seguridad](tests/test-security.php)**
   - URL: `/admin/tests/test-security.php`
   - Verifica: CSRF, SQL Injection, XSS, File Uploads, Sessions, Passwords
   - Esperado: ≥95% de tests pasados

4. **[Test de Frontend](tests/test-frontend.php)**
   - URL: `/admin/tests/test-frontend.php`
   - Verifica: Blog, Posts, Categorías, Tags, Multiidioma, Vistas, Paginación
   - Esperado: ≥85% de tests pasados

### Ejecutar Todos los Tests

```bash
# Visita cada URL en tu navegador:
http://tu-dominio.com/admin/tests/test-database.php
http://tu-dominio.com/admin/tests/test-crud.php
http://tu-dominio.com/admin/tests/test-security.php
http://tu-dominio.com/admin/tests/test-frontend.php
```

⚠️ **IMPORTANTE EN PRODUCCIÓN:** Elimina o renombra la carpeta `/admin/tests/` después de verificar que todo funciona.

## 🔐 Acceso al Panel

### URL de Acceso
```
http://tu-dominio.com/admin/login.php
```

O en desarrollo local:
```
http://localhost/admin/login.php
```

### Credenciales Iniciales
- **Usuario**: `admin`
- **Contraseña**: `admin123`

### Sesiones
- Tiempo de sesión: 30 minutos de inactividad
- Auto-logout por seguridad
- Protección CSRF en formularios

## 📱 Funcionalidades por Módulo

### Servicios

#### Agregar Nuevo Servicio
1. Ve a `Servicios` → `Nuevo Servicio`
2. Completa los campos:
   - **Título (ES)**: Nombre del servicio en Franceza
   - **Slug**: URL amigable (se genera automáticamente)
   - **Descripción Corta**: Para tarjetas/cards
   - **Descripción Completa**: Texto detallado
   - **Imagen**: Foto del servicio (JPG, PNG, GIF, WEBP)
   - **Icon SVG**: Código SVG del icono
   - **Colores de Gradiente**: Dos colores para el fondo
   - **Orden**: Número para posición (menor = primero)
   - **Servicio Principal**: Marcar para mostrar en home
   - **Activo**: Visible en el sitio

#### Editar Servicio
1. Ve a `Servicios` → `Lista`
2. Click en el icono de editar (lápiz)
3. Modifica los campos necesarios
4. Guarda los cambios

#### Eliminar Servicio
1. Ve a `Servicios` → `Lista`
2. Click en el icono de eliminar (papelera)
3. Confirma la eliminación

### Testimoniales

#### Agregar Testimonial
1. Ve a `Testimoniales` → `Nuevo Testimonial`
2. Completa:
   - **Nombre del Cliente**: Nombre completo
   - **Texto del Testimonial**: Opinión del cliente
   - **Calificación**: De 1 a 5 estrellas
   - **Orden**: Posición de visualización
   - **Activo**: Visible en el sitio

### Mensajes

#### Gestionar Mensajes
- **Ver**: Click en el ícono del ojo para ver detalles
- **Marcar leído/no leído**: Click en el ícono correspondiente
- **Eliminar**: Click en papelera
- **Responder**: Usa los botones en la vista detallada

### Configuración

#### Actualizar Configuración
1. Ve a `Configuración` → `General`
2. Modifica los campos necesarios:
   - **contact**: Teléfono, email, dirección
   - **Horarios**: Lunes-Viernes, Sábado, Domingo
   - **SEO**: Meta title, meta description
3. Guarda los cambios

## 🔒 Seguridad

### Características de Seguridad Implementadas

1. **Autenticación**
   - Password hashing con bcrypt (PHP `password_hash()`)
   - Sesiones PHP seguras
   - Timeout automático (30 minutos)

2. **Protección contra Ataques**
   - CSRF tokens en formularios
   - Prepared statements PDO (previene SQL Injection)
   - Validación de datos en servidor
   - Sanitización de inputs
   - Validación de extensiones de archivos

3. **Gestión de Archivos**
   - Validación de tipos de archivo
   - Nombres de archivo únicos (uniqid)
   - Limitación de extensiones permitidas
   - Carpetas de upload separadas

### Mejores Prácticas

1. **Cambiar Contraseña**
   - Accede a la base de datos
   - Ejecuta:
   ```sql
   UPDATE users 
   SET password_hash = '$2y$10$NUEVO_HASH' 
   WHERE username = 'admin';
   ```
   - Genera el hash con PHP:
   ```php
   echo password_hash('tu_nueva_contraseña', PASSWORD_DEFAULT);
   ```

2. **Backups Regulares**
   - Exporta la base de datos regularmente
   - Guarda copias de las imágenes subidas

3. **Actualizaciones**
   - Mantén PHP actualizado
   - Revisa logs de errores regularmente

## 🎨 Personalización

### Colores del Theme
```javascript
// En cada archivo PHP, el config de Tailwind está en el <head>
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: '#1F1F1F',    // Negro/Gris oscuro
                secondary: '#242424',   // Gris oscuro
                accent: '#8B6A45',     // Dorado/Bronce
            }
        }
    }
}
```

### Modificar el Sidebar
Edita [`admin/includes/sidebar.php`](includes/sidebar.php:1) para agregar/quitar enlaces.

### Agregar Nuevos Módulos
1. Crea carpeta en `/admin/tu-modulo/`
2. Crea `lista.php`, `adauga.php`, `editeaza.php`
3. Agrega enlace en [`sidebar.php`](includes/sidebar.php:1)
4. Usa los includes de header/footer

## 📂 Estructura de Archivos

```
/admin
├── index.php                    # Dashboard principal
├── login.php                    # Página de login
├── logout.php                   # Cerrar sesión
├── README.md                    # Este archivo
│
├── /includes                    # Archivos compartidos
│   ├── auth.php                 # Sistema de autenticación
│   ├── header.php               # Header del admin
│   ├── sidebar.php              # Navegación lateral
│   └── footer.php               # Footer con scripts
│
├── /servicios                   # Módulo de servicios
│   ├── lista.php                # Lista de servicios
│   ├── adauga.php               # Agregar servicio
│   └── editeaza.php             # Editar servicio
│
├── /testimoniales               # Módulo de testimoniales
│   ├── lista.php                # Lista de testimoniales
│   ├── adauga.php               # Agregar testimonial
│   └── editeaza.php             # Editar testimonial
│
├── /mensajes                    # Módulo de mensajes
│   ├── lista.php                # Lista de mensajes
│   └── view.php                 # Ver mensaje detallado
│
├── /setari                      # Módulo de configuración
│   └── general.php              # Configuración general
│
├── /blog                        # Módulo de blog
│   ├── lista.php                # Lista de publicaciones
│   ├── adauga.php               # Crear publicación
│   ├── editeaza.php             # Editar publicación
│   ├── preview.php              # Vista previa
│   ├── categorii.php            # Gestión de categorías
│   ├── tags.php                 # Gestión de etiquetas
│   └── upload-image.php         # Upload de imágenes
│
├── /media                       # Biblioteca multimedia
│   ├── index.php                # Galería principal
│   ├── upload.php               # Subir archivos
│   ├── edit.php                 # Editar metadatos
│   ├── delete.php               # Eliminar archivos
│   ├── get-files.php            # API de archivos
│   ├── picker-modal.php         # Selector de imágenes
│   ├── modal-upload.php         # Modal de subida
│   └── media.js                 # JavaScript del media library
│
├── /tests                       # Suite de tests
│   ├── test-database.php        # Test de BD
│   ├── test-crud.php            # Test CRUD
│   ├── test-security.php        # Test de seguridad
│   └── test-frontend.php        # Test frontend
│
├── /database                    # Migraciones
│   └── migrations.sql           # SQL de instalación
│
├── install.php                  # Instalador automático
├── DEPLOYMENT_GUIDE.md          # Guía de despliegue
└── USUARIO_MANUAL.md            # Manual de usuario
```

## 🐛 Solución de Problemas

### Error: "No se puede conectar a la base de datos"
- Verifica las credenciales en [`config/database.php`](../config/database.php:1)
- Asegúrate de que MySQL esté corriendo
- Comprueba que la base de datos `petru_renov_db` existe

### Error: "No se pueden subir imágenes"
- Verifica permisos de escritura en `/assets/images/upload/services/`
- Comprueba `upload_max_filesize` en `php.ini`
- Verifica `post_max_size` en `php.ini`

### Sesión Expirada Constantemente
- Verifica configuración de sesiones en `php.ini`
- Aumenta `session.gc_maxlifetime`
- Comprueba que las cookies estén habilitadas

### Página en blanco después del login
- Revisa los logs de errores de PHP
- Verifica que todos los archivos includes existan
- Comprueba permisos de archivos

## 📞 Soporte

Para problemas técnicos:
1. Revisa los logs de errores PHP
2. Consulta la documentación
3. Contacta al desarrollador

## 📝 Notas Adicionales

### Base de Datos
- El archivo [`database.sql`](../database.sql:1) contiene la estructura completa
- Incluye datos de ejemplo (3 servicios, 3 testimoniales)
- Usuario admin preconfigurado

### Características Actuales ✅

- [✅] Sistema de autenticación seguro
- [✅] Gestión de Servicios (CRUD completo)
- [✅] Gestión de Testimoniales
- [✅] Gestión de Mensajes de contact
- [✅] Sistema de Blog multiidioma (RO/ES)
- [✅] Gestión de Categorías y Tags
- [✅] Biblioteca Multimedia avanzada
- [✅] Configuración del Sitio
- [✅] Suite de Tests completa
- [✅] Documentación completa
- [✅] Instalador automático

### Futuras Mejoras
- [ ] Sistema de permisos/roles
- [ ] Editor WYSIWYG para descripciones
- [ ] Estadísticas avanzadas con gráficos
- [ ] Exportación de datos (CSV/JSON)
- [ ] Autenticación de dos factores (2FA)
- [ ] API REST para integración externa
- [ ] Versiones de contenido (control de cambios)
- [ ] Programación de publicaciones

## 🔗 Enlaces Útiles

- [📖 Manual de Usuario](USUARIO_MANUAL.md) - Guía completa de uso
- [🚀 Guía de Despliegue](DEPLOYMENT_GUIDE.md) - Instalación y configuración
- [🧪 Test de Base de Datos](tests/test-database.php) - Verificar conexión
- [🔐 Test de Seguridad](tests/test-security.php) - Auditoría de seguridad
- [🔧 Instalador](install.php) - Instalación automática

## ⚠️ Notas de Seguridad

### Antes de Producción

1. ✅ Ejecuta todos los tests y verifica que pasen
2. ✅ Cambia la contraseña del administrador
3. ✅ Elimina `install.php`
4. ✅ Elimina o renombra la carpeta `/admin/tests/`
5. ✅ Habilita HTTPS/SSL
6. ✅ Configura el archivo `.htaccess` en la raíz
7. ✅ Configura backups automáticos
8. ✅ Revisa los permisos de archivos y directorios

### Después de Producción

- 📊 Revisa los logs regularmente
- 🔄 Mantén PHP y MySQL actualizados
- 💾 Haz backups periódicos
- 🔐 Cambia contraseñas cada 3-6 meses
- 📝 Documenta cualquier cambio personalizado

## 📄 Licencia

Proyecto desarrollado para Petru Renov.
© 2026 Todos los derechos reservados.

---

**Versión**: 1.0.0
**Última actualización**: Febrero 2026
**Desarrollado con**: PHP, MySQL, Tailwind CSS
**Requiere**: PHP 7.4+, MySQL 5.7+

---

## 🎯 Inicio Rápido

1. **Instalación**: Usa [`install.php`](install.php) o sigue la [Guía de Despliegue](DEPLOYMENT_GUIDE.md)
2. **Tests**: Ejecuta la [suite de tests](#-suite-de-tests) para verificar
3. **Uso**: Consulta el [Manual de Usuario](USUARIO_MANUAL.md) para aprender a usar el panel
4. **Seguridad**: Sigue las [notas de seguridad](#-notas-de-seguridad) antes de producción

¿Problemas? Revisa la sección [🐛 Solución de Problemas](#-solución-de-problemas) o la [Guía de Despliegue](DEPLOYMENT_GUIDE.md#-solución-de-problemas).
