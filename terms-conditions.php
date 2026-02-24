<?php
$page_title = 'Termes et Conditions';
require_once 'includes/db-functions.php';
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative h-[40vh] flex items-center justify-center bg-gradient-to-r from-[#1F1F1F] to-[#2A2A2A] text-white">
    <div class="container mx-auto px-6 text-center">
        <h1 class="text-4xl md:text-5xl font-bold font-serif mb-4">Termes et Conditions</h1>
        <p class="text-lg text-gray-300">Conditions générales d'utilisation de nos services</p>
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
                    Bienvenue chez <strong>Petru Renov</strong>. En utilisant nos services, vous acceptez les termes et conditions 
                    suivants. Veuillez les lire attentivement.
                </p>
            </div>

            <!-- Services -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">1. Services Proposés</h2>
                <p class="text-gray-700 mb-4">Petru Renov offre les services suivants :</p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Rénovation complète de maisons et appartements</li>
                    <li>Rénovation de cuisines</li>
                    <li>Rénovation de salles de bain</li>
                    <li>Rénovation intérieure</li>
                    <li>Conseils et devis gratuits</li>
                </ul>
                <p class="text-gray-700 mt-4">
                    Tous nos services sont fournis par des professionnels qualifiés conformément aux normes de l'industrie belge.
                </p>
            </div>

            <!-- Quotes and Contracts -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">2. Devis et Contrats</h2>
                <div class="space-y-4 text-gray-700">
                    <div>
                        <h3 class="font-semibold text-[#8B6A45] mb-2">2.1 Demande de Devis</h3>
                        <p>Les devis sont gratuits et sans engagement. Ils sont valables pendant 30 jours à compter de la date d'émission.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#8B6A45] mb-2">2.2 Acceptation du Devis</h3>
                        <p>Un contrat est formé lorsque vous acceptez notre devis par écrit (email ou signature du document).</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#8B6A45] mb-2">2.3 Modifications</h3>
                        <p>Toute modification du projet après acceptation du devis peut entraîner un ajustement du prix et des délais.</p>
                    </div>
                </div>
            </div>

            <!-- Pricing and Payment -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">3. Tarification et Paiement</h2>
                <div class="space-y-3 text-gray-700">
                    <p><strong>3.1 Prix</strong> : Les prix sont indiqués TTC (TVA incluse) sauf mention contraire.</p>
                    <p><strong>3.2 Acompte</strong> : Un acompte de 30% est généralement requis avant le début des travaux.</p>
                    <p><strong>3.3 Modalités de paiement</strong> :</p>
                    <ul class="list-disc pl-6 space-y-1">
                        <li>30% à la signature du contrat</li>
                        <li>40% à mi-parcours des travaux</li>
                        <li>30% à la fin des travaux</li>
                    </ul>
                    <p><strong>3.4 Modes de paiement acceptés</strong> : Virement bancaire, espèces (jusqu'à 3000€), chèques.</p>
                </div>
            </div>

            <!-- Work Schedule -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">4. Délais et Exécution des Travaux</h2>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Les délais indiqués dans le devis sont donnés à titre indicatif</li>
                    <li>Nous nous engageons à respecter au mieux les délais convenus</li>
                    <li>Des retards peuvent survenir en cas de conditions météorologiques défavorables ou de problèmes imprévus</li>
                    <li>Vous serez informé de tout retard significatif dans les plus brefs délais</li>
                </ul>
            </div>

            <!-- Quality and Warranties -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">5. Qualité et Garanties</h2>
                <div class="space-y-4 text-gray-700">
                    <div>
                        <h3 class="font-semibold text-[#8B6A45] mb-2">5.1 Qualité du Travail</h3>
                        <p>Tous nos travaux sont réalisés selon les règles de l'art et les normes en vigueur.</p>
                    </div>
                    <div>
                        <h3 class="font-semibold text-[#8B6A45] mb-2">5.2 Garanties</h3>
                        <ul class="list-disc pl-6 space-y-1">
                            <li>Garantie légale : 2 ans sur les vices cachés</li>
                            <li>Garantie décennale : pour les travaux structurels</li>
                            <li>Garantie constructeur : selon les matériaux utilisés</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Client Responsibilities -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">6. Responsabilités du Client</h2>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Fournir un accès libre et sécurisé au chantier</li>
                    <li>Informer de toute particularité ou contrainte du bâtiment</li>
                    <li>Évacuer ou protéger vos biens personnels</li>
                    <li>Obtenir les autorisations nécessaires auprès de la copropriété si applicable</li>
                    <li>Être présent ou désigner un représentant lors des visites importantes</li>
                </ul>
            </div>

            <!-- Cancellation -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">7. Annulation et Résiliation</h2>
                <div class="space-y-3 text-gray-700">
                    <p><strong>7.1 Droit de rétractation</strong> : Vous disposez d'un délai de 14 jours pour vous rétracter après la signature du contrat.</p>
                    <p><strong>7.2 Annulation après début des travaux</strong> : En cas d'annulation  après le début des travaux, les coûts engagés vous seront facturés.</p>
                    <p><strong>7.3 Résiliation par Petru Renov</strong> : Nous nous réservons le droit de résilier le contrat en cas de non-paiement ou de comportement inapproprié.</p>
                </div>
            </div>

            <!-- Insurance and Liability -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">8. Assurances et Responsabilité</h2>
                <p class="text-gray-700 mb-4">Petru Renov est couvert par les assurances professionnelles suivantes :</p>
                <ul class="list-disc pl-6 space-y-2 text-gray-700">
                    <li>Assurance responsabilité civile professionnelle</li>
                    <li>Assurance décennale pour les travaux structurels</li>
                    <li>Assurance tous risques chantier (si nécessaire)</li>
                </ul>
            </div>

            <!-- Disputes -->
            <div>
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">9. Litiges et Réclamations</h2>
                <div class="space-y-3 text-gray-700">
                    <p><strong>9.1 Réclamations</strong> : Toute réclamation doit être adressée par écrit dans les 8 jours suivant la fin des travaux.</p>
                    <p><strong>9.2 Médiation</strong> : En cas de litige, nous privilégions une résolution amiable avant toute action en justice.</p>
                    <p><strong>9.3 Juridiction compétente</strong> : Tout litige relève des tribunaux belges de la région de Bruxelles.</p>
                </div>
            </div>

            <!-- Contact -->
            <div class="bg-gray-50 rounded-lg p-6 border border-l-4 border-[#8B6A45]">
                <h2 class="text-2xl font-bold text-[#1F1F1F] mb-4">10. Contact</h2>
                <p class="text-gray-700 mb-4">
                    Pour toute question concernant ces termes et conditions, veuillez nous contacter :
                </p>
                <ul class="space-y-2 text-gray-700">
                    <li><strong>Email</strong> : <?php echo htmlspecialchars(get_setare('email', 'info@petrurenov.be')); ?></li>
                    <li><strong>Téléphone</strong> : <?php echo htmlspecialchars(get_setare('telefon', '+32 123 456 789')); ?></li>
                    <li><strong>Adresse</strong> : <?php echo htmlspecialchars(get_setare('adresa', 'Bruxelles, Belgique')); ?></li>
                </ul>
            </div>

            <!-- Acceptance -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <h3 class="font-bold text-[#1F1F1F] mb-2">Acceptation des Termes</h3>
                <p class="text-gray-700">
                    En demandant un devis ou en utilisant nos services, vous reconnaissez avoir lu et accepté ces termes et conditions. 
                    Nous nous réservons le droit de modifier ces termes à tout moment.
                </p>
            </div>

        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
