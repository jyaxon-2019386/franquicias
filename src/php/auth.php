<?php
session_start();
require_once 'config.php';

$username = $password = "";
$username_err = $password_err = $login_err = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // Validar usuario
    if(empty(trim($_POST["username"]))){
        $username_err = "Por favor, ingresa tu usuario.";
    } else{
        $username = trim($_POST["username"]);
    }

    // Validar contraseña
    if(empty(trim($_POST["password"]))){
        $password_err = "Por favor, ingresa tu contraseña.";
    } else{
        $password = trim($_POST["password"]);
    }

    // Validar credenciales
    if(empty($username_err) && empty($password_err)){
        // Cambiado de 'users' a 'usuario' según tu script anterior
        // Y el campo de la contraseña debe ser 'password' según tu imagen
        $sql = "SELECT idUsuario, user, password FROM usuario WHERE user = ?";

        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $param_username);
            $param_username = $username;

            if(mysqli_stmt_execute($stmt)){
                mysqli_stmt_store_result($stmt);

                if(mysqli_stmt_num_rows($stmt) == 1){
                    // Aquí se enlaza el resultado: id, user, y la contraseña en texto plano (plain_password)
                    mysqli_stmt_bind_result($stmt, $id, $username_db, $plain_password);
                    if(mysqli_stmt_fetch($stmt)){
                        // *** CAMBIO CLAVE AQUÍ: Comparación de texto plano ***
                        if($password === $plain_password){ // Compara directamente la contraseña ingresada con la de la DB
                            // Contraseña correcta, iniciar sesión
                            $_SESSION["loggedin"] = true;
                            $_SESSION["id"] = $id;
                            $_SESSION["username"] = $username_db; // Usar el nombre de usuario de la DB por si hay diferencias de mayúsculas/minúsculas

                            header("location: ../public/dashboard.php"); // Redirigir al dashboard
                            exit(); // Es importante usar exit() después de un header()
                        } else{
                            $login_err = "Usuario o contraseña inválidos.";
                        }
                    }
                } else{
                    $login_err = "Usuario o contraseña inválidos.";
                }
            } else{
                echo "¡Ups! Algo salió mal. Por favor, inténtalo de nuevo más tarde.";
            }

            mysqli_stmt_close($stmt);
        }
    }

    mysqli_close($link);
}
?>