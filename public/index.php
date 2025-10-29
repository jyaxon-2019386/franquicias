<?php
require_once '../src/php/auth.php'; // Incluir el script de autenticación

$username = $_POST['username'] ?? '';
$username_err = $username_err ?? '';
$password_err = $password_err ?? '';
$login_err = $login_err ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Gestión de Franquicias</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/style.css"> 
    <link rel="icon" type="image/png" href="../public/img/favicon.png" sizes="32x32">

</head>
<body class="login-page-body"> <div class="login-container-split">
        
        <div class="login-split-left">
            <div class="left-content" style="text-align: center;">
                
                <h2>Tu Centro de Control de Franquicias</h2>
                <p>Administra todas tus sucursales desde un solo lugar.</p>
            </div>
        </div>

        <div class="login-split-right">
            <div class="right-content-wrapper">
                
                <div class="login-header">
                    <img src="https://grupoeconsa.com/wp-content/uploads/2025/05/circles-bg.png" alt="Icono del Sistema" class="login-logo-form">
                    <h2>Acceso al Portal</h2>
                    <p>Ingresa tus credenciales para acceder al sistema.</p>
                </div>

                <?php
                if(!empty($login_err)){
                    echo '<div class="alert alert-danger">' . $login_err . '</div>';
                }
                ?>

                <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="login-form">
                    
                    <div class="form-group">
                        <label for="username">Usuario</label> 
                        <div class="input-group">
                            <input type="text" id="username" name="username" class="form-control <?php echo (!empty($username_err)) ? 'is-invalid' : ''; ?>" value="<?php echo htmlspecialchars($username); ?>" placeholder="Tu usuario asignado">
                            <i class="fa-solid fa-at input-icon"></i>
                        </div>
                        <span class="invalid-feedback"><?php echo $username_err; ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>" placeholder="Tu contraseña">
                            <i class="fa-solid fa-lock input-icon"></i>
                        </div>
                        <span class="invalid-feedback"><?php echo $password_err; ?></span>
                    </div>
                    
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary" value="Acceder">
                    </div>

                </form>

            </div>
        </div>
    </div>

</body>
</html>