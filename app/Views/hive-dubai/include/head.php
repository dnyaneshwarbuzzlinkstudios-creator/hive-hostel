<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
<title><?= seo_title(get_defined_vars()) ?></title>

<meta name="description" content="<?= seo_description(get_defined_vars()) ?>">

<meta name="keywords" content="<?= seo_keywords(get_defined_vars()) ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
       <link rel="apple-touch-icon" sizes="180x180"
          href="<?= base_url('images/apple-touch-icon.png') ?>">
    
    <link rel="icon" type="image/png" sizes="32x32"
          href="<?= base_url('images/favicon-32x32.png') ?>">
    
    <link rel="icon" type="image/png" sizes="16x16"
          href="<?= base_url('images/favicon-16x16.png') ?>">
    <style>
     
      @font-face {
          font-family: 'BioRhymeExpanded';
          src: url('<?= base_url("font/BioRhymeExpanded-Regular.ttf") ?>') format('truetype');
          font-weight: 400;
          font-style: normal;
      }
      @font-face {
          font-family: 'Montserrat';
          src: url('<?= base_url("font/Montserrat-Regular.ttf") ?>') format('truetype');
          font-weight: 400;
          font-style: normal;
      }
      @font-face {
          font-family: 'interFT';
          src: url('<?= base_url("font/interregular.ttf") ?>') format('truetype');
          font-weight: 400;
          font-style: normal;
      }
      .font-Montserrat {
          font-family: 'Montserrat', sans-serif;
      }
      .font-BioRhyme {
          font-family: 'BioRhymeExpanded', sans-serif;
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
        .about-hero-bg {
            background:
            linear-gradient(to bottom, rgb(0 0 0 / 60%), rgb(0 0 0 / 85%)), 
            url(<?= base_url('images/aboutbanner.png') ?>) center / cover no-repeat;
        }
        .locationsSwiper {
    overflow: visible;
}

.locationsSwiper .swiper-wrapper {
    overflow: visible;
}

.locationsSwiper .swiper-slide {
    overflow: visible;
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

        /* Gallery hover effects */
        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
        }

        .gallery-item img {
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 20px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }
        /* Native select dropdown options */
        select option {
            color: #000;
            background-color: #fff;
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