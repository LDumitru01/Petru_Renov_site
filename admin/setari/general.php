<?php
/**
 * Setări General del Sitio
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireAuth();
$page_title = 'Setări General';

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            // Update each setting
            foreach ($_POST as $key => $value) {
                if ($key !== 'csrf_token') {
                    $stmt = $conn->prepare("
                        UPDATE setari_site SET valoare = ? WHERE cheie = ?
                    ");
                    $stmt->execute([trim($value), $key]);
                }
            }
            
            $success = 'Setări actualizada correctamente.';
        } catch (PDOException $e) {
            error_log("Update settings error: " . $e->getMessage());
            $error = 'Eroare la actualizar configurația.';
        }
    } else {
        $error = 'Error de conexiune la baza de date.';
    }
}

// Get all settings
$setari = [];
$conn = get_db_connection();
if ($conn) {
    $result = $conn->query("SELECT * FROM setari_site ORDER BY categorie, cheie");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $setari[$row['categorie']][] = $row;
        }
    }
    $conn->close();
}

include __DIR__ . '/../includes/header.php';
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Setări General</h2>
            <p class="text-gray-600 mt-1">Administra los datos de contact, horarios y SEO</p>
        </div>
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
    
    <!-- Settings Form -->
    <form method="POST" class="space-y-6">
        <?php foreach ($setari as $categoria => $items): ?>
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 capitalize">
                    <?php
                    $categories = [
                        'contact' => 'Información Contact',
                        'program' => 'Horarios de Atención',
                        'seo' => 'SEO y Meta Tags'
                    ];
                    echo $categories[$categoria] ?? ucfirst($categoria);
                    ?>
                </h3>
            </div>
            
            <div class="p-4 sm:p-6 space-y-4">
                <?php foreach ($items as $setting): ?>
                <div>
                    <label for="<?php echo htmlspecialchars($setting['cheie']); ?>" class="block text-sm font-medium text-gray-700 mb-2">
                        <?php
                        // Friendly labels in Spanish
                        $labels = [
                            'telefon' => 'Telefon Principal',
                            'telefon_urgente' => 'Telefon Urgențe',
                            'email' => 'Email Contact',
                            'adresa' => 'Adresă',
                            'program_luni_vineri' => 'Lunes a Viernes',
                            'program_sambata' => 'Sábado',
                            'program_duminica' => 'Domingo',
                            'meta_title' => 'Meta Titlu',
                            'meta_description' => 'Meta Descriere'
                        ];
                        echo $labels[$setting['cheie']] ?? ucfirst(str_replace('_', ' ', $setting['cheie']));
                        ?>
                    </label>
                    
                    <?php if ($setting['tip'] === 'textarea'): ?>
                        <textarea id="<?php echo htmlspecialchars($setting['cheie']); ?>" 
                                  name="<?php echo htmlspecialchars($setting['cheie']); ?>" 
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent"><?php echo htmlspecialchars($setting['valoare'] ?? ''); ?></textarea>
                    <?php else: ?>
                        <input type="<?php echo $setting['tip']; ?>" 
                               id="<?php echo htmlspecialchars($setting['cheie']); ?>" 
                               name="<?php echo htmlspecialchars($setting['cheie']); ?>" 
                               value="<?php echo htmlspecialchars($setting['valoare'] ?? ''); ?>"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-transparent">
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Submit Button -->
        <div class="flex justify-end">
            <button type="submit" class="bg-accent text-white px-8 py-3 min-h-[44px] rounded-lg hover:bg-opacity-90 transition-colors font-medium touch-manipulation">
                Salvează
            </button>
        </div>
    </form>
    
    <!-- Info -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="text-sm text-blue-700">
                <p><strong>Nota:</strong> Estos cambios se aplicarán inmediatamente en el sitio web. 
                El formulario de contact guardará los messages en la sección de "Mesaje".</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
