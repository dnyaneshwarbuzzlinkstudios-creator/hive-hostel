<?php echo $this->include('hive-dubai/include/head.php'); ?>
<?php echo $this->include('hive-dubai/include/header.php'); ?>

<!-- Main Content Start -->
<main>

    <section
        id="home"
        class="hero-bg min-h-screen flex items-center text-white pt-32 md:pt-40 pb-10 md:pb-20 bg-[linear-gradient(to_bottom,rgba(0,0,0,1)_0%,rgba(0,0,0,1)_85%)">
        <div class="max-w-7xl mx-auto px-4 text-center">

            <!-- Badge -->


            <!-- Main Heading -->
            <h1 class="font-BioRhyme font-[700] uppercase text-[32px] md:text-[56px] 2xl:text-[62px] font-[400] leading-[1.1] tracking-wide">
                Redefining Student
                living in
                <span class="text-yellow-400">Dubai</span>
            </h1>

            <!-- Subheading -->
            <p class="text-[15px] md:text-lg font-[400] text-white pt-2 max-w-4xl mx-auto mb-12 leading-relaxed">
                Discover a new way of living with world-class amenities, secure locations, and a vibrant community.
            </p>
            <!-- Search Box -->
            <div class="mt-10 flex justify-center">
                <div class="w-full max-w-2xl">
                    <div class="relative">
                        <select
                            class="w-full bg-transparent border-[0.5px] border-[#FFFFFF] text-white px-5 py-2.5 pr-12 rounded-lg focus:outline-none appearance-none">
                            <option value="" disabled selected class="text-black">
                                Select Location
                            </option>
                            <option class="text-black">Dubai</option>
                            <option class="text-black">Abu Dhabi</option>
                            <option class="text-black">Doha</option>
                            <option class="text-black">Kuwait</option>
                            <option class="text-black">Bahrain</option>
                        </select>

                        <!-- Dropdown Icon -->
                        <span class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" stroke-width="1.5"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </div>
                </div>
            </div>

            <!-- CTA Buttons -->


            <!-- Features -->



            <!-- Scroll Indicator -->

        </div>
    </section>

    <section class="py-12 md:py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Section Heading -->
            <h2 class="font-BioRhyme font-[700] uppercase text-[28px] md:text-[35px] mb-8">
                Our Locations
            </h2>

            <!-- Swiper -->
            <div class="swiper locationsSwiper">
                <div class="swiper-wrapper">

                    <!-- Card -->
                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl shadow-[0_0_20px_rgba(0,0,0,0.1)] p-4 text-center">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                class="rounded-lg w-full h-48 object-cover mb-4">
                            <span class="block text-[10px] md:text-[14px] uppercase text-[#FFD500] font-[700]">
                                India
                            </span>
                            <h3 class="text-[18px] md:text-[20px] mt-1">Mumbai</h3>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl shadow-[0_0_20px_rgba(0,0,0,0.1)] p-4 text-center">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                class="rounded-lg w-full h-48 object-cover mb-4">
                            <span class="block text-[10px] md:text-[14px] uppercase text-[#FFD500] font-[700]">
                                UAE
                            </span>
                            <h3 class="text-[18px] md:text-[20px] mt-1">Dubai</h3>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl shadow-[0_0_20px_rgba(0,0,0,0.1)] p-4 text-center">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                class="rounded-lg w-full h-48 object-cover mb-4">
                            <span class="block text-[10px] md:text-[14px] uppercase text-[#FFD500] font-[700]">
                                Saudi Arabia
                            </span>
                            <h3 class="text-[18px] md:text-[20px] mt-1">Jeddah</h3>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl shadow-[0_0_20px_rgba(0,0,0,0.1)] p-4 text-center">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                class="rounded-lg w-full h-48 object-cover mb-4">
                            <span class="block text-[10px] md:text-[14px] uppercase text-[#FFD500] font-[700]">
                                Saudi Arabia
                            </span>
                            <h3 class="text-[18px] md:text-[20px] mt-1">Riyadh</h3>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-xl shadow-[0_0_20px_rgba(0,0,0,0.1)] p-4 text-center">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                class="rounded-lg w-full h-48 object-cover mb-4">
                            <span class="block text-[10px] md:text-[14px] uppercase text-[#FFD500] font-[700]">
                                Qatar
                            </span>
                            <h3 class="text-[18px] md:text-[20px] mt-1">Doha</h3>
                        </div>
                    </div>

                </div>

                <!-- Pagination -->
                <div class="swiper-pagination mt-8"></div>
            </div>
        </div>
    </section>

    <section class="bg-black py-12 md:py-16 ">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Heading -->
            <div class="mb-14">
                <h2 class="font-BioRhyme uppercase text-white text-[28px] md:text-[35px] mb-2">
                    Redefining Hostels Everywhere
                </h2>
                <p class="text-white text-[12px] md:text-[14px] max-w-4xl">
                    At Hive Hostels, you get more than just a roof over your head. Delicious Meals,
                    Fully-furnished Rooms, Wifi, Laundry, Game Zone – everything at budget-friendly prices.
                </p>
            </div>

            <!-- Swiper -->
            <div class="swiper hostelSwiper">
                <div class="swiper-wrapper">

                    <!-- SLIDE -->
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.25)]">
                            <!-- IMAGE -->
                            <div class="relative">
                                <img src="<?= base_url('images/1.jpg') ?>" class="w-full h-[240px] object-cover">

                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="bg-[#FFD700] text-black text-[12px] font-[600] px-3 py-1 rounded-full">FEATURED</span>
                                    <span class="bg-[#9234EB] text-white text-[12px] font-[600] px-3 py-1 rounded-full">MIXED</span>
                                </div>

                                <div class="absolute bottom-0 right-0 bg-black text-[#FFD700] text-[14px] font-[600] px-3 py-2 rounded-tl-xl">
                                    AED 3500 <span class="text-[#6B7280]">/ month</span>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="p-5">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-[20px] font-[500]">The Hive Riyadh Park</h3>
                                    <span class="bg-[#EBF9F1] text-[#28A745] text-[14px] font-[600] px-2 py-1 rounded-md">4.5 ★</span>
                                </div>

                                <p class="text-[14px] text-[#666] mt-1 flex items-center gap-1">
                                    <img src="<?= base_url('images/loc.png') ?>" class="w-4 h-4"> Al Nakheel, Riyadh
                                </p>

                                <div class="flex flex-wrap gap-4 text-[14px] text-[#666] mt-3">
                                    <span>📶 Wifi</span>
                                    <span>🏋️ Gym</span>
                                    <span>🛡️ Security</span>
                                    <span class="text-[#D97706]">+3 more</span>
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <span class="border px-4 py-1 rounded-full text-[12px]">SINGLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">DOUBLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">TRIPLE</span>
                                </div>

                                <div class="flex gap-3 mt-5">
                                    <a class="flex-1 text-center border border-black rounded-md py-2 font-[600]">View Details</a>
                                    <a class="flex-1 text-center bg-[#FFD700] rounded-md py-2 font-[600]">Book Now</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.25)]">
                            <!-- IMAGE -->
                            <div class="relative">
                                <img src="<?= base_url('images/1.jpg') ?>" class="w-full h-[240px] object-cover">

                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="bg-[#FFD700] text-black text-[12px] font-[600] px-3 py-1 rounded-full">FEATURED</span>
                                    <span class="bg-[#9234EB] text-white text-[12px] font-[600] px-3 py-1 rounded-full">MIXED</span>
                                </div>

                                <div class="absolute bottom-0 right-0 bg-black text-[#FFD700] text-[14px] font-[600] px-3 py-2 rounded-tl-xl">
                                    AED 3500 <span class="text-[#6B7280]">/ month</span>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="p-5">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-[20px] font-[500]">The Hive Riyadh Park</h3>
                                    <span class="bg-[#EBF9F1] text-[#28A745] text-[14px] font-[600] px-2 py-1 rounded-md">4.5 ★</span>
                                </div>

                                <p class="text-[14px] text-[#666] mt-1 flex items-center gap-1">
                                    <img src="<?= base_url('images/loc.png') ?>" class="w-4 h-4"> Al Nakheel, Riyadh
                                </p>

                                <div class="flex flex-wrap gap-4 text-[14px] text-[#666] mt-3">
                                    <span>📶 Wifi</span>
                                    <span>🏋️ Gym</span>
                                    <span>🛡️ Security</span>
                                    <span class="text-[#D97706]">+3 more</span>
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <span class="border px-4 py-1 rounded-full text-[12px]">SINGLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">DOUBLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">TRIPLE</span>
                                </div>

                                <div class="flex gap-3 mt-5">
                                    <a class="flex-1 text-center border border-black rounded-md py-2 font-[600]">View Details</a>
                                    <a class="flex-1 text-center bg-[#FFD700] rounded-md py-2 font-[600]">Book Now</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.25)]">
                            <!-- IMAGE -->
                            <div class="relative">
                                <img src="<?= base_url('images/1.jpg') ?>" class="w-full h-[240px] object-cover">

                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="bg-[#FFD700] text-black text-[12px] font-[600] px-3 py-1 rounded-full">FEATURED</span>
                                    <span class="bg-[#9234EB] text-white text-[12px] font-[600] px-3 py-1 rounded-full">MIXED</span>
                                </div>

                                <div class="absolute bottom-0 right-0 bg-black text-[#FFD700] text-[14px] font-[600] px-3 py-2 rounded-tl-xl">
                                    AED 3500 <span class="text-[#6B7280]">/ month</span>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="p-5">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-[20px] font-[500]">The Hive Riyadh Park</h3>
                                    <span class="bg-[#EBF9F1] text-[#28A745] text-[14px] font-[600] px-2 py-1 rounded-md">4.5 ★</span>
                                </div>

                                <p class="text-[14px] text-[#666] mt-1 flex items-center gap-1">
                                    <img src="<?= base_url('images/loc.png') ?>" class="w-4 h-4"> Al Nakheel, Riyadh
                                </p>

                                <div class="flex flex-wrap gap-4 text-[14px] text-[#666] mt-3">
                                    <span>📶 Wifi</span>
                                    <span>🏋️ Gym</span>
                                    <span>🛡️ Security</span>
                                    <span class="text-[#D97706]">+3 more</span>
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <span class="border px-4 py-1 rounded-full text-[12px]">SINGLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">DOUBLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">TRIPLE</span>
                                </div>

                                <div class="flex gap-3 mt-5">
                                    <a class="flex-1 text-center border border-black rounded-md py-2 font-[600]">View Details</a>
                                    <a class="flex-1 text-center bg-[#FFD700] rounded-md py-2 font-[600]">Book Now</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.25)]">
                            <!-- IMAGE -->
                            <div class="relative">
                                <img src="<?= base_url('images/1.jpg') ?>" class="w-full h-[240px] object-cover">

                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="bg-[#FFD700] text-black text-[12px] font-[600] px-3 py-1 rounded-full">FEATURED</span>
                                    <span class="bg-[#9234EB] text-white text-[12px] font-[600] px-3 py-1 rounded-full">MIXED</span>
                                </div>

                                <div class="absolute bottom-0 right-0 bg-black text-[#FFD700] text-[14px] font-[600] px-3 py-2 rounded-tl-xl">
                                    AED 3500 <span class="text-[#6B7280]">/ month</span>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="p-5">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-[20px] font-[500]">The Hive Riyadh Park</h3>
                                    <span class="bg-[#EBF9F1] text-[#28A745] text-[14px] font-[600] px-2 py-1 rounded-md">4.5 ★</span>
                                </div>

                                <p class="text-[14px] text-[#666] mt-1 flex items-center gap-1">
                                    <img src="<?= base_url('images/loc.png') ?>" class="w-4 h-4"> Al Nakheel, Riyadh
                                </p>

                                <div class="flex flex-wrap gap-4 text-[14px] text-[#666] mt-3">
                                    <span>📶 Wifi</span>
                                    <span>🏋️ Gym</span>
                                    <span>🛡️ Security</span>
                                    <span class="text-[#D97706]">+3 more</span>
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <span class="border px-4 py-1 rounded-full text-[12px]">SINGLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">DOUBLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">TRIPLE</span>
                                </div>

                                <div class="flex gap-3 mt-5">
                                    <a class="flex-1 text-center border border-black rounded-md py-2 font-[600]">View Details</a>
                                    <a class="flex-1 text-center bg-[#FFD700] rounded-md py-2 font-[600]">Book Now</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl overflow-hidden shadow-[0_0_30px_rgba(0,0,0,0.25)]">
                            <!-- IMAGE -->
                            <div class="relative">
                                <img src="<?= base_url('images/1.jpg') ?>" class="w-full h-[240px] object-cover">

                                <div class="absolute top-3 left-3 flex gap-2">
                                    <span class="bg-[#FFD700] text-black text-[12px] font-[600] px-3 py-1 rounded-full">FEATURED</span>
                                    <span class="bg-[#9234EB] text-white text-[12px] font-[600] px-3 py-1 rounded-full">MIXED</span>
                                </div>

                                <div class="absolute bottom-0 right-0 bg-black text-[#FFD700] text-[14px] font-[600] px-3 py-2 rounded-tl-xl">
                                    AED 3500 <span class="text-[#6B7280]">/ month</span>
                                </div>
                            </div>

                            <!-- CONTENT -->
                            <div class="p-5">
                                <div class="flex justify-between items-start">
                                    <h3 class="text-[20px] font-[500]">The Hive Riyadh Park</h3>
                                    <span class="bg-[#EBF9F1] text-[#28A745] text-[14px] font-[600] px-2 py-1 rounded-md">4.5 ★</span>
                                </div>

                                <p class="text-[14px] text-[#666] mt-1 flex items-center gap-1">
                                    <img src="<?= base_url('images/loc.png') ?>" class="w-4 h-4"> Al Nakheel, Riyadh
                                </p>

                                <div class="flex flex-wrap gap-4 text-[14px] text-[#666] mt-3">
                                    <span>📶 Wifi</span>
                                    <span>🏋️ Gym</span>
                                    <span>🛡️ Security</span>
                                    <span class="text-[#D97706]">+3 more</span>
                                </div>

                                <div class="flex gap-2 mt-4">
                                    <span class="border px-4 py-1 rounded-full text-[12px]">SINGLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">DOUBLE</span>
                                    <span class="border px-4 py-1 rounded-full text-[12px]">TRIPLE</span>
                                </div>

                                <div class="flex gap-3 mt-5">
                                    <a class="flex-1 text-center border border-black rounded-md py-2 font-[600]">View Details</a>
                                    <a class="flex-1 text-center bg-[#FFD700] rounded-md py-2 font-[600]">Book Now</a>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- 👉 DUPLICATE swiper-slide blocks for more cards -->

                </div>

                <!-- Pagination -->
                <div class="swiper-pagination mt-10"></div>
            </div>

        </div>
    </section>


    <section class="bg-white py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4">

            <!-- Header -->
                <!-- Header -->
                <div class="mb-4 md:mb-10">

                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

                        <!-- LEFT CONTENT (WIDTH CONTROLLED) -->
                        <div class="md:max-w-[75%]">
                            <h2 class="font-BioRhyme uppercase font-[700] text-black text-[28px] md:text-[35px] mb-1">
                                Institutions
                            </h2>

                            <p class="text-[#6B7280] text-[12px] md:text-[14px]">
                                Who said you can’t find an incredible hostel near your institute?
                                Just look for the Hive Hostels, and you’ll spot us.
                                PS: No more walking the literal extra mile to your college
                            </p>
                        </div>

                        <!-- RIGHT ACTION -->
                        <div class="shrink-0 hidden md:flex">
                            <a href="#"
                                class="flex items-center gap-1 text-[16px] md:text-[18px] font-[700] text-black hover:underline">
                                View All
                                <img src="<?= base_url('dubai/arrow.png') ?>" class="w-4 h-4">
                            </a>
                        </div>
                    </div>

                    <!-- MOBILE VIEW ALL -->
                    <div class="flex justify-end mt-3 md:hidden">
                        <a href="#"
                            class="flex items-center gap-1 text-[14px] font-[700] text-black hover:underline">
                            View All
                            <img src="<?= base_url('dubai/arrow.png') ?>" class="w-4 h-4">
                        </a>
                    </div>

                </div>



            <div class="swiper institutionsSwiper px-0 p-4">
                <div class="swiper-wrapper">

                    <!-- CARD -->
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl p-4 shadow-[0_0_20px_rgba(0,0,0,0.1)]">
                            <img src="<?= base_url('dubai/2.png') ?>"
                                class="w-full h-[190px] md:h-[230px] object-cover rounded-xl mb-4">
                            <p class="text-center text-[18px] md:text-[20px] text-black">
                                NMIMS, Mumbai
                            </p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl p-4 shadow-[0_0_20px_rgba(0,0,0,0.1)]">
                            <img src="<?= base_url('dubai/1.png') ?>"
                                class="w-full h-[190px] md:h-[230px] object-cover rounded-xl mb-4">
                            <p class="text-center text-[18px] md:text-[20px] text-black">
                                Mithibai College, Mumbai
                            </p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl p-4 shadow-[0_0_20px_rgba(0,0,0,0.1)]">
                            <img src="<?= base_url('dubai/3.png') ?>"
                                class="w-full h-[190px] md:h-[230px] object-cover rounded-xl mb-4">
                            <p class="text-center text-[18px] md:text-[20px] text-black">
                                Khalifa University, Abu Dhabi
                            </p>
                        </div>
                    </div>

                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl p-4 shadow-[0_0_20px_rgba(0,0,0,0.1)]">
                            <img src="<?= base_url('dubai/2.png') ?>"
                                class="w-full h-[190px] md:h-[230px] object-cover rounded-xl mb-4">
                            <p class="text-center text-[18px] md:text-[20px] text-black">
                                King Saud University, Riyadh
                            </p>
                        </div>
                    </div>

                </div>

                <!-- Pagination -->
                <div class="swiper-pagination mt-8"></div>
            </div>

        </div>
    </section>

<!-- Live The Hive Life Section -->
<section class="bg-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div class="max-w-2xl">
                <h2 class="font-BioRhyme uppercase font-[700]  text-[28px] md:text-[35px] text-[#121212]">
                    LIVE THE HIVE LIFE
                </h2>

                <p class="text-[14px] md:text-[17px] font-[400] text-[#565F6C] mb-4">
                    Experience a vibrant, inclusive community built for modern students.
                    From curated events and collaborative spaces to smart conveniences
                    and 24/7 support, life at The Hive is designed for connection, comfort,
                    and growth.
                </p>
                <p class="text-[14px] md:text-[17px] font-[400] text-[#565F6C] mb-4">Every day brings new people, new experiences, and a lifestyle that feels uniquely yours.</p>

                <ul class="space-y-2 text-[14px] md:text-[17px] font-[400] text-[#565F6C] mb-6">
                    <li>• Events & Community</li>
                    <li>• Study Pods & Focus Lounges</li>
                    <li>• 24/7 Safety & Support</li>
                    <li>• Rooftop Hangouts & Social Zones</li>
                    <li>• Gigabit Wi-Fi & Smart Living</li>
                </ul>

                <a href="javascript:void(0)"
                   onclick="openEnquiry()"
                   class="inline-block bg-[#FFD700] text-[#3B3100] text-[12px] md:text-[14px]
                          font-[900] px-7 py-3 rounded-full hover:bg-yellow-500 transition">
                  Join the Community
                </a>

            </div>

            <!-- RIGHT IMAGE GRID -->
            <div class="grid grid-cols-2 gap-4">

                <!-- Tall Image -->
                <div class="row-span-2 rounded-2xl overflow-hidden h-[480px]">
                    <img src="<?= base_url('images/h1.png') ?>"
                         alt="Hive Community"
                         class="w-full h-full object-cover">
                </div>

                <!-- Top Right -->
                <div class="rounded-2xl overflow-hidden h-[232px]">
                    <img src="<?= base_url('images/h3.jpg') ?>"
                         alt="Hive Event"
                         class="w-full h-full object-cover">
                </div>

                <!-- Bottom Right -->
                <div class="rounded-2xl overflow-hidden h-[232px]">
                    <img src="<?= base_url('images/h2.jpg') ?>"
                         alt="Hive Rooftop"
                         class="w-full h-full object-cover">
                </div>

            </div>

        </div>
    </div>
</section>


<section class="bg-gradient-to-b from-[#F9FAFB] to-[#FFD700] py-6 md:py-8">
    <div class="max-w-7xl mx-auto px-4">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-0 text-center">

            <div>
                <p class="font-Montserrat text-[38px] md:text-[50px] font-[800] text-black mb-1">
                    30+
                </p>
                <p class="text-[14px] md:text-[16px] uppercase tracking-wide text-black">
                    Cities
                </p>
            </div>

            <div>
                <p class="font-Montserrat text-[38px] md:text-[50px] font-[800] text-black mb-1">
                    25k+
                </p>
                <p class="text-[14px] md:text-[16px] uppercase tracking-wide text-black">
                    Beds
                </p>
            </div>

            <div>
                <p class="font-Montserrat text-[38px] md:text-[50px] font-[800] text-black mb-1">
                    100+
                </p>
                <p class="text-[14px] md:text-[16px] uppercase tracking-wide text-black">
                    Hostels
                </p>
            </div>

            <div>
                <p class="font-Montserrat text-[38px] md:text-[50px] font-[800] text-black mb-1">
                    100k+
                </p>
                <p class="text-[14px] md:text-[16px] uppercase tracking-wide text-black">
                    Students Served
                </p>
            </div>

        </div>
    </div>
</section>




<section class="py-12 md:py-16 bg-white shadow-[0_40px_100px_10px_rgba(0,0,0,0.08)]">
    <div class="max-w-7xl mx-auto px-4 text-center">

        <!-- Heading -->
        <h2 class="font-BioRhyme font-[700] uppercase text-[22px] md:text-[32px] leading-tight">
            Choose your luxury stay from <br class="hidden md:block">
            the city of your choice
        </h2>

        <p class="text-[#6B7280] text-[12px] md:text-[14px] mt-2 mb-10 max-w-2xl mx-auto">
            Discover everything you need for a comfortable and enriched experience
        </p>

        <!-- Swiper -->
        <div class="swiper locationsSwiper px-0 p-4 overflow-hidden">
            <div class="swiper-wrapper">

                <!-- CARD -->
                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="bg-white rounded-xl shadow-[0_8px_25px_rgba(0,0,0,0.08)] p-3">
                        <div class="relative">
                            <img src="<?= base_url('images/1.jpg') ?>"
                                 class="rounded-lg w-full h-[170px] object-cover">

                            <!-- Badge -->
                            <span class="absolute top-2 left-2 bg-[#FFD700] text-black text-[11px] md:text-[12px] font-[600] px-2 py-1 rounded-full">
                                2 HOSTELS
                            </span>
                        </div>

                        <p class="mt-3 text-[#FFD700] text-[12px] md:text-[14px] uppercase font-[700]">
                            UAE
                        </p>
                        <h3 class="text-[18px] md:text-[20px]">
                            Abu Dhabi
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="swiper-pagination mt-8"></div>
        </div>
    </div>
</section>
       
<section class="bg-white py-12 md:py-16">
    <div class="max-w-7xl mx-auto px-4">

        <!-- Badge -->
        <div class="flex justify-center mb-4">
            <span class="inline-flex items-center gap-2 bg-[#FFD700] text-black text-[12px] font-[600] px-4 py-1 rounded-full">
                Testimonials
            </span>
        </div>

        <!-- Heading -->
        <h2 class="font-BioRhyme uppercase text-center text-[26px] md:text-[36px] font-[700] mb-12">
            Voices of the Hive
        </h2>

        <!-- Main Layout -->
        <div class="grid grid-cols-1 md:grid-cols-2 items-center gap-10">

            <!-- LEFT : DIRECT IMAGE -->
            <div class="flex justify-center md:justify-center">
                <img
                    src="<?= base_url('dubai/left.png') ?>"
                    alt="Testimonials collage"
                    class="w-[320px] md:w-[420px] h-auto"
                >
            </div>

            <!-- RIGHT : TESTIMONIAL CARD -->
            <div class="relative">

                <div class="bg-white rounded-3xl border border-[#E4E6E8] shadow-[0_0_30px_rgba(0,0,0,0.08)] p-6 md:p-8 max-w-md mx-auto">

                    <h3 class="font-[700] text-[18px] md:text-[20px] mb-3">
                        The best booking system
                    </h3>

                    <p class="text-[#050505] text-[13px] md:text-[14px] leading-relaxed mb-6">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
                        Ut enim ad minim veniam.
                    </p>

                    <!-- User -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <img
                                src="<?= base_url('dubai/icon.png') ?>"
                                class="w-12 h-12  rounded-full object-cover"
                            >
                            <div>
                                <p class="text-[14px] md:text-[16px] font-[700]">Sara Mohamed</p>
                                <p class="text-[12px] md:text-[13px] font-[500]">Jakarta</p>
                            </div>
                        </div>

                        <!-- Stars -->
                        <div class="flex gap-1">
                            <img src="<?= base_url('dubai/star.png') ?>" alt="star" class="w-4 h-4">
                            <img src="<?= base_url('dubai/star.png') ?>" alt="star" class="w-4 h-4">
                            <img src="<?= base_url('dubai/star.png') ?>" alt="star" class="w-4 h-4">
                            <img src="<?= base_url('dubai/star.png') ?>" alt="star" class="w-4 h-4">
                            <img src="<?= base_url('dubai/star.png') ?>" alt="star" class="w-4 h-4">
                        </div>

                    </div>
                </div>

                <!-- Navigation Arrows (Desktop) -->
                <!-- LEFT ARROW -->
            <button
                class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-[#F3F4F6] items-center justify-center">
                <img
                    src="<?= base_url('dubai/arrowR.png') ?>"
                    alt="Previous"
                    class="w-4 h-4"
                >
            </button>

            <!-- RIGHT ARROW -->
            <button
                class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-[#F3F4F6] items-center justify-center">
                <img
                    src="<?= base_url('dubai/arrowL.png') ?>"
                    alt="Next"
                    class="w-4 h-4"
                >
            </button>


            </div>

        </div>
    </div>
</section>


</main>


<?php echo $this->include('hive-dubai/include/footer.php'); ?>



</body>

</html>