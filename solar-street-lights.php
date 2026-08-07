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
                Solar Street Lights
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
">Solar Street Lights</span>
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
            <!-- Title -->
            <h2 class="font-display font-bold text-4xl text-brand-dark mb-5 tracking-tight">
                Solar 
                <span class="text-brand-red">Street Lights</span>
            </h2>

            <!-- Subtitle -->
            <h4 class="text-[15px] sm:text-[17px] font-bold text-gray-800 mb-4 animate-on-scroll delay-100">
                Smart Lighting for a Brighter & Sustainable Tomorrow
            </h4>

            <!-- Paragraph -->
            <p class="text-[13px] sm:text-[13.5px] text-gray-600 leading-[1.8] font-medium mb-10 max-w-[540px] animate-on-scroll delay-100">
                We provide customized Solar street light solutions in 12W, 15W and 18W LED. Genius uses high quality components for street lights for long life. We use c10 rated tubular batteries for power bank. Batteries are charged by Solar Photo voltaic panels using Solar charge controllers. Suitable for colleges, hospitals, hostels, Temples, Community Halls, Office, Garden, Park, Hill area, Mining and Home application.
            </p>

            <!-- Features Icons Grid -->
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-y-8 gap-x-2 animate-on-scroll delay-200">
                
                <!-- Icon 1 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="w-11 h-11 rounded-full bg-white border border-red-100 shadow-[0_4px_15px_rgba(229,25,33,0.08)] flex items-center justify-center mb-3 text-brand-red group-hover:-translate-y-1 transition-transform duration-300">
                        <i class="ph ph-solar-panel text-[22px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-900 leading-tight">100%<br>Solar Powered</span>
                </div>

                <!-- Icon 2 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="w-11 h-11 rounded-full bg-white border border-red-100 shadow-[0_4px_15px_rgba(229,25,33,0.08)] flex items-center justify-center mb-3 text-brand-red group-hover:-translate-y-1 transition-transform duration-300">
                        <i class="ph ph-shield-check text-[22px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-900 leading-tight">Reliable<br>& Long Life</span>
                </div>

                <!-- Icon 3 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="w-11 h-11 rounded-full bg-white border border-red-100 shadow-[0_4px_15px_rgba(229,25,33,0.08)] flex items-center justify-center mb-3 text-brand-red group-hover:-translate-y-1 transition-transform duration-300">
                        <i class="ph ph-gear text-[22px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-900 leading-tight">Easy<br>Installation</span>
                </div>

                <!-- Icon 4 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="w-11 h-11 rounded-full bg-white border border-red-100 shadow-[0_4px_15px_rgba(229,25,33,0.08)] flex items-center justify-center mb-3 text-brand-red group-hover:-translate-y-1 transition-transform duration-300">
                        <i class="ph ph-battery-charging text-[22px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-900 leading-tight">c10 Rated<br>Batteries</span>
                </div>

                <!-- Icon 5 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="w-11 h-11 rounded-full bg-white border border-red-100 shadow-[0_4px_15px_rgba(229,25,33,0.08)] flex items-center justify-center mb-3 text-brand-red group-hover:-translate-y-1 transition-transform duration-300">
                        <i class="ph ph-leaf text-[22px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-900 leading-tight">Eco-Friendly<br>Solution</span>
                </div>

                <!-- Icon 6 -->
                <div class="flex flex-col items-center text-center group">
                    <div class="w-11 h-11 rounded-full bg-white border border-red-100 shadow-[0_4px_15px_rgba(229,25,33,0.08)] flex items-center justify-center mb-3 text-brand-red group-hover:-translate-y-1 transition-transform duration-300">
                        <i class="ph ph-currency-inr text-[22px]"></i>
                    </div>
                    <span class="text-[10px] font-bold text-gray-900 leading-tight">Zero<br>Electricity Cost</span>
                </div>

            </div>
        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative rounded-2xl">
            <img src="assets/img/street-light.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section>
 

<!-- WHY CHOOSE GENIUS SECTION -->
<section class="py-12 pb-0 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8">
        
        <!-- Folder Tab Header -->
        <div class="w-max bg-[#222831] text-white px-6 py-3 lg:px-8 lg:py-3.5 rounded-t-xl relative z-10 flex items-center shadow-sm" style="clip-path: polygon(0 0, calc(100% - 20px) 0, 100% 100%, 0 100%); padding-right: 40px;">
            <h3 class="font-bold text-[13px] sm:text-[14px] tracking-wide uppercase">
                WHY CHOOSE <span class="text-brand-red">GENIUS</span> SOLAR STREET LIGHTS?
            </h3>
        </div>
        
        <!-- Main Grid Container (Uses gap-[1px] to create perfect thin inner borders) -->
        <div class="bg-gray-200 border border-gray-200 rounded-b-xl rounded-tr-xl overflow-hidden shadow-[0_4px_24px_rgba(0,0,0,0.03)] -mt-[1px] relative z-0">
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-[1px]">
                
                <!-- Feature 1 -->
                <div class="bg-white p-5 lg:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-14 h-14 bg-[#CC1016] rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-md">
                        <i class="ph ph-squares-four text-[28px]"></i>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-gray-900 text-[14px] lg:text-[15px] mb-0.5">Range of Integrated</h4>
                        <p class="text-[12px] lg:text-[13px] text-gray-600 font-medium leading-snug">solar street light models<br class="hidden lg:block"> available</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="bg-white p-5 lg:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-14 h-14 bg-[#CC1016] rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-md">
                        <i class="ph ph-solar-panel text-[28px]"></i>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-gray-900 text-[14px] lg:text-[15px] mb-0.5">Compact design</h4>
                        <p class="text-[12px] lg:text-[13px] text-gray-600 font-medium leading-snug">with Integrated<br class="hidden lg:block"> solar street light panels</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white p-5 lg:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-14 h-14 bg-[#CC1016] rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-md">
                        <i class="ph ph-sliders-horizontal text-[28px]"></i>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-gray-900 text-[14px] lg:text-[15px] mb-0.5">Customized</h4>
                        <p class="text-[12px] lg:text-[13px] text-gray-600 font-medium leading-snug">models are available<br class="hidden lg:block"> based on requirement</p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="bg-white p-5 lg:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-14 h-14 bg-[#CC1016] rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-md relative">
                        <!-- Layered icon for Sun + Clock -->
                        <i class="ph ph-sun text-[30px]"></i>
                        <i class="ph ph-clock text-[13px] absolute bg-[#CC1016] rounded-full"></i>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-gray-900 text-[14px] lg:text-[15px] mb-0.5">Automatic Dusk Dawn</h4>
                        <p class="text-[12px] lg:text-[13px] text-gray-600 font-medium leading-snug">operation for On/off</p>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="bg-white p-5 lg:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-14 h-14 bg-[#CC1016] rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-md">
                        <!-- Custom SVG for Double Street Light Pole -->
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22V6" />
                            <path d="M12 7c-2.5 0-4.5 1.5-4.5 3v1" />
                            <path d="M12 7c2.5 0 4.5 1.5 4.5 3v1" />
                            <circle cx="7.5" cy="12" r="1" fill="currentColor" />
                            <circle cx="16.5" cy="12" r="1" fill="currentColor" />
                            <path d="M9 22h6" />
                        </svg>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-gray-900 text-[14px] lg:text-[15px] mb-0.5">Powder coated</h4>
                        <p class="text-[12px] lg:text-[13px] text-gray-600 font-medium leading-snug">MS Poles with<br class="hidden lg:block"> attractive designs</p>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="bg-white p-5 lg:p-6 flex items-center gap-4 hover:bg-gray-50 transition-colors">
                    <div class="w-14 h-14 bg-[#CC1016] rounded-xl flex items-center justify-center text-white flex-shrink-0 shadow-md">
                        <i class="ph ph-gear text-[28px]"></i>
                    </div>
                    <div class="flex flex-col justify-center">
                        <h4 class="font-bold text-gray-900 text-[14px] lg:text-[15px] mb-0.5">Completely Off Grid</h4>
                        <p class="text-[12px] lg:text-[13px] text-gray-600 font-medium leading-snug">design with very easy<br class="hidden lg:block"> installation</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- SPECIFICATIONS TABLE SECTION -->
<section class="py-12 bg-white font-sans">
    <div class="max-w-[1200px] mx-auto">
        
        <!-- Responsive Wrapper -->
        <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-[0_4px_24px_rgba(0,0,0,0.03)]">
            
            <table class="w-full min-w-[750px] border-collapse bg-white">
                
                <!-- TABLE HEADER -->
                <thead>
                    <tr>
                        <!-- Left Header: Specifications -->
                        <th class="bg-gradient-to-r from-[#cc1016] to-[#e0161d] text-white py-4 px-6 text-center font-bold text-[14px] lg:text-[15px] tracking-wide w-[28%] border-r border-white/20 uppercase">
                            Specifications
                        </th>
                        
                        <!-- Columns Header: Models -->
                        <th class="bg-[#222831] text-white py-4 px-4 text-center font-bold text-[14px] lg:text-[15px] tracking-wide w-[18%] border-r border-white/10">
                            GSS12
                        </th>
                        <th class="bg-[#222831] text-white py-4 px-4 text-center font-bold text-[14px] lg:text-[15px] tracking-wide w-[18%] border-r border-white/10">
                            GSS15
                        </th>
                        <th class="bg-[#222831] text-white py-4 px-4 text-center font-bold text-[14px] lg:text-[15px] tracking-wide w-[18%] border-r border-white/10">
                            GSS18
                        </th>
                        <th class="bg-[#222831] text-white py-4 px-4 text-center font-bold text-[14px] lg:text-[15px] tracking-wide w-[18%]">
                            GSS24
                        </th>
                    </tr>
                </thead>
                
                <!-- TABLE BODY -->
                <tbody>
                    
                    <!-- Row 1: LED -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <i class="ph ph-lightbulb text-[22px] text-[#cc1016]"></i>
                                <span class="text-gray-800 font-medium text-[14px]">LED</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">12 W</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">15 W</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">18 W</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">24 W</td>
                    </tr>

                    <!-- Row 2: Battery -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <i class="ph ph-battery-plus text-[22px] text-[#cc1016]"></i>
                                <span class="text-gray-800 font-medium text-[14px]">Battery</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">40 Ah</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">60 Ah</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">80 Ah</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">100 Ah</td>
                    </tr>

                    <!-- Row 3: SPV Module -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <i class="ph ph-solar-panel text-[22px] text-[#cc1016]"></i>
                                <span class="text-gray-800 font-medium text-[14px]">SPV Module</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">60 Wp</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">75 Wp</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">100 Wp</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">150 Wp</td>
                    </tr>

                    <!-- Row 4: Autonomy -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <i class="ph ph-clock text-[22px] text-[#cc1016]"></i>
                                <span class="text-gray-800 font-medium text-[14px]">Autonomy</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">2 Days</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">2 Days</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">2 Days</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">2 Days</td>
                    </tr>

                    <!-- Row 5: Pole -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <!-- Custom SVG for Double Street Pole -->
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#cc1016]">
                                    <path d="M12 22V6" />
                                    <path d="M12 7c-2.5 0-4.5 1.5-4.5 3v1" />
                                    <path d="M12 7c2.5 0 4.5 1.5 4.5 3v1" />
                                    <circle cx="7.5" cy="12" r="1" fill="currentColor" stroke="none" />
                                    <circle cx="16.5" cy="12" r="1" fill="currentColor" stroke="none" />
                                    <path d="M9 22h6" />
                                </svg>
                                <span class="text-gray-800 font-medium text-[14px]">Pole</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">17 Ft</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">17 Ft</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">17 Ft</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">17 Ft</td>
                    </tr>

                    <!-- Row 6: Battery Box -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <!-- Custom SVG for Battery inside a box -->
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#cc1016]">
                                    <rect x="3" y="4" width="18" height="16" rx="2" />
                                    <rect x="8" y="9" width="8" height="6" rx="1" />
                                    <path d="M12 10.5v3" />
                                    <path d="M10.5 12h3" />
                                </svg>
                                <span class="text-gray-800 font-medium text-[14px]">Battery Box</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">Yes</td>
                    </tr>

                    <!-- Row 7: Charge Controller -->
                    <tr class="border-b border-gray-200 hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <!-- Custom SVG for 4-dot controller box -->
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-[#cc1016]">
                                    <rect x="4" y="6" width="16" height="12" rx="2" />
                                    <circle cx="9" cy="10" r="1.5" fill="currentColor" stroke="none" />
                                    <circle cx="15" cy="10" r="1.5" fill="currentColor" stroke="none" />
                                    <circle cx="9" cy="14" r="1.5" fill="currentColor" stroke="none" />
                                    <circle cx="15" cy="14" r="1.5" fill="currentColor" stroke="none" />
                                </svg>
                                <span class="text-gray-800 font-medium text-[14px]">Charge Controller</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">Yes</td>
                    </tr>

                    <!-- Row 8: Dusk Dawn -->
                    <tr class="hover:bg-gray-50/50 transition-colors">
                        <td class="py-4 px-6 border-r border-gray-200">
                            <div class="flex items-center gap-4">
                                <i class="ph ph-sun-horizon text-[22px] text-[#cc1016]"></i>
                                <span class="text-gray-800 font-medium text-[14px]">Dusk Dawn</span>
                            </div>
                        </td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px] border-r border-gray-200">Yes</td>
                        <td class="py-4 px-4 text-center text-gray-700 font-medium text-[14px]">Yes</td>
                    </tr>

                </tbody>
            </table>
            
        </div>
    </div>
</section>

<!-- CTA STRIP SECTION -->
<section class="py-6 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">
        
        <!-- Main Card Wrapper -->
        <div class="bg-white rounded-xl shadow-[0_4px_24px_rgba(0,0,0,0.04)] border border-gray-100 p-4 lg:py-5 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">

            <!-- Left Content: Icon, Divider, and Text -->
            <div class="flex flex-col sm:flex-row items-center text-center sm:text-left gap-4 lg:gap-6">
                
                <div class="flex-shrink-0 relative flex items-center justify-center w-12 h-12 lg:w-14 lg:h-14">
                    <!-- Circle Outline -->
                    <div class="absolute inset-0 rounded-full border-[2px] border-brand-red flex items-center justify-center shadow-sm"></div>
                    <!-- Lightning Bolt -->
                    <i class="ph-fill ph-lightning text-[32px] lg:text-[40px] text-brand-red absolute z-10 drop-shadow-sm"></i>
                </div>

                <!-- Vertical Divider (Hidden on small screens) -->
                <div class="hidden sm:block w-[2px] h-10 lg:h-12 bg-brand-red"></div>

                <!-- Text Content -->
                <div>
                    <h4 class="font-bold text-[14px] lg:text-[15.5px] text-gray-900 uppercase tracking-wide mb-1">
                        Smart Lighting for a <span class="text-brand-red">Sustainable Tomorrow</span>
                    </h4>
                    <p class="text-gray-500 text-[12.5px] lg:text-[13.5px] font-medium">
                        Reliable performance. Zero electricity bills. Maximum saving.
                    </p>
                </div>
            </div>

            <!-- Right Content: Slanted Button -->
            <!-- Using negative skewX to create the forward '/' slant -->
            <a href="#" class="flex items-stretch h-[44px] lg:h-[48px] group cursor-pointer flex-shrink-0 w-full sm:w-auto overflow-hidden sm:overflow-visible px-4 sm:px-0">
                
                <!-- Main Button Body -->
                <div class="bg-[#CC1016] w-full sm:w-auto transform -skew-x-[20deg] flex items-center justify-center px-8 lg:px-10 transition-colors duration-300 group-hover:bg-[#990000] shadow-md shadow-red-500/10">
                    
                    <!-- Un-skewed Content Inside -->
                    <div class="transform skew-x-[20deg] flex items-center gap-3">
                        <div class="w-6 h-6 lg:w-7 lg:h-7 bg-white rounded-full flex items-center justify-center text-[#CC1016] shadow-sm">
                            <i class="ph-fill ph-headset text-[14px]"></i>
                        </div>
                        <span class="text-white font-bold text-[12px] lg:text-[13px] tracking-wider uppercase">
                            Powered By Genius
                        </span>
                    </div>
                </div>

                <!-- Accent Slanted Line -->
                <div class="hidden sm:block w-2 lg:w-2.5 bg-[#CC1016] transform -skew-x-[20deg] ml-1 lg:ml-1.5 transition-colors duration-300 group-hover:bg-[#990000]"></div>
                
            </a>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>