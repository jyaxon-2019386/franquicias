document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard de Gestión de Franquicias cargado.');

    // --- Lógica para Sidebar Colapsable ---
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarToggleText = sidebarToggle.querySelector('.sidebar-toggle-text');
    // Actualizar selectores para los textos a ocultar/mostrar
    const sidebarNavSpans = sidebar.querySelectorAll('.sidebar-nav span');
    const sidebarHeaderTitle = sidebar.querySelector('.sidebar-header h2');
    const sidebarSectionTitles = sidebar.querySelectorAll('.sidebar-section-title');


    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('collapsed');
        if (sidebar.classList.contains('collapsed')) {
            sidebarToggleText.textContent = 'Expandir Menú';
            // Ocultar textos
            sidebarNavSpans.forEach(span => span.style.display = 'none');
            if (sidebarHeaderTitle) sidebarHeaderTitle.style.display = 'none';
            sidebarSectionTitles.forEach(title => title.style.display = 'none'); // Ocultar títulos de sección
        } else {
            sidebarToggleText.textContent = 'Contraer Menú';
            // Mostrar textos
            sidebarNavSpans.forEach(span => span.style.display = 'inline');
            if (sidebarHeaderTitle) sidebarHeaderTitle.style.display = 'block';
            sidebarSectionTitles.forEach(title => title.style.display = 'block'); // Mostrar títulos de sección
        }
    });


    // Función para cargar los datos del dashboard (puedes adaptarla a tus necesidades)
    async function loadDashboardData() {
        // Ejemplo de cómo podrías cargar datos para las tarjetas o la actividad
        try {
            // endpoint para tus datos de estado de franquicias
            // const statusResponse = await fetch('../src/php/dashboard_data.php?action=get_franchise_status_counts');
            // const statusData = await statusResponse.json();
            // Actualiza los .count de las tarjetas con statusData

            // endpoint para la actividad reciente de franquicias
            // const activityResponse = await fetch('../src/php/dashboard_data.php?action=get_recent_franchise_activity');
            // const activityData = await activityResponse.json();
            // Renderiza la lista de actividad con activityData
            console.log("Cargando datos del dashboard de franquicias...");
        } catch (error) {
            console.error('Error al cargar datos del dashboard de franquicias:', error);
        }
    }

    // Cargar datos al iniciar el dashboard
    // if (document.querySelector('.dashboard-content-area')) {
    //    loadDashboardData();
    // }

    // Lógica para resaltar el enlace activo del sidebar
    const sidebarLinks = document.querySelectorAll('.sidebar-nav ul li a');
    sidebarLinks.forEach(link => {
        // Simple verificación de URL, puedes mejorarla para sub-páginas
        if (link.getAttribute('href') === window.location.pathname.split('/').pop()) {
            link.classList.add('active');
        }
    });

    // Lógica básica para el menú desplegable de usuario (puedes expandir esto)
    const userDropdown = document.getElementById('userDropdown');
    if (userDropdown) {
        userDropdown.addEventListener('click', function() {
            alert('Click en el usuario. Aquí iría el menú desplegable de perfil/ajustes/salir.');
        });
    }

    // Lógica para el botón "Nueva Franquicia"
    const newPaymentBtn = document.querySelector('.btn-new-payment');
    if (newPaymentBtn) {
        newPaymentBtn.addEventListener('click', function(e) {
            e.preventDefault();
            alert('Abriendo formulario para registrar una nueva franquicia.');
            // Implementa aquí la lógica para abrir un modal, redirigir, etc.
        });
    }
});