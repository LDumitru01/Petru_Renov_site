<?php
/**
 * Listă Mesaje Contact
 * Petru Renov Admin Panel
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../../config/database.php';

requireAuth();
$page_title = 'Mesaje Contact';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn = get_pdo_connection();
    if ($conn) {
        try {
            $stmt = $conn->prepare("DELETE FROM mesaje_contact WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Mesaj șters cu succes.";
        } catch (PDOException $e) {
            $error = "Eroare la eliminar mesajul.";
        }
    }
}

// Handle mark read
if (isset($_GET['read']) && is_numeric($_GET['read'])) {
    $id = intval($_GET['read']);
    $conn = get_pdo_connection();
    if ($conn) {
        try {
            $stmt = $conn->prepare("UPDATE mesaje_contact SET citit = 1 WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Mesaj marcado como citit.";
        } catch (PDOException $e) {
            $error = "Eroare la actualizar mesajul.";
        }
    }
}

// Handle mark unread
if (isset($_GET['unread']) && is_numeric($_GET['unread'])) {
    $id = intval($_GET['unread']);
    $conn = get_pdo_connection();
    if ($conn) {
        try {
            $stmt = $conn->prepare("UPDATE mesaje_contact SET citit = 0 WHERE id = ?");
            $stmt->execute([$id]);
            $success = "Mesaj marcado como no citit.";
        } catch (PDOException $e) {
            $error = "Eroare la actualizar mesajul.";
        }
    }
}

// Get all messages
$mesaje = [];
$conn = get_db_connection();
if ($conn) {
    $result = $conn->query("SELECT * FROM mesaje_contact ORDER BY created_at DESC");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $mesaje[] = $row;
        }
    }
    $conn->close();
}

include __DIR__ . '/../includes/header.php';
?>

<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Mesaje Contact</h2>
            <p class="text-gray-600 mt-1">Gestionează mesajele din formularul de contact</p>
        </div>
        <?php
        $unread_count = array_reduce($mesaje, function($count, $msg) {
            return $count + ($msg['citit'] ? 0 : 1);
        }, 0);
        ?>
        <?php if ($unread_count > 0): ?>
        <span class="bg-red-500 text-white px-4 py-2 rounded-lg font-semibold self-start sm:self-auto">
            <?php echo $unread_count; ?> necitite
        </span>
        <?php endif; ?>
    </div>
    
    <!-- Messages -->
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
    
    <!-- Messages Table: scroll orizontal pe mobil -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <?php if (empty($mesaje)): ?>
        <div class="p-8 sm:p-12 text-center">
            <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <h3 class="text-lg font-medium text-gray-600 mb-2">Nu există messages</h3>
            <p class="text-gray-500">Los messages del formulario de contact aparecerán aquí</p>
        </div>
        <?php else: ?>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
        <table class="min-w-full divide-y divide-gray-200" style="min-width: 720px;">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nume</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email/Telefon</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Serviciu</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mesaj</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dată</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acțiuni</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($mesaje as $msg): ?>
                <tr class="hover:bg-gray-50 <?php echo $msg['citit'] ? '' : 'bg-blue-50'; ?>">
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">
                            <?php echo htmlspecialchars($msg['nume']); ?>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900"><?php echo htmlspecialchars($msg['email']); ?></div>
                        <?php if ($msg['telefon']): ?>
                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($msg['telefon']); ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo htmlspecialchars($msg['serviciu'] ?? '-'); ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4">
                        <div class="text-sm text-gray-500 max-w-[200px] sm:max-w-xs truncate" title="<?php echo htmlspecialchars($msg['mesaj']); ?>">
                            <?php echo htmlspecialchars(substr($msg['mesaj'], 0, 60)) . (strlen($msg['mesaj']) > 60 ? '...' : ''); ?>
                        </div>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <?php echo date('d/m/Y H:i', strtotime($msg['created_at'])); ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap">
                        <?php if ($msg['citit']): ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Citit
                            </span>
                        <?php else: ?>
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Nou
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex items-center gap-2 flex-wrap">
                        <a href="view.php?id=<?php echo $msg['id']; ?>" class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-blue-600 hover:text-blue-900 rounded touch-manipulation" title="Vezi">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </a>
                        <?php if (!$msg['citit']): ?>
                        <a href="?read=<?php echo $msg['id']; ?>" class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-green-600 hover:text-green-900 rounded touch-manipulation" title="Marchează ca citit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </a>
                        <?php else: ?>
                        <a href="?unread=<?php echo $msg['id']; ?>" class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-yellow-600 hover:text-yellow-900 rounded touch-manipulation" title="Marchează ca necitit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </a>
                        <?php endif; ?>
                        <a href="?delete=<?php echo $msg['id']; ?>" class="p-2 min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-red-600 hover:text-red-900 rounded touch-manipulation" title="Șterge" onclick="return confirmDelete('Sigur ștergi acest mesaj?');">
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
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
