<?php
$page_title = 'Politique de Confidentialité';
require_once 'includes/db-functions.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-[40vh] flex items-center justify-center bg-gradient-to-r from-[#1F1F1F] to-[#2A2A2A] text-white">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold font-serif mb-4">Politique de Confidentialité</h1>
        <p class="text-lg text-gray-300">Votre vie privée est importante pour nous</p>
    </div>
</section>

<!-- Content Section -->
<section class="py-16">
    <div class="container mx-auto px-6 max-w-4xl">
        
        <div class="bg-white rounded-lg shadow-sm p-8 space-y-8">
            
            <!-- Last Updated -->
            <div class="text-sm text-gray-500 pb-4 border-b">
                Dernière mise à jour : <?php echo date('d F Y', strtotime('2024-02-18')); ?>
            </div>

            <!-- Introduction -->
            <div>
                <p class="text-gray-700 leading-relaxed">
                    Chez <strong>Petru Renov</strong>, nous nous engageons à protéger votre vie privée. 
                    Cette politique de confidentialité explique comment nous collectons, utilisons et protégeons vos informations personnelles.
                </p>
            </div>

            <!-- Information Collection -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">1. Collecte d'Informations</h2>
                <p class="text-gray-700 mb-4">Nous pouvons collecter les types d'informations suivants :</p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li><strong>Informations personnelles</strong> : Nom, adresse e-mail, numéro de téléphone</li>
                    <li><strong>Informations de projet</strong> : Détails sur votre projet de rénovation</li>
                    <li><strong>Données techniques</strong> : Adresse IP, type de navigateur, pages visitées</li>
                </ul>
            </div>

            <!-- Use of Information -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">2. Utilisation des Informations</h2>
                <p class="text-gray-700 mb-4">Nous utilisons vos informations pour :</p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Répondre à vos demandes de devis et questions</li>
                    <li>Fournir nos services de rénovation</li>
                    <li>Améliorer notre site web et nos services</li>
                    <li>Vous envoyer des informations sur nos services (avec votre consentement)</li>
                    <li>Respecter nos obligations légales</li>
                </ul>
            </div>

            <!-- Data Protection -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">3. Protection des Données</h2>
                <p class="text-gray-700 mb-4">
                    Nous mettons en œuvre des mesures de sécurité appropriées pour protéger vos informations personnelles contre 
                    l'accès non autorisé, la modification, la divulgation ou la destruction.
                </p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Cryptage SSL pour les transmissions de données</li>
                    <li>Accès limité aux informations personnelles</li>
                    <li>Serveurs sécurisés et bases de données protégées</li>
                    <li>Formation régulière du personnel sur la protection des données</li>
                </ul>
            </div>

            <!-- Sharing Information -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">4. Partage d'Informations</h2>
                <p class="text-gray-700 mb-4">
                    Nous ne vendons, n'échangeons ni ne louons vos informations personnelles à des tiers. 
                    Nous pouvons partager vos informations uniquement dans les cas suivants :
                </p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Avec des prestataires de services qui nous aident à gérer notre entreprise</li>
                    <li>Si la loi nous y oblige</li>
                    <li>Pour protéger nos droits et notre sécurité</li>
                    <li>Avec votre consentement explicite</li>
                </ul>
            </div>

            <!-- Cookies -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">5. Cookies</h2>
                <p class="text-gray-700 mb-4">
                    Notre site utilise des cookies pour améliorer votre expérience de navigation. Les cookies sont de petits fichiers 
                    texte stockés sur votre appareil. Vous pouvez configurer votre navigateur pour refuser les cookies.
                </p>
                <p class="text-gray-600 text-sm italic">
                    Types de cookies utilisés : cookies essentiels, cookies analytiques, cookies de performance.
                </p>
            </div>

            <!-- Your Rights -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">6. Vos Droits</h2>
                <p class="text-gray-700 mb-4">Conformément au RGPD, vous avez le droit de :</p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li><strong>Accès</strong> : Demander une copie de vos données personnelles</li>
                    <li><strong>Rectification</strong> : Demander la correction de données inexactes</li>
                    <li><strong>Suppression</strong> : Demander la suppression de vos données</li>
                    <li><strong>Opposition</strong> : Vous opposer au traitement de vos données</li>
                    <li><strong>Portabilité</strong> : Recevoir vos données dans un format structuré</li>
                </ul>
            </div>

            <!-- Data Retention -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">7. Durée de Conservation</h2>
                <p class="text-gray-700">
                    Nous conservons vos informations personnelles uniquement pendant la durée nécessaire aux fins pour lesquelles 
                    elles ont été collectées, ou conformément aux exigences légales applicables.
                </p>
            </div>

            <!-- Contact -->
            <div class="bg-gray-50 rounded-lg p-6 brder border-l-4 border-[#8B6A45]">
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">8. Nous Contacter</h2>
                <p class="text-gray-700 mb-4">
                    Pour toute question concernant cette politique de confidentialité ou pour exercer vos droits, 
                    veuillez nous contacter :
                </p>
                <ul class="space-y-2 text-gray-700">
                    <li><strong>Email</strong> : <?php echo htmlspecialchars(get_setare('email', 'info@petrurenov.be')); ?></li>
                    <li><strong>Téléphone</strong> : <?php echo htmlspecialchars(get_setare('telefon', '+32 123 456 789')); ?></li>
                    <li><strong>Adresse</strong> : <?php echo htmlspecialchars(get_setare('adresa', 'Bruxelles, Belgique')); ?></li>
                </ul>
            </div>

            <!-- Updates -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">9. Modifications</h2>
                <p class="text-gray-700">
                    Nous nous réservons le droit de modifier cette politique de confidentialité à tout moment. 
                    Les modifications entreront en vigueur dès leur publication sur cette page. 
                    Nous vous encourageons à consulter régulièrement cette page.
                </p>
            </div>

        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
