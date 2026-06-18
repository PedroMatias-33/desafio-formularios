<?php
function iniciarPagina($titulo) {
    echo '<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>' . $titulo . '</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="container">
<header>
<h1>' . $titulo . '</h1>
<p>Desafio 4 - Entrada de Dados com Formulários</p>
</header>
<nav>
<a href="index.php">Início</a>
<a href="conversor_moedas.php">Moedas</a>
<a href="area_perimetro.php">Área</a>
<a href="consumo_combustivel.php">Consumo</a>
<a href="situacao_aluno.php">Aluno</a>
<a href="verificador_idade.php">Votação</a>
<a href="par_ou_impar.php">Par/Ímpar</a>
<a href="dia_semana.php">Dia</a>
<a href="calculadora.php">Calculadora</a>
<a href="mes_extenso.php">Mês</a>
<a href="fatorial.php">Fatorial</a>
<a href="somatorio.php">Somatório</a>
<a href="sequencia_pares.php">Pares</a>
<a href="media_array.php">Média Array</a>
<a href="lista_compras.php">Compras</a>
<a href="maior_valor.php">Maior Valor</a>
</nav>
<main>';
}

function finalizarPagina() {
    echo '</main>
</div>
</body>
</html>';
}

function mostrarErros($erros) {
    if (count($erros) > 0) {
        echo "<div class='erro'><ul>";
        foreach ($erros as $erro) {
            echo "<li>$erro</li>";
        }
        echo "</ul></div>";
    }
}
?>
