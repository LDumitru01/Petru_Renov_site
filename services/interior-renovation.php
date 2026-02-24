<?php 
$page_title = 'Rénovation Intérieure';
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                Rénovation <span class="text-[#8B6A45]">Intérieure</span>
            </h1>
            <p class="text-xl text-[#CFCFCF]">
                Transformez l'intérieur de votre espace avec des solutions personnalisées et de qualité supérieure
            </p>
        </div>
    </div>
</section>

<section class="py-24 bg-white">

    <div class="container mx-auto px-4">

        <div class="mx-auto grid lg:grid-cols-2 gap-20 items-center">


            <!-- Before / After images -->
            <div class="relative group">

                <div class="absolute -bottom-6 -right-6 w-full h-full bg-[#8B6A45]/5"></div>
                <div class="absolute -top-6 -left-6 w-full h-full border border-[#8B6A45]"></div>

                <div class="relative grid grid-cols-2 gap-0 overflow-hidden shadow-xl">
                    <div class="relative overflow-hidden">
                        <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Avant</span>
                        <img src="<?php echo asset_url('images/interior-before.JPG'); ?>"
                             alt="Intérieur avant rénovation"
                             class="w-full h-[300px] md:h-[380px] object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                    </div>
                    <div class="relative overflow-hidden">
                        <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Après</span>
                        <img src="<?php echo asset_url('images/interior-renovation.jpg'); ?>"
                             alt="Intérieur après rénovation"
                             class="w-full h-[300px] md:h-[380px] object-cover transition duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                    </div>
                </div>

            </div>



            <!-- TEXT CONTENT -->
            <div>


                <!-- small header -->
                <div class="flex items-center gap-4 mb-6">

                    <div class="w-12 h-px bg-[#8B6A45]"></div>

                    <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                        Rénovation Intérieure
                    </span>

                </div>



                <!-- main title -->
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-6">

                    Transformez Votre Intérieur avec Expertise

                </h2>



                <!-- description -->
                <p class="text-gray-600 text-lg mb-8 leading-relaxed">

                    Petru Renov réalise des rénovations intérieures complètes,
                    en modernisant vos espaces de vie avec précision,
                    matériaux premium et finition impeccable.

                </p>



                <!-- benefits -->
                <ul class="space-y-5">


                    <li class="flex items-center gap-4 group">

                        <div class="w-6 h-6 border border-[#8B6A45]
                                    flex items-center justify-center
                                    transition group-hover:bg-[#8B6A45]">

                            <div class="w-2 h-2 bg-[#8B6A45] group-hover:bg-white"></div>

                        </div>

                        Rénovation complète des pièces de vie

                    </li>



                    <li class="flex items-center gap-4 group">

                        <div class="w-6 h-6 border border-[#8B6A45]
                                    flex items-center justify-center
                                    transition group-hover:bg-[#8B6A45]">

                            <div class="w-2 h-2 bg-[#8B6A45] group-hover:bg-white"></div>

                        </div>

                        Modernisation des murs, sols et plafonds

                    </li>



                    <li class="flex items-center gap-4 group">

                        <div class="w-6 h-6 border border-[#8B6A45]
                                    flex items-center justify-center
                                    transition group-hover:bg-[#8B6A45]">

                            <div class="w-2 h-2 bg-[#8B6A45] group-hover:bg-white"></div>

                        </div>

                        Installation électrique et éclairage moderne

                    </li>



                    <li class="flex items-center gap-4 group">

                        <div class="w-6 h-6 border border-[#8B6A45]
                                    flex items-center justify-center
                                    transition group-hover:bg-[#8B6A45]">

                            <div class="w-2 h-2 bg-[#8B6A45] group-hover:bg-white"></div>

                        </div>

                        Finitions premium et design personnalisé

                    </li>


                </ul>

            </div>


        </div>

    </div>

</section>



<!-- Contenido Principal -->
<section class="py-24 bg-white">

    <div class="container mx-auto px-4">

        <div class="mx-auto">


            <!-- HEADER -->
            <div class="text-center mb-20">

                <div class="flex items-center justify-center gap-4 mb-6">

                    <div class="w-12 h-px bg-[#8B6A45]"></div>

                    <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                        Service Complet
                    </span>

                    <div class="w-12 h-px bg-[#8B6A45]"></div>

                </div>


                <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-6">

                    Un Service Complet Clé en Main

                </h2>


                <p class="text-gray-600 text-lg max-w-3xl mx-auto leading-relaxed">

                    De la planification initiale à la livraison finale, nous gérons l'intégralité de votre projet de rénovation.  
                    Un seul interlocuteur pour une transformation complète de votre espace.

                </p>


                <p class="text-gray-600 text-lg max-w-3xl mx-auto mt-4 leading-relaxed">

                    Notre approche globale garantit cohérence, qualité et respect des délais, que vous rénoviez une maison, un appartement ou un espace commercial.

                </p>


            </div>



            <!-- SERVICES GRID -->
            <div class="grid md:grid-cols-2 lg:grid-cols-2 gap-10 mb-24">


                <!-- CARD -->
                <div class="border border-gray-200 p-10 hover:border-[#8B6A45] hover:shadow-lg transition">


                    <h3 class="text-xl font-serif font-semibold mb-6">
                        Planification et Design
                    </h3>


                    <ul class="space-y-4 text-gray-600">


                        <li class="flex items-start gap-3">

                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>

                            Consultation et analyse des besoins

                        </li>


                        <li class="flex items-start gap-3">

                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>

                            Plans 3D et visualisations

                        </li>


                        <li class="flex items-start gap-3">

                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>

                            Devis détaillé et transparent

                        </li>


                        <li class="flex items-start gap-3">

                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>

                            Planification du calendrier

                        </li>


                    </ul>


                </div>



                <!-- CARD -->
                <div class="border border-gray-200 p-10 hover:border-[#8B6A45] hover:shadow-lg transition">


                    <h3 class="text-xl font-serif font-semibold mb-6">
                        Gros Œuvre
                    </h3>


                    <ul class="space-y-4 text-gray-600">


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Démolition et dépose
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Maçonnerie et cloisons
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Charpente et toiture (si nécessaire)
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Menuiseries extérieures
                        </li>


                    </ul>


                </div>



                <!-- CARD -->
                <div class="border border-gray-200 p-10 hover:border-[#8B6A45] hover:shadow-lg transition">


                    <h3 class="text-xl font-serif font-semibold mb-6">
                        Installations Techniques
                    </h3>


                    <ul class="space-y-4 text-gray-600">


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Électricité complète aux normes
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Plomberie et sanitaires
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Chauffage et climatisation
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Ventilation et extraction
                        </li>


                    </ul>


                </div>



                <!-- CARD -->
                <div class="border border-gray-200 p-10 hover:border-[#8B6A45] hover:shadow-lg transition">


                    <h3 class="text-xl font-serif font-semibold mb-6">
                        Finitions et Décoration
                    </h3>


                    <ul class="space-y-4 text-gray-600">


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Peinture intérieure et extérieure
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Revêtements de sols (parquet, carrelage...)
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Cuisine équipée et salle de bain
                        </li>


                        <li class="flex items-start gap-3">
                            <div class="w-2 h-2 bg-[#8B6A45] mt-2"></div>
                            Touches décoratives finales
                        </li>


                    </ul>


                </div>


            </div>



            <!-- PROCESS -->
            <div class="mb-24">


                <div class="text-center mb-16">

                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111]">

                        Notre Processus en 6 Étapes

                    </h2>

                </div>


                <div class="grid md:grid-cols-3 lg:grid-cols-6 gap-8 text-center">


                    <?php
                    $steps = [
                        ["Premier Contact","Évaluation gratuite de votre projet"],
                        ["Design sur Mesure","Plans 3D et choix des matériaux"],
                        ["Devis Transparent","Prix fixe sans surprises"],
                        ["Préparation","Organisation du chantier"],
                        ["Réalisation","Travaux professionnels et suivis"],
                        ["Livraison","Réception et garantie"]
                    ];

                    foreach($steps as $i=>$step):
                    ?>

                    <div>

                        <div class="w-14 h-14 border border-[#8B6A45] mx-auto mb-4 flex items-center justify-center font-semibold text-[#8B6A45]">

                            <?php echo $i+1; ?>

                        </div>


                        <h3 class="font-semibold mb-2">

                            <?php echo $step[0]; ?>

                        </h3>


                        <p class="text-gray-500 text-sm">

                            <?php echo $step[1]; ?>

                        </p>


                    </div>

                    <?php endforeach; ?>


                </div>

            </div>



            <!-- CTA -->
           



        </div>

    </div>

     <div class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white p-16 text-center">


                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-6">

                    Prêt pour Votre Transformation Complète?

                </h2>


                <p class="text-gray-300 mb-8">

                    Demandez votre devis gratuit et personnalisé

                </p>


                <a href="<?php echo base_url('contact.php'); ?>"
                   class="inline-block bg-[#8B6A45] hover:bg-[#9B7A55] px-10 py-4 font-semibold transition">

                    Demander un Devis Gratuit

                </a>


            </div>

</section>


<?php include '../includes/footer.php'; ?>
