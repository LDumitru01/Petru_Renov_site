<?php

// ======================================================
// HOME SERVICES SECTION
// Independent, safe, professional
// ======================================================

// Include DB functions
require_once __DIR__ . '/../db-functions.php';

// Get main services
$servicii_principale = getAllServicii(true, true);

// Safety fallback
if (!is_array($servicii_principale)) {
    $servicii_principale = [];
}

// Limit to 3 services
$servicii_principale = array_slice($servicii_principale, 0, 3);

?>

<section class="py-20 bg-white">

    <div class="container mx-auto px-4">


        <!-- Section Header -->
        <div class="max-w-2xl mb-16 mx-auto text-center">

            <div class="flex items-center justify-center gap-4 mb-4 w-fit mx-auto">
                <div class="w-12 h-px bg-[#8B6A45]"></div>

                <span class="text-sm tracking-[0.2em] uppercase text-[#8B6A45] font-semibold">
                    Expertise
                </span>
            </div>

            <h2 class="text-4xl md:text-5xl font-serif font-bold text-[#111111] mb-6">
                Nos Services
            </h2>

            <p class="text-lg text-gray-500 leading-relaxed">
                Des solutions complètes et sur mesure pour transformer votre espace
                avec précision, qualité et finition impeccable.
            </p>

        </div>


        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 items-stretch">

            <?php if (!empty($servicii_principale)): ?>

                <?php foreach ($servicii_principale as $serviciu): ?>

                    <?php

                    $id = intval($serviciu['id'] ?? 0);

                    $titlu = htmlspecialchars($serviciu['titlu_es'] ?? 'Service');

                    $descriere = htmlspecialchars($serviciu['descriere_scurta'] ?? '');

                    $imagine = $serviciu['imagine'] ?? '';

                    $slug = htmlspecialchars($serviciu['slug'] ?? '');

                    $icon = $serviciu['icon_svg'] ?? '';

                    ?>

                    <a href="<?php echo base_url('service.php?id=' . $id); ?>" class="group block">

                        <div class="bg-white border border-gray-200
            hover:border-[#8B6A45]
            transition-all duration-300
            overflow-hidden
            h-full flex flex-col">

                            <!-- Image -->
                            <div class="h-64 overflow-hidden bg-gray-100">

                                <?php if (!empty($imagine)): ?>

                                    <img src="<?php echo base_url(htmlspecialchars($imagine)); ?>" alt="<?php echo $titlu; ?>"
                                        class="w-full h-full object-cover
                               group-hover:scale-105
                               transition duration-500">

                                <?php else: ?>

                                    <div class="w-full h-full flex items-center justify-center bg-[#1F1F1F]">

                                        <svg class="w-14 h-14 text-white opacity-80" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <?php echo $icon ?: '
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="1.5"
                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745"></path>';
                                            ?>

                                        </svg>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- Content -->
                            <div class="p-8">

                                <h3 class="text-2xl font-serif font-semibold mb-3
                               group-hover:text-[#8B6A45]
                               transition-colors">

                                    <?php echo $titlu; ?>

                                </h3>


                                <p class="text-gray-500 leading-relaxed mb-6">

                                    <?php echo $descriere; ?>

                                </p>


                                <!-- Link -->
                                <div class="flex items-center text-sm font-semibold tracking-wide uppercase">

                                    <span class="text-[#111111] group-hover:text-[#8B6A45] transition">
                                        Voir le Service
                                    </span>

                                    <div class="ml-3 w-6 h-px bg-[#8B6A45]
                                    group-hover:w-10
                                    transition-all duration-300">
                                    </div>

                                </div>

                            </div>

                        </div>

                    </a>

                <?php endforeach; ?>

            <?php else: ?>


                <!-- No services fallback -->
                <div class="col-span-full text-center py-16">

                    <p class="text-gray-500 text-lg">
                        Aucun service disponible pour le moment.
                    </p>

                </div>


            <?php endif; ?>


        </div>


        <!-- CTA -->
        <div class="mt-20">

            <a href="<?php echo base_url('services.php'); ?>" class="inline-flex items-center gap-4
                  text-[#111111]
                  hover:text-[#8B6A45]
                  font-semibold
                  tracking-wide
                  uppercase">

                Voir Tous les Services

                <div class="w-10 h-px bg-[#8B6A45]"></div>

            </a>

        </div>


    </div>

</section>