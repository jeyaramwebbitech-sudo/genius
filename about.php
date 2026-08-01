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
                About Us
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
                <span class="text-brand-red">About Us</span>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="relative py-16 bg-white overflow-visible font-sans">
    <div class="max-w-[1400px] mx-auto px-6 lg:px-12 grid grid-cols-1 lg:grid-cols-12 gap-16 lg:gap-10 items-center">

        <!-- Left Column: Content -->
        <div class="lg:col-span-7 animate-on-scroll">

            <!-- Eyebrow -->
            <span class="text-brand-red font-bold text-[11px] sm:text-[13px] tracking-widest uppercase block mb-3">
                ABOUT GENIUS
            </span>

            <!-- Main Heading -->
            <h2 class="font-display font-bold text-black text-3xl lg:text-[32px] leading-[1.15] mb-4 tracking-tight">
                POWERING INDIA<br>
                SINCE <span class="text-brand-red">2009</span>
            </h2>

            <!-- Red Divider -->
            <div class="w-12 h-[3px] bg-brand-red mb-6 rounded-full"></div>

            <!-- Paragraph -->
            <p class="text-gray-600 text-[14px] sm:text-[15px] font-medium leading-relaxed mb-10 max-w-[95%]">
                Genius (Bharat Power Engineer) is a leading provider of solar energy, battery storage, UPS, inverters and power backup solutions. With 15+ years of experience, we deliver reliable, efficient and sustainable energy solutions for homes, businesses and industries.
            </p>

            <!-- Features Mini-Grid -->
            <div class="grid grid-cols-2 xl:grid-cols-3 gap-y-6 mb-10">
                <!-- Feature 1 -->
                <div class="border-r border-gray-200 pr-3 sm:pr-4 flex flex-col items-start">
                    <i class="ph ph-medal text-brand-red text-3xl mb-2.5 font-light"></i>
                    <h5 class="text-[13px] font-bold text-gray-900 leading-[1.3] mb-1.5">15+ Years of Excellence</h5>
                    <p class="text-[11px] text-gray-500 leading-tight font-medium">Trusted expertise since 2009</p>
                </div>

                <!-- Feature 2 -->
                <div class="xl:border-r border-gray-200 pl-4 pr-0 xl:px-4 flex flex-col items-start">
                    <i class="ph ph-users-three text-brand-red text-3xl mb-2.5 font-light"></i>
                    <h5 class="text-[13px] font-bold text-gray-900 leading-[1.3] mb-1.5">Expert Team</h5>
                    <p class="text-[11px] text-gray-500 leading-tight font-medium">Skilled engineers & professionals</p>
                </div>

                <!-- Feature 3 -->
                <div class="xl:px-4 flex flex-col items-start">
                    <i class="ph ph-shield-check text-brand-red text-3xl mb-2.5 font-light"></i>
                    <h5 class="text-[13px] font-bold text-gray-900 leading-[1.3] mb-1.5">Quality Assurance</h5>
                    <p class="text-[11px] text-gray-500 leading-tight font-medium">Premium products and service</p>
                </div>
            </div>

        </div>

        <!-- Right Column: Image & Stats Card -->
        <div class="lg:col-span-5 relative animate-on-scroll delay-100 mt-10 lg:mt-0">

            <!-- Main Building Image -->
            <div class="relative w-full h-[400px] lg:h-[500px] rounded-2xl overflow-hidden shadow-[0_20px_50px_rgba(0,0,0,0.15)]">
                <img src="assets/img/about-page.png"
                    alt="Genius Corporate Building"
                    class="w-full h-full object-cover object-center">

                <!-- Very light dark overlay to make building contrast pop -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
            </div>

        </div>
    </div>
</section>

<!-- OUR FOUNDATION SECTION -->
<section id="foundation" class="relative py-16 bg-[#FAFAFA] overflow-hidden font-sans">

    <!-- 2. Top Right Dotted Pattern -->
    <div class="absolute top-0 right-0 w-1/3 h-[400px] bg-[radial-gradient(#E51921_1.5px,transparent_1.5px)] [background-size:24px_24px] opacity-[0.06] z-0 pointer-events-none" style="mask-image: linear-gradient(to bottom left, black, transparent);"></div>

    <!-- 3. Faint Transmission Tower (Left Edge) -->
    <div class="absolute top-10 left-[-5%] w-[4w-full h-full rounded-full bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center shadow-inner p-400px] h-full z-0 pointer-events-none opacity-[0.03] mix-blend-multiply grayscale">
        <img src="https://images.unsplash.com/photo-1513828583688-c52646db42da?q=80&w=800&auto=format&fit=crop"
            alt="Transmission Tower Background"
            class="w-full h-full object-contain object-left-top"
            style="mask-image: linear-gradient(to right, black, transparent);">
    </div>

    <!-- 4. Faint Windmills & Solar Panels (Right Edge) -->
    <div class="absolute bottom-0 right-[-5%] w-[500px] h-full z-0 pointer-events-none opacity-[0.05] mix-blend-multiply grayscale">
        <img src="https://images.unsplash.com/photo-1466611653911-95081537e5b7?q=80&w=800&auto=format&fit=crop"
            alt="Wind & Solar Background"
            class="w-full h-full object-contain object-right-bottom"
            style="mask-image: linear-gradient(to left, black, transparent);">
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10 w-full">


        <!-- Cards Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-y-16 gap-x-8 animate-on-scroll delay-100">

            <!-- CARD 1: VISION (Blue Theme) -->
            <div class="relative bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.05)] border border-gray-100 pt-16 pb-8 px-6 lg:px-8 border-b-4 border-b-brand-red flex flex-col items-center hover:-translate-y-2 transition-transform duration-300">

                <!-- Floating Icon -->
                <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-[0_10px_30px_rgba(0,0,0,0.08)] border border-gray-50">
                    <i class="ph ph-eye text-[36px] text-brand-red"></i>
                </div>

                <!-- Title -->
                <h3 class="font-display font-bold text-[22px] text-brand-red mb-4">Our Vision</h3>

                <!-- Description -->
                <p class="text-[13px] text-gray-600 leading-[1.7] text-center font-medium border-b border-gray-100 pb-6 mb-6">
                    To be a global leader in delivering innovative and sustainable energy solutions that empower industries and communities for a brighter future.
                </p>

                <!-- Bullet Points -->
                <ul class="w-full space-y-4 mt-auto">
                    <li class="flex items-center gap-3">
                        <i class="ph ph-globe text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">A sustainable world powered by innovation</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph ph-user-focus text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Leading the future of energy</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph ph-target text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Creating lasting impact for generations</span>
                    </li>
                </ul>
            </div>

            <!-- CARD 2: MISSION (Red Theme) -->
            <div class="relative bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.05)] border border-gray-100 pt-16 pb-8 px-6 lg:px-8 border-b-4 border-b-brand-red flex flex-col items-center hover:-translate-y-2 transition-transform duration-300">

                <!-- Floating Icon -->
                <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-[0_10px_30px_rgba(0,0,0,0.08)] border border-gray-50">
                    <i class="ph ph-crosshair text-[36px] text-brand-red"></i>
                </div>

                <!-- Title -->
                <h3 class="font-display font-bold text-[22px] text-brand-red mb-4">Our Mission</h3>

                <!-- Description -->
                <p class="text-[13px] text-gray-600 leading-[1.7] text-center font-medium border-b border-gray-100 pb-6 mb-6">
                    To deliver reliable, efficient and cost-effective energy solutions through innovation, technology and uncompromising commitment to quality.
                </p>

                <!-- Bullet Points -->
                <ul class="w-full space-y-4 mt-auto">
                    <li class="flex items-center gap-3">
                        <i class="ph ph-gear text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Deliver reliable & efficient solutions</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph ph-lightbulb text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Drive innovation through technology</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph ph-handshake text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Commitment to quality and safety</span>
                    </li>
                </ul>
            </div>

            <!-- CARD 3: VALUES (Green Theme) -->
            <div class="relative bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.05)] border border-gray-100 pt-16 pb-8 px-6 lg:px-8 border-b-4 border-b-brand-red flex flex-col items-center hover:-translate-y-2 transition-transform duration-300">

                <!-- Floating Icon -->
                <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-[0_10px_30px_rgba(0,0,0,0.08)] border border-gray-50">
                    <i class="ph ph-diamond text-[36px] text-brand-red"></i>
                </div>

                <!-- Title -->
                <h3 class="font-display font-bold text-[22px] text-brand-red mb-4">Our Values</h3>

                <!-- Description -->
                <p class="text-[13px] text-gray-600 leading-[1.7] text-center font-medium border-b border-gray-100 pb-6 mb-6">
                    Our values are the foundation of everything we do. They guide our decisions, shape our culture and build trust with every stakeholder.
                </p>

                <!-- Bullet Points -->
                <ul class="w-full space-y-4 mt-auto">
                    <li class="flex items-center gap-3">
                        <i class="ph ph-shield-check text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Integrity in every action</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph ph-users-three text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">People first, always</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="ph ph-leaf text-brand-red text-lg flex-shrink-0"></i>
                        <span class="text-[13px] font-semibold text-gray-700">Sustainability in our approach</span>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>


<!-- FEATURES SECTION -->
<section id="features" class="relative py-20 lg:py-24 bg-[#FAFAFA] overflow-hidden font-sans">

    <!-- Background Dotted Pattern -->
    <div class="absolute inset-0 w-full h-full bg-[radial-gradient(#d1d5db_1px,transparent_1px)] [background-size:24px_24px] opacity-30 z-0 pointer-events-none" style="mask-image: radial-gradient(circle at center, black, transparent 80%);"></div>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10 w-full">

        <!-- Section Heading -->
        <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
            <!-- Decorative "OUR SERVICES" Line -->
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="flex items-center opacity-70">
                    <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                    <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -ml-1"></div>
                </div>
                <span class="text-brand-red font-bold text-sm tracking-widest uppercase">Why Bharat Power</span>
                <div class="flex items-center opacity-70">
                    <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -mr-1"></div>
                    <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                </div>
            </div>

            <!-- Main Title -->
            <h2 class="font-display font-bold text-4xl  text-brand-dark mb-5 tracking-tight">
                Why Choose <span class="text-brand-red">Bharat Power.</span>
            </h2>
        </div>

        <!-- Features Grid Area -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center animate-on-scroll delay-200">

            <!-- Left Column: Feature Cards -->
            <div class="flex flex-col gap-6">

                <!-- Card 1: Proven Expertise -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-shield-check text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Proven Expertise
                        </h4>
                    </div>
                </div>

                <!-- Card 2: Quality Assured -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-medal text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Quality Assured
                        </h4>
                    </div>
                </div>

                <!-- Card 3: Skilled Team -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-users-three text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Skilled Team
                        </h4>
                    </div>
                </div>

                <!-- Card 4: End-to-End Solutions -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-gear text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            End-to-End Solutions
                        </h4>
                    </div>
                </div>

            </div>

            <!-- Center Column: Animated Graphic -->
            <div class="relative w-full h-[350px] lg:h-[450px] flex items-center justify-center py-10 lg:py-0">

                <!-- Rotating Orbit Rings -->
                <div class="absolute inset-0 flex items-center justify-center z-0 pointer-events-none">
                    <svg viewBox="0 0 400 400" class="w-[120%] h-[120%] lg:w-[110%] lg:h-[110%] animate-[spin_30s_linear_infinite]">
                        <!-- Inner Ring -->
                        <circle cx="200" cy="200" r="110" fill="none" stroke="#fca5a5" stroke-width="1" stroke-dasharray="6 6" opacity="0.7" />
                        <circle cx="200" cy="90" r="4" fill="#E51921" class="shadow-sm" />
                        <circle cx="200" cy="310" r="4" fill="#E51921" class="shadow-sm" />

                        <!-- Middle Ring -->
                        <circle cx="200" cy="200" r="150" fill="none" stroke="#E51921" stroke-width="0.5" opacity="0.4" />
                        <circle cx="50" cy="200" r="5" fill="#E51921" />
                        <circle cx="350" cy="200" r="5" fill="#E51921" />

                        <!-- Outer Ring -->
                        <circle cx="200" cy="200" r="190" fill="none" stroke="#ef4444" stroke-width="1" stroke-dasharray="2 10" opacity="0.3" />
                        <circle cx="65" cy="65" r="3" fill="#E51921" />
                        <circle cx="335" cy="335" r="3" fill="#E51921" />
                    </svg>
                </div>

                <!-- Center 3D Logo Element -->
                <div class="relative z-10 w-40 h-40 lg:w-48 lg:h-48 bg-white rounded-full shadow-[0_20px_50px_rgba(0,0,0,0.15)] flex items-center justify-center border-4 border-white">
                    <div class="w-full h-full rounded-full bg-gradient-to-br from-gray-100 to-gray-50 flex items-center justify-center shadow-inner p-4">
                        <img src="assets/img/logo-icon.png" alt="Company Logo" class="w-full h-full object-contain">
                    </div>
                </div>

            </div>

            <!-- Right Column: Feature Cards -->
            <div class="flex flex-col gap-6">

                <!-- Card 5: Innovation Driven -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-lightbulb text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Innovation Driven
                        </h4>
                    </div>
                </div>

                <!-- Card 6: Customer Focused -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-handshake text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Customer Focused
                        </h4>
                    </div>
                </div>

                <!-- Card 7: Timely Delivery -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-clock text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Timely Delivery
                        </h4>
                    </div>
                </div>

                <!-- Card 8: Sustainable Future -->
                <div class="bg-white rounded-[20px] p-4 shadow-[0_4px_24px_rgba(0,0,0,0.03)] border border-gray-100 flex items-center gap-5 hover:shadow-[0_15px_35px_rgba(0,0,0,0.08)] transition-all duration-300 group cursor-default">
                    <div class="w-[60px] h-[60px] rounded-full bg-[radial-gradient(circle_at_center,#fee2e2,#ffffff)] border border-red-50 flex items-center justify-center flex-shrink-0 shadow-sm transition-transform duration-300 group-hover:scale-110">
                        <i class="ph ph-leaf text-brand-red text-[28px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[16px] leading-[1.3]">
                            Sustainable Future
                        </h4>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

<!-- FEATURE HIGHLIGHTS BAR -->
<section class="bg-[#FAFAFA] relative z-20">
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8">

        <!-- Main Container -->
        <div class="bg-white rounded-[1.5rem] border border-brand-red/30 shadow-[0_8px_30px_rgba(229,25,33,0.06)] py-8 px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-0 lg:divide-x divide-gray-200">

                <!-- Feature 1: ISO -->
                <div class="flex items-center gap-4 lg:px-4 xl:px-6 first:pl-0 last:pr-0">
                    <div class="w-12 h-12 xl:w-24 xl:h-24 flex items-center justify-center flex-shrink-0 text-brand-red">
                        <img src="assets/img/certificate/iso.png" alt="">
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] xl:text-[15px]">ISO Certified <br> Company</h4>
                    </div>
                </div>

                <!-- Feature 2: Quality -->
                <div class="flex items-center gap-4 lg:px-4 xl:px-6 first:pl-0 last:pr-0">
                    <div class="w-12 h-12 xl:w-24 xl:h-24 flex items-center justify-center flex-shrink-0 text-brand-red">
                        <img src="assets/img/certificate/quality.png" alt="">
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] xl:text-[15px]">Quality <br> Assurance</h4>
                    </div>
                </div>

                <!-- Feature 3: Authorized Dealer -->
                <div class="flex items-center gap-4 lg:px-4 xl:px-6 first:pl-0 last:pr-0">
                    <div class="w-12 h-12 xl:w-24 xl:h-24 flex items-center justify-center flex-shrink-0 text-brand-red">
                        <img src="assets/img/certificate/dealer.png" alt="">
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] xl:text-[15px]">Authorized <br> Dealer</h4>
                    </div>
                </div>

                <!-- Feature 4: Government Approval -->
                <div class="flex items-center gap-4 lg:px-4 xl:px-6 first:pl-0 last:pr-0">
                    <div class="w-12 h-12 xl:w-24 xl:h-24 flex items-center justify-center flex-shrink-0 text-brand-red">
                        <img src="assets/img/certificate/gov.png" alt="">
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] xl:text-[15px]">Government <br> Approval</h4>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- HOW WE POWER YOUR WORLD SECTION -->
<section id="how-we-power" class="relative py-16 bg-[#FAFAFA] overflow-hidden">

    <!-- Background Image with Light Overlay -->
    <div class="absolute inset-0 z-0 pointer-events-none opacity-40 mix-blend-multiply grayscale">
        <img src="https://images.unsplash.com/photo-1466611653911-95081537e5b7?q=80&w=2000&auto=format&fit=crop"
            alt="Windmills and Solar Background"
            class="w-full h-full object-cover">
        <!-- Fade mask to make it very subtle -->
        <div class="absolute inset-0 bg-gradient-to-b from-[#FAFAFA] via-white/80 to-[#FAFAFA]"></div>
    </div>

    <div class="max-w-[1200px] mx-auto px-6 lg:px-8 relative z-10 w-full">

        <!-- Section Heading -->
        <div class="text-center max-w-3xl mx-auto mb-16 animate-on-scroll">
            <!-- Decorative "OUR SERVICES" Line -->
            <div class="flex items-center justify-center gap-3 mb-4">
                <div class="flex items-center opacity-70">
                    <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                    <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -ml-1"></div>
                </div>
                <span class="text-brand-red font-bold text-sm tracking-widest uppercase">Work Process</span>
                <div class="flex items-center opacity-70">
                    <div class="w-1.5 h-1.5 bg-brand-red transform rotate-45 -mr-1"></div>
                    <div class="h-[1px] w-12 sm:w-16 bg-brand-red"></div>
                </div>
            </div>

            <!-- Main Title -->
            <h2 class="font-display font-bold text-4xl  text-brand-dark mb-5 tracking-tight">
                HOW WE <span class="text-brand-red">POWER</span> YOUR WORLD
            </h2>

            <!-- Subtitle -->
            <p class="text-gray-700 text-base font-normal max-w-2xl mx-auto">
                Clean Energy. Stored Smart. Delivered Seamlessly.
            </p>
        </div>

        <!-- Process Flow Container -->
        <!-- Desktop: Row layout with connecting line. Mobile: Column layout. -->
        <div class="relative flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-0 mb-16 lg:mb-20 animate-on-scroll delay-100">

            <!-- Faint connecting line (visible only on desktop behind the orbs) -->
            <div class="hidden lg:block absolute top-1/2 left-0 w-full h-[2px] bg-gradient-to-r from-red-100 via-red-300 to-red-100 -translate-y-1/2 z-0"></div>

            <!-- Step 1: Sunlight -->
            <div class="flex flex-col items-center relative z-10 group">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white shadow-[0_15px_35px_rgba(0,0,0,0.08)] shadow-inner border border-gray-100 flex items-center justify-center mb-4 transition-transform duration-300 group-hover:-translate-y-2 relative overflow-hidden">
                    <!-- Subtle inner glow to mimic 3D orb -->
                    <div class="absolute inset-0 rounded-full shadow-[inset_0_-10px_20px_rgba(0,0,0,0.03)]"></div>
                    <i class="ph-fill ph-sun text-[3rem] sm:text-[3.5rem] text-brand-red drop-shadow-md"></i>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-gray-800 tracking-wider uppercase text-center">Sunlight</span>
            </div>

            <!-- Arrow 1 -->
            <div class="text-brand-red relative z-10">
                <i class="ph-bold ph-arrow-right text-2xl hidden lg:block bg-white rounded-full"></i>
                <i class="ph-bold ph-arrow-down text-2xl block lg:hidden my-1"></i>
            </div>

            <!-- Step 2: Solar Panels -->
            <div class="flex flex-col items-center relative z-10 group">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white shadow-[0_15px_35px_rgba(0,0,0,0.08)] shadow-inner border border-gray-100 flex items-center justify-center mb-4 transition-transform duration-300 group-hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute inset-0 rounded-full shadow-[inset_0_-10px_20px_rgba(0,0,0,0.03)]"></div>
                    <i class="ph-fill ph-solar-panel text-[3rem] sm:text-[3.5rem] text-[#1e293b] drop-shadow-sm"></i>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-gray-800 tracking-wider uppercase text-center">Solar Panels</span>
            </div>

            <!-- Arrow 2 -->
            <div class="text-brand-red relative z-10">
                <i class="ph-bold ph-arrow-right text-2xl hidden lg:block bg-white rounded-full"></i>
                <i class="ph-bold ph-arrow-down text-2xl block lg:hidden my-1"></i>
            </div>

            <!-- Step 3: Battery Storage -->
            <div class="flex flex-col items-center relative z-10 group">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white shadow-[0_15px_35px_rgba(0,0,0,0.08)] shadow-inner border border-gray-100 flex items-center justify-center mb-4 transition-transform duration-300 group-hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute inset-0 rounded-full shadow-[inset_0_-10px_20px_rgba(0,0,0,0.03)]"></div>
                    <!-- Custom composed icon for Battery with red accent -->
                    <div class="relative flex items-center justify-center">
                        <i class="ph-fill ph-battery-full text-[3rem] sm:text-[3.5rem] text-[#1e293b]"></i>
                        <!-- Red heartbeat/plus inside battery -->
                        <i class="ph-bold ph-activity text-brand-red text-xl absolute -ml-1"></i>
                    </div>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-gray-800 tracking-wider uppercase text-center">Battery Storage</span>
            </div>

            <!-- Arrow 3 -->
            <div class="text-brand-red relative z-10">
                <i class="ph-bold ph-arrow-right text-2xl hidden lg:block bg-white rounded-full"></i>
                <i class="ph-bold ph-arrow-down text-2xl block lg:hidden my-1"></i>
            </div>

            <!-- Step 4: Inverter -->
            <div class="flex flex-col items-center relative z-10 group">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white shadow-[0_15px_35px_rgba(0,0,0,0.08)] shadow-inner border border-gray-100 flex items-center justify-center mb-4 transition-transform duration-300 group-hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute inset-0 rounded-full shadow-[inset_0_-10px_20px_rgba(0,0,0,0.03)]"></div>
                    <i class="ph-fill ph-hard-drives text-[3rem] sm:text-[3.5rem] text-[#1e293b] drop-shadow-sm"></i>
                    <!-- Small red accent icon on inverter -->
                    <div class="absolute bottom-6 right-6 w-3 h-3 bg-brand-red rounded-full animate-pulse border-2 border-white"></div>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-gray-800 tracking-wider uppercase text-center">Inverter</span>
            </div>

            <!-- Arrow 4 -->
            <div class="text-brand-red relative z-10">
                <i class="ph-bold ph-arrow-right text-2xl hidden lg:block bg-white rounded-full"></i>
                <i class="ph-bold ph-arrow-down text-2xl block lg:hidden my-1"></i>
            </div>

            <!-- Step 5: Power to Home / Industry -->
            <div class="flex flex-col items-center relative z-10 group">
                <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-white shadow-[0_15px_35px_rgba(0,0,0,0.08)] shadow-inner border border-gray-100 flex items-center justify-center mb-4 transition-transform duration-300 group-hover:-translate-y-2 relative overflow-hidden">
                    <div class="absolute inset-0 rounded-full shadow-[inset_0_-10px_20px_rgba(0,0,0,0.03)]"></div>
                    <div class="flex items-end justify-center -mb-2">
                        <i class="ph-fill ph-house text-[2rem] sm:text-[2.2rem] text-[#1e293b] -mr-2 z-10 drop-shadow-sm"></i>
                        <i class="ph-fill ph-factory text-[2.4rem] sm:text-[2.6rem] text-gray-500 drop-shadow-sm"></i>
                    </div>
                </div>
                <span class="text-[11px] sm:text-xs font-bold text-gray-800 tracking-wider uppercase text-center max-w-[120px]">Power To<br>Home / Industry</span>
            </div>

        </div>

        <!-- Bottom Feature Bar -->
        <div class="w-full bg-white/80 backdrop-blur-md rounded-2xl sm:rounded-full border border-red-200/60 shadow-[0_8px_30px_rgba(229,25,33,0.05)] p-6 lg:px-10 lg:py-5 animate-on-scroll delay-200">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 sm:gap-4 divide-y sm:divide-y-0 sm:divide-x divide-red-100">

                <!-- Feature 1 -->
                <div class="flex items-center justify-start sm:justify-center gap-4 pt-4 sm:pt-0 pl-2 sm:pl-0">
                    <div class="flex-shrink-0 text-brand-red">
                        <i class="ph ph-sun text-[28px]"></i>
                    </div>
                    <span class="text-[13px] font-semibold text-gray-800 leading-tight">Efficient<br>Capture</span>
                </div>

                <!-- Feature 2 -->
                <div class="flex items-center justify-start sm:justify-center gap-4 pt-4 sm:pt-0 pl-2 sm:pl-0">
                    <div class="flex-shrink-0 text-brand-red">
                        <i class="ph ph-battery-plus text-[28px]"></i>
                    </div>
                    <span class="text-[13px] font-semibold text-gray-800 leading-tight">Smart<br>Storage</span>
                </div>

                <!-- Feature 3 -->
                <div class="flex items-center justify-start sm:justify-center gap-4 pt-4 sm:pt-0 pl-2 sm:pl-0">
                    <div class="flex-shrink-0 text-brand-red">
                        <i class="ph ph-arrows-left-right text-[28px]"></i>
                    </div>
                    <span class="text-[13px] font-semibold text-gray-800 leading-tight">Reliable<br>Conversion</span>
                </div>

                <!-- Feature 4 -->
                <div class="flex items-center justify-start sm:justify-center gap-4 pt-4 sm:pt-0 pl-2 sm:pl-0">
                    <div class="flex-shrink-0 text-brand-red">
                        <i class="ph ph-lightning text-[28px]"></i>
                    </div>
                    <span class="text-[13px] font-semibold text-gray-800 leading-tight">Uninterrupted<br>Power</span>
                </div>

            </div>
        </div>

    </div>
</section>

<!-- FAQS SECTION -->
<section id="faqs" class="relative py-10  bg-[#FAFAFA] overflow-clip">


    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

        <!-- Left Column: Titles & Features -->
        <div class="lg:col-span-5 animate-on-scroll sticky top-10 self-start">

            <!-- Subheading -->
            <div class="flex items-center gap-3 mb-4">
                <span class="text-brand-red font-bold text-xs tracking-widest uppercase">FAQS</span>
                <div class="h-px w-12 bg-brand-red"></div>
            </div>

            <!-- Main Title -->
            <h2
                class="font-display font-bold text-[2.5rem] lg:text-[3rem] leading-[1.05] text-brand-dark mb-4 tracking-tight">
                Frequently<br>
                Asked <span class="text-brand-red">Questions</span>
            </h2>

            <!-- Bottom Red Line Decor -->
            <div class="h-[3px] w-12 bg-brand-red mb-6 rounded-full"></div>

            <!-- Description -->
            <p class="text-gray-600 text-[15px] leading-relaxed mb-10 max-w-sm font-medium">
                Find answers to the most common questions about our products, services and solutions.
            </p>

            <a href="#"
                class="bg-brand-red max-w-fit mt-4 text-white text-xs font-bold tracking-wide uppercase py-3 px-5 rounded-md flex items-center gap-2 hover:bg-brand-redHover transition-colors shadow-lg shadow-brand-red/30 border border-brand-red">
                Ask a Question <i class="ph ph-arrow-right text-base"></i>
            </a>

        </div>

        <!-- Right Column: Accordion FAQS -->
        <div class="lg:col-span-7 relative z-20">

            <div id="faq-accordion" class="space-y-4">

                <!-- FAQ Item 1 (Open by Default) -->
                <div
                    class="faq-item is-open bg-white rounded-xl shadow-[0_4px_20px_rgba(0,0,0,0.06)] border-l-4 border-brand-red overflow-hidden transition-all duration-300">
                    <button
                        class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                        <div class="flex items-center gap-4 md:gap-5">
                            <div
                                class="faq-num w-10 h-10 rounded-full bg-brand-red text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 shadow-sm flex-shrink-0">
                                01</div>
                            <span
                                class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">What
                                products and solutions does Genius offer?</span>
                        </div>
                        <div
                            class="faq-icon w-8 h-8 rounded-full bg-brand-red text-white flex items-center justify-center transition-colors duration-300 flex-shrink-0 shadow-sm">
                            <i class="ph ph-minus font-bold text-sm"></i>
                        </div>
                    </button>
                    <!-- Content Area -->
                    <div class="faq-content overflow-hidden transition-[max-height] duration-500 ease-in-out"
                        style="max-height: 500px;">
                        <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                            <!-- Faint red icon circle -->
                            <div
                                class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                <i class="ph ph-solar-panel text-[28px]"></i>
                            </div>
                            <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                We offer a wide range of energy solutions including solar systems, battery
                                storage, UPS, inverters, and power backup solutions for residential, commercial
                                and industrial applications.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div
                    class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                    <button
                        class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                        <div class="flex items-center gap-4 md:gap-5">
                            <div
                                class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                02</div>
                            <span
                                class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">Are
                                your systems suitable for both homes and businesses?</span>
                        </div>
                        <div
                            class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                            <i class="ph ph-plus font-bold text-sm"></i>
                        </div>
                    </button>
                    <div
                        class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                        <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                            <div
                                class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                <i class="ph ph-buildings text-[28px]"></i>
                            </div>
                            <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                Yes, our energy systems are highly scalable and can be customized to meet the
                                power demands of individual households as well as large-scale industrial
                                complexes.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div
                    class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                    <button
                        class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                        <div class="flex items-center gap-4 md:gap-5">
                            <div
                                class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                03</div>
                            <span
                                class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">How
                                long does installation take?</span>
                        </div>
                        <div
                            class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                            <i class="ph ph-plus font-bold text-sm"></i>
                        </div>
                    </button>
                    <div
                        class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                        <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                            <div
                                class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                <i class="ph ph-clock text-[28px]"></i>
                            </div>
                            <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                Installation times vary depending on the complexity of the project. Standard
                                residential systems typically take 1-3 days, while larger commercial projects
                                may take several weeks.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div
                    class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                    <button
                        class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                        <div class="flex items-center gap-4 md:gap-5">
                            <div
                                class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                04</div>
                            <span
                                class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">Do
                                you provide after-sales support?</span>
                        </div>
                        <div
                            class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                            <i class="ph ph-plus font-bold text-sm"></i>
                        </div>
                    </button>
                    <div
                        class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                        <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                            <div
                                class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                <i class="ph ph-wrench text-[28px]"></i>
                            </div>
                            <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                Absolutely. We offer comprehensive 24/7 after-sales support, maintenance
                                contracts, and rapid response teams to ensure your system operates at peak
                                efficiency.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 5 -->
                <div
                    class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                    <button
                        class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                        <div class="flex items-center gap-4 md:gap-5">
                            <div
                                class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                05</div>
                            <span
                                class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">What
                                is the warranty on your products?</span>
                        </div>
                        <div
                            class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                            <i class="ph ph-plus font-bold text-sm"></i>
                        </div>
                    </button>
                    <div
                        class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                        <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                            <div
                                class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                <i class="ph ph-shield-star text-[28px]"></i>
                            </div>
                            <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                Our products come with industry-leading warranties. Solar panels typically carry
                                a 25-year performance warranty, while inverters and batteries range from 5 to 10
                                years depending on the model.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 6 -->
                <div
                    class="faq-item bg-white rounded-xl shadow-[0_4px_15px_rgba(0,0,0,0.03)] border-l-4 border-transparent overflow-hidden transition-all duration-300">
                    <button
                        class="faq-header w-full flex items-center justify-between p-5 md:p-6 text-left focus:outline-none">
                        <div class="flex items-center gap-4 md:gap-5">
                            <div
                                class="faq-num w-10 h-10 rounded-full bg-[#1A1A1A] text-white flex items-center justify-center font-display font-bold text-sm transition-colors duration-300 flex-shrink-0">
                                06</div>
                            <span
                                class="font-bold text-gray-900 text-[15px] md:text-[17px] pr-4 tracking-tight">Can
                                I get a customized energy solution?</span>
                        </div>
                        <div
                            class="faq-icon w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center transition-colors duration-300 flex-shrink-0">
                            <i class="ph ph-plus font-bold text-sm"></i>
                        </div>
                    </button>
                    <div
                        class="faq-content max-h-0 overflow-hidden transition-[max-height] duration-500 ease-in-out">
                        <div class="p-5 md:p-6 pt-0 pl-[76px] md:pl-[84px] pb-8 flex items-start gap-4">
                            <div
                                class="w-[52px] h-[52px] rounded-full bg-red-50 text-brand-red flex items-center justify-center flex-shrink-0 shadow-inner border border-red-100">
                                <i class="ph ph-sliders-horizontal text-[28px]"></i>
                            </div>
                            <p class="text-[14px] text-gray-600 leading-relaxed pt-1.5 font-medium pr-2">
                                Yes, our engineering team specializes in designing bespoke energy solutions
                                tailored precisely to your energy consumption profiles, space availability, and
                                budget requirements.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- CTA / HIGHLIGHT BANNER SECTION -->
<section class="relative bg-[#0A0B0F] py-12 lg:py-16 overflow-hidden border-t border-b border-white/5">

    <!-- ================= BACKGROUND DECORATIONS ================= -->

    <!-- Left Dotted Mesh -->
    <div class="absolute inset-y-0 left-0 w-1/3 lg:w-1/4 bg-[radial-gradient(#E51921_1.5px,transparent_1.5px)] [background-size:24px_24px] opacity-[0.05] pointer-events-none" style="mask-image: linear-gradient(to right, black, transparent);"></div>

    <!-- Right Diagonal Red Beams -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <!-- Wide soft beam -->
        <div class="absolute top-[-50%] right-[-10%] w-[300px] h-[200%] bg-gradient-to-l from-brand-red/10 to-transparent transform rotate-[35deg] blur-md"></div>
        <!-- Sharp bright line 1 -->
        <div class="absolute top-[-50%] right-[-2%] w-[4px] h-[200%] bg-gradient-to-b from-brand-red/0 via-brand-red/40 to-brand-red/0 transform rotate-[35deg] shadow-[0_0_15px_#E51921]"></div>
        <!-- Sharp bright line 2 -->
        <div class="absolute top-[-50%] right-[8%] w-[1px] h-[200%] bg-gradient-to-b from-brand-red/0 via-brand-red/50 to-brand-red/0 transform rotate-[35deg] shadow-[0_0_10px_#E51921]"></div>
    </div>

    <!-- ================= MAIN CONTENT ================= -->
    <div class="max-w-[1400px] mx-auto px-6 lg:px-8 relative z-10"> 
        <div class="flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-0 lg:divide-x divide-white/10">

            <!-- 1. Left Text Block -->
            <div class="w-full lg:w-[50%] lg:pr-10 text-center lg:text-left">
                <h2 class="font-display font-bold text-3xl md:text-[32px] text-white leading-[1.2] mb-3 tracking-tight">
                    Ready to Power a<br>
                    <span class="text-brand-red">Smarter Today?</span>
                </h2>
                <p class="text-gray-400 text-[13px] leading-relaxed">
                    Let's build a cleaner, more reliable and stronger India together with smarter energy solutions.
                </p>
            </div>

            <!-- 3. Right Contact Block -->
            <div class="w-full lg:w-[50%] lg:pl-10 flex items-center justify-between lg:items-start">
                <div class="flex flex-col items-center">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-full bg-[#B81217] flex items-center justify-center text-white flex-shrink-0 shadow-[0_0_15px_rgba(229,25,33,0.3)]">
                            <i class="ph-fill ph-phone-call text-[22px]"></i>
                        </div>
                        <div class="text-left">
                            <p class="text-gray-400 text-[11px] mb-0.5">Call Us Now</p>
                            <h4 class="font-display font-bold text-white text-xl xl:text-[22px] tracking-wide leading-none">+91 99940 84444</h4>
                        </div>
                    </div>

                    <p class="text-gray-400 text-[11px] text-center lg:text-left w-full pl-0 lg:pl-16">
                        We're always ready to help you.
                    </p>
                </div>
                <a href="#" class="w-full max-w-fit bg-[#B81217] hover:bg-[#990000] text-white text-[13px] font-bold tracking-wide py-3.5 px-6 rounded flex items-center justify-center gap-2 transition-colors border border-red-500/20 shadow-md">
                    GET IN TOUCH <i class="ph ph-arrow-right text-[16px]"></i>
                </a>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>