<?php
require_once '../src/php/config.php';

// Validar que se recibió un ID de grupo
if (!isset($_GET['grupo_id']) || !is_numeric($_GET['grupo_id'])) {
    echo json_encode([]); // Devolver un array vacío si no es válido
    exit;
}

$grupoId = (int)$_GET['grupo_id'];
$subgrupos = [];

// Consulta preparada para obtener subgrupos de un grupo
$sql = "SELECT idSubgrupo, nombre FROM subgrupo WHERE idGrupo = ? ORDER BY nombre ASC";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $grupoId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $subgrupos[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// Devolver los subgrupos en formato JSON
header('Content-Type: application/json');
echo json_encode($subgrupos);

mysqli_close($link);
?>