<?php
include "layout.php";
$n1 = $n2 = $operacao = "";
$resultado = null;
$simbolo = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (["n1", "n2"] as $campo) {
        if (isset($_POST[$campo]) && !empty(trim($_POST[$campo]))) {
            $valor = str_replace(",", ".", trim($_POST[$campo]));
            $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT);
            if ($filtrado === false) {
                $erros[] = strtoupper($campo) . " inválido.";
                $$campo = htmlspecialchars(trim($_POST[$campo]));
            } else {
                $$campo = $filtrado;
            }
        } else {
            $erros[] = strtoupper($campo) . " é obrigatório.";
        }
    }

    if (isset($_POST["operacao"]) && !empty($_POST["operacao"])) {
        $operacao = $_POST["operacao"];
    } else {
        $erros[] = "Selecione uma operação.";
    }

    if (count($erros) == 0) {
        switch ($operacao) {
            case "somar":
                $resultado = $n1 + $n2;
                $simbolo = "+";
                break;
            case "subtrair":
                $resultado = $n1 - $n2;
                $simbolo = "-";
                break;
            case "multiplicar":
                $resultado = $n1 * $n2;
                $simbolo = "x";
                break;
            case "dividir":
                if ($n2 == 0) {
                    $erros[] = "Não é possível dividir por zero.";
                } else {
                    $resultado = $n1 / $n2;
                    $simbolo = "/";
                }
                break;
            default:
                $erros[] = "Operação inválida.";
        }
    }
}

iniciarPagina("8. Calculadora Simples");
mostrarErros($erros);

if ($resultado !== null && count($erros) == 0) {
    echo "<div class='resultado'>$n1 $simbolo $n2 = <strong>" . number_format($resultado, 2, ',', '.') . "</strong></div>";
}
?>

<form method="post">
    <label for="n1">Número 1</label>
    <input type="text" id="n1" name="n1" value="<?= htmlspecialchars($n1) ?>">

    <label for="n2">Número 2</label>
    <input type="text" id="n2" name="n2" value="<?= htmlspecialchars($n2) ?>">

    <label for="operacao">Operação</label>
    <select id="operacao" name="operacao">
        <option value="">Selecione</option>
        <option value="somar" <?= $operacao == "somar" ? "selected" : "" ?>>Somar</option>
        <option value="subtrair" <?= $operacao == "subtrair" ? "selected" : "" ?>>Subtrair</option>
        <option value="multiplicar" <?= $operacao == "multiplicar" ? "selected" : "" ?>>Multiplicar</option>
        <option value="dividir" <?= $operacao == "dividir" ? "selected" : "" ?>>Dividir</option>
    </select>

    <input type="submit" value="Calcular">
</form>

<?php finalizarPagina(); ?>
