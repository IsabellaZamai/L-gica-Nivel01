<?php

class Funcionario {
    public $nome;
    public $salario;

    public function aumentarSalario($percentual) {
        $this->salario += $this->salario * ($percentual / 100);
    }
}

$funcionario = new Funcionario();

$funcionario->nome = "Isabella";
$funcionario->salario = 2000;

echo "Salário antes: R$ " . $funcionario->salario . "<br>";

$funcionario->aumentarSalario(10);

echo "Salário depois: R$ " . $funcionario->salario;

?>