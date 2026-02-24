<?php
$page_title = 'Rénovation de Cuisine';
include '../includes/header.php';
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                Rénovation de <span class="text-[#8B6A45]">Cuisine</span>
            </h1>
            <p class="text-xl text-[#CFCFCF]">
                Transformez votre cuisine en un espace fonctionnel et élégant qui reflète votre style de vie
            </p>
        </div>
    </div>
</section>

<section class="py-24 bg-white">

    <div class="container mx-auto px-4">

        <div class="grid lg:grid-cols-2 gap-16 items-center">


            <!-- Before / After images -->
            <div class="relative">

                <!-- Background decorative (site style) -->
                <div class="absolute -top-6 -left-6 w-full h-full border border-[#8B6A45]"></div>

                <div class="relative grid grid-cols-2 gap-0 overflow-hidden shadow-xl">
                    <!-- Avant -->
                    <div class="relative overflow-hidden">
                        <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Avant</span>
                        <img src="<?php echo asset_url('images/kitchen-before.JPG'); ?>"
                             alt="Cuisine avant rénovation"
                             class="w-full h-[280px] md:h-[380px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                    </div>
                    <!-- Après -->
                    <div class="relative overflow-hidden">
                        <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Après</span>
                        <img src="<?php echo asset_url('images/kitchen.jpeg'); ?>"
                             alt="Cuisine après rénovation"
                             class="w-full h-[280px] md:h-[380px] object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                    </div>
                </div>

            </div>


            <!-- Text -->
            <div>

                <div class="flex items-center gap-4 mb-6">

                    <div class="w-12 h-px bg-[#8B6A45]"></div>

                    <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                        Expertise
                    </span>

                </div>


                <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-6">

                    La Cuisine de Vos Rêves

                </h2>


                <p class="text-gray-600 text-lg mb-6 leading-relaxed">

                    Nous concevons des cuisines modernes, élégantes et parfaitement adaptées à votre espace.

                </p>


                <ul class="space-y-4">

                    <li class="flex items-center gap-4">

                        <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">

                            <div class="w-2 h-2 bg-[#8B6A45]"></div>

                        </div>

                        Design personnalisé

                    </li>


                    <li class="flex items-center gap-4">

                        <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">
                            <div class="w-2 h-2 bg-[#8B6A45]"></div>
                        </div>

                        Matériaux premium

                    </li>


                    <li class="flex items-center gap-4">

                        <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">
                            <div class="w-2 h-2 bg-[#8B6A45]"></div>
                        </div>

                        Installation professionnelle

                    </li>

                </ul>

            </div>


        </div>

    </div>

</section>


<!-- Contenido Principal -->
<section class="py-20 bg-white">

    <div class="container mx-auto px-4">


        <!-- SECTION HEADER -->
        <div class="max-w-3xl mx-auto text-center mb-20">

            <div class="flex items-center justify-center gap-4 mb-6">

                <div class="w-12 h-px bg-[#8B6A45]"></div>

                <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                    Services Cuisine
                </span>

                <div class="w-12 h-px bg-[#8B6A45]"></div>

            </div>


            <h2 class="text-4xl md:text-5xl font-serif font-bold text-[#111111] mb-6">

                Rénovation Complète de Cuisine

            </h2>


            <p class="text-gray-600 text-lg leading-relaxed">

                Nous proposons des solutions complètes pour la rénovation de votre cuisine,
                de la conception initiale jusqu'à l'installation finale, avec une attention
                particulière aux détails, aux matériaux et à la qualité d'exécution.

            </p>

        </div>



        <!-- SERVICES GRID -->
        <div class="grid lg:grid-cols-2 gap-12 mx-auto">


            <!-- Service Block 1 -->
            <div class="group">

                <div class="border border-gray-200 p-10 h-full
                        hover:border-[#8B6A45]
                        hover:shadow-xl
                        transition-all duration-300">

                    <div class="flex items-center gap-4 mb-6">

                        <div class="w-10 h-10 flex items-center justify-center border border-[#8B6A45]">

                            <div class="w-2 h-2 bg-[#8B6A45]"></div>

                        </div>

                        <h3 class="text-2xl font-serif font-semibold text-[#111111]">

                            Design et Planification

                        </h3>

                    </div>


                    <p class="text-gray-600 mb-6 leading-relaxed">

                        Nous concevons votre cuisine selon vos besoins,
                        votre espace et votre style, avec une approche fonctionnelle
                        et esthétique.

                    </p>


                    <ul class="space-y-4 text-gray-600">

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Conception 3D personnalisée

                        </li>

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Optimisation de l'espace

                        </li>

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Conseil en matériaux

                        </li>

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Sélection des équipements

                        </li>

                    </ul>

                </div>

            </div>



            <!-- Service Block 2 -->
            <div class="group">

                <div class="border border-gray-200 p-10 h-full
                        hover:border-[#8B6A45]
                        hover:shadow-xl
                        transition-all duration-300">

                    <div class="flex items-center gap-4 mb-6">

                        <div class="w-10 h-10 flex items-center justify-center border border-[#8B6A45]">

                            <div class="w-2 h-2 bg-[#8B6A45]"></div>

                        </div>

                        <h3 class="text-2xl font-serif font-semibold text-[#111111]">

                            Installation et Finitions

                        </h3>

                    </div>


                    <p class="text-gray-600 mb-6 leading-relaxed">

                        Notre équipe assure une installation professionnelle avec précision
                        et respect des normes.

                    </p>


                    <ul class="space-y-4 text-gray-600">

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Pose de meubles sur mesure

                        </li>

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Installation plans de travail

                        </li>

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Installation plomberie & électricité

                        </li>

                        <li class="flex items-start gap-3">

                            <div class="w-1.5 h-1.5 bg-[#8B6A45] mt-2"></div>

                            Éclairage moderne LED

                        </li>

                    </ul>

                </div>

            </div>


        </div>



        <!-- WHY US -->
        <div class="mt-24 max-w-6xl mx-auto">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-serif font-bold text-[#111111] mb-6">
                    Pourquoi Choisir Petru Renov
                </h2>
                <p class="text-gray-600 max-w-2xl mx-auto">

                    Une expertise reconnue, des matériaux premium et un service professionnel
                    pour garantir un résultat exceptionnel.
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">

                <!-- Card -->
                <div class="border border-gray-200 p-8 text-center hover:shadow-lg transition">

                    <div class="text-[#8B6A45] font-bold text-3xl mb-3">

                        10+

                    </div>

                    <h3 class="font-semibold mb-2">

                        Années d'expérience

                    </h3>

                    <p class="text-gray-600 text-sm">

                        Expertise professionnelle éprouvée

                    </p>

                </div>

                <!-- Card -->
                <div class="border border-gray-200 p-8 text-center hover:shadow-lg transition">

                    <div class="text-[#8B6A45] font-bold text-3xl mb-3">

                        350+

                    </div>

                    <h3 class="font-semibold mb-2">

                        Projets réalisés

                    </h3>

                    <p class="text-gray-600 text-sm">

                        Clients satisfaits en Belgique

                    </p>

                </div>
                <!-- Card -->
                <div class="border border-gray-200 p-8 text-center hover:shadow-lg transition">

                    <div class="text-[#8B6A45] font-bold text-3xl mb-3">

                        100%

                    </div>

                    <h3 class="font-semibold mb-2">

                        Satisfaction client

                    </h3>

                    <p class="text-gray-600 text-sm">

                        Qualité et professionnalisme

                    </p>

                </div>
            </div>
        </div>
    </div>
    <div class="mt-16 text-center bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white p-12">
        <h2 class="text-3xl font-bold font-serif mb-4">Transformez Votre Intérieur</h2>
        <p class="text-xl mb-8">Contactez-nous pour discuter de votre projet</p>
        <a href="<?php echo base_url('contact.php'); ?>"
            class="inline-block bg-[#8B6A45] hover:bg-[#9B7A55] text-white font-semibold px-8 py-4 transition-colors rounded">
            Demander un Devis Gratuit
        </a>
    </div>



</section>


<?php include '../includes/footer.php'; ?>