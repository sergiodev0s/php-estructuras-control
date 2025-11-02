<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<h2>Ejemplos de Condicionales</h2>
<img src="img/condicionales.png" alt="Condicionales en PHP" width="800">

<?php
$edad = 20;

if ($edad < 18) {
  echo "<p>Eres menor de edad.</p>";
} elseif ($edad == 18) {
  echo "<p>Tienes justo 18 años.</p>";
} else {
  echo "<p>Eres mayor de edad.</p>";
}

$dia = "lunes";

switch ($dia) {
  case "lunes":
    echo "<p>Inicio de semana.</p>";
    break;
  case "viernes":
    echo "<p>¡Ya casi es fin de semana!</p>";
    break;
  default:
    echo "<p>Día normal.</p>";
}
?>

<?php include('includes/footer.php'); ?>
