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
                Industrial Tubular Batteries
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
                <span class="text-brand-red">Industrial Tubular Batteries</span>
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
                TUBULAR <span class="text-brand-red">BATTERIES</span>
            </h1>

            <!-- Subtitle with Pipe Separators -->
            <div class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                <span>Power That Lasts. </span>
                <span class="text-[#CC1016]">•</span>
                <span>Performance You Trust.</span> 
            </div>

            <!-- Description Paragraph -->
            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-relaxed max-w-[500px] mb-4 font-medium">
                With over a decade of expertise in battery technology, GENIUS Tubular Batteries are engineered for superior performance, long life, and maximum reliability. Built using cutting-edge R&D and world-class manufacturing, our batteries are designed to deliver consistent power with low maintenance and high efficiency.
            </p>  

        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative">
            <img src="assets/img/solar-about.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section> 

<!-- FEATURES & WHY GENIUS SECTION -->
<section class="py-12 lg:py-16 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">
        
        <!-- Main Card Wrapper -->
        <div class="bg-white rounded-[24px] shadow-[0_15px_40px_rgba(0,0,0,0.06)] border border-gray-100 p-6 lg:p-8 xl:p-10 flex flex-col xl:flex-row gap-10 lg:gap-12">
            
            <!-- ================= LEFT COLUMN: KEY FEATURES ================= -->
            <div class="w-full">
                
                <!-- Section Header -->
                <div class="flex items-center gap-4 mb-3">
                    <div class="text-[#CC1016]">
                        <!-- Clipboard Icon -->
                        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"></path>
                            <rect x="8" y="2" width="8" height="4" rx="1" ry="1"></rect>
                            <path d="M9 14l2 2 4-4"></path>
                        </svg>
                    </div>
                    <h2 class="font-display font-bold text-2xl lg:text-[26px] leading-[1.1] text-gray-900 tracking-tight">
                        KEY <span class="text-[#CC1016]">FEATURES</span>
                    </h2>
                </div>
                <div class="w-full h-[1px] bg-gray-200 mb-8 sm:mb-10"></div>

                <!-- Features Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-8 gap-y-8">
                    
                    <!-- Feature 1 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-atom text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Unique Alloy Composition</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Superior strength and durability for longer life.</p>
                        </div>
                    </div>

                    <!-- Feature 2 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-check-circle text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Active Material</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Equally spread positive active material for consistent output.</p>
                        </div>
                    </div>

                    <!-- Feature 3 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-shield-check text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Corrosion Resistant</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Extremely high purity, corrosion-resistant proprietary spine alloy.</p>
                        </div>
                    </div>

                    <!-- Feature 4 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-shield-chevron text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Durable Construction</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Tubular plate construction ensures superior performance and durability.</p>
                        </div>
                    </div>

                    <!-- Feature 5 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-qr-code text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Uniform Performance</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Spine design ensures uniform distribution of positive active material.</p>
                        </div>
                    </div>

                    <!-- Feature 6 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-link text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Low Maintenance</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Sleek sealed plastic housing with minimum footprint.</p>
                        </div>
                    </div>

                    <!-- Feature 7 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-target text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">High Performance</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Extra-strong, flexible oxidation-resistant gauntlet for higher performance.</p>
                        </div>
                    </div>

                    <!-- Feature 8 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-chart-line-up text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Puncture Resistant</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Highly puncture-resistant polyethylene separator minimizes short circuits.</p>
                        </div>
                    </div>

                    <!-- Feature 9 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-calendar-blank text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Long Life</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Designed for over 1250 cycles at 80% DOD for extended battery service life.</p>
                        </div>
                    </div>

                    <!-- Feature 10 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-battery-warning text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Low Internal Resistance</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Inter partition connection ensures the lowest internal resistance.</p>
                        </div>
                    </div>

                    <!-- Feature 11 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-lightning text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Quick Charge</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Better and quick charge acceptance for uninterrupted power.</p>
                        </div>
                    </div>

                    <!-- Feature 12 -->
                    <div class="flex items-start gap-4">
                        <div class="w-11 h-11 rounded-full border-[1.5px] border-[#CC1016]/40 flex items-center justify-center text-[#CC1016] flex-shrink-0 mt-0.5">
                            <i class="ph ph-factory text-[22px]"></i>
                        </div>
                        <div class="flex flex-col">
                            <h5 class="font-bold text-gray-900 text-[13px] sm:text-[14px] leading-tight mb-1">Easy Maintenance</h5>
                            <p class="text-[12px] sm:text-[12.5px] text-gray-600 font-medium leading-relaxed">Level indicators for easy maintenance and monitoring.</p>
                        </div>
                    </div>

                </div>
            </div> 

        </div>
    </div>
</section>

<!-- SPECIFICATIONS TABLE SECTION -->
<section class="py-10 pt-0 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">
        
        <!-- Main Card Container -->
        <div class="bg-[#F8F9FA] rounded-[16px] border border-gray-200 shadow-[0_4px_24px_rgba(0,0,0,0.03)]">
            
            <!-- Header -->
            <div class="flex items-center gap-3 p-4">
                <!-- Phosphor Gear Icon -->
                <i class="ph ph-gear text-[#CC1016] text-[28px] sm:text-[32px]"></i>
                <h2 class="text-gray-900 font-bold text-[18px] sm:text-[20px] tracking-wide uppercase">
                    Specifications
                </h2>
            </div>

            <!-- Table Responsive Wrapper -->
            <div class="w-full overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
                
                <table class="w-full text-center border-collapse min-w-[800px]">
                    
                    <!-- Table Header -->
                    <thead class="bg-[#BE1622] text-white text-[13.5px] font-semibold">
                        <tr>
                            <th class="py-4 px-4 border-r border-white/20 w-[16%]">
                                Battery Model
                            </th>
                            <th class="py-4 px-4 border-r border-white/20 w-[16%]">
                                Capacity in Ah<br>@ C20
                            </th>
                            <th class="py-4 px-4 border-r border-white/20 w-[17%]">
                                Weight in Kg<br>(+/-5%)
                            </th>
                            <th class="py-4 px-4 border-r border-white/20 w-[17%]">
                                Length in mm
                            </th>
                            <th class="py-4 px-4 border-r border-white/20 w-[17%]">
                                Width in mm
                            </th>
                            <th class="py-4 px-4 w-[17%]">
                                Height in mm
                            </th>
                        </tr>
                    </thead>
                    
                    <!-- Table Body -->
                    <tbody class="text-gray-800 text-[13.5px] font-medium">
                        
                        <!-- Row 1 -->
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GFTS100</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">100</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">40</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">512</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">210</td>
                            <td class="py-3.5 px-4">265</td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GFTS120</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">120</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">50</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">517</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">275</td>
                            <td class="py-3.5 px-4">265</td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GFTS150</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">150</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">55</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">517</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">275</td>
                            <td class="py-3.5 px-4">265</td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GTTS100</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">100</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">50</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">503</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">188</td>
                            <td class="py-3.5 px-4">415</td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GTTS120</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">120</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">53</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">503</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">188</td>
                            <td class="py-3.5 px-4">415</td>
                        </tr>

                        <!-- Row 6 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GTTS150</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">150</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">58</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">503</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">188</td>
                            <td class="py-3.5 px-4">415</td>
                        </tr>

                        <!-- Row 7 -->
                        <tr class="bg-white border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GTTS180</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">180</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">63</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">503</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">188</td>
                            <td class="py-3.5 px-4">415</td>
                        </tr>

                        <!-- Row 8 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200 hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GTTS200</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">200</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">65</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">503</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">188</td>
                            <td class="py-3.5 px-4">415</td>
                        </tr>

                        <!-- Row 9 (Last Row) -->
                        <tr class="bg-white hover:bg-gray-100 transition-colors">
                            <td class="py-3.5 px-4 border-r border-gray-200">GTTS240</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">240</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">70</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">503</td>
                            <td class="py-3.5 px-4 border-r border-gray-200">188</td>
                            <td class="py-3.5 px-4">415</td>
                        </tr>

                    </tbody>
                </table>

            </div>
        </div>

    </div>
</section>
 
<!-- FEATURES HIGHLIGHT ROW SECTION -->
<section class="py-8 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">
        
        <!-- Main Card Container -->
        <div class="bg-white rounded-[20px] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100 py-2 overflow-hidden">
            
            <!-- Flex Container for Columns with Dividers -->
            <div class="flex flex-col lg:flex-row divide-y lg:divide-y-0 lg:divide-x divide-gray-200/70">
                
                <!-- Feature 1: Extended Life -->
                <div class="flex-1 flex flex-col items-center text-center p-6 lg:px-4 xl:px-6">
                    <div class="text-[#CC1016] mb-3 lg:mb-4">
                        <i class="ph ph-shield-check text-[36px] sm:text-[40px]"></i>
                    </div>
                    <h4 class="text-[#CC1016] font-bold text-[12px] xl:text-[13px] uppercase tracking-wide mb-1.5">
                        Extended Life
                    </h4>
                    <p class="text-gray-700 text-[11.5px] xl:text-[12.5px] font-medium leading-snug">
                        Built to last long<br>with 1250+ cycles<br>at 80% DOD.
                    </p>
                </div>

                <!-- Feature 2: Power Saving -->
                <div class="flex-1 flex flex-col items-center text-center p-6 lg:px-4 xl:px-6">
                    <div class="text-[#CC1016] mb-3 lg:mb-4">
                        <i class="ph ph-lightning text-[36px] sm:text-[40px]"></i>
                    </div>
                    <h4 class="text-[#CC1016] font-bold text-[12px] xl:text-[13px] uppercase tracking-wide mb-1.5">
                        Power Saving
                    </h4>
                    <p class="text-gray-700 text-[11.5px] xl:text-[12.5px] font-medium leading-snug">
                        Low power<br>consumption,<br>more savings.
                    </p>
                </div>

                <!-- Feature 3: Built Strong -->
                <div class="flex-1 flex flex-col items-center text-center p-6 lg:px-4 xl:px-6">
                    <div class="text-[#CC1016] mb-3 lg:mb-4">
                        <!-- Custom SVG for Flexed Arm/Muscle -->
                        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4.5a4.5 4.5 0 0 0-4.5 4.5v1.5a1.5 1.5 0 0 1-1.5 1.5h-.5a2.5 2.5 0 0 0 0 5h2a4 4 0 0 1 4 4v.5a2.5 2.5 0 0 0 5 0v-2.5a4.5 4.5 0 0 0-4.5-4.5H15v-1a4 4 0 0 0-4-4z"/>
                            <path d="M15 13.5a4.5 4.5 0 0 1-4.5-4.5"/>
                        </svg>
                    </div>
                    <h4 class="text-[#CC1016] font-bold text-[12px] xl:text-[13px] uppercase tracking-wide mb-1.5">
                        Built Strong
                    </h4>
                    <p class="text-gray-700 text-[11.5px] xl:text-[12.5px] font-medium leading-snug">
                        Robust design for<br>superior strength<br>and reliability.
                    </p>
                </div>

                <!-- Feature 4: Low Maintenance -->
                <div class="flex-1 flex flex-col items-center text-center p-6 lg:px-4 xl:px-6">
                    <div class="text-[#CC1016] mb-3 lg:mb-4 relative">
                        <!-- Custom SVG for Gear with Wrench -->
                        <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20z"/>
                            <circle cx="12" cy="12" r="3" stroke-dasharray="1 2"/>
                            <path d="M14.5 9.5L9.5 14.5"/>
                            <path d="M16 11l2 2-3 3-2-2"/>
                            <path d="M9 16l-3 3"/>
                        </svg>
                    </div>
                    <h4 class="text-[#CC1016] font-bold text-[12px] xl:text-[13px] uppercase tracking-wide mb-1.5">
                        Low Maintenance
                    </h4>
                    <p class="text-gray-700 text-[11.5px] xl:text-[12.5px] font-medium leading-snug">
                        Sealed design with level<br>indicators for easy<br>upkeep.
                    </p>
                </div>

                <!-- Feature 5: Eco Friendly -->
                <div class="flex-1 flex flex-col items-center text-center p-6 lg:px-4 xl:px-6">
                    <div class="text-[#CC1016] mb-3 lg:mb-4">
                        <i class="ph ph-leaf text-[36px] sm:text-[40px]"></i>
                    </div>
                    <h4 class="text-[#CC1016] font-bold text-[12px] xl:text-[13px] uppercase tracking-wide mb-1.5">
                        Eco Friendly
                    </h4>
                    <p class="text-gray-700 text-[11.5px] xl:text-[12.5px] font-medium leading-snug">
                        Environment safe<br>with recyclable<br>materials.
                    </p>
                </div>

                <!-- Feature 6: Warranty -->
                <div class="flex-1 flex flex-col items-center text-center p-6 lg:px-4 xl:px-6">
                    <div class="text-[#CC1016] mb-3 lg:mb-4">
                        <i class="ph ph-seal-check text-[36px] sm:text-[40px]"></i>
                    </div>
                    <h4 class="text-[#CC1016] font-bold text-[12px] xl:text-[13px] uppercase tracking-wide mb-1.5">
                        Warranty
                    </h4>
                    <p class="text-gray-700 text-[11.5px] xl:text-[12.5px] font-medium leading-snug">
                        Attractive warranty<br>for complete<br>peace of mind.
                    </p>
                </div>

            </div>

        </div>
    </div>
</section>
<?php include 'footer.php'; ?>