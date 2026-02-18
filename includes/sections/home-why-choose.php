<section class="relative z-30
               -mt-32 md:-mt-40
               pb-20">

    <div class="container mx-auto px-4">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- CARD -->
            <div class="feature-card
                        bg-white
                        p-8
                        shadow-lg
                        relative
                        overflow-hidden
                        transition-all duration-500">

                <div class="relative z-10">

                    <div class="w-16 h-16
                                bg-[#E5E5E5]
                                flex items-center justify-center
                                mb-6
                                transition-colors duration-500
                                feature-icon">

                        <svg class="w-8 h-8 text-black"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                    </div>

                    <h3 class="text-xl font-semibold mb-3 feature-title">
                        Qualité Garantie
                    </h3>

                    <p class="text-gray-500 feature-text">
                        Nous travaillons uniquement avec des matériaux premium
                        et des techniques professionnelles.
                    </p>

                </div>

            </div>


            <!-- CARD 2 -->
            <div class="feature-card bg-white p-8 shadow-lg relative overflow-hidden transition-all duration-500">

                <div class="relative z-10">

                    <div class="w-16 h-16 bg-[#E5E5E5] flex items-center justify-center mb-6 feature-icon">

                        <svg class="w-8 h-8 text-black"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>

                        </svg>

                    </div>

                    <h3 class="text-xl font-semibold mb-3 feature-title">
                        Délais Respectés
                    </h3>

                    <p class="text-gray-500 feature-text">
                        Nous livrons toujours dans les délais convenus.
                    </p>

                </div>

            </div>


            <!-- CARD 3 -->
            <div class="feature-card bg-white p-8 shadow-lg relative overflow-hidden transition-all duration-500">

                <div class="relative z-10">

                    <div class="w-16 h-16 bg-[#E5E5E5] flex items-center justify-center mb-6 feature-icon">

                        <svg class="w-8 h-8 text-black"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M14.828 14.828a4 4 0 01-5.656 0"/>

                        </svg>

                    </div>

                    <h3 class="text-xl font-semibold mb-3 feature-title">
                        Satisfaction Totale
                    </h3>

                    <p class="text-gray-500 feature-text">
                        98% des clients recommandent Petru Renov.
                    </p>

                </div>

            </div>

        </div>

    </div>

</section>
<style>

.feature-card::before
{
    content: "";

    position: absolute;

    inset: 0;

    background: #1F1F1F;

    transform: scaleY(0);

    transform-origin: center;

    transition: transform 0.5s ease;
}

.feature-card:hover::before
{
    transform: scaleY(1);
}


/* text color change */

.feature-card:hover .feature-title,
.feature-card:hover .feature-text
{
    color: white;
}


/* icon change */

.feature-card:hover .feature-icon
{
    background: #8B6A45;
}

.feature-card:hover svg
{
    color: white;
}


/* lift effect */

.feature-card:hover
{
    transform: translateY(-12px);

    box-shadow: 0 25px 60px rgba(0,0,0,0.25);
}

</style>
