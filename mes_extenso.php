<?php
include "layout.php";
$mes = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["mes"]) && !empty(trim($_POST["mes"]))) {
        $mes = filter_var(trim($_POST["mes"]), FILTER_VALIDATE_INT);
        if ($mes === false) {
            $erros[] = "Digite um número de mês válido.";
            $mes = htmlspecialchars(trim($_POST["mes"]));
        } else {
            switch ($mes) {
                case 1: $resultado = "1 - Janeiro"; break;
                case 2: $resultado = "2 - Fevereiro"; break;
                case 3: $resultado = "3 - Março"; break;
                case 4: $resultado = "4 - Abril"; break;
                case 5: $resultado = "5 - Maio"; break;
                case 6: $resultado = "6 - Junho"; break;
                case 7: $resultado = "7 - Julho"; break;
                case 8: $resultado = "8 - Agosto"; break;
                case 9: $resultado = "9 - Setembro"; break;
                case 10: $resultado = "10 - Outubro"; break;
                case 11: $resultado = "11 - Novembro"; break;
                case 12: $resultado = "12 - Dezembro"; break;
                default: $resultado = "Mês inválido.";
            }
        }
    } else {
        $erros[] = "O campo mês é obrigatório.";
    }
}

iniciarPagina("9. Mês por Extenso");
mostrarErros($erros);

if ($resultado != "") {
    echo "<div class='resultado'><strong>$resultado</strong></div>";
}
?>

<form method="post">
    <label for="mes">Número do mês</label>
    <input type="number" id="mes" name="mes" value="<?= htmlspecialchars($mes) ?>">
    <input type="submit" value="Ver Mês">
</form>

<?php finalizarPagina(); ?>
