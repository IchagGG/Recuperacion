<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../../inicio.php");
    exit();
}

include("../conexion.php"); 

$idReporte = $_POST['id'];

$borrarQuery = "DELETE FROM contacto_reportes WHERE id = $idReporte";
$conexion->query($borrarQuery);

header("Location: admin-contacto.php");
exit();
?>