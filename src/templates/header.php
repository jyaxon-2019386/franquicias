<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gestión de Franquicias</title>

    <!-- Favicon corregido a ruta absoluta desde la raíz del dominio -->
    <link rel="icon" type="image/png" href="/img/favicon.png" sizes="32x32">
    <!-- Para Android Chrome -->
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#ffffff"> 

    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<div class="top-header">
    <div class="breadcrumb">
        <a href="#">Franquicias</a>
        <span>/</span>
        <span>Dashboard</span>
    </div>

    <div class="top-right-menu">
        <div class="icon-btn">
            <i class="fas fa-bell"></i>
        </div>
        <div class="user-dropdown" id="userDropdown">
            <div class="user-dropdown-toggle">
                <div class="user-dropdown-avatar">
                    <?php echo strtoupper(substr($_SESSION["username"], 0, 1)); ?>
                </div>
                <span class="user-dropdown-name"><?php echo htmlspecialchars($_SESSION["username"]); ?></span>
                <i class="fas fa-chevron-down"></i>
            </div>
            <!-- Opciones del menú de usuario (se mostrarán con JS) -->
            <!-- <div class="user-dropdown-menu">
                <a href="#">Perfil</a>
                <a href="#">Ajustes</a>
                <a href="../src/php/logout.php">Salir</a>
            </div> -->
        </div>
    </div>
</div>