<?php

    include "conexao.php";

    if($_SERVER["REQUEST_METHOD"] == "GET"){
        $id = $_GET['id'];
    }

    echo "ID: $id";

    $sql = $conn->prepare("DELETE FROM livros WHERE id=?");

    if(!$sql){
        die("Erro na preparação da query: " . $conn->error);
    }

    $sql->bind_param("i", $id);

    if($sql->execute()){
        header("Location: index.php");
    } else {
        echo "Erro ao inserir: " . $sql->error;
    }

    $sql->close();    
    $conn->close();

?>