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

}

$carro = new Carro("ABI331", "Branco");
$moto =  new Moto("RRO493", "Preta");

print_r ($carro);
echo "<Br>";
print_r($moto);
echo "<HR>";
$moto->acelerar();
$carro->acelerar(); 







?>