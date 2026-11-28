$("#btnPesquisar").click(function() {

    var pesquisa = $("#pesquisa").val().toLowerCase();

    $("#tabelaObjetos tr").each(function() {

        if ($(this).text().toLowerCase().includes(pesquisa)) {
            $(this).show();
        } else {
            $(this).hide();
        }

    });

});

$(".btnSituacao").click(function() {

    var botao = $(this);
    var id = botao.data("id");
    var situacao = botao.closest("tr").find(".situacao").val();

    $.post("admin.php", {
        ajax: 1,
        id: id,
        situacao: situacao
    }, function(resposta) {

        if (resposta == "ok") {
            botao.closest("tr").find("td").eq(2).find(".situacao").val(situacao);
            alert("Situação alterada!");
        } else {
            alert("Erro ao alterar situação.");
        }

    });

});
