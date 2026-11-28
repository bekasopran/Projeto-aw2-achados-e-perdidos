<?php
require "conexao.php";

if (isset($_POST["cadastrar"])) {

    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $local = $_POST["local"];
    $data = $_POST["data"];
    $foto = $_POST["foto"];
    $situacao = $_POST["situacao"];

    $sql = "INSERT INTO objetos
    (NOME, DESCRICAO, CATEGORIA, LOCAL_ENCONTRADO,
    DATA_ENCONTRADO, FOTO, SITUACAO)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssssss",
        $nome, $descricao, $categoria, $local,
        $data, $foto, $situacao
    );

    $stmt->execute();

    header("Location: cadastrar.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Cadastrar objeto</h1>

<form method="POST">

    Nome: <input name="nome" required><br><br>
    Descrição: <input name="descricao" required><br><br>
    Categoria: <input name="categoria" required><br><br>
    Local: <input name="local" required><br><br>
    Data: <input type="date" name="data" required><br><br>
    Foto: <input name="foto"><br><br>

    Situação:
    <select name="situacao">
        <option>Encontrado</option>
        <option>Perdido</option>
        <option>Devolvido</option>
    </select>

    <br><br>

    <button name="cadastrar">Cadastrar</button>

</form>

<a href="index.php">Voltar</a>

</body>
</html>