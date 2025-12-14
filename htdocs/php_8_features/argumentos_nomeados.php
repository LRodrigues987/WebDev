<?php

    function sendMail($to="", $cc= "", $abt="", $msg=""){
        echo "destinat[ario:". $to. "<br>";
        echo "cc". $cc. "<br>";
        echo "assunto :". $abt . "<br>";
        echo "Mensaggem" . $msg. "<br>";
    }

    sendMail(
        abt:"Argumentos nomeados",
        to:"lalala@teste.com",
        msg: "Uma mensagem",
    );
