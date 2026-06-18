<?php
include "layout.php";
$distancia = $litros = "";
$consumo = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (["distancia", "litros"] as $campo) {
        if (isset($_POST[$campo]) && !empty(trim($_POST[$campo]))) {
            $valor = str_replace(",", ".", trim($_POST[$campo]));
            $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT);
            if ($filtrado === false || $filtrado <= 0) {
                $erros[] = "Valor de $campo inválido.";
                $$campo = htmlspecialchars(trim($_POST[$campo]));
            } else {
                $$campo = $filtrado;
            }
        } else {
            $erros[] = "O campo $campo é obrigatório.";
        }
    }

    if (count($erros) == 0) {
        $consumo = $distancia / $litros;
    }
}

iniciarPagina("3. Consumo de Combustível");
mostrarErros($erros);

if ($consumo !== null) {
    echo "<div class='resultado'>Consumo médio: <strong>" . number_format($consumo, 2, ',', '.') . " Km/L</strong></div>";
}
?>

<form method="post">
    <label for="distancia">Distância percorrida (Km)</label>
    <input type="text" id="distancia" name="distancia" value="<?= htmlspecialchars($distancia) ?>">

    <label for="litros">Combustível gasto (Litros)</label>
    <input type="text" id="litros" name="litros" value="<?= htmlspecialchars($litros) ?>">

    <input type="submit" value="Calcular Consumo">
</form>

<?php finalizarPagina(); ?>
