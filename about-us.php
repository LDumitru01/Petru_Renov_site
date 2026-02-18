<?php 
$page_title = 'À Propos de Nous';
include 'includes/header.php'; 
?>

<!-- HERO PREMIUM -->
<section class="relative min-h-[70vh] flex items-center text-white">

    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="<?php echo asset_url('images/about-hero.jpg'); ?>"
             class="w-full h-full object-cover" 
             alt="Petru Renov rénovation premium">
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>
    </div>

    <!-- Content -->
    <div class="relative container mx-auto px-4">
        <div class="max-w-3xl">

            <p class="text-[#8B6A45] uppercase tracking-widest mb-4 font-semibold">
                Petru Renov
            </p>

            <h1 class="text-4xl md:text-6xl font-bold font-serif leading-tight mb-6">
                L'excellence dans la rénovation
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-8">
                Plus de 10 ans d'expérience à transformer des espaces en environnements élégants, modernes et durables.
            </p>

            <a href="<?php echo base_url('contact.php'); ?>"
               class="inline-block bg-[#8B6A45] hover:bg-[#6e5336] px-8 py-4 text-white font-semibold transition">
               Demander une consultation
            </a>

        </div>
    </div>

</section>


<!-- HISTOIRE PREMIUM -->
<section class="py-24 bg-[#0f0f0f] text-white">

    <div class="container mx-auto px-4">

        <div class="grid md:grid-cols-2 gap-16 items-center">

            <div>
                <img src="<?php echo asset_url('images/about-company.png'); ?>"
                     class="w-full h-[500px] object-cover"
                     alt="Petru Renov équipe">
            </div>

            <div>

                <p class="text-[#8B6A45] uppercase tracking-widest mb-4">
                    Notre histoire
                </p>

                <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6">
                    Une vision basée sur la qualité et la confiance
                </h2>

                <p class="text-gray-400 mb-6 text-lg leading-relaxed">
                    Petru Renov a été fondée avec une mission claire : offrir des services de rénovation haut de gamme, combinant expertise technique, matériaux de qualité et design moderne.
                </p>

                <p class="text-gray-400 mb-6 leading-relaxed">
                    Depuis plus de 10 ans, nous avons réalisé des centaines de projets à Wemmel, Bruxelles et ses environs, en transformant des appartements, maisons et espaces commerciaux.
                </p>

                <p class="text-gray-400 leading-relaxed">
                    Chaque projet est traité avec précision, professionnalisme et attention aux détails.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- VALEURS PREMIUM -->
<section class="py-28 bg-white">

    <div class="container mx-auto px-4">

        <!-- Header -->
        <div class="text-center mb-20">

            <p class="text-[#8B6A45] uppercase tracking-[0.25em] mb-3 font-semibold text-sm">
                Nos valeurs
            </p>

            <h2 class="text-3xl md:text-5xl font-bold font-serif text-black">
                Ce qui définit notre standard
            </h2>

        </div>


        <!-- Cards -->
        <div class="grid md:grid-cols-3 gap-10 max-w-7xl mx-auto">


            <!-- Card -->
            <div class="group relative overflow-hidden border border-gray-200 p-10 cursor-pointer">

                <!-- animated background -->
                <div class="absolute inset-0 bg-[#8B6A45]
                            translate-y-full
                            group-hover:translate-y-0
                            transition-transform duration-500 ease-out">
                </div>

                <!-- content -->
                <div class="relative z-10">

                    <h3 class="text-2xl font-semibold mb-4
                               transition-colors duration-300
                               group-hover:text-white">

                        Qualité absolue

                    </h3>

                    <p class="text-gray-600 leading-relaxed
                              transition-colors duration-300
                              group-hover:text-white">

                        Nous utilisons uniquement des matériaux premium et des techniques professionnelles pour garantir des résultats durables.

                    </p>

                </div>

            </div>





            <!-- Card -->
            <div class="group relative overflow-hidden border border-gray-200 p-10 cursor-pointer">

                <div class="absolute inset-0 bg-[#8B6A45]
                            translate-y-full
                            group-hover:translate-y-0
                            transition-transform duration-500 ease-out">
                </div>

                <div class="relative z-10">

                    <h3 class="text-2xl font-semibold mb-4 transition-colors duration-300 group-hover:text-white">
                        Transparence totale
                    </h3>

                    <p class="text-gray-600 leading-relaxed transition-colors duration-300 group-hover:text-white">
                        Communication claire, délais respectés et aucun compromis sur la confiance.
                    </p>

                </div>

            </div>





            <!-- Card -->
            <div class="group relative overflow-hidden border border-gray-200 p-10 cursor-pointer">

                <div class="absolute inset-0 bg-[#8B6A45]
                            translate-y-full
                            group-hover:translate-y-0
                            transition-transform duration-500 ease-out">
                </div>

                <div class="relative z-10">

                    <h3 class="text-2xl font-semibold mb-4 transition-colors duration-300 group-hover:text-white">
                        Innovation moderne
                    </h3>

                    <p class="text-gray-600 leading-relaxed transition-colors duration-300 group-hover:text-white">
                        Nous appliquons les dernières tendances en design et construction.
                    </p>

                </div>

            </div>


        </div>

    </div>

</section>



<!-- STATISTICI PREMIUM -->
<section class="py-24 bg-[#0f0f0f] text-white">

    <div class="container mx-auto px-4">

        <div class="grid md:grid-cols-4 gap-12 text-center">

            <div>
                <h3 class="text-4xl font-bold text-[#8B6A45] mb-2">
                    10+
                </h3>
                <p class="text-gray-400">
                    Années d'expérience
                </p>
            </div>

            <div>
                <h3 class="text-4xl font-bold text-[#8B6A45] mb-2">
                    500+
                </h3>
                <p class="text-gray-400">
                    Projets réalisés
                </p>
            </div>

            <div>
                <h3 class="text-4xl font-bold text-[#8B6A45] mb-2">
                    98%
                </h3>
                <p class="text-gray-400">
                    Clients satisfaits
                </p>
            </div>

            <div>
                <h3 class="text-4xl font-bold text-[#8B6A45] mb-2">
                    2 ans
                </h3>
                <p class="text-gray-400">
                    Garantie travaux
                </p>
            </div>

        </div>

    </div>

</section>


<!-- CTA PREMIUM -->
<section class="py-24 bg-white">

    <div class="container mx-auto px-4 text-center">

        <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6">
            Prêt à transformer votre espace ?
        </h2>

        <p class="text-gray-600 mb-8 text-lg">
            Contactez Petru Renov aujourd'hui et recevez une consultation gratuite.
        </p>

        <a href="<?php echo base_url('contact.php'); ?>"
           class="inline-block bg-black text-white px-10 py-4 hover:bg-[#8B6A45] transition font-semibold">
           Contactez-nous
        </a>

    </div>

</section>


<?php include 'includes/footer.php'; ?>
