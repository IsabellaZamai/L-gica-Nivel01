<?php

class Livro {
    public $titulo;
    public $autor;

    public function exibirInfo() {
        echo "Título: " . $this->titulo . " - Autor: " . $this->autor . "<br>";
    }
}

$livro1 = new Livro();
$livro1->titulo = "Dom Casmurro";
$livro1->autor = "Machado de Assis";

$livro2 = new Livro();
$livro2->titulo = "O Pequeno Príncipe";
$livro2->autor = "Antoine de Saint-Exupéry";

$livro3 = new Livro();
$livro3->titulo = "Harry Potter";
$livro3->autor = "J.K. Rowling";

$livros = [$livro1, $livro2, $livro3];

foreach ($livros as $livro) {
    $livro->exibirInfo();
}

?>