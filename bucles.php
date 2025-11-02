<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<h2>Ejemplos de Bucles</h2>
<img src="img/bucles-engranajes.png" alt="Bucles en PHP" width="600

<?php
echo "<h3>For</h3>";
for ($i = 1; $i <= 5; $i++) {
  echo "<p>Iteración $i</p>";
}

echo "<h3>While</h3>";
$j = 1;
while ($j <= 3) {
  echo "<p>While $j</p>";
  $j++;
}

echo "<h3>Foreach</h3>";
$frutas = ["Manzana", "Banana", "Uva"];
foreach ($frutas as $fruta) {
  echo "<p>Fruta: $fruta</p>";
}
?>

<?php include('includes/footer.php'); ?>
