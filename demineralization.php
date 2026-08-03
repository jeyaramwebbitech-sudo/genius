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
                Demineralization (DM) Water Treatment Plants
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
                <span class="text-brand-red">Demineralization (DM) Water Treatment Plants</span>
            </div>

        </div>
    </div>
</section>

<!-- RO PLANT HERO SECTION -->
<section class="relative w-full bg-[#F8F9FA] overflow-hidden font-sans flex items-center">

    <!-- ================= MAIN CONTENT ================= -->
    <div class="max-w-[1400px] w-full mx-auto px-6 lg:px-10 relative z-10 flex flex-col lg:flex-row items-stretch py-10">

        <!-- ================= LEFT COLUMN: TYPOGRAPHY & IMAGE ================= -->
        <div class="w-full lg:w-[35%] flex flex-col relative z-10">

            <!-- Headlines -->
            <h1 class="font-display font-bold text-4xl text-brand-dark mb-5 tracking-tight">
                <span class="text-[#CC1016]">Demineralization (DM)</span> <span class="text-[#1A1A1A]">Water Treatment Plants</span>
            </h1>

            <!-- Red Divider -->
            <div class="w-12 h-[3px] bg-[#CC1016] mb-10"></div>

            <!-- Product Image -->
            <div class="relative w-full">
                <!-- Replace src with your actual RO Plant PNG -->
                <img src="assets/img/water-soft.png"
                    alt="Genius RO Plant System"
                    class="w-full h-auto object-contain drop-shadow-[0_20px_30px_rgba(0,0,0,0.15)] relative z-10">
            </div>

        </div>

        <!-- ================= RIGHT COLUMN: FEATURES & TEXT ================= -->
        <div class="w-full lg:w-[65%] flex flex-col justify-center xl:pl-12 mt-12 lg:mt-0 relative z-10">

            <!-- Paragraph Items with Circular Icons -->
            <div class="flex flex-col gap-6 lg:gap-8 mb-10">

                <!-- Item 1 -->
                <div class="flex items-start gap-5">
                    <div class="w-[52px] h-[52px] rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-sm bg-white mt-0.5">
                        <i class="ph ph-drop text-[26px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-[1.7] font-medium pr-4">
                        De-mineralization technology is the proven process for treatment of water. A DM Water System produces mineral free water by operating on the principles of ion exchange, Degasification, and polishing. Demineralized Water System finds wide application in the field of steam, power, process, and cooling.
                    </p>
                </div>


                <!-- Item 2 -->
                <div class="flex items-start gap-5">
                    <div class="w-[54px] h-[54px] rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] flex-shrink-0 bg-white shadow-sm mt-1">
                        <!-- Custom Molecule/Ion SVG -->
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="3"></circle>
                            <circle cx="4" cy="4" r="2"></circle>
                            <circle cx="20" cy="4" r="2"></circle>
                            <circle cx="4" cy="20" r="2"></circle>
                            <circle cx="20" cy="20" r="2"></circle>
                            <line x1="5.5" y1="5.5" x2="10" y2="10"></line>
                            <line x1="18.5" y1="5.5" x2="14" y2="10"></line>
                            <line x1="5.5" y1="18.5" x2="10" y2="14"></line>
                            <line x1="18.5" y1="18.5" x2="14" y2="14"></line>
                        </svg>
                    </div>
                    <div class="flex flex-col gap-1.5">
                        <p class="text-gray-800 text-[13.5px] sm:text-[14px] leading-[1.6] font-medium pr-2">
                            There are two basic types of resin - cation-exchange and anion-exchange resins.
                        </p>
                        <p class="text-gray-800 text-[13.5px] sm:text-[14px] leading-[1.6] font-medium pr-2">
                            <span class="text-[#CC1016] font-bold">Cation exchange resins</span> will release Hydrogen (H+) ions or other positively charged ions in exchange for impurity cations present in the water.
                        </p>
                        <p class="text-gray-800 text-[13.5px] sm:text-[14px] leading-[1.6] font-medium pr-2">
                            <span class="text-[#CC1016] font-bold">Anion exchange resins</span> will release hydroxyl (OH-) ions or other negatively charged ions in exchange for impurity anions present in the water.
                        </p>
                    </div>
                </div>

            </div>

            <!-- Features Light Gray Box -->
            <div class="relative bg-gradient-to-b from-[#F5F5F5] to-[#EBEBEB] rounded-xl border border-white shadow-[0_10px_30px_rgba(0,0,0,0.05)] pt-16 pb-8 px-4 sm:px-8">

                <!-- Features Header Ribbon (Overlapping top left) -->
                <div class="absolute top-0 left-0 w-[240px] h-[45px] z-10 flex">
                    <!-- Dark Shadow / Base Accent behind ribbon -->
                    <div class="absolute top-0 left-0 w-full h-full bg-[#1A1A1A]" style="clip-path: polygon(0 0, 100% 0, 88% 100%, 0 100%);"></div>
                    <!-- Main Red Gradient Ribbon -->
                    <div class="absolute top-0 left-0 w-[96%] h-full bg-gradient-to-r from-[#990000] to-[#CC1016] flex items-center pl-8" style="clip-path: polygon(0 0, 100% 0, 88% 100%, 0 100%);">
                        <h4 class="text-white font-bold text-[18px] tracking-widest uppercase mt-0.5">Features</h4>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-y-6 gap-x-2 divide-x divide-gray-300/50">

                    <!-- Feature 1 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-shield-check text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">High Purity<br>Water</span>
                    </div>

                    <!-- Feature 2 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-arrows-clockwise text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Efficient Ion<br>Exchange</span>
                    </div>

                    <!-- Feature 3 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-gear text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Reliable<br>Performance</span>
                    </div>

                    <!-- Feature 4 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-wrench text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Low<br>Maintenance</span>
                    </div>

                    <!-- Feature 5 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-clock-counter-clockwise text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Long<br>Service Life</span>
                    </div>

                    <!-- Feature 6 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-arrows-out text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Wide<br>Application</span>
                    </div>

                </div>
            </div>

        </div>

    </div>

</section>


<!-- FEATURES HIGHLIGHT STRIP -->
<section class="py-8 pt-0 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-6">

        <!-- Main Card Container -->
        <div class="bg-white rounded-[16px] shadow-[0_4px_15px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">

            <!-- Flex Container for Columns with Dividers -->
            <div class="flex flex-col lg:flex-row divide-y lg:divide-y-0 lg:divide-x divide-gray-200">

                <!-- Feature 1: Reliable Power -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <svg width="32" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 2.5c-2 2.5-6 7.5-6 11.5a6 6 0 1 0 12 0c0-4-4-9-6-11.5z"></path>
                                <path d="M12 10v6"></path>
                                <path d="M9 13h6"></path>
                            </svg>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                Mineral Free Water
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Removes dissolved salts and impurities effectively.
                        </p>
                    </div>
                </div>

                <!-- Feature 2: Extended Life -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <!-- Clock with circular arrow -->
                        <i class="ph ph-shield-check text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                Equipment Protection
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Prevents scale, corrosion and deposits.
                        </p>
                    </div>
                </div>

                <!-- Feature 3: Wide Range -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <i class="ph ph-thumbs-up text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                High Efficiency
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Ensures consistent quality for critical applications.
                        </p>
                    </div>
                </div>

                <!-- Feature 4: High Efficiency -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <i class="ph ph-hand-coins text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                Cost Effective
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Reduces maintenance and downtime.
                        </p>
                    </div>
                </div> 

            </div>

        </div>
    </div>
</section>
 

<?php include 'footer.php'; ?>