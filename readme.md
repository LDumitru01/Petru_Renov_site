#

---

# Estructura del proyecto

Estructura recomendada:

/petru-renov
│
├── index.php
├── services.php
├── contact.php
├── about-us.php
│
├── /includes
│   ├── header.php
│   ├── footer.php
│
├── /assets
│   ├── /css
│   │   └── styles.css
│   │
│   ├── /images
│   │   └── logo.png
│
└── README.md

---



# Objetivos del diseño

El sitio está diseñado para:

* Parecer una empresa real profesional
* Generar confianza
* Convertir visitantes en clientes
* Cargar rápido
* Funcionar en todos los dispositivos

---

# Características principales

Diseño premium
Responsive completo
Código limpio
Arquitectura escalable
Preparado para SEO
Preparado para expansión

---

# Reglas de Código

**IMPORTANTE - Leer antes de hacer cambios:**

1. **Estructura de Archivos:**
   - Cada página principal (index.php, services.php, etc.) debe contener SOLO includes y configuración de Tailwind
   - Cada sección debe estar en un archivo separado en /includes/sections/
   - Ejemplo: hero section en /includes/sections/home-hero.php

2. **Iconos y Gráficos:**
   - NUNCA usar emojis (🏠, 🎨, etc.)
   - SIEMPRE usar SVG para todos los iconos
   - Los SVG deben ser inline en el código

3. **CSS:**
   - Usar SOLO Tailwind CSS (via CDN)
   - NO crear archivos CSS personalizados

4. **Estilo de Diseño:**
   - SIEMPRE usar diseño pătrat (NO rounded)
   - Botones: NO usar rounded-full, rounded-lg, etc.
   - Cards y containers: NO usar rounded
   - Mantener líneas rectas y ángulos de 90 grados

---

# Futuras mejoras posibles

Formulario funcional conectado a email
Panel de administración
Galería de proyectos
Versiones multilingües
Integración con Google Maps

---

# Autor

Proyecto desarrollado para:

Petru Renov

Ubicación:
Wemmel 1780, Bélgica

---

# Licencia

Este proyecto es propiedad exclusiva de Petru Renov.

Uso permitido únicamente para la empresa Petru Renov.
