// Script global para manejar el botón de logout
document.addEventListener('DOMContentLoaded', function() {
    // Buscar el botón de logout por su ID
    const logoutBtn = document.getElementById('logout-btn');

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();

            // Confirmar antes de cerrar sesión
            if (confirm('¿Estás seguro de que quieres cerrar sesión?')) {
                // Crear formulario de logout dinámicamente
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/logout';
                form.style.display = 'none';

                // Agregar token CSRF
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    const tokenInput = document.createElement('input');
                    tokenInput.type = 'hidden';
                    tokenInput.name = '_token';
                    tokenInput.value = csrfToken.getAttribute('content');
                    form.appendChild(tokenInput);
                }

                // Agregar formulario al DOM y enviarlo
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
});
