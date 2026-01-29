<?php include_once("conexao.php") ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="stylelist.css">
</head>
<body>
    <div class="container">
        <h2>Alunos Cadastrados</h2>
        <table>
            <tr>
                <th>Nome</th>
                <th>E-mail</th>
            </tr>
            <?php
            $sql = "select * from alunos";
            $resultado = mysqli_query($conn,$sql);
            while($linha = mysqli_fetch_assoc($resultado)){
                echo "<tr>";
                echo "<td>" . $linha['nome'] . "</td>";
                echo "<td>" . $linha['email'] . "</td>";
                echo "<td><a href='excluir.php?id=" . $linha['id'] . "'class='btn-excluir'>Excluir</a></td>";
                echo "</tr>";
            }
            ?>
        </table>
        <button class="btn-voltar"><a href="index.html" >Cadastrar Novo Aluno</a></button>
        
    </div>
</body>
</html>