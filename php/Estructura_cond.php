<?php
// Mostrar errores en pantalla mientras probás:
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Ejercicio – Switch</title>
  <link rel="stylesheet" href="../Css/styles.css"><!-- sube un nivel a Css -->
</head>
<body>
  <div class="container"><div class="card">
    <h1>Condicional múltiple (switch)</h1>

    <div class="out">
<?php
    // Genera un número aleatorio entre 1 y 3
    // (random_int es criptográficamente más seguro que rand)
    $num = random_int(1, 3);

    echo "El número generado es: $num\n";
    echo "En letras: ";

    switch ($num) {
      case 1:
        echo "uno";
        break;
      case 2:
        echo "dos";
        break;
      case 3:
        echo "tres";
        break;
      default:
        echo "valor inesperado";
    }

    echo "\n";
?>
    </div>

    <a class="btn" href="../index.php">Volver al índice</a>
  </div></div>
</body>
</html>
