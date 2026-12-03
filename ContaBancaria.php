<?php

class ContaBancaria {
    public $titular;
    private $saldo;

    public function __construct($titular, $saldo) {
        $this->titular = $titular;
        $this->saldo = $saldo;
    }

    public function depositar($valor) {
        $this->saldo += $valor;
    }

    public function sacar($valor) {
        if ($valor <= $this->saldo && $valor > 0) {
            $this->saldo -= $valor;
            echo "Saque realizado!<br>";
        } else {
            echo "Saldo insuficiente!<br>";
        }
    }

    public function getSaldo() {
        return $this->saldo;
    }
}

$conta = new ContaBancaria("Isabella", 500);

$conta->depositar(200);
$conta->sacar(100);

echo "Titular: " . $conta->titular . "<br>";
echo "Saldo: R$ " . $conta->getSaldo();

?>
