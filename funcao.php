<?php
function formatarMoeda($valor){
    return "R$ " . number_format($valor, 2, ',', '.');
}

function calcularFrete($totalProdutos){
    return ($totalProdutos > 2000) ? 0 : 50;
}

function obterNomeStatus($item){
    return ($item['qtd']>0) ? $item ['nome'] : "<span style='color:red;'>[ESGOTADO]" . $item['nome'] ."<span>";
}

$carrinho = [
    ["nome" => "Processador i9", "preco" => 3200,00, "qtd" => 1],
    ["nome" => "Gabinete RGb", "preco" => 450,00, "qtd" => 2],
    ["nome" => "Memoria Ram 16gb", "preco" => 600,00, "qtd" => 0],
    ["nome" => "Cadeira Gamer", "preco" => 1500,00, "qtd" => 1]

];
$somaProduto = 0;

echo "<h1> Checkout </h1>";

foreach ($carrinho as $produto){
    $subtotal = $produto['preco'] * $produto['qtd'];
    $somaProduto += $subtotal;
    echo "<p>";
    echo "produto: " . obterNomeStatus($produto). " | ";
    echo "Subtotal: " . formatarMoeda($subtotal);
    echo "</p>";
}

$valorFrete = calcularFrete($somaProduto);
$totalFinal = $somaProduto + $valorFrete;

//---- TOTAIS -------

echo "<hr>";
echo "Subtotal Itens: " . formatarMoeda($somaProduto) . "<br>";
echo "Frete: " . ($valorFrete == 0 ? "Gratis" : formatarMoeda($valorFrete)) . "<br>";
echo "Total a Pagar: " . formatarMoeda($totalFinal);

