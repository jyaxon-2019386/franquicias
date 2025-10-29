<?php
session_start();
require_once '../src/php/config.php';
require_once '../src/php/functions.php';

redirectIfNotLoggedIn(); // Redirigir si no está logueado

$franquicias = getFranchiseData($link); // Esta función debería obtener tus datos de franquicias

// Datos de ejemplo para las tarjetas de estado de franquicias (esto debería venir de tu DB)
$status_data_franquicias = [
    'nuevas_solicitudes' => 7,      // Equivalente a "En Aprobación"
    'en_revision' => 18,           // Equivalente a "Para Finanzas"
    'abiertas_recientemente' => 10, // Equivalente a "Procesado en SAP"
    'pendientes_cierre' => 7       // Equivalente a "Rechazadas" o "Pendientes"
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Franquicias</title>
    <link rel="icon" type="image/png" href="../public/img/favicon.png" sizes="32x32">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="dashboard-body">

    <?php include '../src/templates/sidebar.php'; ?>

    <div class="main-content">
        <?php include '../src/templates/header.php'; ?>

        <div class="dashboard-content-area">
            <div class="page-header">
                <h1>Dashboard de Franquicias</h1>
                <a href="#" class="btn btn-primary btn-new-payment"><i class="fas fa-plus"></i> Nueva Franquicia</a>
            </div>

            <div class="status-cards">
                <div class="status-card nuevas_solicitudes">
                    <i class="fas fa-handshake icon"></i> <!-- Icono de 'handshake' para nuevas solicitudes/oportunidades -->
                    <span class="label">NUEVAS SOLICITUDES</span>
                    <span class="count"><?php echo $status_data_franquicias['nuevas_solicitudes']; ?></span>
                </div>
                <div class="status-card en_revision">
                    <i class="fas fa-tasks icon"></i> <!-- Icono de 'tasks' para en revisión/gestión -->
                    <span class="label">EN REVISIÓN</span>
                    <span class="count"><?php echo $status_data_franquicias['en_revision']; ?></span>
                </div>
                <div class="status-card abiertas_recientemente">
                    <i class="fas fa-store-alt icon"></i> <!-- Icono de 'store-alt' para franquicias abiertas -->
                    <span class="label">ABIERTAS RECIENTEMENTE</span>
                    <span class="count"><?php echo $status_data_franquicias['abiertas_recientemente']; ?></span>
                </div>
                <div class="status-card pendientes_cierre">
                    <i class="fas fa-exclamation-triangle icon"></i> <!-- Icono de 'exclamation-triangle' para pendientes/atención -->
                    <span class="label">PENDIENTES DE CIERRE</span>
                    <span class="count"><?php echo $status_data_franquicias['pendientes_cierre']; ?></span>
                </div>
            </div>

            <div class="dashboard-lower-sections">
                <div class="card">
                    <h2 class="card-header">Rendimiento de Franquicias (Últimos 6 Meses)</h2>
                    <div class="chart-container">
                        <!-- Aquí iría tu gráfico de rendimiento de franquicias -->
                        <p>Contenedor de gráfico. Podría mostrar ingresos, aperturas, etc.</p>
                    </div>
                </div>

                <div class="card">
                    <h2 class="card-header">Actividad Reciente</h2>
                    <ul class="activity-list">
                        <li class="activity-item">
                            <i class="fas fa-file-invoice"></i> <!-- Icono de documento/factura -->
                            <div class="activity-details">
                                <span class="user">Juan Pérez</span> <span class="action">registró la solicitud de</span> <span class="item-id">Franquicia #001</span>
                                <span class="timestamp">22/10/2025 10:00</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <i class="fas fa-user-check"></i> <!-- Icono de usuario verificado -->
                            <div class="activity-details">
                                <span class="user">María López</span> <span class="action">aprobó la revisión de</span> <span class="item-id">Franquicia #005</span>
                                <span class="timestamp">22/10/2025 15:21</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <i class="fas fa-store"></i> <!-- Icono de tienda -->
                            <div class="activity-details">
                                <span class="user">Admin</span> <span class="action">abrió la</span> <span class="item-id">Franquicia "Centro Comercial"</span>
                                <span class="timestamp">22/10/2025 15:18</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <i class="fas fa-exclamation-circle"></i> <!-- Icono de exclamación -->
                            <div class="activity-details">
                                <span class="user">Carlos Ruiz</span> <span class="action">marcó como pendiente</span> <span class="item-id">Franquicia "Zona Sur"</span>
                                <span class="timestamp">22/10/2025 15:10</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <i class="fas fa-chart-line"></i> <!-- Icono de gráfico para reporte -->
                            <div class="activity-details">
                                <span class="user">Analista</span> <span class="action">generó reporte de</span> <span class="item-id">Ventas Q3</span>
                                <span class="timestamp">22/10/2025 14:05</span>
                            </div>
                        </li>
                        <li class="activity-item">
                            <i class="fas fa-comments"></i> <!-- Icono de comentarios -->
                            <div class="activity-details">
                                <span class="user">Elena García</span> <span class="action">comentó en</span> <span class="item-id">Franquicia #003</span>
                                <span class="timestamp">21/10/2025 11:30</span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script src="js/main.js"></script>
</body>
</html>
<?php mysqli_close($link); ?>