// Utilidades del panel de administración
document.addEventListener('DOMContentLoaded', function () {
    initCoverPreview();
    initGalleryPreview();
    initExcerptCounter();
    initSlugPreview();
    initAlerts();
    initAdminPosts();
    initAdminContactos();
    initSidebar();
});

// Sidebar responsive (off-canvas en móvil, fija en md+)
function initSidebar() {
    const toggle = document.getElementById('adminSidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const backdrop = document.getElementById('adminSidebarBackdrop');
    const closeBtn = document.getElementById('adminSidebarClose');
    if (!toggle || !sidebar || !backdrop) return;

    const isMobile = function () {
        return window.innerWidth < 768;
    };

    const setOpen = function (open) {
        sidebar.classList.toggle('translate-x-0', open);
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebar.setAttribute('aria-hidden', (!open && isMobile()) ? 'true' : 'false');
        sidebar.toggleAttribute('inert', !open && isMobile());
        backdrop.classList.toggle('opacity-100', open);
        backdrop.classList.toggle('pointer-events-auto', open);
        backdrop.classList.toggle('opacity-0', !open);
        backdrop.classList.toggle('pointer-events-none', !open);
        document.body.classList.toggle('overflow-hidden', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        toggle.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');

        if (open && closeBtn) {
            closeBtn.focus();
        } else if (!open) {
            toggle.focus();
        }
    };

    sidebar.setAttribute('aria-hidden', isMobile() ? 'true' : 'false');
    sidebar.toggleAttribute('inert', isMobile());

    toggle.addEventListener('click', function () {
        setOpen(!sidebar.classList.contains('translate-x-0'));
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            setOpen(false);
        });
    }

    backdrop.addEventListener('click', function () {
        setOpen(false);
    });

    sidebar.addEventListener('click', function (event) {
        if (event.target.closest('a')) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) {
            setOpen(false);
        }
    });
}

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

// Listado de posts reactivo (sin recargar la página)
function initAdminPosts() {
    const container = document.getElementById('posts-listing');
    if (!container) return;

    // Delegación en document: sobrevive a los re-render del listado
    document.addEventListener('submit', function (event) {
        const form = event.target.closest('.js-admin-filter');
        if (form) {
            event.preventDefault();
            applyFilter(form);
            return;
        }

        const mutation = event.target.closest('.js-admin-toggle, .js-admin-delete');
        if (mutation) {
            event.preventDefault();
            handleMutation(mutation);
        }
    });

    document.addEventListener('change', function (event) {
        const select = event.target.closest('.js-admin-auto-apply');
        if (!select) return;

        const form = select.closest('.js-admin-filter');
        if (!form) return;

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            applyFilter(form);
        }
    });

    document.addEventListener('click', function (event) {
        const link = event.target.closest('#posts-listing .pagination-wrapper a');
        if (!link) return;

        const url = new URL(link.getAttribute('href'), window.location.origin);
        if (url.origin !== window.location.origin) return;

        event.preventDefault();
        loadListing(url.href, { replace: true });
    });

    window.addEventListener('popstate', function () {
        loadListing(window.location.href, { replace: true });
    });

    function applyFilter(form) {
        const url = new URL(form.action || window.location.href);

        new FormData(form).forEach(function (value, key) {
            if (value) {
                url.searchParams.set(key, value);
            } else {
                url.searchParams.delete(key);
            }
        });

        url.searchParams.delete('page');
        loadListing(url.href, { push: true });
    }

    function handleMutation(form) {
        if (form.classList.contains('js-admin-delete')) {
            const button = form.querySelector('[data-confirm]');
            const message = button
                ? button.dataset.confirm
                : '¿Eliminar este elemento? Esta acción no se puede deshacer.';
            if (!window.confirm(message)) return;
        }

        const url = new URL(form.action);
        new URL(window.location.href).searchParams.forEach(function (value, key) {
            if (!url.searchParams.has(key)) {
                url.searchParams.set(key, value);
            }
        });

        const button = form.querySelector('button[type="submit"]');
        const originalHtml = button ? button.innerHTML : '';
        const originalDisabled = button ? button.disabled : false;
        if (button) { button.disabled = true; button.setAttribute('aria-busy', 'true'); }

        setLoading(true);

        fetch(url.href, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: new FormData(form),
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Error de servidor');
                return response.json();
            })
            .then(function (data) {
                showToast(data.flash || 'Cambios guardados.', 'success');
                swapListing(data.html);

                if (data.current_page && data.last_page && data.current_page > data.last_page) {
                    const urlWithoutPage = new URL(window.location.href);
                    urlWithoutPage.searchParams.delete('page');
                    window.history.replaceState({}, '', urlWithoutPage.href);
                    loadListing(urlWithoutPage.href, { replace: true });
                }
            })
            .catch(function () {
                showToast('No se pudo completar la acción. Recarga la página.', 'error');
            })
            .finally(function () {
                setLoading(false);
                if (button) {
                    button.disabled = originalDisabled;
                    button.removeAttribute('aria-busy');
                    button.innerHTML = originalHtml;
                }
            });
    }

    function loadListing(url, options) {
        setLoading(true);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Error de servidor');
                return response.text();
            })
            .then(function (html) {
                swapListing(html);
                if (options && options.replace) {
                    window.history.replaceState({}, '', url);
                } else {
                    window.history.pushState({}, '', url);
                }
            })
            .catch(function () {
                window.location.href = url;
            })
            .finally(function () {
                setLoading(false);
            });
    }

    function setLoading(loading) {
        container.classList.toggle('is-loading', loading);
        container.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    function swapListing(html) {
        container.innerHTML = html;
        container.removeAttribute('aria-busy');
        initAlerts();

        const heading = container.querySelector('#posts-listing-heading');
        if (heading) heading.focus();
    }
}

// Toasts del panel (evitan el layout shift de las alertas inline)
function showToast(message, type) {
    const region = document.getElementById('admin-toasts');
    if (!region) return;

    const toast = document.createElement('div');
    toast.className = 'admin-toast' + (type === 'error' ? ' admin-toast--error' : ' admin-toast--success');
    toast.setAttribute('role', 'status');

    const text = document.createElement('span');
    text.textContent = message;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'admin-toast-close';
    close.setAttribute('aria-label', 'Cerrar notificación');
    close.innerHTML = '<svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';
    close.addEventListener('click', function () {
        removeToast(toast);
    });

    toast.appendChild(text);
    toast.appendChild(close);

    region.appendChild(toast);
    setTimeout(function () {
        removeToast(toast);
    }, 4000);
}

function removeToast(toast) {
    if (!toast.isConnected) return;

    toast.classList.add('is-leaving');
    toast.addEventListener('animationend', function () {
        toast.remove();
    }, { once: true });

    setTimeout(function () {
        if (toast.isConnected) toast.remove();
    }, 250);
}

// Listado de contactos reactivo (sin recargar la página)
function initAdminContactos() {
    const container = document.getElementById('contactos-listing');
    if (!container) return;

    // Delegación en document: sobrevive a los re-render del listado
    document.addEventListener('submit', function (event) {
        const form = event.target.closest('.js-admin-filter');
        if (form && container.contains(form)) {
            event.preventDefault();
            applyContactosFilter(form);
            return;
        }

        const mutation = event.target.closest('.js-admin-toggle-leido, .js-admin-delete');
        if (mutation && container.contains(mutation)) {
            event.preventDefault();
            handleContactosMutation(mutation);
        }
    });

    document.addEventListener('change', function (event) {
        const select = event.target.closest('.js-admin-auto-apply');
        if (!select) return;

        const form = select.closest('.js-admin-filter');
        if (!form || !container.contains(form)) return;

        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            applyContactosFilter(form);
        }
    });

    document.addEventListener('click', function (event) {
        const link = event.target.closest('#contactos-listing .pagination-wrapper a');
        if (!link) return;

        const url = new URL(link.getAttribute('href'), window.location.origin);
        if (url.origin !== window.location.origin) return;

        event.preventDefault();
        loadContactosListing(url.href, { replace: true });
    });

    // Modal de detalle
    document.addEventListener('click', function (event) {
        const btn = event.target.closest('.js-view-contacto');
        if (btn) {
            event.preventDefault();
            openContactoModal(btn.dataset);
        }
    });

    document.addEventListener('click', function (event) {
        if (event.target.closest('#contacto-modal-close, #contacto-modal-close-btn')) {
            closeContactoModal();
        }
    });

    // Cerrar modal con Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeContactoModal();
        }
    });

    // Cerrar modal al hacer click en el backdrop
    document.addEventListener('click', function (event) {
        const modal = document.getElementById('contacto-modal');
        if (event.target === modal) {
            closeContactoModal();
        }
    });

    window.addEventListener('popstate', function () {
        loadContactosListing(window.location.href, { replace: true });
    });

    function applyContactosFilter(form) {
        const url = new URL(form.action || window.location.href);

        new FormData(form).forEach(function (value, key) {
            if (value) {
                url.searchParams.set(key, value);
            } else {
                url.searchParams.delete(key);
            }
        });

        url.searchParams.delete('page');
        loadContactosListing(url.href, { push: true });
    }

    function handleContactosMutation(form) {
        if (form.classList.contains('js-admin-delete')) {
            const button = form.querySelector('[data-confirm]');
            const message = button
                ? button.dataset.confirm
                : '¿Eliminar este contacto? Esta acción no se puede deshacer.';
            if (!window.confirm(message)) return;
        }

        const url = new URL(form.action);
        new URL(window.location.href).searchParams.forEach(function (value, key) {
            if (!url.searchParams.has(key)) {
                url.searchParams.set(key, value);
            }
        });

        const button = form.querySelector('button[type="submit"]');
        const originalHtml = button ? button.innerHTML : '';
        const originalDisabled = button ? button.disabled : false;
        if (button) { button.disabled = true; button.setAttribute('aria-busy', 'true'); }

        setContactosLoading(true);

        fetch(url.href, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: new FormData(form),
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Error de servidor');
                return response.json();
            })
            .then(function (data) {
                showToast(data.message || 'Cambios guardados.', 'success');
                swapContactosListing(data.html);
            })
            .catch(function () {
                showToast('No se pudo completar la acción. Recarga la página.', 'error');
            })
            .finally(function () {
                setContactosLoading(false);
                if (button) {
                    button.disabled = originalDisabled;
                    button.removeAttribute('aria-busy');
                    button.innerHTML = originalHtml;
                }
            });
    }

    function loadContactosListing(url, options) {
        setContactosLoading(true);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'text/html',
            },
        })
            .then(function (response) {
                if (!response.ok) throw new Error('Error de servidor');
                return response.text();
            })
            .then(function (html) {
                swapContactosListing(html);
                if (options && options.replace) {
                    window.history.replaceState({}, '', url);
                } else {
                    window.history.pushState({}, '', url);
                }
            })
            .catch(function () {
                window.location.href = url;
            })
            .finally(function () {
                setContactosLoading(false);
            });
    }

    function setContactosLoading(loading) {
        container.classList.toggle('is-loading', loading);
        container.setAttribute('aria-busy', loading ? 'true' : 'false');
    }

    function swapContactosListing(html) {
        container.innerHTML = html;
        container.removeAttribute('aria-busy');
        initAlerts();

        const heading = container.querySelector('#contactos-listing-heading');
        if (heading) heading.focus();
    }
}

function openContactoModal(data) {
    const modal = document.getElementById('contacto-modal');
    if (!modal) return;

    document.getElementById('modal-nombre').textContent = data.nombre || '—';
    document.getElementById('modal-correo').textContent = data.correo || '—';
    document.getElementById('modal-telefono').textContent = data.telefono || '—';
    document.getElementById('modal-empresa').textContent = data.empresa || '—';

    const estadoEl = document.getElementById('modal-estado');
    if (data.leido === 'true') {
        estadoEl.innerHTML = '<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700"><span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Leído</span>';
    } else {
        estadoEl.innerHTML = '<span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700"><span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>No leído</span>';
    }

    document.getElementById('modal-fecha').textContent = data.fecha || '—';

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';

    // Focus trap
    const closeBtn = document.getElementById('contacto-modal-close-btn');
    if (closeBtn) closeBtn.focus();
}

function closeContactoModal() {
    const modal = document.getElementById('contacto-modal');
    if (!modal) return;

    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
}
