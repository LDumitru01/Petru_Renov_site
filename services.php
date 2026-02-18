<?php
$page_title = 'Services';
include 'includes/header.php';
require_once 'includes/db-functions.php';

// Get all active servicii
$servicii_principale = getAllServicii(true, true); // Only active and principal
$servicii_secundare = getAllServicii(true, false); // All active

// Separate main and secondary services
$servicii_main = [];
$servicii_other = [];

foreach ($servicii_secundare as $serviciu) {
    if ($serviciu['is_principal'] == 1) {
        $servicii_main[] = $serviciu;
    } else {
        $servicii_other[] = $serviciu;
    }
}
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                Nos <span class="text-[#8B6A45]">Services</span>
            </h1>
            <p class="text-xl text-[#CFCFCF]">
                Solutions professionnelles de rénovation adaptées à vos besoins
            </p>
        </div>
    </div>
</section>

<!-- Toutesles Services -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl md:text-4xl font-bold font-serif text-center mb-12 text-[#111111]">
            Nos Services
        </h2>

        <?php
        // Get all active services
        $all_services = getAllServicii(true, false);

        if (!empty($all_services)): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl">
                <?php foreach ($all_services as $serviciu): ?>
                    <a href="<?php echo base_url('service.php?id=' . $serviciu['id']); ?>"
                        class="group block bg-white border border-gray-200 hover:border-[#8B6A45] hover:shadow-xl transition-all duration-300 overflow-hidden">
                        <!-- Image -->
                        <div class="h-48 overflow-hidden bg-gray-100">
                            <?php if (!empty($serviciu['imagine'])): ?>
                                <img src="<?php echo htmlspecialchars($serviciu['imagine']); ?>"
                                    alt="<?php echo htmlspecialchars($serviciu['titlu_es']); ?>"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                            <?php else: ?>
                                <div
                                    class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#1F1F1F] to-[#242424]">
                                    <?php if (!empty($serviciu['icon_svg'])): ?>
                                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <?php echo $serviciu['icon_svg']; ?>
                                        </svg>
                                    <?php else: ?>
                                        <svg class="w-20 h-20 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                            </path>
                                        </svg>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="text-xl font-serif font-semibold mb-3 group-hover:text-[#8B6A45] transition-colors">
                                <?php echo htmlspecialchars($serviciu['titlu_es']); ?>
                            </h3>

                            <p class="text-gray-600 leading-relaxed mb-4 line-clamp-2">
                                <?php echo htmlspecialchars($serviciu['descriere_scurta'] ?: 'Service disponible'); ?>
                            </p>

                            <!-- Link -->
                            <div class="flex items-center text-sm font-semibold tracking-wide uppercase">
                                <span class="text-[#111111] group-hover:text-[#8B6A45] transition">
                                    En Savoir Plus
                                </span>
                                <div class="ml-3 w-6 h-px bg-[#8B6A45] group-hover:w-10 transition-all duration-300"></div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12">
                <p class="text-gray-600 text-lg">Aucun service disponible pour le moment.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Proceso de Trabajo -->
<section class="py-24 bg-[#F5F5F5]">

    <div class="max-w-6xl mx-auto px-4">

        <!-- Header -->
        <div class="text-center mb-16">

            <div class="flex items-center justify-center gap-4 mb-6">
                <div class="w-12 h-px bg-[#8B6A45]"></div>

                <span class="text-sm tracking-[0.3em] uppercase text-[#8B6A45] font-semibold">
                    Processus
                </span>

                <div class="w-12 h-px bg-[#8B6A45]"></div>
            </div>

            <h2 class="text-4xl md:text-5xl font-serif font-bold text-[#111111]">
                Notre Processus de Travail
            </h2>

        </div>


        <!-- Timeline horizontal -->
        <div class="relative">

            <!-- Line -->
            <div class="hidden md:block absolute top-6 left-0 w-full h-px bg-gray-300"></div>


            <div class="grid grid-cols-1 md:grid-cols-5 gap-10">

                <!-- Step -->
                <div class="text-center group">

                    <div class="relative z-10
                            mx-auto
                            w-12 h-12
                            flex items-center justify-center
                            bg-white
                            border-2 border-[#8B6A45]
                            text-[#8B6A45]
                            font-semibold
                            transition
                            group-hover:bg-[#8B6A45]
                            group-hover:text-white">

                        1

                    </div>

                    <h3 class="mt-6 font-serif font-semibold text-lg group-hover:text-[#8B6A45] transition">
                        Consultation
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Analyse de vos besoins
                    </p>

                </div>


                <!-- Step -->
                <div class="text-center group">

                    <div
                        class="relative z-10 mx-auto w-12 h-12 flex items-center justify-center bg-white border-2 border-[#8B6A45] text-[#8B6A45] font-semibold group-hover:bg-[#8B6A45] group-hover:text-white transition">
                        2
                    </div>

                    <h3 class="mt-6 font-serif font-semibold text-lg group-hover:text-[#8B6A45] transition">
                        Devis
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Offre transparente
                    </p>

                </div>


                <!-- Step -->
                <div class="text-center group">

                    <div
                        class="relative z-10 mx-auto w-12 h-12 flex items-center justify-center bg-white border-2 border-[#8B6A45] text-[#8B6A45] font-semibold group-hover:bg-[#8B6A45] group-hover:text-white transition">
                        3
                    </div>

                    <h3 class="mt-6 font-serif font-semibold text-lg group-hover:text-[#8B6A45] transition">
                        Planification
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Organisation précise
                    </p>

                </div>


                <!-- Step -->
                <div class="text-center group">

                    <div
                        class="relative z-10 mx-auto w-12 h-12 flex items-center justify-center bg-white border-2 border-[#8B6A45] text-[#8B6A45] font-semibold group-hover:bg-[#8B6A45] group-hover:text-white transition">
                        4
                    </div>

                    <h3 class="mt-6 font-serif font-semibold text-lg group-hover:text-[#8B6A45] transition">
                        Exécution
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Travaux professionnels
                    </p>

                </div>


                <!-- Step -->
                <div class="text-center group">

                    <div
                        class="relative z-10 mx-auto w-12 h-12 flex items-center justify-center bg-white border-2 border-[#8B6A45] text-[#8B6A45] font-semibold group-hover:bg-[#8B6A45] group-hover:text-white transition">
                        5
                    </div>

                    <h3 class="mt-6 font-serif font-semibold text-lg group-hover:text-[#8B6A45] transition">
                        Livraison
                    </h3>

                    <p class="text-gray-500 text-sm mt-2">
                        Garantie activée
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- Call to Action -->
<section class="py-16 bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6">
            Besoin de Plus d'Informations ?
        </h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Contactez-nous pour discuter de votre projet et recevoir un devis personnalisé
        </p>
        <a href="<?php echo base_url('contact.php'); ?>"
            class="inline-block bg-[#E5E5E5] hover:bg-[#8B6A45] text-[#111111] hover:text-white font-semibold px-8 py-4 transition-colors">
            Contactez-Nous Maintenant
        </a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>