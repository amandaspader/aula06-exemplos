<?php

    include "conexao.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
    }

    $sql = $conn->prepare("INSERT INTO
            livros(titulo,autor,status) 
            VALUES (?,?,1)");

    if(!$sql){
        die("Erro na preparação da query: " . $conn->error);
    }

    $sql->bind_param("ss", $titulo, $autor);

    if($sql->execute()){
        header("Location: index.php");
    } else {
        echo "Erro ao inserir: " . $sql->error;
    }

    $sql->close();    
    $conn->close();

?>



