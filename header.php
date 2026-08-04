<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Genius Bharat Power Engineer</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="icon" href="assets/img/logo-icon.png" sizes="32x32" />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500&family=Montserrat:wght@500;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <!-- Include Swiper CSS (Add to <head> if not already present) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="assets/css/style.css">

</head>

<body class="bg-brand-dark text-white font-sans antialiased min-h-screen flex flex-col relative overflow-x-hidden">

    <!-- Scroll to Top Button -->
    <button id="scrollToTopBtn"
        class="fixed bottom-8 right-8 w-12 h-12 bg-brand-red text-white rounded-full shadow-[0_4px_15px_rgba(229,25,33,0.4)] flex items-center justify-center z-50 opacity-0 invisible transition-all duration-300 hover:bg-[#c2141a] hover:-translate-y-1 focus:outline-none"
        aria-label="Scroll to top">
        <i class="ph-bold ph-arrow-up text-xl"></i>
    </button>


    <!-- Header Section -->
    <header class="w-full bg-white shadow-md py-0 px-4 md:px-6 lg:px-10 xl:px-16 flex items-center justify-between z-50 sticky top-0 transition-all duration-300">

        <!-- Logo -->
        <a href="index.php" class="flex items-center gap-3 py-4">
            <img src="assets/img/logo.png" alt="Logo" class="w-36 xl:w-44 object-contain">
        </a>

        <!-- Desktop Nav Links -->
        <nav class="hidden lg:flex items-center gap-4 xl:gap-12 font-medium text-[13px] xl:text-sm h-full relative">

            <a href="index.php" class="text-gray-900 font-medium hover:text-brand-red transition-colors py-6 whitespace-nowrap relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[2px] after:bg-brand-red after:transition-all after:duration-300">Home</a>

            <a href="about.php" class="text-gray-900 font-medium hover:text-brand-red transition-colors py-6 whitespace-nowrap relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[2px] after:bg-brand-red after:transition-all after:duration-300">About Us</a>

            <!-- ================= SOLUTIONS MEGA MENU (Image Grid Style) ================= -->
            <div class="static lg:relative group/nav h-full flex items-center">

                <a href="#" class="text-gray-900 font-medium group-hover/nav:text-brand-red transition-colors flex items-center gap-1 py-6 whitespace-nowrap relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 group-hover/nav:after:w-full after:h-[2px] after:bg-brand-red after:transition-all after:duration-300">
                    Solutions <i class="ph ph-caret-down text-xs transition-transform duration-300 group-hover/nav:rotate-180"></i>
                </a>

                <!-- Mega Menu Container -->
                <!-- Absolutely positioned to center on large screens, spanning wide to accommodate the 4 columns -->
                <div class="absolute top-[100%] left-1/2 -translate-x-1/2 w-[95vw] max-w-[1100px] bg-white shadow-[0_30px_60px_-15px_rgba(0,0,0,0.15)] border-t border-gray-100 opacity-0 invisible group-hover/nav:opacity-100 group-hover/nav:visible transition-all duration-300 transform translate-y-2 group-hover/nav:translate-y-0 z-50 p-8 cursor-default">

                    <!-- 4-Column Grid Layout -->
                    <div class="grid grid-cols-4 gap-8">

                        <!-- Column 1: Solar Energy -->
                        <div class="flex flex-col p-4 rounded-xl border transition-all duration-200 group/btn bg-[#fff6f6] border-red-100">
                            <!-- Replace with actual category image -->
                            <img src="assets/img/menu/solar.png" alt="Solar Energy Solutions" class="w-full rounded-lg object-cover mb-4">

                            <!-- Section Heading -->
                            <div class="font-bold text-gray-900 text-[14px] flex items-center group/heading mb-3 transition-colors">
                                Solar Energy Solutions
                            </div>

                            <!-- Links List -->
                            <ul class="flex flex-col gap-2.5">
                                <li>
                                    <a href="solar-power-plants.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Solar Power Plants
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="solar-street-lights.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Solar Street Lights
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Column 2: Water Heaters -->
                        <div class="flex flex-col p-4 rounded-xl border transition-all duration-200 group/btn bg-[#fff6f6] border-red-100">
                            <!-- Replace with actual category image -->
                            <img src="assets/img/menu/water.png" alt="Water Heaters" class="w-full rounded-lg object-cover mb-4">

                            <!-- Section Heading -->
                            <div class="font-bold text-gray-900 text-[14px] flex items-center group/heading mb-3 transition-colors">
                                Water Heaters
                            </div>

                            <!-- Links List -->
                            <ul class="flex flex-col gap-2.5">
                                <li>
                                    <a href="flat-plate-collector.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Flat Plate Collector
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="evacuated-tube-collector.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Evacuated Tube Collector
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Column 3: Battery Solutions -->
                        <div class="flex flex-col p-4 rounded-xl border transition-all duration-200 group/btn bg-[#fff6f6] border-red-100">
                            <!-- Replace with actual category image -->
                            <img src="assets/img/menu/battery.png" alt="Battery Solutions" class="w-full rounded-lg object-cover mb-4">

                            <!-- Section Heading -->
                            <div class="font-bold text-gray-900 text-[14px] flex items-center group/heading mb-3 transition-colors">
                                Battery Solutions
                            </div>

                            <!-- Links List -->
                            <ul class="flex flex-col gap-2.5">
                                <li>
                                    <a href="industrial-tubular-batteries.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Industrial Tubular Batteries
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="automotive-batteries.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Automotive Batteries
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="solar-batteries.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Solar Batteries
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                        <!-- Column 4: Water Treatments -->
                        <div class="flex flex-col p-4 rounded-xl border transition-all duration-200 group/btn bg-[#fff6f6] border-red-100">
                            <!-- Replace with actual category image -->
                            <img src="assets/img/menu/water-treatment.png" alt="Water Treatments" class="w-full rounded-lg object-cover mb-4">

                            <!-- Section Heading -->
                            <div class="font-bold text-gray-900 text-[14px] flex items-center group/heading mb-3 transition-colors">
                                Water Treatments
                            </div>

                            <!-- Links List -->
                            <ul class="flex flex-col gap-2.5">
                                <li>
                                    <a href="ro-plant.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        RO Plant
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="water-softening-plants.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Water Softening Plants
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                                <li>
                                    <a href="demineralization.php" class="group flex items-center text-gray-600 text-[13px] hover:text-brand-red transition-colors duration-300">
                                        Demineralization Plant
                                        <i class="ph-bold ph-caret-right text-brand-red ml-1.5 transform transition-transform duration-300 group-hover:translate-x-1.5"></i>
                                    </a>
                                </li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>

            <!-- <div class="relative group/nav h-full flex items-center">
                <a href="#" class="text-gray-900 font-medium group-hover/nav:text-brand-red transition-colors flex items-center gap-1 py-6 whitespace-nowrap relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 group-hover/nav:after:w-full after:h-[2px] after:bg-brand-red after:transition-all after:duration-300">
                    Downloads <i class="ph ph-caret-down text-xs transition-transform duration-300 group-hover/nav:rotate-180"></i>
                </a>

                <ul class="absolute top-[100%] right-0 w-60 bg-white shadow-[0_15px_30px_-5px_rgba(0,0,0,0.1)] border border-gray-100 rounded-b-lg opacity-0 invisible group-hover/nav:opacity-100 group-hover/nav:visible transition-all duration-300 transform translate-y-2 group-hover/nav:translate-y-0 z-50 py-2">
                    <li><a href="product-brochures.php" class="px-5 py-2.5 text-gray-700 text-[13px] hover:text-brand-red hover:bg-red-50 block transition-colors">Product Brochures</a></li>
                    <li><a href="company-profile.pdf" class="px-5 py-2.5 text-gray-700 text-[13px] hover:text-brand-red hover:bg-red-50 block transition-colors">Company Profile PDF</a></li>
                    <li><a href="technical-datasheets.php" class="px-5 py-2.5 text-gray-700 text-[13px] hover:text-brand-red hover:bg-red-50 block transition-colors">Technical Datasheets</a></li>
                    <li><a href="certifications.php" class="px-5 py-2.5 text-gray-700 text-[13px] hover:text-brand-red hover:bg-red-50 block transition-colors">Certifications</a></li>
                </ul>
            </div> -->

            <a href="contact.php" class="text-gray-900 font-medium hover:text-brand-red transition-colors py-6 whitespace-nowrap relative after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-0 hover:after:w-full after:h-[2px] after:bg-brand-red after:transition-all after:duration-300">Contact</a>
        </nav>

        <!-- Right Side: CTA & Mobile Hamburger Button -->
        <div class="flex items-center gap-4 py-4">
            <!-- CTA -->
            <a href="contact.php" class="hidden md:flex items-center justify-center gap-2 bg-brand-red hover:bg-red-700 transition-colors text-white text-[13px] font-medium py-2.5 px-6 rounded shadow-md shadow-brand-red/20 whitespace-nowrap group">
                GET A QUOTE <i class="ph ph-arrow-right transition-transform group-hover:translate-x-1"></i>
            </a>

            <!-- Mobile Menu Open Button -->
            <button id="open-menu-btn" class="lg:hidden text-gray-900 text-3xl focus:outline-none p-1 transition-transform hover:text-brand-red">
                <i class="ph ph-list"></i>
            </button>
        </div>
    </header>

    <!-- Mobile Off-Canvas Overlay (Dark Background) -->
    <div id="mobile-menu-overlay" class="fixed inset-0 bg-black/60 z-[60] hidden opacity-0 transition-opacity duration-300 lg:hidden backdrop-blur-sm"></div>

    <!-- Mobile Off-Canvas Menu (Side Drawer) -->
    <div id="mobile-offcanvas" class="fixed top-0 right-0 h-full w-[300px] sm:w-[360px] bg-white shadow-2xl z-[70] transform translate-x-full transition-transform duration-300 flex flex-col lg:hidden overflow-hidden">

        <!-- Off-Canvas Header (Logo & Close Button) -->
        <a href="index.php" class="flex items-center justify-between p-6 border-b border-gray-100">
            <img src="assets/img/logo.png" alt="Logo" class="w-32 object-contain">
            <button id="close-menu-btn" class="text-gray-500 hover:text-brand-red text-2xl focus:outline-none p-2 bg-gray-50 hover:bg-red-50 rounded-full transition-colors">
                <i class="ph ph-x"></i>
            </button>
        </a>

        <!-- Off-Canvas Scrollable Content (Accordion) -->
        <div class="flex-col py-2 px-6 pb-8 overflow-y-auto flex-grow">

            <a href="index.php" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Home</a>
            <a href="about.php" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">About Us</a>


            <!-- Mobile Dropdown: Solutions (With nested accordions) -->
            <div class="border-b border-gray-100">
                <button class="mob-toggle-btn w-full flex items-center justify-between py-4 text-gray-700 font-medium hover:text-brand-red transition-colors">
                    Solutions <i class="ph ph-caret-down text-sm transition-transform duration-300"></i>
                </button>

                <div class="mob-submenu hidden flex-col pl-4 pb-3">

                    <!-- Nested 1: Solar Energy Solutions -->
                    <div class="border-l-2 border-gray-100 pl-3 my-1">
                        <button class="mob-toggle-btn w-full flex items-center justify-between py-2.5 text-gray-600 font-medium hover:text-brand-red transition-colors text-sm">
                            Solar Energy Solutions <i class="ph ph-caret-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="mob-submenu hidden flex-col pl-4 border-l border-gray-100 ml-1 mt-1 mb-2 gap-1.5">
                            <a href="solar-power-plants.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Solar Power Plants</a>
                            <a href="solar-street-lights.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Solar Street Lights</a>
                        </div>
                    </div>

                    <div class="border-l-2 border-gray-100 pl-3 my-1">
                        <button class="mob-toggle-btn w-full flex items-center justify-between py-2.5 text-gray-600 font-medium hover:text-brand-red transition-colors text-sm">
                            Water Heaters <i class="ph ph-caret-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="mob-submenu hidden flex-col pl-4 border-l border-gray-100 ml-1 mt-1 mb-2 gap-1.5">
                            <a href="flat-plate-collector.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Flat Plate Collector</a>
                            <a href="evacuated-tube-collector.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Evacuated Tube Collector</a>
                        </div>
                    </div>

                    <!-- Nested 2: Battery Solutions -->
                    <div class="border-l-2 border-gray-100 pl-3 my-1">
                        <button class="mob-toggle-btn w-full flex items-center justify-between py-2.5 text-gray-600 font-medium hover:text-brand-red transition-colors text-sm">
                            Battery Solutions <i class="ph ph-caret-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="mob-submenu hidden flex-col pl-4 border-l border-gray-100 ml-1 mt-1 mb-2 gap-1.5">
                            <a href="industrial-tubular-batteries.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Industrial Tubular Batteries</a>
                            <a href="automotive-batteries.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Automotive Batteries</a>
                            <a href="solar-batteries.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Solar Batteries</a>
                        </div>
                    </div>

                    <!-- Nested 3: Water Treatment -->
                    <div class="border-l-2 border-gray-100 pl-3 my-1">
                        <button class="mob-toggle-btn w-full flex items-center justify-between py-2.5 text-gray-600 font-medium hover:text-brand-red transition-colors text-sm">
                            Water Treatment <i class="ph ph-caret-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="mob-submenu hidden flex-col pl-4 border-l border-gray-100 ml-1 mt-1 mb-2 gap-1.5">
                            <a href="ro-plant.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">RO Plant</a>
                            <a href="water-softener.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Water Softener</a>
                            <a href="demineralization.php" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Demineralization Plant</a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="contact.php" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Contact</a>

            <!-- Mobile CTA -->
            <a href="contact.php" class="w-full flex items-center justify-center gap-2 bg-brand-red hover:bg-[#c2141a] text-white text-sm font-medium py-4 px-6 rounded-md mt-8 shadow-md">
                GET A QUOTE <i class="ph ph-arrow-right"></i>
            </a>

            <div class="w-full lg:w-auto border-t border-white/10 pt-8 lg:pt-0 lg:border-none flex flex-col">
                <div class="flex items-center gap-3">
                    <a href="https://www.facebook.com/" class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center text-black hover:bg-brand-red hover:text-black hover:border-brand-red transition-all shadow-sm">
                        <i class="ph-fill ph-facebook-logo text-[18px]"></i>
                    </a>
                    <a href="https://www.linkedin.com/" class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center text-black hover:bg-brand-red hover:text-black hover:border-brand-red transition-all shadow-sm">
                        <i class="ph-fill ph-linkedin-logo text-[18px]"></i>
                    </a>
                    <a href="https://twitter.com/" class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center text-black hover:bg-brand-red hover:text-black hover:border-brand-red transition-all shadow-sm">
                        <i class="ph-fill ph-twitter-logo text-[18px]"></i>
                    </a>
                    <a href="https://www.youtube.com/" class="w-9 h-9 rounded-full border border-gray-700 flex items-center justify-center text-black hover:bg-brand-red hover:text-black hover:border-brand-red transition-all shadow-sm">
                        <i class="ph-fill ph-youtube-logo text-[18px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>