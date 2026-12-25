function obtenerTema() {
    return localStorage.getItem('tema') || 'light';
}

function aplicarTema(tema) {
    document.documentElement.classList.toggle(
        'dark', tema === 'dark'
    );
}

function cambiarTema() {
    const temaActual = obtenerTema();

    const nuevoTema = temaActual === 'dark'
        ? 'light'
        : 'dark';

    localStorage.setItem('tema', nuevoTema);

    aplicarTema(nuevoTema);
}

export function inicializarTema() {
    aplicarTema(obtenerTema());

    const boton = document.getElementById('tema');

    if (boton) {
        boton.addEventListener('click', cambiarTema);
    }
}