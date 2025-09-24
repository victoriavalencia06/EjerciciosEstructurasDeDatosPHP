<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Suma de números pares</h2>
<p>Este programa recorre un arreglo de números y calcula la suma de aquellos que son pares.</p>

<?php
$numeros = [20, 44, 47, 3, 9, 16];
$sumaPares = 0;

for ($i = 0; $i < count($numeros); $i++) {
    if ($numeros[$i] % 2 == 0) {
        $sumaPares += $numeros[$i];
    }
}
?>

<div class="card">
    <p>Lista de números:
        <strong>
            <?php echo implode(", ", $numeros); ?>
        </strong>
    </p>
    <p>La suma de los números pares es:
        <strong><?php echo $sumaPares; ?></strong>
    </p>
</div>