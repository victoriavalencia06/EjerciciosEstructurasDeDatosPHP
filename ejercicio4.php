<?php require __DIR__ . '/includes/header.php'; ?>

<h2>Pirámide de Asteriscos</h2>
<p>Este programa dibuja una pirámide de asteriscos con el número de filas indicado.</p>

<?php
function piramide($n)
{
    $resultado = "";

    for ($i = 1; $i <= $n; $i++) {
        for ($j = 1; $j <= $n - $i; $j++) {
            $resultado .= "&nbsp;";
        }
        for ($k = 1; $k <= (2 * $i - 1); $k++) {
            $resultado .= "*";
        }
        $resultado .= "<br>";
    }

    return $resultado;
}

$n = 5;
$piramide = piramide($n);
?>

<div class="card">
    <p>Pirámide con <strong><?php echo $n; ?></strong> filas:</p>
    <pre style="font-size:16px; line-height:1.2;"><?php echo $piramide; ?></pre>
</div>