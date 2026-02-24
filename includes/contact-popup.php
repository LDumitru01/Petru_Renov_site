<!-- Contact Popup Modal -->
<div id="contactPopup" class="fixed inset-0 bg-black/70 z-50 hidden items-center justify-center p-3 sm:p-4">
    <div class="bg-white rounded-lg max-w-md w-full max-h-[95vh] overflow-y-auto relative animate-slideIn shadow-2xl">
        <!-- Close Button -->
        <button onclick="closeContactPopup()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 transition z-10">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>

        <!-- Popup Content -->
        <div class="p-4 sm:p-6">
            <div class="text-center mb-4 sm:mb-5">
                <div class="inline-flex items-center justify-center w-10 h-10 sm:w-12 sm:h-12 bg-[#8B6A45]/10 rounded-full mb-2 sm:mb-3">
                    <svg class="w-5 h-5 sm:w-6 sm:h-6 text-[#8B6A45]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg sm:text-xl font-bold font-serif text-gray-800 mb-1">
                    Devis gratuit
                </h3>
                <p class="text-xs sm:text-sm text-gray-600">
                    Nous vous contacterons rapidement
                </p>
            </div>

            <!-- Popup Form -->
            <form id="popupContactForm" class="space-y-3 sm:space-y-4">
                <!-- Nume -->
                <div>
                    <input type="text" name="nume" placeholder="Nom complet *" required
                        class="w-full bg-transparent border-b-2 border-gray-300 py-2 sm:py-2.5 text-sm
                               focus:border-[#8B6A45] focus:outline-none transition
                               text-gray-800 placeholder-gray-400">
                </div>

                <!-- Email -->
                <div>
                    <input type="email" name="email" placeholder="Email *" required
                        class="w-full bg-transparent border-b-2 border-gray-300 py-2 sm:py-2.5 text-sm
                               focus:border-[#8B6A45] focus:outline-none transition
                               text-gray-800 placeholder-gray-400">
                </div>

                <!-- Telefon -->
                <div>
                    <input type="tel" name="telefon" placeholder="Téléphone"
                        class="w-full bg-transparent border-b-2 border-gray-300 py-2 sm:py-2.5 text-sm
                               focus:border-[#8B6A45] focus:outline-none transition
                               text-gray-800 placeholder-gray-400">
                </div>

                <!-- Service -->
                <div>
                    <select name="serviciu" 
                        class="w-full bg-white border-2 border-gray-300 py-2 sm:py-2.5 px-3 rounded text-sm
                               focus:border-[#8B6A45] focus:outline-none transition
                               text-gray-800">
                        <option value="">Service souhaité</option>
                        <option value="Rénovation complète">Rénovation complète</option>
                        <option value="Cuisine">Cuisine</option>
                        <option value="Salle de bain">Salle de bain</option>
                        <option value="Appartement">Appartement</option>
                        <option value="Maison">Maison</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>

                <!-- Message -->
                <div>
                    <textarea name="mesaj" rows="2" placeholder="Votre projet *" required
                        class="w-full bg-transparent border-b-2 border-gray-300 py-2 sm:py-2.5 text-sm
                               focus:border-[#8B6A45] focus:outline-none transition
                               text-gray-800 placeholder-gray-400 resize-none"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" id="popupSubmitBtn"
                    class="w-full bg-[#8B6A45] hover:bg-[#6e5336] text-white py-2.5 sm:py-3 font-semibold text-sm
                           transition duration-300 rounded hover:shadow-lg mt-1">
                    Envoyer
                </button>

                <!-- Message Display -->
                <div id="popupFormMessage" class="hidden text-center font-semibold text-sm"></div>
            </form>
        </div>
    </div>
</div>

<!-- Popup Styles -->
<style>
#contactPopup {
    backdrop-filter: blur(4px);
}

#contactPopup > div {
    /* Compact sizing for all screens */
    max-height: 90vh;
}

@media (max-width: 640px) {
    #contactPopup > div {
        max-height: 85vh;
        margin: auto 0.5rem;
    }
}

@media (max-height: 700px) {
    #contactPopup > div {
        max-height: 95vh;
    }
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

.animate-slideIn {
    animation: slideIn 0.3s ease-out;
}

/* Prevent body scroll when popup is open */
body.popup-open {
    overflow: hidden;
}

/* Smooth scrolling inside popup if needed */
#contactPopup > div {
    scroll-behavior: smooth;
    -webkit-overflow-scrolling: touch;
}
</style>

<!-- Popup JavaScript -->
<script>
let popupShown = false;
let popupTimeout = null;

// Show popup after 10 seconds
function initContactPopup() {
    // Check if popup was already shown in this session
    if (sessionStorage.getItem('contactPopupShown')) {
        return;
    }

    popupTimeout = setTimeout(function() {
        showContactPopup();
    }, 10000); // 10 seconds
}

// Show popup
function showContactPopup() {
    if (popupShown) return;
    
    const popup = document.getElementById('contactPopup');
    popup.classList.remove('hidden');
    popup.classList.add('flex');
    document.body.classList.add('popup-open');
    popupShown = true;
    
    // Mark as shown in session storage
    sessionStorage.setItem('contactPopupShown', 'true');
}

// Close popup
function closeContactPopup() {
    const popup = document.getElementById('contactPopup');
    popup.classList.add('hidden');
    popup.classList.remove('flex');
    document.body.classList.remove('popup-open');
}

// Handle popup form submission
document.getElementById('popupContactForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const submitBtn = document.getElementById('popupSubmitBtn');
    const messageDiv = document.getElementById('popupFormMessage');
    
    // Disable submit button
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Envoi en cours...';
    
    // Get form data
    const formData = new FormData(this);
    
    // Send to server
    fetch((window.BASE_PATH || '') + '/contact-handler.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            messageDiv.className = 'text-green-600 font-semibold text-center';
            messageDiv.textContent = data.message;
            messageDiv.classList.remove('hidden');
            
            // Reset form
            document.getElementById('popupContactForm').reset();
            
            // Close popup after 3 seconds
            setTimeout(function() {
                closeContactPopup();
            }, 3000);
        } else {
            messageDiv.className = 'text-red-600 font-semibold text-center';
            messageDiv.textContent = data.message || 'Une erreur est survenue. Veuillez réessayer.';
            messageDiv.classList.remove('hidden');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        messageDiv.className = 'text-red-600 font-semibold text-center';
        messageDiv.textContent = 'Une erreur est survenue. Veuillez réessayer.';
        messageDiv.classList.remove('hidden');
    })
    .finally(() => {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Envoyer la demande';
    });
});

// Close popup when clicking outside
document.getElementById('contactPopup').addEventListener('click', function(e) {
    if (e.target === this) {
        closeContactPopup();
    }
});

// Close popup with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape' && popupShown) {
        closeContactPopup();
    }
});

// Initialize popup timer when DOM is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initContactPopup);
} else {
    initContactPopup();
}
</script>
