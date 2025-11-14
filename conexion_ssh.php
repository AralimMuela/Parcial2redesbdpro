<?php
require 'conexion.php'; 

$resultado_comando = "No se ha ejecutado ningún comando o faltan datos.";
$comando_ejecutado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'], $_POST['comando'])) {
    $id_usuario = (int)$_POST['id_usuario'];
    $comando_ejecutado = htmlspecialchars($_POST['comando']);
    $sql_credenciales = "SELECT 
                            U.usuario, 
                            U.password, 
                            S.ip_direccion
                        FROM 
                            USUARIO U
                        INNER JOIN 
                            SWITCH S ON U.fk_id_switch = S.id_switch
                        WHERE 
                            U.id_usuario = $id_usuario";

    $resultado = $conn->query($sql_credenciales);

    if ($resultado->num_rows == 1) {
        $datos = $resultado->fetch_assoc();
        $user = $datos['usuario'];
        $pass = $datos['password'];
        $ip = $datos['ip_direccion'];

        $shell_command = "sshpass -p '{$pass}' ssh -o StrictHostKeyChecking=no {$user}@{$ip} '{$comando_ejecutado}' 2>&1";

        $output = shell_exec($shell_command);
        
        if ($output === null) {
            $resultado_comando = "ERROR: La función shell_exec no pudo ejecutarse. Posibles problemas: permisos o comandos no instalados (sshpass/ssh).";
        } else {
            $resultado_comando = "Comando: {$comando_ejecutado}\nEjecutado en: {$ip}\n\nRESULTADO:\n" . $output;
        }

    } else {
        $resultado_comando = "ERROR: No se encontraron las credenciales en la base de datos.";
    }

} else {
    header("Location: ssh_form.php");
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado SSH</title>
    <style> 
        body { font-family: Arial, sans-serif; margin: 20px; } 
        .resultado { border: 1px solid #ccc; padding: 15px; background-color: #f9f9f9; white-space: pre-wrap; margin-top: 15px; }
    </style>
</head>
<body>

    <h2>Resultado de la Ejecución Remota SSH</h2>
    
    [cite: 90]
    <div class="resultado">
        <?php echo $resultado_comando; ?>
    </div>

    <br>
    <a href="ssh_form.php">← Intentar otra conexión</a> | 
    <a href="index.php">← Volver al ABM</a>

</body>
</html>