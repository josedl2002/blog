// Mobile nav toggle - removido del navbar, manteniendo funcionalidad básica
// El carrusel del hero funciona con HTML/CSS, este script maneja accesibilidad básica

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar carrusel de hero - flechas y puntos
    initHeroCarousel();
});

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