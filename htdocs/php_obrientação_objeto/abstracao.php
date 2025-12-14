<?php 
//Cadastrar funcionário

class Funcionario{

    //construtor
    
    
        //atributos
        public $nome = null ;
        public $tel = null ; 
        public $numFilhos = null;    
      //métodos

    //oberload
    function __set($attr, $value){
        $this->$attr = $value;
    }
    
    function __get($attr){
        return $this->$attr;
    }
    
      //getters e seters

    // function setNome($nome){
    //     $this->nome = $nome;
    //   }  
      
    // function getNome(){
    //     return $this->nome;
    //   }
      
    // function setNumfilhos($numFilhos){
    //     $this->numFilhos = $numFilhos;
    // }  
    
    // function getNumFilhos(){
    //    return $this->numFilhos; 
    // }
        

        function resumirCadFunc(){
             return $this->nome .' possui '. $this->numFilhos;
             
        }
    
 

    
}


 $f = new Funcionario();
// echo $f-> resumirCadFunc();
// echo "<hr>";

// echo $f->modificaNumFilhos(3);
// echo $f->resumirCadFunc();
// $f->setNome("lalala");
// $f->setNumfilhos(1);
// echo $f->resumirCadFunc();
// echo $f->getNome() .' possui '. $f->getNumFilhos();

$f->__set('nome', 'maria');
$f->__set('numFilhos', 0);
echo $f->resumirCadFunc();

?>