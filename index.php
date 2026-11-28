<?php
require "conexao.php";

$resultado = $conexao->query(
    "SELECT * FROM objetos WHERE SITUACAO = 'Aguardando retirada'"
);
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

<input type="text" id="pesquisa" placeholder="Pesquisar objeto">
<button id="btnPesquisar">Pesquisar</button>

<table>
    <thead>
        <tr>
            <th>Foto</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Categoria</th>
            <th>Local encontrado</th>
            <th>Data</th>
        </tr>
    </thead>

    <tbody id="tabelaObjetos">
    <?php while ($objeto = $resultado->fetch_assoc()) { ?>
        <tr>
            <td>
                <?php if ($objeto["FOTO"] != "") { ?>
                    <img src="fotos/<?php echo htmlspecialchars($objeto["FOTO"]); ?>" width="80">
                <?php } ?>
            </td>

            <td><?php echo htmlspecialchars($objeto["NOME"]); ?></td>
            <td><?php echo htmlspecialchars($objeto["DESCRICAO"]); ?></td>
            <td><?php echo htmlspecialchars($objeto["CATEGORIA"]); ?></td>
            <td><?php echo htmlspecialchars($objeto["LOCAL_ENCONTRADO"]); ?></td>
            <td><?php echo htmlspecialchars($objeto["DATA_ENCONTRADO"]); ?></td>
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