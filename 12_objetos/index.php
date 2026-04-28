<?php

class Pessoa
{
    public string $nome;
    public function falar()
    {
        echo "Olá pessoal!";
    }
}

$bruno = new Pessoa();

$bruno->nome = "Bruno";

echo $bruno->nome;

echo "<br>";

$bruno->falar();