<?php
include "layout.php";
$numeros = ["", "", "", "", ""];
$maior = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["numeros"]) && is_array($_POST["numeros"])) {
        $numeros = $_POST["numeros"];
        $numerosValidos = [];

        foreach ($numeros as $indice => $numero) {
            if (!empty(trim($numero))) {
                $valor = str_replace(",", ".", trim($numero));
                $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT);
                if ($filtrado === false) {
                    $erros[] = "Número " . ($indice + 1) . " inválido.";
                } else {
                    $numerosValidos[] = $filtrado;
                }
            } else {
                $erros[] = "Número " . ($indice + 1) . " é obrigatório.";
            }
        }

        if (count($erros) == 0) {
            $maior = $numerosValidos[0];
            foreach ($numerosValidos as $numero) {
                if ($numero > $maior) {
                    $maior = $numero;
                }
            }
        }
    }
}

iniciarPagina("15. Encontrar o Maior Valor");
mostrarErros($erros);

if ($maior !== null) {
    echo "<div class='resultado'>O maior número digitado foi: <strong>$maior</strong></div>";
}
?>

<form method="post">
    <?php for ($i = 0; $i < 5; $i++): ?>
        <label>Número <?= $i + 1 ?></label>
        <input type="text" name="numeros[]" value="<?= htmlspecialchars($numeros[$i] ?? "") ?>">
    <?php endfor; ?>

    <input type="submit" value="Encontrar Maior">
</form>

<?php finalizarPagina(); ?>
