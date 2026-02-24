<?php
$page_title = 'Contact';
require_once 'includes/db-functions.php';
include 'includes/header.php';
?>

<!-- HERO – aliniat ca header și celelalte secțiuni -->
<section class="relative min-h-[65vh] flex items-center text-white">

    <div class="absolute inset-0">
        <img src="<?php echo asset_url('images/hero-contact-us.png'); ?>" class="w-full h-full object-cover"
            alt="Contact Petru Renov">
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>
    </div>

    <div class="relative container mx-auto px-4 flex justify-center">
        <div class="text-center">

            <p class="text-[#8B6A45] uppercase tracking-widest mb-4 font-semibold">
                Contact Petru Renov
            </p>

            <h1 class="text-4xl md:text-6xl font-bold font-serif mb-6 leading-tight">
                Parlons de votre projet
            </h1>

            <p class="text-lg md:text-xl text-gray-300 mb-8">
                Nous sommes prêts à transformer votre espace avec précision et excellence.
            </p>

            <a href="#contact-form"
                class="inline-block bg-[#8B6A45] hover:bg-[#6e5336] px-8 py-4 text-white font-semibold transition">
                Envoyer un message
            </a>

        </div>
    </div>

</section>


<!-- CE QUI SE PASSE ENSUITE – secțiune creativă, nu doar formular -->
<section class="py-20 bg-white text-[#111111]">
    <div class="container mx-auto px-4">

        <div class="mx-auto mb-16">
            <p class="text-[#8B6A45] uppercase tracking-[0.2em] mb-3 font-semibold text-sm text-center">
                Votre projet, notre priorité
            </p>
            <h2 class="text-3xl md:text-4xl font-bold font-serif leading-tight text-center">
                Ce qui se passe après votre message
            </h2>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="relative pl-10 md:pl-12 border-l-2 border-[#8B6A45]">
                <span class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#8B6A45] text-white text-sm font-bold flex items-center justify-center">1</span>
                <h3 class="text-xl font-semibold font-serif mb-2">Réponse sous 24h</h3>
                <p class="text-gray-600">Nous prenons chaque demande au sérieux et vous recontactons rapidement.</p>
            </div>
            <div class="relative pl-10 md:pl-12 border-l-2 border-[#8B6A45]">
                <span class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#8B6A45] text-white text-sm font-bold flex items-center justify-center">2</span>
                <h3 class="text-xl font-semibold font-serif mb-2">Consultation gratuite</h3>
                <p class="text-gray-600">Échange sur vos besoins et visite sur site si vous le souhaitez.</p>
            </div>
            <div class="relative pl-10 md:pl-12 border-l-2 border-[#8B6A45]">
                <span class="absolute -left-3 top-0 w-6 h-6 rounded-full bg-[#8B6A45] text-white text-sm font-bold flex items-center justify-center">3</span>
                <h3 class="text-xl font-semibold font-serif mb-2">Devis personnalisé</h3>
                <p class="text-gray-600">Proposition détaillée et transparente, sans engagement.</p>
            </div>
        </div>

    </div>
</section>


<!-- FORMULAIRE + INFORMATIONS – același container px-4 -->
<section id="contact-form" class="py-28 bg-[#f8f8f8] text-[#111111] scroll-mt-24">

    <div class="container mx-auto px-4">

        <div class="grid lg:grid-cols-2 gap-16 items-start mx-auto">

            <!-- Carte formulaire -->
            <div class="bg-white p-10 md:p-14 shadow-xl shadow-black/5 border border-gray-100 relative overflow-hidden">
                <!-- Decorațiune discretă -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-[#8B6A45]/5 rounded-bl-full"></div>

                <p class="text-[#8B6A45] uppercase tracking-[0.2em] mb-3 font-semibold text-sm relative z-10">
                    Envoyer un message
                </p>

                <h2 class="text-3xl md:text-4xl font-bold font-serif mb-6 leading-tight relative z-10">
                    Demandez votre consultation gratuite
                </h2>

                <p class="text-gray-600 mb-10 relative z-10">
                    Décrivez votre projet en quelques mots — cuisine, salle de bain, rénovation complète — nous adaptons notre réponse.
                </p>

                <form id="contactForm" class="space-y-8 relative z-10">

                    <div class="group">
                        <input type="text" name="nume" placeholder="Nom complet" required
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400">
                    </div>

                    <div class="group">
                        <input type="email" name="email" placeholder="Email" required
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400">
                    </div>

                    <div class="group">
                        <input type="tel" name="telefon" placeholder="Téléphone"
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400">
                    </div>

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

                    <div>
                        <textarea name="mesaj" rows="4" placeholder="Parlez-nous de votre projet" required
                            class="w-full bg-transparent border-b border-gray-300 py-4
                                   focus:border-[#8B6A45] focus:outline-none transition
                                   text-[#111111] placeholder-gray-400"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#8B6A45] hover:bg-[#6e5336]
                               text-white py-5 font-semibold
                               transition duration-300
                               hover:shadow-lg hover:shadow-[#8B6A45]/20">
                        Envoyer la demande
                    </button>

                </form>

                <div id="formMessage" class="mt-6 hidden text-[#8B6A45] font-semibold relative z-10"></div>

            </div>


            <!-- Coordonnées + bloc „Nous sommes là” -->
            <div class="lg:pl-6">

                <div class="bg-[#111111] text-white p-10 md:p-12 mb-12 border-l-4 border-[#8B6A45]">
                    <p class="text-[#8B6A45] uppercase tracking-[0.2em] mb-2 font-semibold text-sm">
                        Nous sommes là
                    </p>
                    <h3 class="text-2xl font-bold font-serif mb-4">
                        Préférez le direct ?
                    </h3>
                    <p class="text-gray-400 mb-6">
                        Appelez ou écrivez pour une réponse encore plus rapide. Lundi–Vendredi, nous sommes à votre écoute.
                    </p>
                    <?php
                    $telefon = get_setare('telefon', '+32 123 456 789');
                    $telefon_clean = preg_replace('/[^0-9+]/', '', $telefon);
                    ?>
                    <a href="tel:<?php echo htmlspecialchars($telefon_clean); ?>"
                        class="inline-block bg-[#8B6A45] hover:bg-[#6e5336] px-6 py-3 text-white font-semibold transition mb-4">
                        Appeler maintenant
                    </a>
                    <br>
                    <?php $email = get_setare('email', 'info@petrurenov.be'); ?>
                    <a href="mailto:<?php echo htmlspecialchars($email); ?>"
                        class="text-[#8B6A45] hover:text-white transition font-semibold">
                        <?php echo htmlspecialchars($email); ?>
                    </a>
                </div>

                <p class="text-[#8B6A45] uppercase tracking-[0.2em] mb-3 font-semibold text-sm">
                    Informations
                </p>
                <h2 class="text-3xl md:text-4xl font-bold font-serif mb-10">
                    Coordonnées directes
                </h2>

                <div class="space-y-10">

                    <div class="border-l-2 border-[#8B6A45] pl-6">
                        <p class="text-gray-500 mb-1 text-sm">Adresse</p>
                        <p class="font-semibold text-lg">
                            <?php echo htmlspecialchars(get_setare('adresa', 'Wemmel 1780, Belgique')); ?>
                        </p>
                    </div>

                    <div class="border-l-2 border-[#8B6A45] pl-6">
                        <p class="text-gray-500 mb-1 text-sm">Téléphone</p>
                        <a href="tel:<?php echo htmlspecialchars($telefon_clean); ?>"
                            class="font-semibold text-lg text-[#8B6A45] hover:text-[#111111] transition">
                            <?php echo htmlspecialchars($telefon); ?>
                        </a>
                    </div>

                    <div class="border-l-2 border-[#8B6A45] pl-6">
                        <p class="text-gray-500 mb-1 text-sm">Email</p>
                        <a href="mailto:<?php echo htmlspecialchars($email); ?>"
                            class="font-semibold text-lg text-[#8B6A45] hover:text-[#111111] transition">
                            <?php echo htmlspecialchars($email); ?>
                        </a>
                    </div>

                    <div class="border-l-2 border-[#8B6A45] pl-6">
                        <p class="text-gray-500 mb-1 text-sm">Heures d'ouverture</p>
                        <p class="font-semibold text-lg">
                            Lundi - Vendredi<br>
                            <?php echo htmlspecialchars(get_setare('program_luni_vineri', '8:00 - 18:00')); ?>
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- CTA final -->
<section class="relative h-[500px] overflow-hidden text-white flex justify-center">

    <div class="absolute inset-0 bg-cover bg-center bg-fixed"
        style="background-image: url('<?php echo asset_url('images/contact-cta.png'); ?>');"></div>
    <div class="absolute inset-0 bg-black/70"></div>

    <div class="relative z-10 h-full flex items-center text-center">
        <div class="container mx-auto px-4">
            <div class="max-w-2xl">
                <h2 class="text-4xl md:text-5xl font-bold font-serif mb-6">
                    Prêt à commencer ?
                </h2>
                <p class="text-xl text-gray-300 mb-10">
                    Contactez-nous aujourd'hui et obtenez votre devis gratuit
                </p>
                <a href="tel:<?php echo htmlspecialchars($telefon_clean); ?>"
                    class="inline-block bg-[#8B6A45] hover:bg-[#6e5336] px-10 py-5 text-lg font-semibold transition duration-300">
                    Appelez maintenant
                </a>
            </div>
        </div>
    </div>

</section>


<script>
document.getElementById('contactForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var msg = document.getElementById('formMessage');
    var submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Envoi en cours...';

    var formData = new FormData(this);
    fetch((window.BASE_PATH || '') + '/contact-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(function(response) { return response.json(); })
    .then(function(data) {
        if (data.success) {
            msg.className = "mt-6 text-[#8B6A45] font-semibold";
            msg.innerText = data.message;
            msg.classList.remove("hidden");
            document.getElementById('contactForm').reset();
        } else {
            msg.className = "mt-6 text-red-600 font-semibold";
            msg.innerText = data.message || "Une erreur est survenue. Veuillez réessayer.";
            msg.classList.remove("hidden");
        }
    })
    .catch(function() {
        msg.className = "mt-6 text-red-600 font-semibold";
        msg.innerText = "Une erreur est survenue. Veuillez réessayer.";
        msg.classList.remove("hidden");
    })
    .finally(function() {
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Envoyer la demande';
    });
});
</script>

<?php include 'includes/footer.php'; ?>
