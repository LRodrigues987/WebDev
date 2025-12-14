<?php 

class Veiculo{
    public $placa = null;
    public $cor =  null;

    function acelerar(){
        echo "acelerar";    
    }

    function frear(){
        echo "Freou";
    }

    function trocarMarcha(){
        echo "Desengatar embragem com o pé e engatar marcha com a mão";
    }
}


class Carro extends Veiculo{

    function __construct($placa, $cor){
        $this->placa = $placa;
        $this->cor = $cor;
    }
 
    public $teto_solar = true;
    
    
  

    function abrirTetoSolar(){
        echo  "O teto solar abriu";
    }

    function alterarPosiçãoVolante(){
        echo "A posição do volante foi alterada";
    }
    
}

class Moto extends Veiculo{

    function __construct($placa, $cor){
        $this->placa = $placa;
        $this->cor = $cor;
    }
   
    public $contra_peso_guidao = true;

  

    function empinar(){
        echo "Deu grau";
    }

    //Basta sobreescrever o método 

    function trocarMarcha(){
        echo "Desengatar embragem com a mão e engatar marcha com o pé";
    }
}

$carro = new Carro("ABI331", "Branco");
$moto =  new Moto("RRO493", "Preta");









?>