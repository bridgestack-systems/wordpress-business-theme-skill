/**
 * ProBusiness Theme — Main JavaScript
 * Handles: sticky header, mobile menu, testimonials slider, scroll animations
 */

(function () {
    'use strict';

    /* ============================================
       STICKY HEADER
       ============================================ */
    const header = document.getElementById('site-header');
    if (header) {
        const onScroll = () => {
            header.classList.toggle('scrolled', window.scrollY > 60);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll(); // run once on load
    }


    /* ============================================
       MOBILE MENU TOGGLE
       ============================================ */
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu    = document.getElementById('primary-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            menuToggle.setAttribute('aria-expanded', String(isOpen));
            // Animate hamburger lines
            menuToggle.querySelectorAll('span').forEach((span, i) => {
                span.style.transform = isOpen
                    ? (i === 0 ? 'translateY(7px) rotate(45deg)' :
                       i === 1 ? 'opacity:0; scaleX(0)' :
                                 'translateY(-7px) rotate(-45deg)')
                    : '';
                span.style.opacity = (isOpen && i === 1) ? '0' : '1';
            });
        });

        // Close menu on outside click
        document.addEventListener('click', (e) => {
            if (navMenu.classList.contains('open') &&
                !navMenu.contains(e.target) &&
                !menuToggle.contains(e.target)) {
                navMenu.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close on Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && navMenu.classList.contains('open')) {
                navMenu.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
                menuToggle.focus();
            }
        });
    }


    /* ============================================
       TESTIMONIALS SLIDER
       ============================================ */
    const track       = document.getElementById('testimonials-track');
    const dotsWrapper = document.getElementById('slider-dots');
    const prevBtn     = document.getElementById('slider-prev');
    const nextBtn     = document.getElementById('slider-next');

    if (track) {
        const cards        = Array.from(track.querySelectorAll('.testimonial-card'));
        const cardsPerView = () => window.innerWidth >= 992 ? 3 : (window.innerWidth >= 768 ? 2 : 1);
        let currentIndex   = 0;
        let autoPlayTimer  = null;
        const AUTOPLAY_MS  = 5000;

        const totalSlides = () => Math.ceil(cards.length / cardsPerView());

        const goTo = (index) => {
            const cPV = cardsPerView();
            const max = Math.max(0, totalSlides() - 1);
            currentIndex = Math.max(0, Math.min(index, max));

            const cardWidth  = cards[0] ? cards[0].offsetWidth + 28 : 0; // +gap
            track.style.transform = `translateX(-${currentIndex * cPV * cardWidth}px)`;

            // Update dots
            if (dotsWrapper) {
                dotsWrapper.querySelectorAll('.dot').forEach((dot, i) => {
                    const active = i === currentIndex;
                    dot.classList.toggle('active', active);
                    dot.setAttribute('aria-selected', String(active));
                });
            }
        };

        const next = () => goTo(currentIndex + 1 >= totalSlides() ? 0 : currentIndex + 1);
        const prev = () => goTo(currentIndex === 0 ? totalSlides() - 1 : currentIndex - 1);

        const startAutoPlay = () => {
            stopAutoPlay();
            autoPlayTimer = setInterval(next, AUTOPLAY_MS);
        };

        const stopAutoPlay = () => clearInterval(autoPlayTimer);

        if (prevBtn) prevBtn.addEventListener('click', () => { prev(); stopAutoPlay(); startAutoPlay(); });
        if (nextBtn) nextBtn.addEventListener('click', () => { next(); stopAutoPlay(); startAutoPlay(); });

        if (dotsWrapper) {
            dotsWrapper.addEventListener('click', (e) => {
                const dot = e.target.closest('.dot');
                if (dot) {
                    goTo(parseInt(dot.dataset.index, 10));
                    stopAutoPlay();
                    startAutoPlay();
                }
            });
        }

        // Touch/swipe support
        let touchStartX = 0;
        track.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].clientX;
        }, { passive: true });
        track.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                diff > 0 ? next() : prev();
                stopAutoPlay();
                startAutoPlay();
            }
        }, { passive: true });

        // Pause on hover/focus
        track.addEventListener('mouseenter', stopAutoPlay);
        track.addEventListener('mouseleave', startAutoPlay);
        track.addEventListener('focusin', stopAutoPlay);
        track.addEventListener('focusout', startAutoPlay);

        // Responsive: rebuild on resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                track.style.transform = 'none';
                currentIndex = 0;
                startAutoPlay();
            }, 300);
        });

        goTo(0);
        startAutoPlay();
    }


    /* ============================================
       SMOOTH SCROLL FOR ANCHOR LINKS
       ============================================ */
    document.querySelectorAll('a[href^="#"]').forEach((link) => {
        link.addEventListener('click', (e) => {
            const target = document.querySelector(link.getAttribute('href'));
            if (target) {
                e.preventDefault();
                const headerH = (header ? header.offsetHeight : 0) + 16;
                const top     = target.getBoundingClientRect().top + window.scrollY - headerH;
                window.scrollTo({ top, behavior: 'smooth' });
            }
        });
    });


    /* ============================================
       SCROLL REVEAL ANIMATIONS
       ============================================ */
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px',
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Add animation to cards/items
    const animatedEls = document.querySelectorAll(
        '.service-card, .feature-item, .testimonial-card, .blog-card, .stat-item'
    );

    animatedEls.forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(24px)';
        el.style.transition = `opacity 0.5s ease ${i * 0.08}s, transform 0.5s ease ${i * 0.08}s`;
        observer.observe(el);
    });

    // When visible, apply full styles
    document.querySelectorAll('.is-visible').forEach((el) => {
        el.style.opacity = '1';
        el.style.transform = 'none';
    });

    // Mutation observer to handle newly visible elements
    const styleObserver = new MutationObserver((mutations) => {
        mutations.forEach((m) => {
            if (m.type === 'attributes' && m.attributeName === 'class') {
                const el = m.target;
                if (el.classList.contains('is-visible')) {
                    el.style.opacity = '1';
                    el.style.transform = 'none';
                }
            }
        });
    });

    animatedEls.forEach((el) => styleObserver.observe(el, { attributes: true }));


    /* ============================================
       COUNTER ANIMATION FOR HERO STATS
       ============================================ */
    const statNumbers = document.querySelectorAll('.stat-number');
    if (statNumbers.length) {
        const animateCounter = (el) => {
            const text   = el.textContent.trim();
            const num    = parseInt(text.replace(/[^0-9]/g, ''), 10);
            const suffix = text.replace(/[0-9]/g, '');
            if (isNaN(num)) return;

            let start = 0;
            const duration = 1800;
            const step     = (timestamp) => {
                if (!start) start = timestamp;
                const progress = Math.min((timestamp - start) / duration, 1);
                const eased    = 1 - Math.pow(1 - progress, 3); // ease-out cubic
                el.textContent  = Math.floor(eased * num) + suffix;
                if (progress < 1) requestAnimationFrame(step);
            };
            requestAnimationFrame(step);
        };

        const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    statsObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        statNumbers.forEach((el) => statsObserver.observe(el));
    }


    /* ============================================
       ACTIVE NAV LINK BASED ON SCROLL
       ============================================ */
    const sections    = document.querySelectorAll('section[id]');
    const navLinks    = document.querySelectorAll('.nav-menu a[href*="#"]');

    if (sections.length && navLinks.length) {
        const updateActiveLink = () => {
            const scrollPos = window.scrollY + 100;
            sections.forEach((section) => {
                if (
                    section.offsetTop <= scrollPos &&
                    section.offsetTop + section.offsetHeight > scrollPos
                ) {
                    navLinks.forEach((link) => {
                        link.classList.remove('active');
                        if (link.getAttribute('href').includes(section.id)) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        };
        window.addEventListener('scroll', updateActiveLink, { passive: true });
    }

})();
