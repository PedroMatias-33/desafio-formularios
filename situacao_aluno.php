<?php
include "layout.php";
$n1 = $n2 = "";
$media = null;
$situacao = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (["n1", "n2"] as $campo) {
        if (isset($_POST[$campo]) && !empty(trim($_POST[$campo]))) {
            $valor = str_replace(",", ".", trim($_POST[$campo]));
            $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT, ["options" => ["min_range" => 0, "max_range" => 10]]);
            if ($filtrado === false) {
                $erros[] = strtoupper($campo) . " deve ser uma nota entre 0 e 10.";
                $$campo = htmlspecialchars(trim($_POST[$campo]));
            } else {
                $$campo = $filtrado;
            }
        } else {
            $erros[] = strtoupper($campo) . " é obrigatória.";
        }
    }

    if (count($erros) == 0) {
        $media = ($n1 + $n2) / 2;
        if ($media >= 7) {
            $situacao = "Aprovado";
        } elseif ($media >= 4) {
            $situacao = "Em Recuperação";
        } else {
            $situacao = "Reprovado";
        }
    }
}

iniciarPagina("4. Situação do Aluno");
mostrarErros($erros);

if ($media !== null) {
    echo "<div class='resultado'>Média: <strong>" . number_format($media, 2, ',', '.') . "</strong><br>Situação: <strong>$situacao</strong></div>";
}
?>

<form method="post">
    <label for="n1">Nota 1</label>
    <input type="text" id="n1" name="n1" value="<?= htmlspecialchars($n1) ?>">

    <label for="n2">Nota 2</label>
    <input type="text" id="n2" name="n2" value="<?= htmlspecialchars($n2) ?>">

    <input type="submit" value="Verificar Situação">
</form>

<?php finalizarPagina(); ?>
