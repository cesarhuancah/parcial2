<?php

echo "<h1>Pedido recibido en Heladería Doña Nieve</h1>";

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$sabores = $_POST['sabores'];

echo "<p><strong>Nombre completo:</strong> " . $nombre . "</p>";
echo "<p><strong>Correo electrónico:</strong> " . $correo . "</p>";
echo "<p><strong>Sabores solicitados:</strong> " . $sabores . "</p>";

$carta = [
    "Cono simple - Bs 8",
    "Copa doble - Bs 15",
    "Litro para llevar - Bs 35"
];

echo "<h3>Nuestra Carta:</h3>";
echo "<ul>";
foreach ($carta as $item) {
    echo "<li>" . $item . "</li>";
}
echo "</ul>";

echo "<p>Te atiende Cesar Huanca Huchani.</p>";
?>
