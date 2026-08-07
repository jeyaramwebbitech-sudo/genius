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
                Automotive Batteries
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
">Automotive Batteries</span>
            </div>

        </div>
    </div>
</section>
 
<!-- PRODUCT HERO BANNER SECTION -->
<section class="relative py-10 bg-gradient-to-r from-[#ffffff] to-[#f7f8f9] overflow-hidden flex items-center border-b border-gray-200 font-sans">
    <!-- Main Content Container -->
    <div class="max-w-[1400px] mx-auto px-6 lg:px-12 w-full relative z-10 flex flex-col lg:flex-row items-center">
        <!-- Left Content Area -->
        <div class="w-full lg:w-[55%]">
            <!-- Main Title -->
            <h1 class="font-display font-bold text-4xl text-brand-dark mb-5 tracking-tight">
                 <span class="text-brand-red">AUTOMOTIVE </span>BATTERIES
            </h1>

            <!-- Subtitle with Pipe Separators -->
            <div class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                <span>Power You Can Rely On. </span>
                <span class="text-[#CC1016]">•</span>
                <span>Miles You Can Trust.</span> 
            </div>

            <!-- Features List -->
            <div class="flex flex-col gap-4">
                
                <!-- Feature Item 1 -->
                <div class="flex items-start gap-4 sm:gap-6">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white border border-gray-100 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex items-center justify-center text-[#CC1016] flex-shrink-0">
                        <i class="ph ph-shield-check text-[24px] sm:text-[28px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-relaxed font-medium pt-1 max-w-[600px]">
                        Genius Batteries are pleased to introduce ourselves as one of the leading and growing Manufacture and Sales, Service Provider, having ISO 9001-2008 certification. We proud to have more than 1,00,000 satisfied customers.
                    </p>
                </div>

                <!-- Feature Item 2 -->
                <div class="flex items-start gap-4 sm:gap-6">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white border border-gray-100 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex items-center justify-center text-[#CC1016] flex-shrink-0">
                        <i class="ph ph-factory text-[24px] sm:text-[28px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-relaxed font-medium pt-1 max-w-[600px]">
                        Genius Batteries is one of the leading UPS, INVERTERS, WATER PURIFIERS, STABILIZERS and BATTERIES manufacturing company in Salem, India. Since its inception in 1997, Genius Batteries has been serving the global market with complete range of power protection products meeting the international standards for safety and reliability.
                    </p>
                </div>

                <!-- Feature Item 3 -->
                <div class="flex items-start gap-4 sm:gap-6">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-white border border-gray-100 shadow-[0_8px_20px_rgba(0,0,0,0.06)] flex items-center justify-center text-[#CC1016] flex-shrink-0">
                        <i class="ph ph-medal text-[24px] sm:text-[28px]"></i>
                    </div>
                    <p class="text-gray-700 text-[13px] sm:text-[13.5px] leading-relaxed font-medium pt-1 max-w-[600px]">
                        We specialize in Water Purifier, Power Conversion and UPS Systems. Genius Batteries enjoys worldwide recognition for the quality and reliability of its products, business integrity and innovative engineering skills.
                    </p>
                </div>

            </div>
            
        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative">
            <img src="assets/img/solar-about.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section>   

<!-- QUALIFICATIONS & PRODUCTS BANNER SECTION -->
<section class="py-12 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-6"> 
        <div class="relative w-full rounded-[20px] overflow-hidden bg-[#0A1128] shadow-[0_20px_50px_rgba(0,0,0,0.15)] flex flex-col lg:flex-row "> 
            <div class="relative z-10 w-full p-8 sm:p-10 lg:px-10 flex flex-col justify-center">
                
                <!-- Title -->
                <h3 class="font-display font-bold text-white text-[24px] lg:text-[26px] tracking-wide mb-8">
                    WE ARE <span class="text-[#CC1016] lg:text-[#E51921]">QUALIFIED</span> IN:
                </h3>

                <!-- Qualifications List -->
                <div class="flex items-center justify-between gap-5">
                    
                    <!-- Item 1 -->
                    <div class="flex items-center gap-5 pb-5 border-b border-white/10">
                        <div class="w-[52px] h-[52px] rounded-full bg-white flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-md">
                            <img src="assets/img/certificate/iso.png" alt="">
                        </div>
                        <p class="text-white text-[13.5px] lg:text-[14.5px] font-medium leading-snug">
                            An ISO 9001-2008<br>Certified Organization.
                        </p>
                    </div>

                    <!-- Item 2 -->
                    <div class="flex items-center gap-5 pb-5 border-b border-white/10">
                        <div class="w-[52px] h-[52px] rounded-full bg-white flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-md">
                            <img src="https://itrcweb.org/wp-content/uploads/2025/02/cropped-itrc_logo_white_background_8by8_300dpi.jpg" alt="">
                        </div>
                        <p class="text-white text-[13.5px] lg:text-[14.5px] font-medium leading-snug">
                            ITRC Approval<br>( Water Disinfection Systems ).
                        </p>
                    </div>

                    <!-- Item 3 -->
                    <div class="flex items-center gap-5 pb-5 border-b border-white/10">
                        <div class="w-[52px] h-[52px] rounded-full bg-white flex items-center justify-center text-[#CC1016] flex-shrink-0 shadow-md">
                            <img src="https://www.udaysolar.co.in/img/logo.png" alt="">
                        </div>
                        <p class="text-white text-[13.5px] lg:text-[14.5px] font-medium leading-snug">
                            UDAS Member.
                        </p>
                    </div>

                </div>
            </div> 
        </div>
    </div>
</section>
<?php include 'footer.php'; ?>