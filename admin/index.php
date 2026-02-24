<?php
/**
 * Admin Dashboard
 * Petru Renov
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/database.php';

// Require authentication
requireAuth();

$page_title = 'Dashboard';

// Get statistics
$conn = get_db_connection();
$stats = [
    'servicii' => 0,
    'testimoniale' => 0,
    'mesaje_necitite' => 0,
    'total_mesaje' => 0
];

if ($conn) {
    // Count servicii
    $result = $conn->query("SELECT COUNT(*) as count FROM servicii WHERE activ = 1");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['servicii'] = $row['count'];
    }
    
    // Count testimoniale
    $result = $conn->query("SELECT COUNT(*) as count FROM testimoniale WHERE activ = 1");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['testimoniale'] = $row['count'];
    }
    
    // Count mesaje necitite
    $result = $conn->query("SELECT COUNT(*) as count FROM mesaje_contact WHERE citit = 0");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['mesaje_necitite'] = $row['count'];
    }
    
    // Count total mesaje
    $result = $conn->query("SELECT COUNT(*) as count FROM mesaje_contact");
    if ($result && $row = $result->fetch_assoc()) {
        $stats['total_mesaje'] = $row['count'];
    }
    
    // Get recent messages
    $recent_messages = [];
    $result = $conn->query("SELECT * FROM mesaje_contact ORDER BY created_at DESC LIMIT 5");
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $recent_messages[] = $row;
        }
    }
    
    $conn->close();
}

// Include header
include __DIR__ . '/includes/header.php';
?>

<!-- Dashboard Content -->
<div class="space-y-6">
    <!-- Welcome Message -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            Bine ai venit, <?php echo htmlspecialchars(getCurrentUser()['username']); ?>!
        </h2>
        <p class="text-gray-600">
            Acesta este panoul de administrare Petru Renov. Aici poți gestiona toate aspectele site-ului tău.
        </p>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Servicii Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800"><?php echo $stats['servicii']; ?></span>
            </div>
            <h3 class="text-sm font-medium text-gray-600 mb-1">Servicii Active</h3>
            <a href="<?php echo base_url('admin/services/lista.php'); ?>" class="text-sm text-blue-600 hover:text-blue-700 font-medium inline-block py-2 min-h-[44px] touch-manipulation">
                Vezi toate →
            </a>
        </div>
    
        
        <!-- Mesaje Noi Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800"><?php echo $stats['mesaje_necitite']; ?></span>
            </div>
            <h3 class="text-sm font-medium text-gray-600 mb-1">Mesaje Noi</h3>
            <a href="<?php echo base_url('admin/messages/lista.php'); ?>" class="text-sm text-red-600 hover:text-red-700 font-medium inline-block py-2 min-h-[44px] touch-manipulation">
                Vezi toate →
            </a>
        </div>
        
        <!-- Total Mesaje Card -->
        <div class="bg-white rounded-lg shadow-sm p-6 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <span class="text-3xl font-bold text-gray-800"><?php echo $stats['total_mesaje']; ?></span>
            </div>
            <h3 class="text-sm font-medium text-gray-600 mb-1">Total Mesaje</h3>
            <a href="<?php echo base_url('admin/messages/lista.php'); ?>" class="text-sm text-purple-600 hover:text-purple-700 font-medium inline-block py-2 min-h-[44px] touch-manipulation">
                Vezi toate →
            </a>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Acțiuni Rápidas</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="<?php echo base_url('admin/services/adauga.php'); ?>" class="flex items-center p-4 min-h-[44px] border-2 border-gray-200 rounded-lg hover:border-accent transition-colors group touch-manipulation">
                <div class="w-10 h-10 bg-accent bg-opacity-10 rounded-lg flex items-center justify-center mr-3 group-hover:bg-opacity-20">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-medium text-gray-800">Nou Serviciu</h4>
                    <p class="text-sm text-gray-500">Adaugă serviciu</p>
                </div>
            </a>
            
            <!-- <a href="/admin/testimoniales/adauga.php" class="flex items-center p-4 border-2 border-gray-200 rounded-lg hover:border-accent transition-colors group">
                <div class="w-10 h-10 bg-accent bg-opacity-10 rounded-lg flex items-center justify-center mr-3 group-hover:bg-opacity-20">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-medium text-gray-800">Nou Testimonial</h4>
                    <p class="text-sm text-gray-500">Adaugă testimonial</p>
                </div>
            </a> -->
            
            <a href="<?php echo base_url('admin/setari/general.php'); ?>" class="flex items-center p-4 min-h-[44px] border-2 border-gray-200 rounded-lg hover:border-accent transition-colors group touch-manipulation">
                <div class="w-10 h-10 bg-accent bg-opacity-10 rounded-lg flex items-center justify-center mr-3 group-hover:bg-opacity-20">
                    <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                </div>
                <div>
                    <h4 class="font-medium text-gray-800">Setări</h4>
                    <p class="text-sm text-gray-500">Setări del sitio</p>
                </div>
            </a>
        </div>
    </div>
    
    <!-- Recent Messages -->
    <?php if (!empty($recent_messages)): ?>
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Mesaje Recientes</h3>
        <div class="overflow-x-auto -mx-4 sm:mx-0">
            <table class="min-w-full divide-y divide-gray-200" style="min-width: 520px;">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nume</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Serviciu</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dată</th>
                        <th class="px-4 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($recent_messages as $msg): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            <?php echo htmlspecialchars($msg['nume']); ?>
                        </td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($msg['email']); ?>
                        </td>
                        <td class="px-4 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($msg['serviciu'] ?? '-'); ?>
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
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-center">
            <a href="<?php echo base_url('admin/messages/lista.php'); ?>" class="text-accent hover:text-opacity-80 font-medium inline-block py-2 min-h-[44px] touch-manipulation">
                Vezi toate mesajele →
            </a>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
