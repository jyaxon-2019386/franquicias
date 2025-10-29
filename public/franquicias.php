<?php
session_start();
require_once '../src/php/config.php';
require_once '../src/php/functions.php';

redirectIfNotLoggedIn(); // Redirigir si no está logueado

// Función para obtener los activos (ajustada a tus columnas)
function getActivos($link) {
    // Asegúrate de que los nombres de las columnas aquí coinciden exactamente
    // con los de tu tabla en la base de datos, ¡respetando mayúsculas/minúsculas si tu DB lo requiere!
    $sql = "SELECT idActivo, descripcion, idUsuario, idEstado, idTipo, idEmpresa, fecha_compra, Valor, ValorResidual, Valor_depreciable, FPC, fecha_dep, PorcentajeDep, depreciacion_mes, DepAcumulada, ValorLibros, idSubgrupo, codigo FROM activo";
    $result = mysqli_query($link, $sql);
    $activos = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $activos[] = $row;
        }
    } else {
        error_log("Error al obtener activos: " . mysqli_error($link));
    }
    return $activos;
}

$activos = getActivos($link); // Obtener los datos de los activos
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activos - ChequeGestor</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/img/favicon.png" sizes="32x32">

    <!-- CSS de tu proyecto -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Fuentes de Google -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome para iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- DataTables CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"/>
</head>
<body class="dashboard-body">

    <?php include '../src/templates/sidebar.php'; ?>

    <div class="main-content">
        <?php include '../src/templates/header.php'; ?>

        <div class="dashboard-content-area">
            <div class="page-header">
                <h1>Gestión de Activos</h1>
                <a href="#" class="btn btn-primary btn-auto-width"><i class="fas fa-plus"></i> Nuevo Activo</a>
            </div>

            <div class="card">
                <h2 class="card-header">Listado de Activos</h2>
                <div class="table-responsive">
                    <table id="activosTable" class="display compact" style="width:100%">
                        <thead>
                            <tr>
                                <!-- Cabeceras de la tabla con los nombres de tus campos -->
                                <th>ID</th>
                                <th>Descripción</th>
                                <th>Usuario</th>
                                <th>Estado</th>
                                <th>Tipo</th>
                                <th>Empresa</th>
                                <th>F. Compra</th>
                                <th>Valor</th>
                                <th>V. Residual</th>
                                <th>V. Depreciable</th>
                                <th>FPC</th>
                                <th>F. Depreciación</th>
                                <th>% Dep</th>
                                <th>Dep/Mes</th>
                                <th>Dep. Acumulada</th>
                                <th>Valor Libros</th>
                                <th>Subgrupo</th>
                                <th>Código</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($activos)): ?>
                                <?php foreach ($activos as $activo): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($activo['idActivo']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['descripcion']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['idUsuario']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['idEstado']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['idTipo']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['idEmpresa']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['fecha_compra']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['Valor']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['ValorResidual']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['Valor_depreciable']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['FPC']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['fecha_dep']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['PorcentajeDep']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['depreciacion_mes']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['DepAcumulada']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['ValorLibros']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['idSubgrupo']); ?></td>
                                        <td><?php echo htmlspecialchars($activo['codigo']); ?></td>
                                        <td>
                                            <!-- Botones de acción -->
                                            <a href="editar_activo.php?id=<?php echo $activo['idActivo']; ?>" class="btn btn-primary btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                                            <a href="eliminar_activo.php?id=<?php echo $activo['idActivo']; ?>" class="btn btn-danger btn-sm" title="Eliminar" onclick="return confirm('¿Estás seguro de que quieres eliminar este activo?');"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="19">No hay activos registrados.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- jQuery (necesario para DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <!-- Tu archivo main.js -->
    <script src="js/main.js"></script>

    <script>
    $(document).ready(function() {
        $('#activosTable').DataTable({
            // Opciones de configuración de DataTables
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json" // Traducción al español
            },
            "scrollX": true, // Habilitar scroll horizontal si la tabla es muy ancha
            "columnDefs": [
                { "width": "50px", "targets": [0] }, // Ancho para la columna ID
                { "width": "150px", "targets": [1] }, // Ancho para la descripción
                { "width": "80px", "targets": [-1] } // Ancho para la columna de acciones
            ]
        });
    });
    </script>
</body>
</html>
<?php mysqli_close($link); ?>