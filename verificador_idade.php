<?php
include "layout.php";
$anoNascimento = "";
$idade = null;
$mensagem = "";
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["ano"]) && !empty(trim($_POST["ano"]))) {
        $anoNascimento = filter_var(trim($_POST["ano"]), FILTER_VALIDATE_INT);
        $anoAtual = date("Y");

        if ($anoNascimento === false || $anoNascimento < 1900 || $anoNascimento > $anoAtual) {
            $erros[] = "Digite um ano de nascimento válido.";
            $anoNascimento = htmlspecialchars(trim($_POST["ano"]));
        } else {
            $idade = $anoAtual - $anoNascimento;

            if ($idade >= 18 && $idade < 70) {
                $mensagem = "Voto Obrigatório";
            } elseif (($idade >= 16 && $idade < 18) || $idade >= 70) {
                $mensagem = "Voto Facultativo";
            } else {
                $mensagem = "Não pode votar";
            }
        }
    } else {
        $erros[] = "O ano de nascimento é obrigatório.";
    }
}

iniciarPagina("5. Verificador de Idade");
mostrarErros($erros);

if ($idade !== null) {
    echo "<div class='resultado'>Idade: <strong>$idade anos</strong><br>Resultado: <strong>$mensagem</strong></div>";
}
?>

<form method="post">
    <label for="ano">Ano de nascimento</label>
    <input type="text" id="ano" name="ano" value="<?= htmlspecialchars($anoNascimento) ?>">
    <input type="submit" value="Verificar">
</form>

<?php finalizarPagina(); ?>
