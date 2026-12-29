import anime from 'animejs';
import '../css/app.css';

/* ------------------------------------------------------------------
 * 1. Word-based hero reveal
 * Arabic script is cursive/connected, so we never split into letters —
 * only whole words (already pre-split into <span class="word"> in the
 * Blade view) slide/fade in from the right, one word-line at a time.
 * ------------------------------------------------------------------ */
function playHeroWordReveal() {
    document.querySelectorAll('.word-reveal').forEach((heading) => {
        const lines = heading.querySelectorAll('.word-line');
        lines.forEach((line, lineIndex) => {
            const words = line.querySelectorAll('.word');
            anime({
                targets: words,
                translateX: [24, 0],
                opacity: [0, 1],
                duration: 700,
                delay: anime.stagger(90, { start: 250 + lineIndex * 220 }),
                easing: 'easeOutQuint',
            });
        });
    });
}

/* ------------------------------------------------------------------
 * 2. Base entrance animations (above-the-fold chrome)
 * ------------------------------------------------------------------ */
function playBaseEntrances() {
    anime({
        targets: '[data-animate="header"]',
        translateY: [-16, 0],
        opacity: [0, 1],
        duration: 600,
        easing: 'easeOutQuad',
    });

    anime({
        targets: '[data-animate="hero-visual"]',
        translateX: [-40, 0],
        opacity: [0, 1],
        scale: [0.95, 1],
        duration: 800,
        delay: 300,
        easing: 'easeOutQuint',
    });

    anime({
        targets: '[data-animate="stats"]',
        opacity: [0, 1],
        translateY: [20, 0],
        duration: 700,
        easing: 'easeOutQuad',
    });

    anime({
        targets: '[data-animate="auth-card"]',
        opacity: [0, 1],
        translateY: [24, 0],
        duration: 700,
        easing: 'easeOutQuad',
    });
}

/* ------------------------------------------------------------------
 * 3. Scroll-triggered reveals for headings, course cards, stats, etc.
 * Works on any [data-reveal] element and staggers the children of any
 * [data-reveal-group] container as it enters the viewport.
 * ------------------------------------------------------------------ */
function initScrollReveals() {
    const singleTargets = document.querySelectorAll('[data-reveal]');
    const groupTargets = document.querySelectorAll('[data-reveal-group]');

    if (!('IntersectionObserver' in window)) {
        // Fallback: just show everything immediately.
        singleTargets.forEach((el) => el.classList.add('is-visible'));
        groupTargets.forEach((group) => {
            [...group.children].forEach((child) => child.classList.add('is-visible'));
        });
        return;
    }

    const revealOne = (el, delay = 0) => {
        if (el.classList.contains('is-visible')) return;
        el.classList.add('is-visible');
        anime({
            targets: el,
            opacity: [0, 1],
            translateY: [28, 0],
            duration: 650,
            delay,
            easing: 'easeOutQuad',
        });
    };

    const singleObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    revealOne(entry.target);
                    singleObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -60px 0px' }
    );
    singleTargets.forEach((el) => singleObserver.observe(el));

    const groupObserver = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    [...entry.target.children].forEach((child, i) => revealOne(child, i * 70));
                    groupObserver.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.1, rootMargin: '0px 0px -60px 0px' }
    );
    groupTargets.forEach((group) => groupObserver.observe(group));
}

/* ------------------------------------------------------------------
 * 4. Smooth section-to-section mood transitions
 * Each <section data-mood="indigo|cyan|amber"> owns an ambient glow
 * color. As the user scrolls, we track whichever section currently
 * covers the vertical center of the viewport and cross-fade the fixed
 * .mood-glow layer's color toward that section's mood.
 * ------------------------------------------------------------------ */
function initMoodTransitions() {
    const glow = document.getElementById('moodGlow');
    const sections = document.querySelectorAll('[data-mood]');
    if (!glow || !sections.length) return;

    const palette = {
        indigo: [99, 102, 241],
        cyan: [34, 211, 238],
        amber: [245, 158, 11],
        emerald: [34, 197, 94],
        violet: [168, 85, 247],
    };

    const state = { r: 99, g: 102, b: 241 };
    let currentMood = null;

    const applyColor = () => {
        glow.style.setProperty(
            '--mood-color',
            `rgb(${Math.round(state.r)}, ${Math.round(state.g)}, ${Math.round(state.b)})`
        );
    };
    applyColor();

    let ticking = false;
    const updateMood = () => {
        ticking = false;
        const viewportCenter = window.innerHeight / 2;
        let closest = null;
        let closestDistance = Infinity;

        sections.forEach((section) => {
            const rect = section.getBoundingClientRect();
            const sectionCenter = rect.top + rect.height / 2;
            const distance = Math.abs(sectionCenter - viewportCenter);
            if (distance < closestDistance) {
                closestDistance = distance;
                closest = section;
            }
        });

        if (!closest) return;
        const mood = closest.getAttribute('data-mood');
        if (mood === currentMood || !palette[mood]) return;
        currentMood = mood;

        const [r, g, b] = palette[mood];
        anime({
            targets: state,
            r, g, b,
            duration: 900,
            easing: 'easeOutQuad',
            update: applyColor,
        });
    };

    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(updateMood);
        }
    }, { passive: true });

    updateMood();
}

/* ------------------------------------------------------------------
 * 5. Cursor-follow micro-interaction
 * A small trailing glow that lags gently behind the pointer. Purely
 * x/y based, so it works identically regardless of RTL/LTR layout.
 * ------------------------------------------------------------------ */
function initCursorTrail() {
    const cursor = document.getElementById('cursorGlow');
    if (!cursor || window.matchMedia('(hover: none)').matches) return;

    const pointer = { x: window.innerWidth / 2, y: window.innerHeight / 2 };
    const trail = { x: pointer.x, y: pointer.y };
    let active = false;

    window.addEventListener('mousemove', (e) => {
        pointer.x = e.clientX;
        pointer.y = e.clientY;
        if (!active) {
            active = true;
            cursor.classList.add('is-active');
        }
    });

    window.addEventListener('mouseleave', () => {
        active = false;
        cursor.classList.remove('is-active');
    });

    document.querySelectorAll('a, button, .course-card, .teacher-card').forEach((el) => {
        el.addEventListener('mouseenter', () => cursor.classList.add('is-hover'));
        el.addEventListener('mouseleave', () => cursor.classList.remove('is-hover'));
    });

    const ease = 0.18;
    const tick = () => {
        trail.x += (pointer.x - trail.x) * ease;
        trail.y += (pointer.y - trail.y) * ease;
        cursor.style.transform = `translate(${trail.x}px, ${trail.y}px)`;
        requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
}

/* ------------------------------------------------------------------
 * 6. FAQ accordion
 * ------------------------------------------------------------------ */
function initAccordion() {
    document.querySelectorAll('.accordion-item .accordion-trigger').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const item = trigger.closest('.accordion-item');
            const wasOpen = item.classList.contains('open');
            item.parentElement
                .querySelectorAll('.accordion-item.open')
                .forEach((openItem) => openItem !== item && openItem.classList.remove('open'));
            item.classList.toggle('open', !wasOpen);
        });
    });
}

/* ------------------------------------------------------------------
 * 7. Animated counters + progress bars (stat cards, About page stats,
 * dashboard). Triggered on scroll-into-view rather than page load, so
 * they play at the moment the user actually sees them.
 * ------------------------------------------------------------------ */
function initCountersAndProgress() {
    const counters = document.querySelectorAll('[data-count]');
    const bars = document.querySelectorAll('.progress-fill[data-width]');

    const runCounter = (el) => {
        const target = parseInt(el.getAttribute('data-count'), 10) || 0;
        const suffix = el.getAttribute('data-suffix') || '';
        const counter = { value: 0 };
        anime({
            targets: counter,
            value: target,
            duration: 1200,
            easing: 'easeOutExpo',
            round: 1,
            update: () => {
                el.textContent = counter.value + suffix;
            },
        });
    };

    const runBar = (el) => {
        const width = el.getAttribute('data-width');
        anime({
            targets: el,
            width: ['0%', `${width}%`],
            duration: 1000,
            easing: 'easeOutQuint',
        });
    };

    if (!('IntersectionObserver' in window)) {
        counters.forEach(runCounter);
        bars.forEach(runBar);
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                if (entry.target.hasAttribute('data-count')) runCounter(entry.target);
                if (entry.target.classList.contains('progress-fill')) runBar(entry.target);
                observer.unobserve(entry.target);
            });
        },
        { threshold: 0.4 }
    );

    counters.forEach((el) => observer.observe(el));
    bars.forEach((el) => observer.observe(el));
}

/* ------------------------------------------------------------------
 * 8. Staggered grid reveal for any leftover [data-animate="stagger"]
 * containers that are already in view on load (kept for backward
 * compatibility with earlier markup; most grids now use
 * [data-reveal-group] instead, handled by initScrollReveals()).
 * ------------------------------------------------------------------ */
function playLegacyStaggerOnLoad() {
    document.querySelectorAll('[data-animate="stagger"]').forEach((grid) => {
        anime({
            targets: grid.children,
            opacity: [0, 1],
            translateY: [24, 0],
            duration: 600,
            delay: anime.stagger(80),
            easing: 'easeOutQuad',
        });
    });
}

/* ------------------------------------------------------------------
 * 9. Notification bell dropdown (dashboard topbar)
 * ------------------------------------------------------------------ */
function initNotifDropdown() {
    const btn = document.getElementById('notifBellBtn');
    const dropdown = document.getElementById('notifDropdown');
    if (!btn || !dropdown) return;

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        dropdown.classList.toggle('open');
    });

    document.addEventListener('click', (e) => {
        if (!dropdown.contains(e.target) && e.target !== btn) {
            dropdown.classList.remove('open');
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    playHeroWordReveal();
    playBaseEntrances();
    playLegacyStaggerOnLoad();
    initScrollReveals();
    initMoodTransitions();
    initCursorTrail();
    initAccordion();
    initCountersAndProgress();
    initNotifDropdown();

    document.body.classList.add('anime-ready');
});
