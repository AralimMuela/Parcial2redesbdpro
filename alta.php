<?php
require 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];
    $fk_id_switch = $_POST['id_switch'];

    $sql_insert = "INSERT INTO USUARIO (usuario, password, fk_id_switch) 
                   VALUES ('$usuario', '$password', $fk_id_switch)";

    if ($conn->query($sql_insert) === TRUE) {
        $mensaje = "<p class='mensaje exito'>Usuario <strong>$usuario</strong> creado exitosamente.</p>";
    } else {
        $mensaje = "<p class='mensaje error'>Error al crear usuario: " . $conn->error . "</p>";
    }
}

$sql_switches = "SELECT id_switch, nombre, ip_direccion FROM SWITCH ORDER BY nombre";
$resultado_switches = $conn->query($sql_switches);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alta de Usuario SSH</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Dar de Alta Nuevo Usuario SSH</h2>
    <?php echo $mensaje; ?>

    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <label for="usuario">Usuario SSH:</label>
        <input type="text" id="usuario" name="usuario" required>

        <label for="password">Contraseña:</label>
        <input type="text" id="password" name="password" required>

        <label for="id_switch">Asignar a Switch:</label>
        <select id="id_switch" name="id_switch" required>
            <option value="">-- Seleccione un Switch --</option>
            <?php 
            if ($resultado_switches->num_rows > 0) {
                while($sw = $resultado_switches->fetch_assoc()) {
                    echo "<option value='{$sw['id_switch']}'>{$sw['nombre']} ({$sw['ip_direccion']})</option>";
                }
            } else {
                echo "<option value='' disabled>No hay switches registrados</option>";
            }
            ?>
        </select>
        
        <input type="submit" value="Guardar Usuario">
    </form>
    
    <a href="index.php" class="volver">← Volver al listado</a>

    <?php $conn->close(); ?>
</body>
</html>
