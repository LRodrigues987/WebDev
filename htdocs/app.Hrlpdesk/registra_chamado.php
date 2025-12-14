<?php 
// echo "<pre>";
// print_r($_POST);
// echo "</pre>";

session_start();
// Monstando o texto

$titulo = str_replace('#','-' ,$_POST["titulo"]);
$categoria = str_replace('#','-' ,$_POST["categoria"]);
$descicao = str_replace('#','-' ,$_POST["descricao"]);

// PHP_EOL quebra a linha 

$texto = $_SESSION["id"]. "#" . $titulo . " # " . $categoria . " # " . $descicao . PHP_EOL;
echo $texto;


//Criar arquivo
$arquivo = fopen('../../app_help_desk/arquivo.txt','a');

//escrever

fwrite($arquivo,$texto);
//fechar
fclose($arquivo);


header("location: abrir_chamado.php?enviado=sim");
?>