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

    if ($categoria == "Outro") {
        $categoria = $_POST["outra_categoria"];
    }

    $sql = "UPDATE objetos SET NOME=?, DESCRICAO=?, CATEGORIA=?,
            LOCAL_ENCONTRADO=?, DATA_ENCONTRADO=? WHERE ID=?";

    $stmt = $conexao->prepare($sql);
    $stmt->bind_param("sssssi", $nome, $descricao, $categoria, $local, $data, $id);
    $stmt->execute();

    header("Location: admin.php");
    exit;
}

$editar = null;

if (isset($_GET["editar"])) {
    $id = (int) $_GET["editar"];
    $resultadoEditar = $conexao->query("SELECT * FROM objetos WHERE ID = $id");
    $editar = $resultadoEditar->fetch_assoc();
}

$resultado = $conexao->query("SELECT * FROM objetos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Administrar objetos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Administrar objetos</h1>

<?php if ($editar != null) { ?>

    <h2>Editar objeto</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?php echo $editar["ID"]; ?>">

        Nome:
        <input type="text" name="nome" value="<?php echo htmlspecialchars($editar["NOME"]); ?>" required>
        <br><br>

        Descrição:
        <input type="text" name="descricao" value="<?php echo htmlspecialchars($editar["DESCRICAO"]); ?>" required>
        <br><br>

        Categoria:
        <select name="categoria">
            <?php
            $categorias = ["Eletrônico", "Material escolar", "Documento", "Roupa", "Acessório"];

            foreach ($categorias as $categoria) {
                $selecionada = ($editar["CATEGORIA"] == $categoria) ? "selected" : "";
                echo "<option $selecionada>$categoria</option>";
            }

            $outroSelecionado = !in_array($editar["CATEGORIA"], $categorias) ? "selected" : "";
            ?>

            <option value="Outro" <?php echo $outroSelecionado; ?>>Outro</option>
        </select>
        <br><br>

        Se escolheu "Outro", escreva:
        <input type="text" name="outra_categoria"
            value="<?php echo !in_array($editar["CATEGORIA"], $categorias) ? htmlspecialchars($editar["CATEGORIA"]) : ""; ?>">
        <br><br>

        Local encontrado:
        <input type="text" name="local" value="<?php echo htmlspecialchars($editar["LOCAL_ENCONTRADO"]); ?>" required>
        <br><br>

        Data:
        <input type="date" name="data" value="<?php echo $editar["DATA_ENCONTRADO"]; ?>" required>
        <br><br>

        <button name="salvar">Salvar edição</button>
    </form>

    <p><a href="admin.php">Cancelar</a></p>

<?php } ?>

<h2>Objetos cadastrados</h2>

<table>
    <thead>
        <tr>
            <th>Nome</th>
            <th>Situação</th>
            <th>Ações</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($objeto = $resultado->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($objeto["NOME"]); ?></td>

                <td>
                    <select class="situacao">
                        <option value="Aguardando retirada"
                            <?php if ($objeto["SITUACAO"] == "Aguardando retirada") echo "selected"; ?>>
                            Aguardando retirada
                        </option>

                        <option value="Devolvido"
                            <?php if ($objeto["SITUACAO"] == "Devolvido") echo "selected"; ?>>
                            Devolvido
                        </option>
                    </select>

                    <button class="btnSituacao" data-id="<?php echo $objeto["ID"]; ?>">
                        Alterar
                    </button>
                </td>

                <td>
                    <a href="admin.php?editar=<?php echo $objeto["ID"]; ?>">Editar</a>

                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id" value="<?php echo $objeto["ID"]; ?>">
                        <button name="excluir">Excluir</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>

<p><a href="index.php">Voltar ao início</a></p>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>