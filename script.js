$("#btnPesquisar").click(function() {
    var p = $("#pesquisa").val().toLowerCase();

    $("#tabelaObjetos tr").each(function() {
        $(this).toggle($(this).text().toLowerCase().includes(p));
    });
});

$(".btnSituacao").click(function() {
    var linha = $(this).closest("tr");

    $.post("admin.php", {
        ajax: 1,
        id: $(this).data("id"),
        situacao: linha.find(".situacao").val()
    });
});
