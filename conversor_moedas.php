<?php
include "layout.php";
$reais = $cotacao = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["reais"]) && !empty(trim($_POST["reais"]))) {
        $valor = str_replace(",", ".", trim($_POST["reais"]));
        $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT);
        if ($filtrado === false || $filtrado <= 0) {
            $erros[] = "Digite um valor em reais válido.";
            $reais = htmlspecialchars(trim($_POST["reais"]));
        } else {
            $reais = $filtrado;
        }
    } else {
        $erros[] = "O campo valor em reais é obrigatório.";
    }

    if (isset($_POST["cotacao"]) && !empty(trim($_POST["cotacao"]))) {
        $valor = str_replace(",", ".", trim($_POST["cotacao"]));
        $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT);
        if ($filtrado === false || $filtrado <= 0) {
            $erros[] = "Digite uma cotação válida.";
            $cotacao = htmlspecialchars(trim($_POST["cotacao"]));
        } else {
            $cotacao = $filtrado;
        }
    } else {
        $erros[] = "O campo cotação é obrigatório.";
    }

    if (count($erros) == 0) {
        $resultado = $reais / $cotacao;
    }
}

iniciarPagina("1. Conversor de Moedas");
mostrarErros($erros);

if ($resultado !== null) {
    echo "<div class='resultado'>R$ " . number_format($reais, 2, ',', '.') . " equivalem a US$ <strong>" . number_format($resultado, 2, ',', '.') . "</strong></div>";
}
?>

<form method="post">
    <label for="reais">Valor em Reais</label>
    <input type="text" id="reais" name="reais" value="<?= htmlspecialchars($reais) ?>">

    <label for="cotacao">Cotação do Dólar</label>
    <input type="text" id="cotacao" name="cotacao" value="<?= htmlspecialchars($cotacao) ?>">

    <input type="submit" value="Converter">
</form>

<?php finalizarPagina(); ?>
