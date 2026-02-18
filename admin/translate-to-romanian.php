<?php
/**
 * Script para traducir interfaz de admin de Franceza a rumano
 * Petru Renov
 */

// Directories to translate
$directories = [
    __DIR__ . '/blog',
    __DIR__ . '/includes',
    __DIR__ . '/media',
    __DIR__ . '/mensajes',
    __DIR__ . '/servicios',
    __DIR__ . '/setari',
    __DIR__ . '/testimoniales',
    __DIR__ . '/tests',
    __DIR__
];

// Translation map: Spanish => Romanian
$translations = [
    // Common messages
    'eliminado correctamente' => 'șters cu succes',
    'actualizado correctamente' => 'actualizat cu succes',
    'guardado correctamente' => 'salvat cu succes',
    'creado correctamente' => 'creat cu succes',
    'Error al' => 'Eroare la',
    'Por favor,' => 'Te rugăm,',
    'por favor' => 'te rugăm',
    
    // Common phrases
    'Panel de Administración' => 'Panou de Administrare',
    'Panou Admin' => 'Panou Admin',
    'Panel Administrativo' => 'Panou Administrativ',
    'Cerrar Sesión' => 'Deconectare',
    'Iniciar Sesión' => 'Autentificare',
    'Usuario' => 'Utilizator',
    'Contraseña' => 'Parolă',
    'Administrador' => 'Administrator',
    'Ver Sitio Web' => 'Vezi Site-ul',
    
    // CRUD operations
    'Añadir' => 'Adaugă',
    'Agregar' => 'Adaugă',
    'Editar' => 'Editează',
    'Eliminar' => 'Șterge',
    'Guardar' => 'Salvează',
    'Cancelar' => 'Anulează',
    'Volver' => 'Înapoi',
    'Buscar' => 'Caută',
    'Filtrar' => 'Filtrează',
    'Nuevo' => 'Nou',
    'Nueva' => 'Nouă',
    'Marcar como' => 'Marchează ca',
    'leído' => 'citit',
    'no leído' => 'necitit',
    'Ver' => 'Vezi',
    'Ver todos' => 'Vezi toate',
    'Responder' => 'Răspunde',
    'Descartar' => 'Elimină',
    
    // Form labels
    'Título' => 'Titlu',
    'Descripción' => 'Descriere',
    'Contenido' => 'Conținut',
    'Imagen' => 'Imagine',
    'Categoría' => 'Categorie',
    'Etiquetas' => 'Tag-uri',
    'Estado' => 'Status',
    'Fecha' => 'Dată',
    'Autor' => 'Autor',
    'Acciones' => 'Acțiuni',
    'Nombre' => 'Nume',
    'Email' => 'Email',
    'Teléfono' => 'Telefon',
    'Asunto' => 'Subiect',
    'Texto' => 'Text',
    'Comentarios' => 'Comentarii',
    'Texto alternativo' => 'Text alternativ',
    
    // Status
    'Activo' => 'Activ',
    'Inactivo' => 'Inactiv',
    'Publicado' => 'Publicat',
    'Borrador' => 'Draft',
    
    // Servicios
    'Servicios' => 'Servicii',
    'Servicio' => 'Serviciu',
    'Nuevo Servicio' => 'Serviciu Nou',
    
    // Blog
    'Blog' => 'Blog',
    'Artículo' => 'Articol',
    'Artículos' => 'Articole',
    'Posts' => 'Postări',
    'Categorías' => 'Categorii',
    
    // Mensajes
    'Mensajes' => 'Mesaje',
    'Mensaje' => 'Mesaj',
    'Leído' => 'Citit',
    'No leído' => 'Necitit',
    
    // Testimoniales
    'Testimoniales' => 'Testimoniale',
    'Testimonial' => 'Testimonial',
    'Cliente' => 'Client',
    'Valoración' => 'Rating',
    
    // Media
    'Multimedia' => 'Multimedia',
    'Subir' => 'Încarcă',
    'Archivo' => 'Fișier',
    'Archivos' => 'Fișiere',
    
    // Configuración
    'Configuración' => 'Setări',
    'Ajustes' => 'Setări',
    
    // Messages
    'No hay' => 'Nu există',
    'sin resultados' => 'fără rezultate',
    'Total' => 'Total',
    
    // Actions
    'Ver más' => 'Vezi mai mult',
    'Leer más' => 'Citește mai mult',
    'Cargar más' => 'Încarcă mai multe',
    
    // Validation
    'Campo requerido' => 'Câmp obligatoriu',
    'Ingresa' => 'Introdu',
    'Introduce' => 'Introdu',
    'Selecciona' => 'Selectează',
    
    // Time
    'Hoy' => 'Azi',
    'Ayer' => 'Ieri',
    'Hace' => 'Acum',
    
    // Various
    'intenta nuevamente' => 'încearcă din nou',
    'contacta al administrador' => 'contactează administratorul',
    'soporte técnico' => 'suport tehnic',
    'al guardar' => 'la salvare',
    'al eliminar' => 'la ștergere',
    'al actualizar' => 'la actualizare',
    'al cargar' => 'la încărcare',
    'al crear' => 'la creare',
    'al subir' => 'la încărcare',
    'al mover' => 'la mutare',
    'al fusionar' => 'la îmbinare',
    'Tu sesión ha expirado' => 'Sesiunea ta a expirat',
    'inicia sesión nuevamente' => 'autentifică-te din nou',
    'incorrectos' => 'incorecte',
    'incorrecta' => 'incorectă',
    'o contraseña' => 'sau parolă',
    'y contraseña' => 'și parolă',
    'tu usuario' => 'utilizatorul',
    'tu contraseña' => 'parola',
    'el archivo' =>  'fișierul',
    'los archivos' => 'fișierele',
    'la imagen' => 'imaginea',
    'el post' => 'postarea',
    'la categoría' => 'categoria',
    'la etiqueta' => 'tag-ul',
    'las etiquetas' => 'tag-urile',
    'el servicio' => 'serviciul',
    'el testimonial' => 'testimonialul',
    'el mensaje' => 'mesajul',
    'la configuración' => 'configurația',
    'conexión a la base de datos' => 'conexiune la baza de date',
    
    // More specific translations
    'Nombre del Client' => 'Nume Client',
    'Nombre de la Base de Datos' => 'Nume Bază de Date',
    'Nombre de Utilizator' => 'Nume Utilizator',
    'Nombre dfișierul' => 'Nume fișier',
    'Texto del Testimonial' => 'Text Testimonial',
    'Completa el formulario' => 'Completează formularul',
    'para agregar un nuevo' => 'pentru a adăuga un',
    'para agregar un' => 'pentru a adăuga un',
    'servicio' => 'serviciu',
    'artículo del blog' => 'articol de blog',
    'testimonial' => 'testimonial',
    'Verificación de' => 'Verificare',
    'Verificar' => 'Verifică',
    'existencia de' => 'existență',
    'Ver en' => 'Vezi în',
    'Ver Post' => 'Vezi Postare',
    'Ver Mesaj' => 'Vezi Mesaj',
    'Lista de' => 'Listă',
    'Mesaj de contact' => 'Mesaj de Contact',
    'Test de' => 'Test',
    'Paso' => 'Pas',
    'Versión de' => 'Versiune',
    'Actual' => 'Actual',
    'Requerido' => 'Necesar',
    'Dirección' => 'Adresă',
    'Principal' => 'Principal',
    'de Urgencias' => 'Urgențe',
    'de contact' => 'Contact',
    'Más recientes' => 'Cele mai recente',
    'Más antiguos' => 'Cele mai vechi',
    'Todo el tiempo' => 'Oricând',
    'Esta semana' => 'Săptămâna aceasta',
    'Este mes' => 'Luna aceasta',
    'Tamaño' => 'Dimensiune',
    '(Rumano)' => '(Română)',
    '(Franceza)' => '(Franceză)',
    'en rumano' => 'în română',
    'en Franceza' => 'în Franceză',
    'Descriere en' => 'Descriere în',
    'Post actualizado' => 'Postare actualizată',
    'Postări del Blog' => 'Postări Blog',
];

$count = 0;
$filesProcessed = 0;

echo "Începem traducerea...\n\n";

foreach ($directories as $directory) {
    if (!is_dir($directory)) {
        continue;
    }
    
    $files = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($directory, RecursiveDirectoryIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    
    foreach ($files as $file) {
        if ($file->isFile() && $file->getExtension() === 'php') {
            $filePath = $file->getPathname();
            
            // Skip this translation script itself
            if (basename($filePath) === 'translate-to-romanian.php') {
                continue;
            }
            
            $content = file_get_contents($filePath);
            $originalContent = $content;
            
            // Apply all translations
            foreach ($translations as $spanish => $romanian) {
                $content = str_replace($spanish, $romanian, $content);
            }
            
            // If content changed, save it
            if ($content !== $originalContent) {
                file_put_contents($filePath, $content);
                $filesProcessed++;
                echo "✓ Tradus: " . str_replace(__DIR__ . '/', '', $filePath) . "\n";
            }
        }
    }
}

echo "\n✅ Traducere completă!\n";
echo "📄 Fișiere procesate: $filesProcessed\n";
echo "\nPentru a aplica traducerile, rulează: php translate-to-romanian.php\n";
