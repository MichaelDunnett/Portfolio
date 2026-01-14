(function () {
    const navToggle = document.querySelector('.nav-toggle');
    const siteNav = document.querySelector('.site-nav');

    if (navToggle && siteNav) {
        navToggle.addEventListener('click', () => {
            const isOpen = siteNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    const sections = Array.from(document.querySelectorAll('[data-section][id]'));
    const navLinks = Array.from(document.querySelectorAll('.nav-list a[href^="#"]'));

    const setActiveLink = (id) => {
        navLinks.forEach((link) => {
            link.classList.toggle('is-active', link.getAttribute('href') === `#${id}`);
        });
    };

    if (sections.length && navLinks.length) {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        setActiveLink(entry.target.id);
                    }
                });
            },
            { rootMargin: '-45% 0px -45%', threshold: 0.1 }
        );

        sections.forEach((section) => observer.observe(section));
    }

    document.querySelectorAll('[data-before-after]').forEach((component) => {
        const range = component.querySelector('.before-after-range');
        if (!range) {
            return;
        }
        range.addEventListener('input', () => {
            component.style.setProperty('--pos', `${range.value}%`);
        });
    });

    document.querySelectorAll('[data-accordion]').forEach((accordion) => {
        accordion.querySelectorAll('.accordion-trigger').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
                const panel = document.getElementById(trigger.getAttribute('aria-controls'));
                trigger.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                if (panel) {
                    panel.hidden = isExpanded;
                }
            });
        });
    });

    const contactForm = document.querySelector('[data-contact-form]');
    if (contactForm) {
        const status = contactForm.querySelector('.form-status');
        contactForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const name = contactForm.querySelector('[name="name"]');
            const email = contactForm.querySelector('[name="email"]');
            const message = contactForm.querySelector('[name="message"]');
            let valid = true;

            [name, email, message].forEach((field) => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });

            const emailValue = email.value.trim();
            const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue);
            if (!emailOk) {
                valid = false;
                email.classList.add('is-invalid');
            }

            if (!valid) {
                if (status) {
                    status.textContent = 'Please complete all required fields with a valid email.';
                }
                return;
            }

            if (status) {
                status.textContent = 'Thanks! Your message is ready to send. We will reply shortly.';
            }
            contactForm.reset();
        });
    }

    const testimonialGrid = document.querySelector('[data-testimonial-grid]');
    const prevButton = document.querySelector('[data-testimonial-prev]');
    const nextButton = document.querySelector('[data-testimonial-next]');

    if (testimonialGrid && prevButton && nextButton) {
        const cards = Array.from(testimonialGrid.querySelectorAll('.testimonial-card'));
        let index = 0;

        const updateCarousel = () => {
            const isMobile = window.matchMedia('(max-width: 768px)').matches;
            cards.forEach((card, i) => {
                card.classList.toggle('is-hidden', isMobile && i !== index);
            });
            prevButton.parentElement.style.display = isMobile ? 'flex' : 'none';
        };

        prevButton.addEventListener('click', () => {
            index = (index - 1 + cards.length) % cards.length;
            updateCarousel();
        });

        nextButton.addEventListener('click', () => {
            index = (index + 1) % cards.length;
            updateCarousel();
        });

        window.addEventListener('resize', updateCarousel);
        updateCarousel();
    }
})();
