<?php 

if(!empty($_POST["user"]) && !empty($_POST['senha'])){

    $user = "root";
    $pass = ""; 

    try{
        $dbh = new PDO('mysql:host=localhost;dbname=db_php_pdo', $user, $pass); //Conexão

        // $query = "select * from tb_users where ";
        // $query .= " email = :user ";
        // $query .= " AND senha = :senha ";

        // $stmt = $dbh->prepare($query); //ele não executa diretamente a query, ele aguarda seu ok para executar
        
        // $stmt->bindValue(':user', $_POST['user']);
        // $stmt->bindValue(':senha', $_POST['user']);

        // $stmt->execute(); //executa a query depois do bindValue
            
            $query = "select * from tb_users where ";                   //Busca usando o POST
            $query .= "email = :user ";                     // .= atribui e concatena  
            $query .= "and senha = :senha "; 

            $sttm = $dbh -> prepare($query);        //Tratando a query
            
            // //Proteção contra SQL INJECTION 
            
            $sttm -> bindValue(':user', $_POST["user"] );
            $sttm -> bindValue(':senha', $_POST["senha"] );
            
            $sttm->execute();

           
        $usuario = $sttm->fetch();

        print_r($usuario);

    } catch(PDOException $e){
        echo "Exception ". $e->getCode(). "<br> Mensagem: ". $e->getMessage();

    }
}
    


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <form method="POST" action="sql_injection.php" >
        <input type=text" placeholder="email" name="user" >
        <input type="password" placeholder="senha" name="senha">

        <button type="submit" > Enviar</button>
    </form>
</body>
</html>