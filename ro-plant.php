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
                RO Plant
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
">Reverse Osmosis Plant</span>
            </div>

        </div>
    </div>
</section>

<!-- RO PLANT HERO SECTION -->
<section class="relative w-full bg-[#F8F9FA] overflow-hidden font-sans flex items-center">

    <!-- ================= MAIN CONTENT ================= -->
    <div class="max-w-[1400px] w-full mx-auto px-6 lg:px-10 relative z-10 flex flex-col lg:flex-row items-stretch pb-[120px] lg:pb-[140px] pt-12">

        <!-- ================= LEFT COLUMN: TYPOGRAPHY & IMAGE ================= -->
        <div class="w-full lg:w-[45%] flex flex-col relative z-10">

            <!-- Headlines -->
            <h1 class="font-display font-bold text-4xl text-brand-dark mb-5 tracking-tight">
                <span class="text-[#CC1016]">RO</span> <span class="text-[#1A1A1A]">PLANT</span>
            </h1>

            <h3 class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                Pure Water. Better Life.
            </h3>

            <!-- Red Divider -->
            <div class="w-12 h-[3px] bg-[#CC1016] mb-10"></div>

            <!-- Product Image -->
            <div class="relative w-full">
                <!-- Replace src with your actual RO Plant PNG -->
                <img src="assets/img/ro-plant.png"
                    alt="Genius RO Plant System"
                    class="w-full h-auto object-contain drop-shadow-[0_20px_30px_rgba(0,0,0,0.15)] relative z-10">
            </div>

        </div>

        <!-- ================= RIGHT COLUMN: FEATURES & TEXT ================= -->
        <div class="w-full lg:w-[55%] flex flex-col justify-center xl:pl-12 mt-12 lg:mt-0 relative z-10">

            <!-- Paragraph Items with Circular Icons -->
            <div class="flex flex-col gap-6 lg:gap-8 mb-10">

                <!-- Item 1 -->
                <div class="flex items-start gap-5">
                    <div class="w-[52px] h-[52px] rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-sm bg-white mt-0.5">
                        <i class="ph ph-drop text-[26px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-[1.7] font-medium pr-4">
                        <span class="font-bold text-[#CC1016]">GENIUS</span> water purification plants are fabricated by using qualitative material and hi-tech machines, these water plants are successfully catering diverse customers. We also have customized turnkey based water plants as per client specification and requirements.
                    </p>
                </div>

                <!-- Item 2 -->
                <div class="flex items-start gap-5">
                    <div class="w-[52px] h-[52px] rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-sm bg-white mt-0.5">
                        <i class="ph ph-gear text-[26px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-[1.7] font-medium pr-4">
                        Keeping track of latest market development we are devotedly engaged in offering a wide assortment of Industrial RO Plant. The offered plant is manufactured using basic raw material and technically advanced tools in adherence with set industrial norms.
                    </p>
                </div>

                <!-- Item 3 -->
                <div class="flex items-start gap-5">
                    <div class="w-[52px] h-[52px] rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-sm bg-white mt-0.5">
                        <i class="ph ph-users-three text-[26px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-[1.7] font-medium pr-4">
                        We offer this plant in various specifications for our clients to choose from. It is widely used in a number of commercial water treating units. Clients can avail this plant from us at market leading prices.
                    </p>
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
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Robust<br>Construction</span>
                    </div>

                    <!-- Feature 2 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-wrench text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Easy To<br>Install</span>
                    </div>

                    <!-- Feature 3 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-cube text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Compact<br>Designs</span>
                    </div>

                    <!-- Feature 4 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-clock-counter-clockwise text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Long<br>Life</span>
                    </div>

                    <!-- Feature 5 -->
                    <div class="flex flex-col items-center text-center px-2">
                        <div class="text-[#1A1A1A] mb-3 relative">
                            <i class="ph ph-sliders-horizontal text-[32px]"></i>
                            <div class="absolute -top-1 -right-1 w-2 h-2 rounded-full bg-[#CC1016]"></div>
                        </div>
                        <span class="text-[10px] font-bold text-gray-800 uppercase tracking-wide leading-[1.3]">Smooth<br>Functionality</span>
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

    <!-- ================= BOTTOM DARK BANNER ================= -->
    <div class="absolute bottom-0 right-0 w-full h-auto md:h-[110px] z-30 flex">

      
        <!-- Main Dark Background (Slightly offset to reveal red left border) -->
        <div class="absolute inset-0 bg-[#1A1A1A]">

            <div class="w-full h-full flex flex-col md:flex-row items-center justify-between pl-16 pr-8 py-6 md:py-0 gap-6 md:gap-0">

                <!-- Text Area -->
                <div class="flex flex-col">
                    <p class="text-white text-[11px] lg:text-[12px] font-semibold tracking-wide uppercase leading-tight mb-1">Our Portfolio Of</p>
                    <p class="text-[#CC1016] text-[14px] lg:text-[15px] font-bold tracking-wide uppercase leading-tight mb-1">Water Products Range</p>
                    <p class="text-white text-[11px] lg:text-[12px] font-semibold tracking-wide uppercase leading-tight">Is Having</p>
                </div>

                <!-- Product Categories -->
                <div class="flex flex-row gap-6 lg:gap-10">

                    <!-- Domestic -->
                    <div class="flex items-center gap-3 lg:gap-4">
                        <div class="w-[46px] h-[46px] rounded-full bg-white flex items-center justify-center text-gray-900 shadow-lg flex-shrink-0">
                            <i class="ph ph-house text-[24px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="text-[#CC1016] font-bold text-[13px] uppercase tracking-wide leading-tight mb-0.5">Domestic</h5>
                            <p class="text-white font-medium text-[10px] uppercase tracking-wide leading-tight">Reverse Osmosis<br>Plants</p>
                        </div>
                    </div>

                    <!-- Divider line (mobile hidden) -->
                    <div class="hidden sm:block w-[1px] h-10 bg-white/20"></div>

                    <!-- Industrial -->
                    <div class="flex items-center gap-3 lg:gap-4">
                        <div class="w-[46px] h-[46px] rounded-full bg-white flex items-center justify-center text-gray-900 shadow-lg flex-shrink-0">
                            <i class="ph ph-factory text-[24px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="text-[#CC1016] font-bold text-[13px] uppercase tracking-wide leading-tight mb-0.5">Industrial</h5>
                            <p class="text-white font-medium text-[10px] uppercase tracking-wide leading-tight">Reverse Osmosis<br>Plants</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

</section>
 

<?php include 'footer.php'; ?>