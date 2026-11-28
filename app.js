
$(document).ready(function(){

    // Buscar horários disponíveis

    $("#professor").on("change", function(){

        var professor = $("#professor").val();
        var data = $("#data").val();

        if (professor == "" || data == "") {
            $("#horario").html(
                '<option value="">Selecione professor e data</option>'
            );
            return;
        }

        $.ajax({
            url: "horarios.php",
            method: "GET",
            data: {
                professor: professor,
                data: data,
                id: $("#id").val()
            },
            dataType: "text"
        }).done(function(texto){

            $("#horario").html(texto);

        }).fail(function(){

            $("#horario").text("Erro ao buscar horários.");

        });

    });


    // Atualizar horários ao mudar a data

    $("#data").on("change", function(){

        $("#professor").change();

    });


    // Cadastrar ou alterar agendamento

    $("#cadastro").on("submit", function(evento){

        evento.preventDefault();

        if (
            $("#aluno").val() == "" ||
            $("#professor").val() == "" ||
            $("#data").val() == "" ||
            $("#horario").val() == ""
        ) {

            $("#mensagem").text(
                "Preencha todos os campos obrigatórios."
            );

            return;

        }

        $("#mensagem").text("Enviando...");

        $.ajax({
            url: "salvar.php",
            method: "POST",
            data: $(this).serialize(),
            dataType: "text"
        }).done(function(texto){

            $("#mensagem").text(texto);

            $("#id").val("");
            $("#aluno").val("");
            $("#professor").val("");
            $("#data").val("");

            $("#horario").html(
                '<option value="">Selecione o professor</option>'
            );

            carregarAgenda();

        }).fail(function(xhr){

            $("#mensagem").text(
                xhr.responseText || "Falha ao salvar."
            );

        });

    });


    // Consultar agenda

    function carregarAgenda(){

        $.ajax({
            url: "listar.php",
            method: "GET",
            data: {
                professor: $("#filtroProfessor").val(),
                data: $("#filtroData").val()
            },
            dataType: "text"
        }).done(function(texto){

            $("#agenda").html(texto);

        }).fail(function(){

            $("#agenda").text("Erro ao carregar agenda.");

        });

    }


    // Botão consultar

    $("#consultar").on("click", function(){

        carregarAgenda();

    });


    // Reagendar

    $("#agenda").on("click", ".editar", function(){

        var id = $(this).attr("data-id");
        var aluno = $(this).attr("data-aluno");
        var professor = $(this).attr("data-professor");
        var data = $(this).attr("data-data");
        var horario = $(this).attr("data-horario");

        $("#id").val(id);
        $("#aluno").val(aluno);
        $("#professor").val(professor);
        $("#data").val(data);

        $.ajax({
            url: "horarios.php",
            method: "GET",
            data: {
                professor: professor,
                data: data,
                id: id
            },
            dataType: "text"
        }).done(function(texto){

            $("#horario").html(texto);
            $("#horario").val(horario);

        }).fail(function(){

            $("#mensagem").text("Erro ao buscar horários.");

        });

        $("#mensagem").text(
            "Altere os dados e clique em Salvar agendamento."
        );

    });


    // Cancelar agendamento

    $("#agenda").on("click", ".excluir", function(){

        var id = $(this).attr("data-id");

        $.ajax({
            url: "excluir.php",
            method: "POST",
            data: {
                id: id
            },
            dataType: "text"
        }).done(function(texto){

            $("#mensagem").text(texto);

            carregarAgenda();

        }).fail(function(xhr){

            $("#mensagem").text(
                xhr.responseText || "Erro ao cancelar."
            );

        });

    });


    // Carregar agenda ao abrir a página

    carregarAgenda();

});
