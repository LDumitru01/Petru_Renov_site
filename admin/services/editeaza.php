<?php
/**
 * Editează Serviciu
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Editează Serviciu';

// Get service ID
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: lista.php');
    exit;
}

$error = '';
$success = '';
$serviciu = null;

// Get current service data
$conn = get_pdo_connection();
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM servicii WHERE id = ?");
        $stmt->execute([$id]);
        $serviciu = $stmt->fetch();
        
        if (!$serviciu) {
            header('Location: lista.php');
            exit;
        }
    } catch (PDOException $e) {
        $error = 'Eroare la cargar serviciul.';
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $serviciu) {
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
    
    if (empty($titlu_es)) {
        $error = 'El título es obligatorio.';
    } elseif (empty($slug)) {
        $error = 'El slug es obligatorio.';
    } else {
        try {
            // Check if slug exists (except current service)
            $stmt = $conn->prepare("SELECT id FROM servicii WHERE slug = ? AND id != ?");
            $stmt->execute([$slug, $id]);
            if ($stmt->fetch()) {
                $error = 'Este slug ya está en uso. Te rugăm, elige otro.';
            } else {
                // Handle image upload
                $imagine_path = $serviciu['imagine'];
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
                            // Delete old image
                            if ($imagine_path && file_exists(__DIR__ . '/../../' . $imagine_path)) {
                                unlink(__DIR__ . '/../../' . $imagine_path);
                            }
                            $imagine_path = 'assets/images/upload/services/' . $file_name;
                        }
                    }
                }
                
                // Update database
                $stmt = $conn->prepare("
                    UPDATE servicii 
                    SET titlu_es = ?, slug = ?, descriere_scurta = ?, descriere_completa = ?, 
                        imagine = ?, icon_svg = ?, culoare_gradient_1 = ?, culoare_gradient_2 = ?, 
                        activ = ?, ordine = ?, is_principal = ?
                    WHERE id = ?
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
                    $is_principal,
                    $id
                ]);
                
                $success = 'Serviciu actualizat cu succes.';
                
                // Refresh service data
                $stmt = $conn->prepare("SELECT * FROM servicii WHERE id = ?");
                $stmt->execute([$id]);
                $serviciu = $stmt->fetch();
            }
        } catch (PDOException $e) {
            error_log("Update error: " . $e->getMessage());
            $error = 'Eroare la actualizarea serviciului: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>

<!-- Edit Service Form -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Editează Serviciu</h2>
            <p class="text-gray-600 mt-1">Modifica los datos dserviciul</p>
        </div>
        <a href="lista.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors">
            ← Înapoi
        </a>
    </div>
    
    <!-- Messages -->
    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    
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
                       value="<?php echo htmlspecialchars($serviciu['titlu_es']); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
            
            <!-- Slug -->
            <div>
                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                    Slug (URL amigable) <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       id="slug" 
                       name="slug" 
                       required
                       value="<?php echo htmlspecialchars($serviciu['slug']); ?>"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
            
            <!-- Descriere Scurtă -->
            <div>
                <label for="descriere_scurta" class="block text-sm font-medium text-gray-700 mb-2">
                    Descriere Corta
                </label>
                <textarea id="descriere_scurta" 
                          name="descriere_scurta" 
                          rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"><?php echo htmlspecialchars($serviciu['descriere_scurta'] ?? ''); ?></textarea>
            </div>
            
            <!-- Descriere Completă -->
            <div>
                <label for="descriere_completa" class="block text-sm font-medium text-gray-700 mb-2">
                    Descriere Completa
                </label>
                <textarea id="descriere_completa" 
                          name="descriere_completa" 
                          rows="5"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"><?php echo htmlspecialchars($serviciu['descriere_completa'] ?? ''); ?></textarea>
            </div>
            
            <!-- Current Image -->
            <?php if ($serviciu['imagine']): ?>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Imagine Actual
                </label>
                <img src="../../<?php echo htmlspecialchars($serviciu['imagine']); ?>" alt="Current image" class="max-w-xs rounded-lg shadow">
            </div>
            <?php endif; ?>
            
            <!-- Image Upload -->
            <div>
                <label for="imagine" class="block text-sm font-medium text-gray-700 mb-2">
                    Nouă Imagine (dejar vacío para mantener la actual)
                </label>
                <input type="file" 
                       id="imagine" 
                       name="imagine" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
            
            <!-- Icon SVG -->
            <div>
                <label for="icon_svg" class="block text-sm font-medium text-gray-700 mb-2">
                    Código SVG del Icono
                </label>
                <textarea id="icon_svg" 
                          name="icon_svg" 
                          rows="3"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent font-mono text-sm"><?php echo htmlspecialchars($serviciu['icon_svg'] ?? ''); ?></textarea>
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
                           value="<?php echo htmlspecialchars($serviciu['culoare_gradient_1']); ?>"
                           class="w-full h-10 border border-gray-300 rounded-lg cursor-pointer">
                </div>
                
                <div>
                    <label for="culoare_gradient_2" class="block text-sm font-medium text-gray-700 mb-2">
                        Color Gradiente 2
                    </label>
                    <input type="color" 
                           id="culoare_gradient_2" 
                           name="culoare_gradient_2" 
                           value="<?php echo htmlspecialchars($serviciu['culoare_gradient_2']); ?>"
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
                       value="<?php echo htmlspecialchars($serviciu['ordine']); ?>"
                       min="0"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
            </div>
            
            <!-- Checkboxes -->
            <div class="space-y-3">
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="is_principal" 
                           name="is_principal" 
                           <?php echo $serviciu['is_principal'] ? 'checked' : ''; ?>
                           class="w-4 h-4 text-accent bg-gray-100 border-gray-300 rounded focus:ring-accent">
                    <label for="is_principal" class="ml-2 block text-sm text-gray-700">
                        Serviciu Principal (se muestra en la página de inicio)
                    </label>
                </div>
                
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="activ" 
                           name="activ" 
                           <?php echo $serviciu['activ'] ? 'checked' : ''; ?>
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
                Actualizar Serviciu
            </button>
        </div>
    </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
