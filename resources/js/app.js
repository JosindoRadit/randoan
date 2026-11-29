import '@fontsource-variable/inter';
import '@fontsource-variable/space-grotesk';

import Swiper from 'swiper';
import { Navigation, Pagination } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

import Lenis from 'lenis';
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

function initSwipers() {
    document.querySelectorAll('[data-swiper]').forEach((el) => {
        new Swiper(el, {
            modules: [Navigation, Pagination],
            slidesPerView: 1.1,
            spaceBetween: 16,
            breakpoints: {
                640: { slidesPerView: 1.6 },
                768: { slidesPerView: 2.2 },
                1024: { slidesPerView: 3.1 },
            },
            navigation: {
                nextEl: el.querySelector('[data-swiper-next]'),
                prevEl: el.querySelector('[data-swiper-prev]'),
            },
            pagination: {
                el: el.querySelector('[data-swiper-pagination]'),
                clickable: true,
            },
            a11y: { enabled: true },
        });
    });
}

function initLenis() {
    if (reduceMotion) return;
    const lenis = new Lenis({ duration: 1.05, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);
    window.__lenis = lenis;
}

function initMotion() {
    if (reduceMotion) return;

    const heroLines = gsap.utils.toArray('[data-hero-line]');
    if (heroLines.length) {
        gsap.from(heroLines, {
            yPercent: 110,
            duration: 0.7,
            stagger: 0.08,
            ease: 'power3.out',
            delay: 0.05,
        });
    }

    gsap.utils.toArray('[data-reveal]').forEach((el) => {
        gsap.from(el, {
            y: 24,
            autoAlpha: 0,
            duration: 0.6,
            ease: 'power2.out',
            scrollTrigger: { trigger: el, start: 'top 88%', once: true },
        });
    });

    gsap.utils.toArray('[data-counter]').forEach((el) => {
        const target = parseFloat(el.dataset.counter || '0');
        const state = { value: 0 };
        gsap.to(state, {
            value: target,
            duration: 1.2,
            ease: 'power1.out',
            scrollTrigger: { trigger: el, start: 'top 90%', once: true },
            onUpdate: () => {
                el.textContent = Math.round(state.value).toLocaleString(document.documentElement.lang);
            },
        });
    });

    gsap.utils.toArray('[data-parallax]').forEach((el) => {
        gsap.to(el, {
            yPercent: 8,
            ease: 'none',
            scrollTrigger: {
                trigger: el.parentElement,
                start: 'top bottom',
                end: 'bottom top',
                scrub: true,
            },
        });
    });

    document.querySelectorAll('[data-timeline]').forEach((line) => {
        gsap.fromTo(
            line,
            { scaleY: 0 },
            {
                scaleY: 1,
                transformOrigin: 'top',
                ease: 'none',
                scrollTrigger: {
                    trigger: line.parentElement,
                    start: 'top 70%',
                    end: 'bottom 70%',
                    scrub: true,
                },
            }
        );
    });

    const pin = document.querySelector('[data-pin-scroll]');
    if (pin && window.matchMedia('(min-width: 1024px)').matches) {
        const track = pin.querySelector('[data-pin-track]');
        if (track) {
            const distance = track.scrollWidth - pin.clientWidth;
            if (distance > 0) {
                gsap.to(track, {
                    x: -distance,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: pin,
                        start: 'top top',
                        end: () => `+=${distance}`,
                        pin: true,
                        scrub: 1,
                        invalidateOnRefresh: true,
                    },
                });
            }
        }
    }
}

function init() {
    initSwipers();
    initLenis();
    initMotion();
    ScrollTrigger.refresh();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
} else {
    init();
}
