/**
 * Main JavaScript for Interactions
 * Optimized for Performance & Readability
 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {

    // --- Utilities ---
    const getElem = (id) => document.getElementById(id);
    const queryElem = (selector) => document.querySelector(selector);
    const queryAll = (selector) => document.querySelectorAll(selector);

    // --- 1. Navbar Scroll Effect ---
    const navbar = queryElem('.navbar');
    const scrollBtn = getElem('scrollToTop');

    const handleScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('glass-nav', 'shadow-sm');
            navbar.classList.remove('bg-transparent');
        } else {
            navbar.classList.remove('glass-nav', 'shadow-sm');
            navbar.classList.add('bg-transparent');
        }

        if (scrollBtn) {
            if (window.scrollY > 300) {
                scrollBtn.classList.remove('d-none');
            } else {
                scrollBtn.classList.add('d-none');
            }
        }
    };

    // Optimize scroll listener (Basic throttling could be added if needed, 
    // but this check is lightweight enough for modern browsers)
    window.addEventListener('scroll', handleScroll, { passive: true });

    if (scrollBtn) {
        scrollBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // --- 2. Stats Counter Animation (Intersection Observer) ---
    const statsSection = queryElem('.py-5.bg-transparent'); // Consider adding id="stats" to HTML for better selection
    const stats = queryAll('.display-4.fw-bold.text-warning');

    if (statsSection && stats.length > 0) {
        const statsObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    stats.forEach(stat => startCount(stat));
                    observer.unobserve(entry.target); // Run only once
                }
            });
        }, { threshold: 0.5 });

        statsObserver.observe(statsSection);
    }

    function startCount(el) {
        const goal = parseInt(el.dataset.goal, 10);
        if (isNaN(goal)) return;

        const duration = 2000; // ms
        const frameDuration = 1000 / 60; // 60fps
        const totalFrames = Math.round(duration / frameDuration);
        const easeOutQuad = t => t * (2 - t);

        let frame = 0;
        const counter = setInterval(() => {
            frame++;
            const progress = easeOutQuad(frame / totalFrames);
            const currentCount = Math.round(goal * progress);

            if (parseInt(el.textContent) !== currentCount) {
                el.textContent = currentCount + '+';
            }

            if (frame === totalFrames) {
                clearInterval(counter);
            }
        }, frameDuration);
    }

    // --- 3. Typewriter Effect ---
    const typeWriterElement = getElem('code-typewriter');
    if (typeWriterElement) {
        const text = "نبتكر حلولاً للمستقبل...";
        const typingDelay = 100;
        let charIndex = 0;

        const type = () => {
            if (charIndex < text.length) {
                typeWriterElement.textContent += text.charAt(charIndex);
                charIndex++;
                setTimeout(type, typingDelay);
            }
        };

        // Initialize after a short delay
        setTimeout(() => {
            typeWriterElement.textContent = '';
            type();
        }, 1000);
    }

    // --- 4. Preloader Logic ---
    const preloader = getElem('preloader');
    const scene1 = getElem('loader-content-1');
    const scene2 = getElem('loader-content-2');

    if (preloader) {
        // If scenes exist (Phase 1 & 2 logic)
        if (scene1 && scene2) {
            setTimeout(() => {
                scene1.classList.add('d-none');
                scene2.classList.remove('d-none');

                setTimeout(() => {
                    hidePreloader();
                }, 2500);
            }, 3000);
        } else {
            // Simple fallback if scenes are missing or simple preloader
            setTimeout(hidePreloader, 1000);
        }
    }

    function hidePreloader() {
        if (!preloader) return;
        preloader.style.opacity = '0';
        setTimeout(() => {
            preloader.remove();
        }, 800);
    }
});
