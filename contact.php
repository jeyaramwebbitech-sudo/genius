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
                Contact Us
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
                <span class="text-brand-red">Contact Us</span>
            </div>

        </div>
    </div>
</section>

<!-- CONTACT / GET IN TOUCH SECTION -->
<section class="relative bg-white overflow-hidden py-10 font-sans">


    <!-- ================= MAIN CONTENT ================= -->
    <div class="max-w-6xl mx-auto px-6 lg:px-12 relative z-10 flex flex-col lg:flex-row items-center justify-between gap-12 lg:gap-8">

        <!-- Left Content Area -->
        <div class="w-full lg:w-[50%] xl:w-[45%]">

            <!-- Eyebrow -->
            <div class="flex items-center gap-4 mb-4">
                <span class="font-bold text-[11px] text-brand-red tracking-widest uppercase">Contact Information</span>
                <div class="h-[2px] w-10 bg-red-200"></div>
            </div>

            <!-- Main Title -->
            <h2 class="font-display font-bold text-4xl sm:text-5xl lg:text-[3.25rem] text-gray-900 leading-[1.1] mb-5 tracking-tight">
                Let's Connect <br>
                <span class="text-brand-red">With Us</span>
            </h2>

            <!-- Paragraph -->
            <p class="text-[14px] text-gray-700 leading-relaxed max-w-[420px] mb-12 font-medium">
                Have a question, need a quote, or want to discuss your solar energy needs? Our team is ready to help you with the best solutions.
            </p>

               <div class="flex flex-col gap-6">

                <!-- Item 1: Address -->
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-white rounded-full shadow-[0_4px_15px_rgba(0,0,0,0.05)] border border-gray-50 flex items-center justify-center text-[#E51921] flex-shrink-0 mt-1">
                        <i class="ph-fill ph-map-pin text-[22px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] mb-1">Our Address</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">
                            Genius Energy Solutions Pvt Ltd,<br>
                            123, Solar Street, Peelamedu,<br>
                            Coimbatore - 641004, Tamil Nadu, India.
                        </p>
                    </div>
                </div>

                <!-- Item 2: Phone -->
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-white rounded-full shadow-[0_4px_15px_rgba(0,0,0,0.05)] border border-gray-50 flex items-center justify-center text-[#E51921] flex-shrink-0 mt-1">
                        <i class="ph-fill ph-phone text-[22px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] mb-1">Phone Number</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">
                            +91 12345 67890<br>
                            +91 98765 43210
                        </p>
                    </div>
                </div>

                <!-- Item 3: Email -->
                <div class="flex items-start gap-5">
                    <div class="w-12 h-12 bg-white rounded-full shadow-[0_4px_15px_rgba(0,0,0,0.05)] border border-gray-50 flex items-center justify-center text-[#E51921] flex-shrink-0 mt-1">
                        <i class="ph-fill ph-envelope-simple text-[22px]"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-[14px] mb-1">Email Address</h4>
                        <p class="text-[13px] text-gray-600 font-medium leading-relaxed">
                            info@geniusenergy.in<br>
                            sales@geniusenergy.in
                        </p>
                    </div>
                </div> 

            </div>
        </div>

        <!-- Right Content Area: Form Card -->
        <div class="w-full lg:w-[48%] xl:w-[42%] lg:ml-auto">
            <div class="relative w-full mx-auto p-6 lg:p-8 bg-white rounded-[1.5rem] border border-brand-red/30 shadow-[0_8px_30px_rgba(229,25,33,0.06)] z-20">

                <!-- Form Title -->
                <h3 class="font-display font-bold text-[24px] sm:text-[28px] text-gray-900 mb-2">
                    Send Us a <span class="text-brand-red">Message</span>
                </h3>
                <!-- Red Underline Decor -->
                <div class="w-12 h-[3px] bg-brand-red mb-8"></div>

                <!-- The Form -->
                <form action="#" method="POST" class="flex flex-col gap-4">

                    <!-- Name Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="ph ph-user text-gray-400 text-lg"></i>
                        </div>
                        <input type="text" placeholder="Your Name" class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 text-gray-900 rounded-lg text-[13px] focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all placeholder-gray-400" required>
                    </div>

                    <!-- Email Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="ph ph-envelope-simple text-gray-400 text-lg"></i>
                        </div>
                        <input type="email" placeholder="Your Email" class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 text-gray-900 rounded-lg text-[13px] focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all placeholder-gray-400" required>
                    </div>

                    <!-- Phone Input -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="ph ph-phone text-gray-400 text-lg"></i>
                        </div>
                        <input type="tel" placeholder="Phone Number" class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 text-gray-900 rounded-lg text-[13px] focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all placeholder-gray-400">
                    </div>

                    <!-- Subject Select -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="ph ph-user-list text-gray-400 text-lg"></i>
                        </div>
                        <select class="w-full pl-11 pr-10 py-3 bg-white border border-gray-200 text-gray-900 rounded-lg text-[13px] focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all text-gray-500 appearance-none cursor-pointer">
                            <option value="" disabled selected>Select Subject</option>
                            <option value="quote">Request a Quote</option>
                            <option value="support">Technical Support</option>
                            <option value="general">General Inquiry</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                            <i class="ph ph-caret-down text-gray-400 text-sm"></i>
                        </div>
                    </div>

                    <!-- Message Textarea -->
                    <div class="relative">
                        <div class="absolute top-3.5 left-0 pl-4 flex items-start pointer-events-none">
                            <i class="ph ph-pencil-simple text-gray-400 text-lg"></i>
                        </div>
                        <textarea rows="3" placeholder="Your Message" class="w-full pl-11 pr-4 py-3 bg-white border border-gray-200 rounded-lg text-[13px] focus:outline-none focus:border-brand-red focus:ring-1 focus:ring-brand-red transition-all placeholder-gray-400 resize-none" required></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="mt-2 w-max bg-[#CC1016] hover:bg-[#990000] text-white font-bold text-[12px] tracking-wide uppercase py-3.5 px-8 rounded-lg flex items-center justify-center gap-2 transition-colors shadow-md shadow-red-500/20">
                        <i class="ph-bold ph-paper-plane-tilt text-[16px]"></i>
                        Send Message
                    </button>

                </form>

            </div>
        </div>

    </div>
</section>

<!-- CONTACT INFORMATION SECTION -->
<section class="py-10 bg-[#FAFAFA] font-sans">
    <div class="max-w-6xl mx-auto px-6 lg:px-12 items-center">
 
        <!-- ================= RIGHT COLUMN: MAP & TOOLTIP ================= -->
        <div class="relative w-full h-[450px] rounded-2xl overflow-hidden shadow-[0_15px_40px_rgba(0,0,0,0.06)] border border-gray-100 bg-white">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3571.470058082342!2d78.1308361!3d11.676736600000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3babf1d807029a9f%3A0xac28183afa1501da!2sBharat%20Power%20Engineer!5e1!3m2!1sen!2sin!4v1785733431631!5m2!1sen!2sin" style="border:0;width:100%;height:100%;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
        </div>

    </div>
</section>

<?php include 'footer.php'; ?>