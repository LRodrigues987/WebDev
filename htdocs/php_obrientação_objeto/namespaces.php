<?php 
//Agrupa váriaveis de mesmo nome 
// namespace A;
// class Clente{
//     public $name = 'Xambala';
//     public function __get($attr){
//         $this-> $attr;
//     }
// }

// namespace B;
// class Clente{
//     public $name = 'Lalala';
//     public function __get($attr){
//         $this-> $attr;
//     }
// }


// $x = new \B\Clente();
// print_r($x);
// echo $x->__get("name");


//Incorporando classes e interfaces  

require "./bibliotecas/lib1/lib1.php";
require "./bibliotecas/lib2/lib2.php";


    use A\Cliente;
    use B\Cliente as c2;

    $a = new Cliente();
    
    print_r($a);
    echo "<Br>";
    echo $a->__get("nome");

    $b = new c2();

    print_r($b);
    echo "<Br>";
    echo $b->__get("nome");
    ?>