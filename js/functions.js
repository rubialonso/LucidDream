// Menú lateral en móvil
function showSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.style.display = 'flex';
}

function hideSidebar() {
    const sidebar = document.querySelector('.sidebar');
    sidebar.style.display = 'none';
}

// Mostrar u ocultar la contraseña
function togglePassword(inputId, icono) {
    const input = document.getElementById(inputId);

    if (input.type === 'password') {
        input.type = 'text';
    } else {
        input.type = 'password';
    }

    // Alterna entre los dos íconos sin romper las demás clases
    icono.classList.toggle('bx-hide');
    icono.classList.toggle('bx-show');
}
