<?php
include "layout.php";
$base = $altura = "";
$area = $perimetro = null;
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach (["base", "altura"] as $campo) {
        if (isset($_POST[$campo]) && !empty(trim($_POST[$campo]))) {
            $valor = str_replace(",", ".", trim($_POST[$campo]));
            $filtrado = filter_var($valor, FILTER_VALIDATE_FLOAT);
            if ($filtrado === false || $filtrado <= 0) {
                $erros[] = ucfirst($campo) . " inválida.";
                $$campo = htmlspecialchars(trim($_POST[$campo]));
            } else {
                $$campo = $filtrado;
            }
        } else {
            $erros[] = ucfirst($campo) . " é obrigatória.";
        }
    }

    if (count($erros) == 0) {
        $area = $base * $altura;
        $perimetro = 2 * ($base + $altura);
    }
}

iniciarPagina("2. Área e Perímetro");
mostrarErros($erros);

if ($area !== null) {
    echo "<div class='resultado'>Área: <strong>" . number_format($area, 2, ',', '.') . " m²</strong><br>Perímetro: <strong>" . number_format($perimetro, 2, ',', '.') . " m</strong></div>";
}
?>

<form method="post">
    <label for="base">Base do retângulo</label>
    <input type="text" id="base" name="base" value="<?= htmlspecialchars($base) ?>">

    <label for="altura">Altura do retângulo</label>
    <input type="text" id="altura" name="altura" value="<?= htmlspecialchars($altura) ?>">

    <input type="submit" value="Calcular">
</form>

<?php finalizarPagina(); ?>
