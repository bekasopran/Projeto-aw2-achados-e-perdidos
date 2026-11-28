<?php
require "conexao.php";

if (isset($_POST["ajax"])) {

    $id = (int) $_POST["id"];
    $situacao = $_POST["situacao"];

    $sql = "UPDATE objetos SET SITUACAO = ? WHERE ID = ?";
    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("si", $situacao, $id);
    $stmt->execute();

    echo "ok";
    exit;
}

if (isset($_POST["excluir"])) {

    $id = (int) $_POST["id"];

    $conexao->query("DELETE FROM objetos WHERE ID = $id");

    header("Location: admin.php");
    exit;
}

if (isset($_POST["salvar"])) {

    $id = (int) $_POST["id"];
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $local = $_POST["local"];
    $data = $_POST["data"];
    $foto = $_POST["foto"];

    $sql = "UPDATE objetos SET
    NOME = ?, DESCRICAO = ?, CATEGORIA = ?,
    LOCAL_ENCONTRADO = ?, DATA_ENCONTRADO = ?, FOTO = ?
    WHERE ID = ?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("ssssssi",
        $nome, $descricao, $categoria,
        $local, $data, $foto, $id
    );

    $stmt->execute();

    header("Location: admin.php");
    exit;
}

$editar = null;

if (isset($_GET["editar"])) {

    $id = (int) $_GET["editar"];

    $resultadoEditar = $conexao->query(
        "SELECT * FROM objetos WHERE ID = $id"
    );

    $editar = $resultadoEditar->fetch_assoc();
}

$resultado = $conexao->query("SELECT * FROM objetos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Administração</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Administrar objetos</h1>

<?php if ($editar != null) { ?>

<h2>Editar objeto</h2>

<form method="POST">

    <input type="hidden" name="id"
    value="<?php echo $editar["ID"]; ?>">

    Nome:
    <input name="nome"
    value="<?php echo $editar["NOME"]; ?>" required><br><br>

    Descrição:
    <input name="descricao"
    value="<?php echo $editar["DESCRICAO"]; ?>" required><br><br>

    Categoria:
    <input name="categoria"
    value="<?php echo $editar["CATEGORIA"]; ?>" required><br><br>

    Local:
    <input name="local"
    value="<?php echo $editar["LOCAL_ENCONTRADO"]; ?>" required><br><br>

    Data:
    <input type="date" name="data"
    value="<?php echo $editar["DATA_ENCONTRADO"]; ?>" required><br><br>

    Foto:
    <input name="foto"
    value="<?php echo $editar["FOTO"]; ?>"><br><br>

    <button name="salvar">Salvar</button>

</form>

<a href="admin.php">Cancelar</a>

<?php } ?>

<h2>Objetos cadastrados</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Situação</th>
        <th>Ações</th>
    </tr>

    <?php while ($objeto = $resultado->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $objeto["ID"]; ?></td>
        <td><?php echo $objeto["NOME"]; ?></td>

        <td>
            <select class="situacao">
                <option <?php if ($objeto["SITUACAO"] == "Encontrado") echo "selected"; ?>>
                    Encontrado
                </option>

                <option <?php if ($objeto["SITUACAO"] == "Perdido") echo "selected"; ?>>
                    Perdido
                </option>

                <option <?php if ($objeto["SITUACAO"] == "Devolvido") echo "selected"; ?>>
                    Devolvido
                </option>
            </select>

            <button class="btnSituacao"
            data-id="<?php echo $objeto["ID"]; ?>">
                Alterar
            </button>
        </td>

        <td>
            <a href="admin.php?editar=<?php echo $objeto["ID"]; ?>">
                Editar
            </a>

            <form method="POST" style="display:inline;">
                <input type="hidden" name="id"
                value="<?php echo $objeto["ID"]; ?>">

                <button name="excluir">Excluir</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

<a href="index.php">Voltar</a>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>