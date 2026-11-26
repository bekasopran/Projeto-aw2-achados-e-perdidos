
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Achados e Perdidos</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>Achados e Perdidos</h1>
        <p>Consulte os objetos encontrados e procure pelo seu!</p>
    </header>

    <main>

        <section class="busca">
            <h2>Encontre seu objeto</h2>

            <input
                type="text"
                id="pesquisa"
                placeholder="Digite o nome do objeto..."
            >

            <button type="button" id="btnPesquisar">
                Pesquisar
            </button>
        </section>

        <section class="lista-objetos">

            <h2>Lista de objetos encontrados</h2>

            <table>
                <thead>
                    <tr>
                        <th>Objeto</th>
                        <th>Descrição</th>
                        <th>Categoria</th>
                        <th>Local encontrado</th>
                        <th>Data</th>
                        <th>Situação</th>
                    </tr>
                </thead>

                <tbody id="tabelaObjetos">
                    <!-- Os objetos serão exibidos aqui -->
                </tbody>
            </table>

        </section>

    </main>

    <footer>
        <p>Projeto Achados e Perdidos - 2026</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>
