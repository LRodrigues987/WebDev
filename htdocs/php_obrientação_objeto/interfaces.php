<?php 

//A interface estabelece métodos comuns para as classes auxiliando o trabalho.
interface EquipamentoEletronicoInterface{
    public function ligar();
    public function desligar();
}

//------------------------------------------------------------

class Geladeira implements EquipamentoEletronicoInterface{

    public function abrirPorta(){
        echo "Abriu a porta";
    }

    //Estes métodos serão obrigatórios

    public function desligar(){
        echo "Desligado";
    }
    public function ligar(){
        echo "Ligado";
    }
}

class TV implements EquipamentoEletronicoInterface{
    public function trocarCanal(){
        echo "Trocou de canal";
    }
    
    //Estes métodos serão obrigatórios  
        public function desligar(){
        echo "Desligado";
    }
    public function ligar(){
        echo "Ligado";
    }
}

//---------------------------------------------------------------

//Com herança 

interface AnimalInterface{
    public function comer();
}

interface AveInterface extends AnimalInterface{
    public function voar();
}

class Papagaio implements AveInterface{
    public function comer(){
        echo "Comeu";
    }

    public function voar(){
        echo "Voou";
    }
}



?>