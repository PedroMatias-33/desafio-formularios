<?php
include "layout.php";
$notas = ["", "", "", "", ""];
$media = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["notas"]) && is_array($_POST["notas"])) {
        $notas = $_POST["notas"];
        $notasValidas = [];

        foreach ($notas as $indice => $nota) {
            if (!empty(trim($nota))) {
                $valor = str_replace(",", ".", trim($nota));
                $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 10]]);
                if ($filtrado === false) {
                    $erros[] = "Nota " . ($indice + 1) . " inválida.";
                } else {
                    $notasValidas[] = $filtrado;
                }
            } else {
                $erros[] = "Nota " . ($indice + 1) . " é obrigatória.";
            }
        }

        if (count($erros) == 0) {
            $soma = 0;
            foreach ($notasValidas as $nota) {
                $soma += $nota;
            }
            $media = $soma / count($notasValidas);
        }
    }
}

iniciarPagina("13. Média de Vários Valores");
mostrarErros($erros);

if ($media !== null) {
    echo "<div class='resultado'>A média das 5 notas é <strong>" . number_format($media, 2, ',', '.') . "</strong>.</div>";
}
?>

<form method="post">
    <?php for ($i = 0; $i < 5; $i++): ?>
        <label>Nota <?= $i + 1 ?></label>
        <input type="text" name="notas[]" value="<?= htmlspecialchars($notas[$i] ?? "") ?>">
    <?php endfor; ?>

    <input type="submit" value="Calcular Média">
</form>

<?php finalizarPagina(); ?>
