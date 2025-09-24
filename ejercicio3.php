<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Frecuencia de Caracteres</h2>
<p>Este programa analiza una cadena de texto y cuenta cuántas veces aparece cada carácter.</p>

<?php
function frecuenciaCaracteres($texto)
{
    $frecuencia = [];

    for ($i = 0; $i < strlen($texto); $i++) {
        $caracter = $texto[$i];

        if (isset($frecuencia[$caracter])) {
            $frecuencia[$caracter]++;
        } else {
            $frecuencia[$caracter] = 1;
        }
    }

    return $frecuencia;
}

$texto = "naranja";
$resultado = frecuenciaCaracteres($texto);
?>

<div class="card">
    <p>Texto analizado: <strong><?php echo $texto; ?></strong></p>
    <p>Frecuencia de cada carácter:</p>
    <ul>
        <?php foreach ($resultado as $caracter => $conteo) : ?>
            <li><?php echo "'$caracter' aparece $conteo vez/veces"; ?></li>
        <?php endforeach; ?>
    </ul>
</div>