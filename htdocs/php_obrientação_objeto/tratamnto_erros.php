<?php 
//try catch finaly throw 
//Tratamnto de erro
//Melhor lançar o Exception 
try{

    echo "<h3> **** TRY **** </h3>";
   //     mysql_affected_rows(    "aaa");
    if  (!file_exists("arquivo_a.php")){
        throw new Exception ('O arquivo não está disponivel as'. date('d/m/Y H:i:s'));
    }
    
}
catch(Error $e){
    echo "<h3> **** CATCH error **** </h3>";
    echo ($e);
}

catch(Exception $e){
    echo "<h3> **** CATCH exceeption **** </h3>";
    echo $e;
}
finally{

    echo "<h3> **** FINALLY **** </h3>";

    
}


?>