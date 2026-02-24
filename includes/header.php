<?php
// Include paths configuration
require_once __DIR__ . '/../config/paths.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-XXXXXXX');</script>
    <!-- End Google Tag Manager -->
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Petru Renov - Entreprise professionnelle de rénovations à Wemmel, Belgique. Transformons vos espaces avec qualité et confiance.">
    <meta name="keywords" content="rénovations, construction, Wemmel, Belgique, réforme, réaménagement">
    <meta name="author" content="Petru Renov">
    <title>
        <?php echo isset($page_title) ? $page_title . ' - Petru Renov' : 'Petru Renov - Rénovations Professionnelles'; ?>
    </title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>window.BASE_PATH = <?php echo json_encode(function_exists('get_base_path') ? get_base_path() : (defined('BASE_PATH') ? BASE_PATH : '')); ?>;</script>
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
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Playfair+Display:wght@700&display=swap"
        rel="stylesheet">
    <style>
        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
            color: #1E1E1E;
            /* schimbă aici culoarea logo-ului */
            transition: color 0.3s ease;
        }

        .logo:hover {
            color: #8B6A45;
        }

        .logo__icon {
            width: 64px;
            height: 64px;
            display: block;
            flex: 0 0 auto;
        }

        .logo__text {
            line-height: 1;
        }

        .logo__title {
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 34px;
        }

        .logo__subtitle {
            font-family: Arial, Helvetica, sans-serif;
            font-weight: 600;
            letter-spacing: 3px;
            font-size: 18px;
            margin-top: 2px;
        }

        @media (max-width: 768px) {
            .logo__icon {
                width: 48px;
                height: 48px;
            }

            .logo__title {
                font-size: 24px;
            }

            .logo__subtitle {
                font-size: 14px;
            }
        }

        /* Neon Border Animation */
        @keyframes neonPulse {
            0%, 100% {
                stroke-dashoffset: 0;
                opacity: 1;
            }
            50% {
                stroke-dashoffset: 276;
                opacity: 0.7;
            }
        }

    </style>
</head>

<body class="font-sans antialiased">
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-XXXXXXX"
    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <nav class="flex items-center justify-between py-4">
                <a href="<?php echo base_url(); ?>" class="logo">
                    <svg class="logo__icon" xmlns="http://www.w3.org/2000/svg" viewBox="20.25 31.386 160 135.979"
                        role="img" aria-label="Petru Renov">
                        <g fill="currentColor">
                            <path
                                d="M91.47 42.012L80.845 31.386 20.25 92.439v74.926h15.027V99.744l-.174-.085L91.47 42.012z" />
                            <path
                                d="M130.098 42.04l.028-.028L119.5 31.386 52.313 99.721l.022.023h-.022v67.621h99.159v-15.027l-.495-52.594h-.023l.023-.023-32.186-30.839-10.248 10.248 27.407 26.713v46.495H67.339V105.87l52.149-53.039 45.822 44.506-.175.085.088 69.943h15.027V92.439L130.098 42.04z" />
                        </g>
                    </svg>

                    <div class="logo__text">
                        <div class="logo__title">PETRU</div>
                        <div class="logo__subtitle">RENOV</div>
                    </div>
                </a>
                <button class="menu-toggle md:hidden text-[#111111] focus:outline-none" aria-label="Toggle menu"
                    id="menuToggle">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <ul class="nav-menu hidden md:flex space-x-4" id="navMenu">
                    <li>
                        <a href="<?php echo base_url(); ?>" class="relative inline-block px-4 py-2 text-[#111111] border border-gray-300
   <?php echo basename($_SERVER['PHP_SELF']) == 'index.php'
       ? 'bg-[#8B6A45] text-white shadow-md'
       : 'hover:text-[#8B6A45]'; ?>">

                            <span class="relative z-10">Accueil</span>

                            <!-- Neon border continuous (sharp corners) -->
                            <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 100 40"
                                preserveAspectRatio="none">

                                <rect x="1" y="1" width="98" height="38" fill="none" stroke="#8B6A45" stroke-width="2"
                                    class="neon-path" />

                            </svg>

                        </a>
                    </li>

                    <!-- Dropdown Services -->
                    <li class="relative group">
                        <button
class="relative inline-flex items-center px-4 py-2 text-[#111111] border border-gray-300 overflow-hidden

<?php echo (basename($_SERVER['PHP_SELF']) == 'services.php' || strpos($_SERVER['REQUEST_URI'], '/services/') !== false)
    ? 'bg-[#8B6A45] text-white shadow-md'
    : 'hover:text-[#8B6A45]'; ?>">

    <!-- Content -->
    <span class="relative z-10 flex items-center">
        Services
        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"/>
        </svg>
    </span>

    <!-- Neon border continuous -->
    <svg class="pointer-events-none absolute inset-0 w-full h-full"
         viewBox="0 0 100 40"
         preserveAspectRatio="none">

        <rect x="1"
              y="1"
              width="98"
              height="38"
              fill="none"
              stroke="#8B6A45"
              stroke-width="2"
              class="neon-path"/>

    </svg>

</button>
                        <div
                            class="absolute left-0 mt-2 w-72 bg-white shadow-xl opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-50">
                            <a href="<?php echo base_url('services.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors font-semibold border-b">
                                Tous les Services
                            </a>
                            <a href="<?php echo base_url('services/kitchen-renovation.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation de Cuisine
                            </a>
                            <a href="<?php echo base_url('services/bathroom-renovation.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation de Salle de Bain
                            </a>
                            <a href="<?php echo base_url('services/apartment-renovation.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Renovation Appartement
                            </a>
                            <a href="<?php echo base_url('services/interior-renovation.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation Intérieure
                            </a>
                            <a href="<?php echo base_url('services/house-renovation.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Renovation Maison
                            </a>
                            <a href="<?php echo base_url('services/complete-renovation.php'); ?>"
                                class="block px-6 py-3 text-[#111111] hover:bg-[#F5F5F5] hover:text-[#8B6A45] transition-colors">
                                Rénovation Complète
                            </a>
                        </div>
                    </li>

                    <li>
                        <a href="<?php echo base_url('blog.php'); ?>" 
                           class="relative inline-block px-4 py-2 text-[#111111] border border-gray-300
                           <?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' || basename($_SERVER['PHP_SELF']) == 'post.php'
                               ? 'bg-[#8B6A45] text-white shadow-md'
                               : 'hover:text-[#8B6A45]'; ?>">
                            <span class="relative z-10">Blog</span>
                            <!-- Neon border -->
                            <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 100 40" preserveAspectRatio="none">
                                <rect x="1" y="1" width="98" height="38" fill="none" stroke="#8B6A45" stroke-width="2" class="neon-path" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('about-us.php'); ?>" 
                           class="relative inline-block px-4 py-2 text-[#111111] border border-gray-300
                           <?php echo basename($_SERVER['PHP_SELF']) == 'about-us.php'
                               ? 'bg-[#8B6A45] text-white shadow-md'
                               : 'hover:text-[#8B6A45]'; ?>">
                            <span class="relative z-10">À Propos</span>
                            <!-- Neon border -->
                            <svg class="pointer-events-none absolute inset-0 w-full h-full" viewBox="0 0 100 40" preserveAspectRatio="none">
                                <rect x="1" y="1" width="98" height="38" fill="none" stroke="#8B6A45" stroke-width="2" class="neon-path" />
                            </svg>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo base_url('contact.php'); ?>" 
                           class="relative inline-block px-5 py-2 border border-[#1F1F1F] font-medium
                           <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php'
                               ? 'bg-[#8B6A45] text-white shadow-lg'
                               : 'bg-[#1F1F1F] text-white hover:bg-[#8B6A45] shadow-md'; ?>">
                            <span class="relative z-10">Contact</span>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- Mobile menu -->
            <div class="mobile-menu hidden md:hidden pb-4" id="mobileMenu">
                <ul class="space-y-3">
                    <li><a href="<?php echo base_url(); ?>"
                            class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'text-secondary font-semibold' : 'text-dark'; ?> block py-2">Accueil</a>
                    </li>

                    <!-- Services avec submenu mobile -->
                    <li>
                        <button onclick="toggleMobileSubmenu(event)"
                            class="<?php echo (basename($_SERVER['PHP_SELF']) == 'services.php' || strpos($_SERVER['REQUEST_URI'], '/services/') !== false) ? 'text-secondary font-semibold' : 'text-dark'; ?> flex items-center justify-between w-full py-2">
                            Services
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7-7 7-7"></path>
                            </svg>
                        </button>
                        <ul class="hidden pl-4 mt-2 space-y-2" id="mobileSubmenu">
                            <li><a href="<?php echo base_url('services.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary font-semibold">Tous les
                                    Services</a></li>
                            <li><a href="<?php echo base_url('services/kitchen-renovation.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation de
                                    Cuisine</a></li>
                            <li><a href="<?php echo base_url('services/bathroom-renovation.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation de Salle de
                                    Bain</a></li>
                            <li><a href="<?php echo base_url('services/apartment-renovation.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary">Renovation
                                    Appartement</a></li>
                            <li><a href="<?php echo base_url('services/interior-renovation.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation
                                    Intérieure</a></li>
                            <li><a href="<?php echo base_url('services/house-renovation.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary">Renovation Maison</a>
                            </li>
                            <li><a href="<?php echo base_url('services/complete-renovation.php'); ?>"
                                    class="block py-2 text-sm text-gray-600 hover:text-secondary">Rénovation
                                    Complète</a></li>
                        </ul>
                    </li>

                    <li><a href="<?php echo base_url('blog.php'); ?>"
                            class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' || basename($_SERVER['PHP_SELF']) == 'post.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111]'; ?> block py-2">Blog</a>
                    </li>
                    <li><a href="<?php echo base_url('about-us.php'); ?>"
                            class="<?php echo basename($_SERVER['PHP_SELF']) == 'about-us.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111]'; ?> block py-2">À
                            Propos</a></li>
                    <li><a href="<?php echo base_url('contact.php'); ?>"
                            class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'text-[#8B6A45] font-semibold' : 'text-[#111111]'; ?> block py-2 bg-[#1F1F1F] text-white px-6 hover:bg-[#E5E5E5] text-center">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>
    <main>

        <style>
            /* Total perimeter approx for viewBox 100x40:
     2*(100+40)=280, minus corners a bit; 280 works great visually */
            .neon-path {
                stroke-dasharray: 280;
                stroke-dashoffset: 280;
                filter: drop-shadow(0 0 6px rgba(139, 106, 69, 0.8));
                transition: stroke-dashoffset 1000ms ease;
            }

            a:hover .neon-path {
                stroke-dashoffset: 0;
                /* draw the whole border continuously */
            }
        </style>