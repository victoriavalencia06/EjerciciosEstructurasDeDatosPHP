<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Lista invertida</h2>
<p>Toma un array de números y devuelve una nueva lista en orden inverso</p>

<?php
function invertirLista($numeros)
{
    $invertida = [];

    for ($i = count($numeros) - 1; $i >= 0; $i--) {
        $invertida[] = $numeros[$i];
    }

    return $invertida;
}

$numeros = [1, 2, 3, 4, 5, 6];
$listaInvertida = invertirLista($numeros);
?>

<div class="card">
    <p><strong>Lista:</strong></p>
    <ul>
        <?php foreach ($numeros as $num) : ?>
            <li><?php echo $num; ?></li>
        <?php endforeach; ?>
    </ul>

    <p><strong>Lista invertida:</strong></p>
    <ul>
        <?php foreach ($listaInvertida as $num) : ?>
            <li><?php echo $num; ?></li>
        <?php endforeach; ?>
    </ul>
</div>