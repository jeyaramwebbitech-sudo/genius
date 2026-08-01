<?php include 'header.php'; ?>

<!-- Main Content Area -->
<main class="flex-grow flex flex-col w-full">

    <!-- CLEAN HERO SECTION WITH BANNER BG -->
    <section id="hero"
        class="relative bg-[url('assets/img/banner.png')] bg-cover bg-center bg-no-repeat pt-20 pb-24 flex items-center min-h-[85vh]">

        <!-- Light overlay to ensure text is readable over the banner image -->
        <!-- <div class="absolute inset-0 bg-white/70 md:bg-white/50 backdrop-blur-[2px] z-0"></div> -->

        <!-- Updated to max-w-7xl for standard sizing -->
        <div class="max-w-full mx-auto px-6 lg:px-20 relative z-10 w-full grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <!-- Left Content -->
            <div class="lg:col-span-8 animate-on-scroll">
                <!-- Subheading -->
                <span class="text-gray-900 font-bold text-sm tracking-widest uppercase mb-4 block">UNINTERRUPTED
                    POWER.</span>

                <!-- Main Heading -->
                <h1 class="font-display font-bold text-5xl leading-[1.05] mb-6 text-brand-dark">
                    EVERY MOMENT.<br>
                    <span class="text-brand-red">EVERY TIME.</span>
                </h1>

                <!-- Paragraph -->
                <p class="text-gray-800 text-lg max-w-lg mb-3 leading-relaxed">
                    Advanced Battery Energy Storage, UPS & Inverter Systems for Homes, Businesses & Industries.
                </p>

                <!-- Features Grid -->
                <div
                    class="flex flex-wrap items-center gap-x-8 gap-y-6 mb-12 bg-white/40 p-4 rounded-xl backdrop-blur-sm border border-white/50 w-fit">
                    <!-- Feature 1 -->
                    <div class="flex items-center gap-3">
                        <div class="text-brand-red flex-shrink-0">
                            <i class="ph ph-shield-check text-3xl font-light"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-900 leading-tight">Smart<br>Monitoring</span>
                    </div>
                    <!-- Feature 2 -->
                    <div class="flex items-center gap-3">
                        <div class="text-brand-red flex-shrink-0">
                            <i class="ph ph-shield-star text-3xl font-light"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-900 leading-tight">High<br>Efficiency</span>
                    </div>
                    <!-- Feature 3 -->
                    <div class="flex items-center gap-3">
                        <div class="text-brand-red flex-shrink-0">
                            <i class="ph ph-shield-plus text-3xl font-light"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-900 leading-tight">Total<br>Protection</span>
                    </div>
                    <!-- Feature 4 -->
                    <div class="flex items-center gap-3">
                        <div class="text-brand-red flex-shrink-0">
                            <i class="ph ph-shield-slash text-3xl font-light"></i>
                        </div>
                        <span class="text-xs font-bold text-gray-900 leading-tight">Zero<br>Downtime</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap items-center gap-4">
                    <a href="#"
                        class="bg-brand-red text-white text-xs font-bold tracking-wide uppercase py-3 px-5 rounded-md flex items-center gap-2 hover:bg-brand-redHover transition-colors shadow-lg shadow-brand-red/30 border border-brand-red">
                        EXPLORE SOLUTIONS <i class="ph ph-arrow-right text-base"></i>
                    </a>
                    <a href="#"
                        class="bg-white/90 backdrop-blur-md text-gray-900 text-xs font-bold tracking-wide uppercase py-3 px-5 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm">
                        TALK TO EXPERT <i class="ph ph-arrow-right text-base"></i>
                    </a>
                </div>
            </div>


        </div>
    </section>


    <!-- Added max-w-7xl to perfectly align with the hero content and -mt-12 to overlap properly -->
    <section class="bg-white border border-gray-200 relative z-20 px-6 lg:px-8 mx-auto w-full">
        <!-- Adjusted flex wrapping for better responsiveness (xl:flex-nowrap prevents squeezing on standard laptops) -->
        <div
            class="max-w-7xl py-6 px-6 lg:px-10 flex flex-wrap xl:flex-nowrap items-center justify-between gap-y-8 gap-x-4">

            <!-- Stat 1: Experience -->
            <div class="flex items-center gap-4 w-full sm:w-[45%] xl:w-auto">
                <div
                    class="w-14 h-14 rounded-full border border-gray-200 flex items-center justify-center relative flex-shrink-0">
                    <!-- Tiny Decorative Dots -->
                    <div class="absolute -top-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <!-- Icon -->
                    <i class="ph ph-certificate text-brand-red text-3xl"></i>
                </div>
                <div>
                    <h4 class="font-display font-bold text-2xl text-gray-900 leading-tight">25+</h4>
                    <p class="text-xs text-gray-500 font-medium leading-tight mt-0.5">Years of<br>Experience</p>
                </div>
            </div>

            <!-- Divider -->
            <div class="hidden xl:block w-px h-12 bg-gray-200"></div>

            <!-- Stat 2: Installations -->
            <div class="flex items-center gap-4 w-full sm:w-[45%] xl:w-auto">
                <div
                    class="w-14 h-14 rounded-full border border-gray-200 flex items-center justify-center relative flex-shrink-0">
                    <!-- Tiny Decorative Dots -->
                    <div class="absolute -top-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <!-- Icon -->
                    <i class="ph ph-users-three text-brand-red text-3xl"></i>
                </div>
                <div>
                    <h4 class="font-display font-bold text-2xl text-gray-900 leading-tight">15,000+</h4>
                    <p class="text-xs text-gray-500 font-medium leading-tight mt-0.5">Successful<br>Installations
                    </p>
                </div>
            </div>

            <!-- Divider -->
            <div class="hidden xl:block w-px h-12 bg-gray-200"></div>

            <!-- Stat 4: Reliability -->
            <div class="flex items-center gap-4 w-full sm:w-[45%] xl:w-auto">
                <div
                    class="w-14 h-14 rounded-full border border-gray-200 flex items-center justify-center relative flex-shrink-0">
                    <!-- Tiny Decorative Dots -->
                    <div class="absolute -top-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <!-- Icon -->
                    <i class="ph ph-shield-check text-brand-red text-3xl"></i>
                </div>
                <div>
                    <h4 class="font-display font-bold text-2xl text-gray-900 leading-tight">99.8%</h4>
                    <p class="text-xs text-gray-500 font-medium leading-tight mt-0.5">System<br>Reliability</p>
                </div>
            </div>

            <!-- Divider -->
            <div class="hidden xl:block w-px h-12 bg-gray-200"></div>

            <!-- Stat 5: Support -->
            <div class="flex items-center gap-4 w-full sm:w-[45%] xl:w-auto">
                <div
                    class="w-14 h-14 rounded-full border border-gray-200 flex items-center justify-center relative flex-shrink-0">
                    <!-- Tiny Decorative Dots -->
                    <div class="absolute -top-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -bottom-0.5 -left-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <div class="absolute -top-0.5 -right-0.5 w-1.5 h-1.5 bg-gray-200 rounded-full"></div>
                    <!-- Icon -->
                    <i class="ph ph-headset text-brand-red text-3xl"></i>
                </div>
                <div>
                    <h4 class="font-display font-bold text-2xl text-gray-900 leading-tight">24/7</h4>
                    <p class="text-xs text-gray-500 font-medium leading-tight mt-0.5">Service &<br>Support</p>
                </div>
            </div>

        </div>
    </section>

    <!-- WHO WE ARE / FEATURES BANNER SECTION -->
    <section class="bg-[#1f1f1f] relative z-20">
        <div class="max-w-[1400px] mx-auto ">
            <!-- Main Container -->
            <div
                class="bg-[#1f1f1f] border border-gray-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.04)] flex flex-col lg:flex-row overflow-hidden">

                <div class="relative w-full lg:w-[45%] flex-shrink-0 bg-brand-red"
                    style="clip-path: polygon(0 0, 100% 0, calc(100% - 60px) 100%, 0 100%);">
                    <img src="assets/img/about.png" alt="Energy Solutions"
                        class="absolute inset-0 w-full h-full object-cover"
                        style="clip-path: polygon(0 0, calc(100% - 6px) 0, calc(100% - 66px) 100%, 0 100%);">
                </div>

                <!-- Right: Content Area -->
                <div
                    class="flex-1 flex flex-col xl:flex-row animate-on-scroll p-8 lg:p-10 xl:p-12 gap-10 xl:gap-12 items-center">

                    <!-- Text Content -->
                    <div class="w-full">
                        <!-- Subheading -->
                        <div class="flex items-center gap-3 mb-3">
                            <span class="text-brand-red font-bold text-[11px] tracking-widest uppercase">WHO WE
                                ARE</span>
                            <div class="h-[1px] w-10 bg-brand-red/50"></div>
                        </div>

                        <!-- Title -->
                        <h2
                            class="font-display font-bold text-white text-3xl lg:text-[32px] leading-[1.15] mb-4 tracking-tight">
                            Energy Solutions<br>
                            That Drive a <span class="text-brand-red">Better Tomorrow</span>
                        </h2>

                        <!-- Paragraph -->
                        <p class="text-[13px] text-gray-300 leading-relaxed font-medium">
                            We combine advanced technology, global expertise and a customer-first approach to
                            deliver energy solutions that are efficient, reliable and future-ready.
                        </p>
                        <p class="text-[13px] text-gray-300 leading-relaxed font-medium">
                            We combine advanced technology, global expertise and a customer-first approach to
                            deliver energy solutions that are efficient, reliable and future-ready.
                        </p>
                        <a href="#"
                            class="bg-brand-red max-w-fit mt-4 text-white text-xs font-bold tracking-wide uppercase py-3 px-5 rounded-md flex items-center gap-2 hover:bg-brand-redHover transition-colors shadow-lg shadow-brand-red/30 border border-brand-red">
                            Know More About Us <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- SERVICES SECTION -->
    <section id="services" class="py-20 lg:py-24 bg-[#FAFAFA] relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">

            <!-- Section Heading -->
            <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
                <!-- Decorative "OUR SERVICES" Line -->
                <div class="flex items-center justify-center gap-3 mb-4">
                    <div class="flex items-center opacity-70">
                        <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                        <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -ml-1"></div>
                    </div>
                    <span class="text-brand-red font-bold text-sm tracking-widest uppercase">OUR SERVICES</span>
                    <div class="flex items-center opacity-70">
                        <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -mr-1"></div>
                        <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                    </div>
                </div>

                <!-- Main Title -->
                <h2 class="font-display font-bold text-4xl  text-brand-dark mb-5 tracking-tight">
                    COMPLETE ENERGY <span class="text-brand-red">SOLUTIONS</span>
                </h2>

                <!-- Subtitle -->
                <p class="text-gray-700 text-base font-normal max-w-2xl mx-auto">
                    From generation to storage and smart management – we deliver end-to-end energy solutions for
                    homes, businesses and industries.
                </p>
            </div>

            <!-- Services Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

                <!-- Card 1: Solar Power -->
                <div
                    class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll cursor-pointer">
                    <!-- Left Content -->
                    <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col">
                        <div class="flex items-start gap-4 mb-3">

                            <div class="pt-1">
                                <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide">
                                    <span class="text-brand-red">SOLAR POWER</span><br>
                                    <span class="text-gray-900">SOLUTIONS</span>
                                </h3>
                            </div>
                        </div>
                        <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">High-efficiency
                            solar systems designed for maximum performance and long-term savings.</p>
                        <a href="#"
                            class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                            View Details <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                    <!-- Right Slanted Image -->
                    <div class="absolute top-0 right-0 w-[55%] h-full z-0">
                        <img src="assets/img/service/solar.png" alt="Solar Power Solutions"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>
                    <!-- Action Button -->

                </div>

                <!-- Card 2: Battery Energy -->
                <div
                    class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll cursor-pointer">
                    <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col">
                        <div class="flex items-start gap-4 mb-3">

                            <div class="pt-1">
                                <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide">
                                    <span class="text-brand-red">BATTERY ENERGY</span><br>
                                    <span class="text-gray-900">STORAGE</span>
                                </h3>
                            </div>
                        </div>
                        <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">Advanced battery
                            systems for reliable backup, energy storage and optimized power usage.</p>
                        <a href="#"
                            class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                            View Details <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                    <div class="absolute top-0 right-0 w-[55%] h-full z-0">
                        <div class="w-full h-full bg-white flex items-center justify-center">
                            <img src="assets/img/service/battery.png" alt="Battery Storage"
                                class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>

                </div>

                <!-- Card 3: UPS & Inverter -->
                <div
                    class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll cursor-pointer">
                    <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col">
                        <div class="flex items-start gap-4 mb-3">

                            <div class="pt-1">
                                <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide">
                                    <span class="text-brand-red">UPS & INVERTER</span><br>
                                    <span class="text-gray-900">SYSTEMS</span>
                                </h3>
                            </div>
                        </div>
                        <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">Uninterrupted
                            power solutions to keep your operations running smoothly, 24/7.</p>
                        <a href="#"
                            class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                            View Details <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                    <div class="absolute top-0 right-0 w-[55%] h-full z-0">
                        <div class="w-full h-full bg-white flex items-center justify-center">
                            <img src="assets/img/service/ups.png" alt="UPS Systems"
                                class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>

                </div>

                <!-- Card 4: Industrial Power -->
                <div
                    class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll cursor-pointer">
                    <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col">
                        <div class="flex items-start gap-4 mb-3">

                            <div class="pt-1">
                                <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide">
                                    <span class="text-brand-red">INDUSTRIAL POWER</span><br>
                                    <span class="text-gray-900">SOLUTIONS</span>
                                </h3>
                            </div>
                        </div>
                        <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">Tailored energy
                            systems for industries to ensure maximum efficiency and operational continuity.</p>
                        <a href="#"
                            class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                            View Details <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                    <div class="absolute top-0 right-0 w-[55%] h-full z-0">
                        <img src="assets/img/service/industrial.png" alt="Industrial Power"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                </div>

                <!-- Card 5: EV Charging -->
                <div
                    class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll delay-100 cursor-pointer">
                    <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col">
                        <div class="flex items-start gap-4 mb-3">

                            <div class="pt-1">
                                <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide">
                                    <span class="text-brand-red">EV CHARGING</span><br>
                                    <span class="text-gray-900">SOLUTIONS</span>
                                </h3>
                            </div>
                        </div>
                        <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">Smart and
                            reliable EV charging infrastructure for a green and sustainable future.</p>
                        <a href="#"
                            class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                            View Details <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                    <div class="absolute top-0 right-0 w-[55%] h-full z-0">
                        <img src="assets/img/service/ev.png" alt="EV Charging"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    </div>

                </div>

                <!-- Card 6: Solar Water Heating -->
                <div
                    class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll delay-200 cursor-pointer">
                    <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col">
                        <div class="flex items-start gap-4 mb-3">
                            <div class="pt-1">
                                <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide">
                                    <span class="text-brand-red">SOLAR WATER</span><br>
                                    <span class="text-gray-900">HEATING</span>
                                </h3>
                            </div>
                        </div>
                        <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">Eco-friendly
                            solar water heating systems for homes, hotels, hospitals and industries.</p>
                        <a href="#"
                            class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                            View Details <i class="ph ph-arrow-right text-base"></i>
                        </a>
                    </div>
                    <div class="absolute top-0 right-0 w-[55%] h-full z-0">
                        <div class="w-full h-full bg-white flex items-center justify-center">
                            <img src="assets/img/service/water.png" alt="Solar Water Heating"
                                class="w-full h-full object-cover mix-blend-multiply group-hover:scale-105 transition-transform duration-700">
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>


    
    <!-- WHY CHOOSE GENIUS SECTION -->
    <section id="why-choose-us" class="relative py-24 bg-[#1f1f1f] overflow-hidden flex items-center">

        <div
            class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 w-full grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-8 items-center">

            <!-- Left Column: Text & List -->
            <div class="max-w-lg animate-on-scroll">
                <h2 class="font-display font-bold text-4xl text-white mb-5 tracking-tight">
                    WHY CHOOSE
                    <span class="text-brand-red">GENIUS?</span>
                </h2>

                <p class="text-gray-300 text-base font-medium mb-10 leading-relaxed">
                    We deliver smart, reliable and cost-effective energy solutions tailored to your needs.
                </p>

                <!-- Features List -->
                <ul class="space-y-5">
                    <li class="flex items-center gap-4">
                        <div
                            class="flex-shrink-0 w-10 h-10 bg-white rounded-full flex items-center justify-center text-brand-red">
                            <i class="ph ph-shield-check text-2xl font-bold"></i>
                        </div>
                        <span class="text-white font-bold text-[15px] tracking-wide">High Quality & Reliable
                            Products</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <div
                            class="flex-shrink-0 w-10 h-10 bg-white rounded-full flex items-center justify-center text-brand-red">
                            <i class="ph ph-certificate text-2xl font-bold"></i>
                        </div>
                        <span class="text-white font-bold text-[15px] tracking-wide">Certified & Experienced
                            Engineers</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <div
                            class="flex-shrink-0 w-10 h-10 bg-white rounded-full flex items-center justify-center text-brand-red">
                            <i class="ph ph-truck text-2xl font-bold"></i>
                        </div>
                        <span class="text-white font-bold text-[15px] tracking-wide">On-time Delivery &
                            Installation</span>
                    </li>
                    <li class="flex items-center gap-4">
                        <div
                            class="flex-shrink-0 w-10 h-10 bg-white rounded-full flex items-center justify-center text-brand-red">
                            <i class="ph ph-headset text-2xl font-bold"></i>
                        </div>
                        <span class="text-white font-bold text-[15px] tracking-wide">Strong After-sales
                            Support</span>
                    </li>
                </ul>
            </div>

            <!-- Right Column: Infographic with Rotating Arch Animation -->
            <div class="relative w-full flex justify-center lg:justify-end animate-on-scroll delay-200">

                <!-- Added overflow-hidden here to perfectly crop the bottom half of the rotating circle -->
                <div class="relative flex items-end justify-center w-full max-w-[600px] h-[360px] pt-12">

                    <!-- Animated Orbiting Arch and Dots -->
                    <div
                        class="absolute bottom-28 left-1/2 -translate-x-1/2 translate-y-1/2 w-[700px] h-[700px] z-0 pointer-events-none">

                        <!-- The Spinning SVG -->
                        <svg viewBox="0 0 700 700" class="w-full h-full animate-[spin_20s_linear_infinite]">
                            <defs>
                                <!-- Glow filter for the dots -->
                                <filter id="red-glow" x="-20%" y="-20%" width="140%" height="140%">
                                    <feGaussianBlur stdDeviation="5" result="blur" />
                                    <feMerge>
                                        <feMergeNode in="blur" />
                                        <feMergeNode in="blur" />
                                        <feMergeNode in="SourceGraphic" />
                                    </feMerge>
                                </filter>
                            </defs>

                            <!-- The solid circular track -->
                            <circle cx="350" cy="350" r="320" fill="none" stroke="#E51921" stroke-width="1.5"
                                opacity="0.6" />

                            <!-- 8 Orbiting Glowing Red Dots placed evenly along the circle -->
                            <!-- Top -->
                            <circle cx="350" cy="30" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Top Right (45 deg) -->
                            <circle cx="576" cy="124" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Right -->
                            <circle cx="670" cy="350" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Bottom Right (135 deg) -->
                            <circle cx="576" cy="576" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Bottom -->
                            <circle cx="350" cy="670" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Bottom Left (225 deg) -->
                            <circle cx="124" cy="576" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Left -->
                            <circle cx="30" cy="350" r="5" fill="#E51921" filter="url(#red-glow)" />
                            <!-- Top Left (315 deg) -->
                            <circle cx="124" cy="124" r="5" fill="#E51921" filter="url(#red-glow)" />
                        </svg>
                    </div>

                    <!-- Flex Container for the 3 blocks -->
                    <div
                        class="flex items-end justify-center gap-0 w-full relative z-10 border-b-[3px] border-brand-red">

                        <!-- Left Block: States Served (White, Rounded Top) -->
                        <div
                            class="w-[30%] max-w-[170px] h-[210px] bg-white rounded-t-[100px] flex flex-col items-center justify-center p-4 text-center border-b-0 z-10 relative">
                            <div class="text-gray-900 mb-2">
                                <i class="ph ph-map-trifold text-3xl"></i>
                            </div>
                            <h4 class="font-display font-bold text-[28px] text-gray-900 mb-0.5">25+</h4>
                            <p class="text-[12px] text-gray-800 font-semibold tracking-wide">States<br>Served</p>
                        </div>

                        <!-- Center Block: Installations (Red, Pointed House-Shape Top) -->
                        <div class="w-[40%] max-w-[220px] h-[290px] bg-gradient-to-b from-[#E51921] to-[#990000] flex flex-col items-center justify-center p-6 text-center shadow-[0_15px_40px_rgba(229,25,33,0.3)] z-20 relative -mx-2 lg:-mx-3"
                            style="clip-path: polygon(50% 0%, 100% 12%, 100% 100%, 0% 100%, 0% 12%);">
                            <h4
                                class="font-display font-bold text-[2rem] sm:text-[2.25rem] text-white mb-1.5 leading-none mt-6 shadow-sm">
                                15000+</h4>
                            <p class="text-[12px] sm:text-[13px] text-white/95 font-semibold tracking-wide">
                                Installations<br>Completed</p>
                            <!-- Inner highlight overlay -->
                            <div class="absolute inset-0 bg-gradient-to-b from-white/10 to-transparent pointer-events-none"
                                style="clip-path: polygon(50% 0%, 100% 12%, 100% 100%, 0% 100%, 0% 12%);"></div>
                        </div>

                        <!-- Right Block: Projects (White, Rounded Top) -->
                        <div
                            class="w-[30%] max-w-[170px] h-[210px] bg-white rounded-t-[100px] flex flex-col items-center justify-center p-4 text-center border-b-0 z-10 relative">
                            <div class="text-gray-900 mb-2">
                                <i class="ph ph-factory text-3xl"></i>
                            </div>
                            <h4 class="font-display font-bold text-[28px] text-gray-900 mb-0.5">500+</h4>
                            <p class="text-[12px] text-gray-800 font-semibold tracking-wide">Projects<br>Delivered
                            </p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- INDUSTRIES WE POWER SECTION -->
    <section id="industries" class="relative py-20 lg:py-24 bg-[url('https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=2000&auto=format&fit=crop')] bg-cover bg-center bg-no-repeat bg-fixed overflow-hidden font-sans">

        <!-- Light Overlay to make text readable over the background image -->
        <div class="absolute inset-0 bg-[#FAFAFA]/90 backdrop-blur-[2px] z-0"></div>

        <!-- ================= MAIN CONTENT ================= -->
        <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10 w-full">

            <div class="text-center max-w-3xl mx-auto mb-4 animate-on-scroll is-visible">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <div class="flex items-center opacity-70">
                        <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                        <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -ml-1"></div>
                    </div>
                    <span class="text-brand-red font-bold text-sm tracking-widest uppercase">INDUSTRIES WE POWER</span>
                    <div class="flex items-center opacity-70">
                        <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -mr-1"></div>
                        <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                    </div>
                </div>

                <!-- Main Title -->
                <h2 class="font-display font-bold text-4xl text-brand-dark mb-5 tracking-tight">
                    Powering Every <span class="text-brand-red">Industry.</span>
                </h2>

                <!-- Subtitle -->
                <p class="text-gray-700 text-base font-normal max-w-2xl mx-auto mb-10">
                    Our energy solutions are built to meet the unique demands of diverse industries with reliability and efficiency.
                </p>
            </div>

            <!-- Industries Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 animate-on-scroll delay-100">

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Manufacturing.jpg"
                        alt="Manufacturing Industry"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Manufacturing</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Commercial.jpg"
                        alt="Commercial Industry"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Commercial</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Mining.jpg"
                        alt="Mining Industry"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Mining</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Oil.jpg"
                        alt="Oil & Gas Industry"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Oil & Gas</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Renewable.jpg"
                        alt="Renewable Energy"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Renewable Energy</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Healthcare.jpg"
                        alt="Healthcare Industry"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Healthcare</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Logistics.jpg"
                        alt="Logistics Industry"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Logistics</h3>
                        </div>
                    </div>
                </div>

                <div class="group relative rounded-2xl overflow-hidden h-[120px] shadow-sm hover:shadow-[0_10px_30px_rgba(0,0,0,0.12)] transition-shadow duration-300 cursor-pointer">
                    <!-- Image -->
                    <img src="assets/img/industrie/Data.jpg"
                        alt="Data Centers"
                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0A0C10]/95 via-[#0A0C10]/40 to-transparent"></div>
                    <!-- Content -->
                    <div class="absolute bottom-2 left-1/2 -translate-x-1/2 w-full px-4 flex items-center gap-4 transition-transform duration-300 group-hover:-translate-y-1">
                        <div class="bg-white/10 p-2 w-full rounded-lg flex items-center justify-center text-brand-red shadow-[0_4px_15px_rgba(0,0,0,0.15)] flex-shrink-0 backdrop-blur-sm">
                            <h3 class="text-white font-bold text-sm tracking-wide">Data Centers</h3>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FAQS SECTION -->
    <section id="faqs" class="relative py-10  bg-[#FAFAFA] overflow-clip">


        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

            <!-- Left Column: Titles & Features -->
            <div class="lg:col-span-5 animate-on-scroll sticky top-10 self-start">

                <!-- Subheading -->
                <div class="flex items-center gap-3 mb-4">
                    <span class="text-brand-red font-bold text-xs tracking-widest uppercase">FAQS</span>
                    <div class="h-px w-12 bg-brand-red"></div>
                </div>

                <!-- Main Title -->
                <h2
                    class="font-display font-bold text-[2.5rem] lg:text-[3rem] leading-[1.05] text-brand-dark mb-4 tracking-tight">
                    Frequently<br>
                    Asked <span class="text-brand-red">Questions</span>
                </h2>

                <!-- Bottom Red Line Decor -->
                <div class="h-[3px] w-12 bg-brand-red mb-6 rounded-full"></div>

                <!-- Description -->
                <p class="text-gray-600 text-[15px] leading-relaxed mb-10 max-w-sm font-medium">
                    Find answers to the most common questions about our products, services and solutions.
                </p>

                <a href="#"
                    class="bg-brand-red max-w-fit mt-4 text-white text-xs font-bold tracking-wide uppercase py-3 px-5 rounded-md flex items-center gap-2 hover:bg-brand-redHover transition-colors shadow-lg shadow-brand-red/30 border border-brand-red">
                    Ask a Question <i class="ph ph-arrow-right text-base"></i>
                </a>

            </div>

            <!-- Right Column: Accordion FAQS -->
            <div class="lg:col-span-7 relative z-20">

                <div id="faq-accordion" class="space-y-4">

                    <!-- FAQ Item 1 (Open by Default) -->
                    <div
                        class="faq-item is-open bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.06)] border-l-4 border-brand-red overflow-hidden transition-all duration-300">
                        <button
                            class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                            <div class="flex items-center gap-4 md:gap-5">
                                <div
                                    class="faq-num w-10 h-10 rounded-full bg-brand-red text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 shadow-sm flex-shrink-0">
                                    01</div>
                                <span
                                    class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">What
                                    products and solutions does Genius offer?</span>
                            </div>
                            <div
                                class="faq-icon w-8 h-8 rounded-full bg-brand-red text-white flex items-center justify-center transition-colors duration-300 flex-shrink-0 shadow-sm">
                                <i class="ph ph-minus font-bold text-sm"></i>
                            </div>
                        </button>
                        <!-- Content Area -->
                        <div class="faq-content overflow-hidden transition-[max-height] duration-500 ease-in-out"
                            style="max-height: 500px;">
                            <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                                <!-- Faint red icon circle -->
                                <div
                                    class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                    <i class="ph ph-solar-panel text-[28px]"></i>
                                </div>
                                <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                    We offer a wide range of energy solutions including solar systems, battery
                                    storage, UPS, inverters, and power backup solutions for residential, commercial
                                    and industrial applications.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div
                        class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                        <button
                            class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                            <div class="flex items-center gap-4 md:gap-5">
                                <div
                                    class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                    02</div>
                                <span
                                    class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">Are
                                    your systems suitable for both homes and businesses?</span>
                            </div>
                            <div
                                class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                                <i class="ph ph-plus font-bold text-sm"></i>
                            </div>
                        </button>
                        <div
                            class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                            <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                                <div
                                    class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                    <i class="ph ph-buildings text-[28px]"></i>
                                </div>
                                <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                    Yes, our energy systems are highly scalable and can be customized to meet the
                                    power demands of individual households as well as large-scale industrial
                                    complexes.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div
                        class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                        <button
                            class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                            <div class="flex items-center gap-4 md:gap-5">
                                <div
                                    class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                    03</div>
                                <span
                                    class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">How
                                    long does installation take?</span>
                            </div>
                            <div
                                class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                                <i class="ph ph-plus font-bold text-sm"></i>
                            </div>
                        </button>
                        <div
                            class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                            <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                                <div
                                    class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                    <i class="ph ph-clock text-[28px]"></i>
                                </div>
                                <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                    Installation times vary depending on the complexity of the project. Standard
                                    residential systems typically take 1-3 days, while larger commercial projects
                                    may take several weeks.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div
                        class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                        <button
                            class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                            <div class="flex items-center gap-4 md:gap-5">
                                <div
                                    class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                    04</div>
                                <span
                                    class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">Do
                                    you provide after-sales support?</span>
                            </div>
                            <div
                                class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                                <i class="ph ph-plus font-bold text-sm"></i>
                            </div>
                        </button>
                        <div
                            class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                            <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                                <div
                                    class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                    <i class="ph ph-wrench text-[28px]"></i>
                                </div>
                                <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                    Absolutely. We offer comprehensive 24/7 after-sales support, maintenance
                                    contracts, and rapid response teams to ensure your system operates at peak
                                    efficiency.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 5 -->
                    <div
                        class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                        <button
                            class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                            <div class="flex items-center gap-4 md:gap-5">
                                <div
                                    class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                    05</div>
                                <span
                                    class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">What
                                    is the warranty on your products?</span>
                            </div>
                            <div
                                class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                                <i class="ph ph-plus font-bold text-sm"></i>
                            </div>
                        </button>
                        <div
                            class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                            <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                                <div
                                    class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                    <i class="ph ph-shield-star text-[28px]"></i>
                                </div>
                                <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                    Our products come with industry-leading warranties. Solar panels typically carry
                                    a 25-year performance warranty, while inverters and batteries range from 5 to 10
                                    years depending on the model.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 6 -->
                    <div
                        class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                        <button
                            class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                            <div class="flex items-center gap-4 md:gap-5">
                                <div
                                    class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                    06</div>
                                <span
                                    class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">Can
                                    I get a customized energy solution?</span>
                            </div>
                            <div
                                class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                                <i class="ph ph-plus font-bold text-sm"></i>
                            </div>
                        </button>
                        <div
                            class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                            <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                                <div
                                    class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                    <i class="ph ph-sliders-horizontal text-[28px]"></i>
                                </div>
                                <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                    Yes, our engineering team specializes in designing bespoke energy solutions
                                    tailored precisely to your energy consumption profiles, space availability, and
                                    budget requirements.
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- READY TO POWER / CTA SECTION -->
    <section id="cta-section" class="py-16 bg-[#FAFAFA] relative overflow-hidden">
        <div class="max-w-[1400px] mx-auto px-6 lg:px-8">

            <!-- Main Dark Card Container -->
            <div
                class="relative bg-[#0B0D14] rounded-[2rem] overflow-hidden border border-white/10 shadow-[0_20px_50px_rgba(0,0,0,0.3)]">

                <div class="absolute inset-0 z-0">
                    <img src="assets/img/cta.png" alt="Background Placeholder"
                        class="w-full h-full object-cover opacity-80 mix-blend-lighten">
                </div>

                <div class="relative z-10 p-8 md:p-12 lg:p-16 flex flex-col">

                    <!-- Top Content Area -->
                    <div class="max-w-2xl">

                        <!-- Eyebrow Text -->
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-8 h-[1px] bg-brand-red"></div>
                            <span class="text-white font-bold text-[11px] tracking-widest uppercase">
                                LET'S <span class="text-brand-red">POWER</span> A BETTER TOMORROW
                            </span>
                        </div>

                        <!-- Main Heading -->
                        <h2 class="font-display font-bold text-4xl leading-[1.1] text-white mb-6 tracking-tight">
                            Ready to Power a <br>
                            <span class="text-brand-red">Smarter</span> Tomorrow?
                        </h2>

                        <!-- Paragraph -->
                        <p class="text-gray-300 text-base leading-relaxed mb-10 max-w-lg font-medium">
                            Partner with Genius (Bharat Power Engineer) for reliable, innovative and future-ready
                            energy solutions.
                        </p>

                        <!-- CTA Buttons Row -->
                        <div class="flex flex-wrap items-center gap-8">

                            <!-- Primary Button (Get in Touch) -->
                            <a href="#"
                                class="group relative inline-flex items-center gap-4 bg-gradient-to-r from-[#E51921] to-[#990000] p-1.5 pl-7 rounded-full shadow-[0_0_20px_rgba(229,25,33,0.3)] border border-white/10 hover:shadow-[0_0_30px_rgba(229,25,33,0.5)] transition-all duration-300">
                                <span class="text-white text-[13px] font-bold tracking-wide uppercase">GET IN
                                    TOUCH</span>
                                <div
                                    class="w-9 h-9 bg-white rounded-full flex items-center justify-center text-brand-red group-hover:scale-105 transition-transform duration-300">
                                    <i class="ph ph-arrow-right text-lg font-bold"></i>
                                </div>
                            </a>

                            <!-- Secondary Contact (Call Us) -->
                            <div class="flex items-center gap-4">
                                <div
                                    class="w-12 h-12 rounded-full border border-gray-600 flex items-center justify-center flex-shrink-0 bg-white/5">
                                    <i class="ph ph-phone text-white text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] text-gray-400 font-medium tracking-wide mb-0.5">Call Us
                                        Now</p>
                                    <h4
                                        class="font-display font-bold text-lg text-white tracking-wide leading-none">
                                        +91 99940 84444</h4>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </section>


    <!-- TESTIMONIALS SECTION -->
    <section id="testimonials" class="relative py-10 bg-[#FAFAFA] overflow-hidden flex flex-col items-center">

        <div class="max-w-[1400px] w-full mx-auto px-6 lg:px-12 relative z-10">

            <div class="text-center max-w-3xl mx-auto mb-4 animate-on-scroll is-visible">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <div class="flex items-center opacity-70">
                        <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                        <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -ml-1"></div>
                    </div>
                    <span class="text-brand-red font-bold text-sm tracking-widest uppercase">Testimonials</span>
                    <div class="flex items-center opacity-70">
                        <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -mr-1"></div>
                        <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                    </div>
                </div>

                <!-- Main Title -->
                <h2 class="font-display font-bold text-4xl  text-brand-dark mb-5 tracking-tight">
                    Trusted by Clients. <span class="text-brand-red">Proven by Results.</span>
                </h2>

                <!-- Subtitle -->
                <p class="text-gray-700 text-base font-normal max-w-2xl mx-auto">
                    Here's what our clients say about partnering with Genius<br class="hidden sm:block"> for their
                    energy solutions.
                </p>
            </div>

            <!-- Carousel Wrapper -->
            <div class="relative w-full px-2 sm:px-14 lg:px-16">

                <!-- Swiper Container -->
                <div class="swiper testimonial-swiper">
                    <div class="swiper-wrapper">

                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <div
                                class="testimonial-card border border-red-100 relative bg-white rounded-[20px] p-6 shadow-sm border border-gray-100">

                                <!-- Inline Quote Icon -->
                                <div class="mb-6">
                                    <i class="ph-fill ph-quotes text-brand-red text-[32px]"></i>
                                </div>

                                <!-- Quote Text -->
                                <p
                                    class="text-sm text-gray-700 leading-[1.8] mb-8 flex-grow font-medium relative z-10">
                                    Genius (Bharat Power Engineer) delivered a reliable and efficient solution that
                                    exceeded our expectations. Their expertise and support throughout the project
                                    were truly exceptional.
                                </p>

                                <!-- Profile Area -->
                                <div class="flex items-center gap-4 relative z-10 mt-auto">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=150&auto=format&fit=crop"
                                        alt="Ramesh Kumar" class="w-12 h-12 rounded-full object-cover shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-[15px] mb-0.5 tracking-tight">Ramesh
                                            Kumar</h4>
                                        <p class="text-[12px] text-gray-500 font-medium leading-tight">Project
                                            Manager<br>Sunrise Industries</p>
                                    </div>
                                </div>

                                <!-- Faint Background Quote Watermark -->
                                <i
                                    class="ph-fill ph-quotes absolute bottom-6 right-6 text-[80px] text-red-50 opacity-60 z-0 rotate-180 pointer-events-none"></i>
                            </div>
                        </div>

                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <div
                                class="testimonial-card border border-red-100 relative bg-white rounded-[20px] p-6 shadow-sm border border-gray-100">

                                <!-- Inline Quote Icon -->
                                <div class="mb-6">
                                    <i class="ph-fill ph-quotes text-brand-red text-[32px]"></i>
                                </div>

                                <!-- Quote Text -->
                                <p
                                    class="text-sm text-gray-700 leading-[1.8] mb-8 flex-grow font-medium relative z-10">
                                    From consultation to commissioning, the team at Genius showed unmatched
                                    dedication and technical excellence. Their energy solutions have improved our
                                    efficiency and reduced operational costs significantly.
                                </p>

                                <!-- Profile Area -->
                                <div class="flex items-center gap-4 relative z-10 mt-auto">
                                    <img src="https://images.unsplash.com/photo-1557862921-37829c790f19?q=80&w=150&auto=format&fit=crop"
                                        alt="Arvind Sharma" class="w-12 h-12 rounded-full object-cover shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-[15px] mb-0.5 tracking-tight">Arvind
                                            Sharma</h4>
                                        <p class="text-[12px] text-gray-500 font-medium leading-tight">Head of
                                            Operations<br>TechnoBuild Pvt. Ltd.</p>
                                    </div>
                                </div>

                                <!-- Faint Background Quote Watermark -->
                                <i
                                    class="ph-fill ph-quotes absolute bottom-6 right-6 text-[80px] text-red-50 opacity-60 z-0 rotate-180 pointer-events-none"></i>
                            </div>
                        </div>

                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <div
                                class="testimonial-card border border-red-100 relative bg-white rounded-[20px] p-6 shadow-sm border border-gray-100">

                                <!-- Inline Quote Icon -->
                                <div class="mb-6">
                                    <i class="ph-fill ph-quotes text-brand-red text-[32px]"></i>
                                </div>

                                <!-- Quote Text -->
                                <p
                                    class="text-sm text-gray-700 leading-[1.8] mb-8 flex-grow font-medium relative z-10">
                                    Professional, responsive, and result-driven - that's how I would describe the
                                    team. Genius is our go-to partner for all our power and energy infrastructure
                                    needs.
                                </p>

                                <!-- Profile Area -->
                                <div class="flex items-center gap-4 relative z-10 mt-auto">
                                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=150&auto=format&fit=crop"
                                        alt="Priya Nair" class="w-12 h-12 rounded-full object-cover shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-[15px] mb-0.5 tracking-tight">Priya
                                            Nair</h4>
                                        <p class="text-[12px] text-gray-500 font-medium leading-tight">Managing
                                            Director<br>Nair Infra Solutions</p>
                                    </div>
                                </div>

                                <!-- Faint Background Quote Watermark -->
                                <i
                                    class="ph-fill ph-quotes absolute bottom-6 right-6 text-[80px] text-red-50 opacity-60 z-0 rotate-180 pointer-events-none"></i>
                            </div>
                        </div>

                        <!-- Slide 4 -->
                        <div class="swiper-slide">
                            <div
                                class="testimonial-card border border-red-100 relative bg-white rounded-[20px] p-6 shadow-sm border border-gray-100">

                                <!-- Inline Quote Icon -->
                                <div class="mb-6">
                                    <i class="ph-fill ph-quotes text-brand-red text-[32px]"></i>
                                </div>

                                <!-- Quote Text -->
                                <p
                                    class="text-sm text-gray-700 leading-[1.8] mb-8 flex-grow font-medium relative z-10">
                                    Their comprehensive approach to energy management has revolutionized how we
                                    operate our manufacturing units. Absolute professionals from start to finish.
                                </p>

                                <!-- Profile Area -->
                                <div class="flex items-center gap-4 relative z-10 mt-auto">
                                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?q=80&w=150&auto=format&fit=crop"
                                        alt="Suresh Menon" class="w-12 h-12 rounded-full object-cover shadow-sm">
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-[15px] mb-0.5 tracking-tight">Suresh
                                            Menon</h4>
                                        <p class="text-[12px] text-gray-500 font-medium leading-tight">Plant
                                            Head<br>Apex Manufacturing</p>
                                    </div>
                                </div>

                                <!-- Faint Background Quote Watermark -->
                                <i
                                    class="ph-fill ph-quotes absolute bottom-6 right-6 text-[80px] text-red-50 opacity-60 z-0 rotate-180 pointer-events-none"></i>
                            </div>
                        </div>

                    </div>

                    <!-- Swiper Pagination -->
                    <div class="swiper-pagination !bottom-0"></div>

                </div>

                <!-- Custom Navigation Buttons -->
                <div class="testi-prev testi-nav-btn hidden sm:flex">
                    <i class="ph-bold ph-caret-left text-xl"></i>
                </div>
                <div class="testi-next testi-nav-btn hidden sm:flex">
                    <i class="ph-bold ph-caret-right text-xl"></i>
                </div>

            </div>

        </div>
    </section>

</main>

<?php include 'footer.php'; ?>