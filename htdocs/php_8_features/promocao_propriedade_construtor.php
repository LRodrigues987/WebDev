<?php
   /*
   class Produto{

        public string $nome="";
        public float $valor= 0;

        public function __construct($nome, $valor){
            $this->nome = $nome;
            $this->valor = $valor;

        }
    }

    $produto = new Produto("Smartphone", 2200);

    echo "Produto: ". $produto->nome;
    echo "<br>";
    echo "Valor: ". $produto->valor;

    
    Refatorando a classe 
    */

    class Produto{

        public function __construct(
            public string $nome="",
            public float $valor= 0
        ){
        }
    }

    $produto = new Produto(valor: 2200, nome: "Smartphone" );

    echo "Produto: ". $produto->nome;
    echo "<br>";
    echo "Valor: ". $produto->valor;