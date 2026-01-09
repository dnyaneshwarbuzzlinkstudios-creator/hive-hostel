<?php



if (!function_exists('menuActive')) {

    function menuActive(string $path = '')
    {
        $uri = service('uri');

        // First URL segment (after base URL)
        $segment1 = $uri->getSegment(1) ?? '';

        // Home
        if ($path === '') {
            return ($segment1 === '')
                ? 'text-[#FFD700]'
                : 'hover:text-[#FFD700]';
        }

        // Match main segment
        if ($segment1 === trim($path, '/')) {
            return 'text-[#FFD700]';
        }

        return 'hover:text-[#FFD700]';
    }
}


?>
<header class="fixed top-4 md:top-8 left-0 right-0 z-50">

  <!-- Rounded Header Bar -->
  <div class="w-full max-w-7xl mx-auto lg:mx-20 xl:mx-auto 2xl:max-w-[1100px]
              bg-[#121212] rounded-full px-6 border border-[#4D5765] shadow-lg">

    <div class="relative flex items-center h-[54px] md:h-[64px]">

      <!-- LOGO -->
      <a href="<?= base_url() ?>" class="flex items-center gap-2">
        <img src="<?= base_url('images/logo.png') ?>"
             alt="Hive Hostels"
             class="h-9 md:h-12 object-contain">
      </a>

      <!-- CENTER NAV (DESKTOP) -->
      <nav
        class="hidden lg:flex absolute left-1/2 -translate-x-1/2
               items-center gap-8 text-white text-[17px] font-medium pe-10">

        <a href="<?= base_url() ?>" class="<?= menuActive('') ?>">Home</a>
        <a href="<?= base_url('about') ?>" class="<?= menuActive('about') ?>">About Us</a>
        <a href="<?= base_url('hostel') ?>" class="<?= menuActive('hostel') ?>">Hostels</a>
        <a href="<?= base_url('institute') ?>" class="<?= menuActive('institute') ?>">Top Institutes</a>
        <a href="javascript:void(0)" onclick="openEnquiry()" class="<?= menuActive('contact') ?>">
          Contact Us
        </a>
      </nav>

      <!-- RIGHT ACTIONS (DESKTOP) -->
      <div class="ml-auto hidden lg:flex items-center gap-3">

        <!-- PHONE -->
        <span class="flex items-center gap-2
                     h-8 px-4 rounded-full
                     bg-black/60 text-white text-[14px]
                     border border-white/20">
          <img src="<?= base_url('images/phone.png') ?>" class="w-4 h-4">
          +971-585-550-170
        </span>

        <!-- BOOK NOW -->
        <a href="<?= base_url('hostel') ?>"
           class="h-8 px-5 flex items-center justify-center
                  rounded-full bg-[#FFD700] text-black
                  text-[14px] font-semibold hover:bg-[#FFC800] transition">
          Book Now
        </a>
      </div>

      <!-- MOBILE MENU BUTTON -->
     <button id="mobile-menu-btn" class="lg:hidden ml-auto text-white p-2">
  <!-- HAMBURGER -->
  <svg id="icon-open"
       class="w-6 h-6"
       fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16"/>
  </svg>

  <!-- CROSS -->
  <svg id="icon-close"
       class="w-6 h-6 hidden"
       fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M6 18L18 6M6 6l12 12"/>
  </svg>
</button>


    </div>
  </div>

  <!-- MOBILE NAV (SAME AS BELOW HEADER) -->
  <div id="mobile-menu"
       class="lg:hidden fixed  left-0 w-full bg-black z-40
              transform -translate-y-5 opacity-0 pointer-events-none
              transition-all duration-300 ease-out">

    <nav class="flex flex-col items-center gap-3 py-6 text-white text-[16px]">

      <a href="<?= base_url() ?>" class="<?= menuActive('') ?>">Home</a>
      <a href="<?= base_url('about') ?>" class="<?= menuActive('about') ?>">About Us</a>
      <a href="<?= base_url('hostel') ?>" class="<?= menuActive('hostel') ?>">Hostels</a>
      <a href="<?= base_url('institute') ?>" class="<?= menuActive('institute') ?>">Top Institutes</a>
      <a href="javascript:void(0)" onclick="openEnquiry()" class="<?= menuActive('contact') ?>">
        Contact Us
      </a>

      <!-- PHONE -->
      <span class="flex items-center gap-2 px-4 py-2 rounded-full
                   bg-white/10 border border-white/10 text-sm mt-4">
        <img src="<?= base_url('images/phone.png') ?>" class="w-4 h-4">
        +971-585-550-170
      </span>

      <!-- BOOK NOW -->
      <a href="<?= base_url('hostel') ?>"
         class="text-[14px] bg-[#FFD700] text-black px-6 py-3
                rounded-full font-semibold mt-2">
        Book Now
      </a>

    </nav>
  </div>

</header>

<script>
  const btn = document.getElementById('mobile-menu-btn');
  const menu = document.getElementById('mobile-menu');
  const openIcon = document.getElementById('icon-open');
  const closeIcon = document.getElementById('icon-close');

  let isOpen = false;

  btn.addEventListener('click', () => {
    isOpen = !isOpen;

    if (isOpen) {
      // OPEN
      menu.classList.remove('opacity-0', '-translate-y-5', 'pointer-events-none');

      openIcon.style.display = 'none';
      closeIcon.style.display = 'block';
    } else {
      // CLOSE
      menu.classList.add('opacity-0', '-translate-y-5', 'pointer-events-none');

      openIcon.style.display = 'block';
      closeIcon.style.display = 'none';
    }
  });
</script>

