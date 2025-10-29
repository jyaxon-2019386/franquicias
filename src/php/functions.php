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
?>