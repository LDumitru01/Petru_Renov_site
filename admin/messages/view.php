<?php
/**
 * Vezi Mesaj de Contact
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireAuth();
$page_title = 'Vezi Mesaj';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if (!$id) {
    header('Location: lista.php');
    exit;
}

$mesaj = null;
$conn = get_pdo_connection();

if ($conn) {
    try {
        // Get message
        $stmt = $conn->prepare("SELECT * FROM mesaje_contact WHERE id = ?");
        $stmt->execute([$id]);
        $mesaj = $stmt->fetch();
        
        if (!$mesaj) {
            header('Location: lista.php');
            exit;
        }
        
        // Mark as read
        if (!$mesaj['citit']) {
            $stmt = $conn->prepare("UPDATE mesaje_contact SET citit = 1 WHERE id = ?");
            $stmt->execute([$id]);
            $mesaj['citit'] = 1;
        }
    } catch (PDOException $e) {
        error_log("Error loading message: " . $e->getMessage());
        header('Location: lista.php');
        exit;
    }
}

include __DIR__ . '/../includes/header.php';
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detalles del Mesaj</h2>
            <p class="text-gray-600 mt-1">Información completa dmesajul recibido</p>
        </div>
        <a href="lista.php" class="bg-gray-600 text-white px-6 py-2 rounded-lg hover:bg-gray-700 transition-colors min-h-[44px] inline-flex items-center touch-manipulation">
            ← Înapoi
        </a>
    </div>
    
    <!-- Message Details -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="bg-gray-50 px-4 sm:px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <h3 class="text-lg font-semibold text-gray-800 break-words">Mesaj de <?php echo htmlspecialchars($mesaj['nume']); ?></h3>
                <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $mesaj['citit'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo $mesaj['citit'] ? 'Citit' : 'Nou'; ?>
                </span>
            </div>
        </div>
        
        <!-- Body -->
        <div class="p-6 space-y-6">
            <!-- Contact Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nume del Client</label>
                    <div class="text-base text-gray-900 font-medium"><?php echo htmlspecialchars($mesaj['nume']); ?></div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Dată de Recepción</label>
                    <div class="text-base text-gray-900"><?php echo date('d/m/Y H:i', strtotime($mesaj['created_at'])); ?></div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <div class="text-base text-gray-900">
                        <a href="mailto:<?php echo htmlspecialchars($mesaj['email']); ?>" class="text-blue-600 hover:text-blue-800">
                            <?php echo htmlspecialchars($mesaj['email']); ?>
                        </a>
                    </div>
                </div>
                
                <?php if ($mesaj['telefon']): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Telefon</label>
                    <div class="text-base text-gray-900">
                        <a href="tel:<?php echo htmlspecialchars($mesaj['telefon']); ?>" class="text-blue-600 hover:text-blue-800">
                            <?php echo htmlspecialchars($mesaj['telefon']); ?>
                        </a>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if ($mesaj['serviciu']): ?>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Serviciu de Interés</label>
                    <div class="text-base text-gray-900"><?php echo htmlspecialchars($mesaj['serviciu']); ?></div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Message -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Mesaj</label>
                <div class="bg-gray-50 rounded-lg p-4 text-gray-900 whitespace-pre-wrap break-words overflow-x-auto max-w-full">
                    <?php echo htmlspecialchars($mesaj['mesaj']); ?>
                </div>
            </div>
        </div>
        
        <!-- Footer Actions -->
        <div class="bg-gray-50 px-4 sm:px-6 py-4 border-t border-gray-200 flex flex-col sm:flex-row justify-between items-stretch sm:items-center gap-4">
            <div class="flex flex-wrap gap-3">
                <a href="mailto:<?php echo htmlspecialchars($mesaj['email']); ?>" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors touch-manipulation">
                    <svg class="w-4 h-4 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Răspunde
                </a>
                
                <?php if ($mesaj['telefon']): ?>
                <a href="tel:<?php echo htmlspecialchars($mesaj['telefon']); ?>" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors touch-manipulation">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Llamar
                </a>
                <?php endif; ?>
            </div>
            
            <a href="lista.php?delete=<?php echo $mesaj['id']; ?>" class="text-red-600 hover:text-red-800 font-medium min-h-[44px] inline-flex items-center justify-center touch-manipulation" onclick="return confirmDelete('Sigur ștergi acest mesaj?');">
                Șterge Mesaj
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
