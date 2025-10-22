<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$is_post = ($_SERVER['REQUEST_METHOD'] === 'POST');

$nombre_raw = $is_post ? ($_POST['nombre'] ?? '') : '';
$edad_raw   = $is_post ? ($_POST['edad'] ?? null) : null;

$nombre = htmlspecialchars($nombre_raw, ENT_QUOTES, 'UTF-8');
$edad   = ($edad_raw === null || $edad_raw === '') ? null
        : filter_var($edad_raw, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

$errores = [];
if ($is_post) {
  if ($nombre === '') $errores[] = 'Ingresá un nombre válido.';
  if ($edad === false || $edad === null) $errores[] = 'Ingresá una edad válida (entero ≥ 0).';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Ejercicio 9 - Formulario y Resultado</title>
  <link rel="stylesheet" href="../Css/styles.css">
</head>
<body>
  <div class="container"><div class="card">
<?php if (!$is_post || $errores): ?>
    <h1>Formulario</h1>

    <?php if ($errores): ?>
      <ul class="errors">
        <?php foreach ($errores as $e): ?>
          <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" action="">
      <label>
        Ingrese su Nombre:
        <input type="text" name="nombre" value="<?= $nombre ?>" required>
      </label>
      <label>
        Ingrese su Edad:
        <input type="number" name="edad" value="<?= ($edad_raw !== null ? htmlspecialchars((string)$edad_raw, ENT_QUOTES, 'UTF-8') : '') ?>" min="0" step="1" required>
      </label>
      <input type="submit" value="Enviar">
    </form>

    <p><a class="btn" href="../index.php">Volver al índice</a></p>

<?php else: ?>
    <h1>Resultado</h1>
    <p>El nombre ingresado es: <strong><?= $nombre ?></strong></p>
    <p>La edad ingresada es: <strong><?= (int)$edad ?></strong></p>
    <p>
      <?= ($edad >= 18)
        ? "<strong>{$nombre} es mayor de edad.</strong>"
        : "<strong>{$nombre} es menor de edad.</strong>"; ?>
    </p>
    <p><a class="btn" href="../index.php">Volver al índice</a></p>
<?php endif; ?>
  </div></div>
</body>
</html>
