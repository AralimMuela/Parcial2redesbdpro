<?php
require 'conexion.php'; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios SSH - ITSP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2>Panel de Gestión de Usuarios SSH</h2>
    <p>
    <button  class="boton-alta"><a class="boton-alta" href="alta.php"><strong> ⇧ Dar de Alta Nuevo Usuario SSH ⇧</strong></a></button>
    </p>

    <?php
    $sql = "SELECT 
                U.id_usuario, 
                U.usuario, 
                U.password, 
                S.nombre AS nombre_switch, 
                S.ip_direccion
            FROM 
                USUARIO U
            INNER JOIN 
                SWITCH S ON U.fk_id_switch = S.id_switch";
                
    $resultado = $conn->query($sql);
    ?>

    <h3>Listado de Usuarios SSH</h3>
    
    <?php if ($resultado->num_rows > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Usuario SSH</th>
                <th>Password</th>
                <th>Asignado a Switch</th>
                <th>IP</th>
                <th>Acciones</th>
            </tr>
            <?php while($fila = $resultado->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $fila['id_usuario']; ?></td>
                    <td><?php echo $fila['usuario']; ?></td>
                    <td><?php echo $fila['password']; ?></td>
                    <td><?php echo $fila['nombre_switch']; ?></td>
                    <td><?php echo $fila['ip_direccion']; ?></td>
                    <td>
                        <a href="modificar.php?id=<?php echo $fila['id_usuario']; ?>">Modificar</a> |
                        <a href="baja.php?id=<?php echo $fila['id_usuario']; ?>" 
                           onclick="return confirm('¿Estás seguro de eliminar al usuario <?php echo $fila['usuario']; ?>?');">Baja</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No hay usuarios SSH registrados en la base de datos.</p>
    <?php endif; ?>

    <?php $conn->close(); ?>
</body>
</html>
