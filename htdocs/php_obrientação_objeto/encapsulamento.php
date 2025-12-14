<?php 
class Pai{
    private $nome ;
    protected $sobrenome ;
    public $humor ;

    function __set($name, $value){
        $this->$name = $value;
    }

     function __get($name){
    return $this->$name;
    }

    private function mania(){
        echo "assobiou";
        
    }
    
    protected function responder(){
        echo "Oi";
    }

    public function executarAcao(){
        $x = rand(1,10);

        if ($x <= 6){
            $this->responder();
        }else{
            $this->mania();
        } 
    }
}

$pai = new Pai();

$pai->__set("nome","Lala");
echo $pai->__get("nome");
echo "<Br>";
$pai->executarAcao();

?>