<?php
$currentUrl = current_url();
?>
<style>
    .modal-content{
       background:#D9D9D9;
    }
    .modal-header{
        border-bottom:none;
    }
    .modal-footer{
        border-top:none;
    }
    .modal-input{
        border: 1px solid #ffffff !important;
        background: #fff !important;
        border-radius: 6px !important;
        margin-top: 11px !important;
        padding:10px !important;
        box-shadow: rgba(17, 17, 26, 0.1) 0px 4px 16px, rgba(17, 17, 26, 0.05) 0px 8px 32px !important;
        max-width: 100%;
        margin-bottom: 15px;
        height: auto;
        -webkit-box-shadow: none;
        box-shadow: none;
        display: block;
        width: 100%;
        line-height: 1.5em;
        font-family: 'Montserrat', sans-serif;
        font-size: 15px;
        font-weight: 400;
        color: #181616;
    }
    .modal-title{
        color: #000000;
        font-weight: 600;
        font-size: 28px;
    }
    .close{
        font-size: 42px;
        border: solid 1px #000;
        padding: 0px;
        line-height: 26px;
        border-radius: 30px;
    }
</style>
<!-- FOOTER -->
<footer class="bg-black text-white pt-12 md:pt-16">

  <!-- ===== CTA CARD ===== -->
  <div class="max-w-7xl xl:max-w-screen-2xl mx-auto px-6 md:px-10 py-8 md:py-12">
    <div
      class="relative bg-[#18181B]
             rounded-xl px-6 md:px-10 py-6 md:py-8
             flex flex-col md:flex-row items-start md:items-center
             justify-between gap-6
             border border-[#565F6C]
             shadow-[0_0_0_1px_rgba(255,255,255,0.08)]">

      <!-- LEFT TEXT -->
      <div>
        <h3 class="text-[28px] md:text-[35px] font-[700]">
          Ready to move in?
        </h3>
        <p class="text-[13px] md:text-[14px] text-[#565F6C] mt-1">
          Book your viewing today and secure your spot for the next semester.
        </p>
      </div>

      <!-- RIGHT BUTTONS -->
      <div class="flex gap-3">
<a href="javascript:void(0)"
       onclick="openTour(this)"
   class="bg-[#FFD700] text-black text-[13px] md:text-[14px] font-[700]
          px-5 py-2 rounded-full hover:opacity-90 transition">
  Book a Tour
</a>


       <a href="tel:+971585550170"
   class="border border-white/40 text-white text-[13px] md:text-[14px] font-[700]
          px-5 py-2 rounded-full hover:bg-white/10 transition">
  Contact Support
</a>

      </div>
    </div>
  </div>

  
  <div class="relative z-10 max-w-7xl xl:max-w-screen-2xl mx-auto px-6 md:px-10 py-8 md:pt-12">
    <div class="grid grid-cols-1 md:grid-cols-[1fr_220px_220px_220px] gap-x-6 gap-y-6 md:gap-x-10 md:gap-y-10 text-[13px]">


        <!-- LOGO + ADDRESS -->
        <div>
            <img src="<?= base_url('images/logo.png') ?>"
                 alt="Hive Hostels"
                 class="h-14 mb-4">

            <p class="text-[14px] text-[#6B7280] leading-[1.6]">
                Al Jaddaf, Dubai Healthcare City Phase 2,<br>
                Next to Creek Metro Station.
            </p>
        </div>

        <!-- QUICK LINKS -->
       <div class="md:ms-8">
    <h4 class="text-[14px] font-[700] uppercase tracking-[0.18em] text-white mb-3">
        Quick Links
    </h4>

    <ul class="space-y-[6px] text-[14px]">
        <li>
            <a href="<?= base_url('about') ?>"
               class="<?= str_contains($currentUrl, 'about') ? 'text-yellow-400' : 'text-[#6B7280]' ?>
                      hover:text-yellow-400 transition">
                About Us
            </a>
        </li>

        <li>
            <a href="<?= base_url('hostel') ?>"
               class="<?= str_contains($currentUrl, 'hostel') ? 'text-yellow-400' : 'text-[#6B7280]' ?>
                      hover:text-yellow-400 transition">
                Hostels
            </a>
        </li>

        <li>
            <a href="<?= base_url('institute') ?>"
               class="<?= str_contains($currentUrl, 'institute') ? 'text-yellow-400' : 'text-[#6B7280]' ?>
                      hover:text-yellow-400 transition">
                Top Institutes
            </a>
        </li>

        <li>
            <a href="javascript:void(0)"
                onclick="openEnquiry()"
               class="<?= str_contains($currentUrl, 'contact') ? 'text-yellow-400' : 'text-[#6B7280]' ?>
                      hover:text-yellow-400 transition">
                Contact Us
            </a>
        </li>
    </ul>
</div>


        <!-- SOCIALS -->
        <div class="md:ms-8">
            <h4 class="text-[14px] font-[700] uppercase tracking-[0.18em] text-white mb-3">
                Socials
            </h4>
            <ul class="space-y-[6px] text-[14px] text-[#6B7280]">
                <li><a href="#" class="hover:text-yellow-400">Instagram</a></li>
                <li><a href="#" class="hover:text-yellow-400">Facebook</a></li>
                <li><a href="#" class="hover:text-yellow-400">TikTok</a></li>
                <li><a href="#" class="hover:text-yellow-400">LinkedIn</a></li>
            </ul>
        </div>

        <!-- CONTACT -->
        <div>
            <h4 class="text-[14px] font-[700] uppercase tracking-[0.18em] text-white mb-3">
                Contact
            </h4>
            <ul class="space-y-[6px] text-[14px] text-[#6B7280] leading-[1.6]">
                <li>+971 50 123 4567</li>
                <li>Dubai Knowledge Park</li>
                <li>hello@thehive.ae</li>
            </ul>
        </div>

    </div>
    <div class="border-t border-[#717171] mt-8 md:mt-10"></div>
</div>

  <!-- ===== DIVIDER ===== -->
  

  <!-- ===== COPYRIGHT ===== -->
  <div class="pb-8 md:pb-8 text-center">
    <p class="text-[13px] text-[#9CA3AF]">
      © <?= date('Y') ?> The Hive Hostels. All rights reserved.
    </p>
  </div>

<div id="enquiryOverlay"
     class="fixed inset-0 bg-black/70 z-[9998] hidden"></div>

<!-- ENQUIRY MODAL -->
<div id="enquiryModal"
     class="fixed inset-0 z-[9999]  hidden flex items-center justify-center px-4">

  <div class="bg-black rounded-2xl border border-gray-700 text-white w-full max-w-5xl rounded-2xl p-10 relative">

    <!-- CLOSE -->
    <button onclick="closeEnquiry()"
      class="absolute top-4 right-4 w-8 h-8 flex items-center justify-center
             rounded-full bg-white text-black font-bold">
      ✕
    </button>

    <h2 class="text-center font-century text-3xl mb-10">
      GET IN TOUCH WITH US!
    </h2>

    <!-- ✅ SUCCESS MESSAGE -->
    <div id="enquirySuccess"
         class="hidden mb-6 rounded-md border border-green-500
                 text-green-800
                px-4 py-3 text-sm text-center">
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

      <!-- NAME -->
      <div>
        <label class="text-sm">Name</label>
        <input id="eq_name" class="modal-input w-full">
        <p id="err_eq_name" class="text-red-500 text-xs mt-1 hidden"></p>
      </div>

      <!-- EMAIL -->
      <div>
        <label class="text-sm">Email</label>
        <input id="eq_email" class="modal-input w-full">
        <p id="err_eq_email" class="text-red-500 text-xs mt-1 hidden"></p>
      </div>

      <!-- PHONE -->
      <div>
        <label class="text-sm">Phone Number</label>
        <input id="eq_phone" class="modal-input w-full">
        <p id="err_eq_phone" class="text-red-500 text-xs mt-1 hidden"></p>
      </div>

      <!-- MESSAGE -->
      <div>
        <label class="text-sm">Message</label>
        <textarea id="eq_message"
                  class="modal-input w-full h-28 resize-none"></textarea>
        <p id="err_eq_message" class="text-red-500 text-xs mt-1 hidden"></p>
      </div>

      <!-- SUBMIT -->
      <div class="md:col-span-2 text-center mt-6">
        <button onclick="submitEnquiry()"
          class="bg-white text-black px-10 py-3 rounded font-bold
                 hover:bg-black hover:text-white
                 border border-white transition">
          SUBMIT
        </button>
      </div>

    </div>
  </div>
</div>


<!-- OVERLAY -->
<div id="tourOverlay"
     class="fixed inset-0 bg-black/70 z-[9998] hidden"></div>

<!-- MODAL -->
<div id="tourModal"
     class="fixed inset-0 z-[9999] hidden flex items-center justify-center px-4">

  <div class="bg-black text-white w-full max-w-5xl
              rounded-2xl max-h-[90vh] flex flex-col relative">

    <!-- HEADER -->
    <div class="sticky top-0 bg-black z-10 px-6 py-5 border-b border-white/10">
      <h2 class="text-center font-century text-lg sm:text-xl md:text-3xl">
        BOOK FREE TOUR NOW
      </h2>

      <button onclick="closeTour()"
        class="absolute top-4 right-4 w-8 h-8
               flex items-center justify-center
               rounded-full bg-white text-black font-bold">
        ✕
      </button>
    </div>

    <!-- BODY -->
    <div class="p-6 sm:p-8 md:p-8 overflow-y-auto">

      <div id="tourSuccess"
           class="hidden mb-6 rounded-md border text-green-800 px-4 py-3 text-md text-center">
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 md:gap-3">

        <div>
          <label class="text-sm">Name</label>
          <input id="tour_name" class="modal-input w-full">
          <p id="err_name" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <div>
          <label class="text-sm">Email</label>
          <input id="tour_email" class="modal-input w-full">
          <p id="err_email" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <div>
          <label class="text-sm">Mobile Number</label>
          <input id="tour_phone" class="modal-input w-full">
          <p id="err_phone" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <div>
          <label class="text-sm">Location</label>
          <select id="tour_city" class="modal-input w-full">
            <option value="">Select Location</option>
            <?php foreach ($footerCities as $city): ?>
              <option value="<?= esc($city->id) ?>">
                <?= esc($city->cityname) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <p id="err_city" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <div>
          <label class="text-sm">Select Date</label>
          <input type="date" id="tour_date" class="modal-input w-full">
          <p id="err_date" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <div>
          <label class="text-sm">Select Time</label>
          <select id="tour_time" class="modal-input w-full">
            <option value="">Select Time</option>
            <option value="10:00-10:30">10:00 – 10:30</option>
            <option value="10:30-11:00">10:30 – 11:00</option>
            <option value="11:00-11:30">11:00 – 11:30</option>
            <option value="11:30-12:00">11:30 – 12:00</option>
          </select>
          <p id="err_time" class="text-red-500 text-xs mt-1 hidden"></p>
        </div>

        <input type="hidden" id="tour_hostel">

        <div class="md:col-span-2 text-center mt-6">
          <button onclick="submitTourForm()"
            class="bg-white text-black px-12 py-3 rounded font-bold
                   hover:bg-black hover:text-white
                   border border-white transition">
            Submit
          </button>
        </div>

      </div>
    </div>
  </div>
</div>




</footer>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
function showEqError(id, msg) {
  const el = document.getElementById(id);
  el.innerText = msg;
  el.classList.remove('hidden');
}

function clearEqErrors() {
  document.querySelectorAll('[id^="err_eq_"]').forEach(el => {
    el.innerText = '';
    el.classList.add('hidden');
  });
}

function showEqSuccess(msg) {
  const box = document.getElementById('enquirySuccess');
  box.innerText = msg;
  box.classList.remove('hidden');

  setTimeout(() => {
    box.classList.add('hidden');
    box.innerText = '';
  }, 6000);
}

function submitEnquiry() {

  clearEqErrors();
  document.getElementById('enquirySuccess').classList.add('hidden');

  const payload = {
    name: eq_name.value.trim(),
    email: eq_email.value.trim(),
    phone: eq_phone.value.trim(),
    message: eq_message.value.trim()
  };

  let valid = true;

  if (!payload.name) {
    showEqError('err_eq_name', 'Name is required');
    valid = false;
  }

  if (!payload.email || !payload.email.includes('@')) {
    showEqError('err_eq_email', 'Valid email is required');
    valid = false;
  }

  if (!payload.phone || payload.phone.length !== 10) {
    showEqError('err_eq_phone', 'Phone must be 10 digits');
    valid = false;
  }

  if (!payload.message) {
    showEqError('err_eq_message', 'Message is required');
    valid = false;
  }

  if (!valid) return;

  fetch("<?= base_url('save-enquiry') ?>", {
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
        showEqError('err_eq_' + key, res.errors[key]);
      });
      return;
    }

    showEqSuccess(res.message);

    // reset form
    ['eq_name','eq_email','eq_phone','eq_message']
      .forEach(id => document.getElementById(id).value = '');
  });
}

function openEnquiry() {
  document.body.classList.add('overflow-hidden');
  enquiryModal.classList.remove('hidden');
  enquiryOverlay.classList.remove('hidden');
}

function closeEnquiry() {
  document.body.classList.remove('overflow-hidden');
  enquiryModal.classList.add('hidden');
  enquiryOverlay.classList.add('hidden');
}
</script>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
  new Swiper('.presenceSwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,                 // 🔁 infinite loop
    speed: 900,                 // smooth slide speed

    autoplay: {
      delay: 3000,              // ⏱ auto slide every 3s
      disableOnInteraction: false, // keep auto sliding after arrow click
      pauseOnMouseEnter: true,  // pause on hover (premium feel)
    },

    navigation: {
      nextEl: '.presence-next',
      prevEl: '.presence-prev',
    },

    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 4 }
    }
  });
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('mobile-menu-btn');
  const menu = document.getElementById('mobile-menu');
  const openIcon = document.getElementById('icon-open');
  const closeIcon = document.getElementById('icon-close');

  if (!btn || !menu) return;

  btn.addEventListener('click', () => {
    const isOpen = menu.classList.contains('opacity-100');

    if (isOpen) {
      // CLOSE
      menu.classList.remove('opacity-100', 'translate-y-0', 'pointer-events-auto');
      menu.classList.add('opacity-0', '-translate-y-5', 'pointer-events-none');
    } else {
      // OPEN
      menu.classList.remove('opacity-0', '-translate-y-5', 'pointer-events-none');
      menu.classList.add('opacity-100', 'translate-y-0', 'pointer-events-auto');
    }

    openIcon.classList.toggle('hidden');
    closeIcon.classList.toggle('hidden');
  });
});
</script>
<script>
function openTour(el) {
  const hostelName = el.getAttribute('data-hostel');

  document.getElementById('tour_hostel').value = hostelName;

  document.body.classList.add('overflow-hidden');
  document.getElementById('tourModal').classList.remove('hidden');
  document.getElementById('tourOverlay').classList.remove('hidden');
}

function closeTour() {
  document.body.classList.remove('overflow-hidden');
  document.getElementById('tourModal').classList.add('hidden');
  document.getElementById('tourOverlay').classList.add('hidden');

  document.getElementById('tour_hostel').value = '';
}
</script>

<script>
function showError(id, msg) {
  const el = document.getElementById(id);
  if (!el) return;
  el.innerText = msg;
  el.classList.remove('hidden');
}

function clearErrors() {
  document.querySelectorAll('[id^="err_"]').forEach(el => {
    el.innerText = '';
    el.classList.add('hidden');
  });
}

// ✅ SUCCESS HANDLER (auto hide after 6s)
function showSuccess(message) {
  const box = document.getElementById('tourSuccess');
  if (!box) return;

  box.innerText = message;
  box.classList.remove('hidden');

  setTimeout(() => {
    box.classList.add('hidden');
    box.innerText = '';
  }, 5000); // ⏱ 6 seconds
}

function submitTourForm() {

  clearErrors();
  document.getElementById('tourSuccess').classList.add('hidden');

  const payload = {
    type: 'hostelPage',
    name: tour_name.value.trim(),
    email: tour_email.value.trim(),
    phone: tour_phone.value.trim(),
    city: tour_city.value,
    visitdate: tour_date.value,
    visittime: tour_time.value,
    hostel: tour_hostel.value
  };

  // ---------- CLIENT SIDE VALIDATION ----------
  let valid = true;

  if (!payload.name) {
    showError('err_name', 'Name is required');
    valid = false;
  }

  if (!payload.email || !payload.email.includes('@')) {
    showError('err_email', 'Valid email is required');
    valid = false;
  }

  if (!payload.phone || payload.phone.length !== 10) {
    showError('err_phone', 'Mobile number must be 10 digits');
    valid = false;
  }

  if (!payload.city) {
    showError('err_city', 'Please select location');
    valid = false;
  }

  if (!payload.visitdate) {
    showError('err_date', 'Please select date');
    valid = false;
  }

  if (!payload.visittime) {
    showError('err_time', 'Please select time');
    valid = false;
  }

  if (!valid) return;

  // ---------- AJAX SUBMIT ----------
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

    // ❌ SERVER VALIDATION ERRORS
    if (res.status === 'error') {
      Object.keys(res.errors).forEach(key => {
        showError('err_' + key, res.errors[key]);
      });
      return;
    }

    // ✅ SUCCESS
    showSuccess(res.message);

    // RESET FORM
    ['tour_name','tour_email','tour_phone','tour_city','tour_date','tour_time']
      .forEach(id => document.getElementById(id).value = '');
  });
}


</script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const progressWrap = document.querySelector('.progress-wrap');
    const progressPath = document.querySelector('.progress-circle path');
    const pathLength = progressPath.getTotalLength();

    // setup path
    progressPath.style.strokeDasharray = pathLength;
    progressPath.style.strokeDashoffset = pathLength;

    const updateProgress = () => {
        const scroll = window.scrollY;
        const height = document.documentElement.scrollHeight - window.innerHeight;
        const progress = pathLength - (scroll * pathLength / height);

        progressPath.style.strokeDashoffset = progress;

        if (scroll > 200) {
            progressWrap.classList.add('active-progress');
        } else {
            progressWrap.classList.remove('active-progress');
        }
    };

    updateProgress();
    window.addEventListener('scroll', updateProgress);

    // click → scroll to top
    progressWrap.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

});
</script>
<script>




new Swiper('.locationsSwiper', {
    slidesPerView: 1,
    spaceBetween: 24,
    loop: true,                 // 🔁 infinite loop
    speed: 900,                 // smooth slide speed

    autoplay: {
      delay: 3000,              // ⏱ auto slide every 3s
      disableOnInteraction: false, // keep auto sliding after arrow click
      pauseOnMouseEnter: true,  // pause on hover (premium feel)
    },

    navigation: {
      nextEl: '.presence-next',
      prevEl: '.presence-prev',
    },

    breakpoints: {
      640: { slidesPerView: 3 },
      1024: { slidesPerView: 5 }
    }
  });

</script>
<script>

new Swiper('.hostelSwiper', {
    slidesPerView: 1,
    spaceBetween: 35,
    loop: true,                 // 🔁 infinite loop
    speed: 900,                 // smooth slide speed

    autoplay: {
      delay: 3000,              // ⏱ auto slide every 3s
      disableOnInteraction: false, // keep auto sliding after arrow click
      pauseOnMouseEnter: true,  // pause on hover (premium feel)
    },

    navigation: {
      nextEl: '.presence-next',
      prevEl: '.presence-prev',
    },

    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }
    }
  });

  new Swiper('.institutionsSwiper', {
    slidesPerView: 1,
    spaceBetween: 35,
    loop: true,                 // 🔁 infinite loop
    speed: 900,                 // smooth slide speed

    autoplay: {
      delay: 3000,              // ⏱ auto slide every 3s
      disableOnInteraction: false, // keep auto sliding after arrow click
      pauseOnMouseEnter: true,  // pause on hover (premium feel)
    },

    navigation: {
      nextEl: '.presence-next',
      prevEl: '.presence-prev',
    },

    breakpoints: {
      640: { slidesPerView: 2 },
      1024: { slidesPerView: 3 }
    }
  });
</script>






















