<?php
require "conexao.php";

if (isset($_POST["cadastrar"])) {

    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $local = $_POST["local"];
    $data = $_POST["data"];
    $situacao = "Aguardando retirada";
    $foto = "";

    if ($categoria == "Outro") {
        $categoria = $_POST["outra_categoria"];
    }

    if ($_FILES["foto"]["name"] != "") {

        $extensao = strtolower(pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION));

        if (in_array($extensao, ["jpg", "jpeg", "png", "webp"])) {

            $foto = time() . "." . $extensao;

            move_uploaded_file(
                $_FILES["foto"]["tmp_name"],
                "fotos/" . $foto
            );
        }
    }

    $sql = "INSERT INTO objetos
    (NOME, DESCRICAO, CATEGORIA, LOCAL_ENCONTRADO,
    DATA_ENCONTRADO, FOTO, SITUACAO)
    VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param(
        "sssssss",
        $nome, $descricao, $categoria, $local,
        $data, $foto, $situacao
    );

    $stmt->execute();

    header("Location: cadastrar.php?sucesso=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar objeto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Cadastrar objeto</h1>

<?php
if (isset($_GET["sucesso"])) {
    echo "<p>Objeto cadastrado!</p>";
}
?>

<form method="POST" enctype="multipart/form-data">

    Nome:
    <input type="text" name="nome" required>
    <br><br>

    Descrição:
    <input type="text" name="descricao" required>
    <br><br>

    Categoria:
    <select name="categoria">
        <option>Eletrônico</option>
        <option>Material escolar</option>
        <option>Documento</option>
        <option>Roupa</option>
        <option>Acessório</option>
        <option>Outro</option>
    </select>
    <br><br>

    Se escolheu "Outro", escreva:
    <input type="text" name="outra_categoria">
    <br><br>

    Local onde foi encontrado:
    <input type="text" name="local" required>
    <br><br>

    Data:
    <input type="date" name="data" required>
    <br><br>

    Foto:
    <input type="file" name="foto" accept="image/*">
    <br><br>

    <button name="cadastrar">Cadastrar</button>

</form>

<a href="index.php">Voltar</a>

</body>
</html>