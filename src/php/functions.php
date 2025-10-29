<?php
function isLoggedIn() {
    return isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("location: ../public/index.php"); // Redirigir al login
        exit;
    }
}

function getFranchiseData($link) {
    $data = [];
    $sql = "SELECT * FROM franquicia"; // Cambiar
    if ($result = mysqli_query($link, $sql)) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
        mysqli_free_result($result);
    }
    return $data;
}

/**
 * Función genérica para obtener datos de una tabla de catálogo.
 * @param mysqli $link Objeto de conexión a la base de datos.
 * @param string $tabla El nombre de la tabla (ej. 'grupo').
 * @param string $idCol El nombre de la columna del ID (ej. 'idGrupo').
 * @param string $nombreCol El nombre de la columna del nombre/descripción (ej. 'nombre').
 * @return array Un array de items del catálogo.
 */
function getCatalogo($link, $tabla, $idCol, $nombreCol) {
    $sql = "SELECT $idCol, $nombreCol FROM $tabla ORDER BY $nombreCol ASC";
    $result = mysqli_query($link, $sql);
    $items = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $items[] = $row;
        }
    } else {
        // Opcional: registrar el error si la consulta falla
        error_log("Error en getCatalogo para la tabla $tabla: " . mysqli_error($link));
    }
    return $items;
}

?>