/**
 * Trust Asset Limited – front-end interactions
 * Vanilla JS: scroll reveal (up & down), header state, mobile nav,
 * counters, testimonial slider, gallery lightbox, parallax, back-to-top.
 */

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', () => {
    initHeader();
    initMobileNav();
    initReveal();
    initCounters();
    initTestimonials();
    initLightbox();
    initBackToTop();
    initFloatingSocials();
    initParallax();
    initYear();
});

/* ------------------------------------------------------------------ */
/* Sticky header + scroll progress                                    */
/* ------------------------------------------------------------------ */
function initHeader() {
    const header = document.querySelector('.site-header');
    const progress = document.querySelector('[data-scroll-progress]');

    const onScroll = () => {
        const y = window.scrollY || window.pageYOffset;
        if (header) header.classList.toggle('is-scrolled', y > 24);

        if (progress) {
            const height = document.documentElement.scrollHeight - window.innerHeight;
            const pct = height > 0 ? Math.min(100, (y / height) * 100) : 0;
            progress.style.width = pct + '%';
        }
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

/* ------------------------------------------------------------------ */
/* Mobile navigation + dropdowns                                      */
/* ------------------------------------------------------------------ */
function initMobileNav() {
    const toggle = document.querySelector('[data-mobile-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('hidden') === false;
            toggle.setAttribute('aria-expanded', String(open));
            document.body.classList.toggle('overflow-hidden', open);
        });

        menu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menu.classList.add('hidden');
                toggle.setAttribute('aria-expanded', 'false');
                document.body.classList.remove('overflow-hidden');
            });
        });
    }

    document.querySelectorAll('[data-dropdown]').forEach((dropdown) => {
        const trigger = dropdown.querySelector('[data-dropdown-trigger]');
        if (!trigger) return;
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            dropdown.classList.toggle('open');
        });
    });
}

/* ------------------------------------------------------------------ */
/* Scroll reveal – re-animates in both scroll directions              */
/* ------------------------------------------------------------------ */
function initReveal() {
    const items = document.querySelectorAll('[data-reveal]');
    if (!items.length) return;

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                } else if (entry.boundingClientRect.top > window.innerHeight) {
                    // Element left the viewport below: reset so it animates
                    // again when scrolling back down, and also on the way up.
                    entry.target.classList.remove('is-revealed');
                } else if (entry.boundingClientRect.bottom < 0) {
                    // Element left above the viewport: reset so it animates
                    // again when scrolling up.
                    entry.target.classList.remove('is-revealed');
                }
            });
        },
        { threshold: 0, rootMargin: '0px 0px -8% 0px' }
    );

    items.forEach((el) => observer.observe(el));
}

/* ------------------------------------------------------------------ */
/* Animated counters                                                  */
/* ------------------------------------------------------------------ */
function initCounters() {
    const counters = document.querySelectorAll('[data-counter]');
    if (!counters.length) return;

    const run = (el) => {
        const target = parseFloat(el.dataset.counter || '0');
        const duration = 1600;
        const start = performance.now();
        const suffix = el.dataset.suffix || '';
        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.round(target * eased) + suffix;
            if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
    };

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        counters.forEach((el) => (el.textContent = el.dataset.counter + (el.dataset.suffix || '')));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    run(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.6 }
    );
    counters.forEach((el) => observer.observe(el));
}

/* ------------------------------------------------------------------ */
/* Testimonial slider                                                 */
/* ------------------------------------------------------------------ */
function initTestimonials() {
    document.querySelectorAll('[data-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        if (slides.length < 2) return;
        const dotsWrap = slider.querySelector('[data-slider-dots]');
        const prev = slider.querySelector('[data-slider-prev]');
        const next = slider.querySelector('[data-slider-next]');
        let index = 0;
        let timer = null;

        const show = (i) => {
            index = (i + slides.length) % slides.length;
            slides.forEach((slide, idx) => {
                slide.classList.toggle('hidden', idx !== index);
                slide.classList.toggle('animate-fade-up', idx === index);
            });
            if (dotsWrap) {
                Array.from(dotsWrap.children).forEach((dot, idx) => {
                    dot.classList.toggle('bg-brand-600', idx === index);
                    dot.classList.toggle('bg-brand-200', idx !== index);
                });
            }
        };

        const auto = () => {
            clearInterval(timer);
            if (!prefersReducedMotion) timer = setInterval(() => show(index + 1), 6500);
        };

        if (dotsWrap) {
            slides.forEach((_, idx) => {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'h-2.5 w-2.5 rounded-full bg-brand-200 transition';
                dot.setAttribute('aria-label', 'Go to testimonial ' + (idx + 1));
                dot.addEventListener('click', () => {
                    show(idx);
                    auto();
                });
                dotsWrap.appendChild(dot);
            });
        }

        prev?.addEventListener('click', () => {
            show(index - 1);
            auto();
        });
        next?.addEventListener('click', () => {
            show(index + 1);
            auto();
        });

        show(0);
        auto();
    });
}

/* ------------------------------------------------------------------ */
/* Gallery lightbox                                                   */
/* ------------------------------------------------------------------ */
function initLightbox() {
    const triggers = Array.from(document.querySelectorAll('[data-lightbox]'));
    if (!triggers.length) return;

    const overlay = document.createElement('div');
    overlay.className =
        'lightbox fixed inset-0 z-100 hidden items-center justify-center bg-brand-950/90 p-4 backdrop-blur-sm sm:p-8';
    overlay.innerHTML = `
        <button type="button" data-lightbox-close aria-label="Close" class="absolute right-5 top-5 z-10 grid h-11 w-11 place-items-center rounded-full bg-white/10 text-2xl text-white transition hover:bg-white/20">&times;</button>
        <button type="button" data-lightbox-prev aria-label="Previous image" class="absolute left-3 top-1/2 z-10 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:left-6">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
        </button>
        <button type="button" data-lightbox-next aria-label="Next image" class="absolute right-3 top-1/2 z-10 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/10 text-white transition hover:bg-white/20 sm:right-6">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
        </button>
        <figure class="flex h-full max-h-full w-full max-w-7xl flex-col items-center justify-center gap-3">
            <div data-lightbox-stage role="img" class="h-full w-full rounded-xl bg-brand-950/40 bg-contain bg-center bg-no-repeat shadow-2xl"></div>
            <figcaption data-lightbox-caption class="max-w-3xl rounded-lg bg-white/95 px-5 py-2.5 text-center text-sm font-medium text-brand-900 backdrop-blur"></figcaption>
        </figure>`;
    document.body.appendChild(overlay);

    const stage = overlay.querySelector('[data-lightbox-stage]');
    const caption = overlay.querySelector('[data-lightbox-caption]');
    const prevBtn = overlay.querySelector('[data-lightbox-prev]');
    const nextBtn = overlay.querySelector('[data-lightbox-next]');
    let index = 0;

    const show = (i) => {
        index = (i + triggers.length) % triggers.length;
        const trigger = triggers[index];
        const src = trigger.dataset.lightbox;
        const text = trigger.dataset.caption || trigger.getAttribute('aria-label') || '';
        stage.style.backgroundImage = `url(${JSON.stringify(src)})`;
        stage.setAttribute('aria-label', text || 'Gallery image');
        caption.textContent = text;
        caption.hidden = !text;
        prevBtn.hidden = triggers.length < 2;
        nextBtn.hidden = triggers.length < 2;
    };

    const open = (i) => {
        show(i);
        overlay.hidden = false;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.classList.add('overflow-hidden');
    };
    const close = () => {
        overlay.hidden = true;
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    };

    triggers.forEach((trigger, i) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            open(i);
        });
    });
    prevBtn.addEventListener('click', () => show(index - 1));
    nextBtn.addEventListener('click', () => show(index + 1));
    overlay.addEventListener('click', (event) => {
        if (event.target === overlay || event.target.closest('[data-lightbox-close]')) close();
    });
    document.addEventListener('keydown', (event) => {
        if (overlay.hidden) return;
        if (event.key === 'Escape') close();
        else if (event.key === 'ArrowLeft') show(index - 1);
        else if (event.key === 'ArrowRight') show(index + 1);
    });
}

/* ------------------------------------------------------------------ */
/* Back to top                                                        */
/* ------------------------------------------------------------------ */
function initBackToTop() {
    const btn = document.querySelector('[data-back-to-top]');
    if (!btn) return;
    const onScroll = () => btn.classList.toggle('opacity-0', window.scrollY < 500);
    btn.classList.add('opacity-0');
    window.addEventListener('scroll', onScroll, { passive: true });
    btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' }));
}

/* ------------------------------------------------------------------ */
/* Floating social bar (reveals after scrolling)                      */
/* ------------------------------------------------------------------ */
function initFloatingSocials() {
    const bar = document.querySelector('[data-floating-socials]');
    if (!bar) return;

    const onScroll = () => {
        const show = window.scrollY > 300;
        bar.classList.toggle('opacity-0', !show);
        bar.classList.toggle('translate-x-4', !show);
        bar.classList.toggle('pointer-events-none', !show);
    };

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

/* ------------------------------------------------------------------ */
/* Subtle parallax for hero decorations                               */
/* ------------------------------------------------------------------ */
function initParallax() {
    const layers = document.querySelectorAll('[data-parallax]');
    if (!layers.length || prefersReducedMotion) return;
    let ticking = false;
    const update = () => {
        const y = window.scrollY;
        layers.forEach((layer) => {
            const speed = parseFloat(layer.dataset.parallax || '0.15');
            layer.style.transform = `translate3d(0, ${y * speed}px, 0)`;
        });
        ticking = false;
    };
    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                requestAnimationFrame(update);
                ticking = true;
            }
        },
        { passive: true }
    );
}

function initYear() {
    document.querySelectorAll('[data-year]').forEach((el) => {
        el.textContent = new Date().getFullYear();
    });
}
