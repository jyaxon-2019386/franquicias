<?php
session_start();
require_once '../src/php/config.php';
require_once '../src/php/functions.php'; // Esto ya incluye getCatalogo()

redirectIfNotLoggedIn();

function getActivosFiltrados($link) {
    // La consulta SQL sigue apuntando a la tabla 'activo' y sus joins.
    $sql = "SELECT a.idActivo, a.descripcion, u.nombre AS 'Usuario', e.nombre AS 'Estado', c.tipo AS 'Tipo', em.nombre AS 'Empresa', ( CASE WHEN a.fecha_compra = '0000-00-00' THEN '' ELSE a.fecha_compra END ) as 'fecha_compra', a.Valor, a.FPC, ( CASE WHEN a.fecha_dep = '0000-00-00' THEN '' ELSE a.fecha_dep END ) as 'fecha_dep', a.PorcentajeDep, a.DepAcumulada, a.ValorResidual, a.ValorLibros, s.nombre AS 'Subgrupo', g.nombre AS 'Grupo', a.codigo FROM `activo` AS a JOIN `usuario` AS u ON a.idUsuario = u.idUsuario JOIN `estado` AS e ON a.idEstado = e.idEstado JOIN `tipo` AS c ON a.idTipo = c.idTipo JOIN `empresa` AS em ON a.idEmpresa = em.idEmpresa JOIN `subgrupo` AS s ON a.idSubgrupo = s.idSubgrupo JOIN `grupo` AS g ON g.idGrupo = s.idGrupo JOIN `departamento` AS d ON d.idDepartamento = u.idDepartamento";
    $where = [];
    $params = [];
    $types = "";
    if (!empty($_GET['grupo'])) { $where[] = "g.idGrupo = ?"; $params[] = $_GET['grupo']; $types .= "i"; }
    if (!empty($_GET['tipo'])) { $where[] = "c.idTipo = ?"; $params[] = $_GET['tipo']; $types .= "i"; }
    if (!empty($_GET['subgrupo'])) { $where[] = "s.idSubgrupo = ?"; $params[] = $_GET['subgrupo']; $types .= "i"; }
    if (!empty($_GET['estado'])) { $where[] = "e.idEstado = ?"; $params[] = $_GET['estado']; $types .= "i"; }
    if (!empty($_GET['departamento'])) { $where[] = "d.idDepartamento = ?"; $params[] = $_GET['departamento']; $types .= "i"; }
    if (!empty($_GET['usuario'])) { $where[] = "u.idUsuario = ?"; $params[] = $_GET['usuario']; $types .= "i"; }
    if (!empty($_GET['empresa'])) { $where[] = "em.idEmpresa = ?"; $params[] = $_GET['empresa']; $types .= "i"; }
    if (!empty($_GET['id_codigo'])) { $where[] = "(a.idActivo = ? OR a.codigo LIKE ?)"; $params[] = $_GET['id_codigo']; $params[] = '%' . $_GET['id_codigo'] . '%'; $types .= "is"; }
    if (!empty($where)) { $sql .= " WHERE " . implode(" AND ", $where); }
    $sql .= " ORDER BY a.idActivo";
    $stmt = mysqli_prepare($link, $sql);
    if (!empty($params)) { mysqli_stmt_bind_param($stmt, $types, ...$params); }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $franquicias = [];
    if ($result) { while ($row = mysqli_fetch_assoc($result)) { $franquicias[] = $row; } }
    return $franquicias;
}

$grupos = getCatalogo($link, 'grupo', 'idGrupo', 'nombre');
$tipos = getCatalogo($link, 'tipo', 'idTipo', 'tipo');
$subgrupos = getCatalogo($link, 'subgrupo', 'idSubgrupo', 'nombre');
$estados = getCatalogo($link, 'estado', 'idEstado', 'nombre');
$departamentos = getCatalogo($link, 'departamento', 'idDepartamento', 'nombre');
$empresas = getCatalogo($link, 'empresa', 'idEmpresa', 'nombre');
$franquicias = getActivosFiltrados($link);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Franquicias - ChequeGestor</title>
    <link rel="icon" type="image/png" href="/img/favicon.png" sizes="32x32">
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css"/>
    <style>
        :root {
            --color-primary: #007bff; /* Color primario para botones y foco */
        }
        
        .filtros-card { 
            background-color: #ffffff;
            padding: 20px; 
            border-radius: 12px;
            margin-bottom: 25px; 
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            /* === CAMBIO: Borde azul cambiado a gris neutro === */
            border-left: 5px solid #e9ecef;
        }
        
        .filtros-header { display: flex; align-items: center; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; cursor: pointer; }
        .filtros-header h2 { margin: 0; font-size: 1.2em; color: #333; font-weight: 600; display: flex; align-items: center; }
        /* === CAMBIO: Icono azul cambiado a gris oscuro === */
        .filtros-header i { margin-right: 10px; color: #555; transition: transform 0.3s; }
        .filtros-header.collapsed .fa-chevron-down { transform: rotate(-90deg); }

        .filtros-content { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px 15px; transition: all 0.3s ease-in-out; padding-top: 10px; }
        .filtro-item { display: flex; flex-direction: column; }
        .filtro-item label { font-weight: 500; margin-bottom: 5px; font-size: 0.85em; color: #555; }
        .filtro-item select, .filtro-item input { padding: 10px 12px; border-radius: 8px; border: 1px solid #ddd; width: 100%; transition: border-color 0.3s; background-color: #f7f7f7; }
        .filtro-item select:focus, .filtro-item input:focus { border-color: var(--color-primary); box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.2); outline: none; background-color: #fff; }
        .filtros-actions { grid-column: 1 / 5; display: flex; justify-content: flex-end; gap: 10px; padding-top: 15px; border-top: 1px dashed #eee; }
        
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .page-header h1 { font-size: 1.8em; color: #333; margin: 0; }
        .header-buttons { display: flex; gap: 10px; }
        
        .btn { padding: 10px 15px; border-radius: 8px; font-weight: 500; text-decoration: none; display: inline-flex; align-items: center; transition: all 0.3s; }
        .btn i { margin-right: 8px; }

        .card { background-color: #fff; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); padding: 20px; }
        .card-header { font-size: 1.3em; font-weight: 600; color: #333; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 1px solid #eee; }

        .dataTables_wrapper { padding: 10px 0; }
        
        /* === CAMBIO PRINCIPAL: Estilo de cabecera de la tabla === */
        #franquiciasTable.dataTable thead th {
            background-color: #f8f9fa; /* Fondo gris claro */
            color: #495057; /* Texto gris oscuro */
            font-weight: 600;
            border-bottom: 2px solid #dee2e6; /* Borde inferior más pronunciado */
            text-align: left;
            padding: 12px 18px;
        }
        #franquiciasTable.dataTable tbody tr:nth-child(even) { background-color: #f9f9f9; }
        #franquiciasTable.dataTable tbody tr:hover { background-color: #f1f1f1; cursor: pointer; }
        #franquiciasTable.dataTable tbody td { padding: 10px 18px; font-size: 0.9em; }
        .btn-sm { padding: 6px 8px; border-radius: 6px; }
        
        @media (max-width: 1200px) { .filtros-content { grid-template-columns: repeat(3, 1fr); } .filtros-actions { grid-column: 1 / 4; } }
        @media (max-width: 900px) { .filtros-content { grid-template-columns: repeat(2, 1fr); } .filtros-actions { grid-column: 1 / 3; justify-content: center; } .page-header { flex-direction: column; align-items: flex-start; } .header-buttons { margin-top: 15px; width: 100%; justify-content: space-between; } }
        @media (max-width: 600px) { .filtros-content { grid-template-columns: 1fr; } .filtros-actions { grid-column: 1 / 2; flex-direction: column; } .header-buttons a, .header-buttons button { width: 100%; justify-content: center; } }
    </style>
</head>
<body class="dashboard-body">

    <?php include '../src/templates/sidebar.php'; ?>

    <div class="main-content">
        <?php include '../src/templates/header.php'; ?>

        <div class="dashboard-content-area">
            <div class="page-header">
                <h1><i class="fas fa-store-alt"></i> Gestión de Franquicias</h1>
                <div class="header-buttons">
                    <a href="crear_franquicia.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Nueva Franquicia</a>
                    <button id="exportarExcel" class="btn btn-success"><i class="fas fa-file-excel"></i> Exportar</button>
                </div>
            </div>
            
            <div class="filtros-card">
                <div class="filtros-header" id="filtrosHeader">
                    <h2><i class="fas fa-filter"></i> Filtros de Búsqueda</h2>
                    <i class="fas fa-chevron-down ml-auto"></i>
                </div>
                <form id="filtrosForm" method="GET" action="franquicias.php">
                    <div class="filtros-content" id="filtrosContent">
                        <div class="filtro-item"><label for="id_codigo">ID o Código</label><input type="text" name="id_codigo" id="id_codigo" placeholder="Ej: 1001 o FRQ-001" value="<?php echo isset($_GET['id_codigo']) ? htmlspecialchars($_GET['id_codigo']) : ''; ?>"></div>
                        <div class="filtro-item"><label for="grupo">Grupo</label><select name="grupo" id="grupo"><option value="">Todos</option><?php foreach ($grupos as $item): ?><option value="<?php echo $item['idGrupo']; ?>" <?php if(isset($_GET['grupo']) && $_GET['grupo'] == $item['idGrupo']) echo 'selected'; ?>><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="filtro-item"><label for="subgrupo">Subgrupo</label><select name="subgrupo" id="subgrupo" disabled><option value="">Seleccione un grupo</option></select></div>
                        <div class="filtro-item"><label for="tipo">Tipo</label><select name="tipo" id="tipo"><option value="">Todos</option><?php foreach ($tipos as $item): ?><option value="<?php echo $item['idTipo']; ?>" <?php if(isset($_GET['tipo']) && $_GET['tipo'] == $item['idTipo']) echo 'selected'; ?>><?php echo htmlspecialchars($item['tipo']); ?></option><?php endforeach; ?></select></div>
                        <div class="filtro-item"><label for="departamento">Departamento</label><select name="departamento" id="departamento"><option value="">Todos</option><?php foreach ($departamentos as $item): ?><option value="<?php echo $item['idDepartamento']; ?>" <?php if(isset($_GET['departamento']) && $_GET['departamento'] == $item['idDepartamento']) echo 'selected'; ?>><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="filtro-item"><label for="usuario">Usuario</label><select name="usuario" id="usuario" disabled><option value="">Seleccione un departamento</option></select></div>
                        <div class="filtro-item"><label for="estado">Estado</label><select name="estado" id="estado"><option value="">Todos</option><?php foreach ($estados as $item): ?><option value="<?php echo $item['idEstado']; ?>" <?php if(isset($_GET['estado']) && $_GET['estado'] == $item['idEstado']) echo 'selected'; ?>><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="filtro-item"><label for="empresa">Empresa</label><select name="empresa" id="empresa"><option value="">Todos</option><?php foreach ($empresas as $item): ?><option value="<?php echo $item['idEmpresa']; ?>" <?php if(isset($_GET['empresa']) && $_GET['empresa'] == $item['idEmpresa']) echo 'selected'; ?>><?php echo htmlspecialchars($item['nombre']); ?></option><?php endforeach; ?></select></div>
                        <div class="filtros-actions">
                            <a href="franquicias.php" class="btn btn-secondary"><i class="fas fa-eraser"></i> Limpiar Filtros</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Buscar</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card">
                <h2 class="card-header"><i class="fas fa-list-alt"></i> Listado de Franquicias</h2>
                <div class="table-responsive">
                    <table id="franquiciasTable" class="display compact" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th><th>Descripción</th><th>Usuario</th><th>Estado</th><th>Tipo</th><th>Empresa</th><th>F. Compra</th><th>Valor</th><th>FPC</th><th>F. Depreciación</th><th>% Dep</th><th>Dep. Acumulada</th><th>V. Residual</th><th>Valor Libros</th><th>Subgrupo</th><th>Grupo</th><th>Código</th><th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($franquicias)): ?>
                                <?php foreach ($franquicias as $activo): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($activo['idActivo']); ?></td><td><?php echo htmlspecialchars($activo['descripcion']); ?></td><td><?php echo htmlspecialchars($activo['Usuario']); ?></td><td><?php echo htmlspecialchars($activo['Estado']); ?></td><td><?php echo htmlspecialchars($activo['Tipo']); ?></td><td><?php echo htmlspecialchars($activo['Empresa']); ?></td><td><?php echo htmlspecialchars($activo['fecha_compra']); ?></td><td><?php echo htmlspecialchars($activo['Valor']); ?></td><td><?php echo htmlspecialchars($activo['FPC']); ?></td><td><?php echo htmlspecialchars($activo['fecha_dep']); ?></td><td><?php echo htmlspecialchars($activo['PorcentajeDep']); ?></td><td><?php echo htmlspecialchars($activo['DepAcumulada']); ?></td><td><?php echo htmlspecialchars($activo['ValorResidual']); ?></td><td><?php echo htmlspecialchars($activo['ValorLibros']); ?></td><td><?php echo htmlspecialchars($activo['Subgrupo']); ?></td><td><?php echo htmlspecialchars($activo['Grupo']); ?></td><td><?php echo htmlspecialchars($activo['codigo']); ?></td>
                                        <td>
                                            <a href="editar_franquicia.php?id=<?php echo $activo['idActivo']; ?>" class="btn btn-primary btn-sm" title="Editar"><i class="fas fa-edit"></i></a>
                                            <a href="eliminar_franquicia.php?id=<?php echo $activo['idActivo']; ?>" class="btn btn-danger btn-sm" title="Eliminar" onclick="return confirm('¿Estás seguro de eliminar esta franquicia?');"><i class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="18" style="text-align: center; color: #888; padding: 20px;">No se encontraron franquicias con los filtros seleccionados.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="js/main.js"></script>
    <script>
    $(document).ready(function() {
        $('#franquiciasTable').DataTable({ "language": { "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/es-ES.json" }, "scrollX": true, "columnDefs": [ { "width": "120px", "targets": 17 } ] });
        const grupoSelect = $('#grupo'), subgrupoSelect = $('#subgrupo'), deptoSelect = $('#departamento'), usuarioSelect = $('#usuario');
        const idGrupoSel = '<?php echo isset($_GET['grupo']) ? (int)$_GET['grupo'] : 0; ?>', idSubgrupoSel = '<?php echo isset($_GET['subgrupo']) ? (int)$_GET['subgrupo'] : 0; ?>', idDeptoSel = '<?php echo isset($_GET['departamento']) ? (int)$_GET['departamento'] : 0; ?>', idUsuarioSel = '<?php echo isset($_GET['usuario']) ? (int)$_GET['usuario'] : 0; ?>';
        function cargarSubgrupos(grupoId, subgrupoId) { if (grupoId) { subgrupoSelect.prop('disabled', false).html('<option>Cargando...</option>'); $.ajax({ url: '../ajax/ajax_get_subgroups.php', type: 'GET', data: { grupo_id: grupoId }, dataType: 'json', success: function(subgrupos) { subgrupoSelect.empty().append('<option value="">Todos</option>'); $.each(subgrupos, function(i, s) { subgrupoSelect.append($('<option>', { value: s.idSubgrupo, text: s.nombre })); }); if (subgrupoId) subgrupoSelect.val(subgrupoId); }, error: function() { subgrupoSelect.prop('disabled', true).html('<option value="">Error</option>'); } }); } else { subgrupoSelect.prop('disabled', true).html('<option value="">Seleccione un grupo</option>'); } }
        function cargarUsuarios(deptoId, usuarioId) { if (deptoId) { usuarioSelect.prop('disabled', false).html('<option>Cargando...</option>'); $.ajax({ url: '../ajax/ajax_get_users.php', type: 'GET', data: { departamento_id: deptoId }, dataType: 'json', success: function(usuarios) { usuarioSelect.empty().append('<option value="">Todos</option>'); $.each(usuarios, function(i, u) { usuarioSelect.append($('<option>', { value: u.idUsuario, text: u.nombre })); }); if (usuarioId) usuarioSelect.val(usuarioId); }, error: function() { usuarioSelect.prop('disabled', true).html('<option value="">Error</option>'); } }); } else { usuarioSelect.prop('disabled', true).html('<option value="">Seleccione un departamento</option>'); } }
        if (idGrupoSel > 0) { cargarSubgrupos(idGrupoSel, idSubgrupoSel); } else { subgrupoSelect.prop('disabled', true).html('<option value="">Seleccione un grupo</option>'); }
        if (idDeptoSel > 0) { cargarUsuarios(idDeptoSel, idUsuarioSel); } else { usuarioSelect.prop('disabled', true).html('<option value="">Seleccione un departamento</option>'); }
        grupoSelect.on('change', function() { cargarSubgrupos($(this).val(), 0); });
        deptoSelect.on('change', function() { cargarUsuarios($(this).val(), 0); });
        $('#exportarExcel').on('click', function(e) { e.preventDefault(); window.location.href = 'exportar_excel.php?' + $('#filtrosForm').serialize(); });
        const filtrosHeader = $('#filtrosHeader'), filtrosContent = $('#filtrosContent'), chevronIcon = filtrosHeader.find('.fa-chevron-down');
        const filtrosAplicados = idGrupoSel > 0 || idSubgrupoSel > 0 || idDeptoSel > 0 || idUsuarioSel > 0 || $('#tipo').val() || $('#estado').val() || $('#empresa').val() || $('#id_codigo').val();
        if (!filtrosAplicados) { filtrosContent.hide(); chevronIcon.addClass('collapsed'); }
        filtrosHeader.on('click', function() { filtrosContent.slideToggle(300); chevronIcon.toggleClass('collapsed'); });
    });
    </script>
</body>
</html>
<?php mysqli_close($link); ?>