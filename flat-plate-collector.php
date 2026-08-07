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
                Flat Plate Collector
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
">Flat Plate Collector</span>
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
                FLAT PLATE <span class="text-brand-red">COLLECTOR</span>
            </h1>

            <!-- Subtitle with Pipe Separators -->
            <div class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                <span>Efficient</span>
                <span class="text-[#CC1016]">•</span>
                <span>Durable</span>
                <span class="text-[#CC1016]">•</span>
                <span>Reliable</span>
            </div>

            <!-- Description Paragraph -->
            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-relaxed max-w-[500px] mb-4 font-medium">
                Solar hot water system is based on the principle of black body absorption heat transfer method. The black surface of the collector absorbs heat energy from the sun rays and transfer it to the water passing through the copper tubes.
            </p>
            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-relaxed max-w-[500px] mb-8 font-medium">
                Hot water being lighter in density, raised to the insulated storage tank and equal amount of cold water replaces this hot water from the copper tubes.
            </p>

            <!-- Features Box -->
            <div class="mt-10 bg-white rounded-2xl shadow-[0_15px_40px_rgba(0,0,0,0.08)] border border-gray-100 p-4 grid grid-cols-2 sm:grid-cols-4 gap-6 relative z-30 max-w-[580px]">

                <!-- Feature 1 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] mb-3">
                        <i class="ph ph-sun text-[24px]"></i>
                    </div>
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">High Efficiency</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Maximum heat<br>absorption</p>
                </div>

                <!-- Feature 2 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] mb-3">
                        <i class="ph ph-shield text-[24px]"></i>
                    </div>
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">Durable</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Built with premium<br>quality materials</p>
                </div>

                <!-- Feature 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] mb-3">
                        <i class="ph ph-leaf text-[24px]"></i>
                    </div>
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">Eco Friendly</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Sustainable &<br>green energy</p>
                </div>

                <!-- Feature 4 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] mb-3">
                        <i class="ph ph-shield-check text-[24px]"></i>
                    </div>
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">Long Life</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Corrosion resistant<br>& reliable</p>
                </div>

            </div>
        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative">
            <img src="assets/img/solar-water.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section>


<!-- HOW IT WORKS & SPECIFICATIONS SECTION -->
<section class="py-12 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8 flex flex-col lg:flex-row items-stretch gap-6 lg:gap-8">

        <!-- ================= LEFT CARD: HOW IT WORKS ================= -->
        <div class="w-full lg:w-[40%] bg-white rounded-2xl border border-gray-200 shadow-[0_4px_20px_rgba(0,0,0,0.03)] relative overflow-hidden flex flex-col">

            <!-- Red Ribbon Label -->
            <!-- The clip-path creates the slanted right edge -->
            <div class="absolute top-0 left-0 bg-[#CC1016] text-white font-bold text-[11px] tracking-wider uppercase py-2.5 pl-5 pr-8 z-10" style="clip-path: polygon(0 0, 100% 0, 85% 100%, 0% 100%);">
                How It Works
            </div>

            <!-- Image Container -->
            <!-- Replace the src with your actual diagram asset -->
            <div class="p-8 pt-20 flex-1 flex items-center justify-center bg-white relative">
                <img src="assets/img/flate-plate.png" alt="Flat Plate Collector Diagram" class="w-full max-w-sm h-auto object-contain">
            </div>

        </div>

        <!-- ================= RIGHT CARD: SPECIFICATIONS TABLE ================= -->
        <div class="w-full lg:w-[60%] bg-white rounded-2xl border border-gray-200 shadow-[0_4px_20px_rgba(0,0,0,0.03)] overflow-hidden flex flex-col">

            <!-- Table Header -->
            <div class="bg-[#CC1016] text-white text-center font-bold text-[13px] sm:text-[14px] uppercase tracking-wide py-3.5 px-4">
                GENIUS FNP - FLAT NON PRESSURIZED FLAT PLATE COLLECTOR
            </div>

            <!-- Table Body Wrapper -->
            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <tbody>

                        <!-- Row 1 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 w-[12%] text-center border-r border-gray-100">
                                <i class="ph ph-stack text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 w-[38%] font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Absorber coating
                            </td>
                            <td class="py-3 px-4 w-[50%] text-gray-600 text-[12.5px] leading-snug font-medium">
                                Black Chrome coating. Absorptivity > 0.96, Emissivity < 0.10
                                    </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-text-columns text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                No. of Riser Tube
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                9
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-cylinder text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Riser tube
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                Copper tube of diameter 12.5 mm & 0.56 mm thick
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-arrows-left-right text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Header tube
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                Copper tube of diameter 25mm & 0.71 mm thick
                            </td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-wrench text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Bonding - Riser tube & Header
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                High Quality brazing
                            </td>
                        </tr>

                        <!-- Row 6 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-magnet text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Bonding- Fin & Riser tube
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                Ultrasonic Welding
                            </td>
                        </tr>

                        <!-- Row 7 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-wall text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Back Insulation
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                Resin bonded glass wool
                            </td>
                        </tr>

                        <!-- Row 8 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-grid-four text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Glazing
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                1000 * 2000mm size clear toughened glass with thickness 4 mm
                            </td>
                        </tr>

                        <!-- Row 9 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-circle-dashed text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Gaskets & Grommets
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                High Quality EPDM Rubber
                            </td>
                        </tr>

                        <!-- Row 10 -->
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-nut text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Absorber connection flanges
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                Brass forged flanges- 63 mm Dia
                            </td>
                        </tr>

                        <!-- Row 11 (Last Row) -->
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="py-3 px-4 text-center border-r border-gray-100">
                                <i class="ph ph-cube text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-4 font-semibold text-gray-800 text-[12.5px] border-r border-gray-100 leading-snug">
                                Box Material
                            </td>
                            <td class="py-3 px-4 text-gray-600 text-[12.5px] leading-snug font-medium">
                                Powder coated Aluminum sections of 100mm x 25mm x 1.4mm thickness
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>

    </div>
</section>

<!-- STORAGE TANK SPECIFICATIONS & FEATURES SECTION -->
<section class="py-10 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8 flex flex-col lg:flex-row items-stretch gap-6 lg:gap-8">

        <!-- ================= LEFT COLUMN: SPECIFICATIONS TABLE ================= -->
        <div class="w-full lg:w-[62%] xl:w-[65%] flex flex-col relative">

            <!-- Custom Red Ribbon Header -->
            <div class="bg-[#CC1016] inline-flex items-center text-white font-bold text-[12px] sm:text-[13px] tracking-wide uppercase py-3 px-6 rounded-tl-xl relative z-10 shadow-sm" style="clip-path: polygon(0 0, 80% 0, 92% 100%, 0 100%); padding-right: 45px; width: max-content;">
                STORAGE TANK
            </div>

            <!-- Table Container -->
            <div class="bg-white border border-gray-200 rounded-b-xl rounded-tr-xl overflow-hidden -mt-[1px] shadow-[0_4px_20px_rgba(0,0,0,0.02)] relative z-0">
                <table class="w-full text-left border-collapse min-w-[500px]">
                    <tbody>

                        <!-- Row 1 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200">
                            <td class="py-3 px-4 w-[12%] text-center border-r border-gray-200">
                                <i class="ph ph-cylinder text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 w-[40%] font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Inner Tank
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Stainless Steel 304 - L / Copper / MS
                            </td>
                        </tr>

                        <!-- Row 2 -->
                        <tr class="bg-white border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-fire text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Inner Tank Welding
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Seam Welding/ Gas Brazing
                            </td>
                        </tr>

                        <!-- Row 3 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-intersect text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Outer Tank Material
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Stainless Steel/ Coated Sheet
                            </td>
                        </tr>

                        <!-- Row 4 -->
                        <tr class="bg-white border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-drop text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Tank Capacity
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                100 / 150 / 200 / 250 / 300 / 500 LPD
                            </td>
                        </tr>

                        <!-- Row 5 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-git-branch text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Inlet/Outlet Pipe
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Stainless Steel / Brass
                            </td>
                        </tr>

                        <!-- Row 6 -->
                        <tr class="bg-white border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-asterisk text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Filler Material
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Stainless Steel / Copper
                            </td>
                        </tr>

                        <!-- Row 7 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-cloud text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Tank Side Dish
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Aluminum Powder Coated
                            </td>
                        </tr>

                        <!-- Row 8 -->
                        <tr class="bg-white border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-grid-four text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Insulation
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                PUF - 50 MM
                            </td>
                        </tr>

                        <!-- Row 9 -->
                        <tr class="bg-[#F8F9FA] border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-lightning text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Electrical Backup
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                Provided ISI Make (Optional)
                            </td>
                        </tr>

                        <!-- Row 10 -->
                        <tr class="bg-white border-b border-gray-200">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-crane text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Supporting Structure
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                MS Powder Coated
                            </td>
                        </tr>

                        <!-- Row 11 -->
                        <tr class="bg-[#F8F9FA]">
                            <td class="py-3 px-4 text-center border-r border-gray-200">
                                <i class="ph ph-gauge text-[#CC1016] text-[22px]"></i>
                            </td>
                            <td class="py-3 px-5 font-semibold text-gray-800 text-[12.5px] border-r border-gray-200 leading-snug">
                                Pressure withstand
                            </td>
                            <td class="py-3 px-5 text-gray-700 text-[12.5px] font-medium">
                                4 bar for pressurized model
                            </td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>

        <!-- ================= RIGHT COLUMN: PERFORMANCE CARD ================= -->
        <div class="w-full lg:w-[38%] xl:w-[35%] bg-white rounded-2xl border border-gray-200 shadow-[0_10px_30px_rgba(0,0,0,0.04)] overflow-hidden relative flex flex-col p-8 lg:p-10 min-h-[500px]">

            <!-- Card Header -->
            <div class="mb-8 relative z-10">
                <h3 class="font-display font-bold text-2xl lg:text-[26px] leading-[1.1] text-gray-900 mb-4 tracking-tight">
                    BUILT FOR<br>
                    <span class="text-[#CC1016]">PERFORMANCE</span>
                </h3>
                <div class="w-10 h-[2.5px] bg-[#CC1016]"></div>
            </div>

            <!-- Features List -->
            <div class="flex flex-col gap-6 relative z-10">

                <!-- Feature 1 -->
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-full border border-[#CC1016]/30 flex items-center justify-center text-[#CC1016] bg-white flex-shrink-0 shadow-sm mt-0.5">
                        <i class="ph ph-shield-check text-[22px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h5 class="font-bold text-gray-900 text-[13px] mb-1">Corrosion Resistant</h5>
                        <p class="text-[11.5px] text-gray-600 font-medium leading-snug pr-4">High quality materials for long lasting performance</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-full border border-[#CC1016]/30 flex items-center justify-center text-[#CC1016] bg-white flex-shrink-0 shadow-sm mt-0.5">
                        <!-- Custom SVG for Heat Waves -->
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M7 16c-1.5-2-1.5-4 0-6s1.5-4 0-6" />
                            <path d="M12 16c-1.5-2-1.5-4 0-6s1.5-4 0-6" />
                            <path d="M17 16c-1.5-2-1.5-4 0-6s1.5-4 0-6" />
                            <line x1="3" y1="20" x2="21" y2="20" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <h5 class="font-bold text-gray-900 text-[13px] mb-1">High Heat Absorption</h5>
                        <p class="text-[11.5px] text-gray-600 font-medium leading-snug pr-4">Black chrome coating for maximum efficiency</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded-full border border-[#CC1016]/30 flex items-center justify-center text-[#CC1016] bg-white flex-shrink-0 shadow-sm mt-0.5">
                        <i class="ph ph-drop text-[22px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h5 class="font-bold text-gray-900 text-[13px] mb-1">Safe & Reliable</h5>
                        <p class="text-[11.5px] text-gray-600 font-medium leading-snug pr-4">Designed for safe and consistent hot water supply</p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="flex items-start gap-4 mb-10">
                    <div class="w-11 h-11 rounded-full border border-[#CC1016]/30 flex items-center justify-center text-[#CC1016] bg-white flex-shrink-0 shadow-sm mt-0.5">
                        <i class="ph ph-wrench text-[22px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h5 class="font-bold text-gray-900 text-[13px] mb-1">Low Maintenance</h5>
                        <p class="text-[11.5px] text-gray-600 font-medium leading-snug pr-4">Simple design for easy installation and maintenance</p>
                    </div>
                </div>

            </div>

            <!-- Bottom Right Graphic (Slanted Red BG + Image) -->
            <div class="absolute bottom-0 right-0 w-[90%] h-[180px] z-0 pointer-events-none"> 
                <div class="absolute bottom-0 right-0 w-full h-full bg-[#CC1016]" style="clip-path: polygon(100% 0, 100% 100%, 0 100%, 30% 65%);"></div> 
                <img src="assets/img/flate-plate2.png" alt="Genius Solar Water Heater" class="absolute bottom-0 right-2 w-[75%] h-auto object-contain drop-shadow-xl z-10 transform hover:scale-105 transition-transform duration-500">
            </div>

        </div>

    </div>
</section>

<?php include 'footer.php'; ?>