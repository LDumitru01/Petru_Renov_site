<?php 
$page_title = 'Rénovation de Maison';
include '../includes/header.php'; 
?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white py-16 md:py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                Rénovation de <span class="text-[#8B6A45]">Maison</span>
            </h1>
            <p class="text-xl text-[#CFCFCF]">
                Donnez une nouvelle vie à votre maison avec nos solutions complètes de rénovation
            </p>
        </div>
    </div>
</section>

<!-- Contenido Principal -->
<section class="py-24 bg-white">

    <div class="container mx-auto px-4">

        <div class="mx-auto">


            <!-- TOP SECTION -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-20 items-center mb-20">


                <!-- Before / After images -->
                <div class="relative group">

                    <div class="absolute -bottom-6 -right-6 w-full h-full bg-[#8B6A45]/5"></div>
                    <div class="absolute -top-6 -left-6 w-full h-full border border-[#8B6A45]"></div>

                    <div class="relative grid grid-cols-2 gap-0 overflow-hidden shadow-xl">
                        <div class="relative overflow-hidden">
                            <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Avant</span>
                            <img src="<?php echo asset_url('images/house-before.JPG'); ?>"
                                 alt="Maison avant rénovation"
                                 class="w-full h-[320px] md:h-[400px] object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                        </div>
                        <div class="relative overflow-hidden">
                            <span class="absolute top-4 left-4 z-10 uppercase tracking-[0.2em] text-xs font-semibold text-white bg-[#1F1F1F]/80 backdrop-blur-sm px-3 py-1.5 border border-[#8B6A45]">Après</span>
                            <img src="<?php echo asset_url('images/maison-renovation.jpg'); ?>"
                                 alt="Maison après rénovation"
                                 class="w-full h-[320px] md:h-[400px] object-cover transition duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#1F1F1F]/50 to-transparent"></div>
                        </div>
                    </div>

                </div>



                <!-- TEXT -->
                <div>

                    <div class="flex items-center gap-4 mb-6">

                        <div class="w-12 h-px bg-[#8B6A45]"></div>

                        <span class="uppercase tracking-[0.3em] text-sm text-[#8B6A45] font-semibold">
                            Rénovation de Maison
                        </span>

                    </div>


                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-6">

                        Votre Maison, Notre Passion

                    </h2>


                    <p class="text-gray-600 text-lg mb-6 leading-relaxed">

                        Que votre maison nécessite une modernisation complète ou
                        une rénovation ciblée, Petru Renov transforme votre vision
                        en réalité avec précision et expertise.

                    </p>


                    <p class="text-gray-600 text-lg leading-relaxed">

                        Nous prenons en charge tous les aspects du projet,
                        de l'extérieur aux finitions intérieures,
                        pour créer une maison moderne, confortable et durable.

                    </p>

                </div>


            </div>



            <!-- SERVICES -->
            <div class="mb-20">

                <div class="text-center mb-14">

                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-4">

                        Nos Services de Rénovation

                    </h2>

                    <div class="w-16 h-px bg-[#8B6A45] mx-auto"></div>

                </div>


                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">


                    <!-- EXTERIOR -->
                    <div class="bg-[#F5F5F5] p-8 border-l-4 border-[#8B6A45]">

                        <h3 class="text-xl font-semibold mb-6">Extérieur</h3>

                        <ul class="space-y-3 text-gray-700">

                            <li>Ravalement de façade</li>

                            <li>Toiture et couverture</li>

                            <li>Menuiseries extérieures</li>

                            <li>Isolation extérieure</li>

                        </ul>

                    </div>


                    <!-- INTERIOR -->
                    <div class="bg-[#F5F5F5] p-8 border-l-4 border-[#8B6A45]">

                        <h3 class="text-xl font-semibold mb-6">Intérieur</h3>

                        <ul class="space-y-3 text-gray-700">

                            <li>Aménagement d'espaces</li>

                            <li>Sols et revêtements</li>

                            <li>Peinture et décoration</li>

                            <li>Cuisine et salle de bain</li>

                        </ul>

                    </div>


                    <!-- INSTALLATIONS -->
                    <div class="bg-[#F5F5F5] p-8 border-l-4 border-[#8B6A45]">

                        <h3 class="text-xl font-semibold mb-6">Installations</h3>

                        <ul class="space-y-3 text-gray-700">

                            <li>Installation électrique complète</li>

                            <li>Plomberie et sanitaires</li>

                            <li>Chauffage central</li>

                            <li>Ventilation et climatisation</li>

                        </ul>

                    </div>


                </div>

            </div>



            <!-- ADVANTAGES -->
            <div class="mb-20 bg-[#F5F5F5] p-12">

                <div class="text-center mb-14">

                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-[#111111] mb-4">

                        Avantages d'une Rénovation

                    </h2>

                    <div class="w-16 h-px bg-[#8B6A45] mx-auto"></div>

                </div>


                <div class="grid md:grid-cols-2 gap-10">


                    <div>

                        <h3 class="font-semibold text-xl mb-3">

                            Valorisation du Bien

                        </h3>

                        <p class="text-gray-600">

                            Augmentez significativement la valeur de votre propriété.

                        </p>

                    </div>


                    <div>

                        <h3 class="font-semibold text-xl mb-3">

                            Économies d'Énergie

                        </h3>

                        <p class="text-gray-600">

                            Réduisez vos coûts grâce à une meilleure isolation.

                        </p>

                    </div>


                    <div>

                        <h3 class="font-semibold text-xl mb-3">

                            Confort Amélioré

                        </h3>

                        <p class="text-gray-600">

                            Profitez d'un espace moderne et fonctionnel.

                        </p>

                    </div>


                    <div>

                        <h3 class="font-semibold text-xl mb-3">

                            Sécurité Renforcée

                        </h3>

                        <p class="text-gray-600">

                            Mise aux normes complète de votre habitation.

                        </p>

                    </div>


                </div>

            </div>



            <!-- CTA -->
            


        </div>

    </div>
<div class="text-center bg-gradient-to-r from-[#1F1F1F] to-[#242424] text-white p-14">

                <h2 class="text-3xl md:text-4xl font-serif font-bold mb-6">

                    Rénovez Votre Maison Maintenant

                </h2>

                <p class="text-lg mb-8 text-gray-300">

                    Demandez votre estimation gratuite sans engagement.

                </p>

                <a href="<?php echo base_url('contact.php'); ?>"
                   class="inline-block bg-[#8B6A45]
                          hover:bg-[#9B7A55]
                          px-10 py-4
                          font-semibold
                          transition">

                    Demander un Devis Gratuit

                </a>

            </div>
</section>


<?php include '../includes/footer.php'; ?>
