<?php
$conexion = new mysqli("localhost", "root", "", "navidad_db");

$nombre = $_POST["nombre"];
$pais = $_POST["pais"];


$conexion->query("INSERT INTO visitante(nombre, pais) VALUES ('$nombre','$pais')");

echo "<h2>Visitante guardado ✔</h2>";
echo "<a href='index.html'>Volver</a>";
?>
