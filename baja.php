<?php
require 'conexion.php';

if (isset($_GET['id'])) {
    $id_usuario = $_GET['id'];
    $sql_delete = "DELETE FROM USUARIO WHERE id_usuario = $id_usuario";

    if ($conn->query($sql_delete) === TRUE) {
        $mensaje = "<p class='mensaje exito'>Usuario con ID $id_usuario eliminado exitosamente.</p>";
    } else {
        $mensaje = "<p class='mensaje error'>Error al eliminar usuario: " . $conn->error . "</p>";
    }
} else {
    $mensaje = "<p class='mensaje error'>ID de usuario no especificado.</p>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Baja de Usuario SSH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Resultado de la Baja</h2>
    <?php echo $mensaje; ?>
    <a href="index.php" class="volver">← Volver al listado</a>
</body>
</html>
