<?php
session_start();
include("Conexion.php");

$correoIngresado = $_POST['email'] ?? '';
$claveIngresada = $_POST['password'] ?? '';

$consultaAuth = "SELECT * FROM usuarios WHERE email=? AND password=?";
$sentencia = mysqli_prepare($conexion, $consultaAuth);

mysqli_stmt_bind_param($sentencia, "ss", $correoIngresado, $claveIngresada);
mysqli_stmt_execute($sentencia);
$resultadoAuth = mysqli_stmt_get_result($sentencia);

if ($filaUsuario = mysqli_fetch_assoc($resultadoAuth)) {

    $_SESSION['usuario'] = $filaUsuario['email'];
    $_SESSION['rol'] = $filaUsuario['rol'];

    header("Location: ../inicio.php");
    exit();

} else {
    echo "<script>alert('Datos incorrectos');location.href='login.php';</script>";
}
?>