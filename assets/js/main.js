tailwind.config = {
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
                display: ['Montserrat', 'sans-serif'],
            },
            colors: {
                brand: {
                    red: '#E51921',
                    redHover: '#cc161d',
                    dark: '#0B0D12',
                    gray: '#8C92A0'
                }
            }
        }
    }
}

//  Navigation Javascript

document.addEventListener('DOMContentLoaded', () => {

    // Elements for Off-Canvas
    const openMenuBtn = document.getElementById('open-menu-btn');
    const closeMenuBtn = document.getElementById('close-menu-btn');
    const mobileOffcanvas = document.getElementById('mobile-offcanvas');
    const mobileOverlay = document.getElementById('mobile-menu-overlay');

    // Function to open menu
    const openMenu = () => {
        // Show Overlay
        mobileOverlay.classList.remove('hidden');
        // Small delay to allow display block to apply before changing opacity
        setTimeout(() => {
            mobileOverlay.classList.remove('opacity-0');
            mobileOverlay.classList.add('opacity-100');
        }, 10);

        // Slide in menu
        mobileOffcanvas.classList.remove('translate-x-full');
        mobileOffcanvas.classList.add('translate-x-0');

        // Prevent body scrolling
        document.body.classList.add('overflow-hidden');
    };

    // Function to close menu
    const closeMenu = () => {
        // Slide out menu
        mobileOffcanvas.classList.add('translate-x-full');
        mobileOffcanvas.classList.remove('translate-x-0');

        // Hide Overlay
        mobileOverlay.classList.remove('opacity-100');
        mobileOverlay.classList.add('opacity-0');

        // Wait for transition to finish before hiding display
        setTimeout(() => {
            mobileOverlay.classList.add('hidden');
        }, 300); // Matches the duration-300 class

        // Restore body scrolling
        document.body.classList.remove('overflow-hidden');
    };

    // Event Listeners for Opening/Closing
    openMenuBtn.addEventListener('click', openMenu);
    closeMenuBtn.addEventListener('click', closeMenu);
    mobileOverlay.addEventListener('click', closeMenu); // Clicking outside closes menu

    // Mobile Accordion Submenu Toggles
    const mobToggleBtns = document.querySelectorAll('.mob-toggle-btn');

    mobToggleBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            // Find the submenu sibling
            const submenu = this.nextElementSibling;
            const icon = this.querySelector('i');

            // Toggle visibility
            if (submenu.classList.contains('hidden')) {
                submenu.classList.remove('hidden');
                submenu.classList.add('flex');
                icon.classList.add('rotate-180');
                this.classList.add('text-brand-red'); // Highlight active parent
            } else {
                submenu.classList.add('hidden');
                submenu.classList.remove('flex');
                icon.classList.remove('rotate-180');
                this.classList.remove('text-brand-red');
            }
        });
    });
});




//   Scroll to Top Script  
document.addEventListener('DOMContentLoaded', () => {
    const scrollToTopBtn = document.getElementById('scrollToTopBtn');

    // Toggle visibility based on scroll position
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 400) {
            // Show button
            scrollToTopBtn.classList.remove('opacity-0', 'invisible');
            scrollToTopBtn.classList.add('opacity-100', 'visible');
        } else {
            // Hide button
            scrollToTopBtn.classList.add('opacity-0', 'invisible');
            scrollToTopBtn.classList.remove('opacity-100', 'visible');
        }
    });

    // Smooth scroll to top on click
    scrollToTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});



//  Swiper Initialization   
document.addEventListener('DOMContentLoaded', function () {
    const testimonialSwiper = new Swiper('.testimonial-swiper', {
        slidesPerView: 1,
        loop: true,
        spaceBetween: 20,
        grabCursor: true,

        // Auto play (optional)
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },

        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },

        navigation: {
            nextEl: '.testi-next',
            prevEl: '.testi-prev',
        },

        breakpoints: {
            // when window width is >= 768px (Tablet)
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            // when window width is >= 1024px (Desktop)
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            }
        }
    });
});



  // Vanilla JS for Accordion Functionality
    document.addEventListener('DOMContentLoaded', () => {
        const accordionHeaders = document.querySelectorAll('.faq-header');

        accordionHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const currentItem = header.closest('.faq-item');
                const currentContent = currentItem.querySelector('.faq-content');
                const currentIcon = currentItem.querySelector('.faq-icon i');
                const currentIconBg = currentItem.querySelector('.faq-icon');
                const currentNum = currentItem.querySelector('.faq-num');
                const isOpen = currentItem.classList.contains('is-open');

                // Close all accordion items
                document.querySelectorAll('.faq-item').forEach(item => {
                    // Remove active styles
                    item.classList.remove('is-open', 'border-brand-red', 'shadow-[0_4px_20px_rgba(0,0,0,0.06)]');
                    item.classList.add('border-transparent', 'shadow-[0_4px_15px_rgba(0,0,0,0.03)]');

                    // Collapse content
                    item.querySelector('.faq-content').style.maxHeight = null;

                    // Reset Icons (+ sign and gray bg)
                    const icon = item.querySelector('.faq-icon i');
                    icon.classList.remove('ph-minus');
                    icon.classList.add('ph-plus');

                    const iconBg = item.querySelector('.faq-icon');
                    iconBg.classList.remove('bg-brand-red', 'text-white', 'shadow-sm');
                    iconBg.classList.add('bg-gray-100', 'text-gray-600');

                    // Reset Numbers (Black bg)
                    const num = item.querySelector('.faq-num');
                    num.classList.remove('bg-brand-red', 'shadow-sm');
                    num.classList.add('bg-[#1A1A1A]');
                });

                // If the clicked item wasn't open, open it
                if (!isOpen) {
                    currentItem.classList.add('is-open', 'border-brand-red', 'shadow-[0_4px_20px_rgba(0,0,0,0.06)]');
                    currentItem.classList.remove('border-transparent', 'shadow-[0_4px_15px_rgba(0,0,0,0.03)]');

                    // Expand content dynamically based on scrollHeight
                    currentContent.style.maxHeight = currentContent.scrollHeight + "px";

                    // Set active icons (- sign and red bg)
                    currentIcon.classList.remove('ph-plus');
                    currentIcon.classList.add('ph-minus');

                    currentIconBg.classList.remove('bg-gray-100', 'text-gray-600');
                    currentIconBg.classList.add('bg-brand-red', 'text-white', 'shadow-sm');

                    // Set active number (Red bg)
                    currentNum.classList.remove('bg-[#1A1A1A]');
                    currentNum.classList.add('bg-brand-red', 'shadow-sm');
                }
            });
        });

        // Ensure the first item's maxHeight is correctly set on load since it starts open
        const openItem = document.querySelector('.faq-item.is-open .faq-content');
        if (openItem) {
            openItem.style.maxHeight = openItem.scrollHeight + "px";
        }
    });



// JavaScript for Mobile Menu Toggle 
document.addEventListener('DOMContentLoaded', () => {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const menuIcon = document.getElementById('menu-icon');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        mobileMenu.classList.toggle('flex');

        if (menuIcon.classList.contains('ph-list')) {
            menuIcon.classList.remove('ph-list');
            menuIcon.classList.add('ph-x');
        } else {
            menuIcon.classList.remove('ph-x');
            menuIcon.classList.add('ph-list');
        }
    });
});


//   Vanilla JS Intersection Observer for smooth animations 
document.addEventListener('DOMContentLoaded', () => {
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animatedElements = document.querySelectorAll('.animate-on-scroll');
    animatedElements.forEach(el => observer.observe(el));
}); 