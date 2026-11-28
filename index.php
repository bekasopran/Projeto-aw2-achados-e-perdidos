<?php
require "conexao.php";

$resultado = $conexao->query("SELECT * FROM objetos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Achados e Perdidos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Achados e Perdidos</h1>

<input type="text" id="pesquisa" placeholder="Pesquisar">
<button id="btnPesquisar">Pesquisar</button>

<table>
    <tr>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Categoria</th>
        <th>Local</th>
        <th>Data</th>
        <th>Situação</th>
    </tr>

    <tbody id="tabelaObjetos">
    <?php while ($objeto = $resultado->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $objeto["NOME"]; ?></td>
            <td><?php echo $objeto["DESCRICAO"]; ?></td>
            <td><?php echo $objeto["CATEGORIA"]; ?></td>
            <td><?php echo $objeto["LOCAL_ENCONTRADO"]; ?></td>
            <td><?php echo $objeto["DATA_ENCONTRADO"]; ?></td>
            <td><?php echo $objeto["SITUACAO"]; ?></td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<p><a href="cadastrar.php">Cadastrar objeto</a></p>
<p><a href="admin.php">Administrar objetos</a></p>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>