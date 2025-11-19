<?php
require "conexion.php";

if (isset($_POST['boton'])) {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $psw1  = filter_input(INPUT_POST, 'psw1');
    $psw2  = filter_input(INPUT_POST, 'psw2');

    if ($psw1 === $psw2) {
        $consulta = $conexion->prepare("SELECT COUNT(*) FROM usuarios WHERE email = :email");
        $consulta->bindParam(':email', $email);
        $consulta->execute();

        if ($consulta->fetchColumn() > 0) {
            echo "<script>alert('Este email ya está registrado');</script>";
            echo "<p><a href='login.php'>Ir a iniciar sesión</a></p>";
        } else {
            $fecha    = date('Y-m-d H:i:s');
            $insertar = $conexion->prepare("INSERT INTO usuarios (email, password, fechaRegistro) 
                                            VALUES (:email, :password, :fecha)");
            $insertar->bindParam(':email', $email);
            $insertar->bindParam(':password', $psw1);
            $insertar->bindParam(':fecha', $fecha);

            if ($insertar->execute()) {
                echo "<script>
                    alert('El usuario se creó correctamente');
                    window.location.href = 'panel.php';
                </script>";
            } else {
                echo "<script>alert('Hubo un error al crear el usuario');</script>";
            }
        }
    } else {
        echo "<script>alert('Las contraseñas deben coincidir');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro | Webgenerator</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        h1 {
            font-size: 20px;
        }
        form {
            margin-bottom: 10px;
        }
        input[type="email"], 
        input[type="password"] {
            margin: 5px 0;
            padding: 5px;
            width: 200px;
        }
        input[type="submit"] {
            margin-top: 8px;
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <h1>Registrarse es simple</h1>

    <form method="post">
        <label for="email">Ingrese su email</label><br>
        <input type="email" name="email" id="email" required><br>

        <label for="psw1">Ingrese su contraseña</label><br>
        <input type="password" name="psw1" id="psw1" required><br>

        <label for="psw2">Repetir contraseña</label><br>
        <input type="password" name="psw2" id="psw2" required><br>
        
        <input type="submit" value="Registrarse" name="boton">
    </form>

    <a href="login.php">¿Ya tenés cuenta? Iniciá sesión</a>
</body>
</html>
