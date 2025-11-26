
<?php
$conexion = new mysqli("localhost", "root", "", "navidad_db");

$nombre = $_POST["nombre"];
$mensaje = $_POST["mensaje"];

$conexion->query("INSERT INTO cartas(nombre, mensaje) VALUES ('$nombre','$mensaje')");

echo "<h2>Carta enviada 🎄✔</h2>";
echo "<a href='index.html'>Volver</a>";
?>
