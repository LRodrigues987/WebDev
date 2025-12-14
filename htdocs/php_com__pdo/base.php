<?php
    // Data souerce name 
    //estudar metodo static de novo.

    if (!empty($_POST["user"]) && !empty($_POST["senha"])) {
        
    $user = "root";
    $pass = "";
   

    //Tratamento de exceptions 

    try{
        $dbh = new PDO('mysql:host=localhost;dbname=db_php_pdo', $user, $pass); //Conexão

        $query = "select * from tb_users where ";                   //Busca usando o POST
        $query .= "email = '{$_POST["user"]}'";                     // .= atribui e concatena 
        $query .= "and senha = '{$_POST["senha"]}'";

        $sttm = $dbh -> query($query);
        $user = $sttm -> fetch();

        print_r($user);

        //INJECTION: 


        //Criando a query 

        // $query = "create table if not exists tb_users(
        //     id int not null PRIMARY KEY auto_increment,
        //     nome varchar(100) not null, 
        //     email varchar(100) not null, 
        //     senha varchar(32) not null)
            
        // ";

        // $retorno  = $dbh-> exec($query); //executa as querys dentro do banco de dadeos 


        // $query = "
        //     insert into tb_users(nome, email, senha)
        //     values ('lalala', 'lalala@teste.com', '123123')
        // ";

            // $query ="
            //     delete from tb_users
            // ";
            
            //order by nome desc limit 1 [ordem decrescente]
             
            // $query =" select * from tb_users  ";                 //Mostra tudo

            // $stmt = $dbh->query($query);
            // $lista = $stmt->fetchAll(PDO::FETCH_OBJ);  //Seleciona todos 

            // $usuarioRetorno = $stmt->fetch(PDO::FETCH_OBJ);   //Seleciona apenas 1

            // echo $usuarioRetorno->nome;             //Retorno 1 único objeto

            // echo "<pre>";
            // print_r( $lista);
            // echo "</pre>";

            // foreach ($dbh->query($query) as $key => $value) {
            //    print_r($value['nome']);
            //    echo "<hr>";
            // }
        
            
        
            // foreach ($lista as $key => $value) {   //Acessa os itens
            //     print_r($value);
            //     echo "<hr>";
            // };
          


        // $retorno  = $dbh-> exec($query); //executa as querys dentro do banco de dadeos 

            //echo $lista[0][1];            //Quando o retorno é um array 
            //echo $lista[1] -> nome;       //Quando o retono  é um objeto 

        // echo $retorno;  //e retorno indica as alterações feitas na tavela
        
    }catch(PDOException $e){
        // echo "<pre>";
        // print_r($e);
        // echo "<?pre>";
        
        echo "Erro:". $e->getCode(). " Mensagem: " . $e->getMessage();
        //Registrar o erro

        
    }

        $dbh = null;
        $stmt = null;


    }
    
