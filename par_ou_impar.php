<?php
include "layout.php";
$numero = "";
$resultado = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["numero"]) && !empty(trim($_POST["numero"]))) {
        $numero = filter_var(trim($_POST["numero"]), FILTER_VALIDATE_INT);

        if ($numero === false) {
            $erros[] = "Digite um número inteiro válido.";
            $numero = htmlspecialchars(trim($_POST["numero"]));
        } else {
            if ($numero % 2 == 0) {
                $resultado = "PAR";
            } else {
                $resultado = "ÍMPAR";
            }
        }
    } else {
        $erros[] = "O campo número é obrigatório.";
    }
}

iniciarPagina("6. Par ou Ímpar");
mostrarErros($erros);

if ($resultado != "") {
    echo "<div class='resultado'>O número <strong>$numero</strong> é <strong>$resultado</strong>.</div>";
}
?>

<form method="post">
    <label for="numero">Número inteiro</label>
    <input type="text" id="numero" name="numero" value="<?= htmlspecialchars($numero) ?>">
    <input type="submit" value="Verificar">
</form>

<?php finalizarPagina(); ?>
