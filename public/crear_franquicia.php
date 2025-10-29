<?php
session_start();
require_once '../src/php/config.php';
require_once '../src/php/functions.php'; // Ahora esto incluye getCatalogo()

redirectIfNotLoggedIn();

$errorMessage = '';
$successMessage = '';

// Manejar el envío del formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger todos los datos del formulario
    $descripcion = $_POST['descripcion'] ?? '';
    $idEstado = $_POST['estado'] ?? null;
    $idTipo = $_POST['tipo'] ?? null;
    $idEmpresa = $_POST['empresa'] ?? null;
    $fecha_compra = empty($_POST['fecha_compra']) ? null : $_POST['fecha_compra'];
    $idSubgrupo = $_POST['subgrupo'] ?? null;
    $valor = $_POST['valor_compra'] ?? 0;
    $valorResidual = $_POST['valor_residual'] ?? 0;
    $fecha_dep = empty($_POST['fecha_depreciacion']) ? null : $_POST['fecha_depreciacion'];
    $porcentajeDep = $_POST['porcentaje_depreciacion'] ?? 0;
    $idUsuario = $_POST['usuario'] ?? null;
    $codigo = $_POST['codigo'] ?? '';
    $fpc = $_POST['fpc'] ?? '';
    
    // Validar campos obligatorios
    if (empty($descripcion) || empty($idSubgrupo) || empty($idUsuario) || empty($codigo)) {
        $errorMessage = "Por favor, complete todos los campos obligatorios (*).";
    } else {
        // Calcular valores
        $valor_depreciable = $valor - $valorResidual;
        $depreciacion_mes = ($valor_depreciable * ($porcentajeDep / 100)) / 12;

        $sql = "INSERT INTO activo (descripcion, idEstado, idTipo, idEmpresa, fecha_compra, idSubgrupo, Valor, ValorResidual, Valor_depreciable, fecha_dep, PorcentajeDep, depreciacion_mes, DepAcumulada, ValorLibros, idUsuario, codigo, FPC) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 0, ?, ?, ?, ?)";

        if ($stmt = mysqli_prepare($link, $sql)) {
            // El tipo para fechas nulas debe ser 's' (string), no 'i' (integer)
            mysqli_stmt_bind_param($stmt, "siiisiddddsddisss", 
                $descripcion, $idEstado, $idTipo, $idEmpresa, $fecha_compra, $idSubgrupo,
                $valor, $valorResidual, $valor_depreciable, $fecha_dep, $porcentajeDep,
                $depreciacion_mes, $valor, $idUsuario, $codigo, $fpc
            );

            if (mysqli_stmt_execute($stmt)) {
                $_SESSION['success_message'] = "Activo creado exitosamente.";
                header("location: franquicias.php"); // Redirigir a la lista de franquicias
                exit();
            } else {
                $errorMessage = "Error al guardar el activo: " . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $errorMessage = "Error al preparar la consulta: " . mysqli_error($link);
        }
    }
}

// Obtener datos para los menús desplegables usando la función global
$estados = getCatalogo($link, 'estado', 'idEstado', 'nombre');
$tipos = getCatalogo($link, 'tipo', 'idTipo', 'tipo');
$empresas = getCatalogo($link, 'empresa', 'idEmpresa', 'nombre');
$grupos = getCatalogo($link, 'grupo', 'idGrupo', 'nombre');
$departamentos = getCatalogo($link, 'departamento', 'idDepartamento', 'nombre');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Activo - ChequeGestor</title>
    <link rel="icon" type="image/png" href="/img/favicon.png" sizes="32x32">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-grid .full-width { grid-column: 1 / -1; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 5px; font-weight: 500; }
        .form-group input, .form-group select, .form-group textarea { padding: 10px; border-radius: 5px; border: 1px solid #ccc; }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
    </style>
</head>
<body class="dashboard-body">
    <?php include '../src/templates/sidebar.php'; ?>
    <div class="main-content">
        <?php include '../src/templates/header.php'; ?>
        <div class="dashboard-content-area">
            <div class="page-header"><h1>Crear Nuevo Activo</h1></div>
            <div class="card">
                <h2 class="card-header">Detalles del Activo</h2>
                <?php if($errorMessage): ?><div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div><?php endif; ?>

                <form action="crear_franquicia.php" method="POST" class="card-body">
                    <div class="form-grid">
                        <div class="form-group full-width"><label for="descripcion">Descripción (*)</label><textarea name="descripcion" id="descripcion" rows="3" required></textarea></div>
                        <div class="form-group"><label for="codigo">Código (*)</label><input type="text" name="codigo" id="codigo" required></div>
                        <div class="form-group"><label for="fpc">FPC (Factura)</label><input type="text" name="fpc" id="fpc"></div>
                        <div class="form-group"><label for="departamento">Departamento (*)</label><select id="departamento" required><option value="">Seleccione...</option><?php foreach ($departamentos as $item): ?><option value="<?php echo $item['idDepartamento']; ?>"><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="form-group"><label for="usuario">Usuario Responsable (*)</label><select name="usuario" id="usuario" required disabled><option value="">Seleccione un departamento</option></select></div>
                        <div class="form-group"><label for="grupo">Grupo (*)</label><select id="grupo" required><option value="">Seleccione...</option><?php foreach ($grupos as $item): ?><option value="<?php echo $item['idGrupo']; ?>"><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="form-group"><label for="subgrupo">Subgrupo (*)</label><select name="subgrupo" id="subgrupo" required disabled><option value="">Seleccione un grupo</option></select></div>
                        <div class="form-group"><label for="tipo">Tipo</label><select name="tipo" id="tipo"><option value="">Seleccione...</option><?php foreach ($tipos as $item): ?><option value="<?php echo $item['idTipo']; ?>"><?php echo htmlspecialchars($item['tipo']); ?></option><?php endforeach; ?></select></div>
                        <div class="form-group"><label for="estado">Estado</label><select name="estado" id="estado"><option value="">Seleccione...</option><?php foreach ($estados as $item): ?><option value="<?php echo $item['idEstado']; ?>"><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="form-group"><label for="empresa">Empresa</label><select name="empresa" id="empresa"><option value="">Seleccione...</option><?php foreach ($empresas as $item): ?><option value="<?php echo $item['idEmpresa']; ?>"><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="form-group"><label for="fecha_compra">Fecha de Compra</label><input type="date" name="fecha_compra" id="fecha_compra"></div>
                        <div class="form-group"><label for="valor_compra">Valor de Compra</label><input type="number" step="0.01" name="valor_compra" id="valor_compra" value="0.00" oninput="calcularValores()"></div>
                        <div class="form-group"><label for="valor_residual">Valor Residual</label><input type="number" step="0.01" name="valor_residual" id="valor_residual" value="0.00" oninput="calcularValores()"></div>
                        <div class="form-group"><label for="valor_depreciable">Valor Depreciable</label><input type="number" step="0.01" name="valor_depreciable" id="valor_depreciable" readonly style="background-color:#e9ecef;"></div>
                        <div class="form-group"><label for="fecha_depreciacion">Fecha de Depreciación</label><input type="date" name="fecha_depreciacion" id="fecha_depreciacion"></div>
                        <div class="form-group"><label for="porcentaje_depreciacion">% de Depreciación Anual</label><input type="number" step="0.01" name="porcentaje_depreciacion" id="porcentaje_depreciacion" value="0.00" oninput="calcularValores()"></div>
                        <div class="form-group"><label for="depreciacion_mensual">Depreciación Mensual</label><input type="number" step="0.01" name="depreciacion_mensual" id="depreciacion_mensual" readonly style="background-color:#e9ecef;"></div>
                        <div class="form-group full-width"><p><b>Depreciación Acumulada</b> y <b>Valor en Libros</b> se inicializarán automáticamente.</p></div>
                    </div>
                    <div class="form-actions">
                        <a href="franquicias.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-primary">Guardar Activo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    function calcularValores() {
        const valorCompra = parseFloat($('#valor_compra').val()) || 0;
        const valorResidual = parseFloat($('#valor_residual').val()) || 0;
        const porcDepreciacion = parseFloat($('#porcentaje_depreciacion').val()) || 0;
        const valorDepreciable = valorCompra - valorResidual;
        $('#valor_depreciable').val(valorDepreciable.toFixed(2));
        if (porcDepreciacion > 0) {
            const depMensual = (valorDepreciable * (porcDepreciacion / 100)) / 12;
            $('#depreciacion_mensual').val(depMensual.toFixed(2));
        } else {
            $('#depreciacion_mensual').val('0.00');
        }
    }

    $(document).ready(function() {
        $('#grupo').on('change', function() {
            const grupoId = $(this).val();
            const subgrupoSelect = $('#subgrupo');
            subgrupoSelect.prop('disabled', true).html('<option value="">Cargando...</option>');
            if (grupoId) {
                $.ajax({
                    url: '../ajax/ajax_get_subgroups.php', // Ruta corregida
                    type: 'GET', data: { grupo_id: grupoId }, dataType: 'json',
                    success: function(subgrupos) {
                        subgrupoSelect.empty().append('<option value="">Seleccione...</option>');
                        $.each(subgrupos, function(i, subgrupo) { subgrupoSelect.append($('<option>', { value: subgrupo.idSubgrupo, text: subgrupo.nombre })); });
                        subgrupoSelect.prop('disabled', false);
                    }
                });
            } else {
                subgrupoSelect.prop('disabled', true).html('<option value="">Seleccione un grupo</option>');
            }
        });

        $('#departamento').on('change', function() {
            const deptoId = $(this).val();
            const usuarioSelect = $('#usuario');
            usuarioSelect.prop('disabled', true).html('<option value="">Cargando...</option>');
            if (deptoId) {
                $.ajax({
                    url: '../ajax/ajax_get_users.php', // Ruta corregida
                    type: 'GET', data: { departamento_id: deptoId }, dataType: 'json',
                    success: function(usuarios) {
                        usuarioSelect.empty().append('<option value="">Seleccione...</option>');
                        $.each(usuarios, function(i, usuario) { usuarioSelect.append($('<option>', { value: usuario.idUsuario, text: usuario.nombre })); });
                        usuarioSelect.prop('disabled', false);
                    }
                });
            } else {
                usuarioSelect.prop('disabled', true).html('<option value="">Seleccione un departamento</option>');
            }
        });
    });
    </script>
</body>
</html>