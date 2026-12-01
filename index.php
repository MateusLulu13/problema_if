<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Agendamento</title>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="app.js"></script>

    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Agendar atendimento</h1>

    <img src="Estudar Né_.png" alt="Manoel Gomes">


    <form id="cadastro">

        <input type="hidden" name="id" id="id">

        <label>Nome do aluno:</label>
        <input type="text" name="aluno" id="aluno" required>
        <br><br>

        <label>Professor:</label>
        <select name="professor" id="professor" required>
            <option value="">Selecione</option>
            <option value="Juliana">Juliana</option>
            <option value="Ederson">Ederson</option>
            <option value="Elias">Elias</option>
        </select>
        <br><br>

        <label>Data:</label>
        <input type="date" name="data" id="data" required>
        <br><br>

        <label>Horário disponível:</label>
        <select name="horario" id="horario" required>
            <option value="">Selecione o professor</option>
        </select>
        <br><br>

        <button type="submit">Salvar agendamento</button>

    </form>

    <p id="mensagem"></p>

    <hr>

    <h2>Agenda dos professores</h2>

    <label>Professor:</label>
    <select id="filtroProfessor">
        <option value="">Todos</option>
        <option value="Juliana">Juliana</option>
        <option value="Ederson">Ederson</option>
        <option value="Elias">Elias</option>
    </select>

    <label>Data:</label>
    <input type="date" id="filtroData">

    <button type="button" id="consultar">
        Consultar agenda
    </button>

    <br><br>

    <table border="1">

        <thead>
            <tr>
                <th>Aluno</th>
                <th>Professor</th>
                <th>Data</th>
                <th>Horário</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody id="agenda"></tbody>

    </table>

</body>
</html>
