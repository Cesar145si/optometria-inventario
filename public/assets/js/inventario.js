document.addEventListener("DOMContentLoaded", function() {
    // 1. Definición de la función SOLO para menús desplegables normales
    function setupMenu(toggleId, menuId, activeClass = 'show') {
        const toggleBtn = document.getElementById(toggleId);
        const menu = document.getElementById(menuId);

        if (toggleBtn && menu) {
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation(); 
                
                // Cerramos otros menús desplegables
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    if (m.id !== menuId) {
                        m.classList.remove('show');
                    }
                });

                menu.classList.toggle(activeClass);
            });
        }
    }

    // 2. Inicialización de los menús dropdown
    setupMenu('userMenu', 'userDropdown', 'show');
    setupMenu('filterMenu', 'filterDropdown', 'show');
    setupMenu('reporteMenu', 'reporteDropdown', 'show');

    // 3. NUEVA LÓGICA EXCLUSIVA PARA LA HAMBURGUESA
    const btnToggle = document.getElementById("menuToggle");
    const menuMovil = document.getElementById("mobileMenu");

    if (btnToggle && menuMovil) {
        btnToggle.addEventListener("click", (e) => {
            e.stopPropagation();
            menuMovil.classList.toggle("show"); // Cambiado a show
            btnToggle.classList.toggle("open"); // Cambiado a open
        });
    }

    // Y en la parte donde se cierra al hacer clic fuera:
    if (menuMovil && btnToggle && !menuMovil.contains(e.target) && !btnToggle.contains(e.target)) {
        menuMovil.classList.remove("show"); // Cambiado a show
        btnToggle.classList.remove("open"); // Cambiado a open
    }

    // 4. CERRAR AL HACER CLIC FUERA
    document.addEventListener('click', function(e) {
        const filterMenu = document.getElementById('filterDropdown');
        const userMenu = document.getElementById('userDropdown');
        const reporteMenu = document.getElementById('reporteDropdown');

        // Cierra menú de filtros
        if (filterMenu && !filterMenu.contains(e.target) && !e.target.closest('#filterMenu')) {
            filterMenu.classList.remove('show');
        }

        // Cierra menú de usuario
        if (userMenu && !userMenu.contains(e.target) && !e.target.closest('#userMenu')) {
            userMenu.classList.remove('show');
        }

        // Cierra menú de reportes
        if (reporteMenu && !reporteMenu.contains(e.target) && !e.target.closest('#reporteMenu')) {
            reporteMenu.classList.remove('show');
        }

        // Cierra menú móvil y reinicia hamburguesa
        if (menuMovil && btnToggle && !menuMovil.contains(e.target) && !btnToggle.contains(e.target)) {
            menuMovil.classList.remove("active"); 
            btnToggle.classList.remove("active"); 
        }
    });

}); // <--- ¡ESTO ES LO QUE FALTABA! ESTO CIERRA EL BLOQUE PRINCIPAL


// =========================================================================
// --- FUNCIONES DE EXPORTACIÓN DE REPORTES Y MODAL (Globales) ---
// =========================================================================

function enviarReporte(datos) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/optometria-inventario/public/generar_reporte.php';
    form.target = '_blank';

    for (const key in datos) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = key;
        input.value = datos[key];
        form.appendChild(input);
    }
    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function exportarSeleccionados() {
    const seleccionados = Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
    if (seleccionados.length === 0) {
        alert("Selecciona al menos un registro de la tabla.");
        return;
    }
    enviarReporte({ modo: 'manual', ids: seleccionados.join(',') });
}

function exportarMesActual() {
    enviarReporte({ modo: 'mes' });
}

function exportarPorRango() {
    const inicio = document.getElementById('fechaInicio').value;
    const fin = document.getElementById('fechaFin').value;
    
    if (!inicio || !fin) { 
        alert("Por favor, selecciona ambas fechas."); 
        return; 
    }
    
    enviarReporte({ modo: 'rango', inicio: inicio, fin: fin });
    cerrarModal();
}

function abrirModal() {
    const modal = document.getElementById('modalRangoFechas');
    if (modal) {
        modal.classList.add('show');
        const reporteMenu = document.getElementById('reporteDropdown');
        if (reporteMenu) reporteMenu.classList.remove('show');
    }
}

function cerrarModal() {
    const modal = document.getElementById('modalRangoFechas');
    if (modal) {
        modal.classList.remove('show');
    }
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('modalRangoFechas');
    if (modal && e.target.classList.contains('modal-overlay')) {
        cerrarModal();
    }
});