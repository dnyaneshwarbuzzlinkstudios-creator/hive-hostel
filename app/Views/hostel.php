<?php echo $this->include('include/head.php'); ?>
    <?php echo $this->include('include/header1.php'); ?>
    
    <!-- Main Content Start -->
    <main>

<!-- Hero Section -->
<section class="about-hero-bg min-h-[400px] md:min-h-[500px] text-white pt-32 md:pt-48 pb-16 md:pb-20">
    <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 text-center">

        <!-- Main Heading -->
        <h1 class="font-century text-[32px] md:text-[56px] 2xl:text-[62px] font-[400] leading-[1.1] tracking-wide">
        FIND YOUR HIVE ACROSS<br>
            <span class="text-yellow-400">THE MIDDLE EAST</span>
        </h1>

        <!-- Subheading -->
        <p class="text-[15px] md:text-lg font-[400] text-white pt-3 max-w-3xl mx-auto leading-relaxed">
        Experience luxury student accommodation in Kuwait, Abu Dhabi, Doha, Bahrain, Qatar, Muscat, Riyadh, and Jeddah. Where comfort meets community.
        </p>

    </div>
</section>

<!-- Stats Section -->
<section class="bg-black border-t border-[#2A2A2A] py-6">
  <div class="max-w-7xl mx-auto px-4">

    <!-- LABEL -->
    <div class="flex items-center gap-2 mt-2 mb-6">
      <img src="<?= base_url('images/search.png') ?>" class="w-5 h-5">
      <span class="text-white text-[18px] font-[500]">
        Find Your Hive in GCC
      </span>
    </div>

    <!-- SEARCH FORM -->
    <form method="get" action="<?= base_url('hostel') ?>"
          class="flex flex-col lg:flex-row gap-4">

      <!-- FILTERS -->
      <div class="flex flex-col sm:flex-row gap-6 flex-1 w-full">

        <!-- CITY -->
        <div class="relative flex items-center bg-[#1C1C1C] rounded-md w-full">
          <img src="<?= base_url('images/location.png') ?>"
               class="w-5 h-5 ml-4 opacity-70">

          <select name="city"
            class="bg-transparent text-gray-300 text-[14px]
                   w-full px-4 py-3 pr-10
                   focus:outline-none appearance-none">
            <option value="">All Cities</option>

            <?php foreach ($cities as $c): ?>
              <option value="<?= $c->id ?>"
                <?= request()->getGet('city') == $c->id ? 'selected' : '' ?>>
                <?= esc($c->cityname) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <svg class="absolute right-4 w-4 h-4 text-gray-400 pointer-events-none"
               viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.7a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29z"
              clip-rule="evenodd" />
          </svg>
        </div>

        <!-- GENDER / HOUSING TYPE -->
        <div class="relative flex items-center bg-[#1C1C1C] rounded-md w-full">
          <img src="<?= base_url('images/gender.png') ?>"
               class="w-5 h-5 ml-4 opacity-70">

          <select name="gender"
            class="bg-transparent text-gray-300 text-[14px]
                   w-full px-4 py-3 pr-10
                   focus:outline-none appearance-none">
            <option value="">All Housing Types</option>
            <option value="Boys Housing" <?= request()->getGet('gender') == 'Boys Housing' ? 'selected' : '' ?>>
              Boys Housing
            </option>
            <option value="Girls Housing" <?= request()->getGet('gender') == 'Girls Housing' ? 'selected' : '' ?>>
              Girls Housing
            </option>
            <option value="Mixed Housing" <?= request()->getGet('gender') == 'Mixed Housing' ? 'selected' : '' ?>>
              Mixed Housing
            </option>
          </select>

          <svg class="absolute right-4 w-4 h-4 text-gray-400 pointer-events-none"
               viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.7a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29z"
              clip-rule="evenodd" />
          </svg>
        </div>

        <!-- SHARING TYPE (DYNAMIC) -->
        <div class="relative flex items-center bg-[#1C1C1C] rounded-md w-full">
          <img src="<?= base_url('images/bed.png') ?>"
               class="w-5 h-5 ml-4 opacity-70">

          <select name="sharing"
            class="bg-transparent text-gray-300 text-[14px]
                   w-full px-4 py-3 pr-10
                   focus:outline-none appearance-none">
            <option value="">All Sharing Types</option>

            <?php foreach ($occupancyList as $occ): ?>
              <option value="<?= esc($occ->occname) ?>"
                <?= request()->getGet('sharing') === $occ->occname ? 'selected' : '' ?>>
                <?= esc($occ->occname) ?>
              </option>
            <?php endforeach; ?>
          </select>

          <svg class="absolute right-4 w-4 h-4 text-gray-400 pointer-events-none"
               viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.7a.75.75 0 111.06 1.06l-4.24 4.25a.75.75 0 01-1.06 0L5.21 8.29z"
              clip-rule="evenodd" />
          </svg>
        </div>

      </div>

      <!-- BUTTON -->
    <div class="flex justify-center gap-3 w-full sm:w-auto">

    <!-- SEARCH -->
    <button type="submit"
      class="bg-[#FFD400] text-black
             px-5 py-3 rounded-md
             text-[14px] font-[600]
             hover:opacity-90 transition">
      Search Hostels
    </button>

    <!-- RESET -->
    <a href="<?= base_url('hostel') ?>"
       class="border border-gray-500 text-white
              px-5 py-2.5 rounded-md
              text-[1rpx] font-[600]
              hover:bg-gray-800 transition">
      Reset
    </a>

  </div>
    </form>
  </div>
</section>




<section class="py-12 md:py-20 bg-[#F7F9FA]">
  <div class="max-w-6xl mx-auto px-6">

    <!-- HEADING -->
    <h2 class="font-century text-[40px] md:text-[45px] font-[400] text-[#121212]">
      OUR STUDENT RESIDENCES
    </h2>

    <p class="text-[#565F6C] text-[14px] md:text-[15px] mb-12 max-w-3xl">
      Discover thoughtfully designed student residences across The Middle East,
      offering comfort, safety, and community living.
    </p>

    <?php if (empty($hostels)): ?>
      <div class="text-center py-24">
        <h3 class="text-xl font-semibold text-gray-800">No Residences Found</h3>
        <p class="text-gray-500 mt-2">Please try changing filters or check back later.</p>
      </div>
    <?php else: ?>

    <div class="space-y-8">

      <?php foreach ($hostels as $h): ?>

      <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">
        <div class="flex flex-col md:flex-row">

          <!-- IMAGE -->
          <div class="relative md:w-[420px]  shrink-0">
            <img src="<?= base_url('uploads/hostels/'.$h->image) ?>"
                 class="w-full h-full object-cover">

            <!-- TAGS -->
            <?php if (!empty($h->hostel_tags)): ?>
              <div class="absolute top-4 left-4 flex gap-2">
                <?php foreach (explode(',', $h->hostel_tags) as $tag): ?>
                  <span class="bg-[#FFD700] text-black text-[12px] font-[600] px-3 py-1 rounded uppercase">
                    <?= esc(trim($tag)) ?>
                  </span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>

          <!-- CONTENT -->
          <div class="flex-1 p-6 md:p-8 flex flex-col">

            <!-- TOP ROW : TITLE + RATING -->
            <div class="flex items-start justify-between gap-4">
              <h3 class="text-[22px] md:text-[24px] font-[700] text-[#000000]">
                <?= esc($h->hostelname) ?>
              </h3>

              <!-- RATING -->
              <div class="flex items-center gap-1 text-[13px] text-gray-600">
              <img
                    src="<?= base_url('images/rating-star.png') ?>"
                    alt="rating"
                    class="w-4 h-4 object-contain">
                <span class="font-semibold  text-[13px] md:text-[14px] text-[#000000]">4.5</span>
                  <span class="text-[11px] text-[#999999] md:text-[12px]">(125+ Reviews)</span>
              </div>
            </div>

            <!-- LOCATION + TYPE -->
            <div class="flex flex-wrap items-center  text-[12px] text-[#0000004D] mt-1">

                <!-- LOCATION -->
                <div class="flex items-center gap-1">
                  <img
                    src="<?= base_url('images/loc.png') ?>"
                    alt="location"
                    class="w-4 h-4 object-contain">

                  <?php if (!empty($h->location_text)): ?>
                    <span><?= esc($h->location_text) ?></span>
                  <?php else: ?>
                    <span>Location Not Specified</span>
                  <?php endif; ?>
                </div>

                <!-- VERTICAL DIVIDER -->
                <?php if (!empty($h->travel_time)): ?>
                  <span class="h-3 w-[1px] bg-[#999999] mx-2"></span>
                <?php endif; ?>

                <!-- TRAVEL TIME -->
                <?php if (!empty($h->travel_time)): ?>
                  <div class="flex items-center gap-1 text-[#28A745] font-[400]">
                    <img
                      src="<?= base_url('images/walk.png') ?>"
                      alt="walk"
                      class="w-4 h-4 object-contain">
                    <span><?= esc($h->travel_time) ?></span>
                  </div>
                <?php endif; ?>

                <!-- TYPE (RIGHT ALIGNED) -->
                <span class="ml-auto text-black text-[12px] bg-[#0000000D] px-3 py-1 rounded whitespace-nowrap">
                  <?= esc($h->h_type) ?>
                </span>

              </div>

            <!-- DESCRIPTION -->
            <p class="text-[14px] text-[#0000004D] mt-3 line-clamp-2">
              <?= esc($h->subtitle) ?>
            </p>

            <!-- AMENITIES (BOX STYLE) -->
            <?php if (!empty($h->amenities)): ?>
              <div class="flex flex-wrap gap-3 mt-4">
                <?php foreach ($h->amenities as $am): ?>
                  <div class="flex items-center gap-2 border border-[#0000001A] bg-[#00000008] px-3 py-2 rounded text-[12px] text-[#0000004D]">
                    <img src="<?= base_url('uploads/amenities/'.$am->image) ?>" class="w-4 h-4">
                    <span><?= esc($am->amenityname) ?></span>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <!-- OCCUPANCY -->
            <div class="text-[12px] text-[#0000004D] mb-6 md:mb-8 mt-4">
              Available Configurations:

              <?php if (!empty($h->occupancies)): ?>
                  <?php foreach ($h->occupancies as $o): ?>
                      <span class="inline-flex items-center gap-1 mr-3">

                          <!-- Dot (no underline) -->
                          <span class="text-[14px] text-gray-400 leading-none">•</span>

                          <!-- Text (underline only here) -->
                          <span
                              class="text-black
                                    border-b-[2px] border-[#FFD700]
                                    pb-[1px]">
                              <?= esc($o->occname ?? '') ?>
                          </span>

                      </span>
                  <?php endforeach; ?>
              <?php else: ?>
                  <span class="font-semibold text-gray-800">Not Specified</span>
              <?php endif; ?>

            </div>

            <hr class="border-[#0000004D]">
            <!-- ACTIONS (RIGHT ALIGNED) -->
            <div class="mt-auto pt-6 flex justify-center md:justify-end gap-4">
            <a href="javascript:void(0)"
               onclick="openTour(this)"
               data-hostel="<?= esc($h->hostelname) ?>"
               class="border border-black px-5 py-2 rounded-md text-[14px] font-[600]
                      hover:bg-black hover:text-white transition">
              Schedule Visit
            </a>



              <a href="<?= base_url('view-room/'.$h->slug) ?>"
                 class="bg-[#FFD700] text-black px-5 py-2 rounded-md text-[14px] font-[600] hover:opacity-90">
                View Rooms
              </a>
            </div>

          </div>
        </div>
      </div>

      <?php endforeach; ?>

    </div>
    <?php if (($page * $perPage) < $total): ?>
  <div class="flex justify-center mt-12 md:mt-14">
    <a href="<?= base_url('hostel')
        . '?page=' . ($page + 1)
        . '&city=' . request()->getGet('city')
        . '&gender=' . request()->getGet('gender')
        . '&sharing=' . request()->getGet('sharing') ?>"
       class="border border-black
              px-6 py-2.5
              rounded-full
              text-[16px] font-[600]
              hover:bg-black hover:text-white transition">
      Load More Residences
    </a>
  </div>
<?php endif; ?>

    <?php endif; ?>

  </div>
</section>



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


<!-- CTA Section - Ready to Move In -->


    </main>
    <!-- Main Content End -->
    <script>
        // Mobile menu toggle
      
        // FAQ accordion
        const faqToggles = document.querySelectorAll('.faq-toggle');
        
        faqToggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                const content = toggle.nextElementSibling;
                const icon = toggle.querySelector('svg');
                
                if (content && icon) {
                    content.classList.toggle('hidden');
                    icon.classList.toggle('rotate-180');
                }
            });
        });
        
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const href = this.getAttribute('href');
                if (href !== '#') {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                        // Close mobile menu if open
                        if (mobileMenu) {
                            mobileMenu.classList.add('hidden');
                        }
                    }
                }
            });
        });
        
        // Header background change on scroll
        
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <?php echo $this->include('include/footer1.php'); ?>


  
</body>
</html>
