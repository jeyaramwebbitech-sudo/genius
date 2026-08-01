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
                Solar Power Plants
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
                <span class="text-brand-red">Solar Power Plants</span>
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
                Solar <span class="text-brand-red">Power Plants</span>
            </h1>

            <!-- Subtitle with Pipe Separators -->
            <div class="text-[16px] sm:text-[18px] lg:text-[20px] text-gray-800 font-medium flex items-center gap-3 sm:gap-4 mb-5">
                <span>Clean</span>
                <span class="text-brand-red font-light">|</span>
                <span>Smart</span>
                <span class="text-brand-red font-light">|</span>
                <span>Sustainable Energy</span>
            </div>

            <!-- Description Paragraph -->
            <p class="text-[13px] sm:text-[14px] text-gray-600 leading-relaxed max-w-[500px] mb-8 font-medium">
                Harness the power of the sun with our advanced Solar Power Plants. A reliable, cost-effective and eco-friendly solution for uninterrupted power.
            </p>

            <!-- Feature Pills (2x2 Grid on Mobile, Row on Desktop) -->
            <div class="flex flex-wrap items-center gap-3 sm:gap-4">

                <!-- Pill 1: Clean Energy -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.03)] p-2.5 sm:p-3 pr-4 sm:pr-5 flex items-center gap-3 w-[47%] sm:w-auto">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-[1.5px] border-brand-red flex items-center justify-center flex-shrink-0 text-brand-red">
                        <i class="ph ph-leaf text-[16px] sm:text-[20px]"></i>
                    </div>
                    <span class="text-[14px] sm:text-[14px] font-bold text-gray-900 leading-tight">Clean<br>Energy</span>
                </div>

                <!-- Pill 2: Lower Power Cost -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.03)] p-2.5 sm:p-3 pr-4 sm:pr-5 flex items-center gap-3 w-[47%] sm:w-auto">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-[1.5px] border-brand-red flex items-center justify-center flex-shrink-0 text-brand-red">
                        <i class="ph ph-currency-inr text-[16px] sm:text-[20px]"></i>
                    </div>
                    <span class="text-[14px] sm:text-[14px] font-bold text-gray-900 leading-tight">Lower Power<br>Cost</span>
                </div>

                <!-- Pill 3: Reliable Performance -->
                <div class="bg-white rounded-xl border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.03)] p-2.5 sm:p-3 pr-4 sm:pr-5 flex items-center gap-3 w-[47%] sm:w-auto">
                    <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border-[1.5px] border-brand-red flex items-center justify-center flex-shrink-0 text-brand-red">
                        <i class="ph ph-lightning text-[16px] sm:text-[20px]"></i>
                    </div>
                    <span class="text-[14px] sm:text-[14px] font-bold text-gray-900 leading-tight">Reliable<br>Performance</span>
                </div>

            </div>
        </div>
        <!-- Right Content Area -->
        <div class="w-full lg:w-[45%] h-full z-0 pointer-events-none overflow-hidden relative">
            <img src="assets/img/solar-about.png" alt="Solar Power Plant Solutions" class="w-full h-full object-cover object-center">
        </div>
    </div>
</section>

<!-- PRODUCT FEATURE CARD SECTION -->
<section class="py-12 pb-0 bg-white relative overflow-hidden font-sans">

    <!-- Faint Red Dotted Background Pattern (Bottom Right) -->
    <div class="absolute bottom-0 right-0 w-[400px] h-[300px] bg-[radial-gradient(#E51921_1.5px,transparent_1.5px)] [background-size:20px_20px] opacity-[0.15] z-0 pointer-events-none" style="mask-image: radial-gradient(circle at bottom right, black, transparent 70%);"></div>

    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10">

        <!-- Main Card Container -->
        <div class="bg-white rounded-[20px] md:rounded-[24px] border border-gray-100 shadow-[0_8px_30px_rgba(0,0,0,0.04)] p-4 sm:p-6 flex flex-col lg:flex-row items-stretch gap-8 lg:gap-10">

            <!-- Left Column: Image -->
            <div class="w-full lg:w-[40%] xl:w-[35%] flex-shrink-0">
                <!-- Replace with exact image from the design -->
                <img src="assets/img/solar-off.png"
                    alt="Solar Off Grid Stand-alone System"
                    class="w-full h-full object-cover rounded-xl sm:rounded-2xl">
            </div>

            <!-- Right Column: Content -->
            <div class="w-full lg:w-[60%] xl:w-[65%] flex flex-col justify-center py-2 lg:py-6 lg:pr-6">

                <!-- Title -->
                <h3 class="font-display font-bold text-3xl text-brand-dark mb-5 tracking-tight">
                    SOLAR OFF GRID <span class="text-brand-red">(STAND-ALONE)</span>
                </h3>

                <!-- Description -->
                <p class="text-[13px] sm:text-[14px] text-gray-600 leading-[1.7] font-medium mb-2 max-w-[95%]">
                    Solar Off grid (stand-alone) solar PV systems work with batteries. The solar energy is stored in the battery and used to feed building loads after conversion from DC to AC power with a stand-alone inverter.
                </p>

                <!-- Feature Pills Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-auto">

                    <!-- Feature Pill 1: Battery Storage -->
                    <div class="bg-[#FCFCFC] border border-gray-100 rounded-xl p-3.5 sm:p-4 flex items-start gap-3.5 hover:shadow-[0_4px_15px_rgba(0,0,0,0.03)] transition-all duration-300 group">
                        <i class="ph ph-battery-charging text-[28px] text-brand-red flex-shrink-0 mt-0.5 group-hover:scale-110 transition-transform"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-[14px] sm:text-[13px] mb-0.5">Battery Storage</h5>
                            <p class="text-[14px] text-gray-500 leading-[1.4] font-medium">Power available<br>24/7</p>
                        </div>
                    </div>

                    <!-- Feature Pill 2: Stand-alone Inverter -->
                    <div class="bg-[#FCFCFC] border border-gray-100 rounded-xl p-3.5 sm:p-4 flex items-start gap-3.5 hover:shadow-[0_4px_15px_rgba(0,0,0,0.03)] transition-all duration-300 group">
                        <i class="ph ph-cpu text-[28px] text-brand-red flex-shrink-0 mt-0.5 group-hover:scale-110 transition-transform"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-[14px] sm:text-[13px] mb-0.5">Stand-alone Inverter</h5>
                            <p class="text-[14px] text-gray-500 leading-[1.4] font-medium">DC to AC power<br>conversion</p>
                        </div>
                    </div>

                    <!-- Feature Pill 3: Ideal For -->
                    <div class="bg-[#FCFCFC] border border-gray-100 rounded-xl p-3.5 sm:p-4 flex items-start gap-3.5 hover:shadow-[0_4px_15px_rgba(0,0,0,0.03)] transition-all duration-300 group">
                        <i class="ph ph-house-line text-[28px] text-brand-red flex-shrink-0 mt-0.5 group-hover:scale-110 transition-transform"></i>
                        <div>
                            <h5 class="font-bold text-gray-900 text-[14px] sm:text-[13px] mb-0.5">Ideal For</h5>
                            <p class="text-[14px] text-gray-500 leading-[1.4] font-medium">Remote areas &<br>off-grid locations</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

<!-- SOLAR ON GRID SECTION -->
<section class="relative py-16 pb-0 bg-[#FAFAFA] font-sans">

    <!-- Faint Red Dotted Background Pattern (Top Right) -->
    <div class="absolute top-0 right-0 w-[400px] h-[300px] bg-[radial-gradient(#E51921_1.5px,transparent_1.5px)] [background-size:20px_20px] opacity-[0.15] z-0 pointer-events-none" style="mask-image: radial-gradient(circle at top right, black, transparent 70%);"></div>

    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10">

        <div class="bg-white py-8 p-8 lg:p-12 rounded-[24px] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100">

            <div class="flex flex-col lg:flex-row overflow-hidden relative z-10">

                <!-- Left Column: Content & Features -->
                <div class="w-full lg:w-[55%] lg:pr-14">

                    <!-- Title -->
                    <h2 class="font-display font-bold text-3xl text-brand-dark mb-5 tracking-tight">
                        SOLAR ON GRID <span class="text-brand-red">(GRID CONNECTED)</span>
                    </h2>

                    <!-- Main Description -->
                    <p class="text-[13.5px] sm:text-[14.5px] text-gray-600 leading-[1.7] font-medium mb-8">
                        Solar On grid (Grid Connected) solar PV systems feed solar energy directly into the building loads without battery storage. Surplus energy, if any, is exported to the grid and shortfall, if any, is imported from the grid.
                    </p>

                    <!-- Features Heading -->
                    <div class="flex items-center gap-4 mb-4">
                        <h4 class="font-bold text-[18px] text-brand-red">Features</h4>
                        <div class="h-[1px] w-12 bg-red-200"></div>
                    </div>

                    <!-- Features Description -->
                    <p class="text-[13px] sm:text-[14px] text-gray-600 leading-[1.7] font-medium mb-8">
                        A Solar Grid-tied Inverter converts the DC output of PV modules into AC power suitable for transmission on the power grid, or used it for your own consumption, often deploying reactive power to meet new grid codes.
                    </p>

                    <!-- Features Mini Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-6">

                        <!-- Feature 1 -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-14 h-14 rounded-2xl bg-white border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.04)] flex items-center justify-center mb-3 text-brand-red">
                                <i class="ph ph-trend-down text-[28px]"></i>
                            </div>
                            <span class="text-[14px] font-bold text-gray-900 leading-tight">Lower Electricity<br>Bills</span>
                        </div>

                        <!-- Feature 2 -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-14 h-14 rounded-2xl bg-white border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.04)] flex items-center justify-center mb-3 text-brand-red">
                                <i class="ph ph-broadcast text-[28px]"></i>
                            </div>
                            <span class="text-[14px] font-bold text-gray-900 leading-tight">Net Metering<br>Benefit</span>
                        </div>

                        <!-- Feature 3 -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-14 h-14 rounded-2xl bg-white border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.04)] flex items-center justify-center mb-3 text-brand-red">
                                <i class="ph ph-shield-check text-[28px]"></i>
                            </div>
                            <span class="text-[14px] font-bold text-gray-900 leading-tight">Reliable &<br>Hassle Free</span>
                        </div>

                        <!-- Feature 4 -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-14 h-14 rounded-2xl bg-white border border-gray-100 shadow-[0_4px_15px_rgba(0,0,0,0.04)] flex items-center justify-center mb-3 text-brand-red">
                                <i class="ph ph-leaf text-[28px]"></i>
                            </div>
                            <span class="text-[14px] font-bold text-gray-900 leading-tight">Environment<br>Friendly</span>
                        </div>

                    </div>
                </div>

                <div class="w-full h-[1px] lg:w-[1px] lg:h-auto bg-gray-100 my-4 lg:my-12"></div>

                <div class="w-full lg:w-[45%] flex items-center justify-center bg-white relative">
                    <img src="assets/img/solar.png" alt="Solar On Grid Diagram Flow" class="w-full h-auto object-contain">
                </div>

            </div>

            <div class="relative w-full mx-auto p-6 lg:p-8 bg-white rounded-[1.5rem] border border-brand-red/30 shadow-[0_8px_30px_rgba(229,25,33,0.06)] z-20">

                <div class="flex items-center gap-4 mb-4">
                    <h4 class="font-bold text-[18px] text-brand-red">Specifications</h4>
                    <div class="h-[1px] w-12 bg-red-200"></div>
                </div>

                <div class="flex-1 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-y-6 gap-x-4">

                    <!-- Row 1 -->
                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Type of Solar Cells</span>
                            <span class="text-[14px] text-gray-500 font-medium">Mono / Poly Crystal Line</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Inverter</span>
                            <span class="text-[14px] text-gray-500 font-medium">PCU</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Wave Form</span>
                            <span class="text-[14px] text-gray-500 font-medium">Sine Wave</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Battery Type</span>
                            <span class="text-[14px] text-gray-500 font-medium">Tubular / C10 Rating</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Charging Hours</span>
                            <span class="text-[14px] text-gray-500 font-medium">5 - 6 Hours</span>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Charging Hours</span>
                            <span class="text-[14px] text-gray-500 font-medium">5 - 6 Hours</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Operating Volts</span>
                            <span class="text-[14px] text-gray-500 font-medium">230 Volt AC</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Mounting Structure</span>
                            <span class="text-[14px] text-gray-500 font-medium">MS Painted</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Backup Time</span>
                            <span class="text-[14px] text-gray-500 font-medium">5 - 6 Hours</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Interconnecting Wires</span>
                            <span class="text-[14px] text-gray-500 font-medium">Provided</span>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

<!-- SOLAR ON GRID SECTION -->
<section class="relative py-16 pb-8 bg-[#FAFAFA] font-sans">

    <!-- Faint Red Dotted Background Pattern (Top Right) -->
    <div class="absolute top-0 right-0 w-[400px] h-[300px] bg-[radial-gradient(#E51921_1.5px,transparent_1.5px)] [background-size:20px_20px] opacity-[0.15] z-0 pointer-events-none" style="mask-image: radial-gradient(circle at top right, black, transparent 70%);"></div>

    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10">

        <div class="bg-white py-8 p-8 lg:p-12 rounded-[24px] shadow-[0_8px_30px_rgba(0,0,0,0.04)] border border-gray-100">

            <div class="flex flex-col lg:flex-row items-center overflow-hidden relative z-10">

                <div class="w-full lg:w-[45%] flex items-center justify-center bg-white relative">
                    <img src="assets/img/solar-on.png" alt="Solar On Grid Diagram Flow" class="w-full h-auto object-contain">
                </div>

                <div class="w-full h-[1px] lg:w-[1px] lg:h-auto bg-gray-100 my-4 lg:my-12"></div>

                <!-- Left Column: Content & Features -->
                <div class="w-full lg:w-[55%] lg:pl-14">

                    <!-- Title -->
                    <h2 class="font-display font-bold text-3xl text-brand-dark mb-5 tracking-tight uppercase">
                        SOLAR OFF GRID <span class="text-brand-red">(stand-alone)</span>
                    </h2>

                    <!-- Features Heading -->
                    <div class="flex items-center gap-4 mb-4">
                        <h4 class="font-bold text-[18px] text-brand-red">Features</h4>
                        <div class="h-[1px] w-12 bg-red-200"></div>
                    </div>

                    <!-- Features Description -->
                    <p class="text-[13px] sm:text-[14px] text-gray-600 leading-[1.7] font-medium mb-8">
                        Solar Power Conditioning Unit (PCU) is an integrated system consisting of a solar charge controller, inverter and a Grid charger. It provides the facility to charge the battery bank either through Solar or Grid. The PCU continuously monitors the status of Battery Voltage, Solar Power output and the loads. Due to sustained usage of power, when the Battery Voltage falls below a preset level, the PCU will automatically transfer the load to the Grid/DG power and also charge the Batteries through the in-built Grid Charger. Once the Batteries are charged to the preset level, the PCU cuts off the Grid from the system and will restore to feeding the loads from the battery bank & continue to charge the battery bank from the available Solar power.
                    </p>
                </div>
            </div>

            <div class="relative w-full mx-auto p-6 lg:p-8 bg-white rounded-[1.5rem] border border-brand-red/30 shadow-[0_8px_30px_rgba(229,25,33,0.06)] z-20">

                <div class="flex items-center gap-4 mb-4">
                    <h4 class="font-bold text-[18px] text-brand-red">Specifications</h4>
                    <div class="h-[1px] w-12 bg-red-200"></div>
                </div>

                <div class="flex-1 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-y-6 gap-x-4">

                    <!-- Row 1 -->
                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Type of Solar Cells</span>
                            <span class="text-[14px] text-gray-500 font-medium">Mono / Poly Crystal Line</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Inverter</span>
                            <span class="text-[14px] text-gray-500 font-medium">PCU</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Wave Form</span>
                            <span class="text-[14px] text-gray-500 font-medium">Sine Wave</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Battery Type</span>
                            <span class="text-[14px] text-gray-500 font-medium">Tubular / C10 Rating</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Charging Hours</span>
                            <span class="text-[14px] text-gray-500 font-medium">5 - 6 Hours</span>
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Charging Hours</span>
                            <span class="text-[14px] text-gray-500 font-medium">5 - 6 Hours</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Operating Volts</span>
                            <span class="text-[14px] text-gray-500 font-medium">230 Volt AC</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Mounting Structure</span>
                            <span class="text-[14px] text-gray-500 font-medium">MS Painted</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Backup Time</span>
                            <span class="text-[14px] text-gray-500 font-medium">5 - 6 Hours</span>
                        </div>
                    </div>

                    <div class="flex items-start gap-2">
                        <i class="ph-fill ph-check-circle text-brand-red text-[16px] mt-0.5 flex-shrink-0"></i>
                        <div class="flex flex-col">
                            <span class="font-bold text-[14px] text-gray-900 leading-tight mb-0.5">Interconnecting Wires</span>
                            <span class="text-[14px] text-gray-500 font-medium">Provided</span>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>
</section>

<!-- CALL TO ACTION STRIP -->
<section class="py-8 pt-0 bg-[#FAFAFA] font-sans">
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8">

        <!-- Main White Card -->
        <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(0,0,0,0.04)] border border-gray-100 p-6 lg:px-10 lg:py-6 flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-8">

            <!-- Left Side: Logo and Text -->
            <div class="flex flex-col md:flex-row items-center text-center md:text-left gap-5 lg:gap-6">

                <!-- Logo Graphic -->
                <div class="flex-shrink-0 relative flex items-center justify-center w-12 h-12 lg:w-14 lg:h-14">
                    <!-- Circle Outline -->
                    <div class="absolute inset-0 rounded-full border-[2px] border-brand-red flex items-center justify-center shadow-sm"></div>
                    <!-- Lightning Bolt -->
                    <i class="ph-fill ph-lightning text-[32px] lg:text-[40px] text-brand-red absolute z-10 drop-shadow-sm"></i>
                </div>

                <!-- Vertical Divider (Visible on MD and larger) -->
                <div class="hidden md:block w-[1px] h-10 lg:h-12 bg-red-100"></div>

                <!-- Text Content -->
                <div>
                    <h4 class="font-bold text-gray-900 text-[18px] lg:text-[20px] mb-1">
                        Powering a Better Tomorrow
                    </h4>
                    <p class="text-[13px] sm:text-[14px] text-gray-600 font-medium">
                        Smart solar solutions for a brighter, cleaner and sustainable future.
                    </p>
                </div>

            </div>

            <!-- Right Side: Button -->
            <a href="#" class="flex-shrink-0 w-full sm:w-auto bg-[#CC1016] hover:bg-[#990000] text-white rounded-lg flex items-center justify-between sm:justify-center gap-4 py-2 pl-6 pr-2 transition-all duration-300 group shadow-md shadow-red-500/10">
                <span class="font-bold text-[14px] lg:text-[13px] tracking-wide uppercase">
                    Let's Power Your Future
                </span>
                <!-- White Arrow Circle -->
                <div class="w-8 h-8 lg:w-9 lg:h-9 bg-white rounded-full flex items-center justify-center text-[#CC1016] transform group-hover:translate-x-1 transition-transform duration-300 shadow-sm">
                    <i class="ph-bold ph-arrow-right text-[14px] lg:text-[16px]"></i>
                </div>
            </a>

        </div>

    </div>
</section>

<?php include 'footer.php'; ?>