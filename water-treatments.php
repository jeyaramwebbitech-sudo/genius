<?php include 'header.php'; ?>

<!-- PAGE BREADCRUMB BANNER -->
<section class="relative w-full bg-[#0d1627] overflow-hidden">
    <!-- Rounded wrapper if you want it boxed like the image, otherwise remove 'rounded-2xl' and 'mx-auto max-w-[...]' to make it full width -->
    <div class="max-w-[1400px] mx-auto w-full relative overflow-hidden ">

        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <!-- Replace with your actual industrial/factory background image -->
            <img src="assets/img/breadcrumbs.png"
                alt="Industrial Background"
                class="w-full h-full object-cover object-right mix-blend-luminosity">

            <!-- Gradient Overlay (Solid Dark Blue fading to transparent on the right) -->
            <div class="absolute inset-0 bg-gradient-to-r from-[#0d1627] via-[#0d1627]/50 to-[#0d1627]/0"></div>
            <!-- Top/Bottom faint darkening for depth -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#0d1627]/30 to-transparent"></div>
        </div>

        <!-- Content Area -->
        <div class="relative z-10 px-8 sm:px-12 lg:px-16 py-14 sm:py-16 lg:py-20 flex flex-col justify-center min-h-[220px]">

            <!-- Page Title -->
            <h1 class="font-display font-bold text-4xl sm:text-5xl text-white mb-4 tracking-tight">
                Water Treatments
            </h1>

            <!-- Red Accent Divider -->
            <div class="w-10 h-[3px] bg-brand-red mb-6 rounded-full"></div>

            <!-- Breadcrumbs -->
            <div class="flex items-center gap-3 text-sm sm:text-base font-medium">
                <!-- Home Link -->
                <a href="#" class="text-white hover:text-brand-red transition-colors flex items-center gap-2">
                    <i class="ph ph-house text-lg mb-0.5"></i> Home
                </a>

                <!-- Separator -->
                <i class="ph ph-caret-right text-brand-red text-sm mt-0.5"></i>

                <!-- Current Page -->
                <span style="color: #ff0000;
">Water Treatments</span>
            </div>

        </div>
    </div>
</section>

<!-- SERVICES SECTION -->
<section id="services" class="py-20 lg:py-24 bg-[#FAFAFA] relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">

        <!-- Section Heading -->
        <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
            <!-- Main Title -->
            <h2 class="font-display font-bold text-4xl  text-brand-red mb-5 tracking-tight">
                Water Treatments
            </h2>

            <!-- Subtitle -->
            <p class="text-gray-700 text-base font-normal max-w-3xl mx-auto">
                Delivering efficient and sustainable water treatment solutions with high-performance RO plants, softeners, demineralization systems, and complete purification processes for homes, businesses, and industries.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-6 lg:gap-8">

            <!-- Card 1: RO Plant -->
            <div
                class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll">
                <!-- Left Content -->
                <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col justify-center">
                    <div class="flex items-start gap-4 mb-3">
                        <div class="pt-1">
                            <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide uppercase">
                                <span class="text-brand-red">RO  </span>
                                <span class="text-gray-900">Plant</span>
                            </h3>
                        </div> 
                    </div>
                    <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">High-efficiency reverse osmosis systems designed for maximum water purity and long-term reliability.</p>
                    <a href="ro-plant.php"
                        class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                        View Details <i class="ph ph-arrow-right text-base"></i>
                    </a>
                </div>
                <!-- Right Slanted Image -->
                <div class="absolute top-0 right-0 w-[55%] h-full z-0 flex items-center justify-center overflow-hidden">
                    <img src="assets/img/ro-plant.png" alt="RO Plant Solutions"
                        class="w-[85%] object-cover group-hover:scale-105 transition-transform duration-700">
                </div>
                <!-- Action Button -->

            </div>

            <!-- Card 2: Water Softening -->
            <div class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll">
                <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col justify-center">
                    <div class="flex items-start gap-4 mb-3">
                        <div class="pt-1">
                            <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide uppercase">
                                <span class="text-brand-red">Water Softening  </span>
                                <span class="text-gray-900">Plants</span>
                            </h3>
                        </div>
                    </div>
                    <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">Advanced water softening systems for reliable scale prevention, equipment protection and optimized usage.</p>
                    <a href="water-softening-plants.php"
                        class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                        View Details <i class="ph ph-arrow-right text-base"></i>
                    </a>
                </div>
                <div class="absolute top-0 right-0 w-[55%] h-full z-0 flex items-center justify-center overflow-hidden">
                    <img src="assets/img/water-soft.png" alt="Water Softening Solutions"
                        class="w-[70%] rounded-xl object-cover group-hover:scale-105 transition-transform duration-700">
                </div>

            </div>

            <!-- Card 3: Demineralization Plant -->
            <div class="relative bg-white rounded-[20px] border border-red-100 shadow-[0_4px_24px_rgb(0,0,0,0.04)] overflow-hidden h-[240px] group hover:shadow-[0_8px_32px_rgb(0,0,0,0.08)] transition-all duration-300 animate-on-scroll">
                <div class="relative z-10 w-full max-w-[60%] p-6 lg:p-7 h-full flex flex-col justify-center">
                    <div class="flex items-start gap-4 mb-3">
                        <div class="pt-1">
                            <h3 class="font-display font-bold text-[15px] leading-[1.2] tracking-wide uppercase">
                                <span class="text-brand-red">Demineralization   </span>
                                <span class="text-gray-900">Plant</span>
                            </h3>
                        </div>
                    </div>
                    <p class="text-[12px] text-gray-500 mb-4 leading-relaxed pr-2 font-medium">High-performance DM plants designed to produce ultra-pure water for specialized industrial applications.</p>
                    <a href="demineralization.php"
                        class="bg-white/90 max-w-fit backdrop-blur-md text-gray-900 text-xs font-semibold tracking-wide py-1 px-2 rounded-md flex items-center gap-2 hover:bg-white transition-colors border border-gray-300 shadow-sm group-hover:bg-brand-red group-hover:text-white transition-colors duration-300">
                        View Details <i class="ph ph-arrow-right text-base"></i>
                    </a>
                </div>
                <div class="absolute top-0 right-0 w-[55%] h-full z-0 flex items-center justify-center overflow-hidden">
                    <img src="assets/img/water-soft.png" alt="Demineralization Solutions"
                        class="w-[70%] rounded-xl object-cover group-hover:scale-105 transition-transform duration-700">
                </div>

            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>