</main>

<?php
// Load site settings
require_once __DIR__ . '/db-functions.php';
$setari = get_setari_site();
?>

<footer class="bg-[#1F1F1F] text-white mt-16">
    <div class="container mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <h3 class="text-2xl font-serif font-bold text-[#8B6A45] mb-4">Petru Renov</h3>
                <p class="text-[#CFCFCF]">Transformons vos espaces avec qualité et professionnalisme. Votre maison
                    mérite le meilleur.</p>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Navigation</h4>
                <ul class="space-y-2">
                    <li><a href="<?php echo base_url(); ?>"
                            class="text-[#CFCFCF] hover:text-[#8B6A45] transition-colors">Accueil</a></li>
                    <li><a href="<?php echo base_url('services.php'); ?>"
                            class="text-[#CFCFCF] hover:text-[#8B6A45] transition-colors">Services</a></li>
                    <li><a href="<?php echo base_url('about-us.php'); ?>"
                            class="text-[#CFCFCF] hover:text-[#8B6A45] transition-colors">À Propos</a></li>
                    <li><a href="<?php echo base_url('contact.php'); ?>"
                            class="text-[#CFCFCF] hover:text-[#8B6A45] transition-colors">Contact</a></li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Contact</h4>
                <ul class="space-y-2 text-[#CFCFCF]">
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 text-[#8B6A45] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                            </path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>Wemmel 1780, Belgique</span>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 text-[#8B6A45] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                            </path>
                        </svg>
                        <?php
                        $telefon = get_setare('telefon', '+32 123 456 789');
                        $telefon_clean = preg_replace('/[^0-9+]/', '', $telefon);
                        ?>
                        <a href="tel:<?php echo htmlspecialchars($telefon_clean); ?>"
                           class="hover:text-[#8B6A45] transition-colors"><?php echo htmlspecialchars($telefon); ?></a>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-5 h-5 mr-2 text-[#8B6A45] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                        <?php $email = get_setare('email', 'info@petrurenov.be'); ?>
                        <a href="mailto:<?php echo htmlspecialchars($email); ?>"
                            class="hover:text-[#8B6A45] transition-colors"><?php echo htmlspecialchars($email); ?></a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-semibold mb-4">Horaires</h4>
                <div class="text-[#CFCFCF] space-y-1">
                    <p>Lundi - Vendredi: <?php echo htmlspecialchars(get_setare('program_luni_vineri', '8:00 - 18:00')); ?></p>
                    <p>Samedi: <?php echo htmlspecialchars(get_setare('program_sambata', '9:00 - 14:00')); ?></p>
                    <p>Dimanche: <?php echo htmlspecialchars(get_setare('program_duminica', 'Fermé')); ?></p>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-700 mt-8 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center text-[#CFCFCF] space-y-4 md:space-y-0">
                <p>&copy; <?php echo date('Y'); ?> Petru Renov. Tous droits réservés.</p>
                <div class="flex space-x-6 text-sm">
                    <a href="<?php echo base_url('privacy-policy.php'); ?>"
                       class="hover:text-[#8B6A45] transition-colors">
                        Politique de Confidentialité
                    </a>
                    <span class="text-gray-600">|</span>
                    <a href="<?php echo base_url('terms-conditions.php'); ?>"
                       class="hover:text-[#8B6A45] transition-colors">
                        Termes et Conditions
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Mobile submenu toggle
    function toggleMobileSubmenu(event) {
        if (event) {
            event.stopPropagation(); // Prevent menu from closing
        }
        const submenu = document.getElementById('mobileSubmenu');
        if (submenu) {
            submenu.classList.toggle('hidden');
        }
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Close mobile menu when clicking outside
    document.addEventListener('click', (e) => {
        if (mobileMenu && !e.target.closest('nav') && !mobileMenu.classList.contains('hidden')) {
            mobileMenu.classList.add('hidden');
        }
    });
</script>

<!-- Floating WhatsApp Button -->
<a href="https://wa.me/32123456789?text=Bonjour,%20je%20souhaite%20obtenir%20plus%20d'informations" 
   target="_blank" 
   rel="noopener noreferrer"
   class="fixed bottom-6 right-6 z-50 group"
   id="whatsappButton"
   aria-label="Contact WhatsApp">
    <!-- Button -->
    <div class="relative">
        <!-- Ping Animation -->
        <span class="absolute inset-0 rounded-full bg-[#25D366] animate-ping opacity-75"></span>
        
        <!-- Main Button -->
        <div class="relative flex items-center justify-center w-14 h-14 sm:w-16 sm:h-16 bg-[#25D366] rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-110">
            <svg class="w-8 h-8 sm:w-9 sm:h-9 text-white" fill="currentColor" viewBox="0 0 24 24">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
            </svg>
        </div>
    </div>
    
    <!-- Tooltip -->
    <span class="absolute right-full mr-3 top-1/2 -translate-y-1/2 bg-[#111111] text-white px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none shadow-lg">
        Contactez-nous sur WhatsApp
    </span>
</a>

<!-- WhatsApp Button Styles -->
<style>
@keyframes ping {
    75%, 100% {
        transform: scale(2);
        opacity: 0;
    }
}

.animate-ping {
    animation: ping 1.5s cubic-bezier(0, 0, 0.2, 1) infinite;
}

/* Mobile optimization */
@media (max-width: 640px) {
    #whatsappButton {
        bottom: 1rem;
        right: 1rem;
    }
}

/* Hover lift effect */
#whatsappButton:hover .relative > div {
    transform: translateY(-2px);
}

/* Smooth entrance animation */
#whatsappButton {
    animation: slideInRight 0.5s ease-out;
}

@keyframes slideInRight {
    from {
        transform: translateX(100px);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
</style>

<?php include __DIR__ . '/contact-popup.php'; ?>

</body>

</html>