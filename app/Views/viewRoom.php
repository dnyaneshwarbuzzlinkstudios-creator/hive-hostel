<?php echo $this->include('include/header.php'); ?>

<main>
    <section class="bg-[#F7F7F7] pt-32 md:pt-40 pb-16">
        <div class="max-w-7xl mx-auto px-4">

            <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-8 items-start">

                <!-- ================= LEFT COLUMN ================= -->
                <div>

                    <!-- IMAGE CARD -->
                    <div>

                        <!-- IMAGE CARD -->
                        <div class="relative border border-[#0000001A] rounded-xl overflow-hidden">

                            <!-- BADGE -->
                            <?php if (!empty($hostel->hostel_tags)): ?>
                                <span
                                    class="absolute top-4 left-4 z-10 bg-[#FFD700] text-black
                   text-[12px] font-[600] px-2 py-1 rounded">
                                    <?= esc(explode(',', $hostel->hostel_tags)[0]) ?>
                                </span>
                            <?php endif; ?>

                            <?php
                            // ✅ Prepare images safely
                            $images = [];

                            // Main image
                            if (!empty($hostel->image)) {
                                $images[] = base_url('uploads/hostels/' . $hostel->image);
                            }

                            // Gallery images (STRING → ARRAY)
                            if (!empty($hostel->gallery)) {
                                $galleryArr = array_filter(array_map('trim', explode(',', $hostel->gallery)));
                                foreach ($galleryArr as $g) {
                                    $images[] = base_url('uploads/hostels/' . $g);
                                }
                            }
                            ?>

                            <!-- IMAGE -->
                            <img
                                id="hostelMainImage"
                                src="<?= $images[0] ?? '' ?>"
                                class="w-full h-[420px] object-cover">

                            <!-- ARROWS -->
                            <?php if (count($images) > 1): ?>
                                <button
                                    onclick="prevImage()"
                                    class="absolute left-4 top-1/2 -translate-y-1/2
                   bg-[#FFFFFF80] font-[600] w-9 h-9 rounded-full text-white
                   flex items-center justify-center shadow">
                                    🡠
                                </button>

                                <button
                                    onclick="nextImage()"
                                    class="absolute right-4 top-1/2 -translate-y-1/2
                   bg-[#FFFFFF80] font-[600] w-9 h-9 rounded-full text-white
                   flex items-center justify-center shadow">
                                    🡢
                                </button>
                            <?php endif; ?>

                        </div>

                    </div>


                    <!-- INFO STRIP -->
                    <div class="bg-white border border-[#0000001A] rounded-xl mt-6 px-6 py-4">
                        <div class="grid grid-cols-3 divide-x divide-[#00000033]">

                            <!-- HOSTEL TYPE -->
                            <div class="flex flex-col md:flex-row justify-center items-center gap-2 md:gap-3 px-4 text-center md:text-left">

                                <!-- ICON -->
                                <div class="w-10 h-10 md:w-12 md:h-12 bg-[#FFD70026] rounded-full
                        flex items-center justify-center shrink-0">
                                    <img src="<?= base_url('images/User.png') ?>"
                                        alt="Hostel Type"
                                        class="w-4 h-4 md:w-6 md:h-6 object-contain">
                                </div>

                                <!-- TEXT -->
                                <div>
                                    <p class="text-[13px] md:text-[16px] text-[#0000004D] leading-none mt-1 md:mt-0">
                                        Hostel Type
                                    </p>
                                    <p class="text-[16px] md:text-[20px] font-[600] text-black mt-1">
                                        <?= esc($hostel->h_type) ?>
                                    </p>
                                </div>
                            </div>

                            <!-- RATING -->
                            <div class="flex flex-col md:flex-row justify-center items-center gap-2 md:gap-3 px-4 text-center md:text-left">

                                <!-- ICON -->
                                <div class="w-10 h-10 md:w-12 md:h-12 bg-[#3B82F626] rounded-full
                        flex items-center justify-center shrink-0">
                                    <img src="<?= base_url('images/Star.png') ?>"
                                        alt="Rating"
                                        class="w-4 h-4 md:w-6 md:h-6 object-contain">
                                </div>

                                <!-- TEXT -->
                                <div>
                                    <p class="text-[13px] md:text-[16px] text-[#0000004D] leading-none mt-1 md:mt-0">
                                        Rating
                                    </p>
                                    <p class="text-[16px] md:text-[20px] font-[600] text-black mt-1">
                                        4.8/5 <span class="font-normal">(124)</span>
                                    </p>
                                </div>
                            </div>

                            <!-- STATUS -->
                            <div class="flex flex-col md:flex-row justify-center items-center gap-2 md:gap-3 px-4 text-center md:text-left">

                                <!-- ICON -->
                                <div class="w-10 h-10 md:w-12 md:h-12 bg-green-100 rounded-full
                        flex items-center justify-center shrink-0">
                                    <img src="<?= base_url('images/Checknew.png') ?>"
                                        alt="Status"
                                        class="w-4 h-4 md:w-6 md:h-6 object-contain">
                                </div>

                                <!-- TEXT -->
                                <div>
                                    <p class="text-[13px] md:text-[16px] text-[#0000004D] leading-none mt-1 md:mt-0">
                                        Status
                                    </p>
                                    <p class="text-[16px] md:text-[20px] font-[600] text-black mt-1">
                                        Filling Fast
                                    </p>
                                </div>
                            </div>

                        </div>
                    </div>




                    <!-- ABOUT THE PROPERTY -->
                    <div class="bg-white rounded-xl border border-[#0000001A] p-6 md:p-8 mt-6">

                        <!-- TITLE -->
                        <h3 class="text-[18px] md:text-[20px] font-[600] text-black mb-2">
                            About the Property
                        </h3>

                        <!-- DESCRIPTION -->

                        <div class="text-[14px] md:text-[15px] leading-relaxed text-[#0000004D] max-w-4xl">
                            <?= $hostel->description ?>
                        </div>


                        <!-- AMENITIES TITLE -->
                        <?php if (!empty($amenities)): ?>
                            <h4 class="text-[18px] md:text-[20px] font-[600] text-black mt-6 mb-4">
                                World-Class Amenities
                            </h4>

                            <!-- AMENITIES GRID -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">

                                <?php foreach ($amenities as $am): ?>
                                    <div class="border border-gray-100 rounded-lg p-4 text-center">
                                        <img
                                            src="<?= base_url('uploads/amenities/' . $am->image) ?>"
                                            class="mx-auto h-6 mb-2">
                                        <p class="text-[11px] md:text-[12px] text-gray-600">
                                            <?= esc($am->amenityname) ?>
                                        </p>
                                    </div>
                                <?php endforeach; ?>

                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- CHOOSE YOUR ROOM -->
                    <div class="bg-white rounded-xl border border-[#0000001A] p-6 md:p-8 mt-6">

                        <!-- TITLE -->
                        <h3 class="text-[18px] md:text-[20px] font-[600] text-black mb-4">
                            Choose Your Room
                        </h3>

                        <!-- ROOM GRID -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            <?php if (!empty($rooms)): ?>
                                <?php foreach ($rooms as $i => $room): ?>
                                    <?php
                                    $isActive = $i === 0; // first room active
                                    ?>

                                    <label
                                        class="room-card relative rounded-lg p-4 cursor-pointer
                                    <?= $isActive
                                        ? 'border-2 border-[#FFD700] bg-[#FFD70026]'
                                        : 'border border-[#0000001A] bg-white'
                                    ?>">

                                        <!-- RADIO -->
                                        <label class="absolute top-4 right-4 cursor-pointer">
                                            <input
                                                type="radio"
                                                name="room"
                                                class="peer hidden"
                                                value="<?= esc($room->occupancyid) ?>"
                                                data-name="<?= esc($room->occname) ?>"
                                                data-price="<?= esc($room->startingp) ?>"
                                                <?= $isActive ? 'checked' : '' ?>>

                                            <span class="w-4 h-4 rounded-full bg-white
                                                <?= $isActive ? 'border-4 border-[#FFD700]' : 'border-[3px] border-[#0000004D]' ?>
                                                flex items-center justify-center">

                                                <span class="w-2 h-2 rounded-full bg-whitei
                                                    hidden peer-checked:block"></span>
                                            </span>
                                        </label>

                                        <!-- ROOM NAME -->
                                        <h4 class="text-[15px] md:text-[16px] font-[700] text-black mb-1">
                                            <?= esc($room->occname) ?>
                                        </h4>

                                        <!-- PRICE -->
                                        <p class="text-[18px] md:text-[20px] font-[800] text-black mb-2">
                                            AED <?= number_format($room->startingp) ?>
                                            <span class="text-[13px] md:text-[14px] text-[#0000004D] font-[500]">
                                                /month
                                            </span>
                                        </p>

                                        <!-- STATIC FEATURES (UNCHANGED UI) -->
                                        <ul class="space-y-1 text-[13px] md:text-[14px] text-[#00000080]">
                                            <?php
                                            if (!empty($room->features)) {
                                                $features = array_filter(array_map('trim', explode(',', $room->features)));
                                            } else {
                                                $features = [];
                                            }
                                            ?>

                                            <?php if (!empty($features)): ?>
                                                <?php foreach ($features as $feature): ?>
                                                    <li class="flex items-center gap-2">
                                                        <img src="<?= base_url('images/Checknew.png') ?>" class="w-4 h-4">
                                                        <span><?= esc($feature) ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <li class="flex items-center gap-2">
                                                    <img src="<?= base_url('images/Checknew.png') ?>" class="w-4 h-4">
                                                    <span>Comfortable Living Space</span>
                                                </li>
                                            <?php endif; ?>
                                        </ul>


                                    </label>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-gray-500">No rooms available for this hostel.</p>
                            <?php endif; ?>

                        </div>
                    </div>



                </div>

                <!-- ================= RIGHT COLUMN (STICKY) ================= -->
<div class="block lg:block sticky top-32 md:top-40 self-start">

  <div class="bg-white rounded-xl border border-[#0000001A] overflow-hidden">

    <!-- HEADER -->
    <div class="bg-black text-white text-center py-4">
      <h3 class="text-[22px] md:text-[24px] font-[700]">Reserve Your Spot</h3>
      <p class="text-[14px] md:text-[16px] text-white">
        Unlock special discounts online
      </p>
    </div>

    <!-- TABS -->
    <div class="bg-[#0000000D] p-2 rounded-lg flex mx-4 my-6">

      <!-- BOOK NOW (ENQUIRY MODAL) -->
      <button
        onclick="openEnquiry()"
        class="w-1/2 bg-white text-black text-[13px] md:text-[14px]
               font-[600] py-2 rounded-md shadow-md transition">
        Book Now
      </button>

      <!-- SCHEDULE VISIT (TOUR MODAL) -->
      <button
        onclick="openTour(this)"
        class="w-1/2 text-black text-[13px] md:text-[14px]
               font-[600] py-2 rounded-md transition hover:bg-white/60">
        Schedule Visit
      </button>

    </div>

    <!-- BODY -->
    <div class="p-4 pt-0 space-y-4">

      <!-- CONFIG -->
      <div class="bg-[#FFD70026] border border-[#FFD700]
                  rounded p-3 flex justify-between items-center">

        <div>
          <p class="text-[11px] md:text-[12px] text-[#3B3100] uppercase">
            Selected Configuration
          </p>

          <p id="selectedRoomName"
             class="text-[15px] md:text-[16px] font-[600]">
            <?= esc($defaultRoom->occname ?? 'Select Room') ?>
          </p>

          <p class="text-[11px] md:text-[12px] text-[#00000033]">
            Includes all amenities
          </p>
        </div>

        <p id="selectedRoomPrice"
           class="font-[700] text-[17px] md:text-[18px] text-black">
          AED <?= number_format($defaultRoom->startingp ?? 0) ?>
        </p>
      </div>

      <!-- SUCCESS MESSAGE -->
      <p id="rsSuccess"
         class="hidden text-green-700 text-sm text-center mt-2"></p>

      <!-- FORM -->
      <div class="space-y-4">

        <!-- FULL NAME -->
        <div>
          <label class="block mb-1 text-[14px] font-[500] uppercase text-gray-800">
            Full Name
          </label>
          <input
            id="rs_name"
            type="text"
            placeholder="Enter full name"
            class="w-full border border-[#0000001A]
                   rounded px-3 py-2 text-sm
                   focus:outline-none focus:border-black">
          <p id="err_rs_name" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <!-- PHONE NUMBER -->
        <div>
          <label class="block mb-1 text-[14px] font-[500] uppercase text-gray-800">
            Phone Number
          </label>
          <input
            id="rs_phone"
            type="text"
            placeholder="Enter phone number"
            class="w-full border border-[#0000001A]
                   rounded px-3 py-2 text-sm
                   focus:outline-none focus:border-black">
          <p id="err_rs_phone" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>
<input type="hidden" id="reserve_config_id" value="<?= esc($defaultRoom->occupancyid ?? '') ?>">

        <!-- HIDDEN DATA -->
        <input type="hidden" id="rs_city" value="<?= esc($hostel->h_city ?? '') ?>">
        <input type="hidden" id="rs_hostel" value="<?= esc($hostel->hostelname ?? '') ?>">
        <input type="hidden" id="rs_time" value="00:00:00">

      </div>

      <!-- CTA -->
              <button
          onclick="submitReserveSpot()"
          class="w-full bg-[#FFD700] text-black
                 text-[14px] md:text-[16px]
                 font-[700] py-3 rounded">
          Proceed for Booking
        </button>
        
        <p class="text-[13px] md:text-[14px] text-[#0000004D] text-center mt-1">
          Our team will contact you shortly to complete the booking process.
        </p>


    </div>

    <!-- FOOTER -->
    <div class="bg-[#0000001A] font-[600] text-center py-3
                text-[13px] md:text-[14px] text-[#0000004D]">
      <span class="font-[400]">
        <img src="<?= base_url('images/Phone1.png') ?>" class="w-3 h-3 inline">
        Need help? Call
      </span>
      +971 50 123 4567
    </div>

  </div>
</div>

            </div>
        </div>
    </section>



</main>

<script>
/* ================= RESERVE SPOT HELPERS ================= */

function showRsError(id, msg) {
  const el = document.getElementById(id);
  if (!el) return;
  el.innerText = msg;
  el.classList.remove('hidden');
}

function clearRsErrors() {
  document.querySelectorAll('[id^="err_rs_"]').forEach(el => {
    el.innerText = '';
    el.classList.add('hidden');
  });
}

/* ================= SUBMIT RESERVE SPOT ================= */

function submitReserveSpot() {

  clearRsErrors();

  const successBox = document.getElementById('rsSuccess');
  if (successBox) successBox.classList.add('hidden');

  const payload = {
    name: rs_name.value.trim(),
    phone: rs_phone.value.trim(),
    city: rs_city.value,
    hostel: rs_hostel.value,
    visittime: rs_time.value,
    configuration_id: document.getElementById('reserve_config_id').value
  };

  let valid = true;

  if (!payload.name) {
    showRsError('err_rs_name', 'Name is required');
    valid = false;
  }

  if (!payload.phone || payload.phone.length !== 10) {
    showRsError('err_rs_phone', 'Phone must be 10 digits');
    valid = false;
  }

  if (!valid) return;

  fetch("<?= base_url('save-tour') ?>", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "X-Requested-With": "XMLHttpRequest"
    },
    body: JSON.stringify(payload)
  })
  .then(res => res.json())
  .then(res => {

    if (res.status === 'error') {
      Object.keys(res.errors).forEach(key => {
        showRsError('err_rs_' + key, res.errors[key]);
      });
      return;
    }

    if (successBox) {
      successBox.innerText = res.message;
      successBox.classList.remove('hidden');
    }

    rs_name.value = '';
    rs_phone.value = '';
  });
}
</script>

<!-- Main Content End -->
<script>
    const hostelImages = <?= json_encode($images ?? []) ?>;
    let currentIndex = 0;
    let slideInterval = null;

    const imgEl = document.getElementById('hostelMainImage');

    function updateImage() {
        if (!imgEl || hostelImages.length === 0) return;
        imgEl.src = hostelImages[currentIndex];
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % hostelImages.length;
        updateImage();
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + hostelImages.length) % hostelImages.length;
        updateImage();
    }

    function startAutoSlide() {
        if (hostelImages.length <= 1) return;
        stopAutoSlide(); // safety
        slideInterval = setInterval(nextImage, 4000); // ⏱ 4 sec
    }

    function stopAutoSlide() {
        if (slideInterval) {
            clearInterval(slideInterval);
            slideInterval = null;
        }
    }

    // Start sliding when page loads
    startAutoSlide();

    // Pause on hover
    if (imgEl) {
        imgEl.addEventListener('mouseenter', stopAutoSlide);
        imgEl.addEventListener('mouseleave', startAutoSlide);
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {

        const cards = document.querySelectorAll('.room-card');
        const radios = document.querySelectorAll('input[name="room"]');

        function updateUI() {
            radios.forEach(radio => {

                const card = radio.closest('.room-card');
                const outer = radio.nextElementSibling; // radio circle
                const inner = outer.querySelector('span'); // inner dot

                if (radio.checked) {

                    /* ===== ACTIVE CARD ===== */
                    card.classList.remove('border', 'border-[#0000001A]', 'bg-white');
                    card.classList.add('border-2', 'border-[#FFD700]', 'bg-[#FFD70026]');

                    /* ===== ACTIVE RADIO ===== */
                    outer.classList.remove('border-[3px]', 'border-[#0000004D]');
                    outer.classList.add('border-4', 'border-[#FFD700]');
                    inner.classList.remove('hidden');

                } else {

                    /* ===== INACTIVE CARD ===== */
                    card.classList.remove('border-2', 'border-[#FFD700]', 'bg-[#FFD70026]');
                    card.classList.add('border', 'border-[#0000001A]', 'bg-white');

                    /* ===== INACTIVE RADIO ===== */
                    outer.classList.remove('border-4', 'border-[#FFD700]');
                    outer.classList.add('border-[3px]', 'border-[#0000004D]');
                    inner.classList.add('hidden');
                }
            });
        }

        radios.forEach(radio => {
            radio.addEventListener('change', updateUI);
        });

        // Initial state (default checked)
        updateUI();
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const radios = document.querySelectorAll('input[name="room"]');
    const roomNameEl  = document.getElementById('selectedRoomName');
    const roomPriceEl = document.getElementById('selectedRoomPrice');

    radios.forEach(radio => {
        radio.addEventListener('change', function () {

            roomNameEl.textContent =
                this.dataset.name;

            roomPriceEl.textContent =
                'AED ' + Number(this.dataset.price).toLocaleString();

        });
    });

});
</script>


<?php echo $this->include('include/footer1.php'); ?>