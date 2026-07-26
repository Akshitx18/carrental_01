/* =============================================
   LUXEDRIVE — GSAP Animations & Interactions
   ============================================= */

document.addEventListener('DOMContentLoaded', () => {
    // Register GSAP ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // ========================================
    // PAGE LOADER
    // ========================================
    const loader = document.getElementById('page-loader');
    if (loader) {
        const tl = gsap.timeline();
        tl.to('.loader-bar-fill', {
            width: '100%',
            duration: 1.5,
            ease: 'power2.inOut'
        })
            .to(loader, {
                yPercent: -100,
                duration: 0.8,
                ease: 'power4.inOut',
                delay: 0.2,
                onComplete: () => {
                    loader.style.display = 'none';
                    document.body.style.overflow = 'auto';
                    animateHero();
                }
            });
    }

    // ========================================
    // HERO ANIMATION
    // ========================================
    function animateHero() {
        const heroContent = document.querySelector('.hero-content');
        if (!heroContent) return;

        const tl = gsap.timeline();
        tl.from('.hero-badge', { opacity: 0, y: 30, duration: 0.6, ease: 'power3.out' })
            .from('.hero h1', { opacity: 0, y: 50, duration: 0.8, ease: 'power3.out' }, '-=0.3')
            .from('.hero p', { opacity: 0, y: 30, duration: 0.6, ease: 'power3.out' }, '-=0.4')
            .from('.hero-buttons', { opacity: 0, y: 30, duration: 0.6, ease: 'power3.out' }, '-=0.3');
    }

    // ========================================
    // NAVBAR SCROLL EFFECT
    // ========================================
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 80) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        // Initial check
        if (window.scrollY > 80) navbar.classList.add('scrolled');
    }

    // ========================================
    // MOBILE NAV TOGGLE
    // ========================================
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        // Close on link click
        navMenu.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', () => {
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }

    // ========================================
    // SCROLL REVEAL ANIMATIONS
    // ========================================
    const revealElements = document.querySelectorAll('.reveal');
    revealElements.forEach((el, i) => {
        ScrollTrigger.create({
            trigger: el,
            start: 'top 85%',
            onEnter: () => {
                gsap.to(el, {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    delay: i * 0.05,
                    ease: 'power3.out'
                });
                el.classList.add('revealed');
            }
        });
    });

    // ========================================
    // ANIMATED COUNTERS
    // ========================================
    const counters = document.querySelectorAll('[data-counter]');
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-counter'));
        const suffix = counter.getAttribute('data-suffix') || '';

        ScrollTrigger.create({
            trigger: counter,
            start: 'top 85%',
            once: true,
            onEnter: () => {
                gsap.from(counter, {
                    duration: 2,
                    ease: 'power2.out',
                    onUpdate: function () {
                        const progress = this.progress();
                        counter.textContent = Math.floor(target * progress) + suffix;
                    },
                    onComplete: () => {
                        counter.textContent = target + suffix;
                    }
                });
            }
        });
    });

    // ========================================
    // HOVER TILT CARDS
    // ========================================
    const tiltCards = document.querySelectorAll('.car-card');
    tiltCards.forEach(card => {
        card.addEventListener('mousemove', (e) => {
            const rect = card.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / centerY * -5;
            const rotateY = (x - centerX) / centerX * 5;

            gsap.to(card, {
                rotateX: rotateX,
                rotateY: rotateY,
                duration: 0.4,
                ease: 'power2.out',
                transformPerspective: 1000
            });
        });

        card.addEventListener('mouseleave', () => {
            gsap.to(card, {
                rotateX: 0,
                rotateY: 0,
                duration: 0.6,
                ease: 'elastic.out(1, 0.5)'
            });
        });
    });

    // ========================================
    // PARALLAX SCROLLING
    // ========================================
    const parallaxBgs = document.querySelectorAll('.parallax-bg');
    parallaxBgs.forEach(bg => {
        gsap.to(bg, {
            y: '20%',
            ease: 'none',
            scrollTrigger: {
                trigger: bg.parentElement,
                start: 'top bottom',
                end: 'bottom top',
                scrub: 1
            }
        });
    });

    // ========================================
    // CAR CARDS — no opacity animation
    // Cards are always visible via CSS. Hover tilt is handled above.
    // ========================================

    // ========================================
    // SECTION HEADERS ANIMATION
    // ========================================
    document.querySelectorAll('.section-header').forEach(header => {
        const label = header.querySelector('.label');
        const h2 = header.querySelector('h2');
        const p = header.querySelector('p');

        const tl = gsap.timeline({
            scrollTrigger: {
                trigger: header,
                start: 'top 80%'
            }
        });

        if (label) tl.from(label, { opacity: 0, y: 20, duration: 0.5 });
        if (h2) tl.from(h2, { opacity: 0, y: 30, duration: 0.6 }, '-=0.2');
        if (p) tl.from(p, { opacity: 0, y: 20, duration: 0.5 }, '-=0.3');
    });

    // ========================================
    // FLOATING FORM LABELS
    // ========================================
    document.querySelectorAll('.form-group input, .form-group textarea').forEach(input => {
        // Ensure placeholder is set for CSS :not(:placeholder-shown)
        if (!input.getAttribute('placeholder')) {
            input.setAttribute('placeholder', ' ');
        }

        input.addEventListener('focus', () => {
            gsap.to(input, {
                borderColor: '#d4af37',
                duration: 0.3,
                ease: 'power2.out'
            });
        });

        input.addEventListener('blur', () => {
            if (!input.value) {
                gsap.to(input, {
                    borderColor: '#444444',
                    duration: 0.3,
                    ease: 'power2.out'
                });
            }
        });
    });

    // ========================================
    // GALLERY SLIDER
    // ========================================
    const sliders = document.querySelectorAll('.gallery-slider');
    sliders.forEach(slider => {
        const track = slider.querySelector('.gallery-track');
        const slides = slider.querySelectorAll('.gallery-slide');
        const prevBtn = slider.querySelector('.gallery-prev');
        const nextBtn = slider.querySelector('.gallery-next');
        let current = 0;
        const total = slides.length;

        function goToSlide(index) {
            if (index < 0) index = total - 1;
            if (index >= total) index = 0;
            current = index;
            gsap.to(track, {
                x: `-${current * 100}%`,
                duration: 0.6,
                ease: 'power3.inOut'
            });
        }

        if (prevBtn) prevBtn.addEventListener('click', () => goToSlide(current - 1));
        if (nextBtn) nextBtn.addEventListener('click', () => goToSlide(current + 1));

        // Auto-slide
        if (total > 1) {
            setInterval(() => goToSlide(current + 1), 5000);
        }
    });

    // ========================================
    // SMOOTH PAGE TRANSITIONS
    // ========================================
    document.querySelectorAll('a:not([target="_blank"]):not([href^="#"]):not([href^="javascript"]):not([href^="mailto"])').forEach(link => {
        link.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            // Skip links inside forms, links with onclick confirm, admin action links, and buttons
            if (!href) return;
            if (this.closest('form')) return;
            if (this.getAttribute('onclick')) return;
            if (href.includes('delete=') || href.includes('action=') || href.includes('toggle=') || href.includes('read=')) return;
            if (this.classList.contains('btn-danger') || this.classList.contains('btn-success')) return;

            e.preventDefault();
            gsap.to('main, .admin-main', {
                opacity: 0,
                y: -20,
                duration: 0.3,
                ease: 'power2.in',
                onComplete: () => window.location.href = href
            });
        });
    });

    // ========================================
    // STATS CARDS HOVER
    // ========================================
    document.querySelectorAll('.dash-stat-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            gsap.to(card, {
                scale: 1.03,
                duration: 0.3,
                ease: 'power2.out'
            });
        });
        card.addEventListener('mouseleave', () => {
            gsap.to(card, { scale: 1, duration: 0.3, ease: 'power2.out' });
        });
    });

    // ========================================
    // FLASH MESSAGE AUTO-DISMISS
    // ========================================
    const flashMsg = document.getElementById('flashMsg');
    if (flashMsg) {
        setTimeout(() => {
            gsap.to(flashMsg, {
                opacity: 0,
                x: 100,
                duration: 0.5,
                onComplete: () => flashMsg.remove()
            });
        }, 4000);
    }

    // ========================================
    // TESTIMONIAL CARDS ANIMATION
    // ========================================
    document.querySelectorAll('.testimonial-card').forEach((card, i) => {
        gsap.from(card, {
            opacity: 0,
            y: 40,
            duration: 0.6,
            delay: i * 0.15,
            scrollTrigger: {
                trigger: card,
                start: 'top 85%'
            }
        });
    });

    // ========================================
    // FOOTER ANIMATION
    // ========================================
    const footer = document.querySelector('.footer');
    if (footer) {
        gsap.from('.footer-grid > div', {
            opacity: 0,
            y: 30,
            duration: 0.6,
            stagger: 0.1,
            scrollTrigger: {
                trigger: footer,
                start: 'top 90%'
            }
        });
    }
});
