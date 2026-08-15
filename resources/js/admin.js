// Utilidades del panel de administración
document.addEventListener('DOMContentLoaded', function () {
    initCoverPreview();
    initGalleryPreview();
    initExcerptCounter();
    initSlugPreview();
    initAlerts();
});

// Previsualización en vivo de la imagen de portada
function initCoverPreview() {
    const input = document.getElementById('cover_image');
    const preview = document.getElementById('cover-preview');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        preview.innerHTML = '';
        const file = input.files && input.files[0];
        if (!file) return;

        const img = document.createElement('img');
        img.className = 'h-40 w-full max-w-sm rounded-lg object-cover';
        img.alt = 'Vista previa de la portada';
        img.src = URL.createObjectURL(file);

        const caption = document.createElement('p');
        caption.className = 'mt-1 text-xs font-semibold text-emerald-600';
        caption.textContent = 'Nueva portada:';

        preview.appendChild(caption);
        preview.appendChild(img);
        preview.classList.remove('hidden');
    });
}

// Previsualización en vivo de la galería
function initGalleryPreview() {
    const input = document.getElementById('gallery');
    const preview = document.getElementById('gallery-preview');
    if (!input || !preview) return;

    input.addEventListener('change', function () {
        preview.innerHTML = '';
        Array.from(input.files).forEach(function (file) {
            const img = document.createElement('img');
            img.className = 'h-24 w-full object-cover';
            img.alt = 'Vista previa de la galería';
            img.src = URL.createObjectURL(file);

            const wrap = document.createElement('div');
            wrap.className = 'overflow-hidden rounded-lg border border-slate-200';
            wrap.appendChild(img);
            preview.appendChild(wrap);
        });

        if (input.files.length) {
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
    });
}

// Contador de caracteres del extracto
function initExcerptCounter() {
    const input = document.getElementById('excerpt');
    const counter = document.getElementById('excerpt-count');
    if (!input || !counter) return;

    const update = function () {
        counter.textContent = input.value.length + '/255';
    };

    input.addEventListener('input', update);
    update();
}

// Previsualización del slug a partir del título
function initSlugPreview() {
    const title = document.getElementById('title');
    const target = document.getElementById('slug-preview');
    const hint = document.getElementById('slug-hint');
    if (!title || !target) return;

    title.addEventListener('input', function () {
        const slug = slugify(title.value);
        if (slug) {
            target.textContent = '/' + slug;
            target.classList.remove('hidden');
            if (hint) hint.classList.add('hidden');
        } else {
            target.classList.add('hidden');
            if (hint) hint.classList.remove('hidden');
        }
    });
}

function slugify(text) {
    return text
        .toLowerCase()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/[^a-z0-9\s-]/g, '')
        .trim()
        .replace(/[\s-]+/g, '-');
}

// Cierre de alertas (manual + auto-ocultado)
function initAlerts() {
    document.querySelectorAll('.admin-alert-close').forEach(function (button) {
        button.addEventListener('click', function () {
            const alert = button.closest('.admin-alert');
            if (alert) alert.remove();
        });
    });

    document.querySelectorAll('.admin-alert').forEach(function (alert) {
        setTimeout(function () {
            if (alert.isConnected) alert.remove();
        }, 5000);
    });
}
