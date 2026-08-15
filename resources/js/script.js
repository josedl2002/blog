// Mobile nav toggle - removido del navbar, manteniendo funcionalidad básica
// El carrusel del hero funciona con HTML/CSS, este script maneja accesibilidad básica

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar carrusel de hero - flechas y puntos
    initHeroCarousel();
    initPasswordToggle();
});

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
    
    function showSlide(index) {
        // Ocultar todas las slides
        slides.forEach(slide => {
            slide.style.display = 'none';
        });
        
        // Mostrar slide actual
        slides[index].style.display = 'block';
        
        // Actualizar puntos activos
        dots.forEach((dot, i) => {
            dot.classList.toggle('active', i === index);
        });
    }
    
    // Event listeners para flechas
    prevBtn.addEventListener('click', function() {
        currentSlide = currentSlide === 0 ? totalSlides - 1 : currentSlide - 1;
        showSlide(currentSlide);
    });
    
    nextBtn.addEventListener('click', function() {
        currentSlide = currentSlide === totalSlides - 1 ? 0 : currentSlide + 1;
        showSlide(currentSlide);
    });
    
    // Event listeners para puntos
    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            currentSlide = index;
            showSlide(currentSlide);
        });
    });
    
    // Inicializar mostrando el primer slide
    showSlide(0);
}