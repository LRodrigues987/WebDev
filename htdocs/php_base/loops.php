<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <?php 

        //loop infinito 
        // do {
        //     echo "hello world";
        // } while (true);

        //Imprimindo noticias 

        
        $registros = array(
            array("noticia" => "Titulo noticia 1", "conteudo" => "Conteudo 1"),
             array("noticia" => "Titulo noticia 2", "conteudo" => "Conteudo 2"),
              array("noticia" => "Titulo noticia 3", "conteudo" => "Conteudo 3"),
               array("noticia" => "Titulo noticia 4", "conteudo" => "Conteudo 4"),
                array("noticia" => "Titulo noticia 5", "conteudo" => "Conteudo 5"),
                 array("noticia" => "Titulo noticia 6", "conteudo" => "Conteudo 6")
        );

        echo "<pre>";
        print_r ($registros);
        echo "K/preL";
        echo ("<hr>");
        echo ("<br>");

        echo ("o array possui ". count($registros). " elementos ");
        
        // $i = 0;
        
        // do{
        //     echo ("<h3>" . $registros[$i]['noticia'] ."</h3>");
        //     echo ("<p>" . $registros[$i]['conteudo'] . "</p>");
        //     echo ("<hr>");
            
        //     $i++;
        // } while($i < count($registros));

        //For each 

        foreach($registros as $i){
            echo ("<h3>" .$i['noticia'] ."</h3>");
            echo ("<p>" . $i['conteudo'] . "</p>");
            echo ("<hr>");
            
            
        }
    
    
    ?>

</body>

</html>