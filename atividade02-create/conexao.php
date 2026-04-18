<?php

    //Dados de acesso ao banco de dados
    $host = "localhost";
    $user = "root";
    $senha = "";
    $db = "sisbiblioteca";

    $conn = new mysqli($host, $user, $senha, $db);

    //Verifica a conexão
    if ($conn->connect_error){
        die("Falha na conexão: " . $conn->connect_error);
    }

    /*Lembre-se de mudar as credenciais caso seu banco de dados tenha informações de conexão diferentes do meu.*/

?>