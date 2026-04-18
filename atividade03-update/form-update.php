<?php

    include "conexao.php";

    if($_SERVER["REQUEST_METHOD"] == "GET"){
        $id = $_GET['id'];
    }

    include "cabecalho-update.html";

    //Recupera os dados a serem alterados
    $sql = "SELECT * FROM livros WHERE id=$id";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0){
        while ($linha = $result->fetch_assoc()){
            $livro = $linha;
        }
    } else {
        echo "Nenhuma informação encontrada!";
    }

    $conn->close();

?>

<form action="update.php" method="POST">
    <table>
        <tr>
            <td><label>ID: </label></td>
            <td><input type="text" name="id" value="<?php echo $livro['id'];?>" readonly/></td>
        </tr>
        <tr>
            <td><label>Título: </label></td>
            <td><input type="text" name="titulo" value="<?php echo $livro['titulo'];?>" required/></td>
        </tr>
        <tr>
            <td><label>Autor: </label></td>
            <td><input type="text" name="autor" value="<?php echo $livro['autor'];?>" required/></td>
        </tr>
    </table>
    <br>
    <button type="submit">Atualizar</button>
</form>