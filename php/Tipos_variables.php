<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tipos de variables</title>
  <link rel="stylesheet" href="../Css/styles.css">
</head>
<body>
  <div class="container"><div class="card">
    <h1>Tipos de variables</h1>
    <div class="out">
<?php
$int = 10;
$double = 10.5;
$string = "String";
$boolean = true;

echo "Variable Int: $int<br>";
echo "Variable Double: $double<br>";
echo "Variable String: $string<br>";
echo "Variable Boolean: " . ($boolean ? "true" : "false") . "<br>";
?>
    </div>
    <a class="btn" href="../index.php">Volver al índice</a>
  </div></div>
</body>
</html>
