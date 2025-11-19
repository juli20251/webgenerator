<?php
session_start();

if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit();
}

require "conexion.php";
$idUsuario = $_SESSION['idUsuario'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Archivos</title>
</head>
<body>
    <h1>Bienvenido a tu panel</h1>
    <a href="logout.php">Cerrar sesión de <?php echo $idUsuario; ?></a>

    <br><br>
    <form method="post">
        <label for="crear">Generar Web de:</label>
        <input type="text" id="crear" name="crear" required>
        <input type="submit" name="boton" value="Crear Web">
    </form>
    <hr><br>

<?php
// Selección según tipo de usuario
if (isset($_SESSION['email']) && $_SESSION['email'] === "admin@server.com") {
    $consulta = $conexion->prepare("SELECT idWeb, idUsuario, dominio, fechaCreacion FROM webs");
} else {
    $consulta = $conexion->prepare("SELECT idWeb, dominio, fechaCreacion FROM webs WHERE idUsuario = :idUsuario");
    $consulta->bindParam(':idUsuario', $idUsuario);
}
$consulta->execute();
$datos = $consulta->fetchAll(PDO::FETCH_ASSOC);

// Nueva web 
$nombreWeb = filter_input(INPUT_POST, 'crear', FILTER_SANITIZE_STRING);
$dominio = $idUsuario . $nombreWeb;
$fechaCreacion = date('Y-m-d H:i:s');

// Tabla de webs
echo "<table border='1' cellspacing='0' cellpadding='5'>
<tr bgcolor='#e0e0e0'>
    <th>ID_Web</th>";
    if (isset($_SESSION['email']) && $_SESSION['email'] === "admin@server.com") {
        echo "<th>ID_Admin</th>";
    }
echo "  <th>Nombre</th>
    <th>Fecha</th>
    <th>Descargar</th>
    <th>Eliminar</th>
</tr>";

foreach ($datos as $elemento) {
    echo "<tr>
        <td>".$elemento['idWeb']."</td>";
    if (isset($_SESSION['email']) && $_SESSION['email'] === "admin@server.com") {
        echo "<td>".$elemento['idUsuario']."</td>";
    }
    echo "
        <td><a href='".$elemento['dominio']."/index.php'>".$elemento['dominio']."</a></td>
        <td>".$elemento['fechaCreacion']."</td>
        <td>
            <form method='post'>
                <input type='hidden' name='dominioDescarga' value='".$elemento['dominio']."'>
                <input type='submit' name='btnDescargar' value='Descargar web'>
            </form>
        </td>
        <td>
            <form method='post'>
                <input type='hidden' name='dominioEliminar' value='".$elemento['dominio']."'>
                <input type='submit' name='btnEliminar' value='Eliminar'>
            </form>
        </td>
    </tr>";
}
echo "</table>";

// Descargar web
if (isset($_POST['btnDescargar'])) {
    $dominioDescargar = $_POST['dominioDescarga'];
    shell_exec("zip -r " . escapeshellarg($dominioDescargar.".zip") . " " . escapeshellarg($dominioDescargar));
    $archivo = "./$dominioDescargar.zip";

    if (file_exists($archivo)) {
        header('Content-Disposition: attachment; filename="'.basename($archivo).'"');
        readfile($archivo);
        exit;
    } else {
        echo "<script>alert('Hubo un error al descargar el archivo');</script>";
    }
}

// Eliminar web
if (isset($_POST['btnEliminar'])) {
    $dominioEliminar = $_POST['dominioEliminar'];
    $archivoZip = "./$dominioEliminar.zip";
    $carpeta = "./$dominioEliminar";

    if (is_dir($carpeta)) {
        shell_exec("rm -rf " . escapeshellarg($carpeta));
        if (file_exists($archivoZip)) unlink($archivoZip);

        $consulta = $conexion->prepare("DELETE FROM webs WHERE dominio = :dominioEliminar");
        $consulta->bindParam(':dominioEliminar', $dominioEliminar);
        $consulta->execute();

        echo "<script>
            alert('Se ha eliminado la web');
            window.location.href = 'panel.php';
        </script>";
    } else {
        echo "<script>alert('Ocurrió un error al eliminar la web');</script>";
    }
}

// Crear nueva web
if (isset($_POST['boton'])) {
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM webs WHERE dominio = :dominio");
    $consulta->bindParam(':dominio', $dominio);
    $consulta->execute();

    if ($consulta->fetchColumn() == 0) {
        $insert = $conexion->prepare("INSERT INTO webs (idUsuario, dominio, fechaCreacion) 
                                      VALUES (:idUsuario, :dominio, :fechaCreacion)");
        $insert->bindParam(':idUsuario', $idUsuario);
        $insert->bindParam(':dominio', $dominio);
        $insert->bindParam(':fechaCreacion', $fechaCreacion);

        if ($insert->execute()) {
            echo "<script>
                alert('Dominio registrado correctamente');
                window.location.href = 'panel.php';
            </script>";
            shell_exec("./wix.sh " . escapeshellarg($dominio));
        } else {
            echo "<script>alert('Ocurrió un error al registrar el dominio');</script>";
        }
    } else {
        echo "<script>alert('Dominio ya registrado, ingrese otro nombre');</script>";
    }
}
?>
</body>
</html>
