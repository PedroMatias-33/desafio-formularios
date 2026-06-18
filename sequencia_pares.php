<?php
include "layout.php";
$inicio = $fim = "";
$pares = [];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (["inicio", "fim"] as $campo) {
        if (isset($_POST[$campo]) && !empty(trim($_POST[$campo]))) {
            $filtrado = filter_var(trim($_POST[$campo]), FILTER_VALIDATE_INT);
            if ($filtrado === false) {
                $erros[] = ucfirst($campo) . " deve ser um número inteiro.";
                $$campo = htmlspecialchars(trim($_POST[$campo]));
            } else {
                $$campo = $filtrado;
            }
        } else {
            $erros[] = ucfirst($campo) . " é obrigatório.";
        }
    }

    if (count($erros) == 0) {
        if ($inicio > $fim) {
            $erros[] = "O número inicial não pode ser maior que o final.";
        } else {
            for ($i = $inicio; $i <= $fim; $i++) {
                if ($i % 2 == 0) {
                    $pares[] = $i;
                }
            }
        }
    }
}

iniciarPagina("12. Sequência de Pares");
mostrarErros($erros);

if (count($pares) > 0) {
    echo "<div class='resultado'>Pares entre $inicio e $fim: <strong>" . implode(", ", $pares) . "</strong></div>";
}
?>

<form method="post">
    <label for="inicio">Número inicial</label>
    <input type="text" id="inicio" name="inicio" value="<?= htmlspecialchars($inicio) ?>">

    <label for="fim">Número final</label>
    <input type="text" id="fim" name="fim" value="<?= htmlspecialchars($fim) ?>">

    <input type="submit" value="Mostrar Pares">
</form>

<?php finalizarPagina(); ?>
