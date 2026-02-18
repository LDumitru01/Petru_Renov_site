<section class="relative flex items-center overflow-hidden
               min-h-[calc(100vh-80px)]
               py-12 sm:py-16 md:py-20 lg:py-24">

  <!-- Background -->
  <div class="absolute inset-0
              bg-[url('https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1800&q=80')]
              bg-cover bg-center
              scale-105 animate-[slowZoom_18s_ease-out_forwards]">
  </div>

  <!-- Overlay -->
  <div class="absolute inset-0
              bg-gradient-to-r
              from-black/90 via-black/70 to-black/20">
  </div>

  <!-- Content aligned EXACT like header -->
  <div class="relative z-10
              container mx-auto px-4 sm:px-6 lg:px-8
              w-full">

    <div class="max-w-3xl">

      <!-- Eyebrow -->
      <div class="flex items-center gap-2 sm:gap-3 mb-4 sm:mb-6">
        <div class="w-8 sm:w-10 h-px bg-[#B8965A]"></div>
        <span class="text-[#D4AF7A]
                     uppercase tracking-[0.15em] sm:tracking-[0.2em]
                     text-[10px] sm:text-xs font-semibold">
          Rénovations Professionnelles · Belgique
        </span>
      </div>

      <!-- Title -->
      <h1 class="font-serif font-bold
                 text-white
                 text-3xl sm:text-4xl md:text-5xl lg:text-6xl
                 leading-tight
                 mb-4 sm:mb-6">

        Transformons Votre Espace<br class="hidden sm:block">
        <span class="sm:inline"> </span>

        <span class="text-[#D4AF7A]">
          en la Maison de Vos Rêves
        </span>

      </h1>

      <!-- Description -->
      <p class="text-gray-300
                text-base sm:text-lg
                mb-6 sm:mb-8
                max-w-xl
                leading-relaxed">

        Petru Renov réalise des rénovations complètes avec précision,
        matériaux premium et finition impeccable.
        Nous transformons votre vision en réalité.

      </p>

      <!-- Buttons -->
      <div class="flex flex-col sm:flex-row gap-3 sm:gap-4">

        <a href="<?php echo base_url('contact.php'); ?>"
           class="bg-[#E5E5E5]
                  text-black
                  px-6 sm:px-8 py-3 sm:py-4
                  font-semibold
                  uppercase
                  tracking-wider
                  text-sm sm:text-base
                  text-center
                  hover:bg-[#8B6A45]
                  hover:text-white
                  transition">

          Demander un Devis

        </a>

        <a href="<?php echo base_url('services.php'); ?>"
           class="border-2 border-white
                  text-white
                  px-6 sm:px-8 py-3 sm:py-4
                  font-semibold
                  uppercase
                  tracking-wider
                  text-sm sm:text-base
                  text-center
                  hover:border-[#8B6A45]
                  hover:text-[#8B6A45]
                  transition">

          Voir Nos Services

        </a>

      </div>

      <!-- Stats -->
      <!-- <div class="flex flex-wrap gap-10 mt-14 text-white">

        <div>
          <div class="text-3xl font-serif text-[#D4AF7A]">10+</div>
          <div class="text-sm text-gray-400 uppercase tracking-wider">
            Ans d'expérience
          </div>
        </div>

        <div>
          <div class="text-3xl font-serif text-[#D4AF7A]">350+</div>
          <div class="text-sm text-gray-400 uppercase tracking-wider">
            Projets réalisés
          </div>
        </div>

        <div>
          <div class="text-3xl font-serif text-[#D4AF7A]">98%</div>
          <div class="text-sm text-gray-400 uppercase tracking-wider">
            Clients satisfaits
          </div>
        </div>

      </div> -->

    </div>
  </div>

</section>

<div class="relative z-20 h-24 md:h-32"></div>

<style>
@keyframes slowZoom {
  from { transform: scale(1.08); }
  to { transform: scale(1); }
}
</style>
