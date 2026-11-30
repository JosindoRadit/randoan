/* public/js/home.js — butuh GSAP + ScrollTrigger (dimuat sebelum file ini, via Vite/npm) */
import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

(() => {
  if (!document.querySelector('.rh')) return;

  const mm = gsap.matchMedia();

  mm.add('(prefers-reduced-motion: no-preference)', () => {
    /* 1. Hero: kubus apung menutup foto, lalu lepas satu per satu */
    const mosaic = document.querySelector('[data-mosaic]');
    if (mosaic) {
      const small = innerWidth < 700;
      const cols = small ? 6 : 12;
      const rows = small ? 10 : 7;
      const colors = ['#0b2b38', '#123c4d', '#c6281d', '#123c4d', '#0b2b38'];
      mosaic.style.setProperty('--cols', cols);
      mosaic.style.setProperty('--rows', rows);
      for (let i = 0; i < cols * rows; i++) {
        const cube = document.createElement('div');
        cube.className = 'rh-cube';
        cube.style.background = colors[Math.floor(Math.random() * colors.length)];
        mosaic.appendChild(cube);
      }
      gsap.to(mosaic.children, {
        scale: 0,
        opacity: 0,
        duration: 0.7,
        ease: 'power2.in',
        delay: 0.35,
        stagger: { each: 0.011, from: 'random' },
        onComplete: () => mosaic.remove(),
      });
    }

    /* Parallax foto hero */
    gsap.to('[data-hero-media]', {
      yPercent: 12,
      ease: 'none',
      scrollTrigger: { trigger: '.rh-hero', start: 'top top', end: 'bottom top', scrub: true },
    });

    /* Parallax generik: [data-parallax="0.12"] */
    gsap.utils.toArray('[data-parallax]').forEach((el) => {
      const k = parseFloat(el.dataset.parallax) || 0.1;
      gsap.fromTo(el, { yPercent: -k * 100 }, {
        yPercent: k * 100,
        ease: 'none',
        scrollTrigger: { trigger: el.parentElement, start: 'top bottom', end: 'bottom top', scrub: true },
      });
    });

    /* Galeri: tiap kolom bergerak dengan kecepatan berbeda */
    gsap.utils.toArray('[data-col]').forEach((col) => {
      gsap.to(col, {
        yPercent: parseFloat(col.dataset.col),
        ease: 'none',
        scrollTrigger: { trigger: '.rh-gallery-cols', start: 'top bottom', end: 'bottom top', scrub: true },
      });
    });

    /* Angka statistik menghitung naik sekali saja */
    gsap.utils.toArray('[data-count]').forEach((el) => {
      const target = parseFloat(el.dataset.count);
      if (Number.isNaN(target)) return;
      const state = { v: 0 };
      gsap.to(state, {
        v: target,
        duration: 1.6,
        ease: 'power2.out',
        onUpdate: () => { el.textContent = Math.round(state.v); },
        scrollTrigger: { trigger: el, start: 'top 85%', once: true },
      });
    });
  });

  /* 3. Rel produk: carousel scroll-snap native + tombol prev/next (semua ukuran) */
  const rail = document.querySelector('[data-rail]');
  const track = rail && rail.querySelector('[data-track]');
  if (track) {
    const bar = rail.querySelector('[data-progress]');
    const prev = rail.querySelector('[data-rail-prev]');
    const next = rail.querySelector('[data-rail-next]');
    const maxScroll = () => Math.max(0, track.scrollWidth - track.clientWidth);
    const step = () => {
      const panel = track.querySelector('.rh-panel');
      const gap = parseFloat(getComputedStyle(track).columnGap) || 24;
      return panel ? panel.getBoundingClientRect().width + gap : track.clientWidth * 0.8;
    };
    const update = () => {
      const m = maxScroll();
      if (bar) bar.style.transform = `scaleX(${m > 0 ? track.scrollLeft / m : 0})`;
      if (prev) prev.disabled = track.scrollLeft <= 2;
      if (next) next.disabled = track.scrollLeft >= m - 2;
    };
    prev && prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next && next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  }

  window.addEventListener('load', () => ScrollTrigger.refresh());
})();
