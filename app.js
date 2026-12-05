$(document).ready(function(){

    $("#cadastro").on("submit", function(evento){

        evento.preventDefault();

        if ($("#id").val() == "") {

            var arquivo = "cadastrar.php";

        } else {

            var arquivo = "editar.php";

        }

        $.ajax({

            url: arquivo,
            method: "POST",
            data: $(this).serialize(),
            dataType: "text"

        }).done(function(texto){

            $("#mensagem").text(texto);

            $("#cadastro")[0].reset();

            $("#id").val("");

            $("#botao").text("Cadastrar objeto");

            listar();

        }).fail(function(){

            $("#mensagem").text("Erro ao salvar.");

        });

    });



    function listar(){

        $.ajax({

            url: "listar.php",
            method: "POST",
            dataType: "text"

        }).done(function(texto){

            $("#objetos").empty();

            var linhas = texto.split("\n");

            for (var i = 0; i < linhas.length; i++) {

                if (linhas[i] != "") {

                    var dados = linhas[i].split("|");

                    var linha = $("<tr>");

                    for (var j = 1; j < 6; j++) {

                        $("<td>").text(dados[j]).appendTo(linha);

                    }

                    var acoes = $("<td>");

                    $("<button>")
                    .text("Editar")
                    .attr("data-id", dados[0])
                    .addClass("editar")
                    .appendTo(acoes);

                    $("<button>")
                    .text("Excluir")
                    .attr("data-id", dados[0])
                    .addClass("excluir")
                    .appendTo(acoes);

                    acoes.appendTo(linha);

                    $("#objetos").append(linha);

                }

            }

        });

    }



    $("#objetos").on("click", ".editar", function(){

        var id = $(this).attr("data-id");

        $.ajax({

            url: "buscar_id.php",
            method: "POST",
            data: {id: id},
            dataType: "text"

        }).done(function(texto){

            var dados = texto.split("|");

            $("#id").val(dados[0]);
            $("#nome").val(dados[1]);
            $("#descricao").val(dados[2]);
            $("#local").val(dados[3]);
            $("#data_encontrado").val(dados[4]);
            $("#situacao").val(dados[5]);

            $("#botao").text("Salvar alterações");

        });

    });



    $("#objetos").on("click", ".excluir", function(){

        var id = $(this).attr("data-id");

        $.ajax({

            url: "excluir.php",
            method: "POST",
            data: {id: id},
            dataType: "text"

        }).done(function(texto){

            $("#mensagem").text(texto);

            listar();

        });

    });



    $("#pesquisa").on("submit", function(evento){

        evento.preventDefault();

        $("#resultado").text("Pesquisando...");

        $.ajax({

            url: "buscar.php",
            method: "POST",
            data: $(this).serialize(),
            dataType: "text"

        }).done(function(texto){

            $("#resultado").text(texto);

        }).fail(function(){

            $("#resultado").text("Erro na pesquisa.");

        });

    });


    listar();

});