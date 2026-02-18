<?php
$page_title = 'Contact';
include 'includes/header.php';
?>


<!-- HERO PREMIUM -->
<section class="relative min-h-[65vh] flex items-center text-white">

    <!-- Background -->
    <div class="absolute inset-0">
        <img src="<?php echo asset_url('images/hero-contact-us.png'); ?>" class="w-full h-full object-cover"
            alt="Contact Petru Renov">

        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/70 to-black/50"></div>
    </div>

    <!-- Content -->
    <div class="relative container mx-auto px-4 flex justify-center">

        <div class="max-w-2xl text-center">

            <p class="text-[#8B6A45] uppercase tracking-widest mb-4 font-semibold">
                Contact Petru Renov
            </p>

            <h1 class="text-4xl md:text-6xl font-bold font-serif mb-6 leading-tight">
                Parlons de votre projet
            </h1>

            <p class="text-gray-300 text-lg md:text-xl">
                Nous sommes prêts à transformer votre espace avec précision et excellence.
            </p>

        </div>

    </div>

</section>



<!-- CONTACT PREMIUM SECTION -->
<section class="py-28 bg-[#f8f8f8] text-[#111111]">

    <div class="container mx-auto px-4">

        <div class="grid lg:grid-cols-2 gap-16 items-start max-w-7xl mx-auto">


            <!-- FORM CARD PREMIUM -->
            <div class="bg-white p-10 md:p-14 shadow-xl shadow-black/5 border border-gray-100">

                <p class="text-[#8B6A45] uppercase tracking-[0.2em] mb-3 font-semibold text-sm">
                    Envoyer un message
                </p>

                <h2 class="text-3xl md:text-4xl font-bold font-serif mb-10 leading-tight">
                    Demandez votre consultation gratuite
                </h2>


                <form id="contactForm" class="space-y-8">


                    <!-- Nom -->
                    <div class="group">
                        <input type="text" name="nume" placeholder="Nom complet" required
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400">
                    </div>


                    <!-- Email -->
                    <div class="group">
                        <input type="email" name="email" placeholder="Email" required
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400">
                    </div>


                    <!-- Téléphone -->
                    <div class="group">
                        <input type="tel" name="telefon" placeholder="Téléphone"
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400">
                    </div>


                    <!-- Service -->
                    <div>
                        <select name="serviciu" class="w-full bg-white border border-gray-300 py-4 px-4
                                       focus:border-[#8B6A45] focus:outline-none transition
                                       text-[#111111]">

                            <option value="">Service souhaité</option>
                            <option value="Rénovation complète">Rénovation complète</option>
                            <option value="Cuisine">Cuisine</option>
                            <option value="Salle de bain">Salle de bain</option>
                            <option value="Appartement">Appartement</option>
                            <option value="Maison">Maison</option>

                        </select>
                    </div>


                    <!-- Message -->
                    <div>
                        <textarea name="mesaj" rows="4" placeholder="Parlez-nous de votre projet" required
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400"></textarea>
                    </div>



                    <!-- Button premium -->
                    <button type="submit"
                        class="w-full bg-[#8B6A45] hover:bg-[#6e5336]
                               text-white py-5 font-semibold
                               transition duration-300
                               hover:shadow-lg hover:shadow-[#8B6A45]/20">

                        Envoyer la demande

                    </button>


                </form>

                <div id="formMessage"
                    class="mt-6 hidden text-[#8B6A45] font-semibold"></div>

            </div>





            <!-- CONTACT INFO PREMIUM -->
            <div class="lg:pl-10">

                <p class="text-[#8B6A45] uppercase tracking-[0.2em] mb-3 font-semibold text-sm">
                    Informations
                </p>

                <h2 class="text-3xl md:text-4xl font-bold font-serif mb-12">
                    Coordonnées directes
                </h2>


                <div class="space-y-10">


                    <div class="border-l-2 border-[#8B6A45] pl-6">

                        <p class="text-gray-500 mb-1 text-sm">Adresse</p>

                        <p class="font-semibold text-lg">
                            Wemmel 1780, Belgique
                        </p>

                    </div>



                    <div class="border-l-2 border-[#8B6A45] pl-6">

                        <p class="text-gray-500 mb-1 text-sm">Téléphone</p>

                        <a href="tel:+32123456789"
                            class="font-semibold text-lg text-[#8B6A45] hover:text-black transition">

                            +32 123 456 789

                        </a>

                    </div>



                    <div class="border-l-2 border-[#8B6A45] pl-6">

                        <p class="text-gray-500 mb-1 text-sm">Email</p>

                        <a href="mailto:info@petrurenov.be"
                            class="font-semibold text-lg text-[#8B6A45] hover:text-black transition">

                            info@petrurenov.be

                        </a>

                    </div>



                    <div class="border-l-2 border-[#8B6A45] pl-6">

                        <p class="text-gray-500 mb-1 text-sm">Heures d'ouverture</p>

                        <p class="font-semibold text-lg">

                            Lundi - Vendredi
                            <br>
                            8:00 - 18:00

                        </p>

                    </div>


                </div>

            </div>


        </div>

    </div>

</section>





<!-- CTA PREMIUM IMAGE SECTION -->
<section class="relative text-white">

    <section class="relative h-[500px] overflow-hidden">

    <!-- Background -->
    <div class="absolute inset-0 bg-cover bg-center bg-fixed"
        style="background-image: url('/assets/images/contact-cta.png');">
    </div>

    <!-- Overlay -->
    <div class="absolute inset-0 bg-black/70"></div>

    <!-- Content -->
    <div class="relative z-10 h-full flex items-center justify-center">

        <div class="container mx-auto px-4 text-center max-w-3xl">

            <h2 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                Prêt à commencer ?
            </h2>

            <p class="text-xl text-gray-300 mb-10">
                Contactez-nous aujourd'hui et obtenez votre devis gratuit
            </p>

            <a href="tel:+32123456789"
                class="inline-block bg-[#8B6A45] hover:bg-[#6e5336] px-10 py-5 text-lg font-semibold transition duration-300">
                Appelez maintenant
            </a>

        </div>

    </div>

</section>














</section>




<script>

    document.getElementById('contactForm').addEventListener('submit', function (e) {

        e.preventDefault();

        let msg = document.getElementById('formMessage');
        let submitBtn = this.querySelector('button[type="submit"]');
        
        // Disable submit button
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Envoi en cours...';
        
        // Get form data
        const formData = new FormData(this);
        
        // Send to server
        fetch('/contact-handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                msg.className = "mt-6 text-[#8B6A45] font-semibold";
                msg.innerText = data.message;
                msg.classList.remove("hidden");
                this.reset();
            } else {
                msg.className = "mt-6 text-red-600 font-semibold";
                msg.innerText = data.message || "Une erreur est survenue. Veuillez réessayer.";
                msg.classList.remove("hidden");
            }
        })
        .catch(error => {
            console.error('Error:', error);
            msg.className = "mt-6 text-red-600 font-semibold";
            msg.innerText = "Une erreur est survenue. Veuillez réessayer.";
            msg.classList.remove("hidden");
        })
        .finally(() => {
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = 'Envoyer la demande';
        });

    });

</script>


<?php include 'includes/footer.php'; ?>