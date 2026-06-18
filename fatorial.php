<?php
include "layout.php";
$numero = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["numero"]) && !empty(trim($_POST["numero"]))) {
        $numero = filter_var(trim($_POST["numero"]), FILTER_VALIDATE_INT);
        if ($numero === false || $numero < 0) {
            $erros[] = "Digite um número inteiro maior ou igual a zero.";
            $numero = htmlspecialchars(trim($_POST["numero"]));
        } else {
            $resultado = 1;
            for ($i = 1; $i <= $numero; $i++) {
                $resultado *= $i;
            }
        }
    } else {
        $erros[] = "O campo número é obrigatório.";
    }
}

iniciarPagina("10. Fatorial");
mostrarErros($erros);

if ($resultado !== null) {
    echo "<div class='resultado'>O fatorial de <strong>$numero</strong> é <strong>$resultado</strong>.</div>";
}
?>

<form method="post">
    <label for="numero">Número inteiro</label>
    <input type="text" id="numero" name="numero" value="<?= htmlspecialchars($numero) ?>">
    <input type="submit" value="Calcular Fatorial">
</form>

<?php finalizarPagina(); ?>
