<?php
require_once '../src/php/config.php';

// Validar que se recibió un ID de departamento
if (!isset($_GET['departamento_id']) || !is_numeric($_GET['departamento_id'])) {
    echo json_encode([]); // Devolver un array vacío si no es válido
    exit;
}

$departamentoId = (int)$_GET['departamento_id'];
$usuarios = [];

// Consulta preparada para obtener usuarios de un departamento
$sql = "SELECT idUsuario, nombre FROM usuario WHERE idDepartamento = ? ORDER BY nombre ASC";

if ($stmt = mysqli_prepare($link, $sql)) {
    mysqli_stmt_bind_param($stmt, "i", $departamentoId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $usuarios[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// Devolver los usuarios en formato JSON
header('Content-Type: application/json');
echo json_encode($usuarios);

mysqli_close($link);
?>