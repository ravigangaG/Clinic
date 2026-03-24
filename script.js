document.addEventListener('DOMContentLoaded', () => {
    
    // --- Mobile Menu Toggle ---
    const mobileToggle = document.getElementById('mobile-toggle');
    const navMenu = document.getElementById('nav-menu');
    
    // Toggle menu open/close
    mobileToggle.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        // Change icon between bars and times
        const icon = mobileToggle.querySelector('i');
        if (navMenu.classList.contains('active')) {
            icon.classList.remove('fa-bars');
            icon.classList.add('fa-times');
        } else {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        }
    });
    
    // Close menu when clicking a link
    const navLinksList = document.querySelectorAll('.nav-link, .nav-btn');
    navLinksList.forEach(link => {
        link.addEventListener('click', () => {
            navMenu.classList.remove('active');
            const icon = mobileToggle.querySelector('i');
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
        });
    });

    // --- Active Link Switching on Scroll ---
    const sections = document.querySelectorAll('section, header');
    const navLinks = document.querySelectorAll('.nav-list .nav-link');
    
    window.addEventListener('scroll', () => {
        let current = '';
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.clientHeight;
            if (scrollY >= (sectionTop - 150)) {
                current = section.getAttribute('id');
            }
        });
        
        navLinks.forEach(li => {
            li.classList.remove('active');
            if (li.getAttribute('href').includes(current)) {
                li.classList.add('active');
            }
        });
        
        // Sticky Header styling on scroll
        const header = document.getElementById('header');
        if (window.scrollY > 100) {
            header.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
            header.style.height = '70px'; // Compact top navigation
        } else {
            header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.05)';
            header.style.height = '80px';
        }
    });

    // --- Intersection Observer for Scroll Animations ---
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

    document.querySelectorAll('section').forEach(section => {
        // Exclude hero section from scroll animation as it has its own load animation
        if (!section.classList.contains('hero')) {
            section.classList.add('fade-in-section');
            observer.observe(section);
        }
    });

    // --- Appointment Form Handling (Netlify) ---
    const bookingForm = document.getElementById('bookingForm');
    const formSuccess = document.getElementById('formSuccess');
    
    if (bookingForm) {
        bookingForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const formData = new FormData(bookingForm);
            fetch('api/book.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(formData).toString()
            })
            .then(() => {
                formSuccess.style.display = 'flex';
                bookingForm.reset();
                setTimeout(() => { formSuccess.style.display = 'none'; }, 5000);
            })
            .catch(() => {
                alert('Problem submitting. Please call 07355226532 directly.');
            });
        });
    }

});

// --- jQuery Enhancements ---
$(document).ready(function() {

    // 1. Smooth scroll for all anchor links using jQuery
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const target = $(this).attr('href');
        $('html, body').animate({ scrollTop: $(target).offset().top - 80 }, 700);
    });

    // 2. Service cards - jQuery hover effect
    $('.service-card').hover(
        function() { $(this).find('.card-icon').addClass('hovered'); },
        function() { $(this).find('.card-icon').removeClass('hovered'); }
    );

    // 3. Form field focus effects using jQuery
    $('.form-control').on('focus', function() {
        $(this).closest('.form-group').addClass('focused');
    }).on('blur', function() {
        $(this).closest('.form-group').removeClass('focused');
    });

    // 4. Review cards - fade in using jQuery when page loads
    $('.review-card').hide().each(function(i) {
        $(this).delay(i * 200).fadeIn(500);
    });

    // 5. Back to top button using jQuery
    $('body').append('<button id="backToTop" style="display:none; position:fixed; bottom:100px; right:30px; z-index:999; background:#0A58CA; color:white; border:none; border-radius:50%; width:45px; height:45px; font-size:1.2rem; cursor:pointer;"><i class="fa-solid fa-arrow-up"></i></button>');

    $(window).scroll(function() {
        if ($(this).scrollTop() > 300) {
            $('#backToTop').fadeIn();
        } else {
            $('#backToTop').fadeOut();
        }
    });

    $('#backToTop').click(function() {
        $('html, body').animate({ scrollTop: 0 }, 700);
    });

});
