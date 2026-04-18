<?php

    include "conexao.php";

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $id = $_POST['id'];
        $titulo = $_POST['titulo'];
        $autor = $_POST['autor'];
    }

    echo "ID: $id";

    $sql = $conn->prepare("UPDATE livros 
                        SET titulo=?, autor=? 
                        WHERE id=?");

    if(!$sql){
        die("Erro na preparação da query: " . $conn->error);
    }

    $sql->bind_param("ssi", $titulo, $autor, $id);

    if($sql->execute()){
        header("Location: index.php");
    } else {
        echo "Erro ao inserir: " . $sql->error;
    }

    $sql->close();    
    $conn->close();

?>