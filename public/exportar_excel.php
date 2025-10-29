<?php
session_start();
require_once '../src/php/config.php';
require_once '../src/php/functions.php';

// Esta función es una copia de la de activos.php para mantener la consistencia del filtro
function getActivosFiltradosParaExportar($link) {
    // La consulta y la lógica de filtrado son idénticas a las de la página principal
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
    $activos = [];
    if ($result) { while ($row = mysqli_fetch_assoc($result)) { $activos[] = $row; } }
    return $activos;
}

$activos = getActivosFiltradosParaExportar($link);

// --- INICIO DE LA MODIFICACIÓN PARA EXCEL (.xls) ---

// 1. Preparar las cabeceras para la descarga de un archivo .xls
$filename = "Reporte_Activos_" . date('Y-m-d') . ".xls";
header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");

// 2. Crear el contenido HTML de la tabla
$html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">
<head>
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Activos</x:Name>
                    <x:WorksheetOptions>
                        <x:DisplayGridlines/>
                    </x:WorksheetOptions>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
    <meta http-equiv="content-type" content="application/vnd.ms-excel; charset=UTF-8">
</head>
<body>
    <table border="1">';

// Cabeceras de la tabla (en negrita para mejor apariencia)
$html .= '<thead><tr>
    <th><b>ID</b></th>
    <th><b>Descripción</b></th>
    <th><b>Usuario</b></th>
    <th><b>Estado</b></th>
    <th><b>Tipo</b></th>
    <th><b>Empresa</b></th>
    <th><b>F. Compra</b></th>
    <th><b>Valor</b></th>
    <th><b>FPC</b></th>
    <th><b>F. Depreciación</b></th>
    <th><b>% Dep</b></th>
    <th><b>Dep. Acumulada</b></th>
    <th><b>V. Residual</b></th>
    <th><b>Valor Libros</b></th>
    <th><b>Subgrupo</b></th>
    <th><b>Grupo</b></th>
    <th><b>Código</b></th>
</tr></thead>';

// Cuerpo de la tabla
$html .= '<tbody>';
if (!empty($activos)) {
    foreach ($activos as $activo) {
        $html .= '<tr>';
        // Usamos htmlspecialchars para asegurar que los datos no rompan el HTML
        foreach ($activo as $valor) {
            $html .= '<td>' . htmlspecialchars($valor) . '</td>';
        }
        $html .= '</tr>';
    }
} else {
    $html .= '<tr><td colspan="17">No hay activos registrados.</td></tr>';
}
$html .= '</tbody></table></body></html>';

// 3. Imprimir el contenido HTML
echo $html;

// --- FIN DE LA MODIFICACIÓN ---

mysqli_close($link);
exit();
?>