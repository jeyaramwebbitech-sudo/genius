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
        <div class="flex items-center gap-3 py-4">
            <img src="assets/img/logo.png" alt="Logo" class="w-36 xl:w-44 object-contain">
        </div>

        <!-- Desktop Nav Links -->
        <nav class="hidden lg:flex items-center gap-4 xl:gap-12 font-medium text-[13px] xl:text-sm h-full">

            <a href="index.php" class="relative text-brand-red font-medium py-6 whitespace-nowrap after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-brand-red">Home</a>
            <a href="about.php" class="text-gray-900 font-medium hover:text-brand-red transition-colors py-6 whitespace-nowrap">About Us</a>


            <!-- Dropdown 2: Solutions (With Submenus) -->
            <div class="relative group/nav h-full flex items-center">
                <a href="#" class="text-gray-900 font-medium hover:text-brand-red transition-colors flex items-center gap-1 py-6 whitespace-nowrap">
                    Solutions <i class="ph ph-caret-down text-xs transition-transform duration-300 group-hover/nav:rotate-180"></i>
                </a>

                <ul class="absolute top-[100%] left-0 w-64 bg-white shadow-xl border border-gray-100 rounded-b-lg opacity-0 invisible group-hover/nav:opacity-100 group-hover/nav:visible transition-all duration-300 transform translate-y-2 group-hover/nav:translate-y-0 z-50 py-2">

                    <!-- Level 2: Solar Energy Solutions -->
                    <li class="relative group/sub">
                        <a href="#" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 flex items-center justify-between transition-colors">
                            Solar Energy Solutions <i class="ph ph-caret-right text-xs transition-transform duration-300 group-hover/sub:translate-x-1"></i>
                        </a>
                        <ul class="absolute top-0 left-full w-56 bg-white shadow-xl border border-gray-100 rounded-lg opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-300 transform translate-x-2 group-hover/sub:translate-x-0 z-50 py-2 -ml-1">
                            <li><a href="solar-power-plants.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Solar Power Plants</a></li>
                            <li><a href="solar-street-lights.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Solar Street Lights</a></li> 
                        </ul>
                    </li>

                    <!-- Level 2: Battery Solutions -->
                    <li class="relative group/sub">
                        <a href="#" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 flex items-center justify-between transition-colors">
                            Water Heaters <i class="ph ph-caret-right text-xs transition-transform duration-300 group-hover/sub:translate-x-1"></i>
                        </a>
                        <ul class="absolute top-0 left-full w-56 bg-white shadow-xl border border-gray-100 rounded-lg opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-300 transform translate-x-2 group-hover/sub:translate-x-0 z-50 py-2 -ml-1">
                            <li><a href="flat-plate-collector.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Flat Plate Collector</a></li>
                            <li><a href="evacuated-tube-collector.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Evacuated Tube Collector</a></li> 
                        </ul>
                    </li>

                    <!-- Level 2: Water Treatment -->
                    <li class="relative group/sub">
                        <a href="#" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 flex items-center justify-between transition-colors">
                            Battery Solutions <i class="ph ph-caret-right text-xs transition-transform duration-300 group-hover/sub:translate-x-1"></i>
                        </a>
                        <ul class="absolute top-0 left-full w-60 bg-white shadow-xl border border-gray-100 rounded-lg opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-300 transform translate-x-2 group-hover/sub:translate-x-0 z-50 py-2 -ml-1">
                            <li><a href="industrial-tubular-batteries.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Industrial Tubular Batteries</a></li>
                            <li><a href="automotive-batteries.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Automotive Batteries</a></li>
                            <li><a href="solar-batteries.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Solar Batteries</a></li> 
                        </ul>
                    </li>

                    <li class="relative group/sub">
                        <a href="#" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 flex items-center justify-between transition-colors">
                            Water Treatments <i class="ph ph-caret-right text-xs transition-transform duration-300 group-hover/sub:translate-x-1"></i>
                        </a>
                        <ul class="absolute top-0 left-full w-56 bg-white shadow-xl border border-gray-100 rounded-lg opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible transition-all duration-300 transform translate-x-2 group-hover/sub:translate-x-0 z-50 py-2 -ml-1">
                            <li><a href="ro-plant.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Ro Plant</a></li>
                            <li><a href="water-softening-plants.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Water Softening Plants</a></li> 
                            <li><a href="demineralization-dm-water-treatment-plants.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Demineralization ( DM ) Water Treatment Plants</a></li>  
                        </ul>
                    </li>
                </ul>
            </div>

            <!-- Dropdown 4: Downloads -->
            <div class="relative group/nav h-full flex items-center">
                <a href="#" class="text-gray-900 font-medium hover:text-brand-red transition-colors flex items-center gap-1 py-6 whitespace-nowrap">
                    Downloads <i class="ph ph-caret-down text-xs transition-transform duration-300 group-hover/nav:rotate-180"></i>
                </a>
                <ul class="absolute top-[100%] right-0 w-56 bg-white shadow-xl border border-gray-100 rounded-b-lg opacity-0 invisible group-hover/nav:opacity-100 group-hover/nav:visible transition-all duration-300 transform translate-y-2 group-hover/nav:translate-y-0 z-50 py-2">
                    <li><a href="product-brochures.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Product Brochures</a></li>
                    <li><a href="company-profile.pdf" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Company Profile PDF</a></li>
                    <li><a href="technical-datasheets.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Technical Datasheets</a></li>
                    <li><a href="certifications.php" class="px-5 py-2.5 text-gray-900 font-medium hover:text-brand-red hover:bg-red-50 block transition-colors">Certifications</a></li>
                </ul>
            </div>

            <a href="contact.php" class="text-gray-900 font-medium hover:text-brand-red transition-colors py-6 whitespace-nowrap">Contact</a>
        </nav>

        <!-- Right Side: CTA & Mobile Hamburger Button -->
        <div class="flex items-center gap-4 py-4">
            <!-- CTA -->
            <a href="contact.php" class="hidden xl:flex items-center justify-center gap-2 bg-brand-red hover:bg-brand-redHover transition-colors text-white text-[13px] font-medium py-2.5 px-5 rounded-md shadow-md shadow-brand-red/20 whitespace-nowrap">
                GET A QUOTE <i class="ph ph-arrow-right"></i>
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
        <div class="flex items-center justify-between p-6 border-b border-gray-100">
            <img src="assets/img/logo.png" alt="Logo" class="w-32 object-contain">
            <button id="close-menu-btn" class="text-gray-500 hover:text-brand-red text-2xl focus:outline-none p-2 bg-gray-50 hover:bg-red-50 rounded-full transition-colors">
                <i class="ph ph-x"></i>
            </button>
        </div>

        <!-- Off-Canvas Scrollable Content (Accordion) -->
        <div class="flex-col py-2 px-6 pb-8 overflow-y-auto flex-grow">

            <a href="index.php" class="text-brand-red font-medium block py-4 border-b border-gray-100">Home</a>

            <!-- Mobile Dropdown: About Us -->
            <div class="border-b border-gray-100">
                <button class="mob-toggle-btn w-full flex items-center justify-between py-4 text-gray-700 font-medium hover:text-brand-red transition-colors">
                    About Us <i class="ph ph-caret-down text-sm transition-transform duration-300"></i>
                </button>
                <div class="mob-submenu hidden flex-col pl-4 pb-3">
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block mt-1">Company Profile</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Vision & Mission</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Our Journey</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Why Bharat Power</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Certifications</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Team</a>
                </div>
            </div>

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
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">On Grid</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Off Grid</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Hybrid Systems</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Solar Water Heater</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Solar Water Pump</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Commercial Solar</a>
                        </div>
                    </div>

                    <!-- Nested 2: Battery Solutions -->
                    <div class="border-l-2 border-gray-100 pl-3 my-1">
                        <button class="mob-toggle-btn w-full flex items-center justify-between py-2.5 text-gray-600 font-medium hover:text-brand-red transition-colors text-sm">
                            Battery Solutions <i class="ph ph-caret-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="mob-submenu hidden flex-col pl-4 border-l border-gray-100 ml-1 mt-1 mb-2 gap-1.5">
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Tubular Batteries</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Solar Batteries</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Automotive Batteries</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Inverter Batteries</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Industrial Batteries</a>
                        </div>
                    </div>

                    <!-- Nested 3: Water Treatment -->
                    <div class="border-l-2 border-gray-100 pl-3 my-1">
                        <button class="mob-toggle-btn w-full flex items-center justify-between py-2.5 text-gray-600 font-medium hover:text-brand-red transition-colors text-sm">
                            Water Treatment <i class="ph ph-caret-down text-xs transition-transform duration-300"></i>
                        </button>
                        <div class="mob-submenu hidden flex-col pl-4 border-l border-gray-100 ml-1 mt-1 mb-2 gap-1.5">
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">RO Plant</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Water Softener</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">DM Plant</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Industrial Water Plant</a>
                            <a href="#" class="text-sm text-gray-500 hover:text-brand-red py-1.5">Customized Solutions</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Dropdown: Industries -->
            <div class="border-b border-gray-100">
                <button class="mob-toggle-btn w-full flex items-center justify-between py-4 text-gray-700 font-medium hover:text-brand-red transition-colors">
                    Industries <i class="ph ph-caret-down text-sm transition-transform duration-300"></i>
                </button>
                <div class="mob-submenu hidden flex-col pl-4 pb-3">
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block mt-1">Residential</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Commercial</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Industrial</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Agriculture</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Educational Institutions</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Hospitals</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Hotels</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Government Projects</a>
                </div>
            </div>

            <a href="#" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Projects</a>
            <a href="#" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Products</a>
            <a href="#" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Gallery</a>
            <a href="#" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Blog / Insights</a>

            <!-- Mobile Dropdown: Downloads -->
            <div class="border-b border-gray-100">
                <button class="mob-toggle-btn w-full flex items-center justify-between py-4 text-gray-700 font-medium hover:text-brand-red transition-colors">
                    Downloads <i class="ph ph-caret-down text-sm transition-transform duration-300"></i>
                </button>
                <div class="mob-submenu hidden flex-col pl-4 pb-3">
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block mt-1">Product Brochures</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Company Profile PDF</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Technical Datasheets</a>
                    <a href="#" class="py-2.5 pl-3 border-l-2 border-gray-100 text-sm text-gray-600 hover:text-brand-red block">Certifications</a>
                </div>
            </div>

            <a href="#" class="text-gray-700 hover:text-brand-red font-medium block py-4 border-b border-gray-100">Contact</a>

            <!-- Mobile CTA -->
            <a href="#" class="w-full flex items-center justify-center gap-2 bg-brand-red hover:bg-[#c2141a] text-white text-sm font-medium py-4 px-6 rounded-md mt-8 shadow-md">
                GET A QUOTE <i class="ph ph-arrow-right"></i>
            </a>
        </div>
    </div>