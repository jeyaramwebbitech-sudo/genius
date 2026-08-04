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

        <!-- ================= SOLUTIONS MEGA MENU ================= -->
        <div class="relative group/nav h-full flex items-center">
            
            <a href="#" class="text-gray-900 font-medium hover:text-brand-red transition-colors flex items-center gap-1 py-6 whitespace-nowrap">
                Solutions <i class="ph ph-caret-down text-xs transition-transform duration-300 group-hover/nav:rotate-180"></i>
            </a>

            <!-- Mega Menu Container -->
            <!-- Adjusted width and positioning to center under the nav item -->
            <div class="absolute top-[100%] left-1/2 -translate-x-1/2 w-[660px] bg-white shadow-[0_20px_40px_-15px_rgba(0,0,0,0.1)] border border-gray-100 rounded-2xl opacity-0 invisible group-hover/nav:opacity-100 group-hover/nav:visible transition-all duration-300 transform translate-y-3 group-hover/nav:translate-y-0 z-50 overflow-hidden flex">
                
                <!-- Column 1: Main Categories -->
                <div class="w-[50%] p-3 bg-gray-50/50 flex flex-col gap-1 border-r border-gray-100">
                    
                    <!-- Tab 1: Solar -->
                    <button class="mega-menu-btn w-full text-left p-4 rounded-xl bg-red-50 border border-red-100 transition-all duration-200 group/btn" onmouseenter="switchMegaMenu('solar')" id="btn-solar">
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="font-bold text-gray-900 text-[13px]">Solar Energy</h4>
                            <i class="ph ph-arrow-right icon-arrow text-brand-red text-sm transition-transform group-hover/btn:translate-x-1"></i>
                        </div>
                        <p class="text-[11px] text-gray-500 font-medium leading-snug">Sustainable and efficient power generation</p>
                    </button>

                    <!-- Tab 2: Water Heaters -->
                    <button class="mega-menu-btn w-full text-left p-4 rounded-xl border border-transparent hover:bg-gray-100 transition-all duration-200 group/btn" onmouseenter="switchMegaMenu('heaters')" id="btn-heaters">
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="font-bold text-gray-900 text-[13px]">Water Heaters</h4>
                            <i class="ph ph-arrow-right icon-arrow text-gray-400 text-sm transition-transform group-hover/btn:translate-x-1"></i>
                        </div>
                        <p class="text-[11px] text-gray-500 font-medium leading-snug">Advanced thermal heating technologies</p>
                    </button>

                    <!-- Tab 3: Batteries -->
                    <button class="mega-menu-btn w-full text-left p-4 rounded-xl border border-transparent hover:bg-gray-100 transition-all duration-200 group/btn" onmouseenter="switchMegaMenu('batteries')" id="btn-batteries">
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="font-bold text-gray-900 text-[13px]">Battery Solutions</h4>
                            <i class="ph ph-arrow-right icon-arrow text-gray-400 text-sm transition-transform group-hover/btn:translate-x-1"></i>
                        </div>
                        <p class="text-[11px] text-gray-500 font-medium leading-snug">Reliable energy storage for every need</p>
                    </button>

                    <!-- Tab 4: Water Treatment -->
                    <button class="mega-menu-btn w-full text-left p-4 rounded-xl border border-transparent hover:bg-gray-100 transition-all duration-200 group/btn" onmouseenter="switchMegaMenu('treatment')" id="btn-treatment">
                        <div class="flex justify-between items-center mb-1">
                            <h4 class="font-bold text-gray-900 text-[13px]">Water Treatments</h4>
                            <i class="ph ph-arrow-right icon-arrow text-gray-400 text-sm transition-transform group-hover/btn:translate-x-1"></i>
                        </div>
                        <p class="text-[11px] text-gray-500 font-medium leading-snug">Pure, safe, and clean water systems</p>
                    </button>

                </div>

                <!-- Columns 2 & 3: Dynamic Content Wrapper -->
                <div class="w-[50%] relative bg-white">
                    
                    <!-- ================= SOLAR CONTENT PANEL ================= -->
                    <div id="content-solar" class="mega-menu-content flex w-full h-full">
                        <!-- Col 2: Sub-Links -->
                        <div class="w-full p-4 flex flex-col gap-1 border-r border-gray-100">
                            <a href="solar-power-plants.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-solar-panel text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Solar Power Plants</span>
                            </a>
                            <a href="solar-street-lights.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-street-lamp text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Solar Street Lights</span>
                            </a>
                            <img src="assets/img/menu/solar.png" alt="" class="w-[260px]">
                        </div> 
                    </div>

                    <!-- ================= WATER HEATERS CONTENT PANEL ================= -->
                    <div id="content-heaters" class="mega-menu-content hidden w-full h-full">
                        <!-- Col 2: Sub-Links -->
                        <div class="w-full p-4 flex flex-col gap-1 border-r border-gray-100">
                            <a href="flat-plate-collector.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-sun text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Flat Plate Collector</span>
                            </a>
                            <a href="evacuated-tube-collector.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-cylinder text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Evacuated Tube Collector</span>
                            </a>
                            <img src="assets/img/menu/water.png" alt="" class="w-[260px]">
                        </div> 
                    </div>

                    <!-- ================= BATTERIES CONTENT PANEL ================= -->
                    <div id="content-batteries" class="mega-menu-content hidden w-full h-full">
                        <!-- Col 2: Sub-Links -->
                        <div class="w-full p-4 flex flex-col gap-1 border-r border-gray-100">
                            <a href="industrial-tubular-batteries.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-battery-charging text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Industrial Tubular Batteries</span>
                            </a>
                            <a href="automotive-batteries.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-car text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Automotive Batteries</span>
                            </a>
                            <a href="solar-batteries.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-battery-high text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Solar Batteries</span>
                            </a>
                            <img src="assets/img/menu/battery.png" alt="" class="w-[260px]">
                        </div> 
                    </div>

                    <!-- ================= WATER TREATMENT CONTENT PANEL ================= -->
                    <div id="content-treatment" class="mega-menu-content hidden w-full h-full">
                        <!-- Col 2: Sub-Links -->
                        <div class="w-full p-4 flex flex-col gap-1 border-r border-gray-100">
                            <a href="ro-plant.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-drop text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">RO Plant</span>
                            </a>
                            <a href="water-softening-plants.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-waves text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px]">Water Softening Plants</span>
                            </a>
                            <a href="demineralization-dm-water-treatment-plants.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-50 transition-colors group/link">
                                <div class="w-9 h-9 rounded-md bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-600 group-hover/link:text-brand-red group-hover/link:border-red-100 transition-colors">
                                    <i class="ph ph-flask text-lg"></i>
                                </div>
                                <span class="font-semibold text-gray-800 text-[13px] leading-tight">Demineralization (DM) Plants</span>
                            </a>
                            <img src="assets/img/menu/water-treatment.png" alt="" class="w-[260px]">
                        </div> 
                    </div>

                </div>
            </div>
        </div>

        <a href="contact.php" class="text-gray-900 font-medium hover:text-brand-red transition-colors py-6 whitespace-nowrap">Contact</a>
    </nav>

    <!-- Right Side: CTA & Mobile Hamburger Button -->
    <div class="flex items-center gap-4 py-4">
        <!-- CTA -->
        <a href="contact.php" class="hidden xl:flex items-center justify-center gap-2 bg-brand-red hover:bg-red-700 transition-colors text-white text-[13px] font-medium py-2.5 px-5 rounded-md shadow-md shadow-brand-red/20 whitespace-nowrap">
            GET A QUOTE <i class="ph ph-arrow-right"></i>
        </a>

        <!-- Mobile Menu Open Button -->
        <button id="open-menu-btn" class="lg:hidden text-gray-900 text-3xl focus:outline-none p-1 transition-transform hover:text-brand-red">
            <i class="ph ph-list"></i>
        </button>
    </div>
</header>

<!-- JavaScript for Mega Menu Hover interactions -->
<script>
    function switchMegaMenu(categoryId) {
        // 1. Reset all left-column buttons to inactive state
        document.querySelectorAll('.mega-menu-btn').forEach(btn => {
            btn.classList.remove('bg-red-50', 'border-red-100');
            btn.classList.add('border-transparent', 'hover:bg-gray-100');
            btn.querySelector('.icon-arrow').classList.remove('text-brand-red');
            btn.querySelector('.icon-arrow').classList.add('text-gray-400');
        });

        // 2. Set the currently hovered button to active state
        const activeBtn = document.getElementById('btn-' + categoryId);
        if(activeBtn) {
            activeBtn.classList.add('bg-red-50', 'border-red-100');
            activeBtn.classList.remove('border-transparent', 'hover:bg-gray-100');
            activeBtn.querySelector('.icon-arrow').classList.add('text-brand-red');
            activeBtn.querySelector('.icon-arrow').classList.remove('text-gray-400');
        }

        // 3. Hide all right-side content panels
        document.querySelectorAll('.mega-menu-content').forEach(panel => {
            panel.classList.add('hidden');
            panel.classList.remove('flex');
        });

        // 4. Show the corresponding content panel
        const activePanel = document.getElementById('content-' + categoryId);
        if(activePanel) {
            activePanel.classList.remove('hidden');
            activePanel.classList.add('flex');
        }
    }
</script>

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