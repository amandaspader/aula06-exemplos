<?php

    include "conexao.php"; //Não esqueça de chamar a página de conexão para que a recuperação funcione

    $sql = "SELECT * FROM livros";
    $result = $conn->query($sql);

    //Verficando se houve retorno
    if ($result && $result->num_rows > 0){
        echo "<form>";
            echo "<table border='1'>";
            echo "<tr>";
                echo "<th>Código</th>";
                echo "<th>Título</th>";
                echo "<th>Autor</th>";
            echo "</tr>";
            while ($linha = $result->fetch_assoc()){
                echo "<tr>";
                    echo "<td>" . $linha["id"] . "</td>";
                    echo "<td>" . $linha["titulo"] . "</td>";
                    echo "<td>" . $linha["autor"] . "</td>";
                    echo "<td><a href=form-update.php?id=". $linha["id"] .">Editar</a></td>";
                    echo "<td><a href=delete.php?id=". $linha["id"] .">Deletar</a></td>";
                echo "</tr>";
            }
            echo "</table>";
        echo "</form>";
    } else {
        echo "Nenhum resultado recebido.";
    }

    $conn->close();

?>