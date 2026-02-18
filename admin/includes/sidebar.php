<?php
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-primary text-white flex-shrink-0 hidden md:flex md:flex-col">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-gray-700">
        <h1 class="text-2xl font-bold font-serif">
            <span class="text-accent">Petru</span> Renov
        </h1>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 overflow-y-auto">
        <ul class="space-y-2">
            <!-- Dashboard -->
            <li>
                <a href="/admin/index.php" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_page === 'index.php' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>
            </li>
            
            <!-- Servicii -->
            <li>
                <a href="/admin/servicios/lista.php" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'servicios' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Servicii
                </a>
            </li>
            
            <!-- Testimoniale -->
            <!-- <li>
                <a href="/admin/testimoniales/lista.php" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'testimoniales' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    Testimoniale
                </a>
            </li> -->
            
            <!-- Mesaje -->
            <li>
                <a href="/admin/mensajes/lista.php" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'mensajes' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    Mesaje
                    <?php
                    // Show unread count
                    require_once __DIR__ . '/../../config/database.php';
                    $conn = get_db_connection();
                    if ($conn) {
                        $result = $conn->query("SELECT COUNT(*) as count FROM mesaje_contact WHERE citit = 0");
                        if ($result && $row = $result->fetch_assoc()) {
                            if ($row['count'] > 0) {
                                echo '<span class="ml-auto bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">' . $row['count'] . '</span>';
                            }
                        }
                        $conn->close();
                    }
                    ?>
                </a>
            </li>
            
            <!-- Blog -->
            <li class="mb-2">
                <a href="/admin/blog/lista.php"
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'blog' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>Blog</span>
                </a>
            </li>
            
            <!-- Multimedia -->
            <li class="mb-2">
                <a href="/admin/media/index.php"
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'media' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Multimedia</span>
                </a>
            </li>
            
            <!-- Setări -->
            <li class="pt-4 mt-4 border-t border-gray-700">
                <a href="/admin/setari/general.php"
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'setari' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    Setări
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- View Site Link -->
    <div class="p-4 border-t border-gray-700">
        <a href="/" target="_blank" 
           class="flex items-center justify-center px-4 py-2 bg-secondary hover:bg-accent rounded-lg transition-colors text-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
            </svg>
            Vezi Site-ul
        </a>
    </div>
</aside>

<!-- Mobile Sidebar Overlay -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

<script>
// Mobile sidebar toggle
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle = document.getElementById('sidebarToggle');
    
    if (toggle) {
        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('hidden');
            overlay.classList.toggle('hidden');
        });
    }
    
    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.add('hidden');
            overlay.classList.add('hidden');
        });
    }
});
</script>
