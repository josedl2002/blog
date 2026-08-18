import Swal from 'sweetalert2';

/**
 * Configuración base de SweetAlert2 con la identidad de la Fundación Getsemaní.
 * Reutilizable en toda la aplicación para mantener consistencia visual.
 */
export const brandSwal = Swal.mixin({
    confirmButtonColor: '#FF2187',
    iconColor: '#FF2187',
    backdrop: 'rgba(15, 23, 42, 0.6)',
    buttonsStyling: false,
    allowOutsideClick: false,
    allowEscapeKey: false,
    customClass: {
        popup: 'swal-popup',
        title: 'swal-title',
        htmlContainer: 'swal-text',
        confirmButton: 'swal-confirm',
    },
    didOpen: () => {
        const container = document.querySelector('.swal2-container');
        if (container) container.style.backdropFilter = 'blur(4px)';
    },
});
