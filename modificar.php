<?php
require 'conexion.php';

$mensaje = "";
$usuario_actual = null;
$id_usuario = $_GET['id'] ?? null;

if ($id_usuario) {
    $sql_select = "SELECT * FROM USUARIO WHERE id_usuario = $id_usuario";
    $resultado = $conn->query($sql_select);
    if ($resultado->num_rows == 1) {
        $usuario_actual = $resultado->fetch_assoc();
    } else {
        $mensaje = "<p class='mensaje error'>Usuario no encontrado.</p>";
        $id_usuario = null;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'])) {
    $id_usuario_post = $_POST['id_usuario'];
    $nuevo_usuario = $_POST['usuario'];
    $nueva_password = $_POST['password'];
    $nuevo_id_switch = $_POST['id_switch'];

    $sql_update = "UPDATE USUARIO SET 
                   usuario = '$nuevo_usuario', 
                   password = '$nueva_password', 
                   fk_id_switch = $nuevo_id_switch 
                   WHERE id_usuario = $id_usuario_post";

    if ($conn->query($sql_update) === TRUE) {
        $mensaje = "<p class='mensaje exito'>Usuario <strong>$nuevo_usuario</strong> modificado exitosamente.</p>";
        header("Location: modificar.php?id=$id_usuario_post");
        exit();
    } else {
        $mensaje = "<p class='mensaje error'>Error al modificar: " . $conn->error . "</p>";
    }
}

$sql_switches = "SELECT id_switch, nombre, ip_direccion FROM SWITCH ORDER BY nombre";
$resultado_switches = $conn->query($sql_switches);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Usuario SSH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Modificar Usuario SSH</h2>
    <?php echo $mensaje; ?>

    <?php if ($usuario_actual): ?>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <input type="hidden" name="id_usuario" value="<?php echo $usuario_actual['id_usuario']; ?>">

            <label for="usuario">Usuario SSH:</label>
            <input type="text" id="usuario" name="usuario" value="<?php echo $usuario_actual['usuario']; ?>" required>

            <label for="password">Contraseña:</label>
            <input type="text" id="password" name="password" value="<?php echo $usuario_actual['password']; ?>" required>

            <label for="id_switch">Asignar a Switch:</label>
            <select id="id_switch" name="id_switch" required>
                <?php 
                if ($resultado_switches->num_rows > 0) {
                    while($sw = $resultado_switches->fetch_assoc()) {
                        $selected = ($sw['id_switch'] == $usuario_actual['fk_id_switch']) ? 'selected' : '';
                        echo "<option value='{$sw['id_switch']}' $selected>{$sw['nombre']} ({$sw['ip_direccion']})</option>";
                    }
                }
                ?>
            </select>
            
            <input type="submit" value="Guardar Cambios">
        </form>
    <?php endif; ?>
    
    <a href="index.php" class="volver">← Volver al listado</a>

    <?php $conn->close(); ?>
</body>
</html>
