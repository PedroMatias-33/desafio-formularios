<?php
include "layout.php";
$numero = "";
$resultado = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["numero"]) && !empty(trim($_POST["numero"]))) {
        $numero = filter_var(trim($_POST["numero"]), FILTER_VALIDATE_INT);
        if ($numero === false || $numero <= 0) {
            $erros[] = "Digite um número inteiro positivo.";
            $numero = htmlspecialchars(trim($_POST["numero"]));
        } else {
            $resultado = 0;
            for ($i = 1; $i <= $numero; $i++) {
                $resultado += $i;
            }
        }
    } else {
        $erros[] = "O campo número é obrigatório.";
    }
}

iniciarPagina("11. Somatório de 1 a N");
mostrarErros($erros);

if ($resultado !== null) {
    echo "<div class='resultado'>A soma dos números de 1 a <strong>$numero</strong> é <strong>$resultado</strong>.</div>";
}
?>

<form method="post">
    <label for="numero">Número inteiro positivo</label>
    <input type="text" id="numero" name="numero" value="<?= htmlspecialchars($numero) ?>">
    <input type="submit" value="Somar">
</form>

<?php finalizarPagina(); ?>
