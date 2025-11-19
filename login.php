<?php
require "conexion.php";

if (isset($_POST['boton'])) {
    session_start();

    $email = filter_input(INPUT_POST, 'email');
    $password = filter_input(INPUT_POST, 'password');

    $consulta = $conexion->prepare("SELECT * FROM usuarios WHERE email = :email AND password = :password");
    $consulta->execute([
        ':email'    => $email,
        ':password' => $password
    ]);

    if ($consulta->rowCount() < 1) {
        echo "<script>alert('Email o contraseña incorrectas');</script>";
    } else {
        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        $_SESSION['email']     = $email;
        $_SESSION['idUsuario'] = $fila['idUsuario'];

        echo "<script>
            alert('Se inició sesión correctamente');
            window.location.href = 'panel.php';
        </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Webgenerator</title>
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
    <h1>Webgenerator - Julian Yael Waszczuk Chiesi</h1>
    
    <form method="post" action="">
        <label for="email">Ingrese su email</label><br>
        <input type="email" id="email" name="email" required><br>

        <label for="password">Ingrese su contraseña</label><br>
        <input type="password" id="password" name="password" required><br>

        <input type="submit" value="Ingresar" name="boton">
    </form>

    <a href="./register.php">¿No tenés cuenta? Registrate</a>
</body>
</html>
