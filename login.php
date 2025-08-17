<?php

header('Content-Type: application/json');

$correo = $_POST['email'] ?? '';
$contrasena = $_POST['password'] ?? '';

if (empty($correo) || empty($contrasena)) {
    echo json_encode([
        'Resultado' => 0,
        'Mensaje' => '⚠️ Por favor rellena todos los campos'
    ]);
    exit; 
}

$servidor = "localhost";
$usuario = "root"; 
$clave = ""; 
$basedatos = "login_php";

$conexion = new mysqli($servidor, $usuario, $clave, $basedatos);

if ($conexion->connect_error) {
    echo json_encode(['Resultado' => 0, 'Mensaje' => 'Error de conexión']);
    exit;
}

$storedProcedure = $conexion->prepare("CALL LoginUsuario(?, ?)");
$storedProcedure->bind_param("ss", $correo, $contrasena);
$storedProcedure->execute();

$resultado = $storedProcedure->get_result();
$datos = $resultado->fetch_assoc();

echo json_encode($datos);

$storedProcedure->close();
$conexion->close();
?>
