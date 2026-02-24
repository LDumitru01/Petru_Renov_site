<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Panou Admin - Petru Renov</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1F1F1F',
                        secondary: '#242424',
                        accent: '#8B6A45',
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans overflow-x-hidden">
    <div class="flex h-screen overflow-hidden min-w-0">
        <!-- Sidebar -->
        <?php include __DIR__ . '/sidebar.php'; ?>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-4 sm:px-6 py-3 sm:py-4">
                    <div class="flex items-center">
                        <button id="sidebarToggle" type="button" aria-label="Deschide meniul" class="md:hidden p-3 -ml-2 min-w-[44px] min-h-[44px] flex items-center justify-center text-gray-500 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg touch-manipulation">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                            </svg>
                        </button>
                        <h1 class="text-lg sm:text-xl font-semibold text-gray-800 ml-2 sm:ml-4 md:ml-0 truncate max-w-[180px] sm:max-w-none">
                            <?php echo isset($page_title) ? $page_title : 'Panou de Administrare'; ?>
                        </h1>
                    </div>
                    
                    <div class="flex items-center space-x-2 sm:space-x-4">
                        <!-- User Menu Dropdown (click pe mobil, hover pe desktop) -->
                        <div class="relative group" id="userMenuWrap">
                            <button id="userMenuBtn" type="button" aria-label="Meniu utilizator" aria-expanded="false" aria-haspopup="true" class="flex items-center space-x-2 sm:space-x-3 focus:outline-none focus:ring-2 focus:ring-accent rounded-lg p-2 min-h-[44px] touch-manipulation">
                                <div class="hidden sm:flex flex-col items-end">
                                    <span class="text-sm font-medium text-gray-700">
                                        <?php 
                                        require_once __DIR__ . '/auth.php';
                                        require_once __DIR__ . '/../../config/paths.php';
                                        $user = getCurrentUser();
                                        echo htmlspecialchars($user['username'] ?? 'Admin');
                                        ?>
                                    </span>
                                    <span class="text-xs text-gray-500">Administrator</span>
                                </div>
                                <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center text-white font-semibold flex-shrink-0">
                                    <?php echo strtoupper(substr($user['username'] ?? 'A', 0, 1)); ?>
                                </div>
                                <svg class="w-4 h-4 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div id="userMenuDropdown" class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 z-50 hidden md:block md:opacity-0 md:invisible md:group-hover:opacity-100 md:group-hover:visible transition-all duration-200" role="menu">
                                <a href="<?php echo base_url('admin/setari/cont.php'); ?>" class="flex items-center px-4 py-3 text-sm text-gray-700 hover:bg-gray-50 transition-colors border-b min-h-[44px] touch-manipulation" role="menuitem">
                                    <svg class="w-4 h-4 mr-3 text-gray-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    Contul Meu
                                </a>
                                <a href="<?php echo base_url('admin/logout.php'); ?>" class="flex items-center px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition-colors min-h-[44px] touch-manipulation" role="menuitem">
                                    <svg class="w-4 h-4 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                    </svg>
                                    Deconectare
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main Content Area -->
            <main class="flex-1 overflow-y-auto overflow-x-hidden bg-gray-50 p-4 sm:p-6">
