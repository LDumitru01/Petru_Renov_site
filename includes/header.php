<?php
// Include paths configuration
require_once __DIR__ . '/../config/paths.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Petru Renov - Entreprise professionnelle de rénovations à Wemmel, Belgique. Transformons vos espaces avec qualité et confiance.">
    <meta name="keywords" content="rénovations, construction, Wemmel, Belgique, réforme, réaménagement">
    <meta name="author" content="Petru Renov">
    <title><?php echo isset($page_title) ? $page_title . ' - Petru Renov' : 'Petru Renov - Rénovations Professionnelles'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1F1F1F',        // Fundal principal (hero, footer)
                        secondary: '#242424',       // Fundal secundar
                        accent: '#8B6A45',         // Hover premium (auriu)
                        btnBg: '#E5E5E5',          // Fundal buton
                        btnText: '#111111',        // Text buton
                        textSecondary: '#CFCFCF'   // Text descriere
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Playfair Display', 'serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        .logo{
            display:flex;
            align-items:center;
            gap:14px;
            color:#1E1E1E; /* schimbă aici culoarea logo-ului */
            transition: color 0.3s ease;
        }
        .logo:hover{
            color:#8B6A45;
        }
        .logo__icon{
            width:64px;
            height:64px;
            display:block;
            flex:0 0 auto;
        }
        .logo__text{
            line-height:1;
        }
        .logo__title{
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 34px;
        }
        .logo__subtitle{
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 600;
            letter-spacing: 3px;
            font-size: 18px;
            margin-top: 2px;
        }
        @media (max-width: 768px) {
            .logo__icon{
                width:48px;
                height:48px;
            }
            .logo__title{
                font-size: 24px;
            }
            .logo__subtitle{
                font-size: 14px;
            }
        }
    </style>
</head>
<body class="font-sans antialiased">
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <nav class="flex items-center justify-between py-4">
                <a href="<?php echo base_url(); ?>" class="logo">
                    <svg class="logo__icon" xmlns="http://www.w3.org/2000/svg"
                         viewBox="20.25 31.386 160 135.979"
                         role="img" aria-label="Petru Renov">
                        <g fill="currentColor">
                            <path d="M91.47 42.012L80.845 31.386 20.25 92.439v74.926h15.027V99.744l-.174-.085L91.47 42.012z"/>
                            <path d="M130.098 42.04l.028-.028L119.5 31.386 52.313 99.721l.022.023h-.022v67.621h99.159v-15.027l-.495-52.594h-.023l.023-.023-32.186-30.839-10.248 10.248 27.407 26.713v46.495H67.339V105.87l52.149-53.039 45.822 44.506-.175.085.088 69.943h15.027V92.439L130.098 42.04z"/>
                        </g>
                    </svg>
                    
                    <div class="logo__text">
                        <div class="logo__title">PETRU</div>
                        <div class="logo__subtitle">RENOV</div>
                    </div>
                </a>
                <button class="menu-toggle md:hidden text-[#111111] focus:outline-none" aria-label="Toggle menu" id="menuToggle">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <ul class="nav-menu hidden md:flex space-x-8" id="navMenu">
                    <li><a href="<?php echo base_url(); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-secondary font-semibold' : 'text-dark hover:text-secondary'; ?> transition-colors">Accueil</a></li>
                    
                    <!-- Dropdown Services -->
                    <li class="relative group">
                        <button class="<?php echo (basename($_SERVER['PHP_SELF']) == 'services.php' || strpos($_SERVER['REQUEST_URI'], '/servicios/') !== false) ? 'text-secondary font-semibold' : 'text-dark hover:text-secondary'; ?> transition-colors flex items-center">
                            Services
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div class="absolute left-0 mt-2 w-72 bg-white shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="<?php echo base_url('services.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors font-semibold border-b">
                                Tous les Services
                            </a>
                            <a href="<?php echo base_url('services/kitchen-renovation.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation de Cuisine
                            </a>
                            <a href="<?php echo base_url('services/bathroom-renovation.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation de Salle de Bain
                            </a>
                            <a href="<?php echo base_url('services/apartment-renovation.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Renovation Appartement
                            </a>
                            <a href="<?php echo base_url('services/interior-renovation.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation Intérieure
                            </a>
                            <a href="<?php echo base_url('services/house-renovation.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Renovation Maison
                            </a>
                            <a href="<?php echo base_url('services/complete-renovation.php'); ?>" class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation Complète
                            </a>
                        </div>
                    </li>
                    
                    <li><a href="<?php echo base_url('blog.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' || basename($_SERVER['PHP_SELF']) == 'post.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111] hover:text-[#8B6A45]'; ?> transition-colors">Blog</a></li>
                    <li><a href="<?php echo base_url('about-us.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about-us.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111] hover:text-[#8B6A45]'; ?> transition-colors">À Propos</a></li>
                    <li><a href="<?php echo base_url('contact.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111] hover:text-[#8B6A45]'; ?> transition-colors bg-[#1F1F1F] text-white px-6 py-2 hover:bg-[#E5E5E5]">Contact</a></li>
                </ul>
            </nav>
            <!-- Mobile menu -->
            <div class="mobile-menu hidden md:hidden pb-4" id="mobileMenu">
                <ul class="space-y-3">
                    <li><a href="<?php echo base_url(); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-secondary font-semibold' : 'text-dark'; ?> block py-2">Accueil</a></li>
                    
                    <!-- Services avec submenu mobile -->
                    <li>
                        <button onclick="toggleMobileSubmenu(event)" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'services.php' || strpos($_SERVER['REQUEST_URI'], '/servicios/') !== false) ? 'text-secondary font-semibold' : 'text-dark'; ?> flex items-center justify-between w-full py-2">
                            Services
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <ul class="hidden pl-4 mt-2 space-y-2" id="mobileSubmenu">
                            <li><a href="<?php echo base_url('services.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary font-semibold">Tous les Services</a></li>
                            <li><a href="<?php echo base_url('services/kitchen-renovation.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation de Cuisine</a></li>
                            <li><a href="<?php echo base_url('services/bathroom-renovation.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation de Salle de Bain</a></li>
                            <li><a href="<?php echo base_url('services/apartment-renovation.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary">Renovation Appartement</a></li>
                            <li><a href="<?php echo base_url('services/interior-renovation.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation Intérieure</a></li>
                            <li><a href="<?php echo base_url('services/house-renovation.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary">Renovation Maison</a></li>
                            <li><a href="<?php echo base_url('services/complete-renovation.php'); ?>" class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation Complète</a></li>
                        </ul>
                    </li>
                    
                    <li><a href="<?php echo base_url('blog.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' || basename($_SERVER['PHP_SELF']) == 'post.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111]'; ?> block py-2">Blog</a></li>
                    <li><a href="<?php echo base_url('about-us.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'about-us.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111]'; ?> block py-2">À Propos</a></li>
                    <li><a href="<?php echo base_url('contact.php'); ?>" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111]'; ?> block py-2 bg-[#1F1F1F] text-white px-6 hover:bg-[#E5E5E5] text-center">Contact</a></li>
                </ul>
            </div>
        </div>
    </header>
    <main>
