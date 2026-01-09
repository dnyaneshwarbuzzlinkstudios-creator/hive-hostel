<?php echo $this->include('include/head.php'); ?>
    <?php echo $this->include('include/header1.php'); ?>
    
    <!-- Main Content Start -->
    <main>

<!-- Hero Section -->
<section class="about-hero-bg min-h-[400px] md:min-h-[500px] text-white pt-32 md:pt-48 pb-16 md:pb-20">
    <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 text-center">

        <!-- Main Heading -->
        <h1 class="uppercase font-century text-[32px] md:text-[56px] 2xl:text-[62px] font-[400] leading-[1.1] tracking-wide">
        Find Your Perfect Hive
            <br>
            <span class="text-[#FFD700]">Designed for Middle East Students</span>
        </h1>

        <!-- Subheading -->
        <p class="text-[15px] md:text-lg font-[400] text-white pt-3 max-w-3xl mx-auto leading-relaxed">
        Premium student accommodation near top universities across the middle east. Experience luxury, community, and comfort.
        </p>

    </div>
</section>

<!-- Stats Section -->
<section class="bg-black border-t border-[#2A2A2A] py-10">
  <div class="max-w-5xl mx-auto px-4">

    <form method="get" action="<?= base_url('institute') ?>"
          class="relative flex items-center bg-[#18181B]
                 rounded-full px-5 md:px-6 py-2 md:py-3">

      <!-- ICON -->
      <img src="<?= base_url('images/search.png') ?>" class="w-5 h-5 me-3">

      <!-- INPUT -->
      <input
        type="text"
        name="q"
        placeholder="Search by Institute, City or Area..."
        value="<?= esc(request()->getGet('q') ?? '') ?>"
        class="flex-1 bg-transparent text-gray-400
               text-[15px] md:text-[16px]
               placeholder-gray-500 focus:outline-none"/>

      <!-- KEEP TYPE -->
      <?php if (request()->getGet('type')): ?>
        <input type="hidden" name="type"
               value="<?= esc(request()->getGet('type')) ?>">
      <?php endif; ?>

      <!-- BUTTON -->
      <button type="submit"
        class="ml-4 bg-[#FFD700] text-black
               text-[14px] md:text-[16px]
               font-[700] px-5 md:px-8 py-2
               rounded-full hover:opacity-90 transition">
        Search
      </button>

    </form>

  </div>
</section>






<section class="py-12 md:py-16 bg-[#F7F9FA]">
  <div class="max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row
            md:items-center md:justify-between
            gap-4 md:gap-0 mb-10">

      <h2 class="font-century text-[28px] md:text-[36px] lg:text-[42px] font-[400]">
        TOP INSTITUTES
      </h2>

      <?php
        $currentType = request()->getGet('type');
        $currentQ    = request()->getGet('q');
      ?>

      <!-- FILTER PILLS -->
      <div class="flex gap-3 flex-wrap">
        <a href="<?= base_url('institute').'?q='.$currentQ ?>"
           class="px-4 py-1.5 rounded-full text-[13px] md:text-[14px] font-[600]
           <?= empty($currentType) ? 'bg-black text-white' : 'bg-white border border-[#00000033]' ?>">
          All
        </a>

        <a href="<?= base_url('institute').'?type=university&q='.$currentQ ?>"
           class="px-4 py-1.5 rounded-full text-[13px] md:text-[14px] font-[600]
           <?= $currentType === 'university' ? 'bg-black text-white' : 'bg-white border border-[#00000033]' ?>">
          Universities
        </a>

        <a href="<?= base_url('institute').'?type=college&q='.$currentQ ?>"
           class="px-4 py-1.5 rounded-full text-[13px] md:text-[14px] font-[600]
           <?= $currentType === 'college' ? 'bg-black text-white' : 'bg-white border border-[#00000033]' ?>">
          Colleges
        </a>
      </div>

    </div>

    <!-- ================= CONTENT ================= -->

    <?php if (empty($institutes)): ?>

      <!-- EMPTY STATE -->
      <div class="flex flex-col items-center justify-center py-24 text-center">
        <h3 class="text-[22px] md:text-[26px] font-[700] text-[#111111] mb-2">
          No Institutes Found
        </h3>

        <p class="text-[#6B7280] text-[14px] md:text-[15px] max-w-md">
          We couldn’t find any institutes matching your search or filters.
        </p>

        <a href="<?= base_url('institute') ?>"
           class="mt-6 border border-black px-6 py-2.5 rounded-full
                  text-[15px] font-[600]
                  hover:bg-black hover:text-white transition">
          Clear Filters
        </a>
      </div>

    <?php else: ?>

      <!-- GRID -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <?php foreach ($institutes as $i): ?>

          <div class="bg-white rounded-2xl border border-[#0000001A]
                      overflow-hidden hover:shadow-lg transition">

            <!-- IMAGE -->
            <div class="relative h-[200px]">
              <img src="<?= base_url('uploads/college/'.$i->image) ?>"
                   class="w-full h-full object-cover">

              <?php if (!empty($i->city)): ?>
                <span class="absolute top-3 left-3 bg-white text-[12px]
                             px-3 py-1 rounded-full font-[600]">
                  <?= esc($i->city->cityname) ?>
                </span>
              <?php endif; ?>
            </div>

            <!-- CONTENT -->
            <div class="p-5">

              <!-- TYPE + DISTANCE -->
              <div class="flex items-center justify-between mb-2">
                <span class="bg-[#FFD70026] text-[#FFD700]
                             text-[11px] px-3 py-1 font-[600] rounded">
                  <?= ucfirst($i->institute_type) ?>
                </span>

                <?php if (!empty($i->distance_from_campus)): ?>
                  <span class="text-[12px] md:text-[13px] text-[#9CA3AF]
                               flex items-center gap-1">
                    <img src="<?= base_url('images/map.png') ?>"
                         class="w-3 opacity-70">
                    <?= rtrim(rtrim($i->distance_from_campus, '0'), '.') ?>
                    km from campus
                  </span>
                <?php endif; ?>
              </div>

              <!-- NAME -->
              <h3 class="text-[18px] md:text-[20px]
                         text-[#333333] font-[700] mb-1">
                <?= esc($i->collegename) ?>
              </h3>

              <!-- LOCATION -->
              <p class="flex items-center gap-2
                        text-[13px] md:text-[14px]
                        text-[#666666] mb-4">
                <img src="<?= base_url('images/loc.png') ?>"
                     class="w-3 opacity-70">
                <?= esc($i->location) ?>
                <?= !empty($i->city) ? ', '.$i->city->cityname : '' ?>
              </p>

              <!-- AMENITIES -->
              <?php if (!empty($i->amenities_list)): ?>
                <div class="flex gap-3 mb-4">
                  <?php foreach ($i->amenities_list as $am): ?>
                    <div class="w-9 h-9 rounded-full bg-[#F3F4F6]
                                border border-[#E5E7EB]
                                flex items-center justify-center">
                      <img src="<?= base_url('uploads/amenities/'.$am->image) ?>"
                           class="w-4 h-4 opacity-70">
                    </div>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>

              <hr class="border-[#E5E7EB] mb-4">

              <!-- FOOTER -->
              <div class="flex items-center justify-between">
                <div>
                  <p class="text-[13px] text-[#9CA3AF]">Starting from</p>
                  <p class="text-[16px] md:text-[17px] font-[800]">
                    <?= number_format($i->starting_price) ?> AED
                    <span class="text-[14px] font-[500] text-[#6B7280]">/mo</span>
                  </p>
                </div>

                <a href="<?= base_url('hostel-near-institute/'.$i->slug) ?>"
                    class="bg-black text-white text-[16px] font-[600] px-4 py-2 rounded-md">
                    View Hostels
                </a>

              </div>

            </div>
          </div>

        <?php endforeach; ?>

      </div>

      <!-- LOAD MORE -->
      <?php if (($page * $perPage) < $total): ?>
        <div class="flex justify-center mt-12 md:mt-14">
          <a href="<?= base_url('institute').'?page='.($page+1)
                      .'&q='.request()->getGet('q')
                      .'&type='.request()->getGet('type') ?>"
             class="border border-black px-6 py-2.5 rounded-full
                    text-[16px] font-[600]
                    hover:bg-black hover:text-white transition">
            Load More Institutes
          </a>
        </div>
      <?php endif; ?>

    <?php endif; ?>

  </div>
</section>








<!-- CTA Section - Ready to Move In -->


    </main>
    <!-- Main Content End -->
    
    <?php echo $this->include('include/footer1.php'); ?>


  
</body>
</html>
