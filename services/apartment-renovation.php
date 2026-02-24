<?php 
$page_title = 'Rénovation d\'Appartement';
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                Rénovation <span class="text-[#8B6A45]">d'Appartement</span>
            </h1>
            <p class="text-xl text-[#CFCFCF]">
                Transformez votre appartement en un espace moderne et fonctionnel qui reflète votre personnalité
            </p>
        </div>
    </div>
</section>

<!-- Contenido Principal -->
<!-- CONTENU PRINCIPAL -->
<section class="py-24 bg-white">

    <div class="container mx-auto px-4">

        <div class="mx-auto">


            <!-- SECTION INTRO IMAGE + TEXT -->
            <div class="grid lg:grid-cols-2 gap-16 items-center mb-24">


                <!-- Before / After images -->
                <div class="relative">

                    <div class="absolute -top-6 -left-6 w-full h-full border border-[#8B6A45]"></div>

                    <div class="relative grid grid-cols-2 gap-0 overflow-hidden shadow-xl">
                        <div class="relative overflow-hidden">
                            <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Avant</span>
                            <img src="<?php echo asset_url('images/appartement-before.jpg'); ?>"
                                 alt="Appartement avant rénovation"
                                 class="w-full h-[280px] md:h-[380px] object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                        </div>
                        <div class="relative overflow-hidden">
                            <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Après</span>
                            <img src="<?php echo asset_url('images/appartement-renovation.jpg'); ?>"
                                 alt="Appartement après rénovation"
                                 class="w-full h-[280px] md:h-[380px] object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                        </div>
                    </div>

                </div>



                <!-- TEXT -->
                <div>

                    <div class="flex items-center gap-4 mb-6">

                        <div class="w-12 h-px bg-[#8B6A45]"></div>

                        <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                            Expertise
                        </span>

                    </div>


                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-6">

                        Rénovation Complète d'Appartement

                    </h2>


                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">

                        Nous réalisons des rénovations complètes d'appartements,
                        transformant votre espace en un environnement moderne,
                        fonctionnel et élégant, adapté à vos besoins et à votre style de vie.

                    </p>


                    <ul class="space-y-4">


                        <li class="flex items-center gap-4">

                            <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">

                                <div class="w-2 h-2 bg-[#8B6A45]"></div>

                            </div>

                            Optimisation intelligente de l'espace

                        </li>


                        <li class="flex items-center gap-4">

                            <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">

                                <div class="w-2 h-2 bg-[#8B6A45]"></div>

                            </div>

                            Rénovation complète ou partielle

                        </li>


                        <li class="flex items-center gap-4">

                            <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">

                                <div class="w-2 h-2 bg-[#8B6A45]"></div>

                            </div>

                            Matériaux premium et finitions haut de gamme

                        </li>


                        <li class="flex items-center gap-4">

                            <div class="w-6 h-6 border border-[#8B6A45] flex items-center justify-center">

                                <div class="w-2 h-2 bg-[#8B6A45]"></div>

                            </div>

                            Installation conforme aux normes européennes

                        </li>


                    </ul>


                </div>


            </div>



            <!-- SERVICES SECTION -->
            <div class="mb-24">


                <div class="text-center mb-16">

                    <div class="flex justify-center items-center gap-4 mb-6">

                        <div class="w-12 h-px bg-[#8B6A45]"></div>

                        <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                            Services
                        </span>

                        <div class="w-12 h-px bg-[#8B6A45]"></div>

                    </div>


                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111]">

                        Nos Services de Rénovation

                    </h2>

                </div>



                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">


                    <!-- CARD -->
                    <div class="border border-gray-200 p-8 hover:border-[#8B6A45] hover:shadow-lg transition">


                        <h3 class="font-semibold text-xl mb-4">
                            Espaces Ouverts
                        </h3>


                        <ul class="space-y-3 text-gray-600">

                            <li>Suppression de cloisons</li>

                            <li>Création d'espaces modernes</li>

                            <li>Optimisation de la lumière</li>

                        </ul>

                    </div>



                    <div class="border border-gray-200 p-8 hover:border-[#8B6A45] hover:shadow-lg transition">

                        <h3 class="font-semibold text-xl mb-4">
                            Finitions Premium
                        </h3>

                        <ul class="space-y-3 text-gray-600">

                            <li>Parquet et revêtements</li>

                            <li>Peinture professionnelle</li>

                            <li>Menuiserie sur mesure</li>

                        </ul>

                    </div>



                    <div class="border border-gray-200 p-8 hover:border-[#8B6A45] hover:shadow-lg transition">

                        <h3 class="font-semibold text-xl mb-4">
                            Installations Modernes
                        </h3>

                        <ul class="space-y-3 text-gray-600">

                            <li>Électricité conforme</li>

                            <li>Plomberie moderne</li>

                            <li>Chauffage et climatisation</li>

                        </ul>

                    </div>


                </div>

            </div>



            <!-- PROCESS SECTION -->
            <div class="mb-24">


                <div class="text-center mb-16">

                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111]">
                        Notre Processus
                    </h2>

                </div>


                <div class="grid md:grid-cols-4 gap-8 text-center">


                    <div>

                        <div class="w-14 h-14 border border-[#8B6A45] mx-auto mb-4 flex items-center justify-center font-semibold text-[#8B6A45]">
                            1
                        </div>

                        <h3 class="font-semibold mb-2">Consultation</h3>

                        <p class="text-gray-500 text-sm">
                            Analyse complète de votre projet
                        </p>

                    </div>



                    <div>

                        <div class="w-14 h-14 border border-[#8B6A45] mx-auto mb-4 flex items-center justify-center font-semibold text-[#8B6A45]">
                            2
                        </div>

                        <h3 class="font-semibold mb-2">Planification</h3>

                        <p class="text-gray-500 text-sm">
                            Création du plan détaillé
                        </p>

                    </div>



                    <div>

                        <div class="w-14 h-14 border border-[#8B6A45] mx-auto mb-4 flex items-center justify-center font-semibold text-[#8B6A45]">
                            3
                        </div>

                        <h3 class="font-semibold mb-2">Exécution</h3>

                        <p class="text-gray-500 text-sm">
                            Réalisation professionnelle
                        </p>

                    </div>



                    <div>

                        <div class="w-14 h-14 border border-[#8B6A45] mx-auto mb-4 flex items-center justify-center font-semibold text-[#8B6A45]">
                            4
                        </div>

                        <h3 class="font-semibold mb-2">Livraison</h3>

                        <p class="text-gray-500 text-sm">
                            Inspection et garantie
                        </p>

                    </div>


                </div>

            </div>


        </div>

    </div>

    <!-- CTA -->
            <div class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white p-16 text-center">


                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-6">

                    Prêt à Transformer Votre Appartement ?

                </h2>


                <p class="text-gray-300 mb-8">

                    Contactez-nous aujourd'hui pour un devis gratuit et personnalisé.

                </p>


                <a href="<?php echo base_url('contact.php'); ?>"
                   class="inline-block bg-[#8B6A45] hover:bg-[#9B7A55] px-10 py-4 font-semibold transition">

                    Demander un Devis Gratuit

                </a>


            </div>
</section>


<?php include '../includes/footer.php'; ?>
