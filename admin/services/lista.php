<?php
/**
 * Listă Servicii
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Servicii';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            $stmt = $conn->prepare("DELETE FROM servicii WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Serviciu șters cu succes.";
        } catch (PDOException $e) {
            error_log("Delete error: " . $e->getMessage());
            $error = "Eroare la eliminar serviciul.";
        }
    }
}

// Handle toggle activ
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $id = intval($_GET['toggle']);
    $conn = get_pdo_connection();
    
    if ($conn) {
        try {
            $stmt = $conn->prepare("UPDATE servicii SET activ = NOT activ WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Status dserviciul actualizado.";
        } catch (PDOException $e) {
            error_log("Toggle error: " . $e->getMessage());
            $error = "Eroare la actualizar serviciul.";
        }
    }
}

// Get all servicii
$servicii = [];
$conn = get_db_connection();
if ($conn) {
    $result = $conn->query("SELECT * FROM servicii ORDER BY ordine ASC, id DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $servicii[] = $row;
        }
    }
    $conn->close();
}

// Include header
include __DIR__ . '/../includes/header.php';
?>

<!-- Services List -->
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Administrare Servicii</h2>
            <p class="text-gray-600 mt-1">Gestionează serviciile afișate pe site</p>
        </div>
        <a href="adauga.php" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors inline-flex items-center min-h-[44px] touch-manipulation self-start sm:self-auto">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Nou Serviciu
        </a>
    </div>
    
    <!-- Success/Error Messages -->
    <?php if (isset($success)): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($success); ?>
    </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative alert-auto-hide">
        <?php echo htmlspecialchars($error); ?>
    </div>
    <?php endif; ?>
    
    <!-- Services Table -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <?php if (empty($servicii)): ?>
        <div class="p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-600 mb-2">Nu există servicii</h3>
            <p class="text-gray-500 mb-4">Începe prin a adăuga primul serviciu</p>
            <a href="adauga.php" class="bg-accent text-white px-6 py-2 rounded-lg hover:bg-opacity-90 transition-colors inline-block">
                Adaugă Serviciu
            </a>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
        <table class="min-w-full divide-y divide-gray-200" style="min-width: 640px;">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Titlu</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Slug</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Principal</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Orden</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acțiuni</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($servicii as $serviciu): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <?php if ($serviciu['imagine']): ?>
                            <div class="flex-shrink-0 h-10 w-10">
                                <img class="h-10 w-10 rounded object-cover" src="../../<?php echo htmlspecialchars($serviciu['imagine']); ?>" alt="">
                            </div>
                            <?php endif; ?>
                            <div class="<?php echo $serviciu['imagine'] ? 'ml-4' : ''; ?>">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($serviciu['titlu_es']); ?>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($serviciu['slug']); ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <?php if ($serviciu['is_principal']): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Da
                            </span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Nu
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo $serviciu['ordine']; ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <?php if ($serviciu['activ']): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Activ
                            </span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Inactiv
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center gap-1">
                        <a href="editeaza.php?id=<?php echo $serviciu['id']; ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-blue-600 hover:text-blue-900 rounded touch-manipulation" 
                           title="Editează">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <a href="?toggle=<?php echo $serviciu['id']; ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-yellow-600 hover:text-yellow-900 rounded touch-manipulation" 
                           title="<?php echo $serviciu['activ'] ? 'Dezactivează' : 'Activează'; ?>">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                            </svg>
                        </a>
                        <a href="?delete=<?php echo $serviciu['id']; ?>" 
                           class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-red-600 hover:text-red-900 rounded touch-manipulation" 
                           title="Șterge"
                           onclick="return confirmDelete('Sigur ștergi acest serviciu?');">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
    </div>
    
    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex">
            <svg class="w-5 h-5 text-blue-600 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
            </svg>
            <div class="text-sm text-blue-700">
                <p><strong>Notă:</strong> Serviciile marcate ca "Principal" sunt afișate pe pagina de start.
                Ordinea determină poziția lor pe site.</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
