<?php
require 'conexion.php'; 

$sql = "SELECT 
            U.id_usuario, 
            U.usuario, 
            S.nombre AS nombre_switch, 
            S.ip_direccion
        FROM 
            USUARIO U
        INNER JOIN 
            SWITCH S ON U.fk_id_switch = S.id_switch
        ORDER BY S.nombre, U.usuario";
        
$resultado = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Conexión SSH Remota</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Conexión SSH a dispositivo de red</h2>

    <form method="post" action="conexion_ssh.php">
        
        <label for="id_usuario">Seleccionar Usuario SSH y Switch:</label>
        <select id="id_usuario" name="id_usuario" required>
            <option value="">-- Seleccione un usuario/switch --</option>
            <?php 
            if ($resultado->num_rows > 0) {
                while($fila = $resultado->fetch_assoc()) {
                    echo "<option value='{$fila['id_usuario']}'>";
                    echo "{$fila['usuario']} @ {$fila['nombre_switch']} ({$fila['ip_direccion']})";
                    echo "</option>";
                }
            } else {
                echo "<option value='' disabled>No hay usuarios registrados</option>";
            }
            ?>
        </select>
        
        <label for="comando">Comando a Ejecutar:</label>
        <input type="text" id="comando" name="comando" value="show version" required>
        
        <input type="submit" value="Ejecutar Comando SSH Remoto">
    </form>
    
    <a href="index.php" class="volver">← Volver al ABM</a>

    <?php $conn->close(); ?>
</body>
</html>
