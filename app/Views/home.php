

<?php echo $this->include('include/header.php'); ?>


<!-- Hero Section -->
<section id="home" class="hero-bg min-h-screen text-white pt-32 md:pt-40 pb-10 md:pb-20 bg-[linear-gradient(to_bottom,rgba(0,0,0,1)_0%,rgba(0,0,0,1)_85%)">
    <div class="max-w-7xl mx-auto px-6 text-center">

        <!-- Badge -->
        <div class="inline-flex mb-8">
            <span style="border-color:#FFD700;background-color:#FFD70080;" class="border border-[#FFD700] text-white text-xs tracking-widest uppercase px-6 py-2 rounded-full bg-black/40">
                Middle East’s Next-Gen Living
            </span>
        </div>

        <!-- Main Heading -->
        <h1  class="font-century text-[32px] md:text-[56px] 2xl:text-[62px] font-[400] leading-[1.1] tracking-wide">
            #1 STUDENT ACCOMMODATION<br>ACROSS
            <span class="text-yellow-400">THE MIDDLE EAST</span>
        </h1>

        <!-- Subheading -->
        <p class="text-[15px] md:text-lg font-[400] text-white pt-2 max-w-3xl mx-auto mb-12 leading-relaxed">
            With safety first and the safest hostel experience in the Middle East,
            The Hive Hostels brings you fully furnished rooms, modern amenities,
            and a lively student community.
        </p>

        <!-- CTA Buttons -->
        <div class="flex flex-wrap justify-center gap-6">
            <a href="<?= base_url('hostel') ?>"
            style="box-shadow: 0 0 15px 2px #FFD70080;"
               class="border border-[#FFD700] self-center bg-[#FFD700] text-black px-10 py-3 rounded-full
                font-[700] text-[15px] md:text-[18px] 2xl:text-[18px] 
                hover:bg-yellow-500 transition
                ">
                Explore Residences
            </a>

           <a href="javascript:void(0)"
               onclick="openEnquiry()"
               class="border border-white text-white px-10 py-3 rounded-full font-[700]
                      text-[15px] md:text-[17px] 2xl:text-[18px]
                      hover:bg-yellow-400 hover:text-black transition">
              Enquire Now
            </a>

        </div>

        <!-- Features -->
        <div class="flex flex-wrap justify-center gap-8 text-[15px] md:text-[18px] 2xl:text-[18px]  text-white mt-12 md:mt-14 2xl:mt-16">

  <span class="flex items-center gap-2">
    <svg class="w-5 h-5 text-[#FFD700]" fill="none" stroke="currentColor" stroke-width="2"
         viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M5 13l4 4L19 7" />
    </svg>
    Near Major Universities
  </span>

  <span class="flex items-center gap-2">
    <svg class="w-5 h-5 text-[#FFD700]" fill="none" stroke="currentColor" stroke-width="2"
         viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M5 13l4 4L19 7" />
    </svg>
    Fully Furnished Rooms
  </span>

  <span class="flex items-center gap-2">
    <svg class="w-5 h-5 text-[#FFD700]" fill="none" stroke="currentColor" stroke-width="2"
         viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M5 13l4 4L19 7" />
    </svg>
    24/7 Security
  </span>

  <span class="flex items-center gap-2">
    <svg class="w-5 h-5 text-[#FFD700]" fill="none" stroke="currentColor" stroke-width="2"
         viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M5 13l4 4L19 7" />
    </svg>
    High-Speed Wi-Fi
  </span>

</div>


        <!-- Scroll Indicator -->
        <div class="mt-14 md:mt-20 flex justify-center">
            <div class="w-6 h-10 border border-white rounded-full flex items-start justify-center p-1">
                <div class="w-1.5 h-3 bg-white rounded-full animate-bounce"></div>
            </div>
        </div>

    </div>
</section>



<!-- Stats Section -->
<section class="bg-black text-white py-10 md:py-14 2xl:py-16">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8 text-center">
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2">50+</p>
                <p class="text-[18px] md:text-[22px] uppercase">Nationalities</p>
            </div>
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2">1000+</p>
                <p class="text-[18px] md:text-[22px] uppercase">Premium Beds</p>
            </div>
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2">50+</p>
                <p class="text-[18px] md:text-[22px] uppercase">Events / Year</p>
            </div>
            <div class="stat-item">
                <p class="text-4xl md:text-5xl font-bold mb-2">24/7</p>
                <p class="text-[18px] md:text-[22px] uppercase">Security</p>
            </div>
        </div>
    </div>
</section>

<!-- Why We Are The #1 Choice Section -->
<section id="about" class="bg-white py-12 md:py-28 ">
    <div class="container mx-auto px-6 md:px-10">
        <h2 class="font-century text-[40px] md:text-[45px] 2xl:text-[46px] font-[400] text-center mb-0 text-[#121212]">
            WHY WE ARE THE #1 CHOICE
        </h2>
        <p class="text-center text-[14px] md:text-[16px] font-[400] text-[#565F6C] max-w-2xl mx-auto mb-8 md:mb-12">
        The Hive Hostels offers students a modern, safe, and community-driven living experience designed to make their academic journey smoother, smarter, and stress-free.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 max-w-7xl mx-auto">
            <!-- Card 1 - Networking -->
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="w-14 h-14 md:w-16 md:h-16 bg-white  mb-4 flex items-center justify-center rounded-full  shadow-lg">
                    <img src="<?= base_url('icons/Networking.png') ?>" alt="Community" class="w-7 h-7">
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Community First</h3>
                <p class="text-[13px] md:text-[15px] text-[#565F6C] leading-relaxed">
                Join a vibrant ecosystem of students, creatives, and entrepreneurs. Networking mixers and social nights weekly.
                </p>
            </div>
            
            <!-- Card 2 - Premium Interiors -->
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="w-14 h-14 md:w-16 md:h-16 bg-white  mb-4 flex items-center justify-center rounded-full  shadow-lg">
                    <img src="<?= base_url('icons/Sofa.png') ?>" alt="Community" class="w-7 h-7">
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Premium Interiors</h3>
                <p class="text-[13px] md:text-[15px] text-[#565F6C] leading-relaxed">
                Instagram-worthy interiors designed for comfort. Experience 5-star aesthetics at student-friendly prices.
                </p>
            </div>
            
            <!-- Card 3 - Strategic Location -->
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="w-14 h-14 md:w-16 md:h-16 bg-white  mb-4 flex items-center justify-center rounded-full  shadow-lg">
                    <img src="<?= base_url('icons/Location.png') ?>" alt="Community" class="w-7 h-7">
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">Strategic Location</h3>
                <p class="text-[13px] md:text-[15px] text-[#565F6C] leading-relaxed">
                Located minutes away from Dubai International Academic City (DIAC) and major metro links.
                </p>
            </div>
            
            <!-- Card 4 - World Class Hospitality -->
            <div class="bg-gray-50 border border-gray-200 rounded-2xl p-6 shadow-lg">
            <div class="w-14 h-14 md:w-16 md:h-16 bg-white  mb-4 flex items-center justify-center rounded-full  shadow-lg">
                    <img src="<?= base_url('icons/Servantoutline.png') ?>" alt="Community" class="w-7 h-7">
                </div>
                <h3 class="text-xl font-bold mb-3 text-gray-900">World Class Hospitality</h3>
                <p class="text-[13px] md:text-[15px] text-[#565F6C] leading-relaxed">
                Housekeeping, concierge services, and 24/7 on-site support teams dedicated to your comfort.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Our Presence Section -->
<section id="hostels" class="bg-black py-12 md:py-24 text-white">
  <div class="max-w-7xl mx-auto px-6 md:px-4">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 md:mb-12">

  <!-- LEFT CONTENT -->
  <div>
    <h2 class="font-century text-[40px] md:text-[45px] 2xl:text-[46px] font-[400] tracking-wide">
      OUR PRESENCE
    </h2>
    <p class="text-[#6B7280] text-[14px] md:text-[15px] mt-1">
      Leading the student housing revolution across the Middle East.
    </p>
  </div>

  <!-- ARROWS -->
  <div class="flex justify-end gap-3 mt-6 md:mt-14">
    <button class="presence-prev w-9 h-9 rounded-full border border-gray-600 flex items-center justify-center hover:border-white transition">
      <svg class="w-4 h-4"
           viewBox="0 0 24 24"
           fill="none"
           stroke="currentColor"
           stroke-width="3"
           stroke-linecap="round"
           stroke-linejoin="round">
        <path d="M19 12H5" />
        <path d="M11 18l-6-6 6-6" />
      </svg>
    </button>

    <button class="presence-next w-9 h-9 rounded-full border border-gray-600 flex items-center justify-center hover:border-white transition">
      <svg class="w-5 h-5"
           viewBox="0 0 24 24"
           fill="none"
           stroke="currentColor"
           stroke-width="3"
           stroke-linecap="round"
           stroke-linejoin="round">
        <path d="M5 12h14" />
        <path d="M13 6l6 6-6 6" />
      </svg>
    </button>
  </div>

</div>


    <!-- Swiper -->
<!-- Swiper -->
<div class="swiper presenceSwiper">
  <div class="swiper-wrapper">

    <?php if (!empty($presenceCities)): ?>
      <?php foreach ($presenceCities as $city): ?>

        <div class="swiper-slide">
          <div class="bg-[#374152] rounded-xl overflow-hidden border border-gray-700 hover:border-yellow-400 transition group">

            <!-- IMAGE -->
            <div class="relative h-52 overflow-hidden">
                  <a
                href="<?= base_url('hostels/' . $city->slug) ?>">
              <img
                src="<?= base_url('uploads/city/' . $city->image) ?>"
                class="w-full h-full object-cover group-hover:scale-110 transition duration-500"
                alt="<?= esc($city->cityname) ?>">
</a>
              <!-- OPTIONAL TAG -->
              <span class="absolute bottom-0 left-0 bg-[#FFD700] text-black text-[12px] font-[700] px-3 py-1 rounded-tr-lg">
                <?= esc($city->total_beds .'  BEDS' ?? '0 BEDS') ?>
              </span>
            </div>

            <!-- CONTENT -->
            <div class="p-5">
              <h3 class="text-[20px] md:text-[22px] font-[700] mb-2">
                <?= esc($city->cityname) ?>
              </h3>

              <a
                href="<?= base_url('hostels/' . $city->slug) ?>"
                class="text-[#6B7280] text-[13px] md:text-[15px] hover:text-[#FFD700] transition inline-flex items-center gap-2">

                Explore
                <svg class="w-5 h-5"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="3"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                  <path d="M5 12h14" />
                  <path d="M13 6l6 6-6 6" />
                </svg>
              </a>
            </div>

          </div>
        </div>

      <?php endforeach; ?>
    <?php endif; ?>

  </div>
</div>

  </div>
</section>



<!-- Everything You Need Section -->
<section class="bg-[#EDEDEDCC] py-12 md:py-24">
  <div class="max-w-7xl mx-auto px-6 md:px-16 text-center">

    <!-- Heading -->
    <h2 class="font-century text-[40px] md:text-[45px] 2xl:text-[46px] font-[400] text-[#121212]">   
      EVERYTHING YOU NEED
    </h2>
    <p class="text-center text-[14px] md:text-[16px] font-[400] text-[#565F6C] mt-2 mb-8 md:mb-16">
      Amenities included in your rent. No hidden fees.
    </p>

    <!-- Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6">

      <?php
      $amenities = [
        ['Securitycamera.png', '24/7 CCTV', 'FULL-TIME MONITORING'],
        ['Dumbbell.png', 'Pro Gym', 'FULLY EQUIPPED'],
        ['Wifi.png', 'High-Speed WiFi', 'ULTRA-FAST INTERNET'],
        ['Mop.png', 'Housekeeping', 'DAILY CLEANING'],
        ['Joystick.png', 'Gaming Zone', 'PS5 & CINEMA'],
        ['Biometricidentification.png', 'Biometric Security', 'SAFE ACCESS'],
        ['Kitchen.png', 'Pantry Access', '24/7 KITCHENETTE'],
        ['Diversity.png', 'Social Spaces', 'MEET & CHILL'],
        ['Laundry.png', 'Laundry Room', 'SELF-SERVICE UNITS'],
        ['Idea.png', 'Study Lounges', 'QUIET & FOCUSED'],
      ];

      foreach ($amenities as $a):
      ?>
        <!-- Card -->
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm
                    hover:shadow-md transition p-4 md:p-6">

          <img src="<?= base_url('images/'.$a[0]) ?>"
               alt="<?= esc($a[1]) ?>"
               class="w-8 h-8 mx-auto mb-4">

          <h3 class="text-[17px] md:text[18px] font-[700] text-[#121212]">
            <?= esc($a[1]) ?>
          </h3>

          <p class="text-[11px] md:text-[12px] text-[#565F6C] mt-1 uppercase tracking-wide">
            <?= esc($a[2]) ?>
          </p>
        </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>


<!-- Tech Enabled Ecosystem -->
<section class="bg-black py-12 md:py-24 text-white">
  <div class="max-w-7xl mx-auto px-6 md:px-4 text-center">

    <!-- Heading -->
    <h2 class="font-century text-[40px] md:text-[45px] 2xl:text-[46px] font-[400]">
      TECH ENABLED ECOSYSTEM
    </h2>

    <p class="text-center text-[13px] md:text-[16px] font-[400] text-[#565F6C] mt-2 mb-16 max-w-2xl mx-auto mt-3 mb-16 leading-relaxed">
      Experience a seamless blend of luxury and technology. At The Hive Hostels,
      we integrate smart solutions to make your life effortless, secure, and connected.
    </p>

    <!-- Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 px-0 md:px-24 lg:grid-cols-4 gap-8">

      <?php
      $tech = [
        [
          'icon' => 'app.png',
          'title' => 'Hive Connect App',
          'desc'  => 'Your entire stay at your fingertips. Order food, raise support tickets, and vote on weekly menus—all through our dedicated resident app.'
        ],
        [
          'icon' => 'Wifi1.png',
          'title' => 'Gigabit Wi-Fi',
          'desc'  => 'Blazing-fast, enterprise-grade connectivity up to 500 Mbps. Stream, study, and game without a single buffer.'
        ],
        [
          'icon' => 'biometric.png',
          'title' => 'Biometric Access',
          'desc'  => 'Keyless entry powered by facial recognition and biometric security ensures modern, seamless, and hassle-free safety.'
        ],
        [
          'icon' => 'cashless.png',
          'title' => 'Cashless Living',
          'desc'  => 'Enjoy a fully digital ecosystem—pay rent, buy snacks, and book amenities with just a tap.'
        ],
      ];

      foreach ($tech as $t):
      ?>
      <!-- Card -->
      <div class="bg-[#111318] border border-gray-800 rounded-xl p-6 text-left
                  hover:border-yellow-400 transition group">

        <!-- Icon -->
        <div class="w-12 h-12 bg-[#FFD70026] rounded-lg flex items-center justify-center mb-5">
          <img src="<?= base_url('images/'.$t['icon']) ?>"
               alt="<?= esc($t['title']) ?>"
               class="w-6 h-6">
        </div>

        <!-- Content -->
        <h3 class="text-[17px] md:text-[18px] font-[700] mb-3">
          <?= esc($t['title']) ?>
        </h3>
        
        <p class="text-[13px] md:[14px] text-[#565F6C] leading-relaxed">
          <?= esc($t['desc']) ?>
        </p>
      </div>
      <?php endforeach; ?>

    </div>
  </div>
</section>


<!-- Live The Hive Life Section -->
<section class="bg-white py-12 md:py-24">
    <div class="max-w-7xl mx-auto px-6 md:px-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div class="max-w-xl">
                <h2 class="font-century text-[40px] md:text-[45px] 2xl:text-[46px] font-[400] text-[#121212]">
                    LIVE THE HIVE LIFE
                </h2>

                <p class="text-[14px] md:text-[15px] font-[400] text-[#565F6C] mb-4">
                    Experience a vibrant, inclusive community built for modern students.
                    From curated events and collaborative spaces to smart conveniences
                    and 24/7 support, life at The Hive is designed for connection, comfort,
                    and growth.
                </p>
                <p class="text-[14px] md:text-[15px] font-[400] text-[#565F6C] mb-4">Every day brings new people, new experiences, and a lifestyle that feels uniquely yours.</p>

                <ul class="space-y-2 text-[14px] md:text-[15px] font-[400] text-[#565F6C] mb-6">
                    <li>• Events & Community</li>
                    <li>• Study Pods & Focus Lounges</li>
                    <li>• 24/7 Safety & Support</li>
                    <li>• Rooftop Hangouts & Social Zones</li>
                    <li>• Gigabit Wi-Fi & Smart Living</li>
                </ul>

                <a href="javascript:void(0)"
                   onclick="openEnquiry()"
                   class="inline-block bg-[#FFD700] text-[#3B3100] text-[12px] md:text-[12px]
                          font-[900] px-7 py-3 rounded-full hover:bg-yellow-500 transition">
                  Join the Community
                </a>

            </div>

            <!-- RIGHT IMAGE GRID -->
            <div class="grid grid-cols-2 gap-4">

                <!-- Tall Image -->
                <div class="row-span-2 rounded-2xl overflow-hidden h-[420px]">
                    <img src="<?= base_url('images/h1.png') ?>"
                         alt="Hive Community"
                         class="w-full h-full object-cover">
                </div>

                <!-- Top Right -->
                <div class="rounded-2xl overflow-hidden h-[200px]">
                    <img src="<?= base_url('images/h3.jpg') ?>"
                         alt="Hive Event"
                         class="w-full h-full object-cover">
                </div>

                <!-- Bottom Right -->
                <div class="rounded-2xl overflow-hidden h-[200px]">
                    <img src="<?= base_url('images/h2.jpg') ?>"
                         alt="Hive Rooftop"
                         class="w-full h-full object-cover">
                </div>

            </div>

        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="bg-[#F7F9FA] py-12 md:py-24">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Heading -->
        <h2 class="font-century text-center text-[40px] md:text-[45px] 2xl:text-[46px] font-[400] tracking-wide text-[#121212] mb-8 md:mb-10">
            FREQUENTLY ASKED QUESTIONS
        </h2>

        <!-- FAQ Container -->
        <div class="max-w-3xl mx-auto space-y-4">

            <?php
            $faqs = [
                ['q' => 'Who can stay at Hive Hostels?', 'a' => 'Hive Hostels are designed for students and young professionals looking for a safe, community-driven living experience.'],
                ['q' => 'What documents are needed?', 'a' => 'You will need a valid government ID, admission or employment proof, and a passport-size photograph.'],
                ['q' => 'Are meals included?', 'a' => 'Meals are not included by default, but meal plans can be added based on availability.']
            ];
            ?>

            <?php foreach ($faqs as $index => $faq): ?>
                <div class="bg-white border border-gray-200 rounded-md">

                    <!-- Question -->
                    <button
                        class="faq-toggle w-full flex items-center justify-between px-6 py-4 text-left focus:outline-none">
                        <span class="text-[14px] md:text-[15px] font-[700] text-gray-900">
                            <?= esc($faq['q']) ?>
                        </span>

                        <!-- Chevron -->
                        <svg class="faq-icon w-4 h-4 text-gray-500 transition-transform duration-300"
                             fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Answer -->
                    <div class="faq-content hidden px-6 pb-4">
                        <p class="text-gray-600 text-[14px] leading-relaxed">
                            <?= esc($faq['a']) ?>
                        </p>
                    </div>

                </div>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<script>
new Swiper('.presenceSwiper', {
  slidesPerView: 1,
  spaceBetween: 24,
  navigation: {
    nextEl: '.presence-next',
    prevEl: '.presence-prev',
  },
  breakpoints: {
    640: { slidesPerView: 2 },
    1024: { slidesPerView: 4 }
  }
});
</script>
<?php echo $this->include('include/footer.php'); ?>
