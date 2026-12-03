<?php

class Produto {
    public $nome;
    public $preco;
    public $quantidade;

    public function calcularTotal() {
        return $this->preco * $this->quantidade;
    }
}

$produto1 = new Produto();
$produto1->nome = "Mouse";
$produto1->preco = 50;
$produto1->quantidade = 2;

$produto2 = new Produto();
$produto2->nome = "Teclado";
$produto2->preco = 100;
$produto2->quantidade = 3;

$produto3 = new Produto();
$produto3->nome = "Monitor";
$produto3->preco = 800;
$produto3->quantidade = 1;

$produtos = [$produto1, $produto2, $produto3];

foreach ($produtos as $produto) {
    echo $produto->nome . " - Total: R$ " . $produto->calcularTotal() . "<br>";
}

?>