import $ from 'jquery';
import 'jquery-validation';
import { brandSwal } from './sweetalert.js';

window.$ = window.jQuery = $;
// Scripts públicos del sitio: menú móvil, carrusel, blog reactivo y newsletter.

document.addEventListener('DOMContentLoaded', function() {
    initMobileNav();
    // Inicializar carrusel de hero - flechas y puntos
    initHeroCarousel();
    initPasswordToggle();
    initLocationMap();
    initCompanyToggle();
    initContactFormToggle();
    initContactValidation();
    initHomeNewsCarousel();
    initNewsletter();
    initScrollReveal();
    initBackToTop();

    if (document.getElementById('contacto-success-flag')) {
        showContactSuccess();
    }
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

function initContactValidation() {
    const $form = $('#contacto-form');
    if (!$form.length) return;

    $form.validate({
        rules: {
            nombre: {
                required: true,
                minlength: 2,
                maxlength: 100
            },
            apellido: {
                required: true,
                minlength: 2,
                maxlength: 100
            },
            telefono: {
                required: true,
                minlength: 7,
                maxlength: 20
            },
            correo: {
                required: true,
                email: true,
                maxlength: 150
            },
            nombres_empresa: {
                required: function() {
                    return $('#toggle-empresa').is(':checked');
                },
                minlength: 2,
                maxlength: 150
            }
        },
        messages: {
            nombre: {
                required: 'Por favor, ingresa tu nombre.',
                minlength: 'El nombre debe tener al menos 2 caracteres.'
            },
            apellido: {
                required: 'Por favor, ingresa tu apellido.',
                minlength: 'El apellido debe tener al menos 2 caracteres.'
            },
            telefono: {
                required: 'Por favor, ingresa tu número de teléfono.',
                minlength: 'El teléfono debe tener al menos 7 dígitos.'
            },
            correo: {
                required: 'Por favor, ingresa tu correo electrónico.',
                email: 'Por favor, introduce un correo electrónico válido.'
            },
            nombres_empresa: {
                required: 'Por favor, ingresa el nombre de la empresa.',
                minlength: 'El nombre de la empresa debe tener al menos 2 caracteres.'
            }
        },
        errorElement: 'p',
        errorClass: 'text-xs text-rose-500 font-medium mt-1',
        highlight: function(element) {
            $(element).addClass('border-rose-400 focus:border-rose-500 focus:ring-rose-200')
                      .removeClass('border-slate-200 focus:border-[#353994] focus:ring-[#353994]/20');
        },
        unhighlight: function(element) {
            $(element).removeClass('border-rose-400 focus:border-rose-500 focus:ring-rose-200')
                      .addClass('border-slate-200 focus:border-[#353994] focus:ring-[#353994]/20');
        },
        errorPlacement: function(error, element) {
            error.insertAfter(element);
        },
        submitHandler: function(form) {
            showContactOverlay();
            form.submit();
        }
    });

    $('#toggle-empresa').on('change', function() {
        if (!this.checked) {
            const $empresaInput = $('#nombre_empresa');
            $empresaInput.removeClass('border-rose-400 focus:border-rose-500 focus:ring-rose-200')
                         .addClass('border-slate-200 focus:border-[#353994] focus:ring-[#353994]/20');
            $empresaInput.next('p.text-rose-500').remove();
        }
    });
}

function showContactOverlay() {
    const overlay = document.getElementById('contacto-overlay');
    if (!overlay) return;

    overlay.classList.remove('hidden');
    overlay.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function showContactSuccess() {
    brandSwal.fire({
        icon: 'success',
        title: '¡Gracias por tu interés!',
        text: 'Te hemos enviado un correo con más información sobre la Fundación Getsemaní.',
        confirmButtonText: 'Aceptar'
    });
}

function initContactFormToggle() {
    const toggleBtn = document.getElementById('contact-toggle-btn');
    const formWrapper = document.getElementById('contact-form-wrapper');
    if (!toggleBtn || !formWrapper) return;

    toggleBtn.addEventListener('click', function() {
        toggleBtn.classList.add('opacity-0', 'scale-95', 'pointer-events-none');

        setTimeout(function() {
            toggleBtn.remove();
            formWrapper.classList.remove('grid-rows-[0fr]', 'opacity-0', '-translate-y-2');
            formWrapper.classList.add('grid-rows-[1fr]', 'opacity-100', 'translate-y-0');

            const firstInput = formWrapper.querySelector('input[name="nombre"]');
            if (firstInput) setTimeout(() => firstInput.focus(), 250);
        }, 150);
    });
}

function initCompanyToggle() {
    const toggle = document.getElementById('toggle-empresa');
    const container = document.getElementById('empresa-field-container');
    const input = document.getElementById('nombre_empresa');
    if (!toggle || !container) return;

    function updateState() {
        if (toggle.checked) {
            container.classList.remove('grid-rows-[0fr]', 'opacity-0', '-translate-y-1');
            container.classList.add('grid-rows-[1fr]', 'opacity-100', 'translate-y-0');
            if (input) {
                input.required = true;
                setTimeout(() => input.focus(), 250);
            }
        } else {
            container.classList.remove('grid-rows-[1fr]', 'opacity-100', 'translate-y-0');
            container.classList.add('grid-rows-[0fr]', 'opacity-0', '-translate-y-1');
            if (input) {
                input.required = false;
                input.value = '';
            }
        }
    }

    toggle.addEventListener('change', updateState);
}

/*function initMobileNav() {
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
}*/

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

// Revelado de secciones al hacer scroll (sin librerías)
function initScrollReveal() {
    const els = document.querySelectorAll('.reveal-up');
    if (!els.length) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduceMotion || !('IntersectionObserver' in window)) {
        els.forEach(function(el) { el.classList.add('is-visible'); });
        return;
    }

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    els.forEach(function(el) { observer.observe(el); });
}

// Botón "volver arriba" + sombra del header al hacer scroll
function initBackToTop() {
    const btn = document.querySelector('.back-to-top');
    if (!btn) return;

    const onScroll = function() {
        const y = window.scrollY || document.documentElement.scrollTop;
        btn.classList.toggle('is-visible', y > 500);
        const header = document.querySelector('.site-header');
        if (header) header.classList.toggle('is-scrolled', y > 10);
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    btn.addEventListener('click', function() {
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    });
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