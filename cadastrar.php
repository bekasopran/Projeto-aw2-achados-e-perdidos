<?php
require "conexao.php";

if (isset($_POST["cadastrar"])) {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $local = $_POST["local"];
    $data = $_POST["data"];

    if ($categoria == "Outro") {
        $categoria = $_POST["outra_categoria"];
    }

    $sql = "INSERT INTO objetos
            (NOME, DESCRICAO, CATEGORIA, LOCAL_ENCONTRADO, DATA_ENCONTRADO)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssss", $nome, $descricao, $categoria, $local, $data);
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

<?php if (isset($_GET["sucesso"])) { ?>
    <p>Objeto cadastrado!</p>
<?php } ?>

<form method="POST">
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

    <button name="cadastrar">Cadastrar</button>
</form>

<p><a href="index.php">Voltar</a></p>

</body>
</html>