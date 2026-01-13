<?php
session_start();
include("Conexion.php");

$nombreUser = $_POST['nombre'];
$correoUser = $_POST['email'];
$passUser = $_POST['password'];

// Verificar si el correo ya existe (variable cambiada)
$checkDuplicado = "SELECT * FROM usuarios WHERE email = '$correoUser'";
$resValidacion = mysqli_query($conexion, $checkDuplicado);

if (mysqli_num_rows($resValidacion) > 0) {
    echo "<script>
            alert('Este correo ya está registrado');
            window.location.href='registro.php';
          </script>";
    exit();
}

// Guardar usuario (variable query cambiada)
$insertarUser = "INSERT INTO usuarios (nombre, email, password)
                 VALUES ('$nombreUser', '$correoUser', '$passUser')";

if (mysqli_query($conexion, $insertarUser)) {
    $_SESSION['usuario'] = $correoUser;
    header("Location: ../inicio.php");
    exit();
} else {
    echo "Error al registrar";
}
?>