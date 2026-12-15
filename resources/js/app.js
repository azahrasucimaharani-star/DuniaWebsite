const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

const setExpanded = (trigger, expanded) => {
    trigger.setAttribute('aria-expanded', String(expanded));
};

const initNavigation = () => {
    const menuToggle = document.querySelector('[data-menu-toggle]');
    const mobileMenu = document.querySelector('#mobile-menu');
    const serviceToggles = document.querySelectorAll('[data-services-toggle]');

    if (menuToggle && mobileMenu) {
        const focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
        const backgroundElements = [...document.querySelectorAll('main, footer, .section-dock, .whatsapp-float')];
        const closeMenu = () => {
            mobileMenu.hidden = true;
            setExpanded(menuToggle, false);
            menuToggle.setAttribute('aria-label', 'Buka menu navigasi');
            document.body.classList.remove('menu-open');
            backgroundElements.forEach((element) => element.removeAttribute('inert'));
        };

        menuToggle.addEventListener('click', () => {
            const willOpen = mobileMenu.hidden;
            mobileMenu.hidden = !willOpen;
            setExpanded(menuToggle, willOpen);
            menuToggle.setAttribute('aria-label', willOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi');
            document.body.classList.toggle('menu-open', willOpen);
            backgroundElements.forEach((element) => {
                if (willOpen) element.setAttribute('inert', '');
                else element.removeAttribute('inert');
            });

            if (willOpen) {
                mobileMenu.querySelector('a')?.focus();
            }
        });

        mobileMenu.querySelectorAll('a').forEach((link) => link.addEventListener('click', closeMenu));

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mobileMenu.hidden) {
                closeMenu();
                menuToggle.focus();
            }

            if (event.key === 'Tab' && !mobileMenu.hidden) {
                const focusableElements = [...mobileMenu.querySelectorAll(focusableSelector)];
                const firstElement = focusableElements[0];
                const lastElement = focusableElements.at(-1);

                if (event.shiftKey && document.activeElement === firstElement) {
                    event.preventDefault();
                    lastElement.focus();
                } else if (!event.shiftKey && document.activeElement === lastElement) {
                    event.preventDefault();
                    firstElement.focus();
                }
            }
        });
    }

    serviceToggles.forEach((servicesToggle) => {
        const servicesMenu = document.getElementById(servicesToggle.getAttribute('aria-controls'));
        if (!servicesMenu) return;

        const closeServices = () => {
            servicesMenu.hidden = true;
            setExpanded(servicesToggle, false);
        };

        servicesToggle.addEventListener('click', () => {
            const willOpen = servicesMenu.hidden;
            servicesMenu.hidden = !willOpen;
            setExpanded(servicesToggle, willOpen);
        });

        document.addEventListener('click', (event) => {
            if (!servicesToggle.parentElement.contains(event.target)) {
                closeServices();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !servicesMenu.hidden) {
                closeServices();
                servicesToggle.focus();
            }
        });
    });
};

const initReveals = () => {
    const revealElements = document.querySelectorAll('.reveal');

    if (prefersReducedMotion.matches || !('IntersectionObserver' in window)) {
        revealElements.forEach((element) => element.classList.add('is-visible'));
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px' });

    revealElements.forEach((element) => observer.observe(element));
};

const initAccordion = () => {
    document.querySelectorAll('[data-accordion]').forEach((accordion) => {
        accordion.querySelectorAll('.faq-trigger').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const panel = document.getElementById(trigger.getAttribute('aria-controls'));
                const isOpen = trigger.getAttribute('aria-expanded') === 'true';
                setExpanded(trigger, !isOpen);
                panel.hidden = isOpen;
            });
        });
    });
};

const initCarousel = () => {
    document.querySelectorAll('[data-carousel]').forEach((carousel) => {
        const cards = [...carousel.querySelectorAll('[data-carousel-card]')];
        const mobileCarousel = window.matchMedia('(max-width: 840px)');
        const previous = carousel.querySelector('[data-carousel-prev]');
        const next = carousel.querySelector('[data-carousel-next]');
        const currentLabel = carousel.querySelector('[data-carousel-current]');
        const announcer = carousel.querySelector('[data-carousel-announcer]');
        let current = Math.min(1, cards.length - 1);
        let pointerStart = null;

        const render = (announce = false) => {
            cards.forEach((card, index) => {
                let position = index - current;

                if (position > cards.length / 2) position -= cards.length;
                if (position < -cards.length / 2) position += cards.length;

                card.dataset.position = String(Math.max(-2, Math.min(2, position)));
                const isHidden = !mobileCarousel.matches && index !== current;
                card.setAttribute('aria-hidden', String(isHidden));
                card.querySelectorAll('a, button').forEach((control) => {
                    if (isHidden) {
                        control.setAttribute('tabindex', '-1');
                    } else {
                        control.removeAttribute('tabindex');
                    }
                });
            });

            currentLabel.textContent = String(current + 1).padStart(2, '0');

            if (announce) {
                announcer.textContent = `Layanan ${current + 1} dari ${cards.length}: ${cards[current].querySelector('h3').textContent}`;
            }
        };

        const move = (direction) => {
            current = (current + direction + cards.length) % cards.length;
            render(true);
        };

        previous?.addEventListener('click', () => move(-1));
        next?.addEventListener('click', () => move(1));

        carousel.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                move(-1);
            }
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                move(1);
            }
        });

        carousel.addEventListener('pointerdown', (event) => {
            pointerStart = event.clientX;
        });

        carousel.addEventListener('pointerup', (event) => {
            if (pointerStart === null) return;
            const distance = event.clientX - pointerStart;
            if (Math.abs(distance) > 45) move(distance > 0 ? -1 : 1);
            pointerStart = null;
        });

        render();
    });
};

const initCounters = () => {
    const counters = document.querySelectorAll('[data-counter]');

    const animate = (element) => {
        const original = element.dataset.counter;
        const target = Number.parseInt(original, 10);

        if (Number.isNaN(target) || prefersReducedMotion.matches) {
            element.textContent = original;
            return;
        }

        const suffix = original.replace(String(target), '');
        const startTime = performance.now();
        const duration = 900;

        const tick = (now) => {
            const progress = Math.min((now - startTime) / duration, 1);
            const eased = 1 - ((1 - progress) ** 3);
            element.textContent = `${Math.round(target * eased)}${suffix}`;

            if (progress < 1) requestAnimationFrame(tick);
        };

        requestAnimationFrame(tick);
    };

    if (!('IntersectionObserver' in window)) {
        counters.forEach(animate);
        return;
    }

    const observer = new IntersectionObserver((entries, currentObserver) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                animate(entry.target);
                currentObserver.unobserve(entry.target);
            }
        });
    }, { threshold: 0.6 });

    counters.forEach((counter) => observer.observe(counter));
};

const initTimeline = () => {
    const timeline = document.querySelector('[data-timeline]');
    if (!timeline) return;

    const update = () => {
        const rectangle = timeline.getBoundingClientRect();
        const viewportPoint = window.innerHeight * 0.72;
        const progress = Math.max(0, Math.min(1, (viewportPoint - rectangle.top) / rectangle.height));
        timeline.style.setProperty('--timeline-progress', String(progress));
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
};

const initParallax = () => {
    const scene = document.querySelector('[data-parallax-scene]');
    if (!scene || prefersReducedMotion.matches) return;

    let frame = null;
    const update = () => {
        const offset = Math.max(-1, Math.min(1, scene.getBoundingClientRect().top / window.innerHeight));
        scene.querySelectorAll('[data-parallax-layer]').forEach((layer) => {
            const speed = Number.parseFloat(layer.dataset.parallaxLayer);
            layer.style.transform = `translate3d(0, ${offset * speed * 80}px, 0) rotate(${layer.classList.contains('aurora--one') ? -9 : 18}deg)`;
        });
        frame = null;
    };

    window.addEventListener('scroll', () => {
        if (frame === null) frame = requestAnimationFrame(update);
    }, { passive: true });
};

const initContentFilters = () => {
    document.querySelectorAll('[data-filter-collection]').forEach((collection) => {
        const section = collection.closest('section');
        const buttons = section?.querySelectorAll('[data-filter-button]') ?? [];
        const items = collection.querySelectorAll('[data-filter-item]');

        buttons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.classList.contains('is-active')));
            button.addEventListener('click', () => {
                buttons.forEach((item) => {
                    const isActive = item === button;
                    item.classList.toggle('is-active', isActive);
                    item.setAttribute('aria-pressed', String(isActive));
                });
                items.forEach((item) => {
                    item.hidden = button.dataset.filterButton !== 'all' && item.dataset.filterItem !== button.dataset.filterButton;
                });
            });
        });
    });
};

const initVisibilityMotion = () => {
    const updateMotionState = () => {
        document.documentElement.classList.toggle('animations-paused', document.hidden);
    };

    document.addEventListener('visibilitychange', updateMotionState);
    updateMotionState();
};

const initHomeHero = () => {
    const hero = document.querySelector('[data-home-hero]');
    const header = document.querySelector('[data-home-header]');
    const pageEffects = document.querySelector('.home-page-effects');
    const footer = document.querySelector('footer');

    if (!hero || !header) return;

    const updateHeader = () => {
        header.classList.toggle('is-past-hero', hero.getBoundingClientRect().bottom <= 90);
        if (pageEffects && footer) {
            pageEffects.classList.toggle('is-hidden', footer.getBoundingClientRect().top <= window.innerHeight);
        }
    };

    updateHeader();
    window.addEventListener('scroll', updateHeader, { passive: true });

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
            header.classList.toggle('is-past-hero', !entry.isIntersecting && entry.boundingClientRect.bottom < 0);
        }, { rootMargin: '-90px 0px 0px' });

        observer.observe(hero);
    }

};

const initFormFeedback = () => {
    const feedback = document.querySelector('[data-form-feedback]');

    if (!feedback) return;

    feedback.focus({ preventScroll: true });
    feedback.scrollIntoView({ behavior: prefersReducedMotion.matches ? 'auto' : 'smooth', block: 'center' });
};

const initAdminForms = () => {
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });

    const source = document.querySelector('[data-slug-source]');
    const target = document.querySelector('[data-slug-target]');
    if (source && target) {
        let manuallyEdited = target.value.length > 0;
        target.addEventListener('input', () => { manuallyEdited = target.value.length > 0; });
        source.addEventListener('input', () => {
            if (manuallyEdited) return;
            target.value = source.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
        });
    }

    document.querySelectorAll('[data-image-field]').forEach((field) => {
        const input = field.querySelector('[data-image-input]');
        const preview = field.querySelector('[data-image-preview]');
        const previewImage = field.querySelector('[data-image-preview-target]');

        input?.addEventListener('change', () => {
            const [file] = input.files;
            if (!file) return;

            previewImage.src = URL.createObjectURL(file);
            preview.hidden = false;
        });
    });
};

initNavigation();
initReveals();
initAccordion();
initCarousel();
initCounters();
initTimeline();
initParallax();
initContentFilters();
initVisibilityMotion();
initHomeHero();
initFormFeedback();
initAdminForms();
