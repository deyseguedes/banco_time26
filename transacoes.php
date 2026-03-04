<?php
function sacar($saldo, $saque){

    if ($saldo < $saque) {
        echo "Saldo insuficiente !";
    } else {
        return $saldo - $saque;
    }
  
}
echo sacar(100, 30);
echo "<hr>";
function depositar($saldo, $deposito)
{
    return  $saldo + $deposito;
}
echo "Deposito realizado com sucesso ! <br>";
echo "Novo saldo : " . depositar(200, 600);
