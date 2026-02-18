# 📖 Manual de Usuario - Panel de Administración

Manual completo en Franceza para el uso del panel de administración de Petru Renov.

---

## 📑 Tabla de Contenidos

1. [Inicio de Sesión](#-inicio-de-sesión)
2. [Panel de Control](#-panel-de-control)
3. [Gestión de Servicios](#-gestión-de-servicios)
4. [Gestión de Blog](#-gestión-de-blog)
5. [Gestión de Testimoniales](#-gestión-de-testimoniales)
6. [Gestión de Mensajes](#-gestión-de-mensajes)
7. [Biblioteca Multimedia](#-biblioteca-multimedia)
8. [Configuración General](#-configuración-general)
9. [Mejores Prácticas](#-mejores-prácticas)
10. [Preguntas Frecuentes](#-preguntas-frecuentes)

---

## 🔐 Inicio de Sesión

### Acceder al Panel de Administración

1. Abre tu navegador web
2. Ve a: `https://tu-sitio.com/admin`
3. Verás la pantalla de login

### Credenciales de Acceso

- **Usuario:** El nombre de usuario proporcionado por el administrador
- **Contraseña:** Tu contraseña segura

### Primer Inicio de Sesión

Si es tu primer inicio de sesión:

1. Usa las credenciales proporcionadas
2. **Cambia tu contraseña inmediatamente:**
   - Ve a: Configuración → Perfil
   - Introduce tu contraseña actual
   - Introduce nueva contraseña (mínimo 8 caracteres)
   - Confirma la nueva contraseña
   - Haz clic en "Guardar Cambios"

### ¿Olvidaste tu Contraseña?

Contacta al administrador del sistema para resetear tu contraseña.

### Cerrar Sesión

Para cerrar sesión de forma segura:

1. Haz clic en tu nombre de usuario (esquina superior derecha)
2. Selecciona "Cerrar Sesión"
3. Serás redirigido a la página de login

⚠️ **IMPORTANTE:** Siempre cierra sesión cuando termines, especialmente en computadoras compartidas.

---

## 🏠 Panel de Control

El Dashboard es la primera pantalla que ves después de iniciar sesión.

### Estadísticas Generales

El panel muestra información en tiempo real:

- **Total de Servicios:** Número de servicios publicados
- **Total de Posts:** Número de publicaciones de blog
- **Total de Mensajes:** Mensajes de contact recibidos
- **Total de Testimoniales:** Testimonios de clientes

### Posts Recientes

Muestra las 5 publicaciones más recientes con:
- Título
- Categoría
- Estado (borrador/publicado)
- Fecha de creación
- Acciones rápidas (editar/eliminar)

### Mensajes Recientes

Lista los últimos mensajes de contact:
- Nombre del remitente
- Email
- Estado (no leído/leído)
- Fecha
- Acción rápida (ver)

### Accesos Rápidos

Botones de acceso directo:
- ➕ Nuevo Post
- ➕ Nuevo Servicio
- 📧 Ver Mensajes
- 🖼️ Biblioteca Multimedia

---

## 🔧 Gestión de Servicios

Los servicios son las diferentes ofertas de renovación que ofrece tu empresa.

### Ver Lista de Servicios

1. Ve a: **Servicios → Lista de Servicios**
2. Verás una tabla con todos los servicios existentes
3. Puedes ver: Título, Estado, Orden y Acciones

### Crear un Nuevo Servicio

1. Haz clic en **"Añadir Nuevo Servicio"**
2. Completa el formulario:

#### Información Básica

- **Título (Rumano):** Nombre del servicio en rumano
- **Título (Franceza):** Nombre del servicio en Franceza
- **Slug:** URL amigable (se genera automáticamente)

#### Descripciones

- **Descripción Corta (Rumano/Franceza):** Resumen breve (max 200 caracteres)
- **Descripción Completa (Rumano/Franceza):** Descripción detallada del servicio

#### Visual

- **Icono:** Código de icono Font Awesome (ej: `fa-paint-roller`)
  - Busca iconos en: https://fontawesome.com/icons
- **Imagen:** Haz clic en "Seleccionar Imagen" para elegir de la biblioteca

#### SEO (Opcional pero recomendado)

- **Meta Título:** Título para motores de búsqueda (max 60 caracteres)
- **Meta Descripción:** Descripción para resultados de búsqueda (max 160 caracteres)

#### Configuración

- **Estado:** 
  - ✅ Activo: El servicio se muestra en el sitio web
  - ❌ Inactivo: El servicio está oculto
- **Orden de Visualización:** Número para ordenar servicios (menor = primero)

3. Haz clic en **"Guardar Servicio"**

### Editar un Servicio

1. En la lista de servicios, haz clic en el icono **✏️ Editar**
2. Modifica los campos necesarios
3. Haz clic en **"Actualizar Servicio"**

### Eliminar un Servicio

1. En la lista de servicios, haz clic en el icono **🗑️ Eliminar**
2. Confirma la eliminación
3. El servicio se eliminará permanentemente

⚠️ **ADVERTENCIA:** La eliminación es permanente y no se puede deshacer.

---

## 📝 Gestión de Blog

El blog es donde publicas artículos, noticias y consejos para tus clientes.

### Ver Publicaciones

1. Ve a: **Blog → Lista de Posts**
2. Verás todas las publicaciones con:
   - Título
   - Categoría
   - Estado (Borrador/Publicado)
   - Vistas
   - Fecha
   - Acciones

### Filtrar Publicaciones

- **Por Estado:** Todos, Publicados, Borradores
- **Por Categoría:** Selecciona una categoría del dropdown
- **Buscar:** Usa el campo de búsqueda para encontrar posts por título

### Crear una Nueva Publicación

1. Haz clic en **"Añadir Nuevo Post"**
2. Completa el formulario:

#### Información Básica

- **Título (Rumano/Franceza):** Título del artículo
- **Slug:** URL del artículo (se genera automáticamente)
- **Categoría:** Selecciona la categoría apropiada
- **Etiquetas:** Selecciona una o más etiquetas relevantes

#### Contenido

- **Extracto (Rumano/Franceza):** Resumen breve que aparece en listados
- **Contenido (Rumano/Franceza):** Artículo completo
  - Usa el editor de texto enriquecido
  - Puedes añadir: negritas, cursivas, listas, enlaces
  - Soporta HTML básico

#### Imagen Destacada

1. Haz clic en **"Seleccionar Imagen Destacada"**
2. Se abre la biblioteca multimedia
3. Selecciona una imagen existente o sube una nueva
4. Haz clic en **"Usar esta imagen"**

#### Configuración de Publicación

- **Estado:**
  - **Borrador:** No visible públicamente (para trabajar en el artículo)
  - **Publicado:** Visible en el sitio web
- **Post Destacado:** Marca si quieres que aparezca destacado
- **Fecha de Publicación:** Programa cuándo se publicará

#### SEO

- **Meta Título:** Título para buscadores
- **Meta Descripción:** Descripción para resultados de búsqueda

3. Haz clic en **"Crear Post"**

### Vista Previa

Antes de publicar, puedes ver cómo se verá:

1. Haz clic en **"Vista Previa"**
2. Se abre una nueva pestaña mostrando cómo se verá el post
3. Cierra la pestaña y haz ajustes si es necesario

### Editar una Publicación

1. En la lista, haz clic en **✏️ Editar**
2. Modifica los campos necesarios
3. Haz clic en **"Actualizar Post"**

### Eliminar una Publicación

1. Haz clic en **🗑️ Eliminar**
2. Confirma la eliminación
3. La publicación se eliminará permanentemente

### Gestión de Categorías

Las categorías organizan tus publicaciones por temas.

#### Ver Categorías

1. Ve a: **Blog → Categorías**
2. Verás lista de todas las categorías

#### Crear Nueva Categoría

1. Haz clic en **"Añadir Categoría"**
2. Completa:
   - Nombre (Rumano/Franceza)
   - Slug (URL amigable)
   - Descripción (Rumano/Franceza)
3. Haz clic en **"Crear Categoría"**

#### Editar/Eliminar Categoría

- **Editar:** Haz clic en ✏️, modifica y guarda
- **Eliminar:** Haz clic en 🗑️ y confirma

⚠️ **NOTA:** No puedes eliminar una categoría si tiene posts asignados.

### Gestión de Etiquetas

Las etiquetas son palabras clave que describen el contenido.

#### Ver Etiquetas

1. Ve a: **Blog → Etiquetas**
2. Verás lista de todas las etiquetas con número de posts

#### Crear Nueva Etiqueta

1. Haz clic en **"Añadir Etiqueta"**
2. Completa:
   - Nombre (Rumano/Franceza)
   - Slug
3. Haz clic en **"Crear Etiqueta"**

#### Editar/Eliminar Etiqueta

- **Editar:** Modifica nombre o slug
- **Eliminar:** Elimina etiquetas no usadas

---

## ⭐ Gestión de Testimoniales

Los testimoniales muestran las opiniones de clientes satisfechos.

### Ver Testimoniales

1. Ve a: **Testimoniales → Lista**
2. Verás todos los testimonios con:
   - Nombre del cliente
   - Calificación
   - Estado
   - Orden
   - Fecha

### Añadir Nuevo Testimonial

1. Haz clic en **"Añadir Testimonial"**
2. Completa el formulario:

#### Información del Cliente

- **Nombre del Cliente:** Nombre completo o iniciales
- **Empresa:** (Opcional) Nombre de la empresa del cliente
- **Cargo:** (Opcional) Posición del cliente

#### Testimonial

- **Contenido (Rumano):** Testimonio en rumano
- **Contenido (Franceza):** Testimonio en Franceza

#### Calificación

- Selecciona estrellas: 1 a 5 ⭐
- Recomendado: 5 estrellas para testimonios positivos

#### Foto (Opcional)

- Sube una foto del cliente (opcional)
- Tamaño recomendado: 200x200 px
- Formato: JPG, PNG

#### Configuración

- **Estado:** Activo/Inactivo
- **Orden:** Número para ordenar testimonios

3. Haz clic en **"Guardar Testimonial"**

### Editar Testimonial

1. Haz clic en **✏️ Editar**
2. Modifica los campos
3. Guarda cambios

### Eliminar Testimonial

1. Haz clic en **🗑️ Eliminar**
2. Confirma la eliminación

---

## 📧 Gestión de Mensajes

Los mensajes provienen del formulario de contact del sitio web.

### Ver Mensajes

1. Ve a: **Mensajes → Lista de Mensajes**
2. Verás todos los mensajes recibidos

### Indicadores de Estado

- **🔵 No Leído:** Mensaje nuevo (fondo azul claro)
- **✅ Leído:** Mensaje ya visualizado

### Ver Detalles de un Mensaje

1. Haz clic en el mensaje o en el icono **👁️ Ver**
2. Verás:
   - Nombre del remitente
   - Email de contact
   - Teléfono (si se proporcionó)
   - Asunto
   - Mensaje completo
   - Fecha y hora de recepción

### Responder a un Mensaje

1. En el detalle del mensaje, haz clic en **"Responder por Email"**
2. Se abrirá tu cliente de email con:
   - Email del remitente en el campo "Para"
   - Asunto con "Re: [asunto original]"
3. Escribe tu respuesta y envía

### Marcar como No Leído

Si necesitas revisar un mensaje más tarde:

1. En la lista, haz clic en **↩️ Marcar como No Leído**
2. El mensaje volverá al estado "No Leído"

### Eliminar Mensaje

1. Haz clic en **🗑️ Eliminar**
2. Confirma la eliminación

⚠️ **RECOMENDACIÓN:** No elimines mensajes importantes. Guarda respuestas a clientes.

---

## 🖼️ Biblioteca Multimedia

La biblioteca multimedia gestiona todas las imágenes y archivos del sitio.

### Acceder a la Biblioteca

1. Ve a: **Biblioteca Multimedia** (menú lateral)
2. Verás todos los archivos organizados por carpetas

### Subir Nuevos Archivos

#### Subir Individual

1. Haz clic en **"Subir Archivo"**
2. Haz clic en **"Seleccionar Archivo"** o arrastra archivos
3. Selecciona el archivo de tu computadora
4. Selecciona la carpeta de destino:
   - **blog:** Imágenes para posts de blog
   - **services:** Imágenes de servicios
   - **gallery:** Galería de proyectos
   - **members:** Fotos del equipo
   - **news:** Imágenes de noticias
   - **partners:** Logos de partners
5. Haz clic en **"Subir"**

#### Subir Múltiples Archivos

1. Arrastra varios archivos a la zona de subida
2. Todos se subirán a la misma carpeta
3. Espera a que se complete la subida

### Formatos Permitidos

- **Imágenes:** JPG, JPEG, PNG, GIF, WEBP
- **Documentos:** PDF
- **Tamaño máximo:** 5 MB por archivo

### Organizar Archivos

#### Filtrar por Carpeta

1. Usa el selector de carpetas en la parte superior
2. Selecciona la carpeta que quieres ver
3. Solo se mostrarán archivos de esa carpeta

#### Buscar Archivos

1. Usa el campo de búsqueda
2. Escribe el nombre del archivo
3. Los resultados se filtrarán en tiempo real

### Ver Detalles de Archivo

1. Haz clic en una imagen
2. Verás:
   - Vista previa
   - Nombre del archivo
   - Tamaño
   - Dimensiones (ancho x alto)
   - Fecha de subida
   - URL del archivo

### Editar Información de Archivo

1. Haz clic en el archivo
2. Haz clic en **"Editar"**
3. Puedes modificar:
   - Título
   - Texto alternativo (importante para SEO)
   - Descripción
4. Haz clic en **"Guardar Cambios"**

### Insertar Imagen en Post

Cuando estás creando/editando un post:

1. Haz clic en **"Seleccionar Imagen"**
2. Se abre la biblioteca multimedia
3. Selecciona la imagen deseada
4. Haz clic en **"Usar esta imagen"**
5. La imagen se insertará automáticamente

### Eliminar Archivo

1. Selecciona el archivo
2. Haz clic en **🗑️ Eliminar**
3. Confirma la eliminación

⚠️ **ADVERTENCIA:** Si eliminas una imagen usada en un post, se romperá el enlace.

---

## ⚙️ Configuración General

### Perfil de Usuario

1. Ve a: **Configuración → Perfil** (si está disponible)
2. Puedes modificar:
   - Nombre de usuario
   - Email
   - Contraseña

#### Cambiar Contraseña

1. Introduce tu **contraseña actual**
2. Introduce tu **nueva contraseña**
3. **Confirma** la nueva contraseña
4. Haz clic en **"Guardar Cambios"**

**Requisitos de contraseña:**
- Mínimo 8 caracteres
- Al menos una mayúscula
- Al menos un número
- (Recomendado) Al menos un símbolo especial

### Configuración del Sitio

Configuración general del sitio web (varía según implementación):

- **Nombre del Sitio**
- **Descripción del Sitio**
- **Email de contact**
- **Redes Sociales**
- **Dirección Física**
- **Teléfono**

---

## ✅ Mejores Prácticas

### Para Publicaciones de Blog

1. **Títulos Atractivos**
   - Usa títulos descriptivos y llamativos
   - Máximo 60 caracteres para SEO
   - Incluye palabras clave relevantes

2. **Contenido de Calidad**
   - Mínimo 300 palabras por post
   - Usa párrafos cortos (3-4 líneas)
   - Incluye subtítulos (H2, H3)
   - Añade listas cuando sea apropiado

3. **Imágenes**
   - Usa al menos una imagen destacada
   - Optimiza imágenes antes de subir (tamaño < 500KB)
   - Usa imágenes relevantes al contenido
   - Completa el texto alternativo (Alt Text) para SEO

4. **SEO**
   - Completa meta título y descripción
   - Usa categorías y etiquetas apropiadas
   - Incluye enlaces internos a otros posts
   - URL amigable y descriptiva

5. **Publicación**
   - Usa "Borrador" mientras trabajas
   - Revisa en "Vista Previa" antes de publicar
   - Publica regularmente (al menos 1-2 posts por mes)

### Para Servicios

1. **Descripciones Claras**
   - Explica qué incluye el servicio
   - Menciona beneficios para el cliente
   - Usa lenguaje simple y directo

2. **Imágenes de Calidad**
   - Usa fotos reales de tu trabajo
   - Imágenes profesionales y limpias
   - Tamaño recomendado: 800x600 px

3. **Iconos Apropiados**
   - Usa iconos que representen el servicio
   - Mantén consistencia en el estilo
   - Ejemplos:
     - Pintura: `fa-paint-roller`
     - Baños: `fa-bath`
     - Cocinas: `fa-kitchen-set`

### Para Multimedia

1. **Organización**
   - Nombra archivos descriptivamente
   - Usa carpetas apropiadas
   - Elimina archivos no usados periódicamente

2. **Optimización**
   - Comprime imágenes antes de subir
   - Usa formatos web-friendly (JPG, PNG, WEBP)
   - Tamaño recomendado: 800-1200 px de ancho
   - Peso máximo: 500KB por imagen

3. **Nomenclatura**
   - Usa nombres descriptivos: `renovacion-cocina-moderna.jpg`
   - Evita espacios (usa guiones: `-`)
   - Evita caracteres especiales o acentos
   - Usa minúsculas

### Para Seguridad

1. **Contraseñas**
   - Usa contraseñas fuertes y únicas
   - Cámbialas cada 3-6 meses
   - No compartas tus credenciales
   - No uses la misma contraseña en otros sitios

2. **Sesión**
   - Cierra sesión cuando termines
   - No dejes la sesión abierta en computadoras públicas
   - Verifica que estás en HTTPS (candado en navegador)

3. **Cuidado con**
   - Enlaces sospechosos en emails
   - Solicitudes de contraseña por email
   - Archivos de fuentes desconocidas

---

## ❓ Preguntas Frecuentes

### ¿Cómo puedo cambiar el idioma del admin?

El admin está en Franceza. El contenido del sitio es bilingüe (Rumano/Franceza), por eso completas ambas versiones.

### ¿Puedo programar publicaciones?

Sí, en la sección de publicación de posts, puedes establecer una fecha futura.

### ¿Qué pasa si elimino accidentalmente algo?

Las eliminaciones son permanentes. No hay papelera de reciclaje. Ten cuidado al eliminar.

### ¿Cómo sé cuántas personas leen mis posts?

En la lista de posts, la columna "Vistas" muestra el número de visualizaciones.

### ¿Puedo tener múltiples administradores?

Sí, un super-administrador puede crear múltiples cuentas de usuario.

### ¿Cómo optimizo imágenes antes de subir?

Usa herramientas gratuitas como:
- TinyPNG (https://tinypng.com)
- Squoosh (https://squoosh.app)
- ImageOptim (Mac)

### ¿Por qué mi post no aparece en el sitio?

Verifica que:
- El estado sea "Publicado" (no "Borrador")
- La fecha de publicación no sea futura
- Hayas guardado los cambios

### ¿Cómo añado un video a un post?

1. Sube el video a YouTube o Vimeo
2. Copia el código de inserción (embed code)
3. En el editor del post, pega el código HTML

### ¿Puedo cambiar el orden de los servicios?

Sí, usa el campo "Orden de Visualización". Números menores aparecen primero.

### ¿Qué hago si olvido mi contraseña?

Contacta al administrador del sistema para que la resetee.

### ¿Cómo hago backup de mi contenido?

El administrador del sistema debe configurar backups automáticos. Consulta con él.

### ¿Los cambios son inmediatos?

Sí, los cambios se reflejan inmediatamente en el sitio web público.

### ¿Puedo duplicar un post existente?

Actualmente no hay función de duplicar. Debes copiar y pegar el contenido manualmente.

### ¿Cómo mejoro el SEO de mis posts?

- Completa meta título y descripción
- Usa palabras clave relevantes en el título
- Escribe contenido de calidad (min 300 palabras)
- Añade texto alternativo a imágenes
- Crea URLs descriptivas
- Usa categorías y etiquetas apropiadas
- Enlaza a otros posts relacionados

---

## 📞 Soporte Técnico

Si necesitas ayuda adicional:

1. **Consulta este manual** primero
2. **Revisa la [Guía de Despliegue](DEPLOYMENT_GUIDE.md)** para problemas técnicos
3. **Contacta al administrador del sistema** para problemas que no puedas resolver

---

## 📝 Notas Finales

- **Guarda tu trabajo frecuentemente** mientras editas posts largos
- **Usa "Vista Previa"** antes de publicar
- **Revisa ortografía** antes de publicar
- **Mantén backup** de contenido importante
- **Actualiza regularmente** para mantener el sitio fresco

---

## 🎯 Consejos de Productividad

1. **Planifica Contenido:** Crea un calendario editorial mensual
2. **Escribe en Lotes:** Redacta varios posts a la vez
3. **Reutiliza Contenido:** Convierte posts en redes sociales
4. **Analiza Resultados:** Revisa qué posts tienen más vistas
5. **Mantén Consistencia:** Publica regularmente para mejor SEO

---

**Última actualización:** Febrero 2026  
**Versión:** 1.0.0

¡Gracias por usar el Panel de Administración de Petru Renov! 🏠🔧
