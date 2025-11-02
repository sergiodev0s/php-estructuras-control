<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<h2>Ejemplos de Arreglos</h2>

<?php
// Indexado
$colores = ["Rojo", "Verde", "Azul"];
echo "<h3>Arreglo Indexado</h3>";
foreach ($colores as $color) {
  echo "<p>Color: $color</p>";
}

// Asociativo
$usuario = ["nombre" => "Sergio", "edad" => 25];
echo "<h3>Arreglo Asociativo</h3>";
foreach ($usuario as $clave => $valor) {
  echo "<p>$clave: $valor</p>";
}

// Multidimensional
$productos = [
  ["nombre" => "Chips", "precio" => 15],
  ["nombre" => "Soda", "precio" => 20],
  ["nombre" => "Galletas", "precio" => 12],
  ["nombre" => "Agua", "precio" => 10]
];

echo "<table border='1'><tr><th>Producto</th><th>Precio</th></tr>";
foreach ($productos as $producto) {
  echo "<tr><td>{$producto['nombre']}</td><td>\${$producto['precio']}</td></tr>";
}
echo "</table>";
?>

<?php include('includes/footer.php'); ?>
