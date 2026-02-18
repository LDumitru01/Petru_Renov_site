<?php
/**
 * Adaugă Serviciu Nou
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Adaugă Serviciu';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $titlu_es = trim($_POST['titlu_es'] ?? '');
    $slug = trim($_POST['slug'] ?? '');
    $descriere_scurta = trim($_POST['descriere_scurta'] ?? '');
    $descriere_completa = trim($_POST['descriere_completa'] ?? '');
    $icon_svg = trim($_POST['icon_svg'] ?? '');
    $culoare_gradient_1 = trim($_POST['culoare_gradient_1'] ?? '#1F1F1F');
    $culoare_gradient_2 = trim($_POST['culoare_gradient_2'] ?? '#242424');
    $activ = isset($_POST['activ']) ? 1 : 0;
    $ordine = intval($_POST['ordine'] ?? 0);
    $is_principal = isset($_POST['is_principal']) ? 1 : 0;
    
    // Auto-generate slug if empty
    if (empty($slug) && !empty($titlu_es)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $titlu_es), '-'));
    }
    
    // Validation
    if (empty($titlu_es)) {
        $error = 'El título es obligatorio.';
    } elseif (empty($slug)) {
        $error = 'El slug es obligatorio.';
    } else {
        $conn = get_pdo_connection();
        
        if ($conn) {
            try {
                // Check if slug exists
                $stmt = $conn->prepare("SELECT id FROM servicii WHERE slug = ?");
                $stmt->execute([$slug]);
                if ($stmt->fetch()) {
                    $error = 'Este slug ya está en uso. Te rugăm, elige otro.';
                } else {
                    // Handle image upload
                    $imagine_path = '';
                    if (isset($_FILES['imagine']) && $_FILES['imagine']['error'] === UPLOAD_ERR_OK) {
                        $upload_dir = __DIR__ . '/../../assets/images/upload/services/';
                        if (!is_dir($upload_dir)) {
                            mkdir($upload_dir, 0777, true);
                        }
                        
                        $file_extension = strtolower(pathinfo($_FILES['imagine']['name'], PATHINFO_EXTENSION));
                        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                        
                        if (in_array($file_extension, $allowed_extensions)) {
                            $file_name = uniqid() . '_' . uniqid() . '.' . $file_extension;
                            $file_path = $upload_dir . $file_name;
                            
                            if (move_uploaded_file($_FILES['imagine']['tmp_name'], $file_path)) {
                                $imagine_path = 'assets/images/upload/services/' . $file_name;
                            }
                        }
                    }
                    
                    // Insert into database
                    $stmt = $conn->prepare("
                        INSERT INTO servicii (titlu_es, slug, descriere_scurta, descriere_completa, imagine, icon_svg, 
                                             culoare_gradient_1, culoare_gradient_2, activ, ordine, is_principal)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");
                    
                    $stmt->execute([
                        $titlu_es,
                        $slug,
                        $descriere_scurta,
                        $descriere_completa,
                        $imagine_path,
                        $icon_svg,
                        $culoare_gradient_1,
                        $culoare_gradient_2,
                        $activ,
                        $ordine,
                        $is_principal
                    ]);
                    
                    header('Location: lista.php?success=1');
                    exit;
                }
            } catch (PDOException $e) {
                error_log("Insert error: " . $e->getMessage());
                $error = 'Eroare la salvarea serviciului: ' . $e->getMessage();
            }
        } else {
            $error = 'Error de conexiune la baza de date.';
        }
    }
}

// Include header
include __DIR__ . '/../includes/header.php';
?>

<!-- Add Service Form -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Adaugă Nou Serviciu</h2>
            <p class="text-gray-600 mt-1">Completează formularul pentru a adăuga un serviciu</p>
        </div>
        <a href="lista.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            ← Înapoi
        </a>
    </div>
    
    <!-- Error Message -->
    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <!-- Form -->
    <form method="POST" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm">
        <div class="p-6 space-y-6">
            <!-- Titlu -->
            <div>
                <label for="titlu_es" class="block text-sm font-medium text-gray-700 mb-2">
                    Titlu (Franceză) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="titlu_es" 
                       name="titlu_es" 
                       required
                       value="<?php echo htmlspecialchars($_POST['titlu_es'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                       placeholder="Ej: Renovación Completa">
            </div>
            
            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                    Slug (URL amigable) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="slug" 
                       name="slug" 
                       value="<?php echo htmlspecialchars($_POST['slug'] ?? ''); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                       placeholder="renovacion-completa">
                <p class="text-sm text-gray-500 mt-1">Se genera automáticamente del título si se deja vacío</p>
            </div>
            
            <!-- Descriere Scurtă -->
            <div>
                <label for="descriere_scurta" class="block text-sm font-medium text-gray-700 mb-2">
                    Descriere Corta
                </label>
                <textarea id="descriere_scurta" 
                          name="descriere_scurta" 
                          rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                          placeholder="Descriere breve para las tarjetas..."><?php echo htmlspecialchars($_POST['descriere_scurta'] ?? ''); ?></textarea>
            </div>
            
            <!-- Descriere Completă -->
            <div>
                <label for="descriere_completa" class="block text-sm font-medium text-gray-700 mb-2">
                    Descriere Completa
                </label>
                <textarea id="descriere_completa" 
                          name="descriere_completa" 
                          rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"
                          placeholder="Descriere detallada dserviciul..."><?php echo htmlspecialchars($_POST['descriere_completa'] ?? ''); ?></textarea>
            </div>
            
            <!-- Image Upload -->
            <div>
                <label for="imagine" class="block text-sm font-medium text-gray-700 mb-2">
                    Imagine del Serviciu
                </label>
                <input type="file" 
                       id="imagine" 
                       name="imagine" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Formatos permitidos: JPG, PNG, GIF, WEBP</p>
            </div>
            
            <!-- Icon SVG -->
            <div>
                <label for="icon_svg" class="block text-sm font-medium text-gray-700 mb-2">
                    Código SVG del Icono
                </label>
                <textarea id="icon_svg" 
                          name="icon_svg" 
                          rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent font-mono text-sm"
                          placeholder='<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="..."></path>'><?php echo htmlspecialchars($_POST['icon_svg'] ?? ''); ?></textarea>
                <p class="text-sm text-gray-500 mt-1">Pega solo el contenido interno del SVG (path tags)</p>
            </div>
            
            <!-- Colores de Gradiente -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="culoare_gradient_1" class="block text-sm font-medium text-gray-700 mb-2">
                        Color Gradiente 1
                    </label>
                    <input type="color" 
                           id="culoare_gradient_1" 
                           name="culoare_gradient_1" 
                           value="<?php echo htmlspecialchars($_POST['culoare_gradient_1'] ?? '#1F1F1F'); ?>"
                           class="w-full h-10 border border-gray-300 rounded-lg cursor-pointer">
                </div>
                
                <div>
                    <label for="culoare_gradient_2" class="block text-sm font-medium text-gray-700 mb-2">
                        Color Gradiente 2
                    </label>
                    <input type="color" 
                           id="culoare_gradient_2" 
                           name="culoare_gradient_2" 
                           value="<?php echo htmlspecialchars($_POST['culoare_gradient_2'] ?? '#242424'); ?>"
                           class="w-full h-10 border border-gray-300 rounded-lg cursor-pointer">
                </div>
            </div>
            
            <!-- Orden -->
            <div>
                <label for="ordine" class="block text-sm font-medium text-gray-700 mb-2">
                    Orden de Visualización
                </label>
                <input type="number" 
                       id="ordine" 
                       name="ordine" 
                       value="<?php echo htmlspecialchars($_POST['ordine'] ?? '0'); ?>"
                       min="0"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                <p class="text-sm text-gray-500 mt-1">Números más bajos aparecen primero</p>
            </div>
            
            <!-- Checkboxes -->
            <div class="space-y-3">
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_principal" 
                           name="is_principal" 
                           <?php echo (isset($_POST['is_principal']) && $_POST['is_principal']) ? 'checked' : ''; ?>
                           class="w-4 h-4 text-accent bg-gray-100 border-gray-300 rounded focus:ring-accent">
                    <label for="is_principal" class="ml-2 block text-sm text-gray-700">
                        Serviciu Principal (se muestra en la página de inicio)
                    </label>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="activ" 
                           name="activ" 
                           <?php echo (!isset($_POST['activ']) || (isset($_POST['activ']) && $_POST['activ'])) ? 'checked' : ''; ?>
                           class="w-4 h-4 text-accent bg-gray-100 border-gray-300 rounded focus:ring-accent">
                    <label for="activ" class="ml-2 block text-sm text-gray-700">
                        Serviciu Activ (visible en el sitio)
                    </label>
                </div>
            </div>
        </div>
        
        <!-- Form Footer -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end space-x-3">
            <a href="lista.php" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                Anulează
            </a>
            <button type="submit" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors">
                Salvează Serviciu
            </button>
        </div>
    </form>
</div>

<script>
// Auto-generate slug from title
document.getElementById('titlu_es').addEventListener('input', function() {
    const slugField = document.getElementById('slug');
    if (slugField.value === '' || slugField.dataset.autogenerated === 'true') {
        const slug = this.value
            .toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '') // Remove accents
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
        slugField.value = slug;
        slugField.dataset.autogenerated = 'true';
    }
});

document.getElementById('slug').addEventListener('input', function() {
    if (this.value !== '') {
        this.dataset.autogenerated = 'false';
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
