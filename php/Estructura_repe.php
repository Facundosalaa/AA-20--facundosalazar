<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$n = 2;
$max = 10;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Estructuras Repetitivas</title>
  <link rel="stylesheet" href="../Css/styles.css">
</head>
<body>
  <div class="container"><div class="card">
    <h1>Tabla del <?php echo $n; ?> con for / while / do-while</h1>

    <h2>For</h2>
    <div class="out">
<?php
for ($i = 1; $i <= $max; $i++) {
  echo $n . " × " . $i . " = " . ($n * $i) . "<br>";
}
?>
    </div>

    <h2>While</h2>
    <div class="out">
<?php
$i = 1;
while ($i <= $max) {
  echo $n . " × " . $i . " = " . ($n * $i) . "<br>";
  $i++;
}
?>
    </div>

    <h2>Do/While</h2>
    <div class="out">
<?php
$i = 1;
do {
  echo $n . " × " . $i . " = " . ($n * $i) . "<br>";
  $i++;
} while ($i <= $max);
?>
    </div>

    <a class="btn" href="../index.php">Volver al índice</a>
  </div></div>
</body>
</html>
