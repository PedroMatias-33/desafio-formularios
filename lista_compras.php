<?php
include "layout.php";
$selecionados = [];
$erros = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["itens"]) && is_array($_POST["itens"]) && count($_POST["itens"]) > 0) {
        $selecionados = $_POST["itens"];
    } else {
        $erros[] = "Selecione pelo menos um item da lista.";
    }
}

iniciarPagina("14. Lista de Compras");
mostrarErros($erros);

if (count($selecionados) > 0) {
    echo "<div class='resultado'><strong>Itens selecionados:</strong><ul>";
    foreach ($selecionados as $item) {
        echo "<li>" . htmlspecialchars($item) . "</li>";
    }
    echo "</ul></div>";
}
?>

<form method="post">
    <label><input type="checkbox" name="itens[]" value="Arroz"> Arroz</label>
    <label><input type="checkbox" name="itens[]" value="Feijão"> Feijão</label>
    <label><input type="checkbox" name="itens[]" value="Leite"> Leite</label>
    <label><input type="checkbox" name="itens[]" value="Ovos"> Ovos</label>
    <label><input type="checkbox" name="itens[]" value="Café"> Café</label>

    <input type="submit" value="Mostrar Itens">
</form>

<?php finalizarPagina(); ?>
