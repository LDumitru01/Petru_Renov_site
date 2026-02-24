<?php
// Include paths configuration
require_once __DIR__ . '/../../config/paths.php';

$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<style>
@media (max-width: 767px) {
    #sidebar { transform: translateX(-100%); }
    #sidebar.sidebar-open { transform: translateX(0); }
}
</style>
<!-- Sidebar: fixed drawer on mobile, normal on desktop -->
<aside id="sidebar" class="fixed md:relative inset-y-0 left-0 z-50 w-64 bg-primary text-white flex-shrink-0 flex flex-col transition-transform duration-300 ease-out md:translate-x-0">
    <!-- Logo -->
    <div class="flex items-center justify-center h-16 border-b border-gray-700">
        <h1 class="text-2xl font-bold font-serif">
            <span class="text-accent">Petru</span> Renov
        </h1>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="flex-1 px-4 py-6 overflow-y-auto">
        <ul class="space-y-1">
            <!-- Dashboard -->
            <li>
                <a href="<?php echo base_url('admin/index.php'); ?>" 
                   class="flex items-center px-4 py-3 min-h-[44px] rounded-lg transition-colors touch-manipulation <?php echo $current_page === 'index.php' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>
            </li>
            
            <!-- Servicii -->
            <li>
                <a href="<?php echo base_url('admin/services/lista.php'); ?>" 
                   class="flex items-center px-4 py-3 min-h-[44px] rounded-lg transition-colors touch-manipulation <?php echo $current_dir === 'services' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    Servicii
                </a>
            </li>
            
            <!-- Testimoniale -->
            <!-- <li>
                <a href="<?php echo base_url('admin/testimoniales/lista.php'); ?>" 
                   class="flex items-center px-4 py-3 rounded-lg transition-colors <?php echo $current_dir === 'testimoniales' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                    </svg>
                    Testimoniale
                </a>
            </li> -->
            
            <!-- Mesaje -->
            <li>
                <a href="<?php echo base_url('admin/messages/lista.php'); ?>" 
                   class="flex items-center px-4 py-3 min-h-[44px] rounded-lg transition-colors touch-manipulation <?php echo $current_dir === 'messages' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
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
                <a href="<?php echo base_url('admin/blog/lista.php'); ?>"
                   class="flex items-center px-4 py-3 min-h-[44px] rounded-lg transition-colors touch-manipulation <?php echo $current_dir === 'blog' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                    </svg>
                    <span>Blog</span>
                </a>
            </li>
            
            <!-- Setări -->
            <li class="pt-4 mt-4 border-t border-gray-700 space-y-1">
                <div class="px-4 py-2 text-xs font-semibold text-gray-400 uppercase">Setări</div>
                
                <a href="<?php echo base_url('admin/setari/general.php'); ?>"
                   class="flex items-center px-4 py-2 min-h-[44px] rounded-lg transition-colors touch-manipulation <?php echo $current_dir === 'setari' && $current_page === 'general.php' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="text-sm">Setări Generale</span>
                </a>
                
                <a href="<?php echo base_url('admin/setari/cont.php'); ?>"
                   class="flex items-center px-4 py-2 min-h-[44px] rounded-lg transition-colors touch-manipulation <?php echo $current_dir === 'setari' && $current_page === 'cont.php' ? 'bg-accent text-white' : 'text-gray-300 hover:bg-secondary hover:text-white'; ?>">
                    <svg class="w-4 h-4 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="text-sm">Contul Meu</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- View Site Link -->
    <div class="p-4 border-t border-gray-700">
        <a href="<?php echo base_url(); ?>" target="_blank" 
           class="flex items-center justify-center px-4 py-2 min-h-[44px] bg-secondary hover:bg-accent rounded-lg transition-colors text-sm touch-manipulation">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
            </svg>
            Vezi Site-ul
        </a>
    </div>
</aside>

<!-- Mobile Sidebar Overlay (doar pe ecran mic) -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 opacity-0 pointer-events-none transition-opacity duration-300 md:!hidden" aria-hidden="true"></div>

<script>
// Mobile sidebar toggle – drawer care glisează, overlay la tap închide
document.addEventListener('DOMContentLoaded', function() {
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggle = document.getElementById('sidebarToggle');
    
    function openSidebar() {
        if (!sidebar || window.innerWidth >= 768) return;
        sidebar.classList.add('sidebar-open');
        if (overlay) {
            overlay.classList.remove('opacity-0', 'pointer-events-none');
            overlay.setAttribute('aria-hidden', 'false');
        }
        document.body.style.overflow = 'hidden';
    }
    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('sidebar-open');
        if (overlay) {
            overlay.classList.add('opacity-0', 'pointer-events-none');
            overlay.setAttribute('aria-hidden', 'true');
        }
        document.body.style.overflow = '';
    }
    
    if (toggle) {
        toggle.addEventListener('click', function(e) {
            e.preventDefault();
            if (sidebar.classList.contains('sidebar-open')) closeSidebar();
            else openSidebar();
        });
    }
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 768) closeSidebar();
    });
});
</script>
