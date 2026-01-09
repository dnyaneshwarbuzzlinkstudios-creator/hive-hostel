<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
<title><?= seo_title(get_defined_vars()) ?></title>

<meta name="description" content="<?= seo_description(get_defined_vars()) ?>">

<meta name="keywords" content="<?= seo_keywords(get_defined_vars()) ?>">
    <!-- <link rel="stylesheet" href="<?= base_url('css/tailwind.css') ?>"> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="apple-touch-icon" sizes="180x180"
          href="<?= base_url('images/apple-touch-icon.png') ?>">
    
    <link rel="icon" type="image/png" sizes="32x32"
          href="<?= base_url('images/favicon-32x32.png') ?>">
    
    <link rel="icon" type="image/png" sizes="16x16"
          href="<?= base_url('images/favicon-16x16.png') ?>">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    
    <style>
     
      @font-face {
          font-family: 'Century751SeBdBT';
          src: url('<?= base_url("font/tt1182m.ttf") ?>') format('truetype');
          font-weight: 400;
          font-style: normal;
      }
      @font-face {
          font-family: 'interFT';
          src: url('<?= base_url("font/interregular.ttf") ?>') format('truetype');
          font-weight: 400;
          font-style: normal;
      }
      
      .font-century {
          font-family: 'Century751SeBdBT', sans-serif;
      }
      .font-inter {
          font-family: 'interFT', sans-serif;
      }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .header-scrolled {
            background: rgba(0, 0, 0, 0.85);
        }

        body {
            font-family: 'interFT', sans-serif;
            overflow-x: hidden;
        }
        
       
        
        .hero-bg {
            background:
                linear-gradient(to bottom, rgb(0 0 0 / 0%), rgb(0 0 0 / 85%)), url('<?= base_url('images/banner.jpg') ?>') center / cover no-repeat;
        }

        
        .gradient-gold {
            background: linear-gradient(90deg, rgba(255, 215, 0, 0.5) 0%, rgba(255, 215, 0, 0.3) 100%);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #ffd700;
            border-radius: 5px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #ffed4e;
        }
        .progress-wrap {
    position: fixed;
    right: 20px;
    bottom: 20px;
    width: 55px;
    height: 55px;
    background: #000;
    border-radius: 50%;
    z-index: 1000;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.progress-wrap.active-progress {
    opacity: 1;
    visibility: visible;
}

.progress-circle path {
    fill: none;
    stroke: #fff;
    stroke-width: 4;
    transition: stroke-dashoffset 0.1s linear;
}


.scroll-top-arrow {
    position: absolute;
    width: 14px;
    height: 14px;
}

.scroll-top-arrow::before,
.scroll-top-arrow::after {
    content: '';
    position: absolute;
    width: 10px;
    height: 10px;
    border-left: 2px solid #fff;
    border-top: 2px solid #fff;
    transform: rotate(45deg);
    left: 50%;
    transform-origin: center;
}

/* top arrow */
.scroll-top-arrow::before {
    transform: translateX(-50%) rotate(45deg);
}

/* bottom arrow */
.scroll-top-arrow::after {
    top: 10px;
    transform: translateX(-50%) rotate(45deg);
}
    </style>
    
    <?php if (isset($extra_css)): ?>
        <?= $extra_css ?>
    <?php endif; ?>
</head>
<body class="bg-white">
    <div class="progress-wrap cursor-pointer">
    <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <!-- progress circle -->
        <path
            d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
        />
    </svg>

    <!-- arrow icon -->
    <span class="scroll-top-arrow"></span>
</div>

<?php
$currentPath = trim(parse_url(current_url(), PHP_URL_PATH), '/');

function menuActive($path)
{
    global $currentPath;

    // Exact match OR child page match
    if ($path === '') {
        return $currentPath === ''
            ? 'text-[#FFD700]'
            : 'hover:text-[#FFD700]';
    }

    return (strpos($currentPath, trim($path, '/')) === 0)
        ? 'text-[#FFD700] '
        : 'hover:text-[#FFD700]';
}

?>

   
    <!-- Header -->
    <header id="site-header"
  class="bg-black  fixed top-0 left-0 right-0 z-50">
<!-- MOBILE NAV MENU -->
<div id="mobile-menu"
class="lg:hidden fixed top-20 left-0 w-full bg-black z-50
       transform -translate-y-5 opacity-0 pointer-events-none
       transition-all duration-300 ease-out"
>



  <nav class="flex flex-col items-center gap-4 py-6 text-white text-[16px]">

  <a href="<?= base_url() ?>" class="<?= menuActive('') ?> text-[#FFD700]">Home</a>

<a href="<?= base_url('about') ?>" class="<?= menuActive('about') ?>">
    About Us
</a>

<a href="<?= base_url('hostel') ?>" class="<?= menuActive('hostel') ?>">
    Hostels
</a>

<a href="<?= base_url('institute') ?>" class="<?= menuActive('institute') ?>">
    Top Institutes
</a>

<a href="javascript:void(0)"
   onclick="openEnquiry()"
   class="<?= menuActive('contact') ?>">
    Contact Us
</a>


    <!-- Phone -->
    <span class="flex items-center gap-2 px-4 py-2 rounded-full
                 bg-white/10 border border-white/10 text-sm mt-4">
      <img src="<?= base_url('images/phone.png') ?>" class="w-4 h-4">
      +971-585-550-170
    </span>

    <!-- Book Now -->
    <a href="<?= base_url('hostel') ?>"
       class="text-[14px] bg-[#FFD700] text-black px-6 py-3 rounded-full font-semibold mt-2">
      Book Now
    </a>

  </nav>
</div>

  <div class="max-w-7xl mx-auto px-6 lg:px-10">
    <div class="relative flex items-center h-20 md:h-24">

      <!-- LOGO (LEFT) -->
      <a href="<?= base_url() ?>" class="flex items-center gap-2">
        <img src="<?= base_url('images/logo.png') ?>"
             alt="The Hive Hostels"
             class="relative h-12 object-contain">
      </a>

      <!-- CENTER NAV (TRUE CENTER) -->
      <nav
  class="text-[17px] lg:text-[17px] hidden lg:flex absolute left-1/2 -translate-x-1/2
         items-center gap-8 text-sm text-white pe-10">

  <a href="<?= base_url() ?>" class="<?= menuActive('') ?> text-[#FFD700]">
    Home
  </a>

  <a href="<?= base_url('about') ?>" class="<?= menuActive('about') ?>">
    About Us
  </a>

  <a href="<?= base_url('hostel') ?>" class="<?= menuActive('hostel') ?>">
    Hostels
  </a>

  <a href="<?= base_url('institute') ?>" class="<?= menuActive('institute') ?>">
    Top Institutes
  </a>

 <a href="javascript:void(0)"
   onclick="openEnquiry()"
   class="<?= menuActive('contact') ?>">
    Contact Us
</a>


</nav>


        <!-- RIGHT ACTIONS -->
        <div class="ml-auto hidden lg:flex items-center gap-4">

        <!-- PHONE PILL -->
        <span
        class="flex items-center gap-2 px-4 py-2 rounded-full
                bg-white/10 text-white text-[15px]  lg:text-[16px] border border-white/10">

        <img
            src="<?= base_url('images/phone.png') ?>"
            alt="Phone"
            class="w-4 h-4">

        +971-585-550-170
        </span>


        <!-- BOOK NOW -->
        <a href="<?= base_url('hostel') ?>"
        class="bg-[#FFD700] text-black px-6 py-2 rounded-full
        text-[15px] lg:text-[16px] font-semibold hover:bg-yellow-500 transition">
          Book Now
        </a>
      </div>

      <!-- MOBILE MENU -->
      <button id="mobile-menu-btn" class="lg:hidden ml-auto text-white p-2">
  <!-- OPEN ☰ -->
  <svg id="icon-open"
       class="w-6 h-6"
       fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M4 6h16M4 12h16M4 18h16"/>
  </svg>

  <!-- CLOSE ❌ -->
  <svg id="icon-close"
       class="w-6 h-6 hidden"
       fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M6 18L18 6M6 6l12 12"/>
  </svg>
</button>



    </div>
  </div>
</header>

    
    <!-- Main Content Start -->
    <main>
