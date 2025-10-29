<?php
session_start();
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'No autorizado']);
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_franquicias':
        $franquicias = getFranchiseData($link);
        echo json_encode(['status' => 'success', 'data' => $franquicias]);
        break;
    // Puedes añadir más acciones aquí para gestionar franquicias (añadir, editar, eliminar)
    default:
        echo json_encode(['status' => 'error', 'message' => 'Acción no válida']);
        break;
}

mysqli_close($link);
?>