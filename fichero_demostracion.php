
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi primera página PHP</title>
</head>
<body>
    <h1>Bienvenido a la Demostración Práctica</h1>
<?php
$fechaHoy = date('d/m/Y');
$horaActual = date('H:i:s');

/*
 * htmlspecialchars() convierte los caracteres especiales de HTML (<, >, ")
 * en texto normal, para que el navegador no los interprete como etiquetas.
 * Sin esto, un dato del usuario podría colar código que el navegador
 * ejecutaría: eso es un ataque XSS. Por eso nunca se imprime sin escapar.
 */
?>
    <p>Hoy es <?= htmlspecialchars($fechaHoy) ?> y son las <?= htmlspecialchars($horaActual) ?>.</p>
</body>
</html>