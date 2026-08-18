// Scripts públicos del sitio: menú móvil, carrusel, blog reactivo y newsletter.

document.addEventListener('DOMContentLoaded', function() {
    initMobileNav();
    // Inicializar carrusel de hero - flechas y puntos
    initHeroCarousel();
    initPasswordToggle();
    initLocationMap();
    initHomeNewsCarousel();
    initNewsletter();
});

function initMobileNav() {
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('mainNav');
    if (!toggle || !menu) return;

    const setOpen = function(open) {
        menu.classList.toggle('active', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    };

    toggle.addEventListener('click', function() {
        setOpen(!menu.classList.contains('active'));
    });

    menu.addEventListener('click', function(event) {
        if (event.target.closest('a')) setOpen(false);
    });

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') setOpen(false);
    });

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) setOpen(false);
    });
}

function initLocationMap() {
    if (!document.getElementById('map')) return;

    import('./location-map.js');
}

function initPasswordToggle() {
    document.querySelectorAll('[data-password-toggle]').forEach(function(button) {
        const input = document.querySelector(button.getAttribute('data-password-toggle'));
        if (!input) return;

        const eyeOpen = button.querySelector('.eye-open');
        const eyeOff = button.querySelector('.eye-off');

        button.addEventListener('click', function() {
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            eyeOpen.classList.toggle('hidden', !isPassword);
            eyeOff.classList.toggle('hidden', isPassword);

            button.setAttribute('aria-pressed', String(isPassword));
            button.setAttribute('aria-label', isPassword ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    });
}

function initHeroCarousel() {
    const container = document.querySelector('.hero-carousel');
    if (!container) return;
    
    const slides = container.querySelectorAll('.hero-carousel-slide');
    const dots = container.querySelectorAll('.hero-carousel-dots .dot');
    const prevBtn = container.querySelector('.prev');
    const nextBtn = container.querySelector('.next');
    
    if (!slides.length || !dots.length || !prevBtn || !nextBtn) return;
    
    let currentSlide = 0;
    const totalSlides = slides.length;
    const autoDelay = 3000;
    let autoTimer = null;

    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.toggle('active', i === index);
        });

        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    }

    function nextSlide() {
        currentSlide = currentSlide === totalSlides - 1 ? 0 : currentSlide + 1;
        showSlide(currentSlide);
    }

    function startAuto() {
        stopAuto();
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        autoTimer = setInterval(nextSlide, autoDelay);
    }

    function stopAuto() {
        if (autoTimer) {
            clearInterval(autoTimer);
            autoTimer = null;
        }
    }
    
    // Event listeners para flechas
    prevBtn.addEventListener('click', function() {
        currentSlide = currentSlide === 0 ? totalSlides - 1 : currentSlide - 1;
        showSlide(currentSlide);
        startAuto();
    });
    
    nextBtn.addEventListener('click', function() {
        currentSlide = currentSlide === totalSlides - 1 ? 0 : currentSlide + 1;
        showSlide(currentSlide);
        startAuto();
    });
    
    // Event listeners para puntos
    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            currentSlide = index;
            showSlide(currentSlide);
            startAuto();
        });
    });

    // Pausar el auto-avance mientras el usuario interactúa con el carrusel
    container.addEventListener('mouseenter', stopAuto);
    container.addEventListener('mouseleave', startAuto);
    container.addEventListener('touchstart', stopAuto, { passive: true });
    container.addEventListener('touchend', startAuto, { passive: true });
    
    // Inicializar mostrando el primer slide
    showSlide(0);
    startAuto();
}

// Paginación y filtro reactivos del blog (sin recargar la página)
function initReactiveBlog() {
    const container = document.getElementById('blog-posts');
    if (!container) return;

    let isLoading = false;

    // Delegación de eventos: funciona también tras reemplazar el contenido
    container.addEventListener('click', function(event) {
        const link = event.target.closest('.pagination-wrapper a, .category-pill');
        if (!link) return;

        const href = link.getAttribute('href');
        if (!href) return;

        // Solo enlaces del mismo origen (absolutos o relativos)
        const url = new URL(href, window.location.origin);
        if (url.origin !== window.location.origin) return;

        event.preventDefault();
        if (isLoading) return;

        loadBlog(url.href);
    });

    // Navegación con botones atrás/adelante del navegador
    window.addEventListener('popstate', function() {
        loadBlog(window.location.href, { replace: true });
    });

    function loadBlog(url, options) {
        isLoading = true;
        container.classList.add('is-loading');
        container.setAttribute('aria-busy', 'true');

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html'
            }
        })
            .then(function(response) {
                if (!response.ok) throw new Error('Error al cargar');
                return response.text();
            })
            .then(function(html) {
                container.innerHTML = html;
                if (options && options.replace) {
                    window.history.replaceState({}, '', url);
                } else {
                    window.history.pushState({}, '', url);
                }
            })
            .catch(function() {
                // Fallback: navegación normal
                window.location.href = url;
            })
            .finally(function() {
                isLoading = false;
                container.classList.remove('is-loading');
                container.removeAttribute('aria-busy');
            });
    }
}

// Carrusel de noticias del home (scroll-snap con flechas y puntos)
function initHomeNewsCarousel() {
    const carousel = document.getElementById('homeNews');
    if (!carousel) return;

    const track = carousel.querySelector('.home-news-slides');
    const prev = carousel.querySelector('[data-news-prev]');
    const next = carousel.querySelector('[data-news-next]');
    const dots = carousel.querySelectorAll('[data-news-dot]');
    if (!track) return;

    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const slides = Array.from(track.querySelectorAll('.home-news-slide'));

    // Posición exacta en la que queda el borde izquierdo de cada tarjeta,
    // contando el padding y el gap del riel (evita el rebote del penúltimo).
    const slideLeft = function(slide) {
        return slide.getBoundingClientRect().left - track.getBoundingClientRect().left + track.scrollLeft;
    };

    const maxScroll = function() {
        return track.scrollWidth - track.clientWidth;
    };

    const currentIndex = function() {
        const scroll = track.scrollLeft;
        let closest = 0;
        let distance = Infinity;
        slides.forEach(function(slide, index) {
            const d = Math.abs(slideLeft(slide) - scroll);
            if (d < distance) {
                distance = d;
                closest = index;
            }
        });
        return closest;
    };

    const scrollTo = function(index) {
        if (slides.length === 0) return;
        const target = Math.max(0, Math.min(index, slides.length - 1));
        const destination = Math.min(slideLeft(slides[target]), maxScroll());
        track.scrollTo({ left: destination, behavior: reducedMotion ? 'auto' : 'smooth' });
        updateDots();
    };

    const updateControls = function() {
        const atStart = track.scrollLeft <= 0;
        const atEnd = track.scrollLeft >= maxScroll() - 1;

        if (prev) prev.disabled = atStart;
        if (next) next.disabled = atEnd;
        updateDots();
    };

    const updateDots = function() {
        const index = currentIndex();
        dots.forEach(function(dot, i) {
            dot.classList.toggle('active', i === index);
        });
    };

    if (prev) prev.addEventListener('click', function() { scrollTo(currentIndex() - 1); });
    if (next) next.addEventListener('click', function() { scrollTo(currentIndex() + 1); });

    dots.forEach(function(dot, index) {
        dot.addEventListener('click', function() { scrollTo(index); });
    });

    track.addEventListener('scroll', updateControls, { passive: true });
    window.addEventListener('resize', updateControls);

    if (maxScroll() <= 0 && prev) prev.disabled = true;
    if (next && maxScroll() <= 0) next.disabled = true;
}

// Suscripción al newsletter (AJAX, sin recargar)
function initNewsletter() {
    document.querySelectorAll('.newsletter-form').forEach(function(form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();

            const feedback = form.parentElement.querySelector('.newsletter-feedback');
            const button = form.querySelector('button[type="submit"]');
            const csrfToken = form.querySelector('input[name="_token"]');

            if (feedback) {
                feedback.textContent = '';
                feedback.className = 'newsletter-feedback';
            }

            if (button) {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
            }

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                body: new FormData(form),
            })
                .then(function(response) {
                    return response.json().then(function(data) {
                        return { ok: response.ok, data: data };
                    });
                })
                .then(function(result) {
                    const message = result.ok
                        ? result.data.message
                        : (result.data.errors && result.data.errors.email)
                            ? result.data.errors.email[0]
                            : 'No se pudo completar la suscripción. Inténtalo de nuevo.';

                    if (feedback) {
                        feedback.textContent = message;
                        feedback.className = 'newsletter-feedback ' + (result.ok ? 'is-success' : 'is-error');
                    }

                    if (result.ok) {
                        form.reset();
                    }
                })
                .catch(function() {
                    if (feedback) {
                        feedback.textContent = 'Ocurrió un error. Inténtalo de nuevo en unos minutos.';
                        feedback.className = 'newsletter-feedback is-error';
                    }
                })
                .finally(function() {
                    if (button) {
                        button.disabled = false;
                        button.removeAttribute('aria-busy');
                    }
                });
        });
    });
}