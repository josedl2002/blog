// Mobile nav toggle - removido del navbar, manteniendo funcionalidad básica
// El carrusel del hero funciona con HTML/CSS, este script maneja accesibilidad básica

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar carrusel de hero - flechas y puntos
    initHeroCarousel();
    initPasswordToggle();
    initLocationMap();
    initCompanyToggle();
    initContactFormToggle();
});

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