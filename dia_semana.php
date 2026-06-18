<?php
include "layout.php";
$dia = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["dia"]) && !empty(trim($_POST["dia"]))) {
        $dia = filter_var(trim($_POST["dia"]), FILTER_VALIDATE_INT);

        if ($dia === false) {
            $erros[] = "Digite um número válido.";
            $dia = htmlspecialchars(trim($_POST["dia"]));
        } else {
            switch ($dia) {
                case 1: $resultado = "1 - Domingo"; break;
                case 2: $resultado = "2 - Segunda-feira"; break;
                case 3: $resultado = "3 - Terça-feira"; break;
                case 4: $resultado = "4 - Quarta-feira"; break;
                case 5: $resultado = "5 - Quinta-feira"; break;
                case 6: $resultado = "6 - Sexta-feira"; break;
                case 7: $resultado = "7 - Sábado"; break;
                default: $resultado = "Número inválido.";
            }
        }
    } else {
        $erros[] = "O campo dia é obrigatório.";
    }
}

iniciarPagina("7. Dia da Semana");
mostrarErros($erros);

if ($resultado != "") {
    echo "<div class='resultado'><strong>$resultado</strong></div>";
}
?>

<form method="post">
    <label for="dia">Número de 1 a 7</label>
    <input type="number" id="dia" name="dia" value="<?= htmlspecialchars($dia) ?>">
    <input type="submit" value="Ver Dia">
</form>

<?php finalizarPagina(); ?>
