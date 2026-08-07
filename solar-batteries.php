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
                Solar Batteries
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
">Solar Batteries</span>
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
                <span class="text-brand-red">SOLAR </span>BATTERIES
            </h1>

            <!-- Subtitle with Pipe Separators -->
            <div class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                <span>Reliable Power. </span>
                <span class="text-[#CC1016]">•</span>
                <span>Sustainable Future.</span>
            </div>

            <!-- Paragraph Description -->
            <p class="text-[14px] sm:text-[14.5px] text-gray-700 font-medium leading-relaxed mb-6 lg:pr-10">
                GENIUS is having a range of solar flooded tubular mono bloc batteries designed to offer reliable, consistent and low maintenance power for renewable energy requirements. These batteries can be subject to deep cycle applications and minimum maintenance in rural and power deficit areas. The batteries have a capacity to withstand partial state of charge (PSOC) operation. These batteries are available in 12 Volts from 40Ah to 200 Ah @ C10 at 27 DegreeCel.
            </p>

            <!-- Highlighted Feature Text -->
            <p class="text-[#CC1016] font-bold text-[14px] sm:text-[15px] leading-relaxed lg:pr-10">
                These solar batteries have been developed keeping<br class="hidden sm:block">
                in mind the various parameters to India.
            </p>

        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative">
            <img src="assets/img/solar-about.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section>

<!-- MARKET FACTORS & CERTIFICATIONS STRIP -->
<section class="py-8 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-6">
        
        <!-- Main Card Container -->
        <div class="bg-white rounded-[16px] shadow-[0_4px_15px_rgba(0,0,0,0.04)] border border-gray-100 overflow-hidden">
            
            <!-- Flex Container for Columns with Dividers -->
            <div class="flex flex-col lg:flex-row divide-y lg:divide-y-0 lg:divide-x divide-gray-200">
                
                <!-- Feature 1: Increased Awareness -->
                <div class="flex-1 flex items-start gap-4 p-6 lg:p-7 xl:p-8">
                    <!-- Custom SVG for Bar Chart with Trend Arrow -->
                    <div class="text-[#E51921] flex-shrink-0 mt-0.5">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 7 13.5 15.5 8.5 10.5 2 17"></polyline>
                            <polyline points="16 7 22 7 22 13"></polyline>
                            <rect x="2" y="19" width="4" height="2" fill="currentColor"></rect>
                            <rect x="8" y="14" width="4" height="7" fill="currentColor"></rect>
                            <rect x="14" y="10" width="4" height="11" fill="currentColor"></rect>
                            <rect x="20" y="4" width="4" height="17" fill="currentColor"></rect>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-gray-900 text-[13px] xl:text-[14px] uppercase tracking-wide mb-1.5">
                            Increased Awareness
                        </h4>
                        <p class="text-gray-600 text-[12px] xl:text-[12.5px] font-medium leading-relaxed pr-2">
                            Rising awareness and public spending on renewable energy for household, street lighting & telecom installations.
                        </p>
                    </div>
                </div>

                <!-- Feature 2: Government Support -->
                <div class="flex-1 flex items-start gap-4 p-6 lg:p-7 xl:p-8">
                    <!-- Custom SVG for Government/Bank Building -->
                    <div class="text-[#E51921] flex-shrink-0 mt-0.5">
                        <svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18"></path>
                            <path d="M3 18h18"></path>
                            <path d="M5 18v-9"></path>
                            <path d="M9 18v-9"></path>
                            <path d="M15 18v-9"></path>
                            <path d="M19 18v-9"></path>
                            <path d="M2 9l10-5 10 5v2H2z" fill="currentColor" stroke="none"></path>
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-gray-900 text-[13px] xl:text-[14px] uppercase tracking-wide mb-1.5">
                            Government Support
                        </h4>
                        <p class="text-gray-600 text-[12px] xl:text-[12.5px] font-medium leading-relaxed pr-2">
                            Incentives and subsidies are driving growth in the solar energy sector across India.
                        </p>
                    </div>
                </div>

                <!-- Feature 3: Long Life Performance -->
                <div class="flex-1 flex items-start gap-4 p-6 lg:p-7 xl:p-8">
                    <div class="text-[#E51921] flex-shrink-0 mt-0.5">
                        <i class="ph-bold ph-arrows-clockwise text-[42px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-gray-900 text-[13px] xl:text-[14px] uppercase tracking-wide mb-1.5">
                            Long Life Performance
                        </h4>
                        <p class="text-gray-600 text-[12px] xl:text-[12.5px] font-medium leading-relaxed pr-2">
                            Designed for cyclic operations with extended life and high performance in extreme conditions.
                        </p>
                    </div>
                </div>

                <!-- Feature 4: Tested & Certified -->
                <div class="flex-1 flex items-start gap-4 p-6 lg:p-7 xl:p-8">
                    <div class="text-[#E51921] flex-shrink-0 mt-0.5">
                        <i class="ph-bold ph-shield-check text-[42px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-gray-900 text-[13px] xl:text-[14px] uppercase tracking-wide mb-1.5">
                            Tested & Certified
                        </h4>
                        <p class="text-gray-600 text-[12px] xl:text-[12.5px] font-medium leading-relaxed pr-2">
                            Tested and certified by CPRI, GENIUS ensures better life and reduced topping up.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- FEATURES & SPECIFICATIONS SECTION -->
<section class="py-12 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
        
        <!-- ================= LEFT CARD: FEATURES ================= -->
        <div class="lg:col-span-4 bg-white rounded-2xl border border-gray-200 shadow-[0_4px_20px_rgba(0,0,0,0.03)] flex flex-col relative overflow-hidden h-full">
            
            <!-- Header (Red with Black Ribbon Tip) -->
            <div class="relative bg-[#CC1016] flex items-center px-6 py-4">
                <i class="ph ph-gear text-white text-[24px] mr-3"></i>
                <h3 class="text-white font-bold text-[15px] tracking-wide uppercase">Features</h3> 
            </div>

            <!-- Features List -->
            <div class="p-6 sm:p-8 flex-1 flex flex-col gap-6">
                
                <!-- Item 1 -->
                <div class="flex items-start gap-4">
                    <i class="ph ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0 mt-0.5"></i>
                    <p class="text-gray-800 text-[13.5px] font-medium leading-relaxed">
                        Similar to the tubular battery offerings, only difference being their capacity to withstand partial state of charge (PSOC) operation
                    </p>
                </div>

                <!-- Item 2 -->
                <div class="flex items-start gap-4">
                    <i class="ph ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0 mt-0.5"></i>
                    <p class="text-gray-800 text-[13.5px] font-medium leading-relaxed">
                        Deep discharged batteries<br>(up to 80%)
                    </p>
                </div>

                <!-- Item 3 -->
                <div class="flex items-start gap-4">
                    <i class="ph ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0 mt-0.5"></i>
                    <p class="text-gray-800 text-[13.5px] font-medium leading-relaxed">
                        Specially designed for rural and high power outage areas
                    </p>
                </div>

                <!-- Item 4 -->
                <div class="flex items-start gap-4">
                    <i class="ph ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0 mt-0.5"></i>
                    <p class="text-gray-800 text-[13.5px] font-medium leading-relaxed">
                        Consistent power output & high back-up
                    </p>
                </div>

                <!-- Item 5 -->
                <div class="flex items-start gap-4">
                    <i class="ph ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0 mt-0.5"></i>
                    <p class="text-gray-800 text-[13.5px] font-medium leading-relaxed">
                        Minimum Maintenance
                    </p>
                </div>

            </div>
        </div>

        <!-- ================= RIGHT CARD: SPECIFICATIONS ================= -->
        <div class="lg:col-span-8 bg-white rounded-2xl border border-gray-200 shadow-[0_4px_20px_rgba(0,0,0,0.03)] flex flex-col relative overflow-hidden h-full">
            
            <!-- Top Tab Header -->
            <div class="w-full bg-white flex items-end">
                <div class="bg-[#1A1A1A] text-white flex items-center gap-3 px-6 py-4 rounded-tl-2xl" style="clip-path: polygon(0 0, 80% 0, 92% 100%, 0 100%); padding-right: 45px; width: max-content;">
                    <i class="ph ph-clipboard-text text-[24px]"></i>
                    <h3 class="font-bold text-[15px] tracking-wide uppercase">Specifications</h3>
                </div>
            </div>

            <!-- Table Responsive Wrapper -->
            <div class="w-full overflow-x-auto flex-1">
                
                <table class="w-full text-center border-collapse min-w-[700px]">
                    
                    <!-- Table Header -->
                    <thead class="bg-[#CC1016] text-white text-[13px] font-semibold">
                        <tr>
                            <th class="py-4 px-4 border-r border-white/20 w-[18%]">Battery Model</th>
                            <th class="py-4 px-4 border-r border-white/20 w-[16%]">Capacity in Ah<br>@ C10</th>
                            <th class="py-4 px-4 border-r border-white/20 w-[16%]">Weight in Kg<br>(+/-5%)</th>
                            <th class="py-4 px-4 border-r border-white/20 w-[16%]">Length in mm</th>
                            <th class="py-4 px-4 border-r border-white/20 w-[16%]">Width in mm</th>
                            <th class="py-4 px-4 w-[18%]">Height in mm</th>
                        </tr>
                    </thead>
                    
                    <!-- Table Body -->
                    <tbody class="text-gray-700 text-[13.5px] font-medium">
                        
                        <!-- Row 1 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GFT40</td>
                            <td class="py-3 px-4 border-r border-gray-100">40</td>
                            <td class="py-3 px-4 border-r border-gray-100">23</td>
                            <td class="py-3 px-4 border-r border-gray-100">410</td>
                            <td class="py-3 px-4 border-r border-gray-100">175</td>
                            <td class="py-3 px-4">260</td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GFT60</td>
                            <td class="py-3 px-4 border-r border-gray-100">60</td>
                            <td class="py-3 px-4 border-r border-gray-100">25</td>
                            <td class="py-3 px-4 border-r border-gray-100">410</td>
                            <td class="py-3 px-4 border-r border-gray-100">175</td>
                            <td class="py-3 px-4">260</td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GFT80</td>
                            <td class="py-3 px-4 border-r border-gray-100">80</td>
                            <td class="py-3 px-4 border-r border-gray-100">40</td>
                            <td class="py-3 px-4 border-r border-gray-100">512</td>
                            <td class="py-3 px-4 border-r border-gray-100">210</td>
                            <td class="py-3 px-4">265</td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GFT100</td>
                            <td class="py-3 px-4 border-r border-gray-100">100</td>
                            <td class="py-3 px-4 border-r border-gray-100">50</td>
                            <td class="py-3 px-4 border-r border-gray-100">517</td>
                            <td class="py-3 px-4 border-r border-gray-100">275</td>
                            <td class="py-3 px-4">265</td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GFT120</td>
                            <td class="py-3 px-4 border-r border-gray-100">120</td>
                            <td class="py-3 px-4 border-r border-gray-100">55</td>
                            <td class="py-3 px-4 border-r border-gray-100">517</td>
                            <td class="py-3 px-4 border-r border-gray-100">275</td>
                            <td class="py-3 px-4">265</td>
                        </tr>

                        <!-- Row 6 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GTT100</td>
                            <td class="py-3 px-4 border-r border-gray-100">100</td>
                            <td class="py-3 px-4 border-r border-gray-100">53</td>
                            <td class="py-3 px-4 border-r border-gray-100">503</td>
                            <td class="py-3 px-4 border-r border-gray-100">188</td>
                            <td class="py-3 px-4">425</td>
                        </tr>

                        <!-- Row 7 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GTT120</td>
                            <td class="py-3 px-4 border-r border-gray-100">120</td>
                            <td class="py-3 px-4 border-r border-gray-100">58</td>
                            <td class="py-3 px-4 border-r border-gray-100">503</td>
                            <td class="py-3 px-4 border-r border-gray-100">188</td>
                            <td class="py-3 px-4">425</td>
                        </tr>

                        <!-- Row 8 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GTT150</td>
                            <td class="py-3 px-4 border-r border-gray-100">150</td>
                            <td class="py-3 px-4 border-r border-gray-100">63</td>
                            <td class="py-3 px-4 border-r border-gray-100">503</td>
                            <td class="py-3 px-4 border-r border-gray-100">188</td>
                            <td class="py-3 px-4">425</td>
                        </tr>

                        <!-- Row 9 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GTT180</td>
                            <td class="py-3 px-4 border-r border-gray-100">180</td>
                            <td class="py-3 px-4 border-r border-gray-100">65</td>
                            <td class="py-3 px-4 border-r border-gray-100">503</td>
                            <td class="py-3 px-4 border-r border-gray-100">188</td>
                            <td class="py-3 px-4">425</td>
                        </tr>

                        <!-- Row 10 -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GTT200</td>
                            <td class="py-3 px-4 border-r border-gray-100">200</td>
                            <td class="py-3 px-4 border-r border-gray-100">70</td>
                            <td class="py-3 px-4 border-r border-gray-100">503</td>
                            <td class="py-3 px-4 border-r border-gray-100">188</td>
                            <td class="py-3 px-4">425</td>
                        </tr>

                        <!-- Row 11 (Last Row) -->
                        <tr class="odd:bg-white even:bg-[#F8F9FA] hover:bg-gray-50 transition-colors">
                            <td class="py-3 px-4 border-r border-gray-100 font-bold text-gray-900">GTT240</td>
                            <td class="py-3 px-4 border-r border-gray-100">240</td>
                            <td class="py-3 px-4 border-r border-gray-100">73</td>
                            <td class="py-3 px-4 border-r border-gray-100">503</td>
                            <td class="py-3 px-4 border-r border-gray-100">188</td>
                            <td class="py-3 px-4">425</td>
                        </tr>

                    </tbody>
                </table>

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
                        <i class="ph ph-shield-check text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                Reliable Power
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Consistent performance<br>you can depend on
                        </p>
                    </div>
                </div>

                <!-- Feature 2: Extended Life -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <!-- Clock with circular arrow -->
                        <i class="ph ph-clock-counter-clockwise text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                Extended Life
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Built to last long with<br>high cycle life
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
                                Wide Range
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Available in 12V<br>from 40Ah to 200Ah
                        </p>
                    </div>
                </div>

                <!-- Feature 4: High Efficiency -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <i class="ph ph-lightning text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                High Efficiency
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Maximum energy<br>utilization
                        </p>
                    </div>
                </div>

                <!-- Feature 5: Expert Support -->
                <div class="flex-1 flex items-center gap-3.5 p-4 lg:px-3 xl:px-5">
                    <div class="text-[#E51921] flex-shrink-0">
                        <i class="ph ph-headset text-[32px] xl:text-[36px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <div class="w-max border-b-[1.5px] border-[#E51921]/60 pb-[2px] mb-1">
                            <h4 class="font-bold text-[#E51921] text-[11px] xl:text-[12px] uppercase tracking-wide leading-none">
                                Expert Support
                            </h4>
                        </div>
                        <p class="text-gray-800 text-[11px] xl:text-[11.5px] font-medium leading-snug">
                            Dedicated service<br>and after sales support
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>