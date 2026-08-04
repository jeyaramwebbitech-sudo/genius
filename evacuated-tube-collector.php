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
                Evacuated Tube Collector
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
                <span class="text-brand-red">Evacuated Tube Collector</span>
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
                EVACUATED TUBE <span class="text-brand-red">COLLECTOR</span>
            </h1>

            <!-- Subtitle with Pipe Separators -->
            <div class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                <span>High Efficiency Solar Water Heating Solution</span>
            </div>

            <!-- Description Paragraph -->
            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-relaxed max-w-[500px] mb-4 font-medium">
                GENIUS is the best Solar Water Heating Solution by using the latest technology which meets your water heating needs even in the hardest water conditions, without the worry of corrosion, leaks or blockages.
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
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">Corrosion Free</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Rust & corrosion<br>resistant</p>
                </div>

                <!-- Feature 3 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] mb-3">
                        <i class="ph ph-leaf text-[24px]"></i>
                    </div>
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">Long Life</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Built for extended<br>performance</p>
                </div>

                <!-- Feature 4 -->
                <div class="flex flex-col items-center text-center">
                    <div class="w-12 h-12 rounded-full border-[1.5px] border-[#CC1016] flex items-center justify-center text-[#CC1016] mb-3">
                        <i class="ph ph-shield-check text-[24px]"></i>
                    </div>
                    <h5 class="font-bold text-gray-900 text-[11px] uppercase tracking-wide mb-1">Environment Friendly</h5>
                    <p class="text-[11px] text-gray-500 font-medium leading-tight">Save energy &<br>reduce emissions</p>
                </div>

            </div>
        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative">
            <img src="assets/img/solar-water2.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section>

<!-- SOLAR WATER HEATER - DOMESTIC SECTION -->
<section class="py-12 lg:py-16 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">

        <!-- ================= LEFT COLUMN: RED FEATURE CARD ================= -->
        <div class="relative rounded-[24px] overflow-hidden p-8 sm:p-10 min-h-[420px] flex bg-cover bg-center bg-no-repeat" style="background-image: url('assets/img/evacuated.png');">

         
            <!-- Features List -->
            <div class="relative z-10 flex flex-col justify-center gap-8 w-full sm:w-[65%] lg:w-[55%]">

                <!-- Feature 1: Heat Absorption -->
                <div class="flex items-start gap-4">
                    <div class="text-white flex-shrink-0 mt-1">
                        <!-- Using Phosphor drop/heat icon equivalent -->
                        <i class="ph ph-drop text-[32px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-white text-[13px] uppercase tracking-wide mb-1">Heat Absorption</h4>
                        <p class="text-white/90 text-[12px] font-medium leading-relaxed pr-4">
                            Vacuum tubes absorb maximum solar energy
                        </p>
                    </div>
                </div>

                <!-- Feature 2: Preserves Water Quality -->
                <div class="flex items-start gap-4">
                    <div class="text-white flex-shrink-0 mt-1">
                        <i class="ph ph-shield-check text-[32px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-white text-[13px] uppercase tracking-wide mb-1">Preserves Water Quality</h4>
                        <p class="text-white/90 text-[12px] font-medium leading-relaxed pr-2">
                            PUF insulation & assistant tank prevents hot & cold water mixing
                        </p>
                    </div>
                </div>

                <!-- Feature 3: Energy Saving -->
                <div class="flex items-start gap-4">
                    <div class="text-white flex-shrink-0 mt-1">
                        <i class="ph ph-plug text-[32px]"></i>
                    </div>
                    <div class="flex flex-col">
                        <h4 class="font-bold text-white text-[13px] uppercase tracking-wide mb-1">Energy Saving</h4>
                        <p class="text-white/90 text-[12px] font-medium leading-relaxed pr-4">
                            Consumes zero electricity & reduces energy bills
                        </p>
                    </div>
                </div>

            </div>

        </div>

        <!-- ================= RIGHT COLUMN: TEXT CONTENT ================= -->
        <div class="flex flex-col py-4">

            <!-- Title -->
            <h2 class="font-display font-bold text-[22px] sm:text-[26px] text-gray-900 mb-6 uppercase tracking-tight">
                SOLAR WATER HEATER – <span class="text-[#CC1016]">DOMESTIC</span>
            </h2>

            <!-- Paragraphs -->
            <div class="space-y-5 text-[14px] text-gray-700 font-medium leading-[1.8]">
                <p>
                    ETC's are the absorber of the solar water heater. They absorb solar energy converting it into heat for use in water heating. We provide Vacuum Tube High Efficiency Solar Collectors with PUF insulated Solar Water Tanks. These tanks are also equipped with Assistant Tanks to prevent Hot and Cold water mixing, hence increasing the efficiency of the systems.
                </p>
                <p>
                    All our systems come with PUF Insulated High Grade Stainless Steel for the inner tanks with the external tanks being powder coated/Stainless Steel for increased life.
                </p>
                <p>
                    Our systems come with 5 year's replacement guarantee and 15 years warranty for the Vacuum Tubes. Range: 100LPD to 500LPD
                </p>
            </div>

            <!-- Product Model Footer -->
            <div class="mt-8 text-[14px] text-gray-900">
                <span class="font-bold">Product Model:</span> <span class="font-medium text-gray-700">Powder Coated & Stainless Steel</span>
            </div>

        </div>

    </div>
</section>

<!-- FEATURES & SPECIFICATIONS CARDS SECTION -->
<section class="py-8 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-6 grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-8 items-stretch">

        <!-- ================= LEFT CARD: FEATURES ================= -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] flex flex-col relative overflow-hidden h-full">

            <!-- Red Ribbon Header -->
            <div class="bg-[#CC1016] text-white font-bold text-[13px] tracking-widest uppercase py-3 px-6 pr-12 relative z-10 w-max" style="clip-path: polygon(0 0, 100% 0, 82% 100%, 0 100%);">
                FEATURES
            </div>

            <!-- Features List -->
            <div class="p-6 sm:p-8 flex-1 flex flex-col justify-center gap-5">

                <!-- Item 1 -->
                <div class="flex items-center gap-4">
                    <i class="ph-bold ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0"></i>
                    <span class="font-bold text-gray-800 text-[13.5px] sm:text-[14.5px]">No scale formation</span>
                </div>

                <!-- Item 2 -->
                <div class="flex items-center gap-4">
                    <i class="ph-bold ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0"></i>
                    <span class="font-bold text-gray-800 text-[13.5px] sm:text-[14.5px]">No pipe blockage</span>
                </div>

                <!-- Item 3 -->
                <div class="flex items-center gap-4">
                    <i class="ph-bold ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0"></i>
                    <span class="font-bold text-gray-800 text-[13.5px] sm:text-[14.5px]">High density compressed PUF Insulation</span>
                </div>

                <!-- Item 4 -->
                <div class="flex items-center gap-4">
                    <i class="ph-bold ph-check-circle text-[#CC1016] text-[22px] flex-shrink-0"></i>
                    <span class="font-bold text-gray-800 text-[13.5px] sm:text-[14.5px]">Store hot water for upto 48 hrs.</span>
                </div>

            </div>
        </div>

        <!-- ================= RIGHT CARD: SPECIFICATIONS ================= -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-[0_4px_20px_rgba(0,0,0,0.03)] flex flex-col relative overflow-hidden h-full">

            <!-- Dark Navy Ribbon Header -->
            <div class="bg-[#0A1128] text-white font-bold text-[13px] tracking-widest uppercase py-3 px-6 pr-12 relative z-10 w-max" style="clip-path: polygon(0 0, 100% 0, 88% 100%, 0 100%);">
                SPECIFICATIONS
            </div>

            <!-- Specifications Grid -->
            <div class="p-6 sm:p-8 flex-1 flex flex-col justify-center gap-5">

                <!-- Spec 1 -->
                <div class="grid grid-cols-[30px_160px_1fr] sm:grid-cols-[40px_200px_1fr] items-center gap-2">
                    <div class="flex items-center text-gray-500">
                        <i class="ph ph-wrench text-[22px]"></i>
                    </div>
                    <div class="font-semibold text-gray-800 text-[13.5px] sm:text-[14px]">
                        Tube Specifications
                    </div>
                    <div class="font-medium text-gray-600 text-[13.5px] sm:text-[14px]">
                        47-1800mm or 58-1800mm
                    </div>
                </div>

                <!-- Spec 2 -->
                <div class="grid grid-cols-[30px_160px_1fr] sm:grid-cols-[40px_200px_1fr] items-center gap-2">
                    <div class="flex items-center text-gray-500">
                        <i class="ph ph-cylinder text-[22px]"></i>
                    </div>
                    <div class="font-semibold text-gray-800 text-[13.5px] sm:text-[14px]">
                        Inner Tank Material
                    </div>
                    <div class="font-medium text-gray-600 text-[13.5px] sm:text-[14px]">
                        Stainless Steel L grade 304
                    </div>
                </div>

                <!-- Spec 3 -->
                <div class="grid grid-cols-[30px_160px_1fr] sm:grid-cols-[40px_200px_1fr] items-center gap-2">
                    <div class="flex items-center text-gray-500">
                        <i class="ph ph-thermometer-simple text-[22px]"></i>
                    </div>
                    <div class="font-semibold text-gray-800 text-[13.5px] sm:text-[14px]">
                        Tank Insulation
                    </div>
                    <div class="font-medium text-gray-600 text-[13.5px] sm:text-[14px]">
                        PUF 50mm
                    </div>
                </div>

                <!-- Spec 4 -->
                <div class="grid grid-cols-[30px_160px_1fr] sm:grid-cols-[40px_200px_1fr] items-center gap-2">
                    <div class="flex items-center text-gray-500">
                        <i class="ph ph-shield-check text-[22px]"></i>
                    </div>
                    <div class="font-semibold text-gray-800 text-[13.5px] sm:text-[14px]">
                        Warranty
                    </div>
                    <div class="font-medium text-gray-600 text-[13.5px] sm:text-[14px]">
                        5 Years & 10 Years
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- TECHNICAL SPECIFICATION SECTION -->
<section class="py-12 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">

        <!-- ================= SECTION HEADER ================= -->
        <div class="flex items-center justify-center gap-4 mb-8">
            <div class="h-[1.5px] w-12 sm:w-24 bg-[#CC1016]"></div>
            <h2 class="font-display font-bold text-[18px] sm:text-[22px] uppercase tracking-wide text-gray-900 text-center">
                GENIUS ETC – <span class="text-[#CC1016]">TECHNICAL SPECIFICATION</span>
            </h2>
            <div class="h-[1.5px] w-12 sm:w-24 bg-[#CC1016]"></div>
        </div>

        <!-- ================= SPECIFICATION TABLES WRAPPER ================= -->
        <!-- Outer wrapper with subtle border and padding to match the design -->
        <div class="bg-white border border-gray-200 rounded-xl p-2 sm:p-3 shadow-[0_4px_20px_rgba(0,0,0,0.03)] flex flex-col lg:flex-row gap-3 lg:gap-4">

            <!-- LEFT TABLE (RED HEADER) -->
            <div class="w-full lg:w-1/2 overflow-x-auto border border-gray-200 rounded-lg">
                <table class="w-full text-left border-collapse min-w-[500px]">
                    <thead>
                        <tr class="bg-[#CC1016] text-white text-[13px] uppercase tracking-wide">
                            <th class="py-3 px-5 w-[38%] font-semibold border-r border-[#A30005]">
                                DESCRIPTION
                            </th>
                            <th class="py-3 px-5 font-semibold">
                                DETAILS
                            </th>
                        </tr>
                    </thead>
                    <tbody class="text-[13.5px] text-gray-800 font-medium">

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Tank Capacity</td>
                            <td class="py-3.5 px-5">100 / 150 / 200 / 250 / 300 / 500 LPD</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Inner Tank</td>
                            <td class="py-3.5 px-5">Stainless Steel 304 - L / Copper / MS</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Inner Tank Welding</td>
                            <td class="py-3.5 px-5">Seam Welding / Gas Brazing</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Outer Tank Material</td>
                            <td class="py-3.5 px-5">Stainless Steel / Coated Sheet</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Tank Side Dish</td>
                            <td class="py-3.5 px-5">Aluminum Powder Coated</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Solar Collector</td>
                            <td class="py-3.5 px-5">Evacuated Tube Collectors</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">No of Tubes</td>
                            <td class="py-3.5 px-5">Vary based on capacities</td>
                        </tr>

                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Collector Tube Seals</td>
                            <td class="py-3.5 px-5">Specially designed seals made of silicon rubber</td>
                        </tr>

                    </tbody>
                </table>
            </div>

            <!-- RIGHT TABLE (NAVY HEADER) -->
            <div class="w-full lg:w-1/2 overflow-x-auto border border-gray-200 rounded-lg">
                <table class="w-full text-left border-collapse min-w-[500px]">
                    <thead>
                        <tr class="bg-[#0A1128] text-white text-[13px] uppercase tracking-wide">
                            <th class="py-3 px-5 w-[38%] font-semibold border-r border-gray-700">
                                DESCRIPTION
                            </th>
                            <th class="py-3 px-5 font-semibold">
                                DETAILS
                            </th>
                        </tr>
                    </thead>
                    <tbody class="text-[13.5px] text-gray-800 font-medium">

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Backup Heater</td>
                            <td class="py-3.5 px-5">Provided (Optional)</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Insulation</td>
                            <td class="py-3.5 px-5">PUF - 50 MM</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Supporting Structure</td>
                            <td class="py-3.5 px-5">MS Powder Coated</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Type of Circulation</td>
                            <td class="py-3.5 px-5">Thermosyphon</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Tube Length</td>
                            <td class="py-3.5 px-5">1800 mm</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Vacuum Tube Outer Diameter</td>
                            <td class="py-3.5 px-5">58 mm</td>
                        </tr>

                        <tr class="border-b border-gray-200 hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Temperature</td>
                            <td class="py-3.5 px-5">65 degree C to 85 degree C</td>
                        </tr>

                        <tr class="hover:bg-gray-50/50">
                            <td class="py-3.5 px-5 border-r border-gray-200 font-semibold text-gray-800">Type of Fasteners</td>
                            <td class="py-3.5 px-5">Stainless steel / Galvanized</td>
                        </tr>

                    </tbody>
                </table>
            </div>

        </div>
    </div>
</section>

<!-- FEATURE HIGHLIGHTS STRIP -->
<section class="py-8 bg-white font-sans">
    <div class="max-w-[1400px] mx-auto px-4 lg:px-8">

        <!-- Main Dark Container -->
        <div class="bg-[#0A1128] rounded-[16px] py-8 px-6 lg:px-10 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-8 lg:gap-0 shadow-lg">

            <!-- Feature 1: Zero Electricity -->
            <div class="flex items-center gap-4 lg:w-[23%]">
                <i class="ph ph-leaf text-[#E51921] text-[36px] sm:text-[40px] flex-shrink-0"></i>
                <div class="flex flex-col">
                    <h4 class="text-white font-bold text-[13px] sm:text-[14px] uppercase tracking-wide mb-1 leading-tight">Zero Electricity</h4>
                    <p class="text-gray-300 text-[11.5px] sm:text-[12.5px] font-medium leading-snug">
                        Works on solar energy without any electricity
                    </p>
                </div>
            </div>

            <!-- Divider (Hidden on mobile) -->
            <div class="hidden lg:block w-[1px] h-[50px] bg-white/10"></div>

            <!-- Feature 2: Rust & Corrosion Free -->
            <div class="flex items-center gap-4 lg:w-[23%]">
                <i class="ph ph-shield-check text-[#E51921] text-[36px] sm:text-[40px] flex-shrink-0"></i>
                <div class="flex flex-col">
                    <h4 class="text-white font-bold text-[13px] sm:text-[14px] uppercase tracking-wide mb-1 leading-tight">Rust & Corrosion Free</h4>
                    <p class="text-gray-300 text-[11.5px] sm:text-[12.5px] font-medium leading-snug">
                        High quality material ensures long life & durability
                    </p>
                </div>
            </div>

            <!-- Divider (Hidden on mobile) -->
            <div class="hidden lg:block w-[1px] h-[50px] bg-white/10"></div>

            <!-- Feature 3: High Durability -->
            <div class="flex items-center gap-4 lg:w-[23%]">
                <i class="ph ph-thumbs-up text-[#E51921] text-[36px] sm:text-[40px] flex-shrink-0"></i>
                <div class="flex flex-col">
                    <h4 class="text-white font-bold text-[13px] sm:text-[14px] uppercase tracking-wide mb-1 leading-tight">High Durability</h4>
                    <p class="text-gray-300 text-[11.5px] sm:text-[12.5px] font-medium leading-snug">
                        Withstands hard water conditions & pressure
                    </p>
                </div>
            </div>

            <!-- Divider (Hidden on mobile) -->
            <div class="hidden lg:block w-[1px] h-[50px] bg-white/10"></div>

            <!-- Feature 4: Low Maintenance -->
            <div class="flex items-center gap-4 lg:w-[23%]">
                <!-- Custom SVG for Crossed Wrenches -->
                <div class="text-[#E51921] flex-shrink-0 w-[36px] h-[36px] sm:w-[40px] sm:h-[40px]">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="w-full h-full">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                        <path d="M9.3 8.7l-4 4"></path>
                    </svg>
                </div>
                <div class="flex flex-col">
                    <h4 class="text-white font-bold text-[13px] sm:text-[14px] uppercase tracking-wide mb-1 leading-tight">Low Maintenance</h4>
                    <p class="text-gray-300 text-[11.5px] sm:text-[12.5px] font-medium leading-snug">
                        Leak proof & easy to maintain
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>