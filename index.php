<?php
session_start();
if (!isset($_SESSION['visitas'])) {
  $_SESSION['visitas'] = 1;
} else {
  $_SESSION['visitas']++;
}
?>
<p>Has visitado esta página <?php echo $_SESSION['visitas']; ?> veces.</p>

<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<h1>Bienvenido al sitio de ejemplos PHP</h1>
<img src="img/portada-estructuras.png" alt="Estructuras de Control y Arreglos en PHP" width="600">


<?php
  $descripcion = "Este sitio muestra ejemplos básicos de PHP.";
  echo "<p>$descripcion</p>";

  echo "<p>Fecha actual: " . date("d/m/Y") . "</p>";

  $paginas = ["index.php", "condicionales.php", "bucles.php", "arreglos.php"];
  echo "<p>Total de páginas: " . count($paginas) . "</p>";
?>

<?php include('includes/footer.php'); ?>
