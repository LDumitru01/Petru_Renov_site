            </main>
        </div>
    </div>
    
    <style>
        @media (max-width: 767px) {
            #userMenuDropdown.mobile-dropdown-open {
                display: block !important;
                opacity: 1 !important;
                visibility: visible !important;
            }
        }
    </style>
    <script>
        // Meniu utilizator: click pe mobil
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('userMenuBtn');
            var dropdown = document.getElementById('userMenuDropdown');
            if (btn && dropdown) {
                btn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (window.innerWidth < 768) {
                        dropdown.classList.toggle('mobile-dropdown-open');
                        btn.setAttribute('aria-expanded', dropdown.classList.contains('mobile-dropdown-open'));
                    }
                });
                document.addEventListener('click', function() {
                    if (window.innerWidth < 768) {
                        dropdown.classList.remove('mobile-dropdown-open');
                        btn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        });
        // Alert auto-hide
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert-auto-hide');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 300);
                }, 5000);
            });
        });
        
        // Delete confirmation
        function confirmDelete(message = '¿Estás seguro de que deseas eliminar este elemento?') {
            return confirm(message);
        }
        
        // Form validation helper
        function validateForm(formId) {
            const form = document.getElementById(formId);
            if (!form) return false;
            
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('border-red-500');
                    isValid = false;
                } else {
                    field.classList.remove('border-red-500');
                }
            });
            
            return isValid;
        }
    </script>
</body>
</html>
