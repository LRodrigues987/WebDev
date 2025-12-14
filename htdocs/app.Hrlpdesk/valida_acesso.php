<?php 
  //Impedindo que a pagina seja acessada sem aenticação 
  session_start();
  if(!isset($_SESSION["autenticado"]) ||  $_SESSION["autenticado"] !== "Y"){
     header("location: index.php?login=erro2");
  };
  

?>