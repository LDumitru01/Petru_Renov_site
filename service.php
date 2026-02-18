<?php
/**
 * Pagina Premium pentru afișarea unui serviciu individual
 * URL: /service.php?id=X sau /service.php?slug=slug-serviciu
 */

require_once 'includes/db-functions.php';

// Verifică dacă avem ID sau slug
$serviciu_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$serviciu_slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// Obține serviciul
if ($serviciu_id > 0) {
    $serviciu = getServiciuById($serviciu_id);
} elseif (!empty($serviciu_slug)) {
    $serviciu = getServiciuBySlug($serviciu_slug);
} else {
    require_once 'config/paths.php';
    header('Location: ' . base_url('services.php'));
    exit;
}

// Dacă serviciul nu există, redirecționează
if (!$serviciu) {
    require_once 'config/paths.php';
    header('Location: ' . base_url('services.php'));
    exit;
}

// Extrage informațiile
$titlu = htmlspecialchars($serviciu['titlu_es'] ?? 'Service');
$descriere_scurta = htmlspecialchars($serviciu['descriere_scurta'] ?? '');
$descriere_completa = $serviciu['descriere_completa'] ?? '';
$imagine = $serviciu['imagine'] ?? '';
$icon_svg = $serviciu['icon_svg'] ?? '';

$page_title = $titlu;
include 'includes/header.php'; 
?>

<!-- HERO PREMIUM WITH IMAGE BACKGROUND -->
<section class="relative min-h-[70vh] flex items-center text-white overflow-hidden">
    <!-- Background Image -->
    <?php if (!empty($imagine)): ?>
        <div class="absolute inset-0">
            <img src="<?php echo base_url($imagine); ?>" 
                 alt="<?php echo $titlu; ?>" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/90 via-black/70 to-black/40"></div>
        </div>
    <?php else: ?>
        <div class="absolute inset-0 bg-gradient-to-br from-[#1F1F1F] via-[#242424] to-[#2A2A2A]"></div>
    <?php endif; ?>

    <!-- Content -->
    <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="max-w-4xl">
            
            <!-- Breadcrumb -->
            <nav class="flex items-center gap-2 text-sm mb-8 text-gray-400">
                <a href="<?php echo base_url(); ?>" class="hover:text-[#8B6A45] transition">Accueil</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <a href="<?php echo base_url('services.php'); ?>" class="hover:text-[#8B6A45] transition">Services</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
                <span class="text-white"><?php echo $titlu; ?></span>
            </nav>

            <!-- Icon (if exists and no image) -->
            <?php if (!empty($icon_svg) && empty($imagine)): ?>
                <div class="inline-flex items-center justify-center w-20 h-20 bg-[#8B6A45]/10 backdrop-blur-sm border border-[#8B6A45]/20 rounded-lg mb-6">
                    <svg class="w-10 h-10 text-[#8B6A45]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <?php echo $icon_svg; ?>
                    </svg>
                </div>
            <?php endif; ?>

            <!-- Tag -->
            <div class="inline-block mb-4">
                <span class="px-4 py-1.5 bg-[#8B6A45]/20 text-[#D4AF7A] text-xs uppercase tracking-widest border border-[#8B6A45]/30 backdrop-blur-sm">
                    Service Premium
                </span>
            </div>

            <!-- Title -->
            <h1 class="text-4xl sm:text-5xl md:text-6xl font-bold font-serif mb-6 leading-tight">
                <?php echo $titlu; ?>
            </h1>

            <!-- Short Description -->
            <?php if (!empty($descriere_scurta)): ?>
                <p class="text-lg sm:text-xl text-gray-300 mb-8 max-w-2xl leading-relaxed">
                    <?php echo $descriere_scurta; ?>
                </p>
            <?php endif; ?>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="<?php echo base_url('contact.php'); ?>" 
                   class="inline-flex items-center justify-center gap-2 bg-[#8B6A45] hover:bg-[#6e5336] text-white font-semibold px-8 py-4 transition-all duration-300 hover:shadow-lg hover:shadow-[#8B6A45]/20">
                    Demander un Devis
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
                <a href="tel:+32123456789" 
                   class="inline-flex items-center justify-center gap-2 border-2 border-white/80 hover:border-[#8B6A45] text-white hover:text-[#8B6A45] font-semibold px-8 py-4 transition-all backdrop-blur-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                    </svg>
                    Appelez Maintenant
                </a>
            </div>

        </div>
    </div>
</section>

<!-- MAIN CONTENT SECTION -->
<section class="py-16 lg:py-24 bg-[#f8f8f8]">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto">

            <!-- Description Complète Section -->
            <?php if (!empty($descriere_completa)): ?>
                <div class="bg-white p-8 lg:p-12 shadow-sm mb-12">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-12 h-px bg-[#8B6A45]"></div>
                        <h2 class="text-sm uppercase tracking-widest text-[#8B6A45] font-semibold">Description Détaillée</h2>
                    </div>
                    <div class="prose prose-lg max-w-none prose-headings:font-serif prose-headings:text-[#111111] prose-p:text-gray-700 prose-p:leading-relaxed prose-a:text-[#8B6A45] prose-strong:text-[#111111]">
                        <?php echo $descriere_completa; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Why Choose Us Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8 mb-12">
                
                <div class="bg-white p-8 shadow-sm hover:shadow-lg transition-shadow duration-300 border-t-2 border-[#8B6A45]">
                    <div class="flex items-center justify-center w-14 h-14 bg-[#8B6A45]/10 rounded-lg mb-6">
                        <svg class="w-7 h-7 text-[#8B6A45]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold font-serif mb-3 text-[#111111]">Qualité Garantie</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous utilisons uniquement des matériaux premium et des techniques éprouvées pour assurer la durabilité de nos rénovations.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-sm hover:shadow-lg transition-shadow duration-300 border-t-2 border-[#8B6A45]">
                    <div class="flex items-center justify-center w-14 h-14 bg-[#8B6A45]/10 rounded-lg mb-6">
                        <svg class="w-7 h-7 text-[#8B6A45]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold font-serif mb-3 text-[#111111]">Respect des Délais</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous planifions méticuleusement chaque projet pour respecter les délais convenus et minimiser les perturbations.
                    </p>
                </div>

                <div class="bg-white p-8 shadow-sm hover:shadow-lg transition-shadow duration-300 border-t-2 border-[#8B6A45]">
                    <div class="flex items-center justify-center w-14 h-14 bg-[#8B6A45]/10 rounded-lg mb-6">
                        <svg class="w-7 h-7 text-[#8B6A45]" fill="none" stroke="currentColor"viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold font-serif mb-3 text-[#111111]">Service Personnalisé</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Chaque projet est unique. Nous travaillons en étroite collaboration avec vous pour réaliser votre vision.
                    </p>
                </div>

            </div>

            <!-- Process Section -->
            <div class="bg-white p-8 lg:p-12 shadow-sm mb-12">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-12 h-px bg-[#8B6A45]"></div>
                    <h2 class="text-sm uppercase tracking-widest text-[#8B6A45] font-semibold">Notre Processus</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    
                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-[#8B6A45] text-white text-2xl font-bold font-serif rounded-full mb-4">1</div>
                        <h3 class="text-lg font-bold mb-2">Consultation</h3>
                        <p class="text-gray-600 text-sm">Rencontre pour comprendre vos besoins et vision</p>
                    </div>

                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-[#8B6A45] text-white text-2xl font-bold font-serif rounded-full mb-4">2</div>
                        <h3 class="text-lg font-bold mb-2">Planification</h3>
                        <p class="text-gray-600 text-sm">Devis détaillé et planning du projet</p>
                    </div>

                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-[#8B6A45] text-white text-2xl font-bold font-serif rounded-full mb-4">3</div>
                        <h3 class="text-lg font-bold mb-2">Réalisation</h3>
                        <p class="text-gray-600 text-sm">Exécution professionnelle avec suivi régulier</p>
                    </div>

                    <div class="text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-[#8B6A45] text-white text-2xl font-bold font-serif rounded-full mb-4">4</div>
                        <h3 class="text-lg font-bold mb-2">Livraison</h3>
                        <p class="text-gray-600 text-sm">Inspection finale et garantie satisfaction</p>
                    </div>

                </div>
            </div>

            <!-- CTA Premium -->
            <div class="relative overflow-hidden bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white p-12 lg:p-16 rounded-lg shadow-xl">
                <div class="absolute top-0 right-0 w-64 h-64 bg-[#8B6A45]/10 rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#8B6A45]/10 rounded-full blur-3xl"></div>
                
                <div class="relative z-10 max-w-3xl mx-auto text-center">
                    <h2 class="text-3xl sm:text-4xl font-bold font-serif mb-4">
                        Prêt à Transformer Votre Espace?
                    </h2>
                    <p class="text-xl text-gray-300 mb-8">
                        Contactez-nous aujourd'hui pour un devis gratuit et sans engagement
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="<?php echo base_url('contact.php'); ?>" 
                           class="inline-flex items-center justify-center gap-2 bg-[#8B6A45] hover:bg-[#6e5336] text-white font-semibold px-10 py-5 text-lg transition-all duration-300 hover:shadow-xl">
                            Demander un Devis Gratuit
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                        </a>
                        <a href="tel:+32123456789" 
                           class="inline-flex items-center justify-center gap-2 border-2 border-white/80 hover:bg-white hover:text-[#1F1F1F] text-white font-semibold px-10 py-5 text-lg transition-all">
                            +32 123 456 789
                        </a>
                    </div>
                </div>
            </div>

            <!-- Back Navigation -->
            <div class="mt-12 text-center">
                <a href="<?php echo base_url('services.php'); ?>" 
                   class="inline-flex items-center gap-2 text-[#8B6A45] hover:text-[#6e5336] font-semibold text-lg transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Voir Tous Nos Services
                </a>
            </div>

        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
