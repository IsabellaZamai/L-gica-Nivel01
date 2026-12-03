<?php

class Carro {
    public $marca;
    public $modelo;
    public $ano;

    public function idade() {
        return date('Y') - $this->ano;
    }
}

$carro = new Carro();

$carro->marca = "Toyota";
$carro->modelo = "Corolla";
$carro->ano = 2020;

echo "Marca: " . $carro->marca . "<br>";
echo "Modelo: " . $carro->modelo . "<br>";
echo "Idade do carro: " . $carro->idade() . " anos";

?>