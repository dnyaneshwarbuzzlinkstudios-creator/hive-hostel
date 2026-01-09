<?php echo $this->include('include/head.php'); ?>
    <?php echo $this->include('include/header1.php'); ?>
    
    <!-- Main Content Start -->
    <main>

<!-- Hero Section -->
<section class="about-hero-bg min-h-[400px] md:min-h-[500px] text-white pt-32 md:pt-40 pb-16 md:pb-20">
    <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 text-center">

        <!-- Badge -->
        <div class="inline-flex mb-6">
            <span style="border-color:#FFD700;background-color:#FFD70080;" 
                  class="border border-[#FFD700] text-white text-xs tracking-widest uppercase px-6 py-2 rounded-full bg-black/40">
                Student Living Redefined
            </span>
        </div>

        <!-- Main Heading -->
        <h1 class="font-century text-[32px] md:text-[56px] 2xl:text-[62px] font-[400] leading-[1.1] tracking-wide">
            REDEFINING CO-LIVING IN<br>
            <span class="text-yellow-400">THE MIDDLE EAST</span>
        </h1>

        <!-- Subheading -->
        <p class="text-[15px] md:text-lg font-[400] text-white pt-3 max-w-3xl mx-auto leading-relaxed">
        Experience a blend of luxury, community, and comfort designed for the modern student and professional in the heart of the Gulf.
        </p>

    </div>
</section>

<!-- Stats Section -->
<section class="bg-black border-t border-[#717171] text-white py-10 md:py-12">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 text-center">
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2 text-[#FFD700]">25,000+</p>
                <p class="text-[16px] md:text-[18px] uppercase text-white">Happy Residents</p>
            </div>
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2 text-[#FFD700]">15+</p>
                <p class="text-[16px] md:text-[18px] uppercase text-white">GCC Locations</p>
            </div>
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2 text-[#FFD700]">10K+</p>
                <p class="text-[16px] md:text-[18px] uppercase text-white">Happy Residents</p>
            </div>
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2 text-[#FFD700]">24/7</p>
                <p class="text-[16px] md:text-[18px] uppercase text-white">Security</p>
            </div>
        </div>
    </div>
</section>

<!-- Born From a Need Section -->
<section class="bg-white py-12 md:py-28">
  <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 md:px-16">

    <!-- GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">

      <!-- LEFT IMAGE -->
      <div class="order-2 lg:order-1">
        <div class="relative rounded-3xl shadow-xl">

          <!-- IMAGE -->
          <div class="rounded-3xl overflow-hidden">
            <img src="<?= base_url('images/about/a1.png') ?>"
                 alt="Community"
                 class="w-full h-[360px] md:h-[440px] object-cover">
          </div>

          <!-- FLOATING CARD -->
          <div
          class="absolute
         left-1/2 -translate-x-1/2 -bottom-14 md:-bottom-6
         md:-left-6 md:translate-x-0 md:-left-6
         bg-white rounded-2xl
         px-5 py-4 w-[260px]
         shadow-lg border-l-4 border-[#FFD700] z-10">

            <div class="flex items-start gap-3 mb-2">
              <span class="w-12 h-12 flex items-center justify-center
                           rounded-full bg-[#FFD70026]">
                <img src="<?= base_url('icons/star.png') ?>"
                     alt="Star"
                     class="w-6 h-6 object-contain">
              </span>

              <div class="flex flex-col leading-tight">
                <p class="font-[600] text-[18px] md:text-[22px] text-[#121212]">
                  Top Rated
                </p>
                <p class="text-[#565F6C] text-[12px] font-[400]">
                  Student Accommodation
                </p>
              </div>
            </div>

            <p class="text-[13px] md:text-[14px] text-[#333333] leading-relaxed">
              “The Hive completely changed my university experience in Dubai.
              It’s not just a room, it’s a lifestyle.”
            </p>
          </div>

        </div>
      </div>

      <!-- RIGHT CONTENT -->
      <div class="order-1 lg:order-2">

        <h2 class="font-century text-[32px] md:text-[42px] leading-tight
                   text-[#121212] mb-6">
          BORN FROM A NEED FOR<br>
          COMMUNITY & LUXURY.
        </h2>

        <p class="text-[14px] md:text-[15px] text-[#565F6C]
                  leading-relaxed mb-6">
          The Hive Hostels began with a simple observation: student accommodation
          was either affordable but basic, or luxurious but isolating.
        </p>

        <p class="text-[14px] md:text-[15px] text-[#565F6C]
                  leading-relaxed mb-10">
          Expanding into the GCC region was a natural evolution. From Dubai to
          Riyadh, every space we create is designed to help students connect,
          grow, and thrive.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
          <div>
            <h3 class="font-century text-[20px] md:text-[25px] font-[400] tracking-widest mb-3">
              OUR MISSION
            </h3>
            <p class="text-[14px] md:text-[15px] text-[#565F6C] leading-relaxed">
              To elevate student living through thoughtful design, technology,
              and community-driven spaces.
            </p>
          </div>

          <div>
            <h3 class="font-century text-[20px] md:text-[25px] font-[400] tracking-widest mb-3">
              OUR VISION
            </h3>
            <p class="text-[14px] md:text-[15px] text-[#565F6C] leading-relaxed">
              To become the GCC’s most preferred premium co-living brand.
            </p>
          </div>
        </div>

      </div>

    </div>
  </div>
</section>



<!-- The Hive Standard Section -->
<section class="bg-[#F7F9FA] py-12 md:py-22">
    <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 md:px-10">
        
        <!-- Header -->
        <div class="text-center mb-12 md:mb-16">
            <h2 class="font-century text-[36px] md:text-[45px] 2xl:text-[46px] font-[400] text-[#121212]">
                THE HIVE STANDARD
            </h2>
            <p class="text-[14px] md:text-[16px] text-[#565F6C] max-w-3xl mx-auto mt-3">
                Hospitality is at the core of every experience we create.Our approach blends modern 
                luxury with student-first design.
            </p>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
            
            <!-- Card 1 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-[18px] md:text-[19px] font-[700] text-[#121212] mb-3">
                    Community-Focused Living
                </h3>
                <p class="text-[13px] md:text-[14px] text-[#565F6C] leading-relaxed">
                    We believe in the power of connection. Weekly events, networking mixers, 
                    and collaborative spaces bring residents together.
                </p>
            </div>

            <!-- Card 2 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-[18px] md:text-[19px] font-[700] text-[#121212] mb-3">
                    Safety Community
                </h3>
                <p class="text-[13px] md:text-[14px] text-[#565F6C] leading-relaxed">
                    24/7 CCTV monitoring, biometric access, and dedicated security teams ensure 
                    peace of mind for residents and families.
                </p>
            </div>

            <!-- Card 3 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <h3 class="text-[18px] md:text-[19px] font-[700] text-[#121212] mb-3">
                    Premium Amenities
                </h3>
                <p class="text-[13px] md:text-[14px] text-[#565F6C] leading-relaxed">
                    From fully equipped gyms to rooftop lounges, gaming zones, and study pods—every 
                    amenity is thoughtfully designed.
                </p>
            </div>

            <!-- Card 4 -->
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
                <div class="w-14 h-14 bg-yellow-100 rounded-full flex items-center justify-center mb-5">
                    <svg class="w-7 h-7 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                    </svg>
                </div>
                <h3 class="text-[18px] md:text-[19px] font-[700] text-[#121212] mb-3">
                    Smart Connectivity
                </h3>
                <p class="text-[13px] md:text-[14px] text-[#565F6C] leading-relaxed">
                    Gigabit Wi-Fi, smart locks, and our Hive Connect app put everything you need 
                    right at your fingertips.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- Built for the GCC Region Section -->
<section class="bg-black text-white py-12 md:py-22">
    <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 md:px-10">
        
        <!-- Header -->
        <div class="text-center mb-12 md:mb-16">
            <h2 class="font-century text-[36px] md:text-[45px] 2xl:text-[46px] font-[400]">
                BUILT FOR THE GCC REGION
            </h2>
            <p class="text-[14px] md:text-[16px] text-gray-400 max-w-2xl mx-auto mt-3">
                Our presence spans the most vibrant student cities across the Middle East.
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8">
            
            <!-- Card 1 - Dubai -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-xl overflow-hidden hover:border-yellow-400 transition group">
                <div class="p-8">
                    <div class="w-14 h-14 bg-yellow-400/20 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-[22px] font-[700] mb-3">Strategic Locations</h3>
                    <p class="text-[13px] md:text-[14px] text-gray-400 leading-relaxed">
                        Minutes from Dubai International Academic City, Knowledge Park, and major metro stations. 
                        Your campus is always close by.
                    </p>
                </div>
            </div>

            <!-- Card 2 - GCC -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-xl overflow-hidden hover:border-yellow-400 transition group">
                <div class="p-8">
                    <div class="w-14 h-14 bg-yellow-400/20 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-[22px] font-[700] mb-3">GCC Integration</h3>
                    <p class="text-[13px] md:text-[14px] text-gray-400 leading-relaxed">
                        With properties across UAE, Saudi Arabia, Kuwait, and Qatar, we're building 
                        the region's largest student living network.
                    </p>
                </div>
            </div>

            <!-- Card 3 - Culture -->
            <div class="bg-[#1a1a1a] border border-gray-800 rounded-xl overflow-hidden hover:border-yellow-400 transition group">
                <div class="p-8">
                    <div class="w-14 h-14 bg-yellow-400/20 rounded-lg flex items-center justify-center mb-5">
                        <svg class="w-7 h-7 text-yellow-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-[22px] font-[700] mb-3">City Integration</h3>
                    <p class="text-[13px] md:text-[14px] text-gray-400 leading-relaxed">
                        Each Hive location is designed to reflect the culture and energy of its city, 
                        while maintaining our signature hospitality standards.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Live The Hive Life Section -->
<section class="bg-white py-12 md:py-22">
  <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 md:px-10">

    <!-- Header -->
    <div class="text-center mb-10 md:mb-14">
      <h2 class="font-century text-[36px] md:text-[45px] font-[400] text-[#121212]">
        LIVE THE HIVE LIFE
      </h2>
      <p class="text-[14px] md:text-[16px] text-[#565F6C] max-w-2xl mx-auto mt-3">
        Experience thoughtfully designed living spaces that bring comfort,
        convenience, and community together under one roof.
      </p>
    </div>

    <!-- MAIN GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

      <!-- LEFT BIG IMAGE -->
      <div class="relative rounded-2xl overflow-hidden">
        <img src="<?= base_url('images/premium.png') ?>"
             alt="Premium Suites"
             class="w-full h-[300px] md:h-[520px] object-cover">

        <span class="absolute bottom-4 left-4 text-white text-[19px] md:text-[20px] font-[600]">
          Premium Suites
        </span>
      </div>

      <!-- RIGHT GRID -->
      <div class="grid grid-cols-2 gap-6">

        <!-- Top Left -->
        <div class="relative rounded-2xl overflow-hidden h-[160px] md:h-[240px]">
          <img src="<?= base_url('images/wellness.png') ?>"
               alt="Wellness Centers"
               class="w-full h-full object-cover">

          <span class="absolute bottom-3 left-3 text-white text-[19px] md:text-[20px] font-[600]">
            Wellness Centers
          </span>
        </div>

        <!-- Top Right -->
        <div class="relative rounded-2xl overflow-hidden h-[160px] md:h-[240px]">
          <img src="<?= base_url('images/cafe.png') ?>"
               alt="Cafeteria"
               class="w-full h-full object-cover">

          <span class="absolute bottom-3 left-3 text-white text-[19px] md:text-[20px] font-[600]">
            Cafeteria
          </span>
        </div>

        <!-- Bottom Full Width -->
        <div class="relative col-span-2 rounded-2xl overflow-hidden h-[160px] md:h-[240px]">
          <img src="<?= base_url('images/game.png') ?>"
               alt="Gaming & Lounges"
               class="w-full h-full object-cover">

          <span class="absolute bottom-3 left-3 text-white text-[19px] md:text-[20px] font-[600]">
            Gaming & Lounges
          </span>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- CTA Section - Ready to Move In -->


    </main>
    <!-- Main Content End -->
    
    <?php echo $this->include('include/footer1.php'); ?>

    <!-- JavaScript -->
    <script>
        // Header background change on scroll
        const header = document.getElementById('site-header');
        if (header) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 100) {
                    header.classList.add('header-scrolled');
                } else {
                    header.classList.remove('header-scrolled');
                }
            });
        }

        // Mobile menu toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const openIcon = document.getElementById('icon-open');
        const closeIcon = document.getElementById('icon-close');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                const isOpen = mobileMenu.classList.contains('opacity-100');
                
                if (isOpen) {
                    mobileMenu.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
                    mobileMenu.classList.add('opacity-0', '-translate-y-5', 'pointer-events-none');
                } else {
                    mobileMenu.classList.remove('opacity-0', '-translate-y-5', 'pointer-events-none');
                    mobileMenu.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
                }

                if (openIcon && closeIcon) {
                    openIcon.classList.toggle('hidden');
                    closeIcon.classList.toggle('hidden');
                }
            });
        }
    </script>

    <?php if (isset($extra_js)): ?>
        <?= $extra_js ?>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

</body>
</html>
