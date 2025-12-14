<?php 
//remover indices especificos 

// unset($_SESSION["variável"]);

//destrir a sessão completamente 

session_destroy();
header("location: index.php");
?>