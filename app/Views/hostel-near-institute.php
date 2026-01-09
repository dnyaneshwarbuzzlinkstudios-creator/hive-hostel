<?php echo $this->include('include/head.php'); ?>
<?php echo $this->include('include/header1.php'); ?>

<main>
  <section class="relative bg-black overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-r from-black via-black/90 to-transparent"></div>

    <div class="relative max-w-7xl mx-auto px-6 pt-36 pb-28">

      <h1 class="uppercase font-century
                    text-[32px] md:text-[56px] 2xl:text-[62px]
                    font-[400] leading-[1.1] tracking-wide text-white">

        HOSTELS NEAR
        <span class="text-[#FFD700]">
          <?= esc($college->collegename) ?>
        </span>
      </h1>

      <!-- LOCATION + COUNT -->
      <p class="flex flex-wrap items-center gap-x-4
                    text-[13px] md:text-[14px]
                    text-[#ffffff] mt-4">
        <span class="flex items-center gap-1">
          <!-- Map icon + location -->
          <img src="<?= base_url('images/map.png') ?>" class="w-3 opacity-70">

          <?= esc($college->location) ?>

          <?php if (!empty($college->cityname)): ?>
            , <?= esc($college->cityname) ?>
          <?php endif; ?>
        </span>
        <!-- Divider -->

        <!-- Check icon + count -->
        <span class="flex items-center gap-1 text-[#28A745] whitespace-nowrap">
          <img src="<?= base_url('images/Check.png') ?>" class="w-3 opacity-70">
          <?= count($hostels) ?> Properties Available
        </span>
      </p>

    </div>
  </section>

  <section class="bg-[#F7F7F7] py-10">
    <div class="max-w-7xl mx-auto px-4">

      <!-- GRID -->
      <div class="grid grid-cols-1 lg:grid-cols-[360px_1fr] gap-8 items-start">

        <!-- ================= LEFT : FILTER ================= -->
        <div class="h-fit
             top-28
            -mt-28 z-20">


            <form
  method="get"
  class="w-full max-w-sm space-y-6"
  onkeydown="return event.key !== 'Enter';">

  <!-- FILTER CARD -->
  <div class="bg-white rounded-xl shadow-md p-6">

    <!-- HEADER -->
    <div class="flex justify-between mb-4">
      <!-- APPLY FILTER -->
      <button
        type="submit"
        class="text-[18px] md:text-[20px] font-[700] underline text-black hover:text-gray-700">
        Filters
      </button>

      <!-- RESET -->
      <a href="<?= current_url() ?>"
         class="text-[13px] md:text-[14px] text-[#0000004D] underline hover:text-black">
        Reset
      </a>
    </div>

    <!-- HIDDEN INPUTS -->
    <input type="hidden" name="housing" id="housingInput"
           value="<?= $_GET['housing'] ?? '' ?>">

    <!-- HOUSING TYPE -->
    <div class="mb-5">
      <p class="text-[11px] uppercase text-gray-400 mb-2">Occupancy Type</p>

      <div class="flex gap-2">
        <?php foreach (['Boys Housing','Girls Housing','Mixed Housing'] as $t): ?>
          <button
            type="button"
            data-value="<?= $t ?>"
            class="housing-btn border rounded-md px-4 py-1 text-sm
            <?= ($_GET['housing'] ?? '') === $t ? 'bg-black text-white' : '' ?>">
            <?= explode(' ', $t)[0] ?>
          </button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ROOM CONFIG -->
    <div class="mb-5">
      <p class="text-[11px] uppercase text-gray-400 mb-2">Room Config</p>

      <?php foreach ($occupancies as $o): ?>
        <label class="flex items-center gap-2 text-sm mb-1 cursor-pointer">
          <input
            type="checkbox"
            name="occ[]"
            value="<?= $o->id ?>"
            <?= in_array($o->id, $_GET['occ'] ?? []) ? 'checked' : '' ?>>
          <span><?= esc($o->occname) ?></span>
        </label>
      <?php endforeach; ?>
    </div>

    <!-- PRICE RANGE -->
    <div class="mb-5 relative">
      <p class="text-[11px] uppercase text-gray-400 mb-3">Price Range (AED)</p>

      <div
        id="priceBubble"
        class="absolute -top-6 bg-black text-white text-[11px]
               px-2 py-0.5 rounded transform -translate-x-1/2">
        <?= $_GET['price'] ?? 5000 ?>
      </div>

      <input
        type="range"
        min="1500"
        max="5000"
        step="100"
        name="price"
        id="priceRange"
        value="<?= $_GET['price'] ?? 5000 ?>"
        class="w-full accent-black">

      <div class="flex justify-between text-xs text-gray-400 mt-1">
        <span>1,500</span>
        <span>5,000+</span>
      </div>
    </div>

    <!-- AMENITIES -->
    <div>
  <p class="text-[11px] uppercase text-gray-400 mb-2">Amenities</p>

  <div class="flex flex-wrap gap-2">
    <?php foreach ($amenities as $a): ?>
      <label
        class="amenity-pill border rounded-full px-3 py-1 text-xs cursor-pointer
        <?= in_array($a->id, $_GET['amenity'] ?? []) ? 'bg-black text-white' : '' ?>">

        <input
          type="checkbox"
          name="amenity[]"
          value="<?= $a->id ?>"
          class="hidden"
          <?= in_array($a->id, $_GET['amenity'] ?? []) ? 'checked' : '' ?>>

        <?= esc($a->amenityname) ?>
      </label>
    <?php endforeach; ?>
  </div>
</div>


  </div>

  <!-- CONFUSED CARD -->
  <div class="bg-[#FFD700] rounded-xl p-6 text-center shadow-md">
    <h3 class="text-[19px] text-black md:text-[20px] font-[700] mb-2">Confused?</h3>
    <p class="font-Montserrat text-[20px] md:text-[22px] font-[400]  mb-4">
      Talk to our student housing experts for free advice.
    </p>
    <button 
   onclick="openEnquiry()" type="button"
            class="bg-black text-[#FFD700] rounded-full py-3 w-full text-[14px] font-[700]">
      Request Callback
    </button>
  </div>

</form>

        </div>

          <!-- ================= RIGHT : HOSTEL LIST ================= -->
          <div>

            <p class="text-[13px] md:text-[14px] font-[500] text-gray-500 mb-6">
              Showing <span class="text-[13px] md:text-[14px] text-black font-[700]"><?= count($hostels) ?>
                Properties</span> nearby
            </p>

<div class="space-y-8">

<?php if (!empty($hostels) && count($hostels) > 0): ?>

  <?php foreach ($hostels as $h): ?>

    <!-- YOUR EXISTING HOSTEL CARD (UNCHANGED) -->
                  <div class="bg-white border rounded-2xl  overflow-hidden">
                  <div class="flex flex-col md:flex-row">

                    <!-- IMAGE (FIXED HEIGHT LIKE REF) -->
                    <div class="relative self-center md:w-[360px] md:h-[250px] shrink-0 p-3">

                      <!-- IMAGE -->
                      <img src="<?= base_url('uploads/hostels/' . $h->image) ?>"
                        class="w-full h-full object-cover rounded-xl">

                      <!-- TAGS -->
                      <?php if (!empty($h->hostel_tags)): ?>
                        <div class="absolute top-5 left-5 flex gap-2">
                          <?php foreach (explode(',', $h->hostel_tags) as $tag): ?>
                            <span
                              class="uppercase bg-[#FFD700] text-black text-[12px] font-[600] px-2 py-1 rounded">
                              <?= esc(trim($tag)) ?>
                            </span>
                          <?php endforeach; ?>
                        </div>
                      <?php endif; ?>

                      <!-- PHOTO COUNT -->
                      <?php
                      $photoCount = 0;
                      if (!empty($h->gallery)) {
                        $photoCount = count(array_filter(explode(',', $h->gallery)));
                      }
                      ?>

                      <?php if ($photoCount > 0): ?>
                        <div class="absolute bottom-5 right-5 bg-black text-white text-[12px]
                  px-2 py-1 rounded flex items-center gap-1">
                          <img src="<?= base_url('images/Camera.png') ?>" class="w-3">
                          <?= $photoCount ?> Photos
                        </div>
                      <?php endif; ?>

                    </div>


                    <!-- CONTENT -->
                    <div class="flex-1 p-5 flex flex-col justify-between">

                      <!-- TOP -->
                      <div>

                        <!-- TITLE + RATING -->
                        <div class="flex justify-between items-start gap-4">
                          <h3 class="text-[18px] md:text-[20px] font-[700] text-black leading-tight">
                            <?= esc($h->hostelname) ?>
                          </h3>

                          <div class="flex items-center gap-1 text-[13px]">
                            <img src="<?= base_url('images/rating-star.png') ?>" class="w-4">
                            <span class="font-semibold">4.5</span>
                            <span class="text-gray-400">(125)</span>
                          </div>
                        </div>

                        <!-- LOCATION + TIME + TYPE -->
                        <div
                          class="flex flex-wrap items-center text-[12px] text-[#0000004D] mt-1 gap-x-1">

                          <div class="flex items-center gap-1">
                            <img src="<?= base_url('images/loc.png') ?>" class="w-3">
                            <span><?= esc($h->location_text) ?></span>
                          </div>

                          <?php if (!empty($h->travel_time)): ?>
                            <span class="h-3 w-[1px] bg-[#999999] mx-2"></span>
                            <span class="text-[#28A745] flex items-center gap-1">
                              <img src="<?= base_url('images/walk.png') ?>" class="w-2">
                              <?= esc($h->travel_time) ?>
                            </span>
                          <?php endif; ?>

                          <span
                            class="ml-auto bg-[#0000000D] text-black px-2 py-0.5 rounded text-[12px]">
                            <?= esc($h->h_type) ?>
                          </span>
                        </div>


                        <?php if (!empty($h->amenities)): ?>
                          <div class="flex flex-wrap gap-2 mt-4">
                            <?php foreach ($h->amenities as $am): ?>
                              <div class="flex items-center gap-2
                border border-[#0000001A]
                bg-[#00000008]
                px-2 py-1 rounded
                text-[12px] text-[#0000004D]">

                                <img src="<?= base_url('uploads/amenities/' . $am->image) ?>"
                                  class="w-4 h-4">

                                <span><?= esc($am->amenityname) ?></span>
                              </div>
                            <?php endforeach; ?>
                          </div>
                        <?php endif; ?>



                        <!-- CONFIG -->
                        <div class="text-[12px] text-[#0000004D] mt-4 mb-6">
                          Available Configurations:


                          <?php if (!empty($h->occupancies)): ?>
                            <?php foreach ($h->occupancies as $o): ?>
                              <span class="inline-flex items-center gap-1 mr-3">

                                <!-- DOT (no underline) -->
                                <span class="text-[14px] text-gray-400 leading-none">•</span>

                                <!-- TEXT (underline only here) -->
                                <span class="text-black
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

                      </div>
                      <hr class="border-[#0000004D]">

                      <!-- BOTTOM ROW (PRICE + BUTTONS) -->
                      <div class="flex flex-wrap items-center justify-between gap-4 mt-4">

                        <!-- PRICE -->
                        <div class="w-full sm:w-auto">
                          <p class="text-[12px] md:text-[13px] text-[#9CA3AF]">
                            Starting from
                          </p>
                          <p class="text-[16px] md:text-[17px] font-[800]">
                            <?= number_format($h->start_price) ?> AED
                            <span class="text-[13px] md:text-[14px] font-normal text-gray-400">
                              /mo
                            </span>
                          </p>
                        </div>

                        <!-- ACTIONS -->
                        <div
                          class="flex gap-3 w-full sm:w-auto
                                justify-center sm:justify-end">
                            
                            
                            
                          <a href="javascript:void(0)"
               onclick="openTour(this)"
               data-hostel="<?= esc($h->hostelname) ?>"
                            class="border border-black px-4 py-2 rounded-md
                                  text-[13px] md:text-[14px] font-[600] hover:bg-black hover:text-white transition">
                            Schedule Visit
                          </a>

                          <a href="<?= base_url('view-room/' . $h->slug) ?>"
                            class="bg-[#FFD700] px-4 py-2 rounded-md
                                  text-[13px] md:text-[14px] font-[600]">
                            View Rooms
                          </a>
                        </div>

                      </div>

                    </div>
                  </div>
                </div>


  <?php endforeach; ?>

<?php else: ?>

  <!-- EMPTY STATE -->
  <div class="flex flex-col items-center justify-center
              bg-white border border-dashed border-gray-300
              rounded-2xl py-16 text-center">

  

    <h3 class="text-[18px] font-[700] text-gray-800">
      No properties found
    </h3>

    <p class="text-[14px] text-gray-500 mt-2 max-w-md">
      We couldn’t find any hostels matching your search.
      Try changing filters or explore other locations.
    </p>

    <a href="<?= base_url('institute') ?>"
       class="mt-5 bg-[#FFD700] text-black
              px-6 py-3 rounded-full
              text-[14px] font-semibold">
      View all Institutes
    </a>

  </div>

<?php endif; ?>

</div>
        </div>

      </div>
    </div>
  </section>




  <!-- CTA Section - Ready to Move In -->


</main>
<!-- Main Content End -->

<?php echo $this->include('include/footer1.php'); ?>

<script>
  document.querySelectorAll('.amenity-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      const checkbox = pill.querySelector('input');

      checkbox.checked = !checkbox.checked;
      pill.classList.toggle('bg-black', checkbox.checked);
      pill.classList.toggle('text-white', checkbox.checked);
    });
  });
</script>

<script>
  // Housing buttons
  const housingBtns = document.querySelectorAll('.housing-btn');
  const housingInput = document.getElementById('housingInput');

  housingBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      housingBtns.forEach(b => b.classList.remove('bg-black', 'text-white'));
      btn.classList.add('bg-black', 'text-white');
      housingInput.value = btn.dataset.value;
    });
  });

  // Price bubble
  const range = document.getElementById('priceRange');
  const bubble = document.getElementById('priceBubble');

  function updateBubble() {
    const min = range.min;
    const max = range.max;
    const val = range.value;
    const percent = ((val - min) / (max - min)) * 100;

    bubble.innerText = val;
    bubble.style.left = `calc(${percent}% )`;
  }

  updateBubble();
  range.addEventListener('input', updateBubble);
</script>

</body>

</html>